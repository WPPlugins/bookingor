(function ($) {
    'use strict';

    $(document).ready(function () {
        var $ = jQuery.noConflict();
        //calendar validation
        $(".day-container").on('click', function (e) {
            e.preventDefault();
            $(".cs-cal-vali").remove();
        });
        $(".t-bg").on('click', function (e) {
            e.preventDefault();
            $(this).parent().next().remove();
        });
        $("select[name='select_location']").on('change', function () {
            validateField(this);
        });
        $("select[name='select_category']").on('change', function () {
            validateField(this);
        });
        $("select[name='select_service']").on('change', function () {
            validateField(this);
        });
        $("select[name='select_employee']").on('change', function () {
            validateField(this);
        });

        function validateField(field) {
            let value = field.value;
            if (value.trim().length < 1 || value === null || value.length === 0) {
                $(field).next().text("Must Select a Item");
                return false;
            } else {
                $(field).next().empty();
                return true;
            }
        }

        function validateonPress(fields) {
            let value = fields.value;
            if (value === "") {
                $(fields).next(".cs-vali").text("Must Select a Item");
            } else {
                $(fields).next().empty();
            }
        }
        $('.js-close-popup').on('click', function () {
            $(this).parents('.is-active').removeClass('is-active');
            $('.js-custom-popup').addClass('bookingor-d-none');
            $("body").removeClass("flw-n");
        });

        function customPopup(e) {
            let $btnShowPopup = $('.js-open-popup');
            let $btnClosePopup = $('.js-close-popup');
            let $popup = $('.js-custom-popup');
            $('.js-open-popup').on('click', function () {
                $('.js-custom-popup').removeClass('bookingor-d-none');
                let targetPopup = $(this).attr('data-target');
                $("[data-popup=" + targetPopup + "]").addClass('is-active');
            });
            $popup.on('click', function (event) {
                if (!$(event.target).closest('.js-custom-popup-holder').length && !$(event.target).is('js-custom-popup')) {
                    if ($popup.hasClass('is-active')) {
                        $popup.removeClass('is-active');
                        $popup.addClass('bookingor-d-none');
                        $("body").removeClass("flw-n");
                    }
                }
            });
        }
        $(document).on("click", "#chk-validation", checkWidgetValidation);

        function checkWidgetValidation(e) {
            if ($("select[name='select_employee']").val() === "" || $("select[name='select_category']").val() === "" || $("select[name='select_service']").val() === "" || $("select[name='select_location']").val() === "") {
                $("select[name='select_employee']").next(".cs-vali-staff").removeClass("bookingor-d-none");
                $("select[name='select_category']").next(".cs-vali-category").removeClass("bookingor-d-none");
                $("select[name='select_service']").next(".cs-vali-service").removeClass("bookingor-d-none");
                $("select[name='select_location']").next(".cs-vali-location").removeClass("bookingor-d-none");
                if ($("#bookingor-all-time-show").find(".bookingor-active").length === 0 || $("#widget-calendar-final").find(".widget-cal-active").length === 0) {
                    $(".cs-vali-timing").removeClass("bookingor-d-none");
                    $(".cs-cal-vali").text("Must Select a Item");
                    return false;
                }
                return false;
            } else if ($("select[name='select_employee']").val() !== "" && $("select[name='select_category']").val() !== "" && $("select[name='select_service']").val() !== "" && $("select[name='select_location']").val() !== "" && $("#bookingor-all-time-show").find(".bookingor-active").length !== 0 && $("#widget-calendar-final").find(".widget-cal-active").length !== 0) {
                $(".cs-cal-vali").empty();
                $("#bookingor-all-time-show").next().empty();
                $("select[name='select_employee']").next(".cs-vali-staff").addClass("bookingor-d-none");
                $("select[name='select_category']").next(".cs-vali-category").addClass("bookingor-d-none");
                $("select[name='select_service']").next(".cs-vali-service").addClass("bookingor-d-none");
                $("select[name='select_location']").next(".cs-vali-location").addClass("bookingor-d-none");
                $('#bk_confrim_book-pop-1').modal('show');
                $(".modal").addClass("show");
                $('.js-custom-popup').removeClass('bookingor-d-none');
                let targetPopup = $(this).attr('data-target');
                $("[data-popup=" + targetPopup + "]").addClass('is-active');
                return true;
            }
            if ($("select[name='select_category']").val() === "") {
                $("select[name='select_category']").next(".cs-vali-category").removeClass("bookingor-d-none");
                return false;
            }
            if ($("select[name='select_service']").val() === "") {
                $("select[name='select_service']").next(".cs-vali-service").removeClass("bookingor-d-none");
                return false;
            }
            if ($("select[name='select_location']").val() === "") {
                $("select[name='select_location']").next(".cs-vali-location").removeClass("bookingor-d-none");
                return false;
            }
            if ($("#bookingor-all-time-show").find(".bookingor-active").length !== 0) {
                $("#bookingor-all-time-show").next().empty();
            }
            if ($("#bookingor-all-time-show").find(".bookingor-active").length === 0) {
                $("#bookingor-all-time-show").next().text("Must Select a Item");
                return false;
            }
            if ($("#widget-calendar-final").find(".widget-cal-active").length === 0) {
                $(".cs-cal-vali").text("Select a Date");
                return false;
            }
            if ($("#widget-calendar-final").find(".widget-cal-active").length !== 0) {
                $(".cs-cal-vali").remove();
                return true;
            } else {
                $(".cs-cal-vali").empty();
                $('#bk_confrim_book-pop-1').modal('show')
                $(".modal").addClass("show");
                $('.js-custom-popup').removeClass('bookingor-d-none');
                let targetPopup = $(this).attr('data-target');
                $("[data-popup=" + targetPopup + "]").addClass('is-active');
                return true;
            }
        };
        //select and select validation
    });

})(jQuery);