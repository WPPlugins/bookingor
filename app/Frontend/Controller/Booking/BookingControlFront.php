<?php

namespace Bookingor\Frontend\Controller\Booking;

use Bookingor\Integrations\Email\EmailNotification;
use Bookingor\Integrations\Whatsapp\WhatsappIntegration;
use Bookingor\Integrations\PayPal\PayPalIntegration;
use Bookingor\Integrations\Twilio\TwilioIntegration;
use PHPMailer\PHPMailer\Exception;
use Bookingor\Helper\HelperControl;
use Omnipay\Omnipay;
use Omnipay\PayPal\ExpressGateway;
use PHPMailer\PHPMailer\PHPMailer;


class BookingControlFront
{

	private static $bookingorDb;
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
		self::$bookingorDb = $wpdb;
		$default_booking_status = get_option('bookingor_settings_default_booking_status');
		$email_check = 'customer_email_' . $default_booking_status;
		$staff_email_check = 'employee_email_' . $default_booking_status;
		$get_whatsapp_action_customer = 'customer_whatsapp_' . $default_booking_status;
		$get_whatsapp_action_staff = 'employee_whatsapp_' . $default_booking_status;
		$sms_check_customer = 'customer_sms_' . $default_booking_status;
		$sms_check_staff = 'employee_sms_' . $default_booking_status;
		$booked_customer = $wpdb->prefix . self::$dp_prefix . 'booked_appointment';
		$book_appointment = $wpdb->prefix . self::$dp_prefix . 'confirm_booking_details';
		$customer_details = $wpdb->prefix . self::$dp_prefix . 'customer_add';
		$customer_payment_data = $wpdb->prefix . self::$dp_prefix . 'customers_payment';
		$notifications = $wpdb->prefix . self::$dp_prefix . 'notifications';
		$extra_booked = $wpdb->prefix . self::$dp_prefix . 'extra_booked';
		$customer_first_name = sanitize_text_field(wp_unslash($_POST['customer_first_name'] ?? ""));
		$customer_last_name = sanitize_text_field(wp_unslash($_POST['customer_last_name'] ?? ""));
		$customer_email_address = sanitize_text_field(wp_unslash($_POST['customer_email_address'] ?? ""));
		$customer_phone = sanitize_text_field(wp_unslash($_POST['customer_phone'] ?? ""));
		$customer_payment_design = sanitize_text_field(wp_unslash($_POST['customer_pay'] ?? ""));
		$f_currency_symbol = get_option("bookingor_settings_country_currency");


