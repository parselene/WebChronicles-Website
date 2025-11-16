function openDetailsModal(button) {
    const bookId = button.getAttribute('data-id');

    fetch(`getBook.php?book_id=${bookId}`)
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            if (!data.success) {
                alert(data.message || 'Error fetching book details.');
                return;
            }

            populateModal(data.book);
            document.getElementById('detailsModal').style.display = 'block'; 
        })
        .catch(error => {
            console.error('Error fetching book details:', error);
            alert('An error occurred while fetching book details. Please try again.');
        });
}

// Function to populate the modal with book details
function populateModal(book) {
    const fields = {
        viewTitle: book.title || 'N/A',
        viewAuthor: book.author_full || 'N/A',
        viewSummary: book.summary || 'N/A',
        viewPublicationDate: book.publication_date || 'N/A',
        viewEdition: book.edition || 'N/A',
        viewVolume: book.volume || 'N/A',
        viewPublisher: book.publisher || 'N/A',
        viewDoi: book.doi || 'N/A',
        viewWarning: book.warning || 'N/A',
        viewGenre: book.genres_display || 'N/A',
        viewCategory: book.categories_display ? book.categories_display.split(',')[0] : 'N/A',
    };

    for (const [id, value] of Object.entries(fields)) {
        const element = document.getElementById(id);
        if (element) {
            element.innerText = value;
        }
    }

    // Handle the book image
    const imageElement = document.getElementById('viewBookImage');
    if (imageElement) {
        imageElement.src = book.book_image ? `photos/${book.book_image}` : 'placeholder.jpg';
    }
}

// Function to close the book details modal
function closeDetailsModal() {
    document.getElementById('detailsModal').style.display = 'none'; 
    clearModal();
}

// Function to clear modal content
function clearModal() {
    const fields = [
        'viewTitle', 
        'viewAuthor', 
        'viewSummary', 
        'viewPublicationDate', 
        'viewEdition', 
        'viewVolume', 
        'viewPublisher', 
        'viewDoi', 
        'viewGenre', 
        'viewCategory', 
        'viewWarning'
    ];

    fields.forEach(id => {
        const element = document.getElementById(id);
        if (element) {
            element.innerText = '';
        }
    });

    const imageElement = document.getElementById('viewBookImage');
    if (imageElement) {
        imageElement.src = 'placeholder.jpg';
    }
}






