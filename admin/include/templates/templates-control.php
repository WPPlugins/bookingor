<?php


class BK_NGOR_templatesController
{
    /**
     * Prefix used for naming conventions in the booking system.
     *
     * @var string
     */
    public static $name_prefix = "bookingor";

    public function updates_design_templates()
    {
        if (isset($_REQUEST["action"])) {
            if (isset($_POST['editingId']) === "6") {
                update_option(self::$name_prefix . "_settings_background_border_active_design_6", sanitize_text_field($_POST["settings_background_border_active_design_6"] . "px" ?? ""));
                update_option(self::$name_prefix . "_settings_background_border_color_design_6", sanitize_text_field($_POST["settings_background_border_color_design_6"] ?? ""));
                update_option(self::$name_prefix . "_settings_background_radius_design_6", sanitize_text_field($_POST["settings_background_radius_design_6"] . "px" ?? ""));
                update_option(self::$name_prefix . "_settings_button_text_book", sanitize_text_field($_POST["settings_button_text_book"] ?? ""));
            }
            update_option(self::$name_prefix . "_settings_category_active", sanitize_text_field($_POST["category_front_active"] ?? ""));
            update_option(self::$name_prefix . "_settings_service_active", sanitize_text_field($_POST["service_front_active"] ?? ""));
            update_option(self::$name_prefix . "_settings_staff_active", sanitize_text_field(isset($_POST["staff_front_active"]) ? $_POST["staff_front_active"] : ''));
            update_option(self::$name_prefix . "_settings_location_active", sanitize_text_field(isset($_POST["location_front_active"]) ? $_POST["location_front_active"] : ''));
            update_option(self::$name_prefix . "_settings_customer_details_active", sanitize_text_field(isset($_POST["customer_details_front_active"]) ? $_POST["customer_details_front_active"] : ''));
            update_option(self::$name_prefix . "_settings_customer_payment_active", sanitize_text_field(isset($_POST["customer_payment_front_active"]) ? $_POST["customer_payment_front_active"] : ''));
            update_option(self::$name_prefix . "_settings_business_details_active", sanitize_text_field($_POST["settings_business_details_active"] ?? ""));
            update_option(self::$name_prefix . "_settings_category_required", sanitize_text_field(isset($_POST["settings_category_required"]) ? $_POST["settings_category_required"] : ''));
            update_option(self::$name_prefix . "_settings_service_required", sanitize_text_field(isset($_POST["settings_service_required"]) ? $_POST["settings_service_required"] : ''));
            update_option(self::$name_prefix . "_settings_staff_required", sanitize_text_field(isset($_POST["settings_staff_required"]) ? $_POST["settings_staff_required"] : ''));
            update_option(self::$name_prefix . "_settings_location_required", sanitize_text_field(isset($_POST["settings_location_required"]) ? $_POST["settings_location_required"] : ''));
            update_option(self::$name_prefix . "_settings_category_name", sanitize_text_field($_POST["settings_category_name"] ?? ""));
            update_option(self::$name_prefix . "_settings_service_name", sanitize_text_field($_POST["settings_service_name"] ?? ""));
            update_option(self::$name_prefix . "_settings_extra_required", sanitize_text_field($_POST["settings_extra_required"] ?? ""));
            update_option(self::$name_prefix . "_settings_extra_name", sanitize_text_field($_POST["settings_extra_name"] ?? ""));
            update_option(self::$name_prefix . "_settings_staff_name", sanitize_text_field($_POST["settings_staff_name"] ?? ""));
            update_option(self::$name_prefix . "_settings_time_name", sanitize_text_field($_POST["settings_timing_name"] ?? ""));
            update_option(self::$name_prefix . "_settings_customer_book_name", sanitize_text_field($_POST["settings_customer_book_name"] ?? ""));
            update_option(self::$name_prefix . "_settings_customer_payment_name", sanitize_text_field($_POST["settings_customer_payment_name"] ?? ""));
            update_option(self::$name_prefix . "_settings_category_position", sanitize_text_field(isset($_POST["settings_category_set_position"]) ? $_POST["settings_category_set_position"] : ''));
            update_option(self::$name_prefix . "_settings_service_position", sanitize_text_field(isset($_POST["settings_service_set_position"]) ? $_POST["settings_service_set_position"] : ''));
            update_option(self::$name_prefix . "_settings_staff_position", sanitize_text_field(isset($_POST["settings_staff_set_position"]) ? $_POST["settings_staff_set_position"] : ''));
            update_option(self::$name_prefix . "_settings_location_position", sanitize_text_field(isset($_POST["settings_location_set_position"]) ? $_POST["settings_location_set_position"] : ''));
            update_option(self::$name_prefix . "_settings_default_calendar", sanitize_text_field(isset($_POST["settings_default_set_calendar"]) ? $_POST["settings_default_set_calendar"] : ''));            // service show
            update_option(self::$name_prefix . "_settings_service_price_show", sanitize_text_field($_POST["settings_service_price_show"] ?? ""));
            update_option(self::$name_prefix . "_settings_service_duration_show", sanitize_text_field($_POST["settings_service_duration_show"] ?? ""));
            update_option(self::$name_prefix . "_settings_service_capacity_show", sanitize_text_field(isset($_POST["settings_service_capacity_show"]) ? $_POST["settings_service_capacity_show"] : ''));
            update_option(self::$name_prefix . "_settings_service_description_show", sanitize_text_field($_POST["settings_service_description_show"] ?? "off"));
            update_option(self::$name_prefix . "_settings_service_images_icons", sanitize_text_field($_POST["settings_service_images_icons"] ?? ""));
            update_option(self::$name_prefix . "_settings_category_images_icons", sanitize_text_field($_POST["settings_category_images_icons"] ?? ""));
            // business

            // colors
            update_option(self::$name_prefix . "_settings_color_sidebar", sanitize_text_field($_POST["setting_color_sidebar"] ?? "")); //setting_color_border
            update_option(self::$name_prefix . "_settings_color_sidebar_text", sanitize_text_field($_POST["setting_color_sidebar_text"] ?? ""));
            update_option(self::$name_prefix . "_settings_color_sidebar_text_active", sanitize_text_field($_POST["setting_color_sidebar_text_active"] ?? ""));
            update_option(self::$name_prefix . "_settings_color_border", sanitize_text_field($_POST["setting_color_border"] ?? ""));
            update_option(self::$name_prefix . "_settings_color_continue_button_background", sanitize_text_field($_POST["setting_color_continue_button_background"] ?? ""));
            update_option(self::$name_prefix . "_settings_color_continue_button_text", sanitize_text_field($_POST["setting_color_continue_button_text"] ?? ""));
            update_option(self::$name_prefix . "_settings_color_back_button_background", sanitize_text_field($_POST["setting_color_back_button_background"] ?? ""));
            update_option(self::$name_prefix . "_settings_color_back_button_text", sanitize_text_field($_POST["setting_color_back_button_text"] ?? ""));
            update_option(self::$name_prefix . "_settings_back_button_text", sanitize_text_field($_POST["settings_back_button_text"] ?? ""));
            update_option(self::$name_prefix . "_settings_continue_button_text", sanitize_text_field($_POST["settings_continue_button_text"] ?? ""));

            update_option(self::$name_prefix . "_settings_button_text_book", sanitize_text_field($_POST["settings_button_text_book"] ?? ""));


            update_option(self::$name_prefix . "_settings_fonts_headings", sanitize_text_field($_POST["settings_headings_font_family"] ?? ""));
            update_option(self::$name_prefix . "_settings_fonts_all_other", sanitize_text_field($_POST["settings_all_font_family"] ?? ""));

            update_option(self::$name_prefix . "_settings_customer_first_name_active", sanitize_text_field($_POST["settings_customer_first_name_active"] ?? ""));
            update_option(self::$name_prefix . "_settings_customer_last_name_active", sanitize_text_field($_POST["settings_customer_last_name_active"] ?? ""));
            update_option(self::$name_prefix . "_settings_customer_email_active", sanitize_text_field($_POST["settings_customer_email_active"] ?? ""));
            update_option(self::$name_prefix . "_settings_customer_phone_active", sanitize_text_field($_POST["settings_customer_phone_active"] ?? ""));

            update_option(self::$name_prefix . "_settings_customer_first_name_label", sanitize_text_field($_POST["settings_customer_first_name_label"] ?? ""));
            update_option(self::$name_prefix . "_settings_customer_last_name_label", sanitize_text_field($_POST["settings_customer_last_name_label"] ?? ""));
            update_option(self::$name_prefix . "_settings_customer_email_label", sanitize_text_field($_POST["settings_customer_email_label"] ?? ""));
            update_option(self::$name_prefix . "_settings_customer_phone_label", sanitize_text_field($_POST["settings_customer_phone_label"] ?? ""));

            update_option(self::$name_prefix . "_settings_customer_payment_required", sanitize_text_field($_POST["settings_customer_payment_required"] ?? ""));
            update_option(self::$name_prefix . "_settings_customer_details_required", sanitize_text_field($_POST["settings_customer_details_required"] ?? ""));
            update_option(self::$name_prefix . "_settings_cart_information_required", sanitize_text_field($_POST["settings_cart_information_required"] ?? ""));
            update_option(self::$name_prefix . "_settings_cart_payment_information_required", sanitize_text_field($_POST["settings_cart_information_payment_required"] ?? ""));
            update_option(self::$name_prefix . "_settings_customer_payment_method_required", sanitize_text_field($_POST["settings_customer_payment_method_required"] ?? ""));


            update_option(self::$name_prefix . "_settings_background_border_active", sanitize_text_field($_POST["settings_background_border_active"] . "px" ?? ""));
            update_option(self::$name_prefix . "_settings_background_border_color", sanitize_text_field($_POST["settings_background_border_color"] ?? ""));
            update_option(self::$name_prefix . "_settings_background_radius", sanitize_text_field($_POST["settings_background_radius"] . "px" ?? ""));




            update_option(self::$name_prefix . "_settings_buttons_border_active", sanitize_text_field($_POST["settings_buttons_border_active"] . "px" ?? ""));
            update_option(self::$name_prefix . "_settings_buttons_border_color", sanitize_text_field($_POST["settings_buttons_border_color"] ?? ""));
            update_option(self::$name_prefix . "_settings_buttons_radius", sanitize_text_field($_POST["settings_buttons_radius"] . "px" ?? ""));

            update_option(self::$name_prefix . "_settings_background_border_design_1_active", sanitize_text_field($_POST["settings_background_border_design_1_active"] . "px" ?? ""));
            update_option(self::$name_prefix . "_settings_background_border_design_1_color", sanitize_text_field($_POST["settings_background_border_design_1_color"] ?? ""));

            update_option(self::$name_prefix . "_settings_pay_on_visit_name", sanitize_text_field($_POST["settings_pay_on_visit_name"] ?? ""));

            update_option(self::$name_prefix . "_settings_booking_thank_you_text", sanitize_text_field($_POST["settings_booking_thank_you_text"] ?? ""));
            update_option(self::$name_prefix . "_settings_booking_confirm_text", sanitize_text_field($_POST["settings_booking_confirm_text"] ?? ""));
            update_option(self::$name_prefix . "_settings_capacity_people_text", sanitize_text_field($_POST["settings_capacity_people_text"] ?? ""));
            update_option(self::$name_prefix . "_settings_capacity_with_you_text", sanitize_text_field($_POST["settings_capacity_with_you_text"] ?? ""));
            update_option(self::$name_prefix . "_settings_capacity_required", sanitize_text_field($_POST["settings_capacity_required"] ?? ""));


            // location
            update_option(self::$name_prefix . "_settings_location_name", sanitize_text_field($_POST["settings_location_name"] ?? ""));
            update_option(self::$name_prefix . "_settings_location_city", sanitize_text_field($_POST["settings_location_city"] ?? ""));
            update_option(self::$name_prefix . "_settings_location_address", sanitize_text_field($_POST["settings_location_address"] ?? ""));
            update_option(self::$name_prefix . "_settings_location_phone", sanitize_text_field($_POST["settings_location_phone"] ?? ""));

            // business
            update_option(self::$name_prefix . "_settings_business_name_required", sanitize_text_field($_POST["settings_business_name_required"] ?? "off"));
            update_option(self::$name_prefix . "_settings_business_description_required", sanitize_text_field($_POST["settings_business_description_required"] ?? "off"));
            update_option(self::$name_prefix . "_settings_business_logo_required", sanitize_text_field($_POST["settings_business_logo_required"] ?? "off"));
            update_option(self::$name_prefix . "_settings_business_phone_required", sanitize_text_field($_POST["settings_business_phone_required"] ?? "off"));
            update_option(self::$name_prefix . "_settings_business_email_required", sanitize_text_field($_POST["settings_business_email_required"] ?? "off"));


            $response = [
                'status' => htmlspecialchars('success'),
                'message' => htmlspecialchars('Settings updated successfully')
            ];
            echo json_encode($response);
            exit;
        }
    }


    public static function bp_settings_get_design_templates_data()
    {
        if (isset($_REQUEST["action"])) {
            //stripe
            $dcimal_point =  get_option(self::$name_prefix . "_currency_decimal_point");
            $theme = wp_get_theme();
            $font_family = get_option('stylesheet')->font_family;

            $stripe_data = array(
                'active_category' => get_option(self::$name_prefix . "_settings_category_active"),
                'active_service' => get_option(self::$name_prefix . "_settings_service_active"),
                'active_staff' => get_option(self::$name_prefix . "_settings_staff_active"),
                'active_location' => get_option(self::$name_prefix . "_settings_location_active"),
                'category_required' => get_option(self::$name_prefix . "_settings_category_required"),
                'css_border_color' => get_option(self::$name_prefix . "_settings_color_border"),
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
                    "background_border_active_design_6" => get_option(self::$name_prefix . "_settings_background_border_active_design_6"),
                    "background_border_color_design_6" => get_option(self::$name_prefix . "_settings_background_border_color_design_6"),
                    "background_border_radius_design_6" => get_option(self::$name_prefix . "_settings_background_radius_design_6"),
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
            // echo json_encode($font_family);
            echo json_encode($stripe_data);
            die();
        }
    }
}
