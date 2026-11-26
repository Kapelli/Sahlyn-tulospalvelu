<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#eef2ed">
    <title><?= $isAuthenticated ? 'Olet kirjautunut sisään' : 'Salasana vaaditaan' ?></title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <main>
        <?php if ($isAuthenticated): ?>
            <h1>Olet kirjautunut sisään.</h1>
            <p class="description">Salasana oli oikein.</p>
            <form method="post">
                <button class="logout" type="submit" name="logout" value="1">Kirjaudu ulos</button>
            </form>
        <?php else: ?>
            <h1>Sählykerhon tulospalvelu</h1>
            <p class="description">Kirjoita salasana jatkaaksesi.</p>
            <form method="post">
                <label for="password">Salasana</label>
                <input id="password" name="password" type="password" autocomplete="current-password" required autofocus>
                <button type="submit">Continue</button>
                <?php if ($errorMessage !== ''): ?>
                    <p class="warning" role="alert"><?= htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8') ?></p>
                <?php endif; ?>
            </form>
        <?php endif; ?>
    </main>
</body>
</html>