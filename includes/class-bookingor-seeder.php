<?php

use Bookingor\Helper\HelperControl;
use Bookingor\Backend\Controller\Settings\SettingsControl;



class BookingorSeeder
{

    private static $bookingorDb;
    /**
     * Database table prefix for booking-related tables.
     *
     * @var string
     */
    public static $dp_prefix = "wp_bookingor_";


    public static function run()
    {
        SettingsControl::Adds_Options();
    }

    public static function category_seeder()
    {
        global $wpdb;
        $categories = array(
            array('icon' => '', 'category_name' => 'Massage', 'status' => 1),
            array('icon' => '', 'category_name' => 'Facial', 'status' => 1),
            array('icon' => '', 'category_name' => 'Makeup', 'status' => 1),
            array('icon' => '', 'category_name' => 'Skincare Consultation', 'status' => 1),
            array('icon' => '', 'category_name' => 'Hot Stone Therapy', 'status' => 1),
        );

        if (empty($wpdb->get_results("SELECT * FROM " . self::$dp_prefix . 'categories'))) {
            foreach ($categories as $category) {
                $wpdb->insert(self::$dp_prefix . 'categories', $category);
            }
        }
    }

    public static function services_seeder()
    {
        global $wpdb;
        $services = array(
            array('service_name' => 'Swedish Massage', 'service_icon' => '', 'service_description' => '', 'category_get_id' => 1, 'service_cost' => 80, 'service_deposit' => 0, 'service_deposit_type' => '', 'service_tax' => 0, 'service_duration' => 60, 'service_duration_type' => 'minutes', 'timeslot_length' => 60, 'service_slot_increment' => 0, 'padding_before' => 0, 'padding_after' => 0, 'service_capacity_min' => 1, 'service_capacity_max' => 1, 'recurring_status' => 0, 'recurring_type' => '', 'recurring_payment' => 0, 'service_cancel_booking_time' => 24, 'service_allow_booking_time' => 24, 'service_allow_zoom_meeting' => 0, 'single_booking_only_slot' => 0, 'service_time_sheet' => '', 'wc_id' => 0, 'status' => 1),
        );

        if (empty($wpdb->get_results("SELECT * FROM " . self::$dp_prefix . 'services'))) {
            foreach ($services as $category) {
                $wpdb->insert(self::$dp_prefix . 'services', $category);
            }
        }
    }

    public static function staff_seeder()
    {
        global $wpdb;
        $staff = array(
            array('staff_name' => 'John Doe', 'staff_email' => 'contact@bookingo.com', 'staff_phone' => '1234567890', 'staff_description' => 'Experienced massage therapist', 'staff_image' => '', 'staff_status' => 1, 'staff_schedule' => '', 'staff_working_days' => '', 'staff_working_hours' => '', 'staff_working_hours_type' => '', 'wc_id' => 0, 'status' => 1),
        );
        if (empty($wpdb->get_results("SELECT * FROM " . self::$dp_prefix . 'staff_add'))) {
            foreach ($staff as $category) {
                $wpdb->insert(self::$dp_prefix . 'staff_add', $category);
            }
        }
    }
    public static function location_seeder()
    {
        global $wpdb;
        $locations = array(
            array('location_name' => 'Main Spa Location', 'location_address' => '123 Spa Street, Wellness City', 'location_phone' => '1234567890', 'location_email' => 'contact@bookingo.com', 'location_description' => 'Welcome to our spa!', 'location_image' => '', 'location_status' => 1, 'wc_id' => 0, 'status' => 1),
        );
        if (empty($wpdb->get_results("SELECT * FROM " . self::$dp_prefix . 'locations'))) {
            foreach ($locations as $category) {
                $wpdb->insert(self::$dp_prefix . 'locations', $category);
            }
        }
    }

    public static function add_bookingor_page()
    {

        $page_slug = 'bookingor-book-appointment';
        $existing_page = get_page_by_path($page_slug);
        if (!$existing_page) {
            $page = array(
                'post_title' => 'Book Appointment',
                'post_name' => $page_slug,
                'post_content' => '[BOOKINGOR_DESIGN_2]', // include the shortcode
                'post_status' => 'publish',
                'post_type' => 'page',
                'post_excerpt' => 'Bookingor Appointment Booking Plugin that allows you to easily add an appointment booking form to your website' // add excerpt
            );
            wp_insert_post($page);
        }
    }


    public static function add_bookingor_one_to_one_page()
    {

        $page_slug = 'bookingor-one-to-one';
        $existing_page = get_page_by_path($page_slug);
        if (!$existing_page) {
            $page = array(
                'post_title' => 'Book Schedule Meeting',
                'post_name' => $page_slug,
                'post_content' => '[BOOKINGOR_DESIGN_6]', // include the shortcode
                'post_status' => 'publish',
                'post_type' => 'page',
                'post_excerpt' => 'Bookingor one to one meeting Appointment Booking that allows you to easily add an appointment booking form to your website' // add excerpt
            );
            wp_insert_post($page);
        }
    }
}
