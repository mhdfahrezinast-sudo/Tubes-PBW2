
document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.getElementById('destinationSearch');
    const searchButton = document.getElementById('searchButton');
    const categoryButtons = document.querySelectorAll('.category-btn');
    const destinationCards = document.querySelectorAll('.destination-card');
    const emptyMessage = document.getElementById('destinationEmpty');

    let selectedCategory = 'all';

    function filterDestinations() {
        const keyword = searchInput.value.toLowerCase().trim();
        let visibleCount = 0;

        destinationCards.forEach(function (card) {
            const name = card.dataset.name.toLowerCase();
            const category = card.dataset.category;

            const matchKeyword = name.includes(keyword);

            const matchCategory =
                selectedCategory === 'all' ||
                category === selectedCategory;

            if (matchKeyword && matchCategory) {
                card.style.display = 'flex';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });

        emptyMessage.style.display =
            visibleCount === 0 ? 'block' : 'none';
    }

    categoryButtons.forEach(function (button) {
        button.addEventListener('click', function () {

            categoryButtons.forEach(function (btn) {
                btn.classList.remove('active');
            });

            button.classList.add('active');

            selectedCategory = button.dataset.category;

            filterDestinations();
        });
    });

    searchButton.addEventListener('click', filterDestinations);

    searchInput.addEventListener('input', filterDestinations);

    searchInput.addEventListener('keydown', function (event) {
        if (event.key === 'Enter') {
            filterDestinations();
        }
    });

});
