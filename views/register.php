<!DOCTYPE html>
<html lang="lt">
<head>
    <meta charset="UTF-8">
    <title>Registracija</title>
</head>
<body>
    <h2>Registracija</h2>
    <?php if (!empty($error)): ?><p style="color:red;"><?= htmlspecialchars($error) ?></p><?php endif; ?>
    <?php if (!empty($success)): ?><p style="color:green;"><?= htmlspecialchars($success) ?></p><?php endif; ?>
    <form method="POST">
        <label>Vartotojo vardas: <input type="text" name="username" required></label><br><br>
        <label>Slaptažodis: <input type="password" name="password" required></label><br><br>
        <button type="submit">Registruotis</button>
    </form>
    <p><a href="login.php">Prisijungti</a></p>
</body>
</html>