$(document).ready(function() {
    var rating_data = 0;

    // Get book_id from the URL
    var urlParams = new URLSearchParams(window.location.search);
    var book_id = urlParams.get('book_id');

    // Show the review modal when the button is clicked
    $('#add_review').click(function() {
        $('#review_modal').modal('show');
    });

    // Highlight stars on mouse enter
    $(document).on('mouseenter', '.submit_star', function() {
        var rating = $(this).data('rating');
        reset_background();
        for (var count = 1; count <= rating; count++) {
            $('#submit_star_' + count).addClass('text-warning');
        }
    });

    // Reset star background
    function reset_background() {
        for (var count = 1; count <= 5; count++) {
            $('#submit_star_' + count).removeClass('text-warning').addClass('star-light');
        }
    }

    // Restore star color on mouse leave
    $(document).on('mouseleave', '.submit_star', function() {
        reset_background();
        for (var count = 1; count <= rating_data; count++) {
            $('#submit_star_' + count).removeClass('star-light').addClass('text-warning');
        }
    });

    // Set rating data on star click
    $(document).on('click', '.submit_star', function() {
        rating_data = $(this).data('rating');
    });

    // Handle review submission
    $('#save_review').click(function() {
        if (rating_data === 0) {
            alert("Please select a star rating.");
            return false;
        }

        var user_review = $('#user_review').val(); // Comment is optional
        
        $.ajax({
            url: "submit_rating.php",
            method: "POST",
            data: {
                rating_data: rating_data,
                user_review: user_review,
                book_id: book_id
            },
            success: function(data) {
                $('#review_modal').modal('hide');
                alert(data); // Show success message

                // Clear modal
                rating_data = 0;
                reset_background(); 
                $('#user_review').val(''); 
            },
            error: function(jqXHR, textStatus, errorThrown) {
                console.error("AJAX error: ", textStatus, errorThrown);
                alert("Failed to submit review. Please try again.");
            }
        });
    });
});
