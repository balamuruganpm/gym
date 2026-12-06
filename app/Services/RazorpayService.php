<?php

declare(strict_types=1);

namespace App\Services;

use InvalidArgumentException;
use RuntimeException;

/**
 * Razorpay Online Payment Gateway Service.
 *
 * Security guarantees:
 * - Key Secret & Webhook Secret remain strictly server-side (never exposed to client/JS).
 * - Order amounts are computed/verified server-side in integer paise from locked memberships.
 * - Payment signatures are verified via constant-time hash_equals(HMAC-SHA256).
 * - Payment recording is atomic and idempotent via `rzp_<payment_id>`.
 */
class RazorpayService
{
    private const API_ORDERS_URL = 'https://api.razorpay.com/v1/orders';

    /**
     * Load Razorpay credentials for a gym (gym_settings overrides .env).
     * Never expose the returned `key_secret` to views or JSON responses.
     *
     * @return array{enabled: bool, key_id: string, key_secret: string, webhook_secret: string}
     */
    private static function getCredentials(int $gymId): array
    {
        $rows = Database::fetchAll(
            "SELECT `setting_key`, `setting_value` FROM `gym_settings`
             WHERE `gym_id` = :g AND `setting_key` IN ('razorpay_enabled', 'razorpay_key_id', 'razorpay_key_secret', 'razorpay_webhook_secret')",
            [':g' => $gymId]
        );
        $settings = [];
        foreach ($rows as $r) {
            $settings[$r['setting_key']] = (string) ($r['setting_value'] ?? '');
        }

        $keyId = trim($settings['razorpay_key_id'] ?? '') ?: (string) Config::env('RAZORPAY_KEY_ID', '');
        $keySecret = trim($settings['razorpay_key_secret'] ?? '') ?: (string) Config::env('RAZORPAY_KEY_SECRET', '');
        $webhookSecret = trim($settings['razorpay_webhook_secret'] ?? '') ?: (string) Config::env('RAZORPAY_WEBHOOK_SECRET', '');
        $enabledFlag = $settings['razorpay_enabled'] ?? ($keyId !== '' && $keySecret !== '' ? '1' : '0');

        return [
            'enabled' => ($enabledFlag === '1' && $keyId !== '' && $keySecret !== ''),
            'key_id' => $keyId,
            'key_secret' => $keySecret,
            'webhook_secret' => $webhookSecret,
        ];
    }

    /**
     * Public-safe configuration for UI rendering (never includes secrets).
     *
     * @return array{enabled: bool, key_id: string, has_secret: bool}
     */
    public static function getPublicConfig(int $gymId): array
    {
        $creds = self::getCredentials($gymId);
        return [
            'enabled' => $creds['enabled'],
            'key_id' => $creds['key_id'],
            'has_secret' => $creds['key_secret'] !== '',
        ];
    }

    /**
     * Verify HMAC-SHA256 signature using constant-time comparison.
     */
    public static function verifyPaymentSignature(string $orderId, string $paymentId, string $signature, string $keySecret): bool
    {
        if ($orderId === '' || $paymentId === '' || $signature === '' || $keySecret === '') {
            return false;
        }
        $expected = hash_hmac('sha256', "{$orderId}|{$paymentId}", $keySecret);
        return hash_equals($expected, $signature);
    }

    /**
     * Verify Razorpay webhook signature using constant-time comparison.
     */
    public static function verifyWebhookSignature(string $rawBody, string $signature, string $webhookSecret): bool
    {
        if ($rawBody === '' || $signature === '' || $webhookSecret === '') {
            return false;
        }
        $expected = hash_hmac('sha256', $rawBody, $webhookSecret);
        return hash_equals($expected, $signature);
    }

