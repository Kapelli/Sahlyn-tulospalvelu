<?php
$pageTitle = 'Pelaajat';
require __DIR__ . '/../functions/pelaajat.php';
?>
<!doctype html>
<html lang="fi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></title>
    <link rel="stylesheet" href="../css/header.css">
    <link rel="stylesheet" href="../css/page-layout.css">
    <link rel="stylesheet" href="../css/pelaajat.css">
    <link rel="stylesheet" href="../css/asetukset.css">
     <script src="../js/asetukset.js" defer></script>
</head>
<body>
    <div class="app-shell players-shell">
        <?php include __DIR__ . '/../components/navbar.php'; ?>
        <?php include __DIR__ . '/../components/header.php'; ?>
        <main class="players">
            <section class="players__panel" aria-label="Pelipäivän kokoonpanot">
                <div class="players__date">
                    <label for="match-day">Pelin aloitus</label>

                </div>
                <div class="players__teams">
                    
                    <?php foreach (['red' => 'Punaiset', 'black' => 'Mustat'] as $team => $label): ?>
                        <section class="players__team players__team--<?= $team ?>" aria-labelledby="team-<?= $team ?>">
                            <div class="players__team-header">
                                <h2 id="team-<?= $team ?>">
                                    <img class="app-icon" src="../assets/lucide/shirt.svg" alt="">
                                    <?= $label ?>
                                </h2>
                                <button type="button" class="settings__primary" data-settings-open="add-player">
                                    <img class="app-icon" src="../assets/lucide/user-plus.svg" alt="">
                                    Lisää pelaaja
                                </button>
                            </div>
                            <?php?>
                              <?php if (empty($players)): ?>
                                <div class="players__row players__row--empty">
                                    <span>Ei pelaajia.</span>
                                </div>
                                <?php else: ?>  
                               
                    <?php foreach ($players as $player): ?>
                 <li>
    <?= htmlspecialchars($player['nimi'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>

    <button type="button" class="players__remove"
        aria-label="Poista pelaaja">
        <img src="../assets/pelaajat/poista.svg"
            width="44" height="44" alt="">
    </button>
</li>
                         <?php endforeach; ?>
                            <?php endif; ?>
                        </section>
                    <?php endforeach; ?>
                    <?php ob_start(); ?>
                <div class="settings__dialog-body">

                     <?php if (empty($players)): ?><p>Ei pelaajia.</p><?php endif; ?>
              <?php foreach ($players as $player): ?>
                        <div class="settings__row">
                            <span><?= htmlspecialchars($player['nimi'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></span>
                            <button type="button" class="settings__primary" data-settings-open="add-player">+</button>
                            <button type="button" data-settings-open="remove-<?= (int) $player['id'] ?>">Poista</button>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php
            // digalogin sisältö, otsikko ja sulkemispainikkeen teksti määritellään ennen dialog.php:n sisällyttämistä
            $dialogContent = ob_get_clean();
            $dialogId = 'add-player';
            $dialogTitle = 'Pelaajien hallinta';
            $dialogCloseLabel = 'Sulje';
            require __DIR__ . '/../components/dialog.php';
            ?>
            <!-- lisää pelaaja -dialogi -->
            <dialog class="settings__dialog" id="add-player" aria-labelledby="add-title">
                <div class="settings__dialog-header"><h2 id="add-title">Lisää pelaaja</h2><button type="button" data-settings-close>Sulje</button></div>
                <form method="post" class="settings__dialog-body">
                    <input type="hidden" name="token" value="<?= htmlspecialchars($_SESSION['asetukset_token'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
                    <label>Pelaajan nimi <input name="name" maxlength="100" autofocus required></label>
                    <button class="settings__primary" name="action" value="add-player">Tallenna</button>
                </form>
            </dialog>
            <!-- poista pelaaja -dialogi -->
            <?php foreach ($players as $player): $id = (int) $player['id']; ?>
                <dialog class="settings__dialog" id="remove-<?= $id ?>" aria-labelledby="remove-title-<?= $id ?>">
                    <div class="settings__dialog-header"><h2 id="remove-title-<?= $id ?>">Poista pelaaja</h2><button type="button" data-settings-close>Peruuta</button></div>
                    <form method="post" class="settings__dialog-body">
                        <input type="hidden" name="token" value="<?= htmlspecialchars($_SESSION['asetukset_token'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
                        <input type="hidden" name="id" value="<?= $id ?>">
                        <p><?= htmlspecialchars($player['nimi'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?> poistetaan pelipäivien joukkueista.</p>
                        <button class="settings__primary" name="action" value="remove-player">Poista pelaaja</button>
                    </form>
                </dialog>
            <?php endforeach; ?>
                </div>
                <button type="button" class="players__start" disabled>
                    <img class="app-icon" src="../assets/lucide/play.svg" alt="">
                    Aloita
                </button>
            </section>
        </main>
    </div>
    
</body>

</html>
