<?php

use Bookingor\Backend\Controller\Cloud\CloudControl;

if (!defined('ABSPATH')) {
    exit;
}

$is_connected   = CloudControl::is_connected();
$cloud_user     = CloudControl::get_cloud_user();
$base_url       = 'https://bookingor.com';
$booking_slug   = CloudControl::get_booking_slug();
$booking_url    = CloudControl::get_cloud_booking_url();
$cloud_mode     = get_option('bookingor_cloud_mode_enabled', '1');
$embed_style    = get_option('bookingor_cloud_embed_style', 'inline');
$last_sync      = get_option('bookingor_cloud_last_sync', get_option('bookingor_cloud_connected_at', ''));

$business_name  = $cloud_user['business']['business_name'] ?? $cloud_user['full_name'] ?? $cloud_user['first_name'] ?? 'Bookingor Partner';
$partner_email  = $cloud_user['email'] ?? '';
$plan_name      = $cloud_user['subscription']['name'] ?? 'Partner Plan';
$avatar_url     = $cloud_user['avatar_url'] ?? '';

$is_cloud_target = false;

// If connected, retrieve real-time resource counts and URLs directly from Bookingor Cloud
if ($is_connected) {
    $cloud_counts   = CloudControl::fetch_cloud_resource_counts();
    $category_count = (int) ($cloud_counts['category'] ?? 0);
    $service_count  = (int) ($cloud_counts['service'] ?? 0);
    $staff_count    = (int) ($cloud_counts['staff'] ?? 0);
    $location_count = (int) ($cloud_counts['location'] ?? 0);

    $cloud_urls        = CloudControl::get_cloud_resource_urls();
    $url_add_category  = $cloud_urls['add_category'];
    $url_view_category = $cloud_urls['view_category'];
    $url_add_service   = $cloud_urls['add_service'];
    $url_view_service  = $cloud_urls['view_service'];
    $url_add_staff     = $cloud_urls['add_staff'];
    $url_view_staff    = $cloud_urls['view_staff'];
    $url_add_location  = $cloud_urls['add_location'];
    $url_view_location = $cloud_urls['view_location'];
    $is_cloud_target   = true;
}
?>

<!-- Spacer so WordPress admin notices stay above and do not break inside the layout -->
<div class="wrap" style="margin: 0; padding: 0;">
    <h1 class="wp-heading-inline" style="display:none;">Bookingor Cloud</h1>
    <hr class="wp-header-end" style="display:none; margin: 0; padding: 0;">
</div>

