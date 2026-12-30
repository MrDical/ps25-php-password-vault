<!DOCTYPE html>
<html lang="lt">
<head>
    <meta charset="UTF-8">
    <title>Slaptažodžio keitimas</title>
</head>
<body>
    <h2>Prisijungimo slaptažodžio keitimas</h2>
    <p>
        <a href="dashboard.php">Į saugyklą</a> |
        <a href="logout.php">Atsijungti</a>
    </p>

    <?php if ($error !== null): ?><p style="color:red;"><?= htmlspecialchars($error) ?></p><?php endif; ?>
    <?php if ($success !== null): ?><p style="color:green;"><?= htmlspecialchars($success) ?></p><?php endif; ?>

    <form method="POST">
        <label>Dabartinis slaptažodis: <input type="password" name="old_password" required></label><br><br>
        <label>Naujas slaptažodis: <input type="password" name="new_password" required></label><br><br>
        <button type="submit">Keisti ir peršifruoti raktą</button>
    </form>
</body>
</html>