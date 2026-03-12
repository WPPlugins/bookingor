<?php

namespace Bookingor\Frontend\Controller\Staff;

use stdClass;

class StaffControlFront
{
    private static $bookingorDb;
    public static $f_staff;
    public static $f_staff_assign;
    public static $f_select_daily_time;
    public static $staff_order_booked;
    public static $customer_order_booked;
    public static $front_staff_profile;
    public static $staff_view;
    public static $staff_data;
    public static $staff_data_sp_day;
    public static $staff_data_leave;
    public static $staff_assign;
    public static $staff_add_location;
    public static $service_view;
    public static $staff_location;
    public static $get_staff_email;
    public static $dp_prefix = 'bookingor_';

    public static function bp_front_staff_data_by_id_shortcode()
    {
        global $wpdb;
        self::$bookingorDb = $wpdb;
        $staff_get_id = isset($_REQUEST['shortcode_staff_id']) ? intval($_REQUEST['shortcode_staff_id']) : 0;


        if (isset($_POST['nonce'])) {
            if (!wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nonce'])), 'bookingor_ajax_nonce')) {
                $response = [
                    'status' => htmlspecialchars('error'),
                    'message' => htmlspecialchars('Nonce verification failed.')
                ];
                echo wp_json_encode($response);
            }
        }
        return self::$f_staff = self::$bookingorDb->get_results($wpdb->prepare(
            "SELECT 
				DISTINCT s.staff_id, 
				s.staff_first_name, 
				s.staff_last_name, 
				s.staff_icon, 
				s.staff_email,
				s.staff_tag_line,
				s.staff_about, 
				s.staff_phone,
				s.staff_sheet_weekly, 
			FROM 
			  {$wpdb->prefix}bookingor_staff_add
			WHERE 
			  status = 1 
			  AND staff_id = %d",
            $staff_get_id
        ));
    }

    /**
     * Retrieves staff view data including staff ID, first name, last name, icon, email, phone number, weekly schedule, assigned services, and locations.
     * Staff members are filtered by active status.
     *
     * @return array An array of staff view data.
     */
    public static function bp_front_staff_view($staff_get_id = null)
    {
        global $wpdb;
        self::$bookingorDb = $wpdb;
        $staff = $wpdb->prefix . self::$dp_prefix . 'staff_add';
        $staff_assign_service = $wpdb->prefix . self::$dp_prefix . 'staff_assign_service';
        $staff_assign_location = $wpdb->prefix . self::$dp_prefix . 'location_assign_staff';

        // $get_staff_id = isset($_REQUEST['shortcode_staff_id']) ? intval($_REQUEST['shortcode_staff_id']) : 0;
        $staff_id = $staff_get_id;
        // exit;
        if (!empty($staff_id)) {
            // print_r($staff_id);
            return self::$f_staff = self::$bookingorDb->get_results($wpdb->prepare(
                'SELECT 
			DISTINCT s.staff_id, 
			GROUP_CONCAT(DISTINCT ss.service_get_id) AS service_get_id, 
			s.staff_first_name, 
			s.staff_last_name, 
			s.staff_icon, 
			s.staff_email,
			s.staff_tag_line,
			s.staff_about, 
			s.staff_phone,
			s.staff_sheet_weekly, 
			GROUP_CONCAT(DISTINCT sl.location_get_id) AS location_get_id 
		FROM 
			%1$s s 
		LEFT JOIN 
			%2$s ss ON s.staff_id = ss.staff_get_id 
		LEFT JOIN 
			%3$s sl ON s.staff_id = sl.staff_get_id 
		WHERE 
			s.status = %4$s AND 
            s.staff_id = %5$s',
                $staff,
                $staff_assign_service,
                $staff_assign_location,
                1,
                $staff_id
            ));
        } else {

            return self::$f_staff = self::$bookingorDb->get_results($wpdb->prepare(
                'SELECT 
				DISTINCT s.staff_id, 
				GROUP_CONCAT(DISTINCT ss.service_get_id) AS service_get_id, 
				s.staff_first_name, 
				s.staff_last_name, 
				s.staff_icon, 
				s.staff_email,
				s.staff_tag_line,
				s.staff_about, 
				s.staff_phone,
				s.staff_sheet_weekly, 
				GROUP_CONCAT(DISTINCT sl.location_get_id) AS location_get_id 
			FROM 
				%1$s s 
			LEFT JOIN 
				%2$s ss ON s.staff_id = ss.staff_get_id 
			LEFT JOIN 
				%3$s sl ON s.staff_id = sl.staff_get_id 
			WHERE 
				s.status = %4$s 
			GROUP BY 
				s.staff_id',
                $staff,
                $staff_assign_service,
                $staff_assign_location,
                1
            ));
        }
    }

