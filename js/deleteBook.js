// Function to open the delete confirmation modal
function openDeleteModal(button) {
    const bookId = button.getAttribute('data-id');
    document.getElementById('confirmDelete').onclick = function() {
        deleteBook(bookId);
    };
    document.getElementById('deleteModal').style.display = 'block';
}

// Function to delete the book and its chapters
function deleteBook(bookId) {
    fetch('deleteBook.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: new URLSearchParams({ book_id: bookId })
    })
    .then(response => {
        return response.json();
    })
    .then(data => {
        if (data.success) {
            alert('Book and related chapters deleted successfully!');
            location.reload();
        } else {
            alert('Error deleting book: ' + data.message);
        }
    })
    .catch(error => {
        console.error('There was a problem with the delete operation:', error);
        alert('Error deleting book. Please try again.');
    });
}

// Function to close the delete confirmation modal
function closeDeleteModal() {
    document.getElementById('deleteModal').style.display = 'none';
}
