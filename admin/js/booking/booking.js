(function ($) {
    'use strict';
    $(document).ready(function ($) {
        var $ = jQuery.noConflict();

        /**
         * Change Booking Status
         */
        function changeBookingStatus(e) {
            e.preventDefault();
            var chBookStatus = $(this).text();
            var getStatusId = $(this).parent().parent().attr("data-id");
            
            $.post(TCN_BIND.GET_URL + "?action=change_booking_status", {
                book_status: chBookStatus,
                booking_stats_id: getStatusId
            }, function (result) {
                if (result.success) {
                    $.toast({
                        text: result.message,
                        icon: 'success',
                        position: 'top-right',
                    })
                }
            }, 'json');
        }
        $("#myTable").on('click', '.booking-status', changeBookingStatus);
    });

})(jQuery);