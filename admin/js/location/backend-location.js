(function ($) {
  'use strict';

  $(document).ready(function ($) {
    var $ = jQuery.noConflict();

    $(".bookingor-required-license").find("textarea").attr("disabled", true);
    $(".bookingor-required-license").find("input").attr("disabled", true);
    $(".bookingor-required-license").find("select").attr("disabled", true);
    $(".bookingor-required-license").find("div").attr("disabled", true);
    $(".bookingor-required-license").find("div").css("pointer-events", "none");

    $(".bookingor-required-license").append('<div class="bookingor-d-flex justify-content-between"> <div>Upgrade to see options</div> <a class="bookingor-btn bookingor-btn-primary btn-sm" href="https://bookingor.com/pricing" target="_blank">Upgrade Now</a></div>');
    $("#staff-get-service, #staff-get-location-update").select2();


    if ($("#bookingor-limited-free").val() === '1') {
        var $element = $(".bookingor-c-white");
        $element.removeAttr("data-bs-target");
        $element.removeAttr("data-bs-toggle");
        $element.on("click", function () {
          $('body').addClass("bookingor");
          if ($('#myModal').length === 0) {
            // Append modal to body
            $($element).append(`
      <div class="modal fade" id="myModal" tabindex="-1" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="myModalLabel">Modal title</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body bookingor">
            <div class="mb-4">
            <h3 class="font-weight-bold text-primary">Upgrade to Get Unlimited!</h3>
            </div>  
            <div>
            <a class="bookingor-btn bookingor-btn-primary" target="_blank" href="https://bookingor.com/pricing">Get Unlimited Booking</a>
            </div>
            </div>
          </div>
        </div>
      </div>
        `);
          }
          // Toggle modal visibility
          $('#myModal').modal('show');
        });
      }



    /**
     * Handles the click event on a day in the location management screen
     * @param {Event} e - The click event
     * @private
     */
    function removeDay(e) {
      e.preventDefault();
      if ($(this).val() === "1") {
        $(this).attr("checked", true);
        $(this).val(0);
        $(this).parent().parent().next().children().text('Available');
        $(this).parent().parent().parent().prev().children().removeClass("add-dayss");
        $(this).parent().parent().parent().prev().children().children().children().children().children().attr("disabled", false);
      } else {
        $(this).attr("checked", false);
        $(this).val(1);
        $(this).parent().parent().next().children().text('OFF');
        $(this).parent().parent().parent().prev().children().toggleClass("add-dayss");
        $(this).parent().parent().parent().prev().children().children().children().children().children().attr("disabled", true);
      }
    }
    $(".on-days").each(function () {
      if ($(this).val() === "1") {
        $(this).attr("checked", false);
        $(this).parent().parent().next().children().text('OFF');
        $(this).parent().parent().parent().prev().children().toggleClass("add-dayss");
        $(this).parent().parent().parent().prev().children().children().children().children().children().attr("disabled", true);
      } else {
        $(this).val(0);
        $(this).attr("checked", true);
        $(this).parent().parent().next().children().text('Available');
        $(this).parent().parent().parent().prev().children().removeClass("add-dayss");
        $(this).parent().parent().parent().prev().children().children().children().children().children().attr("disabled", false);
      }
    });
    $('.removeDay').on("change", removeDay);

    function breakTime(e) {
      $('.time').timepicker({
        'timeFormat': 'h:i A',
        'step': 15,
        'showDuration': true,
        'scrollDefault': 'now'
      });

      /**
       * Validate the time input field
       * @param {Object} e - Event.
       * @return {void}
       */
      function timeValidate(e) {
        e.preventDefault();
        var validTime = $(this).val().match(/^((1[0-2]|0?[0-9]):[0-5]?[0-9]\s([ap][m])|((2[0-3]|[0-1]?[0-9]):[0-5][0-9]))$/);
        if (!validTime) {
          var a = $(this).attr("data-time");
          $(this).val(a);
        } else {
          $(this).css('background', 'transparent');
        }
      }
      $('.day-start, .break-start').on('changeTime', function (e) {
        e.preventDefault();
        var minTime = $(this).val();
        const convertTime12to24 = (time12h) => {
          const [time, modifier] = time12h.split(' ');
          let [hours, minutes] = time.split(':');
          if (hours === '12') {
            hours = '00';
          }
          if (modifier === 'PM') {
            hours = parseInt(hours, 10) + 12;
          }
          return `${hours}:${minutes}`;
        }
        var validTime = $(this).val().match(/^((1[0-2]|0?[0-9]):[0-5]?[0-9]\s([ap][m])|((2[0-3]|[0-1]?[0-9]):[0-5][0-9]))$/);
        if (!validTime) {
          $(this).attr("data-time", minTime);
        }
        $(this).attr("value", convertTime12to24($(this).val()));
      });
      $('.time').on("blur", timeValidate);
      $('.day-end, .break-end').on('changeTime', function () {
        const convertTime12to24 = (time12h) => {
          const [time, modifier] = time12h.split(' ');
          let [hours, minutes] = time.split(':');
          if (hours === '12') {
            hours = '00';
          }
          if (modifier === 'PM') {
            hours = parseInt(hours, 10) + 12;
          }
          return `${hours}:${minutes}`;
        }
        var validTime = $(this).val().match(/^((1[0-2]|0?[0-9]):[0-5]?[0-9]\s([ap][m])|((2[0-3]|[0-1]?[0-9]):[0-5][0-9]))$/);
        if (!validTime) {
          $(this).attr("data-time", $(this).val());
        }
        $(this).attr("value", convertTime12to24($(this).val()));
      });
      $('#week-start').timepicker({
        'step': 15
      });
      $('#week-end').timepicker({
        'step': 15,
        'showDuration': true
      });
      $('#break-start').timepicker({
        'step': 15
      });
      $('#break-end').timepicker({
        'step': 15
      });
    }
    $(".sun").addClass("off_sunday");
    $(".off_sunday").attr('checked', false);

    /**
     * Handles adding special breaks, time validation, updating business profiles, and more.
     * @param {Object} e - The event object.
     */
    function breakTime_add(e) {
      e.preventDefault();
      $('.week-start').timepicker({
        'step': 15
      });
      $('.week-end').timepicker({
        'step': 15
      });
      let breakTime_add = `<div class="added-break " id="added-break">
    <div class="bookingor-flex bookingor-gap-5 add-break align-items-center">
        <div class="bookingor-col-10 bookingor-col-xl-10 bookingor-col-lg-8 bookingor-col-sm-10 row g-0">
            <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12">
                <div class="bookingor-flex ">
                    <div class="wkly-time">
                        <input class="form-control time break-start" value="12:00" data-time="" type="text" >
                    </div>
                    <span class="time-space">—</span>
                    <div class="wkly-time">
                        <input class="form-control time break-end" value="13:00" data-time="" type="text" >
                    </div>
                </div>
            </div>
        </div>
        <div class="bookingor-g-0 ">
            <svg xmlns="http://www.w3.org/2000/svg" enable-background="new 0 0 64 64" viewBox="0 0 64 64" class="bookingor-svg bookingor-icn-delete remove-break break-delete-i">
                <g transform="translate(232 228)" fill="#000000" class="color000000 svgShape">
                    <path fill="#3b3b3b" d="M-207.5-205.1h3v24h-3zM-201.5-205.1h3v24h-3zM-195.5-205.1h3v24h-3zM-219.5-214.1h39v3h-39z" class="color134563 svgShape"></path>
                    <path fill="#3b3b3b" d="M-192.6-212.6h-2.8v-3c0-.9-.7-1.6-1.6-1.6h-6c-.9 0-1.6.7-1.6 1.6v3h-2.8v-3c0-2.4 2-4.4 4.4-4.4h6c2.4 0 4.4 2 4.4 4.4v3" class="color134563 svgShape"></path>
                    <path fill="#3b3b3b" d="M-191-172.1h-18c-2.4 0-4.5-2-4.7-4.4l-2.8-36 3-.2 2.8 36c.1.9.9 1.6 1.7 1.6h18c.9 0 1.7-.8 1.7-1.6l2.8-36 3 .2-2.8 36c-.2 2.5-2.3 4.4-4.7 4.4" class="color134563 svgShape"></path>
                </g>
            </svg>
        </div>
    </div>
</div>`;
      var brkTime = $('<div>').addClass('added-break').html(breakTime_add);
      $(this).parent().parent().next().children().closest(".insert-break").append(brkTime);
      breakTime();
      $('.remove-break').on("click", removeBreak)
    }

    function removeBreak(e) {
      $(this).parent().parent().remove();
    }
    $('.remove-break').on("click", removeBreak);
    $('.break-time').on("click", breakTime_add);
    breakTime();
    $(".shw-bkdrp").on("click", function () {
      if ($('body').hasClass("modal-open")) {
        $('body').addClass("bookingor");
      } else {
        $('body').removeClass("bookingor");
      }
    });
    $(".bookingor-loc-select2").select2({
      placeholder: "Select a Country",
    });

    /**
     * Handles submitting the location creation form.
     *
     * Goes through the form and aggregates the values of the location's work days,
     * including breaks and off days. Submits this data to the server via AJAX.
     *
     * @param {Object} e - The event object.
     */
    function location_insert(e) {
      e.preventDefault();
      var location_work_days = [];
      $('.location-week-day').each(function () {
        var week_days = $(this).attr('data-day');
        var week_day = String($(this).data('day'));
        location_work_days[week_days] = null;
        var off_day = $(this).next().children().children().children().is(':checked') ? 0 : 1;
        var start_day = off_day ? " " : $(this).find('.day-start').attr("value");
        var end_day = off_day ? " " : $(this).find('.day-end').attr("value");
        var break_time = [];
        if (!off_day) {
          $(this).find(".add-break").each(function () {
            var break_start = $(this).find('.break-start').val();
            var break_end = $(this).find('.break-end').val();
            if (break_start !== "" && break_end !== "") {
              break_time.push([break_start, break_end]);
            }
          });
          location_work_days.push({
            [week_day]: [start_day, end_day, ],
            breaks: break_time
          });
        } else {
          location_work_days.push({
            [week_day]: off_day
          });
        }
        $(this).find('.bookingor-flex').each(function () {
          var hours = $(this).find('input');
        });
      });
      let post_data = Object.fromEntries(new FormData(e.target).entries());
      post_data.action = 'bp_add_location';
      post_data.location_work_day = JSON.stringify(location_work_days);
      post_data.nonce = TCN_BIND.nonce;
      $.post({
        url: TCN_BIND.GET_URL,
        data: post_data,
        dataType: 'json',
        success: function (res) {
          if (res.status === 'success') {
            $.toast({
              text: res.message,
              icon: 'success',
              position: 'top-right',
            });
            $('#locationModal').modal('hide');
            $('#bp-add-location')[0].reset();
            location.replace("./admin.php?page=bookingor-location");

          } 
        },
      });
    }

    /**
     * Handles the ajax request for retrieving location data
     * 
     * @param {Event} e The event that triggered this function
     * @return {void}
     */
    function location_get_data(e) {
      e.preventDefault();
      var data_id = $(this).attr('data-id');
      $.post(TCN_BIND.GET_URL + "?action=bp_get_location", {
        locations_id: data_id
      }, function (result) {
        cache: false
        let jsonData = JSON.parse(result);
        $('#bp-update-location')[0].reset();
        $("#country-lists-update").append($("<option></option>").attr("value", jsonData[0].location_country).text(jsonData[0].location_country).attr("selected", true));
        $('#update-location-id').val(jsonData[0].location_id);
        $("#bookingor-location-icon-id-update").val(jsonData[0].location_icon);
        $('#bookingor-location-title').val(jsonData[0].location_title);
        $('#bp-lc-city-update').val(jsonData[0].location_city);
        $('#bookingor-lc-phone-update').val(jsonData[0].location_phone);
        $('#bp-lc-address-update').val(jsonData[0].location_address);
        $('#bp-lc-lati-update').val(jsonData[0].location_latitude);
        $('#bp-lc-longi-update').val(jsonData[0].location_longitude);
        if (jsonData[0].location_icon !== "") {
          var attachment = new wp.media.model.Attachment.get(jsonData[0].location_icon);
          attachment.fetch({
            success: function (att) {
              if (_.contains(['png', 'jpg', 'gif', 'jpeg'], att.get('subtype'))) {
                $('#bookingor-location-icon-update').attr("src", att.attributes.url);
              }
            }
          });
        }
        if ($("#category-icon-update-id").val()) {
          $('#category-icon-update-id').val(attachment.id);
        }
      });
    }

    /**
     * Handles the ajax request for deleting a location
     * 
     * @param {Event} e The event that triggered this function
     * @return {void}
     */
    function location_delete(e) {
      e.preventDefault();
      var data_id = $(this).attr('data-id');
      var delete_data = 'action=bp_delete_location&id=' + data_id;
      delete_data += '&nonce=' +TCN_BIND.nonce;
      $.post(TCN_BIND.GET_URL, delete_data, function (res) {
        location.reload();
      });
    }

    /**
     * Handles submitting the location update form.
     *
     * Goes through the form and aggregates the values of the location's work days,
     * including breaks and off days. Submits this data to the server via AJAX.
     *
     * @param {Event} e - The event object.
     */
    function location_update(e) {
      e.preventDefault();
      var location_work_days_update = [];
      $('.location-week-day-update').each(function () {
        var week_days = $(this).attr('data-day');
        var week_day = String($(this).data('day'));
        location_work_days_update[week_days] = null;
        var off_day = $(this).next().children().children().children().is(':checked') ? 0 : 1;
        var start_day = off_day ? " " : $(this).find('.day-start').attr("value");
        var end_day = off_day ? " " : $(this).find('.day-end').attr("value");
        var break_time = [];
        if (!off_day) {
          $(this).find(".add-break").each(function () {
            var break_start = $(this).find('.break-start').val();
            var break_end = $(this).find('.break-end').val();
            if (break_start !== "" && break_end !== "") {
              break_time.push([break_start, break_end]);
            }
          });
          location_work_days_update.push({
            [week_day]: [start_day, end_day, ],
            breaks: break_time
          });
        } else {
          location_work_days_update.push({
            [week_day]: off_day
          });
        }
        $(this).find('.bookingor-flex').each(function () {
          var hours = $(this).find('input');
        });
      });
      let post_data = Object.fromEntries(new FormData(e.target).entries());
      post_data.action = 'bp_update_location';
      post_data.location_timesheet_update = JSON.stringify(location_work_days_update);
      post_data.nonce = TCN_BIND.nonce;
      $.post({
        url: TCN_BIND.GET_URL,
        data: post_data,
        dataType: 'json',
        success: function (res) {
          if (res.status === 'success') {
            $.toast({
              text: res.message,
              icon: 'success',
              position: 'top-right',
          })
            $('#bp-add-location')[0].reset();
            location.replace("./admin.php?page=bookingor-location");

          } 
        },
      });
    }
    $('#bp-add-location').on("submit", location_insert);
    $('#bp-update-location').on("submit", location_update);
    $('.bp-delete-location').on("click", location_delete);
    $("#example").on('click', '.bp-location-update-b-id', location_get_data);
  });

})(jQuery);