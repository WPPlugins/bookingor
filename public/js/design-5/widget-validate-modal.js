(function ($) {
    'use strict';

    $(document).ready(function () {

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
        $("#customer-email-address").on("keyup", function (e) {
            e.preventDefault();
            const re = /^(([^<>()[\]\\.,;:\s@\"]+(\.[^<>()[\]\\.,;:\s@\"]+)*)|(\".+\"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
            if (!re.test($("#customer-email-address").val())) {
                $("#customer-email-address").addClass("is-invalid");
                $("#customer-email-address").next().text("Please enter valid email address");
                return false;
            } else {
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
        $("#customer-pop-cont").on('click', function (e) {
            e.preventDefault();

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
            if ($("#customer-email-address").val() === "") {
                $("#customer-email-address").addClass("is-invalid");
                $("#customer-email-address").next().text("Please Enter your email address");
                $("#customer-pop-cont").removeClass("nextButton");
                return false;
            } else if ($("input[name='customer_first_name']").val() !== "" && $("input[name='customer_last_name']").val() !== "" && $("input[name='customer_email_address']").val() !== "") {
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
                $("#front-customer-info").addClass("d-none");
                $("#customer-pop-cont").addClass("d-none");
                $("#front-customer-pay").removeClass("d-none");
                $("#customer-pop-Confirm").removeClass("d-none");
                $("#customer-pop-back").removeClass("d-none");
                return true;
            }
        });
        $("#customer-pop-back").on('click', function () {
            $(this).addClass("d-none");
            $("#front-customer-info").removeClass("d-none");
            $("#customer-pop-cont").removeClass("d-none");
            $("#front-customer-pay").addClass("d-none");
            $("#customer-pop-Confirm").addClass("d-none");
        });
        $("#customer-pop-cont").on('change', function (e) {
            e.preventDefault();
        });
        $(".cs-pop-vali").length === 0 ? $("#customer-pop-cont").addClass("nextButton") : $("#customer-pop-cont").removeClass("nextButton");
        $(".cs-pop-vali").length === 0 ? popup_tabs() : "";
    });

})(jQuery);