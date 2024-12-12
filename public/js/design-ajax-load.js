(function ($) {
    'use strict';
    $(document).ready(function ($) {
        var $ = jQuery.noConflict();
        getSettingsData();
        const final_obj = {};
        $("#total-rec-cost").text("00.00");
        var all_services = $(".all-services-shw");
        var serviceSelect = all_services.find("li");
        var allExtra = $("#selectExtra-2 > ul");
        var extraSelect = allExtra.find("li");
        var allLocations = $("#the-location-search > ul");
        var locationSelect = allLocations.find("li");
        $("#partial-pay").addClass("bookingor-d-none");
        $("#selectPickTime-1 > ul").empty();
        var customerServiceImage = $("#customer-get-service-image");
        var customerServiceName = $("#customer-sel-service");
        var customerServiceIcon = $("#customer-sel-icon");
        var customerServicePrice = $("#customer-service-price");
        var customerEmployeeName = $("#customer-sel-employee");
        var customerLocation = $("#customer-sel-location");
        var customerEmployeeIcon = "";
        var customerDiscount = $("#service-discount-price");
        var customerSubTotal = $("#subtotal-cost");
        var customerTax = $("#service-vat-cost");
        var customerDiscount = "#service-discount-price";
        var customerTotal = $("#total-calc-cost");
        var customerDeposit_cost = $("#deposit-cost");
        var customerDeposit_due = $("#due-remaining-cost");
        var customerGetDate = $("#customer-sel-date");
        var customerGetTime = $("#customer-sel-time");
        var serviceActive = all_services.find("li.active.active").find(".service-heading-1").text();

        function priceDecimal(number) {
            return number.toFixed(final_obj.price_decimals);
        }
        // fetch setting data
        function getSettingsData() {
            $.ajax({
                url: TCN_BIND_FRONT.GET_URL,
                type: "POST",
                data: {
                    action: "bp_settings_get_data",
                },
                success: function (result) {
                    var obj = JSON.parse(result);
                    $.each(obj, function (key, value) {
                        final_obj.price_decimals = obj.decimal_point;
                        final_obj.get_price_symbol = obj.price_symbol;
                        final_obj.date_format = obj.date_format;
                        final_obj.get_time_sheet = obj.default_time_sheet;
                        final_obj.woocommerce_active = obj.is_woocommerce_active;
                        final_obj.get_business_time = obj.bookingor_business_timesheet;


                        $(".full-head-1").css("--bookingor_color_border", obj.boookingor_css.bookingor_color_border);
                        $(".sidebar-1").css("--bookingor-sidebar-background", obj.boookingor_css.sidebar_1);
                        $(".bookingor, .full-service-2").css("--bookingor-border-active-color", obj.boookingor_css.bookingor_color_border);
                        $(".bookingor").css("--bookingor-full-day-selected", obj.boookingor_css.full_day_selected);
                        $(".bookingor").css("--bookingor-sidebar-text", obj.boookingor_css.sidebar_text);
                        $(".bookingor").css("--bookingor-sidebar-text-active", obj.boookingor_css.sidebar_text_active);
                        $(".bookingor").css("--bookingor-search-bars", obj.boookingor_css.search_bars);
                        $(".bookingor").css("--bookingor-cont-btn-bg", obj.bookingor_cont_btn.bg);
                        $(".bookingor").css("--bookingor-cont-btn-color", obj.bookingor_cont_btn.clr);
                        $(".bookingor").css("--bookingor-back-btn-bg", obj.bookingor_btn_back.bg);
                        $(".bookingor").css("--bookingor-back-btn-color", obj.bookingor_btn_back.clr);



                        if (obj.active_category !== "on") {
                            $("#bookingor-service").addClass("bookingor-col-xl-12");
                            $("#back-category").remove();
                        }
                        if (obj.active_staff !== "on") {
                            $("#bookingor-ser").addClass("bookingor-col-lg-12");
                        }
                        if (obj.woocommerce_active === "on") {
                            final_obj.get_price_symbol = $(".bookingor-full-services").attr("data-price-symbol");
                        }
                        if (obj.active_category === "on") {
                            $("#bookingor-service-book").addClass("bookingor-d-none");
                            $("#back-category").removeClass("bookingor-d-none");
                        }

                    });
                },
                complete: function () {
                    $("#bkinz-booking-design-2").removeClass("bookingor-d-none");
                    $("#bkinz-booking-design-2").removeClass("bookingor-v-none");
                    $("#main-book").removeClass("bookingor-d-none");
                    $(".bookingor-loader-container").remove();

                }
            });
        }







        var selectElement = document.createElement("select");
        selectElement.id = "people-with-you";

        function bp_front_service_data() {
            delete final_obj.sum_total_cost;
            if (final_obj.extra_details !== null) {
                delete final_obj.extra_details;
                delete final_obj.repeat_details;
                delete final_obj.sum_repeat_price;
                delete final_obj.sum_total_cost;
            } else if (final_obj.extra_all > 0) {}
            // final_obj.extra_details.length = 0;

            var get_service_id = $(this).data("service-id");
            var get_woocommerce_price = $(this).data("get-service-price");
            var get_woocommerce_price_symbol = $(this).data("price-symbol");
            $.post(
                TCN_BIND_FRONT.GET_URL + "?action=bp_front_services_data", {
                    service_get_id: get_service_id,
                },
                function (result) {
                    var obj = JSON.parse(result);
                    $.each(obj, function (key, value) {
                        final_obj.service_duration = value.service_duration;
                        final_obj.service_duration_type = value.service_duration_type;
                        final_obj.service_name = value.service_name;
                        final_obj.service_icon = value.service_icon;
                        final_obj.wc_product_id = value.wc_id;
                        if (final_obj.woocommerce_active === "on") {
                            final_obj.service_price = parseFloat(get_woocommerce_price).toFixed(2);
                            final_obj.get_price_symbol = get_woocommerce_price_symbol
                        } else {
                            final_obj.service_price = value.service_cost;
                        }
                        if (final_obj.get_time_sheet === "business-time-sheet") {
                            bookingor_front_business_weekly_time_sheet();
                        }
                    });
                }
            );


            if (final_obj.get_time_sheet === "business-time-sheet") {
                bookingor_front_business_weekly_time_sheet();
            }
        }
        $(document).on("click", ".bookingor-full-services", function () {
            if (final_obj.get_time_sheet === "business-time-sheet") {
                bookingor_front_business_weekly_time_sheet();
            }
        });
        final_obj.selected_max_capacity = "1";
        $(document).on("click", ".bookingor-full-services", bp_front_service_data);
        $("#people-with-you").on("change", function (e) {
            e.preventDefault();
            final_obj.selected_max_capacity = (+$(this).val() + 1);
        });



        function findLocationSelected() {
            var get_location_id = $(this).attr("data-get-location-id");
            if (get_location_id === "") {
                $("#cs-selected-location").hide();
            } else {
                $("#cs-selected-location").show();
            }
            $.post(
                TCN_BIND_FRONT.GET_URL + "?action=front_get_location", {
                    locations_id: get_location_id,
                },
                function (result) {
                    var obj = JSON.parse(result);
                    $.each(obj, function (key, value) {
                        final_obj.location_get_id = value.location_id;
                        final_obj.location_address = value.location_address;
                        $("#customer-sel-location").text(value.location_address);
                    });
                }
            );
        }
        $(document).on("click", ".bookingor-full-services", findLocationSelected);

        $(document).on("click", ".bookingor-full-extras", function () {
            bookingor_front_business_weekly_time_sheet();

        });


        function getStaffEmail() {
            var get_staff_id = $(this).attr("data-staff-id");
            $.post(
                TCN_BIND_FRONT.GET_URL + "?action=bp_get_staff_email", {
                    staff_id: get_staff_id,
                },
                function (result) {
                    var obj = JSON.parse(result);
                    final_obj.get_staff_email = obj[0].staff_email;
                }
            );
        }
        $(document).on("click", ".shop-list-1", getStaffEmail);

        function bp_front_staff_assigns(e) {
            var get_category = $(this).attr("data-get-category-id");
            final_obj.category_id = get_category;
            var get_service = $(this).attr("data-service-id");
            final_obj.get_service_id = get_service;
            $("#get-service-id-only").val(get_service);
            $.post(
                TCN_BIND_FRONT.GET_URL + "?action=bp_front_staff_assigns", {
                    service_get_id: get_service,
                },
                function (result) {
                    console.log(result);
                    var db = JSON.stringify(result);
                    var obj = JSON.parse(result);
                    var staffSheetWeeklyArray = []; // Create an empty array to store the values
                    $.each(obj, function (key, value) {
                        staffSheetWeeklyArray.push(value.staff_sheet_weekly); // Add the value to the array
                        $(document).on("click", ".shop-list-1", function () {
                            var index = $(this).index(); // Get the index of the clicked element
                            var staffSheetWeekly = staffSheetWeeklyArray[index]; // Retrieve the value from the array using the index
                            if (staffSheetWeekly !== undefined && staffSheetWeekly !== null) {
                                final_obj.staff_sheet_weekly = staffSheetWeekly;
                            }
                            final_obj.staff_icon = value.staff_icon;
                            var get_staff_id_full = $(this).attr("data-staff-id");
                            var get_staff_name = $(this).find(".staff-name").attr("data-staff-name");
                            $("#get-staff-id-only").attr("data-get-staff-id", get_staff_id_full);
                            final_obj.get_staff_name = get_staff_name;
                            final_obj.get_price_symbol = value.price_symbol;
                            final_obj.get_date_format = value.date_format;
                            final_obj.get_staff_id = get_staff_id_full;


                            if (final_obj.get_time_sheet === "business-time-sheet") {
                                bookingor_front_business_weekly_time_sheet();
                            }
                        });
                    });

                }
            );
        }
        $(document).on("click", ".bookingor-full-services", bp_front_staff_assigns);




        var b = $("#selectService-1").find(".active");
        /* =================================================
              start service search
          ===============================    */
        // Dropdown search when click on input
        $(".bookingor-searchbar-show-now, .bookingor-searchbar-location, #the-location-search").on("click", function () {
            $(this).next(".bookingor-front-search-show").removeClass("bookingor-d-none");
        });
        // hid search dropdown when click outside
        $(document).on("click", function (e) {
            var target = e.target;
            if (!$(target).is("#searchService-1") && !$(target).parents().is("#searchService-1")) {
                $("#searchService-1").parent().next(".bookingor-front-search-show").addClass("bookingor-d-none");
            }
            if (!$(target).is("#searchLocation") && !$(target).parents().is("#searchLocation")) {
                $("#searchLocation").next(".bookingor-front-search-show").addClass("bookingor-d-none");
            }
        });
        $(" #searchService-1, #searchLocation").on("keyup", function (e) {
            e.preventDefault();
            if ($(this).val() === "" || $(this).val().length > 1) {
                $(serviceSelect).show();
            }
            if ($(this).empty()) {
                $(serviceSelect).show();
            }
            var value = $(this).val().toLowerCase();
            $(".search-show-all div ").filter(function () {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
                var key = e.which;
                if (key === 40) {
                    e.preventDefault();
                    // down here
                    $currentLi = $currentLi.next();
                    if ($currentLi.length === 0) $currentLi = $(".cv_item").first().closest("li");
                    $(".cv_item").removeClass("active-link");
                    $link = $currentLi.find(".cv_item");
                    $link.addClass("active-link");
                }
                if (key === 13 && $("#searchService-1, #searchLocation").val().length > 1) {
                    // the enter key code
                    e.preventDefault();
                    $(".search-show-all").children(":visible").eq(0).trigger("click");
                    // return false;
                }
                if (key === 8) {
                    $(serviceSelect).show();
                }
            });
        });
        $("#searchService-1, #searchLocation").on("input", function (e) {
            var value = $(this).val().toLowerCase();
            var noResultsMessage = "Search another";
            var $noResultsDiv = $("<div id='no-results-message'></div>").text(noResultsMessage);
            var resultsFound = false;
            $(".bookingor-search-all-service").each(function () {
                var text = $(this).text().toLowerCase();
                if (text.includes(value)) {
                    $(this).show();
                    resultsFound = true;
                } else {
                    $(this).hide();
                }
            });
            if (!resultsFound) {
                $("body").append($noResultsDiv);
            } else {
                $("#no-results-message").remove();
            }
        });
        const get_day = new Date(Date.now());
        $("#get-days-full").val(get_day.getDay());
        final_obj.get_day = get_day.getDay();
        // sql date formatting
        function formatDate(date) {
            var d = new Date(date),
                month = "" + (d.getMonth() + 1),
                day = "" + d.getDate(),
                year = d.getFullYear();
            if (month.length < 2) month = "0" + month;
            if (day.length < 2) day = "0" + day;
            return [year, month, day].join("-");
        }
        $("#get-date-full").val(formatDate(get_day));
        final_obj.get_full_date = formatDate(get_day);


        // ================================= end staff time sheet =================================================================
        // ==============================

        // end location time-sheet
        //================================================
        // business Time sheet
        function bookingor_front_business_weekly_time_sheet() {
            var get_service_id_full = final_obj.get_service_id;
            var get_staff_id_full = final_obj.get_staff_id;
            var get_date_format = final_obj.get_full_date;
            var get_day_id = final_obj.get_day;

            $.ajax({
                    type: "POST",
                    url: TCN_BIND_FRONT.GET_URL + "?action=bookingor_front_business_weekly_time_sheet",
                    data: {
                        get_days: get_day_id,
                        staff_id_only: get_staff_id_full,
                        get_business_time: final_obj.get_business_time,
                        service_id_only: get_service_id_full,
                        get_date: get_date_format,
                        get_extra: final_obj.extra_details,
                    },
                    success: function (result) {
                        cache: false;
                        $("#selectPickTime-1 > ul").empty();
                        var obj = JSON.parse(result);
                        $.each(obj, function (key, slot) {
                            if (obj.success === false) {
                                $("#selectPickTime-1 > ul").empty();
                                $("#selectPickTime-1 > ul").append(
                                    `<div class="bookingor-f-14"><div class="t-bg">No Availability, Try another Date</div>`
                                )
                            } else {
                                var li = $("<li>").addClass("select-picktime-1 bookingor-f-14 select_list no-shadow");
                                var div = $("<div>").attr({
                                    "data-start-time": slot[0],
                                    "data-end-time": slot[1]
                                }).text(slot[0] + " - " + slot[1]).addClass("t-bg");
                                li.append(div);
                                $("#selectPickTime-1 > ul").append(li);
                            }
                        });
                        $(document).on("click", ".select-picktime-1", function () {
                            var startTime = $(this).find("div").data("start-time");
                            var endTime = $(this).find("div").data("end-time");
                            final_obj.get_start_time = startTime;
                            final_obj.get_end_time = endTime;
                        });
                    }
                }

            );
        }




        //   ============================== end Business Time sheet ===================================
        var options = {
            date: new Date(),
            disable: function (date) {
                if (date.getTime() < options.date.getTime()) {
                    return true;
                }
            },
            onClickDate: selectDate,
            weekDayLength: 3,
            enableYearView: false,
            startOnMonday: true,
            startOnMonday: true,
            highlightSelectedWeekday: false,
            highlightSelectedWeek: false,
            prevButton: '<svg fill="#000000" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="m4.431 12.822 13 9A1 1 0 0 0 19 21V3a1 1 0 0 0-1.569-.823l-13 9a1.003 1.003 0 0 0 0 1.645z"/></svg>',
            nextButton: '<svg fill="#000000" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M5.536 21.886a1.004 1.004 0 0 0 1.033-.064l13-9a1 1 0 0 0 0-1.644l-13-9A1 1 0 0 0 5 3v18a1 1 0 0 0 .536.886z"/></svg>',
        };
        var calendar = $("#calendar-full").calendar(options);
        var today = calendar.getSelectedDate();

        function selectDate(date) {
            $("#calendar-full").updateCalendarOptions({
                date: date,
            });

            if (final_obj.get_time_sheet === "business-time-sheet") {
                bookingor_front_business_weekly_time_sheet();
                $("#calendar-full").on("click", bookingor_front_business_weekly_time_sheet);
            }
            const ds = new Date(date);
            $("#get-date-full").val(formatDate(ds));
            final_obj.get_full_date = formatDate(ds);
            $("#get-days-full").attr("data-get-day", ds.getDay());
            if (ds.getDay() === 0) {
                $("#get-days-full").attr("data-get-day", ds.getDay());
                $("#get-days-full").val(ds.getDay());
                final_obj.get_day = ds.getDay();
            }
            if (ds.getDay() === 1) {
                $("#get-days-full").attr("data-get-day", ds.getDay());
                $("#get-days-full").val(ds.getDay());
                final_obj.get_day = ds.getDay();
            }
            if (ds.getDay() === 2) {
                $(".bkinz-day-full").addClass("test");
                $("#get-days-full").val(ds.getDay());
                $("#get-days-full").attr("data-get-day", ds.getDay());
                final_obj.get_day = ds.getDay();
            }
            if (ds.getDay() === 3) {
                $("#get-days-full").attr("data-get-day", ds.getDay());
                $("#get-days-full").val(ds.getDay());
                final_obj.get_day = ds.getDay();
            }
            if (ds.getDay() === 4) {
                $("#get-days-full").attr("data-get-day", ds.getDay());
                $("#get-days-full").val(ds.getDay());
                final_obj.get_day = ds.getDay();
            }
            if (ds.getDay() === 5) {
                $("#get-days-full").attr("data-get-day", ds.getDay());
                $("#get-days-full").val(ds.getDay());
                final_obj.get_day = ds.getDay();
            }
            if (ds.getDay() === 6) {
                $("#get-days-full").attr("data-get-day", ds.getDay());
                $("#get-days-full").val(ds.getDay());
                final_obj.get_day = ds.getDay();
            }
            var list = ["Sunday", "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"];
            var day = ds.getDay();
            var curr = list[day];
            return [true, "", "" + curr + ""];
            var fullDate = new Date(date);
            var month = months[fullDate.getMonth()];
        }
        $(serviceSelect).on("click", function (e) {
            var service_duration = $(this).attr("data-get-duration");
            $("#get-full-service-duration").val(service_duration);
        });
        $(document).on("click", "#calendar-full", function (e) {
            e.preventDefault();
            var $this = $(this);
            if ($this.data("clicked")) {
                return;
            }
            $this.data("clicked", true);


            if (final_obj.get_time_sheet === "business-time-sheet") {
                selectDate();
                bookingor_front_business_weekly_time_sheet();
            }
        });

        $(document).on("click", ".select-picktime-1", function () {
            // handle toggle active class
            var get_time = $(this).children().text();
            final_obj.get_time_all = get_time;
            $("#rp-1-time").text(final_obj.get_time_all);
            $(".service-price-rec").text(final_obj.service_price);
        });
        var date_format = $("#end-repeat-date").attr("data-date-format");
        if (date_format !== undefined) {
            const jsDate = date_format;
            const formattedDated = jsDate.replace("Y", "yyyy");
            $("#end-repeat-date").datepicker({
                format: formattedDated,
            });
        }
        // setting date format
        function convertDateFormat(dateString, selectedFormat) {
            const date = new Date(dateString);
            switch (selectedFormat) {
                case "m-d-Y":
                    return getFormattedDate(date, "m-d-Y");
                case "d-m-Y":
                    return getFormattedDate(date, "d-m-Y");
                case "Y-m-d":
                    return date.toLocaleDateString("en-US", {
                        year: "numeric",
                        month: "2-digit",
                        day: "2-digit",
                    });
                case "m/d/Y":
                    return date
                        .toLocaleDateString("en-US", {
                            month: "2-digit",
                            day: "2-digit",
                            year: "numeric",
                        })
                        .replace(/-/g, "/");
                case "d/m/Y":
                    return date
                        .toLocaleDateString("en-US", {
                            day: "2-digit",
                            month: "2-digit",
                            year: "numeric",
                        })
                        .replace(/-/g, "/");
                case "Y/d/m":
                    return date
                        .toLocaleDateString("en-US", {
                            year: "numeric",
                            day: "2-digit",
                            month: "2-digit",
                        })
                        .replace(/-/g, "/");
                case "M j, Y":
                    return date.toLocaleDateString("en-US", {
                        month: "short",
                        day: "numeric",
                        year: "numeric",
                    });
                case "F j, Y":
                    return date.toLocaleDateString("en-US", {
                        month: "long",
                        day: "numeric",
                        year: "numeric",
                    });
                default:
                    return "Invalid date format";
            }
        }

        function getFormattedDate(date, format) {
            const month = String(date.getMonth() + 1).padStart(2, "0");
            const day = String(date.getDate()).padStart(2, "0");
            const year = date.getFullYear();
            if (format === "m-d-Y") {
                return `${month}-${day}-${year}`;
            } else if (format === "d-m-Y") {
                return `${day}-${month}-${year}`;
            } else {
                return "Invalid date format";
            }
        }
        $(document).on("click", ".ready-b, #repeat-b-cont, #customer-woocommcerce-cont", bookReadyShow);


        // payment cart panel show
        function bookReadyShow(e) {
            e.preventDefault();
            console.log(final_obj);
            if (final_obj.hasOwnProperty("repeat_details") && final_obj.repeat_details.length > 0) {
                $("#repeat-book").attr("data-repeat", "1");
            }
            getSettingsData.success = function (result) {
                result.price_decimal;
            };
            $("#customer-add-extra-details").empty();
            $("#customer-get-service-image").empty();
            if (final_obj !== undefined) {
                customerServiceName.text(final_obj.service_name);
                $("#first-booking-cost").text(priceDecimal(parseFloat(final_obj.service_price)));
                customerServicePrice.text(priceDecimal(parseFloat(final_obj.service_price)));
                customerServiceImage.append(`<img src=" ${final_obj.service_icon}">`);


                customerSubTotal.text(priceDecimal(parseFloat(final_obj.service_price)));

                final_obj.sum_total_cost = parseFloat(final_obj.service_price).toFixed(2);
                customerTotal.text(priceDecimal(parseFloat(final_obj.sum_total_cost)));
                customerEmployeeName.text(final_obj.get_staff_name);
                customerGetDate.text(final_obj.get_full_date);
                customerGetTime.text(final_obj.get_time_all);
            }
        }
        $(document).on("click", "#skip-recurring", function () {
            $(".bookingor-progress-bar-move").width("30%");
            $(this).parents("#repeat-book").attr("data-repeat", 0);
            $(this).parents("#repeat-book").addClass("bookingor-d-none");
            $(this).parents().next().removeClass("bookingor-d-none");
            $("#shw-selected-recurring").empty();
            delete final_obj.repeat_details;
            delete final_obj.sum_repeat_price;
            delete final_obj.service_recurring_payment;
        });
        /*============================================
          Booking customer confirmation design 1
          ======================*/
        $("#customer-design-1-Confirm").on("click", function (e) {
            if ($("input[type=radio][name=customer_pay]:checked").length === 0) {
                $("#front-customer-pay").find(".cs-pay-valid").text("Please Select any Payment Method");
                return false;
            } else {
                $(this).addClass("bookingor-d-none");
                $("#tab3").removeClass("bookingor-d-none");
                $("#front-customer-pay").find(".cs-pay-valid").empty();
                $(".two-tbs").addClass("bookingor-d-none");
                return true;
            }
        });


        $(document).ready(function () {});
        var clientSecret;

        function bookingDesignReady(e) {
            e.preventDefault();
            let post_data = Object.fromEntries(new FormData(e.target).entries());
            post_data.action = "bp_confirm_booking";
            post_data.design_final_booking = final_obj;
            $.post({
                url: TCN_BIND_FRONT.GET_URL,
                data: post_data,
                cache: false,
                success: function (result) {},
                error: function (xhr, status, error) {
                    console.error(error);
                },
            });
        }
        var queryString = new URLSearchParams(window.location.search);
        var clientSecret = queryString.get("clientSecret");
        /*=========================================================================================================
          Booking customer confirmation design 2  Start  */
        var customerPay = $("input[type=radio][name=customer_pay]");
        var status_check = `<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" class="completed-status"><path fill="none" d="M0 0h24v24H0V0z"></path><path d="M9 16.17L5.53 12.7c-.39-.39-1.02-.39-1.41 0-.39.39-.39 1.02 0 1.41l4.18 4.18c.39.39 1.02.39 1.41 0L20.29 7.71c.39-.39.39-1.02 0-1.41-.39-.39-1.02-.39-1.41 0L9 16.17z"></path></svg>`;
        var statusCheckPayment = false;
        $("#customer-design-finish").on("click", function (e) {
            $("#bookingor-all-tabs-height").removeClass("bookingor-fix-height");
            if ($("input[type=radio][name=customer_pay]:checked").length === 0) {
                $("#front-customer-pay").find(".cs-pay-valid").text("Please Select any Payment Method");
                return false;
            } else {
                if ("input[type=radio][name=customer_pay]") $(".bookingor-progress-bar-move").width("100%");
                if (!statusCheckPayment) {
                    $("#bookingor-customer-payment-line").children().children().eq(0).append(status_check);
                    $("#bookingor-customer-line").children().children().eq(0).append(status_check);
                    $("#bookingor-customer-done").children().children().eq(0).append(status_check);
                    statusCheckPayment = true;
                }
                $("#bookingor-customer-payment-line").children().children().eq(0).addClass("bookingor-status-active-line");
                $("#bookingor-customer-payment-line").children().children().eq(1).addClass("bookingor-active-h-line");
                $("#bookingor-customer-done").children().children().eq(0).addClass("bookingor-status-active-line").closest(".bookingor-status-active-curernt-cricle").parent().next().children().addClass("boookingor-status-active-text");
                final_obj.customer_pay = $("input[type=radio][name=customer_pay]:checked").val();
                $("#customer-payment").addClass("bookingor-d-none");
                $("#final-show").removeClass("bookingor-d-none");
                $("#front-customer-pay").find(".cs-pay-valid").empty();
                return true;
            }
        });
        $("#bkinz-booking-design-2").on("submit", bookingDesignReady);

        function add_Google_calendar() {
            var starttimeStr = final_obj.get_start_time;
            var endtimeStr = final_obj.get_end_time;
            var dateStr = final_obj.get_full_date;
            var dateObj = new Date(dateStr + " " + starttimeStr);
            var enddateObj = new Date(dateStr + " " + endtimeStr);
            var isoDateTime = dateObj.toISOString().replace(/[-:]|(\.\d{3})/g, '');
            var isoEndTime = enddateObj.toISOString().replace(/[-:]|(\.\d{3})/g, '');
            var event = {
                summary: final_obj.service_name,
                location: final_obj.location_name,
                description: final_obj.service_description,
                start: isoDateTime,
                end: isoEndTime,
            };
            var url = "https://www.google.com/calendar/render?action=TEMPLATE&dates=" +
                encodeURIComponent(event.start) + "/" +
                encodeURIComponent(event.end) +
                "&text=" + encodeURIComponent(event.summary) +
                "&details=" + encodeURIComponent(event.description);
            if (event.location) {
                url += "&location=" + encodeURIComponent(event.location);
            }
            window.open(url, "_blank");
        }
        $("#bookingor-customer-add-google-calendar").on("click", add_Google_calendar);

        function add_Outlook_calendar() {
            var starttimeStr = final_obj.get_start_time;
            var endtimeStr = final_obj.get_end_time;
            var dateStr = final_obj.get_full_date;
            var dateObj = new Date(dateStr + " " + starttimeStr);
            var enddateObj = new Date(dateStr + " " + endtimeStr);
            var event = {
                subject: final_obj.service_name,
                location: final_obj.location_name,
                body: final_obj.service_description,
                start: dateObj.toISOString().replace(/[-:]|(\.\d{3})/g, ''),
                end: enddateObj.toISOString().replace(/[-:]|(\.\d{3})/g, ''),
            };
            var url = "https://outlook.office.com/owa/?path=/calendar/action/compose&rru=addevent";
            var params = {
                subject: event.subject,
                location: event.location,
                body: event.body,
                startdt: event.start,
                enddt: event.end,
            };
            var queryString = Object.keys(params).map(function (key) {
                return key + "=" + encodeURIComponent(params[key]);
            }).join("&");
            window.open(url + "?" + queryString, "_blank");
        }
        $("#bookingor-customer-add-outlook-calendar").on("click", add_Outlook_calendar);

        function add_Yahoo_calendar() {
            var starttimeStr = final_obj.get_start_time;
            var endtimeStr = final_obj.get_end_time;
            var dateStr = final_obj.get_full_date;
            var dateObj = new Date(dateStr + " " + starttimeStr);
            var enddateObj = new Date(dateStr + " " + endtimeStr);
            var event = {
                title: final_obj.service_name,
                desc: final_obj.service_description,
                loc: final_obj.location_name,
                st: dateObj.toISOString().replace(/[-:]|(\.\d{3})/g, ''),
                et: enddateObj.toISOString().replace(/[-:]|(\.\d{3})/g, ''),
            };
            var url = "https://calendar.yahoo.com/?v=60&view=d&title=" +
                encodeURIComponent(event.title) +
                "&desc=" + encodeURIComponent(event.desc) +
                "&st=" + encodeURIComponent(event.st) +
                "&et=" + encodeURIComponent(event.et) +
                "&loc=" + encodeURIComponent(event.loc);
            window.open(url, "_blank");
        }
        $("#bookingor-customer-add-yahoo-calendar").on("click", add_Yahoo_calendar);

        function add_iCal_calendar() {
            var starttimeStr = final_obj.get_start_time;
            var endtimeStr = final_obj.get_end_time;
            var dateStr = final_obj.get_full_date;
            var dateObj = new Date(dateStr + " " + starttimeStr);
            var enddateObj = new Date(dateStr + " " + endtimeStr);
            var event = {
                title: final_obj.service_name,
                description: final_obj.service_description,
                location: final_obj.location_name,
                start: dateObj.toISOString(),
                end: enddateObj.toISOString(),
            };
            var icsString = "BEGIN:VCALENDAR\n" +
                "VERSION:2.0\n" +
                "PRODID:-//Our Company//NONSGML v1.0//EN\n" +
                "BEGIN:VEVENT\n" +
                "UID:" + Math.random().toString(36).substr(2, 9) + "\n" +
                "DTSTART:" + event.start + "\n" +
                "DTEND:" + event.end + "\n" +
                "SUMMARY:" + event.title + "\n" +
                "DESCRIPTION:" + event.description + "\n" +
                "LOCATION:" + event.location + "\n" +
                "END:VEVENT\n" +
                "END:VCALENDAR";
            var blob = new Blob([icsString], {
                type: "text/calendar"
            });
            var url = URL.createObjectURL(blob);
            window.open(url, "_blank");
        }
        $("#bookingor-customer-add-ical-calendar").on("click", add_iCal_calendar);

        function bookingor_wc_add_to_cart(e) {
            let post_data = {
                action: "bookingor_wc_cart_page",
                product_id: final_obj.wc_product_id,
                quantity: final_obj.selected_max_capacity,
                // design_final_booking: final_obj
                design_final_booking: final_obj // Convert final_obj to JSON string
            };

            $.post({
                url: TCN_BIND_FRONT.GET_URL,
                data: post_data,
                cache: false,
                success: function (result) {
                    var response = JSON.parse(result);
                    // Save design_final_booking in PHP session
                    window.location.replace(response.redirect_url);
                }
            });
        }
        $(document).on("click", ".bookingor-woocommcerce", bookingor_wc_add_to_cart);
    });

})(jQuery);