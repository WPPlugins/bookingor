<?php

/**
 * Class managing staff-related operations such as deletion, update, addition, and data retrieval.
 *
 * @var string $dp_prefix Database table prefix for booking-related tables.
 * @var bool $staff_view Flag to indicate whether the staff view is enabled or disabled.
 * @var array|null $staff_data Stores data related to staff members.
 * @var array|null $staff_data_sp_day Stores data related to staff availability on a specific day.
 * @var array|null $staff_data_leave Stores data related to staff leave.
 * @var array|null $staff_assign Stores data related to staff assignments.
 * @var array|null $staff_location Stores data related to staff locations.
 * @var array|null $staff_add_location Stores data related to staff add locations.
 */
class BK_NGOR_staffController
{
	/**
	 * Database table prefix for booking-related tables.
	 *
	 * @var string
	 */
	public static $dp_prefix = "bookingor_";
	/**
	 * Flag to indicate whether the staff view is enabled or disabled.
	 *
	 * @var bool
	 */
	public static $staff_view;
	/**
	 * Stores data related to staff members.
	 *
	 * @var array|null
	 */
	public static $staff_data;
	/**
	 * Stores data related to staff availability on a specific day.
	 *
	 * @var array|null
	 */
	public static $staff_data_sp_day;
	/**
	 * Stores data related to staff leave.
	 *
	 * @var array|null
	 */
	public static $staff_data_leave;
	/**
	 * Stores data related to staff assignments.
	 *
	 * @var array|null
	 */
	public static $staff_assign;
	/**
	 * Stores data related to staff locations.
	 *
	 * @var array|null
	 */
	public static $staff_location;
	/**
	 * Stores data related to staff add locations.
	 *
	 * @var array|null
	 */
	public static $staff_add_location;
	/**
	 * Deletes a staff member from the database.
	 *
	 * @return void
	 */


