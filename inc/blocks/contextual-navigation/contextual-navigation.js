jQuery(function ($) {
    var OFFSET = 120;
    var ANIMATION_DURATION = 400;
    var $window = $(window);

    function initContextualNavigation(root, instanceIndex) {
        var $root = $(root);
        if ($root.data('contextualNavInit')) {
            return;
        }
        $root.data('contextualNavInit', true);

        var $navLinks = $root.find('.navigation-link');
        var $navProgress = $root.find('.nav-decoration-progress');

        if (!$navLinks.length) {
            return;
        }

        var totalSections = $navLinks.length;
        var $sections = $();
        var sectionPositions = [];
        var maxScroll = 0;

        // Only sections inside this block instance.
        $navLinks.each(function () {
            var targetId = $(this).attr('href');
            if (!targetId || targetId.charAt(0) !== '#') {
                return;
            }
            var target = document.getElementById(targetId.slice(1));
            if (target && root.contains(target)) {
                $sections = $sections.add(target);
            }
        });

        function calculateSectionPositions() {
            maxScroll = Math.max(0, $(document).height() - $window.height());
            sectionPositions = [];
            $sections.each(function (index) {
                var $section = $(this);
                var currentTop = $section.offset().top;
                var nextSectionTop = (index < $sections.length - 1)
                    ? $sections.eq(index + 1).offset().top
                    : currentTop + 100;

                sectionPositions.push({
                    id: '#' + $section.attr('id'),
                    top: currentTop,
                    bottom: nextSectionTop,
                    height: nextSectionTop - currentTop
                });
            });
        }

        function setActiveLink(targetId) {
            $navLinks.removeClass('is-active');
            $navLinks.filter(function () {
                return $(this).attr('href') === targetId;
            }).addClass('is-active');
        }

        function setProgress(fraction) {
            if ($navProgress.length) {
                $navProgress.css('height', (fraction * 100) + '%');
            }
        }

        function updateNavProgress(scrollPos) {
            if (sectionPositions.length === 0) {
                return;
            }

            var activeData = null;
            var activeIndex = -1;

            $.each(sectionPositions, function (index, data) {
                if (scrollPos >= data.top - OFFSET) {
                    activeData = data;
                    activeIndex = index;
                }
            });

            var segmentProgress;

            if (activeData) {
                setActiveLink(activeData.id);

                var baseProgressFraction = activeIndex / totalSections;
                var finalProgressFraction;

                if (activeIndex === sectionPositions.length - 1) {
                    var lastSectionActivationScroll = activeData.top - OFFSET;
                    var scrollableSegmentDistance = maxScroll - lastSectionActivationScroll;
                    var currentSegmentDepth = scrollPos - lastSectionActivationScroll;
                    segmentProgress = scrollableSegmentDistance > 0
                        ? Math.min(1, Math.max(0, currentSegmentDepth / scrollableSegmentDistance))
                        : 1;
                    finalProgressFraction = baseProgressFraction + ((1 / totalSections) * segmentProgress);
                } else {
                    var segmentHeight = activeData.bottom - (activeData.top - OFFSET);
                    var currentScrollDepth = scrollPos - (activeData.top - OFFSET);
                    segmentProgress = segmentHeight > 0
                        ? Math.min(1, Math.max(0, currentScrollDepth / segmentHeight))
                        : 1;
                    finalProgressFraction = baseProgressFraction + ((1 / totalSections) * segmentProgress);
                }

                if (scrollPos >= maxScroll) {
                    finalProgressFraction = 1;
                }

                setProgress(Math.min(1, finalProgressFraction));
            } else {
                var firstSectionActivationScroll = sectionPositions[0].top - OFFSET;
                segmentProgress = firstSectionActivationScroll > 0
                    ? Math.min(1, Math.max(0, scrollPos / firstSectionActivationScroll))
                    : 0;
                setProgress((1 / totalSections) * segmentProgress);

                if (scrollPos > 0) {
                    setActiveLink(sectionPositions[0].id);
                } else {
                    $navLinks.removeClass('is-active');
                }
            }
        }

        function handleScrollSpy() {
            updateNavProgress($window.scrollTop());
        }

        function refresh() {
            calculateSectionPositions();
            handleScrollSpy();
        }

        var ns = '.contextualNav' + instanceIndex;
        refresh();
        $window.on('resize' + ns + ' load' + ns, refresh);
        $window.on('scroll' + ns, handleScrollSpy);

        $navLinks.on('click', function (e) {
            var targetId = $(this).attr('href');
            if (!targetId || targetId.charAt(0) !== '#') {
                return;
            }

            var target = document.getElementById(targetId.slice(1));
            if (!target) {
                return;
            }

            e.preventDefault();

            var clickedIndex = $navLinks.index(this);
            var targetProgress = ((clickedIndex + 1) / totalSections) * 100;

            $navProgress.stop(true).animate({ height: targetProgress + '%' }, ANIMATION_DURATION);

            $('html, body').stop(true).animate({
                scrollTop: $(target).offset().top - OFFSET
            }, ANIMATION_DURATION, function () {
                handleScrollSpy();
            });
        });
    }

    $('.block-contextual-navigation').each(function (index) {
        initContextualNavigation(this, index);
    });
});
