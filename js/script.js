// TILASTOT SIVU

// ===== Yleiset pudotusvalikot (.popup) =====
document.querySelectorAll(".popup").forEach((popup) => {
  const toggle = popup.querySelector(".popup-toggle");
  const input = popup.querySelector('input[type="hidden"]');
  const items = popup.querySelectorAll(".popup-list button");

  if (!toggle) return; // ei painiketta, ei tehdä mitään

  // Avaa / sulje tämä valikko (ja sulje muut avoimet)
  toggle.addEventListener("click", () => {
    document.querySelectorAll(".popup.open").forEach((p) => {
      if (p !== popup) p.classList.remove("open");
    });
    popup.classList.toggle("open");
  });

  // Valitse vaihtoehto: päivittää piilokentän ja painikkeen tekstin
  items.forEach((item) => {
    item.addEventListener("click", () => {
      if (input) input.value = item.dataset.value;
      toggle.textContent = item.textContent.trim() + " ▾";

      items.forEach((i) => i.classList.remove("selected"));
      item.classList.add("selected");

      popup.classList.remove("open");
    });
  });
});

// Sulje valikko, kun klikataan sen ulkopuolelle
document.addEventListener("click", (e) => {
  if (!e.target.closest(".popup")) {
    document
      .querySelectorAll(".popup.open")
      .forEach((p) => p.classList.remove("open"));
  }
});

// ===== Kausivalikko (Tilastot.php) =====
(function () {
  const overlay = document.getElementById("kausiOverlay");
  const avaaNappi = document.getElementById("avaaKausi");
  const suljeNappi = document.getElementById("suljeKausi");

  // Muilla sivuilla näitä elementtejä ei ole, silloin ei tehdä mitään
  if (!overlay || !avaaNappi || !suljeNappi) return;

  avaaNappi.addEventListener("click", () => {
    overlay.hidden = false;
  });
  suljeNappi.addEventListener("click", () => {
    overlay.hidden = true;
  });

  // Klikkaus tummaan taustaan sulkee ikkunan
  overlay.addEventListener("click", (e) => {
    if (e.target === overlay) overlay.hidden = true;
  });

  // Escape sulkee ikkunan
  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape") overlay.hidden = true;
  });
})();

// NAVBAR

/* ===== Ottelun lisätiedot otteluhistoriassa ===== */

(() => {
  const dialog = document.querySelector(".settings__dialog");
  const content = document.querySelector(".settings__dialog-body");
  const template = document.getElementById("matchDetailsTemplate");

  if (!dialog || !content || !template) return;

  /**
   * Create table from fetched data
   */
  function createMatchTable(data) {
    const clone = template.content.cloneNode(true);
    const tbody = clone.querySelector("tbody");

    // Make table content
    data.forEach((goal) => {
      const tableRow = document.createElement("tr");

      const matchCell = document.createElement("td");
      matchCell.textContent = goal.era;

      const playerCell = document.createElement("td");
      playerCell.textContent = goal.pelaaja;

      const teamCell = document.createElement("td");
      teamCell.textContent = goal.joukkue;

      tableRow.append(matchCell, playerCell, teamCell);
      tbody.appendChild(tableRow);
    });

    return clone;
  }

  /**
   * Load match details
   */
  async function loadMatchDetails(matchId) {
    content.textContent = "Ladataan...";

    try {
      const response = await fetch(
        `/sahly-stats/components/match_details.php?matchId=${encodeURIComponent(matchId)}`,
      );

      if (!response.ok) {
        throw new Error(`HTTP error: ${response.status}`);
      }

      const data = await response.json();

      if (data.length === 0) {
        content.textContent = "Ei maaleja tässä ottelussa.";
        return;
      }

      const table = createMatchTable(data);

      content.replaceChildren(table);
    } catch (error) {
      console.error("Match details error:", error);
      content.textContent = "Tilastojen lataaminen epäonnistui.";
    }
  }

  document.addEventListener("click", (event) => {
    const row = event.target.closest("[data-js-match-details]");

    if (!row) return;

    const matchId = row.dataset.matchId;

    dialog.showModal();
    loadMatchDetails(matchId);
  });

  dialog.addEventListener("click", (event) => {
    if (event.target.closest("[data-settings-close]")) {
      dialog.close();
    }
  });
})();
