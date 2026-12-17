jQuery(function ($) {
    'use strict';

    var config = window.site_ajax || {};

    $('.block-post-archive').each(function () {
        var $block = $(this);

        if ($block.data('archiveInit')) {
            return;
        }
        $block.data('archiveInit', true);

        var $wrapper = $block.find('.post-archive-wrapper').first();
        var $filters = $block.find('.site-filter-list li');
        var $results = $block.find('.pagination-results p').first();
        var $bar = $block.find('.progress-bar .bar-line').first();
        var $loadMoreBtn = $block.find('.js-load-more').first();
        var loadMoreText = $.trim($loadMoreBtn.text());

        var perPage = parseInt($block.data('perPage'), 10) || 6;
        var currentCategory = String($block.data('category') || 'all');
        var page = 1; // Last page loaded (page 1 is rendered by PHP).
        var loading = false;

        function updateResults(count, total) {
            $results
                .text('Showing ' + count + ' of ' + total + ' results')
                .attr('data-total', total)
                .attr('data-count', count);

            var percent = total > 0 ? Math.min(100, Math.round((count / total) * 100)) : 0;
            $bar.css('width', percent + '%');
        }

        function setLoading(state) {
            loading = state;
            $wrapper.toggleClass('is-loading', state).attr('aria-busy', state ? 'true' : 'false');
            $loadMoreBtn
                .toggleClass('disabled', state)
                .attr('aria-disabled', state ? 'true' : 'false')
                .text(state ? 'Loading...' : loadMoreText);
        }

        function loadPosts(reset) {
            if (loading) {
                return;
            }
            if (!config.ajax_url || !config.nonce) {
                return; // AJAX config missing (e.g. editor preview).
            }

            var requestPage = reset ? 1 : page + 1;
            setLoading(true);

            $.ajax({
                url: config.ajax_url,
                type: 'POST',
                dataType: 'json',
                data: {
                    action: 'site_load_more',
                    nonce: config.nonce,
                    page: requestPage,
                    posts_per_page: perPage,
                    category: currentCategory
                }
            })
                .done(function (res) {
                    if (!res || !res.success || !res.data) {
                        return;
                    }

                    if (reset) {
                        $wrapper.html(res.data.html);
                    } else {
                        $wrapper.append(res.data.html);
                    }

                    page = requestPage;

                    var count = $wrapper.find('.post-card').length;
                    var total = parseInt(res.data.total, 10) || 0;
                    updateResults(count, total);
                    $loadMoreBtn.toggle(!!res.data.has_more);
                })
                .always(function () {
                    setLoading(false);
                });
        }

        // Initial state from the server-rendered markup.
        var initialTotal = parseInt($results.attr('data-total'), 10) || 0;
        var initialCount = $wrapper.find('.post-card').length;
        updateResults(initialCount, initialTotal);
        $loadMoreBtn.toggle(initialCount < initialTotal);

        // Load more
        $loadMoreBtn.on('click', function (e) {
            e.preventDefault();
            loadPosts(false);
        });

        // Category filter (clicks on the pill or its button).
        $filters.on('click', function () {
            var $item = $(this);
            var category = String($item.data('category') || 'all');

            if (loading || category === currentCategory) {
                return;
            }

            $filters.removeClass('active').find('.filter-button').attr('aria-pressed', 'false');
            $item.addClass('active').find('.filter-button').attr('aria-pressed', 'true');

            currentCategory = category;
            loadPosts(true);
        });
    });
});
