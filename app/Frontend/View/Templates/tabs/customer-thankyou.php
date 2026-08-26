<?php
// Exit if accessed directly
if (! defined('ABSPATH')) exit; ?>
<div id="final-show" class="bookingor-ft bookingor-d-none bk-pd-all f-height">
    <div class="custom-popup__close js-close-popup mb-2 bookingor-d-none"></div>
    <div class="row justify-content-between f-height align-items-center">
        <div class="bookingor-col-lg-12 bookingor-d-flex flex-column align-content-center align-items-center">
            <div class="min-chk-mrk">
                <svg class="checkmark" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 52 52">
                    <circle class="checkmark__circle" cx="26" cy="26" r="25" fill="none"></circle>
                    <path class="checkmark__check" fill="none" d="M14.1 27.2l7.1 7.2 16.7-16.8"></path>
                </svg>
            </div>
            <div class="t-cnter mt-4">
                <div id="bookingor-thank-you-text"><?php echo esc_html(get_option("bookingor_settings_booking_thank_you_text")); ?></div>
                <h2 id="bookingor-front-confirm-text"><?php echo esc_html(get_option("bookingor_settings_booking_confirm_text")); ?></h2>
            </div>
            <div class="bookingor-final-calendars-all">
                <div class="t-cnter bookingor-final-calendars-show">
                    <button type="button" id="bookingor-customer-add-google-calendar" class="bookingor-customer-thankyou-calendar bookingor-btn"><?php esc_html_e("Add to Google Calendar", "bookingor"); ?></button>
                    <button type="button" id="bookingor-customer-add-outlook-calendar" class="bookingor-customer-thankyou-calendar bookingor-btn"><?php esc_html_e("Add to Outlook Calendar", "bookingor"); ?></button>
                    <button type="button" id="bookingor-customer-add-yahoo-calendar" class="bookingor-customer-thankyou-calendar bookingor-btn"><?php esc_html_e("Add to Yahoo Calendar", "bookingor"); ?></button>
                    <button type="button" id="bookingor-customer-add-ical-calendar" class="bookingor-customer-thankyou-calendar bookingor-btn"><?php esc_html_e("Add to iCal", "bookingor"); ?></button>
                </div>
            </div>
        </div>
    </div>
</div>