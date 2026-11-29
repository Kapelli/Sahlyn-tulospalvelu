document.querySelectorAll('[data-settings-open]').forEach(button => {
    button.addEventListener('click', () => {
        document.getElementById(button.dataset.settingsOpen)?.showModal();
    });
});

document.querySelectorAll('[data-settings-close]').forEach(button => {
    button.addEventListener('click', () => button.closest('dialog').close());
});
