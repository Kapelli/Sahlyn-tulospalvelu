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

const dialog = document.querySelector(".settings__dialog");
const content = document.querySelector(".settings__dialog-content");

document.addEventListener("click", async (event) => {
  const row = event.target.closest("[data-js-match-details]");

  if (!row) return;

  const matchId = row.dataset.matchId;

  dialog.showModal();

  content.textContent = "Ladataan...";

  // try {
  const response = await fetch(
    `/sahlyn-tulospalvelu/components/match_details.php?matchId=${encodeURIComponent(matchId)}`,
  );

  // FIXME:
  if (!response.ok) return;
  // throw new Error(`HTTP error: ${response.status}`);

  // const data = await response.json();
  // if (!data.success) {
  //   throw new Error(data.error || "Tuntematon virhe");
  // }

  // TODO:

  // const text = await response.text();

  // console.log("HTTP status:", response.status);
  // console.log("PHP response:", text);

  const matches = await response.json();

  content.replaceChildren();

  matches.forEach( match => {
    const p = document.createElement('p');
    p.textContent = `Peli: ${match.peli_id}`;
    content.append(p);
  });

  // FIXME:
  // } catch (error) {
  //   console.error("Match details error:", error);

  //   content.textContent = "Tilastojen lataaminen epäonnistui.";
  // }
});

dialog.addEventListener("click", (event) => {
  if (event.target.closest("[data-settings-close]")) {
    dialog.close();
  }
});
