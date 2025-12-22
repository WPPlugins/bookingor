<?php

/**
 * Fired during plugin activation
 *
 * @link       The Creative Next
 * @since      1.0.0
 *
 * @package    Bookingor
 * @subpackage Bookingor/includes
 */

/**
 * Fired during plugin activation.
 *
 * This class defines all code necessary to run during the plugin's activation.
 *
 * @since      1.0.0
 * @package    Bookingor
 * @subpackage Bookingor/includes
 * @author     Bookingor.com
 */
class Bookingor_Activator
{
  /**
   * Short Description. (use period)
   *
   * Long Description.
   *
   * @since    1.0.0
   */
  public static function activate()
  {
    ob_flush();
    ob_start();

    // Add custom capabilities
    $role = get_role('administrator');
    if ($role) {
      $role->add_cap('bp_delete_category');
      $role->add_cap('bp_add_category');
      $role->add_cap('bp_update_category');
      $role->add_cap('bp_get_category');
    }

    //category
    global $wpdb;
    $prefix       = $wpdb->prefix . "bookingor_";


    $sql_cate = "CREATE TABLE  IF NOT EXISTS `{$prefix}categories` (
  
  `category_id` INT(10) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `icon` VARCHAR(255) NOT NULL,
  `category_name` VARCHAR(255) NOT NULL,
  `status` tinyint(10) NOT NULL,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
  )" . $wpdb->get_charset_collate();
    require_once(ABSPATH . "wp-admin/includes/upgrade.php");
    dbDelta($sql_cate);



