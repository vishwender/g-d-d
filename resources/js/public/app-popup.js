document.addEventListener('DOMContentLoaded', function () {
    const popup = document.getElementById('appDownloadPopup');
    const storageKey = 'app-download-popup-closed';

    // Shown once per browser session.
    if (!popup || sessionStorage.getItem(storageKey)) {
        return;
    }

    let previousFocus = null;
    const isOpen = () => popup.classList.contains('is-visible');

    function open() {
        previousFocus = document.activeElement;
        popup.classList.add('is-visible');
        popup.setAttribute('aria-hidden', 'false');
        popup.querySelector('.app-download-popup__close').focus();
    }

    function close() {
        popup.classList.remove('is-visible');
        popup.setAttribute('aria-hidden', 'true');
        sessionStorage.setItem(storageKey, '1');
        previousFocus?.focus({ preventScroll: true });
    }

    // Wait while someone is filling in a field, so focus is never taken mid-entry.
    function openWhenIdle() {
        if (document.activeElement?.matches('input, select, textarea')) {
            setTimeout(openWhenIdle, 3000);
            return;
        }
        open();
    }

    setTimeout(openWhenIdle, 3000);

    popup.querySelectorAll('[data-app-popup-close]').forEach((element) => {
        element.addEventListener('click', close);
    });

    document.addEventListener('keydown', function (event) {
        if (!isOpen()) {
            return;
        }
        if (event.key === 'Escape') {
            close();
        } else if (event.key === 'Tab') {
            // Keep keyboard focus inside the dialog.
            const items = [...popup.querySelectorAll('a[href], button')];
            const first = items[0];
            const last = items[items.length - 1];
            if (event.shiftKey && document.activeElement === first) {
                event.preventDefault();
                last.focus();
            } else if (!event.shiftKey && document.activeElement === last) {
                event.preventDefault();
                first.focus();
            }
        }
    });
});
