<?php

namespace Bookingor\Integrations\WooCommerce;

use Bookingor\Helper\HelperControl;
use Bookingor\Integrations\Email\EmailNotification;

class WooCommercePaymentService
{
    private static $bookingorDb;
    public static $dp_prefix = "bookingor_";
    public static $data;
    public static  $bookedingorDb;


    public static function init()
    {

        add_filter('woocommerce_get_item_data', [__CLASS__,  'display_hello_world'], 10, 2);
    }

    public static function display_hello_world($item_data, $bookingData)
    {
              $design_final_booking = null;

        if (function_exists('WC') && WC()->session) {
            $design_final_booking = WC()->session->get('design_final_booking');
        } else {
            if (session_status() !== PHP_SESSION_ACTIVE) {
                @session_start();
            }
            if (isset($_SESSION['design_final_booking'])) {
                $design_final_booking = $_SESSION['design_final_booking'];
            }
        }

         $design_final_booking_data = [];
        if (!empty($design_final_booking)) {
            if (is_array($design_final_booking)) {
                $design_final_booking_data = $design_final_booking;
            } else {
                $decoded = json_decode($design_final_booking, true);
                if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                    $design_final_booking_data = $decoded;
                }
            }
        }

        if (!empty($design_final_booking)) {
            // Decode the JSON string into an associative array
            $service_id = $design_final_booking_data['get_service_id'] ?? null;
            $staff_id = $design_final_booking_data['get_staff_id'] ?? null;
            $category_id = $design_final_booking_data['category_id'] ?? null;
            $location_id = $design_final_booking_data['get_location_id'] ?? null;
            $appointment_data = ['get_start_time', 'get_end_time', 'get_full_date'];

            $selected_values = [];

            // Iterate over the array using foreach
            foreach ($appointment_data as $key) {
                // Check if the current key is one of the keys of interest
                if (isset($design_final_booking_data[$key])) {
                    $selected_values[] = $design_final_booking_data[$key];
                }
            }

            $booked_data = $selected_values;
        

        $woo_text_content = get_option('bookingor_settings_woocommerce_text_description');
        $categoryString = [];
        $serviceString = [];
        $staffString = [];
        $customerString = [];
        $bookedString = [];
        $locationString = [];
        $businessString = [];
        $bookingData = self::get_booking_data($category_id, $service_id, $staff_id, $location_id, $location_id);
        $categoryString = $bookingData['categoryString'];
        $serviceString = $bookingData['serviceString'];
        $staffString = $bookingData['staffString'];
        $bookedString = $booked_data;
        $locationString = $bookingData['locationString'];
        $businessString = $bookingData['businessString'];
        $body = self::string_Placeholder_variable($categoryString, $serviceString, $staffString,  $bookedString, $locationString, $businessString, $woo_text_content);

        $body_lines = explode("\n", $body);

        foreach ($body_lines as $line) {
            list($key, $value) = explode(':', $line, 2);

            $item_data[] = [
                'key'   => esc_html(trim($key)),
                'value' => '<div>' . esc_html(trim($value)) . '</div>',
            ];
        }
        return $item_data;
        }
    }




    public static function get_wooCommerce_pages()
    {
        if (get_option("bookingor_settings_woocommcerce_payment_page") === "woocommerce-checkout") {
            return wc_get_checkout_url();
        } else {
            return wc_get_cart_url();
        }
    }
    /**
     * Retrieves all WooCommerce products.
     *
     * @return array An array of associative arrays. Each associative array contains the following keys:
     *               id, name, slug, short_description, image, price, currency_symbol
     */
    public static function get_all_wooCommerce_products()
    {
        if (!function_exists('is_plugin_active')) {
            include_once(ABSPATH . 'wp-admin/includes/plugin.php');
        }
        if (is_plugin_active('woocommerce/woocommerce.php')) {
            $args = array(
                'post_type'      => 'product',
                'posts_per_page' => -1,
                'fields'         => 'ids',
            );
            $products = get_posts($args);
            $data = array_map(function ($product_id) {
                $product = wc_get_product($product_id);
                return (object) array(
                    'id'                => $product->get_id(),
                    'name'              => $product->get_name(),
                    'slug'              => $product->get_slug(),
                    'short_description' => $product->get_short_description(),
                    'image'             => $product->get_image_id(),
                    'price'             => $product->get_price(),
                    'currency_symbol'   => get_woocommerce_currency_symbol()
                );
            }, $products);
            return $data;
        } else {
            return array();
        }
    }
    /**
     * Retrieves all WooCommerce products.
     *
     * @return array An array of associative arrays. Each associative array contains the following keys:
     *               id, name, slug, short_description, image, price, currency_symbol
     */
    public function get_all_wooCoomerce_Product_front()
    {
        if (is_plugin_active('woocommerce/woocommerce.php')) {
            $args = array(
                'post_type'         => 'product',
                'posts_per_page'    => -1,
                'fields'            => 'ids',
            );
            $products = get_posts($args);
            $data = array();
            foreach ($products as $product_id) {
                $product = wc_get_product($product_id);
                $data[] = array(
                    'id'                  => $product->get_id(),
                    'name'                => $product->get_name(),
                    'slug'                => $product->get_slug(),
                    'short_description'   => $product->get_short_description(),
                    'image'               => $product->get_image_id(),
                    'price'               => $product->get_price(),
                    'currency_symbol'     => get_woocommerce_currency_symbol()
                );
            }
            $mergedData = array();
            foreach ($data as $array) {
                $mergedData = array_merge($mergedData, $array);
            }
            return $data;
        } else {
            return array();
        }
    }

 public static function bookingor_wc_cart_page()
    {
        // Ensure WooCommerce is available
        if (!function_exists('wc_get_cart_url') || !function_exists('WC')) {
            echo wp_json_encode("WooCommerce is not active");
            wp_die();
        }

        // Ensure cart is loaded in AJAX context
        if (function_exists('wc_load_cart')) {
            wc_load_cart();
        }

        // Get product ID and quantity
        $wc_product_id = isset($_REQUEST['product_id']) ? intval($_REQUEST['product_id']) : 0;
        $qty = isset($_REQUEST['quantity']) ? max(1, intval($_REQUEST['quantity'])) : 1;

        // Accept JSON string for design_final_booking and validate
        $raw = isset($_POST['design_final_booking']) ? wp_unslash($_POST['design_final_booking']) : '';
        $payload = null;
        if (is_string($raw) && $raw !== '') {
            $decoded = json_decode($raw, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $payload = $decoded; // store normalized array in session
            } else {
                // If it's not valid JSON, store the raw string (legacy)
                $payload = $raw;
            }
        }

        // Store in WooCommerce session (preferred)
        if (WC()->session) {
            WC()->session->set('design_final_booking', $payload);
        } else {
            // Fallback to PHP session only if WC session is unavailable
            if (session_status() !== PHP_SESSION_ACTIVE) {
                @session_start();
            }
            $_SESSION['design_final_booking'] = $payload;
        }

        // Add product to cart
        try {
            WC()->cart->add_to_cart($wc_product_id, $qty);
        } catch (\Exception $e) {
            echo wp_json_encode("Failed to add to cart: " . $e->getMessage());
            wp_die();
        }

        // Redirect to cart or checkout page
        $target = get_option("bookingor_settings_woocommcerce_payment_page");
        $redirect_url = ($target === "woocommerce-cart") ? wc_get_cart_url() : wc_get_checkout_url();

        echo wp_json_encode([
            'redirect_url' => $redirect_url,
        ]);
        wp_die();
    }
    /**
     * bookingor_wc_created
     *
     * Save booking data on payment complete
     *
     * @param int $order_id
     *
     * @return void
     */
