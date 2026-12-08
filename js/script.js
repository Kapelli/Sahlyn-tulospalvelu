// TILASTOT SIVU

const overlay = document.getElementById("kausiOverlay");

function avaa()  { overlay.hidden = false; }
function sulje() { overlay.hidden = true; }

document.getElementById("avaaKausi").addEventListener("click", avaa);
document.getElementById("suljeKausi").addEventListener("click", sulje);

// Click on the dark background closes it
overlay.addEventListener("click", function (e) {
    if (e.target === overlay) sulje();
});

// Escape closes it
document.addEventListener("keydown", function (e) {
    if (e.key === "Escape") sulje();
});


