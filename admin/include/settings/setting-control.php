<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;
//Load Composer"s autoloader
include plugin_dir_path(__FILE__)  . "./../../../vendor/autoload.php";
class settingsController
{
    /**
     * List of all available currencies.
     *
     * @var array
     */
    public $all_currency_list;
    /**
     * Prefix used for naming conventions in the booking system.
     *
     * @var string
     */
    public static $name_prefix = "bookingor";
    /**
     * Ajax function to send test email using current email settings
     *
     * @return void
     */
    public function bp_settings_email_test()
    {
        // phpcs:ignore WordPress.Security.NonceVerification.Recommended
        if (isset($_REQUEST["action"])) { // phpcs:disable WordPress.Security.NonceVerification.Missing -- Verified elsewhere.
            $mail_type = get_option($this->name_prefix . "_settings_email_type");
            $senderName = get_option($this->name_prefix . "_settings_wp_sender_name");
            $to = get_option($this->name_prefix . "_settings_wp_email_sender");
            if ($mail_type === "SMTP") {
                $subject = "Test Email";
                $body = "Test Email Via SMTP Configuration";
                BK_NGOR_emailNotification::sendEmail($to, $subject, $body);
            }
            // fix test sending email issue
            else if ($mail_type === "wp_mail") {
                $subject = "Test Email";
                $body = "Test Email Via WP Mail";
            }
            die;
        }
    }
    /**
     * This function is used to add all the options used in the plugin.
     * 
     * This function is called when the plugin is activated.
     * 
     * This function adds the default values for all the options.
     * 
     * @return void
     */
    public static function Adds_Options()
    {
        add_option(self::$name_prefix . "_settings_currency_symbol", "$");
        add_option(self::$name_prefix . "_settings_calender_format", "monthly");
        add_option(self::$name_prefix . "_settings_calender_days", "10");
        add_option(self::$name_prefix . "_settings_category_frontend", "required");
        add_option(self::$name_prefix . "_settings_service_frontend", "required");
        add_option(self::$name_prefix . "_settings_staff_frontend", "required");
        // convert Duration 
        add_option(self::$name_prefix . "_settings_convert_duration", "minutes-to-hours");
        //stripe
        add_option(self::$name_prefix . "_settings_stripe_sandbox_public_key", "");
        add_option(self::$name_prefix . "_settings_stripe_sandbox_secret_key", "");
        add_option(self::$name_prefix . "_settings_stripe_live_public_key", "");
        add_option(self::$name_prefix . "_settings_stripe_live_secret_key", "");
        add_option(self::$name_prefix . "_settings_stripe_active", "off");
        add_option(self::$name_prefix . "_settings_stripe_sandbox", "off");
        //paypal
        add_option(self::$name_prefix . "_settings_paypal_sandbox_client_id", "");
        add_option(self::$name_prefix . "_settings_paypal_sandbox_client_secret", "");
        add_option(self::$name_prefix . "_settings_paypal_live_client_id", "");
        add_option(self::$name_prefix . "_settings_paypal_live_client_secret", "");
        add_option(self::$name_prefix . "_settings_paypal_active", "off");
        add_option(self::$name_prefix . "_settings_paypal_sandbox", "off");
        // zoom
        add_option(self::$name_prefix . "_settings_zoom_active", "");
        add_option(self::$name_prefix . "_settings_zoom_account_id", "");
        add_option(self::$name_prefix . "_settings_zoom_client_id", "");
        add_option(self::$name_prefix . "_settings_zoom_client_secret", "");
        add_option(self::$name_prefix . "_settings_zoom_meeting_title", "[#service_name]");
        add_option(self::$name_prefix . "_settings_zoom_meeting_description", "[#service_description]");

        // twilio
        add_option(self::$name_prefix . "_settings_twilio_active", "");
        add_option(self::$name_prefix . "_settings_twilio_account_id", "");
        add_option(self::$name_prefix . "_settings_twilio_account_sid_key", "");
        add_option(self::$name_prefix . "_settings_twilio_auth_token_secret_key", "");
        add_option(self::$name_prefix . "_settings_twilio_phone_number", "");

        // google Calender 
        add_option(self::$name_prefix . "_settings_google_calendar_active", "");
        add_option(self::$name_prefix . "_settings_google_calendar_client_id", "");
        add_option(self::$name_prefix . "_settings_google_calendar_client_secret", "");
        add_option(self::$name_prefix . "_settings_google_calendar_redirect_uri", "");
        add_option(self::$name_prefix . "_settings_google_calendar_event_title", "");
        add_option(self::$name_prefix . "_settings_google_calendar_event_description", "");
        // google maps bp_settings_google_maps_api_key
        add_option(self::$name_prefix . "_settings_google_maps_api_key", "");
        // woocommerce
        add_option(self::$name_prefix . "_settings_woocommcerce_payment_active", "off");
        add_option(self::$name_prefix . "_settings_woocommcerce_payment_page", "woocommerce-checkout");
        add_option(self::$name_prefix . "_settings_woocommerce_text_description", "");
        // email Type setting 
        add_option(self::$name_prefix . "_settings_email_type", "smtp");
        // default time slot 
        add_option(self::$name_prefix . "_settings_default_time_slot", 1);
        //email setings
        add_option(self::$name_prefix . "_settings_wp_email_sender", get_option("admin_email"));
        add_option(self::$name_prefix . "_settings_wp_sender_name", get_option("blogname"));
        add_option(self::$name_prefix . "_settings_SMTP_Host", "");
        add_option(self::$name_prefix . "_settings_SMTP_Port", "");
        add_option(self::$name_prefix . "_settings_SMTP_Source", "");
        add_option(self::$name_prefix . "_settings_SMTP_Username", "");
        add_option(self::$name_prefix . "_settings_SMTP_email_name", "");
        add_option(self::$name_prefix . "_settings_SMTP_Password", "");
        add_option(self::$name_prefix . "_options_service_cancel", "");
        add_option(self::$name_prefix . "_options_service_before_book", "");
        // booking status 
        add_option(self::$name_prefix . "_settings_default_booking_status", "approved");
        // customer settings
        add_option(self::$name_prefix . "_settings_customer_create_account", "off");
        add_option(self::$name_prefix . "_settings_customer_delete_account", "");
        add_option(self::$name_prefix . "_settings_customer_set_username", "");
        add_option(self::$name_prefix . "_settings_customer_google_signin", "");
        add_option(self::$name_prefix . "_settings_customer_facebook_signin", "");
        // staff settings
        add_option(self::$name_prefix . "_settings_staff_create_account", "");
        add_option(self::$name_prefix . "_settings_staff_delete_account", "");
        add_option(self::$name_prefix . "_settings_staff_google_signin", "");
        add_option(self::$name_prefix . "_settings_staff_facebook_signin", "");
        add_option(self::$name_prefix . "_settings_staff_allow_account", "off");
        // date setting
        add_option(self::$name_prefix . "_date_format", "d-m-Y");
        // time setting
        add_option(self::$name_prefix . "_time_format", "g:i a");
        // change currency position
        add_option(self::$name_prefix . "_currency_position_change", "cur-poz-strt-no-sp");
        // currency decimal point
        add_option(self::$name_prefix . "_currency_decimal_point", "2");
        //default currency set:
        add_option(self::$name_prefix . "_settings_country_currency", "USD");
        // default time sheet 
        add_option(self::$name_prefix . "_settings_default_time_sheet", "business-time-sheet");
        // UI Category
        add_option(self::$name_prefix . "_settings_category_active", "on");
        add_option(self::$name_prefix . "_settings_service_active", "on");
        add_option(self::$name_prefix . "_settings_staff_active", "on");
        add_option(self::$name_prefix . "_settings_location_active", "off");
        add_option(self::$name_prefix . "_settings_customer_details_active", "on");
        add_option(self::$name_prefix . "_settings_customer_payment_active", "on");
        add_option(self::$name_prefix . "_settings_category_images_icons", "show-icons");
        // business
        add_option(self::$name_prefix . "_settings_business_details_active", "off");
        add_option(self::$name_prefix . "_settings_business_logo_required", "off");
        add_option(self::$name_prefix . "_settings_business_name_required", "off");
        add_option(self::$name_prefix . "_settings_business_phone_required", "off");
        add_option(self::$name_prefix . "_settings_business_description_required", "off");
        add_option(self::$name_prefix . "_settings_business_email_required", "off");
        add_option(self::$name_prefix . "_settings_logo_required", "off");
        add_option(self::$name_prefix . "_settings_category_required", "on");
        add_option(self::$name_prefix . "_settings_service_required", "on");
        add_option(self::$name_prefix . "_settings_location_required", "on");
        add_option(self::$name_prefix . "_settings_staff_required", "on");
        add_option(self::$name_prefix . "_settings_category_name", "Category");
        add_option(self::$name_prefix . "_settings_service_name", "Services");
        add_option(self::$name_prefix . "_settings_extra_required", "on");
        add_option(self::$name_prefix . "_settings_extra_name", "Extra");
        add_option(self::$name_prefix . "_settings_location_name", "Location");
        add_option(self::$name_prefix . "_settings_staff_name", "Staff");
        add_option(self::$name_prefix . "_settings_date_time_name", "Date & Time");
        add_option(self::$name_prefix . "_settings_customer_book_name", "Cart");
        add_option(self::$name_prefix . "_settings_customer_payment_name", "Payment");
        // recurring Book
        add_option(self::$name_prefix . "_settings_repeat_book_name", "Recurring Booking");
        add_option(self::$name_prefix . "_settings_repeat_upcoming_booking_text", "Next upcoming bookings");
        add_option(self::$name_prefix . "_settings_repeat_every_text", "Repeat Every");
        add_option(self::$name_prefix . "_settings_repeat_booking_end_text", "Booking End on");
        add_option(self::$name_prefix . "_settings_repeat_pick_date_text", "Pick Date");

        // service show
        add_option(self::$name_prefix . "_settings_service_price_show", "on");
        add_option(self::$name_prefix . "_settings_service_duration_show", "on");
        add_option(self::$name_prefix . "_settings_service_description_show", "off");
        add_option(self::$name_prefix . "_settings_service_capacity_show", "on");
        add_option(self::$name_prefix . "_settings_service_images_icons", "show-icons");
        add_option(self::$name_prefix . "_setting_category_position", 1);
        add_option(self::$name_prefix . "_settings_service_position", 2);
        add_option(self::$name_prefix . "_settings_staff_position", 3);
        add_option(self::$name_prefix . "_settings_location_position", 4);
        add_option(self::$name_prefix . "_settings_date_time_position", 4);
        add_option(self::$name_prefix . "_settings_repeat_position", 5);
        add_option(self::$name_prefix . "_settings_default_calendar", "30-days-calendar");
        add_option(self::$name_prefix . "_settings_color_sidebar", "#F7F7FF");
        add_option(self::$name_prefix . "_settings_color_sidebar_text", "#a9a7a7");
        add_option(self::$name_prefix . "_settings_color_sidebar_text_active", "#000");
        add_option(self::$name_prefix . "_settings_color_continue_button_background", "hsl(250, 51%, 56%)");
        add_option(self::$name_prefix . "_settings_color_continue_button_text", "#fff");
        add_option(self::$name_prefix . "_settings_color_back_button_background", "hsl(250, 51%, 56%)");
        add_option(self::$name_prefix . "_settings_color_back_button_text", "#fff");
        add_option(self::$name_prefix . "_settings_color_hover_border", "#7752DD");
        add_option(self::$name_prefix . "_settings_color_bg_border", "#7752DD");
        add_option(self::$name_prefix . "_settings_back_button_text", "Back");
        add_option(self::$name_prefix . "_settings_continue_button_text", "Continue");
        add_option(self::$name_prefix . "_settings_customer_payment_required", "on");
        add_option(self::$name_prefix . "_settings_customer_details_required", "on");
        add_option(self::$name_prefix . "_settings_cart_information_required", "on");

        add_option(self::$name_prefix . "_settings_background_border_active", "1px");
        add_option(self::$name_prefix . "_settings_background_border_design_1_active", "1px");
        add_option(self::$name_prefix . "_settings_background_border_design_1_color", "#ccc");
        add_option(self::$name_prefix . "_settings_background_border_color", "#5e37d5");
        add_option(self::$name_prefix . "_settings_background_design_1_radius", "0px");
        add_option(self::$name_prefix . "_settings_background_radius", "16px");
        add_option(self::$name_prefix . "_settings_buttons_border_active", "0px");
        add_option(self::$name_prefix . "_settings_buttons_radius", "10px");
        add_option(self::$name_prefix . "_settings_buttons_border_color", "#000");
        add_option(self::$name_prefix . "_settings_fonts_headings", "");
        add_option(self::$name_prefix . "_settings_fonts_all_other", "");
        add_option(self::$name_prefix . "_settings_customer_first_name_active", "on");
        add_option(self::$name_prefix . "_settings_customer_last_name_active", "on");
        add_option(self::$name_prefix . "_settings_customer_email_active", "on");
        add_option(self::$name_prefix . "_settings_customer_phone_active", "on");

        add_option(self::$name_prefix . "_settings_customer_first_name_label", "First Name");
        add_option(self::$name_prefix . "_settings_customer_last_name_label", "Last Name");
        add_option(self::$name_prefix . "_settings_customer_email_label", "Email");
        add_option(self::$name_prefix . "_settings_customer_phone_label", "Phone");
        add_option(self::$name_prefix . "_settings_pay_on_visit_name", "Pay On Visit");
        add_option(self::$name_prefix . "_settings_pay_on_paypal_name", "Paypal");
        add_option(self::$name_prefix . "_settings_pay_on_stripe_name", "Debit and Credit Card");
        add_option(self::$name_prefix . "_settings_booking_thank_you_text", "Thank you");
        add_option(self::$name_prefix . "_settings_booking_confirm_text", "Booking Confirmed");
        add_option(self::$name_prefix . "_settings_location_city", "on");
        add_option(self::$name_prefix . "_settings_location_address", "on");
        add_option(self::$name_prefix . "_settings_location_phone", "on");
        add_option(self::$name_prefix . "_settings_design_3_active_color_text", "#ccc");
        add_option(self::$name_prefix . "_settings_time_name", "Pick Time");
    }
    /**
     * Update booking settings
     *
     * @return void
     */
    public static function bp_settings_update()
    {
        // phpcs:ignore WordPress.Security.NonceVerification.Recommended
        if (isset($_REQUEST["action"])) {
            update_option(self::$name_prefix . "_settings_currency_symbol", sanitize_text_field(wp_unslash($_POST["bpro_settings_Country_price_symobl"] ?? "")));
            update_option(self::$name_prefix . "_settings_country_currency", sanitize_text_field(wp_unslash($_POST["settings_country_currency"] ?? "")));
            update_option(self::$name_prefix . "_settings_default_time_slot", sanitize_text_field(wp_unslash($_POST["bpro_settings_default_time_slot"] ?? "")));
            // convert Duration
            update_option(self::$name_prefix . "_settings_convert_duration", sanitize_text_field(wp_unslash($_POST["settings_duration_convert"] ?? "")));

            // woocommerce
            update_option(self::$name_prefix . "_settings_woocommcerce_payment_page", sanitize_text_field(wp_unslash($_POST["woocommerce_payment_page"] ?? "")));
            update_option(self::$name_prefix . "_settings_woocommcerce_payment_active", isset($_POST["payment_woocommerce_active"]) ? sanitize_text_field(wp_unslash($_POST["payment_woocommerce_active"])) : 'off');            // sandbox
            update_option(self::$name_prefix . "_settings_paypal_sandbox_client_id", sanitize_text_field(wp_unslash($_POST["payment_paypal_sandbox_client_id"] ?? "")));
            update_option(self::$name_prefix . "_settings_paypal_sandbox_client_secret", sanitize_text_field(wp_unslash($_POST["payment_paypal_sandbox_client_secret"] ?? "")));

            // email Type Setting
            update_option(self::$name_prefix . "_settings_email_type", sanitize_text_field(wp_unslash($_POST["settings_email_type"] ?? "")));
            //wp_mail sender
            update_option(self::$name_prefix . "_settings_wp_email_sender", sanitize_text_field(wp_unslash($_POST["bkinz_setting_wp_sender_email"] ?? "")));
            update_option(self::$name_prefix . "_settings_wp_sender_name", sanitize_text_field(wp_unslash($_POST["bkinz_setting_wp_email_sender_name"] ?? "")));
            update_option(self::$name_prefix . "_settings_SMTP_Host", sanitize_text_field(wp_unslash($_POST["bkinz_setting_SMTP_host"] ?? "")));
            update_option(self::$name_prefix . "_settings_SMTP_Port", sanitize_text_field(wp_unslash($_POST["bkinz_setting_SMTP_port"] ?? "")));
            update_option(self::$name_prefix . "_settings_SMTP_Source", sanitize_text_field(wp_unslash($_POST["bkinz_setting_SMTP_source"] ?? "")));
            update_option(self::$name_prefix . "_settings_SMTP_Username", sanitize_text_field(wp_unslash($_POST["bkinz_setting_SMTP_username"] ?? "")));
            update_option(self::$name_prefix . "_settings_SMTP_email_name", sanitize_text_field(wp_unslash($_POST["setting_SMTP_email_name"] ?? "")));
            update_option(self::$name_prefix . "_settings_SMTP_Password", sanitize_text_field(wp_unslash($_POST["bkinz_setting_SMTP_password"] ?? "")));
            // default booking status
            update_option(self::$name_prefix . "_settings_default_booking_status", sanitize_text_field(wp_unslash($_POST["bkinz_setting_default_booking_status"] ?? "")));
            // date_format
            update_option(self::$name_prefix . "_date_format", sanitize_text_field(wp_unslash($_POST["bkinz_setting_date_format"] ?? "")));
            // time format 
            update_option(self::$name_prefix . "_time_format", sanitize_text_field(wp_unslash($_POST["bkinz_setting_time_format"] ?? "")));
            // currency change format currency_position_change
            update_option(self::$name_prefix . "_currency_position_change", sanitize_text_field(wp_unslash($_POST["bkinz_setting_currency_position"] ?? "")));
            // currency decimals change
            update_option(self::$name_prefix . "_currency_decimal_point", sanitize_text_field(wp_unslash($_POST["bkinz_setting_currency_decimal"] ?? "")));
            // customer role update 
            update_option(self::$name_prefix . "_settings_customer_create_account", sanitize_text_field(wp_unslash($_POST["settings_customer_create_account"] ?? "")));
            // staff role
            update_option(self::$name_prefix . "_settings_default_time_sheet", sanitize_text_field(wp_unslash($_POST["bookingor_setting_set_default_time_sheet"] ?? "")));
            update_option(self::$name_prefix . "_settings_category_active", sanitize_text_field(wp_unslash($_POST["category_front_active"] ?? "")));
            update_option(self::$name_prefix . "_settings_service_active", sanitize_text_field(wp_unslash($_POST["service_front_active"] ?? "")));
            update_option(self::$name_prefix . "_settings_staff_active", isset($_POST["staff_front_active"]) ? sanitize_text_field(wp_unslash($_POST["staff_front_active"])) : '');
            update_option(self::$name_prefix . "_settings_location_active", isset($_POST["location_front_active"]) ? sanitize_text_field(wp_unslash($_POST["location_front_active"])) : '');
            update_option(self::$name_prefix . "_settings_business_details_active", sanitize_text_field(wp_unslash($_POST["settings_business_details_active"] ?? "")));
            update_option(self::$name_prefix . "_settings_category_required", isset($_POST["settings_category_required"]) ? sanitize_text_field(wp_unslash($_POST["settings_category_required"])) : '');
            update_option(self::$name_prefix . "_settings_service_required", isset($_POST["settings_service_required"]) ? sanitize_text_field(wp_unslash($_POST["settings_service_required"])) : '');
            update_option(self::$name_prefix . "_settings_staff_required", isset($_POST["settings_staff_required"]) ? sanitize_text_field(wp_unslash($_POST["settings_staff_required"])) : '');
            update_option(self::$name_prefix . "_settings_location_required", isset($_POST["settings_location_required"]) ? sanitize_text_field(wp_unslash($_POST["settings_location_required"])) : '');
            update_option(self::$name_prefix . "_settings_category_name", sanitize_text_field(wp_unslash($_POST["settings_category_name"] ?? "")));
            update_option(self::$name_prefix . "_settings_service_name", sanitize_text_field(wp_unslash($_POST["settings_service_name"] ?? "")));
            update_option(self::$name_prefix . "_settings_extra_name", sanitize_text_field(wp_unslash($_POST["settings_extra_name"] ?? "")));
            update_option(self::$name_prefix . "_settings_staff_name", sanitize_text_field(wp_unslash($_POST["settings_staff_name"] ?? "")));
            update_option(self::$name_prefix . "_settings_location_name", sanitize_text_field(wp_unslash($_POST["settings_location_name"] ?? "")));
            update_option(self::$name_prefix . "_settings_time_name", sanitize_text_field(wp_unslash($_POST["settings_timing_name"] ?? "")));
            update_option(self::$name_prefix . "_settings_customer_book_name", sanitize_text_field(wp_unslash($_POST["settings_customer_book_name"] ?? "")));
            update_option(self::$name_prefix . "_settings_customer_payment_name", sanitize_text_field(wp_unslash($_POST["settings_customer_payment_name"] ?? "")));
            update_option(self::$name_prefix . "_settings_category_position", isset($_POST["settings_category_set_position"]) ? sanitize_text_field(wp_unslash($_POST["settings_category_set_position"])) : '');
            update_option(self::$name_prefix . "_settings_service_position", isset($_POST["settings_service_set_position"]) ? sanitize_text_field(wp_unslash($_POST["settings_service_set_position"])) : '');
            update_option(self::$name_prefix . "_settings_staff_position", isset($_POST["settings_staff_set_position"]) ? sanitize_text_field(wp_unslash($_POST["settings_staff_set_position"])) : '');
            update_option(self::$name_prefix . "_settings_location_position", isset($_POST["settings_location_set_position"]) ? sanitize_text_field(wp_unslash($_POST["settings_location_set_position"])) : '');
            update_option(self::$name_prefix . "_settings_repeat_position", isset($_POST["settings_repeat_set_position"]) ? sanitize_text_field(wp_unslash($_POST["settings_repeat_set_position"])) : '');
            update_option(self::$name_prefix . "_settings_default_calendar", isset($_POST["settings_default_set_calendar"]) ? sanitize_text_field(wp_unslash($_POST["settings_default_set_calendar"])) : '');            // service show
            update_option(self::$name_prefix . "_settings_service_price_show", sanitize_text_field(wp_unslash($_POST["settings_service_price_show"] ?? "")));
            update_option(self::$name_prefix . "_settings_service_duration_show", sanitize_text_field(wp_unslash($_POST["settings_service_duration_show"] ?? "")));
            update_option(self::$name_prefix . "_settings_service_capacity_show", isset($_POST["settings_service_capacity_show"]) ? sanitize_text_field(wp_unslash($_POST["settings_service_capacity_show"])) : '');
            update_option(self::$name_prefix . "_settings_service_images_icons", sanitize_text_field(wp_unslash($_POST["settings_service_images_icons"] ?? "")));
            update_option(self::$name_prefix . "_settings_category_images_icons", sanitize_text_field(wp_unslash($_POST["settings_category_images_icons"] ?? "")));
            // business
            update_option(self::$name_prefix . "_settings_business_name_required", sanitize_text_field(wp_unslash(isset($_POST["settings_business_name_required"]) ? $_POST["settings_business_name_required"] : "off")));
            update_option(self::$name_prefix . "_settings_business_description_required", sanitize_text_field(wp_unslash(isset($_POST["settings_business_description_required"]) ? $_POST["settings_business_description_required"] : "off")));
            update_option(self::$name_prefix . "_settings_business_logo_required", sanitize_text_field(wp_unslash($_POST["settings_business_logo_required"] ?? "off")));
            update_option(self::$name_prefix . "_settings_business_email_required", sanitize_email(wp_unslash($_POST["settings_business_email_required"] ?? "off")));
            update_option(self::$name_prefix . "_settings_business_phone_required", sanitize_text_field(wp_unslash($_POST["settings_business_phone_required"] ?? "off")));
            // colors
            update_option(self::$name_prefix . "_settings_color_sidebar", sanitize_hex_color(wp_unslash($_POST["setting_color_sidebar"] ?? ""))); //setting_color_border
            update_option(self::$name_prefix . "_settings_color_sidebar_text", sanitize_hex_color(wp_unslash($_POST["setting_color_sidebar_text"] ?? "")));
            update_option(self::$name_prefix . "_settings_color_sidebar_text_active", sanitize_hex_color(wp_unslash($_POST["setting_color_sidebar_text_active"] ?? "")));
            update_option(self::$name_prefix . "_settings_color_border", sanitize_hex_color(wp_unslash($_POST["setting_color_border"] ?? "")));
            update_option(self::$name_prefix . "_settings_color_continue_button_background", sanitize_hex_color(wp_unslash($_POST["setting_color_continue_button_background"] ?? "")));
            update_option(self::$name_prefix . "_settings_color_continue_button_text", sanitize_text_field(wp_unslash($_POST["setting_color_continue_button_text"] ?? "")));
            update_option(self::$name_prefix . "_settings_color_back_button_background", sanitize_hex_color(wp_unslash($_POST["setting_color_back_button_background"] ?? "")));
            update_option(self::$name_prefix . "_settings_color_back_button_text", sanitize_hex_color(wp_unslash($_POST["setting_color_back_button_text"] ?? "")));
            update_option(self::$name_prefix . "_settings_back_button_text", sanitize_text_field(wp_unslash($_POST["settings_back_button_text"] ?? "")));
            update_option(self::$name_prefix . "_settings_continue_button_text", sanitize_text_field(wp_unslash($_POST["settings_continue_button_text"] ?? "")));
            $response = [
                'status' => htmlspecialchars('success'),
                'message' => htmlspecialchars('Settings updated successfully')
            ];
            echo wp_json_encode($response);;
            exit;
        }
    }
    public static function bp_settings_get_data()
    {
        // phpcs:ignore WordPress.Security.NonceVerification.Recommended
        if (isset($_REQUEST["action"])) {
            $dcimal_point =  get_option(self::$name_prefix . "_currency_decimal_point");
            $font_family = get_option('stylesheet')->font_family;

            $stripe_data = array(
                'bookingor_business_timesheet' => get_option(self::$name_prefix . "_business_hours"),
                'is_woocommerce_active' => get_option(self::$name_prefix . "_settings_woocommcerce_payment_active"),
                'active_category' => get_option(self::$name_prefix . "_settings_category_active"),
                'active_service' => get_option(self::$name_prefix . "_settings_service_active"),
                'active_staff' => get_option(self::$name_prefix . "_settings_staff_active"),
                'active_location' => get_option(self::$name_prefix . "_settings_location_active"),
                'category_required' => get_option(self::$name_prefix . "_settings_category_required"),
                'default_time_sheet' => get_option(self::$name_prefix . "_settings_default_time_sheet"),
                'css_border_color' => get_option(self::$name_prefix . "_settings_color_border"),
                'date_format' => get_option(self::$name_prefix . "_date_format"),
                'decimal_point' => get_option(self::$name_prefix . "_currency_decimal_point"),
                'price_symbol' => get_option(self::$name_prefix . "_settings_currency_symbol"),
                "boookingor_css" => array(
                    "bookingor_color_border" => get_option(self::$name_prefix . "_settings_color_border"),
                    "sidebar_1" => get_option(self::$name_prefix . "_settings_color_sidebar"),
                    "full_day_selected" => get_option(self::$name_prefix . "bkinz-day-full.selected"),
                    "sidebar_text" => get_option(self::$name_prefix . "_settings_color_sidebar_text"),
                    "sidebar_text_active" => get_option(self::$name_prefix . "_settings_color_sidebar_text_active"),
                    "search_bars" => get_option(self::$name_prefix . "_settings_color_continue_button_background"),
                    "background_border_active" => get_option(self::$name_prefix . "_settings_background_border_active"),
                    "background_border_color" => get_option(self::$name_prefix . "_settings_background_border_color"),
                    "background_border_radius" => get_option(self::$name_prefix . "_settings_background_radius"),
                    "button_border_active" => get_option(self::$name_prefix . "_settings_buttons_border_active"),
                    "button_border_color" => get_option(self::$name_prefix . "_settings_buttons_border_color"),
                    "button_border_radius" => get_option(self::$name_prefix . "_settings_buttons_radius"),
                    "heading_font_family"  => get_option(self::$name_prefix . "_settings_fonts_headings"),
                    "all_other_font_family"  => get_option(self::$name_prefix . "_settings_fonts_all_other"),
                    "theme_font_family" => $font_family,
                ),
                "bookingor_cont_btn" => array(
                    "bg" => get_option(self::$name_prefix . "_settings_color_continue_button_background"),
                    "clr" => get_option(self::$name_prefix . "_settings_color_continue_button_text"),
                ),
                "bookingor_btn_back"   => array(
                    "bg" => get_option(self::$name_prefix . "_settings_color_back_button_background"),
                    "clr" => get_option(self::$name_prefix . "_settings_color_back_button_text"),
                )
            );
            echo wp_json_encode($stripe_data);
            die();
        }
    }


