<?php

require_once __DIR__ . "/Evaste/session.php";

$db = require __DIR__ . "/database/db.php";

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

$error = "";
$notice = "";
$token = is_string($_GET["token"] ?? null) ? $_GET["token"] : "";
$resetUserId = null;

if ($token !== "") {
    $tokenHash = hash("sha256", $token);
    $reset = $db->execute_query(
        "SELECT kayttaja_id FROM password_reset_tokens
         WHERE token_hash = ? AND used_at IS NULL AND expires_at > NOW()",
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

        $email = strtolower(trim((string) ($_POST["email"] ?? "")));
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $account = $db->execute_query(
                "SELECT id FROM kayttajat WHERE LOWER(sahkoposti) = ?",
                [$email]
            )->fetch_assoc();

            if ($account) {
                $newToken = bin2hex(random_bytes(32));
                $tokenHash = hash("sha256", $newToken);
                $expiresAt = (new DateTimeImmutable("+1 hour"))->format("Y-m-d H:i:s");

                $db->execute_query(
                    "DELETE FROM password_reset_tokens
                     WHERE kayttaja_id = ? OR expires_at <= NOW()",
                    [(int) $account["id"]]
                );
                $db->execute_query(
                    "INSERT INTO password_reset_tokens (kayttaja_id, token_hash, expires_at)
                     VALUES (?, ?, ?)",
                    [(int) $account["id"], $tokenHash, $expiresAt]
                );

                $scheme = (!empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off") ? "https" : "http";
                $host = $_SERVER["HTTP_HOST"] ?? "localhost";
                if (!preg_match('/\A[A-Za-z0-9.-]+(?::[0-9]{1,5})?\z/', $host)) {
                    $host = "localhost";
                }
                $basePath = rtrim(str_replace("\\", "/", dirname($_SERVER["SCRIPT_NAME"])), "/");
                $resetUrl = $scheme . "://" . $host . $basePath . "/reset.php?token=" . urlencode($newToken);

                mail(
                    $email,
                    "Salasanan nollaus",
                    "Vaihda salasanasi tunnin kuluessa tästä linkistä:\n\n" . $resetUrl,
                    "Content-Type: text/plain; charset=UTF-8\r\nX-Mailer: PHP/" . phpversion()
                );
            }
        }

        $notice = "Jos sähköposti kuuluu tiliin, nollauslinkki lähetetään siihen.";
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
        } elseif (strlen($password) < 8 || strlen($password) > 72 || str_contains($password, "\0")) {
            $error = "Salasanan pituuden on oltava 8–72 tavua.";
        } else {
            $tokenHash = hash("sha256", $submittedToken);
            $reset = $db->execute_query(
                "SELECT kayttaja_id FROM password_reset_tokens
                 WHERE token_hash = ? AND used_at IS NULL AND expires_at > NOW()",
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
    <link rel="stylesheet" href="css/page-layout.css">
    <link rel="stylesheet" href="css/login.css">
</head>
<body class="login-page">
    <?php
    $navbarBasePath = "";
    include __DIR__ . "/components/navbar.php";
    ?>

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
                    <label class="sr-only" for="password">Uusi salasana</label>
                    <input id="password" name="password" type="password" placeholder="Uusi salasana" minlength="8" maxlength="72" autocomplete="new-password" required autofocus>
                    <label class="sr-only" for="confirmation">Vahvista salasana</label>
                    <input id="confirmation" name="confirmation" type="password" placeholder="Vahvista salasana" minlength="8" maxlength="72" autocomplete="new-password" required>
                    <button type="submit">Vaihda salasana</button>
                    <a class="forgot-link" href="login.php">Takaisin kirjautumiseen</a>
                </form>
            <?php else: ?>
                <form method="post" action="reset.php">
                    <input type="hidden" name="action" value="request">
                    <input type="hidden" name="token" value="<?= htmlspecialchars(csrfToken("reset-request"), ENT_QUOTES, "UTF-8") ?>">
                    <label class="sr-only" for="email">Sähköposti</label>
                    <input id="email" name="email" type="email" placeholder="Sähköposti" maxlength="254" autocomplete="email" required autofocus>
                    <button type="submit">Lähetä nollauslinkki</button>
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
