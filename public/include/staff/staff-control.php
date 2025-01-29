<?php
class BK_NGOR_staffController_front
{
	public static $f_staff;
	public static $f_staff_assign;
	public static $f_select_daily_time;
	public static $staff_order_booked;
	public static $customer_order_booked;
	public static $staff_view;
	public static $staff_data;
	public static $staff_data_sp_day;
	public static $staff_data_leave;
	public static $staff_assign;
	public static $staff_add_location;
	public static $service_view;
	public static $staff_location;
	public static $get_staff_email;
	public static $dp_prefix = "bookingor_";

	/**
	 * Retrieves staff view data including staff ID, first name, last name, icon, email, phone number, weekly schedule, assigned services, and locations.
	 * Staff members are filtered by active status.
	 *
	 * @return array An array of staff view data.
	 */
	public static function bp_front_staff_view()
	{
		global $wpdb;
		$staff = $wpdb->prefix . self::$dp_prefix . 'staff_add';
		$staff_assign_service = $wpdb->prefix . self::$dp_prefix . 'staff_assign_service';
		$staff_assign_location = $wpdb->prefix . self::$dp_prefix . 'location_assign_staff';
		return self::$f_staff = $wpdb->get_results($wpdb->prepare(
			"SELECT 
				DISTINCT s.staff_id, 
				GROUP_CONCAT(DISTINCT ss.service_get_id) AS service_get_id, 
				s.staff_first_name, 
				s.staff_last_name, 
				s.staff_icon, 
				s.staff_email,
				s.staff_phone,
				GROUP_CONCAT(DISTINCT sl.location_get_id) AS location_get_id 
			FROM 
				%1\$s s 
			LEFT JOIN 
				%2\$s ss ON s.staff_id = ss.staff_get_id 
			LEFT JOIN 
				%3\$s sl ON s.staff_id = sl.staff_get_id 
			WHERE 
				s.status = %4\$s 
			GROUP BY 
				s.staff_id",
			$staff,
			$staff_assign_service,
			$staff_assign_location,
			1
		));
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
		// phpcs:disable WordPress.Security.NonceVerification.Recommended -- Verified elsewhere.
		// phpcs:disable WordPress.Security.NonceVerification.Missing -- Verified elsewhere.
		$service_get_id = isset($_REQUEST['service_get_id']) ? intval($_REQUEST['service_get_id']) : 0;
		$service_get_price_symbol = get_option('bookingor_settings_currency_symbol');
		$date_format = get_option('bookingor_date_format');
		self::$f_staff_assign = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT 
				DISTINCT sa.assign_id, 
				sa.service_get_id, 
				sa.staff_get_id, 
				s.staff_id, 
				s.staff_icon, 
				s.staff_first_name, 
				s.staff_last_name, 
				s.staff_email, 
				s.staff_phone
			FROM 
				%1\$s s 
			INNER JOIN 
				%2\$s sa ON s.staff_id = sa.staff_get_id 
			WHERE 
				sa.service_get_id = %3\$s",
				$staff,
				$staff_assign,
				$service_get_id
			)
		);
		$staff_all = [];
		foreach (self::$f_staff_assign as $key => $value) {
			$staff_img = wp_get_attachment_url($value->staff_icon);
			$staff_all[] = array(
				"staff_id" => $value->staff_id,
				"staff_get_id" => $value->staff_get_id,
				"service_get_id" => $value->service_get_id,
				"assign_id" => $value->assign_id,
				"staff_first_name" => $value->staff_first_name,
				"staff_last_name" => $value->staff_last_name,
				"staff_email" => $value->staff_email,
				"staff_icon" => $value->staff_icon,
				"staff_phone" => $value->staff_phone,
				"staff_img_url" => $staff_img,
				'price_symbol' => $service_get_price_symbol,
				'date_format' => $date_format,
			);
		}
		echo wp_json_encode($staff_all);
		die();
	}


	public static function bp_get_staff_email()
	{

		global $wpdb;
		$get_id_staff = stripslashes(filter_var($_POST["staff_id"] ?? "", FILTER_SANITIZE_NUMBER_INT)); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.MissingUnslash


		self::$get_staff_email = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT staff_email FROM {$wpdb->prefix}bookingor_staff_add WHERE staff_id = %d",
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
		$response  = new \stdclass();
		$response->success = false;
		global $wpdb;
		$get_staff = $wpdb->prefix . self::$dp_prefix . 'staff_add';
		$service_get_staff = $wpdb->prefix . self::$dp_prefix . 'staff_assign_service';
		$service_get_id = isset($_REQUEST['service_get_id']) ? intval($_REQUEST['service_get_id']) : 0;
		$response = $wpdb->get_results($wpdb->prepare(
			"SELECT 
				sgs.service_get_id, 
				sgs.staff_get_id, 
				gs.staff_id, 
				gs.staff_first_name, 
				gs.staff_last_name 
			FROM 
				%1\$s gs 
			INNER JOIN 
				%2\$s sgs ON sgs.staff_get_id = gs.staff_id 
			WHERE 
				sgs.service_get_id = %3\$s",
			$get_staff,
			$service_get_staff,
			$service_get_id
		));
		echo wp_json_encode($response);;
		die();
	}
}
