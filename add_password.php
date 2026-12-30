<?php

declare(strict_types=1);

require_once __DIR__ . '/config/bootstrap.php';
require_once __DIR__ . '/classes/PasswordVault.php';

if (empty($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

$vault = new PasswordVault($pdo);
$userId = (int) $_SESSION['user']['id'];
$vaultKey = (string) $_SESSION['user']['vault_key'];

$title = trim((string) ($_POST['title'] ?? ''));
$password = (string) ($_POST['prefill_password'] ?? ($_POST['password'] ?? ''));
$error = null;
$success = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_password'])) {
    $result = $vault->add($userId, $vaultKey, $title, $password);
    if ($result['ok']) {
        header('Location: dashboard.php');
        exit;
    }
    $error = $result['error'];
}

require __DIR__ . '/views/add_password.php';