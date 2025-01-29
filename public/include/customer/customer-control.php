<?php
class BK_NGOR_customerControllerFront
{
    public static $dp_prefix = "bookingor_";


    /**
     * Validate customer email address. If the email address is already
     * registered with the site, return an error message. If the email
     * address is available for registration, return a success message.
     *
     * @return array
     */
    public static function validateCustomerForm()
    {
        $response = array();
        global $wpdb;
        global $user;
        
		// phpcs:disable WordPress.Security.NonceVerification.Recommended -- Verified elsewhere.
        // phpcs:disable WordPress.Security.NonceVerification.Missing -- Verified elsewhere.
        $response['success'] = false;
        $customer_email_address = sanitize_email(wp_unslash($_POST['customer_email_address'] ?? ""));
        $user = get_user_by('user_email', $customer_email_address);
        $user_query = $wpdb->get_row(
            $wpdb->prepare(
                "SELECT ID FROM $wpdb->users WHERE user_email = %s",
                $customer_email_address
            )
        );
        if (isset($_REQUEST['action']) &&  !is_user_logged_in()) {
            if ($user_query) {
                $response = [
                    'status' => htmlspecialchars('error'),
                    'message' => htmlspecialchars('Email already exists')
                ];
            } else {
                $response = [
                    'status' => htmlspecialchars('success'),
                    'message' => htmlspecialchars('Email is available for registration')
                ];
            }
            echo wp_json_encode($response);;
            die();
        }
    }
    /**
     * Retrieve a list of booking orders for the currently logged-in user.
     *
     * This method returns a list of booking orders for the currently
     * logged-in user. The list includes the booking start time, service
     * name, service duration, service capacity, service cost, booking
     * status, picked date, start time, end time, payment method, customer
     * first name, customer last name, customer email, customer phone,
     * staff first name, staff last name, staff email, and staff phone.
     *
     * @return array List of booking orders for the currently logged-in user.
     */
 

    /**
     * Fetch customer profile data from customer_add table.
     *
     * @global wpdb $wpdb WordPress database abstraction object.
     *
     * @return array|object|null Customer profile data if user is a customer, otherwise null.
     */



}
