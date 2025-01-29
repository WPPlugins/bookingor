(function ($) {
  'use strict';

  $(document).ready(function ($) {
    var $ = jQuery.noConflict();

    /**
     * @description Fetches events from the server and renders them on the fullCalendar instance
     * @param {object} this - The context of the function, which should be the form element that contains the form data
     * @returns {void}
     */
    function getEventsFullCalendar() {
      var post_data = $(this).serialize();
      post_data += '&action=show_events_full_calender';
      $.post(TCN_BIND.GET_URL, post_data, function (res) {
        var eventsWithExtendedProps = JSON.parse(res).map(function (event) {
          return {
            title: event.title,
            start: event.start,
            end: event.end,
            extendedProps: {
              employeeName: event.employee_name,
              employeeIcon: event.employee_icon,
              startTime: event.start_time,
              endTime: event.end_time
            }
          };
        });
        var calendarEl = document.getElementById('bookingor-full-calender');
        var 
        calendar = new FullCalendar.Calendar(calendarEl, {
          themeSystem: 'bootstrap5',
          navLinks: true, // can click day/week names to navigate views
          editable: true,
          dayMaxEvents: true,
          headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay,listMonth'
          },  buttonIcons: {
            prev: 'bi-chevron-left',
            next: 'bi-chevron-right',
            prevYear: 'bi-chevron-double-left',
            nextYear: 'bi-chevron-double-right'
          },
          initialView: 'dayGridMonth',
          eventTimeFormat: {
            hour: '2-digit',
            minute: '2-digit',
            hour12: true
          },
          displayEventEnd: {
            "default": true
          },
          editable: true,
          selectable: true,
          eventContent: function (arg) {
            const employeeName = arg.event.extendedProps.employeeName || '';
            const employeeIcon = arg.event.extendedProps.employeeIcon || '';
            return {
              html: `<div class='all-events'>
              <div class="">
                <div class="mb-2">
                  ${employeeIcon ? (
                    `<div class="bookingor-fcal-employee-img" >
                      <img src="${employeeIcon}" alt="${employeeName}">
                    </div>`
                  ) : ''}
                  ${employeeName ? (
                    `<div class="bookingor-fcal-employee">
                      ${employeeName}
                    </div>`
                  ) : ''}
                </div>
                <div class="bookingor-fcal-time">${arg.timeText}</div>
                <div class="bookingor-fcal-title ">${arg.event.title}</div>  
              </div>
            </div>`
            };
          },
          events: eventsWithExtendedProps,
        });
        calendar.render();
      });
    }
    getEventsFullCalendar();
  });

})(jQuery);