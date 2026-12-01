<?php

namespace Bookingor\Backend\Controller\Cloud;

if (!defined('ABSPATH')) {
    exit;
}

class CloudControl
{
    public static $name_prefix = 'bookingor_cloud_';

    /**
     * Get default cloud base URL
     */
    public static function get_default_base_url()
    {
        return 'https://bookingor.com';
    }

    /**
     * Get active cloud base URL
     */
    public static function get_base_url()
    {
        $base_url = get_option('bookingor_cloud_base_url', self::get_default_base_url());
        return untrailingslashit(!empty($base_url) ? $base_url : self::get_default_base_url());
    }

    /**
     * Check if currently connected to Bookingor Cloud
     */
    public static function is_connected()
    {
        $connected = get_option('bookingor_cloud_connected', '0');
        $token = get_option('bookingor_cloud_token', '');
        return ($connected === '1' && !empty($token));
    }

    /**
     * Get connected user/partner data
     */
    public static function get_cloud_user()
    {
        $user = get_option('bookingor_cloud_user');
        if (is_array($user)) {
            return $user;
        }
        if (is_string($user) && !empty($user)) {
            $decoded = json_decode($user, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                return $decoded;
            }
        }
        return [];
    }

    /**
     * Get active booking slug
     */
    public static function get_booking_slug()
    {
        $user = self::get_cloud_user();
        if (!empty($user['business']['booking_slug'])) {
            return $user['business']['booking_slug'];
        }
        if (!empty($user['booking_slug'])) {
            return $user['booking_slug'];
        }
        return '';
    }

    /**
     * Get active cloud booking URL
     */
    public static function get_cloud_booking_url()
    {
        $user = self::get_cloud_user();
        if (!empty($user['business']['booking_url'])) {
            return $user['business']['booking_url'];
        }
        $slug = self::get_booking_slug();
        if (!empty($slug)) {
            $base_url = self::get_base_url();
            return $base_url . '/' . $slug;
        }
        return self::get_base_url();
    }

    /**
     * Get direct starter widget URL (category, staff, location)
     */
    public static function get_cloud_starter_url($type)
    {
        $type = sanitize_key($type);
        if (!in_array($type, ['category', 'staff', 'location'], true)) {
            return '';
        }

        $slug = self::get_booking_slug();
        if (empty($slug)) {
            return '';
        }

        return self::get_base_url() . '/widget/starter/' . $type . '/' . $slug;
    }

    /**
     * Get direct management URLs for Bookingor Cloud catalog resources
     */
    public static function get_cloud_resource_urls()
    {
        $base_url = self::get_base_url();

        return [
            'add_category'  => $base_url . '/manage/all-category',
            'view_category' => $base_url . '/manage/all-category',
            'add_service'   => $base_url . '/manage/new-service',
            'view_service'  => $base_url . '/manage/all-service',
            'add_staff'     => $base_url . '/manage/new-staff',
            'view_staff'    => $base_url . '/manage/all-staff',
            'add_location'  => $base_url . '/manage/new-location',
            'view_location' => $base_url . '/manage/all-location',
        ];
    }

    /**
     * Fetch resource counts (categories, services, staff, locations) directly from Bookingor Cloud API
     */
    public static function fetch_cloud_resource_counts($force_refresh = false)
    {
        $token = get_option('bookingor_cloud_token', '');
        if (empty($token) || !self::is_connected()) {
            return [
                'category' => 0,
                'service'  => 0,
                'staff'    => 0,
                'location' => 0,
                'total'    => 0,
            ];
        }

        if (!$force_refresh) {
            $cached = get_transient('bookingor_cloud_resource_counts');
            if (
                is_array($cached)
                && !empty($cached['fetched_ok'])
                && isset($cached['category'], $cached['service'], $cached['staff'], $cached['location'])
            ) {
                return $cached;
            }
        }

        $base_url = self::get_base_url();

        $headers = [
            'Authorization' => 'Bearer ' . $token,
            'Accept'        => 'application/json',
            'X-Site-Url'    => home_url(),
            'X-Site-Name'   => get_bloginfo('name'),
        ];

        $endpoints = [
            'category' => $base_url . '/api/v1/partner/categories',
            'service'  => $base_url . '/api/v1/partner/services',
            'staff'    => $base_url . '/api/v1/partner/staff',
            'location' => $base_url . '/api/v1/partner/locations',
        ];

        $saved_counts = get_option('bookingor_cloud_resource_counts', []);
        $counts = [
            'category' => 0,
            'service'  => 0,
            'staff'    => 0,
            'location' => 0,
        ];

        $all_ok = true;

        foreach ($endpoints as $key => $url) {
            $response = wp_remote_get($url, [
                'timeout'   => 15,
                'sslverify' => false,
                'headers'   => $headers,
            ]);

            if (!is_wp_error($response) && wp_remote_retrieve_response_code($response) === 200) {
                $body = json_decode(wp_remote_retrieve_body($response), true);
                if (is_array($body)) {
                    if (isset($body['meta']['total']) && is_numeric($body['meta']['total'])) {
                        $counts[$key] = (int) $body['meta']['total'];
                    } elseif (isset($body['total']) && is_numeric($body['total'])) {
                        $counts[$key] = (int) $body['total'];
                    } elseif (isset($body['data']['data']) && is_array($body['data']['data'])) {
                        $counts[$key] = isset($body['data']['total']) ? (int) $body['data']['total'] : count($body['data']['data']);
                    } elseif (isset($body['data']) && is_array($body['data'])) {
                        $counts[$key] = count($body['data']);
                    } else {
                        $all_ok = false;
                    }
                } else {
                    $all_ok = false;
                }
            } else {
                $all_ok = false;
                if (is_array($saved_counts) && isset($saved_counts[$key])) {
                    $counts[$key] = (int) $saved_counts[$key];
                }
            }
        }

        $counts['total']      = $counts['category'] + $counts['service'] + $counts['staff'] + $counts['location'];
        $counts['fetched_ok'] = $all_ok;

        if ($all_ok) {
            // Only cache for 5 minutes when all endpoints succeeded
            set_transient('bookingor_cloud_resource_counts', $counts, 5 * MINUTE_IN_SECONDS);
            update_option('bookingor_cloud_resource_counts', $counts);
        } else {
            delete_transient('bookingor_cloud_resource_counts');
        }

        return $counts;
    }


