function openEditModal(button) { 
    const bookId = button.getAttribute('data-id');

    if (!bookId) {
        alert('Invalid book ID.');
        return;
    }

    const loadingIndicator = document.getElementById('loadingIndicator');
    loadingIndicator.style.display = 'block';

    $.ajax({
        url: 'getBookforEdit.php',
        method: 'POST',
        data: { book_id: bookId },
        dataType: 'json',
        success: function(response) {
            loadingIndicator.style.display = 'none';

            if (response.status === 'success') {
                const book = response.data;

                document.getElementById('editBookId').value = book.book_id;
                document.getElementById('editTitle').value = book.title || '';
                document.getElementById('editAuthorFull').value = book.author_full || '';
                document.getElementById('editAuthorFirst').value = book.author_first || '';
                document.getElementById('editAuthorLast').value = book.author_last || '';
                document.getElementById('editSummary').value = book.summary || '';
                document.getElementById('editPublicationDate').value = book.publication_date || '';
                document.getElementById('editEdition').value = book.edition || '';
                document.getElementById('editVolume').value = book.volume || '';
                document.getElementById('editPublisher').value = book.publisher || '';
                document.getElementById('editDoi').value = book.doi || '';
                document.getElementById('editWarning').value = book.warning || '';

                const bookImage = document.getElementById('editBookImageDisplay');
                bookImage.src = book.book_image ? `photos/${book.book_image}` : ' ';
                bookImage.style.display = book.book_image ? 'block' : 'none';

                // Set genres checkboxes
                const genres = book.genres.map(g => g.genre_id);
                document.querySelectorAll('input[name="genres[]"]').forEach(input => {
                    input.checked = genres.includes(parseInt(input.value));
                });

                // Set category dropdown
                const categorySelect = document.getElementById('editCategory');
                if (categorySelect) {
                    categorySelect.value = book.category ? book.category.category_id : '';
                } else {
                    console.error('Category select element not found.');
                }

                document.getElementById('editModal').style.display = 'block';
            } else {
                alert('Failed to fetch book details: ' + response.message);
            }
        },
        error: function() {
            loadingIndicator.style.display = 'none';
            alert('Error while fetching book details.');
        }
    });
}

function closeEditModal() {
    document.getElementById('editBookId').value = '';
    document.getElementById('editTitle').value = '';
    document.getElementById('editAuthorFull').value = '';
    document.getElementById('editAuthorFirst').value = '';
    document.getElementById('editAuthorLast').value = '';
    document.getElementById('editSummary').value = '';
    document.getElementById('editPublicationDate').value = '';
    document.getElementById('editEdition').value = '';
    document.getElementById('editVolume').value = '';
    document.getElementById('editPublisher').value = '';
    document.getElementById('editDoi').value = '';
    document.getElementById('editWarning').value = '';
    
    document.querySelectorAll('input[name="genres[]"]').forEach(input => {
        input.checked = false;
    });

    document.getElementById('editCategory').value = '';

    document.getElementById('editModal').style.display = 'none';
}

function submitEditForm(event) {
    event.preventDefault();

    const form = document.getElementById('editBookForm');
    const formData = new FormData(form);

    fetch('editBook.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Book updated successfully!');
            closeEditModal();
            location.reload();
        } else {
            alert('Error updating book: ' + data.message);
        }
    })
    .catch(error => {
        console.error('There was a problem with the edit operation:', error);
        alert('Error updating book. Please try again.');
    });
}

document.getElementById('editBookForm').addEventListener('submit', submitEditForm);