    /**
     * Returns an array of currency codes and their respective names and symbols.
     *
     * @return array
     */
    public static function Currency_lists()
    {
        return array(
            "AFA" => array("name" => "Afghan Afghani",                          "symbol" => "؋"),
            "ALL" => array("name" => "Albanian Lek",                            "symbol" => "Lek"),
            "DZD" => array("name" => "Algerian Dinar",                          "symbol" => "دج"),
            "AOA" => array("name" => "Angolan Kwanza",                          "symbol" => "Kz"),
            "ARS" => array("name" => "Argentine Peso",                          "symbol" => "$"),
            "AMD" => array("name" => "Armenian Dram",                           "symbol" => "֏"),
            "AWG" => array("name" => "Aruban Florin",                           "symbol" => "ƒ"),
            "AUD" => array("name" => "Australian Dollar",                       "symbol" => "$"),
            "AZN" => array("name" => "Azerbaijani Manat",                       "symbol" => "m"),
            "BSD" => array("name" => "Bahamian Dollar",                         "symbol" => "B$"),
            "BHD" => array("name" => "Bahraini Dinar",                          "symbol" => ".د.ب"),
            "BDT" => array("name" => "Bangladeshi Taka",                        "symbol" => "৳"),
            "BBD" => array("name" => "Barbadian Dollar",                        "symbol" => "Bds$"),
            "BYR" => array("name" => "Belarusian Ruble",                        "symbol" => "Br"),
            "BEF" => array("name" => "Belgian Franc",                           "symbol" => "fr"),
            "BZD" => array("name" => "Belize Dollar",                           "symbol" => "$"),
            "BMD" => array("name" => "Bermudan Dollar",                         "symbol" => "$"),
            "BTN" => array("name" => "Bhutanese Ngultrum",                      "symbol" => "Nu."),
            "BTC" => array("name" => "Bitcoin",                                 "symbol" => "฿"),
            "BOB" => array("name" => "Bolivian Boliviano",                      "symbol" => "Bs."),
            "BAM" => array("name" => "Bosnia",                                  "symbol" => "KM"),
            "BWP" => array("name" => "Botswanan Pula",                          "symbol" => "P"),
            "BRL" => array("name" => "Brazilian Real",                          "symbol" => "R$"),
            "GBP" => array("name" => "British Pound Sterling",                  "symbol" => "£"),
            "BND" => array("name" => "Brunei Dollar",                           "symbol" => "B$"),
            "BGN" => array("name" => "Bulgarian Lev",                           "symbol" => "Лв."),
            "BIF" => array("name" => "Burundian Franc",                         "symbol" => "FBu"),
            "KHR" => array("name" => "Cambodian Riel",                          "symbol" => "KHR"),
            "CAD" => array("name" => "Canadian Dollar",                         "symbol" => "$"),
            "CVE" => array("name" => "Cape Verdean Escudo",                     "symbol" => "$"),
            "KYD" => array("name" => "Cayman Islands Dollar",                   "symbol" => "$"),
            "XOF" => array("name" => "CFA Franc BCEAO",                         "symbol" => "CFA"),
            "XAF" => array("name" => "CFA Franc BEAC",                          "symbol" => "FCFA"),
            "XPF" => array("name" => "CFP Franc",                               "symbol" => "₣"),
            "CLP" => array("name" => "Chilean Peso",                            "symbol" => "$"),
            "CNY" => array("name" => "Chinese Yuan",                            "symbol" => "¥"),
            "COP" => array("name" => "Colombian Peso",                          "symbol" => "$"),
            "KMF" => array("name" => "Comorian Franc",                          "symbol" => "CF"),
            "CDF" => array("name" => "Congolese Franc",                         "symbol" => "FC"),
            "CRC" => array("name" => "Costa Rican ColÃ³n",                      "symbol" => "₡"),
            "HRK" => array("name" => "Croatian Kuna",                           "symbol" => "kn"),
            "CUC" => array("name" => "Cuban Convertible Peso",                  "symbol" => "$, CUC"),
            "CZK" => array("name" => "Czech Republic Koruna",                   "symbol" => "Kč"),
            "DKK" => array("name" => "Danish Krone",                            "symbol" => "Kr."),
            "DJF" => array("name" => "Djiboutian Franc",                        "symbol" => "Fdj"),
            "DOP" => array("name" => "Dominican Peso",                          "symbol" => "$"),
            "XCD" => array("name" => "East Caribbean Dollar",                   "symbol" => "$"),
            "EGP" => array("name" => "Egyptian Pound",                          "symbol" => "ج.م"),
            "ERN" => array("name" => "Eritrean Nakfa",                          "symbol" => "Nfk"),
            "EEK" => array("name" => "Estonian Kroon",                          "symbol" => "kr"),
            "ETB" => array("name" => "Ethiopian Birr",                          "symbol" => "Nkf"),
            "EUR" => array("name" => "Euro",                                    "symbol" => "€"),
            "FKP" => array("name" => "Falkland Islands Pound",                  "symbol" => "£"),
            "FJD" => array("name" => "Fijian Dollar",                           "symbol" => "FJ$"),
            "GMD" => array("name" => "Gambian Dalasi",                          "symbol" => "D"),
            "GEL" => array("name" => "Georgian Lari",                           "symbol" => "ლ"),
            "DEM" => array("name" => "German Mark",                             "symbol" => "DM"),
            "GHS" => array("name" => "Ghanaian Cedi",                           "symbol" => "GH₵"),
            "GIP" => array("name" => "Gibraltar Pound",                         "symbol" => "£"),
            "GRD" => array("name" => "Greek Drachma",                           "symbol" => "₯, Δρχ, Δρ"),
            "GTQ" => array("name" => "Guatemalan Quetzal",                      "symbol" => "Q"),
            "GNF" => array("name" => "Guinean Franc",                           "symbol" => "FG"),
            "GYD" => array("name" => "Guyanaese Dollar",                        "symbol" => "$"),
            "HTG" => array("name" => "Haitian Gourde",                          "symbol" => "G"),
            "HNL" => array("name" => "Honduran Lempira",                        "symbol" => "L"),
            "HKD" => array("name" => "Hong Kong Dollar",                        "symbol" => "$"),
            "HUF" => array("name" => "Hungarian Forint",                        "symbol" => "Ft"),
            "ISK" => array("name" => "Icelandic KrÃ³na",                        "symbol" => "kr"),
            "INR" => array("name" => "Indian Rupee",                            "symbol" => "₹"),
            "IDR" => array("name" => "Indonesian Rupiah",                       "symbol" => "Rp"),
            "IRR" => array("name" => "Iranian Rial",                            "symbol" => "﷼"),
            "IQD" => array("name" => "Iraqi Dinar",                             "symbol" => "د.ع"),
            "ILS" => array("name" => "Israeli New Sheqel",                      "symbol" => "₪"),
            "ITL" => array("name" => "Italian Lira",                            "symbol" => "L,£"),
            "JMD" => array("name" => "Jamaican Dollar",                         "symbol" => "J$"),
            "JPY" => array("name" => "Japanese Yen",                            "symbol" => "¥"),
            "JOD" => array("name" => "Jordanian Dinar",                         "symbol" => "ا.د"),
            "KZT" => array("name" => "Kazakhstani Tenge",                       "symbol" => "лв"),
            "KES" => array("name" => "Kenyan Shilling",                         "symbol" => "KSh"),
            "KWD" => array("name" => "Kuwaiti Dinar",                           "symbol" => "ك.د"),
            "KGS" => array("name" => "Kyrgystani Som",                          "symbol" => "лв"),
            "LAK" => array("name" => "Laotian Kip",                             "symbol" => "₭"),
            "LVL" => array("name" => "Latvian Lats",                            "symbol" => "Ls"),
            "LBP" => array("name" => "Lebanese Pound",                          "symbol" => "£"),
            "LSL" => array("name" => "Lesotho Loti",                            "symbol" => "L"),
            "LRD" => array("name" => "Liberian Dollar",                         "symbol" => "$"),
            "LYD" => array("name" => "Libyan Dinar",                            "symbol" => "د.ل"),
            "LTL" => array("name" => "Lithuanian Litas",                        "symbol" => "Lt"),
            "MOP" => array("name" => "Macanese Pataca",                         "symbol" => "$"),
            "MKD" => array("name" => "Macedonian Denar",                        "symbol" => "ден"),
            "MGA" => array("name" => "Malagasy Ariary",                         "symbol" => "Ar"),
            "MWK" => array("name" => "Malawian Kwacha",                         "symbol" => "MK"),
            "MYR" => array("name" => "Malaysian Ringgit",                       "symbol" => "RM"),
            "MVR" => array("name" => "Maldivian Rufiyaa",                       "symbol" => "Rf"),
            "MRO" => array("name" => "Mauritanian Ouguiya",                     "symbol" => "MRU"),
            "MUR" => array("name" => "Mauritian Rupee",                         "symbol" => "₨"),
            "MXN" => array("name" => "Mexican Peso",                            "symbol" => "$"),
            "MDL" => array("name" => "Moldovan Leu",                            "symbol" => "L"),
            "MNT" => array("name" => "Mongolian Tugrik",                        "symbol" => "₮"),
            "MAD" => array("name" => "Moroccan Dirham",                         "symbol" => "MAD"),
            "MZM" => array("name" => "Mozambican Metical",                      "symbol" => "MT"),
            "MMK" => array("name" => "Myanmar Kyat",                            "symbol" => "K"),
            "NAD" => array("name" => "Namibian Dollar",                         "symbol" => "$"),
            "NPR" => array("name" => "Nepalese Rupee",                          "symbol" => "₨"),
            "ANG" => array("name" => "Netherlands Antillean Guilder",           "symbol" => "ƒ"),
            "TWD" => array("name" => "New Taiwan Dollar",                       "symbol" => "$"),
            "NZD" => array("name" => "New Zealand Dollar",                      "symbol" => "$"),
            "NIO" => array("name" => "Nicaraguan CÃ³rdoba",                     "symbol" => "C$"),
            "NGN" => array("name" => "Nigerian Naira",                          "symbol" => "₦"),
            "KPW" => array("name" => "North Korean Won",                        "symbol" => "₩"),
            "NOK" => array("name" => "Norwegian Krone",                         "symbol" => "kr"),
            "OMR" => array("name" => "Omani Rial",                              "symbol" => ".ع.ر"),
            "PKR" => array("name" => "Pakistani Rupee",                         "symbol" => "₨"),
            "PAB" => array("name" => "Panamanian Balboa",                       "symbol" => "B/."),
            "PGK" => array("name" => "Papua New Guinean Kina",                  "symbol" => "K"),
            "PYG" => array("name" => "Paraguayan Guarani",                      "symbol" => "₲"),
            "PEN" => array("name" => "Peruvian Nuevo Sol",                      "symbol" => "S/."),
            "PHP" => array("name" => "Philippine Peso",                         "symbol" => "₱"),
            "PLN" => array("name" => "Polish Zloty",                            "symbol" => "zł"),
            "QAR" => array("name" => "Qatari Rial",                             "symbol" => "ق.ر"),
            "RON" => array("name" => "Romanian Leu",                            "symbol" => "lei"),
            "RUB" => array("name" => "Russian Ruble",                           "symbol" => "₽"),
            "RWF" => array("name" => "Rwandan Franc",                           "symbol" => "FRw"),
            "SVC" => array("name" => "Salvadoran ColÃ³n",                       "symbol" => "₡"),
            "WST" => array("name" => "Samoan Tala",                             "symbol" => "SAT"),
            "SAR" => array("name" => "Saudi Riyal",                             "symbol" => "﷼"),
            "RSD" => array("name" => "Serbian Dinar",                           "symbol" => "din"),
            "SCR" => array("name" => "Seychellois Rupee",                       "symbol" => "SRe"),
            "SLL" => array("name" => "Sierra Leonean Leone",                    "symbol" => "Le"),
            "SGD" => array("name" => "Singapore Dollar",                        "symbol" => "$"),
            "SKK" => array("name" => "Slovak Koruna",                           "symbol" => "Sk"),
            "SBD" => array("name" => "Solomon Islands Dollar",                  "symbol" => "Si$"),
            "SOS" => array("name" => "Somali Shilling",                         "symbol" => "Sh.so."),
            "ZAR" => array("name" => "South African Rand",                      "symbol" => "R"),
            "KRW" => array("name" => "South Korean Won",                        "symbol" => "₩"),
            "XDR" => array("name" => "Special Drawing Rights",                  "symbol" => "SDR"),
            "LKR" => array("name" => "Sri Lankan Rupee",                        "symbol" => "Rs"),
            "SHP" => array("name" => "St. Helena Pound",                        "symbol" => "£"),
            "SDG" => array("name" => "Sudanese Pound",                          "symbol" => ".س.ج"),
            "SRD" => array("name" => "Surinamese Dollar",                       "symbol" => "$"),
            "SZL" => array("name" => "Swazi Lilangeni",                         "symbol" => "E"),
            "SEK" => array("name" => "Swedish Krona",                           "symbol" => "kr"),
            "CHF" => array("name" => "Swiss Franc",                             "symbol" => "CHf"),
            "SYP" => array("name" => "Syrian Pound",                            "symbol" => "LS"),
            "STD" => array("name" => "São Tomé and Príncipe Dobra",             "symbol" => "Db"),
            "TJS" => array("name" => "Tajikistani Somoni",                      "symbol" => "SM"),
            "TZS" => array("name" => "Tanzanian Shilling",                      "symbol" => "TSh"),
            "THB" => array("name" => "Thai Baht",                               "symbol" => "฿"),
            "TOP" => array("name" => "Tongan pa'anga",                          "symbol" => "$"),
            "TTD" => array("name" => "Trinidad & Tobago Dollar",                "symbol" => "$"),
            "TND" => array("name" => "Tunisian Dinar",                          "symbol" => "ت.د"),
            "TRY" => array("name" => "Turkish Lira",                            "symbol" => "₺"),
            "TMT" => array("name" => "Turkmenistani Manat",                     "symbol" => "T"),
            "UGX" => array("name" => "Ugandan Shilling",                        "symbol" => "USh"),
            "UAH" => array("name" => "Ukrainian Hryvnia",                       "symbol" => "₴"),
            "AED" => array("name" => "United Arab Emirates Dirham",             "symbol" => "إ.د"),
            "UYU" => array("name" => "Uruguayan Peso",                          "symbol" => "$"),
            "USD" => array("name" => "United States Dollar",                    "symbol" => "$"),
            "UZS" => array("name" => "Uzbekistan Som",                          "symbol" => "лв"),
            "VUV" => array("name" => "Vanuatu Vatu",                            "symbol" => "VT"),
            "VEF" => array("name" => "Venezuelan BolÃvar",                      "symbol" => "Bs"),
            "VND" => array("name" => "Vietnamese Dong",                         "symbol" => "₫"),
            "YER" => array("name" => "Yemeni Rial",                             "symbol" => "﷼"),
            "ZMK" => array("name" => "Zambian Kwacha",                          "symbol" => "ZK")
        );
    }
}
