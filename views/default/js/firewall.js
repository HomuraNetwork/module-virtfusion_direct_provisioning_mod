(function () {
    'use strict';

    // Turn <details class="vf-popout"> into a centered overlay dialog while
    // keeping native details behaviour as the no-JavaScript fallback.
    function openPopout(details) {
        document.querySelectorAll('.vf-fw details.vf-popout[data-vf-fw-open]').forEach(function (other) {
            if (other !== details) {
                other.removeAttribute('data-vf-fw-open');
                other.removeAttribute('open');
            }
        });
        details.setAttribute('open', '');
        details.setAttribute('data-vf-fw-open', '');
        var first = details.querySelector('.vf-add-panel input:not([type="hidden"]), .vf-add-panel select');
        if (first && typeof first.focus === 'function') {
            first.focus();
        }
    }

    function closePopout(details) {
        details.removeAttribute('data-vf-fw-open');
        details.removeAttribute('open');
    }

    document.addEventListener('click', function (event) {
        var target = event.target;
        if (!target || typeof target.closest !== 'function') {
            return;
        }
        var summary = target.closest('.vf-fw details.vf-popout > summary');
        if (summary) {
            var details = summary.parentNode;
            if (details.hasAttribute('data-vf-fw-open')) {
                closePopout(details);
            } else {
                event.preventDefault();
                openPopout(details);
            }
            return;
        }
        var closeBtn = target.closest('.vf-fw [data-vf-fw-close]');
        if (closeBtn) {
            var owner = closeBtn.closest('details.vf-popout');
            if (owner) {
                closePopout(owner);
            }
            return;
        }
        var open = document.querySelector('.vf-fw details.vf-popout[data-vf-fw-open]');
        if (open && !target.closest('.vf-add-panel')) {
            closePopout(open);
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key !== 'Escape') {
            return;
        }
        var open = document.querySelector('.vf-fw details.vf-popout[data-vf-fw-open]');
        if (open) {
            closePopout(open);
        }
    });
})();
