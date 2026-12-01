<?php

$mysqli = require __DIR__ . '/../config/db.php';

// 1. Get the unique seasons for the dropdown
$result = $mysqli->query("SELECT kausi FROM kaudet ORDER BY kausi DESC");
$dates = array_column($result->fetch_all(MYSQLI_NUM), 0);

// 2. See which one was picked (if any)
$selected = $_GET['date'] ?? '';

// 3. Get the info for that season
$rows = [];
if ($selected !== '') {
    $stmt = $mysqli->prepare("SELECT * FROM kaudet WHERE Kausi = ?");
    $stmt->bind_param("s", $selected);
    $stmt->execute();
    $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salibandy - Tilastot</title>
    <link rel="stylesheet" href="../css/header.css">
    <link rel="stylesheet" href="../css/page-layout.css">
    <link rel="stylesheet" href="../css/Tilastot.css">

</head>

<body>
  
<div class="app-shell">
    <?php include __DIR__ . '/../components/navbar.php'; ?>
    <?php include __DIR__ . '/../components/header.php'; ?>
  
    <main>

<div id="TilastotMain">
    
    <div id="KaudetStyle">
        <h2> Valitse Kausi </h2>

<form method="get">

    <input type="hidden" name="otsikko" value="<?= htmlspecialchars($_GET['otsikko'] ?? '') ?>">

    <select name="date" onchange="this.form.submit()">
        <option value="">-- Kaudet --</option>
        <?php foreach ($dates as $d): ?>
            <option value="<?= htmlspecialchars($d) ?>"
                <?= $d === $selected ? 'selected' : '' ?>>
                <?= htmlspecialchars($d) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <noscript><button type="submit">Show</button></noscript>
</form>

<?php if ($selected !== ''): ?>
    <table border="1">
        <?php foreach ($rows as $row): ?>
            <tr>
                <?php foreach ($row as $value): ?>
                    <td hidden><?= htmlspecialchars($value) ?></td>
                <?php endforeach; ?>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>

    </div>
</div>

    


<script src="../js/script.js"></script>


    </main>
</div>
</body>
</html>