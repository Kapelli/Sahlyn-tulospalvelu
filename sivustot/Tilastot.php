<?php

$mysqli = require __DIR__ . '/../config/db.php';

  $Kausivuosi = 'SELECT kausi FROM kaudet';

$pageTitle = 'Tilastot';
$stylesBasePath = htmlspecialchars($assetBasePath ?? '../', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tilastot</title>
    <base href="<?= $stylesBasePath ?>sivustot/">
    <link rel="stylesheet" href="../css/header.css">
    <link rel="stylesheet" href="../css/page-layout.css">
    <style>
  
</style>
</head>

<body>
  
<div class="app-shell">
    <?php include __DIR__ . '/../components/navbar.php'; ?>
    <?php include __DIR__ . '/../components/header.php'; ?>
  
    <main>
    


<script src="../js/script.js">


</script>


</main>
</div>
</body>
</html>