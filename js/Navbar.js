// TILASTOT

document.querySelectorAll(".nav-nappi").forEach(function (button) {
    button.addEventListener("click", function () {
        const href = button.dataset.href;
        const otsikko = encodeURIComponent(button.dataset.otsikko);
        location.href = href + "?otsikko=" + otsikko;
    });
});