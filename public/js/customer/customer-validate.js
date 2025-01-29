(function ($) {
    'use strict';

    $(document).ready(function ($) {
        var $ = jQuery.noConflict();
        var designOneConfirmbtn = $('#design-2');
        var designTwoConfirmbtn = $('#customer-design-cont');
        var designwidgetConfirmbtn = $('#customer-pop-cont');
        $(document).on('click', '.cont-rd', function () {
            $(this).find('input[type="radio"]').prop('checked', true);
        });
        var status_check = `<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" class="completed-status"><path fill="none" d="M0 0h24v24H0V0z"></path><path d="M9 16.17L5.53 12.7c-.39-.39-1.02-.39-1.41 0-.39.39-.39 1.02 0 1.41l4.18 4.18c.39.39 1.02.39 1.41 0L20.29 7.71c.39-.39.39-1.02 0-1.41-.39-.39-1.02-.39-1.41 0L9 16.17z"></path></svg>`;

        function popup_tabs() {
            $('.tabs .tab-links a').on('click', function (e) {
                var currentAttrValue = $(this).attr('href');
                $('.tabs ' + currentAttrValue).show().siblings().hide();
                $(this).parent('li').addClass('active').siblings().removeClass('active');
                e.preventDefault();
            });
            $('.nextButton').on('click', function () {
                var $activeTab = $('.tab-links li.active');
                var $wrapper = $(this).closest('.tabs');
                var indexActive = $wrapper.find('li.active').index();
                $wrapper.find('li').eq(indexActive + 1).find('a').on("click", );
            });
            $('.prevButton').on('click', function () {
                var $activeTab = $('.tab-links li.active');
                var $wrapper = $(this).closest('.tabs');
                var indexActive = $wrapper.find('li.active').index();
                $wrapper.find('li').eq(indexActive - 1).find('a').on("click", );
            });
        }
        $("input[name='customer_first_name']").on('change', function () {
            validateField(this);
        });
        $("input[name='customer_last_name'] ").on('change', function () {
            if ($("#customer-last-name").val() !== "") {
                $("#customer-pop-cont").addClass("nextButton");
                popup_tabs();
                $(".cs-pop-vali").each(function (i, valueOfElement) {
                    (i + ": " + $(this).is(':empty'));
                });
            } else {
                $("#customer-pop-cont").removeClass("nextButton");
            }
            validateField(this);
        });
        var customer_email = $("#customer-email-address");
        $("#customer-email-address").on("keyup", function (e) {
            e.preventDefault();
            const re = /^(([^<>()[\]\\.,;:\s@\"]+(\.[^<>()[\]\\.,;:\s@\"]+)*)|(\".+\"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
            if (!re.test($("#customer-email-address").val())) {
                $("#customer-email-address").addClass("is-invalid");
                $("#customer-email-address").next().text("Please enter valid email address");
                return false;
            } else {
                $(this).attr("disabled", false);
                $("#customer-email-address").removeClass("is-invalid");
                $("#customer-email-address").next().empty();
                return true;
            }
        });

        function validateField(field) {
            let value = field.value;
            if (value.trim().length < 1 || value === null || value.length === 0) {
                var lable = $(field).prev().text();
                $(field).next().text("Please Enter your " + lable);
                $(field).addClass("is-invalid");
                return false;
            } else {
                $(field).next().empty();
                $(field).removeClass("is-invalid");
                $("#customer-pop-cont").removeClass("nextButton");
                return true;
            }
        }
        $("input[name='customer_last_name']").on('change', function (e) {
            e.preventDefault();
            if ($("input[name='customer_last_name']").val() === "") {
                $("#customer-pop-cont").removeClass("nextButton")
            }
        });

        function customerFormValidate(e) {
            var customer_email = $("input[name='customer_email_address']").val();
            var customer_first_name = $("input[name='customer_first_name']").val();
            var customer_last_name = $("input[name='customer_email_address']").val();
            if (customer_first_name === "" || customer_last_name === "" || customer_email === "") {}
            if ($("input[name='customer_first_name']").val() === "" && $("input[name='customer_last_name']").val() === "" && $("input[name='customer_email_address']").val() === "") {
                $("#customer-pop-cont").removeClass("nextButton");
                $("#customer-email-address").addClass("is-invalid");
                $("#customer-last-name").addClass("is-invalid");
                $("#customer-first-name").addClass("is-invalid");
                $("#customer-last-name").next().text("Please Enter your last Name ");
                $("#customer-email-address").next().text("Please Enter your email address");
                $("#customer-first-name").next().text("Please Enter your First Name ");
                return false;
            }
            if ($("#customer-email-address").next(".cs-vali").text() !== "") {
                return false;
            }
            if ($("#customer-email-address").val() === "") {
                $("#customer-email-address").addClass("is-invalid");
                $("#customer-email-address").next().text("Please Enter your email address");
                $("#customer-pop-cont").removeClass("nextButton");
                return false;
            } else if ($("input[name='customer_first_name']").val() !== "" && $("input[name='customer_last_name']").val() !== "" && $("input[name='customer_email_address']").val() !== "" || $("#customer-email-address").next(".cs-vali").text() === "") {
                popup_tabs();
                if ($("#customer-last-name").val() === "") {
                    $("#customer-last-name").addClass("is-invalid");
                    $("#customer-pop-cont").removeClass("nextButton");
                    $("#customer-last-name").next().text("Please Enter your last Name ");
                    return false;
                }
                if ($("#customer-first-name").val() === "") {
                    $("#customer-first-name").addClass("is-invalid");
                    $("#customer-first-name").next().text("Please Enter your First Name ");
                    return false;
                }
                $("#customer-pop-back").addClass("bookingor-d-none");
                $("#customer-pop-cont").addClass("bookingor-d-none");
                $("#customer-pop-Confirm").removeClass("bookingor-d-none");
                $("#customer-pop-back").removeClass("bookingor-d-none");
                var copyData = $("#get-customer-cpy").html();
                $("#customer-pay-details").html(copyData);
                $("#customer-payment").removeClass("bookingor-d-none");
                $("#customer-book").addClass("bookingor-d-none");
                $(".bookingor-progress-bar-move").width("85%");
                $("#bookingor-all-tabs-height").addClass("bookingor-fix-height");
                return true;
            } else {}
        }
        var statusCheckCustomer = false;

        function createCustomerWPValidator(e) {
            var post_data = {
                action: 'validateCustomerForm',
                customer_email_address: $('#customer-email-address').val(),
            };
            $.post({
                url: TCN_BIND_FRONT.GET_URL,
                data: post_data,
                cache: false,
                success: function (result) {
                    var obj = JSON.parse(result);
                    if (obj.status === "error") {
                        $("#customer-email-address").addClass("is-invalid");
                        var messageSpan = $('<span/>').addClass('cs-vali').text(obj.message);
                        $("#customer-email-address").next().text(obj.message);
                    } else {
                        $("#customer-design-cont").removeAttr("disabled");
                        customerFormValidate();
                    }
                },
                complete: function () {
                    if ($("#customer-email-address").next(".cs-vali").text() !== "" || $("#customer-email-address").val() === "" || $("#customer-last-name").val() === "" || $("#customer-first-name").val() === "") {
                        return false;
                    } else {
                        if (!statusCheckCustomer) {
                            $("#bookingor-customer-book-line").children().children().eq(0).append(status_check);
                            statusCheckCustomer = true;
                        }
                        $(".bookingor-progress-bar-move").width("90%");
                        $("#bookingor-all-tabs-height").addClass("bookingor-fix-height");
                        $("#bookingor-customer-book-line").children().children().eq(0).addClass("bookingor-status-active-line");
                        $("#bookingor-customer-book-line").children().children().eq(1).addClass("bookingor-active-h-line");
                        $("#bookingor-customer-book-line").next().children().children().eq(0).addClass("bookingor-status-active-curernt-cricle").closest(".bookingor-status-active-curernt-cricle").parent().next().children().addClass("boookingor-status-active-text");
                    }
                }
            });
        }
        $("#customer-design-cont").on('click', createCustomerWPValidator);
        $("#customer-pop-Confirm").on('click', function (e) {
            e.preventDefault();
            if ($('input[type=radio][name=customer_pay]:checked').length === 0) {
                $("#front-customer-pay").find(".cs-pay-valid").text("Please Select any Payment Method");
                return false;
            } else {
                $(this).addClass("bookingor-d-none");
                $("#tab3").removeClass("bookingor-d-none");
                $("#front-customer-pay").find(".cs-pay-valid").empty();
                $(".two-tbs").addClass("bookingor-d-none");
            }
        });
        $("#customer-pop-back").on('click', function () {
            $(this).addClass("bookingor-d-none");
            $("#front-customer-info").removeClass("bookingor-d-none");
            $("#customer-pop-cont").removeClass("bookingor-d-none");
            $("#front-customer-pay").addClass("bookingor-d-none");
            $("#customer-pop-Confirm").addClass("bookingor-d-none");
        });
        $("#customer-pop-cont").on('change', function (e) {
            e.preventDefault();
        });
        $(".cs-pop-vali").length === 0 ? $("#customer-pop-cont").addClass("nextButton") : $("#customer-pop-cont").removeClass("nextButton");
        $(".cs-pop-vali").length === 0 ? popup_tabs() : "";
    });

})(jQuery);