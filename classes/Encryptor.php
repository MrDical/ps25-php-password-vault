<?php

declare(strict_types=1);

class Encryptor
{
    private const CIPHER = 'AES-256-CBC';

    public static function generateVaultKey(int $length = 32): string
    {
        return bin2hex(random_bytes(max(16, intdiv($length, 2))));
    }

    public static function encrypt(string $plainText, string $secret): string
    {
        $key = hash('sha256', $secret, true);
        $ivLength = openssl_cipher_iv_length(self::CIPHER);
        $iv = random_bytes($ivLength);

        $cipherText = openssl_encrypt($plainText, self::CIPHER, $key, OPENSSL_RAW_DATA, $iv);
        if ($cipherText === false) {
            throw new RuntimeException('Encryption failed.');
        }

        return base64_encode($iv . $cipherText);
    }

    public static function decrypt(string $payload, string $secret): string
    {
        $raw = base64_decode($payload, true);
        if ($raw === false) {
            throw new RuntimeException('Invalid encrypted payload.');
        }

        $key = hash('sha256', $secret, true);
        $ivLength = openssl_cipher_iv_length(self::CIPHER);
        if (strlen($raw) <= $ivLength) {
            throw new RuntimeException('Encrypted payload is too short.');
        }

        $iv = substr($raw, 0, $ivLength);
        $cipherText = substr($raw, $ivLength);

        $plainText = openssl_decrypt($cipherText, self::CIPHER, $key, OPENSSL_RAW_DATA, $iv);
        if ($plainText === false) {
            throw new RuntimeException('Decryption failed.');
        }

        return $plainText;
    }

    public static function reEncryptKey(string $encryptedKey, string $oldPassword, string $newPassword): string
    {
        $vaultKey = self::decrypt($encryptedKey, $oldPassword);
        return self::encrypt($vaultKey, $newPassword);
    }
}