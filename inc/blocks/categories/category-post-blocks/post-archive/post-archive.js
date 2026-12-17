jQuery(function($){

    let page = 1;
    let loading = false;
    let currentCategory = 'all'; 
    const perPage = 6;

    const loadMoreBtn = $('.btn-group .btn:first-child');
    const loadMoreTextOriginal = loadMoreBtn.text();

    function showLoading() {
        loadMoreBtn.text("Loading...");
        loadMoreBtn.addClass("disabled");
    }

    function hideLoading() {
        loadMoreBtn.text(loadMoreTextOriginal);
        loadMoreBtn.removeClass("disabled");
    }
    
    // Updates the visual progress bar based on text content
    function site_update_progress_bar() {
        const p = document.querySelector('.pagination-results p');
        const bar = document.querySelector('.progress-bar .bar-line');
    
        if (!p || !bar) return;
    
        const text = p.innerText.match(/Showing\s+(\d+)\s+of\s+(\d+)/i);
        if (!text) return;
    
        const showing = parseInt(text[1]);
        const total = parseInt(text[2]);
    
        const percent = Math.min(100, Math.round((showing / total) * 100));
    
        bar.style.width = percent + "%";
    }
    
    // -------------------------------------------------------------------
    // INIT: Checks URL parameter 'category' and sets the initial state
    // -------------------------------------------------------------------
    function initializeFilter() {
        const urlParams = new URLSearchParams(window.location.search);
        const categoryParam = urlParams.get('category'); // Reads the 'category' parameter from URL

        if (categoryParam && categoryParam !== 'all') {
            currentCategory = categoryParam;
            
            // Highlight the correct tab based on URL value
            $('.site-filter-list li').removeClass('active');
            $(`.site-filter-list li[data-category="${currentCategory}"]`).addClass('active');
        }
        
        // Update the progress bar based on the initial PHP query
        site_update_progress_bar();
        
        // Hide load more button if initial query didn't fill the space
        const initialTotal = parseInt($('.pagination-results p').attr('data-total'));
        const initialCount = $('.post-archive-wrapper .post-card').length;
        
        if (initialTotal <= initialCount) {
            loadMoreBtn.hide();
        } else {
            loadMoreBtn.show();
        }
    }
    
    // -------------------------------------------------------------------
    
    function loadPosts(reset = false) {

        if (loading) return;
        loading = true;

        showLoading();

        $.ajax({
            url: site_ajax.ajax_url,
            type: 'POST',
            data: {
                action: 'site_load_more',
                page: page,
                posts_per_page: perPage,
                category: currentCategory // Uses the current category filter state
            },
            success: function(res){
                if (reset) {
                    $('.post-archive-wrapper').html(res.html);
                } else {
                    $('.post-archive-wrapper').append(res.html);
                }
            
                let currentCount = $('.post-archive-wrapper .post-card').length;
            
                $('.pagination-results p')
                    .text(`Showing ${currentCount} of ${res.total} results`)
                    .attr('data-total', res.total);
            
                site_update_progress_bar();
            
                // Hide load more when finished
                if (currentCount >= res.total) {
                    loadMoreBtn.hide();
                } else {
                    loadMoreBtn.show();
                }
            
                hideLoading();
                loading = false;
                page++;
            }
            
        });
    }

    // ========== Load More ==========
    loadMoreBtn.on('click', function(e){
        e.preventDefault();
        loadPosts(false);
    });

    // ========== Category Filter ==========
    $('.site-filter-list li').on('click', function(){

        $('.site-filter-list li').removeClass('active');
        $(this).addClass('active');

        currentCategory = $(this).data('category');
        page = 1;

        loadMoreBtn.show(); 

        loadPosts(true); // Reset query results
    });

    // Run initialization on load
    initializeFilter(); 

});