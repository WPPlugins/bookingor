<?php
// Exit if accessed directly
if (! defined('ABSPATH')) exit;
/**
 * The public-facing functionality of the plugin.
 *
 * @link       The Creative Next
 * @since      1.0.0
 *
 * @package    Bookingor
 * @subpackage Bookingor/public
 */
/**
 * The public-facing functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the public-facing stylesheet and JavaScript.
 *
 * @package    Bookingor
 * @subpackage Bookingor/public
 * @author     Bookingor.com
 */
require_once plugin_dir_path(__FILE__) . './../helper/add-on.php';
class Bookingor_Public
{
	/**
	 * The name of the plugin.
	 *
	 * @since 1.0.0
	 * @access private
	 * @var string $plugin_name The name of the plugin.
	 */
	private $plugin_name;

	/**
	 * The service configuration.
	 *
	 * @since 1.0.0
	 * @access public
	 * @var mixed $f_service The service configuration.
	 */
	public $f_service;


	/**
	 * The all services configuration.
	 *
	 * @since 1.0.0
	 * @access public
	 * @var mixed $f_service_all The all services configuration.
	 */
	public $f_service_all;

	/**
	 * The staff configuration.
	 *
	 * @since 1.0.0
	 * @access public
	 * @var mixed $f_staff The staff configuration.
	 */
	public $f_staff;

	/**
	 * The staff assignment configuration.
	 *
	 * @since 1.0.0
	 * @access public
	 * @var mixed $f_staff_assign The staff assignment configuration.
	 */
	public $f_staff_assign;

	/**
	 * The final staff assignment configuration.
	 *
	 * @since 1.0.0
	 * @access public
	 * @var mixed $final_staff_assign The final staff assignment configuration.
	 */
	public $final_staff_assign;

	/**
	 * The location configuration.
	 *
	 * @since 1.0.0
	 * @access public
	 * @var mixed $f_location The location configuration.
	 */
	public $f_location;

	/**
	 * The service duration configuration.
	 *
	 * @since 1.0.0
	 * @access public
	 * @var mixed $f_service_duration The service duration configuration.
	 */
	public $f_service_duration;

	/**
	 * The daily time configuration.
	 *
	 * @since 1.0.0
	 * @access public
	 * @var mixed $f_daily_time The daily time configuration.
	 */
	public $f_daily_time;

	/**
	 * The currency symbol configuration.
	 *
	 * @since 1.0.0
	 * @access public
	 * @var mixed $f_currency_symbol The currency symbol configuration.
	 */
	public $f_currency_symbol;

	/**
	 * The select daily time configuration.
	 *
	 * @since 1.0.0
	 * @access public
	 * @var mixed $f_select_daily_time The select daily time configuration.
	 */
	public $f_select_daily_time;

	/**
	 * The start time even configuration.
	 *
	 * @since 1.0.0
	 * @access public
	 * @var mixed $start_time_even The start time even configuration.
	 */
	public $start_time_even;

	/**
	 * The PayPal image configuration.
	 *
	 * @since 1.0.0
	 * @access public
	 * @var mixed $f_image_paypal The PayPal image configuration.
	 */
	public $f_image_paypal;

	/**
	 * The default image configuration.
	 *
	 * @since 1.0.0
	 * @access public
	 * @var mixed $f_image_default The default image configuration.
	 */
	public $f_image_default;

