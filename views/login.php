<!DOCTYPE html>
<html lang="lt">
<head>
    <meta charset="UTF-8">
    <title>Prisijungimas</title>
</head>
<body>
    <h2>Prisijungimas</h2>
    <?php if (!empty($error)): ?><p style="color:red;"><?= htmlspecialchars($error) ?></p><?php endif; ?>
    <form method="POST">
        <label>Vartotojo vardas: <input type="text" name="username" required></label><br><br>
        <label>Slaptažodis: <input type="password" name="password" required></label><br><br>
        <button type="submit">Prisijungti</button>
    </form>
    <p><a href="register.php">Registruotis</a></p>
</body>
</html>