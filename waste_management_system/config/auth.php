<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/database.php';
require_once __DIR__ . '/language.php';

function requireLogin() {

    if (!isset($_SESSION['user_id'])) {
        header("Location: ../auth/login.php");
        exit;
    }

}

function requireRole($role) {
    requireLogin();

    if ($_SESSION['role'] !== $role) {
        http_response_code(403);
        exit("Access denied. You are not authorized.");
    }
}

function generateCSRFToken() {

    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];

}

function verifyCSRFToken() {

    return isset($_POST['csrf_token'], $_SESSION['csrf_token'])
        && hash_equals(
            $_SESSION['csrf_token'],
            $_POST['csrf_token']
        );

}

?>
