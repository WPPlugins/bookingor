(function ($) {
    'use strict';
    $(document).ready(function ($) {
        var $ = jQuery.noConflict();
        var $table = $("#example");
        $table.DataTable({
            language: {},
            buttons: [{
                extend: "collection",
                text: "Flag",
                buttons: [{
                    text: "High priority",
                    action: function () {}
                }, {
                    text: "Medium priority",
                    action: function () {}
                }, {
                    text: "Low priority",
                    action: function () {}
                }],
                fade: true
            }],
                scrollX: true,
                // scrollYInner: false,
            "autoWidth": false,
            responsive: true,
           

        });

        

        // Remove role attribute from tr elements
        $table.find("tr").removeAttr("role");

        $(".dataTables_filter input").attr("placeholder", "Search here...").css({});
    });

})(jQuery);