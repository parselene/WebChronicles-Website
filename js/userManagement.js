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

function openEditModal(userId) {
    fetch(`getUserData.php?user_id=${userId}`)
        .then(response => response.json())
        .then(user => {
            document.getElementById('editUserForm').user_id.value = user.user_id;
            document.getElementById('fname').value = user.fname;
            document.getElementById('lname').value = user.lname;
            document.getElementById('username').value = user.username;
            document.getElementById('bday').value = user.bday;
            document.getElementById('email').value = user.email;
            document.getElementById('password').value = user.password;

            document.getElementById('editModal').style.display = 'block';
        })
        .catch(error => console.error('Error:', error));
}

function closeEditModal() {
    document.getElementById('editModal').style.display = 'none';
    
}

function toggleMenu() {
    document.querySelector('.navLinks').classList.toggle('active');
  }