// theme.js
(function () {
    const root = document.documentElement;
    const saved = localStorage.getItem("theme");
    if (saved) root.dataset.theme = saved;

    window.toggleTheme = function () {
        const next = root.dataset.theme === "dark" ? "" : "dark";
        if (next) {
            root.dataset.theme = next;
            localStorage.setItem("theme", next);
        } else {
            delete root.dataset.theme;
            localStorage.removeItem("theme");
        }
    };
})();