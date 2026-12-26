<?php

declare(strict_types=1);

require_once __DIR__ . '/classes/Encryptor.php';

$sampleKey = Encryptor::generateVaultKey(32);
$encryptedKey = Encryptor::encrypt($sampleKey, 'TestPassword123!');
$decryptedKey = Encryptor::decrypt($encryptedKey, 'TestPassword123!');
$reEncryptedKey = Encryptor::reEncryptKey($encryptedKey, 'TestPassword123!', 'NewPassword456!');
$decryptedAfterChange = Encryptor::decrypt($reEncryptedKey, 'NewPassword456!');

header('Content-Type: text/plain; charset=utf-8');
echo "Stage 1: OOP Password Vault skeleton OK\n";
echo "Key match after decrypt: " . ($sampleKey === $decryptedKey ? 'YES' : 'NO') . "\n";
echo "Key preserved after password change: " . ($sampleKey === $decryptedAfterChange ? 'YES' : 'NO') . "\n";