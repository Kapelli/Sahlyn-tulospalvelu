<?php
$pageTitle = 'Pelaajat';
?>
<!doctype html>
<html lang="fi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></title>
    <link rel="stylesheet" href="<?= $assetBasePath ?? '../' ?>css/header.css">
</head>
<body>
    <?php require __DIR__ . '/../components/header.php'; ?>
    <main>
        <!-- Pelaajasivun sisältö lisätään tähän. -->
    </main>
</body>
</html>