    /**
     * Retrieves staff assignment data including staff ID, first name, last name, icon, email, phone number, weekly schedule, and assigned services.
     * Staff members are filtered by active status and the provided service ID.
     *
     * @return array An array of staff assignment data.
     */
    public static function bp_front_staff_assigns()
    {
        global $wpdb;
        $staff_assign = $wpdb->prefix . self::$dp_prefix . 'staff_assign_service';
        $staff = $wpdb->prefix . self::$dp_prefix . 'staff_add';
        $service_get_id = isset($_REQUEST['service_get_id']) ? intval($_REQUEST['service_get_id']) : 0;
        if (isset($_POST['nonce'])) {
            if (!wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nonce'])), 'bookingor_ajax_nonce')) {
                $response = [
                    'status' => htmlspecialchars('error'),
                    'message' => htmlspecialchars('Nonce verification failed.')
                ];
            }
        }
        $service_get_price_symbol = get_option('bookingor_settings_currency_symbol');
        $date_format = get_option('bookingor_date_format');
        self::$f_staff_assign = self::$bookingorDb->get_results(
            $wpdb->prepare(
                'SELECT 
				DISTINCT sa.assign_id, 
				sa.service_get_id, 
				sa.staff_get_id, 
				s.staff_id, 
				s.staff_icon, 
				s.staff_first_name, 
				s.staff_last_name, 
				s.staff_email, 
				s.staff_phone, 
				s.staff_sheet_weekly 
			FROM 
				%1$s s 
			INNER JOIN 
				%2$s sa ON s.staff_id = sa.staff_get_id 
			WHERE 
				sa.service_get_id = %3$s',
                $staff,
                $staff_assign,
                $service_get_id
            )
        );
        $staff_all = [];
        foreach (self::$f_staff_assign as $key => $value) {
            $staff_img = wp_get_attachment_url($value->staff_icon);
            $staff_all[] = [
                'staff_id' => $value->staff_id,
                'staff_get_id' => $value->staff_get_id,
                'service_get_id' => $value->service_get_id,
                'assign_id' => $value->assign_id,
                'staff_first_name' => $value->staff_first_name,
                'staff_last_name' => $value->staff_last_name,
                'staff_email' => $value->staff_email,
                'staff_icon' => $value->staff_icon,
                'staff_phone' => $value->staff_phone,
                'staff_img_url' => $staff_img,
                'staff_sheet_weekly' => $value->staff_sheet_weekly,
                'price_symbol' => $service_get_price_symbol,
                'date_format' => $date_format,
            ];
        }
        echo wp_json_encode($staff_all);
        die();
    }

    public static function bp_get_staff_email()
    {
        global $wpdb;
        $get_id_staff = sanitize_text_field(wp_unslash($_POST['staff_id'] ?? ''));
        if (isset($_POST['nonce'])) {
            if (!wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nonce'])), 'bookingor_ajax_nonce')) {
                $response = [
                    'status' => htmlspecialchars('error'),
                    'message' => htmlspecialchars('Nonce verification failed.')
                ];
            }
        }
        self::$get_staff_email = self::$bookingorDb->get_results(
            $wpdb->prepare(
                "SELECT staff_first_name, staff_last_name, staff_email, staff_phone, zoom_user_id FROM {$wpdb->prefix}bookingor_staff_add WHERE staff_id = %d",
                $get_id_staff
            )
        );
        echo wp_json_encode(self::$get_staff_email);
        die();
    }

