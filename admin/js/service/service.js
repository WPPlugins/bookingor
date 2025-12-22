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
    if ($("#bookingor-limited-free").val() === '5') {
      var $element = $(".bookingor-c-white");
      $element.removeAttr("href");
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


    $(".select2-search__field").addClass("from-control");
    $('.capacity-add').hide();
    $('#services-deposit-fixed').hide();
    $('.start-end').hide();
    $(".added-break").hide();
    $(".sun").addClass("off_sunday");
    $(".off_sunday").attr('checked', false);
    var count = 0;
    var isSelectedAFile = false
    $("#repeat-services").val() === 1 ? $('.add-repeat').show() : $('.add-repeat').hide();

    function repeat_on_edit() {
      if ($("#repeat-services").val() === '0') {
        $("#repeat-services").removeAttr("checked", "checked");
        $('.add-repeat').hide();
      } else if ($("#repeat-services").val() === '1') {
        $("#repeat-services").parent().next().text("Yes");
        $("#repeat-services").attr("checked", true);
        $("#repeat-services").parent().parent().parent().parent().find('.add-repeat').show();
      }
    }
    repeat_on_edit();

    function status() {
      if ($(this).attr('name') === 'status') {
        $("input[name='status']").val('0');
      } else {
        $("input[name='status']").val('1');
      }
    }

    /**
     * Set up the time picker for the business breaks
     *
     * This function is called when the add special day button is clicked
     *
     */
    function breakTime(e) {
      $('.time').timepicker({
        'timeFormat': 'h:i A',
        'step': 15,
        'showDuration': true,
        'scrollDefault': 'now'
      });

      /**
       * Validate the time input field
       *
       * This function is called when the break start or break end time input field is changed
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
        var min_time = $(this).val();
        $(this).parent().next().next().children().timepicker({
          'timeFormat': 'h:i A',
          'step': 15,
          'minTime': min_time,
          'showDuration': true,
          'scrollDefault': 'now'
        });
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
          $(this).attr("data-time", min_time);
        }
        $(this).attr("value", convertTime12to24($(this).val()));
      });
      $('.time').on('blur', timeValidate);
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

    /**
     * Handles off_sunday checkbox change event
     * If off_sunday checkbox is not checked, it is unchecked and the "off_sunday" class is removed from the previous siblings.
     * If off_sunday checkbox is checked, it is checked and the "off_sunday" class is added to the previous siblings.
     */
    function off_sunday() {
      if (!this.checked) {
        $(this).attr('checked', false);
      } else {
        $(this).parent().parent().parent().prev().children().removeClass("off_sunday");
        $(this).attr('checked', true);
      }
    }
    $("#service-get-location, #service-get-location-update").select2({
      theme: "classic",
      placeholder: "Select a Location",
    });
    $(".bookingor .slt2-subcategory").select2({
      theme: "classic",
      placeholder: "Select a Subcategory",
    });
    $(".bookingor .slt2-assign-staff").select2({
      theme: "classic",
      placeholder: "Select a Assignee Staff",
    });

    /**
     * Handles adding special breaks, time validation, updating business profiles, and more.
     * @param {Object} e - The event object.
     */
    function breakTime_add(e) {
      e.preventDefault();
      breakTime();
      $('.week-start').timepicker({
        'step': 15
      });
      $('.week-end').timepicker({
        'step': 15
      });
      var brkTime = $('.added-break').html();
      $(this).parent().parent().next().children().closest(".insert-break").append(brkTime);
      breakTime();
      $('.remove-break').on('click', removeBreak)
    }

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

    /**
     * Automatically checks/unchecks the "Time Slot Increment" checkbox and shows/hides 
     * the start/end time fields based on the value of the TimeSlot-ON hidden input field.
     * Called on page load and whenever the value of TimeSlot-ON changes.
     */
    function auto_checktimeslot_increment() {
      var time_increment = $('#TimeSlot-ON');
      if ($('#TimeSlot-ON').val() === "1") {
        $('.start-end').show();
        $('#TimeSlot-ON').parent().next().text("ON");
        $(time_increment).attr("checked", "checked");
      } else if ($('#TimeSlot-ON').val() === "0") {
        $('.start-end').hide();
        $('#TimeSlot-ON').parent().next().text("OFF");
        $(time_increment).removeAttr("checked", "checked");
      }
    }
    auto_checktimeslot_increment();
    var slot_change = $("#slot-change").attr("data-slot-change");

    function copyDurationVal() {
      $('.minutes-show').clockTimePicker({
        duration: true,
        minimum: '0:00',
        maximum: '0:60',
        precision: 5,
        onAdjust: function (newVal, oldVal) {
          var newDuration = newVal
        }
      });
      $('.precisionTime5').clockTimePicker({
        duration: true,
        minimum: '0:00',
        maximum: '48:00',
        precision: 5,
        onAdjust: function (newVal, oldVal) {
          var newDuration = newVal
        }
      })
    }

    /**
     * Handles the file input change event.
     * When a file is selected, it renders a preview of the file in the '.uploaded-icon' div,
     * and enables the cancel button and disables the upload button.
     * @param {Event} e The event object.
     */
    function handelleFile() {
      isSelectedAFile = true
      var file = this.files[0];
      var img = document.createElement("img");
      img.src = 'src/img/' + file.name;
      img.style.maxWidth = '72px'
      img.style.maxHeight = '77px'
      var upload = $('.uploaded-icon').append(img)
      $('#cancel-btn').css('visibility', 'visible')
      $('#upload-btn').attr('disabled', true)
      $(this).val('')
    }

    function handelleCancelBtn() {
      isSelectedAFile = false
      $('.uploaded-icon').empty()
      $('#upload-btn').removeAttr('disabled', false)
      $(this).css('visibility', 'hidden')
    }

    function enabledUploadBox() {
      var css = $('.upload').css('visibility')
      if (css === 'hidden') {
        $('.upload').css({
          'visibility': 'visible'
        })
        if (isSelectedAFile) $('#cancel-btn').css('visibility', 'visible')
      } else {
        $('.upload').css({
          'visibility': 'hidden'
        })
        $('#cancel-btn').css('visibility', 'hidden')
      }
    }

    /**
     * Handles the checkbox change event in category icon upload section.
     * When the checkbox is checked or unchecked, it toggles the visibility of the upload box,
     * and changes the text of the next element to "ON" or "OFF" accordingly.
     * @param {Event} e The event object.
     */
    function handelleAddCategoryIconCheckbox(e) {
      e.preventDefault();
      if (this.checked) {
        enabledUploadBox()
        $(this).parent().next().text("ON");
      } else {
        enabledUploadBox()
        $(this).parent().next().text("OFF");
      }
    }

    function changeDu(e) {
      if ($(this).val() === 'minute') {
        $(".add-duration").empty();
        $(".add-duration").append('<input type="number" class="form-control align-self-start" id="new_Day add-duration-h-m" type="text" name="service_duration" value="00:00" placeholder="00:00" >');
      } else if ($(this).val() === 'hour') {
        $(".add-duration").empty();
        $(".add-duration").append('<input class="get-duration  just-duration precisionTime5 form-control align-self-start" id="new_Day add-duration-h-m" type="text" name="service_duration" value="00:00" placeholder="00:00" >');
      } else if ($(this).val() === 'day') {
        $(".add-duration").empty();
        $('.add-duration').append('<input type="number" id="add-duration-days" class="get-duration days form-control" name="service_duration" placeholder="1-31"  min="1" max="31" value="" > ');
      } else if ($(this).val() === 'week') {
        e.preventDefault();
        $(".add-duration").empty();
        $('.add-duration').append('<input type="number" id="add-duration-week" class="get-duration week form-control add-weeks" name="service_duration" placeholder="1-4" min="1" max="4"  value=""> ');
      }
      if ($(this).val() === 'extra-minute') {
        $(".extra-add-duration").empty();
        $(this).parent().parent().prev().children().children().children().empty();
        $('.extra-add-duration').append(' <input type"number" class="form-control align-self-start" id="new_Day add-duration-h-m" type="text" name="extra[add][duration]" value="00:00" placeholder="00:00">');
      }
      if ($(this).val() === 'extra-hour') {
        $(".extra-add-duration").empty();
        $(this).parent().parent().prev().children().children().children().empty();
        $('.extra-add-duration').append(' <input class="get-duration  just-duration precisionTime5 form-control align-self-start" id="new_Day add-duration-h-m" type="text" name="extra[add][duration]" value="00:00" placeholder="00:00">');
      }
      if ($(this).val() === 'extra-day') {
        $(".extra-add-duration").empty();
        $(this).parent().parent().prev().children().children().children().empty();
        e.preventDefault();
        $('.extra-add-duration').append('<input type="number" id="add-duration-days" class="get-duration days form-control" name="extra[add][duration]" placeholder="1-31"  min="1" max="31" value="" > ');
        $('.price-tab-info').text("Add numbers of Days");
      }
      if ($(this).val() === 'extra-week') {
        $(this).parent().parent().prev().children().children().children().empty();
        $(".extra-add-duration").empty();
        e.preventDefault();
        $('.extra-add-duration').append('<input type="number" id="add-duration-week" class="get-duration week form-control add-weeks" name="extra[add][duration]" placeholder="1-4" min="1" max="4"  value=""> ');
      }
      if ($(this).val() === 'day-basic') {
        $(".tier-basic-duration").empty();
        $('.tier-basic-duration').append('<input type="number" id="add-duration-days" class="get-duration days form-control" name="package[basic][tier_duration]" placeholder="1-31"  min="1" max="31" value="" > ');
      }
      if ($(this).val() === 'day-std') {
        $(".tier-std-duration").empty();
        $('.tier-std-duration').append('<input type="number" id="add-duration-days" class="get-duration days form-control" name="package[standard][tier_duration]" placeholder="1-31"  min="1" max="31" value="" > ');
      }
      if ($(this).val() === 'day-prm') {
        $(".tier-prm-duration").empty();
        $('.tier-prm-duration').append('<input type="number" id="add-duration-days" class="get-duration days form-control" name="package[premium][tier_duration]" placeholder="1-31"  min="1" max="31" value="" > ');
      } else if ($(this).val() === 'week-basic') {
        $(".tier-basic-duration").empty();
        $('.tier-basic-duration').append('<input type="number" id="add-duration-week" class="get-duration week form-control tier-basic-weeks" name="package[basic][tier_duration]" placeholder="1-4" min="1" max="4"  value=""> ');
      } else if ($(this).val() === 'week-std') {
        $(".tier-std-duration").empty();
        $('.tier-std-duration').append('<input type="number" id="add-duration-week" class="get-duration week form-control add-weeks" name="package[standard][tier_duration]" placeholder="1-4" min="1" max="4"  value=""> ');
      } else if ($(this).val() === 'week-prm') {
        $(".tier-prm-duration").empty();
        $('.tier-prm-duration').append('<input type="number" id="add-duration-week" class="get-duration week form-control add-weeks" name="package[premium][tier_duration]" placeholder="1-4" min="1" max="4"  value=""> ');
      } else if ($(this).val() === 'time-basic') {
        $(".tier-basic-duration").empty();
        $('.tier-basic-duration').append(' <input class="get-duration  precisionTime5 form-control align-self-start" name="package[basic][tier_duration]" id="new_Day add-duration-h-m" type="text" value="00:00" /><span class="info-detail pd-b-1"</span>');
      } else if ($(this).val() === 'time-std') {
        $(".tier-std-duration").empty();
        $('.tier-std-duration').append(' <input class="get-duration  precisionTime5 form-control align-self-start" name="package[standard][tier_duration]" id="new_Day add-duration-h-m" type="text" value="00:00" /><span class="info-detail pd-b-1"</span>');
      } else if ($(this).val() === 'time-prm') {
        $(".tier-prm-duration").empty();
        $('.tier-prm-duration').append(' <input class="get-duration  precisionTime5 form-control align-self-start" name="package[premium][tier_duration]" id="new_Day add-duration-h-m" type="text" value="00:00" /><span class="info-detail pd-b-1"</span>');
      } else {
        $('.price-tab-info').text("Add time in minutes or hours");
      }
      $('#get_duration').empty();
      $(copyDurationVal);
    }
    $(".get-durations").on('change', function (e) {
      var change = $(this).parent().parent().parent().parent().next().children().children().find('option:selected').text();
      var dInput = $(this).val();
      var spt = dInput.split(":");
      var newinputs = `<label class="tx-togle" for="category-name"> Time slot length ` + dInput + ` ` + change + ` Same as  Service Duration</label>`;
      $('#get_duration').html(newinputs);
    });

    /**
     * Handles the click event on the "Time Slot Increment" checkbox.
     * If the checkbox is checked, the text next to the checkbox is set to "ON" and the value of the checkbox is set to 1.
     * If the checkbox is unchecked, the text next to the checkbox is set to "OFF" and the value of the checkbox is set to 0.
     * The start and end time fields are also shown or hidden based on the state of the checkbox.
     * @param {Event} e The event object
     * @listens click
     */
    function handelleTimeSlotON_OFCheckbox(e) {
      e.preventDefault();
      $('#TimeSlot-ON').is(':checked');
      var time_increment = $('#TimeSlot-ON');
      if (this.checked) {
        var ac = $('#TimeSlot-ON').is(':checked');
        $(this).parent().next().text("ON");
        $(this).val("1");
        $(this).attr("checked", "checked");
        $(this).parent().parent().parent().next().children().hide();
        $('.start-end').show();
      } else if (!this.time_increment) {
        var dc = $(this).is(':checked');
        $(this).parent().next().text("OFF");
        $(this).parent().parent().parent().next().children().show();
        $(this).val("0");
        $('.start-end').hide();
      }
    }

    /**
     * Handles the change event on the "Deposit Type" radio button.
     * Shows/hides the corresponding deposit input field, and sets up input event listeners to validate the input.
     * @listens change
     */
    function handleDeposit() {
      if (this.value === 'deposit-percentage') {
        $('#services-deposit-percentage').show();
        $('#services-deposit-fixed').hide();
      } else {
        $('#services-deposit-fixed').show();
        $('#services-deposit-percentage').hide();
      }
      $("#services-deposit-fixed").on('input', function () {
        if (parseFloat($("#services-cost").val()) < parseFloat(this.value)) {
          $(this).val($("#services-cost").val());
        }
      });
      $("#services-deposit-percentage").on('input', function () {
        if (this.value > 100) {
          this.value = 100;
        }
      });
    }

    /**
     * Handles the change event on the "Group Capacity" checkbox.
     * Shows/hides the group capacity input field and changes the text next to the checkbox to "Group Capacity" or "Single" based on the state of the checkbox.
     * @param {Event} e The event object
     * @listens change
     */
    function handle_capacity(e) {
      e.preventDefault();
      if (this.checked) {
        $('.capacity-add').show();
        $(this).parent().next().text("Group Capacity");
        $(this).val("1");
      } else {
        $('.capacity-add').hide();
        $(this).parent().next().text("Single");
        $(this).val("0");
      }
    }

    /**
     * Handles the click event on the "Deposit" toggle checkbox.
     * Shows/hides the deposit input fields and changes the text next to the checkbox to "ON" or "OFF" based on the state of the checkbox.
     * @param {Event} e The event object
     */
    function handleDepositToggle(e) {
      e.preventDefault();
      if (this.checked) {
        $('#deposit-add').show();
        $(this).parent().next().text("ON");
        $(this).val("1");
      } else {
        $('#deposit-add').hide();
        $(this).parent().next().text("OFF");
        $(this).val("0");
      }
    }

    function showDepositEdit() {
      if ($("#deposit-services").val() === "1") {
        $('#deposit-add').show();
        $("#deposit-services").attr("checked", true);
        $("#deposit-services").parent().next().text("ON");
      } else {
        $('#deposit-add').hide();
        $("#deposit-services").attr("checked", false);
        $("#deposit-services").parent().next().text("OFF");
      }
    }
    showDepositEdit();

    function showBookingLimitEdit() {
      if ($("#capacity-services").val() === "1") {
        $('#capacity-edit').show();
        $("#capacity-services").attr("checked", true);
        $("#capacity-services").parent().next().text("ON");
      } else {
        $('#capacity-edit').hide();
        $("#capacity-services").attr("checked", false);
        $("#capacity-services").parent().next().text("OFF");
      }
    }
    showBookingLimitEdit();
    $('#service-tier-all-3').hide();
    $(".first-tier").find("input, select, textarea").attr('disabled', 'disabled');

    function activate_tier(e) {
      e.preventDefault();
      if (this.checked) {
        $(".service-single-price").find('input,select').attr('disabled', 'disabled');
        $(".first-tier").find("input, select, textarea").removeAttr('disabled', 'disabled');
        $('#service-tier-all-3').show();
        $(this).parent().next().text("ON");
        $(this).val("1");
      } else {
        $(".service-single-price").find('input,select').removeAttr('disabled', 'disabled');
        $(".first-tier").find("input, select").attr('disabled', 'disabled');
        $('#service-tier-all-3').hide();
        $(this).parent().next().text("OFF");
        $(this).val("0");
      }
    }

    function handle_repeat() {
      if ($(this).val() === '0') {
        $(this).attr("checked", false);
        $('.add-repeat').hide();
      } else {
        $(this).attr("checked", true);
        $(this).parent().parent().parent().parent().find('.add-repeat').show();
      }
    }

    function service_delete(e) {
      e.preventDefault();
      var data_id = $(this).attr('data-id');
      var delete_data = 'action=bp_delete_service&id=' + data_id;
       delete_data += '&nonce=' +TCN_BIND.nonce;
      $.post({
        url: TCN_BIND.GET_URL,
        data: delete_data,
        dataType: 'json',
        success: function (res) {
          if (res.status === 'success') {
            $.toast({
              text: res.message,
              icon: 'success',
              position: 'top-right',
            });
                        location.replace("./admin.php?page=bookingor-services");

          } else {
            toastr.error(res.message);
          }
        }
      })

    }

    function service_insert(e) {
      e.preventDefault();
      var working_days = [];
      $('.week-days').each(function (e) {
        var week_days = $(this).attr('data-day');
        var week_day = String($(this).data('day'));
        working_days[week_days] = null;
        var off_day = $(this).next().children().children().children().is(':checked') ? 0 : 1;
        var start_day = $(this).find('.day-start').val();
        var end_day = $(this).find('.day-end').val();
        var break_time = [];
        if (!off_day) {
          $(this).find(".add-break").each(function () {
            var break_start = $(this).find('.break-start').val();
            var break_end = $(this).find('.break-end').val();
            if (break_start !== "" && break_end !== "") {
              break_time.push([break_start, break_end]);
            }
          });
          working_days.push({
            [week_day]: [start_day, end_day],
            breaks: break_time
          });
        } else {
          working_days.push({
            [week_day]: off_day
          });
        }
        $(this).find('.bookingor-flex').each(function () {
          var hours = $(this).find('input');
        });
      });
      let post_data = Object.fromEntries(new FormData(e.target).entries());
      post_data.action = 'bp_add_service';
      post_data.weekly_schedule = JSON.stringify(working_days);



      function service_extra_insert() {
        var service_extra = [];
        $(".extra-insert > .extra-st").each(function () {
          var extra_duration = $(this).find("input[name='extra[add][duration]']").val();
          if ($(this).find("select[name='extra[add][duration_type]']") != "") {
            if ($(this).find("select[name='extra[add][duration_type]']").val() === 'extra-minute' || $(this).find("select[name='extra[add][duration_type]']").val() === 'extra-hour') {
              var time = extra_duration;
              var ex = time.split(':');
              var minutes_extra = (+ex[0]) * 60 + (+ex[1]);
              extra_duration = minutes_extra;
            } else if ($(this).find("select[name='extra[add][duration_type]']").val() === 'extra-day') {
              extra_duration = (extra_duration * 24) * 60;
            } else if ($(this).find("select[name='extra[add][duration_type]']").val() === 'extra-week') {
              extra_duration = ((extra_duration * 7) * 24) * 60;
            }
          } else {
            extra_duration = 0;
          }
          var ext_name = $(this).find("[name='extra[add][name]']").val();
          var ext_price = $(this).find("[name='extra[add][cost]']").val();
          var ext_qty = $(this).find("[name='extra[add][max_qty]']").val();
          var ext_duration = $(this).find("[name='extra[add][duration]']").each(function () {});
          var ext_du_type = $(this).find("[name='extra[add][duration_type]']").val();
          service_extra.push({
            extra_name: ext_name,
            extra_price: ext_price,
            extra_qty: ext_qty,
            extra_durations: extra_duration,
            extra_duration_type: ext_du_type
          });
        });
        post_data.extra_all_added = service_extra;
      }
      service_extra_insert();

      function service_assign_employee() {
        var service_selct_staff = $("#select-employees-in-service").val();
        var final_service_assign_staff = []
        $("#select-employees-in-service option:selected").each(function (index) {
          var service_staff_name = $(this).val();
          var service_staff_id = $(this).attr('data-staff-id');
          service_staff_name.split(",");
          final_service_assign_staff.push({
            service_staff_get_id: service_staff_id,
            service_subcate_name: service_staff_name
          });
        });
        post_data.assign_staff_in_service = final_service_assign_staff;
      }
      service_assign_employee();

      function service_assign_location() {
        var final_service_assign_location = []
        $("#service-get-location option:selected").each(function (index) {
          var service_location_id = $(this).attr('data-location-id');
          final_service_assign_location.push({
            service_location_get_id: service_location_id,
          });
        });
        post_data.service_assign_location = final_service_assign_location;
      }
      service_assign_location();

      function get_subcategory_in_service() {
        var service_sub_id = $("#service-get-subcategory").val();
        var final_service_sub_id = []
        $("#service-get-subcategory option:selected").each(function (index) {
          var service_sub_name = $(this).val();
          var service_subs_id = $(this).attr('data-id');
          service_sub_name.split(",");
          final_service_sub_id.push({
            service_subscate_id: service_subs_id,
            service_subcate_name: service_sub_name
          });
        });
        post_data.service_get_subcategory_id = final_service_sub_id;
      }
      get_subcategory_in_service();

      function get_duration() {
        var service_duration = $("input[name='service_duration']").val();
        var extra_duration = $(".extra-insert > .extra-st").find("input[name='extra[add][duration]']").val();
        var tier_basic = $("input[name='package[basic][tier_duration]").val();
        var tier_std_duration = $("input[name='package[standard][tier_duration]").val();
        var duration = null;
        if (service_duration != "") {
          service_duration = duration;
        } else if (service_duration === "") {} else if (extra_duration !== "") {
          duration = extra_duration;
        } else if (tier_basic_duration !== "") {
          tier_basic_duration = duration;
        } else {
          duration = 0;
        }
        return duration
      }
      $(".just-duration").on('click', get_duration);

      function serviceDurationInsert() {
        var service_duration = $("input[name='service_duration']").val();
        if ($("select[name='duration_type']").val() === 'minute') {
          var minutes = service_duration;
          post_data.service_duration_js = minutes;
        } else if ($("select[name='duration_type']").val() === 'hour') {
          var time0 = service_duration;
          var a = time0.split(':');
          var hour = (+a[0]) * 60 + (+a[1]);
          post_data.service_duration_js = hour;
        } else if ($("select[name='duration_type']").val() === 'day') {
          post_data.service_duration_js = (service_duration * 24) * 60;
        } else if ($("select[name='duration_type']").val() === 'week') {
          post_data.service_duration_js = ((service_duration * 7) * 24) * 60;
        }
      }
      serviceDurationInsert();
      var extra_duration = $(".extra-insert > .extra-st").find("input[name='extra[add][duration]']").val();
      if ($(".extra-insert > .extra-st").find("select[name='extra[add][duration_type]']") != "") {
        if ($(".extra-insert > .extra-st").find("select[name='extra[add][duration_type]']").val() === 'extra-time') {
          var time = extra_duration;
          var ex = time.split(':');
          var minutes_extra = (+ex[0]) * 60 + (+ex[1]);
          post_data.extra_duration = minutes_extra;
        } else if ($(".extra-insert > .extra-st").find("select[name='extra[add][duration_type]']").val() === 'extra-day') {
          post_data.extra_duration = (extra_duration * 24) * 60;
        } else if ($(".extra-insert > .extra-st").find("select[name='extra[add][duration_type]']").val() === 'extra-week') {
          post_data.extra_duration = ((extra_duration * 7) * 24) * 60;
        }
      } else {
        extra_duration = 0;
      }
      post_data.nonce = TCN_BIND.nonce;
      cache: false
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
            location.replace("./admin.php?page=bookingor-services");
          } else {
            $.toast({
              text: res.message,
              icon: 'error',
              position: 'top-right',
            });
          }
        }
      })
    }

    function service_update(e) {
      e.preventDefault();
      var working_days = [];
      $('.week-days').each(function (e) {
        var week_days = $(this).attr('data-day');
        var week_day = String($(this).data('day'));
        working_days[week_days] = null;
        var off_day = $(this).next().children().children().children().is(':checked') ? 0 : 1;
        var start_day = $(this).find('.day-start').val();
        var end_day = $(this).find('.day-end').val();
        var break_time = [];
        if (!off_day) {
          $(this).find(".add-break").each(function () {
            var break_start = $(this).find('.break-start').val();
            var break_end = $(this).find('.break-end').val();
            if (break_start !== "" && break_end !== "") {
              break_time.push([break_start, break_end]);
            }
          });
          working_days.push({
            [week_day]: [start_day, end_day],
            breaks: break_time
          });
        } else {
          working_days.push({
            [week_day]: off_day
          });
        }
        $(this).find('.bookingor-flex').each(function () {
          var hours = $(this).find('input');
        });
      });
      let post_data = Object.fromEntries(new FormData(e.target).entries());
      post_data.action = 'bp_service_update';
      post_data.weekly_schedule = JSON.stringify(working_days);

      function service_extra_insert() {
        let service_extra = [];
        $(".extra-insert > .extra-st").each(function () {
          var extra_duration = $(this).find("input[name='extra[add][duration]']").val();
          if ($(this).find("select[name='extra[add][duration_type]']") != "") {
            if ($(this).find("select[name='extra[add][duration_type]']").val() === 'extra-minute' || $(this).find("select[name='extra[add][duration_type]']").val() === 'extra-hour') {
              extra_duration = extra_duration;
            } else if ($(this).find("select[name='extra[add][duration_type]']").val() === 'extra-day') {
              extra_duration = (extra_duration * 24) * 60;
            } else if ($(this).find("select[name='extra[add][duration_type]']").val() === 'extra-week') {
              extra_duration = ((extra_duration * 7) * 24) * 60;
            }
          } else {
            extra_duration = 0;
          }
          var ext_name = $(this).find("[name='extra[add][name]']").val();
          var ext_price = $(this).find("[name='extra[add][cost]']").val();
          var ext_qty = $(this).find("[name='extra[add][max_qty]']").val();
          var ext_duration = $(this).find("[name='extra[add][duration]']").each(function () {});
          var ext_du_type = $(this).find("[name='extra[add][duration_type]']").val();
          service_extra.push({
            extra_name: ext_name,
            extra_price: ext_price,
            extra_qty: ext_qty,
            extra_durations: extra_duration,
            extra_duration_type: ext_du_type
          });
        });
        post_data.extra_all_added = service_extra;
      }
      service_extra_insert();

      function service_assign_employee() {
        var service_selct_staff = $("#select-employees-in-service").val();
        var final_service_assign_staff = []
        $("#select-employees-in-service option:selected").each(function (index) {
          var service_staff_name = $(this).val();
          var service_staff_id = $(this).attr('data-staff-id');
          service_staff_name.split(",");
          final_service_assign_staff.push({
            service_staff_get_id: service_staff_id,
            service_staff_name: service_staff_name
          });
        });
        post_data.assign_staff_in_service = final_service_assign_staff;
      }
      service_assign_employee();

      function service_assign_location() {
        var updated_service_assign_location = []
        $("#service-get-location-update option:selected").each(function (index) {
          var service_location_id = $(this).attr('data-location-id');
          updated_service_assign_location.push({
            service_location_get_id: service_location_id,
          });
        });
        post_data.service_assign_location_updated = updated_service_assign_location;
      }
      service_assign_location();

      function get_subcategory_in_service() {
        var service_sub_id = $("#service-get-subcategory").val();
        var final_service_sub_id = []
        $("#service-get-subcategory option:selected").each(function (index) {
          var service_sub_name = $(this).val();
          var service_subs_id = $(this).attr('data-id');
          service_sub_name.split(",");
          final_service_sub_id.push({
            service_subscate_id: service_subs_id,
            service_subcate_name: service_sub_name
          });
        });
        post_data.service_get_subcategory_id = final_service_sub_id;
      }
      get_subcategory_in_service();

      function get_duration() {
        var service_duration = $("input[name='service_duration']").val();
        var extra_duration = $(".extra-insert > .extra-st").find("input[name='extra[add][duration]']").val();
        var tier_basic = $("input[name='package[basic][tier_duration]").val();
        var tier_std_duration = $("input[name='package[standard][tier_duration]").val();
        var duration = null;
        if (service_duration != "") {
          service_duration = duration;
        } else if (service_duration === "") {} else if (extra_duration !== "") {
          duration = extra_duration;
        } else if (tier_basic_duration !== "") {
          tier_basic_duration = duration;
        } else {
          duration = 0;
        }
        return duration
      }
      $(".just-duration").on('click', get_duration);
      var service_duration = $("input[name='service_duration']").val();
      var extra_duration = $(".extra-insert > .extra-st").find("input[name='extra[add][duration]']").val();
      if ($("select[name='duration_type']").val() === 'minute') {
        var minutes = service_duration;
        post_data.service_duration_js = minutes;
      } else if ($("select[name='duration_type']").val() === 'hour') {
        var time0 = service_duration;
        var a = time0.split(':');
        var hour = (+a[0]) * 60 + (+a[1]);
        post_data.service_duration_js = hour;
      } else if ($("select[name='duration_type']").val() === 'day') {
        post_data.service_duration_js = (service_duration * 24) * 60;
      } else if ($("select[name='duration_type']").val() === 'week') {
        post_data.service_duration_js = ((service_duration * 7) * 24) * 60;
      }
      if ($(".extra-insert > .extra-st").find("select[name='extra[add][duration_type]']") != "") {
        if ($(".extra-insert > .extra-st").find("select[name='extra[add][duration_type]']").val() === 'extra-time') {
          var time = extra_duration;
          var ex = time.split(':');
          var minutes_extra = (+ex[0]) * 60 + (+ex[1]);
          post_data.extra_duration = minutes_extra;
        } else if ($(".extra-insert > .extra-st").find("select[name='extra[add][duration_type]']").val() === 'extra-day') {
          post_data.extra_duration = (extra_duration * 24) * 60;
        } else if ($(".extra-insert > .extra-st").find("select[name='extra[add][duration_type]']").val() === 'extra-week') {
          post_data.extra_duration = ((extra_duration * 7) * 24) * 60;
        }
      } else {
        extra_duration = 0;
      }
      cache: false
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
            location.replace("./admin.php?page=bookingor-services");

          } else {
            toastr.error(res.message);
          }
        },
        //redirect to view page
      })
    }

    function get_service_image() {
      var service_image = $("#service_icon_update").attr("src");
      if (service_image === "") {
        var datasrc = $('.del-icon').attr('data-src');
        $('#service_icon_update').attr("src", datasrc);
      } else {
        var attachment = new wp.media.model.Attachment.get(service_image);
        attachment.fetch({
          success: function (att) {
            if (_.contains(['png', 'jpg', 'gif', 'jpeg'], att.get('subtype'))) {
              $('#service_icon_update').attr("src", att.attributes.url);
            }
          }
        });
      }
    }
    get_service_image();

    function staff_get(e) {
      var data_id = $(this).attr('data-id');
    }

    function service_adv_on_book(e) {
      e.preventDefault();
      if (this.checked) {
        $(this).parent().next().text("ON");
        $(this).val("1");
      } else {
        $(this).parent().next().text("OFF");
        $(this).val("0");
      }
    }

    function service_adv_repeat(e) {
      e.preventDefault();
      if (this.checked) {
        $(this).parent().next().text("YES");
        $(this).val("1");
      } else {
        $(this).parent().next().text("NO");
        $(this).val("0");
      }
    }

    function removeBreak(e) {
      $(this).parent().parent().remove();
    }
    $('.remove-break').on('click', removeBreak)

    function removeSpecialDay(e) {
      $(this).parent().parent().parent().parent().parent().parent().remove()
    }

    function extra_icon(e) {
      var button = $(this);
      e.preventDefault();
      custom_uploader = wp.media({
        title: 'Insert Image or Icon',
        library: {
          type: 'image'
        },
        button: {
          text: 'Use this image'
        },
        multiple: false
      }).on('select', function () {
        var attachment = custom_uploader.state().get('selection').first().toJSON();
        button.parent().parent().children().children().attr("src", attachment.url);
      }).open();
    }
    $('#service-tier-all-3').hide();
    $(".first-tier").find("input, select, textarea").attr('disabled', 'disabled');

    function activate_tier(e) {
      e.preventDefault();
      if (this.checked) {
        $(".service-single-price").find('input,select').attr('disabled', 'disabled');
        $(".first-tier").find("input, select, textarea").removeAttr('disabled', 'disabled');
        $('#service-tier-all-3').show();
        $(this).parent().next().text("ON");
        $(this).val("1");
      } else {
        $(".service-single-price").find('input,select').removeAttr('disabled', 'disabled');
        $(".first-tier").find("input, select").attr('disabled', 'disabled');
        $('#service-tier-all-3').hide();
        $(this).parent().next().text("OFF");
        $(this).val("0");
      }
    }





    function add_more_extra(e) {
      e.preventDefault();
      $(copyDurationVal);
      $
      var extra_insert = $('.adding-extra').html();
      count++;
      var ad = '<div id="extra-' + count + '"></div>'
      $(".extra-insert").addClass("couint").append(ad, extra_insert);
      $('.bp-extra-icons').on('click', extra_icon);
      $(".change-duration").on('change', function (e) {
        $(copyDurationVal);
        e.preventDefault();
        if ($(this).val() === 'extra-minute') {
          $(this).parent().parent().prev().children().children().empty();
          $(this).parent().parent().prev().children().children().append(' <input type="number" class="form-control align-self-start" id="new_Day add-duration-h-m" type="text" name="extra[add][duration]" value="00:00" placeholder="00:00">');
        }
        if ($(this).val() === 'extra-hour') {
          $(this).parent().parent().prev().children().children().empty();
          $(this).parent().parent().prev().children().children().append(' <input class="get-duration  just-duration precisionTime5 form-control align-self-start" id="new_Day add-duration-h-m" type="text" name="extra[add][duration]" value="00:00" placeholder="00:00">');
        }
        if ($(this).val() === 'extra-day') {
          $(this).parent().parent().prev().children().children().empty();
          e.preventDefault();
          $(this).parent().parent().prev().children().children().append('<input type="number" id="add-duration-days" class="get-duration days form-control" name="extra[add][duration]" placeholder="1-31"  min="1" max="31" value="" > ');
          $('.price-tab-info').text("Add numbers of Days");
        }
        if ($(this).val() === 'extra-week') {
          $(this).parent().parent().prev().children().children().empty();
          e.preventDefault();
          $(this).parent().parent().prev().children().children().append('<input type="number" id="add-duration-week" class="get-duration week form-control add-weeks" name="extra[add][duration]" placeholder="1-4" min="1" max="4"  value=""> ');
        }
      });
      $(".btn-extra-close").on('click', function (e) {
        e.preventDefault();
        $(this).closest(".extra-st").remove();
      });
    };
    $(".btn-extra-close").on('click', function (e) {
      e.preventDefault();
      $(this).parent().parent().remove();
    });
    var hash = window.location.hash;
    if (hash) {
      $('.nav-pills a[href="' + hash + '"]').tab('show');
    }
    $(window).on('hashchange', function () {
      var hash = window.location.hash;
      if (hash) {
        $('.nav-pills a[href="' + hash + '"]').tab('show');
      }
    });
    $('a[data-bs-toggle="pill"]').on('shown.bs.tab', function (e) {
      window.location.hash = e.target.hash;
    });

    function handleInputHover(inputElement, helperToShow, helperToHide, applyBorder) {
      inputElement.on("mouseenter", function () {
        if (applyBorder) {
          inputElement.css("border", "1px solid");
        }
        helperToShow.show();
        helperToHide.hide();
      }).on("mouseleave", function () {
        if (applyBorder) {
          inputElement.css("border", "1px #c5c6c9 solid");
        }
      });
    }
    handleInputHover($("#service-name-input"), $('.title-helper'), $('.description-helper'), true);
    handleInputHover($("#service-description-input"), $('.description-helper'), $('.title-helper'), true);
    handleInputHover($("#services-cost"), $('.service-cost-helper'), $('.service-tax-helper, .service-deposit-helper, .service-duration-helper'), true);
    handleInputHover($("#services-tax"), $('.service-tax-helper'), $('.service-cost-helper, .service-deposit-helper, .service-capacity-helper, .service-duration-helper '), true);
    handleInputHover($(".service-capacity-toggle"), $('.service-capacity-helper'), $('.service-tax-helper, .service-deposit-helper, .service-duration-helper'), false);
    handleInputHover($(".service-deposit-toggle"), $('.service-deposit-helper'), $(".service-cost-helper, .service-tax-helper, .service-duration-helper, .service-duration-helper"), false);
    handleInputHover($("#helper-duration"), $('.service-duration-helper'), $(".service-buffer-helper, .service-time-slot-helper, .service-tax-helper, .service-cost-helper, .service-capacity-helper, .service-tax-helper, .service-deposit-helper"), false);
    handleInputHover($("#time-slot-helper"), $('.service-time-slot-helper'), $(".service-duration-helper, .service-buffer-helper, .service-tax-helper, .service-cost-helper, .service-capacity-helper, .service-tax-helper, .service-deposit-helper"), false);
    handleInputHover($("#buffer-helper"), $('.service-buffer-helper'), $(".service-duration-helper, .service-tax-helper, .service-cost-helper, .service-capacity-helper, .service-tax-helper, .service-deposit-helper, .service-time-slot-helper"), false);
    $('#bp-add-services').on('submit', service_insert);
    $('#bp-update-services').on('submit', service_update);
    $('.bookingor-delete-service').on('click', service_delete);
    $(".bp-staff_update").on('click', staff_get);
    $("#one-time-book").on('change', service_adv_on_book);
    $("#repeat-services").on('change', service_adv_repeat);
    $(".remove-specials").on('click', removeSpecialDay);
    $('#deposit-services').on('change', handleDepositToggle);
    $('#capacity-services').on('change', handle_capacity);
    $('.change-duration').on('change', changeDu);
    $('#paste-duration').val(copyDurationVal)
    $(copyDurationVal);
    $('#add-service-icon-toggle').on('change', handelleAddCategoryIconCheckbox);
    $('#update-service-icon-toggle').on('change', handelleAddCategoryIconCheckbox);
    $('#TimeSlot-ON').on('change', handelleTimeSlotON_OFCheckbox);
    $('#TimeSlot-ON').on('change', handelleTimeSlotON_OFCheckbox);
    $("#package-active").on('change', activate_tier);
    $("#service-deposit-type").on('change', handleDeposit);
    $("#repeat-services").on('change', handle_repeat);
    $(".off_sunday").on('click', off_sunday);
    $('.status').on('click', status);
    $(".add-extras").on('click', add_more_extra);
    $('#file').on('change', handelleFile);
    $('.removeDay').on('change', removeDay);
    $('.break-time').on('click', breakTime_add);
    breakTime();
  });

})(jQuery);