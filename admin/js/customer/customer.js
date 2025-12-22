(function ($) {
  'use strict';

  $(document).ready(function ($) {
    var $ = jQuery.noConflict();

    var $ = jQuery.noConflict();
    $(".shw-bkdrp").on("click", function () {
      if ($('body').hasClass("modal-open")) {
        $('body').addClass("bookingor");
      } else {
        $('body').removeClass("bookingor");
      }
    });

    /**
     * Handles the deletion of a customer.
     *
     */
    function customerDelete(e) {
      e.preventDefault();
      var data_id = $(this).attr('data-id');
      var delete_data = 'action=customer_delete&id=' + data_id;
      delete_data += '&nonce=' +TCN_BIND.nonce;
      $.post({
        url: TCN_BIND.GET_URL,
        data: delete_data,
        dataType: 'json',
        success: function (res) {
          if (res.status === 'success') {
            $.toast({
              text: res.message,
              icon: 'success',
              position: 'top-right',
            });
          } else {
            
            toastr.error(res.message);
          }
        },
      });
    }
    $('.bookingor-delete-customer').on("click", customerDelete);
  });

})(jQuery);