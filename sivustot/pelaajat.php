<?php
$pageTitle = 'Pelaajat';
require_once __DIR__ . "/../Evaste/session.php";

// Estää pääsyn sivulle, jos käyttäjä ei ole admin-roolissa. Jos käyttäjä ei ole admin, palautetaan 403 -virhekoodi ja lopetetaan suoritus.
if (($_SESSION["rooli"] ?? "") !== "admin") {
    http_response_code(403);
    exit("Pääsy estetty.");
}
require __DIR__ . '/../functions/pelaajat.php';
$basePath = htmlspecialchars($assetBasePath ?? '../', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<!doctype html>
<html lang="fi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">

    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></title>

    <link rel="stylesheet" href="<?= $basePath ?>css/header.css">
    <link rel="stylesheet" href="<?= $basePath ?>css/page-layout.css">
    <link rel="stylesheet" href="<?= $basePath ?>css/pelaajat.css">
    <link rel="stylesheet" href="<?= $basePath ?>css/asetukset.css">
    <link rel="icon" type="image/x-icon" href="../assets/favicon/favicon.ico">

    <script src="<?= $basePath ?>js/asetukset.js" defer></script>
</head>
<body>
    <div class="app-shell">

        <?php $navbarBasePath = $basePath; ?>
        <?php include __DIR__ . '/../components/header.php'; ?>
        <?php include __DIR__ . '/../components/navbar.php'; ?>

        <main class="players">

            <section class="players__panel" aria-label="Pelipäivän kokoonpanot">

                <!-- Pelin päivämäärä -->
                <div class="players__date">
                    <label>Pelin aloitus</label>

                    <span>
                        <?= date('d.m.Y', strtotime($peli['paivamaara'])) ?>
                    </span>
                </div>

                <!-- Virheilmoitus -->
                <?php if (!empty($error)): ?>

                    <p class="players__error" role="alert">
                        <?= htmlspecialchars($error, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
                    </p>

                <?php endif; ?>

                <?php $canStartGame = count($tiimi) === 2; ?>
                <div class="players__teams">

                    <?php foreach ($tiimi as $team): ?>

                        <?php
                        $teamId = (int) $team['id'];

                        $teamPlayers = getPlayersByTeam(
                            $settingsDb,
                            $teamId,
                            $peliId
                        );
                        $teamPlayerCount = count($teamPlayers);
                        $canStartGame = $canStartGame && $teamPlayerCount >= MIN_PLAYERS_PER_TEAM;
                        $canRemovePlayer = $peliStatus === 0 || $teamPlayerCount > MIN_PLAYERS_PER_TEAM;
                        ?>

                        <section
                            class="players__team players__team--<?= $teamId ?>"
                            aria-labelledby="team-<?= $teamId ?>">

                            <div class="players__team-header">

                                <h2 id="team-<?= $teamId ?>">

                                    <img class="app-icon"
                                        src="<?= $basePath ?>assets/lucide/shirt.svg"
                                        alt="">

                                    <?= htmlspecialchars($team['nimi'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>

                                </h2>

                                <!-- Lisää pelaaja -painike -->
                                <?php if ($canEditLineup): ?>

                                    <button type="button"
                                        class="players__add"
                                        data-settings-open="add-player-<?= $teamId ?>">

                                        <img class="app-icon"
                                            src="<?= $basePath ?>assets/lucide/user-plus.svg"
                                            alt="">

                                        Lisää pelaaja

                                    </button>

                                <?php endif; ?>

                            </div>

                            <!-- Tiimin pelaajat -->
                            <div class="players__roster settings__scroll-list" tabindex="0" role="region" aria-labelledby="team-<?= $teamId ?>">
                                <?php if (empty($teamPlayers)): ?>

                                    <div class="players__row players__row--empty">
                                        <span>Ei pelaajia.</span>
                                    </div>

                                <?php else: ?>

                                    <?php foreach ($teamPlayers as $player): ?>

                                        <div class="players__row">

                                            <span>
                                                <?= htmlspecialchars($player['nimi'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
                                            </span>

                                            <!-- Poista pelaaja -->
                                            <?php if ($canEditLineup): ?>

                                                <form method="post">
                                                    <input type="hidden" name="token" value="<?= htmlspecialchars(csrfToken('pelaajat'), ENT_QUOTES, 'UTF-8') ?>">

                                                    <input type="hidden"
                                                        name="player_id"
                                                        value="<?= (int) $player['id'] ?>">

                                                    <input type="hidden"
                                                        name="team_id"
                                                        value="<?= $teamId ?>">

                                                    <button type="submit"
                                                        class="players__remove"
                                                        name="action"
                                                        value="remove-player-from-team"
                                                        <?= $canRemovePlayer ? '' : 'disabled' ?>>

                                                        Poista

                                                    </button>

                                                </form>

                                            <?php endif; ?>

                                        </div>

                                    <?php endforeach; ?>

                                <?php endif; ?>
                            </div>

                            <!-- Lisää pelaaja -dialogi -->
                            <?php if ($canEditLineup): ?>

                                <?php ob_start(); ?>

                                <div class="settings__dialog-body players__dialog-roster" tabindex="0" role="region" aria-label="Valittavissa olevat pelaajat">

                                    <?php if (empty($allPlayers)): ?>

                                        <p>Ei vapaita pelaajia.</p>

                                    <?php else: ?>

                                        <?php foreach ($allPlayers as $player): ?>

                                            <form method="post"
                                                class="settings__dialog-row">
                                                <input type="hidden" name="token" value="<?= htmlspecialchars(csrfToken('pelaajat'), ENT_QUOTES, 'UTF-8') ?>">

                                                <input type="hidden"
                                                    name="player_id"
                                                    value="<?= (int) $player['id'] ?>">

                                                <input type="hidden"
                                                    name="team_id"
                                                    value="<?= $teamId ?>">

                                                <span>
                                                    <?= htmlspecialchars($player['nimi'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
                                                </span>

                                                <button type="submit"
                                                    class="players__add"
                                                    name="action"
                                                    value="add-player-to-team">

                                                    +

                                                </button>

                                            </form>

                                        <?php endforeach; ?>

                                    <?php endif; ?>

                                </div>

                                <?php
                                $dialogContent = ob_get_clean();
                                $dialogId = 'add-player-' . $teamId;
                                $dialogTitle = 'Lisää pelaaja';
                                $dialogCloseLabel = 'Sulje';

                                require __DIR__ . '/../components/dialog.php';
                                ?>

                            <?php endif; ?>

                        </section>

                    <?php endforeach; ?>

                </div>

                <!-- Pelin aloittaminen -->
                <?php if ($peliStatus === 0): ?>

                    <form method="post">
                        <input type="hidden" name="token" value="<?= htmlspecialchars(csrfToken('pelaajat'), ENT_QUOTES, 'UTF-8') ?>">

                        <button type="submit"
                            class="players__start"
                            name="action"
                            value="start-game"
                            <?= $canStartGame ? '' : 'disabled' ?>>

                            <img class="app-icon"
                                src="<?= $basePath ?>assets/lucide/play.svg"
                                alt="">

                            Aloita

                        </button>

                        <?php if (!$canStartGame): ?>
                            <p class="players__start-hint">Lisää vähintään yksi pelaaja kumpaankin joukkueeseen.</p>
                        <?php endif; ?>

                    </form>

                <?php elseif ($peliStatus === 1): ?>

                    <p class="players__start-hint">Kesken pelin kummassakin joukkueessa pitää olla vähintään yksi pelaaja.</p>

                    <a href="<?= $basePath ?>index.php?page=pelitila&amp;id=<?= $peliId ?>" class="players__start">

                        <img class="app-icon"
                            src="<?= $basePath ?>assets/lucide/play.svg"
                            alt="">

                        Jatka peliä

                    </a>

                <?php else: ?>

                    <section class="players__finished" aria-labelledby="finished-game-title">
                        <h2 id="finished-game-title">Päivän peli on päättynyt</h2>
                        <a href="<?= $basePath ?>index.php?page=pelitila" class="players__start">Takaisin pelitilaan</a>
                    </section>

                <?php endif; ?>

            </section>

        </main>

    </div>

</body>
</html>
