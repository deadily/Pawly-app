const filterBtn = document.getElementById('filter-toggle-btn');
const filterCloseBtn = document.getElementById('filter-close-btn');
const filterDropdown = document.getElementById('filter-dropdown');

if (filterBtn && filterDropdown) {
    filterBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        filterDropdown.classList.toggle('is-hidden');
    });

    filterCloseBtn?.addEventListener('click', () => {
        filterDropdown.classList.add('is-hidden');
    });

    document.addEventListener('click', (e) => {
        if (!filterDropdown.contains(e.target) && !filterBtn.contains(e.target)) {
            filterDropdown.classList.add('is-hidden');
        }
    });
}
