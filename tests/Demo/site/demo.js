// Static demo helpers: the demo buttons open the exported pages, and nothing is saved.
(function () {
    var role = /\/(student|supervisor|coordinator)\//.exec(location.pathname);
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

    document.addEventListener('submit', function (e) {
        var form = e.target;
        e.preventDefault();
        e.stopImmediatePropagation();
        if (form.hasAttribute('data-demo-enter')) {
            location.href = root + form.getAttribute('data-demo-enter') + '/dashboard.html';
            return;
        }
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
})();
