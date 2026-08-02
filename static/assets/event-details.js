(function () {
    'use strict';

    function announce(message) {
        var live = document.getElementById('proto-live');
        if (live) {
            live.textContent = message;
        }
    }

    document.addEventListener('click', function (event) {
        var target = event.target.closest('[data-proto-action]');
        if (!target) {
            return;
        }

        event.preventDefault();
        var action = target.getAttribute('data-proto-action') || 'Action';
        announce(action + ' — prototype only, nothing was saved.');
        target.classList.add('is-pressed');
        window.setTimeout(function () {
            target.classList.remove('is-pressed');
        }, 180);
    });

    /**
     * One page, one primary action: hide sticky Register footer while the
     * inline Register section is in view (Alternative A).
     */
    function initDiscoverRegisterCta() {
        var registerSection = document.getElementById('proto-register');
        var footer = document.querySelector('[data-proto-footer-cta]');
        if (!registerSection || !footer || typeof IntersectionObserver === 'undefined') {
            return;
        }

        var setAway = function (away) {
            footer.classList.toggle('is-away', away);
            footer.setAttribute('aria-hidden', away ? 'true' : 'false');
            var link = footer.querySelector('a');
            if (link) {
                if (away) {
                    link.setAttribute('tabindex', '-1');
                } else {
                    link.removeAttribute('tabindex');
                }
            }
        };

        var observer = new IntersectionObserver(
            function (entries) {
                entries.forEach(function (entry) {
                    setAway(entry.isIntersecting);
                });
            },
            {
                root: null,
                threshold: 0.2,
                rootMargin: '0px 0px -8% 0px',
            }
        );

        observer.observe(registerSection);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initDiscoverRegisterCta);
    } else {
        initDiscoverRegisterCta();
    }
})();
