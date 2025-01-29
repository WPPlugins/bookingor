(function ($) {
    'use strict';
    $(document).ready(function ($) {
        var $ = jQuery.noConflict();
        $(".bookingor-booking-status-front").text("Canceled");

        function customersBookingCurrentStatus() {
            if ($(".bookingor-booking-status-front").text() === "canceled") {
                $(".cancel-booking").remove();
            }
        }
        customersBookingCurrentStatus();
    });

})(jQuery);