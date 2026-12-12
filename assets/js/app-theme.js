(() => {
    if (window.__apklaporThemeInitialized) {
        return;
    }
    window.__apklaporThemeInitialized = true;

    const root = document.documentElement;
    let toggle = document.getElementById('themeToggle');
    if (!toggle) {
        toggle = document.createElement('button');
        toggle.id = 'themeToggle';
        toggle.type = 'button';
        toggle.className = 'app-theme-toggle';
        toggle.innerHTML = '<i aria-hidden="true"></i><span class="theme-toggle-label"></span>';
    }

    const toggleSlot = document.querySelector('[data-theme-toggle-slot]');
    if (toggleSlot) {
        toggle.classList.add('app-theme-toggle--inline');
        toggleSlot.appendChild(toggle);
    } else if (!toggle.isConnected) {
        document.body.appendChild(toggle);
    }

    const icon = toggle.querySelector('i');
    let label = toggle.querySelector('.theme-toggle-label');
    if (!label) {
        label = document.createElement('span');
        label.className = 'theme-toggle-label';
        toggle.appendChild(label);
    }

    const updateToggle = () => {
        const isLight = root.dataset.theme === 'light';
        document.body.classList.toggle('light', isLight);
        icon.className = isLight ? 'fa-solid fa-moon' : 'fa-solid fa-sun';
        label.textContent = isLight ? 'Mode gelap' : 'Mode terang';
        toggle.setAttribute('aria-label', isLight ? 'Aktifkan mode gelap' : 'Aktifkan mode terang');
        toggle.setAttribute('aria-pressed', String(isLight));
    };

    updateToggle();
    toggle.addEventListener('click', () => {
        const nextTheme = root.dataset.theme === 'light' ? 'dark' : 'light';
        root.dataset.theme = nextTheme;
        localStorage.setItem('apklapor-theme', nextTheme);
        updateToggle();
    });
})();
