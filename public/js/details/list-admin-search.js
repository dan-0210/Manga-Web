document.querySelectorAll('#searchForm select').forEach(select => {
    select.addEventListener('change', () => {
        document.getElementById('searchForm').submit();
    });
});