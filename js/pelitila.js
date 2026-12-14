document.querySelectorAll('[data-confirm-game-end]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (!window.confirm('Haluatko varmasti lopettaa pelin?')) {
            event.preventDefault();
        }
    });
});