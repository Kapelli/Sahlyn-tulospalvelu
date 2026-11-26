<?php
declare(strict_types=1);


$sessionCookieParams = session_get_cookie_params();
session_set_cookie_params([
    'lifetime' => 0,
    'path' => $sessionCookieParams['path'],
    'domain' => $sessionCookieParams['domain'],
    'secure' => $sessionCookieParams['secure'],
    'httponly' => $sessionCookieParams['httponly'],
    'samesite' => $sessionCookieParams['samesite'] ?? 'Lax',
]);
session_start();


$accessPasswordHash = '$2y$12$p9BX6di5aQHQTEIn5cKNYOx2FHi8ksVa7vP.vHgwfJyRM9r.sWFUS';
$errorMessage = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['logout'])) {
        $_SESSION = [];
        session_destroy();
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', [
                'expires' => time() - 42000,
                'path' => $params['path'],
                'domain' => $params['domain'],
                'secure' => $params['secure'],
                'httponly' => $params['httponly'],
                'samesite' => $params['samesite'] ?? 'Lax',
            ]);
        }
        header('Location: index.php');
        exit;
    }

    $submittedPassword = (string) ($_POST['password'] ?? '');

    if (password_verify($submittedPassword, $accessPasswordHash)) {
        session_regenerate_id(true);
        $_SESSION['authenticated'] = true;
        header('Location: index.php');
        exit;
    }

    $errorMessage = 'Salasana on väärä. Yritä uudelleen.';
}


$isAuthenticated = ($_SESSION['authenticated'] ?? false) === true;
?>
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