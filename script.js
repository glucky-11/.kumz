// Функция поиска
document.querySelector('.search-btn')?.addEventListener('click', function() {
    const query = document.querySelector('.search-input').value;
    if (query.trim()) {
        window.location.href = 'search.php?q=' + encodeURIComponent(query.trim());
    }
});

// Поиск по нажатию Enter
document.querySelector('.search-input')?.addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        const query = this.value;
        if (query.trim()) {
            window.location.href = 'search.php?q=' + encodeURIComponent(query.trim());
        }
    }
});