    /**
     * AJAX: Authenticate with Email & Password
     */
    public function ajax_login()
    {
        check_ajax_referer('bookingor_ajax_nonce', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_send_json_error(['message' => __('You do not have permission to perform this action.', 'bookingor')]);
        }

        $base_url = isset($_POST['base_url']) ? esc_url_raw(trim($_POST['base_url'])) : 'https://bookingor.com';
        $base_url = untrailingslashit($base_url);
        $email    = isset($_POST['email']) ? sanitize_email($_POST['email']) : '';
        $password = isset($_POST['password']) ? trim($_POST['password']) : '';

        if (empty($email) || empty($password)) {
            wp_send_json_error(['message' => __('Please enter both email and password.', 'bookingor')]);
        }

        $apiUrl = $base_url . '/api/v1/auth/login';
        $siteName = get_bloginfo('name') ?: 'WordPress Website';

        $response = wp_remote_post($apiUrl, [
            'timeout'   => 25,
            'sslverify' => false,
            'headers'   => [
                'Content-Type' => 'application/json',
                'Accept'       => 'application/json',
            ],
            'body'      => wp_json_encode([
                'email'       => $email,
                'password'    => $password,
                'device_name' => 'WordPress Plugin - ' . $siteName,
            ]),
        ]);

        if (is_wp_error($response)) {
            wp_send_json_error(['message' => __('Connection error: ', 'bookingor') . $response->get_error_message()]);
        }

        $statusCode = wp_remote_retrieve_response_code($response);
        $body = wp_remote_retrieve_body($response);
        $data = json_decode($body, true);

        if ($statusCode !== 200 || empty($data['success']) || empty($data['data']['token'])) {
            $errMsg = $data['message'] ?? __('Failed to authenticate with Bookingor Cloud. Please check your credentials.', 'bookingor');
            wp_send_json_error(['message' => $errMsg]);
        }

        $token = $data['data']['token'];
        $user  = $data['data']['user'] ?? [];

        update_option('bookingor_cloud_connected', '1');
        update_option('bookingor_cloud_base_url', $base_url);
        update_option('bookingor_cloud_token', $token);
        update_option('bookingor_cloud_user', $user);
        update_option('bookingor_cloud_mode_enabled', '1');
        update_option('bookingor_cloud_connected_at', current_time('mysql'));
        delete_transient('bookingor_cloud_resource_counts');
        delete_option('bookingor_cloud_resource_counts');

        wp_send_json_success([
            'message' => __('Successfully connected to Bookingor Cloud!', 'bookingor'),
            'user'    => $user,
        ]);
    }

