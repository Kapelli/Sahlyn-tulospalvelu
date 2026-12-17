<?php
$navbarBasePath ??= '../';
$navPages = [
    'tilastot' => ['Tilastot.php', 'Tilastot', 'chart-no-axes-column-increasing'],
    'pelitila' => ['Pelitila.php', 'Pelitila', 'play'],
    'pelaajat' => ['pelaajat.php', 'Pelaajat', 'users'],
    'asetukset' => ['Asetukset.php', 'Asetukset', 'sliders-horizontal'],
];
$navPage = $page ?? strtolower(basename($_SERVER['SCRIPT_NAME'], '.php'));
$navRole = $_SESSION['rooli'] ?? null;
?>
<nav id="navbar" aria-label="Päävalikko">
    <div class="navbar-brand">
        <img class="app-icon" src="<?= $navbarBasePath ?>assets/sporticon/floor-ball.svg" alt="">
        SALIBANDY
    </div>
    <div id="NavButtons">
        <?php foreach ($navPages as $navKey => [$navFile, $navLabel, $navIcon]): ?>
            <?php if ($navRole === 'admin' || ($navRole === 'pelaaja' && $navKey === 'tilastot')): ?>
                <a href="<?= $navbarBasePath ?>sivustot/<?= $navFile ?>"<?= $navPage === $navKey ? ' aria-current="page"' : '' ?>>
                    <img class="app-icon" src="<?= $navbarBasePath ?>assets/lucide/<?= $navIcon ?>.svg" alt="">
                    <span><?= $navLabel ?></span>
                </a>
            <?php endif; ?>
        <?php endforeach; ?>
        <?php if (in_array($navRole, ['admin', 'pelaaja'], true)): ?>
            <form id="NavLogout" method="post" action="<?= $navbarBasePath ?>logout.php">
                <input type="hidden" name="token" value="<?= htmlspecialchars(csrfToken('logout'), ENT_QUOTES, 'UTF-8') ?>">
                <button type="submit">
                    <img class="app-icon" src="<?= $navbarBasePath ?>assets/lucide/log-out.svg" alt="">
                    <span>Kirjaudu ulos</span>
                </button>
            </form>
        <?php endif; ?>
    </div>
</nav>
<button class="nav-backdrop" type="button" aria-label="Sulje valikko" tabindex="-1"></button>
<script src="<?= $navbarBasePath ?>js/navbar-menu.js" defer></script>
