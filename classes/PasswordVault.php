<?php

declare(strict_types=1);

require_once __DIR__ . '/Encryptor.php';

class PasswordVault
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    public function add(int $userId, string $vaultKey, string $title, string $plainPassword): array
    {
        $title = trim($title);
        if ($title === '' || mb_strlen($title) > 120) {
            return ['ok' => false, 'error' => 'Pavadinimas turi būti nuo 1 iki 120 simbolių.'];
        }
        if ($plainPassword === '') {
            return ['ok' => false, 'error' => 'Slaptažodis negali būti tuščias.'];
        }

        $encryptedPassword = Encryptor::encrypt($plainPassword, $vaultKey);

        $stmt = $this->pdo->prepare(
            'INSERT INTO passwords (user_id, title, encrypted_password) VALUES (:user_id, :title, :enc_pass)'
        );
        $stmt->execute([
            'user_id'  => $userId,
            'title'    => $title,
            'enc_pass' => $encryptedPassword,
        ]);

        return ['ok' => true, 'id' => (int) $this->pdo->lastInsertId()];
    }

    public function listByUser(int $userId, string $vaultKey): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, title, encrypted_password, created_at FROM passwords WHERE user_id = :user_id ORDER BY id DESC'
        );
        $stmt->execute(['user_id' => $userId]);
        $rows = $stmt->fetchAll();

        $result = [];
        foreach ($rows as $row) {
            try {
                $password = Encryptor::decrypt((string) $row['encrypted_password'], $vaultKey);
                $decryptError = null;
            } catch (Throwable) {
                $password = null;
                $decryptError = 'Nepavyko iššifruoti';
            }

            $result[] = [
                'id'                 => (int) $row['id'],
                'title'              => (string) $row['title'],
                'encrypted_password' => (string) $row['encrypted_password'],
                'password'           => $password,
                'decrypt_error'      => $decryptError,
                'created_at'         => (string) $row['created_at'],
            ];
        }

        return $result;
    }

    public function delete(int $userId, int $passwordId): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM passwords WHERE id = :id AND user_id = :user_id');
        $stmt->execute([
            'id'      => $passwordId,
            'user_id' => $userId,
        ]);

        return $stmt->rowCount() > 0;
    }
}