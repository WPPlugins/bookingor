(function ($) {
    "use strict";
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
            $element.removeAttr("href");
            $element.on("click", function () {
              $('body').addClass("bookingor");
              if ($('#myModal').length === 0) {
                // Append modal to body
                $($element).append(`
          <<div class="modal fade" id="myModal" tabindex="-1" aria-labelledby="myModalLabel" aria-hidden="true">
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


        function changeBookingStatus(e) {
            e.preventDefault();
            var ch_book_status = $(this).text();
            var get_status_id = $(this).parent().parent().attr("data-id");
            var get_booking_id = $(".booking-id").val(get_status_id);

            $.post(
                TCN_BIND.GET_URL + "?action=change_booking_status", {
                    book_status: ch_book_status,
                    booking_stats_id: get_status_id,
                },
                function (result) {
                    if (result.success) {
                        $.toast({
                            text: result.message,
                            icon: 'success',
                            position: 'top-right',
                          });
                    }
                },
                "json"
            );
        }


        function staff_delete(e) {
            e.preventDefault();
            var data_id = $(this).attr("data-id");
            var delete_data = "action=bp_delete_staff&id=" + data_id;
            delete_data += '&nonce=' +TCN_BIND.nonce;

            $.post(TCN_BIND.GET_URL, delete_data, function (res) {
                location.reload();
            });
        }
        $(".s-breaking").children().show();
        /**
         * Handles the updating of a staff member's schedule.
         */
        function update_staff(e) {
            e.preventDefault();
            var staff_work_days = [];
            let post_data = Object.fromEntries(new FormData(e.target).entries());
            post_data.action = "bp_staff_update";

            function staff_assign_services() {
                var staff_service = $("#staff-get-service").val();
                var final_assign_staff_service = [];
                $("#staff-get-service option:selected").each(function (index) {
                    var staff_service_name = $(this).val();
                    var staff_service_id = $(this).attr("data-service-id");
                    staff_service_name.split(",");
                    final_assign_staff_service.push({
                        staff_service_get_id: staff_service_id,
                        staff_service_get_name: staff_service_name,
                    });
                });
                post_data.assign_services_in_staff = final_assign_staff_service;
            }
            staff_assign_services();

            function staff_assign_location_update() {
                var updated_service_assign_location = [];
                $("#staff-get-location-update option:selected").each(function (index) {
                    var service_location_id = $(this).attr("data-location-id");
                    updated_service_assign_location.push({
                        service_location_get_id: service_location_id,
                    });
                });
                post_data.service_assign_location_updated = updated_service_assign_location;
            }
            staff_assign_location_update();
            post_data.staff_work_day = JSON.stringify(staff_work_days);
                  post_data.nonce = TCN_BIND.nonce;

            $.post({
                url: TCN_BIND.GET_URL,
                data: post_data,
                dataType: "json",
                success: function (res) {
                    if (res.status === "success") {
                        $.toast({
                            text: res.message,
                            icon: 'success',
                            position: 'top-right',
                          });
                        location.replace("./admin.php?page=bookingor-staff");
                    }
                },
            });
        }

        function staff_insert(e) {
            e.preventDefault();
            var staff_work_days = [];
           


            let post_data = Object.fromEntries(new FormData(e.target).entries());

            function staff_assign_services() {
                var staff_service = $("#staff-get-service").val();
                var final_assign_staff_service = [];
                $("#staff-get-service option:selected").each(function (index) {
                    var staff_service_name = $(this).val();
                    var staff_service_id = $(this).attr("data-service-id");
                    staff_service_name.split(",");
                    final_assign_staff_service.push({
                        staff_service_get_id: staff_service_id,
                    });
                });
                post_data.assign_services_in_staff = final_assign_staff_service;
            }
            staff_assign_services();

            function staff_assign_locations() {
                var staff_location = $("#staff-get-location").val();
                var final_assign_staff_location = [];
                $("#staff-get-location option:selected").each(function (index) {
                    var staff_location_id = $(this).attr("data-location-id");
                    final_assign_staff_location.push({
                        staff_location_get_id: staff_location_id,
                    });
                });
                post_data.assign_locations_in_staff = final_assign_staff_location;
            }
            staff_assign_locations();
            post_data.staff_work_day = JSON.stringify(staff_work_days);
            post_data.action = "bp_add_staff";
            post_data.nonce = TCN_BIND.nonce;
            $.post({
                url: TCN_BIND.GET_URL,
                data: post_data,
                dataType: "json",
                success: function (res) {
                    if (res.status === "success") {
                        $.toast({
                            text: res.message,
                            icon: 'success',
                            position: 'top-right',
                          });
                        location.replace("./admin.php?page=bookingor-staff");

                    }
                    else{
                        $.toast({
                            text: res.message,
                            icon: 'error',
                            position: 'top-right',
                          });
                    }
                },

            });
        }

        /**
         * Function to set the status of staff.
         */
        function status() {
            if ($(this).attr("name") === "status") {
                $("input[name='status']").val("0");
            } else {
                $("input[name='status']").val("1");
            }
        }


        $("#bp-add-staff").on("submit", staff_insert);
        $("#bp-staff-update").on("submit", update_staff);
        $(".bkinz-delete-staff").on("click", staff_delete);
        $(".status").on("click", status);
    });
})(jQuery);