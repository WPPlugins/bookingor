<?php

/**
 *
 * @link              Bookingor
 * @since             1.0.11
 * @package           Bookingor
 *
 * @wordpress-plugin
 * Plugin Name:       Booking System for Appointment Calendar, Meeting Scheduler and WooCommerce Bookings - Bookingor
 * Description:       Bookingor is an all-in-one appointment and booking management system. Streamline scheduling processes for any business or individuals. Bookingor helps you efficiently handle bookings, save time, and enhance the customer experience.
 * Version:           1.0.11
 * License:           GPL-2.0+
 * Tags:              booking, appointment, booking System, Schedule appointment, calendar, scheduling
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
 * Author:            Bookingor.com
 * Author URI:        https://bookingor.com
 * Text Domain:       bookingor
 * Domain Path:       /languages
 * Requires at least: 3.4 
 * Requires PHP:      7.2 

 * 
 */

// If this file is called directly, abort.
if (! defined('WPINC')) {
	die;
}

/**
 * Currently plugin version.
 */
define('BOOKINGOR_VERSION', '1.0.11');

/**
 * The code that runs during plugin activation.
 * This action is documented in includes/class-bookingor-activator.php
 */
function allow_on_bookingor()
{
	ob_start();
	require_once plugin_dir_path(__FILE__) . 'includes/class-bookingor-activator.php';
	require_once plugin_dir_path(__FILE__) . 'includes/class-bookingor-seeder.php';
	Bookingor_Activator::activate();


	// if (empty(BookingorSeeder::category_seeder())) {
	// 	BookingorSeeder::category_seeder();
	// }
	// if (empty(BookingorSeeder::services_seeder())) {
	// 	BookingorSeeder::services_seeder();
	// }

	// if (empty(BookingorSeeder::staff_seeder())) {
	// 	BookingorSeeder::staff_seeder();
	// }
	// if (empty(BookingorSeeder::location_seeder())) {
	// 	BookingorSeeder::location_seeder();
	// }

	if (empty(Bookingor_Activator::email_data_insert())) {
		Bookingor_Activator::email_data_insert();
	}
	Bookingor_Activator::default_settings_insert();
	ob_get_clean();
}

/**
 * The code that runs during plugin deactivation.
 * This action is documented in includes/class-bookingor-deactivator.php
 */
function disallow_on_bookingor()
{
	require_once plugin_dir_path(__FILE__) . 'includes/class-bookingor-deactivator.php';
	Bookingor_Deactivator::deactivate();
}

register_activation_hook(__FILE__, 'allow_on_bookingor');
register_deactivation_hook(__FILE__, 'disallow_on_bookingor');

/**
 * The core plugin class that is used to define internationalization,
 * admin-specific hooks, and public-facing site hooks.
 */
require plugin_dir_path(__FILE__) . 'includes/class-bookingor.php';

/**
 * Begins execution of the plugin.
 *
 * Since everything within the plugin is registered via hooks,
 * then kicking off the plugin from this point in the file does
 * not affect the page life cycle.
 *
 * @since    1.0.0
 */
function starting_bookingor()
{

	$plugin = new Bookingor();
	$plugin->run();
}
starting_bookingor();
