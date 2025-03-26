(function ($) {
    'use strict';
    $(document).ready(function ($) {
        var $ = jQuery.noConflict();
        $(".currency-select2").select2();


        $(".bookingor-required-license").find("textarea").attr("disabled", true);
        $(".bookingor-required-license").find("input").attr("disabled", true);
        $(".bookingor-required-license").find("select").attr("disabled", true);
        $(".bookingor-required-license").find("div").attr("disabled", true);
        $(".bookingor-required-license").find("div").css("pointer-events", "none");
    
        $(".bookingor-required-license").append('<div class="bookingor-d-flex justify-content-between"> <div>Upgrade to see options</div> <a class="bookingor-btn bookingor-btn-primary btn-sm" href="https://bookingor.com/pricing" target="_blank">Upgrade Now</a></div>');

        function bp_settings_update(e) {
            e.preventDefault();
            var post_data = Object.fromEntries(new FormData(e.target).entries());
            post_data.action = "bp_settings_update"
           

            
            $.post({
                url: TCN_BIND.GET_URL,
                data: post_data,
                dataType: 'json',
                success: function (res) {
                    $.toast({
                        text: res.message,
                        icon: 'success',
                        position: 'top-right',
                      });
                    $("#stripe-toggle").on("change", stripeToggle);
                }
            });
        };

        function settings_get_symbol() {
            var get_country_name = $(this).find(":selected").val();
            var get_symbol = $(this).find(":selected").attr("data-symbol");
            $('#setting-country-symbol').val(get_symbol);
        }
        $("#setting-country-currency").on("change", settings_get_symbol);

        function testEmail_settings(e) {
            e.preventDefault();
            var post_data = {};
            post_data.action = "bp_settings_email_test";
            if ($(this).attr('data-email') === 'test-smtp') {
                $.post(TCN_BIND.GET_URL, post_data, function (res) {});
            } else if ($(this).attr('data-email') === 'test-wp-mail') {
                post_data.wp_sender_email = $('[name="bkinz_setting_wp_sender_email"]').val();
                post_data.wp_sender_name = $('[name="bkinz_setting_wp_email_sender_name"]').val();
                $.post(TCN_BIND.GET_URL, post_data, function (res) {});
            }
        }

        function checkedToggle(e) {
            if ($(this).is(':checked')) {
                $(this).val("on");
                $(this).attr("checked", true);
            } else {
                $(this).val("off");
                $(this).attr("checked", false);
            }
        }

        function isChecked() {
            if ($(this).val() === "on") {
                $(this).attr("checked", true);
            }
        }
        isChecked.call($("#bookingor-woocommcerce-payment-toggle"));
        isChecked.call($("#setting-category-required"));
        isChecked.call($("#setting-service-required"));
        isChecked.call($("#setting-staff-required"));
        isChecked.call($("#setting-extra-required"));
        isChecked.call($("#setting-location-required"));
        isChecked.call($("#setting-service-duration-show"));
        isChecked.call($("#setting-business-logo-required"));
        isChecked.call($("#setting-business-description-required"));
        isChecked.call($("#setting-business-name-required"));
        isChecked.call($("#setting-business-phone-required"));
        isChecked.call($("#setting-business-email-required"));
        isChecked.call($("#setting-service-price-show"));
        isChecked.call($("#setting-service-capacity-show"));
        isChecked.call($("#setting-service-description-show"));
        $("#setting-category-required").on("change", checkedToggle);
        $("#setting-service-required").on("change", checkedToggle);
        $("#setting-service-duration-show").on("change", checkedToggle);
        $("#setting-service-price-show").on("change", checkedToggle);
        $("#setting-service-capacity-show").on("change", checkedToggle);
        $("#setting-staff-required").on("change", checkedToggle);
        $("#setting-extra-required").on("change", checkedToggle);
        $("#setting-location-required").on("change", checkedToggle);
        $("#setting-business-logo-required").on("change", checkedToggle);
        $("#setting-business-description-required").on("change", checkedToggle);
        $("#setting-business-name-required").on("change", checkedToggle);
        $("#setting-business-phone-required").on("change", checkedToggle);
        $("#setting-business-email-required").on("change", checkedToggle);
        $("#setting-service-description-show").on("change", checkedToggle);
        $(".dis-yes").hide();
        

        function stripeToggle(e) {
            if ($(this).val() === "on") {
                $(this).attr("checked", true);
                $(this).parent().next().text("Enable");
                $(this).val("on");
                $(this).parent().parent().parent().parent().next('.dis-yes').find("input").attr('disabled', false);
                $(this).parent().parent().parent().parent().next('.dis-yes').show(300);
                StripeActiveHide();
                PaypalActiveHide();
            } else {
                $(this).val("off");
                $(this).parent().parent().parent().parent().next('.dis-yes').hide(300);
                $(this).parent().next().text("Disable");
                $(this).attr("checked", false);
                StripeActiveHide();
                PaypalActiveHide();
            }
        }
        stripeToggle.call($("#stripe-toggle"));
        stripeToggle.call($("#paypal-toggle"));
        stripeToggle.call($("#bookingor-woocommcerce-payment-toggle"));
        stripeToggle.call($("#google-calendar-toggle"));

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
        $("#smtp-on").hide();

        function settings_email_smtp(e) {
            if ($("#settings-email-setup option:selected").val() === "SMTP") {
                $("#email-wordpress").hide();
                $("#smtp-on").show();
            } else {
                $("#smtp-on").hide();
                $("#email-wordpress").show();
            }
        }

        function toggleElement(e) {
            if (this.checked) {
                $(this).parent().next().text("Enable");
                $(this).val("on");
            } else {
                $(this).val("off");
                $(this).parent().next().text("Disable");
            }
        }

        function toggleIsOn(e) {
            if ($(this).val() === "on") {
                $(this).attr("checked", true);
                $(this).parent().next().text("Enable");
                $(this).val("on");
            } else if ($(this).val() === "off") {
                $(this).attr("checked", false);
                $(this).parent().next().text("Disable");
                $(this).val("off");
            }
        }
        toggleIsOn.call($("#customer-create-account"));
        toggleIsOn.call($("#staff-allow-account"));
        toggleIsOn.call($("#category-active-toggle"));
        toggleIsOn.call($("#service-active-toggle"));
        toggleIsOn.call($("#staff-active-toggle"));
        toggleIsOn.call($("#location-active-toggle"));
        toggleIsOn.call($("#settings-business-details-toggle"));
        $("#customer-create-account").on("change", toggleElement);
        $("#staff-allow-account").on("change", toggleElement);
        $("#customer-delete-account").on("change", toggleElement);
        $("#customer-set-username").on("change", toggleElement);
        $("#customer-google-signin").on("change", toggleElement);
        $("#category-active-toggle").on("change", toggleElement);
        $("#service-active-toggle").on("change", toggleElement);
        $("#staff-active-toggle").on("change", toggleElement);
        $("#location-active-toggle").on("change", toggleElement);
        $("#settings-business-details-toggle").on("change", toggleElement);
        settings_email_smtp();
        $("#settings-email-setup").on("change", settings_email_smtp);
        $("#stripe-live-toggle").on("change", stripeToggle);
        $("#stripe-toggle").on("change", stripeToggle);
        $("#paypal-live-toggle").on("change", stripeToggle);
        $("#paypal-toggle").on("change", stripeToggle);
        $('#bp-settings-save').on("submit", bp_settings_update);
        $('.test-setting-emails').on("click", testEmail_settings);
    });

})(jQuery);