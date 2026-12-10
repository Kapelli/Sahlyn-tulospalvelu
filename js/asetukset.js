document.querySelectorAll('[data-settings-open]').forEach(button => {
    button.addEventListener('click', () => {
        document.getElementById(button.dataset.settingsOpen)?.showModal();
    });
});

document.querySelectorAll('[data-settings-close]').forEach(button => {
    button.addEventListener('click', () => button.closest('dialog').close());
});

document.querySelectorAll('input[name="confirmation"]').forEach(confirmation => {
    const form = confirmation.form;
    const password = form?.elements.namedItem('password');
    if (!(password instanceof HTMLInputElement)) return;

    const checkPasswords = () => {
        confirmation.setCustomValidity(
            password.value === confirmation.value ? '' : 'Salasanat eivät täsmää.'
        );
    };

    password.addEventListener('input', checkPasswords);
    confirmation.addEventListener('input', checkPasswords);
    form.addEventListener('submit', event => {
        checkPasswords();
        if (!confirmation.reportValidity()) {
            event.preventDefault();
        }
    });
});
