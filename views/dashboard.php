<!DOCTYPE html>
<html lang="lt">
<head>
    <meta charset="UTF-8">
    <title>Slaptažodžių saugykla</title>
</head>
<body>
    <h2>Slaptažodžių saugykla</h2>
    <p>
        Vartotojas: <strong><?= htmlspecialchars($_SESSION['user']['username']) ?></strong> |
        <a href="generator.php">Generatorius</a> |
        <a href="add_password.php">Pridėti įrašą</a> |
        <a href="change_password.php">Keisti slaptažodį</a> |
        <a href="logout.php">Atsijungti</a>
    </p>

    <?php if ($message !== null): ?><p style="color:green;"><?= htmlspecialchars($message) ?></p><?php endif; ?>
    <?php if ($error !== null): ?><p style="color:red;"><?= htmlspecialchars($error) ?></p><?php endif; ?>

    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Pavadinimas</th>
                <th>Slaptažodis</th>
                <th>Užšifruotas (AES)</th>
                <th>Sukurta</th>
                <th>Veiksmas</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($entries)): ?>
                <tr><td colspan="6">Įrašų dar nėra.</td></tr>
            <?php else: ?>
                <?php foreach ($entries as $entry): ?>
                    <tr>
                        <td><?= $entry['id'] ?></td>
                        <td><?= htmlspecialchars($entry['title']) ?></td>
                        <td><?= $entry['password'] !== null ? htmlspecialchars($entry['password']) : htmlspecialchars((string) $entry['decrypt_error']) ?></td>
                        <td style="max-width:220px;word-break:break-all;"><?= htmlspecialchars($entry['encrypted_password']) ?></td>
                        <td><?= htmlspecialchars($entry['created_at']) ?></td>
                        <td>
                            <form method="POST" onsubmit="return confirm('Šalinti įrašą?');">
                                <input type="hidden" name="delete_id" value="<?= $entry['id'] ?>">
                                <button type="submit">Šalinti</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>