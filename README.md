# PHP OOP Password Generator & Vault

Exam project (PS25, Šiaulių valstybinė kolegija).

## Stage 1 (Current)
- Project skeleton and `.gitignore`
- MySQL schema (`users`, `passwords`)
- PDO `Database` wrapper
- `Encryptor` class (`AES-256-CBC` with random IV, key derivation, re-encryption helper)