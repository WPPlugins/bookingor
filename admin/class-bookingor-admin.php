<?php
// Exit if accessed directly
if (! defined('ABSPATH')) exit;

/**
 * The admin-specific functionality of the plugin.
 *
 * @link       The Creative Next
 * @since      1.0.0
 *
 * @package    Bookingor
 * @subpackage Bookingor/admin
 */
/**
 * The admin-specific functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @package    Bookingor
 * @subpackage Bookingor/admin
 * @author     Bookingor.com
 * 
 * 
 */

use Google\Service\Calendar\Event;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

include plugin_dir_path(__FILE__)  . '../vendor/autoload.php';
class Bookingor_Admin
{
	/**
	 * The ID of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $plugin_name    The ID of this plugin.
	 */
	private $plugin_name;
	/**
	 * The version of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $version    The current version of this plugin.
	 */
	/**
	 * The version number of the class.
	 *
	 * @since 1.0.0
	 * @access private
	 * @var string $version The version number of the class.
	 */
	private $version;

	/**
	 * The prefix used for data processing.
	 *
	 * @since 1.0.0
	 * @access public
	 * @var string $dp_prefix The prefix used for data processing.
	 */
	public static $dp_prefix = "bookingor_";

	/**
	 * The result of an operation or process.
	 *
	 * @since 1.0.0
	 * @access public
	 * @var mixed $result The result of an operation or process.
	 */
	public $result;

	/**
	 * The service button configuration.
	 *
	 * @since 1.0.0
	 * @access public
	 * @var mixed $service_button The service button configuration.
	 */
	public $service_button;

	/**
	 * The payment view configuration.
	 *
	 * @since 1.0.0
	 * @access public
	 * @var mixed $payment_view The payment view configuration.
	 */
	public $payment_view;



	/**
	 * The view icon configuration.
	 *
	 * @since 1.0.0
	 * @access public
	 * @var mixed $view_icon The view icon configuration.
	 */
	public $view_icon;

	/**
	 * The default image URL.
	 *
	 * @since 1.0.0
	 * @access public
	 * @var string $default_img The default image URL.
	 */
	public static $default_img;

	/**
	 * The admin customer view configuration.
	 *
	 * @since 1.0.0
	 * @access public
	 * @var mixed $admin_customer_view The admin customer view configuration.
	 */
	public $admin_customer_view;

	/**
	 * The default staff image URL.
	 *
	 * @since 1.0.0
	 * @access public
	 * @var string $b_default_staff_img The default staff image URL.
	 */
	public $b_default_staff_img;

	/**
	 * The default image URL.
	 *
	 * @since 1.0.0
	 * @access public
	 * @var string $b_default_img The default image URL.
	 */
	public $b_default_img;

	/**
	 * The configuration for getting all emails.
	 *
	 * @since 1.0.0
	 * @access public
	 * @var mixed $get_all_emails The configuration for getting all emails.
	 */
	public $get_all_emails;

