function siteMergeCardRowsSerial() {
    const sections = document.querySelectorAll(".block-product-grid");

    sections.forEach((section, index) => {
        const sectionId = section.getAttribute("id") || "grid-section-" + (index + 1);
        const rows = Array.from(section.querySelectorAll(".card-row.card-grid.d-flex.flex-direction-row.flex-wrap"));
        if (rows.length < 2) return; // nothing to merge

        // Collect all .card-item in order from all rows
        const allCards = [];
        rows.forEach(row => {
            row.querySelectorAll(".card-item").forEach(card => allCards.push(card));
        });

        const firstRow = rows[0];
        firstRow.innerHTML = ""; // clear existing items

        // Append all cards in original serial order
        allCards.forEach(card => firstRow.appendChild(card));

        // Remove all extra rows except the first
        rows.slice(1).forEach(row => row.remove());

     //   console.log(` Merged in serial order in section: ${sectionId}`);
    });
}

function siteHandleResizeSerial() {
    if (window.innerWidth < 991) {
        siteMergeCardRowsSerial();
    }
}

document.addEventListener("DOMContentLoaded", siteHandleResizeSerial);
window.addEventListener("resize", siteHandleResizeSerial);

/* function siteMergeCardRows() {
    const sections = document.querySelectorAll(".block-product-grid");

    sections.forEach((section, index) => {
        const sectionId = section.getAttribute("id") || "grid-section-" + (index + 1);
        const rows = section.querySelectorAll(".card-row.card-grid.d-flex.flex-direction-row.flex-wrap");
        if (rows.length < 2) return; // nothing to merge

        const firstRow = rows[0];

        // Collect and move all .card-item from 2nd, 3rd... rows into first row
        for (let i = 1; i < rows.length; i++) {
            const row = rows[i];
            const cards = row.querySelectorAll(".card-item");
            cards.forEach(card => firstRow.appendChild(card));
            row.remove(); // remove the extra parent div
        }

        console.log(` Merged and cleaned extra rows in section: ${sectionId}`);
    });
}

function siteHandleResize() {
    if (window.innerWidth < 991) {
        siteMergeCardRows();
    }
}

document.addEventListener("DOMContentLoaded", siteHandleResize);
window.addEventListener("resize", siteHandleResize); */