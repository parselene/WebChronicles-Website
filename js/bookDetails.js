
function openAgeModal() {
    const modal = document.getElementById("ageModal");
    if (modal) {
      modal.style.display = "flex";
    }
  }
  
  // Show modal on DOM content load if the user is under 18
  document.addEventListener("DOMContentLoaded", openAgeModal);
function goBack() {
    var specificPage = 'chapters.php'; // Replace with the specific page URL
    var referrer = document.referrer; // The previous page's URL

    // Log to check if the function is being called
    console.log("Function goBack() called.");
    console.log("Referrer: " + referrer); // Debugging to check referrer
    
    if (referrer === '') {
        console.log("No referrer detected.");
    } else if (referrer.indexOf(specificPage) !== -1) {
        console.log("Referrer matches " + specificPage);
        
        if (Fallback1()) {
            console.log("Redirecting to recentlyRead.php");
            window.location.href = 'recentlyRead.php'; // Redirect to fallback1
        } else {
            console.log("Redirecting to category.php");
            window.location.href = 'category.php'; // Redirect to fallback2
        }
    } else if (history.length > 1) {
        console.log("Using history.back()");
        history.back(); // Go back to the previous page
    } else {
        console.log("No history or referrer, redirecting to userHomepage.html");
        window.location.href = 'userHomepage.html'; // Fallback URL if no history
    }
}

function Fallback1() {
    var currentDate = new Date();
    var conditionMet = currentDate.getHours() % 2 === 0; // Example condition
    console.log("Fallback1 condition: " + conditionMet);
    return conditionMet;
}
