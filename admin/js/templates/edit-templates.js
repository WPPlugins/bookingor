(function ($) {
  'use strict';
  $(document).ready(function ($) {
    var $ = jQuery.noConflict();

    $("#main-book").removeClass("bookingor-d-none");

    function updates_design_templates(e) {
      e.preventDefault();
      var editingId = $("#editing-id").val();
      var post_data = Object.fromEntries(new FormData(e.target).entries());
      post_data.action = "updates_design_templates",
        post_data.editingId = editingId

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
        }
      });
    };


    $('#bookingor-editing-templates').on("submit", updates_design_templates);



    function getSettingsDesignTemplateData() {
      $.ajax({
        url: TCN_BIND.GET_URL,
        type: "POST",
        data: {
          action: "bp_settings_get_design_templates_data",
        },
        success: function (result) {
          var obj = JSON.parse(result);
          console.log(obj);
          $.each(obj, function (key, value) {
            $(".full-head-1").css("--bookingor-sidebar-text-color", obj.boookingor_css.sidebar_text);
            $(".sidebar-1").css("--bookingor-sidebar-background", obj.boookingor_css.sidebar_1);
            $(".bookingor, .full-service-2").css("--bookingor-border-active-color", obj.boookingor_css.bookingor_color_border);
            $(".bookingor").css("--bookingor-full-day-selected", obj.boookingor_css.full_day_selected);
            $(".bookingor").css("--bookingor-sidebar-text-color", obj.boookingor_css.sidebar_text);
            $(".bookingor").css("--bookingor-sidebar-text-active", obj.boookingor_css.sidebar_text_active);
            $(".bookingor").css("--bookingor-search-bars", obj.boookingor_css.search_bars);
            $(".bookingor").css("--bookingor-cont-btn-bg", obj.bookingor_cont_btn.bg);
            $(".bookingor").css("--bookingor-cont-btn-color", obj.bookingor_cont_btn.clr);
            $(".bookingor").css("--bookingor-back-btn-bg", obj.bookingor_btn_back.bg);
            $(".bookingor").css("--bookingor-back-btn-color", obj.bookingor_btn_back.clr);
            $(".bookingor").css("--bookingor-sidebar-list-color", obj.boookingor_css.sidebar_text_active);
            $(".bookingor-container").css("--bookingor-background-border", obj.boookingor_css.background_border_active);
            $(".bookingor-container").css("--bookingor-background-border-color", obj.boookingor_css.background_border_color);
            $(".bookingor-container").css("--bookingor-background-radius", obj.boookingor_css.background_border_radius);
            $(".bookingor-container, .ma-container").css("--bookingor-button-border-color", obj.boookingor_css.button_border_color);
            $(".bookingor-container, .ma-container").css("--bookingor-button-border-radius", obj.boookingor_css.button_border_radius);
            $(".bookingor-container, .ma-container").css("--bookingor-button-border", obj.boookingor_css.button_border_active);
            $(".bookingor-container").css("--bookingor-heading-font-family", obj.boookingor_css.heading_font_family);
            $(".bookingor-container").css("--bookingor-all-font-family", obj.boookingor_css.all_other_font_family);

                
            $(".completed-status").parent().parent().next().children().css("color", obj.boookingor_css.status_completed_text_color_design_3);

            var editingId = $("#editing-id").val();

            if (editingId === "1") {
              $(".bookingor-container").css("--bookingor-background-border-design-1", obj.boookingor_css.background_border_active_design_1);
              $(".bookingor-container").css("--bookingor-background-radius-design-1", obj.boookingor_css.background_border_radius_design_1);
              $(".bookingor-container").css("--bookingor-background-border-color-design-1", obj.boookingor_css.background_border_color_design_1);

              if (obj.active_staff !== "on") {
                $("#bookingor-date-time-1").addClass("bookingor-col-lg-8");
              }
            }
            if (editingId === "2") {
              if (obj.active_category !== "on") {
                $("#bookingor-service").addClass("bookingor-col-xl-12");
                $("#back-category").remove();

                $(".bookingor-container").css("--bookingor-background-border-design-2", obj.boookingor_css.background_border_active_design_2);
                $(".bookingor-container").css("--bookingor-background-radius-design-2", obj.boookingor_css.background_border_radius_design_2);
                $(".bookingor-container").css("--bookingor-background-border-color-design-2", obj.boookingor_css.background_border_color_design_2);
  
              }
              if (obj.active_staff !== "on") {
                $("#bookingor-ser").addClass("bookingor-col-lg-12");
              }
              if (obj.active_category === "on") {
                $("#bookingor-service-book").addClass("bookingor-d-none");
                $("#back-category").removeClass("bookingor-d-none");
              }
              if (obj.active_staff !== "on") {
                $(".bookingor-staff-editing").hide();
              }
            }
            if (editingId === "3") {
              //design 3
              $(".bookingor-container").css("--bookingor-background-border-design-3", obj.boookingor_css.background_border_active_design_3);
              $(".bookingor-container").css("--bookingor-background-border-color-design-3", obj.boookingor_css.background_border_color_design_3);
              $(".bookingor-container").css("--bookingor-background-radius-design-3", obj.boookingor_css.background_border_radius_design_3);
              $(".bookingor-container").css("--bookingor-status-current-active-color", obj.boookingor_css.status_active_text_color_design_3);
              $(".bookingor-container").css("--bookingor-status-completed-text-color", obj.boookingor_css.status_completed_text_color_design_3);
              $(".bookingor-container").css("--bookingor-progress-bg-color", obj.boookingor_css.status_progress_bar_color_design_3);
            }
            if (editingId === "4") {
              $(".bookingor-container").css("--bookingor-background-border-design-4", obj.boookingor_css.background_border_active_design_4);
              $(".bookingor-container").css("--bookingor-background-border-color-design-4", obj.boookingor_css.background_border_color_design_4);
              $(".bookingor-container").css("--bookingor-background-radius-design-4", obj.boookingor_css.background_border_radius_design_4);
            }
            if (editingId === "5") {
              $(".bookingor-container").css("--bookingor-background-border-design-5", obj.boookingor_css.background_border_active_design_5);
              $(".bookingor-container").css("--bookingor-background-border-color-design-5", obj.boookingor_css.background_border_color_design_5);
              $(".bookingor-container").css("--bookingor-background-radius-design-5", obj.boookingor_css.background_border_radius_design_5);
            }
            if (editingId === "6") {
              $(".bookingor-container").css("--bookingor-background-border-design-6", obj.boookingor_css.background_border_active_design_6);
              $(".bookingor-container").css("--bookingor-background-border-color-design-6", obj.boookingor_css.background_border_color_design_6);
              $(".bookingor-container").css("--bookingor-background-radius-design-6", obj.boookingor_css.background_border_radius_design_6);
            }
        
          });
        },
        complete: function () {

          function toggleVisibility(toggleSelector, elementSelector) {
            if ($(toggleSelector).val() === "on") {
              $(elementSelector).show();
            } else {
              $(elementSelector).hide();
            }
          }

          toggleVisibility("#staff-active-toggle", ".bookingor-staff-editing-1");
          toggleVisibility("#location-active-toggle", ".bookingor-location-editing-1");
          toggleVisibility("#payment-active-toggle", "#front-customer-pay");

          function locationstaff() {
            if($("#location-active-toggle").val() === "on" || $("#staff-active-toggle").val() === "off") {
              $(".bookingor-service-edit-1").removeClass("bookingor-col-xl-9");
              $(".bookingor-service-edit-1").addClass("bookingor-col-xl-7");
               $(".bookingor-location-editing-1 ").addClass("bookingor-col-xl-4");


            }
            else if ($("#location-active-toggle").val() === "on" && $("#staff-active-toggle").val() === "on") {
              $(".bookingor-service-edit-1").removeClass("bookingor-col-xl-12");
              $(".bookingor-service-edit-1").removeClass("bookingor-col-xl-8");
              $(".bookingor-service-edit-1").removeClass("bookingor-col-xl-9");
              $(".bookingor-service-edit-1").addClass("bookingor-col-xl-7");
              $(".bookingor-location-editing-1 ").removeClass("bookingor-col-xl-4");
              $(".bookingor-staff-editing-1").removeClass("bookingor-col-xl-4");
              $(".bookingor-staff-editing-1").removeClass("bookingor-col-xl-3");
            } 
          else  if($("#location-active-toggle").val() === "off" ) {
              $(".bookingor-service-edit-1").addClass("bookingor-col-xl-8");
              $(".bookingor-staff-editing-1").addClass("bookingor-col-xl-4");
               $(".bookingor-service-edit-1").removeClass("bookingor-col-xl-12");


            }
          
            else {
              // $(".bookingor-service-edit-1").addClass("bookingor-col-xl-12");
            }
          }
          locationstaff();
          function location_staff() {
            if ($("#location-active-toggle").is(':checked') || $("#staff-active-toggle").is(':checked')) {
              $(".bookingor-service-edit-1").removeClass("bookingor-col-xl-12");
            } else {
              $(".bookingor-service-edit-1").addClass("bookingor-col-xl-12");
            }
          }
          $("#staff-active-toggle").on("change", location_staff);
          $("#location-active-toggle").on("change", location_staff);
        }
      });
    }

    getSettingsDesignTemplateData();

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
    var calendar = $("#calendar-full , .calendar-full-all").calendar(options);
    var today = calendar.getSelectedDate();

    function selectDate(date) {
      $("#calendar-full, .calendar-full-all").updateCalendarOptions({
        date: date,
      });

      const ds = new Date(date);
      $("#get-date-full").val(formatDate(ds));
      final_obj.get_full_date = formatDate(ds);
      $("#get-days-full").attr("data-get-day", ds.getDay());

    }
    $("#heading-font-family").change(function () {
      var selectedFont = $(this).val();
      var fontFamily = "Bookingor " + selectedFont + ', sans-serif';
      if (selectedFont === 'Bitter' || selectedFont === 'Carme') {
        fontFamily = "Bookingor " + selectedFont + ", serif";
      }
      $(':root').css('--bookingor-heading-font-family', fontFamily);
      $(".full-head-1").css('font-family', fontFamily);
      $(".service-heading-1").css('font-family', fontFamily);
      $("#bookingor-front-confirm-text").css('font-family', fontFamily);
    });

    $("#all-other-font-family").change(function () {
      var selectedFont = $(this).val();
      console.log(selectedFont);
      $(':root').css('--bookingor-all-font-family', selectedFont + ', sans-serif');
      $(".bookingor-container").css('font-family', selectedFont + ', sans-serif');
    });

    var editingId = $("#editing-id").val();

    function updateCssVariable(inputElement, cssProperty, cssVariable) {
      $(inputElement).on('input', function () {
        var color = $(this).val();
        $(cssVariable).css(cssProperty, color);
      });
    }

    updateCssVariable('input[name="setting_color_sidebar"]', '--bookingor-sidebar-background', '.sidebar-1');
    updateCssVariable('input[name="setting_color_sidebar_text"]', '--bookingor-sidebar-text-color', '.live-category');
    updateCssVariable('input[name="setting_color_sidebar_text"]', '--bookingor-sidebar-text-color', '.bookingor-status-head');
    updateCssVariable('input[name="setting_color_sidebar_text"]', '--bookingor-sidebar-text-color', '.sidebar_container');
    updateCssVariable('input[name="setting_color_sidebar_text_active"]', '--bookingor-sidebar-list-color', '.category-inside-text');
    updateCssVariable('input[name="setting_color_sidebar_text_active"]', '--bookingor-sidebar-list-color', '.location-list');
    updateCssVariable('input[name="setting_color_sidebar_text_active"]', '--bookingor-sidebar-text-active', '.list-f-srvs');
    updateCssVariable('input[name="setting_color_continue_button_background"]', '--bookingor-cont-btn-bg', '.bookingor-cont-btn');
    updateCssVariable('input[name="setting_color_continue_button_text"]', '--bookingor-cont-btn-color', '.bookingor-cont-btn');
    updateCssVariable('input[name="settings_background_border_color"]', '--bookingor-background-border-color', '.bookingor-container');
    updateCssVariable('input[name="settings_background_border_color_design_1"]', '--bookingor-background-border-color-design-1', '.bookingor-container');
    updateCssVariable('input[name="settings_background_border_color_design_2"]', '--bookingor-background-border-color-design-2', '.bookingor-container');

    if(editingId === "6"){
      updateCssVariable('input[name="settings_background_border_color_design_6"]', '--bookingor-background-border-color-design-6', '.bookingor-container');
    }
    
    updateCssVariable('input[name="settings_buttons_border_color"]', '--bookingor-button-border-color', '.bookingor-container');
    updateCssVariable('input[name="settings_status_active_text_color"]', '--bookingor-status-current-active-color', '.boookingor-status-active-text');
    updateCssVariable('input[name="settings_status_progress_bar_background_color"]', '--bookingor-progress-bg-color', '.bookingor-status-active-line, .bookingor-active-h-line, .bookingor-status-active-curernt-cricle');



    $('input[name="setting_color_border"]').on('input', function () {
      var color = $(this).val();
      $(".today > span").css('border-color', color);

      $('.select_list').hover(function () {
        $(this).css('--bookingor-border-active-color', color);
      }, function () {
        $(this).css('--bookingor-border-active-color', '');
      });
    });

    $('input[name="settings_service_images_icons"]').on('change', function () {
      if ($(this).val() === 'bookingor-service-icons-show') {
        $('.f-service-image').removeClass('bookingor-service-images-show');
        $('.f-service-image').addClass('bookingor-service-icons-show');
      } else if ($(this).val() === 'bookingor-service-images-show') {
        $('.f-service-image').removeClass('bookingor-service-icons-show');
        $('.f-service-image').addClass('bookingor-service-images-show');
      }
    });

    function toggleElement(e) {
      if (this.checked) {

        $(this).parent().next().text("Enable");
        $(this).val("on");
        $(".f-height").css('width', 'auto');
      } else {
        $(this).val("off");
        $(this).parent().next().text("Disable");
        $(".f-height").css('width', '100%');


      }
    }

    function CategoryToggle() {
      if (this.checked) {
        $(".bookingor-category-editing").show();
        $(".hide-category-service").css('width', 'revert-layer');
        $(".f-height").css('width', 'auto');
        $("#the-category-select-3").show();
      } else {
        $(".bookingor-category-editing").hide();
        $(".hide-category-service").css('width', '100%');
        $(".f-height").css('width', '100%');
        $("#the-category-select-3").hide();
      }
    }

    function LocationToggle() {
      if (this.checked) {
        $(this).parent().parent().parent().parent().next().show();
        $(".bookingor-location-editing").show();
        $(".editing-search-location").show();
        $(".service-location").show();
        $("#cs-selected-location").show();
        $(".bookingor-staff-editing-1").removeClass("bookingor-col-xl-3");
        $(".bookingor-service-edit-1").removeClass("bookingor-col-xl-9");
        $(".bookingor-location-editing-1").show();
      } else {
        $(this).parent().parent().parent().parent().next().hide();
        $(".bookingor-location-editing").hide();
        $(".bookingor-location-editing-1").hide();
        $(".editing-search-location").hide();
        $(".bookingor-service-edit-1").addClass("bookingor-col-xl-9");
        $(".bookingor-staff-editing-1").addClass("bookingor-col-xl-3");

        $(".service-location").hide();
        $("#cs-selected-location").hide();

      }
    }


    // $("#location-active-toggle").on("change", location_staff);

    // location_staff();
    function staffToggle() {
      if (this.checked) {
        $(this).parent().parent().parent().parent().next().show();
        $(".bookingor-staff-editing").show();
        $(".bookingor-staff-editing-1").show();
        $("#bookingor-ser").removeClass("bookingor-col-xl-12");
        $("#bookingor-ser").addClass("bookingor-col-xl-8");
        $(".bookingor-service-edit-1").removeClass("bookingor-col-xl-8");
        $(".bookingor-location-editing-1").removeClass("bookingor-col-xl-4");
        $("#cs-selected-employee").show();
        $(".bookingor-staff-editing-6").show();

      } else {
        $(this).parent().parent().parent().parent().next().hide();
        $(".bookingor-staff-editing").hide();
        $(".bookingor-staff-editing-1").hide();
        $(".bookingor-service-edit-1").addClass("bookingor-col-xl-8");
        $(".bookingor-location-editing-1").addClass("bookingor-col-xl-4");
        $("#bookingor-ser").addClass("bookingor-col-xl-12");
        $("#cs-selected-employee").hide();
        $(".bookingor-staff-panel-2").hide();
        $(".bookingor-staff-editing-6").hide();
      }
    }



    function capacityToggle() {
      if (this.checked) {
        $(this).parent().parent().parent().parent().next().show();
        $("#people-n-custom-duration").show();
        $(".bookingor-capacity-editing").show();
      } else {
        $(this).parent().parent().parent().parent().next().hide();
        $("#people-n-custom-duration").hide();
        $(".bookingor-capacity-editing").hide();
      }
    }

    function businessToggle() {
      if (this.checked) {

        $(this).parent().parent().parent().parent().next().show();

        $(".editing-business-details").show();
      } else {
        $(this).parent().parent().parent().parent().next().hide();

        $(".editing-business-details").hide();
      }
    }

    function paymentToggle() {
      if (this.checked) {
        $("#front-customer-pay").show();

        $(this).parent().parent().parent().parent().next().show();
      } else {
        $("#front-customer-pay").hide();

        $(this).parent().parent().parent().parent().next().hide();
      }
    }

    $("#payment-active-toggle").on("change", paymentToggle);
    paymentToggle.call($("#payment-active-toggle"));
    $("#capacity-required-active-toggle").on("change", capacityToggle);
    capacityToggle.call($("#capacity-required-active-toggle"));
    $("#category-active-toggle").on("change", CategoryToggle);
    // CategoryToggle.call($("#category-active-toggle"));
    $("#location-active-toggle").on("change", LocationToggle);
    LocationToggle.call($("#location-active-toggle"));
    $("#staff-active-toggle").on("change", staffToggle);
    staffToggle.call($("#staff-active-toggle"));
    $("#settings-business-details-toggle").on("change", businessToggle);
    businessToggle.call($("#settings-business-details-toggle"));


    function handleInput(elementId, targetId) {
      $(this).on("input", function (event) {
        $("#" + targetId).text(event.target.value);
        $("#" + targetId).text($(this).val());
      });
    }

    function handleInputClass(elementId, targetId) {
      $(this).on("input", function (event) {
        $("." + targetId).text(event.target.value);
        $("." + targetId).text($(this).val());
      });
    }

    handleInputClass.call("#setting-category-name", "live-category", "live-category");
    handleInputClass.call("#setting-service-name", "live-service", "live-service");
    handleInputClass.call("#setting-repeat-book-name", "editing-repeat-heading", "editing-repeat-heading");
    handleInputClass.call("#setting-staff-name", "live-staff-name", "live-staff-name");
    handleInputClass.call("#setting-date-time-name", "pick-time-editing-c", "pick-time-editing-c");
    handleInputClass.call("#setting-extra-name", "extra-editing-both", "extra-editing-both");
    handleInputClass.call("#setting-location-name", "live-location-name", "live-location-name");


    handleInput.call("#setting-customer-payment-name", "setting-edit-payment-name", "setting-edit-payment-name");
    handleInput.call("#setting-repeat-upcoming-booking-text", "next-upcoming-editing", "next-upcoming-editing");
    handleInput.call("#setting-repeat-every-text", "repeat-every-editing", "repeat-every-editing");
    handleInput.call("#setting-repeat-booking-end-text", "repeat-editing-end-on", "repeat-editing-end-on");
    handleInput.call("#setting-repeat-pick-date-text", "repeat-editing-end-date", "repeat-editing-end-date");
    handleInput.call("#setting-staff-name", "bookingor-staff-editing", "bookingor-staff-editing");
    handleInput.call("#setting-extra-name", "extra-editing", "extra-editing");
    handleInput.call("#setting-location-name", "location-editing", "location-editing");
    handleInput.call("#setting-date-time-name", "pick-time-editing", "pick-time-editing");
    handleInput.call("#live-continue-btn", "ctBtn", "ctBtn");
    handleInput.call("#setting-customer-payment-name", "setting-edit-payment-name", "setting-edit-payment-name");
    handleInput.call("#setting-customer-book-name", "customer-editing-heading", "customer-editing-heading");
    handleInput.call("#setting-customer-first-name-label", "customer-label-edit-first-name", "customer-label-edit-first-name");
    handleInput.call("#setting-customer-last-name-label", "customer-label-edit-last-name", "customer-label-edit-last-name");
    handleInput.call("#setting-customer-email-label", "customer-label-edit-email", "customer-label-edit-email");
    handleInput.call("#setting-customer-phone-label", "customer-label-edit-phone", "customer-label-edit-phone");
    handleInput.call("#setting-pay-on-visit-text", "on-visit-name", "on-visit-name");
    handleInput.call("#setting-booking-thank-you-text", "bookingor-thank-you-text", "bookingor-thank-you-text");
    handleInput.call("#setting-booking-confirm-text", "bookingor-front-confirm-text", "bookingor-front-confirm-text");
    handleInput.call("#setting-capacity-with-you-text", "bring-with-text", "bring-with-text");
    handleInput.call("#settings_capacity_people_text", "capacity-people-text", "capacity-people-text");


function updateBackgroundRadius(cssVarName) {
  $('#setting-background-radius').change(function () {
    var radius = $(this).val();
    $('.bookingor-container').css(cssVarName, radius + 'px');
  });
}

updateBackgroundRadius('--bookingor-background-radius');
updateBackgroundRadius('--bookingor-background-radius-design-6');
updateBackgroundRadius('--bookingor-background-radius-design-5');
updateBackgroundRadius('--bookingor-background-radius-design-2');
updateBackgroundRadius('--bookingor-background-radius-design-3');
updateBackgroundRadius('--bookingor-background-radius-design-4');
updateBackgroundRadius('--bookingor-background-radius-design-1');



function updateBackgroundBorder(cssVarName) {
  $('#setting-background-border-active').change(function () {
    var border = $(this).val();
    $('.bookingor-container').css(cssVarName, border + 'px');
  });
}

// Call the function multiple times with different variable names
updateBackgroundBorder('--bookingor-background-border');
updateBackgroundBorder('--bookingor-background-border-design-6');
updateBackgroundBorder('--bookingor-background-border-design-2');
updateBackgroundBorder('--bookingor-background-border-design-3');
updateBackgroundBorder('--bookingor-background-border-design-4')
updateBackgroundBorder('--bookingor-background-border-design-1');
;


    $('#setting-buttons-border-active').change(function () {
      var border = $(this).val();
      $('.bookingor-container').css('--bookingor-button-border', border + 'px');
    });

    $('#setting-buttons-radius').change(function () {
      var radius = $(this).val();
      $('.bookingor-container').css('--bookingor-button-border-radius', radius + 'px');
    });

    function toggleIsOn(e) {
      if ($(this).val() === "on") {
        $(this).parent().parent().parent().parent().next().show();

        $(this).attr("checked", true);
        $(this).parent().next().text("Enable");
        $(this).val("on");
      } else if ($(this).val() === "off") {
        $(this).parent().parent().parent().parent().next().hide();

        $(this).attr("checked", false);
        $(this).parent().next().text("Disable");
        $(this).val("off");
      }
    }





    toggleIsOn.call($("#customer-create-account"));
    toggleIsOn.call($("#staff-allow-account"));
    toggleIsOn.call($("#capacity-required-active-toggle"));
    toggleIsOn.call($("#settings-business-details-toggle"));
    toggleIsOn.call($("#category-active-toggle"));
    toggleIsOn.call($("#service-active-toggle"));
    toggleIsOn.call($("#staff-active-toggle"));
    toggleIsOn.call($("#payment-active-toggle"));
    toggleIsOn.call($("#location-active-toggle"));
    $("#customer-create-account").on("change", toggleElement);
    $("#staff-allow-account").on("change", toggleElement);
    $("#customer-delete-account").on("change", toggleElement);
    $("#customer-set-username").on("change", toggleElement);
    $("#customer-google-signin").on("change", toggleElement);
    $("#category-active-toggle").on("change", toggleElement);
    $("#capacity-required-active-toggle").on("change", toggleElement);
    $("#settings-business-details-toggle").on("change", toggleElement);
    $("#service-active-toggle").on("change", toggleElement);
    $("#staff-active-toggle").on("change", toggleElement);
    $("#location-active-toggle").on("change", toggleElement);
    $("#payment-active-toggle").on("change", toggleElement);

    function checkedToggle(e) {
      var targetClasses = {
        'setting-service-required': 'service-required-class',
        'setting-service-duration-show': 'service-duration',
        'setting-service-price-show': 'service-price',
        'setting-service-capacity-show': 'service-capacity',
        'setting-service-description-show': 'bookingor-f-content',
        'setting-customer-first-name-required': 'customer-edit-first-name',
        'setting-customer-last-name-required': 'customer-edit-last-name',
        'setting-customer-email-required': 'customer-edit-email',
        'setting-customer-phone-required': 'customer-edit-phone',
        'setting-business-name-required': "bookingor-f-business-name",
        "setting-business-description-required": "bookingor-f-business-descri",
        "setting-business-logo-required": "bookingor-f-business-logo",
        "setting-business-email-required": "bookingor-f-business-email",
        "setting-business-phone-required": "bookingor-f-business-phone",
        "setting-business-description-required": "bookingor-f-business-descri",
        "setting-business-phone-required": "bookingor-f-business-phone",
        "setting-business-email-required": "bookingor-f-business-email",

      };
      var targetClass = targetClasses[$(this).attr('id')];
      if ($(this).is(':checked')) {
        $(this).val("on");
        $(this).attr("checked", true);
        $('.' + targetClass).show();
      } else {
        $(this).val("off");
        $(this).attr("checked", false);
        $('.' + targetClass).hide();
      }
    }

    function checkedToggleIDs(e) {
      var targetClasses = {
        'setting-cart-details-required': 'get-customer-cpy',
        'setting-cart-details-payment-required': 'customer-pay-details',
        'setting-service-price-show': 'cs-selected-service',


      };
      var targetClass = targetClasses[$(this).attr('id')];
      if ($(this).is(':checked')) {
        $(this).val("on");
        $(this).attr("checked", true);
        $('#' + targetClass).show();
      } else {
        $(this).val("off");
        $(this).attr("checked", false);
        $('#' + targetClass).hide();
      }
    }

    function hideCartCustomer() {
      if ($(this).is(':checked')) {
        $(".customer-book-details").removeAttr("style");
      } else {
        $(".customer-book-details").css("grid-template-columns", "1fr")
      }
    }

    $("#setting-cart-details-required").on("change", hideCartCustomer);

    function hideCartPyamentCustomer() {
      if ($(this).is(':checked')) {
        $(".customer-payment-details").removeAttr("style");
      } else {
        $(".customer-payment-details").css("grid-template-columns", "1fr")
      }
    }

    $("#setting-cart-details-payment-required").on("change", hideCartPyamentCustomer);


    function isChecked() {
      if ($(this).val() === "on") {
        $(this).attr("checked", true);
      }
    }

    isChecked.call($("#setting-cart-details-required"));
    isChecked.call($("#setting-cart-details-payment-required"));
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
    isChecked.call($("#setting-customer-first-name-required"));
    isChecked.call($("#setting-customer-last-name-required"));
    isChecked.call($("#setting-customer-email-required"));
    isChecked.call($("#setting-customer-phone-required"));
    isChecked.call($("#setting-customer-payment-required"));
    isChecked.call($("#setting-customer-required"));
    isChecked.call($("#setting-timinig-required"));
    isChecked.call($("#settings-extra-required"));
    isChecked.call($("#setting-location-address"));
    isChecked.call($("#setting-location-city"));
    isChecked.call($("#setting-location-phone"));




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
    $("#setting-woocommerce-payment-active").on("change", checkedToggle);
    $("#setting-customer-payment-required").on("change", checkedToggle);
    $("#setting-customer-required").on("change", checkedToggle);
    $("#setting-timinig-required").on("change", checkedToggle);
    $("#settings-extra-required").on("change", checkedToggle);



    $("#setting-cart-details-required").on("change", checkedToggleIDs);
    $("#setting-location-phone").on("change", checkedToggleIDs);
    $("#setting-location-city").on("change", checkedToggleIDs);
    $("#setting-location-address").on("change", checkedToggleIDs);
    $("#setting-cart-details-payment-required").on("change", checkedToggleIDs);
    $("#setting-cart-details-payment-required").on("change", checkedToggle);
    $("#setting-customer-first-name-required").on("change", checkedToggle);
    $("#setting-customer-last-name-required").on("change", checkedToggle);
    $("#setting-customer-phone-required").on("change", checkedToggle);
    $("#setting-customer-email-required").on("change", checkedToggle);






    function toggleServiceSetting(showId, contentClass) {
      if ($("#" + showId).is(':checked')) {
        $("." + contentClass).show();
      } else {
        $("." + contentClass).hide();
      }
    }

    toggleServiceSetting("setting-service-description-show", "bookingor-f-content");
    toggleServiceSetting("setting-service-price-show", "service-price");
    toggleServiceSetting("setting-service-duration-show", "service-duration");
    toggleServiceSetting("setting-service-capacity-show", "service-capacity");
    toggleServiceSetting("setting-business-name-required", "bookingor-f-business-name");
    toggleServiceSetting("setting-business-description-required", "bookingor-f-business-descri");
    toggleServiceSetting("setting-business-phone-required", "bookingor-f-business-phone");
    toggleServiceSetting("setting-business-email-required", "bookingor-f-business-email");
    toggleServiceSetting("setting-business-logo-required", "bookingor-f-business-logo");
    toggleServiceSetting("settings-business-details-toggle", "editing-business-details");
    toggleServiceSetting("staff-active-toggle", "bookingor-staff-editing-6");
    toggleServiceSetting("payment-active-toggle", "bookingor-payment-editing-6");
    toggleServiceSetting("location-active-toggle", "service-location");
    toggleServiceSetting("category-active-toggle", "bookingor-category-editing");

  });


  function toggleCartSetting(showId, contentClass) {
    if ($("#" + showId).is(':checked') || $("#" + showId).val() === "on") {
      $("#" + contentClass).show();
    } else {
      $(".customer-book-details").removeAttr("style");
      $("#" + contentClass).hide();
    }
  }
  
  // $(".customer-book-details").css("grid-template-columns", "1fr");
  toggleCartSetting("setting-cart-details-required", "get-customer-cpy");
  toggleCartSetting("setting-cart-details-payment-required", "customer-pay-details");
  toggleCartSetting("payment-active-toggle", "front-customer-pay");




  function toggleIDWarningOnChange(elementSelector, warningClass) {
    $(elementSelector).on("change", function () {
      if ($(this).is(':checked')) {
        $("#" + warningClass).removeClass("bookingor-d-none");
      } else {
        $("#" + warningClass).addClass("bookingor-d-none");
      }
    });
  }

  toggleIDWarningOnChange("#setting-staff-required", "employeeWarning");
  toggleIDWarningOnChange("#setting-timeing-required", "picktimeWarning");
  toggleIDWarningOnChange("#setting-payment-required", "picktimeWarning");

  function toggleClassOnChange(elementSelector, warningClass) {
    $(elementSelector).on("change", function () {
      if ($(this).is(':checked')) {
        $("." + warningClass).removeClass("bookingor-d-none");
      } else {
        $("." + warningClass).addClass("bookingor-d-none");
      }
    });
  }

  // Usage
  toggleClassOnChange("#setting-category-required", "category-Warning");
  toggleClassOnChange("#setting-service-required", "bookingor-serv-waring");





  $(".bookingor-recurring-weeks > div").click(function () {
    $(this).toggleClass("bookingor-repeat-day-active");
  });





  $('#end-repeat-date').datepicker({
    format: 'yyyy-mm-dd'
  });



  $('#end-repeat-date').on('click', function () {

    $('#repeat-occur').val("");
    $(this).closest('.c-set').find('input[type="radio"]').prop('checked', true);
  });

  $('#repeat-occur').on('click', function () {
    // $(this).empty();
    $('#end-repeat-date').val("");
    $('#flexRadioDefault2').prop('checked', true);
  });

  var repeatDate = $("#repeatDateSet");
  repeatDate.attr("checked", "checked");

  $('.r-radio-label').click(function () {
    var repeatDate = $("#repeatDateSet");
    repeatDate.attr("checked", "checked");

    var repeatTotal = $("#repeatTotalSet");
    var date = $(".ac-date").hide();
    var total = $(".w-ocrs").hide();

    if (repeatDate.is(':checked')) {
      repeatDate.parents().addClass("repeat-active");
      repeatTotal.parents().removeClass("repeat-active");
      date.show();
    }
    if (repeatTotal.is(':checked')) {
      repeatTotal.parents().addClass("repeat-active");
      repeatDate.parents().removeClass("repeat-active");
      total.show();
    } else {

    }

  });



})(jQuery);