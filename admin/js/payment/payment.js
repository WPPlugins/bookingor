(function ($) {
    'use strict';

    $(document).ready(function () {
        /**
         * Change payment status
         *
         */
        function changePayStatus(e) {
            e.preventDefault();
            var ch_status = $(this).text();
            var get_status_id = $(this).parent().parent().attr("data-id");
            $.post(TCN_BIND.GET_URL + "?action=change_pay_status", {
                pay_status: ch_status,
                pay_stats_id: get_status_id,
            }, function (result) {
                if (result.success) {
                    $.toast({
                        text: result.message,
                        icon: 'success',
                        position: 'top-right',
                      });
                }
            }, 'json');
        }

        /**
         * paymentUpdate function
         *
         * This function is responsible to update the paid amount and due amount of payment
         */
        function paymentUpdate(e) {
            e.preventDefault();
            var data_id = $(this).attr('data-id');
            $.post(TCN_BIND.GET_URL + "?action=update_paid_n_pay_status", {
                get_pay_id: data_id,
            }, function (result) {
                var pay_id = result[0].pay_id;
                var serviceCost = result[0].service_get_price;
                var subtotal = parseFloat(serviceCost);
                $(document).on("click", ".change-due-pr", function (e) {
                    e.preventDefault();

                    var cur = $(".paying-now");
                    var input = $('<input />', {
                        'type': 'number',
                        'name': "currElmModelAttr",
                        'style': 'width:100px',
                        'class': 'updated-paid-price',
                        'value': $(cur).text()
                    });
                    $(cur).replaceWith(input);
                    $(document).on("click", ".update-due-pr", function (e) {
                        e.preventDefault();
                        $(".updated-paid-price").on("change", function () {
                            $(this).val(parseFloat($(this).val()).toFixed(2));
                        });
                        setTimeout(function () {
                            var value = input.val();
                            var price_due = (parseFloat(subtotal) - value).toFixed(2);

                            function onPaidAmountChange() {
                                $.post({
                                    url: TCN_BIND.GET_URL + "?action=update_paid_amount",
                                    data: {
                                        due_amount: price_due,
                                        paid_amount: value,
                                        pay_stats_id: pay_id
                                    },
                                    dataType: "json",
                                    success: function (res) {
                                        if (res.success === 'success') {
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
                            onPaidAmountChange();
                            cur.text(value);
                            input.replaceWith(`<div id="paying-now">` + value + `</div>`);
                            $(".due-remaining-price").text(parseFloat(price_due).toFixed(2));
                        }, 100);
                    });
                });
            }, 'json');
        }
        // model show 
        $(".shw-bkdrp").on("click", function () {
            if ($('body').hasClass("modal-open")) {
                $('body').addClass("bookingor");
            } else {
                $('body').removeClass("bookingor");
            }
        });
        $("#example").on('click', '.payment-view-update', paymentUpdate);
        $("#myTable").on('click', '.pay-status', changePayStatus);
    });

})(jQuery);