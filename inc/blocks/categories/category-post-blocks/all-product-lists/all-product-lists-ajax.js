jQuery(document).ready(function($) {


    var ajaxUrl = (typeof site_ajax_obj !== 'undefined') ? site_ajax_obj.ajax_url : '/wp-admin/admin-ajax.php';
    var searchTimer;

    function syncAlphabeticalFilterLinks() {
        const $filterLinks = $('.product-order a.product-label');
        const $resultsContainer = $('#site-product-results');


        const globalNoResults = $resultsContainer.find('.no-results').length > 0;

        $filterLinks.each(function() {
            const $link = $(this);
            const targetId = $link.attr('href'); 
            const $productCard = $(targetId); 

    
            $link.removeClass('item-no-content');

   
            if ($productCard.hasClass('empty-list-item') || globalNoResults) {
                $link.addClass('item-no-content');
            }
        });
    }


    function fetchProducts() {
        var selectedCats = [];
        var selectedRegions = [];

        // Collect Categories (These are now SLUGS)
        $('#checkboxList input[type="checkbox"]:checked').each(function() {
            selectedCats.push($(this).val());
        });

        // Collect Regions
        $('#regionCheckboxList input[type="checkbox"]:checked').each(function() {
            selectedRegions.push($(this).val());
        });

        // Check Upcycled
        var isUpcycled = $('#material-check').is(':checked') ? '1' : '0';

        // Collect Search (Specific selector)
        var searchVal = $('.product-search-form input[name="search"]').val();

        // UI Loading
        $('#site-product-results').css('opacity', '0.4').css('pointer-events', 'none');

        $.ajax({
            url: ajaxUrl,
            type: 'POST',
            data: {
                action: 'site_filter_products',
                categories: selectedCats, // <<< Sending SLUGS
                regions: selectedRegions,
                upcycled: isUpcycled,
                search: searchVal
            },
            success: function(response) {
                $('#site-product-results').html(response);
                $('#site-product-results').css('opacity', '1').css('pointer-events', 'auto');
                updateActiveFilters();
                // Ensure dependent functions are called after new content loads
                syncAlphabeticalFilterLinks(); 
                initProductScrollSpy(); 
            },
            error: function(err) {
                console.log('Error:', err);
                $('#site-product-results').css('opacity', '1').css('pointer-events', 'auto');
            }
        });
    }

    // 3. GENERATE ACTIVE FILTERS UI
    function updateActiveFilters() {
        var $list = $('#active-filters-list');
        var $clearBtn = $('.clear-all-item');
        
        $list.find('.dynamic-filter-item').remove();
        var hasFilters = false;

        // Checkboxes (Logic remains the same, but values are now slugs)
        $('.checkbox-list input[type="checkbox"]:checked').each(function() {
            var label = $(this).parent().text().trim();
            var inputId = $(this).attr('id');
            // Ensure input has an ID for removal purposes
            if (!inputId) { 
                // Create a temporary ID based on sanitized value if none exists
                inputId = 'chk-' + $(this).val().replace(/[^a-z0-9]/gi, ''); 
                $(this).attr('id', inputId); 
            }

            var html = '<li class="dynamic-filter-item">';
            html += '<a href="#">' + label + ' <span class="site-remove-icon" data-target="' + inputId + '">✕</span></a>';
            html += '</li>';
            $clearBtn.before(html);
            hasFilters = true;
        });

        // Upcycled
        if ($('#material-check').is(':checked')) {
            var html = '<li class="dynamic-filter-item">';
            html += '<a href="#">Upcycled Material <span class="site-remove-icon" data-target="material-check">✕</span></a>';
            html += '</li>';
            $clearBtn.before(html);
            hasFilters = true;
        }

        // Search
        var searchVal = $('.product-search-form input[name="search"]').val();
        if (searchVal && searchVal.length > 0) {
            var html = '<li class="dynamic-filter-item">';
            html += '<a href="#">Keyword: "' + searchVal + '" <span class="site-remove-icon remove-search">✕</span></a>';
            html += '</li>';
            $clearBtn.before(html);
            hasFilters = true;
        }

        if (hasFilters) { $clearBtn.show(); } else { $clearBtn.hide(); }
    }

    // 4. CHECK URL PARAMS (Redirect Handling)
    function initFromUrl() {
        // Read URL parameters
        var params = new URLSearchParams(window.location.search);
        var urlSearch = params.get('search');
        var urlCat    = params.get('category'); // This will be the slug (e.g., 'fixed-oils')
        var shouldFetch = false;

        // A. Handle Search Text
        if (urlSearch) {
            $('.product-search-form input[name="search"]').val(urlSearch);
            shouldFetch = true;
        }

        // B. Handle Category SLUG
        if (urlCat) {
            // Find the checkbox that matches this SLUG value and check it
            // The selector must now use the [value="SLUG"] instead of [value="ID"]
            var $targetCheckbox = $('#checkboxList input[type="checkbox"][value="' + urlCat + '"]');
            if ($targetCheckbox.length > 0) {
                $targetCheckbox.prop('checked', true);
                shouldFetch = true;
            }
        }

        // C. Trigger Ajax if we found params
        if (shouldFetch) {
            fetchProducts();
        }
    }

    // 5. EVENT LISTENERS
    $(document).on('change', '.checkbox-list input[type="checkbox"]', fetchProducts);
    $('#material-check').on('change', fetchProducts);
    
    $('.product-search-form input[name="search"]').on('input', function(e) {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(fetchProducts, 600);
    });
    
    $('.product-search-form').on('submit', function(e) { e.preventDefault(); fetchProducts(); });

    $(document).on('click', '.site-remove-icon', function(e) {
        e.preventDefault();
        e.stopPropagation();
        if ($(this).hasClass('remove-search')) {
            $('.product-search-form input[name="search"]').val('');
        } else {
            var targetId = $(this).data('target');
            $('#' + targetId).prop('checked', false);
        }
        fetchProducts();
    });

    $('#clear-all-filters').on('click', function(e) {
        e.preventDefault();
        $('.checkbox-list input[type="checkbox"]').prop('checked', false);
        $('#material-check').prop('checked', false);
        $('.product-search-form input[name="search"]').val('');
        fetchProducts();
    });

    // 6. INIT (Run URL check immediately)
    initFromUrl();

});

