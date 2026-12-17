jQuery(document).ready(function ($) {

    const site_OFFSET = 120;
    const site_ANIMATION_DURATION = 400;

    var $navLinks = $('.navigation-link');
    var $navProgress = $('.nav-decoration-progress');

    if (!$navLinks.length) {
        return;
    }

    var $window = $(window);
    var $sections = $();
    var sectionPositions = [];
    const totalSections = $navLinks.length;
    const maxScroll = $(document).height() - $window.height();

    $navLinks.each(function () {
        var $link = $(this);
        var targetId = $link.attr('href');

        if (!targetId || targetId.charAt(0) !== '#') {
            return;
        }

        var $target = $(targetId);
        if ($target.length) {
            $sections = $sections.add($target);
        }
    });

    function calculateSectionPositions() {
        sectionPositions = [];
        $sections.each(function (index) {
            var $section = $(this);
            var nextSectionTop = (index < $sections.length - 1) ? $sections.eq(index + 1).offset().top : $section.offset().top + 100;
            var currentTop = $section.offset().top;

            sectionPositions.push({
                id: '#' + $section.attr('id'),
                top: currentTop,
                bottom: nextSectionTop,
                height: nextSectionTop - currentTop
            });
        });
    }

    calculateSectionPositions();

    $window.on('resize', calculateSectionPositions);

    function setActiveLink(targetId) {
        $navLinks.removeClass('is-active');
        $navLinks.filter('[href="' + targetId + '"]').addClass('is-active');
    }

    function updateNavProgress(scrollPos) {
        if (!$navProgress.length || sectionPositions.length === 0) {
            return;
        }

        var activeData = null;
        var activeIndex = -1;

        $.each(sectionPositions, function(index, data) {
            if (scrollPos >= data.top - site_OFFSET) {
                activeData = data;
                activeIndex = index;
            }
        });

        if (activeData) {
            setActiveLink(activeData.id);

            var baseProgressFraction = activeIndex / totalSections;
            var finalProgressFraction;

            if (activeIndex === totalSections - 1) {

                var lastSectionActivationScroll = activeData.top - site_OFFSET;
                var scrollableSegmentDistance = maxScroll - lastSectionActivationScroll;
                var currentSegmentDepth = scrollPos - lastSectionActivationScroll;
                var segmentProgress = Math.min(1, Math.max(0, currentSegmentDepth / scrollableSegmentDistance));
                
                finalProgressFraction = baseProgressFraction + ((1 / totalSections) * segmentProgress);
                
            } else {

                var segmentHeight = activeData.bottom - (activeData.top - site_OFFSET);
                var currentScrollDepth = scrollPos - (activeData.top - site_OFFSET);
                var segmentProgress = Math.min(1, Math.max(0, currentScrollDepth / segmentHeight));
                var proportionalChange = (1 / totalSections) * segmentProgress;
                
                finalProgressFraction = baseProgressFraction + proportionalChange;
            }
            
            if (scrollPos >= maxScroll) {
                finalProgressFraction = 1.0;
            }

            $navProgress.css('height', (finalProgressFraction * 100) + '%');
        } else {

             if (totalSections > 0 && sectionPositions.length > 0) {
                 

                 var firstSectionActivationScroll = sectionPositions[0].top - site_OFFSET;
                 
               
                 var segmentHeight = firstSectionActivationScroll;
                 
    
                 var segmentProgress = Math.min(1, Math.max(0, scrollPos / segmentHeight));
                 
               
                 var proportionalChange = (1 / totalSections) * segmentProgress;
                 
     
                 var finalProgressFraction = proportionalChange;

                 $navProgress.css('height', (finalProgressFraction * 100) + '%');
                 
    
                 if (scrollPos > 0) {
                     setActiveLink(sectionPositions[0].id);
                 } else {
                     $navLinks.removeClass('is-active'); 
                 }

             } else {
                 $navProgress.css('height', '0%');
             }
        }
    }

    function handleScrollSpy() {
        var scrollPos = $window.scrollTop();
        updateNavProgress(scrollPos); 
    }

    handleScrollSpy();

    $window.on('scroll.sectionNavigation', handleScrollSpy);

    $navLinks.on('click', function (e) {
        var targetId = $(this).attr('href');

        if (!targetId || targetId.charAt(0) !== '#') {
            return;
        }

        var $target = $(targetId);
        if (!$target.length) {
            return;
        }

        e.preventDefault();

        var clickedIndex = $navLinks.index(this);

        var targetProgress = ((clickedIndex + 1) / totalSections) * 100;

        $navProgress.animate({ height: targetProgress + '%' }, site_ANIMATION_DURATION);

        $('html, body').animate({
            scrollTop: $target.offset().top - site_OFFSET
        }, site_ANIMATION_DURATION, function () {
            handleScrollSpy();
        });
    });
});
