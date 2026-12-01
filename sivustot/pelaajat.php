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
    <link rel="stylesheet" href="../css/pelaajat.css">
</head>
<body>
    <div class="app-shell players-shell">
        <?php include __DIR__ . '/../components/navbar.php'; ?>
        <?php include __DIR__ . '/../components/header.php'; ?>
        <main class="players">
            <section class="players__panel" aria-label="Pelipäivän kokoonpanot">
                <div class="players__date">
                    <label for="match-day">Valitse pelipäivä</label>
                    <select id="match-day" name="peli" disabled>
                        <option value="">Valitse päivä</option>
                    </select>
                </div>
                <div class="players__teams">
                    <?php foreach (['red' => 'Punaiset', 'black' => 'Mustat'] as $team => $label): ?>
                        <section class="players__team players__team--<?= $team ?>" aria-labelledby="team-<?= $team ?>">
                            <div class="players__team-header">
                                <h2 id="team-<?= $team ?>"><?= $label ?></h2>
                                <button type="button" class="players__add" disabled>+ Lisää pelaaja</button>
                            </div>
                            <div class="players__row players__row--empty">
                                <span>Ei pelaajia.</span>
                                <button type="button" class="players__remove" aria-label="Poista pelaaja" disabled>
                                    <img src="../assets/pelaajat/poista.svg" width="44" height="44" alt="">
                                </button>
                            </div>
                        </section>
                    <?php endforeach; ?>
                </div>
                <button type="button" class="players__start" disabled>Aloita</button>
            </section>
        </main>
    </div>
</body>
</html>
