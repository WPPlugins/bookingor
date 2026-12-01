'use strict';
function isWeekdayOff(weekdayIndex, timesheetJsonStr) {
  if (!timesheetJsonStr) return false;
  try {
    var timesheet = typeof timesheetJsonStr === 'string' ? JSON.parse(timesheetJsonStr) : timesheetJsonStr;
    if (!Array.isArray(timesheet) || timesheet.length < 7) return false;
    var mapping = {
      1: { index: 0, key: 'Monday' },
      2: { index: 1, key: 'tuesday' },
      3: { index: 2, key: 'wednesday' },
      4: { index: 3, key: 'thursday' },
      5: { index: 4, key: 'friday' },
      6: { index: 5, key: 'saturday' },
      0: { index: 6, key: 'sunday' }
    };
    var map = mapping[weekdayIndex];
    if (!map) return false;
    var dayObj = timesheet[map.index];
    if (dayObj && (dayObj[map.key] === 1 || dayObj[map.key] === "1" || dayObj[map.key] === "off")) {
      return true;
    }
  } catch (e) {
    console.error("Error parsing timesheet", e);
  }
  return false;
}
function parseWidgetLocalDate(dateStr) {
  if (!dateStr) return null;
  var clean = String(dateStr).trim();
  var parts = clean.split('-');
  if (parts.length === 3) {
    var y = parseInt(parts[0], 10);
    var m = parseInt(parts[1], 10);
    var d = parseInt(parts[2], 10);
    if (!isNaN(y) && !isNaN(m) && !isNaN(d)) {
      return new Date(y, m - 1, d);
    }
  }
  var parsed = new Date(clean);
  return isNaN(parsed.getTime()) ? null : parsed;
}
function resolveWidgetOffDayBehavior(state) {
  var bind = typeof TCN_BIND_FRONT !== 'undefined' ? TCN_BIND_FRONT : null;
  if (state && (state.off_day_behavior === 'disable_day' || state.off_day_behavior === 'show_no_availability')) {
    return state.off_day_behavior;
  }
  if (state && (state.block_off_dates === 'on' || state.block_off_dates === 'off')) {
    return state.block_off_dates === 'on' ? 'disable_day' : 'show_no_availability';
  }
  if (bind && (bind.bookingor_settings_off_day_behavior === 'disable_day' || bind.bookingor_settings_off_day_behavior === 'show_no_availability')) {
    return bind.bookingor_settings_off_day_behavior;
  }
  if (bind && (bind.bookingor_settings_block_off_dates === 'on' || bind.bookingor_settings_block_off_dates === 'off')) {
    return bind.bookingor_settings_block_off_dates === 'on' ? 'disable_day' : 'show_no_availability';
  }
  return bind ? 'disable_day' : 'show_no_availability';
}
var renderCalendar = function () {
  // Get timezone and shift today's date if selected
  var tz = (typeof final_obj !== "undefined" && final_obj.timeZoneName) ? final_obj.timeZoneName : null;
  if (!tz && typeof jQuery !== "undefined" && jQuery(".timezone-dropdown").length > 0) {
    tz = jQuery(".timezone-dropdown").val();
  }
  
  var baseDate = new Date();
  if (tz) {
    try {
      baseDate = new Date(new Date().toLocaleString("en-US", { timeZone: tz }));
    } catch (e) {
      console.error("Timezone shifting failed:", e);
    }
  }
  
  var today = moment(baseDate);

  // Create an object to store the weeks and their days
  var weeks = {};

  // Set the start and end dates
  var startDate = today.clone();
  var endDate = today.clone().add(30, 'days');

  // Calculate the number of weeks between the start and end dates
  var numWeeks = Math.ceil(endDate.diff(startDate, 'days') / 7);

  // Loop through the weeks
  for (var i = 0; i < numWeeks; i++) {
    // Get the start and end dates for the current week
    var startOfWeek = today.clone().startOf('isoWeek');
    var endOfWeek = today.clone().endOf('isoWeek');

    // Check if start of week is a Sunday and add one day if true
    if (startOfWeek.format('dddd') === 'Sunday') {
      startOfWeek.add(1, 'day');
    }

    // Create an array to store the days in the current week
    var week = [];

    // Loop through the days of the current week, skipping Sundays
    for (var j = startOfWeek.clone(); j <= endOfWeek; j.add(1, 'days')) {
      if (j.isSame(moment(baseDate), 'day')) {
        week.push('Today - ' + j.format('YYYY-MM-DD'));
      } else {
        week.push(j.format('YYYY-MM-DD'));
      }
    }

    // Add the week array to the weeks object
    weeks['Week ' + (i + 1)] = week;

    // Add one week to the current date
    today.add(1, 'weeks');
  }

  var initSlick = function() {
    if (typeof jQuery !== "undefined") {
      jQuery(".week").slick({
        infinite: false,
        slidesToShow: 7,
        autoSlidesToShow: true,
        slidesToScroll: 1,
        nextArrow: '<div><svg xmlns="http://www.w3.org/2000/svg" class="bg-ar rigt" viewBox="0 0 24 24" fill="currentColor"><path d="M13.1717 12.0007L8.22192 7.05093L9.63614 5.63672L16.0001 12.0007L9.63614 18.3646L8.22192 16.9504L13.1717 12.0007Z"></path></svg></div>',
        prevArrow: '<div class="" ><svg xmlns="http://www.w3.org/2000/svg" class="bg-ar lft" viewBox="0 0 24 24" fill="currentColor"><path d="M10.8284 12.0007L15.7782 16.9504L14.364 18.3646L8 12.0007L14.364 5.63672L15.7782 7.05093L10.8284 12.0007Z"></path></svg></div>',
        responsive: [
          { breakpoint: 1600, settings: { slidesToShow: 7 } },
          { breakpoint: 1200, settings: { slidesToShow: 6 } },
          { breakpoint: 768, settings: { slidesToShow: 4 } },
          { breakpoint: 576, settings: { slidesToShow: 3 } },
          { breakpoint: 320, settings: { slidesToShow: 2 } }
        ]
      });
    }
  };

  var run = function() {
    const table = document.getElementById('widget-calendar-final');
    if (!table) return;

    var prevSelectedDate = '';
    if (typeof jQuery !== "undefined") {
      prevSelectedDate = jQuery(table).find(".bookingor-day-container.widget-cal-active").attr("data-date") || '';
    }

    if (typeof jQuery !== "undefined" && jQuery(table).find(".week").hasClass("slick-initialized")) {
      try {
        jQuery(table).find(".week").slick("unslick");
      } catch(e) {}
    }
    jQuery(table).empty();

    var widgetEl = (typeof jQuery !== "undefined")
      ? (jQuery('#bookingor-design-5').length ? jQuery('#bookingor-design-5') : jQuery('.bookingor').first())
      : null;
    var state = (widgetEl && widgetEl.length > 0 && typeof jQuery.data === 'function')
      ? (widgetEl.data('bookingor-instance-state') || window.final_obj || {})
      : (window.final_obj || {});
    var offDayBehavior = resolveWidgetOffDayBehavior(state);
    var default_time_sheet = (typeof TCN_BIND_FRONT !== 'undefined' && TCN_BIND_FRONT.bookingor_settings_default_time_sheet)
      ? TCN_BIND_FRONT.bookingor_settings_default_time_sheet
      : 'business-time-sheet';
    var timeSheetType = state.get_time_sheet || default_time_sheet;
    var timesheet = null;
    if (offDayBehavior === 'disable_day') {
      if (timeSheetType === 'staff-time-sheet') {
        timesheet = state.staff_sheet_weekly;
      } else if (timeSheetType === 'business-time-sheet') {
        timesheet = state.get_business_time;
      }
      if (!timesheet && typeof TCN_BIND_FRONT !== 'undefined') {
        timesheet = TCN_BIND_FRONT.bookingor_business_hours;
      }
    }

    const weeksDOM = [];
    const weekTemplate = document.createElement('div');
    weekTemplate.classList.add('week');
    var selectedDateStillDisabled = false;

    for (const weekDays of Object.values(weeks)) {
      weekDays.forEach((day) => {
        const dayCell = document.createElement('div');
        dayCell.classList.add('bookingor-day-container');

        var dayDateStr = day.includes('Today') ? day.slice(8) : day;
        var dayDate = parseWidgetLocalDate(dayDateStr) || new Date();
        var isOffDay = false;

        if (offDayBehavior === 'disable_day' && timesheet) {
          if (isWeekdayOff(dayDate.getDay(), timesheet)) {
            isOffDay = true;
          }
        }

        if (isOffDay) {
          dayCell.classList.add('disabled');
          dayCell.setAttribute('data-disabled', 'disabled');
          dayCell.style.pointerEvents = 'none';
          dayCell.style.opacity = '0.45';
          if (prevSelectedDate && prevSelectedDate === dayDateStr) {
            selectedDateStillDisabled = true;
          }
        } else if (prevSelectedDate && prevSelectedDate === dayDateStr) {
          dayCell.classList.add('widget-cal-active');
        }

        dayCell.dataset.date = dayDateStr;

        const dayName = document.createElement("div");
        dayName.classList.add("bookingor-slider-calendar-day");
        const dayNum = document.createElement("div");
        dayNum.classList.add("bookingor-slider-calendar-date");
        const dayMonth = document.createElement("div");
        dayMonth.classList.add("bookingor-slider-calendar-month");

        if (day.includes('Today')) {
          dayCell.classList.add('today');
          dayNum.textContent = dayDate.getDate();
        } else {
          dayNum.textContent = dayDate.getDate();
        }

        var locale = document.documentElement.lang || 'en';
        dayName.textContent = new Intl.DateTimeFormat(locale, { weekday: 'short' }).format(dayDate);
        dayMonth.textContent = new Intl.DateTimeFormat(locale, { month: 'short' }).format(dayDate);

        dayCell.appendChild(dayName);
        dayCell.appendChild(dayNum);
        dayCell.appendChild(dayMonth);

        weekTemplate.appendChild(dayCell);
      });
    }
    weeksDOM.push(weekTemplate);

    weeksDOM.forEach((row) => table.appendChild(row));
    initSlick();

    if (selectedDateStillDisabled && typeof jQuery !== "undefined") {
      if (state) {
        state.get_full_date = "";
      }
      jQuery("#get-day").val("").attr("data-full-day", "");
      jQuery("#bookingor-widget-design-8 #bookingor-time").addClass("bookingor-d-none");
      jQuery("#bookingor-all-time-show").empty();
    }
  };

  if (document.readyState === "loading") {
    document.addEventListener('DOMContentLoaded', run);
  } else {
    run();
  }
};

window.bookingorRefreshWidgetCalendar = renderCalendar;
renderCalendar();