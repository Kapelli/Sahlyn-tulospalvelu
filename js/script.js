// TILASTOT SIVU

  document.querySelectorAll('.popup').forEach(popup => {
    const toggle = popup.querySelector('.popup-toggle');
    const input  = popup.querySelector('input[type="hidden"]');
    const items  = popup.querySelectorAll('.popup-list button');

    // open / close this menu (and close any other open ones)
    toggle.addEventListener('click', () => {
      document.querySelectorAll('.popup.open').forEach(p => {
        if (p !== popup) p.classList.remove('open');
      });
      popup.classList.toggle('open');
    });

    // choose an option: replaces the button text
    items.forEach(item => {
      item.addEventListener('click', () => {
        input.value = item.dataset.value;
        toggle.textContent = item.textContent.trim() + ' ▾';

        items.forEach(i => i.classList.remove('selected'));
        item.classList.add('selected');

        popup.classList.remove('open');
      });
    });
  });

  // close when clicking outside
  document.addEventListener('click', (e) => {
    if (!e.target.closest('.popup')) {
      document.querySelectorAll('.popup.open').forEach(p => p.classList.remove('open'));
    }
  });

// NAVBAR

