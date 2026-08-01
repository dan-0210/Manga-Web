// Theme management
document.addEventListener('DOMContentLoaded', function() {
    const toggleBtn = document.getElementById('toggle-theme-btn');
    const darkIcon = document.querySelector('.theme-icon-dark');
    const lightIcon = document.querySelector('.theme-icon-light');
    
    function updateThemeIcons(theme) {
        if (theme === 'dark') {
            darkIcon.classList.remove('d-none');
            lightIcon.classList.add('d-none');
        } else {
            darkIcon.classList.add('d-none');
            lightIcon.classList.remove('d-none');
        }
    }

    // Khởi tạo icon dựa trên theme hiện tại
    updateThemeIcons(document.documentElement.getAttribute('data-bs-theme'));

    // Xử lý sự kiện click toggle theme
    toggleBtn.addEventListener('click', function() {
        const currentTheme = document.documentElement.getAttribute('data-bs-theme');
        const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
        
        document.documentElement.setAttribute('data-bs-theme', newTheme);
        localStorage.setItem('theme', newTheme);
        updateThemeIcons(newTheme);
    });
});

// Các function tiện ích khác
function confirmDelete(id, title) {
    document.getElementById('mangaTitle').textContent = title;
    document.getElementById('deleteForm').action = '/admin/manga/delete/' + id;
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}

function resetSearch() {
    window.location.href = window.location.pathname;
}

// Auto-submit form khi thay đổi select
document.addEventListener('DOMContentLoaded', function() {
    const searchForm = document.getElementById('searchForm');
    if (searchForm) {
        searchForm.querySelectorAll('select').forEach(select => {
            select.addEventListener('change', () => {
                searchForm.submit();
            });
        });
    }
});