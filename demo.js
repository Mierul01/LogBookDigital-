// Live demo helpers: a collapsible bar to switch roles, and a note instead of saving.
(function () {
    var path = location.pathname;
    var role = /\/(student|supervisor|coordinator)\//.exec(path);
    role = role ? role[1] : null;
    var root = role ? '../' : '';

    function toast(text) {
        var old = document.querySelector('.demo-toast');
        if (old) old.remove();
        var t = document.createElement('div');
        t.className = 'demo-toast';
        t.setAttribute('role', 'status');
        t.textContent = text;
        document.body.appendChild(t);
        setTimeout(function () { t.remove(); }, 2600);
    }

    // Forms: nothing is saved in the demo. Log out goes back to the start page.
    document.addEventListener('submit', function (e) {
        var form = e.target;
        e.preventDefault();
        e.stopImmediatePropagation();
        if (form.hasAttribute('data-demo-logout')) {
            location.href = root + 'index.html';
            return;
        }
        toast('This is a demo with sample data, so saving is turned off.');
    }, true);

    // Links to pages that are not part of the demo.
    document.addEventListener('click', function (e) {
        var link = e.target.closest('[data-demo-off]');
        if (!link) return;
        e.preventDefault();
        e.stopImmediatePropagation();
        toast('That page is not part of this demo.');
    }, true);

    if (!role) return;

    var collapsed = false;
    try { collapsed = localStorage.getItem('demo-bar') === 'closed'; } catch (err) {}

    var bar = document.createElement('div');
    bar.className = 'demo-bar' + (collapsed ? ' is-collapsed' : '');
    var roles = [['student', 'Student'], ['supervisor', 'Supervisor'], ['coordinator', 'Coordinator']];
    var links = roles.map(function (r) {
        return '<a href="' + root + r[0] + '/dashboard.html"' + (r[0] === role ? ' aria-current="page"' : '') + '>' + r[1] + '</a>';
    }).join('');
    bar.innerHTML =
        '<button type="button" class="demo-bar-toggle" aria-expanded="' + !collapsed + '" aria-label="Show or hide the demo bar">Demo</button>' +
        '<div class="demo-bar-body"><span class="demo-bar-note">Sample data, saving is off. View as</span>' +
        '<nav class="demo-bar-roles" aria-label="Demo views">' + links + '</nav>' +
        '<a class="demo-bar-home" href="' + root + 'index.html">About</a></div>';
    document.body.appendChild(bar);

    bar.querySelector('.demo-bar-toggle').addEventListener('click', function () {
        var closed = bar.classList.toggle('is-collapsed');
        this.setAttribute('aria-expanded', String(!closed));
        try { localStorage.setItem('demo-bar', closed ? 'closed' : 'open'); } catch (err) {}
    });
})();
