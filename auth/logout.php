<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/bootstrap.php';

logout_user();
session_start([
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax',
    'use_strict_mode' => true,
]);
flash('success', 'Anda telah logout.');
redirect_to(app_url('auth/login.php'));
