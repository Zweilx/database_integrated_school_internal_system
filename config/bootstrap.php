<?php

declare(strict_types=1);

date_default_timezone_set('Asia/Jakarta');

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start([
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax',
        'use_strict_mode' => true,
    ]);
}

define('BASE_PATH', dirname(__DIR__));
define('APP_NAME', 'Sistem Pendataan Sekolah');
define('UPLOAD_PATH', BASE_PATH . '/uploads');
define('TINDAK_LANJUT_UPLOAD_PATH', UPLOAD_PATH . '/tindak_lanjut');
define('LOG_PATH', BASE_PATH . '/logs');

$scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
$baseUrl = preg_replace('#/(auth|pages|modules)/[^/]+$#', '', $scriptName);
$baseUrl = preg_replace('#/index\.php$#', '', $baseUrl ?? '');
$baseUrl = rtrim((string) $baseUrl, '/');
define('APP_BASE_URL', $baseUrl);

require_once __DIR__ . '/connection.php';
require_once BASE_PATH . '/includes/helpers.php';
require_once BASE_PATH . '/includes/flash.php';
require_once BASE_PATH . '/includes/csrf.php';
require_once BASE_PATH . '/includes/logger.php';
require_once BASE_PATH . '/includes/permissions.php';
require_once BASE_PATH . '/includes/auth.php';
require_once BASE_PATH . '/includes/master_config.php';
