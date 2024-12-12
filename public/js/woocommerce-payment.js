(function ($) {
  'use strict';
  $(document).ready(function ($) {
    var $ = jQuery.noConflict();
    function bookingor_wc_order_created() {
      $.ajax({
        url: TCN_BIND_FRONT.GET_URL,
        type: 'GET',
        data: {
          action: 'bookingor_wc_created',
        },
        success: function (result) {
        },
        complete: function () {
        }
      });
    }
    window.addEventListener("load", bookingor_wc_order_created);
  });
})(jQuery);