<div class="bookingor-cloud-root" style="width: 100%; max-width: 100%; box-sizing: border-box; padding-right: 20px; margin: 20px 0 40px 0; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color: #1e293b;">

    <!-- TOP HERO BANNER -->
    <div style="background: linear-gradient(135deg, #ffffff 0%, #faf8ff 45%, #f3eeff 100%); border-radius: 16px; padding: 32px 36px; margin-bottom: 24px; box-shadow: 0 4px 25px -4px rgba(78, 38, 224, 0.12); position: relative; overflow: hidden; border: 1.5px solid #e0d7fe;">
        <div style="position: absolute; right: -50px; top: -50px; width: 240px; height: 240px; background: radial-gradient(circle, rgba(99, 60, 243, 0.18) 0%, rgba(99, 60, 243, 0) 70%); border-radius: 50%; pointer-events: none;"></div>
        <div style="position: absolute; right: 180px; bottom: -60px; width: 200px; height: 200px; background: radial-gradient(circle, rgba(78, 38, 224, 0.12) 0%, rgba(78, 38, 224, 0) 70%); border-radius: 50%; pointer-events: none;"></div>

        <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 20px; position: relative; z-index: 1;">
            <div style="display: flex; align-items: center; gap: 20px;">
                <div style="width: 58px; height: 58px; border-radius: 14px; background: linear-gradient(135deg, #633cf3, #4e26e0); display: flex; align-items: center; justify-content: center; box-shadow: 0 8px 18px rgba(78, 38, 224, 0.35); flex-shrink: 0;">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M17.5 19H9a7 7 0 1 1 6.71-9h1.79a4.5 4.5 0 1 1 0 9Z"/>
                    </svg>
                </div>
                <div>
                    <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 6px;">
                        <h1 style="margin: 0; font-size: 24px; font-weight: 800; color: #1e293b; letter-spacing: -0.5px; line-height: 1.2;">Bookingor Cloud</h1>
                        <?php if ($is_connected): ?>
                            <span style="display: inline-flex; align-items: center; gap: 6px; background: #ecfdf5; color: #059669; border: 1px solid #a7f3d0; padding: 4px 12px; border-radius: 9999px; font-size: 12px; font-weight: 700;">
                                <span style="width: 7px; height: 7px; border-radius: 50%; background: #10b981; box-shadow: 0 0 8px #10b981;"></span>
                                <?php esc_html_e('Connected to bookingor.com', 'bookingor'); ?>
                            </span>
                        <?php else: ?>
                            <span style="display: inline-flex; align-items: center; gap: 6px; background: #f5f3ff; color: #4e26e0; border: 1px solid #ddd6fe; padding: 4px 12px; border-radius: 9999px; font-size: 12px; font-weight: 700;">
                                <span style="width: 7px; height: 7px; border-radius: 50%; background: #4e26e0;"></span>
                                <?php esc_html_e('Not Connected', 'bookingor'); ?>
                            </span>
                        <?php endif; ?>
                    </div>
                    <p style="margin: 0; font-size: 14px; color: #64748b; max-width: 680px; line-height: 1.5;">
                        <?php esc_html_e('Connect with bookingor.com to run appointment scheduling on enterprise cloud infrastructure with official WhatsApp/SMS notifications, Google Maps sync, and zero server bloat.', 'bookingor'); ?>
                    </p>
                </div>
            </div>

            <?php if ($is_connected): ?>
                <div style="display: flex; align-items: center; gap: 10px;">
                    <a href="https://bookingor.com/manage" target="_blank" class="button" style="background: linear-gradient(135deg, #633cf3, #4e26e0); border: none; color: #ffffff; padding: 10px 20px; height: auto; border-radius: 8px; font-weight: 700; font-size: 13.5px; display: inline-flex; align-items: center; gap: 8px; text-decoration: none; box-shadow: 0 4px 14px rgba(78, 38, 224, 0.35);">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                        <?php esc_html_e('Cloud Dashboard', 'bookingor'); ?>
                    </a>
                    <button type="button" id="btn-sync-cloud" class="button" style="background: #ffffff; border: 1.5px solid #cbd5e1; color: #334155; padding: 10px 14px; height: auto; border-radius: 8px; font-weight: 600; font-size: 13px; display: inline-flex; align-items: center; gap: 6px;">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 2v6h-6"/><path d="M3 12a9 9 0 0 1 15-6.7L21 8"/><path d="M3 22v-6h6"/><path d="M21 12a9 9 0 0 1-15 6.7L3 16"/></svg>
                        <?php esc_html_e('Sync', 'bookingor'); ?>
                    </button>
                    <button type="button" id="btn-disconnect-cloud" class="button" style="background: #fef2f2; border: 1px solid #fecaca; color: #dc2626; padding: 10px 14px; height: auto; border-radius: 8px; font-weight: 600; font-size: 13px;">
                        <?php esc_html_e('Disconnect', 'bookingor'); ?>
                    </button>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Hidden Base URL: Always strictly bookingor.com -->
    <input type="hidden" id="cloud-base-url-input" value="https://bookingor.com" />

    <!-- Dynamic Feedback Alert Box -->
    <div id="cloud-alert-box" style="display: none; padding: 14px 18px; border-radius: 10px; margin-bottom: 20px; font-size: 14px; font-weight: 500;"></div>

    <?php if (!$is_connected): ?>
        <!-- ================= DISCONNECTED STATE ================= -->
        <!-- CENTERED PRIMARY CONNECTION CARD -->
        <div style="max-width: 600px; margin: 0 auto 36px auto;">
            <div style="background: #ffffff; border-radius: 20px; padding: 36px 32px; box-shadow: 0 10px 30px -5px rgba(0, 0, 0, 0.06), 0 20px 25px -5px rgba(78, 38, 224, 0.05); border: 1.5px solid #e0d7fe;">
                
                <div style="text-align: center; margin-bottom: 24px;">
                    <div style="width: 54px; height: 54px; border-radius: 14px; background: linear-gradient(135deg, #633cf3, #4e26e0); display: inline-flex; align-items: center; justify-content: center; box-shadow: 0 8px 18px rgba(78, 38, 224, 0.35); margin-bottom: 14px;">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17.5 19H9a7 7 0 1 1 6.71-9h1.79a4.5 4.5 0 1 1 0 9Z"/>
                        </svg>
                    </div>
                    <h2 style="margin: 0 0 6px 0; font-size: 22px; font-weight: 800; color: #0f172a; letter-spacing: -0.3px;">
                        <?php esc_html_e('Connect with Bookingor Cloud', 'bookingor'); ?>
                    </h2>
                    <p style="margin: 0; font-size: 13.5px; color: #64748b; line-height: 1.5;">
                        <?php esc_html_e('Link your WordPress website with enterprise cloud booking in seconds.', 'bookingor'); ?>
                    </p>
                </div>

                <!-- Method Nav Tabs -->
                <div style="display: flex; border-bottom: 1.5px solid #e2e8f0; margin-bottom: 24px; gap: 6px;">
                    <button type="button" class="cloud-tab-btn active" data-tab="tab-google" style="flex: 1; background: none; border: none; border-bottom: 2.5px solid #4e26e0; color: #4e26e0; font-weight: 700; font-size: 13.5px; padding: 11px 8px; cursor: pointer; margin-bottom: -2px; text-align: center; transition: all 0.2s;">
                        ⚡ <?php esc_html_e('Google & Instant', 'bookingor'); ?>
                    </button>
                    <button type="button" class="cloud-tab-btn" data-tab="tab-login" style="flex: 1; background: none; border: none; border-bottom: 2.5px solid transparent; color: #64748b; font-weight: 600; font-size: 13.5px; padding: 11px 8px; cursor: pointer; margin-bottom: -2px; text-align: center; transition: all 0.2s;">
                        ✉️ <?php esc_html_e('Email & Password', 'bookingor'); ?>
                    </button>
                    <button type="button" class="cloud-tab-btn" data-tab="tab-token" style="flex: 1; background: none; border: none; border-bottom: 2.5px solid transparent; color: #64748b; font-weight: 600; font-size: 13.5px; padding: 11px 8px; cursor: pointer; margin-bottom: -2px; text-align: center; transition: all 0.2s;">
                        🛡️ <?php esc_html_e('API Token', 'bookingor'); ?>
                    </button>
                </div>

                <!-- Tab 1: Google & Instant Connect (Default Center UI) -->
                <div id="tab-google" class="cloud-tab-content">
                    
                    <!-- GOOGLE SIGN IN & SIGN UP (TOP PROMINENT ACTION) -->
                    <div style="margin-bottom: 16px;">
                        <button type="button" id="btn-google-connect" style="width: 100%; display: flex; align-items: center; justify-content: center; gap: 12px; background: #ffffff; border: 1.5px solid #cbd5e1; border-radius: 12px; padding: 14px 20px; font-size: 15px; font-weight: 700; color: #1e293b; cursor: pointer; transition: all 0.2s; box-shadow: 0 2px 6px rgba(0,0,0,0.06);">
                            <svg width="22" height="22" viewBox="0 0 24 24">
                                <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                                <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                                <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z"/>
                                <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z"/>
                            </svg>
                            <span><?php esc_html_e('Sign in or Sign up with Google', 'bookingor'); ?></span>
                        </button>
                        <span style="font-size: 11.5px; color: #64748b; display: block; text-align: center; margin-top: 6px;">
                            <?php esc_html_e('Instantly authorizes and connects using your Google account', 'bookingor'); ?>
                        </span>
                    </div>

                    <!-- DIVIDER -->
                    <div style="display: flex; align-items: center; margin: 20px 0; text-align: center;">
                        <div style="flex: 1; height: 1px; background: #e2e8f0;"></div>
                        <span style="padding: 0 14px; font-size: 11px; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.5px;">
                            <?php esc_html_e('or 1-click cloud handshake', 'bookingor'); ?>
                        </span>
                        <div style="flex: 1; height: 1px; background: #e2e8f0;"></div>
                    </div>

                    <!-- 1-CLICK CLOUD CONNECT BUTTON -->
                    <div style="margin-bottom: 16px;">
                        <button type="button" id="btn-direct-cloud-connect" style="width: 100%; display: flex; align-items: center; justify-content: center; gap: 10px; background: linear-gradient(135deg, #633cf3, #4e26e0); border: none; border-radius: 12px; padding: 14px 20px; font-size: 15px; font-weight: 700; color: #ffffff; cursor: pointer; transition: all 0.2s; box-shadow: 0 4px 14px rgba(78, 38, 224, 0.35);">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path>
                                <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path>
                            </svg>
                            <span><?php esc_html_e('Connect with Bookingor.com', 'bookingor'); ?></span>
                        </button>
                        <span style="font-size: 11.5px; color: #64748b; display: block; text-align: center; margin-top: 6px;">
                            <?php esc_html_e('Opens bookingor.com in a secure new tab to pair automatically', 'bookingor'); ?>
                        </span>
                    </div>

                    <!-- GOOGLE DIRECT CONNECT CONFIRMATION PANEL -->
                    <div id="google-auth-panel" style="display: none; background: #faf8ff; border: 1.5px solid #e0d7fe; border-radius: 12px; padding: 18px 20px; margin-top: 18px; box-shadow: 0 4px 12px rgba(78, 38, 224, 0.08);">
                        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px;">
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <svg width="20" height="20" viewBox="0 0 24 24">
                                    <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                                    <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                                    <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z"/>
                                    <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z"/>
                                </svg>
                                <strong style="font-size: 14px; color: #1e293b;"><?php esc_html_e('Connect with Google / Gmail', 'bookingor'); ?></strong>
                            </div>
                            <button type="button" id="btn-cancel-google" style="background: none; border: none; font-size: 20px; line-height: 1; color: #94a3b8; cursor: pointer;">&times;</button>
                        </div>
                        <p style="font-size: 13px; color: #475569; margin: 0 0 12px 0; line-height: 1.45;">
                            <?php esc_html_e('Enter your Google or Gmail account address. Bookingor Cloud will authenticate your account and link this WordPress website in 1 click (no password required):', 'bookingor'); ?>
                        </p>
                        <form id="form-google-direct-connect">
                            <div style="margin-bottom: 12px;">
                                <input type="email" id="google-direct-email" required class="large-text" style="width: 100%; border-radius: 8px; border: 1.5px solid #cbd5e1; padding: 10px 14px; font-size: 14px; box-sizing: border-box;" placeholder="yourname@gmail.com" value="<?php echo esc_attr(wp_get_current_user()->user_email); ?>" />
                            </div>
                            <button type="submit" id="btn-submit-google-direct" style="width: 100%; background: linear-gradient(135deg, #633cf3, #4e26e0); border: none; color: #ffffff; border-radius: 8px; font-weight: 700; font-size: 14px; padding: 11px 20px; cursor: pointer; box-shadow: 0 4px 14px rgba(78, 38, 224, 0.35);">
                                ⚡ <?php esc_html_e('Authorize & Connect via Google', 'bookingor'); ?>
                            </button>
                        </form>
                    </div>

                </div>

                <!-- Tab 2: Account Login (Email & Password) -->
                <div id="tab-login" class="cloud-tab-content" style="display: none;">
                    <form id="form-cloud-login">
                        <div style="margin-bottom: 16px;">
                            <label style="display: block; font-size: 13px; font-weight: 600; color: #334155; margin-bottom: 6px;">
                                <?php esc_html_e('Bookingor / Google Account Email', 'bookingor'); ?>
                            </label>
                            <input type="email" id="cloud-login-email" required class="large-text" style="width: 100%; border-radius: 8px; border: 1.5px solid #cbd5e1; padding: 10px 14px; font-size: 14px; box-sizing: border-box;" placeholder="yourname@gmail.com" />
                        </div>
                        <div style="margin-bottom: 22px;">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                                <label style="font-size: 13px; font-weight: 600; color: #334155;">
                                    <?php esc_html_e('Password', 'bookingor'); ?>
                                </label>
                                <a href="https://bookingor.com/password/reset" target="_blank" style="font-size: 12px; color: #4e26e0; text-decoration: none;">
                                    <?php esc_html_e('Forgot password?', 'bookingor'); ?>
                                </a>
                            </div>
                            <input type="password" id="cloud-login-password" required class="large-text" style="width: 100%; border-radius: 8px; border: 1.5px solid #cbd5e1; padding: 10px 14px; font-size: 14px; box-sizing: border-box;" placeholder="••••••••" />
                        </div>

                        <button type="submit" id="btn-submit-login" style="width: 100%; background: linear-gradient(135deg, #633cf3, #4e26e0); border: none; color: #ffffff; border-radius: 8px; font-weight: 700; font-size: 14.5px; padding: 12px 24px; cursor: pointer; box-shadow: 0 4px 14px rgba(78, 38, 224, 0.35); transition: all 0.2s;">
                            <?php esc_html_e('Connect Bookingor Cloud', 'bookingor'); ?>
                        </button>
                    </form>
                </div>

                <!-- Tab 3: API Token -->
                <div id="tab-token" class="cloud-tab-content" style="display: none;">
                    <form id="form-cloud-token">
                        <div style="margin-bottom: 18px;">
                            <label style="display: block; font-size: 13px; font-weight: 600; color: #334155; margin-bottom: 6px;">
                                <?php esc_html_e('Sanctum Bearer Token', 'bookingor'); ?>
                            </label>
                            <textarea id="cloud-api-token-input" rows="3" required class="large-text" style="width: 100%; border-radius: 8px; border: 1.5px solid #cbd5e1; padding: 10px 12px; font-family: monospace; font-size: 12.5px; box-sizing: border-box;" placeholder="Paste your Bookingor Cloud Bearer Token here..."></textarea>
                            <span style="font-size: 12px; color: #64748b; display: block; margin-top: 6px;">
                                <?php esc_html_e('Generate your token in your Bookingor Partner portal under Settings > API.', 'bookingor'); ?>
                            </span>
                        </div>
                        <button type="submit" id="btn-submit-token" style="width: 100%; background: linear-gradient(135deg, #633cf3, #4e26e0); border: none; color: #ffffff; border-radius: 8px; font-weight: 700; font-size: 14.5px; padding: 12px 24px; cursor: pointer; box-shadow: 0 4px 14px rgba(78, 38, 224, 0.35);">
                            <?php esc_html_e('Verify & Connect Token', 'bookingor'); ?>
                        </button>
                    </form>
                </div>

                <!-- Footer Links -->
                <div style="margin-top: 24px; padding-top: 18px; border-top: 1px solid #f1f5f9; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px;">
                    <span style="font-size: 12.5px; color: #64748b;">
                        <?php esc_html_e('Need an account?', 'bookingor'); ?>
                        <?php
                        $register_connect_url = 'https://bookingor.com/connect/wordpress?' . http_build_query([
                            'site_url'  => get_site_url(),
                            'site_name' => get_bloginfo('name'),
                            'mode'      => 'register',
                        ]);
                        ?>
                        <a href="<?php echo esc_url($register_connect_url); ?>" id="btn-cloud-signup-link" target="_blank" style="color: #4e26e0; text-decoration: none; font-weight: 700; margin-left: 4px;">
                            <?php esc_html_e('Sign up free →', 'bookingor'); ?>
                        </a>
                    </span>
                    <span style="font-size: 12px; color: #94a3b8;">
                        🔒 <?php esc_html_e('256-bit encrypted', 'bookingor'); ?>
                    </span>
                </div>

            </div>
        </div>

        <!-- WHAT YOU GET WITH BOOKINGOR CLOUD (AT BOTTOM) -->
        <div style="background: #ffffff; border-radius: 16px; padding: 32px; box-shadow: 0 4px 20px -2px rgba(0, 0, 0, 0.05); border: 1px solid #e2e8f0; margin-bottom: 28px;">
            <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px; margin-bottom: 24px; border-bottom: 1px solid #f1f5f9; padding-bottom: 16px;">
                <div>
                    <h3 style="font-size: 18px; font-weight: 800; color: #0f172a; margin: 0 0 4px 0; display: flex; align-items: center; gap: 8px;">
                        <span>✨</span> <?php esc_html_e('What You Get With Bookingor Cloud', 'bookingor'); ?>
                    </h3>
                    <p style="margin: 0; font-size: 13.5px; color: #64748b;">
                        <?php esc_html_e('Enterprise features included when connecting your WordPress website to Bookingor enterprise cloud.', 'bookingor'); ?>
                    </p>
                </div>
                <span style="display: inline-flex; align-items: center; gap: 6px; background: #f5f3ff; color: #4e26e0; border: 1px solid #ddd6fe; padding: 5px 14px; border-radius: 9999px; font-size: 12px; font-weight: 700;">
                    🔒 <?php esc_html_e('Enterprise 99.9% Uptime SLA', 'bookingor'); ?>
                </span>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 18px;">
                <div style="display: flex; gap: 14px; align-items: flex-start; padding: 18px; background: #f8fafc; border-radius: 12px; border: 1px solid #f1f5f9;">
                    <div style="width: 36px; height: 36px; border-radius: 10px; background: #ecfdf5; color: #059669; display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 16px; font-weight: 800;">✓</div>
                    <div>
                        <strong style="font-size: 14px; color: #1e293b; display: block; margin-bottom: 4px;"><?php esc_html_e('Official WhatsApp & SMS Automation', 'bookingor'); ?></strong>
                        <span style="font-size: 12.5px; color: #64748b; line-height: 1.45; display: block;"><?php esc_html_e('Send 24h & 2h booking reminders and confirmations directly via Meta Cloud API.', 'bookingor'); ?></span>
                    </div>
                </div>

                <div style="display: flex; gap: 14px; align-items: flex-start; padding: 18px; background: #f8fafc; border-radius: 12px; border: 1px solid #f1f5f9;">
                    <div style="width: 36px; height: 36px; border-radius: 10px; background: #ecfdf5; color: #059669; display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 16px; font-weight: 800;">✓</div>
                    <div>
                        <strong style="font-size: 14px; color: #1e293b; display: block; margin-bottom: 4px;"><?php esc_html_e('Reserve with Google Integration', 'bookingor'); ?></strong>
                        <span style="font-size: 12.5px; color: #64748b; line-height: 1.45; display: block;"><?php esc_html_e('Allow clients to book your services straight from Google Maps and Google Search.', 'bookingor'); ?></span>
                    </div>
                </div>

                <div style="display: flex; gap: 14px; align-items: flex-start; padding: 18px; background: #f8fafc; border-radius: 12px; border: 1px solid #f1f5f9;">
                    <div style="width: 36px; height: 36px; border-radius: 10px; background: #ecfdf5; color: #059669; display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 16px; font-weight: 800;">✓</div>
                    <div>
                        <strong style="font-size: 14px; color: #1e293b; display: block; margin-bottom: 4px;"><?php esc_html_e('Mobile Partner App (iOS & Android)', 'bookingor'); ?></strong>
                        <span style="font-size: 12.5px; color: #64748b; line-height: 1.45; display: block;"><?php esc_html_e('Track appointments, accept bookings, and receive push notifications on the go.', 'bookingor'); ?></span>
                    </div>
                </div>

                <div style="display: flex; gap: 14px; align-items: flex-start; padding: 18px; background: #f8fafc; border-radius: 12px; border: 1px solid #f1f5f9;">
                    <div style="width: 36px; height: 36px; border-radius: 10px; background: #ecfdf5; color: #059669; display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 16px; font-weight: 800;">✓</div>
                    <div>
                        <strong style="font-size: 14px; color: #1e293b; display: block; margin-bottom: 4px;"><?php esc_html_e('Instant Video Rooms (Bookingor Call Pro)', 'bookingor'); ?></strong>
                        <span style="font-size: 12.5px; color: #64748b; line-height: 1.45; display: block;"><?php esc_html_e('Built-in WebRTC video consultations without separate Zoom accounts or licenses.', 'bookingor'); ?></span>
                    </div>
                </div>

                <div style="display: flex; gap: 14px; align-items: flex-start; padding: 18px; background: #f8fafc; border-radius: 12px; border: 1px solid #f1f5f9;">
                    <div style="width: 36px; height: 36px; border-radius: 10px; background: #ecfdf5; color: #059669; display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 16px; font-weight: 800;">✓</div>
                    <div>
                        <strong style="font-size: 14px; color: #1e293b; display: block; margin-bottom: 4px;"><?php esc_html_e('Zero WordPress Server Load', 'bookingor'); ?></strong>
                        <span style="font-size: 12.5px; color: #64748b; line-height: 1.45; display: block;"><?php esc_html_e('Offload complex calendar slots and database queries from your WordPress server.', 'bookingor'); ?></span>
                    </div>
                </div>

                <div style="display: flex; gap: 14px; align-items: flex-start; padding: 18px; background: #f8fafc; border-radius: 12px; border: 1px solid #f1f5f9;">
                    <div style="width: 36px; height: 36px; border-radius: 10px; background: #ecfdf5; color: #059669; display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 16px; font-weight: 800;">✓</div>
                    <div>
                        <strong style="font-size: 14px; color: #1e293b; display: block; margin-bottom: 4px;"><?php esc_html_e('Bank-Grade Security & Encryption', 'bookingor'); ?></strong>
                        <span style="font-size: 12.5px; color: #64748b; line-height: 1.45; display: block;"><?php esc_html_e('Protected by TLS 1.3 encryption, secure API Sanctum tokens, and GDPR compliance.', 'bookingor'); ?></span>
                    </div>
                </div>
            </div>
        </div>

    <?php else: ?>
        <!-- ================= CONNECTED STATE ================= -->

        <!-- Booking Resources (Category, Services, Staff, Location) Cards in Connected State -->
        <?php include plugin_dir_path(__FILE__) . 'ResourceCards.php'; ?>

        <!-- Account Details Card -->
        <div style="background: #ffffff; border-radius: 16px; padding: 26px; box-shadow: 0 4px 20px -2px rgba(0, 0, 0, 0.05); border: 1px solid #e2e8f0; margin-bottom: 24px;">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 18px; border-bottom: 1px solid #f1f5f9; padding-bottom: 14px;">
                <h2 style="margin: 0; font-size: 17px; font-weight: 800; color: #0f172a; display: flex; align-items: center; gap: 8px;">
                    <span>🏢</span> <?php esc_html_e('Connected Account', 'bookingor'); ?>
                </h2>
                <span style="background: #ecfdf5; color: #059669; font-size: 12px; font-weight: 800; padding: 4px 12px; border-radius: 9999px;">
                    <?php echo esc_html(strtoupper($plan_name)); ?>
                </span>
            </div>

            <div style="display: flex; align-items: center; gap: 16px; margin-bottom: 20px;">
                <div style="width: 58px; height: 58px; border-radius: 14px; background: #f5f3ff; display: flex; align-items: center; justify-content: center; font-size: 22px; font-weight: 800; color: #4e26e0; overflow: hidden; border: 1.5px solid #e0d7fe; flex-shrink: 0;">
                    <?php if (!empty($avatar_url)): ?>
                        <img src="<?php echo esc_url($avatar_url); ?>" alt="Avatar" style="width: 100%; height: 100%; object-fit: cover;" />
                    <?php else: ?>
                        <?php echo esc_html(strtoupper(substr($business_name, 0, 2))); ?>
                    <?php endif; ?>
                </div>
                <div style="overflow: hidden;">
                    <h3 style="margin: 0 0 3px 0; font-size: 17px; font-weight: 800; color: #0f172a; white-space: nowrap; text-overflow: ellipsis; overflow: hidden;">
                        <?php echo esc_html($business_name); ?>
                    </h3>
                    <div style="font-size: 13.5px; color: #64748b; margin-bottom: 3px;">
                        <?php echo esc_html($partner_email); ?>
                    </div>
                    <div style="font-size: 11.5px; color: #94a3b8;">
                        <?php esc_html_e('Connected to:', 'bookingor'); ?> <strong style="color: #4e26e0;">https://bookingor.com</strong>
                    </div>
                </div>
            </div>

            <!-- Booking Link Bar -->
            <div style="background: #f8fafc; border: 1.5px solid #e2e8f0; border-radius: 12px; padding: 14px 16px; margin-bottom: 16px;">
                <label style="display: block; font-size: 11.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; color: #64748b; margin-bottom: 8px;">
                    <?php esc_html_e('Live Cloud Booking Page', 'bookingor'); ?>
                </label>
                <div style="display: flex; gap: 8px; align-items: center;">
                    <input type="text" readonly id="cloud-booking-url-input" class="large-text" style="background: #ffffff; border-radius: 8px; font-size: 12.5px; padding: 0 12px; border: 1.5px solid #cbd5e1; height: 38px; line-height: 38px; box-sizing: border-box;" value="<?php echo esc_url($booking_url); ?>" />
                    <button type="button" class="bk-modern-copy-btn copy-text-btn" data-target="#cloud-booking-url-input" style="height: 38px !important; padding: 0 16px !important; font-size: 12.5px !important;">
                        <svg class="bk-copy-svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                            <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
                        </svg>
                        <span class="bk-copy-label"><?php esc_html_e('Copy Link', 'bookingor'); ?></span>
                    </button>
                    <a href="<?php echo esc_url($booking_url); ?>" target="_blank" style="background: #ffffff; border: 1.5px solid #cbd5e1; color: #334155; border-radius: 8px; font-weight: 700; font-size: 12.5px; white-space: nowrap; padding: 0 14px; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; height: 38px; box-sizing: border-box; transition: all 0.15s ease;">
                        <span><?php esc_html_e('Visit', 'bookingor'); ?></span>
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                    </a>
                </div>
            </div>

            <?php if (!empty($last_sync)): ?>
                <div style="font-size: 11.5px; color: #94a3b8; text-align: right;">
                    <?php esc_html_e('Last synchronized:', 'bookingor'); ?> <?php echo esc_html($last_sync); ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Shortcode & Embed Integration Center -->
        <style>
            .bk-embed-code-wrap {
                display: flex;
                align-items: center;
                justify-content: space-between;
                background: #f8fafc;
                border: 1.5px solid #e2e8f0;
                border-radius: 9px;
                padding: 6px 7px 6px 12px;
                margin-bottom: 8px;
                gap: 10px;
                transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
                box-sizing: border-box;
            }
            .bk-embed-code-wrap:hover {
                border-color: #cbd5e1;
                background: #ffffff;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
            }
            .bk-embed-code {
                font-family: ui-monospace, SFMono-Regular, "SF Mono", Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace !important;
                font-size: 11.5px !important;
                font-weight: 700 !important;
                color: #4338ca !important;
                background: transparent !important;
                padding: 0 !important;
                border: none !important;
                word-break: break-all;
                user-select: all;
                letter-spacing: -0.2px;
                line-height: 1.4;
            }
            button.bk-modern-copy-btn,
            .bk-modern-copy-btn {
                appearance: none !important;
                -webkit-appearance: none !important;
                outline: none !important;
                border: none !important;
                background: linear-gradient(135deg, #633cf3 0%, #4e26e0 100%) !important;
                color: #ffffff !important;
                padding: 6px 12px !important;
                border-radius: 6px !important;
                font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen-Sans, Ubuntu, Cantarell, "Helvetica Neue", sans-serif !important;
                font-size: 11.5px !important;
                font-weight: 700 !important;
                letter-spacing: 0.2px !important;
                cursor: pointer !important;
                display: inline-flex !important;
                align-items: center !important;
                justify-content: center !important;
                gap: 5px !important;
                white-space: nowrap !important;
                transition: all 0.18s cubic-bezier(0.4, 0, 0.2, 1) !important;
                box-shadow: 0 2px 5px rgba(78, 38, 224, 0.25) !important;
                line-height: 1 !important;
                height: 28px !important;
                min-height: 28px !important;
                max-height: 38px !important;
                flex-shrink: 0 !important;
                user-select: none !important;
                box-sizing: border-box !important;
                text-decoration: none !important;
            }
            button.bk-modern-copy-btn:hover,
            .bk-modern-copy-btn:hover {
                background: linear-gradient(135deg, #532cd8 0%, #3d1cb5 100%) !important;
                color: #ffffff !important;
                transform: translateY(-1px) !important;
                box-shadow: 0 4px 10px rgba(78, 38, 224, 0.35) !important;
            }
            button.bk-modern-copy-btn:hover svg,
            .bk-modern-copy-btn:hover svg {
                stroke: #ffffff !important;
            }
            button.bk-modern-copy-btn:active,
            .bk-modern-copy-btn:active {
                transform: translateY(0) scale(0.97) !important;
                box-shadow: 0 1px 3px rgba(78, 38, 224, 0.2) !important;
            }
            button.bk-modern-copy-btn:focus,
            .bk-modern-copy-btn:focus {
                outline: none !important;
                box-shadow: 0 0 0 3px rgba(99, 60, 243, 0.35), 0 2px 5px rgba(78, 38, 224, 0.25) !important;
            }
            button.bk-modern-copy-btn.copied,
            .bk-modern-copy-btn.copied {
                background: linear-gradient(135deg, #10b981 0%, #059669 100%) !important;
                color: #ffffff !important;
                box-shadow: 0 2px 8px rgba(5, 150, 105, 0.32) !important;
                transform: none !important;
            }
            button.bk-modern-copy-btn.copied svg,
            .bk-modern-copy-btn.copied svg {
                stroke: #ffffff !important;
            }
            .bk-preview-link {
                font-size: 11.5px;
                font-weight: 600;
                color: #4e26e0;
                text-decoration: none;
                display: inline-flex;
                align-items: center;
                gap: 4px;
                transition: color 0.15s ease;
            }
            .bk-preview-link:hover {
                color: #3718b5;
                text-decoration: underline;
            }
        </style>

        <div style="background: #ffffff; border-radius: 16px; padding: 28px; box-shadow: 0 4px 20px -2px rgba(0, 0, 0, 0.05); border: 1px solid #e2e8f0; margin-bottom: 24px;">
            <div style="display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid #f1f5f9; padding-bottom: 16px; margin-bottom: 20px;">
                <div>
                    <div style="display: inline-flex; align-items: center; gap: 6px; background: #fef3c7; color: #b45309; padding: 3px 10px; border-radius: 9999px; font-size: 11px; font-weight: 700; margin-bottom: 6px; text-transform: uppercase; letter-spacing: 0.5px;">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon></svg>
                        <?php esc_html_e('Embedding & Integration Center', 'bookingor'); ?>
                    </div>
                    <h2 style="margin: 0; font-size: 20px; font-weight: 800; color: #0f172a;"><?php esc_html_e('Shortcodes & Embed Code', 'bookingor'); ?></h2>
                    <p style="margin: 4px 0 0 0; font-size: 13.5px; color: #64748b;"><?php esc_html_e('Bookingor Cloud offers 8 full booking page designs, dedicated single-service embed designs, and 3 display modes (Inline, Lightbox Popup, Sticky Floating).', 'bookingor'); ?></p>
                </div>
            </div>

            <!-- Sub Navigation Tabs -->
            <div style="display: flex; gap: 8px; border-bottom: 2px solid #e2e8f0; margin-bottom: 24px; overflow-x: auto; padding-bottom: 0;">
                <button type="button" class="embed-subtab-btn active" data-tab="tab-full-designs" style="background: transparent; border: none; border-bottom: 2px solid #4e26e0; padding: 10px 18px; font-size: 13.5px; font-weight: 700; color: #4e26e0; cursor: pointer; display: flex; align-items: center; gap: 8px; transition: all 0.2s; margin-bottom: -2px; white-space: nowrap;">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
                    <?php esc_html_e('All Services Designs (1 - 8)', 'bookingor'); ?>
                    <span style="background: #ede9fe; color: #4e26e0; padding: 2px 7px; border-radius: 9999px; font-size: 11px; font-weight: 800;">8</span>
                </button>
                <button type="button" class="embed-subtab-btn" data-tab="tab-single-service" style="background: transparent; border: none; border-bottom: 2px solid transparent; padding: 10px 18px; font-size: 13.5px; font-weight: 700; color: #64748b; cursor: pointer; display: flex; align-items: center; gap: 8px; transition: all 0.2s; margin-bottom: -2px; white-space: nowrap;">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"></path><line x1="7" y1="7" x2="7.01" y2="7"></line></svg>
                    <?php esc_html_e('Single Service Designs', 'bookingor'); ?>
                    <span style="background: #f1f5f9; color: #475569; padding: 2px 7px; border-radius: 9999px; font-size: 11px; font-weight: 800;">Single</span>
                </button>
                <button type="button" class="embed-subtab-btn" data-tab="tab-display-modes" style="background: transparent; border: none; border-bottom: 2px solid transparent; padding: 10px 18px; font-size: 13.5px; font-weight: 700; color: #64748b; cursor: pointer; display: flex; align-items: center; gap: 8px; transition: all 0.2s; margin-bottom: -2px; white-space: nowrap;">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon></svg>
                    <?php esc_html_e('Display Modes & Cheatsheet', 'bookingor'); ?>
                </button>
            </div>

            <!-- TAB 1: ALL SERVICES DESIGNS (DESIGNS 1 - 8) -->
            <div id="tab-full-designs" class="embed-subtab-content" style="display: block;">
                <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 14px 18px; margin-bottom: 20px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px;">
                    <div style="font-size: 13px; color: #475569;">
                        <strong><?php esc_html_e('Full Catalog Designs:', 'bookingor'); ?></strong> <?php esc_html_e('Embed your entire booking catalog using any of the 8 cloud layouts. Add the shortcode to any WordPress page, post, or builder.', 'bookingor'); ?>
                    </div>
                    <?php if (!empty($booking_url)): ?>
                        <a href="<?php echo esc_url($booking_url); ?>" target="_blank" rel="noopener noreferrer" style="font-size: 12.5px; font-weight: 700; color: #4e26e0; text-decoration: none; display: inline-flex; align-items: center; gap: 5px;">
                            <span><?php esc_html_e('Live Cloud Booking Page', 'bookingor'); ?></span>
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                        </a>
                    <?php endif; ?>
                </div>

                <?php
                $all_designs = [
                    [
                        'id'          => 1,
                        'name'        => __('Design 1: Classic Grid', 'bookingor'),
                        'badge'       => __('Classic', 'bookingor'),
                        'badge_color' => '#475569',
                        'badge_bg'    => '#f1f5f9',
                        'desc'        => __('Clean, classic catalog grid displaying all services and categories in a simple multi-column layout.', 'bookingor'),
                        'code'        => '[bookingor_cloud design="1"]',
                    ],
                    [
                        'id'          => 2,
                        'name'        => __('Design 2: Modern Structured', 'bookingor'),
                        'badge'       => __('Default', 'bookingor'),
                        'badge_color' => '#16a34a',
                        'badge_bg'    => '#dcfce7',
                        'desc'        => __('Modern layout with category navigation tabs, bold cards, duration pills, and instant slot picking.', 'bookingor'),
                        'code'        => '[bookingor_cloud design="2"]',
                    ],
                    [
                        'id'          => 3,
                        'name'        => __('Design 3: Clean Split-View', 'bookingor'),
                        'badge'       => __('Split-View', 'bookingor'),
                        'badge_color' => '#0284c7',
                        'badge_bg'    => '#e0f2fe',
                        'desc'        => __('Two-column split view with service list on left and dynamic booking calendar and summary on right.', 'bookingor'),
                        'code'        => '[bookingor_cloud design="3"]',
                    ],
                    [
                        'id'          => 4,
                        'name'        => __('Design 4: Step-by-Step Wizard', 'bookingor'),
                        'badge'       => __('Interactive Wizard', 'bookingor'),
                        'badge_color' => '#7c3aed',
                        'badge_bg'    => '#ede9fe',
                        'desc'        => __('Structured multi-step booking wizard with progress step indicators, category search, and fast checkout.', 'bookingor'),
                        'code'        => '[bookingor_cloud design="4"]',
                    ],
                    [
                        'id'          => 5,
                        'name'        => __('Design 5: Minimalist Express', 'bookingor'),
                        'badge'       => __('Minimalist', 'bookingor'),
                        'badge_color' => '#d97706',
                        'badge_bg'    => '#fef3c7',
                        'desc'        => __('Ultra-compact booking layout optimized for rapid calendar slot picking with sleek typography.', 'bookingor'),
                        'code'        => '[bookingor_cloud design="5"]',
                    ],
                    [
                        'id'          => 6,
                        'name'        => __('Design 6: High-Converting Premium', 'bookingor'),
                        'badge'       => __('High-Converting', 'bookingor'),
                        'badge_color' => '#4e26e0',
                        'badge_bg'    => '#f5f3ff',
                        'desc'        => __('High-converting premium design with rich service cards, staff selection, and sticky order summary.', 'bookingor'),
                        'code'        => '[bookingor_cloud design="6"]',
                    ],
                    [
                        'id'          => 7,
                        'name'        => __('Design 7: Custom Elegant Cards', 'bookingor'),
                        'badge'       => __('Custom Cards', 'bookingor'),
                        'badge_color' => '#0d9488',
                        'badge_bg'    => '#ccfbf1',
                        'desc'        => __('Customized card-based layout featuring rich badges, duration tags, and elegant service metadata.', 'bookingor'),
                        'code'        => '[bookingor_cloud design="7"]',
                    ],
                    [
                        'id'          => 8,
                        'name'        => __('Design 8: Full-Screen Immersive', 'bookingor'),
                        'badge'       => __('Hero Immersive', 'bookingor'),
                        'badge_color' => '#dc2626',
                        'badge_bg'    => '#fee2e2',
                        'desc'        => __('Full-width hero layout featuring a customizable visual background and high-impact booking experience.', 'bookingor'),
                        'code'        => '[bookingor_cloud design="8"]',
                    ],
                ];
                ?>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 16px;">
                    <?php foreach ($all_designs as $d): ?>
                        <div style="border: 1px solid #e2e8f0; border-radius: 12px; padding: 18px; background: #ffffff; display: flex; flex-direction: column; justify-content: space-between; transition: all 0.2s; box-shadow: 0 1px 3px rgba(0,0,0,0.03);">
                            <div>
                                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px;">
                                    <div style="display: flex; align-items: center; gap: 8px;">
                                        <span style="background: #f5f3ff; color: #4e26e0; width: 28px; height: 28px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; font-weight: 800; font-size: 13px;">
                                            <?php echo $d['id']; ?>
                                        </span>
                                        <strong style="font-size: 13.5px; color: #0f172a;"><?php echo esc_html($d['name']); ?></strong>
                                    </div>
                                    <span style="background: <?php echo esc_attr($d['badge_bg']); ?>; color: <?php echo esc_attr($d['badge_color']); ?>; font-size: 10.5px; font-weight: 700; padding: 2px 8px; border-radius: 9999px;">
                                        <?php echo esc_html($d['badge']); ?>
                                    </span>
                                </div>
                                <p style="font-size: 12px; color: #64748b; margin: 0 0 12px 0; line-height: 1.5; min-height: 36px;">
                                    <?php echo esc_html($d['desc']); ?>
                                </p>
                            </div>

                            <div>
                                <div class="bk-embed-code-wrap">
                                    <code id="sc-full-<?php echo $d['id']; ?>" class="bk-embed-code"><?php echo esc_html($d['code']); ?></code>
                                    <button type="button" class="bk-modern-copy-btn copy-text-btn" data-target="#sc-full-<?php echo $d['id']; ?>">
                                        <svg class="bk-copy-svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                            <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                                            <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
                                        </svg>
                                        <span class="bk-copy-label"><?php esc_html_e('Copy', 'bookingor'); ?></span>
                                    </button>
                                </div>
                                <div style="display: flex; align-items: center; justify-content: space-between;">
                                    <small style="color: #94a3b8; font-size: 11px;"><?php echo ($d['id'] === 2) ? esc_html__('Default layout', 'bookingor') : sprintf(esc_html__('Loads Design %d', 'bookingor'), $d['id']); ?></small>
                                    <?php if (!empty($booking_url)): ?>
                                        <a href="<?php echo esc_url(add_query_arg('design', $d['id'], $booking_url)); ?>" target="_blank" rel="noopener noreferrer" class="bk-preview-link">
                                            <span><?php esc_html_e('Preview', 'bookingor'); ?></span>
                                            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- TAB 2: SINGLE SERVICE DESIGNS -->
            <div id="tab-single-service" class="embed-subtab-content" style="display: none;">
                <!-- Instructions Banner -->
                <div style="background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 10px; padding: 14px 18px; margin-bottom: 20px;">
                    <div style="display: flex; align-items: flex-start; gap: 10px;">
                        <span style="font-size: 18px; line-height: 1;">💡</span>
                        <div style="font-size: 13px; color: #1e40af; line-height: 1.5;">
                            <strong><?php esc_html_e('How Single Service Embedding Works:', 'bookingor'); ?></strong><br>
                            <?php esc_html_e('Use these shortcodes on specific service pages, marketing funnels, or blog posts. Replace', 'bookingor'); ?>
                            <code style="background: #dbeafe; color: #1e3a8a; padding: 2px 6px; border-radius: 4px; font-weight: 700;">your-service-slug</code>
                            <?php esc_html_e('with your actual service slug from Bookingor Cloud (e.g. haircut, massage, dental-checkup).', 'bookingor'); ?>
                        </div>
                    </div>
                </div>

                <?php
                $single_designs = [
                    [
                        'name'        => __('Standard Single Service (Design 6)', 'bookingor'),
                        'badge'       => __('Recommended', 'bookingor'),
                        'badge_color' => '#16a34a',
                        'badge_bg'    => '#dcfce7',
                        'desc'        => __('Direct 1-service checkout layout featuring staff selection, service overview, live calendar, and booking confirmation.', 'bookingor'),
                        'code'        => '[bookingor_cloud service="your-service-slug"]',
                        'note'        => __('Defaults to Design 6 Single Layout', 'bookingor'),
                    ],
                    [
                        'name'        => __('Minimalist Single Service (Design 5)', 'bookingor'),
                        'badge'       => __('Design 5', 'bookingor'),
                        'badge_color' => '#d97706',
                        'badge_bg'    => '#fef3c7',
                        'desc'        => __('Minimalist single-service slot picker layout with clean typography, compact layout, and quick slot selection.', 'bookingor'),
                        'code'        => '[bookingor_cloud service="your-service-slug" design="5"]',
                        'note'        => __('Fast minimalist slot picker', 'bookingor'),
                    ],
                    [
                        'name'        => __('Premium Single Service (Design 6)', 'bookingor'),
                        'badge'       => __('Design 6', 'bookingor'),
                        'badge_color' => '#4e26e0',
                        'badge_bg'    => '#f5f3ff',
                        'desc'        => __('High-converting premium single-service layout with prominent pricing, staff selection, and sticky appointment summary.', 'bookingor'),
                        'code'        => '[bookingor_cloud service="your-service-slug" design="6"]',
                        'note'        => __('High-converting single layout', 'bookingor'),
                    ],
                    [
                        'name'        => __('Custom Single Service (Design 7)', 'bookingor'),
                        'badge'       => __('Design 7', 'bookingor'),
                        'badge_color' => '#0d9488',
                        'badge_bg'    => '#ccfbf1',
                        'desc'        => __('Customized single service card layout featuring badges, duration pills, service description, and calendar slots.', 'bookingor'),
                        'code'        => '[bookingor_cloud service="your-service-slug" design="7"]',
                        'note'        => __('Custom card style', 'bookingor'),
                    ],
                    [
                        'name'        => __('Full-Screen Single Service (Design 8)', 'bookingor'),
                        'badge'       => __('Design 8', 'bookingor'),
                        'badge_color' => '#dc2626',
                        'badge_bg'    => '#fee2e2',
                        'desc'        => __('Immersive full-screen background layout tailored for high-ticket individual services and executive bookings.', 'bookingor'),
                        'code'        => '[bookingor_cloud service="your-service-slug" design="8"]',
                        'note'        => __('Full-width visual layout', 'bookingor'),
                    ],
                    [
                        'name'        => __('Single Service Lightbox Modal Button', 'bookingor'),
                        'badge'       => __('Popup Modal', 'bookingor'),
                        'badge_color' => '#7c3aed',
                        'badge_bg'    => '#ede9fe',
                        'desc'        => __('Renders an interactive button on your page that opens this single service booking directly in an overlay lightbox.', 'bookingor'),
                        'code'        => '[bookingor_cloud service="your-service-slug" mode="button" text="Book Service Now"]',
                        'note'        => __('Lightbox popup button', 'bookingor'),
                    ],
                    [
                        'name'        => __('Single Service Floating Corner Widget', 'bookingor'),
                        'badge'       => __('Floating Widget', 'bookingor'),
                        'badge_color' => '#0284c7',
                        'badge_bg'    => '#e0f2fe',
                        'desc'        => __('A persistent floating button pinned in the corner of your page that opens instant booking for this service.', 'bookingor'),
                        'code'        => '[bookingor_cloud service="your-service-slug" mode="floating"]',
                        'note'        => __('Bottom-right floating trigger', 'bookingor'),
                    ],
                ];
                ?>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 16px;">
                    <?php foreach ($single_designs as $idx => $s): ?>
                        <div style="border: 1px solid #e2e8f0; border-radius: 12px; padding: 18px; background: #ffffff; display: flex; flex-direction: column; justify-content: space-between; transition: all 0.2s; box-shadow: 0 1px 3px rgba(0,0,0,0.03);">
                            <div>
                                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px;">
                                    <strong style="font-size: 13.5px; color: #0f172a;"><?php echo esc_html($s['name']); ?></strong>
                                    <span style="background: <?php echo esc_attr($s['badge_bg']); ?>; color: <?php echo esc_attr($s['badge_color']); ?>; font-size: 10.5px; font-weight: 700; padding: 2px 8px; border-radius: 9999px;">
                                        <?php echo esc_html($s['badge']); ?>
                                    </span>
                                </div>
                                <p style="font-size: 12px; color: #64748b; margin: 0 0 12px 0; line-height: 1.5; min-height: 36px;">
                                    <?php echo esc_html($s['desc']); ?>
                                </p>
                            </div>

                            <div>
                                <div class="bk-embed-code-wrap">
                                    <code id="sc-single-<?php echo $idx; ?>" class="bk-embed-code"><?php echo esc_html($s['code']); ?></code>
                                    <button type="button" class="bk-modern-copy-btn copy-text-btn" data-target="#sc-single-<?php echo $idx; ?>">
                                        <svg class="bk-copy-svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                            <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                                            <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
                                        </svg>
                                        <span class="bk-copy-label"><?php esc_html_e('Copy', 'bookingor'); ?></span>
                                    </button>
                                </div>
                                <small style="color: #94a3b8; font-size: 11px;"><?php echo esc_html($s['note']); ?></small>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- TAB 3: DISPLAY MODES & CHEATSHEET -->
            <div id="tab-display-modes" class="embed-subtab-content" style="display: none;">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 18px; margin-bottom: 24px;">

                    <!-- Style 1: Inline -->
                    <div style="border: 1px solid #e2e8f0; border-radius: 12px; padding: 18px; background: #f8fafc;">
                        <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 10px;">
                            <span style="background: #f5f3ff; color: #4e26e0; width: 28px; height: 28px; border-radius: 6px; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 13px;">1</span>
                            <strong style="font-size: 14px; color: #1e293b;"><?php esc_html_e('Inline Embed (Full Page)', 'bookingor'); ?></strong>
                        </div>
                        <p style="font-size: 12.5px; color: #64748b; margin-bottom: 12px; min-height: 36px;">
                            <?php esc_html_e('Embeds the interactive booking calendar seamlessly inside your page flow. Supports automatic height adjustment.', 'bookingor'); ?>
                        </p>
                        <div class="bk-embed-code-wrap">
                            <code id="sc-inline" class="bk-embed-code">[bookingor_cloud]</code>
                            <button type="button" class="bk-modern-copy-btn copy-text-btn" data-target="#sc-inline">
                                <svg class="bk-copy-svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                                    <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
                                </svg>
                                <span class="bk-copy-label"><?php esc_html_e('Copy', 'bookingor'); ?></span>
                            </button>
                        </div>
                        <small style="color: #94a3b8; font-size: 11px;"><?php esc_html_e('Supports attribute height="750px"', 'bookingor'); ?></small>
                    </div>

                    <!-- Style 2: Popup Modal Button -->
                    <div style="border: 1px solid #e2e8f0; border-radius: 12px; padding: 18px; background: #f8fafc;">
                        <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 10px;">
                            <span style="background: #f5f3ff; color: #4e26e0; width: 28px; height: 28px; border-radius: 6px; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 13px;">2</span>
                            <strong style="font-size: 14px; color: #1e293b;"><?php esc_html_e('Popup Lightbox Button', 'bookingor'); ?></strong>
                        </div>
                        <p style="font-size: 12.5px; color: #64748b; margin-bottom: 12px; min-height: 36px;">
                            <?php esc_html_e('Renders a sleek button that opens the cloud booking interface in an overlay lightbox modal.', 'bookingor'); ?>
                        </p>
                        <div class="bk-embed-code-wrap">
                            <code id="sc-button" class="bk-embed-code">[bookingor_cloud mode="button" text="Book Now"]</code>
                            <button type="button" class="bk-modern-copy-btn copy-text-btn" data-target="#sc-button">
                                <svg class="bk-copy-svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                                    <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
                                </svg>
                                <span class="bk-copy-label"><?php esc_html_e('Copy', 'bookingor'); ?></span>
                            </button>
                        </div>
                        <small style="color: #94a3b8; font-size: 11px;"><?php esc_html_e('Customize button text via text="Your Text"', 'bookingor'); ?></small>
                    </div>

                    <!-- Style 3: Floating Corner Widget -->
                    <div style="border: 1px solid #e2e8f0; border-radius: 12px; padding: 18px; background: #f8fafc;">
                        <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 10px;">
                            <span style="background: #f5f3ff; color: #4e26e0; width: 28px; height: 28px; border-radius: 6px; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 13px;">3</span>
                            <strong style="font-size: 14px; color: #1e293b;"><?php esc_html_e('Sticky Floating Widget', 'bookingor'); ?></strong>
                        </div>
                        <p style="font-size: 12.5px; color: #64748b; margin-bottom: 12px; min-height: 36px;">
                            <?php esc_html_e('Adds a persistent, high-converting floating booking button in the bottom-right corner of the website.', 'bookingor'); ?>
                        </p>
                        <div class="bk-embed-code-wrap">
                            <code id="sc-floating" class="bk-embed-code">[bookingor_cloud mode="floating"]</code>
                            <button type="button" class="bk-modern-copy-btn copy-text-btn" data-target="#sc-floating">
                                <svg class="bk-copy-svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                                    <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
                                </svg>
                                <span class="bk-copy-label"><?php esc_html_e('Copy', 'bookingor'); ?></span>
                            </button>
                        </div>
                        <small style="color: #94a3b8; font-size: 11px;"><?php esc_html_e('Appears in the bottom-right screen corner', 'bookingor'); ?></small>
                    </div>

                </div>

                <!-- Parameters Reference Table -->
                <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; overflow: hidden;">
                    <div style="padding: 12px 18px; background: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                        <strong style="font-size: 13.5px; color: #1e293b;"><?php esc_html_e('Shortcode Parameters & Attributes Cheatsheet', 'bookingor'); ?></strong>
                    </div>
                    <table style="width: 100%; border-collapse: collapse; font-size: 12.5px; text-align: left;">
                        <thead>
                            <tr style="background: #fafafa; border-bottom: 1px solid #e2e8f0;">
                                <th style="padding: 10px 16px; font-weight: 700; color: #475569;"><?php esc_html_e('Attribute', 'bookingor'); ?></th>
                                <th style="padding: 10px 16px; font-weight: 700; color: #475569;"><?php esc_html_e('Accepted Values', 'bookingor'); ?></th>
                                <th style="padding: 10px 16px; font-weight: 700; color: #475569;"><?php esc_html_e('Default', 'bookingor'); ?></th>
                                <th style="padding: 10px 16px; font-weight: 700; color: #475569;"><?php esc_html_e('Description', 'bookingor'); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr style="border-bottom: 1px solid #f1f5f9;">
                                <td style="padding: 10px 16px;"><code style="color: #4e26e0; font-weight: 700;">design</code></td>
                                <td style="padding: 10px 16px;"><code>1</code>, <code>2</code>, <code>3</code>, <code>4</code>, <code>5</code>, <code>6</code>, <code>7</code>, <code>8</code></td>
                                <td style="padding: 10px 16px;">Cloud default</td>
                                <td style="padding: 10px 16px; color: #64748b;"><?php esc_html_e('Selects which of the 8 cloud layouts to render.', 'bookingor'); ?></td>
                            </tr>
                            <tr style="border-bottom: 1px solid #f1f5f9;">
                                <td style="padding: 10px 16px;"><code style="color: #4e26e0; font-weight: 700;">service</code></td>
                                <td style="padding: 10px 16px;">Service slug (e.g. <code>hair-styling-consultation</code>)</td>
                                <td style="padding: 10px 16px;"><em><?php esc_html_e('None (all services)', 'bookingor'); ?></em></td>
                                <td style="padding: 10px 16px; color: #64748b;"><?php esc_html_e('Directly embeds a single specific service booking flow.', 'bookingor'); ?></td>
                            </tr>
                            <tr style="border-bottom: 1px solid #f1f5f9;">
                                <td style="padding: 10px 16px;"><code style="color: #4e26e0; font-weight: 700;">mode</code></td>
                                <td style="padding: 10px 16px;"><code>inline</code>, <code>button</code>, <code>floating</code></td>
                                <td style="padding: 10px 16px;"><code>inline</code></td>
                                <td style="padding: 10px 16px; color: #64748b;"><?php esc_html_e('Display mode: inline page frame, popup modal button, or floating corner widget.', 'bookingor'); ?></td>
                            </tr>
                            <tr style="border-bottom: 1px solid #f1f5f9;">
                                <td style="padding: 10px 16px;"><code style="color: #4e26e0; font-weight: 700;">height</code></td>
                                <td style="padding: 10px 16px;">CSS height (e.g. <code>750px</code>, <code>850px</code>)</td>
                                <td style="padding: 10px 16px;"><code>750px</code></td>
                                <td style="padding: 10px 16px; color: #64748b;"><?php esc_html_e('Starting iframe height for inline mode (auto-resizes on mobile).', 'bookingor'); ?></td>
                            </tr>
                            <tr>
                                <td style="padding: 10px 16px;"><code style="color: #4e26e0; font-weight: 700;">text</code></td>
                                <td style="padding: 10px 16px;">String text (e.g. <code>Schedule Now</code>)</td>
                                <td style="padding: 10px 16px;">Book Appointment Now</td>
                                <td style="padding: 10px 16px; color: #64748b;"><?php esc_html_e('Button label when mode="button" or mode="floating".', 'bookingor'); ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

    <?php endif; ?>

    <!-- ================= COMPARISON MATRIX: STANDARD PLUGIN VS BOOKINGOR.COM CLOUD ================= -->
    <div class="cloud-comparison-card" style="background: #ffffff; border-radius: 16px; padding: 32px; box-shadow: 0 4px 20px -2px rgba(0, 0, 0, 0.05); border: 1px solid #e2e8f0;">
        <div style="text-align: center; max-width: 720px; margin: 0 auto 28px auto;">
            <div style="display: inline-flex; align-items: center; gap: 8px; background: #f5f3ff; color: #4e26e0; border: 1px solid #ddd6fe; font-size: 12.5px; font-weight: 700; padding: 5px 14px; border-radius: 9999px; margin-bottom: 12px; text-transform: uppercase; letter-spacing: 0.5px;">
                <span>⚖️</span> <?php esc_html_e('Architecture & Feature Comparison', 'bookingor'); ?>
            </div>
            <h2 style="margin: 0 0 10px 0; font-size: 24px; font-weight: 800; color: #0f172a; line-height: 1.3;">
                <?php esc_html_e('Standard WordPress Plugin vs. Bookingor.com Cloud', 'bookingor'); ?>
            </h2>
            <p style="margin: 0; font-size: 14px; color: #64748b; line-height: 1.6;">
                <?php esc_html_e('Understand how Bookingor Cloud supercharges your website with enterprise reliability, mobile apps, and automated reminders compared to a local plugin setup.', 'bookingor'); ?>
            </p>
        </div>

        <!-- 3 Feature Highlight Metric Cards -->
        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; margin-bottom: 30px;">
            <div style="background: linear-gradient(135deg, #f0fdf4 0%, #ecfdf5 100%); border: 1px solid #bbf7d0; border-radius: 12px; padding: 20px;">
                <div style="font-size: 26px; margin-bottom: 8px;">⚡</div>
                <h4 style="margin: 0 0 6px 0; font-size: 15px; font-weight: 700; color: #166534;"><?php esc_html_e('Zero WordPress Server Load', 'bookingor'); ?></h4>
                <p style="margin: 0; font-size: 12.5px; color: #15803d; line-height: 1.5;">
                    <?php esc_html_e('Appointments, heavy calendar math, and slot availability run on cloud servers, keeping your website blazing fast.', 'bookingor'); ?>
                </p>
            </div>
            <div style="background: linear-gradient(135deg, #faf5ff 0%, #f3eeff 100%); border: 1px solid #e0d7fe; border-radius: 12px; padding: 20px;">
                <div style="font-size: 26px; margin-bottom: 8px;">💬</div>
                <h4 style="margin: 0 0 6px 0; font-size: 15px; font-weight: 700; color: #4e26e0;"><?php esc_html_e('Official WhatsApp & SMS', 'bookingor'); ?></h4>
                <p style="margin: 0; font-size: 12.5px; color: #5b21b6; line-height: 1.5;">
                    <?php esc_html_e('Drastically reduce no-shows with automated WhatsApp reminders, 2-way booking confirmations, and instant staff notifications.', 'bookingor'); ?>
                </p>
            </div>
            <div style="background: linear-gradient(135deg, #faf5ff 0%, #f3e8ff 100%); border: 1px solid #e9d5ff; border-radius: 12px; padding: 20px;">
                <div style="font-size: 26px; margin-bottom: 8px;">📱</div>
                <h4 style="margin: 0 0 6px 0; font-size: 15px; font-weight: 700; color: #6b21a8;"><?php esc_html_e('iOS & Android Mobile Apps', 'bookingor'); ?></h4>
                <p style="margin: 0; font-size: 12.5px; color: #7e22ce; line-height: 1.5;">
                    <?php esc_html_e('Manage bookings, receive instant push notifications, view earnings, and check in clients on the go via native apps.', 'bookingor'); ?>
                </p>
            </div>
        </div>

        <!-- Detailed Comparison Table -->
        <div style="overflow-x: auto; border: 1px solid #e2e8f0; border-radius: 12px;">
            <table class="widefat" style="border: none; border-collapse: collapse; width: 100%; font-size: 13.5px;">
                <thead>
                    <tr style="background: #f8fafc; border-bottom: 2px solid #e2e8f0;">
                        <th style="padding: 16px 20px; font-weight: 700; color: #334155; width: 28%; font-size: 13.5px; text-transform: uppercase; letter-spacing: 0.5px;">
                            <?php esc_html_e('Capability / Feature', 'bookingor'); ?>
                        </th>
                        <th style="padding: 16px 20px; font-weight: 700; color: #64748b; width: 36%; font-size: 13.5px;">
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <span style="display: inline-flex; width: 24px; height: 24px; border-radius: 6px; background: #e2e8f0; align-items: center; justify-content: center; font-size: 12px;">📦</span>
                                <div>
                                    <span style="display: block; font-size: 14px; color: #1e293b;"><?php esc_html_e('Standard Plugin', 'bookingor'); ?></span>
                                    <span style="display: block; font-size: 11px; font-weight: 500; color: #94a3b8;"><?php esc_html_e('Local WordPress Instance', 'bookingor'); ?></span>
                                </div>
                            </div>
                        </th>
                        <th style="padding: 16px 20px; font-weight: 700; color: #4e26e0; width: 36%; background: #faf8ff; font-size: 13.5px; border-left: 2px solid #e0d7fe;">
                            <div style="display: flex; align-items: center; justify-content: space-between;">
                                <div style="display: flex; align-items: center; gap: 8px;">
                                    <span style="display: inline-flex; width: 24px; height: 24px; border-radius: 6px; background: #f5f3ff; align-items: center; justify-content: center; font-size: 12px;">☁️</span>
                                    <div>
                                        <span style="display: block; font-size: 14px; color: #4e26e0;"><?php esc_html_e('Bookingor Cloud', 'bookingor'); ?></span>
                                        <span style="display: block; font-size: 11px; font-weight: 500; color: #6366f1;"><?php esc_html_e('bookingor.com SaaS Engine', 'bookingor'); ?></span>
                                    </div>
                                </div>
                                <span style="background: linear-gradient(135deg, #633cf3, #4e26e0); color: #ffffff; font-size: 10px; font-weight: 800; padding: 2px 7px; border-radius: 4px; text-transform: uppercase;">
                                    <?php esc_html_e('RECOMMENDED', 'bookingor'); ?>
                                </span>
                            </div>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Row 1: Hosting & DB Load -->
                    <tr style="border-bottom: 1px solid #f1f5f9;">
                        <td style="padding: 16px 20px; font-weight: 600; color: #1e293b;">
                            <span style="display: block; font-size: 13.5px;"><?php esc_html_e('Database & Hosting Impact', 'bookingor'); ?></span>
                            <span style="font-size: 11.5px; color: #94a3b8; font-weight: 400;"><?php esc_html_e('Server resource consumption', 'bookingor'); ?></span>
                        </td>
                        <td style="padding: 16px 20px; color: #64748b;">
                            <span style="color: #d97706; font-weight: 600;">⚠️ <?php esc_html_e('Stored in local MySQL tables', 'bookingor'); ?></span>
                            <p style="margin: 4px 0 0 0; font-size: 12px; color: #64748b; line-height: 1.4;">
                                <?php esc_html_e('High appointment traffic and recurring slot calculations put load on your WordPress server and database.', 'bookingor'); ?>
                            </p>
                        </td>
                        <td style="padding: 16px 20px; background: #fdfcff; border-left: 2px solid #e0d7fe;">
                            <span style="color: #059669; font-weight: 700;">✓ <?php esc_html_e('Zero WordPress Server Load', 'bookingor'); ?></span>
                            <p style="margin: 4px 0 0 0; font-size: 12px; color: #334155; line-height: 1.4;">
                                <?php esc_html_e('Hosted on enterprise cloud infrastructure with Redis caching, 99.9% SLA uptime, and zero database bloat.', 'bookingor'); ?>
                            </p>
                        </td>
                    </tr>

                    <!-- Row 2: WhatsApp Automation -->
                    <tr style="border-bottom: 1px solid #f1f5f9; background: #fdfefe;">
                        <td style="padding: 16px 20px; font-weight: 600; color: #1e293b;">
                            <span style="display: block; font-size: 13.5px;"><?php esc_html_e('Official WhatsApp Reminders', 'bookingor'); ?></span>
                            <span style="font-size: 11.5px; color: #94a3b8; font-weight: 400;"><?php esc_html_e('Meta Business Cloud API', 'bookingor'); ?></span>
                        </td>
                        <td style="padding: 16px 20px; color: #64748b;">
                            <span style="color: #94a3b8; font-weight: 600;">✕ <?php esc_html_e('Not available natively', 'bookingor'); ?></span>
                            <p style="margin: 4px 0 0 0; font-size: 12px; color: #94a3b8; line-height: 1.4;">
                                <?php esc_html_e('Requires custom third-party webhooks, external developer setup, or expensive gateway middleware.', 'bookingor'); ?>
                            </p>
                        </td>
                        <td style="padding: 16px 20px; background: #fdfcff; border-left: 2px solid #e0d7fe;">
                            <span style="color: #059669; font-weight: 700;">✓ <?php esc_html_e('Official Turnkey WhatsApp API', 'bookingor'); ?></span>
                            <p style="margin: 4px 0 0 0; font-size: 12px; color: #334155; line-height: 1.4;">
                                <?php esc_html_e('Automated instant booking confirmation, 24h & 2h appointment reminders, interactive cancel/reschedule buttons.', 'bookingor'); ?>
                            </p>
                        </td>
                    </tr>

                    <!-- Row 3: Google Integration -->
                    <tr style="border-bottom: 1px solid #f1f5f9;">
                        <td style="padding: 16px 20px; font-weight: 600; color: #1e293b;">
                            <span style="display: block; font-size: 13.5px;"><?php esc_html_e('Reserve with Google', 'bookingor'); ?></span>
                            <span style="font-size: 11.5px; color: #94a3b8; font-weight: 400;"><?php esc_html_e('Google Maps & Google Search', 'bookingor'); ?></span>
                        </td>
                        <td style="padding: 16px 20px; color: #64748b;">
                            <span style="color: #94a3b8; font-weight: 600;">✕ <?php esc_html_e('Not supported', 'bookingor'); ?></span>
                            <p style="margin: 4px 0 0 0; font-size: 12px; color: #94a3b8; line-height: 1.4;">
                                <?php esc_html_e('Google Reserve requires certified merchant feeds & real-time API partner certification.', 'bookingor'); ?>
                            </p>
                        </td>
                        <td style="padding: 16px 20px; background: #fdfcff; border-left: 2px solid #e0d7fe;">
                            <span style="color: #059669; font-weight: 700;">✓ <?php esc_html_e('Built-In Google Reserve Partner API', 'bookingor'); ?></span>
                            <p style="margin: 4px 0 0 0; font-size: 12px; color: #334155; line-height: 1.4;">
                                <?php esc_html_e('Direct feed integration. Customers can book your services straight from Google Maps and Google Business Profile.', 'bookingor'); ?>
                            </p>
                        </td>
                    </tr>

                    <!-- Row 4: Mobile App -->
                    <tr style="border-bottom: 1px solid #f1f5f9; background: #fdfefe;">
                        <td style="padding: 16px 20px; font-weight: 600; color: #1e293b;">
                            <span style="display: block; font-size: 13.5px;"><?php esc_html_e('Mobile Partner App', 'bookingor'); ?></span>
                            <span style="font-size: 11.5px; color: #94a3b8; font-weight: 400;"><?php esc_html_e('iOS & Android native apps', 'bookingor'); ?></span>
                        </td>
                        <td style="padding: 16px 20px; color: #64748b;">
                            <span style="color: #94a3b8; font-weight: 600;">✕ <?php esc_html_e('No mobile app', 'bookingor'); ?></span>
                            <p style="margin: 4px 0 0 0; font-size: 12px; color: #94a3b8; line-height: 1.4;">
                                <?php esc_html_e('Partners and staff must log in through a mobile browser into the WordPress admin dashboard.', 'bookingor'); ?>
                            </p>
                        </td>
                        <td style="padding: 16px 20px; background: #fdfcff; border-left: 2px solid #e0d7fe;">
                            <span style="color: #059669; font-weight: 700;">✓ <?php esc_html_e('Native iOS & Android Apps', 'bookingor'); ?></span>
                            <p style="margin: 4px 0 0 0; font-size: 12px; color: #334155; line-height: 1.4;">
                                <?php esc_html_e('Dedicated partner apps with real-time push alerts, QR check-ins, calendar agenda, and appointment accept/reject.', 'bookingor'); ?>
                            </p>
                        </td>
                    </tr>

                    <!-- Row 5: Video Consultations -->
                    <tr style="border-bottom: 1px solid #f1f5f9;">
                        <td style="padding: 16px 20px; font-weight: 600; color: #1e293b;">
                            <span style="display: block; font-size: 13.5px;"><?php esc_html_e('Video Consultations', 'bookingor'); ?></span>
                            <span style="font-size: 11.5px; color: #94a3b8; font-weight: 400;"><?php esc_html_e('Virtual & remote appointments', 'bookingor'); ?></span>
                        </td>
                        <td style="padding: 16px 20px; color: #64748b;">
                            <span style="color: #d97706; font-weight: 600;">⚠️ <?php esc_html_e('Requires 3rd-Party Zoom / Meet', 'bookingor'); ?></span>
                            <p style="margin: 4px 0 0 0; font-size: 12px; color: #64748b; line-height: 1.4;">
                                <?php esc_html_e('Requires setting up external developer apps, tokens, or manual meeting link creation.', 'bookingor'); ?>
                            </p>
                        </td>
                        <td style="padding: 16px 20px; background: #fdfcff; border-left: 2px solid #e0d7fe;">
                            <span style="color: #059669; font-weight: 700;">✓ <?php esc_html_e('Bookingor Call Pro (Instant WebRTC)', 'bookingor'); ?></span>
                            <p style="margin: 4px 0 0 0; font-size: 12px; color: #334155; line-height: 1.4;">
                                <?php esc_html_e('Built-in encrypted video rooms directly on your domain. Zero third-party fees, no downloads required for clients.', 'bookingor'); ?>
                            </p>
                        </td>
                    </tr>

                    <!-- Row 6: SMS & Email Delivery -->
                    <tr style="border-bottom: 1px solid #f1f5f9; background: #fdfefe;">
                        <td style="padding: 16px 20px; font-weight: 600; color: #1e293b;">
                            <span style="display: block; font-size: 13.5px;"><?php esc_html_e('SMS & Email Reliability', 'bookingor'); ?></span>
                            <span style="font-size: 11.5px; color: #94a3b8; font-weight: 400;"><?php esc_html_e('Delivery rates & inbox delivery', 'bookingor'); ?></span>
                        </td>
                        <td style="padding: 16px 20px; color: #64748b;">
                            <span style="color: #d97706; font-weight: 600;">⚠️ <?php esc_html_e('Server dependent (wp_mail)', 'bookingor'); ?></span>
                            <p style="margin: 4px 0 0 0; font-size: 12px; color: #64748b; line-height: 1.4;">
                                <?php esc_html_e('Default WordPress emails frequently get flagged as spam; SMS requires manual external gateway contracts.', 'bookingor'); ?>
                            </p>
                        </td>
                        <td style="padding: 16px 20px; background: #fdfcff; border-left: 2px solid #e0d7fe;">
                            <span style="color: #059669; font-weight: 700;">✓ <?php esc_html_e('Enterprise Transactional Cloud Relay', 'bookingor'); ?></span>
                            <p style="margin: 4px 0 0 0; font-size: 12px; color: #334155; line-height: 1.4;">
                                <?php esc_html_e('High reputation mail servers with DKIM/SPF signatures and direct telecom SMS routes with live delivery logs.', 'bookingor'); ?>
                            </p>
                        </td>
                    </tr>

                    <!-- Row 7: Multi-Staff Management -->
                    <tr style="border-bottom: 1px solid #f1f5f9;">
                        <td style="padding: 16px 20px; font-weight: 600; color: #1e293b;">
                            <span style="display: block; font-size: 13.5px;"><?php esc_html_e('Staff Portals & Payroll', 'bookingor'); ?></span>
                            <span style="font-size: 11.5px; color: #94a3b8; font-weight: 400;"><?php esc_html_e('Commissions, tips & payouts', 'bookingor'); ?></span>
                        </td>
                        <td style="padding: 16px 20px; color: #64748b;">
                            <span style="color: #64748b; font-weight: 600;">ℹ️ <?php esc_html_e('Basic Staff Assignment', 'bookingor'); ?></span>
                            <p style="margin: 4px 0 0 0; font-size: 12px; color: #64748b; line-height: 1.4;">
                                <?php esc_html_e('Allows linking staff to services without automated commission wallets or payout requests.', 'bookingor'); ?>
                            </p>
                        </td>
                        <td style="padding: 16px 20px; background: #fdfcff; border-left: 2px solid #e0d7fe;">
                            <span style="color: #059669; font-weight: 700;">✓ <?php esc_html_e('Complete Staff Wallet & Commission Engine', 'bookingor'); ?></span>
                            <p style="margin: 4px 0 0 0; font-size: 12px; color: #334155; line-height: 1.4;">
                                <?php esc_html_e('Individual staff logins, automated commission calculations, digital wallets, tip splitting, and withdrawal management.', 'bookingor'); ?>
                            </p>
                        </td>
                    </tr>

                    <!-- Row 8: Backups & Updates -->
                    <tr>
                        <td style="padding: 16px 20px; font-weight: 600; color: #1e293b;">
                            <span style="display: block; font-size: 13.5px;"><?php esc_html_e('Maintenance & Updates', 'bookingor'); ?></span>
                            <span style="font-size: 11.5px; color: #94a3b8; font-weight: 400;"><?php esc_html_e('Backups, security & upgrades', 'bookingor'); ?></span>
                        </td>
                        <td style="padding: 16px 20px; color: #64748b;">
                            <span style="color: #64748b; font-weight: 600;">ℹ️ <?php esc_html_e('Manual Self-Hosted Maintenance', 'bookingor'); ?></span>
                            <p style="margin: 4px 0 0 0; font-size: 12px; color: #64748b; line-height: 1.4;">
                                <?php esc_html_e('Requires manual plugin updates, PHP compatibility monitoring, and manual WordPress database backups.', 'bookingor'); ?>
                            </p>
                        </td>
                        <td style="padding: 16px 20px; background: #fdfcff; border-left: 2px solid #e0d7fe;">
                            <span style="color: #059669; font-weight: 700;">✓ <?php esc_html_e('100% Fully Managed Cloud', 'bookingor'); ?></span>
                            <p style="margin: 4px 0 0 0; font-size: 12px; color: #334155; line-height: 1.4;">
                                <?php esc_html_e('Continuous feature updates with zero downtime, automated encrypted cloud backups, and enterprise-grade security.', 'bookingor'); ?>
                            </p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Bottom Takeaway / Recommendation Banner -->
        <div style="margin-top: 24px; padding: 18px 24px; background: #f8fafc; border-radius: 12px; border: 1px solid #e2e8f0; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 16px;">
            <div style="display: flex; align-items: center; gap: 14px;">
                <div style="width: 44px; height: 44px; border-radius: 10px; background: #f5f3ff; color: #4e26e0; display: flex; align-items: center; justify-content: center; font-size: 22px; flex-shrink: 0;">💡</div>
                <div>
                    <h5 style="margin: 0 0 2px 0; font-size: 14px; font-weight: 700; color: #0f172a;">
                        <?php esc_html_e('Which mode should you choose?', 'bookingor'); ?>
                    </h5>
                    <p style="margin: 0; font-size: 13px; color: #64748b; line-height: 1.4;">
                        <?php esc_html_e('Choose the Standard Plugin for simple personal schedules. Choose Bookingor Cloud for active businesses requiring WhatsApp automation, Google Reserve, mobile apps, and high performance.', 'bookingor'); ?>
                    </p>
                </div>
            </div>
            <?php if (!$is_connected): ?>
                <button type="button" onclick="jQuery('html, body').animate({ scrollTop: jQuery('.bookingor-cloud-root').offset().top }, 300); jQuery('.cloud-tab-btn[data-tab=\'tab-google\']').trigger('click');" class="button button-primary" style="background: linear-gradient(135deg, #633cf3, #4e26e0); border: none; border-radius: 8px; font-weight: 700; font-size: 13px; padding: 10px 22px; white-space: nowrap; box-shadow: 0 4px 12px rgba(78, 38, 224, 0.3);">
                    🚀 <?php esc_html_e('Connect Cloud Now', 'bookingor'); ?>
                </button>
            <?php endif; ?>
        </div>
    </div>

</div>
