document.getElementById('addAuthor').onclick = addAuthor;

function addAuthor() {
    // Hide the original "Add Author" icon
    document.getElementById('addAuthor').style.display = 'none';

    // Create a new input group
    const newGroup = document.createElement('div');
    newGroup.classList.add('author-group', 'new-input');

    // Create new input fields
    const firstNameInput = document.createElement('input');
    firstNameInput.type = 'text';
    firstNameInput.placeholder = 'First Name';
    firstNameInput.required = true;

    const lastNameInput = document.createElement('input');
    lastNameInput.type = 'text';
    lastNameInput.placeholder = 'Last Name';
    lastNameInput.required = true;

    // Create a new icon for the new input group
    const newIcon = document.createElement('i');
    newIcon.classList.add('bi', 'bi-plus-circle', 'addAuthor');
    newIcon.onclick = addAuthor; // Set the click event for the new icon

    // Append inputs and icon to the new group
    newGroup.appendChild(firstNameInput);
    newGroup.appendChild(lastNameInput);
    newGroup.appendChild(newIcon);

    // Append the new group to the container
    document.getElementById('author-container').appendChild(newGroup);

    // Hide the last "addAuthor" icon
    const icons = document.querySelectorAll('.addAuthor');
    if (icons.length > 1) {
        icons[icons.length - 2].style.display = 'none'; // Hide the second last icon
    }
}

function updateDays() {
    const monthSelect = document.getElementById("month");
    const daySelect = document.getElementById("day");
    const selectedMonth = parseInt(monthSelect.value);

    daySelect.innerHTML = '<option value="0">Day</option>';

    // Number of days in each month
    const daysInMonth = {
        1: 31, 
        2: 29, 
        3: 31, 
        4: 30, 
        5: 31, 
        6: 30, 
        7: 31, 
        8: 31, 
        9: 30,
        10: 31, 
        11: 30, 
        12: 31 
    };

    // Populate day options based on selected month
    if (selectedMonth) {
        const days = daysInMonth[selectedMonth];
        for (let day = 1; day <= days; day++) {
            const option = document.createElement("option");
            option.value = day;
            option.textContent = day;
            daySelect.appendChild(option);
        }
    }
}

function showCitation() {
    const title = document.getElementById('title').value;
    const edition = document.getElementById('edition').value;
    const volume = document.getElementById('volume').value;
    const publisher = document.getElementById('publisher').value;
    const doi = document.getElementById('doi').value;

    // Collects all author names
    const authorInputs = document.querySelectorAll('#author-container .author-group input[type="text"]');
    let authors = [];

    // Loop through the author input fields
    for (let i = 0; i < authorInputs.length; i += 2) {
        const authorFirst = authorInputs[i].value.trim();
        const authorLast = authorInputs[i + 1] ? authorInputs[i + 1].value.trim() : '';
        let authorName = '';

        // Construct author name
        if (authorFirst && authorLast) {
            authorName = `${authorLast}, ${authorFirst.charAt(0)}.`; 
        } else if (authorFirst) {
            authorName = authorFirst; // Just first name if last name is missing.
        } else if (authorLast) {
            authorName = authorLast; // Just last name if first name is missing.
        }

        if (authorName) {
            authors.push(authorName);
        }
    }

    // Join authors with a comma for the citation
    const authorFull = authors.join(', ');

    // Construct citation text
    const year = new Date().getFullYear();
    let citationText = `${authorFull} (${year}). ${title}. ${publisher}`;
    if (doi) {
        citationText += `. https://doi.org/${doi}`;
    }

    // Update the citation output in the popup
    document.getElementById('citation-output').innerText = citationText;

    // Update parenthetical and narrative citations
    const parentheticalCitation = `(${authorFull}, ${year})`;
    const narrativeCitation = `${authorFull} (${year})`;

    document.getElementById('popup-parenthetical').innerText = parentheticalCitation;
    document.getElementById('popup-narrative').innerText = narrativeCitation;

    // Show the popup
    const popup = document.getElementById('citation-popup');
    popup.classList.remove('hidden');
    popup.style.display = 'block';
}

function hideCitation() {
    const popup = document.getElementById('citation-popup');
    popup.classList.add('hidden'); 
    popup.style.display = 'none'; 
}

function editCitation() {
    hideCitation(); 

    const form = document.querySelector('.citation-generator form');
    form.querySelector('input, select').focus();
}

function closeCitation() {
    hideCitation();

    const form = document.querySelector('.citation-generator form');
    form.querySelector('input, select').focus();
}

function copyCitation() {
    // Retrieves text to copy
    const citationText = document.querySelector('.text').innerText;

    // Create a temporary textarea element to hold the citation text
    const textarea = document.createElement('textarea');
    textarea.value = citationText;
    document.body.appendChild(textarea);

    // Select the text in the textarea
    textarea.select();

    // Copy the selected text to the clipboard
    document.execCommand('copy');

    // Remove the temporary textarea
    document.body.removeChild(textarea);

    alert('Citation copied to clipboard!');
}

// Same logic with the first citation function
function copyCitationParenthetical() { 
    const citationText = document.querySelector('#popup-parenthetical').innerText;

    const textarea = document.createElement('textarea');
    textarea.value = citationText;
    document.body.appendChild(textarea);

    textarea.select();

    document.execCommand('copy');

    document.body.removeChild(textarea);

    alert('Parenthetical citation copied to clipboard!');
}

// Same logic with the first citation function
function copyCitationNarrative() {
    const citationText = document.querySelector('#popup-narrative').innerText;

    const textarea = document.createElement('textarea');
    textarea.value = citationText;
    document.body.appendChild(textarea);

    textarea.select();

    document.execCommand('copy');

    document.body.removeChild(textarea);

    alert('Narrative citation copied to clipboard!');
}

// To reset the forms in case they want to make another citation without leaving the page
function clearForm() {
    document.getElementById('search-title').value = '';
    document.getElementById('title').value = '';
    document.querySelector('input[name="author_first"]').value = '';
    document.querySelector('input[name="author_last"]').value = '';
    document.getElementById('edition').value = '';
    document.getElementById('volume').value = '';
    document.getElementById('publisher').value = '';
    document.getElementById('doi').value = '';
}