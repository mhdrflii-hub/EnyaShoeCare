const menuButton = document.querySelector("[data-admin-menu-toggle]");
const sidebar = document.querySelector("[data-admin-sidebar]");
const overlay = document.querySelector("[data-admin-overlay]");

function setMenuOpen(isOpen) {
    sidebar?.classList.toggle("is-open", isOpen);
    overlay?.classList.toggle("is-open", isOpen);
    menuButton?.setAttribute("aria-expanded", String(isOpen));
}

menuButton?.addEventListener("click", () => {
    setMenuOpen(!sidebar?.classList.contains("is-open"));
});

overlay?.addEventListener("click", () => setMenuOpen(false));

document.querySelectorAll("[data-preview-target]").forEach((input) => {
    input.addEventListener("change", () => {
        const preview = document.querySelector(input.dataset.previewTarget);
        const file = input.files?.[0];

        if (preview && file) {
            preview.src = URL.createObjectURL(file);
        }
    });
});
