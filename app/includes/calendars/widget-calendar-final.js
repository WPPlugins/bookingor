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

    if (typeof jQuery !== "undefined" && jQuery(table).find(".week").hasClass("slick-initialized")) {
      try {
        jQuery(table).find(".week").slick("unslick");
      } catch(e) {}
    }
    jQuery(table).empty();

    const weeksDOM = [];
    const weekTemplate = document.createElement('div');
    weekTemplate.classList.add('week');

    for (const weekDays of Object.values(weeks)) {
      weekDays.forEach((day) => {
        const dayCell = document.createElement('div');
        dayCell.classList.add('bookingor-day-container');

        var isOffDay = false;
        var blockOffToggle = 'off';
        if (typeof TCN_BIND_FRONT !== 'undefined') {
          blockOffToggle = TCN_BIND_FRONT.bookingor_settings_block_off_dates;
        }

        if (blockOffToggle === 'on') {
          var timesheet = null;
          var default_time_sheet = 'business-time-sheet';
          if (typeof TCN_BIND_FRONT !== 'undefined') {
            default_time_sheet = TCN_BIND_FRONT.bookingor_settings_default_time_sheet;
          }

          var widgetEl = jQuery('.bookingor');
          if (widgetEl.length > 0 && typeof jQuery.data === 'function') {
            var state = widgetEl.data('bookingor-instance-state') || {};
            var timeSheetType = state.get_time_sheet || default_time_sheet;
            if (timeSheetType === 'staff-time-sheet') {
              timesheet = state.staff_sheet_weekly;
            } else if (timeSheetType === 'business-time-sheet') {
              timesheet = state.get_business_time;
            }
          }

          if (!timesheet && typeof TCN_BIND_FRONT !== 'undefined') {
            timesheet = TCN_BIND_FRONT.bookingor_business_hours;
          }

          if (timesheet) {
            var cleanDay = day.includes('Today') ? day.slice(8) : day;
            var dateObj = new Date(cleanDay);
            var weekday = dateObj.getDay();
            if (isWeekdayOff(weekday, timesheet)) {
              isOffDay = true;
            }
          }
        }

        if (isOffDay) {
          dayCell.classList.add('disabled');
          dayCell.style.pointerEvents = 'none';
          dayCell.style.opacity = '0.5';
        }
        
        var dayDateStr = day.includes('Today') ? day.slice(8) : day;
        dayCell.dataset.date = dayDateStr;

        const dayName = document.createElement("div");
        dayName.classList.add("bookingor-slider-calendar-day");
        const dayNum = document.createElement("div");
        dayNum.classList.add("bookingor-slider-calendar-date");
        const dayMonth = document.createElement("div");
        dayMonth.classList.add("bookingor-slider-calendar-month");

        if (day.includes('Today')) {
          dayCell.classList.add('today');
          // Don't mark selected by default so we wait for explicit date click as requested by user
          let removedToday = day.slice(8);
          dayNum.textContent = moment(removedToday).format('D');
        } else {
          dayNum.textContent = moment(day).format('D');
        }

        var dateParts = dayDateStr.split('-');
        var dayDate = new Date(dateParts[0], dateParts[1] - 1, dateParts[2]);
        var locale = document.documentElement.lang || 'en';
        dayName.textContent = new Intl.DateTimeFormat(locale, { weekday: 'short' }).format(dayDate);
        dayMonth.textContent = new Intl.DateTimeFormat(locale, { month: 'short' }).format(dayDate);

        dayCell.appendChild(dayName);
        dayCell.appendChild(dayNum);
        dayCell.appendChild(dayMonth);

        weekTemplate.appendChild(dayCell);
        weeksDOM.push(weekTemplate);
      });
    }

    weeksDOM.forEach((row) => table.appendChild(row));
    initSlick();
  };

  if (document.readyState === "loading") {
    document.addEventListener('DOMContentLoaded', run);
  } else {
    run();
  }
};

renderCalendar();