    /**
     * Create a server-validated Razorpay order for a member's outstanding membership balance.
     *
     * @return array<string, mixed> Public checkout payload (zero secrets)
     */
    public static function createOrder(
        int $gymId,
        int $memberId,
        int $membershipId,
        int $actorUserId,
        string|int|float|null $requestedAmount = null
    ): array {
        $creds = self::getCredentials($gymId);
        if (!$creds['enabled']) {
            throw new RuntimeException('Online Razorpay payments are not configured for this gym yet.');
        }

        $orderData = Database::transaction(function (\PDO $pdo) use ($gymId, $memberId, $membershipId, $requestedAmount) {
            $stmtMem = $pdo->prepare("
                SELECT m.*, mem.first_name, mem.last_name, mem.email, mem.phone, g.name AS gym_name, g.currency_code
                FROM `memberships` m
                INNER JOIN `members` mem ON mem.id = m.member_id AND mem.gym_id = m.gym_id
                INNER JOIN `gyms` g ON g.id = m.gym_id
                WHERE m.id = :id AND m.member_id = :m AND m.gym_id = :g
                FOR UPDATE
            ");
            $stmtMem->execute([':id' => $membershipId, ':m' => $memberId, ':g' => $gymId]);
            $membership = $stmtMem->fetch(\PDO::FETCH_ASSOC);

            if (!$membership || $membership['status'] === 'cancelled') {
                throw new InvalidArgumentException('Active or collectible membership not found.');
            }

            $stmtPaid = $pdo->prepare("
                SELECT COALESCE(SUM(`amount`), '0.00')
                FROM `payments`
                WHERE `membership_id` = :mid AND `gym_id` = :g AND `status` = 'paid'
            ");
            $stmtPaid->execute([':mid' => $membershipId, ':g' => $gymId]);
            $paidPaise = Money::toCents((string) $stmtPaid->fetchColumn());
            $agreedPaise = Money::toCents((string) $membership['agreed_price']);
            $remainingPaise = Money::maxZero($agreedPaise - $paidPaise);

            if ($remainingPaise <= 0) {
                throw new InvalidArgumentException('This membership has no remaining balance.');
            }

            $amountPaise = $requestedAmount !== null && $requestedAmount !== ''
                ? Money::toCents($requestedAmount)
                : $remainingPaise;

            if ($amountPaise <= 0 || $amountPaise > $remainingPaise) {
                throw new InvalidArgumentException(
                    'Invalid payment amount. Remaining balance is ' . Money::fromCents($remainingPaise) . '.'
                );
            }

            // Razorpay minimum order is 100 paise (INR 1.00)
            if ($amountPaise < 100) {
                throw new InvalidArgumentException('Minimum online payment amount is 1.00.');
            }

            return [
                'amount_paise' => $amountPaise,
                'currency' => strtoupper((string) ($membership['currency_code'] ?? 'INR')),
                'gym_name' => (string) $membership['gym_name'],
                'plan_name' => (string) $membership['plan_name_snapshot'],
                'member_name' => trim($membership['first_name'] . ' ' . ($membership['last_name'] ?? '')),
                'member_email' => (string) ($membership['email'] ?? ''),
                'member_phone' => (string) ($membership['phone'] ?? ''),
            ];
        });

        // Call Razorpay Orders API over TLS
        $receiptRef = 'GF-' . $gymId . '-' . $membershipId . '-' . bin2hex(random_bytes(3));
        $payload = json_encode([
            'amount' => $orderData['amount_paise'],
            'currency' => $orderData['currency'],
            'receipt' => $receiptRef,
            'notes' => [
                'gym_id' => (string) $gymId,
                'member_id' => (string) $memberId,
                'membership_id' => (string) $membershipId,
            ],
        ]);

        $ch = curl_init(self::API_ORDERS_URL);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $payload,
            CURLOPT_USERPWD => $creds['key_id'] . ':' . $creds['key_secret'],
            CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
            CURLOPT_TIMEOUT => 15,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
        ]);
        $response = curl_exec($ch);
        $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlErr = curl_error($ch);
        curl_close($ch);

        if ($response === false || $httpCode < 200 || $httpCode >= 300) {
            Logger::error('Razorpay order creation failed', [
                'gym_id' => $gymId,
                'http_code' => $httpCode,
                'error' => $curlErr,
            ]);
            throw new RuntimeException('Unable to initiate Razorpay order. Please verify your API credentials.');
        }

        $decoded = json_decode($response, true);
        $rzpOrderId = (string) ($decoded['id'] ?? '');
        if ($rzpOrderId === '') {
            throw new RuntimeException('Invalid response from Razorpay Orders API.');
        }

        Database::query(
            "INSERT INTO `razorpay_orders` (`gym_id`, `member_id`, `membership_id`, `initiated_by_user_id`, `razorpay_order_id`, `amount_paise`, `currency`, `status`, `created_at`)
             VALUES (:g, :m, :ms, :u, :oid, :amt, :cur, 'created', NOW())",
            [
                ':g' => $gymId,
                ':m' => $memberId,
                ':ms' => $membershipId,
                ':u' => $actorUserId ?: null,
                ':oid' => $rzpOrderId,
                ':amt' => $orderData['amount_paise'],
                ':cur' => $orderData['currency'],
            ]
        );

        return [
            'order_id' => $rzpOrderId,
            'amount_paise' => $orderData['amount_paise'],
            'currency' => $orderData['currency'],
            'key_id' => $creds['key_id'],
            'name' => $orderData['gym_name'],
            'description' => $orderData['plan_name'] . ' Membership Fee',
            'prefill' => [
                'name' => $orderData['member_name'],
                'email' => $orderData['member_email'],
                'contact' => $orderData['member_phone'],
            ],
        ];
    }