	/**
	 * The business icon configuration.
	 *
	 * @since 1.0.0
	 * @access public
	 * @var mixed $business_icon The business icon configuration.
	 */
	public $business_icon;
	/**
	 * Initialize the class and set its properties.
	 *
	 * @since    1.0.0
	 * @param      string    $plugin_name       The name of this plugin.
	 * @param      string    $version    The version of this plugin.
	 */
	public function __construct($plugin_name, $version)
	{
		$this->plugin_name = $plugin_name;
		$this->version = $version;
	}
	/**
	 * Register the stylesheets for the admin area.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_styles()
	{
		/**
		 * This function is provided for demonstration purposes only.
		 *
		 * An instance of this class should be passed to the run() function
		 * defined in Bookingor_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The Bookingor_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */
		//toaster
		wp_enqueue_style($this->plugin_name . '-toastr', plugin_dir_url(dirname(__FILE__)) . 'includes/toastr/css/jquery.toast.min.css',  '1.0', 'all');
		wp_enqueue_style($this->plugin_name . '-bootstrap', plugin_dir_url(dirname(__FILE__)) . 'includes/bootstrap/bootstrap.min.css', '5.3.3', true);
		wp_enqueue_style($this->plugin_name, plugin_dir_url(__FILE__) . 'css/style.css', array(), $this->version, 'all');
		wp_enqueue_style($this->plugin_name . '-year-calender', plugin_dir_url(dirname(__FILE__)) . 'includes/year-calendar/css/js-year-calendar.min.css', '2.0', true);
		// data tables
		wp_enqueue_style($this->plugin_name . '-datatables', plugin_dir_url(dirname(__FILE__)) . 'includes/datatables/css/datatables.css', array(), '1.0', 'all');
		//select2
		wp_enqueue_style($this->plugin_name . '-select2', plugin_dir_url(dirname(__FILE__)) . 'includes/select2/css/select2.css', array(), '1.0', 'all');
		// time picker
		wp_enqueue_style($this->plugin_name . '-jquery-timepicker', plugin_dir_url(dirname(__FILE__)) . 'includes/jonthornton-jquery-timepicker/css/jquery.timepicker.css',  '1.0', 'all');
		// datepicker
		wp_enqueue_style($this->plugin_name . '-datepicker', plugin_dir_url(dirname(__FILE__)) . 'includes/datepicker/css/bootstrap-datepicker.css',  '1.0', 'all');
	}
	/**
	 * Register the JavaScript for the admin area.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_scripts()
	{
		/**
		 * This function is provided for demonstration purposes only.
		 *
		 * An instance of this class should be passed to the run() function
		 * defined in Bookingor_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The Bookingor_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */
		wp_enqueue_media();
		if (!did_action('wp_enqueue_media')) {
			wp_enqueue_media();
		}
		wp_enqueue_script($this->plugin_name . '-bootstrap-js', plugin_dir_url(dirname(__FILE__)) . 'includes/bootstrap/bootstrap.bundle.min.js', array('jquery'), '5.0.2', true);
		// select2
		wp_enqueue_script($this->plugin_name . '-select2', plugin_dir_url(dirname(__FILE__)) . 'includes/select2/js/select2.min.js', array('jquery'), '5.0.2', true);
		// data tables
		wp_enqueue_script($this->plugin_name . '-datatables', plugin_dir_url(dirname(__FILE__)) . 'includes/datatables/js/datatables.min.js', array(), '2.0.3', "all");
		wp_enqueue_script($this->plugin_name . '-adding-datatables', plugins_url('js/datatables.js', __FILE__), array('jquery'), '1.0.0', true);
		wp_enqueue_script($this->plugin_name . '-admin-clock-time', plugin_dir_url(dirname(__FILE__)) . 'includes/jonthornton-jquery-timepicker/js/jquery.timepicker.js', array(), '1.0.0', true);
		wp_enqueue_script($this->plugin_name . '-clock-timepicker', plugins_url('js/jquery-clock-timepicker.js', __FILE__), array(), '1.0.0', true);
		wp_enqueue_script('media-upload');
		wp_enqueue_script($this->plugin_name . '-wp-images', plugins_url('js/images/images.js', __FILE__), array('jquery'), $this->version, true);
		// letter avatar
		wp_enqueue_script($this->plugin_name . '-letter-avatr', plugin_dir_url(dirname(__FILE__)) . 'includes/letter-avatar/letter.js', array(), '1.0.0', true);
		wp_enqueue_script($this->plugin_name . '-validation', plugins_url('js/validation.js', __FILE__), array('jquery'), $this->version, true);
		wp_enqueue_script($this->plugin_name . '-integration', plugins_url('js/settings/integration.js', __FILE__), array('jquery'), $this->version, true);
		wp_enqueue_script($this->plugin_name . '-integration', plugins_url('js/settings/integration.js', __FILE__), array('jquery'), $this->version, true);
		wp_enqueue_script($this->plugin_name . '-full-calendar', plugins_url('js/full-calender/packages/core/index.global.js', __FILE__), array('jquery'), '6.10.0', true);
		wp_enqueue_script($this->plugin_name . '-full-calendar-day', plugins_url('js/full-calender/packages/daygrid/index.global.js', __FILE__), array('jquery'), '6.10.0', true);
		wp_enqueue_script($this->plugin_name . '-full-calendar-list', plugins_url('js/full-calender/packages/list/index.global.js', __FILE__), array('jquery'), '6.10.0', true);
		wp_enqueue_script($this->plugin_name . '-full-calendar-time-grid', plugins_url('js/full-calender/packages/timegrid/index.global.js', __FILE__), array('jquery'), '6.10.0', true);
		wp_enqueue_script($this->plugin_name . '-full-calendar-interaction', plugins_url('js/full-calender/packages/interaction/index.global.js', __FILE__), array('jquery'), '6.10.0', true);
		$ajax_nonce = wp_create_nonce('bookingor_ajax_nonce');
		wp_localize_script('jquery', 'TCN_BIND', array('GET_URL' => admin_url('admin-ajax.php'), 'nonce' => $ajax_nonce));
		// tostr
		wp_enqueue_script($this->plugin_name . '-toastr', plugin_dir_url(dirname(__FILE__)) . 'includes/toastr/js/jquery.toast.js', array(), '2.1.4', true);
		// datepicker
		wp_enqueue_script($this->plugin_name . '-datepicker', plugin_dir_url(dirname(__FILE__)) . 'includes/datepicker/js/bootstrap-datepicker.js', array(), '1.0.0', true);
	}
	/**
	 * Add admin menu pages
	 *
	 * @since 1.0.0
	 */

	function add_admin_pages()
	{


		add_menu_page($this->plugin_name, 'Bookingor', 'manage_options', $this->plugin_name, 								array($this, 'admin_booking_dashboard'), 'data:image/svg+xml;base64,' . base64_encode(Glue_add_on::$icon_svg), 50);
		add_submenu_page($this->plugin_name, 'Dashboard', 'Dashboard', 'manage_options', $this->plugin_name, 					array($this, 'admin_booking_dashboard'));
		add_submenu_page($this->plugin_name, 'Business Profile', 'Business Profile', 'manage_options', 'bookingor-profile', 	array($this, 'admin_booking_business_details'));
		add_submenu_page($this->plugin_name, 'Calendar', 'Calendar', 'manage_options', 'bookingor-calendar', 					array($this, 'admin_full_calender_detail'));
		add_submenu_page($this->plugin_name, 'Bookings', 'Bookings', 'manage_options', 'bookingor-appointment', 				array($this, 'admin_booking_detail'));
		add_submenu_page($this->plugin_name, 'Category', 'Category', 'manage_options', 'bookingor-category', 					array($this, 'admin_booking_category'));
		add_submenu_page($this->plugin_name, 'Services', 'Services', 'manage_options', 'bookingor-services', 					array($this, 'admin_booking_services'));
		add_submenu_page($this->plugin_name, 'Locations', 'Locations', 'manage_options', 'bookingor-location', 					array($this, 'admin_booking_location'));
		add_submenu_page($this->plugin_name, 'Staff', get_option('bookingor_settings_staff_name', 'Staff'), 'manage_options', 'bookingor-staff', 								array($this, 'admin_booking_team'));
		add_submenu_page($this->plugin_name, 'Customer', 'Customer', 'manage_options', 'bookingor-customer', 					array($this, 'admin_booking_customer'));
		add_submenu_page($this->plugin_name, 'Payment', 'Payment', 'manage_options', 'bookingor-payment', 						array($this, 'admin_booking_payment'));
		add_submenu_page($this->plugin_name, 'Notifications', 'Notifications', 'manage_options', 'bookingor-notification', 		array($this, 'admin_booking_notification'));
		add_submenu_page($this->plugin_name, 'Settings', 'Settings', 'manage_options', 'bookingor-settings', 					array($this, 'admin_booking_settings'));
		add_submenu_page($this->plugin_name, 'Design', 'Style Templates', 'manage_options', 'bookingor-design', 				array($this, 'admin_booking_design'));
	}
	/**
	 * Set the default image for categories and services
	 *
	 * @since 1.0.0
	 */
	public static function default_image()
	{
		self::$default_img = plugin_dir_url(__DIR__) . 'admin/images/cate-serv.jpg';
	}
	/**
	 * Show the design templates for bookingor
	 *
	 * @since 1.0.0
	 */
	public function admin_booking_design()
	{
		wp_enqueue_script($this->plugin_name . '-edit-templates', plugin_dir_url(__FILE__) . 'js/templates/edit-templates.js',  array('jquery'), $this->version, true);
		wp_enqueue_script($this->plugin_name . '-calendar-full', plugin_dir_url(dirname(__FILE__)) . 'includes/calendars/calendar-full.js', ['jquery'], $this->version, true);
		$abc = new Glue_add_on();
		if (isset($_GET['type']) && $_GET['type'] === 'edit-template') {
			if ($_GET['id'] === '1') {
				wp_enqueue_style($this->plugin_name . '-design-1', plugin_dir_url(dirname(__FILE__)) . 'public/css/design-1/design-1.css', [], $this->version, "all");

				require_once plugin_dir_path(__FILE__) . '/partials/templates/settings-design-1.php';
			} else if ($_GET['id'] === '2') {
				wp_enqueue_style($this->plugin_name . '-design-2', plugin_dir_url(dirname(__FILE__)) . 'public/css/design-2/design-2.css', [], $this->version, "all");
				wp_enqueue_style($this->plugin_name . '-design-2', plugin_dir_url(dirname(__FILE__)) . 'public/css/design-2/font.css', [], $this->version, "all");

				require_once plugin_dir_path(__FILE__) . '/partials/templates/settings-design-2.php';
			} else if ($_GET['id'] === '3') {
				wp_enqueue_style($this->plugin_name . '-design-3', plugin_dir_url(dirname(__FILE__)) . 'public/css/design-3/design-3.css', [], $this->version, "all");

				require_once plugin_dir_path(__FILE__) . '/partials/templates/settings-design-3.php';
			} else if ($_GET['id'] === '4') {
				wp_enqueue_style($this->plugin_name . '-design-4', plugin_dir_url(dirname(__FILE__)) . 'public/css/design-4/design-4.css', [], $this->version, "all");


				require_once plugin_dir_path(__FILE__) . '/partials/templates/settings-design-4.php';
			} else if ($_GET['id'] === '5') {
				wp_enqueue_style($this->plugin_name . '-design-5', plugin_dir_url(dirname(__FILE__)) . 'public/css/design-5/design-5.css', [], $this->version, "all");


				require_once plugin_dir_path(__FILE__) . '/partials/templates/settings-design-5.php';
			} else if ($_GET['id'] === '6') {
				wp_enqueue_style($this->plugin_name . '-design-6', plugin_dir_url(dirname(__FILE__)) . 'public/css/design-6/design-6.css', [], $this->version, "all");
				wp_enqueue_style($this->plugin_name . '-design-2', plugin_dir_url(dirname(__FILE__)) . 'public/css/design-6/font.css', [], $this->version, "all");



				wp_enqueue_script('jquery');

				// datepicker
				wp_enqueue_script($this->plugin_name . '-datepicker', plugin_dir_url(dirname(__FILE__)) . 'includes/datepicker/js/bootstrap-datepicker.js', ['jquery'], '1.0.0', true);
				// inter tel
				wp_enqueue_script($this->plugin_name . '-tel-ultis', plugin_dir_url(dirname(__FILE__)) . 'includes/inter-tel/js/intlTelInput-jquery.js',  ['jquery'], "19.5.7", true);
				// letter avatar
				wp_enqueue_script($this->plugin_name . '-letter-avatr', plugin_dir_url(dirname(__FILE__)) . 'includes/letter-avatar/letter.js', [], '1.0.0', true);
				// calendar
				wp_enqueue_script($this->plugin_name . '-calendar-full', plugin_dir_url(dirname(__FILE__)) . 'includes/calendars/calendar-full.js', ['jquery'], $this->version, true);
				require_once plugin_dir_path(__FILE__) . '/partials/templates/settings-design-6.php';
			}
		} else {
			require_once plugin_dir_path(__FILE__) . '/partials/templates/design-templates.php';
		}
	}

	/**
	 * Set the add booking button URL
	 *
	 * @since 1.0.0
	 */
	function bp_add_boooking_buttons()
	{
		$this->service_button = admin_url('admin.php?page=booking-services' . '&type=add');
	}

	/**
	 * Renders the dashboard page
	 *
	 * @since 1.0.0
	 */
	public function admin_booking_dashboard()
	{
		require_once  plugin_dir_path(__FILE__) . './partials/dashboard/dashboard_view.php';
		wp_enqueue_script($this->plugin_name . '-charts-data', plugin_dir_url(__FILE__) . 'js/dashboard/chart.js',  array('jquery'), $this->version, true);
		wp_enqueue_script($this->plugin_name . '-charts-show-data', plugin_dir_url(__FILE__) . 'js/dashboard/dashboard.js',  array('jquery'), $this->version, true);
	}
	/**
	 * Renders the business details page.
	 *
	 * @since 1.0.0
	 */
	public function admin_booking_business_details()
	{
		$this->business_icon  = 	plugin_dir_url(__DIR__) . 'admin/images/icons-business.jpg';
		wp_enqueue_style($this->plugin_name . '-inter-tel-business', plugin_dir_url(dirname(__FILE__)) . 'includes/inter-tel/css/intlTelInput.css', array(), "19.5.7", 'all');
		include plugin_dir_path(__FILE__) . '/partials/business-details/business_details.php';
		wp_enqueue_script($this->plugin_name . '-tel-ultis', plugin_dir_url(dirname(__FILE__)) . 'includes/inter-tel/js/intlTelInput-jquery.min.js', array('jquery'), "19.5.7", true);
		wp_enqueue_script($this->plugin_name . '-business-profile', plugins_url('js/business-profile/business-profile.js', __FILE__), array('jquery'), $this->version, true);
		wp_enqueue_script($this->plugin_name . '-inter-tel-business', plugin_dir_url(dirname(__FILE__)) . 'includes/inter-tel/js/inter-tel.js', array('jquery'), $this->version, true);
	}
	/**
	 * This function is used to enqueue the full calendar style and script
	 * and call the calendar event file to show the full calendar
	 *
	 * @since 1.0.0
	 */
	public function admin_full_calender_detail()
	{
		wp_enqueue_style('booking_pro_full_calendar', plugin_dir_url(__FILE__) . 'css/full-calendar/full-calendar.css', array(), $this->version, 'all');
		wp_enqueue_script($this->plugin_name . '-full-calendar-custom', plugins_url('js/full-calender/show-full-cal.js', __FILE__), array('jquery'), $this->version, true);
		require_once plugin_dir_path(__FILE__) . './partials/calendar/calendar_event.php';
	}
	/**
	 * Admin booking category
	 *
	 * This function is used to create, edit and view categories
	 *
	 * @since 1.0.0
	 */
	public function admin_booking_category()
	{
		$category = new BK_NGOR_categoryController();
		require_once  plugin_dir_path(__FILE__) . './partials/category/category_view.php';
		require_once  plugin_dir_path(__FILE__) . './partials/category/category_create.php';
		require_once  plugin_dir_path(__FILE__) .  './partials/category/category_edit.php';
		wp_enqueue_script($this->plugin_name . '-category-back', plugins_url('js/category/category.js', __FILE__), array('jquery'), $this->version, true);
	}


	/**
	 * Admin booking services
	 *
	 * This function is used to create, edit and view services
	 *
	 * It loads the add-on helper class and includes the service_create.php, service_edit.php or service_view.php partials
	 * based on the $_GET['type'] parameter.
	 *
	 * It also enqueues the service.js script
	 *
	 * @since 1.0.0
	 */
	public function admin_booking_services()
	{
		require_once plugin_dir_path(__FILE__) . './../helper/add-on.php';
		$abc = new Glue_add_on();
		// phpcs:disable WordPress.Security.NonceVerification.Recommended -- Verified elsewhere.
		// phpcs:disable WordPress.Security.NonceVerification.Missing -- Verified elsewhere.
		if (isset($_GET['type']) && $_GET['type'] === 'add-service') {
			include plugin_dir_path(__FILE__) . './partials/services/service_create.php';
		} else if (isset($_GET['type']) && $_GET['type'] === 'edit-service') {
			include plugin_dir_path(__FILE__) . './partials/services/service_edit.php';
		} else {
			include plugin_dir_path(__FILE__) . './partials/services/service_view.php';
		}
		wp_enqueue_script($this->plugin_name . '-services_back', plugins_url('js/service/service.js', __FILE__), array('jquery'), $this->version, true);
	}
	/**
	 * Admin booking services add
	 *
	 * This function is used to add service
	 *
	 * @since 1.0.0
	 */
	public function admin_booking_services_add()
	{
		require_once plugin_dir_path(__FILE__)  . './include/settings/setting-control.php';
		settingsController::Adds_Options();
		include plugin_dir_path(__FILE__) . './partials/services/service_create.php';
	}
	/**
	 * Booking settings
	 *
	 * This function is used to create, edit and view settings
	 *
	 * @since 1.0.0
	 */
	public function admin_booking_settings()
	{
		include plugin_dir_path(__FILE__) . './partials/settings/bp_settings.php';
		wp_enqueue_script($this->plugin_name . '-settings-back', plugins_url('js/settings/settings.js', __FILE__), array('jquery'), $this->version, true);
	}
	/**
	 * Staff
	 *
	 * This function is used to create, edit and view staff
	 *
	 * @since 1.0.0
	 */
	public function admin_booking_team()
	{
		require_once plugin_dir_path(__FILE__) . './../helper/add-on.php';;
		$abc = new Glue_add_on();
		if (isset($_GET['type']) && $_GET['type'] === 'add-team') {
			include plugin_dir_path(__FILE__) . './partials/staff/staff_create.php';
		} else if (isset($_GET['type']) && $_GET['type'] === 'edit-team') {
			include plugin_dir_path(__FILE__) . './partials/staff/staff_edit.php';
		} else {
			include plugin_dir_path(__FILE__) . './partials/staff/staff_view.php';
		}
		wp_enqueue_script($this->plugin_name . '-admin-staff', plugins_url('js/staff/staff.js',  __FILE__), array('jquery'), $this->version, true);
	}
	/**
	 * Admin booking payment
	 *
	 * This function is used to view all payment.
	 *
	 * @since   1.0.0
	 *
	 * @return void
	 */
	public function admin_booking_payment()
	{
		include plugin_dir_path(__FILE__) . './partials/payment/payment_view.php';
		wp_enqueue_script('payment', plugins_url('js/payment/payment.js',  __FILE__), array('jquery'), $this->version, true);
	}
	/**
	 * Admin booking notification
	 *
	 * This function is used to create, edit and view notifications
	 *
	 * It enqueues the quill editor and notification js files and includes the notification.php partial
	 *
	 * @since 1.0.0
	 */
	public function admin_booking_notification()
	{
		wp_enqueue_style($this->plugin_name . '-quill-css', plugin_dir_url(__FILE__) . 'partials/notification/assets/css/quill.snow.css', array(), "1.3.7", 'all');
		wp_enqueue_script($this->plugin_name . '-email-notifi', plugins_url('partials/notification/assets/js/notification.js', __FILE__), array('jquery'), $this->version, true);
		wp_enqueue_script($this->plugin_name . '-quill-editor', plugins_url('partials/notification/assets/js/quill.js', __FILE__), array('jquery'), $this->version, true);
		wp_enqueue_script($this->plugin_name . '-quill-code', plugins_url('js/notification/quill-add.js', __FILE__), array('jquery'), $this->version, true);
		include plugin_dir_path(__FILE__) . './partials/notification/notification.php';
	}
	/**
	 * Admin booking location
	 *
	 * This function is used to create, edit and view locations
	 *
	 * @since 1.0.0
	 */
	public function admin_booking_location()
	{
		// inter-tel
		wp_enqueue_style($this->plugin_name . '-inter-tel', plugin_dir_url(dirname(__FILE__)) . 'includes/inter-tel/css/intlTelInput.css', array(), $this->version, 'all');
		wp_enqueue_script($this->plugin_name . '-inter-tel', plugin_dir_url(dirname(__FILE__)) . 'includes/inter-tel/js/inter-tel.js', array(), $this->version, "all");
		include plugin_dir_path(__FILE__) . './partials/location/location_view.php';
		include plugin_dir_path(__FILE__) . './partials/location/location_create.php';
		include plugin_dir_path(__FILE__) . './partials/location/location_edit.php';
		wp_enqueue_script($this->plugin_name . '-tel-ultis', plugin_dir_url(dirname(__FILE__)) . 'includes/inter-tel/js/intlTelInput-jquery.min.js', array('jquery'), "19.5.7", true);;
		wp_enqueue_script($this->plugin_name . '-bk-location', plugins_url('js/location/backend-location.js',  __FILE__), array('jquery'), $this->version, true);
		if (is_plugin_active("bookingor-google-maps/bookingor-google-maps.php")) {
			$file_path = plugins_url('bookingor-google-maps/admin/js/bookingor-google-maps-admin.js');
			wp_enqueue_script($this->plugin_name . '-location-google-maps', $file_path, array(), '1.0.0', true);
		}
	}
	/**
	 * Customers page
	 *
	 * @since   1.0.0
	 *
	 * @return void
	 */
	public function admin_booking_customer()
	{
		include plugin_dir_path(__FILE__) . './partials/customer/customer_view.php';
		wp_enqueue_script($this->plugin_name . '-customer', plugins_url('js/customer/customer.js',  __FILE__), array('jquery'), $this->version, true);
	}
	public function admin_booking_detail()
	{
		wp_enqueue_script($this->plugin_name . '-booking', plugins_url('js/booking/booking.js',  __FILE__), array('jquery'), $this->version, true);
		include plugin_dir_path(__FILE__) . './partials/booking/booking_view.php';
	}
	public  function email_data_insert()
	{
		global $wpdb;
		$table_name = $wpdb->prefix . self::$dp_prefix . 'notifications';
		$dataArray = Glue_add_on::email_seeder_customer();
		// Data does not exist, insert it
		foreach ($dataArray as $data) {
			$wpdb->query(
				$wpdb->prepare(
					"INSERT INTO $table_name 
            (name_action, name, subject, text, send_to, type, paid_amount, tax_charges, coupon_id, book_date, book_time, status) 
            VALUES (%s, %s, %s, %s, %s, %s, %f, %f, %d, %s, %s, %d)",
					$data['name_action'],
					$data['name'],
					$data['subject'],
					$data['text'],
					$data['send_to'],
					$data['type'],
					$data['paid_amount'],
					$data['tax_charges'],
					$data['coupon_id'],
					$data['book_date'],
					$data['book_time'],
					$data['status']
				)
			);
			$my_id = $wpdb->insert_id;
		}
	}
	/**
	 * Ajax function to get booked events for full calendar
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public function show_events_full_calender()
	{
		global $wpdb;
		$customer = $wpdb->prefix . self::$dp_prefix . 'customer_add';
		$booked = $wpdb->prefix . self::$dp_prefix . 'booked_appointment';
		$services = $wpdb->prefix . self::$dp_prefix . 'services';
		$staff = $wpdb->prefix . self::$dp_prefix . 'staff_add';
		$event_calender = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT s.service_id, s.service_name, st.staff_first_name, st.staff_last_name, st.staff_icon, b.picked_date_end, b.start_time, b.end_time, b.picked_date 
		FROM %1\$s s 
		LEFT JOIN %2\$s b ON s.service_id = b.service_get_id 
		LEFT JOIN %3\$s st ON st.staff_id = b.staff_get_id",
				$services,
				$booked,
				$staff
			)
		);
		$calendarEvents = [];
		foreach ($event_calender as $event) {
			$staff_icon = wp_get_attachment_url($event->staff_icon);
			$calendarEvents[] = [
				'title' => $event->service_name,
				'start' => $event->picked_date . 'T' . $event->start_time,
				'end' => $event->picked_date . 'T' . $event->end_time,
				'employee_name' => $event->staff_first_name . ' ' . $event->staff_last_name,
				'employee_icon' => $staff_icon,
			];
		}
		echo wp_json_encode($calendarEvents);
		die();
	}
	/**
	 * Get last booking data based on booking id
	 * @param int $get_the_id
	 * @return array
	 */
	public static function get_last_booking_data($get_the_id)
	{
		global $wpdb;
		$booked = $wpdb->prefix . self::$dp_prefix . 'booked_appointment';
		$last_row = $wpdb->get_row($wpdb->prepare("SELECT book_id, customer_get_id, duration_service, start_time, end_time, picked_date_end, picked_date, people_count, service_get_price, paid_amount, payment_method, customer_time_zone, token_code, appoint_status, category_get_id, service_get_id, staff_get_id, location_get_id FROM {$wpdb->prefix}bookingor_booked_appointment WHERE book_id = %d", $get_the_id), ARRAY_A);
		if (empty($last_row)) {
			return [
				'categoryString' => [],
				'serviceString' => [],
				'staffString' => [],
				'customerString' => [],
				'bookedString' => [],
				'locationString' => [],
				'businessString' => []
			];
		}

		$get_currency = get_option('bookingor_currency');
		$get_all_services = $wpdb->get_row($wpdb->prepare("SELECT category_get_id, service_name,  service_cost,  service_duration, service_duration_type, status FROM {$wpdb->prefix}bookingor_services where service_id = %d", $last_row['service_get_id']), ARRAY_A);
		$get_all_category = $wpdb->get_row($wpdb->prepare("SELECT category_id, icon, category_name, status FROM {$wpdb->prefix}bookingor_categories where category_id = %d", $get_all_services['category_get_id']), ARRAY_A);

		if (!empty($last_row['location_get_id'])) {
			$get_all_location = $wpdb->get_row(
				$wpdb->prepare(
					"SELECT DISTINCT lsa.location_get_id, l.location_id, lsa.service_get_id, l.location_title, l.location_address, l.location_phone FROM {$wpdb->prefix}bookingor_location l LEFT JOIN {$wpdb->prefix}bookingor_location_assign_service lsa ON lsa.location_get_id = %d AND lsa.service_get_id = %d",
					$last_row['location_get_id'],
					$last_row['service_get_id']
				),
				ARRAY_A
			);
		}
		if (isset($last_row['staff_get_id'])) {
			$get_all_staff = $wpdb->get_row($wpdb->prepare("SELECT staff_id, staff_first_name, staff_last_name, staff_email, staff_phone, staff_location, staff_icon status FROM {$wpdb->prefix}bookingor_staff_add where staff_id = %d", $last_row['staff_get_id']), ARRAY_A);
		}
		$get_all_customer = $wpdb->get_row($wpdb->prepare("SELECT customer_id, book_get_id, customer_first_name, customer_last_name, customer_email, customer_phone, customer_gender, customer_location FROM {$wpdb->prefix}bookingor_customer_add WHERE book_get_id = %d", $last_row['book_id']), ARRAY_A);



		$get_all_booked_appoint = $wpdb->get_row($wpdb->prepare("SELECT book_id, customer_get_id, duration_service, start_time, end_time, picked_date_end, picked_date, people_count, service_get_price, paid_amount, payment_method, customer_time_zone, token_code, appoint_status, category_get_id, service_get_id, staff_get_id, location_get_id FROM {$wpdb->prefix}bookingor_booked_appointment  WHERE book_id = %d", $last_row['book_id']), ARRAY_A);
		$get_currency = get_option('bookingor_settings_currency_symbol');
		$categoryString = [
			$get_all_category['category_name'],
		];

		$serviceString = [
			$get_all_services['service_name'],
			$get_all_services['service_cost'],
			$get_all_services['service_duration'],
			$get_all_services['service_duration_type'],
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
		$customerString = [
			isset($get_all_customer['customer_first_name']) ? $get_all_customer['customer_first_name'] : "",
			isset($get_all_customer['customer_last_name']) ? $get_all_customer['customer_last_name'] : "",
			isset($get_all_customer['customer_phone']) ? $get_all_customer['customer_phone'] : "",
			isset($get_all_customer['customer_email']) ? $get_all_customer['customer_email'] : "",
		];
		$bookedString = [
			date(get_option('bookingor_time_format'), strtotime($get_all_booked_appoint['start_time'])),
			date(get_option('bookingor_time_format'), strtotime($get_all_booked_appoint['end_time'])),
			$get_all_booked_appoint['picked_date'],
			$get_all_booked_appoint['appoint_status'],
			$get_all_booked_appoint['payment_method'],
			$get_all_booked_appoint['paid_amount']
		];
		$locationString = [
			isset($get_all_location['location_title']) ? $get_all_location['location_title'] : '',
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
			'customerString' => isset($customerString) ? $customerString : [],
			'bookedString' => isset($bookedString) ? $bookedString : [],
			'locationString' => isset($locationString) ? $locationString : [],
			'businessString' => isset($businessString) ? $businessString : [],
		];
	}
}
