(function ($) {
    'use strict';

    $("#customer_email_approved").addClass("active show");
    $(document).ready(function ($) {
        var $ = jQuery.noConflict();
        $(".nt-emails").on("click", function (e) {
            e.preventDefault();
            var email_id = $(this).attr("data-email-id");
            var sms_id = $(this).attr("data-sms-id");
            var whatsapp_id = $(this).attr("data-whatsapp-id");
            $("#get-email-id").val(email_id);
            $("#get-sms-id").val(sms_id);
            $("#get-whatsapp-id").val(whatsapp_id);

           
        });
        $(document).on("click", ".nt-emails", function () {
            $('.nt-emails').find('.s-hf').removeClass('bookingor-bold-text');
            $(this).find('.s-hf').addClass('bookingor-bold-text');
            $("#get-all-emails-content").children().removeClass("active");
        });

        $(".tab-btn").on("click", function () {
            $(".tab-btn").removeClass("active-tbs");
            $(this).addClass("active-tbs");
        });
        $(".tb-btn").on("click", function () {
            $(".tb-btn").removeClass("active-tb");
            $(this).addClass("active-tb");
        });

        $(".tb-btn-sms").on("click", function () {
            $(".tb-btn-sms").removeClass("active-tb");
            $(this).addClass("active-tb");
        });

        $('.nt-emails').on('click', function () {
            var emailId = $(this).data('email-id');
            var smsId = $(this).data('sms-id');
            var whatsappId = $(this).data('whatsapp-id');
            $('.bookingor-ac-email').removeClass('active show');
            $('.tab-pane[data-email-id="' + emailId + '"]').addClass('active show');
            $('.tab-pane[data-sms-id="' + smsId + '"]').addClass('active show');
            $('.tab-pane[data-whatsapp-id="' + whatsappId + '"]').addClass('active show');


        });

        function customer_email_notification(e) {
            e.preventDefault();
            var email_id = $("#get-email-id").val();
            var subject = $("#cs-email-subject-" + email_id).val();
            var body = $("#customer-email-text-" + email_id).children(".ql-snow").children(".ql-editor").html();
            var post_data = {
                subject: subject,
                body: body,
                email_id: email_id,
                action: 'bp_notification_email_update',
                nonce: TCN_BIND.nonce
            };
            $.post({
                url: TCN_BIND.GET_URL,
                data: post_data,
                dataType: 'json',
                success: function (res) {
                    if (res.status === 'success') {
                        $.toast({
                            text: res.message,
                            icon: 'success',
                            position: 'bottom-right',
                          });
                    } else {}
                },
            });
        }



        function customer_sms_notification(e) {
            e.preventDefault();
            var sms_id = $("#get-sms-id").val();
            var subject = $("#cs-sms-subject-" + sms_id).val();
            var body = $("#customer-sms-text-" + sms_id).children().children().val();
            var post_data = {
                subject: subject,
                body: body,
                sms_id: sms_id,
                action: 'bp_notification_sms_update',
                nonce : TCN_BIND.nonce

            };
            $.post({
                url: TCN_BIND.GET_URL,
                data: post_data,
                dataType: 'json',
                success: function (res) {
                    if (res.status === 'success') {
                        $.toast({
                            text: res.message,
                            icon: 'success',
                            position: 'bottom-right',
                          });
                    } else {}
                },
            });
        }

        function customer_whatsapp_notification(e) {
            e.preventDefault();
            var whatsapp_id = $("#get-whatsapp-id").val();
            var subject = $("#whatsapp-message-template-name-"+whatsapp_id+" option:selected").text();
            // console.log(subject);
            var body = $("#customer-whatsapp-text-" + whatsapp_id).children().children().val();
            var post_data = {
                whatsapp_subject: subject,
                body_whatsapp: body,
                whatsapp_id: whatsapp_id,
                action: 'bp_notification_whatsapp_update',
                nonce: TCN_BIND.nonce
            };
            $.post({
                url: TCN_BIND.GET_URL,
                data: post_data,
                dataType: 'json',
                success: function (res) {
                    if (res.status === 'success') {
                        $.toast({
                            text: res.message,
                            icon: 'success',
                            position: 'bottom-right',
                          });
                    } else {}
                },
            });
        }


        function showEmail() {
            if ($(".email-disable-toggle").val() === "1") {
                $(".email-disable-toggle").attr("checked", true);
            } else {
                $('#cs-email-subject').attr('disabled', true);
                $(".email-disable-toggle").attr("checked", false);
                $(".email-disable-toggle").parent().next().text("Disable");
            }
        }
        showEmail();
        $("#email-notification-all").on("submit", customer_email_notification);
        $("#sms-notification-all").on("submit", customer_sms_notification);
        $("#whatsapp-notification-all").on("submit", customer_whatsapp_notification);
    });
})(jQuery);