    /**
     * Verify Razorpay checkout signature and atomically record official payment.
     */
    public static function verifyAndRecordPayment(
        int $gymId,
        int $memberId,
        int $actorUserId,
        string $orderId,
        string $paymentId,
        string $signature
    ): int {
        $creds = self::getCredentials($gymId);
        if (!$creds['enabled']) {
            throw new RuntimeException('Razorpay is not enabled for this gym.');
        }

        if (!self::verifyPaymentSignature($orderId, $paymentId, $signature, $creds['key_secret'])) {
            Logger::security('Razorpay signature verification failed', [
                'gym_id' => $gymId,
                'member_id' => $memberId,
                'order_id' => $orderId,
                'payment_id' => $paymentId,
            ]);
            throw new InvalidArgumentException('Payment signature verification failed.');
        }

        $order = Database::fetchOne(
            "SELECT * FROM `razorpay_orders` WHERE `razorpay_order_id` = :oid AND `gym_id` = :g AND `member_id` = :m LIMIT 1",
            [':oid' => $orderId, ':g' => $gymId, ':m' => $memberId]
        );

        if (!$order) {
            throw new InvalidArgumentException('Razorpay order not found for this member.');
        }

        if ($order['status'] === 'paid' && !empty($order['payment_id'])) {
            return (int) $order['payment_id'];
        }

        $officialPaymentId = BillingService::recordPayment($gymId, $actorUserId, [
            'member_id' => $memberId,
            'membership_id' => (int) $order['membership_id'],
            'amount' => Money::fromCents((int) $order['amount_paise']),
            'payment_method' => 'upi',
            'payment_date' => date('Y-m-d'),
            'reference_number' => $paymentId,
            'idempotency_key' => 'rzp_' . $paymentId,
            'notes' => "Online Razorpay Payment (Order: {$orderId})",
        ]);

        Database::query(
            "UPDATE `razorpay_orders` SET `status` = 'paid', `razorpay_payment_id` = :pid, `payment_id` = :official, `paid_at` = NOW()
             WHERE `id` = :id AND `gym_id` = :g",
            [
                ':pid' => $paymentId,
                ':official' => $officialPaymentId,
                ':id' => (int) $order['id'],
                ':g' => $gymId,
            ]
        );

        return $officialPaymentId;
    }
}

