<?php
    require_once 'session.php';
// hashattu salasana, joka on asetettu ympäristömuuttujassa SALASANA_HASH
    $passwordHash = getenv("SALASANA_HASH");
// Virheviesti, joka näytetään mikäli salasana on väärin
    $error = "";

    if ($_SERVER['REQUEST_METHOD'] === "POST") {
        $password = $_POST["password"] ?? "";
// Jos salasana on oikein, aloitetaan istunto ja lähetetään käyttäjä index.php-sivulle. Muuten näytetään virheviesti.
        if ($passwordHash && password_verify($password, $passwordHash)) {
            session_regenerate_id(true);
            $_SESSION['kirjautunut'] = true;
            $_SESSION["rooli"] = "pelaaja"; // Asetetaan rooli "pelaaja" istuntoon

        header("Location: index.php");
        exit;

    } else {
// Jos salasana on väärin, näytetään virheviesti ja tyhjennetään salasana-kenttä.
        $error = "Virheellinen salasana.";

    }
}
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#eef2ed">
    <title>Sählykerhon tulospalvelu</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <main>
            <h1>Olet kirjautunut sisään.</h1>
            <p class="description">Salasana oli oikein.</p>
            <form method="post">
                <button class="logout" type="submit" name="logout" value="1">Kirjaudu ulos</button>
            </form>
            <h1>Sählykerhon tulospalvelu</h1>
            <p class="description">Kirjoita salasana jatkaaksesi.</p>
            <form method="post">
                <label for="password">Salasana</label>
                <input id="password" name="password" type="password" autocomplete="current-password" required autofocus>
                <button type="submit">Continue</button>
            </form>
    </main>
</body>
</html>