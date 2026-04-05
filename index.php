<?php

declare(strict_types=1);

require_once __DIR__ . '/config/bootstrap.php';

require_auth();

$page = request_string('page', 'dashboard');

$routes = [
    'dashboard' => ['file' => BASE_PATH . '/pages/dashboard.php', 'roles' => [ROLE_KEPALA_SEKOLAH, ROLE_MANAJEMEN, ROLE_GURU, ROLE_SISWA]],
    'users' => ['file' => BASE_PATH . '/modules/users.php', 'roles' => [ROLE_KEPALA_SEKOLAH, ROLE_MANAJEMEN]],
    'guru' => ['file' => BASE_PATH . '/modules/guru.php', 'roles' => [ROLE_KEPALA_SEKOLAH, ROLE_MANAJEMEN]],
    'siswa' => ['file' => BASE_PATH . '/modules/siswa.php', 'roles' => [ROLE_KEPALA_SEKOLAH, ROLE_MANAJEMEN, ROLE_GURU, ROLE_SISWA]],
    'masters' => ['file' => BASE_PATH . '/modules/masters.php', 'roles' => [ROLE_KEPALA_SEKOLAH, ROLE_MANAJEMEN]],
    'pelanggaran' => ['file' => BASE_PATH . '/modules/pelanggaran.php', 'roles' => [ROLE_KEPALA_SEKOLAH, ROLE_MANAJEMEN, ROLE_GURU, ROLE_SISWA]],
    'tindak_lanjut' => ['file' => BASE_PATH . '/modules/tindak_lanjut.php', 'roles' => [ROLE_KEPALA_SEKOLAH, ROLE_MANAJEMEN, ROLE_GURU, ROLE_SISWA]],
    'keputusan' => ['file' => BASE_PATH . '/modules/keputusan.php', 'roles' => [ROLE_KEPALA_SEKOLAH, ROLE_MANAJEMEN, ROLE_GURU, ROLE_SISWA]],
    'surat' => ['file' => BASE_PATH . '/modules/surat.php', 'roles' => [ROLE_KEPALA_SEKOLAH, ROLE_MANAJEMEN, ROLE_GURU, ROLE_SISWA]],
    'logs' => ['file' => BASE_PATH . '/modules/logs.php', 'roles' => [ROLE_KEPALA_SEKOLAH, ROLE_MANAJEMEN]],
];

if (!isset($routes[$page])) {
    include BASE_PATH . '/pages/not_found.php';
    return;
}

$route = $routes[$page];

if (!in_array((string) current_role(), $route['roles'], true)) {
    include BASE_PATH . '/pages/forbidden.php';
    return;
}

include $route['file'];
