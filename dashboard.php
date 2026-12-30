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
$message = null;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $deleteId = (int) $_POST['delete_id'];
    if ($vault->delete($userId, $deleteId)) {
        $message = 'Įrašas pašalintas.';
    } else {
        $error = 'Nepavyko pašalinti įrašo.';
    }
}

$entries = $vault->listByUser($userId, $vaultKey);

require __DIR__ . '/views/dashboard.php';