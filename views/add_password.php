<!DOCTYPE html>
<html lang="lt">
<head>
    <meta charset="UTF-8">
    <title>Pridėti slaptažodį</title>
</head>
<body>
    <h2>Pridėti naują slaptažodį</h2>
    <p>
        <a href="dashboard.php">Į saugyklą</a> |
        <a href="generator.php">Generatorius</a> |
        <a href="logout.php">Atsijungti</a>
    </p>

    <?php if ($error !== null): ?><p style="color:red;"><?= htmlspecialchars($error) ?></p><?php endif; ?>

    <form method="POST">
        <label>Pavadinimas (pvz. Gmail): <input type="text" name="title" value="<?= htmlspecialchars($title) ?>" required></label><br><br>
        <label>Slaptažodis: <input type="text" name="password" value="<?= htmlspecialchars($password) ?>" required></label><br><br>
        <button type="submit" name="save_password" value="1">Išsaugoti</button>
    </form>
</body>
</html>