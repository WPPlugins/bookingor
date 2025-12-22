<?php
if (! defined('ABSPATH')) exit;
include plugin_dir_path(__FILE__) . '../../../includes/integrations/email/email-notification.php';
/**
 * Class representing a booking controller for managing booking-related operations.
 *
 * @var string $dp_prefix Database table prefix for booking-related tables.
 * @var array|null $staff_order_booked Stores the booked orders for staff members.
 * @var array|null $customer_order_booked Stores the booked orders for customers.
 */
class BK_NGOR_bookingController
{
    /**
     * Database table prefix for booking-related tables.
     *
     * @var string
     */
    public static $dp_prefix = "bookingor_";
    /**
     * Stores the booked orders for staff members.
     *
     * @var array|null
     */
    public static $staff_order_booked;
    /**
     * Stores the booked orders for customers.
     *
     * @var array|null
     */
    public static $customer_order_booked;
    /**
     * This function fetches all booking orders from the database and returns them
     *
     * @return array|null
     */
    public static function bp_booking_order()
    {
        global $wpdb;
        $customer_booked = $wpdb->prefix . self::$dp_prefix . 'booked_appointment';
        $customer_detail = $wpdb->prefix . self::$dp_prefix . 'customer_add';
        $staff_detail = $wpdb->prefix . self::$dp_prefix . 'staff_add';
        $service_detail = $wpdb->prefix . self::$dp_prefix . 'services';
        if (!empty($customer_booked) && !empty($customer_detail) && !empty($staff_detail) && !empty($service_detail)) {
            self::$staff_order_booked = $wpdb->get_results($wpdb->prepare(
                "SELECT 
                    c.book_id, 
                    COUNT(c.start_time) AS start_time_count,
                    c.service_get_id, 
                    c.customer_get_id, 
                    c.staff_get_id, 
                    c.appoint_status, 
                    c.service_get_price, 
                    c.picked_date, 
                    c.picked_date_end, 
                    c.start_time, 
                    c.end_time, 
                    c.payment_method, 
                    srv.service_name, 
                    srv.service_duration, 
                    srv.service_icon, 
                    srv.service_cost, 
                    cd.customer_id, 
                    cd.customer_first_name, 
                    cd.customer_last_name, 
                    cd.customer_email, 
                    cd.customer_phone, 
                    st.staff_first_name, 
                    st.staff_last_name, 
                    st.staff_icon, 
                    st.staff_email, 
                    st.staff_phone
                        FROM 
                            %1\$s AS c
                        LEFT JOIN 
                            %2\$s AS srv ON c.service_get_id = srv.service_id
                        LEFT JOIN 
                            %3\$s AS cd ON c.customer_get_id = cd.customer_id
                        LEFT JOIN 
                            %4\$s AS st ON c.staff_get_id = st.staff_id
                        GROUP BY 
                            c.book_id",
                $customer_booked,
                $service_detail,
                $customer_detail,
                $staff_detail
            ));
            return self::$staff_order_booked;
        }
    }
    /**
     * Updates the status of a booking based on the provided booking ID and status.
     *
     * This function retrieves the booking details from the database, updates the status,
     * and sends a notification email to the customer if the update is successful.
     *
     * @param none
     * @throws none
     * @return JSON response with success status and message
     */
    public function change_booking_status()
    {
        $response  = new \stdclass();
        $response->success = false;
        global $wpdb;
        $payment = $wpdb->prefix . self::$dp_prefix . 'booked_appointment';
        $services = $wpdb->prefix . self::$dp_prefix . 'services';
        $customer = $wpdb->prefix . self::$dp_prefix . 'customer_add';
        $notifications = $wpdb->prefix . self::$dp_prefix . 'notifications';

        // phpcs:disable WordPress.Security.NonceVerification.Recommended -- Verified elsewhere.
        // phpcs:disable WordPress.Security.NonceVerification.Missing -- Verified elsewhere.
        if (isset($_REQUEST['action'])) {
                        if (isset($_POST['nonce'])) {
                if (!wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nonce'])), 'bookingor_ajax_nonce')) {
                    $response = [
                        'status' => htmlspecialchars('error'),
                        'message' => htmlspecialchars('Nonce verification failed.')
                    ];
                }
            }
            $get_book_id = sanitize_text_field(wp_unslash($_REQUEST['booking_stats_id'] ?? ""));
            $get_book_status = sanitize_text_field(wp_unslash($_POST['book_status'] ?? ""));
            $bookings = $wpdb->get_row(
                $wpdb->prepare(
                    "SELECT book_id, customer_get_id, duration_service, start_time, end_time, picked_date_end, picked_date, people_count, service_get_price, paid_amount, payment_method, customer_time_zone, token_code, appoint_status, category_get_id, service_get_id, staff_get_id, location_get_id FROM {$wpdb->prefix}bookingor_booked_appointment WHERE book_id = %d",
                    $get_book_id
                )
            );
            $customer_details = $wpdb->get_row(
                $wpdb->prepare(
                    "SELECT customer_id, book_get_id, customer_first_name, customer_last_name, customer_email, customer_phone, customer_gender, customer_location, customer_description, customer_image, status FROM {$wpdb->prefix}bookingor_customer_add WHERE customer_id = %d",
                    $bookings->customer_get_id
                )
            );
            if ($response) {
                $response->success = true;
                $wpdb->update(
                    $payment,
                    array(
                        'appoint_status' => $get_book_status
                    ),
                    array('book_id' => $get_book_id)
                );
                $response->message = __("Booking Status", "bookingor") . $get_book_status . __(" Updated", "bookingor");
                $where = strtolower("customer_email_{$get_book_status}");
                $email_content = $wpdb->get_row($wpdb->prepare(
                    "SELECT 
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
                       {$wpdb->prefix}bookingor_notifications
                    WHERE
                        name_action = %s",
                    $where
                ));
                $categoryString = [];
                $serviceString = [];
                $staffString = [];
                $locationString = [];
                $customerString = [];
                $businessString = [];
                $bookingString = [];
                $bookingData = Bookingor_Admin::get_last_booking_data($get_book_id);
                $categoryString = $bookingData['categoryString'];
                $serviceString = $bookingData['serviceString'];
                $staffString = $bookingData['staffString'];
                $customerString = $bookingData['customerString'];
                $bookedString = $bookingData['bookedString'];
                $locationString = $bookingData['locationString'];
                $businessString = $bookingData['businessString'];
                if (!empty(get_option("bookingor_settings_email_type"))) {
                    $subject = BK_NGOR_emailNotification::string_Placeholder_variable($categoryString, $serviceString, $staffString, $customerString, $bookedString, $locationString, $businessString, $email_content->subject);
                    $body = BK_NGOR_emailNotification::string_Placeholder_variable($categoryString, $serviceString, $staffString, $customerString, $bookedString, $locationString, $businessString, $email_content->text);
                    BK_NGOR_emailNotification::sendEmail($customer_details->customer_email, $subject, $body);
                }
            } else {
                $response->message = __('Error occurred while saving record', 'bookingor');
            }
        }
        echo wp_json_encode($response);;
        die;
    }
}
