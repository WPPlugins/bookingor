<?php

/**
 * The file that defines the core plugin class
 *
 * A class definition that includes attributes and functions used across both the
 * public-facing side of the site and the admin area.
 *
 * @link       The Creative Next
 * @since      1.0.0
 *
 * @package    Bookingor
 * @subpackage Bookingor/includes
 */
/**
 * The core plugin class.
 *
 * This is used to define internationalization, admin-specific hooks, and
 * public-facing site hooks.
 *
 * Also maintains the unique identifier of this plugin as well as the current
 * version of the plugin.
 *
 * @since      1.0.0
 * @package    Bookingor
 * @subpackage Bookingor/includes
 * @author     Bookingor.com
 */
class Bookingor
{
	/**
	 * The loader that's responsible for maintaining and registering all hooks that power
	 * the plugin.
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var      Bookingor_Loader    $loader    Maintains and registers all hooks for the plugin.
	 */
	protected $loader;
	/**
	 * The unique identifier of this plugin.
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var      string    $plugin_name    The string used to uniquely identify this plugin.
	 */
	protected $plugin_name;
	/**
	 * The current version of the plugin.
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var      string    $version    The current version of the plugin.
	 */
	protected $version;
	/**
	 * Define the core functionality of the plugin.
	 *
	 * Set the plugin name and the plugin version that can be used throughout the plugin.
	 * Load the dependencies, define the locale, and set the hooks for the admin area and
	 * the public-facing side of the site.
	 *
	 * @since    1.0.0
	 */
	public function __construct()
	{
		if (defined('BOOKINGOR_VERSION')) {
			$this->version = BOOKINGOR_VERSION;
		} else {
			$this->version = '1.0.0';
		}
		$this->plugin_name = 'bookingor';
		$this->load_dependencies();
		$this->set_locale();
		$this->define_admin_hooks();
		$this->define_public_hooks();
	}
	/**
	 *
	 * Create an instance of the loader which will be used to register the hooks
	 * with WordPress.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function load_dependencies()
	{
		require_once plugin_dir_path(dirname(__FILE__)) . 'includes/class-bookingor-escape.php';
		/**
		 * The class responsible for orchestrating the actions and filters of the
		 * core plugin.
		 */
		require_once plugin_dir_path(dirname(__FILE__)) . 'includes/class-bookingor-loader.php';
		/**
		 * The class responsible for defining internationalization functionality
		 * of the plugin.
		 */
		require_once plugin_dir_path(dirname(__FILE__)) . 'includes/class-bookingor-i18n.php';
		/**
		 * The class responsible for defining all actions that occur in the admin area.
		 */
		require_once plugin_dir_path(dirname(__FILE__)) . 'admin/class-bookingor-admin.php';
		/**
		 * The class responsible for defining all actions that occur in the admin area for category.
		 */
		require_once plugin_dir_path(dirname(__FILE__)) . 'admin/include/category/category-control.php';
		/**
		 * The class responsible for defining  actions that occur in the admin area for services.
		 */
		require_once plugin_dir_path(dirname(__FILE__)) . 'admin/include/services/service-control.php';
		/**
		 * The class responsible for defining  actions that occur in the admin area for staff.
		 */
		require_once plugin_dir_path(dirname(__FILE__)) . 'admin/include/staff/staff-control.php';
		/**
		 * The class responsible for defining  actions that occur in the admin area for location.
		 */
		require_once plugin_dir_path(dirname(__FILE__)) . 'admin/include/location/location-control.php';
		/**
		 * The class responsible for defining  actions that occur in the admin area for location.
		 */
		require_once plugin_dir_path(dirname(__FILE__)) . 'admin/include/payment/payment-control.php';
		/**
		 * The class responsible for defining  actions that occur in the admin area for bookings.
		 */
		require_once plugin_dir_path(dirname(__FILE__)) . 'admin/include/booking/booking-control.php';
		/**
		 * The class responsible for defining  actions that occur in the admin area for bookings.
		 */
		require_once plugin_dir_path(dirname(__FILE__)) . 'admin/include/customer/customer-control.php';
		/**
		 * The class responsible for defining  actions that occur in the admin area for send notifications and change log.
		 */
		require_once plugin_dir_path(dirname(__FILE__)) . 'admin/include/notification/notification-control.php';
		/**
		 * The class responsible for defining  actions that occur in the admin area for settings and change log.
		 */
		require_once plugin_dir_path(dirname(__FILE__)) . 'admin/include/settings/setting-control.php';
		/**
		 * The class responsible for defining  actions that occur in the admin area for settings and change log.
		 */
		require_once plugin_dir_path(dirname(__FILE__)) . 'admin/include/profile/business-profile-control.php';
		/**
		 * The class responsible for defining  actions that occur in the admin area for dashboard.
		 */
		require_once plugin_dir_path(dirname(__FILE__)) . 'admin/include/dashboard/dashboard-control.php';

