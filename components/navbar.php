<link rel="stylesheet" href="../css/navbar.css">

<div id="navbar">

    <h1> SALIBANDY </h1>

        <div id="NavButtons">
    
            <a id="button1" href="../index.php?page=tilastot" <?= ($pageTitle ?? null) === 'Tilastot' ? ' aria-current="page"' : '' ?>><span> Tilastot </span></a><br>
            <a id="button2" href="../index.php?page=pelitila" <?= ($pageTitle ?? null) === 'Pelitila' ? ' aria-current="page"' : '' ?>><span> Pelitila </span></a><br>
            <a id="button3" href="../index.php?page=pelaajat" <?= ($pageTitle ?? null) === 'Pelaajat' ? ' aria-current="page"' : '' ?>><span> Pelaajat </span></a><br>
            <a id="button4" href="../index.php?page=asetukset" <?= ($pageTitle ?? null) === 'Asetukset' ? ' aria-current="page"' : '' ?>><span> Asetukset </span></a>

        </div>

    <div id="NavLogout">
        <button id="Uloskirjautuminen">Kirjaudu ulos</button>
    </div>
</div>


<svg viewBox="0 0 1348 70" width="100%" preserveAspectRatio="xMidYMid slice"
     xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Pelaajat header">

  <defs>
    <!-- red gradient: darker edges, brighter in the middle -->
    <linearGradient id="red" x1="0" y1="0" x2="1" y2="0">
      <stop offset="0"    stop-color="#a32820"/>
      <stop offset="0.65" stop-color="#c8302d"/>
      <stop offset="1"    stop-color="#98251d"/>
    </linearGradient>

    <!-- subtle dark gradient for the right side -->
    <linearGradient id="dark" x1="0" y1="0" x2="1" y2="0">
      <stop offset="0" stop-color="#1b1c1f"/>
      <stop offset="1" stop-color="#111214"/>
    </linearGradient>
  </defs>

  <!-- dark background -->
  <rect width="1348" height="70" fill="url(#dark)"/>

  <!-- red slanted shape: top-right is further right than bottom-right -->
  <polygon points="0,0 705,0 626,134 0,134" fill="url(#red)"/>

  <!-- texts -->
  <text id="NavOtsikko1" x="400" y="47">???</text>

  <text id="NavOtsikko2" x="880" y="45">SALIBANDY</text>
</svg>
