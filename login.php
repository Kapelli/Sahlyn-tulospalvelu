<?php
// session.php tiedosto sisältää session_start() ja CSRF-suojauksen funktiot.
require_once __DIR__ . "/Evaste/session.php";
// db.php sisältää tietokantayhteyden luomisen ja palauttaa $db muuttujan, jota käytetään tietokantakyselyissä.
$db = require __DIR__ . "/database/db.php";

// $error muuttujaa käytetään virheilmoitusten näyttämiseen kirjautumislomakkeessa.
$error = "";
// Roolit ja niiden vastaavat arvot tietokannassa.
$databaseRoles = [
    "admin" => 0,
    "pelaaja" => 1,
];
// roleRedirects määrittää, mille sivulle käyttäjä ohjataan roolinsa perusteella kirjautumisen yhteydessä.
$roleRedirects = [
    "admin" => "/Sahlyn-tulospalvelu/sivustot/pelaajat.php?otsikko=Pelaajat",
    "pelaaja" => "/Sahlyn-tulospalvelu/sivustot/Tilastot.php?otsikko=Tilastot",
];
// Jos käyttäjä on jo kirjautunut sisään, ohjataan hänet suoraan roolinsa mukaiselle sivulle.
$currentRole = $_SESSION["rooli"] ?? "";
if (is_string($currentRole) && isset($roleRedirects[$currentRole])) {
    header("Location: " . $roleRedirects[$currentRole]);
    exit;
}
// Tarkistetaan, onko lomake lähetetty POST-menetelmällä.
// csrfIsValid tarkistaa, onko CSRF-tunniste (token) voimassa. Tokenin tarkoitus on suojata lomakkeet CSRF-hyökkäyksiltä.
// Jos tunniste ei ole voimassa, palautetaan 403 -virhekoodi ja lopetetaan suoritus ja näytetään virheilmoitus.
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!csrfIsValid("login", $_POST["token"] ?? null)) {
        http_response_code(403);
        exit("Toiminto ei ole sallittu.");
    }
// Tarkistetaan, että rooli ja salasana on asetettu ja että ne ovat merkkijonoja.
// Jos rooli on määritelty tietokannassa ja salasana on merkkijono, suoritetaan tietokantakysely, joka hakee käyttäjän salasanan tietokannasta.
    $rooli = $_POST["rooli"] ?? "";
    $password = $_POST["password"] ?? "";
    if (is_string($rooli) && isset($databaseRoles[$rooli]) && is_string($password)) {
        $result = $db->execute_query(
            "SELECT salasana FROM kayttajat WHERE rooli = ?",
            [$databaseRoles[$rooli]]
        );
// Kun tietokantakysely on suoritettu, tarkistetaan jokainen palautettu käyttäjätili.
// Generoidaan uusi istuntotunnus (session ID) ja asetetaan $_SESSION["rooli"] käyttäjän rooliksi, jos salasana vastaa tietokannassa olevaa hash-arvoa.
// Jos rooli ja salasana eivät täsmää, asetetaan virheilmoitus, joka näytetään kirjautumislomakkeessa.
// Jos rooli ja salasana täsmäävät, käyttäjä ohjataan roolinsa mukaiselle sivulle.
        while ($account = $result->fetch_assoc()) {
            if (is_string($account["salasana"] ?? null) && password_verify($password, $account["salasana"])) {
                session_regenerate_id(true);
                $_SESSION["rooli"] = $rooli;
                header("Location: " . $roleRedirects[$rooli]);
                exit;
            }
        }
    }

    $error = "Virheellinen rooli tai salasana.";
}
?>

<!doctype html>
<html lang="fi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sählykerhon tulospalvelu</title>
    <link rel="stylesheet" href="css/page-layout.css">
    <link rel="stylesheet" href="css/login.css">
    <link rel="icon" type="image/x-icon" href="assets/favicon/favicon.ico">
</head>
<body class="login-page">
    <?php
    $navbarBasePath = '';
    include __DIR__ . '/components/navbar.php';
    ?>

    <main class="login-area">
        <section class="login-card" aria-labelledby="login-title">
            <h1 class="banner">
                <span>SALIBANDY</span>
            </h1>

            <h2 id="login-title">Kirjaudu sisään</h2>

            <form method="post" action="login.php">
                <input type="hidden" name="token" value="<?= htmlspecialchars(csrfToken("login"), ENT_QUOTES, "UTF-8") ?>">
                <label class="sr-only" for="user-type">Käyttäjätyyppi</label>
                <select id="user-type" name="rooli" aria-label="Käyttäjätyyppi" required>
                    <option value="pelaaja">Peruskäyttäjä</option>
                    <option value="admin">Ylläpitäjä</option>
                </select>

                <label class="sr-only" for="password">Salasana</label>
                <input id="password" name="password" type="password" placeholder="Salasana" autocomplete="current-password" required autofocus>

                <button type="submit">Kirjaudu sisään</button>
                <a class="forgot-link" href="reset.php">Forgot your password?</a>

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