<?php

declare(strict_types=1);

require_once __DIR__ . '/config/bootstrap.php';

header('Content-Type: text/plain; charset=utf-8');

if (empty($_SESSION['user'])) {
    echo "Guest mode. Go to /login.php or /register.php\n";
    exit;
}

echo "Logged in as: " . $_SESSION['user']['username'] . "\n";
echo "Vault key loaded (length): " . strlen($_SESSION['user']['vault_key']) . "\n";