	/**
	 * The default staff image configuration.
	 *
	 * @since 1.0.0
	 * @access public
	 * @var mixed $f_default_staff_img The default staff image configuration.
	 */
	public $f_default_staff_img;
	/**
	 * The version of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $version    The current version of this plugin.
	 */
	private $version;
	/**
	 * Initialize the class and set its properties.
	 *
	 * @since    1.0.0
	 * @param      string    $plugin_name       The name of the plugin.
	 * @param      string    $version    The version of this plugin.
	 */
	public function __construct($plugin_name, $version)
	{
		$this->plugin_name = $plugin_name;
		$this->version = $version;
	}
	/**
	 * Register the stylesheets for the public-facing side of the site.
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

		wp_enqueue_style('jquery-ui-slider', plugin_dir_url(dirname(__FILE__)) . 'includes/jquery/jquery-ui.css', [], '1.12.1', 'all');

		if (has_shortcode(get_the_content(), 'BOOKINGOR_DESIGN_1')) {
			wp_enqueue_style($this->plugin_name . '-design-1', plugin_dir_url(__FILE__) . 'css/design-1/design-1.css', [], $this->version, "all");
			wp_enqueue_style($this->plugin_name . '-bootstrap', plugin_dir_url(dirname(__FILE__)) . 'includes/bootstrap/bootstrap.min.css', [], '5.3.3', 'all');
		}
		if (has_shortcode(get_the_content(), 'BOOKINGOR_DESIGN_2')) {
			wp_enqueue_style($this->plugin_name . '-design-2', plugin_dir_url(__FILE__) . 'css/design-2/design-2.css', [], $this->version, "all");
			wp_enqueue_style($this->plugin_name . '-bootstrap', plugin_dir_url(dirname(__FILE__)) . 'includes/bootstrap/bootstrap.min.css', [], '5.3.3', 'all');
		}
		if (has_shortcode(get_the_content(), 'BOOKINGOR_DESIGN_3')) {
			wp_enqueue_style($this->plugin_name . '-design-3', plugin_dir_url(__FILE__) . 'css/design-3/design-3.css', [], $this->version, "all");
			wp_enqueue_style($this->plugin_name . '-bootstrap', plugin_dir_url(dirname(__FILE__)) . 'includes/bootstrap/bootstrap.min.css', [], '5.3.3', 'all');
		}
		if (has_shortcode(get_the_content(), 'BOOKINGOR_DESIGN_4')) {
			wp_enqueue_style($this->plugin_name . '-bootstraps', plugin_dir_url(dirname(__FILE__)) . 'includes/bootstrap/bootstrap.min.css', [], '5.3.3', 'all');
			wp_enqueue_style($this->plugin_name . '-design-4', plugin_dir_url(__FILE__) . 'css/design-4/design-4.css', [], $this->version, "all");
		}
		if (has_shortcode(get_the_content(), 'BOOKINGOR_DESIGN_5')) {
			wp_enqueue_style($this->plugin_name . '-design-5', plugin_dir_url(__FILE__) . 'css/design-5/design-5.css', [], $this->version, "all");
			wp_enqueue_style($this->plugin_name . '-bootstrap', plugin_dir_url(dirname(__FILE__)) . 'includes/bootstrap/bootstrap.min.css', [], '5.3.3', 'all');
		}
		if (has_shortcode(get_the_content(), 'BOOKINGOR_DESIGN_6')) {
			wp_enqueue_style($this->plugin_name . '-design-6', plugin_dir_url(__FILE__) . 'css/design-6/design-6.css', [], $this->version, "all");
			wp_enqueue_style($this->plugin_name . '-bootstrap', plugin_dir_url(dirname(__FILE__)) . 'includes/bootstrap/bootstrap.min.css', [], '5.3.3', 'all');
		}
	}
	/**
	 * Register the JavaScript for the public-facing side of the site.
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


		wp_enqueue_script('jquery');
		wp_enqueue_script('jquery-ui-slider');
		if (has_shortcode(get_the_content(), 'BOOKINGOR_DESIGN_1')) {
			wp_enqueue_script($this->plugin_name . '-ultis', plugin_dir_url(dirname(__FILE__)) . 'includes/inter-tel/js/intlTelInput-jquery.min.js', ['jquery'], $this->version, false);
			wp_enqueue_script($this->plugin_name . '-bootstrap', plugin_dir_url(dirname(__FILE__)) . 'includes/bootstrap/bootstrap.bundle.min.js', ['jquery'], '5.3.3', true);
			wp_enqueue_script($this->plugin_name . '-design-1', plugin_dir_url(__FILE__) . 'js/design-1/design-1.js', ['jquery'], $this->version, true);
		}
		if (has_shortcode(get_the_content(), 'BOOKINGOR_DESIGN_2')) {
			wp_enqueue_script($this->plugin_name . '-design-2-js', plugin_dir_url(__FILE__) . 'js/design-2/design-2.js', ['jquery'], $this->version, true);
			wp_enqueue_script($this->plugin_name . '-ultis', plugin_dir_url(dirname(__FILE__)) . 'includes/inter-tel/js/intlTelInput-jquery.min.js', ['jquery'], $this->version, false);
			wp_enqueue_script($this->plugin_name . '-bootstrap', plugin_dir_url(dirname(__FILE__)) . 'includes/bootstrap/bootstrap.bundle.min.js', ['jquery'], '5.3.3', true);
		}
		if (has_shortcode(get_the_content(), 'BOOKINGOR_DESIGN_3')) {
			wp_enqueue_script($this->plugin_name . '-design-3', plugin_dir_url(__FILE__) . 'js/design-3/design-3.js', ['jquery'], $this->version, true);
			wp_enqueue_script($this->plugin_name . '-ultis', plugin_dir_url(dirname(__FILE__)) . 'includes/inter-tel/js/intlTelInput-jquery.min.js', ['jquery'], $this->version, false);
			wp_enqueue_script($this->plugin_name . '-bootstrap', plugin_dir_url(dirname(__FILE__)) . 'includes/bootstrap/bootstrap.bundle.min.js', ['jquery'], '5.3.3', true);
		}

		if (has_shortcode(get_the_content(), 'BOOKINGOR_DESIGN_4')) {
			wp_enqueue_script($this->plugin_name . '-design-4', plugin_dir_url(__FILE__) . 'js/design-4/design-4.js', ['jquery'], $this->version, true);
			wp_localize_script($this->plugin_name . '-design-4', 'TCN_BIND_FRONT', array('GET_URL' => admin_url('admin-ajax.php')));
			wp_enqueue_script($this->plugin_name . '-ultis', plugin_dir_url(dirname(__FILE__)) . 'includes/inter-tel/js/intlTelInput-jquery.min.js', ['jquery'], $this->version, false);
			wp_enqueue_script($this->plugin_name . '-bootstrap', plugin_dir_url(dirname(__FILE__)) . 'includes/bootstrap/bootstrap.bundle.min.js', ['jquery'], '5.3.3', true);
		}

		if (has_shortcode(get_the_content(), 'BOOKINGOR_DESIGN_6')) {
			wp_enqueue_script($this->plugin_name . '-design-6', plugin_dir_url(__FILE__) . 'js/design-6/design-6.js', ['jquery'], $this->version, true);
			wp_enqueue_script($this->plugin_name . '-ultis', plugin_dir_url(dirname(__FILE__)) . 'includes/inter-tel/js/intlTelInput-jquery.min.js', ['jquery'], $this->version, false);
			wp_enqueue_script($this->plugin_name . '-bootstrap', plugin_dir_url(dirname(__FILE__)) . 'includes/bootstrap/bootstrap.bundle.min.js', ['jquery'], '5.3.3', true);
		}

		if (has_shortcode(get_the_content(), 'BOOKINGOR_DESIGN_5')) {
			wp_enqueue_script($this->plugin_name . '-slick', plugin_dir_url(dirname(__FILE__)) . 'includes/slick/slick.min.js', ['jquery'], $this->version, true);
			wp_enqueue_script($this->plugin_name . '-ultis', plugin_dir_url(dirname(__FILE__)) . 'includes/inter-tel/js/intlTelInput-jquery.min.js', ['jquery'], $this->version, false);
			wp_enqueue_script($this->plugin_name . '-bootstrap', plugin_dir_url(dirname(__FILE__)) . 'includes/bootstrap/bootstrap.bundle.min.js', ['jquery'], '5.3.3', true);
		}
		if (function_exists('is_wc_endpoint_url')) {
			if (is_wc_endpoint_url('order-received')) {
				wp_localize_script('jquery', 'TCN_BIND_FRONT', array('GET_URL' => admin_url('admin-ajax.php')));
			}
		}
	}
	/**
	 * Booking form design 1
	 *
	 * @param array $atts {
	 *     @type string $service
	 * }
	 *
	 * @return string
	 */
	public function bp_booking_design_one($atts)
	{
		$atts = shortcode_atts(array(
			'service' => '',
		), $atts);
		$service_get_id = $atts['service'];
		BK_NGOR_serviceController_front::bp_front_services_view($service_get_id);
		ob_start();
		wp_enqueue_script('jquery');
		wp_enqueue_script('tcn_admin_jquery_ajx', plugin_dir_url(__FILE__) . 'js/design-ajax-load.js', ['jquery'], $this->version, true);
		wp_enqueue_script($this->plugin_name . '-validate-d-1', plugin_dir_url(__FILE__) . 'js/customer/customer-validate.js', ['jquery'], $this->version, true);
		wp_enqueue_script($this->plugin_name . '-datepicker', plugins_url('./../includes/datepicker/js/bootstrap-datepicker.js', __FILE__), ['jquery'], '1.10.0', true);
		// inter tel
		wp_enqueue_style($this->plugin_name . '-inter-tel', plugin_dir_url(__FILE__) . 'css/inter-tel/intlTelInput.css', [], $this->version, 'all');
		wp_enqueue_script($this->plugin_name . '-tel-ultis', plugin_dir_url(dirname(__FILE__)) . 'includes/inter-tel/js/intlTelInput-jquery.min.js', ['jquery'], "19.5.7", true);
		wp_enqueue_script($this->plugin_name . '-inter-tel', plugin_dir_url(__FILE__) . 'js/inter-tel/inter-tel.js', ['jquery'], $this->version, true);
		// letter avatar
		wp_enqueue_script($this->plugin_name . '-letter-avatr', plugins_url('./../includes/letter-avatar/letter.js', __FILE__), [], '1.0.0', true);
		// calendar
		wp_enqueue_script($this->plugin_name . '-calendar-full', plugin_dir_url(dirname(__FILE__)) . 'includes/calendars/calendar-full.js', ['jquery'], $this->version, true);
		$this->f_image_default = plugin_dir_url(__DIR__) . 'public/images/cate-serv.jpg';
		$this->f_default_staff_img = plugin_dir_url(__DIR__) . 'public/images/staff-icon.jpg';
$get_design_id = 1;
		include_once 'partials/' . $this->plugin_name . '-design-1.php';
		wp_localize_script('tcn_admin_jquery_ajx', 'TCN_BIND_FRONT', ['GET_URL' => admin_url('admin-ajax.php')]);
		return ob_get_clean();
	}

