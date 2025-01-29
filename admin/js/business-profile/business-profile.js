(function ($) {
  'use strict';

  $(".bookingor-required-license").find("textarea").attr("disabled", true);
  $(".bookingor-required-license").find("input").attr("disabled", true);
  $(".bookingor-required-license").find("select").attr("disabled", true);
  $(".bookingor-required-license").find("div").attr("disabled", true);
  $(".bookingor-required-license").find("div").css("pointer-events", "none");
  $(".bookingor-required-license").append('<div class="bookingor-d-flex justify-content-between"> <div>Upgrade to see options</div> <button><a href="https://bookingor.com/pricing" target="_blank">Upgrade Now</a></button></div>');



  $(document).ready(function ($) {
    var $ = jQuery.noConflict();
    $(".sun").addClass("off_sunday");
    $(".off_sunday").attr("checked", false);
    $("#business-country").select2({});

    function removeDay(e) {
      e.preventDefault();
      if ($(this).val() === "1") {
        $(this).attr("checked", true);
        $(this).val(0);
        $(this).parent().parent().next().children().text("Available");
        $(this).parent().parent().parent().prev().children().removeClass("add-dayss");
        $(this).parent().parent().parent().prev().children().children().children().children().children().attr("disabled", false);
      } else {
        $(this).attr("checked", false);
        $(this).val(1);
        $(this).parent().parent().next().children().text("OFF");
        $(this).parent().parent().parent().prev().children().toggleClass("add-dayss");
        $(this).parent().parent().parent().prev().children().children().children().children().children().attr("disabled", true);
      }
    }
    $(".on-days").each(function () {
      if ($(this).val() === "1") {
        $(this).attr("checked", false);
        $(this).parent().parent().next().children().text("OFF");
        $(this).parent().parent().parent().prev().children().toggleClass("add-dayss");
        $(this).parent().parent().parent().prev().children().children().children().children().children().attr("disabled", true);
      } else {
        $(this).val(0);
        $(this).attr("checked", true);
        $(this).parent().parent().next().children().text("Available");
        $(this).parent().parent().parent().prev().children().removeClass("add-dayss");
        $(this).parent().parent().parent().prev().children().children().children().children().children().attr("disabled", false);
      }
    });


    /**
     * Initializes various functionalities like adding special breaks, time validation, updating business profiles, and more.
     */
    function businessProfileUpdate(e) {
      e.preventDefault();
      var business_work_hours = [];
      $(".staff-week-day").each(function () {
        var weekDays = $(this).attr("data-day");
        var weekDay = String($(this).data("day"));
        business_work_hours[weekDays] = null;
        var offDay = $(this).next().children().children().children().is(":checked") ? 0 : 1;
        var startDay = offDay ? " " : $(this).find(".day-start").attr("value");
        var endDay = offDay ? " " : $(this).find(".day-end").attr("value");
        var break_time = [];
        if (!offDay) {
          $(this)
            .find(".add-break")
            .each(function () {
              var breakStart = $(this).find(".break-start").val();
              var breakEnd = $(this).find(".break-end").val();
              if (breakStart !== "" && breakEnd !== "") {
                break_time.push([breakStart, breakEnd]);
              }
            });
          business_work_hours.push({
            [weekDay]: [startDay, endDay],
            breaks: break_time,
          });
        } else {
          business_work_hours.push({
            [weekDay]: offDay,
          });
        }
        $(this)
          .find(".bookingor-flex")
          .each(function () {
            var hours = $(this).find("input");
          });
      });
      var post_data = Object.fromEntries(new FormData(e.target).entries());
      post_data.business_hours = JSON.stringify(business_work_hours);
      post_data.action = "profile_update_Options";
      $.post({
        url: TCN_BIND.GET_URL,
        data: post_data,
        dataType: "json",
        success: function (res) {
          $.toast({
            text: res.message,
            icon: 'success',
            position: 'top-right',
          });
        },
      });
    }
    /**
     * Handles off_sunday checkbox change event
     * If off_sunday checkbox is not checked, it is unchecked and the "off_sunday" class is removed from the previous siblings.
     * If off_sunday checkbox is checked, it is checked and the "off_sunday" class is added to the previous siblings.
     */
    function off_sunday() {
      if (!this.checked) {
        $(this).attr("checked", false);
      } else {
        $(this).parent().parent().parent().prev().children().removeClass("off_sunday");
        $(this).attr("checked", true);
      }
    }
    $("#bookingor-business-profile-form").on("submit", businessProfileUpdate);
    $(".removeDay").on("change", removeDay);
    $(".off_sunday").on("click", off_sunday);
  });

})(jQuery);