    /**
     * Retrieves staff assignment data including staff ID, first name, last name, icon, email, phone number, weekly schedule, and assigned services.
     * Staff members are filtered by active status and the provided service ID.
     *
     * @return array An array of staff assignment data.
     */
    public static function bp_front_get_staff_ajx()
    {
        $response = new \stdclass();
        $response->success = false;
        global $wpdb;
        self::$bookingorDb = $wpdb;
        $get_staff = $wpdb->prefix . self::$dp_prefix . 'staff_add';
        $service_get_staff = $wpdb->prefix . self::$dp_prefix . 'staff_assign_service';
        $service_get_id = isset($_REQUEST['service_get_id']) ? intval($_REQUEST['service_get_id']) : 0;
        if (isset($_POST['nonce'])) {
            if (!wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nonce'])), 'bookingor_ajax_nonce')) {
                $response = [
                    'status' => htmlspecialchars('error'),
                    'message' => htmlspecialchars('Nonce verification failed.')
                ];
            }
        }
        $response = self::$bookingorDb->get_results($wpdb->prepare(
            'SELECT 
				sgs.service_get_id, 
				sgs.staff_get_id, 
				gs.staff_id, 
				gs.staff_first_name, 
				gs.staff_last_name, 
				gs.staff_sheet_weekly 
			FROM 
				%1$s gs 
			INNER JOIN 
				%2$s sgs ON sgs.staff_get_id = gs.staff_id 
			WHERE 
				sgs.service_get_id = %3$s',
            $get_staff,
            $service_get_staff,
            $service_get_id
        ));
        echo wp_json_encode($response);
        die();
    }

    /**
     * Retrieves daily staff time data including staff ID, service ID, service duration, padding before and after, and weekly schedule.
     * Staff members are filtered by active status and the provided staff ID and service ID.
     *
     * @return array An array of daily staff time data.
     */
    public static function bp_front_daily_staff_time()
    {
        global $wpdb;
        self::$bookingorDb = $wpdb;
        $staff = $wpdb->prefix . self::$dp_prefix . 'staff_add';
        $service = $wpdb->prefix . self::$dp_prefix . 'services';
        $get_id = $wpdb->prefix . self::$dp_prefix . 'staff_service_get';
        $get_staff_id = sanitize_text_field(wp_unslash($_POST['get_staff_id'] ?? ''));
        $get_service_id = sanitize_text_field(wp_unslash($_POST['get_service_id'] ?? ''));
        if (isset($_POST['nonce'])) {
            if (!wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nonce'])), 'bookingor_ajax_nonce')) {
                $response = [
                    'status' => htmlspecialchars('error'),
                    'message' => htmlspecialchars('Nonce verification failed.')
                ];
            }
        }
        self::$f_select_daily_time = self::$bookingorDb->get_results($wpdb->prepare(
            'SELECT 
				DISTINCT gi.staff_get_id, 
				s.service_id, 
				s.service_duration,
                s.service_duration_type, 
				s.padding_before, 
				s.padding_after, 
				st.staff_sheet_weekly 
			FROM 
				%1$s gi 
			INNER JOIN 
				%2$s st ON gi.staff_get_id = st.staff_id 
			INNER JOIN 
				%3$s s ON s.service_id = %4$s 
			WHERE 
				gi.staff_get_id = %5$s',
            $get_id,
            $staff,
            $service,
            $get_service_id,
            $get_staff_id
        ));
    }

    /**
     * Logs in a staff member using their username and password.
     *
     * @return object The user object for the logged in staff member.
     */
    public static function staff_admin_login()
    {
        $username = sanitize_text_field(wp_unslash($_POST['staff_username'] ?? ''));
        $password = sanitize_text_field(wp_unslash($_POST['staff_password'] ?? ''));
        if (isset($_POST['nonce'])) {
            if (!wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nonce'])), 'bookingor_ajax_nonce')) {
                $response = [
                    'status' => htmlspecialchars('error'),
                    'message' => htmlspecialchars('Nonce verification failed.')
                ];
            }
        }
        $user = wp_signon(['user_login' => $username, 'user_password' => $password], false);
    }

