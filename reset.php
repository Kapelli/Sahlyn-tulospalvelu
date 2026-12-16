<?php

require_once __DIR__ . "/Evaste/session.php";

$db = require __DIR__ . "/database/db.php";
$appConfig = require __DIR__ . "/config/config.php";

$db->execute_query(
    "CREATE TABLE IF NOT EXISTS password_reset_tokens (
        id INT NOT NULL AUTO_INCREMENT,
        kayttaja_id INT NOT NULL,
        token_hash CHAR(64) NOT NULL,
        expires_at DATETIME NOT NULL,
        used_at DATETIME NULL DEFAULT NULL,
        created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        UNIQUE KEY uq_password_reset_token_hash (token_hash),
        KEY idx_password_reset_user (kayttaja_id),
        FOREIGN KEY (kayttaja_id) REFERENCES kayttajat (id) ON DELETE CASCADE
    ) ENGINE=InnoDB"
);
// HUOM! Tämä luo taulun vain, jos sitä ei ole jo olemassa. Jos tietokannassa on useampi kuin yksi ylläpitäjätili, salasanan palautusviestiä ei lähetetä.
$error = "";
$notice = "";
$token = is_string($_GET["token"] ?? null) ? $_GET["token"] : "";
$resetUserId = null;

if ($token !== "") {
    $tokenHash = hash("sha256", $token);
    $reset = $db->execute_query(
        "SELECT kayttaja_id FROM password_reset_tokens
         WHERE token_hash = ? AND used_at IS NULL AND expires_at > UTC_TIMESTAMP()",
        [$tokenHash]
    )->fetch_assoc();
    $resetUserId = $reset ? (int) $reset["kayttaja_id"] : null;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"] ?? "";

    if ($action === "request") {
        if (!csrfIsValid("reset-request", $_POST["token"] ?? null)) {
            http_response_code(403);
            exit("Toiminto ei ole sallittu.");
        }

        $adminAccounts = $db->execute_query(
            "SELECT id, sahkoposti FROM kayttajat WHERE rooli = ?",
            [0]
        )->fetch_all(MYSQLI_ASSOC);

        if (count($adminAccounts) === 1) {
            $account = $adminAccounts[0];
            $email = (string) $account["sahkoposti"];
            $recentRequest = $db->execute_query(
                "SELECT id FROM password_reset_tokens
                 WHERE kayttaja_id = ? AND created_at > DATE_SUB(NOW(), INTERVAL 5 MINUTE)
                 LIMIT 1",
                [(int) $account["id"]]
            )->fetch_assoc();

            if (!$recentRequest) {
                $newToken = bin2hex(random_bytes(32));
                $tokenHash = hash("sha256", $newToken);
                $expiresAt = (new DateTimeImmutable("now", new DateTimeZone("UTC")))
                    ->modify("+1 hour")
                    ->format("Y-m-d H:i:s");

                $db->execute_query(
                    "DELETE FROM password_reset_tokens
                     WHERE kayttaja_id = ? OR expires_at <= UTC_TIMESTAMP()",
                    [(int) $account["id"]]
                );
                $db->execute_query(
                    "INSERT INTO password_reset_tokens (kayttaja_id, token_hash, expires_at)
                     VALUES (?, ?, ?)",
                    [(int) $account["id"], $tokenHash, $expiresAt]
                );
                $emailSent = false;

                $appBaseUrl = is_array($appConfig) && is_string($appConfig["app_base_url"] ?? null)
                    ? rtrim($appConfig["app_base_url"], "/")
                    : "";
                $baseUrlParts = parse_url($appBaseUrl);
                $validBaseUrl = is_array($baseUrlParts)
                    && in_array($baseUrlParts["scheme"] ?? "", ["http", "https"], true)
                    && !empty($baseUrlParts["host"])
                    && !isset($baseUrlParts["query"])
                    && !isset($baseUrlParts["fragment"])
                    && !isset($baseUrlParts["user"])
                    && !isset($baseUrlParts["pass"]);

                if ($validBaseUrl) {
                    $resetUrl = $appBaseUrl . "/reset.php?token=" . rawurlencode($newToken);
                } else {
                    error_log("Salasanan palautusviestiä ei lähetetty: app_base_url puuttuu tai on virheellinen.");
                }

                $autoloadPath = __DIR__ . "/vendor/autoload.php";
                $mailConfigPath = __DIR__ . "/config/mail.php";

                if ($validBaseUrl && !is_file($autoloadPath)) {
                    error_log("Salasanan palautusviestiä ei lähetetty: Composer-riippuvuudet puuttuvat. Suorita composer install.");
                } elseif ($validBaseUrl && !is_file($mailConfigPath)) {
                    error_log("Salasanan palautusviestiä ei lähetetty: config/mail.php puuttuu. Kopioi config/mail.php.example ja määritä SMTP-asetukset.");
                } elseif ($validBaseUrl) {
                    require_once $autoloadPath;
                    $mailConfig = require $mailConfigPath;

                    if (
                        !is_array($mailConfig)
                        || empty($mailConfig["username"])
                        || empty($mailConfig["app_password"])
                        || empty($mailConfig["from_email"])
                        || empty($mailConfig["from_name"])
                    ) {
                        error_log("Salasanan palautusviestiä ei lähetetty: config/mail.php-tiedoston asetuksia puuttuu tai ne ovat virheellisiä.");
                    } else {
                        try {
                            $mailer = new \PHPMailer\PHPMailer\PHPMailer(true);
                            $mailer->isSMTP();
                            $mailer->Host = "smtp.gmail.com";
                            $mailer->SMTPAuth = true;
                            $mailer->Username = $mailConfig["username"];
                            $mailer->Password = str_replace(
                                [" ", "\t", "\r", "\n"],
                                "",
                                trim((string) $mailConfig["app_password"])
                            );
                            $mailer->SMTPSecure = \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
                            $mailer->Port = 587;
                            $mailer->CharSet = "UTF-8";
                            $mailer->setFrom($mailConfig["from_email"], $mailConfig["from_name"]);
                            $mailer->addAddress($email);
                            $mailer->Subject = "Salasanan nollaus";
                            $mailer->Body = "Vaihda salasanasi tunnin kuluessa tästä linkistä:\n\n" . $resetUrl;
                            $emailSent = $mailer->send();
                            if (!$emailSent) {
                                error_log("Salasanan palautusviestin lähetys epäonnistui: PHPMailer ei vahvistanut viestin lähettämistä.");
                            }
                        } catch (\PHPMailer\PHPMailer\Exception $exception) {
                            error_log("Salasanan palautusviestin lähetys epäonnistui: " . $exception->getMessage());
                        }
                    }
                }

                if (!$emailSent) {
                    $db->execute_query(
                        "DELETE FROM password_reset_tokens WHERE token_hash = ?",
                        [$tokenHash]
                    );
                }
            }
        } elseif (count($adminAccounts) > 1) {
            error_log("Salasanan palautusviestiä ei lähetetty: tietokannassa on useampi kuin yksi ylläpitäjätili.");
        } else {
            error_log("Salasanan palautusviestiä ei lähetetty: tietokannasta ei löytynyt ylläpitäjätiliä.");
        }

        $notice = "Jos ylläpitäjän tili löytyy, nollauslinkki lähetetään siihen liitettyyn sähköpostiin.";
    } elseif ($action === "reset") {
        if (!csrfIsValid("reset-password", $_POST["csrf"] ?? null)) {
            http_response_code(403);
            exit("Toiminto ei ole sallittu.");
        }

        $submittedToken = is_string($_POST["token"] ?? null) ? $_POST["token"] : "";
        $token = $submittedToken;
        $password = $_POST["password"] ?? "";
        $confirmation = $_POST["confirmation"] ?? "";

        if (!is_string($password) || $password !== $confirmation) {
            $error = "Salasanat eivät täsmää.";
        } elseif (preg_match('/[\p{Z}\s]/u', $password) !== 0) {
            $error = "Salasana ei saa sisältää välilyöntejä tai muita tyhjemerkkejä.";
        } elseif (strlen($password) < 8 || strlen($password) > 72 || str_contains($password, "\0")) {
            $error = "Salasanan pituuden on oltava 8–72 tavua.";
        } else {
            $tokenHash = hash("sha256", $submittedToken);
            $reset = $db->execute_query(
                "SELECT kayttaja_id FROM password_reset_tokens
                 WHERE token_hash = ? AND used_at IS NULL AND expires_at > UTC_TIMESTAMP()",
                [$tokenHash]
            )->fetch_assoc();

            if (!$reset) {
                $error = "Nollauslinkki on vanhentunut tai jo käytetty.";
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $userId = (int) $reset["kayttaja_id"];

                $db->begin_transaction();
                try {
                    $db->execute_query("UPDATE kayttajat SET salasana = ? WHERE id = ?", [$hash, $userId]);
                    $db->execute_query(
                        "UPDATE password_reset_tokens SET used_at = NOW() WHERE kayttaja_id = ?",
                        [$userId]
                    );
                    $db->commit();
                } catch (Throwable $exception) {
                    $db->rollback();
                    throw $exception;
                }

                header("Location: login.php");
                exit;
            }
        }
    } else {
        http_response_code(403);
        exit("Toiminto ei ole sallittu.");
    }
}
?>