    //service
    $sql_sr = "CREATE TABLE IF NOT EXISTS `{$prefix}services` (
  `service_id` INT(10) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `service_icon` VARCHAR(255),
  `service_name` VARCHAR(255) NOT NULL,
  `category_get_id` INT(10) UNSIGNED,
  `service_cost` FLOAT(10,2) NOT NULL,
  `service_deposit` FLOAT(10,2),
  `service_deposit_type` VARCHAR(255),
  `service_duration` INT(11) NOT NULL,
  `service_duration_type` VARCHAR(255) NOT NULL,
  `wc_id` INT(11),
  `status` tinyint(10) NOT NULL,
  FOREIGN KEY (`category_get_id`) REFERENCES {$prefix}categories(`category_id`) ON UPDATE CASCADE ON DELETE CASCADE, 
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
  )" . $wpdb->get_charset_collate();

    require_once(ABSPATH . "wp-admin/includes/upgrade.php");
    dbDelta($sql_sr);


    //services
    $sql_staff = "CREATE TABLE IF NOT EXISTS `{$prefix}staff_add` ( 
  `staff_id` INT(10) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `staff_first_name` VARCHAR(255) NOT NULL,
  `staff_last_name` VARCHAR(255) NOT NULL,
  `staff_email` VARCHAR(255) NOT NULL,
  `staff_phone` VARCHAR(255),
  `staff_location` VARCHAR(255),
  `staff_icon` VARCHAR(255),
  `status` tinyint(10) NOT NULL,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
  )" . $wpdb->get_charset_collate();
    require_once(ABSPATH . "wp-admin/includes/upgrade.php");
    dbDelta($sql_staff);




    $notification = "CREATE TABLE IF NOT EXISTS `{$prefix}notifications` ( 
  `id` INT(10) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name_action` VARCHAR(255),
  `name` VARCHAR(255),
  `subject` VARCHAR(255),
  `text` VARCHAR(750),
  `send_to` VARCHAR(255),
  `type` VARCHAR(255),
  `paid_amount` FLOAT(10,2),
  `tax_charges` FLOAT(10,2),
  `coupon_id` INT(11),
  `book_date` DATE,
  `book_time` TIME,
  `status` tinyint(10) NOT NULL,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
  )" . $wpdb->get_charset_collate();
    require_once(ABSPATH . "wp-admin/includes/upgrade.php");
    dbDelta($notification);

    $notification_log = "CREATE TABLE IF NOT EXISTS `{$prefix}notification_log` ( 
  `id` INT(10) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name_action` VARCHAR(255),
  `notification_get_id` INT(11),
  `customer_get_id` INT(11),
  `employee_get_id` INT(11),
  `appoint_get_id` INT(11),
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
  )" . $wpdb->get_charset_collate();
    require_once(ABSPATH . "wp-admin/includes/upgrade.php");
    dbDelta($notification_log);


    $sql_staff_assign_service = "CREATE TABLE IF NOT EXISTS `{$prefix}staff_assign_service` ( 
      `assign_id` INT(10) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
      `staff_get_id` INT(10) UNSIGNED,
      `service_get_id` INT(10) UNSIGNED,
      `staff_price` FLOAT(10,2),
      `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
      `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
      )" . $wpdb->get_charset_collate();
    dbDelta($sql_staff_assign_service);

    require_once(ABSPATH . "wp-admin/includes/upgrade.php");
    dbDelta($sql_staff);

    $sql_location_assign_service = "CREATE TABLE IF NOT EXISTS `{$prefix}location_assign_service` ( 
      `location_assign_id` INT(10) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
      `location_get_id` INT(10) UNSIGNED,
      `service_get_id` INT(10) UNSIGNED,
      `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
      `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
      )" . $wpdb->get_charset_collate();
    dbDelta($sql_location_assign_service);

    require_once(ABSPATH . "wp-admin/includes/upgrade.php");
    dbDelta($sql_staff);

    $sql_location_assign_staff = "CREATE TABLE IF NOT EXISTS `{$prefix}location_assign_staff` ( 
      `location_assign_id` INT(10) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
      `location_get_id` INT(10) UNSIGNED,
      `staff_get_id` INT(10) UNSIGNED,
      `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
      `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
      )" . $wpdb->get_charset_collate();
    dbDelta($sql_location_assign_staff);

    require_once(ABSPATH . "wp-admin/includes/upgrade.php");
    dbDelta($sql_staff);

    $location = "CREATE TABLE IF NOT EXISTS `{$prefix}location` ( 
  `location_id` INT(10) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `location_title` VARCHAR(255),
  `location_icon` VARCHAR(255),
  `location_address` VARCHAR(255),
  `location_phone` VARCHAR(255),
  `status` VARCHAR(255),
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
  )" . $wpdb->get_charset_collate();
    require_once(ABSPATH . "wp-admin/includes/upgrade.php");
    dbDelta($location);


    $bookedAppointmentsQuery = "CREATE TABLE IF NOT EXISTS `{$prefix}booked_appointment` (
  `book_id` INT(10) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `customer_get_id` INT(10) UNSIGNED,
  `duration_service` INT(10),
  `start_time` TIME,
  `end_time` TIME,
  `picked_date_end` DATE,
  `picked_date` DATE,
  `people_count` INT(11),
  `service_get_price` FLOAT(10,2) NOT NULL,
  `paid_amount` FLOAT(10,2) NOT NULL,
  `payment_method` VARCHAR(255) NOT NULL,
  `customer_time_zone` VARCHAR(255) NOT NULL,
  `token_code` VARCHAR(255) NOT NULL,
  `appoint_status` VARCHAR(255),
  `category_get_id` INT(10) UNSIGNED,
  `service_get_id` INT(10) UNSIGNED,
  `staff_get_id` INT(10) UNSIGNED,
  `location_get_id` INT(10) UNSIGNED,
  FOREIGN KEY (`category_get_id`) REFERENCES {$prefix}categories(`category_id`) ON UPDATE CASCADE ON DELETE CASCADE,
  FOREIGN KEY (`service_get_id`) REFERENCES {$prefix}services(`service_id`) ON UPDATE CASCADE ON DELETE CASCADE,
  FOREIGN KEY (`staff_get_id`) REFERENCES {$prefix}staff_add(`staff_id`) ON UPDATE CASCADE ON DELETE CASCADE,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
  )" . $wpdb->get_charset_collate();
    require_once(ABSPATH . "wp-admin/includes/upgrade.php");
    dbDelta($bookedAppointmentsQuery);


    $customers = "CREATE TABLE IF NOT EXISTS `{$prefix}customer_add` ( 
  `customer_id` INT(10) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `book_get_id` INT(10) UNSIGNED,
  `customer_first_name` VARCHAR(255) NOT NULL,
  `customer_last_name` VARCHAR(255) NOT NULL,
  `customer_email` VARCHAR(255) NOT NULL,
  `customer_phone` VARCHAR(255),
  `customer_gender` VARCHAR(255) NOT NULL,
  `customer_location` VARCHAR(255) NOT NULL,
  `customer_description` VARCHAR(255) NOT NULL,
  `customer_image` VARCHAR(255),
  `status` tinyint(10) NOT NULL,
  FOREIGN KEY (`book_get_id`) REFERENCES {$prefix}booked_appointment(`book_id`) ON UPDATE CASCADE ON DELETE CASCADE,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
  )" . $wpdb->get_charset_collate();
    require_once(ABSPATH . "wp-admin/includes/upgrade.php");
    dbDelta($customers);


    $customer_payments = "CREATE TABLE IF NOT EXISTS `{$prefix}customers_payment` ( 
  `pay_id` INT(10) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `book_get_id` INT(10) UNSIGNED,
  `customer_get_id` INT(10) UNSIGNED,
  `total_cost` FLOAT(10,2),
  `payment_method` VARCHAR(255),
  `paid_amount` FLOAT(10,2),
  `due_amount` FLOAT(10,2),
  `coupon_id` INT(11),
  `payment_status` VARCHAR(255),
  FOREIGN KEY (`customer_get_id`) REFERENCES {$prefix}customer_add(`customer_id`) ON UPDATE CASCADE ON DELETE CASCADE,
  FOREIGN KEY (`book_get_id`) REFERENCES {$prefix}booked_appointment(`book_id`) ON UPDATE CASCADE ON DELETE CASCADE,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
  )" . $wpdb->get_charset_collate();
    require_once(ABSPATH . "wp-admin/includes/upgrade.php");
    dbDelta($customer_payments);
  }

  public static function email_data_insert()
  {


    global $wpdb;

    $table_name = $wpdb->prefix . "bookingor_notifications";


    $customerEmails = Glue_add_on::email_seeder_customer();
    $staffEmails = Glue_add_on::email_seeder_employee();

    $existingData = $wpdb->get_results("SELECT id, name_action, name, subject, text, send_to, type, paid_amount, tax_charges, coupon_id, book_date, book_time, status FROM {$wpdb->prefix}bookingor_notifications");

    if (empty($existingData)) {
      // Data does not exist, insert it
      foreach ($customerEmails as $data) {
        $wpdb->insert($table_name, $data);
      }

      foreach ($staffEmails as $data) {
        $wpdb->insert($table_name, $data);
      }
    }
  }

  public static function default_settings_insert()
  {

    settingsController::Adds_Options();
  }
}