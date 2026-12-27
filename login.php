<?php

declare(strict_types=1);

require_once __DIR__ . '/config/bootstrap.php';

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = (string) ($_POST['username'] ?? '');
    $password = (string) ($_POST['password'] ?? '');

    $user = $userService->login($username, $password);
    if ($user !== null) {
        session_regenerate_id(true);
        $_SESSION['user'] = $user;
        header('Location: index.php');
        exit;
    }

    $error = 'Neteisingas prisijungimo vardas arba slaptažodis.';
}

require __DIR__ . '/views/login.php';