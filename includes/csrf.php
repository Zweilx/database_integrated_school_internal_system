<?php

declare(strict_types=1);

function csrf_token(): string
{
    if (!isset($_SESSION['_csrf_token'])) {
        $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['_csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): bool
{
    $token = $_POST['_csrf'] ?? '';

    return is_string($token) && hash_equals(csrf_token(), $token);
}

function require_csrf(): void
{
    if (!verify_csrf()) {
        flash('error', 'Token keamanan tidak valid. Silakan ulangi tindakan Anda.');
        redirect_to(back_url());
    }
}