public static function bookingor_wc_created($order_id)
    {
        $order = wc_get_order($order_id);
        if (!$order) {
            return;
        }

        $order_status   = $order->get_status();
        $billing        = $order->get_address('billing');
        $first_name     = $billing['first_name'] ?? '';
        $last_name      = $billing['last_name'] ?? '';
        $email          = $order->get_billing_email();
        $phone          = $billing['phone'] ?? '';

        // Read from Woo session first; fallback to PHP session
        $design_final_booking_data = null;
        if (function_exists('WC') && WC()->session) {
            $design_final_booking_data = WC()->session->get('design_final_booking');
        }
        if (!$design_final_booking_data && isset($_SESSION['design_final_booking'])) {
            $design_final_booking_data = $_SESSION['design_final_booking'];
        }

        global $wpdb;
        self::$bookingorDb = $wpdb;
        $default_booking_status = get_option('bookingor_settings_default_booking_status');
        $email_check = 'customer_email_';
        $booked_customer       = $wpdb->prefix . self::$dp_prefix . 'booked_appointment';
        $book_appointment      = $wpdb->prefix . self::$dp_prefix . 'confirm_booking_details';
        $customer_details      = $wpdb->prefix . self::$dp_prefix . 'customer_add';
        $customer_payment_data = $wpdb->prefix . self::$dp_prefix . 'customers_payment';
        $notifications         = $wpdb->prefix . self::$dp_prefix . 'notifications';

        if (is_wc_endpoint_url('order-received')) {
            $customer_first_name = $first_name;
            $customer_last_name  = $last_name;
            $customer_email_address = $email;
            $customer_phone      = $phone;
            $customer_payment_design = "woocommerce";

            if ($design_final_booking_data !== null) {
                $js = is_array($design_final_booking_data)
                    ? $design_final_booking_data
                    : json_decode($design_final_booking_data, true);

                if (!is_array($js)) {
                    // If still invalid, stop here
                    if (function_exists('WC') && WC()->session) {
                        WC()->session->__unset('design_final_booking');
                    }
                    if (isset($_SESSION['design_final_booking'])) {
                        unset($_SESSION['design_final_booking']);
                    }
                    return;
                }

                $customer_password = wp_generate_password(12, true);

                if (is_user_logged_in() && (in_array('bookingor_customer', wp_get_current_user()->roles) || in_array('administrator', wp_get_current_user()->roles))) {
                    $current_user = wp_get_current_user();
                    $user_email   = $current_user->user_email;

                    $customer_id = self::$bookingorDb->get_var(
                        $wpdb->prepare(
                            "SELECT customer_id FROM {$wpdb->prefix}bookingor_customer_add WHERE customer_email = %s",
                            $user_email
                        )
                    );

                    if (isset($js['repeat_details']) && !empty($js['repeat_details'])) {
                        foreach ($js['repeat_details'] as $value) {
                            self::$bookingorDb->insert(
                                $booked_customer,
                                array(
                                    'customer_get_id'    => $customer_id,
                                    'service_get_id'     => $js['get_service_id'],
                                    'staff_get_id'       => $js['get_staff_id'],
                                    'category_get_id'    => $js['category_id'],
                                    'location_get_id'    => '',
                                    'people_count'       => $js['selected_max_capacity'],
                                    'start_time'         => HelperControl::convert12To24($js['get_start_time']),
                                    'end_time'           => HelperControl::convert12To24($js['get_end_time']),
                                    'duration_service'   => $js['service_duration'],
                                    'picked_date'        => $value['date'],
                                    'picked_date_end'    => $js['get_time_all'],
                                    'discount_get_price' => '',
                                    'extra_get_price'    => $js['extra_total_price'] ?? '',
                                    'service_get_price'  => $value['repeat_cost'] ?? $value['repeatPrice'] ?? '',
                                    'tax_get_price'      => $js['service_tax'],
                                    'payment_method'     => $customer_payment_design,
                                    'appoint_status'     => $default_booking_status
                                )
                            );
                            $booked_id = $wpdb->insert_id;
                            self::$bookingorDb->insert(
                                $customer_payment_data,
                                array(
                                    'customer_get_id' => $customer_id,
                                    'book_get_id'     => $booked_id,
                                    'payment_method'  => $customer_payment_design,
                                    'payment_status'  => $order_status,
                                    'paid_amount'     => '',
                                )
                            );
                        }
                    }

                    // Main (non-repeat) booking row
                    self::$bookingorDb->insert(
                        $booked_customer,
                        array(
                            'customer_get_id'    => $customer_id,
                            'service_get_id'     => $js['get_service_id'],
                            'staff_get_id'       => $js['get_staff_id'],
                            'category_get_id'    => $js['category_id'],
                            'location_get_id'    => '',
                            'people_count'       => $js['selected_max_capacity'],
                            'start_time'         => HelperControl::convert12To24($js['get_start_time']),
                            'end_time'           => HelperControl::convert12To24($js['get_end_time']),
                            'duration_service'   => $js['service_duration'],
                            'picked_date'        => $js['get_full_date'],
                            'picked_date_end'    => $js['get_time_all'],
                            'discount_get_price' => '',
                            'extra_get_price'    => $js['extra_total_price'] ?? '',
                            'service_get_price'  => $js['service_price'],
                            'tax_get_price'      => $js['service_tax'],
                            'payment_method'     => $customer_payment_design,
                            'appoint_status'     => $default_booking_status
                        )
                    );
                    $booked_id = $wpdb->insert_id;

                    self::$bookingorDb->insert(
                        $customer_payment_data,
                        array(
                            'customer_get_id' => $customer_id,
                            'book_get_id'     => $booked_id,
                            'payment_method'  => $customer_payment_design,
                            'payment_status'  => $order_status,
                            'paid_amount'     => '',
                        )
                    );

                    self::$bookingorDb->insert(
                        $customer_details,
                        array(
                            'customer_first_name' => $customer_first_name,
                            'customer_last_name'  => $customer_last_name,
                            'customer_email'      => $customer_email_address,
                            'customer_phone'      => $customer_phone,
                        )
                    );

                } else {
                    // Not logged in: create booking customer
                    self::$bookingorDb->insert(
                        $customer_details,
                        array(
                            'customer_first_name' => $customer_first_name,
                            'customer_last_name'  => $customer_last_name,
                            'customer_email'      => $customer_email_address,
                            'customer_phone'      => $customer_phone,
                        )
                    );
                    $customer_id = $wpdb->insert_id;

                    // Optional: create WP user
                    if (get_option('bookingor_settings_customer_create_account') === 'on') {
                        $user_id = wp_insert_user(
                            array(
                                'user_login'         => $customer_first_name . '_' . $customer_id,
                                'user_pass'          => $customer_password,
                                'first_name'         => $customer_first_name,
                                'last_name'          => $customer_last_name,
                                'user_email'         => $customer_email_address,
                                'role'               => 'bookingor_customer',
                                'user_status'        => 1,
                                'user_registered'    => current_time('mysql'),
                                'user_activation_key'=> wp_generate_password(20, true)
                            )
                        );
                        if (!is_wp_error($user_id)) {
                            add_user_meta($user_id, 'first_name', $customer_first_name);
                            add_user_meta($user_id, 'last_name', $customer_last_name);
                            $subject = 'Your new account password';
                            $message = 'Your password is: ' . $customer_password;
                            if (!empty(get_option("bookingor_settings_email_type"))) {
                                EmailNotification::sendEmail($customer_email_address, $subject, $message);
                            }
                        }
                    }

                    if (isset($js['repeat_details']) && !empty($js['repeat_details'])) {
                        foreach ($js['repeat_details'] as $value) {
                            self::$bookingorDb->insert(
                                $booked_customer,
                                array(
                                    'customer_get_id'    => $customer_id,
                                    'service_get_id'     => $js['get_service_id'],
                                    'staff_get_id'       => $js['get_staff_id'],
                                    'category_get_id'    => $js['category_id'],
                                    'location_get_id'    => '',
                                    'people_count'       => $js['selected_max_capacity'],
                                    'start_time'         => HelperControl::convert12To24($js['get_start_time']),
                                    'end_time'           => HelperControl::convert12To24($js['get_end_time']),
                                    'duration_service'   => $js['service_duration'],
                                    'picked_date'        => $value['date'],
                                    'picked_date_end'    => $js['get_time_all'],
                                    'discount_get_price' => '',
                                    'extra_get_price'    => $js['extra_total_price'] ?? '',
                                    'service_get_price'  => $value['repeatPrice'] ?? $value['repeat_cost'] ?? '',
                                    'tax_get_price'      => $js['service_tax'],
                                    'payment_method'     => $customer_payment_design,
                                    'appoint_status'     => $default_booking_status
                                )
                            );
                        }
                    } else {
                        self::$bookingorDb->insert(
                            $booked_customer,
                            array(
                                'customer_get_id'    => $customer_id,
                                'service_get_id'     => $js['get_service_id'],
                                'staff_get_id'       => $js['get_staff_id'],
                                'location_get_id'    => '',
                                'people_count'       => $js['selected_max_capacity'],
                                'start_time'         => HelperControl::convert12To24($js['get_start_time']),
                                'end_time'           => HelperControl::convert12To24($js['get_end_time']),
                                'duration_service'   => $js['service_duration'],
                                'picked_date'        => $js['get_full_date'],
                                'picked_date_end'    => $js['get_time_all'],
                                'discount_get_price' => '',
                                'extra_get_price'    => $js['extra_total_price'] ?? '',
                                'service_get_price'  => $js['service_price'],
                                'tax_get_price'      => $js['service_tax'],
                                'payment_method'     => $customer_payment_design,
                                'appoint_status'     => $default_booking_status
                            )
                        );
                    }

                    $booked_id = $wpdb->insert_id;

                    // FIX: Do not use prepare for table names. Only prepare values.
                    $woo_content = self::$bookingorDb->get_row(
                        $wpdb->prepare(
                            "SELECT id, name_action, name, subject, text, send_to, type, paid_amount, tax_charges, coupon_id, book_date, book_time, status
                             FROM {$notifications}
                             WHERE name_action = %s",
                            $email_check
                        )
                    );

                    if ($woo_content) {
                        $bookingData     = HelperControl::get_last_booking_data($booked_id);
                        $categoryString  = $bookingData['categoryString'];
                        $serviceString   = $bookingData['serviceString'];
                        $staffString     = $bookingData['staffString'];
                        $customerString  = $bookingData['customerString'];
                        $bookedString    = $bookingData['bookedString'];
                        $locationString  = $bookingData['locationString'];
                        $businessString  = $bookingData['businessString'];

                        $subject = EmailNotification::string_Placeholder_variable(
                            $categoryString, $serviceString, $staffString, $customerString, $bookedString, $locationString, $businessString, $woo_content->subject
                        );
                        $body = EmailNotification::string_Placeholder_variable(
                            $categoryString, $serviceString, $staffString, $customerString, $bookedString, $locationString, $businessString, $woo_content->text
                        );

                        EmailNotification::sendEmail($customer_email_address, $subject, $body);
                    }
                }

                // Clear only our WC session key (do not destroy global session)
                if (function_exists('WC') && WC()->session) {
                    WC()->session->__unset('design_final_booking');
                }
                if (isset($_SESSION['design_final_booking'])) {
                    unset($_SESSION['design_final_booking']);
                }
            } else {
                // No booking payload – verify nonce if present
                if (isset($_POST['nonce'])) {
                    if (!wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nonce'])), 'bookingor_ajax_nonce')) {
                        $response = [
                            'status' => 'error',
                            'message' => 'Nonce verification failed.'
                        ];
                        // You might want to log or handle this response
                    }
                }
                if (function_exists('WC') && WC()->session) {
                    WC()->session->__unset('design_final_booking');
                }
                if (isset($_SESSION['design_final_booking'])) {
                    unset($_SESSION['design_final_booking']);
                }
            }
        }

        // Final safety: clear session key
        if (function_exists('WC') && WC()->session) {
            WC()->session->__unset('design_final_booking');
        }
        if (isset($_SESSION['design_final_booking'])) {
            unset($_SESSION['design_final_booking']);
        }
    }

    public static function replace($all_string_variables, $finalArray, $text)
    {
        return str_replace($all_string_variables, $finalArray, $text);
    }


    public static function string_Placeholder_variable($categoryString = [], $serviceString = [], $staffString = [],  $bookedString = [], $locationString = [],  $businessString = [], $text = null)
    {

        $all_string_variables = [

            '[#category_name]',

            '[#service_name]',
            '[#service_description]',
            '[#service_cost]',
            '[#service_deposit]',
            '[#service_deposit_type]',
            '[#service_tax]',
            '[#service_duration]',
            '[#service_duration_type]',
            '[#timeslot_length]',
            '[#service_slot_increment]',
            '[#padding_before]',
            '[#padding_after]',
            '[#service_capacity_min]',
            '[#service_capacity_max]',
            '[#recurring_status]',
            '[#recurring_type]',
            '[#recurring_payment]',
            '[#status]',
            '[#currency_symbol]',


            "[#staff_first_name]",
            "[#staff_last_name]",
            "[#staff_email]",
            "[#staff_phone]",
            "[#status]",

            '[#book_start_time]',
            '[#book_end_time]',
            '[#book_date]',



            '[#location_name]',
            '[#location_country]',
            '[#location_city]',
            '[#location_address]',
            '[#location_phone]',



            '[#business_name]',
            '[#business_email]',
            '[#business_phone]',
            '[#business_website]',
        ];
        $finalArray = array_merge($categoryString, $serviceString, $staffString, $bookedString, $locationString, $businessString);
        return self::replace($all_string_variables, $finalArray, $text);
    }


    public static function get_booking_data($category_id, $get_service_id, $get_staff_id, $get_location_id)
    {
        global $wpdb;
        self::$bookedingorDb = $wpdb;


        if (empty($get_service_id)) {
            return [
                'categoryString' => [],
                'serviceString' => [],
                'staffString' => [],
                'bookedString' => [],
                'locationString' => [],
                'businessString' => []
            ];
        }

        $get_currency = get_option('bookingor_currency');
        $get_all_services = self::$bookedingorDb->get_row($wpdb->prepare("SELECT service_id, service_icon, service_name, service_description, category_get_id, service_cost, service_deposit, service_deposit_type, service_tax, service_duration, service_duration_type, timeslot_length, service_slot_increment, padding_before, padding_after, service_capacity_min, service_capacity_max, recurring_status, recurring_type, recurring_payment, service_cancel_booking_time, service_allow_booking_time, single_booking_only_slot, service_time_sheet, wc_id, status FROM {$wpdb->prefix}bookingor_services where service_id = %d", $get_service_id), ARRAY_A);
        $get_all_category = self::$bookedingorDb->get_row($wpdb->prepare("SELECT category_id, icon, category_name, status FROM {$wpdb->prefix}bookingor_categories where category_id = %d", $category_id), ARRAY_A);
        // fix when no subcategory selected in last row restuls
        if (class_exists('Bookingor\Frontend\Controller\ServiceSubcategory\ServiceSubcategoryControl')) {
            $get_all_subcategory = self::$bookedingorDb->get_row("SELECT subcategory_name FROM {$wpdb->prefix}bookingor_subcategory  where category_get_id = %d", $get_all_services['category_get_id'], ARRAY_A);
        }
        if (!empty($get_location_id)) {
            $get_all_location = self::$bookedingorDb->get_row(
                $wpdb->prepare(
                    "SELECT DISTINCT lsa.location_get_id, l.location_id, lsa.service_get_id, l.location_title, l.location_country, l.location_city, l.location_address, l.location_phone, l.location_latitude, l.location_longitude FROM {$wpdb->prefix}bookingor_location l LEFT JOIN {$wpdb->prefix}bookingor_location_assign_service lsa ON lsa.location_get_id = %d AND lsa.service_get_id = %d",
                    $get_location_id,
                    $get_all_services['service_id']
                ),
                ARRAY_A
            );
        }
        if (isset($get_staff_id)) {
            $get_all_staff = self::$bookedingorDb->get_row($wpdb->prepare("SELECT staff_id, staff_first_name, staff_last_name, staff_email, staff_phone, staff_location, staff_icon, staff_sheet_weekly, staff_holiday, google_calendar_id, google_access_token, google_time_zone, status FROM {$wpdb->prefix}bookingor_staff_add where staff_id = %d", $get_staff_id), ARRAY_A);
        }



        $get_currency = get_option('bookingor_settings_currency_symbol');
        $categoryString = [
            $get_all_category['category_name'],
        ];
        $staffString = [];
        $serviceString = [
            $get_all_services['service_name'],
            $get_all_services['service_description'],
            $get_all_services['service_cost'],
            $get_all_services['service_deposit'],
            $get_all_services['service_deposit_type'],
            $get_all_services['service_tax'],
            $get_all_services['service_duration'],
            $get_all_services['service_duration_type'],
            $get_all_services['timeslot_length'],
            $get_all_services['service_slot_increment'],
            $get_all_services['padding_before'],
            $get_all_services['padding_after'],
            $get_all_services['service_capacity_min'],
            $get_all_services['service_capacity_max'],
            $get_all_services['recurring_status'],
            $get_all_services['recurring_type'],
            $get_all_services['recurring_payment'],
            $get_all_services['status'],
            $get_currency
        ];
        $staffString = [
            isset($get_all_staff['staff_first_name']) ? $get_all_staff['staff_first_name'] : '',
            isset($get_all_staff['staff_last_name']) ? $get_all_staff['staff_last_name'] : '',
            isset($get_all_staff['staff_email']) ? $get_all_staff['staff_email'] : '',
            isset($get_all_staff['staff_phone']) ? $get_all_staff['staff_phone'] : '',
            isset($get_all_staff['status']) ? $get_all_staff['status'] : ''
        ];
        $locationString = [
            isset($get_all_location['location_title']) ? $get_all_location['location_title'] : '',
            isset($get_all_location['location_country']) ? $get_all_location['location_country'] : '',
            isset($get_all_location['location_city']) ? $get_all_location['location_city'] : '',
            isset($get_all_location['location_address']) ? $get_all_location['location_address'] : '',
            isset($get_all_location['location_phone']) ? $get_all_location['location_phone'] : '',
        ];
        $businessString = [
            get_option("bookingor_business_name"),
            get_option("bookingor_business_email"),
            get_option("bookingor_business_phone"),
            get_option("bookingor_business_website"),
        ];
        return [
            'currencySymobl' => isset($get_currency) ? $get_currency : '',
            'categoryString' => isset($categoryString) ? $categoryString : [],
            'serviceString' => isset($serviceString) ? $serviceString : [],
            'staffString' => isset($staffString) ? $staffString : [],
            'locationString' => isset($locationString) ? $locationString : [],
            'businessString' => isset($businessString) ? $businessString : [],
        ];
    }
}
WooCommercePaymentService::init();
