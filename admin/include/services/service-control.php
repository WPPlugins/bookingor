<?php
class BK_NGOR_serviceController
{
    /**
     * ID of the service being retrieved.
     *
     * @var int
     */
    public $service_gets_id;
    /**
     * Flag to indicate whether the service view is enabled or disabled.
     *
     * @var bool
     */
    public static $service_view;
    /**
     * Stores data related to the retrieved service.
     *
     * @var array|null
     */
    public static $get_service_data;

    public static $count_limit;
    /**
     * Stores data related to the retrieved subcategory.
     *
     * @var array|null
     */
    public static $get_subcategory_data;
    /**
     * Stores data related to the service time sheet.
     *
     * @var array|null
     */
    /**
     * Stores data related to the service subcategory.
     *
     * @var array|null
     */
    /**
     * Stores data related to staff assignments.
     *
     * @var array|null
     */
    public static $get_staff_assign_data;
    /**
     * Stores data related to extra service details.
     *
     * @var array|null
     */

    public static $staff_view;
    /**
     * Stores data related to staff members.
     *
     * @var array|null
     */
    public static $staff_data;
    /**
     * Stores data related to staff assignments.
     *
     * @var array|null
     */
    public static $staff_assign_data;
    /**
     * Flag to indicate whether the staff assignment view is enabled or disabled.
     *
     * @var bool
     */
    public static $staff_assign_view;
    /**
     * Retrieves category data.
     *
     * @var array|null
     */
    public static $gets_category;
    /**
     * Retrieves subcategory data for a specific service.
     *
     * @var array|null
     */
    public static $gets_subcategory_serv;
    /**
     * Retrieves staff members assigned to a service.
     *
     * @var array|null
     */
    public static $get_staff_in_service;
    /**
     * Retrieves services available at a specific location.
     *
     * @var array|null
     */
    public static $get_location_service;
    /**
     * Default image for staff members.
     *
     * @var string
     */
    public static $b_default_staff_img;
    /**
     * Default image used in the system.
     *
     * @var string
     */
    public static $default_img;
    /**
     * Icon used for viewing purposes.
     *
     * @var string
     */
    public static $view_icon;
    /**
     * Database table prefix for booking-related tables.
     *
     * @var string
     */
    public static $dp_prefix = "bookingor_";




