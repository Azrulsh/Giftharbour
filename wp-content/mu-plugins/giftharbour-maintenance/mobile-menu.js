/* GiftHarbour: keyboard support for the Woostify mobile menu. */
(function () {
    'use strict';
    var opener = null;
    var selector = '.toggle-sidebar-menu-btn';
    function syncButtons() {
        var open = document.documentElement.classList.contains('sidebar-menu-open');
        document.querySelectorAll(selector).forEach(function (button) {
            if (button.tagName !== 'BUTTON') {
                button.setAttribute('role', 'button');
                button.setAttribute('tabindex', '0');
            }
            button.setAttribute('aria-expanded', String(open));
        });
    }
    document.addEventListener('click', function (event) {
        var target = event.target instanceof Element ? event.target.closest(selector) : null;
        if (target) {
            opener = target;
        }
    }, true);
    document.addEventListener('keydown', function (event) {
        var target = event.target instanceof Element ? event.target.closest(selector) : null;
        if (target && target.tagName !== 'BUTTON' && (event.key === 'Enter' || event.key === ' ')) {
            event.preventDefault();
            target.click();
            return;
        }
        if (event.key !== 'Escape' || !document.documentElement.classList.contains('sidebar-menu-open')) {
            return;
        }
        document.documentElement.classList.remove('sidebar-menu-open');
        if (typeof window.onTouchStart === 'function') {
            window.onTouchStart(false);
        }
        if (opener && document.contains(opener)) {
            opener.focus();
        }
    });
    new MutationObserver(syncButtons).observe(document.documentElement, {attributes: true, attributeFilter: ['class']});
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', syncButtons);
    } else {
        syncButtons();
    }
}());