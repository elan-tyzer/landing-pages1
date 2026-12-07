document.addEventListener('DOMContentLoaded', function () {
    var toggle = document.querySelector('.admin-menu-toggle');
    var sidebar = document.querySelector('.admin-sidebar');

    if (!toggle || !sidebar) {
        return;
    }

    toggle.addEventListener('click', function () {
        var isOpen = sidebar.classList.toggle('is-open');
        toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    });
});
