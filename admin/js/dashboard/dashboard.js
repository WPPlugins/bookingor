(function ($) {
  'use strict';

  $(document).ready(function ($) {
    var $ = jQuery.noConflict();

  
    function bookingor_weekly_chart() {
      var post_data = 'action=bookingor_weekly_chart';
      post_data += '&nonce=' +TCN_BIND.nonce;
      $.ajax({
        url: TCN_BIND.GET_URL,
        type: 'POST',
        data: post_data,
        dataType: 'json',
        success: function (res) {
          var dates = $.map(res, function (item) {
            return item.date;
          });
          var values = $.map(res, function (item) {
            return parseFloat(item.daily_sum);
          });
          var ctx = $("#bookingor-chart")[0].getContext('2d');
          var myChart = new Chart(ctx, {
            type: 'line',
            data: {
              labels: dates,
              datasets: [{
                label: 'Daily Sum',
                data: values,
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                borderColor: 'rgb(75, 192, 192)',
                borderWidth: 1,
                tension: 0.1
              }]
            },
            options: {
              responsive: true,
              scales: {
                y: {
                  beginAtZero: true,
                  ticks: {
                    callback: function (value, index, values) {
                      return `${value} %`;
                    }
                  }
                }
              }
            }
          });
        }
      });
    }
    bookingor_weekly_chart();
  });

})(jQuery);