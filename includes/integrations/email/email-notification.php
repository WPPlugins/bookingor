<?php
//Import PHPMailer classes into the global namespace
//These must be at the top of your script, not inside a function
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;


//Load Composer's autoloader
include plugin_dir_path(__FILE__)  . './../../../vendor/autoload.php';

class BK_NGOR_emailNotification
{




    public static function sendEmail($to, $subject, $body)
    {

        $mail_type = get_option('bookingor_settings_email_type');
        $senderName = get_option('bookingor_settings_wp_sender_name');
        $senderEmail = get_option('bookingor_settings_wp_email_sender');

        if ($mail_type === 'wp_mail') {
            $headers = array('Content-Type: text/html');
            $mailed = wp_mail($to, $subject, $body, $headers);
        }
    }

    public static function replace($all_string_variables, $finalArray, $text)
    {
        return str_replace($all_string_variables, $finalArray, $text);
    }



    public static function string_Placeholder_variable($categoryString = [], $serviceString = [], $staffString = [], $customerString = [], $bookedString = [], $locationString = [],  $businessString = [], $text)
    {

        $all_string_variables = [


            '[#category_name]',

            '[#service_name]',
            '[#service_cost]',
            '[#service_duration]',
            '[#service_duration_type]',
            '[#status]',
            '[#currency_symbol]',


            "[#staff_first_name]",
            "[#staff_last_name]",
            "[#staff_email]",
            "[#staff_phone]",
            "[#status]",


            '[#customer_first_name]',
            '[#customer_last_name]',
            '[#customer_email]',
            '[#customer_phone]',


            '[#book_start_time]',
            '[#book_end_time]',
            '[#book_date]',
            '[#book_discount_price]',
            '[#book_status]',
            '[#book_tax_amount]',
            '[#book_payment_method]',
            '[#book_paid_amount]',


            '[#location_name]',
            '[#location_address]',
            '[#location_phone]',



            '[#business_name]',
            '[#business_email]',
            '[#business_phone]',
            '[#business_website]',
        ];
        $finalArray = array_merge($categoryString, $serviceString, $staffString, $customerString, $bookedString, $locationString, $businessString);
        return self::replace($all_string_variables, $finalArray, $text);
    }
}
