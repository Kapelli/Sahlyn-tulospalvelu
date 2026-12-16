<?php
$pageTitle = 'Asetukset';
require_once __DIR__ . "/../Evaste/session.php";

if (($_SESSION["rooli"] ?? "") !== "admin") {
    http_response_code(403);
    exit("Pääsy estetty.");
}
require __DIR__ . '/../functions/asetukset.php';
$dayNames = [1 => 'Maanantai', 'Tiistai', 'Keskiviikko', 'Torstai', 'Perjantai', 'Lauantai', 'Sunnuntai'];
// Hae pelipäivien asetukset tietokannasta
$selectedDayNumbers = explode(',', $gameSettings['pelipaivat_lista'] ?? '');
$selectedDays = [];

// Käy läpi pelipäivien numerot ja lisää vastaavat nimet taulukkoon
foreach ($dayNames as $index => $day) {
    if (in_array((string) $index, $selectedDayNumbers, true)) {
        $selectedDays[] = $day;
    }
}
// Määritellään käyttäjäroolit
$roles = ['Pääkäyttäjä','Peruskäyttäjä'];
$adminCount = count(array_filter($settingsAccounts, static fn(array $account): bool => (int) $account['rooli'] === 0));
// Määritellään erän voittomaalimäärä
$winningGoals = (int) ($gameSettings['voittomaalit'] ?? 0);
?>
<!doctype html>
<html lang="fi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></title>
    <base href="<?= htmlspecialchars($assetBasePath ?? '../', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>sivustot/">
    <link rel="stylesheet" href="../css/header.css">
    <link rel="stylesheet" href="../css/page-layout.css">
    <link rel="stylesheet" href="../css/asetukset.css">
    <link rel="icon" type="image/x-icon" href="../assets/favicon/favicon.ico">
    <script src="../js/asetukset.js" defer></script>
