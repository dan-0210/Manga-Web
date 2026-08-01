document.addEventListener('DOMContentLoaded', () => {
    const html = document.documentElement;
    const themeBtn = document.getElementById('toggle-theme-btn');
    
    if (!themeBtn) return;
    
    const darkIcon = themeBtn.querySelector('.theme-icon-dark');
    const lightIcon = themeBtn.querySelector('.theme-icon-light');

    // Update theme icons visibility
    function updateThemeIcons(theme) {
        if (theme === 'dark') {
            darkIcon.classList.remove('d-none');
            lightIcon.classList.add('d-none');
        } else {
            darkIcon.classList.add('d-none');
            lightIcon.classList.remove('d-none');
        }
    }

    // Apply theme
    function applyTheme(theme) {
        // Set theme attribute
        html.setAttribute('data-bs-theme', theme);
        
        // Update icons
        updateThemeIcons(theme);
        
        // Save to localStorage
        localStorage.setItem('theme', theme);
    }

    // Get current theme from localStorage or system preference
    const currentTheme = localStorage.getItem('theme') || 
        (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');

    // Set initial theme and icons
    updateThemeIcons(currentTheme);

    // Handle theme toggle click
    themeBtn.addEventListener('click', () => {
        const newTheme = html.getAttribute('data-bs-theme') === 'light' ? 'dark' : 'light';
        applyTheme(newTheme);
    });
});