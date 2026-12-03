<?php

require_once __DIR__ . "/Evaste/session.php";

$config = require __DIR__ . "/config/config.php";

$error = "";

if (in_array($_SESSION["rooli"] ?? "", ["pelaaja", "admin"], true)) {
    header("Location: index.php");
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
        header("Location: index.php");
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
    <main>
        <h1>Sählykerhon tulospalvelu</h1>
        <p class="kuvaus">Kirjoita salasana jatkaaksesi.</p>
        <form method="post" action="login.php">
            <label for="password">Salasana</label>
            <input id="password" name="password" type="password" autocomplete="current-password" required autofocus>
            <button type="submit">Kirjaudu sisään</button>
            <?php if ($error !== ""): ?>
                <p class="warning" role="alert">
                    <?php echo htmlspecialchars($error, ENT_QUOTES, "UTF-8"); ?>
                </p>
            <?php endif; ?>
        </form>
    </main>
</body>
</html>