/* jQuery(document).ready(function($) {


    var ajaxUrl = (typeof site_ajax_obj !== 'undefined') ? site_ajax_obj.ajax_url : '/wp-admin/admin-ajax.php';
    var searchTimer;

    function syncAlphabeticalFilterLinks() {
        const $filterLinks = $('.product-order a.product-label');
        const $resultsContainer = $('#site-product-results');


        const globalNoResults = $resultsContainer.find('.no-results').length > 0;

        $filterLinks.each(function() {
            const $link = $(this);
            const targetId = $link.attr('href'); 
            const $productCard = $(targetId); 

    
            $link.removeClass('item-no-content');

   
            if ($productCard.hasClass('empty-list-item') || globalNoResults) {
                $link.addClass('item-no-content');
            }
        });
    }


    function fetchProducts() {
        var selectedCats = [];
        var selectedRegions = [];

        // Collect Categories
        $('#checkboxList input[type="checkbox"]:checked').each(function() {
            selectedCats.push($(this).val());
        });

        // Collect Regions
        $('#regionCheckboxList input[type="checkbox"]:checked').each(function() {
            selectedRegions.push($(this).val());
        });

        // Check Upcycled
        var isUpcycled = $('#material-check').is(':checked') ? '1' : '0';

        // Collect Search (Specific selector)
        var searchVal = $('.product-search-form input[name="search"]').val();

        // UI Loading
        $('#site-product-results').css('opacity', '0.4').css('pointer-events', 'none');

        $.ajax({
            url: ajaxUrl,
            type: 'POST',
            data: {
                action: 'site_filter_products',
                categories: selectedCats,
                regions: selectedRegions,
                upcycled: isUpcycled,
                search: searchVal
            },
            success: function(response) {
                $('#site-product-results').html(response);
                $('#site-product-results').css('opacity', '1').css('pointer-events', 'auto');
                updateActiveFilters();
                syncDefaultAlphabeticalFilterLinks();
                initProductScrollSpy();
            },
            error: function(err) {
                console.log('Error:', err);
                $('#site-product-results').css('opacity', '1').css('pointer-events', 'auto');
            }
        });
    }

    // 3. GENERATE ACTIVE FILTERS UI
    function updateActiveFilters() {
        var $list = $('#active-filters-list');
        var $clearBtn = $('.clear-all-item');
        
        $list.find('.dynamic-filter-item').remove();
        var hasFilters = false;

        // Checkboxes
        $('.checkbox-list input[type="checkbox"]:checked').each(function() {
            var label = $(this).parent().text().trim();
            var inputId = $(this).attr('id');
            if (!inputId) { inputId = 'chk-' + $(this).val(); $(this).attr('id', inputId); }

            var html = '<li class="dynamic-filter-item">';
            html += '<a href="#">' + label + ' <span class="site-remove-icon" data-target="' + inputId + '">✕</span></a>';
            html += '</li>';
            $clearBtn.before(html);
            hasFilters = true;
        });

        // Upcycled
        if ($('#material-check').is(':checked')) {
            var html = '<li class="dynamic-filter-item">';
            html += '<a href="#">Upcycled Material <span class="site-remove-icon" data-target="material-check">✕</span></a>';
            html += '</li>';
            $clearBtn.before(html);
            hasFilters = true;
        }

        // Search
        var searchVal = $('.product-search-form input[name="search"]').val();
        if (searchVal && searchVal.length > 0) {
            var html = '<li class="dynamic-filter-item">';
            html += '<a href="#">Keyword: "' + searchVal + '" <span class="site-remove-icon remove-search">✕</span></a>';
            html += '</li>';
            $clearBtn.before(html);
            hasFilters = true;
        }

        if (hasFilters) { $clearBtn.show(); } else { $clearBtn.hide(); }
    }

    // 4. CHECK URL PARAMS (Redirect Handling)
    function initFromUrl() {
        // Read URL parameters
        var params = new URLSearchParams(window.location.search);
        var urlSearch = params.get('search');
        var urlCat    = params.get('category');
        var shouldFetch = false;

        // A. Handle Search Text
        if (urlSearch) {
            $('.product-search-form input[name="search"]').val(urlSearch);
            shouldFetch = true;
        }

        // B. Handle Category ID
        if (urlCat) {
            // Find the checkbox that matches this ID and check it
            var $targetCheckbox = $('#checkboxList input[type="checkbox"][value="' + urlCat + '"]');
            if ($targetCheckbox.length > 0) {
                $targetCheckbox.prop('checked', true);
                shouldFetch = true;
            }
        }

        // C. Trigger Ajax if we found params
        if (shouldFetch) {
            fetchProducts();
        }
    }

    // 5. EVENT LISTENERS
    $(document).on('change', '.checkbox-list input[type="checkbox"]', fetchProducts);
    $('#material-check').on('change', fetchProducts);
    
    $('.product-search-form input[name="search"]').on('input', function(e) {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(fetchProducts, 600);
    });
    
    $('.product-search-form').on('submit', function(e) { e.preventDefault(); fetchProducts(); });

    $(document).on('click', '.site-remove-icon', function(e) {
        e.preventDefault();
        e.stopPropagation();
        if ($(this).hasClass('remove-search')) {
            $('.product-search-form input[name="search"]').val('');
        } else {
            var targetId = $(this).data('target');
            $('#' + targetId).prop('checked', false);
        }
        fetchProducts();
    });

    $('#clear-all-filters').on('click', function(e) {
        e.preventDefault();
        $('.checkbox-list input[type="checkbox"]').prop('checked', false);
        $('#material-check').prop('checked', false);
        $('.product-search-form input[name="search"]').val('');
        fetchProducts();
    });

    // 6. INIT (Run URL check immediately)
    initFromUrl();

});

 */