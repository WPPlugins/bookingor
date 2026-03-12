<?php

namespace Bookingor\Backend\Controller\Notification;

class NotificationControl
{

	private static $bookingorDb;
	/**
	 * Database table prefix for booking-related tables.
	 *
	 * @var string
	 */
	public static $dp_prefix = "bookingor_";
	/**
	 * Stores a collection of all email addresses retrieved from the database.
	 *
	 * @var array|null
	 */
	public static $get_all_emails;
	/**
	 * Retrieve a list of all email notifications from the database.
	 *
	 * This method returns a list of all email notifications with their details.
	 * The list includes the email's ID, name, name action, subject, text, send to,
	 * type, paid amount, tax charges, coupon ID, book date, book time, and status.
	 *
	 * @return array List of all email notifications with their details.
	 */
	public static function bp_get_emails_all()
	{
		global $wpdb;
		self::$bookingorDb = $wpdb;
		$email_notification = $wpdb->prefix . self::$dp_prefix . 'notifications';
		$query = "SELECT id, name_action, name, subject, text, send_to, type, paid_amount, tax_charges, coupon_id, book_date, book_time, status FROM %1\$s where type = 'email'";
		return self::$get_all_emails = self::$bookingorDb->get_results(self::$bookingorDb->prepare($query, $email_notification));
	}
	/**
	 * Update email notification in the database.
	 *
	 * This method updates an email notification in the database with the
	 * provided subject and text.
	 *
	 * @since 1.0.0
	 */
	public function bp_notification_email_update()
	{
		global $wpdb;
		self::$bookingorDb = $wpdb;
		$email_notification = $wpdb->prefix . self::$dp_prefix . 'notifications';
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
			if (!current_user_can('manage_options')) {
				$response = [
					'status' => htmlspecialchars('error'),
					'message' => htmlspecialchars('You do not have permission.')
				];
				echo wp_json_encode($response);
				die();
			}

			$email_get_id = sanitize_text_field(wp_unslash($_POST['email_id'] ?? ""));
			$email_subject = sanitize_text_field(wp_unslash($_POST['subject'] ?? ""));
			$email_content = wp_kses_post(wp_unslash($_POST['body'] ?? ""));
			// approved
			self::$bookingorDb->update(
				$email_notification,
				array(
					'subject' => $email_subject,
					'text' => $email_content,
				),
				array('id' => $email_get_id)
			);
			$response = [
				'status' => htmlspecialchars('success'),
				'message' => htmlspecialchars('Notification Updated Successfully')
			];
			echo wp_json_encode($response);
			exit;
		}
	}
}
