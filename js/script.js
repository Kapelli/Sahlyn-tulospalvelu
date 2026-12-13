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

  let currentController = null;

  /**
   * Format date from YYYY-MM-DD to DD.MM.YYYY
   */
  function formatDate(date) {
    const [year, month, day] = date.split("-");
    return `${day}.${month}.${year}`;
  }

  /**
   * Create period filter buttons
   */
  function createFilterButtons(container, periods, selectedPeriod) {
    // Kaikki button
    const allButton = document.createElement("button");

    allButton.type = "button";
    allButton.className = "paiva-nappi";
    allButton.textContent = "Kaikki";
    allButton.dataset.period = "";

    if (selectedPeriod === null) {
      allButton.classList.add("aktiivinen");
    }

    container.appendChild(allButton);

    // Period buttons
    periods.forEach((period) => {
      const button = document.createElement("button");

      button.type = "button";
      button.className = "paiva-nappi";
      button.textContent = `Erä ${period.eran_numero}`;
      button.dataset.period = period.eran_numero;

      if (Number(selectedPeriod) === Number(period.eran_numero)) {
        button.classList.add("aktiivinen");
      }

      container.appendChild(button);
    });
  }

  /**
   * Create table from fetched data
   */
  function createMatchTable(goals) {
    const tbody = document.createElement("tbody");

    if (goals.length === 0) {
      const row = document.createElement("tr");
      const cell = document.createElement("td");

      cell.colSpan = 3;
      cell.textContent = "Ei maaleja tässä erässä.";

      row.appendChild(cell);
      tbody.appendChild(row);

      return tbody;
    }

    // Make table content
    goals.forEach((goal) => {
      const tableRow = document.createElement("tr");

      const playerCell = document.createElement("td");
      playerCell.textContent = goal.pelaaja;

      const goalsCell = document.createElement("td");
      goalsCell.textContent = goal.maalit;

      const teamCell = document.createElement("td");
      teamCell.textContent = goal.joukkue;

      tableRow.append(playerCell, goalsCell, teamCell);
      tbody.appendChild(tableRow);
    });

    return tbody;
  }

  /**
   * Render match details
   */
  function renderMatchDetails(data, selectedPeriod) {
    const clone = template.content.cloneNode(true);

    const dateElement = clone.querySelector("[data-js-match-date]");
    const filterContainer = clone.querySelector("[data-js-match-filter]");
    const tbody = clone.querySelector("tbody");

    dateElement.textContent = formatDate(data.date);

    createFilterButtons(filterContainer, data.periods, selectedPeriod);

    const newTbody = createMatchTable(data.goals);
    tbody.replaceWith(newTbody);

    content.replaceChildren(clone);
  }

  /**
   * Load match details
   */
  async function loadMatchDetails(matchId, period = null) {
    // Cancel previous request
    currentController?.abort();
    currentController = new AbortController();

    const params = new URLSearchParams({
      matchId: matchId,
    });

    if (period !== null) {
      params.set("period", period);
    }

    try {
      const response = await fetch(
        `../components/match_details.php?${params.toString()}`,
        { signal: currentController.signal },
      );

      if (!response.ok) {
        throw new Error(`HTTP error: ${response.status}`);
      }

      const data = await response.json();

      renderMatchDetails(data, period);
    } catch (error) {

      if (error.name === "AbortError") return;

      console.error("Match details error:", error);
      content.textContent = "Tilastojen lataaminen epäonnistui.";
    }
  }

  // Open dialog when clicking a match row
  document.addEventListener("click", (event) => {
    const row = event.target.closest("[data-js-match-details]");

    if (!row) return;

    const matchId = row.dataset.matchId;

    // Save current match ID when opening the dialog
    dialog.dataset.matchId = row.dataset.matchId;

    dialog.showModal();
    loadMatchDetails(matchId);
  });

  // Handle period filter buttons
  content.addEventListener("click", (event) => {
    const button = event.target.closest("[data-period]");

    if (!button) return;

    const period = button.dataset.period === "" ? null : button.dataset.period;

    const matchId = dialog.dataset.matchId;

    if (!matchId) return;

    loadMatchDetails(matchId, period);
  });

  // Close dialog
  dialog.addEventListener("click", (event) => {
    if (event.target.closest("[data-settings-close]")) {
      dialog.close();
    }
  });

  // Cancel request when dialog closes
  dialog.addEventListener("close", () => {
    currentController?.abort();
  });

})();
