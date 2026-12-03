function muutaMaaleja(button, muutos) {
    const pelaaja = button.parentElement.querySelector('.PelaajanPisteet');
    const joukkue = button.closest('.PunainenJoukkue, .MustaJoukkue');
    const selector = joukkue.classList.contains('PunainenJoukkue')
        ? '.pistetauluMaalitPunainen'
        : '.pistetauluMaalitMusta';
    const joukkueenPisteet = document.querySelector(selector);
    const pelaajanPisteet = Number(pelaaja.textContent);
    const pelaajanEranMaalit = Number(pelaaja.dataset.roundGoals);

    if (muutos < 0 && pelaajanEranMaalit === 0) return;

    pelaaja.textContent = pelaajanPisteet + muutos;
    pelaaja.dataset.roundGoals = pelaajanEranMaalit + muutos;
    joukkueenPisteet.textContent = Number(joukkueenPisteet.textContent) + muutos;

    if (Number(joukkueenPisteet.textContent) === 5) {
        const eraanumero = document.querySelector('.eranumero p');
        eraanumero.textContent = 'ERÄ ' + (Number(eraanumero.textContent.replace('ERÄ ', '')) + 1);
        document.querySelector('.pistetauluMaalitPunainen').textContent = 0;
        document.querySelector('.pistetauluMaalitMusta').textContent = 0;
        document.querySelectorAll('.PelaajanPisteet').forEach(pelaaja => {
            pelaaja.dataset.roundGoals = 0;
        });
    }
}
