<?php

declare(strict_types=1);

function start_admin_session(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
}

function is_admin_authenticated(): bool
{
    start_admin_session();
    return !empty($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

function require_admin_auth(): void
{
    if (!is_admin_authenticated()) {
        header('Location: ad_login.php?error=auth_required');
        exit();
    }
}
