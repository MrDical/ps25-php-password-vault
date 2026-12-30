# PHP OOP Password Generator & Vault

Exam project (PS25, Šiaulių valstybinė kolegija).

## Features
- User registration and login (`password_hash` / `password_verify`)
- Unique 32-char vault key per user, encrypted with AES-256-CBC using user's password
- Password generator class (`PasswordGenerator`) with configurable length and character classes
- Encrypted password vault (`PasswordVault`) with add, list/decrypt, and delete
- Login password change with vault key re-encryption (`Encryptor::reEncryptKey`)

## Project Structure
- `classes/` — `Database`, `Encryptor`, `User`, `PasswordGenerator`, `PasswordVault`
- `views/` — `login`, `register`, `generator`, `dashboard`, `add_password`, `change_password`
- `database/schema.sql` — MySQL schema
- `database/dump.sql` — MySQL database dump

## Stages
1. Skeleton, `.gitignore`, MySQL schema, `Database`, `Encryptor`
2. `User` class, auth flows, encrypted vault key handling
3. `PasswordGenerator` class and generator UI
4. `PasswordVault`, dashboard CRUD, password change with key re-encryption
5. Database dump, documentation, and final report