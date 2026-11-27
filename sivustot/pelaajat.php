<?php
$pageTitle = 'Pelaajat';
$stylesBasePath = htmlspecialchars($assetBasePath ?? '../', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<!doctype html>
<html lang="fi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></title>
    <base href="<?= $stylesBasePath ?>sivustot/">
    <link rel="stylesheet" href="../css/header.css">
    <link rel="stylesheet" href="../css/page-layout.css">
</head>
<body>
    <div class="app-shell">
        <?php include __DIR__ . '/../components/navbar.php'; ?>
        <?php include __DIR__ . '/../components/header.php'; ?>
        <main>
            <!-- Pelaajasivun sisältö lisätään tähän. -->
        </main>
    </div>
</body>
</html>