</head>
<body>
    <div class="app-shell">
        <?php include __DIR__ . '/../components/header.php'; ?>
        <?php include __DIR__ . '/../components/navbar.php'; ?>
        <!-- asetukset -->
        <main class="settings">
            <?php if ($settingsNotice !== ''): ?>
                <p class="settings__notice <?= $settingsNoticeSuccess ? 'settings__notice--success' : 'settings__notice--error' ?>" role="status"><?= htmlspecialchars($settingsNotice, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
            <?php endif; ?>
            <?php if (!$settingsReady): ?>
                <p class="settings__notice" role="status">Pelin asetuksia ei ole alustettu tietokantaan.</p>
            <?php endif; ?>
            <!-- pelin asetukset -->
            <section aria-labelledby="game-settings-title">
                <h2 id="game-settings-title">Pelin asetukset</h2>
                <div class="settings__card settings__game">
                    <div>
                        <p class="settings__label">Erän voittomaalimäärä</p>
                        <button type="button" class="settings__select" data-settings-open="game-rules"
                            aria-label="Erän voittomaalimäärä, <?= $winningGoals ?: 'ei määritetty' ?>"
                            <?= $settingsReady ? '' : 'disabled' ?>>
                            <?= $winningGoals ?: '–' ?>
                        </button>
                        <small>Maaleja yhden erän voittamiseen.</small>
                    </div>
                    <!-- pelipäivät -->
                    <div>
                        <div class="settings__row">
                            <p class="settings__label">Pelipäivät</p>
                            <button type="button" class="settings__icon" data-settings-open="game-days" aria-label="Muokkaa pelipäiviä"
                                <?= $settingsReady ? '' : 'disabled' ?>>
                                <img src="../assets/asetukset/muokkaa.svg" width="21" height="21" alt="">
                            </button>
                        </div>
                        <p><?= htmlspecialchars(implode(', ', $selectedDays) ?: 'Ei valittuja pelipäiviä.', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
                    </div>
                </div>
            </section>
            <!-- käyttäjien hallinta -->
            <section class="settings__accounts" aria-labelledby="account-settings-title">
                <h2 id="account-settings-title">Käyttäjien hallinta</h2>
                <div class="settings__card settings__list settings__scroll-list" tabindex="0" role="region" aria-labelledby="account-settings-title">
                    <?php if (!$settingsAccounts): ?>
                        <p class="settings__empty">Ei käyttäjiä.</p>
                    <?php else: ?>
                        <div class="settings__list-row settings__list-heading">
                            <span>Nimi<span class="settings__mobile-role"> / Rooli</span></span>
                            <span class="settings__desktop-role">Rooli</span>
                            <span>Toiminnot</span>
                        </div>
                        <!-- käyttäjälistaus -->
                        <?php foreach ($settingsAccounts as $account): ?>
                            <div class="settings__list-row">
                                <div class="settings__account-identity"><strong><?= htmlspecialchars($roles[(int) $account['rooli']] ?? 'Tuntematon rooli', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></strong>
                                    <small><?= htmlspecialchars($roles[(int) $account['rooli']] ?? 'Tuntematon rooli', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></small>
                                </div>
                                <button type="button" class="settings__icon" data-settings-open="user-<?= (int) $account['id'] ?>"
                                    aria-label="Muokkaa käyttäjää <?= htmlspecialchars($account['rooli'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
                                    <img src="../assets/asetukset/muokkaa.svg" width="21" height="21" alt="">
                                </button>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </section>
            <!-- pelaajien hallinta -->
            <section class="settings__players" aria-labelledby="players-settings-title">
                <div class="settings__row settings__section-heading">
                    <h2 id="players-settings-title">Pelaajien hallinta</h2>
                    <button type="button" class="settings__primary" data-settings-open="add-player">
                        <img class="app-icon" src="../assets/lucide/user-plus.svg" alt="">
                        Lisää pelaaja
                    </button>
                </div>
                <!-- pelaajien lista -->
                <div class="settings__card settings__list settings__scroll-list" tabindex="0" role="region" aria-labelledby="players-settings-title">
                    <?php if (!$settingsPlayers): ?>
                        <p class="settings__empty">Ei pelaajia.</p>
                    <?php else: ?>
                        <div class="settings__list-row settings__list-heading">
                            <span>Nimi</span>
                            <span>Toiminnot</span>
                        </div>
                        <?php foreach ($settingsPlayers as $player): ?>
                            <?php $hasGoals = (bool) $player['on_maaleja']; ?>
                            <?php $inTodaysGame = (bool) $player['pelissa_tanaan']; ?>
                            <div class="settings__list-row">
                                <span>
                                    <?= htmlspecialchars($player['nimi'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
                                    <?php if ($hasGoals && $inTodaysGame && !$player['anonymisoitu']): ?>
                                        <br><small>Nimen voi piilottaa aikaisintaan huomenna.</small>
                                    <?php endif; ?>
                                </span>
                                <div class="settings__player-actions">
                                    <button type="button"<?= $player['anonymisoitu'] || $hasGoals ? ' disabled' : '' ?>
                                        data-settings-open="remove-<?= (int) $player['id'] ?>">Poista</button>
                                    <?php if ($player['anonymisoitu']): ?>
                                        <?php if ($player['nimi'] === 'Anonyymi pelaaja'): ?>
                                            <button type="button" class="settings__restore-name" disabled
                                                title="Alkuperäinen nimi ei ole tallessa.">Palauta nimi</button>
                                        <?php else: ?>
                                            <button type="button" class="settings__restore-name" data-settings-open="remove-<?= (int) $player['id'] ?>">Palauta nimi</button>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <button type="button"<?= !$hasGoals || $inTodaysGame ? ' disabled' : '' ?>
                                            data-settings-open="remove-<?= (int) $player['id'] ?>">Piilota nimi</button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </section>
            <!-- pelin asetukset -->
            <?php if ($settingsReady): ?>
                <dialog class="settings__dialog" id="game-rules" aria-labelledby="rules-title">
                    <div class="settings__dialog-header"><h2 id="rules-title">Erän voittomaalimäärä</h2><button type="button" data-settings-close>Sulje</button></div>
                    <form method="post" class="settings__dialog-body">
                        <!-- Token on piilotettu kenttä, joka sisältää CSRF-tunnisteen. Tämä tunniste tarkistetaan palvelimella,
                        kun lomake lähetetään, jotta varmistetaan, että pyyntö on peräisin luotettavasta lähteestä eikä ole haitallinen. -->
                        <input type="hidden" name="token" value="<?= htmlspecialchars($_SESSION['asetukset_token'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
                        <label>Erän voittomaalimäärä
                            <select name="goals">
                                <?php for ($number = 1; $number <= 10; $number++): ?>
                                    <option value="<?= $number ?>"<?= $winningGoals === $number ? ' selected' : '' ?>><?= $number ?></option>
                                <?php endfor; ?>
                            </select>
                        </label>
                        <button class="settings__primary" name="action" value="rules">Tallenna</button>
                    </form>
                </dialog>
                <!-- pelipäivien asetukset -->
                <?php ob_start(); ?>
                    <form method="post" class="settings__dialog-body">
                        <input type="hidden" name="token" value="<?= htmlspecialchars($_SESSION['asetukset_token'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
                        <?php foreach ($dayNames as $index => $day): ?>
                            <label class="settings__day"><input type="checkbox" name="days[]" value="<?= $index ?>"<?= in_array($day, $selectedDays, true) ? ' checked' : '' ?>><?= $day ?></label>
                        <?php endforeach; ?>
                        <button class="settings__primary" name="action" value="weekdays">Tallenna</button>
                    </form>
                <?php
                      // digalogin sisältö, otsikko ja sulkemispainikkeen teksti määritellään ennen dialog.php:n sisällyttämistä
                $dialogContent = ob_get_clean();
                $dialogId = 'game-days';
                $dialogTitle = 'Muokkaa pelipäiviä';
                $dialogCloseLabel = 'Peruuta';
                require __DIR__ . '/../components/dialog.php';
                ?>
            <?php endif; ?>
            <!-- lisää pelaaja -dialogi -->
            <dialog class="settings__dialog" id="add-player" aria-labelledby="add-title">
                <div class="settings__dialog-header"><h2 id="add-title">Lisää pelaaja</h2><button type="button" data-settings-close>Sulje</button></div>
                <form method="post" class="settings__dialog-body">
                    <input type="hidden" name="token" value="<?= htmlspecialchars($_SESSION['asetukset_token'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
                    <label>Pelaajan nimi <input name="name" maxlength="100" autofocus required></label>
                    <button class="settings__primary" name="action" value="add-player">Tallenna</button>
                </form>
            </dialog>
            <!-- Pelaajan tietojen vahvistusdialogi -->
            <?php foreach ($settingsPlayers as $player): $id = (int) $player['id']; ?>
                <?php
                $isHidden = (bool) $player['anonymisoitu'];
                if ($isHidden && $player['nimi'] === 'Anonyymi pelaaja') {
                    continue;
                }
                $hasGoals = (bool) $player['on_maaleja'];
                $action = $isHidden ? 'restore-player-name' : ($hasGoals ? 'anonymize-player' : 'remove-player');
                $actionTitle = match ($action) {
                    'restore-player-name' => 'Palauta pelaajan nimi',
                    'anonymize-player' => 'Piilota pelaajan nimi',
                    'remove-player' => 'Poista pelaaja',
                };
                ?>
                <dialog class="settings__dialog" id="remove-<?= $id ?>" aria-labelledby="remove-title-<?= $id ?>">
                    <div class="settings__dialog-header"><h2 id="remove-title-<?= $id ?>"><?= $actionTitle ?></h2><button type="button" data-settings-close>Peruuta</button></div>
                    <form method="post" class="settings__dialog-body">
                        <input type="hidden" name="token" value="<?= htmlspecialchars($_SESSION['asetukset_token'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
                        <input type="hidden" name="id" value="<?= $id ?>">
                        <?php if ($isHidden): ?>
                            <p>Pelaajan nimi näkyy taas Pelitilassa ja tilastoissa.</p>
                        <?php elseif ($hasGoals): ?>
                            <p>Pelitilassa ja tilastoissa näytetään Anonyymi pelaaja. Voit palauttaa nimen Asetuksissa.</p>
                        <?php else: ?>
                            <p><?= htmlspecialchars($player['nimi'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?> poistetaan pelipäivien joukkueista.</p>
                        <?php endif; ?>
                        <button type="submit" class="settings__primary" name="action" value="<?= $action ?>"><?= $actionTitle ?></button>
                    </form>
                </dialog>
            <?php endforeach; ?>
            <!-- muokkaa käyttäjää -dialogi -->
            <?php foreach ($settingsAccounts as $account): $id = (int) $account['id']; ?>
                <dialog class="settings__dialog" id="user-<?= $id ?>" aria-labelledby="user-title-<?= $id ?>">
                    <div class="settings__dialog-header"><h2 id="user-title-<?= $id ?>">Muokkaa käyttäjää</h2><button type="button" data-settings-close>Peruuta</button></div>
                    <form method="post" class="settings__dialog-body" data-settings-reset-on-close>
                        <input type="hidden" name="token" value="<?= htmlspecialchars($_SESSION['asetukset_token'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
                        <input type="hidden" name="id" value="<?= $id ?>">
                        <p><?= htmlspecialchars($roles[(int) $account['rooli']] ?? 'Tuntematon rooli', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
                        <?php $roleLocked = $adminCount === 1 && (int) $account['rooli'] === 0; ?>
                        <label>Rooli
                            <select name="role"<?php if ($roleLocked): ?> disabled aria-describedby="role-lock-<?= $id ?>"<?php endif; ?>>
                                <?php foreach ($roles as $value => $role): ?>
                                    <option value="<?= $value ?>"<?= (int) $account['rooli'] === $value ? ' selected' : '' ?>><?= $role ?></option>
                                <?php endforeach; ?>
                            </select>
                        </label>
                        <?php if ($roleLocked): ?>
                            <p id="role-lock-<?= $id ?>">Viimeisen ylläpitäjän roolia ei voi muuttaa.</p>
                        <?php endif; ?>
                        <label>Uusi salasana <input type="password" name="password" autocomplete="new-password" minlength="8" maxlength="32"<?= $roleLocked ? ' required' : '' ?>></label>
                        <label>Vahvista uusi salasana <input type="password" name="confirmation" autocomplete="new-password" minlength="8" maxlength="32"<?= $roleLocked ? ' required' : '' ?>></label>
                        <button class="settings__primary" name="action" value="edit-user">Tallenna</button>
                    </form>
                </dialog>
            <?php endforeach; ?>
        </main>
    </div>
</body>
</html>
