(function ($) {
    'use strict';
    $(document).ready(function ($) {
        var $ = jQuery.noConflict();

        function stripeToggle(e) {
            e.preventDefault();
            if (this.checked) {
                $(this).parent().next().text("Enable");
                $(this).val("on");
                $(this).parent().parent().parent().parent().next('.dis-yes').find("input").attr('disabled', false);
                $(this).parent().parent().parent().parent().next('.dis-yes').show(300);
                StripeActiveHide();
                PaypalActiveHide();
                googleCalendarActiveHide();
                woocommercePayment();
            } else {
                $(this).val("off");
                $(this).parent().parent().parent().parent().next('.dis-yes').hide(300);
                $(this).parent().next().text("Disable");
                StripeActiveHide();
                PaypalActiveHide();
                googleCalendarActiveHide();
                woocommercePayment();
            }
        }

        function StripeActiveHide() {
            if ($("#stripe-live-toggle").is(':checked')) {
                $("#strip-sandbox-api").hide(200);
            } else if ($("#stripe-toggle").is(':checked')) {
                $("#strip-live-api").hide(200);
            } else {
                $("#strip-live-api").show(200);
                $("#strip-sandbox-api").show(200);
            }
        }

        function PaypalActiveHide() {
            if ($("#paypal-live-toggle").is(':checked')) {
                $("#paypal-sandbox-api").hide(200);
            } else if ($("#paypal-toggle").is(':checked')) {
                $("#paypal-live-api").hide(200);
            } else {
                $("#paypal-live-api").show(200);
                $("#paypal-sandbox-api").show(200);
            }
        }

        function googleCalendarActiveHide() {
            if ($("#google-calendar-toggle").is(':checked')) {
                $("#setting-google-active").show(200);
            } else {
                $("#google-calendar-toggle").hide(200);
                $("#setting-google-active").hide(200);
            }
        }

        function woocommercePayment() {
            if ($("#bookingor-woocommcerce-payment-toggle").is(':checked')) {
                $("#setting-woocommerce-payment-active").show(200);
            } else {
                $("#bookingor-woocommcerce-payment-toggle").hide(200);
                $("#setting-woocommerce-payment-active").hide(200);
                $("#paypal-toggle").removeAttr('disabled');
                $("#stripe-toggle").removeAttr('disabled');
            }
        }

        function back_to_staff_id() {
            var data_staff_id = $("#google-sign-in-button").attr("data-staff-id");
            var post_data = $(this).serialize();
            post_data += '&action=back_to_staff_id';
            $.get(TCN_BIND.GET_URL, post_data, function (res) {});
        }

        function bp_settings_update(e) {
            e.preventDefault();
            var post_data = Object.fromEntries(new FormData(e.target).entries());
            post_data.action = "bp_settings_update"
            post_data.payment_stripe_sandbox = $("#stripe-toggle").val();
            post_data.payment_stripe_active = $("#stripe-live-toggle").val();
            post_data.payment_paypal_sandbox = $("#paypal-toggle").val();
            post_data.payment_paypal_active = $("#paypal-live-toggle").val();
            if (post_data.payment_stripe_sandbox === "on") {
                var stripe_key = post_data.payment_stripe_sandbox_public_key;
                $(".bookingor-card-element").attr("data-public-key", post_data.payment_stripe_sandbox_public_key);
            }


 
            $.post(TCN_BIND.GET_URL, post_data, function (res) {
                $("#stripe-toggle").on("change", stripeToggle);
                $("#google-sign-in-button").attr("data-button", "on ");
            });
        };
        $("#stripe-live-toggle").on('change', stripeToggle);
        $("#stripe-toggle").on('change', stripeToggle);
        $("#paypal-live-toggle").on('change', stripeToggle);
        $("#paypal-toggle").on('change', stripeToggle);
        $("#google-calendar-toggle").on('change', stripeToggle);
        $("#bookingor-woocommcerce-payment-toggle").on('change', stripeToggle);
        $('#bp-settings-save').on('submit', bp_settings_update);
    });

})(jQuery);