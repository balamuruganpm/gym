<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Controllers\AuthController;
use App\Services\Session;

class GuestMiddleware implements MiddlewareInterface
{
    public function handle(array $params = []): bool
    {
        Session::start();
        $user = Session::get('user');

        if ($user) {
            $role = (string) (Session::get('user_role') ?? ($user['role'] ?? 'owner'));
            $target = ltrim(AuthController::resolveRoleRedirect($role), '/');
            header('Location: ' . url($target));
            exit;
        }

        return true;
    }
}