<!doctype html>
<html lang="fi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Unohtunut salasana</title>
    <link rel="stylesheet" href="css/login.css">
</head>
<body>
    <main class="login-area">
        <section class="login-card" aria-labelledby="reset-title">
            <h1 class="banner"><span>SALIBANDY</span></h1>
            <h2 id="reset-title"><?= $token !== "" ? "Vaihda salasana" : "Unohtunut salasana" ?></h2>

            <?php if ($token !== "" && $resetUserId === null): ?>
                <p class="warning" role="alert">Nollauslinkki on vanhentunut tai jo käytetty.</p>
                <a class="forgot-link" href="reset.php">Pyydä uusi linkki</a>
            <?php elseif ($token !== ""): ?>
                <form method="post" action="reset.php?token=<?= urlencode($token) ?>">
                    <input type="hidden" name="action" value="reset">
                    <input type="hidden" name="token" value="<?= htmlspecialchars($token, ENT_QUOTES, "UTF-8") ?>">
                    <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrfToken("reset-password"), ENT_QUOTES, "UTF-8") ?>">
                    <div class="reset-password-fields">
                        <label class="sr-only" for="password">Uusi salasana</label>
                        <input id="password" name="password" type="password" placeholder="Uusi salasana" minlength="8" maxlength="72" autocomplete="new-password" required autofocus>
                        <label class="sr-only" for="confirmation">Vahvista salasana</label>
                        <input id="confirmation" name="confirmation" type="password" placeholder="Vahvista salasana" minlength="8" maxlength="72" autocomplete="new-password" required>
                    </div>
                    <button type="submit">Vaihda salasana</button>
                    <a class="forgot-link" href="login.php">Takaisin kirjautumiseen</a>
                </form>
            <?php else: ?>
                <form method="post" action="reset.php">
                    <input type="hidden" name="action" value="request">
                    <input type="hidden" name="token" value="<?= htmlspecialchars(csrfToken("reset-request"), ENT_QUOTES, "UTF-8") ?>">
                    <button type="submit">Lähetä ylläpitäjälle nollauslinkki</button>
                    <a class="forgot-link" href="login.php">Takaisin kirjautumiseen</a>
                </form>
            <?php endif; ?>

            <?php if ($notice !== ""): ?>
                <p class="notice" role="status"><?= htmlspecialchars($notice, ENT_QUOTES, "UTF-8") ?></p>
            <?php endif; ?>
            <?php if ($error !== ""): ?>
                <p class="warning" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?></p>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>