	/**
	 * Booking form design 2
	 *
	 * @param array $atts {
	 *     @type string $service
	 * }
	 *
	 * @return string
	 */
	public function bp_booking_design_two($atts)
	{
		$atts = shortcode_atts(array(
			'service' => '',
		), $atts);
		$service_get_id = $atts['service'];
		BK_NGOR_serviceController_front::bp_front_services_view($service_get_id);
		// ob_start();
		$abc = new Glue_add_on();
		wp_enqueue_style($this->plugin_name . '-inter-tel', plugin_dir_url(__FILE__) . 'css/inter-tel/intlTelInput.css', [], $this->version, 'all');
		// datepicker
		wp_enqueue_style($this->plugin_name . '-datepicker', plugin_dir_url(dirname(__FILE__)) . 'includes/datepicker/css/bootstrap-datepicker.css', '1.0', 'all');
		ob_start();
		wp_enqueue_script('jquery');
		wp_enqueue_script('tcn_admin_jquery_ajx', plugin_dir_url(__FILE__) . 'js/design-ajax-load.js', ['jquery'], $this->version, true);
		wp_enqueue_script($this->plugin_name . '-validate-d-2', plugin_dir_url(__FILE__) . 'js/customer/customer-validate.js', ['jquery'], $this->version, true);
		// datepicker
		wp_enqueue_script($this->plugin_name . '-datepicker', plugins_url('./../includes/datepicker/js/bootstrap-datepicker.js', __FILE__), ['jquery'], '1.0.0', true);
		// inter tel
		wp_enqueue_script($this->plugin_name . '-tel-ultis', plugin_dir_url(dirname(__FILE__)) . 'includes/inter-tel/js/intlTelInput-jquery.min.js',  ['jquery'], "19.5.7", true);
		wp_enqueue_script($this->plugin_name . 'inter-tel', plugin_dir_url(__FILE__) . 'js/inter-tel/inter-tel.js', ['jquery'], $this->version, true);
		// letter avatar
		wp_enqueue_script($this->plugin_name . '-letter-avatr', plugins_url('./../includes/letter-avatar/letter.js', __FILE__), [], '1.0.0', true);
		// calendar
		wp_enqueue_script($this->plugin_name . '-calendar-full', plugin_dir_url(dirname(__FILE__)) . 'includes/calendars/calendar-full.js', ['jquery'], $this->version, true);
		$this->f_image_default = plugin_dir_url(__DIR__) . 'public/images/cate-serv.jpg';
		$this->f_default_staff_img = plugin_dir_url(__DIR__) . 'public/images/staff-icon.jpg';
		$get_design_id = 2;
		include_once 'partials/' . $this->plugin_name . '-design-2.php';
		wp_localize_script('tcn_admin_jquery_ajx', 'TCN_BIND_FRONT', ['GET_URL' => admin_url('admin-ajax.php')]);
		return ob_get_clean();
	}
	/**
	 * Booking form design 4
	 *
	 * @param array $atts {
	 *     @type string $service
	 *     @type string $category
	 * }
	 *
	 * @return string
	 */
	public function bp_booking_design_four($atts)
	{
		ob_start();
		$atts = shortcode_atts(array(
			'service' => '',
			'category' => '',
			'staff' => '',
			'staff_active' => ''
		), $atts);
		$service_get_id = $atts['service'];
		$category_get_id = $atts['category'];
		$staff_get_id = $atts['staff'];
		$staff_active = $atts['staff_active'];
		BK_NGOR_serviceController_front::bp_front_services_view($service_get_id, $category_get_id);
		wp_enqueue_style($this->plugin_name . '-inter-tel', plugin_dir_url(__FILE__) . 'css/inter-tel/intlTelInput.css', [], $this->version, 'all');
		// datepicker
		wp_enqueue_style($this->plugin_name . '-datepicker', plugin_dir_url(dirname(__FILE__)) . 'includes/datepicker/css/bootstrap-datepicker.css', '1.0', 'all');
		wp_enqueue_script('jquery');
		wp_enqueue_script('tcn_admin_jquery_ajx', plugin_dir_url(__FILE__) . 'js/design-ajax-load.js', ['jquery'], $this->version, true);
		wp_enqueue_script($this->plugin_name . '-validate-d-2', plugin_dir_url(__FILE__) . 'js/customer/customer-validate.js', ['jquery'], $this->version, true);
		// datepicker
		wp_enqueue_script($this->plugin_name . '-datepicker', plugins_url('./../includes/datepicker/js/bootstrap-datepicker.js', __FILE__), ['jquery'], '1.0.0', true);
		// inter tel
		wp_enqueue_script($this->plugin_name . '-tel-ultis', plugin_dir_url(dirname(__FILE__)) . 'includes/inter-tel/js/intlTelInput-jquery.min.js', ['jquery'], "19.5.7", true);
		wp_enqueue_script($this->plugin_name . '-inter-tel', plugin_dir_url(__FILE__) . 'js/inter-tel/inter-tel.js', ['jquery'], $this->version, true);
		// letter avatar
		wp_enqueue_script($this->plugin_name . '-letter-avatr', plugins_url('./../includes/letter-avatar/letter.js', __FILE__), [], '1.0.0', true);
		// calendar
		wp_enqueue_script($this->plugin_name . '-calendar-full', plugin_dir_url(dirname(__FILE__)) . 'includes/calendars/calendar-full.js', ['jquery'], $this->version, true);
		$this->f_image_default = plugin_dir_url(__DIR__) . 'public/images/cate-serv.jpg';
		$this->f_default_staff_img = plugin_dir_url(__DIR__) . 'public/images/staff-icon.jpg';
		$get_design_id = 6;
		include_once 'partials/' . $this->plugin_name . '-design-6.php';
		wp_localize_script('tcn_admin_jquery_ajx', 'TCN_BIND_FRONT', ['GET_URL' => admin_url('admin-ajax.php')]);
		return ob_get_clean();
	}
	/**
	 * Booking form design 6
	 *
	 * @param array $atts {
	 *     @type string $service
	 * }
	 *
	 * @return string
	 */
	public function bp_booking_design_six($atts)
	{
		$atts = shortcode_atts(array(
			'service' => '',
		), $atts);
		$service_get_id = $atts['service'];
		$abc = new Glue_add_on();
		BK_NGOR_serviceController_front::bp_front_services_view($service_get_id);
		wp_enqueue_style($this->plugin_name . '-inter-tel', plugin_dir_url(__FILE__) . 'css/inter-tel/intlTelInput.css', [], $this->version, 'all');
		//select2
		wp_enqueue_style($this->plugin_name . '-select2', plugin_dir_url(dirname(__FILE__)) . 'includes/select2/css/select2.css', array(), '1.0', 'all');
		// datepicker
		wp_enqueue_style($this->plugin_name . '-datepicker', plugin_dir_url(dirname(__FILE__)) . 'includes/datepicker/css/bootstrap-datepicker.css', '1.0', 'all');
		wp_enqueue_script('jquery');
		wp_enqueue_script('tcn_admin_jquery_ajx', plugin_dir_url(__FILE__) . 'js/design-ajax-load.js', ['jquery'], $this->version, true);
		wp_enqueue_script($this->plugin_name . '-validate-d-2', plugin_dir_url(__FILE__) . 'js/customer/customer-validate.js', ['jquery'], $this->version, true);
		// datepicker
		wp_enqueue_script($this->plugin_name . '-datepicker', plugins_url('./../includes/datepicker/js/bootstrap-datepicker.js', __FILE__), ['jquery'], '1.0.0', true);
		// inter tel
		wp_enqueue_script($this->plugin_name . '-tel-ultis', plugin_dir_url(dirname(__FILE__)) . 'includes/inter-tel/js/intlTelInput-jquery.min.js', ['jquery'], "19.5.7", true);
		wp_enqueue_script($this->plugin_name . '-inter-tel', plugin_dir_url(__FILE__) . 'js/inter-tel/inter-tel.js', ['jquery'], $this->version, true);
		// letter avatar
		wp_enqueue_script($this->plugin_name . '-letter-avatr', plugins_url('./../includes/letter-avatar/letter.js', __FILE__), [], '1.0.0', true);
		// select2
		wp_enqueue_script($this->plugin_name . '-select2', plugins_url('./../includes/select2/js/select2.min.js', __FILE__), array('jquery'), '5.0.2', true);
		// calendar
		wp_enqueue_script($this->plugin_name . '-calendar-full', plugin_dir_url(dirname(__FILE__)) . 'includes/calendars/calendar-full.js', ['jquery'], $this->version, true);
		$this->f_image_default = plugin_dir_url(__DIR__) . 'public/images/cate-serv.jpg';
		$this->f_default_staff_img = plugin_dir_url(__DIR__) . 'public/images/staff-icon.jpg';
		ob_start();
		$get_design_id = 3;
		include_once 'partials/' . $this->plugin_name . '-design-3.php';
		wp_localize_script('tcn_admin_jquery_ajx', 'TCN_BIND_FRONT', ['GET_URL' => admin_url('admin-ajax.php')]);
		return ob_get_clean();
	}
	/**
	 * Booking form design 7
	 *
	 * @param array $atts {
	 *     @type string $service
	 * }
	 *
	 * @return string
	 */
	public function bp_booking_design_seven($atts)
	{
		ob_start();
		$atts = shortcode_atts(array(
			'service' => '',
		), $atts);
		$service_get_id = $atts['service'];
		$abc = new Glue_add_on();
		wp_enqueue_script('jquery');
		BK_NGOR_serviceController_front::bp_front_services_view($service_get_id);
		wp_enqueue_style($this->plugin_name . '-inter-tel', plugin_dir_url(__FILE__) . 'css/inter-tel/intlTelInput.css', [], $this->version, 'all');
		// datepicker
		wp_enqueue_style($this->plugin_name . '-datepicker', plugin_dir_url(dirname(__FILE__)) . 'includes/datepicker/css/bootstrap-datepicker.css', '1.0', 'all');
		wp_enqueue_script($this->plugin_name . '-validate-d-2', plugin_dir_url(__FILE__) . 'js/customer/customer-validate.js', ['jquery'], $this->version, true);
		// datepicker
		wp_enqueue_script($this->plugin_name . '-datepicker', plugins_url('./../includes/datepicker/js/bootstrap-datepicker.js', __FILE__), ['jquery'], '1.10.0', true);
		// inter tel
		wp_enqueue_script($this->plugin_name . '-tel-ultis', plugin_dir_url(dirname(__FILE__)) . 'includes/inter-tel/js/intlTelInput-jquery.min.js', ['jquery'], "19.5.7", true);
		wp_enqueue_script($this->plugin_name . '-inter-tel', plugin_dir_url(__FILE__) . 'js/inter-tel/inter-tel.js', ['jquery'], $this->version, true);
		// letter avatar
		wp_enqueue_script($this->plugin_name . '-letter-avatr', plugins_url('./../includes/letter-avatar/letter.js', __FILE__), [], '1.0.0', true);
		// calendar
		wp_enqueue_script($this->plugin_name . '-calendar-full', plugin_dir_url(dirname(__FILE__)) . 'includes/calendars/calendar-full.js', ['jquery'], $this->version, true);
		wp_enqueue_script('bookingor-ajax', plugin_dir_url(__FILE__) . 'js/design-ajax-load.js', ['jquery'], $this->version, true);
		$this->f_image_default = plugin_dir_url(__DIR__) . 'public/images/cate-serv.jpg';
		$this->f_default_staff_img = plugin_dir_url(__DIR__) . 'public/images/staff-icon.jpg';
		$get_design_id = 4;
		include_once 'partials/' . $this->plugin_name . '-design-4.php';
		wp_localize_script('bookingor-ajax', 'TCN_BIND_FRONT', ['GET_URL' => admin_url('admin-ajax.php')]);
		return ob_get_clean();
	}
	/**
	 * Booking widget design 8
	 *
	 * @param array $atts {
	 *     @type string $service
	 * }
	 *
	 * @return string
	 */
	public function bookingor_booking_widget($atts)
	{
		$atts = shortcode_atts(array(
			'service' => '',
		), $atts);
		$service_get_id = $atts['service'];
		// css
		wp_enqueue_style($this->plugin_name . '-style', plugin_dir_url(__FILE__) . 'css/design-5/design-5.css', [], $this->version, 'all');
		ob_start();
		wp_enqueue_script('jquery');

		// inter tel
		wp_enqueue_style($this->plugin_name . '-inter-tel', plugin_dir_url(__FILE__) . 'css/inter-tel/intlTelInput.css', [], $this->version, 'all');
		wp_enqueue_script($this->plugin_name . '-tel-ultis', plugin_dir_url(dirname(__FILE__)) . 'includes/inter-tel/js/intlTelInput-jquery.min.js',  ['jquery'], "19.5.7", true);
		wp_enqueue_script($this->plugin_name . '-inter-tel', plugin_dir_url(__FILE__) . 'js/inter-tel/inter-tel.js', ['jquery'], $this->version, true);
		wp_enqueue_script($this->plugin_name . '-widget-moment', plugin_dir_url(dirname(__FILE__)) . 'includes/moment/moment.min.js', ['jquery'], $this->version, true);
		wp_enqueue_script($this->plugin_name . '-widget-calendar', plugin_dir_url(dirname(__FILE__)) . 'includes/calendars/widget-calendar-final.js', ['jquery'], $this->version, true);

		// calendar
		wp_enqueue_script($this->plugin_name . '-widget-script', plugin_dir_url(__FILE__) . 'js/design-5/design-5.js', ['jquery'], $this->version, true);

		//common js
		wp_enqueue_script('bookingor-ajax', plugin_dir_url(__FILE__) . 'js/design-ajax-widget.js', ['jquery'], $this->version, true);
		wp_enqueue_script($this->plugin_name . '-widget-validates', plugin_dir_url(__FILE__) . 'js/design-5/widget-validate.js', ['jquery'], $this->version, true);
		wp_enqueue_script($this->plugin_name . '-widget-modal', plugin_dir_url(__FILE__) . 'js/design-5/widget-validate-modal.js', ['jquery'], $this->version, true);
		wp_enqueue_script($this->plugin_name . '-validate-customer-2', plugin_dir_url(__FILE__) . 'js/customer/customer-validate.js', ['jquery'], $this->version, true);
		include_once 'partials/' . $this->plugin_name . '-design-5.php';
		wp_localize_script('bookingor-ajax', 'TCN_BIND_FRONT', ['GET_URL' => admin_url('admin-ajax.php')]);
		return ob_get_clean();
	}
}
