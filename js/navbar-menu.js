const menuButton = document.querySelector(".site-header__menu");
const navbar = document.getElementById("navbar");
const navBackdrop = document.querySelector(".nav-backdrop");
const shell = menuButton?.closest(".app-shell");

if (shell && navbar && navBackdrop) {
    const tabletPortrait = matchMedia("(min-width: 600px) and (max-width: 1200px) and (orientation: portrait)");

    function setMenuOpen(open) {
        shell.toggleAttribute("data-nav-open", open);
        menuButton.setAttribute("aria-expanded", String(open));
    }

    shell.classList.add("has-nav-toggle");

    menuButton.addEventListener("click", () => {
        setMenuOpen(!shell.hasAttribute("data-nav-open"));
    });

    navBackdrop.addEventListener("click", () => {
        setMenuOpen(false);
        menuButton.focus();
    });

    document.addEventListener("keydown", (event) => {
        if (event.key === "Escape" && shell.hasAttribute("data-nav-open") && !event.defaultPrevented) {
            setMenuOpen(false);
            menuButton.focus();
        }
    });

    tabletPortrait.addEventListener("change", () => setMenuOpen(false));
}

document.getElementById("NavLogout")?.addEventListener("submit", (event) => {
    if (!window.confirm("Haluatko varmasti kirjautua ulos?")) {
        event.preventDefault();
    }
});
