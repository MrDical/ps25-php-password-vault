<?php

declare(strict_types=1);

require_once __DIR__ . '/config/bootstrap.php';

if (empty($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

$error = null;
$success = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $oldPassword = (string) ($_POST['old_password'] ?? '');
    $newPassword = (string) ($_POST['new_password'] ?? '');
    $userId = (int) $_SESSION['user']['id'];

    $result = $userService->changePassword($userId, $oldPassword, $newPassword);
    if ($result['ok']) {
        $refreshed = $userService->login((string) $_SESSION['user']['username'], $newPassword);
        if ($refreshed !== null) {
            $_SESSION['user'] = $refreshed;
        }
        $success = 'Slaptažodis pakeistas, raktas sėkmingai peršifruotas.';
    } else {
        $error = $result['error'];
    }
}

require __DIR__ . '/views/change_password.php';