document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('addBookForm').addEventListener('submit', submitAddForm);
});

function openAddModal() {
    document.getElementById('addModal').style.display = 'block';
}

function closeAddModal() {
    document.getElementById('addModal').style.display = 'none';
    document.getElementById('addBookForm').reset();
}

function submitAddForm(event) {
    event.preventDefault();

    const form = document.getElementById('addBookForm');
    const formData = new FormData(form);

    const selectedCategory = document.getElementById('addCategory').value;
    if (!selectedCategory) {
        alert('Please select a category.');
        return;
    }
    formData.append('category', selectedCategory);

    if (!validateForm(formData)) {
        alert('Please fill in the required fields: Title, Author (Full), and Book Image.');
        return;
    }

    fetch('addBook.php', {
        method: 'POST',
        body: formData
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`Network response was not ok: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            alert('Book added successfully!');
            closeAddModal(); 
            location.reload();
        } else {
            alert('Error adding book: ' + data.message);
        }
    })
    .catch(error => {
        console.error('There was a problem with the add operation:', error);
        alert('An error occurred. Please try again.');
    });
}

function validateForm(formData) {
    const requiredFields = ['title', 'author_full', 'book_image'];
    for (let field of requiredFields) {
        if (!formData.get(field)) {
            return false;
        }
    }
    return true;
}

window.onclick = function(event) {
    const modal = document.getElementById('addModal');
    if (event.target === modal) {
        closeAddModal();
    }
}

function toggleMenu() {
    document.querySelector('.navLinks').classList.toggle('active');
  }
  



