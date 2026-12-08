

document.querySelectorAll(".nav-nappi").forEach(function (button) {
    button.addEventListener("click", function () {
        location.href = button.dataset.href;
    });
});