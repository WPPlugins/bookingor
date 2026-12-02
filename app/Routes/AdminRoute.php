<?php

namespace Bookingor\Routes;

use Bookingor\Helper\HelperControl;


class AdminRoute
{

	private static $bookedingorDb;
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
	 * The eidit image URL.
	 *
	 * @since 1.0.0
	 * @access public
	 * @var string $edit_img Edit image .
	 */
	public static $edit_img;


	/**
	 * The edit icon URL.
	 *
	 * @since 1.0.0
	 * @access public
	 * @var string $edit_img Edit icon .
	 */
	public static $edit_icon;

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
	public function enqueue_styles($hook = '')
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
		wp_enqueue_style($this->plugin_name . '-toastr', plugin_dir_url(dirname(__FILE__)) . 'includes/toastr/css/jquery.toast.css', '1.0', 'all');
		// bootstrap
		wp_enqueue_style($this->plugin_name . '-bootstrap', plugin_dir_url(dirname(__FILE__)) . 'includes/bootstrap/bootstrap.min.css', '5.3.3', true);
		wp_enqueue_style($this->plugin_name, plugin_dir_url(dirname(__FILE__)) . 'Backend/assets/css/style.css', array(), $this->version, 'all');
		// year calendar
		wp_enqueue_style($this->plugin_name . '-year-calender', plugin_dir_url(dirname(__FILE__)) . 'includes/year-calendar/css/js-year-calendar.min.css', '2.0', true);
		// data tables
		wp_enqueue_style($this->plugin_name . '-datatables', plugin_dir_url(dirname(__FILE__)) . 'includes/datatables/css/datatables.css', array(), '1.0', 'all');
		//select2
		wp_enqueue_style($this->plugin_name . '-select2', plugin_dir_url(dirname(__FILE__)) . 'includes/select2/css/select2.css', array(), '1.0', 'all');
		// multiselect
		wp_enqueue_style($this->plugin_name . '-multi-select', plugin_dir_url(dirname(__FILE__)) . 'includes/multiselect/css/bootstrap-multiselect.css', array(), '2.0', 'all');
		// time picker
		wp_enqueue_style($this->plugin_name . '-jquery-timepicker', plugin_dir_url(dirname(__FILE__)) . 'includes/jonthornton-jquery-timepicker/css/jquery.timepicker.css', '1.0', 'all');
		// datepicker
		wp_enqueue_style($this->plugin_name . '-datepicker', plugin_dir_url(dirname(__FILE__)) . 'includes/datepicker/css/bootstrap-datepicker.css', '1.0', 'all');

