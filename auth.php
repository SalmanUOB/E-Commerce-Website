<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function require_role(array $allowed): void {
    if (empty($_SESSION['user']) || empty($_SESSION['category'])
        || !in_array($_SESSION['category'], $allowed, true)) {
        http_response_code(403);
        exit('Access denied. Please sign in with an authorized account.');
    }
}
