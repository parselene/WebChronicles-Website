document.addEventListener("DOMContentLoaded", function() {
    document.getElementById("addBookId").value = selectedBookId;
});


// Function to open the Add Modal
function openAddModal() {
    document.getElementById("addModal").style.display = "block"; // Show the modal
}

// Function to close the Add Modal
function closeAddModal() {
    document.getElementById("addModal").style.display = "none";
}

// Function to open the Edit Modal
function openEditModal(bookId, chapterId, chapterNum, chapterTitle) {
    // Set the book ID and chapter ID in hidden inputs
    document.getElementById('edit_book_id').value = bookId;
    document.getElementById('edit_chapter_id').value = chapterId;

    // Populate other fields with the passed values
    document.getElementById('edit_chapter_num').value = chapterNum;
    document.getElementById('edit_chapter_title').value = chapterTitle;

    // Display the modal
    document.getElementById('editModal').style.display = 'block';
}


// Function to close the Edit Modal
function closeEditModal() {
    document.getElementById("editModal").style.display = "none";
}

// Initialize when the DOM is fully loaded
document.addEventListener('DOMContentLoaded', function() {
    let chapterIdToDelete = null; 

    // Function to open the delete modal
    window.openDeleteModal = function(chapterId) {
        chapterIdToDelete = chapterId; 
        document.getElementById('deleteModal').style.display = 'block'; 
    };

    // Function to close the delete modal
    window.closeDeleteModal = function() {
        document.getElementById('deleteModal').style.display = 'none'; 
    };

    // Confirm delete action
    const confirmDeleteButton = document.getElementById('confirmDelete');
    if (confirmDeleteButton) {
        confirmDeleteButton.onclick = function() {
            console.log("Chapter ID to delete:", chapterIdToDelete); 
            if (chapterIdToDelete) {
                window.location.href = 'deleteChapter.php?chapter_id=' + chapterIdToDelete;
            }
        };
    } else {
        console.error("Confirm delete button not found!");
    }
});

function toggleMenu() {
    document.querySelector('.navLinks').classList.toggle('active');
  }