<?php

declare(strict_types=1);

require_once __DIR__ . '/config/bootstrap.php';
require_once __DIR__ . '/classes/PasswordGenerator.php';

if (empty($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

$length    = max(4, min(64, (int) ($_POST['length'] ?? 12)));
$lowercase = max(0, (int) ($_POST['lowercase'] ?? 3));
$uppercase = max(0, (int) ($_POST['uppercase'] ?? 3));
$numbers   = max(0, (int) ($_POST['numbers'] ?? 3));
$specials  = max(0, (int) ($_POST['specials'] ?? 3));

$generatedPassword = null;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $generator = new PasswordGenerator($length, $lowercase, $uppercase, $numbers, $specials);
        $generatedPassword = $generator->generate();
    } catch (Throwable $e) {
        $error = $e->getMessage();
    }
}

require __DIR__ . '/views/generator.php';