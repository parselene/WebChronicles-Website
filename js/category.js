window.addEventListener('DOMContentLoaded', () => {
    const filterButton = document.querySelector('.filter-button');
    const clearButton = document.getElementById('clear-button');
    const dropdowns = document.querySelectorAll('.filter-dropdown');
    const filterResultSection = document.getElementById('filter-result');
    const booksContainer = document.getElementById('books-container');

    // Check if buttons exist to prevent null reference errors
    if (filterButton) {
        filterButton.addEventListener('click', (event) => {
            event.preventDefault(); 

            // Show the clear button and hide the filter button
            clearButton.style.display = 'inline-block';
            filterButton.style.display = 'none';

            // Disable dropdowns
            toggleDropdowns(true);

            // Gather selected values
            const author = document.querySelector('select[name="author"]').value;
            const category = document.querySelector('select[name="category"]').value;
            const genre = document.querySelector('select[name="genre"]').value;
            const year = document.querySelector('select[name="year"]').value;

            // Make AJAX request to filterHandler.php
            $.post('filterHandler.php', { author, category, genre, year }, (data) => {
                console.log("Response data:", data); 
                try {
                    const books = data; 
                    booksContainer.innerHTML = ''; 

                    if (books.length > 0) {
                        books.forEach(book => {
                            const bookItem = document.createElement('div');
                            bookItem.className = 'book-item';
                            bookItem.innerHTML = `
                                <a href="bookDetails.php?book_id=${book.book_id}">
                                    <img class="img" src="photos/${book.book_image}" alt="${book.title} cover">
                                    <h2 class="title">${book.title}</h2>
                                    <h3 class="author">${book.author_full}</h3>
                                </a>`;
                            booksContainer.appendChild(bookItem);
                        });
                    } else {
                        booksContainer.innerHTML = "<p>No books available based on the selected filters.</p>";
                    }
                    filterResultSection.style.display = 'block';
                } catch (error) {
                    console.error("Failed to parse JSON:", error);
                    console.log("Data received:", data);
                    
                    booksContainer.innerHTML = "<p>There was an error processing your request. Please try again later.</p>";
                }
            });
        });
    }

    // Add event listener to the clear button
    if (clearButton) {
        clearButton.addEventListener('click', () => {
            dropdowns.forEach(dropdown => {
                dropdown.selectedIndex = 0;
            });

            clearButton.style.display = 'none';
            filterButton.style.display = 'inline-block';

            toggleDropdowns(false);

            filterResultSection.style.display = 'none';
        });
    }

    // Function to reset filters on page load
    function resetFiltersOnLoad() {
        const isAnySelected = Array.from(dropdowns).some(dd => dd.selectedIndex > 0);
        
        clearButton.style.display = isAnySelected ? 'inline-block' : 'none';
        filterButton.style.display = isAnySelected ? 'none' : 'inline-block';
    }

    resetFiltersOnLoad();

    // Function to toggle dropdowns (enable or disable)
    function toggleDropdowns(disable) {
        dropdowns.forEach(dropdown => {
            dropdown.disabled = disable;
        });
    }
});





