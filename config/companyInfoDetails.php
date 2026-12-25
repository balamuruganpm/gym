<?php

declare(strict_types=1);

/**
 * Single-Gym White-Label & Deployment Configuration.
 *
 * Edit this file to deploy this exact G7 Gym OS codebase for a new gym client:
 * - Brand name, short mark, logo, gym name, owner name, domain, contact info
 * - Single operational `gym_id` in the database
 * - Backup login, log prefix, and backup filename prefix
 */
return [
    // Single Operational Gym ID in `gyms` table (0 = auto-resolve active gym; set > 0 to lock to one gym ID)
    'gym_id' => (int) ($_ENV['OPERATIONAL_GYM_ID'] ?? 0),

    // White-Label Platform / Brand Identity
    'brand_name' => 'G7 Gym OS',
    'brand_short' => 'G7',
    'logo_path' => '', // Optional relative path inside public/assets/ (e.g. 'images/logo.png')

    // Client Gym & Owner Defaults
    'gym_name' => 'A2D gym',
    'owner_name' => 'Gym Owner',
    'domain_url' => $_ENV['APP_URL'] ?? 'http://localhost/Projects%20All/per/gym',
    'support_email' => 'contact@a2dgym.test',
    'support_phone' => '+91 98400 12345',
    'address' => 'Anna Nagar, Chennai',

    // Localization & Currency
    'currency_symbol' => '₹',
    'currency_code' => 'INR',
    'timezone' => 'Asia/Kolkata',

    // Operations, Backup & Logging Identifiers
    'backup_login_email' => 'supreme@gymflow.local',
    'log_prefix' => 'g7gym',
    'backup_prefix' => 'gym-premium',
];