    /**
     * AJAX: Authenticate via Google / Gmail
     */
    public function ajax_google_login()
    {
        check_ajax_referer('bookingor_ajax_nonce', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_send_json_error(['message' => __('You do not have permission to perform this action.', 'bookingor')]);
        }

        $base_url = isset($_POST['base_url']) ? esc_url_raw(trim($_POST['base_url'])) : 'https://bookingor.com';
        $base_url = untrailingslashit($base_url);
        if (empty($base_url)) {
            $base_url = 'https://bookingor.com';
        }
        $email     = isset($_POST['email']) ? sanitize_email($_POST['email']) : '';
        $name      = isset($_POST['name']) ? sanitize_text_field($_POST['name']) : '';
        $google_id = isset($_POST['google_id']) ? sanitize_text_field($_POST['google_id']) : '';

        if (empty($email)) {
            wp_send_json_error(['message' => __('Please provide your Google email address.', 'bookingor')]);
        }

        $apiUrl = $base_url . '/api/v1/auth/google-login';

        $response = wp_remote_post($apiUrl, [
            'timeout'   => 25,
            'sslverify' => false,
            'headers'   => [
                'Content-Type' => 'application/json',
                'Accept'       => 'application/json',
            ],
            'body'      => wp_json_encode([
                'email'     => $email,
                'name'      => $name ?: 'Google User',
                'google_id' => $google_id ?: md5($email),
            ]),
        ]);

        if (is_wp_error($response)) {
            wp_send_json_error(['message' => __('Connection error: ', 'bookingor') . $response->get_error_message()]);
        }

        $statusCode = wp_remote_retrieve_response_code($response);
        $body = wp_remote_retrieve_body($response);
        $data = json_decode($body, true);

        if ($statusCode !== 200 || empty($data['success']) || empty($data['data']['token'])) {
            $errMsg = $data['message'] ?? __('Failed to authenticate via Google with Bookingor Cloud.', 'bookingor');
            wp_send_json_error(['message' => $errMsg]);
        }

        $token = $data['data']['token'];
        $user  = $data['data']['user'] ?? [];

        update_option('bookingor_cloud_connected', '1');
        update_option('bookingor_cloud_base_url', $base_url);
        update_option('bookingor_cloud_token', $token);
        update_option('bookingor_cloud_user', $user);
        update_option('bookingor_cloud_mode_enabled', '1');
        update_option('bookingor_cloud_connected_at', current_time('mysql'));
        delete_transient('bookingor_cloud_resource_counts');
        delete_option('bookingor_cloud_resource_counts');

        wp_send_json_success([
            'message' => __('Successfully connected with your Google account!', 'bookingor'),
            'user'    => $user,
        ]);
    }

    /**
     * AJAX: Connect with API Token
     */
    public function ajax_connect_token()
    {
        check_ajax_referer('bookingor_ajax_nonce', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_send_json_error(['message' => __('You do not have permission to perform this action.', 'bookingor')]);
        }

        $base_url = isset($_POST['base_url']) ? esc_url_raw(trim($_POST['base_url'])) : 'https://bookingor.com';
        $base_url = untrailingslashit($base_url);
        $token    = isset($_POST['token']) ? sanitize_text_field(trim($_POST['token'])) : '';

        if (empty($token)) {
            wp_send_json_error(['message' => __('Please provide an API token.', 'bookingor')]);
        }

        $apiUrl = $base_url . '/api/v1/auth/profile';

        $response = wp_remote_get($apiUrl, [
            'timeout'   => 25,
            'sslverify' => false,
            'headers'   => [
                'Authorization' => 'Bearer ' . $token,
                'Accept'        => 'application/json',
                'X-Site-Url'    => home_url(),
                'X-Site-Name'   => get_bloginfo('name'),
            ],
        ]);

        if (is_wp_error($response)) {
            wp_send_json_error(['message' => __('Connection error: ', 'bookingor') . $response->get_error_message()]);
        }

        $statusCode = wp_remote_retrieve_response_code($response);
        $body = wp_remote_retrieve_body($response);
        $data = json_decode($body, true);

        if ($statusCode !== 200 || empty($data['success'])) {
            $errMsg = $data['message'] ?? __('Invalid API token or connection failed.', 'bookingor');
            wp_send_json_error(['message' => $errMsg]);
        }

        $user = $data['data']['user'] ?? $data['data'] ?? [];

        update_option('bookingor_cloud_connected', '1');
        update_option('bookingor_cloud_base_url', $base_url);
        update_option('bookingor_cloud_token', $token);
        update_option('bookingor_cloud_user', $user);
        update_option('bookingor_cloud_mode_enabled', '1');
        update_option('bookingor_cloud_connected_at', current_time('mysql'));
        delete_transient('bookingor_cloud_resource_counts');
        delete_option('bookingor_cloud_resource_counts');

        wp_send_json_success([
            'message' => __('API Token verified! Successfully connected to Bookingor Cloud.', 'bookingor'),
            'user'    => $user,
        ]);
    }

