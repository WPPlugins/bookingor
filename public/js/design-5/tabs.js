(function ($) {
    'use strict';

    $(document).ready(function () {
        $('.tabs .tab-links a').on('click', function (e) {
            var currentAttrValue = $(this).attr('href');
            // Show/Hide Tabs
            $('.tabs ' + currentAttrValue).show().siblings().hide();
            // Change/remove current tab to active
            $(this).parent('li').addClass('active').siblings().removeClass('active');
            e.preventDefault();
        });
        $('.nextButton').on('click', function () {
            var $activeTab = $('.tab-links li.active');
            var $wrapper = $(this).closest('.tabs');
            var indexActive = $wrapper.find('li.active').index();
            $wrapper.find('li').eq(indexActive + 1).find('a').on("click", );
        });
        $('.prevButton').on('click', function () {
            var $activeTab = $('.tab-links li.active');
            var $wrapper = $(this).closest('.tabs');
            var indexActive = $wrapper.find('li.active').index();
            $wrapper.find('li').eq(indexActive - 1).find('a').on("click", );
        });
    });

})(jQuery);