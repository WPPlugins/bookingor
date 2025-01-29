<?php

class BK_NGOR_bookingControllerFront
{
    public static $dp_prefix = "bookingor_";
    /**
     * Update booking status of a booking
     * 
     * @since 1.0.0
     * 
     * @return void
     */
    public function change_booking_status()
    {
        $response  = new \stdclass();
        $response->success = false;
        global $wpdb;
        $booked = $wpdb->prefix . self::$dp_prefix . 'booked_appointment';
        $notification = $wpdb->prefix . self::$dp_prefix . 'notifications';
        // phpcs:disable WordPress.Security.NonceVerification.Recommended -- Verified elsewhere.
        // phpcs:disable WordPress.Security.NonceVerification.Missing -- Verified elsewhere.
        if (isset($_REQUEST['action'])) {
            $get_book_id = stripslashes(filter_var($_REQUEST["booking_stats_id"] ?? "", FILTER_SANITIZE_NUMBER_INT)); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.MissingUnslash
            $get_book_status = stripslashes(filter_var($_POST["book_status"] ?? "", FILTER_SANITIZE_NUMBER_INT)); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.MissingUnslash
            $booking = $booking = $wpdb->get_row($wpdb->prepare("SELECT book_id, customer_get_id, duration_service, start_time, end_time, picked_date_end, picked_date, people_count, service_get_price,  paid_amount, payment_method, customer_time_zone, token_code, appoint_status, category_get_id, service_get_id, staff_get_id, location_get_id FROM {$wpdb->prefix}bookingor_booked_appointment WHERE book_id = %d", $get_book_id));
            $customer_details = $wpdb->get_row($wpdb->prepare("SELECT customer_id, book_get_id, customer_first_name, customer_last_name, customer_email, customer_phone, customer_gender, customer_location, customer_description, customer_image, status FROM {$wpdb->prefix}bookingor_customer WHERE customer_id = %d", $booking->customer_get_id));
            $service = $wpdb->get_row($wpdb->prepare("SELECT * status FROM {$wpdb->prefix}bookingor_services WHERE service_id = %d", $booking->service_get_id));
            if ($response) {
                $response->success = true;
                $wpdb->update(
                    $booked,
                    array(
                        'appoint_status' => $get_book_status
                    ),
                    array('book_id' => $get_book_id)
                );
                $response->message = "Booking Status " . $get_book_status . " Updated";
                $status = strtolower("customer_email_{$get_book_status}");
                $email_content = $wpdb->get_row(
                    $wpdb->prepare("SELECT 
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
                        name_action = %s", strtolower("customer_email_{$get_book_status}"))
                );
                $categoryString = [];
                $serviceString = [];
                $staffString = [];
                $customerString = [];
                $bookedString = [];
                $locationString = [];
                $businessString = [];
                $bookingData = Bookingor_Admin::get_last_booking_data($get_book_id);
                $categoryString = $bookingData['categoryString'];
                $serviceString = $bookingData['serviceString'];
                $staffString = $bookingData['staffString'];
                $customerString = $bookingData['customerString'];
                $bookedString = $bookingData['bookedString'];
                $locationString = $bookingData['locationString'];
                $businessString = $bookingData['businessString'];

                $subject = BK_NGOR_emailNotification::string_Placeholder_variable($categoryString, $serviceString, $staffString, $customerString, $bookedString, $locationString, $businessString, $email_content->subject);
                $body = BK_NGOR_emailNotification::string_Placeholder_variable($categoryString, $serviceString, $staffString, $customerString, $bookedString, $locationString, $businessString, $email_content->text);
                BK_NGOR_emailNotification::sendEmail($customer_details->customer_email, $subject, $body);
            } else {
                $response->message = 'Error occurred while saving record';
            }
        }
        echo wp_json_encode($response);;
        die;
    }
}
