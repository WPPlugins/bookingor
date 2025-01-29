<?php
if (! defined('ABSPATH')) exit; // Exit if accessed directly
class BK_NGOR_serviceController_front
{
	public static $f_extra;
	public static $f_service_all;
	public static $f_service_woocommcerce;
	public static $dp_prefix = "bookingor_";

	/**
	 * Retrieves the list of services including their details like ID, name, icon, duration, cost, capacity, tax, padding before, recurring status, recurring type, and padding after.
	 * 
	 * @param int $service_get_id The ID of the service to retrieve if provided.
	 * @param int $category_get_id The ID of the category to retrieve if provided.
	 * @return array|null An array of services or null if no data is found.
	 */
	public static function bp_front_services_view($service_get_id = null, $category_get_id = null)
	{
		global $wpdb;
		$category = $wpdb->prefix . self::$dp_prefix . 'categories';
		$service = $wpdb->prefix . self::$dp_prefix . 'services';
		$location = $wpdb->prefix . self::$dp_prefix . 'location';
		$location_assign = $wpdb->prefix . self::$dp_prefix . 'location_assign_service';
		$staff_assign = $wpdb->prefix . self::$dp_prefix . 'staff_assign_service';
		$service_id = $service_get_id;
		$category_id = $category_get_id;
		if (is_plugin_active("bookingor-subcategory-addon/bookingor-subcategory-addon.php")) {
			require_once(ABSPATH . 'wp-content/plugins/bookingor-subcategory-addon/admin/include/subcategory/subcategory-control.php');
			return self::$f_service_all = 	subcategory_service_front_controller::subcategory_service_front();
		} else {
			if (!empty($service_get_id)) {
				if (!empty($location_assign)) {
					return self::$f_service_all = $wpdb->get_results(
						$wpdb->prepare(
							"SELECT 
					DISTINCT s.service_id, 
					la.service_get_id AS service_get_id_location, 
					la.location_get_id, 
					l.location_address,
					s.service_icon, 
					sa.staff_get_id, 
					s.service_name, 
					s.category_get_id, 
					s.service_cost, 
					s.service_duration,
					
					GROUP_CONCAT(DISTINCT la.location_get_id) AS location_get_id
				FROM 
					%1\$s s 
				LEFT JOIN 
					%2\$s la ON s.service_id = la.service_get_id 
				LEFT JOIN 
					%3\$s sa ON s.service_id = sa.service_get_id 
				LEFT JOIN 
					%4\$s l ON l.location_id = la.location_get_id 
				WHERE 
					s.status = 1 and s.service_id = $service_id
				GROUP BY 
					s.service_id = $service_id",
							$service,
							$location_assign,
							$staff_assign,
							$location
						)
					);
				}
			}
			if (!empty($category_get_id && get_option("bookingor_settings_staff_active") === "off") && get_option("bookingor_settings_location_active") === "off") {
				if (!empty($location_assign)) {
					return self::$f_service_all = $wpdb->get_results(
						$wpdb->prepare(
							"SELECT 
					DISTINCT s.category_get_id, 
					s.service_icon, 
					s.service_name, 
					s.category_get_id, 
					s.service_cost, 
					s.service_duration
				FROM 
					%1\$s s 
				WHERE 
					s.status = 1 and s.category_get_id = $category_id
				GROUP BY 
					s.service_id = $category_id",
							$service
						)
					);
				}
			}
			if (!empty($category_get_id)) {
				if (!empty($location_assign)) {
					return self::$f_service_all = $wpdb->get_results(
						$wpdb->prepare(
							"SELECT 
					DISTINCT s.category_get_id, 
					la.service_get_id AS service_get_id_location, 
					 
					la.location_get_id, 
					l.location_address, 
					s.service_icon, 
					sa.staff_get_id, 
					s.service_name, 
					s.category_get_id, 
					s.service_cost, 
					s.service_duration
				FROM 
					%1\$s s 
				LEFT JOIN 
					%2\$s la ON s.service_id = la.service_get_id 
				LEFT JOIN 
					%3\$s sa ON s.service_id = sa.service_get_id 
				LEFT JOIN 
					%4\$s l ON l.location_id = la.location_get_id 
				WHERE 
					s.status = 1 and s.category_get_id = %d, 
				GROUP BY 
					s.service_id = %d",
							$category_id,
							$category_id,
							$service,
							$location_assign,
							$staff_assign,
							$location
						)
					);
				}
			}
			if (get_option("bookingor_settings_woocommcerce_payment_active") === "on") {
				self::$f_service_all = [];

				$wc_products = BK_NGOR_wooCommercePayment_Service::get_all_wooCommerce_products();
				$results = $wpdb->get_results(
					$wpdb->prepare("SELECT DISTINCT 
						s.service_id, 
						la.service_get_id AS service_get_id_location, 
						la.location_get_id, 
						l.location_address,
						s.service_icon, 
						sa.staff_get_id, 
						s.service_name, 
						s.category_get_id, 
						c.category_name, 
						s.service_cost,
						 
						s.wc_id, 
						s.service_duration, 
						GROUP_CONCAT(DISTINCT la.location_get_id) AS location_get_id
					FROM 
						{$wpdb->prefix}bookingor_services s 
					LEFT JOIN 
					  {$wpdb->prefix}bookingor_location_assign_service la ON s.service_id = la.service_get_id 
					LEFT JOIN 
						{$wpdb->prefix}bookingor_staff_assign_service sa ON s.service_id = sa.service_get_id 
					LEFT JOIN 
						{$wpdb->prefix}bookingor_location l ON l.location_id = la.location_get_id 
					LEFT JOIN 
						{$wpdb->prefix}bookingor_categories  c ON s.category_get_id = c.category_id 
					WHERE 
						s.status = 1
						And s.wc_id > 0
					GROUP BY
						s.wc_id
				")
				);
				self::$f_service_all[] = array_merge((array) $results, $wc_products);
				$flattenedData = array_map(function ($item) {
					return (array) $item;
				}, self::$f_service_all[0]);
				$mergedData = array();

				foreach ($flattenedData as $item) {
					if (isset($item['wc_id'])) {
						foreach ($flattenedData as $product) {
							if (isset($product['id']) && $item['wc_id'] == $product['id']) {
								$mergedData[] = array_merge($item, $product);
							}
						}
					}
				}
				return $mergedData;
			}
			if (!empty($location_assign)) {
				return self::$f_service_all = $wpdb->get_results(
					$wpdb->prepare(
						"SELECT DISTINCT 
					  s.service_id, 
					  la.location_get_id, 
					  la.location_get_id, 
					  l.location_address,
					  s.service_icon, 
					  sa.staff_get_id, 
					  s.service_name, 
					  s.category_get_id, 
					  c.category_name, 
					  s.service_cost, 
					  s.service_duration,
					  
					  GROUP_CONCAT(DISTINCT la.location_get_id) AS location_get_id
					FROM 
					  %1\$s s 
					LEFT JOIN 
					  %2\$s la ON s.service_id = la.service_get_id 
					LEFT JOIN 
					  %3\$s sa ON s.service_id = sa.service_get_id 
					LEFT JOIN 
					  %4\$s l ON l.location_id = la.location_get_id 
					LEFT JOIN 
					  %5\$s c ON s.category_get_id = c.category_id 
					WHERE 
					  s.status = 1 
					GROUP BY 
					  s.service_id",
						$service,
						$location_assign,
						$staff_assign,
						$location,
						$category
					)
				);
			} else {
				return self::$f_service_all = $wpdb->get_results(
					$wpdb->prepare(
						"SELECT 
							  s.service_id, 
							  s.service_icon, 
							   
							  s.service_name, 
							  s.category_get_id, 
							  s.service_cost, 
							  s.service_duration,
							   
							  la.location_get_id, 
							   
							   
							   
							   
							  s.padding_after 
							FROM 
							  %1\$s s 
							LEFT JOIN 
							  %2\$s la ON s.service_id = la.service_get_id 
							WHERE 
							  s.status = 1",
						$service,
						$location_assign
					)
				);
			}
		}
		$serviceAll = [];
		foreach (self::$f_service_all as $key => $value) {
			$serviceAll[] = array(
				'service_id' => $value->service_id,
				'service_name' => $value->service_name,
				'service_icon' => $value->service_icon,
				'service_duration' => $value->service_duration
			);
		}
	}

	/**
	 * Get all services to display on frontend with their details.
	 *
	 * @return void
	 */
	public static function bp_front_services_data()
	{
		global $wpdb;
		$service = $wpdb->prefix . self::$dp_prefix . 'services';
		$default_img =     plugin_dir_url(__DIR__) . '../images/serv-image.jpg';
		// phpcs:disable WordPress.Security.NonceVerification.Recommended -- Verified elsewhere.
		// phpcs:disable WordPress.Security.NonceVerification.Missing -- Verified elsewhere.
		$service_get_id = isset($_REQUEST['service_get_id']) ? intval($_REQUEST['service_get_id']) : 0;
		self::$f_service_all = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT 
			  service_id, 
			  service_icon, 
			  service_name, 
			  category_get_id, 
			  service_cost,
			  service_duration_type, 
			  service_duration, 
			  wc_id
			FROM 
			  {$wpdb->prefix}bookingor_services 
			WHERE 
			  status = 1 
			  AND service_id = %d",
				$service_get_id
			)
		);
		$serviceAll = [];
		foreach (self::$f_service_all as $key => $value) {
			$icon = $value->service_icon ? wp_get_attachment_url($value->service_icon) : $default_img;
			$serviceAll[] = array(
				'category_get_id' => $value->category_get_id,
				'service_id' => $value->service_id,
				'service_name' => $value->service_name,
				'service_icon' => $icon,
				'service_duration_type' => $value->service_duration_type,
				'service_cost' => $value->service_cost,
				'service_duration' => $value->service_duration,
				'wc_id' => $value->wc_id,

			);
		}
		echo wp_json_encode($serviceAll);
		die();
	}

	/**
	 * bp_front_services_data_by_id_shortcode
	 *
	 * Get services data by id to use in shortcode
	 *
	 * @since 1.0.0
	 */
	public static function bp_front_services_data_by_id_shortcode()
	{
		global $wpdb;
		$service = $wpdb->prefix . self::$dp_prefix . 'services';
		$default_img =     plugin_dir_url(__DIR__) . '../images/serv-image.jpg';
		$service_get_id = isset($_REQUEST['shortcode_service_id']) ? intval($_REQUEST['shortcode_service_id']) : 0;
		self::$f_service_all = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT 
			  service_id, 
			  service_icon, 
			  service_name, 
			  category_get_id, 
			  service_cost, 
			  service_deposit, 
			  service_deposit_type, 
			  service_duration
			FROM 
			  {$wpdb->prefix}bookingor_services 
			WHERE 
			  status = 1 
			  AND service_id = %d",
				$service_get_id
			)
		);
		$serviceAll = [];
		foreach (self::$f_service_all as $key => $value) {
			$icon = $value->service_icon ? wp_get_attachment_url($value->service_icon) : $default_img;
			$serviceAll[] = array(
				'category_get_id' => $value->category_get_id,
				'service_id' => $value->service_id,
				'service_name' => $value->service_name,
				'service_icon' => $icon,
				'service_cost' => $value->service_cost,
				'service_duration' => $value->service_duration
			);
		}
		echo wp_json_encode($serviceAll);
		die();
	}

	/**
	 * Get all extras for a given service ID
	 *
	 * @return void
	 */
	public static function  bp_front_extra_data()
	{
		global $wpdb;
		$extra = $wpdb->prefix . self::$dp_prefix . 'extra';
		$service_get_id = isset($_REQUEST['service_get_id']) ? intval($_REQUEST['service_get_id']) : 0;
		self::$f_extra = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT extra_id, service_get_id, extra_name, extra_duration, extra_duration_type, extra_max_qty, extra_price 
				 FROM {$wpdb->prefix}bookingor_extra 
				 WHERE service_get_id = %d",
				$service_get_id
			)
		);
		$extraAll = [];
		foreach (self::$f_extra as $key => $value) {
			$extraAll[] = array(
				'extra_id' => $value->extra_id,
				'service_get_id' => $value->service_get_id,
				'extra_name' => $value->extra_name,
				'extra_duration' => $value->extra_duration,
				'extra_duration_type' => $value->extra_duration_type,
				'extra_max_qty' => $value->extra_max_qty,
				'extra_price' => $value->extra_price
			);
		}
		echo wp_json_encode($extraAll);
		die();
	}

	/**
	 * Retrieves all extras, and caches them in self::$f_extra.
	 *
	 * @since 1.0.0
	 */
	public static function bp_front_extra_view()
	{
		global $wpdb;
		$extra = $wpdb->prefix . self::$dp_prefix . 'extra';
		if (empty(self::$f_extra)) {
			self::$f_extra = $wpdb->get_results($wpdb->prepare("SELECT extra_id, service_get_id, extra_name, extra_duration, extra_duration_type, extra_max_qty, extra_price FROM %1\$s ", $extra));
		}
	}
}
