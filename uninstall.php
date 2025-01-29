<?php

/**
 * Fired when the plugin is uninstalled.
 *
 * When populating this file, consider the following flow
 * of control:
 *
 * - This method should be static
 * - Check if the $_REQUEST content actually is the plugin name
 * - Run an admin referrer check to make sure it goes through authentication
 * - Verify the output of $_GET makes sense
 * - Repeat with other user roles. Best directly by using the links/query string parameters.
 * - Repeat things for multisite. Once for a single site in the network, once sitewide.
 *
 * This file may be updated more in future version of the Boilerplate; however, this is the
 * general skeleton and outline for how the file should work.
 *
 * For more information, see the following discussion:
 * https://github.com/tommcfarlin/WordPress-Plugin-Boilerplate/pull/123#issuecomment-28541913
 *
 * @link       https://thecreative-next.com
 * @since      1.0.0
 *
 * @package    Bookingor
 */

// If uninstall not called from WordPress, then exit.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

// Delete table

global $wpdb;

$delete_notifications = $wpdb->prefix . "bookingor_notifications";
$delete_booked_appointment = $wpdb->prefix . "bookingor_booked_appointment";
$delete_categories = $wpdb->prefix . "bookingor_categories";
$delete_customer_add = $wpdb->prefix . "bookingor_customer_add";
$delete_notification_log = $wpdb->prefix . "bookingor_notification_log";
$delete_location_assign_staff = $wpdb->prefix . "bookingor_location_assign_staff";
$delete_location_assign_service = $wpdb->prefix . "bookingor_location_assign_service";
$delete_location = $wpdb->prefix . "bookingor_location";
$delete_customers_payment = $wpdb->prefix . "bookingor_customers_payment";
$delete_services = $wpdb->prefix . "bookingor_services";
$delete_staff_add = $wpdb->prefix . "bookingor_staff_add";
$delete_staff_assign_service = $wpdb->prefix . "bookingor_staff_assign_service";


$drop_notifications = "DROP TABLE IF EXISTS $delete_notifications;";
$drop_booked_appointment = "DROP TABLE IF EXISTS $delete_booked_appointment;";
$drop_categories = "DROP TABLE IF EXISTS $delete_categories;";
$drop_customer_add = "DROP TABLE IF EXISTS $delete_customer_add;";
$drop_notification_log = "DROP TABLE IF EXISTS $delete_notification_log;";
$drop_location_assign_staff = "DROP TABLE IF EXISTS $delete_location_assign_staff;";
$drop_location_assign_service = "DROP TABLE IF EXISTS $delete_location_assign_service;";
$drop_location = "DROP TABLE IF EXISTS $delete_location;";
$drop_customers_payment = "DROP TABLE IF EXISTS $delete_customers_payment;";
$drop_services = "DROP TABLE IF EXISTS $delete_services;";
$drop_staff_add = "DROP TABLE IF EXISTS $delete_staff_add;";
$drop_staff_assign_service = "DROP TABLE IF EXISTS $delete_staff_assign_service;";
$drop_categories = "DROP TABLE IF EXISTS $delete_categories;";
$drop_location = "DROP TABLE IF EXISTS $delete_location;";
$drop_services = "DROP TABLE IF EXISTS $delete_services;";
$drop_staff_add = "DROP TABLE IF EXISTS $delete_staff_add;";


$wpdb->query("SET FOREIGN_KEY_CHECKS = 0");

$wpdb->query($wpdb->prepare("DROP TABLE IF EXISTS %s", $drop_notifications));
$wpdb->query($wpdb->prepare("DROP TABLE IF EXISTS %s", $drop_booked_appointment));
$wpdb->query($wpdb->prepare("DROP TABLE IF EXISTS %s", $drop_categories));
$wpdb->query($wpdb->prepare("DROP TABLE IF EXISTS %s", $drop_customer_add));
$wpdb->query($wpdb->prepare("DROP TABLE IF EXISTS %s", $drop_notification_log));
$wpdb->query($wpdb->prepare("DROP TABLE IF EXISTS %s", $drop_location_assign_staff));
$wpdb->query($wpdb->prepare("DROP TABLE IF EXISTS %s", $drop_location_assign_service));
$wpdb->query($wpdb->prepare("DROP TABLE IF EXISTS %s", $drop_location));
$wpdb->query($wpdb->prepare("DROP TABLE IF EXISTS %s", $drop_customers_payment));
$wpdb->query($wpdb->prepare("DROP TABLE IF EXISTS %s", $drop_services));
$wpdb->query($wpdb->prepare("DROP TABLE IF EXISTS %s", $drop_staff_add));
$wpdb->query($wpdb->prepare("DROP TABLE IF EXISTS %s", $drop_staff_assign_service));

$wpdb->query("SET FOREIGN_KEY_CHECKS = 1");