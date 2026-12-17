/**
 * Product Category Grid: on small screens, merge every card row of a block
 * into its first row (in serial order) so the masonry layout flows as one list.
 * Each block instance is handled separately.
 */
(function () {
    'use strict';

    var BREAKPOINT = 991;

    function mergeRows(section) {
        var rows = Array.prototype.slice.call(section.querySelectorAll('.product-grid > .card-row'));
        if (rows.length < 2) {
            return;
        }

        var firstRow = rows[0];
        rows.slice(1).forEach(function (row) {
            while (row.firstElementChild) {
                firstRow.appendChild(row.firstElementChild);
            }
            row.remove();
        });
    }

    function run() {
        if (window.innerWidth >= BREAKPOINT) {
            return;
        }
        document.querySelectorAll('.block-wc-category-grid').forEach(mergeRows);
    }

    var timer;
    function onResize() {
        clearTimeout(timer);
        timer = setTimeout(run, 150);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', run);
    } else {
        run();
    }
    window.addEventListener('resize', onResize);
})();
