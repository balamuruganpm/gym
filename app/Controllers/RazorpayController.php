<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Services\Database;
use App\Services\RazorpayService;
use App\Services\Session;
use App\Services\TenantContext;

class RazorpayController extends Controller
{
    /**
     * Member Portal: Create server-validated Razorpay order (JSON).
     */
    public function portalCreateOrder(): void
    {
        header('Content-Type: application/json; charset=utf-8');
        try {
            $gymId = TenantContext::getGymId();
            $userId = (int) (Session::get('user.id') ?? Session::get('user')['id'] ?? 0);
            $member = Database::fetchOne(
                "SELECT `id` FROM `members` WHERE `user_id` = :u AND `gym_id` = :g LIMIT 1",
                [':u' => $userId, ':g' => $gymId]
            );
            if (!$member) {
                http_response_code(403);
                echo json_encode(['error' => 'Member profile not linked.']);
                return;
            }

            $membershipId = (int) ($_POST['membership_id'] ?? 0);
            $amount = isset($_POST['amount']) && $_POST['amount'] !== '' ? (string) $_POST['amount'] : null;

            $order = RazorpayService::createOrder($gymId, (int) $member['id'], $membershipId, $userId, $amount);
            echo json_encode(['success' => true, 'order' => $order]);
        } catch (\Throwable $e) {
            http_response_code(400);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }

    /**
     * Member Portal: Verify Razorpay HMAC signature and record payment.
     */
    public function portalVerify(): void
    {
        header('Content-Type: application/json; charset=utf-8');
        try {
            $gymId = TenantContext::getGymId();
            $userId = (int) (Session::get('user.id') ?? Session::get('user')['id'] ?? 0);
            $member = Database::fetchOne(
                "SELECT `id` FROM `members` WHERE `user_id` = :u AND `gym_id` = :g LIMIT 1",
                [':u' => $userId, ':g' => $gymId]
            );
            if (!$member) {
                http_response_code(403);
                echo json_encode(['error' => 'Member profile not linked.']);
                return;
            }

            $orderId = trim((string) ($_POST['razorpay_order_id'] ?? ''));
            $paymentId = trim((string) ($_POST['razorpay_payment_id'] ?? ''));
            $signature = trim((string) ($_POST['razorpay_signature'] ?? ''));

            $officialId = RazorpayService::verifyAndRecordPayment(
                $gymId,
                (int) $member['id'],
                $userId,
                $orderId,
                $paymentId,
                $signature
            );

            echo json_encode([
                'success' => true,
                'payment_id' => $officialId,
                'redirect' => url("portal/receipts/{$officialId}"),
            ]);
        } catch (\Throwable $e) {
            http_response_code(400);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }

    /**
     * Owner / Staff: Create Razorpay order to receive online payment for a member.
     */
    public function staffCreateOrder(): void
    {
        header('Content-Type: application/json; charset=utf-8');
        try {
            $gymId = TenantContext::getGymId();
            $userId = (int) (Session::get('user.id') ?? Session::get('user')['id'] ?? 0);
            $memberId = (int) ($_POST['member_id'] ?? 0);
            $membershipId = (int) ($_POST['membership_id'] ?? 0);
            $amount = isset($_POST['amount']) && $_POST['amount'] !== '' ? (string) $_POST['amount'] : null;

            $order = RazorpayService::createOrder($gymId, $memberId, $membershipId, $userId, $amount);
            echo json_encode(['success' => true, 'order' => $order]);
        } catch (\Throwable $e) {
            http_response_code(400);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }

    /**
     * Owner / Staff: Verify Razorpay HMAC signature and record received payment.
     */
    public function staffVerify(): void
    {
        header('Content-Type: application/json; charset=utf-8');
        try {
            $gymId = TenantContext::getGymId();
            $userId = (int) (Session::get('user.id') ?? Session::get('user')['id'] ?? 0);
            $memberId = (int) ($_POST['member_id'] ?? 0);
            $orderId = trim((string) ($_POST['razorpay_order_id'] ?? ''));
            $paymentId = trim((string) ($_POST['razorpay_payment_id'] ?? ''));
            $signature = trim((string) ($_POST['razorpay_signature'] ?? ''));

            $officialId = RazorpayService::verifyAndRecordPayment(
                $gymId,
                $memberId,
                $userId,
                $orderId,
                $paymentId,
                $signature
            );

            echo json_encode([
                'success' => true,
                'payment_id' => $officialId,
                'redirect' => url("payments/{$officialId}/receipt"),
            ]);
        } catch (\Throwable $e) {
            http_response_code(400);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }
}

