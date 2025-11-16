let pdfDoc = null,
    pageNum = 1,
    pageIsRendering = false,
    pageNumIsPending = null;

let scale = 1.5; 
const canvas = document.querySelector('#pdf-render');
const ctx = canvas.getContext('2d');

const renderPage = num => {
    pageIsRendering = true;

    // Get the page
    pdfDoc.getPage(num).then(page => {
        const viewport = page.getViewport({ scale });

        // Set the canvas dimensions
        canvas.height = viewport.height;
        canvas.width = viewport.width;

        const renderCtx = {
            canvasContext: ctx,
            viewport
        };

        page.render(renderCtx).promise.then(() => {
            pageIsRendering = false;

            if (pageNumIsPending !== null) {
                renderPage(pageNumIsPending);
                pageNumIsPending = null;
            }
        });

        // Update page numbers
        document.querySelector('#page-num').textContent = num;
    });
};

// Function to show the previous page
const showPrevPage = () => {
    if (pageNum <= 1) return;
    pageNum--;
    renderPage(pageNum);
};

// Function to show the next page
const showNextPage = () => {
    if (pageNum >= pdfDoc.numPages) return;
    pageNum++;
    renderPage(pageNum);
};

// Load the PDF document
pdfjsLib.getDocument(pdfUrl).promise.then(pdfDoc_ => {
    pdfDoc = pdfDoc_;
    document.querySelector('#page-count').textContent = pdfDoc.numPages;
    renderPage(pageNum);
}).catch(error => {
    console.error("Error loading PDF:", error);
});

// Event listeners for page navigation
document.querySelector('#prev-page').addEventListener('click', showPrevPage);
document.querySelector('#next-page').addEventListener('click', showNextPage);

// Add resize event listener
window.addEventListener('resize', () => {
    renderPage(pageNum); 
});

// Zoom functionality
window.addEventListener('wheel', (event) => {
    event.preventDefault(); 

    if (event.ctrlKey) { 
        if (event.deltaY < 0) {
            scale += 0.1; 
        } else {
            scale = Math.max(0.1, scale - 0.1); 
        }
        renderPage(pageNum); 
    }
});
