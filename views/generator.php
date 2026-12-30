<!DOCTYPE html>
<html lang="lt">
<head>
    <meta charset="UTF-8">
    <title>Slaptažodžių generatorius</title>
</head>
<body>
    <h2>Slaptažodžių generatorius</h2>
    <p>
        Vartotojas: <strong><?= htmlspecialchars($_SESSION['user']['username']) ?></strong> |
        <a href="index.php">Į pradžią</a> |
        <a href="logout.php">Atsijungti</a>
    </p>

    <?php if ($error !== null): ?>
        <p style="color:red;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST">
        <label>Bendras ilgis: <input type="number" name="length" min="4" max="64" value="<?= $length ?>" required></label><br><br>
        <label>Mažosios raidės: <input type="number" name="lowercase" min="0" max="64" value="<?= $lowercase ?>" required></label><br><br>
        <label>Didžiosios raidės: <input type="number" name="uppercase" min="0" max="64" value="<?= $uppercase ?>" required></label><br><br>
        <label>Skaičiai: <input type="number" name="numbers" min="0" max="64" value="<?= $numbers ?>" required></label><br><br>
        <label>Specialūs simboliai: <input type="number" name="specials" min="0" max="64" value="<?= $specials ?>" required></label><br><br>
        <button type="submit">Generuoti</button>
    </form>

    <?php if ($generatedPassword !== null): ?>
        <h3>Sugeneruotas slaptažodis:</h3>
        <input type="text" readonly value="<?= htmlspecialchars($generatedPassword) ?>" style="width:320px;">
        <form method="POST" action="add_password.php" style="margin-top:10px;">
            <input type="hidden" name="prefill_password" value="<?= htmlspecialchars($generatedPassword) ?>">
            <button type="submit">Perkelti į saugyklą</button>
        </form>
    <?php endif; ?>
</body>
</html>