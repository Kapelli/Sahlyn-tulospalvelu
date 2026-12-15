
// klikkaamalla asetukset auki ja kiinni
document.querySelectorAll('[data-settings-open]').forEach(button => {
    button.addEventListener('click', () => {
        document.getElementById(button.dataset.settingsOpen)?.showModal();
    });
});
// suljetaan asetukset klikkaamalla sulje-nappia
document.querySelectorAll('[data-settings-close]').forEach(button => {
    button.addEventListener('click', () => button.closest('dialog').close());
});

// nollataan lomake suljettaessa
document.querySelectorAll('[data-settings-reset-on-close]').forEach(form => {
    const password = form.elements.namedItem('password');
    const confirmation = form.elements.namedItem('confirmation');

    // Varmistetaan, että salasanat täsmäävät.
    form.addEventListener('submit', event => {
        if (password.value !== confirmation.value) {
            event.preventDefault();
            confirmation.setCustomValidity('Salasanat eivät täsmää.');
            confirmation.reportValidity();
        }
    });

    // nollataan virheilmoitus kun käyttäjä alkaa kirjoittaa
    const clearPasswordError = () => confirmation.setCustomValidity('');
    password.addEventListener('input', clearPasswordError);
    confirmation.addEventListener('input', clearPasswordError);
    form.closest('dialog').addEventListener('close', () => {
        form.reset();
        clearPasswordError();
    });
});
// suljetaan onnistumisilmoitus automaattisesti 3 sekunnin kuluttua
const successNotice = document.querySelector('.settings__notice--success');
if (successNotice) {
    setTimeout(() => successNotice.remove(), 3000);
}
