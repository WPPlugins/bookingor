<?php

namespace Bookingor\Backend\Controller\Dashboard;

use GuzzleHttp\Client;

/**
 * Class representing a controller for managing Dashboard.
 */
class DashboardControl
{
    private static $bookingorDb;

    public static $name_prefix = 'bookingor';
    /**
     * Database table prefix for booking-related tables.
     *
     * @var string
     */
    public static $dp_prefix = 'bookingor_';

    /**
     * Retrieve the total number of bookings from the booking database.
     *
     * This method returns the total number of bookings from the booking
     * database. The count is based on the number of bookings in the
     * booked_appointment table.
     *
     * @return int The total number of bookings.
     */
    public static function bookingor_total_booking()
    {
        global $wpdb;
        self::$bookingorDb = $wpdb;
        $appoint_view = $wpdb->prefix . self::$dp_prefix . 'booked_appointment';
        $query = self::$bookingorDb->get_var($wpdb->prepare('SELECT COUNT(book_id) FROM %1$s', $appoint_view));

        return $query;
    }

    /**
     * Retrieve the total number of customers from the booking database.
     *
     * This method returns the total number of customers from the booking
     * database. The count is based on the number of distinct customer IDs
     * found in the booked appointments table.
     *
     * @return int The total number of customers.
     */
    public static function bookingor_total_customer()
    {
        global $wpdb;
        self::$bookingorDb = $wpdb;
        $appoint_view = $wpdb->prefix . self::$dp_prefix . 'booked_appointment';
        $query = self::$bookingorDb->get_var($wpdb->prepare('SELECT count(DISTINCT customer_get_id) FROM %1$s', $appoint_view));

        return $query;
    }

    /**
     * Retrieve the total revenue from the booking database.
     *
     * This method returns the total revenue from the booking database. The
     * revenue is based on the sum of the paid amounts in the customers_payment
     * table.
     *
     * @return float|int The total revenue.
     */
    public static function bookingor_total_revenue()
    {
        global $wpdb;
        self::$bookingorDb = $wpdb;
        $customer_paid = $wpdb->prefix . self::$dp_prefix . 'customers_payment';
        $query = self::$bookingorDb->get_var($wpdb->prepare('SELECT sum(paid_amount) FROM %1$s', $customer_paid));

        return $query;
    }

    /**
     * Retrieve the total number of approved appointments from the booking database.
     *
     * This method returns the total number of approved appointments from the booking
     * database. The count is based on the number of appointments with the status
     * "Approved" in the booked appointments table.
     *
     * @return int The total number of approved appointments.
     */
    public static function bookingor_total_approved_appointment()
    {
        global $wpdb;
        self::$bookingorDb = $wpdb;
        $appoint_view = $wpdb->prefix . self::$dp_prefix . 'booked_appointment';
        $query = self::$bookingorDb->get_var($wpdb->prepare('SELECT count(appoint_status) FROM %1$s', $appoint_view));

        return $query;
    }

    /**
     * Retrieve the daily sums of revenue for the last 7 days.
     *
     * This method returns the daily sums of revenue for the last 7 days.
     * The sums are based on the paid amounts in the customers_payment table.
     *
     * @return array The daily sums of revenue in the last 7 days.
     */
    public function bookingor_weekly_chart()
    {
        global $wpdb;
        $dailySums = [];
        self::$bookingorDb = $wpdb;
        $customer_paid = $wpdb->prefix . self::$dp_prefix . 'customers_payment';
        $response = self::$bookingorDb->get_results($wpdb->prepare('SELECT DATE(created_at) AS date, SUM(paid_amount) AS daily_sum FROM  %1$s WHERE created_at >= NOW() - INTERVAL 7 DAY GROUP BY DATE(created_at)', $customer_paid));
        echo wp_json_encode($response);
        die();
    }

    public function aktBookingor()
    {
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

            update_option(self::$name_prefix . '_settings_p_ky_id', sanitize_text_field(wp_unslash($_POST['it_id'] ?? '')));
            update_option(self::$name_prefix . '_settings_p_ky', sanitize_text_field(wp_unslash($_POST['lc_code'] ?? '')));

            $get_p_k = sanitize_text_field(wp_unslash($_POST['lc_code']));
            $get_p_k_id = sanitize_text_field(wp_unslash($_POST['it_id']));

            $client = new Client();
            $endpoint = 'https://bookingor.com/';

            try {
                // Send a GET request
                $response = $client->get($endpoint, [
                    'query' => [
                        'edd_action' => 'check_license',
                        'item_id' => $get_p_k_id,
                        'license' => $get_p_k,
                        'url' => home_url(),
                    ],
                ]);

                // Get the response body
                $body = $response->getBody();
                $data = json_decode($body, true);

                $json_Data = wp_json_encode($data);
                // // Output the response data

                if ($data['success'] === true && $data['license'] === 'valid') {
                    update_option(self::$name_prefix . '_settings_p_data', sanitize_text_field($json_Data ?? ''));
                    $response = [
                        'license_status' => $data['license'],
                        'status' => htmlspecialchars('success'),
                        'message' => htmlspecialchars('License key verified successfully'),
                    ];
                } elseif ($data['success'] == true && $data['license'] === 'site_inactive') {
                    update_option(self::$name_prefix . '_settings_p_data', '');

                    $response = [
                        'license' => $data['license'],
                        'status' => htmlspecialchars('error'),
                        'message' => htmlspecialchars('Site Name not matched'),
                    ];
                } else {
                    update_option(self::$name_prefix . '_settings_p_data', '');

                    $response = [
                        'status' => htmlspecialchars('error'),
                        'message' => htmlspecialchars('License key not verified'),
                    ];
                }

                echo wp_json_encode($response);
                die();
            } catch (\Exception $e) {
                // Handle exceptions
                return ['error' => $e->getMessage()];
            }
        }
    }
}
