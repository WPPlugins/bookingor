<?php

/**
 * Manages location-related operations such as adding, retrieving, updating, and deleting locations in the database.
 *
 * Includes functions for adding a new location, retrieving location data by ID, updating location details,
 * viewing all locations, and deleting a location.
 */
class BK_NGOR_locationController
{
    /**
     * Database table prefix for booking-related tables.
     *
     * @var string
     */
    public static $dp_prefix = "bookingor_";
    /**
     * Stores the location data retrieved from the database.
     *
     * @var array|null
     */
    public static $location_get_data;
    /**
     * The ID of the location being used.
     *
     * @var int
     */
    public $location_get_id;


    public static function count_limit()
    {
        global $wpdb;
        $count = $wpdb->get_var(

            "SELECT COUNT(*) FROM {$wpdb->prefix}bookingor_location"
        );
        if ($count > 0) {
            return $count;
        } else {
            return 0;
        }
    }
    /**
     * Adds a new location to the database.
     *
     * This function handles the post request sent from the location create form.
     * It retrieves the form data and inserts it into the database table.
     * If the plugin "bookingor-location-timesheet" is active, it also calls the
     * bookingor_add_location_timesheet function to add the time sheet for the
     * newly created location.
     *
     * @return void
     */
    public function bp_add_location()
    {
        global $wpdb;
        $add_location = $wpdb->prefix . self::$dp_prefix . 'location';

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
            if (!current_user_can('manage_options')) {
				$response = [
					'status' => htmlspecialchars('error'),
					'message' => htmlspecialchars('You do not have permission.')
				];
				echo wp_json_encode($response);
				die();
			}
            $location_title = sanitize_text_field(wp_unslash($_POST['bookingor_location_title'] ?? ''));
            $location_icon = sanitize_text_field(wp_unslash($_POST['location_icon_id'] ?? ''));
            $location_phone   = sanitize_text_field(wp_unslash($_POST['bp_location_phone_number'] ?? ''));
            $location_address = sanitize_text_field(wp_unslash($_POST['bp_location_streetAddress'] ?? ''));
            update_option("bookingor_settings_location_active", "on");


            $count = $wpdb->get_var(

                "SELECT COUNT(*) FROM {$wpdb->prefix}bookingor_location"

            );

            if ($count >= 1) {
                echo  wp_json_encode($response = [
                    'status' => htmlspecialchars('error'),
                    'message' => htmlspecialchars('Error: Cannot insert more than 5 services')
                ]);
                exit;
            } else {
                $wpdb->insert(
                    $add_location,
                    array(
                        'location_title' => $location_title,
                        'location_icon' => $location_icon,
                        'location_address' => $location_address,
                        'location_phone' => $location_phone,
                    )
                );
                $this->location_get_id = $wpdb->insert_id;
                $get_location_name = get_option('bookingor_settings_location_name');
                $response = [
                    'status' => htmlspecialchars('success'),
                    'message' => esc_html($get_location_name . ' Created Successfully')
                ];
                echo wp_json_encode(array_map('htmlspecialchars', $response));
                exit;
            }
        }
    }
    /**
     * Retrieves the location data from the database for a given location ID.
     *
     * Expects the location ID to be passed in the request as 'location_id'.
     *
     * @return void
     */
    public static function bp_get_location()
    {
        $response  = new \stdclass();
        $response->success = false;
        global $wpdb;
        $location = $wpdb->prefix . self::$dp_prefix . 'location';

        $location_id = isset($_REQUEST['locations_id']) ? intval($_REQUEST['locations_id']) : 0;

        $response = $wpdb->get_results($wpdb->prepare("SELECT location_id, location_title, location_icon, location_address, location_phone, status FROM {$wpdb->prefix}bookingor_location WHERE location_id = %d", $location_id));

        $response = array_map(function ($item) {
            return array_map('htmlspecialchars', (array) $item);
        }, $response);

        echo wp_json_encode($response);;
        die;
    }
    /**
     * Updates the location data in the database for a given location ID.
     *
     * Expects the location ID to be passed in the request as 'location_id'.
     *
     * @return void
     */
    public function bp_update_location()
    {
        global $wpdb;
        $update_location = $wpdb->prefix . self::$dp_prefix . 'location';
        if (isset($_REQUEST['action'])) {
                        if (isset($_POST['nonce'])) {
                if (!wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nonce'])), 'bookingor_ajax_nonce')) {
                    $response = [
                        'status' => htmlspecialchars('error'),
                        'message' => htmlspecialchars('Nonce verification failed.')
                    ];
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
            $location_title = sanitize_text_field(wp_unslash($_POST['bookingor_location_title'] ?? ""));
            $location_id   = sanitize_text_field(wp_unslash($_POST['location_id'] ?? ""));
            $location_icon = sanitize_text_field(wp_unslash($_POST['location_icon_id_update'] ?? ""));
            $location_phone   = sanitize_text_field(wp_unslash($_POST['bp_location_phone_number'] ?? ""));
            $location_address = sanitize_text_field(wp_unslash($_POST['bp_location_streetAddress'] ?? ""));
            $wpdb->update(
                $update_location,
                array(
                    'location_title' => $location_title,
                    'location_icon' => $location_icon,

                    'location_address' => $location_address,
                    'location_phone' => $location_phone
                ),
                array('location_id' => $location_id)
            );

            $get_location_name = get_option('bookingor_settings_location_name');
            $response = [
                'status' => htmlspecialchars('success'),
                'message' => esc_html($get_location_name . ' Updated Successfully')
            ];
            echo wp_json_encode(array_map('htmlspecialchars', $response));
            exit;
        }
    }
    /**
     * Retrieves the location data from the database for all locations.
     *
     * Returns an array of objects, each containing the location ID, country, city, address, phone, latitude, and longitude.
     *
     * @return array
     */
    public static function bp_get_location_view()
    {
        global $wpdb;
        $location = $wpdb->prefix . self::$dp_prefix . 'location';
        return self::$location_get_data = $wpdb->get_results("SELECT location_id, location_title, location_address, location_phone
      FROM {$wpdb->prefix}bookingor_location GROUP BY location_id");
    }
    /**
     * Deletes a location from the database.
     *
     * Expects the location ID to be passed in the request as 'id'.
     *
     * @return void
     */
    public function bp_delete_location()
    {
        global $wpdb;
        $delete_location = $wpdb->prefix . self::$dp_prefix . 'location';
        $wpdb->delete($delete_location, array(
            'location_id' => sanitize_text_field(wp_unslash($_REQUEST["id"] ?? ""))
        ));
    }
}
