(function ($) {
    'use strict';

    $(document).ready(function () {
        let currentStep = 0;
        const totalSteps = 7;
        let setupMode = 'demo'; // 'demo' or 'manual'
        let createdServiceId = null;
        let createdStaffId = null;
        let createdLocationId = null;

        // Cache DOM elements
        const $steps = $('.wizard-step-item');
        const $panes = $('.step-pane');
        const $btnNext = $('#btn-next');
        const $btnPrev = $('#btn-prev');
        const $footerNav = $('#wizard-footer-nav');
        const $btnSkip = $('#btn-skip');
        const $btnActivate = $('#btn-activate-license');
        const $btnFinish = $('#btn-finish-setup');
        const $linksContainer = $('#created-pages-links');

        // Initial State
        const savedStep = localStorage.getItem('bookingor_wizard_step');
        const savedMode = localStorage.getItem('bookingor_wizard_mode');

        // Better Approach: Reset if DB has no services (fresh start)
        const servicesCount = parseInt(bookingor_starter_local.services_count || 0, 10);

        if (servicesCount === 0) {
            localStorage.removeItem('bookingor_wizard_step');
            localStorage.removeItem('bookingor_wizard_mode');
            currentStep = 0;
            setupMode = 'demo';
            $('.manual-setup-step').hide();
        } else {
            if (savedStep !== null) {
                currentStep = parseInt(savedStep, 10);
            }

            if (savedMode) {
                setupMode = savedMode;
                if (setupMode === 'manual') {
                    $('.manual-setup-step').show();
                }
            }
        }

        updateWizardState();

        // Initialize Timepicker
        $('.time').timepicker({
            timeFormat: 'h:i A',
            step: 15,
            showDuration: true,
            scrollDefault: 'now'
        });

        // Business Hours Toggles
        $(document).on('change', '.removeDay', function () {
            const isChecked = $(this).is(':checked');
            const $row = $(this).closest('.row');
            const $inputs = $row.find('input.time');
            const $label = $(this).siblings('label');

            if (isChecked) {
                $inputs.prop('disabled', false).each(function () {
                    if (!$(this).val()) {
                        $(this).val(this.defaultValue || ($(this).hasClass('day-start') ? '09:00' : '17:00'));
                    }
                });
                $label.text('Available');
            } else {
                $inputs.prop('disabled', true);
                $label.text('Closed');
            }
        });

        // Next Button Click
        $btnNext.on('click', function () {
            if (!validateStep(currentStep)) {
                return;
            }

            const originalText = $(this).html();
            $(this).prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Loading...');

            saveStepData(currentStep).then(function () {
                if (currentStep === 2) {
                    // If on Demo Import step, jump to Booking step (Step 5)
                    currentStep = 5;
                } else {
                    currentStep++;
                }
                localStorage.setItem('bookingor_wizard_step', currentStep);
                updateWizardState();
            }).catch(function (err) {
                console.error("Save failed", err);
                // If demo import fails, we might still want to advance or handle error
                // For now, consistent with existing logic, we advance 1 step (to manual setup if Step 2 fails?)
                currentStep++;
                localStorage.setItem('bookingor_wizard_step', currentStep);
                updateWizardState();
            }).finally(function () {
                $btnNext.prop('disabled', false).html(originalText);
            });
        });

        // Previous Button Click
        $btnPrev.on('click', function () {
            if (currentStep > 0) {
                // If we are at Step 5 and came from Step 2 (skipped manual steps 3 & 4),
                // we should go back to Step 2.
                if (currentStep === 5 && setupMode === 'demo') {
                    currentStep = 2;
                } else {
                    currentStep--;
                }
                localStorage.setItem('bookingor_wizard_step', currentStep);
                updateWizardState();
            }
        });

        // Skip Button Click
        $btnSkip.on('click', function () {
            if (currentStep === 2) {
                setupMode = 'manual';
                localStorage.setItem('bookingor_wizard_mode', 'manual');
                $('.manual-setup-step').show();
                currentStep = 3; // Explicitly go to Step 3
                localStorage.setItem('bookingor_wizard_step', currentStep);
                updateWizardState();
            }
        });

        // Finish Button Click
        $btnFinish.on('click', function (e) {
            // No e.preventDefault() here because we want the link to follow through,
            // but we call AJAX in the background if needed.
            // Actually, better to prevent default, call AJAX, then redirect.
            e.preventDefault();
            const url = $(this).attr('href');
            const data = {
                action: 'bookingor_mark_setup_complete',
                nonce: bookingor_starter_local.nonce
            };

            $.post(bookingor_starter_local.ajax_url, data)
                .always(function () {
                    // Clear persistence
                    localStorage.removeItem('bookingor_wizard_step');
                    localStorage.removeItem('bookingor_wizard_mode');

                    // Hide Starter Installer from sidebar
                    $('li a[href*="page=bookingor-starter-installer"]').closest('li').hide();
                    window.location.href = url;
                });
        });

        // Demo Card Selection
        $(document).on('click', '.demo-card', function () {
            $('.demo-card').removeClass('border-primary shadow-sm').addClass('border-light');
            $(this).removeClass('border-light').addClass('border-primary shadow-sm');
            $(this).find('input[type="radio"]').prop('checked', true);
        });

        // Booking Design Selection
        $(document).on('click', '.design-card', function () {
            $('.design-card').removeClass('border-primary shadow-sm').addClass('border-light');
            $(this).removeClass('border-light').addClass('border-primary shadow-sm');
            $(this).find('input[type="radio"]').prop('checked', true);
        });

        function updateWizardState() {
            $steps.removeClass('active completed');
            $steps.each(function (index) {
                if (index < currentStep) {
                    $(this).addClass('completed');
                } else if (index === currentStep) {
                    $(this).addClass('active');
                }
            });

            $panes.removeClass('active').hide();
            $(`#step-${currentStep}`).addClass('active').fadeIn(400);

            if (currentStep === 0) {
                $btnPrev.css('visibility', 'hidden');
            } else {
                $btnPrev.css('visibility', 'visible');
            }

            if (currentStep === totalSteps - 1) {
                $footerNav.hide();
            } else {
                $footerNav.show();
            }

            if (currentStep === 2) {
                $btnSkip.show();
                $btnNext.text('Import & Check');
            } else {
                $btnSkip.hide();
                $btnNext.text('Next Step');
            }

            // Update step numbers based on visibility
            updateStepNumbers();
        }

        function updateStepNumbers() {
            let stepCounter = 1;
            $steps.each(function () {
                if ($(this).css('display') !== 'none') {
                    $(this).find('.wizard-step-circle').text(stepCounter);
                    stepCounter++;
                }
            });
        }

        function validateStep(stepIndex) {
            let isValid = true;
            const $pane = $(`#step-${stepIndex}`);
            const $inputs = $pane.find('input[required]:not(:disabled), input[type="text"]:visible, input[type="number"]:visible');

            $inputs.each(function () {
                if (!$(this).val()) {
                    $(this).addClass('is-invalid');
                    isValid = false;
                } else {
                    $(this).removeClass('is-invalid');
                }
            });

            if (stepIndex === 2) {
                if ($('input[name="demo_template"]:checked').length === 0) {
                    alert('Please select a demo template or click Skip.');
                    isValid = false;
                }
            }

            if (stepIndex === 5) {
                if ($('input[name="booking_design"]:checked').length === 0) {
                    alert('Please select a booking design.');
                    isValid = false;
                }
            }

            return isValid;
        }

        function saveStepData(stepIndex) {
            return new Promise((resolve, reject) => {
                let data = {};

                if (stepIndex === 0) {
                    data = {
                        action: 'profile_update_Options',
                        nonce: bookingor_starter_local.nonce,
                        business_name: $('#wizard_business_name').val(),
                        business_phone: $('#wizard_business_phone').val()
                    };
                }

                else if (stepIndex === 1) {
                    let business_hours_json = [];
                    $('.staff-week-day').each(function () {
                        const dayKey = $(this).data('day');
                        const $row = $(this).closest('.row');
                        const isAvailable = $row.find('.removeDay').is(':checked');
                        let dayObj = {};
                        if (isAvailable) {
                            const start = $(this).find('.day-start').val();
                            const end = $(this).find('.day-end').val();
                            dayObj[dayKey] = [start, end];
                            dayObj['breaks'] = [];
                        } else {
                            dayObj[dayKey] = 1;
                        }
                        business_hours_json.push(dayObj);
                    });

                    data = {
                        action: 'profile_update_Options',
                        nonce: bookingor_starter_local.nonce,
                        business_hours: JSON.stringify(business_hours_json)
                    };
                }

                else if (stepIndex === 2) {
                    setupMode = 'demo';
                    localStorage.setItem('bookingor_wizard_mode', 'demo');
                    $('.manual-setup-step').hide();
                    const selectedDemo = $('input[name="demo_template"]:checked').val();
                    data = {
                        action: 'bookingor_import_demo',
                        nonce: bookingor_starter_local.nonce,
                        demo_type: selectedDemo
                    };

                    $.post(bookingor_starter_local.ajax_url, data)
                        .done(response => {
                            if (response.success && response.data) {
                                createdServiceId = response.data.service_id;
                                createdStaffId = response.data.staff_id;
                                createdLocationId = response.data.location_id;
                            }
                            resolve(response);
                        })
                        .fail(err => reject(err));
                    return;
                }

                else if (stepIndex === 3) {
                    data = {
                        action: 'bookingor_save_wizard_service',
                        nonce: bookingor_starter_local.nonce,
                        category_name: $('#wizard_category_name').val(),
                        service_name: $('#wizard_service_name').val(),
                        service_cost: $('#wizard_service_cost').val(),
                        service_duration: $('#wizard_service_duration').val(),
                        service_duration_type: $('#wizard_service_duration_type').val(),
                        location_title: $('#wizard_location_title').val(),
                        location_address: $('#wizard_location_address').val()
                    };
                }

                else if (stepIndex === 4) {
                    data = {
                        action: 'bookingor_save_wizard_staff',
                        nonce: bookingor_starter_local.nonce,
                        staff_fname: $('#wizard_staff_fname').val(),
                        staff_lname: $('#wizard_staff_lname').val(),
                        staff_email: $('#wizard_staff_email').val(),
                        staff_phone: $('#wizard_staff_phone').val()
                    };
                }

                else if (stepIndex === 5) {
                    let selectedShortcode = $('input[name="booking_design"]:checked').closest('.design-card').data('shortcode');

                    // If design 6 is selected, inject ID's
                    if (selectedShortcode && selectedShortcode.includes('BOOKINGOR_DESIGN_6')) {
                        if (createdServiceId) {
                            selectedShortcode = selectedShortcode.replace('service=""', 'service="' + createdServiceId + '"');
                        }
                        if (createdStaffId) {
                            selectedShortcode = selectedShortcode.replace('staff=""', 'staff="' + createdStaffId + '"');
                        }
                        if (createdLocationId) {
                            selectedShortcode = selectedShortcode.replace('location=""', 'location="' + createdLocationId + '"');
                        }
                    }

                    data = {
                        action: 'bookingor_create_booking_page',
                        nonce: bookingor_starter_local.nonce,
                        shortcode: selectedShortcode
                    };

                    $.post(bookingor_starter_local.ajax_url, data)
                        .done(function (response) {
                            if (response.success && response.data.url) {
                                $('#link-booking-page').attr('href', response.data.url);
                            }
                            resolve(response);
                        })
                        .fail(err => reject(err));
                    return;
                }

                else if (stepIndex === 6) {
                    data = {
                        action: 'bookingor_create_dashboard_pages',
                        nonce: bookingor_starter_local.nonce,
                        customer_title: $('#customer_dashboard_title').val(),
                        staff_title: $('#staff_dashboard_title').val(),
                        login_title: $('#login_page_title').val()
                    };

                    $.post(bookingor_starter_local.ajax_url, data)
                        .done(function (response) {
                            if (response.success && response.data.pages) {
                                response.data.pages.forEach(page => {
                                    if (page.title === $('#customer_dashboard_title').val()) {
                                        $('#link-customer-dashboard').attr('href', page.url);
                                    } else if (page.title === $('#staff_dashboard_title').val()) {
                                        $('#link-staff-dashboard').attr('href', page.url);
                                    } else if (page.title === $('#login_page_title').val()) {
                                        $('#link-login-page').attr('href', page.url);
                                    }
                                });
                            }
                            resolve(response);
                        })
                        .fail(err => reject(err));
                    return;
                }

                else {
                    resolve();
                    return;
                }

                $.post(bookingor_starter_local.ajax_url, data)
                    .done(function (response) {
                        if (response.success && response.data) {
                            if (response.data.svc_id) createdServiceId = response.data.svc_id;
                            if (response.data.staff_id) createdStaffId = response.data.staff_id;
                            if (response.data.location_id || response.data.loc_id) createdLocationId = response.data.location_id || response.data.loc_id;
                        }
                        resolve(response);
                    })
                    .fail(function (err) {
                        reject(err);
                    });
            });
        }

        function breakTime(e) {
            $(".time").timepicker({
                timeFormat: "h:i A",
                step: 15,
                showDuration: true,
                scrollDefault: "now",
            });
            function timeValidate(e) {
                e.preventDefault();
                var validTime = $(this)
                    .val()
                    .match(/^((1[0-2]|0?[0-9]):[0-5]?[0-9]\s([ap][m])|((2[0-3]|[0-1]?[0-9]):[0-5][0-9]))$/);
                if (!validTime) {
                    var a = $(this).attr("data-time");
                    $(this).val(a);
                } else {
                    $(this).css("background", "transparent");
                }
            }
            $(".day-start, .break-start").on("changeTime", function (e) {
                e.preventDefault();
                var minTime = $(this).val();
                const convertTime12to24 = (time12h) => {
                    const [time, modifier] = time12h.split(" ");
                    let [hours, minutes] = time.split(":");
                    if (hours === "12") {
                        hours = "00";
                    }
                    if (modifier === "PM") {
                        hours = parseInt(hours, 10) + 12;
                    }
                    return `${hours}:${minutes}`;
                };
                var validTime = $(this)
                    .val()
                    .match(/^((1[0-2]|0?[0-9]):[0-5]?[0-9]\s([ap][m])|((2[0-3]|[0-1]?[0-9]):[0-5][0-9]))$/);
                if (!validTime) {
                    $(this).attr("data-time", minTime);
                }
                $(this).attr("value", convertTime12to24($(this).val()));
            });
            $(".time").on("blur", timeValidate);
            $(".day-end, .break-end").on("changeTime", function () {
                const convertTime12to24 = (time12h) => {
                    const [time, modifier] = time12h.split(" ");
                    let [hours, minutes] = time.split(":");
                    if (hours === "12") {
                        hours = "00";
                    }
                    if (modifier === "PM") {
                        hours = parseInt(hours, 10) + 12;
                    }
                    return `${hours}:${minutes}`;
                };
                var validTime = $(this)
                    .val()
                    .match(/^((1[0-2]|0?[0-9]):[0-5]?[0-9]\s([ap][m])|((2[0-3]|[0-1]?[0-9]):[0-5][0-9]))$/);
                if (!validTime) {
                    $(this).attr("data-time", $(this).val());
                }
                $(this).attr("value", convertTime12to24($(this).val()));
            });
            $("#week-start").timepicker({
                step: 15,
            });
            $("#week-end").timepicker({
                step: 15,
                showDuration: true,
            });
            $("#break-start").timepicker({
                step: 15,
            });
            $("#break-end").timepicker({
                step: 15,
            });
        }

        function breakTime_add(e) {
            e.preventDefault();
            breakTime();
            $(".week-start").timepicker({
                step: 15,
            });
            $(".week-end").timepicker({
                step: 15,
            });
            let breakTime_add_html = `<div class="added-break " id="added-break">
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
            var brkTime = $("<div>").addClass("added-break").html(breakTime_add_html);
            $(this).parent().parent().next().children().closest(".insert-break").append(brkTime);
            breakTime();
            $(".remove-break").on("click", removeBreak);
        }

        function removeBreak(e) {
            $(this).parent().parent().remove();
        }

        $(document).on('click', '.add-break-btn', breakTime_add);
        $(document).on('click', '.remove-break', removeBreak);
    });

})(jQuery);