		if (isset($_REQUEST['action'])) {
			if (isset($_POST['nonce'])) {
				if (!wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nonce'])), 'bookingor_ajax_nonce')) {
					$response = [
						'status' => htmlspecialchars('error'),
						'message' => htmlspecialchars('Nonce verification failed.')
					];
					echo wp_json_encode($response);
				}
			}

			$customer_password = wp_generate_password(12, true);
			$js = map_deep(wp_unslash($_POST['design_final_booking'] ?? ""), 'sanitize_text_field');
			$timeZoneName = $js['timeZoneName'] ?? "";
			$extra_customer = isset($js['extra_details']) ? $js['extra_details'] : null;
			if (get_option('bookingor_settings_woocommerce_payment_active') === 'on' && !empty($js['wc_product_id'])) {
				$order_id = get_query_var('order-received');
				$order = wc_get_order($order_id);
			}

			// user logged in
			if (is_user_logged_in() && in_array('bookingor_customer', wp_get_current_user()->roles) || in_array('administrator', wp_get_current_user()->roles)) {
				$current_user = wp_get_current_user();
				$user_email = $current_user->user_email;
				$escaped_user_email = $wpdb->prepare('%s', $user_email);
				$get_customer_id = null;
				$get_customer_id = self::$bookingorDb->get_var(
					$wpdb->prepare(
						"SELECT customer_id FROM {$wpdb->prefix}bookingor_customer_add WHERE customer_email = '$user_email'",

					)
				);
				if (empty($get_customer_id)) {
					self::$bookingorDb->insert(
						$customer_details,
						array(
							'customer_first_name' => $customer_first_name,
							'customer_last_name' => $customer_last_name,
							'customer_email' => $customer_email_address,
							'customer_phone' => $customer_phone,
						),
					);
				}
				$customer_id = $wpdb->insert_id;
				if (!empty($js['repeat_details']) && isset($js['repeat_details'])) {
					foreach ($js['repeat_details'] as $key => $value) {
						self::$bookingorDb->insert(
							$booked_customer,
							array(
								'customer_get_id' => $customer_id,
								'service_get_id' => $js['get_service_id'],
								'staff_get_id' => isset($js['get_staff_id']) ? $js['get_staff_id'] : null,
								'category_get_id' => isset($js['category_id']) ? $js['category_id'] : null,
								'location_get_id' => isset($js['location_get_id']) ? $js['location_get_id'] : null,
								'people_count' => $js['selected_max_capacity'],
								'start_time' => HelperControl::convert12To24($js['get_start_time'] ?? ""),
								'end_time' => HelperControl::convert12To24($js['get_end_time'] ?? ""),
								'duration_service' => $js['service_duration'],
								'picked_date' => $value['date'],
								'picked_date_end' => date('Y-m-d', strtotime($value['date'] . ' ' . HelperControl::convert12To24($js['get_start_time']) . ' + ' . $js['service_duration'] ?? "" . ' minutes')),
								'discount_get_price' => '',
								'extra_get_price' => isset($js['extra_total_price']) ? $js['extra_total_price'] : 0,
								'service_get_price' => $value['repeat_cost'] ?? "",
								'tax_get_price' => $js['service_tax'] ?? "",
								'payment_method' => $customer_payment_design,
								'token_code' => sanitize_text_field(wp_unslash($_POST['nonce'])),
								'appoint_status' => $default_booking_status
							),
						);
						$booked_id = $wpdb->insert_id;
						foreach ($extra_customer as $extra_details) {
							$extra_id = $extra_details['extra_id'];
							$extra_name = $extra_details['extra_name'];
							$extra_duration = $extra_details['extra_duration'];
							$extra_price = $extra_details['extra_price'];
							$extra_qty = $extra_details['extra_qty'];
							self::$bookingorDb->insert(
								$extra_booked,
								array(
									'get_book_id' => $booked_id,
									'extra_get_id' => $extra_id,
									'extra_get_price' => $extra_duration,
									'extra_get_price' => $extra_price,
									'extra_get_max_qty' => $extra_qty
								)
							);
						}
						if ($customer_payment_design === 'on-visit') {
							self::$bookingorDb->insert(
								$customer_payment_data,
								array(
									'customer_get_id' => $customer_id,
									'book_get_id' => $booked_id,
									'payment_method' => $customer_payment_design,
									'payment_status' => 'pending',
									'paid_amount' => '',
								),
							);
						}
					}
				}
				self::$bookingorDb->insert(
					$booked_customer,
					array(
						'customer_get_id' => !empty($get_customer_id) ? $get_customer_id : $customer_id,
						'service_get_id' => $js['get_service_id'],
						'staff_get_id' => isset($js['get_staff_id']) ? $js['get_staff_id'] : null,
						'category_get_id' => isset($js['category_id']) ? $js['category_id'] : null,
						'location_get_id' => isset($js['location_get_id']) ? $js['location_get_id'] : null,
						'people_count' => $js['selected_max_capacity'] ?? "",
						'start_time' => HelperControl::convert12To24($js['get_start_time'] ?? ""),
						'end_time' => HelperControl::convert12To24($js['get_end_time'] ?? ""),
						'duration_service' => $js['service_duration'] ?? "",
						'picked_date' => $js['get_full_date'] ?? "",
						'picked_date_end' => date('Y-m-d', strtotime(($value['date'] ?? '') . ' ' . HelperControl::convert12To24($js['get_start_time'] ?? '') . ' + ' . ($js['service_duration'] ?? '') . ' minutes')),
						'discount_get_price' => '',
						'extra_get_price' => isset($js['extra_total_price']) ? $js['extra_total_price'] : 0,
						'service_get_price' => $js['service_price'] ?? "",
						'tax_get_price' => $js['service_tax'] ?? "",
						'token_code' => sanitize_text_field(wp_unslash($_POST['nonce'])),
						'payment_method' => $customer_payment_design,
						'appoint_status' => $default_booking_status
					),
				);
				$booked_id = $wpdb->insert_id;
				self::$bookingorDb->update(
					$customer_details,
					array(
						'book_get_id' => $booked_id,
					),
					array('customer_id' => !empty($get_customer_id) ? $get_customer_id : $customer_id)
				);

				$get_book_id = $booked_id;
				if ($customer_payment_design === 'on-visit') {
					self::$bookingorDb->insert(
						$customer_payment_data,
						array(
							'customer_get_id' => !empty($get_customer_id) ? $get_customer_id : $customer_id,
							'book_get_id' => $booked_id,
							'payment_method' => $customer_payment_design,
							'payment_status' => 'pending',
							'paid_amount' => '',
						),
					);
				}
				if ($customer_payment_design === "paypal") {
					if (is_plugin_active('bookingor-paypal-addon/bookingor-paypal-addon.php')) {
						require_once(ABSPATH . 'wp-content/plugins/bookingor-paypal-addon/admin/include/paypal-control.php');

						if (class_exists('BK_NGOR_paypal_controller')) {
							$paypal_payment = new BK_NGOR_paypal_controller();

							$result = $paypal_payment->makePayment($js['sum_total_cost'], $f_currency_symbol);
							echo wp_json_encode($result);
						}
					}
				}

				if (!empty($extra_customer) && isset($extra_customer)) {
					foreach ($extra_customer as $extra_details) {
						$extra_id = $extra_details['extra_id'];
						$extra_name = $extra_details['extra_name'];
						$extra_duration = $extra_details['extra_duration'];
						$extra_price = $extra_details['extra_price'];
						$extra_qty = $extra_details['extra_qty'];
						self::$bookingorDb->insert(
							$extra_booked,
							array(
								'get_book_id' => $booked_id,
								'extra_get_id' => $extra_id,
								'extra_get_price' => $extra_duration,
								'extra_get_price' => $extra_price,
								'extra_get_max_qty' => $extra_qty
							)
						);
					}
				}

				

				$customer_full_name = $customer_first_name . ' ' . $customer_last_name;
				$f_currency_symbol = get_option("bookingor_settings_country_currency");

				$customer_id = $wpdb->insert_id;
				$email_content_customer = self::$bookingorDb->get_row(
					self::$bookingorDb->prepare("SELECT 
						id, name_action, name, subject, text, send_to, 	type, paid_amount, tax_charges, coupon_id, book_date, 
						book_time, status FROM 
						%1\$s WHERE 
						name_action = '%2\$s' and type = 'email'", $notifications, $email_check)
				);



				// sms content cutomer
				$sms_content_customer = self::$bookingorDb->get_row(
					self::$bookingorDb->prepare("SELECT 
						id, name_action, name, subject, text, send_to, 	type, paid_amount, tax_charges, coupon_id, book_date, 
						book_time, status FROM 
						%1\$s WHERE 
						name_action = '%2\$s' and type = 'sms'", $notifications, $sms_check_customer)
				);

				$sms_content_staff = self::$bookingorDb->get_row(
					self::$bookingorDb->prepare("SELECT 
						id, name_action, name, subject, text, send_to, 	type, paid_amount, tax_charges, coupon_id, book_date, 
						book_time, status FROM 
						%1\$s WHERE 
						name_action = '%2\$s' and type = 'sms'", $notifications, $sms_check_staff)
				);


				//Whatsapp content customer
				$whatsapp_content_customer = self::$bookingorDb->get_row(
					self::$bookingorDb->prepare("SELECT 
						id, name_action, name, subject, text, send_to, 	type, paid_amount, tax_charges, coupon_id, book_date, 
						book_time, status FROM 
						%1\$s WHERE 
						name_action = '%2\$s' and type = 'whatsapp'", $notifications, $get_whatsapp_action_customer)
				);

				$whatsapp_content_staff = self::$bookingorDb->get_row(
					self::$bookingorDb->prepare("SELECT 
						id, name_action, name, subject, text, send_to, 	type, paid_amount, tax_charges, coupon_id, book_date, 
						book_time, status FROM 
						%1\$s WHERE 
						name_action = '%2\$s' and type = 'whatsapp'", $notifications, $get_whatsapp_action_staff)
				);


				$content_staff_only = self::$bookingorDb->get_row(
					self::$bookingorDb->prepare("SELECT 
					id, name_action, name, subject, text, send_to, 	type, paid_amount, tax_charges, coupon_id, book_date, 
					book_time, status FROM 
					%1\$s WHERE 
					name_action = '%2\$s' and type = 'email'", $notifications, $staff_email_check)
				);


				$categoryString = [];
				$serviceString = [];
				$staffString = [];
				$locationString = [];
				$customerString = [];
				$businessString = [];
				$bookedString = [];
				$bookingData = HelperControl::get_last_booking_data($booked_id);
				$get_currency = get_option('bookingor_settings_currency_symbol');
				$categoryString = $bookingData['categoryString'];
				$serviceString = $bookingData['serviceString'];
				$staffString = isset($bookingData['staffString']) ? $bookingData['staffString'] : '';
				$customerString = $bookingData['customerString'];
				$bookedString = $bookingData['bookedString'];
				$locationString = isset($bookingData['locationString']) ? $bookingData['locationString'] : "";
				$businessString = isset($bookingData['businessString']) ? $bookingData['businessString'] : "";
				if (!empty(get_option("bookingor_settings_email_type"))) {
					$subject_customer = EmailNotification::string_Placeholder_variable($categoryString, $serviceString, $staffString, $customerString, $bookedString, $locationString, $businessString, $email_content_customer->subject);
					$subject_staff = EmailNotification::string_Placeholder_variable($categoryString, $serviceString, $staffString, $customerString, $bookedString, $locationString, $businessString, $content_staff_only->subject);
					$body_customer = EmailNotification::string_Placeholder_variable(
						$categoryString,
						$serviceString,
						$staffString,
						$customerString,
						$bookedString,
						$locationString,
						$businessString,
						$email_content_customer->text
					);

					$body_staff = EmailNotification::string_Placeholder_variable(
						$categoryString,
						$serviceString,
						$staffString,
						$customerString,
						$bookedString,
						$locationString,
						$businessString,
						$content_staff_only->text
					);
					if (!empty(get_option("bookingor_settings_email_type"))) {
						EmailNotification::sendEmail($customer_email_address, $subject_customer, $body_customer);
						EmailNotification::sendEmail($js['get_staff_email'] ?? "", $subject_staff, $body_staff);
					}
				}
				if (class_exists('Bookingor\Integrations\Twilio\TwilioIntegration') && get_option('bookingor_settings_twilio_active') === 'on') {
					$body_customer_sms = TwilioIntegration::string_Placeholder_variable(
						$categoryString,
						$serviceString,
						$staffString,
						$customerString,
						$bookedString,
						$locationString,
						$businessString,
						$sms_content_customer->text
					);
					$body_staff_sms = TwilioIntegration::string_Placeholder_variable(
						$categoryString,
						$serviceString,
						$staffString,
						$customerString,
						$bookedString,
						$locationString,
						$businessString,
						$sms_content_staff->text
					);

					TwilioIntegration::sendSMSNotification($customer_phone, $body_customer_sms);
					TwilioIntegration::sendSMSNotification($js['get_staff_phone'], $body_staff_sms);

					// require_once(ABSPATH . 'wp-content/plugins/bookingor-sms/includes/integrations/twilio-integration/twilio-integration.php');
				}

				if (class_exists('Bookingor\Integrations\Whatsapp\WhatsappIntegration')) {
					$body_customer_whatsapp = WhatsappIntegration::string_Placeholder_variable(
						$categoryString,
						$serviceString,
						$staffString,
						$customerString,
						$bookedString,
						$locationString,
						$businessString,
						$whatsapp_content_customer->text
					);
					$subject_customer_whatsapp = WhatsappIntegration::string_Placeholder_variable(
						$categoryString,
						$serviceString,
						$staffString,
						$customerString,
						$bookedString,
						$locationString,
						$businessString,
						$whatsapp_content_customer->subject
					);

					$body_staff_whatsapp = WhatsappIntegration::string_Placeholder_variable(
						$categoryString,
						$serviceString,
						$staffString,
						$customerString,
						$bookedString,
						$locationString,
						$businessString,
						$whatsapp_content_staff->text
					);

					$subject_staff_whatsapp = WhatsappIntegration::string_Placeholder_variable(
						$categoryString,
						$serviceString,
						$staffString,
						$customerString,
						$bookedString,
						$locationString,
						$businessString,
						$whatsapp_content_staff->subject
					);

					$headerVariables = [
						'service_name' => "Yoga Class"
					];
					// print_r($body_staff_whatsapp);

					// $bodyVariables = [
					// 	'customer_first_name' => "John",
					// 	'customer_last_name' => "Doe",
					// 	'service_name' => "Yoga Class",
					// 	'business_name' => "Wellness Center"
					// ];
					// WhatsappIntegration::sendMessage($customer_phone);
					WhatsappIntegration::sendTemplateMessage($customer_phone, $get_whatsapp_action_customer, $subject_customer_whatsapp, $body_customer_whatsapp);
					WhatsappIntegration::sendTemplateMessage($js['get_staff_phone'], $get_whatsapp_action_staff, $subject_staff_whatsapp, $body_staff_whatsapp);
				}


				// Google Calendar Integration
				if (class_exists('Bookingor\Integrations\GoogleCalendar\GoogleCalendarIntegration') && isset($js['get_staff_id'])) {
					// Get staff Google Calendar credentials
					$staff_data = self::$bookingorDb->get_row(
						$wpdb->prepare(
							"SELECT google_access_token, google_calendar_id, google_time_zone FROM {$wpdb->prefix}bookingor_staff_add WHERE staff_id = %d",
							$js['get_staff_id']
						),
						ARRAY_A
					);
					$google_calender_title_text = get_option("bookingor_settings_google_calendar_event_title");
					$google_calender_description = get_option("bookingor_settings_google_calendar_event_description");
					$google_calender_event_title = GoogleCalendarIntegration::string_Placeholder_variable(
						$categoryString,
						$serviceString,
						$staffString,
						$customerString,
						$bookedString,
						$locationString,
						$businessString,
						$google_calender_title_text
					);

					$google_calender_event_description = GoogleCalendarIntegration::string_Placeholder_variable(
						$categoryString,
						$serviceString,
						$staffString,
						$customerString,
						$bookedString,
						$locationString,
						$businessString,
						$google_calender_description
					);


					// print_r($google_calender_title_text . $google_calender_event_title);
					// print_r($google_calender_event_description . $google_calender_event_description);
					// exit;

					if (!empty($staff_data['google_access_token']) && !empty($staff_data['google_calendar_id'])) {
						try {

							$googleCalendar = new GoogleCalendarIntegration();
							$googleCalendar->set_Access_Token($staff_data['google_access_token']);



							// Prepare event data
							$service_name = $google_calender_event_title;
							$location_name = $js['get_location_name'] ?? '';
							$description = $google_calender_event_description;

							// Format datetime for Google Calendar (RFC3339)
							$start_datetime = date('Y-m-d\TH:i:s', strtotime($js['get_full_date'] . ' ' . HelperControl::convert12To24($js['get_start_time'] ?? '')));
							$end_datetime = date('Y-m-d\TH:i:s', strtotime($js['get_full_date'] . ' ' . HelperControl::convert12To24($js['get_end_time'] ?? '')));
							$wp_timezone = get_option('timezone_string') ?: 'UTC';
							$timezone = !empty($staff_data['google_time_zone']) ? $staff_data['google_time_zone'] : $wp_timezone;

							// Create the event
							$event_id = $googleCalendar->createEvent(
								$service_name,
								$location_name,
								$description,
								$start_datetime,
								$timezone,
								$end_datetime
							);

							if ($event_id) {
								error_log('Google Calendar event created successfully: ' . $event_id);
							}
						} catch (\Exception $e) {
							error_log('Google Calendar event creation failed: ' . $e->getMessage());
						}
					}
				}


				if (class_exists('BK_NGOR_Zoom_Controller')) {
					$zoom_title_text = get_option("bookingor_settings_zoom_meeting_title");
					$zoom_agenda_text = get_option("bookingor_settings_zoom_meeting_description");
					$body_meeting_title = BK_NGOR_Zoom_Controller::string_Placeholder_variable(
						$categoryString,
						$serviceString,
						$staffString,
						$customerString,
						$bookedString,
						$locationString,
						$businessString,
						$zoom_title_text
					);

					$zoom_agenda = BK_NGOR_Zoom_Controller::string_Placeholder_variable(
						$categoryString,
						$serviceString,
						$staffString,
						$customerString,
						$bookedString,
						$locationString,
						$businessString,
						$zoom_agenda_text
					);

					$meetingData = [
						'topic' => $body_meeting_title,
						'start_time' => '2023-03-01T14:00:00Z',
						'duration' => $js['service_duration'],
						'timezone' => 'America/New_York',
						'password' => '123456',
						'agenda' => $zoom_agenda,
						// Add other meeting settings as needed
					];


					$response = BK_NGOR_Zoom_Controller::createMeeting($js['zoom_user_id'], $meetingData);


					$zoom_data = array(
						'start_url' => $response['start_url'],
						'join_url' => $response['join_url'],
						'id' => $response['id'],
						'password' => $response['password']
					);
					$json_zoom_data = wp_json_encode($zoom_data);

					self::$bookingorDb->update(
						$booked_customer,
						array(
							'zoom_meeting_id' => $json_zoom_data,
						),
						array('book_id' => $booked_id),
					);
				}



				$bookingData = HelperControl::get_last_booking_data($get_book_id);
			} else {
				self::$bookingorDb->insert(
					$booked_customer,
					array(
						'service_get_id' => $js['get_service_id'],
						'staff_get_id' => isset($js['get_staff_id']) ? $js['get_staff_id'] : null,
						'category_get_id' => isset($js['category_id']) ? $js['category_id'] : null,
						'location_get_id' => isset($js['location_get_id']) ? $js['location_get_id'] : null,
						'people_count' => $js['selected_max_capacity'] ?? "",
						'start_time' => HelperControl::convert12To24($js['get_start_time'] ?? ""),
						'end_time' => HelperControl::convert12To24($js['get_end_time'] ?? ""),
						'duration_service' => $js['service_duration'] ?? "",
						'picked_date' => $js['get_full_date'] ?? "",
						'picked_date_end' => date('Y-m-d', strtotime(($value['date'] ?? '') . ' ' . HelperControl::convert12To24($js['get_start_time'] ?? '') . ' + ' . ($js['service_duration'] ?? '') . ' minutes')),
						'extra_get_price' => isset($js['extra_total_price']) ? $js['extra_total_price'] : 0,
						'service_get_price' => $js['service_price'] ?? "",
						'tax_get_price' => $js['service_tax'] ?? "",
						'token_code' => sanitize_text_field(wp_unslash($_POST['nonce'])),
						'payment_method' => $customer_payment_design,
						'appoint_status' => $default_booking_status
					),
				);
				$booked_id = $wpdb->insert_id;
				self::$bookingorDb->insert(
					$customer_details,
					array(
						'book_get_id' => $booked_id,
						'customer_first_name' => $customer_first_name,
						'customer_last_name' => $customer_last_name,
						'customer_email' => $customer_email_address,
						'customer_phone' => $customer_phone,
					),
				);
				$customer_id = $wpdb->insert_id;
				self::$bookingorDb->update(
					$booked_customer,
					array(
						'customer_get_id' => $customer_id,
					),
					array('book_id' => $booked_id),
				);
				if (get_option('bookingor_settings_customer_create_account') === 'on') {
					$user_id = wp_insert_user(
						array(
							'user_login' => $customer_first_name . '_' . $customer_id,
							'user_pass' => $customer_password,
							'first_name' => $customer_first_name,
							'last_name' => $customer_last_name,
							'user_email' => $customer_email_address,
							'role' => 'bookingor_customer',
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
						if (!empty(get_option("bookingor_settings_email_type"))) {
							EmailNotification::sendEmail($customer_email_address, $subject_customer, $message);
						}
					} else {
					}
				}
				if (!empty($js['repeat_details'])) {
					foreach ($js['repeat_details'] as $key => $value) {
						self::$bookingorDb->insert(
							$booked_customer,
							array(
								'customer_get_id' => $customer_id,
								'service_get_id' => $js['get_service_id'],
								'staff_get_id' => isset($js['get_staff_id']) ? $js['get_staff_id'] : null,
								'category_get_id' => isset($js['category_id']) ? $js['category_id'] : null,
								'location_get_id' => isset($js['location_get_id']) ? $js['location_get_id'] : null,
								'people_count' => $js['selected_max_capacity'],
								'start_time' => HelperControl::convert12To24($js['get_start_time'] ?? ""),
								'end_time' => HelperControl::convert12To24($js['get_end_time'] ?? ""),
								'duration_service' => $js['service_duration'],
								'picked_date' => $value['date'],
								'picked_date_end' => date('Y-m-d', strtotime($value['date'] . ' ' . HelperControl::convert12To24($js['get_start_time']) . ' + ' . $js['service_duration'] . ' minutes')),
								'discount_get_price' => '',
								'extra_get_price' => isset($js['extra_total_price']) ? $js['extra_total_price'] : 0,
								'service_get_price' => $value['repeatPrice'] ?? "",
								'tax_get_price' => $js['service_tax'] ?? "",
								'token_code' => sanitize_text_field(wp_unslash($_POST['nonce'])),
								'payment_method' => $customer_payment_design,
								'appoint_status' => $default_booking_status
							),
						);
					}
				}
				if (!empty($extra_customer) && isset($extra_customer)) {
					foreach ($extra_customer as $extra_details) {
						$extra_id = $extra_details['extra_id'];
						$extra_name = $extra_details['extra_name'];
						$extra_duration = $extra_details['extra_duration'];
						$extra_price = $extra_details['extra_price'];
						$extra_qty = $extra_details['extra_qty'];
						self::$bookingorDb->insert(
							$extra_booked,
							array(
								'get_book_id' => $booked_id,
								'extra_get_id' => $extra_id,
								'extra_get_price' => $extra_duration,
								'extra_get_price' => $extra_price,
								'extra_get_max_qty' => $extra_qty
							)
						);
					}
				}
				if ($customer_payment_design === 'on-visit') {
					self::$bookingorDb->insert(
						$customer_payment_data,
						array(
							'customer_get_id' => $customer_id,
							'book_get_id' => $booked_id,
							'payment_method' => $customer_payment_design,
							'payment_status' => 'pending',
							'paid_amount' => '',
						),
					);
				}

				$customer_full_name = $customer_first_name . ' ' . $customer_last_name;

				$id = $wpdb->insert_id;
				$email_content_customer = self::$bookingorDb->get_row(
					self::$bookingorDb->prepare("SELECT 
						id, name_action, name, subject, text, send_to, 	type, paid_amount, tax_charges, coupon_id, book_date, 
						book_time, status FROM 
						%1\$s WHERE 
						name_action = '%2\$s' and type = 'email'", $notifications, $email_check)
				);

				$email_content_staff = self::$bookingorDb->get_row(
					self::$bookingorDb->prepare("SELECT 
					id, name_action, name, subject, text, send_to, 	type, paid_amount, tax_charges, coupon_id, book_date, 
					book_time, status FROM 
					%1\$s WHERE 
					name_action = '%2\$s' and type = 'email'", $notifications, $staff_email_check)
				);


				// sms content cutomer
				$sms_content_customer = self::$bookingorDb->get_row(
					self::$bookingorDb->prepare("SELECT 
						id, name_action, name, subject, text, send_to, 	type, paid_amount, tax_charges, coupon_id, book_date, 
						book_time, status FROM 
						%1\$s WHERE 
						name_action = '%2\$s' and type = 'sms'", $notifications, $sms_check_customer)
				);

				$sms_content_staff = self::$bookingorDb->get_row(
					self::$bookingorDb->prepare("SELECT 
						id, name_action, name, subject, text, send_to, 	type, paid_amount, tax_charges, coupon_id, book_date, 
						book_time, status FROM 
						%1\$s WHERE 
						name_action = '%2\$s' and type = 'sms'", $notifications, $sms_check_staff)
				);

				$whatsapp_content_customer = self::$bookingorDb->get_row(
					self::$bookingorDb->prepare("SELECT 
						id, name_action, name, subject, text, send_to, 	type, paid_amount, tax_charges, coupon_id, book_date, 
						book_time, status FROM 
						%1\$s WHERE 
						name_action = '%2\$s' and type = 'whatsapp'", $notifications, $get_whatsapp_action_customer)
				);

				$whatsapp_content_staff = self::$bookingorDb->get_row(
					self::$bookingorDb->prepare("SELECT 
						id, name_action, name, subject, text, send_to, 	type, paid_amount, tax_charges, coupon_id, book_date, 
						book_time, status FROM 
						%1\$s WHERE 
						name_action = '%2\$s' and type = 'whatsapp'", $notifications, $get_whatsapp_action_staff)
				);

				$categoryString = [];
				$serviceString = [];
				$staffString = [];
				$locationString = [];
				$customerString = [];
				$businessString = [];
				$bookingString = [];
				$bookingData = HelperControl::get_last_booking_data($booked_id);
				$categoryString = $bookingData['categoryString'];
				$serviceString = $bookingData['serviceString'];
				$staffString = $bookingData['staffString'];
				$customerString = $bookingData['customerString'];
				$bookedString = $bookingData['bookedString'];
				$locationString = $bookingData['locationString'];
				$businessString = $bookingData['businessString'];
				if (!empty(get_option("bookingor_settings_email_type"))) {
					$subject_customer = EmailNotification::string_Placeholder_variable($categoryString, $serviceString, $staffString, $customerString, $bookedString, $locationString, $businessString, $email_content_customer->subject);
					$body_customer = EmailNotification::string_Placeholder_variable($categoryString, $serviceString, $staffString, $customerString, $bookedString, $locationString, $businessString, $email_content_customer->text);
					$subject_staff = EmailNotification::string_Placeholder_variable($categoryString, $serviceString, $staffString, $customerString, $bookedString, $locationString, $businessString, $email_content_staff->subject);
					$body_staff = EmailNotification::string_Placeholder_variable($categoryString, $serviceString, $staffString, $customerString, $bookedString, $locationString, $businessString, $email_content_staff->text);
					EmailNotification::sendEmail($customer_email_address, $subject_customer, $body_customer);
					EmailNotification::sendEmail($js['get_staff_email'] ?? "", $subject_staff, $body_staff);
				}

				if (class_exists('Bookingor\Integrations\Twilio\TwilioIntegration') && get_option('bookingor_settings_twilio_active') === 'on') {
					$body_customer_sms = TwilioIntegration::string_Placeholder_variable(
						$categoryString,
						$serviceString,
						$staffString,
						$customerString,
						$bookedString,
						$locationString,
						$businessString,
						$sms_content_customer->text
					);

					$body_staff_sms = TwilioIntegration::string_Placeholder_variable(
						$categoryString,
						$serviceString,
						$staffString,
						$customerString,
						$bookedString,
						$locationString,
						$businessString,
						$sms_content_staff->text
					);

					TwilioIntegration::sendSMSNotification($customer_phone, $body_customer_sms);
					TwilioIntegration::sendSMSNotification($js['get_staff_phone'], $body_staff_sms);
				}


				if (class_exists('Bookingor\Integrations\Whatsapp\WhatsappIntegration')) {
					$body_customer_whatsapp = WhatsappIntegration::string_Placeholder_variable(
						$categoryString,
						$serviceString,
						$staffString,
						$customerString,
						$bookedString,
						$locationString,
						$businessString,
						$whatsapp_content_customer->text
					);
					$subject_customer_whatsapp = WhatsappIntegration::string_Placeholder_variable(
						$categoryString,
						$serviceString,
						$staffString,
						$customerString,
						$bookedString,
						$locationString,
						$businessString,
						$whatsapp_content_customer->subject
					);

					$body_staff_whatsapp = WhatsappIntegration::string_Placeholder_variable(
						$categoryString,
						$serviceString,
						$staffString,
						$customerString,
						$bookedString,
						$locationString,
						$businessString,
						$whatsapp_content_staff->text
					);

					$subject_staff_whatsapp = WhatsappIntegration::string_Placeholder_variable(
						$categoryString,
						$serviceString,
						$staffString,
						$customerString,
						$bookedString,
						$locationString,
						$businessString,
						$whatsapp_content_staff->subject
					);

					WhatsappIntegration::sendTemplateMessage($customer_phone, $get_whatsapp_action_customer, $subject_customer_whatsapp, $body_customer_whatsapp);
					WhatsappIntegration::sendTemplateMessage($js['get_staff_phone'], $get_whatsapp_action_staff, $subject_staff_whatsapp, $body_staff_whatsapp);
				}


				// Google Calendar Integration without login
				if (class_exists('Bookingor\Integrations\GoogleCalendar\GoogleCalendarIntegration') && isset($js['get_staff_id'])) {
					// Get staff Google Calendar credentials
					$staff_data = self::$bookingorDb->get_row(
						$wpdb->prepare(
							"SELECT google_access_token, google_calendar_id, google_time_zone FROM {$wpdb->prefix}bookingor_staff_add WHERE staff_id = %d",
							$js['get_staff_id']
						),
						ARRAY_A
					);
					$google_calender_title_text = get_option("bookingor_settings_google_calendar_event_title");
					$google_calender_description = get_option("bookingor_settings_google_calendar_event_description");
					$google_calender_event_title = GoogleCalendarIntegration::string_Placeholder_variable(
						$categoryString,
						$serviceString,
						$staffString,
						$customerString,
						$bookedString,
						$locationString,
						$businessString,
						$google_calender_title_text
					);

					$google_calender_event_description = GoogleCalendarIntegration::string_Placeholder_variable(
						$categoryString,
						$serviceString,
						$staffString,
						$customerString,
						$bookedString,
						$locationString,
						$businessString,
						$google_calender_description
					);


					// print_r($google_calender_title_text . $google_calender_event_title);
					// print_r($google_calender_event_description . $google_calender_event_description);
					// exit;

					if (!empty($staff_data['google_access_token']) && !empty($staff_data['google_calendar_id'])) {
						try {

							$googleCalendar = new GoogleCalendarIntegration();
							$googleCalendar->set_Access_Token($staff_data['google_access_token']);



							// Prepare event data
							$service_name = $google_calender_event_title;
							$location_name = $js['get_location_name'] ?? '';
							$description = $google_calender_event_description;

							// Format datetime for Google Calendar (RFC3339)
							$start_datetime = date('Y-m-d\TH:i:s', strtotime($js['get_full_date'] . ' ' . HelperControl::convert12To24($js['get_start_time'] ?? '')));
							$end_datetime = date('Y-m-d\TH:i:s', strtotime($js['get_full_date'] . ' ' . HelperControl::convert12To24($js['get_end_time'] ?? '')));
							$wp_timezone = get_option('timezone_string') ?: 'UTC';
							$timezone = !empty($staff_data['google_time_zone']) ? $staff_data['google_time_zone'] : $wp_timezone;

							// Create the event
							$event_id = $googleCalendar->createEvent(
								$service_name,
								$location_name,
								$description,
								$start_datetime,
								$timezone,
								$end_datetime
							);

							if ($event_id) {
								error_log('Google Calendar event created successfully: ' . $event_id);
							}
						} catch (\Exception $e) {
							error_log('Google Calendar event creation failed: ' . $e->getMessage());
						}
					}
				}


				if (class_exists('BK_NGOR_Zoom_Controller')) {
					$zoom_title_text = get_option("bookingor_settings_zoom_meeting_title");
					$zoom_agenda_text = get_option("bookingor_settings_zoom_meeting_description");
					$body_meeting_title = BK_NGOR_Zoom_Controller::string_Placeholder_variable(
						$categoryString,
						$serviceString,
						$staffString,
						$customerString,
						$bookedString,
						$locationString,
						$businessString,
						$zoom_title_text
					);

					$zoom_agenda = BK_NGOR_Zoom_Controller::string_Placeholder_variable(
						$categoryString,
						$serviceString,
						$staffString,
						$customerString,
						$bookedString,
						$locationString,
						$businessString,
						$zoom_agenda_text
					);

					$meetingData = [
						'topic' => $body_meeting_title,
						'start_time' => '2023-03-01T14:00:00Z',
						'duration' => $js['service_duration'],
						'timezone' => 'America/New_York',
						'password' => '123456',
						'agenda' => $zoom_agenda,
						// Add other meeting settings as needed
					];


					$response = BK_NGOR_Zoom_Controller::createMeeting($js['zoom_user_id'], $meetingData);


					$zoom_data = array(
						'start_url' => $response['start_url'],
						'join_url' => $response['join_url'],
						'id' => $response['id'],
						'password' => $response['password']
					);
					$json_zoom_data = wp_json_encode($zoom_data);

					self::$bookingorDb->update(
						$booked_customer,
						array(
							'zoom_meeting_id' => $json_zoom_data,
						),
						array('book_id' => $booked_id),
					);
				}
			}
		}
	}
}
