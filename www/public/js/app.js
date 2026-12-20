document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.navbar-burger').forEach(function (burger) {
        burger.addEventListener('click', function () {
            var active = burger.classList.toggle('is-active');
            burger.setAttribute('aria-expanded', active ? 'true' : 'false');
            document.getElementById(burger.dataset.target).classList.toggle('is-active', active);
        });
    });

    document.querySelectorAll('[data-tabs]').forEach(function (tabs) {
        tabs.querySelectorAll('[data-tab]').forEach(function (link) {
            link.addEventListener('click', function (event) {
                event.preventDefault();
                tabs.querySelectorAll('[data-tab]').forEach(function (other) {
                    other.parentElement.classList.toggle('is-active', other === link);
                });
                tabs.querySelectorAll('[data-pane]').forEach(function (pane) {
                    pane.classList.toggle('is-hidden', pane.dataset.pane !== link.dataset.tab);
                });
            });
        });
    });

    hljs.highlightAll();
});
