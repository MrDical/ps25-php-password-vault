<?php

declare(strict_types=1);

require_once __DIR__ . '/config/bootstrap.php';

$error = null;
$success = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = (string) ($_POST['username'] ?? '');
    $password = (string) ($_POST['password'] ?? '');

    $result = $userService->register($username, $password);
    if ($result['ok']) {
        $success = 'Registracija sėkminga. Dabar galite prisijungti.';
    } else {
        $error = $result['error'];
    }
}

require __DIR__ . '/views/register.php';