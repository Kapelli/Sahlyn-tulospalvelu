// TILASTOT

document.querySelectorAll(".nav-nappi").forEach(function (button) {
    button.addEventListener("click", function () {
        const href = button.dataset.href;
        const otsikko = encodeURIComponent(button.dataset.otsikko);
        location.href = href + "?otsikko=" + otsikko;
    });
});

document.querySelectorAll("#NavLogout form").forEach(function (form) {
    form.addEventListener("submit", function (event) {
        if (!window.confirm("Haluatko varmasti kirjautua ulos?")) {
            event.preventDefault();
        }
    });
});
