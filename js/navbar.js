// Wait for the DOM to load before running the script
window.addEventListener('DOMContentLoaded', () => {
  // Get the modal
  var modal = document.getElementById("authModal");
  // Get the button that opens the modal
  var btn = document.getElementById("openModalBtn");

  // When the user clicks the button, open the modal 
  btn.onclick = function() {
    modal.style.display = "block";
  }

  // When the user clicks anywhere outside of the modal, close it
  window.onclick = function(event) {
    if (event.target == modal) {
      modal.style.display = "none";
    }
  }

  // Dropdown functionality
  const dropdownToggle = document.querySelector(".dropdown-toggle");
  const dropdownMenu = document.querySelector(".dropdownMenu");
  const arrow = document.querySelector(".arrow");

  dropdownToggle.addEventListener("click", function(e) {
    e.preventDefault();  // Prevent the default action of the link
    dropdownMenu.classList.toggle("show");
    arrow.classList.toggle("up");  // Toggle arrow direction
  });

  // Dark mode toggle
  const toggleSwitch = document.getElementById('toggleSwitch');

  // Check localStorage for dark mode preference on page load
  const darkModeEnabled = localStorage.getItem('darkMode') === 'enabled';
  if (darkModeEnabled) {
    toggleSwitch.checked = true;
    applyDarkMode(); // Apply dark mode if it was previously enabled
  }

  // Listen for toggle switch changes
  toggleSwitch.addEventListener('change', function() {
    if (toggleSwitch.checked) {
      applyDarkMode();
      localStorage.setItem('darkMode', 'enabled'); // Save preference
    } else {
      removeDarkMode();
      localStorage.setItem('darkMode', 'disabled'); // Save preference
    }
  });

  // Function to apply dark mode
  function applyDarkMode() {
    document.body.classList.add('dark-mode'); // Apply the class for navbar.css styling
    loadDarkModeStyles(); // Dynamically load the rest of the darkmode.css styles
  }

  // Function to remove dark mode
  function removeDarkMode() {
    document.body.classList.remove('dark-mode'); // Remove the class for navbar.css styling
    removeDarkModeStyles(); // Remove the darkmode.css styles
  }

  // Dynamically load the darkmode.css file
  function loadDarkModeStyles() {
    // Check if dark mode CSS is already loaded
    let darkModeLink = document.getElementById('dark-mode-css');

    if (!darkModeLink) {
      // If it's not, create a new <link> element
      darkModeLink = document.createElement('link');
      darkModeLink.id = 'dark-mode-css';
      darkModeLink.rel = 'stylesheet';
      darkModeLink.href = 'css/darkmode.css'; // Ensure this path is correct
      document.head.appendChild(darkModeLink);
    }
  }

  // Remove the darkmode.css file
  function removeDarkModeStyles() {
    const darkModeLink = document.getElementById('dark-mode-css');
    if (darkModeLink) {
      document.head.removeChild(darkModeLink);
    }

}
});

