(() => {
    var t = jQuery.noConflict();
    t(document).ready(function () {
        t("#example").DataTable({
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
            aaSorting: [],
            responsive: true,
            columnDefs: [{
                orderable: false,
                responsivePriority: 1,
                targets: 0
            }, {
                responsivePriority: 2,
                targets: -1
            }]
        });
    });
})();