	public static function count_limit()
	{
		global $wpdb;

		$count = $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}bookingor_staff_add");
		return $count;
	}


	public function bp_delete_staff()
	{
		global $wpdb;
		$add_staff = $wpdb->prefix . self::$dp_prefix . 'staff_add';
		$assign_staff_service = $wpdb->prefix . self::$dp_prefix . 'staff_assign_service';

		// phpcs:disable WordPress.Security.NonceVerification.Recommended -- Verified elsewhere.
		// phpcs:disable WordPress.Security.NonceVerification.Missing -- Verified elsewhere.
		$staff_id = stripslashes(filter_var(isset($_REQUEST["id"]) ? $_REQUEST["id"] : '', FILTER_SANITIZE_NUMBER_INT)); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.MissingUnslash
		$get_staff_email = $wpdb->get_results($wpdb->prepare("SELECT staff_email FROM %1\$s WHERE staff_id = %d", $add_staff, $staff_id));

		$user = get_user_by('email', $get_staff_email->staff_email);
		if ($user && in_array('bookingor_staff', $user->roles)) {
			wp_delete_user($user->ID);
		}

		// phpcs:disable WordPress.Security.NonceVerification.Recommended -- Verified elsewhere.
		// phpcs:disable WordPress.Security.NonceVerification.Missing -- Verified elsewhere.
		// phpcs:disable WordPress.Security.ValidatedSanitizedInput.MissingUnslash -- Verified elsewhere.
		$wpdb->delete($add_staff, array(
			'staff_id' => $staff_id
		));
		$wpdb->delete($assign_staff_service, array(
			'staff_get_id' => $staff_id
		));
	}
	/**
	 * Adds a new staff member to the database based on the provided data.
	 * Handles staff creation, including user creation if necessary, and manages staff details, special days, holidays, assigned services, and locations.
	 *
	 * @return void
	 */
	public function bp_staff_update()
	{
		global $wpdb;
		$add_staff = $wpdb->prefix . self::$dp_prefix . 'staff_add';
		$assign_staff_service = $wpdb->prefix . self::$dp_prefix . 'staff_assign_service';
		$staff_location_assign = $wpdb->prefix . self::$dp_prefix . 'location_assign_staff';
		$staff_get_id =  isset($_REQUEST['get_staff_id']) ? intval($_REQUEST['get_staff_id']) : 0;
		if (isset($_REQUEST['action'])) {

			            if (isset($_POST['nonce'])) {
                if (!wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nonce'])), 'bookingor_ajax_nonce')) {
                    $response = [
                        'status' => htmlspecialchars('error'),
                        'message' => htmlspecialchars('Nonce verification failed.')
                    ];
                }
            }
			if (!current_user_can('manage_options')) {
				$response = [
					'status' => htmlspecialchars('error'),
					'message' => htmlspecialchars('You do not have permission.')
				];
				echo wp_json_encode($response);
				die();
			}
			$staff_first_name = sanitize_text_field(isset($_POST['staff_first_name']) ? $_POST['staff_first_name'] : '');
			$staff_last_name = sanitize_text_field(isset($_POST['staff_last_name']) ? $_POST['staff_last_name'] : '');
			$staff_phone = sanitize_text_field(isset($_POST['staff_phone']) ? $_POST['staff_phone'] : '');
			$staff_email = sanitize_text_field(isset($_POST['staff_email']) ? $_POST['staff_email'] : '');
			$staff_location = sanitize_text_field(isset($_POST['staff_location']) ? $_POST['staff_location'] : '');
			$staff_image = sanitize_text_field(isset($_POST['staff_image']) ? $_POST['staff_image'] : '');
			$status = sanitize_text_field(isset($_POST['status']) ? $_POST['status'] : '');

			$wpdb->update(
				$add_staff,
				array(
					'staff_first_name' => $staff_first_name,
					'staff_last_name' => $staff_last_name,
					'staff_email' => $staff_email,
					'staff_phone' => $staff_phone,
					'staff_location' => $staff_location,
					'staff_icon' => $staff_image,
					'status' => $status
				),
				array('staff_id' => $staff_get_id)
			);
			$id = $wpdb->insert_id;

			$wpdb->delete($assign_staff_service, array(
				'staff_get_id' => $staff_get_id,
			));


			/* ============================================================
		 	 Update assign services on header
			============================================ */
			$assign_services_in_staff = map_deep(isset($_POST['assign_services_in_staff']) ? $_POST['assign_services_in_staff'] : '', 'sanitize_text_field');
			if (!empty($assign_services_in_staff)) {
				$wpdb->delete($assign_staff_service, array(
					'staff_get_id' => $staff_get_id,
				));
				foreach ($assign_services_in_staff as $key => $value) {
					if (isset($_POST['staff_service_get_id'])) {
						$wpdb->update(
							$assign_staff_service,
							array(
								'staff_get_id' => $staff_get_id,
								'service_get_id' => $value['staff_service_get_id'],
							),
							array('staff_get_id' => $staff_get_id,)
						);
					}
					if (empty($assign_services_in_staff)) {
						$wpdb->delete($assign_staff_service, array(
							'staff_get_id' => $staff_get_id,
						));
					} else {
						$wpdb->insert(
							$assign_staff_service,
							array(
								'staff_get_id' => $staff_get_id,
								'service_get_id' =>  $value['staff_service_get_id'],
							)
						);
					}
				}
			} else {
				$wpdb->delete($assign_staff_service, array(
					'staff_get_id' => $staff_get_id,
				));
				$assign_services_in_staff = null;
			}
			/* ============================================================
			 /* ============================================================
			location update
			============================================ */

			$staff_location = map_deep(isset($_POST['service_assign_location_updated']) ? $_POST['service_assign_location_updated'] : '', 'sanitize_text_field');

			if (!empty($staff_location)) {
				$wpdb->delete($staff_location_assign, array(
					'staff_get_id' => $staff_get_id
				));
				foreach ($staff_location as $key => $value) {
					if (isset($_POST['service_location_get_id'])) {
						$wpdb->update(
							$staff_location_assign,
							array(
								'staff_get_id' => $staff_get_id,
								'location_get_id' =>  $value['service_location_get_id'],
							),
							array("staff_get_id", $staff_get_id)
						);
					}
					if (empty($_POST['service_assign_location_updated'])) {
						$wpdb->delete($staff_location, array(
							'staff_get_id' => $staff_get_id
						));
					} else {
						$wpdb->insert(
							$staff_location_assign,
							array(
								'staff_get_id' => $staff_get_id,
								'location_get_id' =>  $value['service_location_get_id'],
							),
						);
					}
				}
			} else {
				$wpdb->delete($staff_location_assign, array(
					'staff_get_id' => $staff_get_id
				));
				$_POST['service_location_get_id'] = null;
			}
			// ========================= location update end ==============================
			$get_staff_name = get_option('bookingor_settings_staff_name');
			$response = [
				'status' => htmlspecialchars('success'),
				'message' =>  esc_html($get_staff_name . ' Updated Successfully')
			];
			echo wp_json_encode($response);;
			exit;
		}
	}
	/**
	 * Adds a new staff member to the database based on the provided data.
	 * Handles staff creation, including user creation if necessary, and manages staff details, special days, holidays, assigned services, and locations.
	 *
	 * @return void
	 */
	public function bp_add_staff()
	{
		global $wpdb;
		$add_staff = $wpdb->prefix . self::$dp_prefix . 'staff_add';
		$assign_staff_service = $wpdb->prefix . self::$dp_prefix . 'staff_assign_service';
		$staff_location_assign = $wpdb->prefix . self::$dp_prefix . 'location_assign_staff';
		if (isset($_REQUEST['action'])) {
			            if (isset($_POST['nonce'])) {
                if (!wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nonce'])), 'bookingor_ajax_nonce')) {
                    $response = [
                        'status' => htmlspecialchars('error'),
                        'message' => htmlspecialchars('Nonce verification failed.')
                    ];
                }
            }
			if (!current_user_can('manage_options')) {
				$response = [
					'status' => htmlspecialchars('error'),
					'message' => htmlspecialchars('You do not have permission.')
				];
				echo wp_json_encode($response);
				die();
			}
			$staff_first_name =  sanitize_text_field($_POST['staff_first_name'] ?? "");
			$staff_last_name = sanitize_text_field($_POST['staff_last_name'] ?? "");
			$staff_phone = sanitize_text_field($_POST['staff_phone'] ?? "");
			$staff_email = sanitize_text_field($_POST['staff_email'] ?? "");
			$staff_image   = sanitize_text_field($_POST['staff_image'] ?? "");
			$status = sanitize_text_field($_POST['status'] ?? "");


			$count = $wpdb->get_var(
				$wpdb->prepare(
					"SELECT COUNT(*) FROM {$wpdb->prefix}bookingor_staff_add"
				)
			);

			if ($count >= 1) {
				echo  wp_json_encode($response = [
					'status' => htmlspecialchars('error'),
					'message' => htmlspecialchars('Error: Cannot insert more than 5 services')
				]);
				exit;
			} else {

				$wpdb->insert(
					$add_staff,
					array(
						'staff_first_name' => $staff_first_name,
						'staff_last_name' => $staff_last_name,
						'staff_email' => $staff_email,
						'staff_phone' => $staff_phone,
						'staff_icon' => $staff_image,
						'status' => $status,
					),
				);
				$id = $wpdb->insert_id;




				// =========================================

				/* ============================================================
		 	 add services on staff
			============================================ */
				$assign_services_in_staff = map_deep(isset($_POST['assign_services_in_staff']) ? $_POST['assign_services_in_staff'] : '', 'sanitize_text_field');

				if (!empty($assign_services_in_staff)) {
					$wpdb->delete($assign_staff_service, array(
						'staff_get_id' => $id,
					));
					foreach ($assign_services_in_staff as $key => $value) {
						if (isset($_POST['staff_service_get_id'])) {
							$wpdb->update(
								$assign_staff_service,
								array(
									'staff_get_id' => $id,
									'service_get_id' => $value['staff_service_get_id'],
								),
								array('staff_get_id' => $id,)
							);
						}
						if (empty($assign_services_in_staff)) {
							$wpdb->delete($assign_staff_service, array(
								'staff_get_id' => $id,
							));
						} else {
							$wpdb->insert(
								$assign_staff_service,
								array(
									'staff_get_id' => $id,
									'service_get_id' =>  $value['staff_service_get_id'],
								)
							);
						}
					}
				} else {
					$wpdb->delete($assign_staff_service, array(
						'staff_get_id' => $id,
					));
					$assign_services_in_staff = null;
				}
				/* ============================================================
		 	 end add services on staff
			============================================ */
				/* ============================================================
			location add staff
			============================================ */
				$staff_location = map_deep(isset($_POST['assign_locations_in_staff']) ? $_POST['assign_locations_in_staff'] : '', 'sanitize_text_field');

				if (!empty($staff_location)) {
					foreach ($staff_location as $key => $value) {
						$wpdb->insert(
							$staff_location_assign,
							array(
								'staff_get_id' => $id,
								'location_get_id' =>  $value['staff_location_get_id'],
							),
						);
					}
				} else {
					$_POST['staff_location_get_id'] = null;
				}
				// ========================= location end ==============================
				$get_staff_name = get_option('bookingor_settings_staff_name');
				$response = [
					'status' => htmlspecialchars('success'),
					'message' => esc_html($get_staff_name . ' Updated Successfully')
				];
				echo wp_json_encode($response);;
				exit;
			}
		}
	}
	/**
	 * Retrieves staff details from the database.
	 *
	 * Retrieves and returns staff information including staff ID, first name, last name, email, phone number, location, icon, weekly schedule, holidays, Google Calendar ID, Google access token, Google time zone, and status.
	 *
	 * @return array|null An array of staff details or null if no data is found.
	 */
	public static function bp_view_staff()
	{
		global $wpdb;
		$view_staff = $wpdb->prefix . self::$dp_prefix . 'staff_add';
		return self::$staff_view  =  $wpdb->get_results($wpdb->prepare("SELECT staff_id, staff_first_name, staff_last_name, staff_email, staff_phone, staff_location, staff_icon, status FROM %1\$s", $view_staff));
	}

	/**
	 * Retrieves staff details from the database based on the provided staff ID.
	 * Retrieves staff information including first name, last name, email, phone number, location, icon, tag line, about, weekly schedule, holidays, Google Calendar ID, Google access token, Google time zone, and status.
	 *
	 * @return stdClass An object containing staff data, special days, leave information, assigned services, and locations.
	 */
	public static function bp_get_staff_data()
	{
		$staffDetails = new stdClass();
		global $wpdb;
		$get_staff_data = $wpdb->prefix . self::$dp_prefix . 'staff_add';
		$get_staff_assign_service_data = $wpdb->prefix . self::$dp_prefix . 'staff_assign_service';
		$get_staff_location = $wpdb->prefix . self::$dp_prefix . 'location_assign_staff';
		$id = isset($_REQUEST['id']) ? intval($_REQUEST['id']) : 0;
		self::$staff_data  =  $wpdb->get_results($wpdb->prepare("
			SELECT 
				staff_id, 
				staff_first_name, 
				staff_last_name, 
				staff_email, 
				staff_phone, 
				staff_location, 
				staff_icon,
				status 
			FROM 
				%1\$s 
			WHERE 
				staff_id = %2\$d
		", $get_staff_data, $id));

		self::$staff_assign  =  $wpdb->get_results($wpdb->prepare("
			SELECT 
				assign_id, 
				staff_get_id, 
				service_get_id, 
				staff_price 
			FROM 
				%1\$s 
			WHERE 
				staff_get_id = %2\$d
		", $get_staff_assign_service_data, $id));
		self::$staff_location = $wpdb->get_results($wpdb->prepare("
			SELECT 
				location_assign_id, 
				location_get_id, 
				staff_get_id 
			FROM 
				%1\$s 
			WHERE 
				staff_get_id = %2\$d
		", $get_staff_location, $id));
		$staffDetails->staffData = self::$staff_data;
		$staffDetails->staffAssign = self::$staff_assign;
		$staffDetails->staffLocation = self::$staff_location;
		return $staffDetails;
	}
	/**
	 * Retrieves and returns the list of locations for staff members.
	 *
	 * Retrieves location details including ID, title, icon, country, city, address, phone number, latitude, longitude, time sheet, and status.
	 *
	 * @return array|null An array of location details or null if no data is found.
	 */
	public static function bp_get_location_fr_staff()
	{
		global $wpdb;
		$staff_get_location = $wpdb->prefix . self::$dp_prefix . 'location';
		if (!empty(self::$staff_add_location)) {
			return	self::$staff_add_location  =  $wpdb->get_results($wpdb->prepare("SELECT location_id, location_title, location_icon, location_address, location_phone, status FROM %1\$s",  $staff_get_location));
		}
	}
}
