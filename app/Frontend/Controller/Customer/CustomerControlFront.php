<?php

namespace Bookingor\Frontend\Controller\Customer;

use Bookingor\Integrations\Email\EmailNotification;

class CustomerControlFront
{
    private static $bookingorDb;
    public static $customer_order_booked;
    public static $customer_front_profile;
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
        self::$bookingorDb = $wpdb;
        $response['success'] = false;
        $customer_email_address = sanitize_email(wp_unslash($_POST['customer_email_address'] ?? ""));
        if (isset($_POST['nonce'])) {
            if (!wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nonce'])), 'bookingor_ajax_nonce')) {
                $response = [
                    'status' => htmlspecialchars('error'),
                    'message' => htmlspecialchars('Nonce verification failed.')
                ];
            }
        }
        $user = get_user_by('user_email', $customer_email_address);
        $user_query = self::$bookingorDb->get_row(
            $wpdb->prepare(
                "SELECT ID FROM $wpdb->users WHERE user_email = %s",
                $customer_email_address
            )
        );
        if (isset($_REQUEST['action']) && !is_user_logged_in()) {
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
            echo wp_json_encode($response);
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
    public static function bp_booking_customer_order()
    {
        $current_user = wp_get_current_user();
        $user_email = $current_user->user_email;
        global $wpdb;
        self::$bookingorDb = $wpdb;
        $customer_booked = $wpdb->prefix . self::$dp_prefix . 'booked_appointment';
        $customer_detail = $wpdb->prefix . self::$dp_prefix . 'customer_add';
        $escaped_user_email = $wpdb->prepare('%s', $user_email);
        // print_r($escaped_user_email);
        $staff_detail = $wpdb->prefix . self::$dp_prefix . 'staff_add';
        $service_detail = $wpdb->prefix . self::$dp_prefix . 'services';
        $customer_payment = $wpdb->prefix . self::$dp_prefix . 'customers_payment';
        if (!empty($customer_booked) && !empty($customer_detail) && !empty($staff_detail) && !empty($service_detail) && !empty($customer_payment)) {
            self::$customer_order_booked = self::$bookingorDb->get_results(
                $wpdb->prepare(
                    "SELECT 
                    COUNT(cb.start_time) AS start_time_count, 
                    cb.book_id, 
                    cb.service_get_id, 
                    cb.customer_get_id, 
                    cb.staff_get_id,
                    cb.zoom_meeting_id,
                    cp.book_get_id,
                    cp.payment_status,
                    cp.paid_amount, 
                    sd.service_name, 
                    sd.service_duration,
                    sd.service_duration_type, 
                    sd.service_capacity_min, 
                    sd.service_capacity_max, 
                    sd.service_cost, 
                    cb.appoint_status, 
                    cb.picked_date, 
                    cb.picked_date_end, 
                    cb.start_time, 
                    cb.end_time, 
                    cb.payment_method, 
                    cd.customer_id, 
                    cd.customer_first_name, 
                    cd.customer_last_name, 
                    cd.customer_email, 
                    cd.customer_phone, 
                    st.staff_first_name, 
                    st.staff_last_name, 
                    st.staff_email, 
                    st.staff_phone 
                FROM 
                    %1\$s cb 
                LEFT JOIN 
                    %2\$s cd ON cb.customer_get_id = cd.customer_id 
                LEFT JOIN 
                    %3\$s sd ON cb.service_get_id = sd.service_id 
                LEFT JOIN 
                    %4\$s st ON cb.staff_get_id = st.staff_id 
                LEFT JOIN
                    %5\$s cp ON cb.book_id = cp.book_get_id
                WHERE 
                    cd.customer_email = '$user_email'
                GROUP BY 
                    cb.start_time",
                    $customer_booked,
                    $customer_detail,
                    $service_detail,
                    $staff_detail,
                    $customer_payment,
                )
            );
            return self::$customer_order_booked;
        } else {
        }
    }

    /**
     * Fetch customer profile data from customer_add table.
     *
     * @global wpdb $wpdb WordPress database abstraction object.
     *
     * @return array|object|null Customer profile data if user is a customer, otherwise null.
     */
    public static function bp_front_customer_profile_view()
    {
        $current_user = wp_get_current_user();
        $user_email = $current_user->user_email;
        global $wpdb;
        self::$bookingorDb = $wpdb;
        $escaped_user_email = $wpdb->prepare('%s', $user_email);
        $customer_detail = $wpdb->prefix . self::$dp_prefix . 'customer_add';

        $current_user = wp_get_current_user();
        $user_roles = $current_user->roles;
        if (in_array('bookingor_customer', $user_roles)) {

            return self::$customer_front_profile = self::$bookingorDb->get_results(self::$bookingorDb->prepare("SELECT customer_id, customer_first_name, customer_last_name, customer_email, customer_phone FROM %1\$s WHERE customer_email =" . $escaped_user_email, $customer_detail));
        }
    }

    /**
     * Log out the user and return a success response if the user is logged in.
     *
     * @return void
     */
    public static function bp_front_bookingor_profile_logout()
    {
        if (is_user_logged_in()) {
            wp_logout();

            $redirect_url = home_url();
            $response = [
                'status' => htmlspecialchars('success'),
                'message' => htmlspecialchars('Logged out successfully'),
                'redirect_url' => $redirect_url
            ];
            echo wp_json_encode($response);
            exit;
        }
    }

    /**
     * Log in the user and return a json response with a status of "success" and a message of "Logged in successfully" if the user is a customer, otherwise return a json response with a status of "failed" and a message of "Invalid email or password".
     *
     * @return void
     */
    public static function bp_front_bookingor_profile_login()
    {
        // Get the username and password from the request
        $email = sanitize_text_field(wp_unslash($_POST['username'] ?? ""));
        $password = sanitize_text_field(wp_unslash($_POST['password'] ?? ""));
        if (isset($_POST['nonce'])) {
            if (!wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nonce'])), 'bookingor_ajax_nonce')) {
                $response = [
                    'status' => htmlspecialchars('error'),
                    'message' => htmlspecialchars('Nonce verification failed.')
                ];
            }
        }
        // Check if the username and password are correct
        $user = get_user_by('email', $email);
        if ($user && wp_check_password($password, $user->data->user_pass)) {
            // Login the user
            wp_set_auth_cookie($user->ID);
            // Get the current user's role
            $current_user = get_user_by('id', $user->ID);
            $user_roles = $current_user->roles;

            // Redirect to the corresponding dashboard page
            if (in_array('bookingor_customer', $user_roles)) {
                $customer_path = get_option('bookingor_customer_dashboard_page');
                $redirect_url = home_url($customer_path);
            } elseif (in_array('bookingor_staff', $user_roles)) {
                $staff_path = get_option('bookingor_staff_dashboard_page');
                $redirect_url = home_url($staff_path);
            } else {
                // Handle other roles or no role
                $response = [
                    'status' => htmlspecialchars('failed'),
                    'message' => htmlspecialchars('Invalid email or password')
                ];
                echo wp_json_encode($response);
                die();
            }

            // Send a JSON response with the redirect URL
            $response = [
                'status' => htmlspecialchars('success'),
                'redirect_url' => esc_url($redirect_url)
            ];
            echo wp_json_encode($response);
            die();
        } else {
            // Return an error message if the username or password is incorrect
            $response = [
                'status' => htmlspecialchars('failed'),
                'message' => htmlspecialchars('Invalid email or password')
            ];
            echo wp_json_encode($response);
            die();
        }
    }

    /**
     * Resets the user's password and returns a json response with a status of "success" and a message of "Password reset successfully" if the user exists, otherwise returns a json response with a status of "failed" and a message of "Invalid email address"
     *
     * @return void
     */
    function bp_front_bookingor_password_reset()
    {
        // Get the email from the request
        $email = sanitize_text_field(wp_unslash($_POST['email'] ?? ""));
        // Check if the email is valid
        $user = get_user_by('email', $email);
        if (isset($_POST['nonce'])) {
            if (!wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nonce'])), 'bookingor_ajax_nonce')) {
                $response = [
                    'status' => htmlspecialchars('error'),
                    'message' => htmlspecialchars('Nonce verification failed.')
                ];
            }
        }
        if ($user) {
            // Generate a new password
            $new_password = wp_generate_password(12, false);
            // Update the user's password
            wp_set_password($new_password, $user->ID);
            // Send a password reset email to the user
            wp_password_change_notification($user, $new_password);
            EmailNotification::sendEmail(
                $user->user_email,
                'Your password has been reset',
                'Your new password is: ' . $new_password
            );
            // Return a success message
            $response = [
                'status' => htmlspecialchars('success'),
                'message' => htmlspecialchars('Password reset Email Sent Successfully')
            ];
            echo wp_json_encode($response);
            die();
        } else {
            // Return an error message if the email is invalid
            $response = [
                'status' => htmlspecialchars('failed'),
                'message' => htmlspecialchars('Invalid email address')
            ];
            echo wp_json_encode($response);
            die();
        }
    }
}
