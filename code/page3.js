document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('restaurantSearch');
    const cuisineOptions = document.querySelectorAll('.cuisine-option');

    searchInput.addEventListener('input', function() {
        const searchText = searchInput.value.toLowerCase();

        cuisineOptions.forEach(option => {
            const restaurantName = option.textContent.toLowerCase();
            if (restaurantName.startsWith(searchText)) {
                option.style.display = '';
            } else {
                option.style.display = 'none';
            }
        });
    });
});