<?php

require_once __DIR__ . "/Evaste/session.php";

$config = require __DIR__ . "/config/config.php";

$error = "";

if (in_array($_SESSION["rooli"] ?? "", ["pelaaja", "admin"], true)) {
    header("Location: sivustot/pelaajat.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $password = $_POST["password"] ?? "";
    $rooli = null;

    if (is_string($password)) {
        if (password_verify($password, $config["admin_hash"])) {
            $rooli = "admin";
        } elseif (password_verify($password, $config["pelaaja_hash"])) {
            $rooli = "pelaaja";
        }
    }

    if ($rooli !== null) {
        session_regenerate_id(true);
        $_SESSION["rooli"] = $rooli;
        header("Location: sivustot/pelaajat.php");
        exit;
    } else {
        $error = "Virheellinen salasana.";
    }
}
?>

<!doctype html>
<html lang="fi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sählykerhon tulospalvelu</title>
    <link rel="stylesheet" href="css/login.css">
</head>
<body>
    <aside class="sidebar" aria-label="Sivupalkki">
        <span>SALIBANDY</span>
    </aside>

    <main class="login-area">
        <section class="login-card" aria-labelledby="login-title">
            <h1 class="banner">
                <span>SALIBANDY</span>
            </h1>

            <h2 id="login-title">Kirjaudu sisään</h2>

            <form method="post" action="login.php">
                <label class="sr-only" for="user-type">Käyttäjätyyppi</label>
                <select id="user-type" name="rooli" aria-label="Käyttäjätyyppi">
                    <option value="pelaaja">Peruskäyttäjä</option>
                    <option value="admin">Ylläpitäjä</option>
                </select>

                <label class="sr-only" for="password">Salasana</label>
                <input id="password" name="password" type="password" placeholder="Salasana" autocomplete="current-password" required autofocus>

                <button type="submit">Kirjaudu sisään</button>

                <?php if ($error !== ""): ?>
                    <p class="warning" role="alert">
                        <?php echo htmlspecialchars($error, ENT_QUOTES, "UTF-8"); ?>
                    </p>
                <?php endif; ?>
            </form>
        </section>
    </main>
</body>
</html>