    /**
     * Hides the WordPress toolbar for staff members with the 'bookingor_staff' role.
     *
     * @return bool false if the user is a staff member, true otherwise.
     */
    public static function hide_toolbar_for_bookingor_staff()
    {
        if (current_user_can('bookingor_staff')) {
            return false;
        }
    }

    /**
     * Retrieves a list of upcoming appointments booked by customers for the
     * current staff member.
     *
     * @return array An array of upcoming appointments, with the following
     *               information for each appointment: start time count, book ID, service
     *               ID, customer ID, staff ID, service name, service duration, service
     *               capacity min, service capacity max, service cost, appointment status,
     *               picked date, picked date end, start time, end time, payment method,
     *               customer ID, customer first name, customer last name, customer email,
     *               customer phone, staff first name, staff last name, staff email, and
     *               staff phone.
     */
  

    /**
     * Retrieve a list of staff profile data for the currently logged-in staff user.
     *
     * This method returns a list of staff profile data for the currently
     * logged-in staff user. The list includes the staff ID, first name, last
     * name, icon, email, phone, and sheet weekly.
     *
     * @return array List of staff profile data for the currently logged-in staff user.
     */
   

    /**
     * Retrieves staff details from the database based on the provided staff ID.
     * Retrieves staff information including first name, last name, email, phone number, location, icon, weekly schedule, holidays, Google Calendar ID, Google access token, Google time zone, and status.
     *
     * @return stdClass An object containing staff data, special days, leave information, assigned services, and locations.
     */
    public static function bp_front_get_staff_data()
    {
        $staffDetails = new stdClass();
        global $wpdb;
        self::$bookingorDb = $wpdb;
        $get_staff_data = $wpdb->prefix . self::$dp_prefix . 'staff_add';
        $get_staff_assign_service_data = $wpdb->prefix . self::$dp_prefix . 'staff_assign_service';
        $get_staff_special_day = $wpdb->prefix . self::$dp_prefix . 'staff_special_days';
        $get_staff_location = $wpdb->prefix . self::$dp_prefix . 'location_assign_staff';
        $front_staff_profile = self::$front_staff_profile;
        if ($front_staff_profile) {
            $staff_id = $front_staff_profile[0]->staff_id;
            self::$staff_data = self::$bookingorDb->get_results($wpdb->prepare("SELECT staff_id, staff_first_name, staff_last_name, staff_email, staff_phone, staff_location, staff_icon, staff_sheet_weekly, staff_holiday, google_calendar_id, google_access_token, google_time_zone, status FROM {$wpdb->prefix}bookingor_staff_add WHERE staff_id = %d", $staff_id));
            self::$staff_data_sp_day = self::$bookingorDb->get_results($wpdb->prepare("SELECT leave_date, staff_special_day FROM  {$wpdb->prefix}bookingor_staff_special_days WHERE staff_get_id = %d", $staff_id));
            self::$staff_data_leave = self::$bookingorDb->get_results($wpdb->prepare("SELECT holiday_date FROM {$wpdb->prefix}bookingor_holiday WHERE staff_get_id = %d", $staff_id));
            self::$staff_assign = self::$bookingorDb->get_results($wpdb->prepare('SELECT assign_id, staff_get_id, service_get_id, staff_price 
			FROM %1$s WHERE staff_get_id = %2$d', $get_staff_assign_service_data, $staff_id));
            self::$staff_location = self::$bookingorDb->get_results(
                $wpdb->prepare(
                    'SELECT 
				location_assign_id, 
				location_get_id, 
				staff_get_id 
			FROM 
				%1$s 
			WHERE 
				staff_get_id = %2$d',
                    $get_staff_location,
                    $staff_id
                )
            );
            $staffDetails->staffData = self::$staff_data;
            $staffDetails->staffDataSpDay = self::$staff_data_sp_day;
            $staffDetails->staffDataLeave = self::$staff_data_leave;
            $staffDetails->staffAssign = self::$staff_assign;
            $staffDetails->staffLocation = self::$staff_location;

            return $staffDetails;
        }
    }

    /**
     * Retrieves a list of service data including service ID, service icon, service name, service cost, service duration, category ID, category name, and status.
     *
     * @return array An array of service data.
     */
    public static function bp_front_view_service()
    {
        $current_user = wp_get_current_user();
        $user_id = $current_user->ID;
        global $wpdb;
        self::$bookingorDb = $wpdb;
        $category = $wpdb->prefix . self::$dp_prefix . 'categories';
        $services = $wpdb->prefix . self::$dp_prefix . 'services';
        self::$service_view = self::$bookingorDb->get_results($wpdb->prepare(
            'SELECT 
				s.service_id, 
				s.service_icon, 
				s.service_name, 
				s.service_cost, 
				s.service_duration,
                s.service_duration_type, 
				s.category_get_id, 
				s.status, 
				c.category_name 
			FROM 
				%1$s s 
			INNER JOIN 
				%2$s c ON s.category_get_id = c.category_id
		',
            $services,
            $category
        ));

        return self::$service_view;
    }

    /**
     * Logs out the user and returns a json response.
     *
     * This function logs out the user and returns a json response with a status
     * of "success" and a message of "Logged out successfully".
     *
     * @since 1.0.0
     */
    public static function bp_front_bookingor_profile_staff_logout()
    {
        if (is_user_logged_in()) {
            wp_logout();

            $redirect_url = home_url();
            $response = [
                'status' => htmlspecialchars('success'),
                'message' => htmlspecialchars('Logged out successfully'),
                'redirect_url' => $redirect_url,
            ];
            echo wp_json_encode($response);
            exit;
        }
    }

    public static function get_staff_data_by_id()
    {
        $staffDetails = new stdClass();
        global $wpdb;
        self::$bookingorDb = $wpdb;
        $get_staff_data = $wpdb->prefix . self::$dp_prefix . 'staff_add';
        $get_staff_assign_service_data = $wpdb->prefix . self::$dp_prefix . 'staff_assign_service';
        $get_staff_location = $wpdb->prefix . self::$dp_prefix . 'location_assign_staff';
        $get_staff_special_day = $wpdb->prefix . self::$dp_prefix . 'staff_special_days';
        $id = isset($_REQUEST['id']) ? intval($_REQUEST['id']) : 0;
        if (isset($_POST['nonce'])) {
            if (!wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nonce'])), 'bookingor_ajax_nonce')) {
                $response = [
                    'status' => htmlspecialchars('error'),
                    'message' => htmlspecialchars('Nonce verification failed.')
                ];
            }
        }
        self::$staff_data = self::$bookingorDb->get_results($wpdb->prepare('
			SELECT 
				staff_id, 
				staff_first_name, 
				staff_last_name, 
				staff_email, 
				staff_phone, 
				staff_location, 
				staff_icon,
				staff_tag_line,
				staff_about, 
				staff_sheet_weekly, 
				staff_holiday,
				zoom_user_id, 
				google_calendar_id, 
				google_access_token, 
				google_time_zone, 
				status 
			FROM 
				%1$s 
			WHERE 
				staff_id = %2$d
		', $get_staff_data, $id));


        self::$staff_assign = self::$bookingorDb->get_results($wpdb->prepare('
			SELECT 
				assign_id, 
				staff_get_id, 
				service_get_id, 
				staff_price 
			FROM 
				%1$s 
			WHERE 
				staff_get_id = %2$d
		', $get_staff_assign_service_data, $id));
        self::$staff_location = self::$bookingorDb->get_results($wpdb->prepare('
			SELECT 
				location_assign_id, 
				location_get_id, 
				staff_get_id 
			FROM 
				%1$s 
			WHERE 
				staff_get_id = %2$d
		', $get_staff_location, $id));
        $staffDetails->staffData = self::$staff_data;
        $staffDetails->staffDataSpDay = self::$staff_data_sp_day;
        $staffDetails->staffDataLeave = self::$staff_data_leave;
        $staffDetails->staffAssign = self::$staff_assign;
        $staffDetails->staffLocation = self::$staff_location;

        return $staffDetails;
    }
}
