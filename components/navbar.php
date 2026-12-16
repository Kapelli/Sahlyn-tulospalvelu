<?php $navbarBasePath ??= '../'; ?>
<link rel="stylesheet" href="<?= $navbarBasePath ?>css/navbar.css">

<div id="navbar">

    <h1>
      
        <img class="app-icon" src="<?= $navbarBasePath ?>assets/sporticon/floor-ball.svg" alt="">
        SALIBANDY
    </h1>

        <div id="NavButtons">
    <?php if (($_SESSION["rooli"] ?? "") === "admin"): ?>
            <button class="nav-nappi" data-href="<?= $navbarBasePath ?>sivustot/Tilastot.php" data-otsikko="Tilastot">
                <img class="app-icon" src="<?= $navbarBasePath ?>assets/lucide/chart-no-axes-column-increasing.svg" alt=""><span> Tilastot </span>
            </button><br>
            <button class="nav-nappi" data-href="<?= $navbarBasePath ?>sivustot/Pelitila.php" data-otsikko="Pelitila">
                <img class="app-icon" src="<?= $navbarBasePath ?>assets/lucide/play.svg" alt=""><span> Pelitila </span>
            </button><br>
            <button class="nav-nappi" data-href="<?= $navbarBasePath ?>sivustot/pelaajat.php" data-otsikko="Pelaajat">
                <img class="app-icon" src="<?= $navbarBasePath ?>assets/lucide/users.svg" alt=""><span> Pelaajat </span>
            </button><br>
            <button class="nav-nappi" data-href="<?= $navbarBasePath ?>sivustot/Asetukset.php" data-otsikko="Asetukset">
                <img class="app-icon" src="<?= $navbarBasePath ?>assets/lucide/sliders-horizontal.svg" alt=""><span> Asetukset </span>
            </button>
    <?php endif; ?>
    <?php if (in_array($_SESSION["rooli"] ?? null, ["admin", "pelaaja"], true)): ?>
            <div id="NavLogout">
                <form method="post" action="<?= htmlspecialchars($navbarBasePath . 'logout.php', ENT_QUOTES, 'UTF-8') ?>">
                    <input type="hidden" name="token" value="<?= htmlspecialchars(csrfToken("logout"), ENT_QUOTES, 'UTF-8') ?>">
                    <button id="Uloskirjautuminen" type="submit">
                        <img class="app-icon" src="<?= $navbarBasePath ?>assets/lucide/log-out.svg" alt="">
                        <span>Kirjaudu ulos</span>
                    </button>
                </form>
            </div>
    <?php endif; ?>
        </div>
</div>





<script src="<?= $navbarBasePath ?>js/Navbar.js">

</script>
