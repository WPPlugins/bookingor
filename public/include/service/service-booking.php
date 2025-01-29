<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

class BK_NGOR_service_booking
{
	public static $dp_prefix = "bookingor_";

	/**
	 * Confirms a booking and sends notifications to the customer and the business.
	 *
	 * This function creates a new booking record in the database and sends email notifications to the customer and the business. It also handles the payment processing for the booking.
	 *
	 * @return void
	 */
	public static function bp_confirm_booking()
	{
		global $wpdb;
		
		// phpcs:disable WordPress.Security.NonceVerification.Recommended -- Verified elsewhere.
        // phpcs:disable WordPress.Security.NonceVerification.Missing -- Verified elsewhere.
		$default_booking_status = get_option('bookingor_settings_default_booking_status');
		$email_check = 'customer_email_' . $default_booking_status;
		$staff_email_check = 'employee_email_' . $default_booking_status;
		$booked_customer = $wpdb->prefix .  self::$dp_prefix . 'booked_appointment';
		$book_appointment = $wpdb->prefix . self::$dp_prefix . 'confirm_booking_details';
		$customer_details = $wpdb->prefix . self::$dp_prefix . 'customer_add';
		$customer_payment_data = $wpdb->prefix . self::$dp_prefix . 'customers_payment';
		$notifications = $wpdb->prefix . self::$dp_prefix . 'notifications';
		$extra_booked =	$wpdb->prefix . self::$dp_prefix . 'extra_booked';
		$customer_first_name    = sanitize_text_field(wp_unslash(isset($_POST['customer_first_name']) ? $_POST['customer_first_name'] : null));
		$customer_last_name     = sanitize_text_field(wp_unslash(isset($_POST['customer_last_name']) ? $_POST['customer_last_name'] : null));
		$customer_email_address = sanitize_text_field(wp_unslash(isset($_POST['customer_email_address']) ? $_POST['customer_email_address'] : null));
		$customer_phone         = sanitize_text_field(wp_unslash(isset($_POST['customer_phone']) ? $_POST['customer_phone'] : null));
		$customer_payment_design = sanitize_text_field(wp_unslash($_POST['customer_pay'] ?? ""));
		if (isset($_REQUEST['action'])) {
			$customer_password = wp_generate_password(12, true);
			$js = array_map('sanitize_text_field', wp_unslash($_POST['design_final_booking'] ?? ""));
			$extra_customer = isset($js['extra_details']) ? $js['extra_details'] : null;
			if (get_option('bookingor_settings_woocommerce_payment_active') === 'on' && !empty($js['wc_product_id'])) {
				$order_id = get_query_var('order-received');
				$order = wc_get_order($order_id);
			}
			if ($customer_payment_design === "paypal") {
			}
			if (is_user_logged_in() && in_array('bookingor_customer', wp_get_current_user()->roles) || in_array('administrator', wp_get_current_user()->roles)) {
				$current_user = wp_get_current_user();
				$user_email = $current_user->user_email;
				$escaped_user_email = $wpdb->prepare('%s', $user_email);
				$get_customer_id = null;
				$get_customer_id = $wpdb->get_var(
					$wpdb->prepare(
						"SELECT customer_id FROM {$wpdb->prefix}bookingor_customer_add WHERE customer_email = %d",
						$user_email
					)
				);
				if (empty($get_customer_id)) {
					$wpdb->insert(
						$customer_details,
						array(
							'customer_first_name' => $customer_first_name,
							'customer_last_name' =>  $customer_last_name,
							'customer_email' =>  $customer_email_address,
							'customer_phone' =>  $customer_phone,
						),
					);
				}
				$customer_id = $wpdb->insert_id;
				if (!empty($js['repeat_details']) && isset($js['repeat_details'])) {
					foreach ($js['repeat_details'] as $key => $value) {
						$wpdb->insert(
							$booked_customer,
							array(
								'customer_get_id' =>  $customer_id,
								'service_get_id' => $js['get_service_id'],
								'staff_get_id' =>  isset($js['get_staff_id']) ? $js['get_staff_id'] : null,
								'category_get_id' => isset($js['category_id']) ? $js['category_id'] : null,
								'location_get_id' => isset($js['location_get_id']) ? $js['location_get_id'] : null,
								'people_count' => $js['selected_max_capacity'],
								'start_time' => Glue_add_on::convert12To24($js['get_start_time']),
								'end_time' => Glue_add_on::convert12To24($js['get_end_time']),
								'duration_service' =>  $js['service_duration'],
								'picked_date' => $value['date'],
								'picked_date_end' => date('Y-m-d', strtotime($value['date'] . ' ' . Glue_add_on::convert12To24($js['get_start_time']) . ' + ' . $js['service_duration'] . ' minutes')),
								'discount_get_price' =>  '',
								'service_get_price' =>  $value['repeat_cost'],
								'payment_method' => $customer_payment_design,
								'appoint_status' => $default_booking_status
							),
						);
						$booked_id = $wpdb->insert_id;

						if ($customer_payment_design === 'on-visit') {
							$wpdb->insert(
								$customer_payment_data,
								array(
									'customer_get_id' =>  $customer_id,
									'book_get_id' => $booked_id,
									'payment_method' =>  $customer_payment_design,
									'payment_status' => 'pending',
									'paid_amount' =>  '',
								),
							);
						}
					}
				}
				$wpdb->insert(
					$booked_customer,
					array(
						'customer_get_id' => !empty($get_customer_id) ? $get_customer_id : $customer_id,
						'service_get_id' => $js['get_service_id'],
						'staff_get_id' =>  isset($js['get_staff_id']) ? $js['get_staff_id'] : null,
						'category_get_id' => isset($js['category_id']) ? $js['category_id'] : null,
						'location_get_id' => isset($js['location_get_id']) ? $js['location_get_id'] : null,
						'people_count' => $js['selected_max_capacity'],
						'start_time' => Glue_add_on::convert12To24($js['get_start_time']),
						'end_time' => Glue_add_on::convert12To24($js['get_end_time']),
						'duration_service' =>  $js['service_duration'],
						'picked_date' => $js['get_full_date'],
						// 'picked_date_end' => date('Y-m-d', strtotime($value['date'] . ' ' . Glue_add_on::convert12To24($js['get_start_time']) . ' + ' . $js['service_duration'] . ' minutes')),
						'service_get_price' =>  $js['service_price'],
						'payment_method' => $customer_payment_design,
						'appoint_status' => $default_booking_status
					),
				);
				$booked_id = $wpdb->insert_id;
				// if (empty($get_customer_id)) {
				$wpdb->update(
					$customer_details,
					array(
						'book_get_id' => $booked_id,
					),
					array('customer_id' => !empty($get_customer_id) ? $get_customer_id : $customer_id)
				);
				// }
				$get_book_id = $booked_id;
				if ($customer_payment_design === 'on-visit') {
					$wpdb->insert(
						$customer_payment_data,
						array(
							'customer_get_id' =>  !empty($get_customer_id) ? $get_customer_id : $customer_id,
							'book_get_id' => $booked_id,
							'payment_method' =>  $customer_payment_design,
							'payment_status' => 'pending',
							'paid_amount' =>  '',
						),
					);
				}


				$customer_full_name = $customer_first_name . ' ' . $customer_last_name;
				$f_currency_symbol = get_option("bookingor_settings_country_currency");

				$customer_id = $wpdb->insert_id;
				$email_content_customer = $wpdb->get_row(
					$wpdb->prepare("SELECT 
						id, name_action, name, subject, text, send_to, 	type, paid_amount, tax_charges, coupon_id, book_date, 
						book_time, status FROM 
						%1\$s WHERE 
						name_action = '%2\$s'", $notifications, $email_check)
				);

				$content_staff_only = $wpdb->get_row(
					$wpdb->prepare("SELECT 
					id, name_action, name, subject, text, send_to, 	type, paid_amount, tax_charges, coupon_id, book_date, 
					book_time, status FROM 
					%1\$s WHERE 
					name_action = '%2\$s'", $notifications, $staff_email_check)
				);


				$categoryString = [];
				$serviceString = [];
				$staffString = [];
				$locationString = [];
				$customerString = [];
				$businessString = [];
				$bookedString = [];
				$bookingData = Bookingor_Admin::get_last_booking_data($booked_id);
				$get_currency = get_option('bookingor_settings_currency_symbol');
				$categoryString = $bookingData['categoryString'];
				$serviceString = $bookingData['serviceString'];
				$staffString = isset($bookingData['staffString']) ? $bookingData['staffString'] : '';
				$customerString = $bookingData['customerString'];
				$bookedString = $bookingData['bookedString'];
				$locationString = isset($bookingData['locationString']) ? $bookingData['locationString'] : "";
				$businessString = isset($bookingData['businessString']) ? $bookingData['businessString'] : "";
				if (!empty(get_option("bookingor_settings_email_type"))) {
					$subject_customer = BK_NGOR_emailNotification::string_Placeholder_variable($categoryString, $serviceString, $staffString, $customerString, $bookedString, $locationString, $businessString, $email_content_customer->subject);

					$subject_staff = BK_NGOR_emailNotification::string_Placeholder_variable($categoryString, $serviceString, $staffString, $customerString, $bookedString, $locationString, $businessString, $content_staff_only->subject);

					$body_customer = BK_NGOR_emailNotification::string_Placeholder_variable(
						$categoryString,
						$serviceString,
						$staffString,
						$customerString,
						$bookedString,
						$locationString,
						$businessString,
						$email_content_customer->text
					);

					$body_staff = BK_NGOR_emailNotification::string_Placeholder_variable(
						$categoryString,
						$serviceString,
						$staffString,
						$customerString,
						$bookedString,
						$locationString,
						$businessString,
						$content_staff_only->text
					);
					BK_NGOR_emailNotification::sendEmail($customer_email_address, $subject_customer, $body_customer);
					BK_NGOR_emailNotification::sendEmail($js['get_staff_email'], $subject_staff, $body_staff);
				}
				$bookingData = Bookingor_Admin::get_last_booking_data($get_book_id);
			} else {
				$wpdb->insert(
					$booked_customer,
					array(
						'service_get_id' => $js['get_service_id'],
						'staff_get_id' =>  isset($js['get_staff_id']) ? $js['get_staff_id'] : null,
						'category_get_id' => isset($js['category_id']) ? $js['category_id'] : null,
						'location_get_id' => isset($js['location_get_id']) ? $js['location_get_id'] : null,
						'people_count' => $js['selected_max_capacity'],
						'start_time' => Glue_add_on::convert12To24($js['get_start_time']),
						'end_time' => Glue_add_on::convert12To24($js['get_end_time']),
						'duration_service' =>  $js['service_duration'],
						'picked_date' => $js['get_full_date'],
						'picked_date_end' => date('Y-m-d', strtotime($value['date'] . ' ' . Glue_add_on::convert12To24($js['get_start_time']) . ' + ' . $js['service_duration'] . ' minutes')),
						'service_get_price' =>  $js['service_price'],
						'payment_method' => $customer_payment_design,
						'appoint_status' => $default_booking_status
					),
				);
				$booked_id = $wpdb->insert_id;
				$wpdb->insert(
					$customer_details,
					array(
						'book_get_id' => $booked_id,
						'customer_first_name' => $customer_first_name,
						'customer_last_name' =>  $customer_last_name,
						'customer_email' =>  $customer_email_address,
						'customer_phone' =>  $customer_phone,
					),
				);
				$customer_id = $wpdb->insert_id;
				$wpdb->update(
					$booked_customer,
					array(
						'customer_get_id' =>  $booked_id,
					),
					array('book_id' => $booked_id),
				);
				if (get_option('bookingor_settings_customer_create_account') === 'on') {
					$user_id = wp_insert_user(
						array(
							'user_login' => $customer_first_name . '_' . $customer_id,
							'user_pass'  => $customer_password,
							'first_name' => $customer_first_name,
							'last_name' => $customer_last_name,
							'user_email' => $customer_email_address,
							'role'       => 'bookingor_customer',
							'user_status' => 1,
							'user_registered' => current_time('mysql'),
							'user_activation_key' => wp_generate_password(20, true)
						)
					);
					if (!is_wp_error($user_id)) {
						add_user_meta($user_id, 'first_name', $customer_first_name);
						add_user_meta($user_id, 'last_name', $customer_last_name);
						$subject_customer = 'Your new account password';
						$message = 'Your password is: ' . $customer_password;
						BK_NGOR_emailNotification::sendEmail($customer_email_address, $subject_customer, $message);
					} else {
					}
				}
				if (!empty($js['repeat_details'])) {
					foreach ($js['repeat_details'] as $key => $value) {
						$wpdb->insert(
							$booked_customer,
							array(
								'customer_get_id' =>  $customer_id,
								'service_get_id' => $js['get_service_id'],
								'staff_get_id' =>  isset($js['get_staff_id']) ? $js['get_staff_id'] : null,
								'category_get_id' => isset($js['category_id']) ? $js['category_id'] : null,
								'location_get_id' => isset($js['location_get_id']) ? $js['location_get_id'] : null,
								'people_count' => $js['selected_max_capacity'],
								'start_time' => Glue_add_on::convert12To24($js['get_start_time']),
								'end_time' => Glue_add_on::convert12To24($js['get_end_time']),
								'duration_service' =>  $js['service_duration'],
								'picked_date' => $value['date'],
								'picked_date_end' => date('Y-m-d', strtotime($value['date'] . ' ' . Glue_add_on::convert12To24($js['get_start_time']) . ' + ' . $js['service_duration'] . ' minutes')),
								'service_get_price' =>  $value['repeatPrice'],
								'payment_method' => $customer_payment_design,
								'appoint_status' => $default_booking_status
							),
						);
					}
				}

				if ($customer_payment_design === 'on-visit') {
					$wpdb->insert(
						$customer_payment_data,
						array(
							'customer_get_id' =>  $customer_id,
							'book_get_id' => $booked_id,
							'payment_method' =>  $customer_payment_design,
							'payment_status' => 'pending',
							'paid_amount' =>  '',
						),
					);
				}
				$customer_full_name = $customer_first_name . ' ' . $customer_last_name;

				$id = $wpdb->insert_id;
				$email_content_customer = $wpdb->get_row($wpdb->prepare("
					SELECT 
						id, 
						name_action, 
						name, 
						subject, 
						text, 
						send_to, 
						type, 
						paid_amount, 
						tax_charges, 
						coupon_id, 
						book_date, 
						book_time, 
						status 
					FROM 
						%1\$s 
					WHERE 
						name_action = %2\$s", $notifications, $email_check));
				$categoryString = [];
				$serviceString = [];
				$staffString = [];
				$locationString = [];
				$customerString = [];
				$businessString = [];
				$bookingString = [];
				$bookingData = Bookingor_Admin::get_last_booking_data($booked_id);
				$categoryString = $bookingData['categoryString'];
				$serviceString = $bookingData['serviceString'];
				$staffString = $bookingData['staffString'];
				$customerString = $bookingData['customerString'];
				$bookedString = $bookingData['bookedString'];
				$locationString = $bookingData['locationString'];
				$businessString = $bookingData['businessString'];
				if (!empty(get_option("bookingor_settings_email_type"))) {
					$subject_customer = BK_NGOR_emailNotification::string_Placeholder_variable($categoryString, $serviceString, $staffString, $customerString, $bookedString, $locationString, $businessString, $email_content_customer->subject);
					$body_customer = BK_NGOR_emailNotification::string_Placeholder_variable($categoryString, $serviceString, $staffString, $customerString, $bookedString, $locationString, $businessString,  $email_content_customer->text);
					BK_NGOR_emailNotification::sendEmail($customer_email_address, $subject_customer, $body_customer);
					BK_NGOR_emailNotification::sendEmail($customer_email_address, $subject_customer, $body_customer);
				}
			}
		}
	}
}