    /**
     * Direct connect with token (used for 1-Click handshake and URL params)
     */
    public static function connect_with_token($token, $base_url = 'https://bookingor.com')
    {
        $token = sanitize_text_field(trim($token));
        if (empty($token)) {
            return false;
        }

        $base_url = untrailingslashit($base_url ?: 'https://bookingor.com');
        $apiUrl = $base_url . '/api/v1/auth/profile';

        $response = wp_remote_get($apiUrl, [
            'timeout'   => 25,
            'sslverify' => false,
            'headers'   => [
                'Authorization' => 'Bearer ' . $token,
                'Accept'        => 'application/json',
                'X-Site-Url'    => home_url(),
                'X-Site-Name'   => get_bloginfo('name'),
            ],
        ]);

        if (is_wp_error($response)) {
            return false;
        }

        $statusCode = wp_remote_retrieve_response_code($response);
        $body = wp_remote_retrieve_body($response);
        $data = json_decode($body, true);

        if ($statusCode !== 200 || empty($data['success'])) {
            return false;
        }

        $user = $data['data']['user'] ?? $data['data'] ?? [];

        update_option('bookingor_cloud_connected', '1');
        update_option('bookingor_cloud_base_url', $base_url);
        update_option('bookingor_cloud_token', $token);
        update_option('bookingor_cloud_user', $user);
        update_option('bookingor_cloud_mode_enabled', '1');
        update_option('bookingor_cloud_connected_at', current_time('mysql'));
        delete_transient('bookingor_cloud_resource_counts');
        delete_option('bookingor_cloud_resource_counts');

        return true;
    }

    /**
     * AJAX: Sync Cloud Account & Services
     */
    public function ajax_sync()
    {
        check_ajax_referer('bookingor_ajax_nonce', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_send_json_error(['message' => __('You do not have permission to perform this action.', 'bookingor')]);
        }

        $token    = get_option('bookingor_cloud_token');
        $base_url = self::get_base_url();

        if (empty($token)) {
            wp_send_json_error(['message' => __('Not connected to Bookingor Cloud.', 'bookingor')]);
        }

        $apiUrl = $base_url . '/api/v1/auth/profile';

        $response = wp_remote_get($apiUrl, [
            'timeout'   => 20,
            'sslverify' => false,
            'headers'   => [
                'Authorization' => 'Bearer ' . $token,
                'Accept'        => 'application/json',
                'X-Site-Url'    => home_url(),
                'X-Site-Name'   => get_bloginfo('name'),
            ],
        ]);

        if (is_wp_error($response)) {
            wp_send_json_error(['message' => $response->get_error_message()]);
        }

        $statusCode = wp_remote_retrieve_response_code($response);
        $body = wp_remote_retrieve_body($response);
        $data = json_decode($body, true);

        if ($statusCode === 200 && !empty($data['success'])) {
            $user = $data['data']['user'] ?? $data['data'] ?? [];
            update_option('bookingor_cloud_user', $user);
            update_option('bookingor_cloud_last_sync', current_time('mysql'));

            $counts = self::fetch_cloud_resource_counts(true);

            wp_send_json_success([
                'message'   => __('Cloud data successfully synchronized.', 'bookingor'),
                'user'      => $user,
                'counts'    => $counts,
                'last_sync' => current_time('mysql'),
            ]);
        } else {
            wp_send_json_error(['message' => __('Failed to sync cloud data. Token may have expired.', 'bookingor')]);
        }
    }

    /**
     * AJAX: Save Cloud Settings (Mode switch, embed style)
     */
    public function ajax_save_settings()
    {
        check_ajax_referer('bookingor_ajax_nonce', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_send_json_error(['message' => __('You do not have permission to perform this action.', 'bookingor')]);
        }

        $mode_enabled = isset($_POST['cloud_mode']) && $_POST['cloud_mode'] === '1' ? '1' : '0';
        $embed_style  = isset($_POST['embed_style']) ? sanitize_text_field($_POST['embed_style']) : 'inline';
        $base_url     = isset($_POST['base_url']) ? esc_url_raw(trim($_POST['base_url'])) : 'https://bookingor.com';

        update_option('bookingor_cloud_mode_enabled', $mode_enabled);
        update_option('bookingor_cloud_embed_style', $embed_style);
        if (!empty($base_url)) {
            update_option('bookingor_cloud_base_url', untrailingslashit($base_url));
        }

        wp_send_json_success(['message' => __('Bookingor Cloud settings saved successfully.', 'bookingor')]);
    }

    /**
     * AJAX: Disconnect from Cloud
     */
    public function ajax_disconnect()
    {
        check_ajax_referer('bookingor_ajax_nonce', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_send_json_error(['message' => __('You do not have permission to perform this action.', 'bookingor')]);
        }

        update_option('bookingor_cloud_connected', '0');
        update_option('bookingor_cloud_token', '');
        update_option('bookingor_cloud_user', []);
        update_option('bookingor_cloud_mode_enabled', '0');
        delete_transient('bookingor_cloud_resource_counts');
        delete_option('bookingor_cloud_resource_counts');

        wp_send_json_success(['message' => __('Successfully disconnected from Bookingor Cloud.', 'bookingor')]);
    }
}