		/**
		 * The class responsible for defining  actions that occur in the admin area for dashboard.
		 */
		require_once plugin_dir_path(dirname(__FILE__)) . 'admin/include/templates/templates-control.php';
		/* ==================================================
		 * Public classes add
		 ================================================ */
		/**
		 * The class responsible for defining all actions that occur in the public-facing
		 * side of the site.
		 */
		require_once plugin_dir_path(dirname(__FILE__)) . 'public/class-bookingor-public.php';
		/**
		 * The class responsible for defining category actions that occur in the public-facing
		 * side of the site.
		 */
		require_once plugin_dir_path(dirname(__FILE__)) . 'public/include/category/category-control.php';
		/**
		 * The class responsible for defining service actions that occur in the public-facing
		 * side of the site.
		 */
		require_once plugin_dir_path(dirname(__FILE__)) . 'public/include/service/service-control.php';
		/**
		 * The class responsible for defining staff actions that occur in the public-facing
		 * side of the site.
		 */
		require_once plugin_dir_path(dirname(__FILE__)) . 'public/include/staff/staff-control.php';
		/**
		 * The class responsible for defining time sheet actions that occur in the public-facing
		 * side of the site.
		 */
		require_once plugin_dir_path(dirname(__FILE__)) . 'public/include/timesheet/timesheet-control.php';
		/**
		 * The class responsible for defining location actions that occur in the public-facing
		 * side of the site.
		 */
		require_once plugin_dir_path(dirname(__FILE__)) . 'public/include/location/location-control.php';
		/**
		 * The class responsible for defining customer actions that occur in the public-facing
		 * side of the site.
		 */
		require_once plugin_dir_path(dirname(__FILE__)) . 'public/include/customer/customer-control.php';
		/**
		 * The class responsible for defining Booking status and actions that occur in the public-facing
		 * side of the site.
		 */
		require_once plugin_dir_path(dirname(__FILE__)) . 'public/include/booking/booking-control.php';
		/**
		 * The class responsible for defining Booking confirmation and actions that occur in the public-facing
		 * side of the site.
		 */
		require_once plugin_dir_path(dirname(__FILE__)) . 'public/include/service/service-booking.php';
		/**
		 * The class responsible for defining Booking confirmation and actions that occur in the public-facing
		 * side of the site.
		 */
		require_once plugin_dir_path(dirname(__FILE__)) . 'public/include/woocommerce/woocommerce-payment-control.php';
		$this->loader = new Bookingor_Loader();
	}
	/**
	 *
	 * Uses the Bookingor_i18n class in order to set the domain and to register the hook
	 * with WordPress.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function set_locale()
	{
		$plugin_i18n = new Bookingor_i18n();
		$this->loader->add_action('plugins_loaded', $plugin_i18n, 'load_plugin_textdomain');
	}
	/**
	 * Register all of the hooks related to the admin area functionality
	 * of the plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function define_admin_hooks()
	{
		if (is_admin()) {
			$plugin_admin = new Bookingor_Admin($this->get_plugin_name(), $this->get_version());
			$plugin_admin_category = new BK_NGOR_categoryController($this->get_plugin_name(), $this->get_version());
			$plugin_admin_services = new BK_NGOR_serviceController($this->get_plugin_name(), $this->get_version());
			$plugin_admin_staff = new BK_NGOR_staffController($this->get_plugin_name(), $this->get_version());
			$plugin_admin_location = new BK_NGOR_locationController($this->get_plugin_name(), $this->get_version());
			$plugin_admin_payment = new BK_NGOR_paymentController($this->get_plugin_name(), $this->get_version());
			$plugin_admin_booking = new BK_NGOR_bookingController($this->get_plugin_name(), $this->get_version());
			$plugin_admin_customer = new BK_NGOR_customerController($this->get_plugin_name(), $this->get_version());
			$plugin_admin_settings = new settingsController($this->get_plugin_name(), $this->get_version());
			$plugin_admin_profile = new businessProfileController($this->get_plugin_name(), $this->get_version());
			$plugin_admin_notification = new BK_NGOR_notificationController($this->get_plugin_name(), $this->get_version());
			$plugin_admin_dashboard = new BK_NGOR_dashboardController($this->get_plugin_name(), $this->get_version());
			$plugin_admin_templates = new BK_NGOR_templatesController();
			$this->loader->add_action('admin_enqueue_scripts', $plugin_admin, 'enqueue_styles');
			$this->loader->add_action('admin_enqueue_scripts', $plugin_admin, 'enqueue_scripts');
			$this->loader->add_action('admin_menu', $plugin_admin, 'add_admin_pages');
			$this->loader->add_action('admin_init', $plugin_admin, 'default_image');
			// dashbaord
			$this->loader->add_action('admin_init', $plugin_admin_dashboard, 'bookingor_total_booking');
			$this->loader->add_action('wp_ajax_bookingor_weekly_chart', $plugin_admin_dashboard, 'bookingor_weekly_chart');
			//category
			$this->loader->add_action('admin_init', $plugin_admin_category, 'bp_category_view');
			$this->loader->add_action('wp_ajax_bp_add_category', $plugin_admin_category, 'bp_add_category');
			$this->loader->add_action('wp_ajax_bp_get_category', $plugin_admin_category, 'bp_get_category');
			$this->loader->add_action('wp_ajax_bp_update_category', $plugin_admin_category, 'bp_update_category');
			$this->loader->add_action('wp_ajax_bp_delete_category', $plugin_admin_category, 'bp_delete_category');
			$this->loader->add_action('admin_post_bp_category_view', $plugin_admin_category, 'bp_category_view');
			$this->loader->add_action('wp_ajax_bp_add_boooking_buttons', $plugin_admin, 'bp_add_boooking_buttons');
			// services ========================================
			$this->loader->add_action('init', $plugin_admin_services, 'count_limit');
			$this->loader->add_action('wp_ajax_bp_add_service', $plugin_admin_services, 'bp_add_service');
			$this->loader->add_action('wp_ajax_bp_delete_service', $plugin_admin_services, 'bp_delete_service');
			$this->loader->add_action('admin_init', $plugin_admin_services, 'bp_update_service');
			$this->loader->add_action('admin_init', $plugin_admin_services, 'bp_view_service');
			$this->loader->add_action('wp_ajax_bp_service_update', $plugin_admin_services, 'bp_service_update');
			$this->loader->add_action('admin_init', $plugin_admin_services, 'bp_get_category_for_services');
			$this->loader->add_action('wp_ajax_bp_add_extra', $plugin_admin, 'bp_add_extra');
			$this->loader->add_action('admin_post_bp_view_service', $plugin_admin_services, 'bp_view_service');
			$this->loader->add_action('wp_ajax_bp_add_timesheet', $plugin_admin_services, 'bp_add_service');
			$this->loader->add_action('wp_ajax_bp_get_subcategory_for_services', $plugin_admin_services, 'bp_get_subcategory_for_services');
			//settings================================
			$this->loader->add_action('wp_ajax_bp_settings_update', $plugin_admin_settings, 'bp_settings_update');
			$this->loader->add_action('wp_ajax_bp_settings_email_test', $plugin_admin_settings, 'bp_settings_email_test');
			$this->loader->add_action('admin_init', $plugin_admin_settings, 'Adds_Options');
			$this->loader->add_action('wp_ajax_myaction', $plugin_admin, 'so_wp_ajax_function');
			$this->loader->add_action('wp_ajax_nopriv_myaction', $plugin_admin, 'so_wp_ajax_function');
			// profile
			$this->loader->add_action('admin_init', $plugin_admin_profile, 'profile_adds_Options');
			$this->loader->add_action('wp_ajax_profile_update_Options', $plugin_admin_profile, 'profile_update_Options');
			//staff======================================
			$this->loader->add_action('wp_ajax_bp_add_staff', $plugin_admin_staff, 'bp_add_staff');
			$this->loader->add_action('wp_ajax_bp_staff_update', $plugin_admin_staff, 'bp_staff_update');
			$this->loader->add_action('wp_ajax_bp_delete_staff', $plugin_admin_staff, 'bp_delete_staff');
			$this->loader->add_action('admin_init', $plugin_admin_staff, 'bp_view_staff');
			$this->loader->add_action('admin_init', $plugin_admin_staff, 'bp_get_staff_data');
			$this->loader->add_action('admin_init', $plugin_admin_staff, 'bp_get_location_fr_staff');
			//location
			$this->loader->add_action('wp_ajax_bp_add_location', $plugin_admin_location, 'bp_add_location');
			$this->loader->add_action('wp_ajax_bp_update_location', $plugin_admin_location, 'bp_update_location');
			$this->loader->add_action('admin_init', $plugin_admin_location, 'bp_get_location_view');
			$this->loader->add_action('wp_ajax_bp_delete_location', $plugin_admin_location, 'bp_delete_location');
			$this->loader->add_action('wp_ajax_bp_get_location', $plugin_admin_location, 'bp_get_location');
			// customer order
			$this->loader->add_action('admin_init', $plugin_admin_booking, 'bp_booking_order');
			$this->loader->add_action('wp_ajax_change_booking_status', $plugin_admin_booking, 'change_booking_status');
			//Customer Admin
			$this->loader->add_action('admin_init', $plugin_admin_customer, 'bp_get_customer_view');
			$this->loader->add_action('wp_ajax_customer_delete', $plugin_admin_customer, 'customer_delete');
			// admin settings
			// notification
			$this->loader->add_action('admin_init', $plugin_admin_notification, 'bp_get_emails_all');
			$this->loader->add_action('wp_ajax_bp_notification_email_update', $plugin_admin_notification, 'bp_notification_email_update');
			// payment
			$this->loader->add_action('wp_ajax_change_pay_status', $plugin_admin_payment, 'change_pay_status');
			$this->loader->add_action('wp_ajax_update_paid_n_pay_status', $plugin_admin_payment, 'update_paid_n_pay_status');
			$this->loader->add_action('wp_ajax_update_paid_amount', $plugin_admin_payment, 'update_paid_amount');
			$this->loader->add_action('admin_init', $plugin_admin_payment, 'customer_payment_view');
			// booking
			// google Calendar
			//full calender show_events_full_calender
			$this->loader->add_action('wp_ajax_show_events_full_calender', $plugin_admin, 'show_events_full_calender');
			$this->loader->add_action('wp_ajax_nopriv_show_events_full_calender', $plugin_admin, 'show_events_full_calender');
			// get_last_booking_data
			//payment customer 

			// Templates
			$this->loader->add_action('wp_ajax_updates_design_templates', $plugin_admin_templates, 'updates_design_templates');
			$this->loader->add_action('wp_ajax_updates_design_templates', $plugin_admin_templates, 'updates_design_templates');
			$this->loader->add_action('wp_ajax_bp_settings_get_design_templates_data', $plugin_admin_templates, 'bp_settings_get_design_templates_data');
			$this->loader->add_action('wp_ajax_nopriv_bp_settings_get_design_templates_data', $plugin_admin_templates, 'bp_settings_get_design_templates_data');
		}
	}
	/**===============================================================================================================
	 * 
	 * Public folder action and ajax and more
	 * 
	 * ===============================================================================================================
	 */
	/**
	 * Register all of the hooks related to the public-facing functionality
	 * of the plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function define_public_hooks()
	{
		$plugin_public = new Bookingor_Public($this->get_plugin_name(), $this->get_version());
		$plugin_public_category = new BK_NGOR_CategoryController_front($this->get_plugin_name(), $this->get_version());
		$plugin_public_service = new BK_NGOR_serviceController_front($this->get_plugin_name(), $this->get_version());
		$plugin_public_staff = new BK_NGOR_staffController_front($this->get_plugin_name(), $this->get_version());
		$plugin_public_timesheet = new BK_NGOR_weeklyTimeSheet_front($this->get_plugin_name(), $this->get_version());
		$plugin_public_location = new BK_NGOR_locationController_front($this->get_plugin_name(), $this->get_version());
		$plugin_public_settings = new settingsController($this->get_plugin_name(), $this->get_version());
		$plugin_public_customer = new BK_NGOR_customerControllerFront($this->get_plugin_name(), $this->get_version());
		$plugin_public_booking = new BK_NGOR_bookingControllerFront($this->get_plugin_name(), $this->get_version());
		$plugin_public_booking_confirm_payment = new BK_NGOR_service_booking($this->get_plugin_name(), $this->get_version());
		$plugin_public_woo_commerce = new BK_NGOR_wooCommercePayment_Service($this->get_plugin_name(), $this->get_version());
		$this->loader->add_action('wp_enqueue_scripts', $plugin_public, 'enqueue_styles');
		$this->loader->add_action('wp_enqueue_scripts', $plugin_public, 'enqueue_scripts');
		// shortcodes
		$this->loader->add_shortcode('BOOKINGOR_DESIGN_1', $plugin_public, 'bp_booking_design_one');
		$this->loader->add_shortcode('BOOKINGOR_DESIGN_2', $plugin_public, 'bp_booking_design_two');
		$this->loader->add_shortcode('BOOKINGOR_DESIGN_3', $plugin_public, 'bp_booking_design_six'); // full location like opentable, location first page with map
		$this->loader->add_shortcode('BOOKINGOR_DESIGN_4', $plugin_public, 'bp_booking_design_seven'); // progress bar at bottom with single show 
		$this->loader->add_shortcode('BOOKINGOR_DESIGN_5', $plugin_public, 'bookingor_booking_widget'); // widget booking
		$this->loader->add_shortcode('BOOKINGOR_DESIGN_6', $plugin_public, 'bp_booking_design_four'); // calendly start employee or business  
		// admin panel
		// timesheet
		$this->loader->add_action('wp_ajax_bookingor_front_business_weekly_time_sheet', $plugin_public_timesheet, 'bookingor_front_business_weekly_time_sheet');
		$this->loader->add_action('wp_ajax_nopriv_bookingor_front_business_weekly_time_sheet', $plugin_public_timesheet, 'bookingor_front_business_weekly_time_sheet');
		// confirm booking
		$this->loader->add_action('wp_ajax_bp_confirm_booking', $plugin_public_booking_confirm_payment, 'bp_confirm_booking');
		$this->loader->add_action('wp_ajax_nopriv_bp_confirm_booking', $plugin_public_booking_confirm_payment, 'bp_confirm_booking');
		// service
		$this->loader->add_action('wp_ajax_bp_front_services_data', $plugin_public_service, 'bp_front_services_data');
		$this->loader->add_action('wp_ajax_nopriv_bp_front_services_data', $plugin_public_service, 'bp_front_services_data');
		$this->loader->add_action('wp_ajax_bp_front_services_data_w_location', $plugin_public_service, 'bp_front_services_data_w_location');
		$this->loader->add_action('wp_ajax_nopriv_bp_front_services_data_w_location', $plugin_public_service, 'bp_front_services_data_w_location');
		// category
		$this->loader->add_action('init', $plugin_public_category, 'bp_font_category_view');
		$this->loader->add_action('init', $plugin_public_category, 'bp_font_widget_category_view');
		$this->loader->add_action('wp_ajax_bp_front_get_subcategory_ajx', $plugin_public, 'bp_front_get_subcategory_ajx');
		$this->loader->add_action('wp_ajax_nopriv_bp_front_get_subcategory_ajx', $plugin_public, 'bp_front_get_subcategory_ajx');
		// staff
		$this->loader->add_action('init', $plugin_public_staff, 'bp_front_staff_view');
		$this->loader->add_action('wp_ajax_bp_front_staff_assigns', $plugin_public_staff, 'bp_front_staff_assigns');
		$this->loader->add_action('wp_ajax_nopriv_bp_front_staff_assigns', $plugin_public_staff, 'bp_front_staff_assigns');
		$this->loader->add_action('wp_ajax_bp_front_get_staff_ajx', $plugin_public_staff, 'bp_front_get_staff_ajx');
		$this->loader->add_action('wp_ajax_nopriv_bp_front_get_staff_ajx', $plugin_public_staff, 'bp_front_get_staff_ajx');
		$this->loader->add_action('wp_ajax_bp_get_staff_email', $plugin_public_staff, 'bp_get_staff_email');
		$this->loader->add_action('wp_ajax_nopriv_bp_get_staff_email', $plugin_public_staff, 'bp_get_staff_email');

		// booking
		$this->loader->add_action('wp_ajax_change_booking_status', $plugin_public_booking, 'change_booking_status');
		// location front_get_location
		$this->loader->add_action('init', $plugin_public_location, 'bp_front_location_view'); // service_staff_location_assign_maps
		$this->loader->add_action('init', $plugin_public_location, 'service_location_assign');
		$this->loader->add_action('init', $plugin_public_location, 'location_all_services');
		$this->loader->add_action('wp_ajax_front_get_location', $plugin_public_location, 'front_get_location');
		$this->loader->add_action('wp_ajax_nopriv_front_get_location', $plugin_public_location, 'front_get_location');
		$this->loader->add_action('wp_ajax_service_staff_location_assign_maps', $plugin_public_location, 'service_staff_location_assign_maps');
		$this->loader->add_action('wp_ajax_nopriv_service_staff_location_assign_maps', $plugin_public_location, 'service_staff_location_assign_maps');
		$this->loader->add_action('wp_ajax_service_location_assign_with_id', $plugin_public_location, 'service_location_assign_with_id');
		$this->loader->add_action('wp_ajax_nopriv_service_location_assign_with_id', $plugin_public_location, 'service_location_assign_with_id');
		// get Settings Data
		$this->loader->add_action('wp_ajax_bp_settings_get_data', $plugin_public_settings, 'bp_settings_get_data');
		$this->loader->add_action('wp_ajax_nopriv_bp_settings_get_data', $plugin_public_settings, 'bp_settings_get_data');
		// customer 
		$this->loader->add_action('wp_ajax_validateCustomerForm', $plugin_public_customer, 'validateCustomerForm');
		$this->loader->add_action('wp_ajax_nopriv_validateCustomerForm', $plugin_public_customer, 'validateCustomerForm');
		// woocommerce bookingor_wc_cart_page
		$this->loader->add_action('init', $plugin_public_woo_commerce, 'get_all_wooCommerce_products');
		$this->loader->add_action('init', $plugin_public_woo_commerce, 'get_all_wooCoomerce_Product_front');
		$this->loader->add_action('wp_ajax_bookingor_wc_cart_page', $plugin_public_woo_commerce, 'bookingor_wc_cart_page');
		$this->loader->add_action('wp_ajax_nopriv_bookingor_wc_cart_page', $plugin_public_woo_commerce, 'bookingor_wc_cart_page');
		$this->loader->add_action('wp_ajax_bookingor_wc_created', $plugin_public_woo_commerce, 'bookingor_wc_created');
		$this->loader->add_action('wp_ajax_nopriv_bookingor_wc_created', $plugin_public_woo_commerce, 'bookingor_wc_created');
		$this->loader->add_action('woocommerce_thankyou', $plugin_public_woo_commerce, 'bookingor_wc_created');
	}
	/**
	 * Run the loader to execute all of the hooks with WordPress.
	 *
	 * @since    1.0.0
	 */
	public function run()
	{
		$this->loader->run();
	}
	/**
	 * The name of the plugin used to uniquely identify it within the context of
	 * WordPress and to define internationalization functionality.
	 *
	 * @since     1.0.0
	 * @return    string    The name of the plugin.
	 */
	public function get_plugin_name()
	{
		return $this->plugin_name;
	}
	/**
	 * The reference to the class that orchestrates the hooks with the plugin.
	 *
	 * @since     1.0.0
	 * @return    Bookingor_Loader    Orchestrates the hooks of the plugin.
	 */
	public function get_loader()
	{
		return $this->loader;
	}
	/**
	 * Retrieve the version number of the plugin.
	 *
	 * @since     1.0.0
	 * @return    string    The version number of the plugin.
	 */
	public function get_version()
	{
		return $this->version;
	}
}
