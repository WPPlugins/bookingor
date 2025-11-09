<?php
if (! defined('ABSPATH')) exit; // Exit if accessed directly
class BK_NGOR_wooCommercePayment_Service
{
    public static $dp_prefix = "bookingor_";
    public static $data;




    public static function init()
    {

        add_filter('woocommerce_get_item_data', [__CLASS__,  'display_hello_world'], 10, 2);
    }



    public static function display_hello_world($item_data, $bookingData)
    {
        $design_final_booking = null;

        // Try to get booking data from WC session first
        if (function_exists('WC') && WC()->session) {
            $design_final_booking = WC()->session->get('design_final_booking');
        } else {
            // Fallback to PHP session
            if (session_status() !== PHP_SESSION_ACTIVE) {
                @session_start();
            }
            if (isset($_SESSION['design_final_booking'])) {
                $design_final_booking = $_SESSION['design_final_booking'];
            }
        }
        // Parse booking data if exists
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

        return $item_data;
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
    public static function bookingor_wc_checkout_page() {}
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


        $default_booking_status = get_option('bookingor_settings_default_booking_status');
        $email_check = 'customer_email_';
        $booked_customer = $wpdb->prefix .  self::$dp_prefix . 'booked_appointment';
        $book_appointment = $wpdb->prefix . self::$dp_prefix . 'confirm_booking_details';
        $customer_details = $wpdb->prefix . self::$dp_prefix . 'customer_add';
        $customer_payment_data = $wpdb->prefix . self::$dp_prefix . 'customers_payment';
        $notifications = $wpdb->prefix . self::$dp_prefix . 'notifications';



        if (is_wc_endpoint_url('order-received')) {
            $customer_first_name = $first_name;
            $customer_last_name  = $last_name;
            $customer_email_address = $email;
            $customer_phone      = $phone;
            $customer_payment_design         = "WooCommerce";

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

                // print_r($js);
                // exit;


                $customer_password = wp_generate_password(12, true);

                if (is_user_logged_in() && in_array('bookingor_customer', wp_get_current_user()->roles) || in_array('administrator', wp_get_current_user()->roles)) {
                    $current_user = wp_get_current_user();
                    $user_email = $current_user->user_email;
                    $customer_id = $wpdb->get_var(
                        $wpdb->prepare(
                            "SELECT customer_id FROM {$wpdb->prefix}bookingor_customer_add  WHERE customer_email = %s",
                            $user_email
                        )
                    );
                    if (isset($js['repeat_details']) && is_array($js['repeat_details'])) {
                        foreach ($js['repeat_details'] as $key => $value) {
                            $wpdb->insert(
                                $booked_customer,
                                array(
                                    'customer_get_id' =>  $customer_id,
                                    'service_get_id' => $js['get_service_id'],
                                    'staff_get_id' => $js['get_staff_id'],
                                    'category_get_id' => $js['category_id'],
                                    'location_get_id' => '',
                                    'people_count' => $js['selected_max_capacity'],
                                    'start_time' => Glue_add_on::convert12To24($js['get_start_time']),
                                    'end_time' => Glue_add_on::convert12To24($js['get_end_time']),
                                    'duration_service' =>  $js['service_duration'],
                                    'picked_date' => $value['date'],
                                    'picked_date_end'    => $js['get_time_all'],
                                    'discount_get_price' =>  '',
                                    'service_get_price' =>  $value['repeat_cost'],
                                    'payment_method' => $customer_payment_design,
                                    'appoint_status' => $default_booking_status
                                ),
                            );
                            $booked_id = $wpdb->insert_id;
                            $wpdb->insert(
                                $customer_payment_data,
                                array(
                                    'customer_get_id' =>  $customer_id,
                                    'book_get_id' => $booked_id,
                                    'payment_method' =>  $customer_payment_design,
                                    'payment_status' => $order_status,
                                    'paid_amount' =>  '',
                                ),
                            );
                        }
                    }
                    $wpdb->insert(
                        $booked_customer,
                        array(
                            'customer_get_id' =>  $customer_id,
                            'service_get_id' => $js['get_service_id'],
                            'staff_get_id' => $js['get_staff_id'],
                            'category_get_id' => $js['category_id'],
                            'location_get_id' => '',
                            'people_count' => $js['selected_max_capacity'],
                            'start_time' => Glue_add_on::convert12To24($js['get_start_time']),
                            'end_time' => Glue_add_on::convert12To24($js['get_end_time']),
                            'duration_service' =>  $js['service_duration'],
                            'service_get_price' =>  $js['service_price'],
                            'picked_date' => $js['get_full_date'],
                            'picked_date_end'    => $js['get_time_all'],
                            'discount_get_price' =>  '',
                            'payment_method' => $customer_payment_design,
                            'appoint_status' => $default_booking_status
                        ),
                    );
                    $booked_id = $wpdb->insert_id;
                    $wpdb->insert(
                        $customer_payment_data,
                        array(
                            'customer_get_id' =>  $customer_id,
                            'book_get_id' => $booked_id,
                            'payment_method' =>  $customer_payment_design,
                            'payment_status' => $order_status,
                            'paid_amount' =>  '',
                        ),
                    );
                    $wpdb->insert(
                        $customer_details,
                        array(
                            'customer_first_name' => $customer_first_name,
                            'customer_last_name' =>  $customer_last_name,
                            'customer_email' =>  $customer_email_address,
                            'customer_phone' =>  $customer_phone,
                        ),
                    );
                    $customer_id = $wpdb->insert_id;
                    $f_currency_symbol = get_option("bookingor_settings_country_currency");
                } else {
                    $wpdb->insert(
                        $customer_details,
                        array(
                            'customer_first_name' => $customer_first_name,
                            'customer_last_name' =>  $customer_last_name,
                            'customer_email' =>  $customer_email_address,
                            'customer_phone' =>  $customer_phone,
                        ),
                    );
                    $customer_id = $wpdb->insert_id;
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
                            $subject = 'Your new account password';
                            $message = 'Your password is: ' . $customer_password;
                            BK_NGOR_emailNotification::sendEmail($customer_email_address, $subject, $message);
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
                                    'staff_get_id' => $js['get_staff_id'],
                                    'category_get_id' => $js['category_id'],
                                    'location_get_id' => '',
                                    'people_count' => $js['selected_max_capacity'],
                                    'start_time' => Glue_add_on::convert12To24($js['get_start_time']),
                                    'end_time' => Glue_add_on::convert12To24($js['get_end_time']),
                                    'duration_service' =>  $js['service_duration'],
                                    'picked_date' => $value['date'],
                                    'picked_date_end'    => $js['get_time_all'],
                                    'discount_get_price' =>  '',
                                    'service_get_price' =>  $value['repeatPrice'],
                                    'tax_get_price' => $js['service_tax'],
                                    'payment_method' => $customer_payment_design,
                                    'appoint_status' => $default_booking_status
                                ),
                            );
                        }
                    } else {
                        $wpdb->insert(
                            $booked_customer,
                            array(
                                'customer_get_id' =>  $customer_id,
                                'service_get_id' => $js['get_service_id'],
                                'staff_get_id' => $js['get_staff_id'],
                                'location_get_id' => '',
                                'people_count' => $js['selected_max_capacity'],
                                'start_time' => Glue_add_on::convert12To24($js['get_start_time']),
                                'end_time' => Glue_add_on::convert12To24($js['get_end_time']),
                                'duration_service' =>  $js['service_duration'],
                                'picked_date' => $js['get_full_date'],
                                'picked_date_end'    => $js['get_time_all'],
                                'discount_get_price' =>  '',
                                'service_get_price' =>  $js['service_price'],
                                'tax_get_price' => $js['service_tax'],
                                'payment_method' => $customer_payment_design,
                                'appoint_status' => $default_booking_status
                            ),
                        );
                    }
                    $booked_id = $wpdb->insert_id;
                    $id = $wpdb->insert_id;
                    $email_content = $wpdb->get_row($wpdb->prepare("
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
                            name_action = %2\$s
                    ", $notifications, $email_check));
                    $categoryString = [];
                    $serviceString = [];
                    $staffString = [];
                    $locationString = [];
                    $customerString = [];
                    $businessString = [];
                    $bookingString = [];
                    $bookingData = Bookingor_Admin::get_last_booking_data($id);
                    $categoryString = $bookingData['categoryString'];
                    $serviceString = $bookingData['serviceString'];
                    $staffString = $bookingData['staffString'];
                    $customerString = $bookingData['customerString'];
                    $bookedString = $bookingData['bookedString'];
                    $locationString = $bookingData['locationString'];
                    $subject = BK_NGOR_emailNotification::string_Placeholder_variable($categoryString, $serviceString, $staffString, $customerString, $bookedString, $locationString, $businessString, $email_content->subject);
                    $body = BK_NGOR_emailNotification::string_Placeholder_variable($categoryString, $serviceString, $staffString, $customerString, $bookedString, $locationString, $businessString, $email_content->text);
                    BK_NGOR_emailNotification::sendEmail($customer_email_address, $subject, $body);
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
}

BK_NGOR_wooCommercePayment_Service::init();
