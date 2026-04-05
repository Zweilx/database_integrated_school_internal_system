<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    fwrite(STDERR, "Script ini hanya boleh dijalankan melalui CLI.\n");
    exit(1);
}

$pdo = new PDO(
    'mysql:host=127.0.0.1;port=3306;dbname=sistem_pendataan_sekolah;charset=utf8mb4',
    'root',
    '',
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]
);

$password = 'Sekolah123!';
$hash = password_hash($password, PASSWORD_DEFAULT);
$usernames = ['kepsek', 'manajemen', 'guru1', '24001'];

$statement = $pdo->prepare('UPDATE users SET password_hash = ? WHERE username = ?');

foreach ($usernames as $username) {
    $statement->execute([$hash, $username]);
    echo "Password reset: {$username} => {$password}" . PHP_EOL;
}

echo PHP_EOL . "Semua akun demo sekarang memakai password: {$password}" . PHP_EOL;
