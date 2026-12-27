<?php

declare(strict_types=1);

require_once __DIR__ . '/Encryptor.php';

class User
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    public function register(string $username, string $plainPassword): array
    {
        $username = trim($username);
        if (mb_strlen($username) < 3 || mb_strlen($username) > 64) {
            return ['ok' => false, 'error' => 'Prisijungimo vardas turi būti nuo 3 iki 64 simbolių.'];
        }
        if (strlen($plainPassword) < 6) {
            return ['ok' => false, 'error' => 'Slaptažodis turi būti bent 6 simbolių.'];
        }

        $stmt = $this->pdo->prepare('SELECT id FROM users WHERE username = :username LIMIT 1');
        $stmt->execute(['username' => $username]);
        if ($stmt->fetch()) {
            return ['ok' => false, 'error' => 'Toks vartotojas jau egzistuoja.'];
        }

        $passwordHash = password_hash($plainPassword, PASSWORD_DEFAULT);
        $vaultKey = Encryptor::generateVaultKey(32);
        $encryptedKey = Encryptor::encrypt($vaultKey, $plainPassword);

        $insert = $this->pdo->prepare(
            'INSERT INTO users (username, password_hash, encrypted_key) VALUES (:username, :hash, :enc_key)'
        );
        $insert->execute([
            'username' => $username,
            'hash'     => $passwordHash,
            'enc_key'  => $encryptedKey,
        ]);

        return ['ok' => true, 'user_id' => (int) $this->pdo->lastInsertId()];
    }

    public function login(string $username, string $plainPassword): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, username, password_hash, encrypted_key FROM users WHERE username = :username LIMIT 1'
        );
        $stmt->execute(['username' => trim($username)]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($plainPassword, $user['password_hash'])) {
            return null;
        }

        try {
            $vaultKey = Encryptor::decrypt($user['encrypted_key'], $plainPassword);
        } catch (Throwable) {
            return null;
        }

        return [
            'id'        => (int) $user['id'],
            'username'  => (string) $user['username'],
            'vault_key' => $vaultKey,
        ];
    }

    public function changePassword(int $userId, string $oldPassword, string $newPassword): array
    {
        if (strlen($newPassword) < 6) {
            return ['ok' => false, 'error' => 'Naujas slaptažodis turi būti bent 6 simbolių.'];
        }

        $stmt = $this->pdo->prepare('SELECT password_hash, encrypted_key FROM users WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $userId]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($oldPassword, $user['password_hash'])) {
            return ['ok' => false, 'error' => 'Neteisingas dabartinis slaptažodis.'];
        }

        try {
            $reEncryptedKey = Encryptor::reEncryptKey($user['encrypted_key'], $oldPassword, $newPassword);
        } catch (Throwable) {
            return ['ok' => false, 'error' => 'Nepavyko peršifruoti rakto.'];
        }

        $newHash = password_hash($newPassword, PASSWORD_DEFAULT);
        $update = $this->pdo->prepare(
            'UPDATE users SET password_hash = :hash, encrypted_key = :enc_key WHERE id = :id'
        );
        $update->execute([
            'hash'    => $newHash,
            'enc_key' => $reEncryptedKey,
            'id'      => $userId,
        ]);

        return ['ok' => true];
    }
}