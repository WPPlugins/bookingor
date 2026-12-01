<?php

use Bookingor\Backend\Controller\Cloud\CloudControl;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * CloudEmbed renderer for Bookingor Cloud shortcode: [bookingor_cloud]
 */
class BookingorCloudEmbedRenderer
{
    private static $starter_sdk_printed = false;

    public static function render($atts = [])
    {
        $atts = is_array($atts) ? $atts : [];
        $has_custom_height = !empty($atts['height']);
        $default_url = CloudControl::get_cloud_booking_url();
        $base_url    = CloudControl::get_base_url();

        $args = shortcode_atts([
            'mode'    => 'inline', // 'inline' | 'button' | 'floating'
            'design'  => '',       // 1 through 8 (or design-1 .. design-8)
            'service' => '',       // service slug (e.g. 'haircut')
            'starter' => '',       // 'category' | 'staff' | 'location'
            'url'     => '',       // optional custom URL override
            'width'   => '',       // optional custom max-width override (e.g. '900px', '100%')
            'height'  => '750px',
            'text'    => __('Book Appointment Now', 'bookingor'),
            'title'   => __('Schedule Your Appointment', 'bookingor'),
        ], $atts, 'bookingor_cloud');

        $starter_map = [
            'category'   => 'category',
            'categories' => 'category',
            'staff'      => 'staff',
            'team'       => 'staff',
            'location'   => 'location',
            'locations'  => 'location',
        ];
        $starter_raw  = sanitize_key($args['starter']);
        $starter_type = isset($starter_map[$starter_raw]) ? $starter_map[$starter_raw] : '';

        if (!empty($args['url'])) {
            $url = esc_url_raw($args['url']);
        } elseif (!empty($starter_type)) {
            $url = CloudControl::get_cloud_starter_url($starter_type);
            if (!$has_custom_height) {
                $args['height'] = ($starter_type === 'category') ? '500px' : '600px';
            }
        } else {
            $url = $default_url;
        }

        // Append service slug if specified (e.g. https://bookingor.com/{slug}/{service})
        if (empty($starter_type) && !empty($args['service']) && !empty($url)) {
            $service_slug = sanitize_title($args['service']);
            $parts = explode('?', $url, 2);
            $base_path = untrailingslashit($parts[0]) . '/' . $service_slug;
            $url = !empty($parts[1]) ? $base_path . '?' . $parts[1] : $base_path;
        }

        // Append design query param if specified (e.g. ?design=4 or &design=4)
        if (!empty($args['design']) && !empty($url)) {
            $design_val = sanitize_text_field($args['design']);
            $url = add_query_arg('design', $design_val, $url);
        }

        $url    = esc_url($url);
        $height = esc_attr($args['height']);
        $text   = esc_html($args['text']);
        $mode   = sanitize_key($args['mode']);

        if (empty($url) || untrailingslashit($url) === $base_url) {
            return '<div class="bookingor-cloud-notice" style="padding:15px; background:#fff3cd; color:#856404; border:1px solid #ffeeba; border-radius:8px; font-family:sans-serif; text-align:center;">'
                . esc_html__('Please connect your Bookingor Cloud account in WordPress admin under Bookingor > Bookingor Cloud.', 'bookingor')
                . '</div>';
        }

        ob_start();

        if ($mode === 'button'):
            $modal_id = 'bk-cloud-modal-' . wp_rand(1000, 9999);
            ?>
            <div class="bookingor-cloud-btn-wrapper" style="display:inline-block;">
                <button type="button" class="bookingor-cloud-trigger-btn" onclick="document.getElementById('<?php echo esc_attr($modal_id); ?>').style.display='flex';" style="background:linear-gradient(135deg, #f59e0b, #d97706); color:#ffffff; font-weight:600; font-size:15px; padding:12px 24px; border:none; border-radius:8px; cursor:pointer; box-shadow:0 4px 12px rgba(217,119,6,0.3); transition:all 0.2s;">
                    📅 <?php echo $text; ?>
                </button>

                <div id="<?php echo esc_attr($modal_id); ?>" class="bookingor-cloud-modal-overlay" style="display:none; position:fixed; top:0; left:0; width:100vw; height:100vh; background:rgba(15,23,42,0.6); backdrop-filter:blur(4px); z-index:999999; align-items:center; justify-content:center; padding:20px; box-sizing:border-box;">
                    <div style="background:#ffffff; width:100%; max-width:960px; height:85vh; border-radius:0; overflow:hidden; position:relative; display:flex; flex-direction:column; box-shadow:none; border:none;">
                        <div style="padding:12px 18px; background:#f8fafc; border-bottom:1px solid #e2e8f0; display:flex; align-items:center; justify-content:space-between;">
                            <span style="font-weight:700; font-size:14px; color:#1e293b;"><?php echo esc_html($args['title']); ?></span>
                            <button type="button" onclick="document.getElementById('<?php echo esc_attr($modal_id); ?>').style.display='none';" style="background:none; border:none; font-size:22px; line-height:1; color:#64748b; cursor:pointer; padding:4px 8px;">&times;</button>
                        </div>
                        <iframe class="bookingor-cloud-iframe" src="<?php echo $url; ?>" style="width:100%; height:100%; border:none; border-radius:0; box-shadow:none; background:transparent; flex:1;" allow="payment"></iframe>
                    </div>
                </div>
            </div>
            <?php
        elseif ($mode === 'floating'):
            $modal_id = 'bk-cloud-float-modal-' . wp_rand(1000, 9999);
            ?>
            <div class="bookingor-cloud-floating-widget" style="position:fixed; bottom:24px; right:24px; z-index:999990;">
                <button type="button" onclick="document.getElementById('<?php echo esc_attr($modal_id); ?>').style.display='flex';" style="background:linear-gradient(135deg, #f59e0b, #d97706); color:#ffffff; font-weight:700; font-size:14px; padding:14px 22px; border:none; border-radius:0; cursor:pointer; box-shadow:none; display:inline-flex; align-items:center; gap:8px;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                    <?php echo $text; ?>
                </button>

                <div id="<?php echo esc_attr($modal_id); ?>" class="bookingor-cloud-modal-overlay" style="display:none; position:fixed; top:0; left:0; width:100vw; height:100vh; background:rgba(15,23,42,0.6); backdrop-filter:blur(4px); z-index:999999; align-items:center; justify-content:center; padding:20px; box-sizing:border-box;">
                    <div style="background:#ffffff; width:100%; max-width:960px; height:85vh; border-radius:0; overflow:hidden; position:relative; display:flex; flex-direction:column; box-shadow:none; border:none;">
                        <div style="padding:12px 18px; background:#f8fafc; border-bottom:1px solid #e2e8f0; display:flex; align-items:center; justify-content:space-between;">
                            <span style="font-weight:700; font-size:14px; color:#1e293b;"><?php echo esc_html($args['title']); ?></span>
                            <button type="button" onclick="document.getElementById('<?php echo esc_attr($modal_id); ?>').style.display='none';" style="background:none; border:none; font-size:22px; line-height:1; color:#64748b; cursor:pointer; padding:4px 8px;">&times;</button>
                        </div>
                        <iframe class="bookingor-cloud-iframe" src="<?php echo $url; ?>" style="width:100%; height:100%; border:none; border-radius:0; box-shadow:none; background:transparent; flex:1;" allow="payment"></iframe>
                    </div>
                </div>
            </div>
            <?php
        else: // 'inline' (default)
            $design_key = str_replace('design-', '', strtolower($args['design']));
            $is_single = !empty($args['service']);
            $custom_width = !empty($args['width']) ? esc_attr($args['width']) : '100%';
            ?>
            <div class="bookingor-cloud-inline-container" style="width:100%; max-width:<?php echo esc_attr($custom_width); ?>; margin:15px auto; border-radius:0 !important; overflow:visible; box-shadow:none !important; border:none !important; background:transparent !important;">
                <iframe class="bookingor-cloud-iframe" src="<?php echo $url; ?>" style="display:block; width:100%; min-height:220px; height:<?php echo $height; ?>; border:none !important; border-radius:0 !important; box-shadow:none !important; background:transparent !important; transition:height 0.2s ease;" allow="payment"></iframe>
            </div>
            <?php
        endif;
        ?>

        <?php if (!empty($starter_type) && !self::$starter_sdk_printed): self::$starter_sdk_printed = true; ?>
            <script src="<?php echo esc_url($base_url . '/js/bookingor-starter.js'); ?>" defer></script>
        <?php endif; ?>

        <script>
            (function() {
                if (!window.bookingorResizeHandlerAttached) {
                    window.bookingorResizeHandlerAttached = true;
                    window.addEventListener('message', function (e) {
                        var isResize = e.data && e.data.height && (e.data.action === 'bookingor_resize' || e.data.type === 'bookingor-resize');
                        if (isResize) {
                            var iframes = document.querySelectorAll('.bookingor-cloud-iframe');
                            iframes.forEach(function (iframe) {
                                if (iframe.contentWindow === e.source && iframe.closest('.bookingor-cloud-inline-container')) {
                                    var targetH = Math.min(Math.max(parseInt(e.data.height, 10), 220), 2200);
                                    var currentH = iframe.offsetHeight || parseInt(iframe.style.height, 10) || 0;
                                    if (Math.abs(currentH - targetH) >= 6) {
                                        iframe.style.height = targetH + 'px';
                                    }
                                }
                            });
                        }
                    });
                }
            })();
        </script>

        <?php
        return ob_get_clean();
    }
}
