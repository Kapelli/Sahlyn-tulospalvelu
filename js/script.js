// TILASTOT SIVU

  // ===== Yleiset pudotusvalikot (.popup) =====
document.querySelectorAll('.popup').forEach(popup => {
    const toggle = popup.querySelector('.popup-toggle');
    const input  = popup.querySelector('input[type="hidden"]');
    const items  = popup.querySelectorAll('.popup-list button');

    if (!toggle) return;   // ei painiketta, ei tehdä mitään

    // Avaa / sulje tämä valikko (ja sulje muut avoimet)
    toggle.addEventListener('click', () => {
        document.querySelectorAll('.popup.open').forEach(p => {
            if (p !== popup) p.classList.remove('open');
        });
        popup.classList.toggle('open');
    });

    // Valitse vaihtoehto: päivittää piilokentän ja painikkeen tekstin
    items.forEach(item => {
        item.addEventListener('click', () => {
            if (input) input.value = item.dataset.value;
            toggle.textContent = item.textContent.trim() + ' ▾';

            items.forEach(i => i.classList.remove('selected'));
            item.classList.add('selected');

            popup.classList.remove('open');
        });
    });
});

// Sulje valikko, kun klikataan sen ulkopuolelle
document.addEventListener('click', (e) => {
    if (!e.target.closest('.popup')) {
        document.querySelectorAll('.popup.open').forEach(p => p.classList.remove('open'));
    }
});


// ===== Kausivalikko (Tilastot.php) =====
(function () {
    const overlay    = document.getElementById('kausiOverlay');
    const avaaNappi  = document.getElementById('avaaKausi');
    const suljeNappi = document.getElementById('suljeKausi');

    // Muilla sivuilla näitä elementtejä ei ole, silloin ei tehdä mitään
    if (!overlay || !avaaNappi || !suljeNappi) return;

    avaaNappi.addEventListener('click', () => { overlay.hidden = false; });
    suljeNappi.addEventListener('click', () => { overlay.hidden = true; });

    // Klikkaus tummaan taustaan sulkee ikkunan
    overlay.addEventListener('click', (e) => {
        if (e.target === overlay) overlay.hidden = true;
    });

    // Escape sulkee ikkunan
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') overlay.hidden = true;
    });
})();

// NAVBAR