    /**
     * Updates a service in the system based on the provided data.
     * Retrieves service details from the form fields and updates them in the database.
     * Handles features like updating subcategories, assigning staff, adding extras, and updating locations.
     * Supports plugins for deposit payments and service scheduling.
     *
     * @return void
     */
    public function bp_service_update()
    {
        global $wpdb;
        $services = $wpdb->prefix . self::$dp_prefix . 'services';
        $service_assign = $wpdb->prefix . self::$dp_prefix . 'staff_assign_service';
        $location_assign = $wpdb->prefix . self::$dp_prefix . 'location_assign_service';
        // phpcs:disable WordPress.Security.NonceVerification.Recommended -- Verified elsewhere.
        // phpcs:disable WordPress.Security.NonceVerification.Missing -- Verified elsewhere.
        $service_get_id = isset($_REQUEST['get_service_id']) ? intval($_REQUEST['get_service_id']) : 0;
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
            // phpcs:disable WordPress.Security.NonceVerification.Missing -- Verified elsewhere.
            $service_name   = sanitize_text_field(wp_unslash($_POST['service_name'] ?? ""));
            $service_icon   = sanitize_text_field(wp_unslash($_POST['service_icon_id'] ?? ""));
            $service_cost = floatval(wp_unslash($_POST['service_cost'] ?? ""));
            $service_status = sanitize_text_field(wp_unslash($_POST['status'] ?? ""));
            $get_category_id = sanitize_text_field(wp_unslash($_POST['service_get_category_id'] ?? ""));
            $service_duration = intval(wp_unslash($_POST['service_duration_js'] ?? ""));
            $service_duration_type = sanitize_text_field(wp_unslash($_POST['duration_type'] ?? ""));
            $woocommerce_product_id = sanitize_text_field(wp_unslash(isset($_POST['bookingor_woocommerce_product']) ? $_POST['bookingor_woocommerce_product'] : ''));


            $wpdb->update(
                $services,
                array(
                    'service_name' => $service_name,
                    'service_icon' => $service_icon,
                    'status' => $service_status,
                    'service_cost' => $service_cost,
                    'service_duration' => $service_duration,
                    'category_get_id' =>      $get_category_id,
                    'service_duration_type' => $service_duration_type,
                    'wc_id' => $woocommerce_product_id
                ),
                array('service_id' => $service_get_id),
            );



            /* ============================================================
	    	Update assign staff on header
		    ============================================ */
            // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.MissingUnslash
            $assign_staff_in_service = map_deep(isset($_POST['assign_staff_in_service']) ? $_POST['assign_staff_in_service'] : '', 'sanitize_text_field');
            if (!empty($assign_staff_in_service)) {
                $wpdb->delete($service_assign, array(
                    'service_get_id' => $service_get_id
                ));

                foreach ($assign_staff_in_service as $key => $value) {
                    if (isset($_POST['service_staff_get_id'])) {
                        $wpdb->update(
                            $service_assign,
                            array(
                                'service_get_id' => $service_get_id,
                                'staff_get_id' =>  $value['service_staff_get_id'],
                            ),
                            array("service_get_id", $service_get_id)
                        );
                    }
                    if (empty($assign_staff_in_service)) {
                        $wpdb->delete($service_assign, array(
                            'service_get_id' => $service_get_id
                        ));
                    } else {
                        $wpdb->insert(
                            $service_assign,
                            array(
                                'service_get_id' => $service_get_id,
                                'staff_get_id' =>  $value['service_staff_get_id'],
                            )
                        );
                    }
                }
            } else {
                $wpdb->delete($service_assign, array(
                    'service_get_id' => $service_get_id
                ));
                $assign_staff_in_service = null;
            }
            // ========================= update staff assign end ==============================
            /* ============================================================
			location update
			============================================ */
            // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.MissingUnslash
            $service_location =  map_deep($_POST['service_assign_location_updated'] ?? '', 'sanitize_text_field');
            if (!empty($service_location)) {
                $wpdb->delete($location_assign, array(
                    'service_get_id' => $service_get_id
                ));
                foreach ($service_location as $key => $value) {
                    if (isset($_POST['service_location_get_id'])) {
                        $wpdb->update(
                            $location_assign,
                            array(
                                'service_get_id' => $service_get_id,
                                'location_get_id' =>  $value['service_location_get_id'],
                            ),
                            array("service_get_id", $service_get_id)
                        );
                    }
                    if (empty($_POST['service_assign_location_updated'])) {
                        $wpdb->delete($location_assign, array(
                            'service_get_id' => $service_get_id
                        ));
                    } else {
                        $wpdb->insert(
                            $location_assign,
                            array(
                                'service_get_id' => $service_get_id,
                                'location_get_id' =>  $value['service_location_get_id'],
                            ),
                        );
                    }
                }
            } else {
                $wpdb->delete($location_assign, array(
                    'service_get_id' => $service_get_id
                ));
                $_POST['service_location_get_id'] = null;
            }
            // ========================= location update end ==============================
            /* ===================================================
                subcategory update
                =====================================*/
        }
        $response = [
            'status' => htmlspecialchars('success'),
            'message' => htmlspecialchars('Service Updated Successfully')
        ];
        echo wp_json_encode($response);;
        exit;
    }
    /**
     * Adds a new service to the system based on the provided data.
     * 
     * Retrieves service details from the form fields and inserts them into the database.
     * Handles additional features like assigning staff, adding extras, and updating locations.
     * Supports plugins for deposit payments and service scheduling.
     * 
     * @return void
     * 
     */

    public static function count_limit()
    {
        global $wpdb;
        $count = $wpdb->get_var(
            "SELECT COUNT(*) FROM {$wpdb->prefix}bookingor_services"
        );
        return $count;
    }


    public function bp_add_service()
    {
        global $wpdb;

        $services_add = $wpdb->prefix . self::$dp_prefix . 'services';
        $service_subcategory = $wpdb->prefix . self::$dp_prefix . 'service_subcategory';
        $service_assign_data = $wpdb->prefix . self::$dp_prefix . 'staff_assign_service';
        $service_extra = $wpdb->prefix . self::$dp_prefix . 'extra';
        $location_assign = $wpdb->prefix . self::$dp_prefix . 'location_assign_service';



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
            //tab basic
            $service_name   = sanitize_text_field(wp_unslash($_POST['service_name'] ?? ""));
            $service_icon   = sanitize_text_field(wp_unslash($_POST['service_icon_id'] ?? ""));
            $service_cost = floatval(wp_unslash($_POST['service_cost'] ?? ""));
            $service_status = sanitize_text_field(wp_unslash($_POST['status'] ?? ""));
            $get_category_id = sanitize_text_field(wp_unslash($_POST['service_get_category_id'] ?? ""));
            $service_duration_type = sanitize_text_field(wp_unslash($_POST['duration_type'] ?? ""));
            $service_duration = intval(wp_unslash($_POST['service_duration_js'] ?? ""));

            $woocommerce_product_id = sanitize_text_field(wp_unslash(isset($_POST['bookingor_woocommerce_product']) ? $_POST['bookingor_woocommerce_product'] : ''));
            $service_slot_toggle = sanitize_text_field(wp_unslash(isset($_POST['service_slot_available']) ? $_POST['service_slot_available'] : ''));
            $service_slot_toggle ? $service_slot_toggle : $service_slot_toggle = "0";


            $count = $wpdb->get_var(
                "SELECT COUNT(*) FROM {$wpdb->prefix}bookingor_services"
            );

            if ($count >= 5) {
                echo  wp_json_encode($response = [
                    'status' => htmlspecialchars('error'),
                    'message' => htmlspecialchars('Error: Cannot insert more than 5 services')
                ]);
                exit;
            } else {
                // Insert the new row
                $wpdb->insert(
                    $services_add,
                    array(
                        'service_name' => $service_name,
                        'service_icon' => $service_icon,
                        'status' => $service_status,
                        'service_cost' => $service_cost,
                        'wc_id' => $woocommerce_product_id,
                        'service_duration' => $service_duration,
                        'category_get_id' => $get_category_id,
                        'service_duration_type' => $service_duration_type,
                    )
                );
            }

            $this->service_gets_id = $wpdb->insert_id;



            /* ============================================================
			assign staff on header
			============================================ */
            // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.MissingUnslash
            $assign_staff_in_service = map_deep(isset($_POST['assign_staff_in_service']) ? $_POST['assign_staff_in_service'] : '', 'sanitize_text_field');
            if (!empty($assign_staff_in_service)) {
                foreach ($assign_staff_in_service as $key => $value) {
                    $wpdb->insert(
                        $service_assign_data,
                        array(
                            'service_get_id' => $this->service_gets_id,
                            'staff_get_id' =>  $value['service_staff_get_id'],
                        ),
                        array(
                            '%s',
                            '%s',
                            '%s',
                            '%s'
                        )
                    );
                }
            } else {
                $assign_staff_in_service = null;
            }

            // assign service end
            // ===================================
            /* ============================================================
			location add
			============================================ */
            // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.MissingUnslash
            $service_location = map_deep(isset($_POST['service_assign_location']) ? $_POST['service_assign_location'] : '', 'sanitize_text_field');
            if (!empty($service_location)) {
                foreach ($service_location as $key => $value) {
                    $wpdb->insert(
                        $location_assign,
                        array(
                            'service_get_id' => $this->service_gets_id,
                            'location_get_id' =>  $value['service_location_get_id'],
                        ),
                    );
                }
            } else {
                $_POST['service_location_get_id'] = null;
            }
            // ========================= location end ==============================
            /* ============================================================
			subcategory add
			============================================ */

            $response = [
                'status' => htmlspecialchars('success'),
                'message' => htmlspecialchars('Service Created successfully')
            ];
            echo wp_json_encode($response);;
            exit;
        }
    }
    /**
     * Retrieves and returns a list of services with detailed information.
     * Populates the 'service_view' property with the fetched data.
     *
     * @return array|null Fetched service data including ID, icon, name, cost, duration, category ID, status, and category name.
     */
    public static function bp_view_service()
    {
        self::$view_icon =     plugin_dir_url(__DIR__) . '../images/cate-serv.jpg';
        self::$default_img =     plugin_dir_url(__DIR__) . '../images/cate-serv.jpg';
        global $wpdb;
        $category = $wpdb->prefix . self::$dp_prefix . 'categories';
        $services = $wpdb->prefix . self::$dp_prefix . 'services';
        return self::$service_view = $wpdb->get_results(
            $wpdb->prepare(
                "SELECT t1.service_id, t1.service_icon, t1.service_name, t1.service_cost, t1.service_duration, t1.category_get_id, t1.status, t2.category_name 
                FROM %1\$s AS t1 
                INNER JOIN %2\$s AS t2 ON t1.category_get_id = t2.category_id",
                $services,
                $category
            )
        );
    }
    /**
     * Deletes a service and its related data from the database.
     * Deletes the service entry, associated time sheet, service subcategory, staff assignments, and extra service details.
     *
     * @return void
     */
    public function bp_delete_service()
    {
        global $wpdb;
        $delete_service = $wpdb->prefix . self::$dp_prefix . 'services';
        $delete_staff_assign_service = $wpdb->prefix . self::$dp_prefix . 'staff_assign_service';
        $id = sanitize_text_field(wp_unslash(isset($_REQUEST["id"]) ? $_REQUEST["id"] : ""));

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

        $wpdb->delete($delete_service, array(
            'service_id' => $id
        ));

        $wpdb->delete($delete_staff_assign_service, array(
            'service_get_id' => $id
        ));

        $response = [
            'status' => htmlspecialchars('success'),
            'message' => htmlspecialchars('Service Deleted Successfully')
        ];
        echo wp_json_encode($response);;
        exit;
    }
    /**
     * Updates a service in the system based on the provided data.
     * Retrieves service details from the form fields and updates them in the database.
     * Handles features like updating subcategories, assigning staff, adding extras, and updating locations.
     * Supports plugins for deposit payments and service scheduling.
     *
     * @return stdClass Contains detailed information about the updated service including staff assignments, extra service details, and time sheet data.
     */
    public static function bp_update_service()
    {
        $serviceUpdate = new stdClass();
        global $wpdb;
        $get_subcategory = $wpdb->prefix . self::$dp_prefix . 'subcategory';
        self::$b_default_staff_img  =  plugin_dir_url(__FILE__) . 'images/staff-icon.jpg';
        $id = isset($_REQUEST['id']) ? intval($_REQUEST['id']) : 0;
        self::$get_service_data = $wpdb->get_results($wpdb->prepare(
            "SELECT service_id, service_icon, service_name, category_get_id, service_cost, service_duration, service_duration_type, wc_id, status FROM {$wpdb->prefix}bookingor_services WHERE service_id = %d",
            $id,

        ));

        self::$get_staff_in_service = $wpdb->get_results($wpdb->prepare("SELECT assign_id, staff_get_id, service_get_id, staff_price FROM {$wpdb->prefix}bookingor_staff_assign_service WHERE service_get_id = %d", $id));
        self::$get_location_service = $wpdb->get_results($wpdb->prepare("SELECT location_assign_id, location_get_id, service_get_id FROM {$wpdb->prefix}bookingor_location_assign_service WHERE service_get_id = %d", $id));


        $serviceUpdate->servicesDetails = self::$get_service_data;
        $serviceUpdate->staffDetails = self::$get_staff_in_service;
        $serviceUpdate->locationDetails = self::$get_location_service;
        return $serviceUpdate;
    }
    /**
     * Retrieves a list of categories from the database that are active and have associated services.
     * This function is used to populate the category dropdown in the service creation and editing forms.
     * The function returns an array of categories with their details, including the category ID, icon, category name, and status.
     *
     * @return array An array of category details
     */
    public static function bp_get_category_for_services()
    {
        global $wpdb;
        return self::$gets_category = $wpdb->get_results($wpdb->prepare("SELECT category_id, icon, category_name, status FROM {$wpdb->prefix}bookingor_categories WHERE status = %d", 1));
    }
}
