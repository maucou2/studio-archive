(() => {
    const toggle = document.querySelector('.navigation-toggle[aria-controls]');
    if (!toggle || typeof window.matchMedia !== 'function') {
        return;
    }

    const navigation = document.getElementById(toggle.getAttribute('aria-controls'));
    const firstLink = navigation?.querySelector('a[href]');
    const mobileViewport = window.matchMedia('(max-width: 768px)');
    if (!firstLink || typeof mobileViewport.addEventListener !== 'function') {
        return;
    }

    function setMenuOpen(open) {
        toggle.setAttribute('aria-expanded', String(open));
        navigation.hidden = !open;
    }

    function syncViewport() {
        const focusedElement = document.activeElement;

        if (mobileViewport.matches) {
            toggle.hidden = false;
            if (navigation.contains(focusedElement)) {
                toggle.focus();
            }
            setMenuOpen(false);
            return;
        }

        setMenuOpen(true);
        if (focusedElement === toggle) {
            firstLink.focus();
        }
        toggle.hidden = true;
    }

    function handleToggle() {
        setMenuOpen(toggle.getAttribute('aria-expanded') === 'false');
    }

    function handleEscape(event) {
        if (event.key !== 'Escape' || toggle.hidden || navigation.hidden) {
            return;
        }

        event.preventDefault();
        toggle.focus();
        setMenuOpen(false);
    }

    toggle.addEventListener('click', handleToggle);
    toggle.addEventListener('keydown', handleEscape);
    navigation.addEventListener('keydown', handleEscape);
    mobileViewport.addEventListener('change', syncViewport);
    syncViewport();
})();