		if ('plugins.php' === $hook) {
			$feedback_css_path = plugin_dir_path(dirname(__FILE__)) . 'Backend/assets/css/deactivate-feedback.css';
			$feedback_css_ver  = file_exists($feedback_css_path) ? filemtime($feedback_css_path) : $this->version;
			wp_enqueue_style($this->plugin_name . '-deactivate-feedback', plugin_dir_url(dirname(__FILE__)) . 'Backend/assets/css/deactivate-feedback.css', array(), $feedback_css_ver, 'all');
		}
	}
	/**
	 * Register the JavaScript for the admin area.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_scripts($hook = '')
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
		wp_enqueue_script($this->plugin_name . '-letter-avatr', plugin_dir_url(dirname(__FILE__)) . 'includes/letter-avatar/letter.js', array(), '1.0.0', true);
		wp_enqueue_script($this->plugin_name . '-bootstrap-js', plugin_dir_url(dirname(__FILE__)) . 'includes/bootstrap/bootstrap.bundle.min.js', array('jquery'), '5.3.3', true);
		// select2
		wp_enqueue_script($this->plugin_name . '-select2', plugin_dir_url(dirname(__FILE__)) . 'includes/select2/js/select2.full.js', array('jquery'), '5.0.2', true);

		// multiselect
		wp_enqueue_script($this->plugin_name . '-multi-select', plugin_dir_url(dirname(__FILE__)) . 'includes/multiselect/js/bootstrap-multiselect.js', array('jquery'), "2.0.0", true);


		wp_enqueue_script($this->plugin_name . '-datatables', plugin_dir_url(dirname(__FILE__)) . 'includes/datatables/js/datatables.js', array(), '2.1.8', "all");

		wp_enqueue_script($this->plugin_name . '-datatable-row-group', plugin_dir_url(dirname(__FILE__)) . 'includes/datatables/js/dataTables.rowGroup.js', array(), '2.1.8', "all");
		wp_enqueue_script($this->plugin_name . '-datatable-group-row', plugin_dir_url(dirname(__FILE__)) . 'includes/datatables/js/rowGroup.dataTables.js', array(), '2.1.8', "all");


		// data tables
		wp_enqueue_script($this->plugin_name . '-adding-datatables', plugin_dir_url(dirname(__FILE__)) . 'Backend/assets/js/datatables.js', array('jquery'), '1.0.0', true);
		wp_enqueue_script($this->plugin_name . '-admin-clock-time', plugin_dir_url(dirname(__FILE__)) . 'includes/jonthornton-jquery-timepicker/js/jquery.timepicker.js', array(), '1.0.0', true);
		wp_enqueue_script($this->plugin_name . '-clock-timepicker', plugin_dir_url(dirname(__FILE__)) . 'Backend/assets/js/jquery-clock-timepicker.js', array(), '1.0.0', true);
		wp_enqueue_script('media-upload');
		wp_enqueue_script($this->plugin_name . '-wp-images', plugin_dir_url(dirname(__FILE__)) . 'Backend/assets/js/images/images.js', array('jquery'), $this->version, true);
		// letter avatar
		wp_enqueue_script($this->plugin_name . '-validation', plugin_dir_url(dirname(__FILE__)) . 'Backend/assets/js/validation.js', array('jquery'), $this->version, true);


		$staff_count = \Bookingor\Backend\Controller\Staff\StaffControl::get_staff_count();

		$ajax_nonce = wp_create_nonce('bookingor_ajax_nonce');
		wp_localize_script('jquery', 'TCN_BIND', array(
			'GET_URL' => admin_url('admin-ajax.php'),
			'nonce' => $ajax_nonce,
			'staff_count' => $staff_count
		));


		// tostr
		wp_enqueue_script($this->plugin_name . '-toastr', plugin_dir_url(dirname(__FILE__)) . 'includes/toastr/js/jquery.toast.js', array(), '2.1.4', true);
		// datepicker
		wp_enqueue_script($this->plugin_name . '-datepicker', plugin_dir_url(dirname(__FILE__)) . 'includes/datepicker/js/bootstrap-datepicker.js', array(), '1.0.0', true);

		if ('plugins.php' === $hook) {
			$feedback_js_path = plugin_dir_path(dirname(__FILE__)) . 'Backend/assets/js/deactivate-feedback.js';
			$feedback_js_ver  = file_exists($feedback_js_path) ? filemtime($feedback_js_path) : $this->version;
			wp_enqueue_script($this->plugin_name . '-deactivate-feedback', plugin_dir_url(dirname(__FILE__)) . 'Backend/assets/js/deactivate-feedback.js', array('jquery'), $feedback_js_ver, true);
			wp_localize_script($this->plugin_name . '-deactivate-feedback', 'bookingor_deactivate_vars', array(
				'ajax_url'        => admin_url('admin-ajax.php'),
				'nonce'           => wp_create_nonce('bookingor_deactivate_nonce'),
				'plugin_basename' => plugin_basename(dirname(dirname(__DIR__)) . '/bookingor.php'),
			));
		}
	}
	/**
	 * Add admin menu pages
	 *
	 * @since 1.0.0
	 */

	function add_admin_pages()
	{
		if (!current_user_can('manage_options')) {
			wp_die(esc_html__('You do not have sufficient permissions to access this page.', 'bookingor'));
		}




		$menu_icon = 'data:image/svg+xml;base64,PD94bWwgdmVyc2lvbj0iMS4wIiBlbmNvZGluZz0iVVRGLTgiPz4NCjxzdmcgaWQ9ImIiDQogICAgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIiB2aWV3Qm94PSIwIDAgMTUwIDE1MCIgd2lkdGg9IjE4cHgiIGhlaWdodD0iMThweCI+DQogICAgPHBhdGggZD0ibTkwLjQyLDg1LjY0Yy0yLjM1LTEuNzktNi4xNS0yLjY4LTExLjM4LTIuNjgtMy4xMywwLTUuNjctMi41NC01LjY3LTUuNjd2LTUuNjZjMC0yLjk3LDIuMjktNS40Myw1LjI1LTUuNjUuODMtLjA2LDEuNi0uMTMsMi4xNS0uMjIsMi41Mi0uMzgsNC44My0uOTgsNi4yNS0xLjgxLDIuNi0xLjU0LDMuOS0zLjk5LDMuOS03LjM5di0uMjVjMC0zLjA1LTEuMTItNS4zOC0zLjM5LTctMi4yNi0xLjYtNy42Mi0yLjQxLTExLjg4LTIuNDFoLS41MmMtMTAuNjgsMC0xOS4zNCw4LjY2LTE5LjM0LDE5LjM0aDB2MTYuNzJjMCwxMS4xMiw5LjAxLDIwLjEzLDIwLjEzLDIwLjEzaDMuNzhjNC40NCwwLDcuOTEtLjgxLDEwLjQ1LTIuNDMsMi41My0xLjYsMy44LTQuMTEsMy44LTcuNXYtLjI3YzAtMy4wNS0xLjE4LTUuNDYtMy41My03LjI1WiIgZmlsbD0iI2ZmZmZmZmZmIiBzdHJva2Utd2lkdGg9IjAiLz4NCiAgICA8cGF0aCBkPSJtNzUsMS40N0MzNC4zOSwxLjQ3LDEuNDcsMzQuMzksMS40Nyw3NXMzMi45Miw3My41Myw3My41Myw3My41Myw3My41My0zMi45Miw3My41My03My41M1MxMTUuNjEsMS40Nyw3NSwxLjQ3Wm0zOC44MSw5NC4xN2MwLDQuMTctLjgxLDcuODUtMi40MSwxMC45Ny0xLjYyLDMuMTQtMy45Myw1Ljc1LTYuOTIsNy44NS0zLjAxLDIuMS02LjYzLDMuNjYtMTAuODQsNC42OS00LjIyLDEuMDYtOC44OSwxLjU4LTE0LjAyLDEuNThoLTEuMDRjLTIzLjQxLDAtNDIuMzktMTguOTgtNDIuMzktNDIuMzl2LTYuNjdjMC0yMy40MSwxOC45OC00Mi4zOSw0Mi4zOS00Mi4zOWgwYzkuMzksMCwxOC44NCwyLjEyLDI0LjE4LDYuNCw1LjM2LDQuMjYsOC4wMiwxMC4wMSw4LjAyLDE3LjI0di4yN2MwLDIuNi0uMzEsNC45Mi0uOTgsNi45Mi0uNjQsMi4wMS0xLjUsMy44Mi0yLjYsNS40Mi0xLjA4LDEuNjItMi4zMywzLjAzLTMuNzYsNC4yNi0uMTIuMS0uMjUuMi0uNC4zLTIuMTcsMS40NS0yLjE1LDQuNTUuMDcsNS45MSwyLjQsMS40Nyw0LjQ0LDMuMTcsNi4xNCw1LjA5LDMuMDMsMy40Myw0LjU1LDguMiw0LjU1LDE0LjI5di4yN1oiIGZpbGw9IiNmZmZmZmZmZiIgc3Ryb2tlLXdpZHRoPSIwIi8+DQo8L3N2Zz4=';

		// When connected to Bookingor Cloud, only show the Cloud panel.
		if (\Bookingor\Backend\Controller\Cloud\CloudControl::is_connected()) {
			$current_page = isset($_GET['page']) ? sanitize_key(wp_unslash($_GET['page'])) : '';
			if ($current_page !== '' && $current_page !== 'bookingor-cloud' && ($current_page === $this->plugin_name || strpos($current_page, 'bookingor-') === 0)) {
				wp_safe_redirect(admin_url('admin.php?page=bookingor-cloud'));
				exit;
			}

			add_menu_page($this->plugin_name, 'Bookingor', 'manage_options', $this->plugin_name, array($this, 'admin_bookingor_cloud'), $menu_icon, 26);
			add_submenu_page($this->plugin_name, 'Bookingor Cloud', '<span style="color:#f59e0b;font-weight:700;">☁️ Bookingor Cloud</span>', 'manage_options', 'bookingor-cloud', array($this, 'admin_bookingor_cloud'));
			remove_submenu_page($this->plugin_name, $this->plugin_name);
			return;
		}

		add_menu_page($this->plugin_name, 'Bookingor', 'manage_options', $this->plugin_name, array($this, 'admin_booking_dashboard'), $menu_icon, 26);
		add_submenu_page($this->plugin_name, 'Dashboard', 'Dashboard', 'manage_options', $this->plugin_name, array($this, 'admin_booking_dashboard'));

		global $wpdb;
		$services_table = $wpdb->prefix . self::$dp_prefix . 'services';
		$staff_table = $wpdb->prefix . self::$dp_prefix . 'staff_add';
		$location_table = $wpdb->prefix . self::$dp_prefix . 'location';

		$services_count = $wpdb->get_var("SELECT COUNT(*) FROM {$services_table}");
		$staff_count = $wpdb->get_var("SELECT COUNT(*) FROM {$staff_table}");
		$location_count = $wpdb->get_var("SELECT COUNT(*) FROM {$location_table}");

		if ((int) $services_count === 0 && (int) $staff_count === 0 && (int) $location_count === 0) {
			add_submenu_page($this->plugin_name, 'Starter Installer', 'Starter Installer', 'manage_options', 'bookingor-starter-installer', array($this, 'admin_starter_installer'));
		} else {
			if (isset($_GET['page']) && $_GET['page'] === 'bookingor-starter-installer') {
				wp_safe_redirect(admin_url('admin.php?page=' . $this->plugin_name));
				exit;
			}
		}

		add_submenu_page($this->plugin_name, 'Business Profile', 'Business Profile', 'manage_options', 'bookingor-profile', array($this, 'admin_booking_business_details'));
		add_submenu_page($this->plugin_name, 'Bookings', 'Bookings', 'manage_options', 'bookingor-appointment', array($this, 'admin_booking_detail'));
		add_submenu_page($this->plugin_name, 'Category', 'Category', 'manage_options', 'bookingor-category', array($this, 'admin_booking_category'));
		add_submenu_page($this->plugin_name, 'Services', get_option('bookingor_settings_service_name', 'Services'), 'manage_options', 'bookingor-services', array($this, 'admin_booking_services'));
		add_submenu_page($this->plugin_name, 'Locations', 'Locations', 'manage_options', 'bookingor-location', array($this, 'admin_booking_location'));
		add_submenu_page($this->plugin_name, 'Staff', get_option('bookingor_settings_staff_name', 'Staff'), 'manage_options', 'bookingor-staff', array($this, 'admin_booking_team'));
		add_submenu_page($this->plugin_name, 'Customer', 'Customer', 'manage_options', 'bookingor-customer', array($this, 'admin_booking_customer'));
		add_submenu_page($this->plugin_name, 'Payment', 'Payment', 'manage_options', 'bookingor-payment', array($this, 'admin_booking_payment'));
		add_submenu_page($this->plugin_name, 'Notifications', 'Notifications', 'manage_options', 'bookingor-notification', array($this, 'admin_booking_notification'));
		add_submenu_page($this->plugin_name, 'Settings', 'Settings', 'manage_options', 'bookingor-settings', array($this, 'admin_booking_settings'));
		add_submenu_page($this->plugin_name, 'Custom Fields', 'Custom Fields', 'manage_options', 'bookingor-custom-fields', array($this, 'admin_booking_custom_fields'));
		add_submenu_page($this->plugin_name, 'Design', 'Style Templates', 'manage_options', 'bookingor-design', array($this, 'admin_booking_design'));
		add_submenu_page($this->plugin_name, 'Bookingor Cloud', '<span style="color:#f59e0b;font-weight:700;">☁️ Bookingor Cloud</span>', 'manage_options', 'bookingor-cloud', array($this, 'admin_bookingor_cloud'));
	}
	/**
	 * Set the default image for categories and services
	 *
	 * @since 1.0.0
	 */
	public static function default_image()
	{
		self::$default_img = plugin_dir_url(dirname(dirname(__FILE__))) . 'app/Backend/assets/images/cate-serv.jpg';
		self::$edit_icon = plugin_dir_url(dirname(dirname(__FILE__))) . 'app/Backend/assets/images/view-icon.jpg';
		self::$edit_img = plugin_dir_url(dirname(dirname(__FILE__))) . 'app/Backend/assets/images/image-icon.jpg';
	}
	/**
	 * Show the design templates for bookingor
	 *
	 * @since 1.0.0
	 */
	public function admin_booking_design()
	{
		$staff_count = \Bookingor\Backend\Controller\Staff\StaffControl::get_staff_count();

		wp_enqueue_script($this->plugin_name . '-edit-templates', plugin_dir_url(dirname(__FILE__)) . 'Backend/assets/js/templates/edit-templates.js', array('jquery'), $this->version, true);
		if (isset($_GET['type']) && $_GET['type'] === 'edit-template') {
			if (!empty($_GET['id'] === '1')) {
				if (isset($_POST['nonce'])) {
					if (!wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nonce'])), 'bookingor_ajax_nonce')) {
						$response = [
							'status' => htmlspecialchars('error'),
							'message' => htmlspecialchars('Nonce verification failed.')
						];
					}
				}
				wp_enqueue_style($this->plugin_name . '-design-2', plugin_dir_url(dirname(__FILE__)) . 'Frontend/assets/css/design-1/design-1.css', [], $this->version, "all");
				wp_enqueue_style($this->plugin_name . '-design-fonts', plugin_dir_url(dirname(__FILE__)) . 'Frontend/assets/css/font.css', [], $this->version, "all");

				// datepicker
				wp_enqueue_style($this->plugin_name . '-datepicker', plugin_dir_url(dirname(__FILE__)) . 'includes/datepicker/css/bootstrap-datepicker.css', '1.0', 'all');
				ob_start();
				wp_enqueue_script('jquery');

				// datepicker
				wp_enqueue_script($this->plugin_name . '-datepicker', plugin_dir_url(dirname(__FILE__)) . 'includes/datepicker/js/bootstrap-datepicker.js', ['jquery'], '1.0.0', true);
				// letter avatar
				wp_enqueue_script($this->plugin_name . '-letter-avatr', plugin_dir_url(dirname(__FILE__)) . 'includes/letter-avatar/letter.js', [], '1.0.0', false);
				// calendar
				wp_enqueue_script($this->plugin_name . '-calendar-full', plugin_dir_url(dirname(__FILE__)) . 'includes/calendars/calendar-full.js', ['jquery'], $this->version, true);

				include plugin_dir_path(dirname(__FILE__)) . 'Backend/View/Templates/settings-design-1.php';
			} else if ($_GET['id'] === '2') {
				if (isset($_POST['nonce'])) {
					if (!wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nonce'])), 'bookingor_ajax_nonce')) {
						$response = [
							'status' => htmlspecialchars('error'),
							'message' => htmlspecialchars('Nonce verification failed.')
						];
					}
				}
				wp_enqueue_script($this->plugin_name . '-calendar-full', plugin_dir_url(dirname(__FILE__)) . 'includes/calendars/calendar-full.js', ['jquery'], $this->version, true);

				wp_enqueue_style($this->plugin_name . '-design-2', plugin_dir_url(dirname(__FILE__)) . 'Frontend/assets/css/design-2/design-2.css', [], $this->version, "all");
				wp_enqueue_style($this->plugin_name . '-design-fonts', plugin_dir_url(dirname(__FILE__)) . 'Frontend/assets/css/font.css', [], $this->version, "all");

				// datepicker
				wp_enqueue_style($this->plugin_name . '-datepicker', plugin_dir_url(dirname(__FILE__)) . 'includes/datepicker/css/bootstrap-datepicker.css', '1.0', 'all');
				ob_start();
				wp_enqueue_script('jquery');

				// datepicker
				wp_enqueue_script($this->plugin_name . '-datepicker', plugin_dir_url(dirname(__FILE__)) . 'includes/datepicker/js/bootstrap-datepicker.js', ['jquery'], '1.0.0', true);
				// inter tel

				// letter avatar
				wp_enqueue_script($this->plugin_name . '-letter-avatr', plugin_dir_url(dirname(__FILE__)) . 'includes/letter-avatar/letter.js', [], '1.0.0', false);
				// calendar
				wp_enqueue_script($this->plugin_name . '-calendar-full', plugin_dir_url(dirname(__FILE__)) . 'includes/calendars/calendar-full.js', ['jquery'], $this->version, true);

				include plugin_dir_path(dirname(__FILE__)) . 'Backend/View/Templates/settings-design-2.php';
			} else if ($_GET['id'] === '3') {
				if (isset($_POST['nonce'])) {
					if (!wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nonce'])), 'bookingor_ajax_nonce')) {
						$response = [
							'status' => htmlspecialchars('error'),
							'message' => htmlspecialchars('Nonce verification failed.')
						];
					}
				}
				wp_enqueue_style($this->plugin_name . '-design-3', plugin_dir_url(dirname(__FILE__)) . 'Frontend/assets/css/design-3/design-3.css', [], $this->version, "all");
				wp_enqueue_style($this->plugin_name . '-design-fonts', plugin_dir_url(dirname(__FILE__)) . 'Frontend/assets/css/font.css', [], $this->version, "all");

				// datepicker
				wp_enqueue_style($this->plugin_name . '-datepicker', plugin_dir_url(dirname(__FILE__)) . 'includes/datepicker/css/bootstrap-datepicker.css', '1.0', 'all');
				wp_enqueue_script('jquery');

				// datepicker
				wp_enqueue_script($this->plugin_name . '-datepicker', plugin_dir_url(dirname(__FILE__)) . 'includes/datepicker/js/bootstrap-datepicker.js', ['jquery'], '1.0.0', true);
				// inter tel

				// letter avatar
				wp_enqueue_script($this->plugin_name . '-letter-avatr', plugin_dir_url(dirname(__FILE__)) . 'includes/letter-avatar/letter.js', [], '1.0.0', false);
				// calendar
				wp_enqueue_script($this->plugin_name . '-calendar-full', plugin_dir_url(dirname(__FILE__)) . 'includes/calendars/calendar-full.js', ['jquery'], $this->version, true);
				include plugin_dir_path(dirname(__FILE__)) . 'Backend/View/Templates/settings-design-3.php';
			} else if ($_GET['id'] === '4') {
				if (isset($_POST['nonce'])) {
					if (!wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nonce'])), 'bookingor_ajax_nonce')) {
						$response = [
							'status' => htmlspecialchars('error'),
							'message' => htmlspecialchars('Nonce verification failed.')
						];
					}
				}
				wp_enqueue_style($this->plugin_name . '-design-4', plugin_dir_url(dirname(__FILE__)) . 'Frontend/assets/css/design-4/design-4.css', [], $this->version, "all");
				wp_enqueue_style($this->plugin_name . '-design-fonts', plugin_dir_url(dirname(__FILE__)) . 'Frontend/assets/css/font.css', [], $this->version, "all");

				wp_enqueue_script('jquery');

				// datepicker
				wp_enqueue_script($this->plugin_name . '-datepicker', plugin_dir_url(dirname(__FILE__)) . 'includes/datepicker/js/bootstrap-datepicker.js', ['jquery'], '1.0.0', true);
				// inter tel

				// letter avatar
				wp_enqueue_script($this->plugin_name . '-letter-avatr', plugin_dir_url(dirname(__FILE__)) . 'includes/letter-avatar/letter.js', [], '1.0.0', false);
				// calendar
				wp_enqueue_script($this->plugin_name . '-calendar-full', plugin_dir_url(dirname(__FILE__)) . 'includes/calendars/calendar-full.js', ['jquery'], $this->version, true);

				include plugin_dir_path(dirname(__FILE__)) . 'Backend/View/Templates/settings-design-4.php';
			} else if ($_GET['id'] === '5') {
				if (isset($_POST['nonce'])) {
					if (!wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nonce'])), 'bookingor_ajax_nonce')) {
						$response = [
							'status' => htmlspecialchars('error'),
							'message' => htmlspecialchars('Nonce verification failed.')
						];
					}
				}
				wp_enqueue_style($this->plugin_name . '-design-5', plugin_dir_url(dirname(__FILE__)) . 'Frontend/assets/css/design-5/design-5.css', [], $this->version, "all");
				wp_enqueue_style($this->plugin_name . '-design-fonts', plugin_dir_url(dirname(__FILE__)) . 'Frontend/assets/css/font.css', [], $this->version, "all");

				wp_enqueue_script('jquery');
				wp_enqueue_script($this->plugin_name . '-slick', plugin_dir_url(dirname(__FILE__)) . 'includes/slick/slick.js', ['jquery'], $this->version, true);
				wp_enqueue_script($this->plugin_name . '-calendar-full', plugin_dir_url(dirname(__FILE__)) . 'includes/calendars/calendar-full.js', ['jquery'], $this->version, true);

				wp_enqueue_script('moment');

				// datepicker
				wp_enqueue_script($this->plugin_name . '-datepicker', plugin_dir_url(dirname(__FILE__)) . 'includes/datepicker/js/bootstrap-datepicker.js', ['jquery'], '1.0.0', true);
				// inter tel

				// letter avatar
				wp_enqueue_script($this->plugin_name . '-letter-avatr', plugin_dir_url(dirname(__FILE__)) . 'includes/letter-avatar/letter.js', [], '1.0.0', false);
				// calendar

				wp_enqueue_script($this->plugin_name . '-widget-calendar', plugin_dir_url(dirname(__FILE__)) . 'includes/calendars/widget-calendar-final.js', ['jquery'], $this->version, true);


				include plugin_dir_path(dirname(__FILE__)) . 'Backend/View/Templates/settings-design-5.php';
			} else if ($_GET['id'] === '6') {
				if (isset($_POST['nonce'])) {
					if (!wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nonce'])), 'bookingor_ajax_nonce')) {
						$response = [
							'status' => htmlspecialchars('error'),
							'message' => htmlspecialchars('Nonce verification failed.')
						];
					}
				}
				wp_enqueue_style($this->plugin_name . '-design-5', plugin_dir_url(dirname(__FILE__)) . 'Frontend/assets/css/design-6/design-6.css', [], $this->version, "all");
				wp_enqueue_style($this->plugin_name . '-design-fonts', plugin_dir_url(dirname(__FILE__)) . 'Frontend/assets/css/font.css', [], $this->version, "all");

				wp_enqueue_script('jquery');

				// datepicker
				wp_enqueue_script($this->plugin_name . '-datepicker', plugin_dir_url(dirname(__FILE__)) . 'includes/datepicker/js/bootstrap-datepicker.js', ['jquery'], '1.0.0', true);
				// inter tel

				// letter avatar
				wp_enqueue_script($this->plugin_name . '-letter-avatr', plugin_dir_url(dirname(__FILE__)) . 'includes/letter-avatar/letter.js', [], '1.0.0', false);
				// calendar
				wp_enqueue_script($this->plugin_name . '-calendar-full', plugin_dir_url(dirname(__FILE__)) . 'includes/calendars/calendar-full.js', ['jquery'], $this->version, true);
				include plugin_dir_path(dirname(__FILE__)) . 'Backend/View/Templates/settings-design-6.php';
			} else if ($_GET['id'] === '8') {
				if (isset($_POST['nonce'])) {
					if (!wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nonce'])), 'bookingor_ajax_nonce')) {
						$response = [
							'status' => htmlspecialchars('error'),
							'message' => htmlspecialchars('Nonce verification failed.')
						];
					}
				}
				wp_enqueue_style($this->plugin_name . '-design-category', plugin_dir_url(dirname(__FILE__)) . 'Frontend/assets/css/design-start/design-category.css', [], $this->version, "all");
				wp_enqueue_style($this->plugin_name . '-design-fonts', plugin_dir_url(dirname(__FILE__)) . 'Frontend/assets/css/font.css', [], $this->version, "all");

				wp_enqueue_script('jquery');

				// datepicker
				wp_enqueue_script($this->plugin_name . '-datepicker', plugin_dir_url(dirname(__FILE__)) . 'includes/datepicker/js/bootstrap-datepicker.js', ['jquery'], '1.0.0', true);

				// letter avatar
				wp_enqueue_script($this->plugin_name . '-letter-avatr', plugin_dir_url(dirname(__FILE__)) . 'includes/letter-avatar/letter.js', [], '1.0.0', false);
				// calendar
				wp_enqueue_script($this->plugin_name . '-calendar-full', plugin_dir_url(dirname(__FILE__)) . 'includes/calendars/calendar-full.js', ['jquery'], $this->version, true);
				include plugin_dir_path(dirname(__FILE__)) . 'Backend/View/Templates/settings-design-category.php';
			} else if ($_GET['id'] === '9') {
				if (isset($_POST['nonce'])) {
					if (!wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nonce'])), 'bookingor_ajax_nonce')) {
						$response = [
							'status' => htmlspecialchars('error'),
							'message' => htmlspecialchars('Nonce verification failed.')
						];
					}
				}
				wp_enqueue_style($this->plugin_name . '-design-service', plugin_dir_url(dirname(__FILE__)) . 'Frontend/assets/css/design-start/design-service.css', [], $this->version, "all");
				wp_enqueue_style($this->plugin_name . '-design-fonts', plugin_dir_url(dirname(__FILE__)) . 'Frontend/assets/css/font.css', [], $this->version, "all");

				wp_enqueue_script('jquery');

				// datepicker
				wp_enqueue_script($this->plugin_name . '-datepicker', plugin_dir_url(dirname(__FILE__)) . 'includes/datepicker/js/bootstrap-datepicker.js', ['jquery'], '1.0.0', true);

				// letter avatar
				wp_enqueue_script($this->plugin_name . '-letter-avatr', plugin_dir_url(dirname(__FILE__)) . 'includes/letter-avatar/letter.js', [], '1.0.0', false);
				// calendar
				wp_enqueue_script($this->plugin_name . '-calendar-full', plugin_dir_url(dirname(__FILE__)) . 'includes/calendars/calendar-full.js', ['jquery'], $this->version, true);
				include plugin_dir_path(dirname(__FILE__)) . 'Backend/View/Templates/settings-design-services.php';
			} else if ($_GET['id'] === '10') {
				if (isset($_POST['nonce'])) {
					if (!wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nonce'])), 'bookingor_ajax_nonce')) {
						$response = [
							'status' => htmlspecialchars('error'),
							'message' => htmlspecialchars('Nonce verification failed.')
						];
					}
				}
				wp_enqueue_style($this->plugin_name . '-design-staff', plugin_dir_url(dirname(__FILE__)) . 'Frontend/assets/css/design-start/design-staff.css', [], $this->version, "all");
				wp_enqueue_style($this->plugin_name . '-design-fonts', plugin_dir_url(dirname(__FILE__)) . 'Frontend/assets/css/font.css', [], $this->version, "all");

				wp_enqueue_script('jquery');

				// datepicker
				wp_enqueue_script($this->plugin_name . '-datepicker', plugin_dir_url(dirname(__FILE__)) . 'includes/datepicker/js/bootstrap-datepicker.js', ['jquery'], '1.0.0', true);

				// letter avatar
				wp_enqueue_script($this->plugin_name . '-letter-avatr', plugin_dir_url(dirname(__FILE__)) . 'includes/letter-avatar/letter.js', [], '1.0.0', false);
				// calendar
				wp_enqueue_script($this->plugin_name . '-calendar-full', plugin_dir_url(dirname(__FILE__)) . 'includes/calendars/calendar-full.js', ['jquery'], $this->version, true);
				include plugin_dir_path(dirname(__FILE__)) . 'Backend/View/Templates/settings-design-staff.php';
			}
		} else {
			include plugin_dir_path(dirname(__FILE__)) . 'Backend/View/Templates/Templates.php';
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

		if (!current_user_can('manage_options')) {
			wp_die(esc_html__('You do not have sufficient permissions to access this page.', 'bookingor'));
		}
		require_once plugin_dir_path(dirname(__FILE__)) . 'Backend/View/Dashboard/DashboardView.php';

		wp_enqueue_script($this->plugin_name . '-steps', plugin_dir_url(dirname(__FILE__)) . 'includes/jquery-steps/jquery.steps.min.js', array('jquery'), $this->version, true);

		wp_enqueue_style($this->plugin_name . '-steps', plugin_dir_url(dirname(__FILE__)) . 'includes/jquery-steps/jquery.steps.css', [], $this->version, "all");
		wp_enqueue_script($this->plugin_name . '-charts-data', plugin_dir_url(dirname(__FILE__)) . 'Backend/assets/js/dashboard/chart.js', array('jquery'), $this->version, true);
		wp_enqueue_script($this->plugin_name . '-charts-show-data', plugin_dir_url(dirname(__FILE__)) . 'Backend/assets/js/dashboard/dashboard.js', array('jquery'), $this->version, true);
	}

	public function admin_starter_installer()
	{
		if (!current_user_can('manage_options')) {
			wp_die(esc_html__('You do not have sufficient permissions to access this page.', 'bookingor'));
		}
		require_once plugin_dir_path(dirname(__FILE__)) . 'Backend/View/starter/starter-installer.php';

		// Enqueue Bootstrap (already loaded by enqueue_styles/scripts in many cases, but ensuring dependency)
		// Note: AdminRoute::enqueue_styles/scripts are registered globally for admin pages effectively via loader usually, 
		// but here we just need to make sure our specific assets are loaded.

		// Custom Wizard Assets
		wp_enqueue_style($this->plugin_name . '-starter-css', plugin_dir_url(dirname(__FILE__)) . 'Backend/assets/css/starter.css', array(), $this->version, "all");

		// Timepicker Assets
		wp_enqueue_style($this->plugin_name . '-jquery-timepicker', plugin_dir_url(dirname(__FILE__)) . 'includes/jonthornton-jquery-timepicker/css/jquery.timepicker.css', '1.0', 'all');
		wp_enqueue_script($this->plugin_name . '-admin-clock-time', plugin_dir_url(dirname(__FILE__)) . 'includes/jonthornton-jquery-timepicker/js/jquery.timepicker.js', array('jquery'), '1.0.0', true);

		wp_enqueue_script($this->plugin_name . '-starter-js', plugin_dir_url(dirname(__FILE__)) . 'Backend/assets/js/starter/starter.js', array('jquery'), $this->version, true);

		$ajax_nonce = wp_create_nonce('bookingor_ajax_nonce');

		global $wpdb;
		$services_table = $wpdb->prefix . self::$dp_prefix . 'services';
		$services_count = $wpdb->get_var("SELECT COUNT(*) FROM {$services_table}");

		wp_localize_script($this->plugin_name . '-starter-js', 'bookingor_starter_local', array('ajax_url' => admin_url('admin-ajax.php'), 'nonce' => $ajax_nonce, 'services_count' => (int)$services_count));
	}

	/**
	 * Renders the business details page.
	 *
	 * @since 1.0.0
	 */
	public function admin_booking_business_details()
	{
		if (!current_user_can('manage_options')) {
			wp_die(esc_html__('You do not have sufficient permissions to access this page.', 'bookingor'));
		} else {
			$this->business_icon = plugin_dir_url(dirname(__FILE__)) . 'Backend/assets/images/icons-business.jpg';
			include plugin_dir_path(dirname(__FILE__)) . 'Backend/View/BusinessProfile/BusinessProfile.php';
			wp_enqueue_script($this->plugin_name . '-business-profile', plugin_dir_url(dirname(__FILE__)) . 'Backend/assets/js/business-profile/business-profile.js', array('jquery'), $this->version, true);
		}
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
		if (!current_user_can('manage_options')) {
			wp_die(esc_html__('You do not have sufficient permissions to access this page.', 'bookingor'));
		}
		require_once plugin_dir_path(dirname(__FILE__)) . 'Backend/View/Category/CategoryView.php';
		require_once plugin_dir_path(dirname(__FILE__)) . 'Backend/View/Category/CategoryCreate.php';
		require_once plugin_dir_path(dirname(__FILE__)) . 'Backend/View/Category/CategoryEdit.php';
		wp_enqueue_script($this->plugin_name . '-category-back', plugin_dir_url(dirname(__FILE__)) . 'Backend/assets/js/category/category.js', array('jquery'), $this->version, true);
	}
	/**
	 * Admin booking coupon
	 *
	 * This function is used to create, edit and view coupon
	 *
	 * It loads the add-on helper class and includes the coupon_create.php, coupon_edit.php or coupon_view.php partials
	 * based on the $_GET['type'] parameter.
	 *
	 * It also enqueues the coupon.js script
	 *
	 * @since 1.0.0
	 */
	public function admin_booking_coupon()
	{
		if (!current_user_can('manage_options')) {
			wp_die(esc_html__('You do not have sufficient permissions to access this page.', 'bookingor'));
		}
		require_once plugin_dir_path(__FILE__) . './partials/coupon/coupon_view.php';
		require_once plugin_dir_path(__FILE__) . './partials/coupon/coupon_create.php';
		require_once plugin_dir_path(__FILE__) . './partials/coupon/coupon_edit.php';
		wp_enqueue_script($this->plugin_name . '-coupon', plugin_dir_url(dirname(__FILE__)) . 'Backend/assets/js/coupon/coupon.js', array('jquery'), $this->version, true);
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
		if (!current_user_can('manage_options')) {
			wp_die(esc_html__('You do not have sufficient permissions to access this page.', 'bookingor'));
		}
		if (isset($_GET['type']) && $_GET['type'] === 'add-service') {
			if (isset($_POST['nonce'])) {
				if (!wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nonce'])), 'bookingor_ajax_nonce')) {
					$response = [
						'status' => htmlspecialchars('error'),
						'message' => htmlspecialchars('Nonce verification failed.')
					];
				}
			}
			include plugin_dir_path(dirname(__FILE__)) . 'Backend/View/Services/ServiceCreate.php';
		} else if (isset($_GET['type']) && $_GET['type'] === 'edit-service') {
			if (isset($_POST['nonce'])) {
				if (!wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nonce'])), 'bookingor_ajax_nonce')) {
					$response = [
						'status' => htmlspecialchars('error'),
						'message' => htmlspecialchars('Nonce verification failed.')
					];
				}
			}
			include plugin_dir_path(dirname(__FILE__)) . 'Backend/View/Services/ServiceEdit.php';
		} else {
			include plugin_dir_path(dirname(__FILE__)) . 'Backend/View/Services/ServiceView.php';
		}

		if (is_plugin_active("bookingor-service-schedule/bookingor-service-schedule.php")) {
			$file_path = plugins_url('bookingor-service-schedule/app/assets/js/service-schedule-admin.js');
			wp_enqueue_script($this->plugin_name . '-services-schedule', $file_path, array(), '1.0.0', true);
		}

		wp_enqueue_script($this->plugin_name . '-services-back', plugin_dir_url(dirname(__FILE__)) . 'Backend/assets/js/service/service.js', array('jquery'), $this->version, true);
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
		if (!current_user_can('manage_options')) {
			wp_die(esc_html__('You do not have sufficient permissions to access this page.', 'bookingor'));
		}
		require_once plugin_dir_path(dirname(__FILE__)) . 'Backend/View/Settings/Settings.php';
		wp_enqueue_script($this->plugin_name . '-settings-back', plugin_dir_url(dirname(__FILE__)) . 'Backend/assets/js/settings/settings.js', array('jquery'), $this->version, true);
		wp_enqueue_script($this->plugin_name . '-integration', plugin_dir_url(dirname(__FILE__)) . 'Backend/assets/js/settings/integration.js', array('jquery'), $this->version, true);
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
		if (!current_user_can('manage_options')) {
			wp_die(esc_html__('You do not have sufficient permissions to access this page.', 'bookingor'));
		}
		if (isset($_GET['type']) && $_GET['type'] === 'add-team') {
			if (isset($_POST['nonce'])) {
				if (!wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nonce'])), 'bookingor_ajax_nonce')) {
					$response = [
						'status' => htmlspecialchars('error'),
						'message' => htmlspecialchars('Nonce verification failed.')
					];
				}
			}
			include plugin_dir_path(dirname(__FILE__)) . 'Backend/View/Staff/StaffCreate.php';
		} else if (isset($_GET['type']) && $_GET['type'] === 'edit-team') {
			if (isset($_POST['nonce'])) {
				if (!wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nonce'])), 'bookingor_ajax_nonce')) {
					$response = [
						'status' => htmlspecialchars('error'),
						'message' => htmlspecialchars('Nonce verification failed.')
					];
				}
			}
			include plugin_dir_path(dirname(__FILE__)) . 'Backend/View/Staff/StaffEdit.php';
		} else {
			include plugin_dir_path(dirname(__FILE__)) . 'Backend/View/Staff/StaffView.php';
		}
		wp_enqueue_script($this->plugin_name . '-admin-staff', plugin_dir_url(dirname(__FILE__)) . 'Backend/assets/js/staff/staff.js', array('jquery'), $this->version, true);
		wp_enqueue_script($this->plugin_name . '-year-calender', plugin_dir_url(dirname(__FILE__)) . 'includes/year-calendar/js/js-year-calendar.js', array('jquery'), $this->version, true);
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
		if (!current_user_can('manage_options')) {
			wp_die(esc_html__('You do not have sufficient permissions to access this page.', 'bookingor'));
		}
		include plugin_dir_path(dirname(__FILE__)) . 'Backend/View/Payment/PaymentView.php';
		wp_enqueue_script('payment', plugin_dir_url(dirname(__FILE__)) . 'Backend/assets/js/payment/payment.js', array('jquery'), $this->version, true);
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
		if (!current_user_can('manage_options')) {
			wp_die(esc_html__('You do not have sufficient permissions to access this page.', 'bookingor'));
		}
		wp_enqueue_style($this->plugin_name . '-quill-css', plugin_dir_url(dirname(__FILE__)) . 'Backend/View/Notification/assets/css/quill.snow.css', array(), "1.3.7", 'all');
		wp_enqueue_script($this->plugin_name . '-email-notifi', plugin_dir_url(dirname(__FILE__)) . 'Backend/View/Notification/assets/js/notification.js', array('jquery'), $this->version, true);
		wp_enqueue_script($this->plugin_name . '-quill-editor', plugin_dir_url(dirname(__FILE__)) . 'Backend/View/Notification/assets/js/quill.js', array('jquery'), $this->version, true);
		wp_enqueue_script($this->plugin_name . '-quill-code', plugin_dir_url(dirname(__FILE__)) . 'Backend/assets/js/notification/quill-add.js', array('jquery'), $this->version, true);
		include plugin_dir_path(dirname(__FILE__)) . 'Backend/View/Notification/Notification.php';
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
		if (!current_user_can('manage_options')) {
			wp_die(esc_html__('You do not have sufficient permissions to access this page.', 'bookingor'));
		}

		include plugin_dir_path(dirname(__FILE__)) . 'Backend/View/Location/LocationView.php';
		include plugin_dir_path(dirname(__FILE__)) . 'Backend/View/Location/LocationCreate.php';
		include plugin_dir_path(dirname(__FILE__)) . 'Backend/View/Location/LocationEdit.php';
		wp_enqueue_script($this->plugin_name . '-bk-location', plugin_dir_url(dirname(__FILE__)) . 'Backend/assets/js/location/backend-location.js', array('jquery'), $this->version, true);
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
		if (!current_user_can('manage_options')) {
			wp_die(esc_html__('You do not have sufficient permissions to access this page.', 'bookingor'));
		}
		include plugin_dir_path(dirname(__FILE__)) . 'Backend/View/Customer/Customer.php';
		wp_enqueue_script($this->plugin_name . '-customer', plugin_dir_url(dirname(__FILE__)) . 'Backend/assets/js/customer/customer.js', array('jquery'), $this->version, true);
	}
	public function admin_booking_detail()
	{
		wp_enqueue_script($this->plugin_name . '-booking', plugin_dir_url(dirname(__FILE__)) . 'Backend/assets/js/booking/booking.js', array('jquery'), $this->version, true);
		include plugin_dir_path(dirname(__FILE__)) . 'Backend/View/Bookings/BookingsView.php';
	}

	/**
	 * Renders the Custom Fields promotional page.
	 *
	 * @since 1.0.0
	 */
	public function admin_booking_custom_fields()
	{
		if (!current_user_can('manage_options')) {
			wp_die(esc_html__('You do not have sufficient permissions to access this page.', 'bookingor'));
		}
		include plugin_dir_path(dirname(__FILE__)) . 'Backend/View/CustomFields/CustomFields.php';
	}
	public function email_data_insert()
	{
		global $wpdb;
		self::$bookedingorDb = $wpdb;
		$table_name = $wpdb->prefix . self::$dp_prefix . 'notifications';
		$dataArray = HelperControl::email_seeder_customer();
		// Data does not exist, insert it
		foreach ($dataArray as $data) {
			self::$bookedingorDb->insert($table_name, self::$bookedingorDb->prepare($data));
			$my_id = $wpdb->insert_id;
		}
	}

	/**
	 * Check for activation redirect transient and redirect if exists.
	 *
	 * @since 1.0.0
	 */
	public function check_activation_redirect()
	{
		if (get_transient('bookingor_activation_redirect')) {
			delete_transient('bookingor_activation_redirect');
			wp_safe_redirect(admin_url('admin.php?page=bookingor-starter-installer'));
			exit;
		}
	}

	/**
	 * Render the deactivation feedback modal HTML.
	 *
	 * @since 1.0.0
	 */
	public function render_deactivate_feedback_modal()
	{
		global $pagenow;
		if ('plugins.php' !== $pagenow) {
			return;
		}
?>
		<div id="bookingor-deactivate-feedback-modal" class="bookingor-feedback-overlay" style="display: none;">
			<div class="dialog-widget-content dialog-lightbox-widget-content bookingor-feedback-modal">
				<div class="dialog-header dialog-lightbox-header">
					<div id="bookingor-deactivate-feedback-dialog-header">
						<span class="dashicons dashicons-feedback" style="font-size: 20px; width: 20px; height: 20px; color: #4f46e5;"></span>
						<span id="bookingor-deactivate-feedback-dialog-header-title"><?php esc_html_e('Quick Feedback', 'bookingor'); ?></span>
					</div>
					<button class="dialog-close">&times;</button>
				</div>
				<div class="dialog-message dialog-lightbox-message">
					<form id="bookingor-deactivate-feedback-dialog-form" method="post">
						<div id="bookingor-deactivate-feedback-dialog-form-caption">
							<?php esc_html_e('If you have a moment, please share why you are deactivating Bookingor:', 'bookingor'); ?>
						</div>
						<div id="bookingor-deactivate-feedback-dialog-form-body">
							<div class="elementor-deactivate-feedback-dialog-input-wrapper">
								<input id="bookingor-deactivate-feedback-no_longer_needed" class="bookingor-deactivate-feedback-dialog-input" type="radio" name="reason_key" value="no_longer_needed">
								<label for="bookingor-deactivate-feedback-no_longer_needed" class="bookingor-deactivate-feedback-dialog-label"><?php esc_html_e('I no longer need the plugin', 'bookingor'); ?></label>
							</div>
							<div class="elementor-deactivate-feedback-dialog-input-wrapper">
								<input id="bookingor-deactivate-feedback-found_a_better_plugin" class="bookingor-deactivate-feedback-dialog-input" type="radio" name="reason_key" value="found_a_better_plugin">
								<label for="bookingor-deactivate-feedback-found_a_better_plugin" class="bookingor-deactivate-feedback-dialog-label"><?php esc_html_e('I found a better plugin', 'bookingor'); ?></label>
								<input class="bookingor-feedback-text" type="text" name="reason_found_a_better_plugin" placeholder="<?php esc_attr_e('Please share which plugin', 'bookingor'); ?>" style="display: none;">
							</div>
							<div class="elementor-deactivate-feedback-dialog-input-wrapper">
								<input id="bookingor-deactivate-feedback-couldnt_get_the_plugin_to_work" class="bookingor-deactivate-feedback-dialog-input" type="radio" name="reason_key" value="couldnt_get_the_plugin_to_work">
								<label for="bookingor-deactivate-feedback-couldnt_get_the_plugin_to_work" class="bookingor-deactivate-feedback-dialog-label"><?php esc_html_e("I couldn't get the plugin to work", 'bookingor'); ?></label>
							</div>
							<div class="elementor-deactivate-feedback-dialog-input-wrapper">
								<input id="bookingor-deactivate-feedback-temporary_deactivation" class="bookingor-deactivate-feedback-dialog-input" type="radio" name="reason_key" value="temporary_deactivation">
								<label for="bookingor-deactivate-feedback-temporary_deactivation" class="bookingor-deactivate-feedback-dialog-label"><?php esc_html_e("It's a temporary deactivation", 'bookingor'); ?></label>
							</div>
							<div class="elementor-deactivate-feedback-dialog-input-wrapper">
								<input id="bookingor-deactivate-feedback-bookingor_pro" class="bookingor-deactivate-feedback-dialog-input" type="radio" name="reason_key" value="bookingor_pro">
								<label for="bookingor-deactivate-feedback-bookingor_pro" class="bookingor-deactivate-feedback-dialog-label"><?php esc_html_e('I have Bookingor Pro', 'bookingor'); ?></label>
								<div class="bookingor-feedback-text" style="display: none;">
									<?php esc_html_e("Wait! Don't deactivate Bookingor. You have to activate both Bookingor and Bookingor Pro in order for the plugin to work.", 'bookingor'); ?>
								</div>
							</div>
							<div class="elementor-deactivate-feedback-dialog-input-wrapper">
								<input id="bookingor-deactivate-feedback-other" class="bookingor-deactivate-feedback-dialog-input" type="radio" name="reason_key" value="other">
								<label for="bookingor-deactivate-feedback-other" class="bookingor-deactivate-feedback-dialog-label"><?php esc_html_e('Other', 'bookingor'); ?></label>
								<input class="bookingor-feedback-text" type="text" name="reason_other" placeholder="<?php esc_attr_e('Please share the reason', 'bookingor'); ?>" style="display: none;">
							</div>
						</div>
					</form>
				</div>
				<div class="dialog-buttons-wrapper dialog-lightbox-buttons-wrapper">
					<button class="dialog-button dialog-cancel"><?php esc_html_e('Cancel', 'bookingor'); ?></button>
					<button class="dialog-button dialog-submit dialog-lightbox-submit" disabled><?php esc_html_e('Submit &amp; Deactivate', 'bookingor'); ?></button>
				</div>
			</div>
		</div>
<?php
	}

	/**
	 * Handles AJAX request for deactivation feedback.
	 *
	 * @since 1.0.0
	 */
	public function bookingor_deactivate_feedback()
	{
		check_ajax_referer('bookingor_deactivate_nonce', 'security');

		if (!current_user_can('activate_plugins')) {
			wp_send_json_error('Unauthorized');
		}

		$reason_key = isset($_POST['reason_key']) ? sanitize_text_field(wp_unslash($_POST['reason_key'])) : '';
		$reason_detail = isset($_POST['reason_detail']) ? sanitize_text_field(wp_unslash($_POST['reason_detail'])) : '';

		// Save feedback locally in options just in case
		$feedbacks = get_option('bookingor_deactivation_feedback', array());
		if (!is_array($feedbacks)) {
			$feedbacks = array();
		}

		$feedbacks[] = array(
			'reason' => $reason_key,
			'detail' => $reason_detail,
			'time'   => current_time('mysql'),
			'user'   => wp_get_current_user()->user_email
		);

		update_option('bookingor_deactivation_feedback', $feedbacks);

		// Send feedback via HTTP POST and wait for completion so CDN/origin does not abort the request
		$current_user = wp_get_current_user();
		$response = wp_remote_post('https://wp.bookingor.com/wp-json/bookingor/v1/deactivate-feedback', array(
			'method'   => 'POST',
			'timeout'  => 15,
			'blocking' => true,
			'headers'  => array(
				'Accept' => 'application/json',
			),
			'body'     => array(
				'reason'       => $reason_key,
				'detail'       => $reason_detail,
				'site_url'     => esc_url_raw(home_url()),
				'user_website' => esc_url_raw($current_user->user_url),
				'admin_email'  => sanitize_email(get_option('admin_email')),
				'version'      => BOOKINGOR_VERSION,
			),
		));

		if (is_wp_error($response)) {
			wp_send_json_error(array(
				'message' => $response->get_error_message(),
			));
		}

		$status_code = wp_remote_retrieve_response_code($response);
		if ($status_code < 200 || $status_code >= 300) {
			wp_send_json_error(array(
				'status_code' => $status_code,
			));
		}

		wp_send_json_success(array(
			'status_code' => $status_code,
		));
	}

	/**
	 * Render Bookingor Cloud integration page
	 *
	 * @since 2.1.8
	 */
	public function admin_bookingor_cloud()
	{
		if (!current_user_can('manage_options')) {
			wp_die(esc_html__('You do not have sufficient permissions to access this page.', 'bookingor'));
		}

		if (!empty($_GET['bookingor_token'])) {
			$incoming_token = sanitize_text_field(trim($_GET['bookingor_token']));
			$incoming_base  = !empty($_GET['cloud_base_url']) ? esc_url_raw(trim($_GET['cloud_base_url'])) : 'https://bookingor.com';
			\Bookingor\Backend\Controller\Cloud\CloudControl::connect_with_token($incoming_token, $incoming_base);
			wp_safe_redirect(admin_url('admin.php?page=bookingor-cloud&connected=1'));
			exit;
		}

		$cloud_js_path = plugin_dir_path(dirname(__FILE__)) . 'Backend/assets/js/cloud/cloud.js';
		$cloud_js_ver  = file_exists($cloud_js_path) ? filemtime($cloud_js_path) : $this->version;
		wp_enqueue_script($this->plugin_name . '-cloud-js', plugin_dir_url(dirname(__FILE__)) . 'Backend/assets/js/cloud/cloud.js', array('jquery'), $cloud_js_ver, true);
		wp_localize_script($this->plugin_name . '-cloud-js', 'bookingor_cloud_vars', array(
			'ajaxurl'   => admin_url('admin-ajax.php'),
			'nonce'     => wp_create_nonce('bookingor_ajax_nonce'),
			'site_url'  => home_url(),
			'site_name' => get_bloginfo('name'),
		));

		include plugin_dir_path(dirname(__FILE__)) . 'Backend/View/Cloud/CloudView.php';
	}
}
