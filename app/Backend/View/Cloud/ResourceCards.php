<?php
/**
 * Bookingor Cloud - Booking Resources (Category, Services, Staff, Location) Cards
 *
 * @package Bookingor
 */

if (!defined('ABSPATH')) {
    exit;
}

$link_target_attr = !empty($is_cloud_target) ? 'target="_blank" rel="noopener noreferrer"' : '';
$total_count      = (int) $category_count + (int) $service_count + (int) $staff_count + (int) $location_count;
?>

<style>
    .bk-resource-card {
        transition: all 0.22s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .bk-resource-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px -4px rgba(15, 23, 42, 0.08), 0 4px 10px -2px rgba(15, 23, 42, 0.04) !important;
    }
    .bk-res-primary-btn {
        transition: all 0.18s ease;
    }
    .bk-res-primary-btn:hover {
        transform: translateY(-1px);
        filter: brightness(1.05);
    }
    .bk-res-secondary-btn {
        transition: all 0.18s ease;
    }
    .bk-res-secondary-btn:hover {
        background: #f1f5f9 !important;
        border-color: #94a3b8 !important;
        color: #0f172a !important;
    }
</style>

<div style="background: #ffffff; border-radius: 16px; padding: 26px 28px; box-shadow: 0 4px 20px -2px rgba(0, 0, 0, 0.05); border: 1.5px solid #e0d7fe; margin-bottom: 24px;">
    <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 16px; border-bottom: 1px solid #f1f5f9; padding-bottom: 18px; margin-bottom: 22px;">
        <div style="display: flex; align-items: center; gap: 14px;">
            <div style="width: 46px; height: 46px; border-radius: 12px; background: linear-gradient(135deg, #633cf3, #4e26e0); display: flex; align-items: center; justify-content: center; color: #ffffff; box-shadow: 0 4px 14px rgba(78, 38, 224, 0.32); flex-shrink: 0;">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="7" height="7"></rect>
                    <rect x="14" y="3" width="7" height="7"></rect>
                    <rect x="14" y="14" width="7" height="7"></rect>
                    <rect x="3" y="14" width="7" height="7"></rect>
                </svg>
            </div>
            <div>
                <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                    <h2 style="margin: 0; font-size: 19px; font-weight: 800; color: #0f172a; letter-spacing: -0.3px;">
                        <?php echo !empty($is_cloud_target) ? esc_html__('Bookingor Cloud Catalog & Resources', 'bookingor') : esc_html__('Booking Catalog & Resources', 'bookingor'); ?>
                    </h2>
                    <span style="background: #f5f3ff; color: #4e26e0; border: 1px solid #ddd6fe; font-size: 11.5px; font-weight: 800; padding: 2px 10px; border-radius: 9999px;">
                        <?php echo esc_html($total_count); ?> <?php echo !empty($is_cloud_target) ? esc_html__('Total Cloud Items', 'bookingor') : esc_html__('Total Items', 'bookingor'); ?>
                    </span>
                    <?php if (!empty($is_cloud_target)): ?>
                        <span style="background: #ecfdf5; color: #059669; border: 1px solid #a7f3d0; font-size: 11px; font-weight: 700; padding: 2px 8px; border-radius: 9999px; display: inline-flex; align-items: center; gap: 4px;">
                            <span style="width: 6px; height: 6px; border-radius: 50%; background: #10b981;"></span>
                            <?php esc_html_e('Bookingor Cloud API', 'bookingor'); ?>
                        </span>
                    <?php endif; ?>
                </div>
                <p style="margin: 3px 0 0 0; font-size: 13px; color: #64748b;">
                    <?php echo !empty($is_cloud_target)
                        ? esc_html__('Live resources fetched directly from Bookingor Cloud. Click buttons to add or manage on your Cloud dashboard.', 'bookingor')
                        : esc_html__('Overview of your categories, bookable services, team members, and branches. Click any button to create new items.', 'bookingor'); ?>
                </p>
            </div>
        </div>

        <!-- Unified "+ Create New" Quick Action Dropdown -->
        <div style="position: relative;" class="bk-quick-menu-wrap">
            <button type="button" class="bk-quick-create-btn" style="background: linear-gradient(135deg, #633cf3, #4e26e0); color: #ffffff; border: none; border-radius: 9px; font-weight: 700; font-size: 13px; padding: 10px 18px; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 14px rgba(78, 38, 224, 0.3); transition: all 0.2s;">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                <span><?php esc_html_e('Create New...', 'bookingor'); ?></span>
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"></polyline></svg>
            </button>
            <div class="bk-quick-create-dropdown" style="display: none; position: absolute; right: 0; top: 100%; margin-top: 8px; width: 250px; background: #ffffff; border-radius: 12px; box-shadow: 0 12px 30px rgba(15, 23, 42, 0.15); border: 1.5px solid #e2e8f0; z-index: 1000; overflow: hidden; padding: 6px;">
                <a href="<?php echo esc_url($url_add_category); ?>" <?php echo $link_target_attr; ?> style="display: flex; align-items: center; gap: 10px; padding: 9px 12px; text-decoration: none; border-radius: 8px; color: #1e293b; font-size: 13px; font-weight: 600; transition: background 0.15s;" onmouseover="this.style.background='#f8fafc';" onmouseout="this.style.background='transparent';">
                    <span style="width: 28px; height: 28px; border-radius: 7px; background: #f5f3ff; color: #4e26e0; display: inline-flex; align-items: center; justify-content: center; font-size: 14px;">📁</span>
                    <div style="flex: 1;">
                        <div style="font-weight: 700; color: #0f172a; line-height: 1.2;"><?php esc_html_e('Add Category', 'bookingor'); ?></div>
                        <div style="font-size: 11px; color: #64748b;"><?php esc_html_e('Cloud category catalog', 'bookingor'); ?></div>
                    </div>
                    <?php if (!empty($is_cloud_target)): ?><span style="color: #94a3b8; font-size: 12px;">↗</span><?php endif; ?>
                </a>
                <a href="<?php echo esc_url($url_add_service); ?>" <?php echo $link_target_attr; ?> style="display: flex; align-items: center; gap: 10px; padding: 9px 12px; text-decoration: none; border-radius: 8px; color: #1e293b; font-size: 13px; font-weight: 600; transition: background 0.15s;" onmouseover="this.style.background='#f8fafc';" onmouseout="this.style.background='transparent';">
                    <span style="width: 28px; height: 28px; border-radius: 7px; background: #ecfdf5; color: #059669; display: inline-flex; align-items: center; justify-content: center; font-size: 14px;">✂️</span>
                    <div style="flex: 1;">
                        <div style="font-weight: 700; color: #0f172a; line-height: 1.2;"><?php esc_html_e('Add Service', 'bookingor'); ?></div>
                        <div style="font-size: 11px; color: #64748b;"><?php esc_html_e('Cloud bookable treatment', 'bookingor'); ?></div>
                    </div>
                    <?php if (!empty($is_cloud_target)): ?><span style="color: #94a3b8; font-size: 12px;">↗</span><?php endif; ?>
                </a>
                <a href="<?php echo esc_url($url_add_staff); ?>" <?php echo $link_target_attr; ?> style="display: flex; align-items: center; gap: 10px; padding: 9px 12px; text-decoration: none; border-radius: 8px; color: #1e293b; font-size: 13px; font-weight: 600; transition: background 0.15s;" onmouseover="this.style.background='#f8fafc';" onmouseout="this.style.background='transparent';">
                    <span style="width: 28px; height: 28px; border-radius: 7px; background: #eff6ff; color: #2563eb; display: inline-flex; align-items: center; justify-content: center; font-size: 14px;">👥</span>
                    <div style="flex: 1;">
                        <div style="font-weight: 700; color: #0f172a; line-height: 1.2;"><?php esc_html_e('Add Staff Member', 'bookingor'); ?></div>
                        <div style="font-size: 11px; color: #64748b;"><?php esc_html_e('Cloud team provider', 'bookingor'); ?></div>
                    </div>
                    <?php if (!empty($is_cloud_target)): ?><span style="color: #94a3b8; font-size: 12px;">↗</span><?php endif; ?>
                </a>
                <a href="<?php echo esc_url($url_add_location); ?>" <?php echo $link_target_attr; ?> style="display: flex; align-items: center; gap: 10px; padding: 9px 12px; text-decoration: none; border-radius: 8px; color: #1e293b; font-size: 13px; font-weight: 600; transition: background 0.15s;" onmouseover="this.style.background='#f8fafc';" onmouseout="this.style.background='transparent';">
                    <span style="width: 28px; height: 28px; border-radius: 7px; background: #fffbeb; color: #d97706; display: inline-flex; align-items: center; justify-content: center; font-size: 14px;">📍</span>
                    <div style="flex: 1;">
                        <div style="font-weight: 700; color: #0f172a; line-height: 1.2;"><?php esc_html_e('Add Location', 'bookingor'); ?></div>
                        <div style="font-size: 11px; color: #64748b;"><?php esc_html_e('Cloud branch or store', 'bookingor'); ?></div>
                    </div>
                    <?php if (!empty($is_cloud_target)): ?><span style="color: #94a3b8; font-size: 12px;">↗</span><?php endif; ?>
                </a>
            </div>
        </div>
    </div>

    <!-- 4 CARDS GRID -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(235px, 1fr)); gap: 18px;">

        <!-- 1. CATEGORY CARD -->
        <div class="bk-resource-card" style="background: #ffffff; border: 1.5px solid #e0d7fe; border-radius: 14px; padding: 22px; display: flex; flex-direction: column; justify-content: space-between; box-shadow: 0 2px 8px rgba(78, 38, 224, 0.04);">
            <div>
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px;">
                    <div style="width: 46px; height: 46px; border-radius: 12px; background: linear-gradient(135deg, #633cf3, #4e26e0); display: flex; align-items: center; justify-content: center; color: #ffffff; box-shadow: 0 4px 10px rgba(78, 38, 224, 0.28);">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"></path></svg>
                    </div>
                    <span style="background: #f5f3ff; color: #4e26e0; border: 1px solid #ddd6fe; font-size: 11px; font-weight: 700; padding: 3px 9px; border-radius: 9999px;">
                        <?php echo !empty($is_cloud_target) ? esc_html__('Cloud Catalog', 'bookingor') : esc_html__('Catalog', 'bookingor'); ?>
                    </span>
                </div>
                <h3 style="margin: 0 0 2px 0; font-size: 16px; font-weight: 800; color: #0f172a;">
                    <?php esc_html_e('Category', 'bookingor'); ?>
                </h3>
                <p style="margin: 0 0 14px 0; font-size: 12px; color: #64748b; line-height: 1.4;">
                    <?php esc_html_e('Service categories & groups', 'bookingor'); ?>
                </p>
                <div style="background: #faf8ff; border: 1px solid #ede9fe; border-radius: 10px; padding: 12px 14px; margin-bottom: 16px; display: flex; align-items: baseline; justify-content: space-between;">
                    <span style="font-size: 12px; font-weight: 600; color: #64748b;"><?php esc_html_e('Total Count:', 'bookingor'); ?></span>
                    <span style="font-size: 28px; font-weight: 800; color: #4e26e0; line-height: 1;">
                        <?php echo number_format_i18n($category_count); ?>
                    </span>
                </div>
            </div>
            <div style="display: flex; gap: 8px;">
                <a href="<?php echo esc_url($url_add_category); ?>" <?php echo $link_target_attr; ?> class="bk-res-primary-btn" style="flex: 1; background: linear-gradient(135deg, #633cf3, #4e26e0); color: #ffffff; border: none; border-radius: 8px; font-weight: 700; font-size: 12.5px; height: 36px; line-height: 36px; text-align: center; text-decoration: none; display: inline-flex; align-items: center; justify-content: center; gap: 6px; box-shadow: 0 3px 8px rgba(78, 38, 224, 0.25);">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                    <span><?php esc_html_e('Add Category', 'bookingor'); ?></span>
                    <?php if (!empty($is_cloud_target)): ?><span style="font-size: 10px; opacity: 0.85;">↗</span><?php endif; ?>
                </a>
                <a href="<?php echo esc_url($url_view_category); ?>" <?php echo $link_target_attr; ?> title="<?php esc_attr_e('View in Cloud', 'bookingor'); ?>" class="bk-res-secondary-btn" style="background: #ffffff; border: 1.5px solid #cbd5e1; color: #475569; border-radius: 8px; font-weight: 700; font-size: 12px; height: 36px; padding: 0 11px; display: inline-flex; align-items: center; justify-content: center; text-decoration: none; box-sizing: border-box;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                </a>
            </div>
        </div>

        <!-- 2. SERVICES CARD -->
        <div class="bk-resource-card" style="background: #ffffff; border: 1.5px solid #a7f3d0; border-radius: 14px; padding: 22px; display: flex; flex-direction: column; justify-content: space-between; box-shadow: 0 2px 8px rgba(16, 185, 129, 0.04);">
            <div>
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px;">
                    <div style="width: 46px; height: 46px; border-radius: 12px; background: linear-gradient(135deg, #10b981, #059669); display: flex; align-items: center; justify-content: center; color: #ffffff; box-shadow: 0 4px 10px rgba(16, 185, 129, 0.28);">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                    </div>
                    <span style="background: #ecfdf5; color: #059669; border: 1px solid #a7f3d0; font-size: 11px; font-weight: 700; padding: 3px 9px; border-radius: 9999px;">
                        <?php echo !empty($is_cloud_target) ? esc_html__('Cloud Services', 'bookingor') : esc_html__('Services', 'bookingor'); ?>
                    </span>
                </div>
                <h3 style="margin: 0 0 2px 0; font-size: 16px; font-weight: 800; color: #0f172a;">
                    <?php esc_html_e('Services', 'bookingor'); ?>
                </h3>
                <p style="margin: 0 0 14px 0; font-size: 12px; color: #64748b; line-height: 1.4;">
                    <?php esc_html_e('Bookable treatments & offerings', 'bookingor'); ?>
                </p>
                <div style="background: #f0fdf4; border: 1px solid #dcfce7; border-radius: 10px; padding: 12px 14px; margin-bottom: 16px; display: flex; align-items: baseline; justify-content: space-between;">
                    <span style="font-size: 12px; font-weight: 600; color: #64748b;"><?php esc_html_e('Total Count:', 'bookingor'); ?></span>
                    <span style="font-size: 28px; font-weight: 800; color: #059669; line-height: 1;">
                        <?php echo number_format_i18n($service_count); ?>
                    </span>
                </div>
            </div>
            <div style="display: flex; gap: 8px;">
                <a href="<?php echo esc_url($url_add_service); ?>" <?php echo $link_target_attr; ?> class="bk-res-primary-btn" style="flex: 1; background: linear-gradient(135deg, #10b981, #059669); color: #ffffff; border: none; border-radius: 8px; font-weight: 700; font-size: 12.5px; height: 36px; line-height: 36px; text-align: center; text-decoration: none; display: inline-flex; align-items: center; justify-content: center; gap: 6px; box-shadow: 0 3px 8px rgba(16, 185, 129, 0.25);">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                    <span><?php esc_html_e('Add Service', 'bookingor'); ?></span>
                    <?php if (!empty($is_cloud_target)): ?><span style="font-size: 10px; opacity: 0.85;">↗</span><?php endif; ?>
                </a>
                <a href="<?php echo esc_url($url_view_service); ?>" <?php echo $link_target_attr; ?> title="<?php esc_attr_e('View in Cloud', 'bookingor'); ?>" class="bk-res-secondary-btn" style="background: #ffffff; border: 1.5px solid #cbd5e1; color: #475569; border-radius: 8px; font-weight: 700; font-size: 12px; height: 36px; padding: 0 11px; display: inline-flex; align-items: center; justify-content: center; text-decoration: none; box-sizing: border-box;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                </a>
            </div>
        </div>

        <!-- 3. STAFF CARD -->
        <div class="bk-resource-card" style="background: #ffffff; border: 1.5px solid #bfdbfe; border-radius: 14px; padding: 22px; display: flex; flex-direction: column; justify-content: space-between; box-shadow: 0 2px 8px rgba(59, 130, 246, 0.04);">
            <div>
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px;">
                    <div style="width: 46px; height: 46px; border-radius: 12px; background: linear-gradient(135deg, #3b82f6, #2563eb); display: flex; align-items: center; justify-content: center; color: #ffffff; box-shadow: 0 4px 10px rgba(59, 130, 246, 0.28);">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                    </div>
                    <span style="background: #eff6ff; color: #2563eb; border: 1px solid #bfdbfe; font-size: 11px; font-weight: 700; padding: 3px 9px; border-radius: 9999px;">
                        <?php echo !empty($is_cloud_target) ? esc_html__('Cloud Team', 'bookingor') : esc_html__('Team', 'bookingor'); ?>
                    </span>
                </div>
                <h3 style="margin: 0 0 2px 0; font-size: 16px; font-weight: 800; color: #0f172a;">
                    <?php esc_html_e('Staff', 'bookingor'); ?>
                </h3>
                <p style="margin: 0 0 14px 0; font-size: 12px; color: #64748b; line-height: 1.4;">
                    <?php esc_html_e('Providers & team members', 'bookingor'); ?>
                </p>
                <div style="background: #f8faff; border: 1px solid #dbeafe; border-radius: 10px; padding: 12px 14px; margin-bottom: 16px; display: flex; align-items: baseline; justify-content: space-between;">
                    <span style="font-size: 12px; font-weight: 600; color: #64748b;"><?php esc_html_e('Total Count:', 'bookingor'); ?></span>
                    <span style="font-size: 28px; font-weight: 800; color: #2563eb; line-height: 1;">
                        <?php echo number_format_i18n($staff_count); ?>
                    </span>
                </div>
            </div>
            <div style="display: flex; gap: 8px;">
                <a href="<?php echo esc_url($url_add_staff); ?>" <?php echo $link_target_attr; ?> class="bk-res-primary-btn" style="flex: 1; background: linear-gradient(135deg, #3b82f6, #2563eb); color: #ffffff; border: none; border-radius: 8px; font-weight: 700; font-size: 12.5px; height: 36px; line-height: 36px; text-align: center; text-decoration: none; display: inline-flex; align-items: center; justify-content: center; gap: 6px; box-shadow: 0 3px 8px rgba(37, 99, 235, 0.25);">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                    <span><?php esc_html_e('Add Staff', 'bookingor'); ?></span>
                    <?php if (!empty($is_cloud_target)): ?><span style="font-size: 10px; opacity: 0.85;">↗</span><?php endif; ?>
                </a>
                <a href="<?php echo esc_url($url_view_staff); ?>" <?php echo $link_target_attr; ?> title="<?php esc_attr_e('View in Cloud', 'bookingor'); ?>" class="bk-res-secondary-btn" style="background: #ffffff; border: 1.5px solid #cbd5e1; color: #475569; border-radius: 8px; font-weight: 700; font-size: 12px; height: 36px; padding: 0 11px; display: inline-flex; align-items: center; justify-content: center; text-decoration: none; box-sizing: border-box;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                </a>
            </div>
        </div>

        <!-- 4. LOCATION CARD -->
        <div class="bk-resource-card" style="background: #ffffff; border: 1.5px solid #fde68a; border-radius: 14px; padding: 22px; display: flex; flex-direction: column; justify-content: space-between; box-shadow: 0 2px 8px rgba(245, 158, 11, 0.04);">
            <div>
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px;">
                    <div style="width: 46px; height: 46px; border-radius: 12px; background: linear-gradient(135deg, #f59e0b, #d97706); display: flex; align-items: center; justify-content: center; color: #ffffff; box-shadow: 0 4px 10px rgba(245, 158, 11, 0.28);">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                    </div>
                    <span style="background: #fffbeb; color: #d97706; border: 1px solid #fde68a; font-size: 11px; font-weight: 700; padding: 3px 9px; border-radius: 9999px;">
                        <?php echo !empty($is_cloud_target) ? esc_html__('Cloud Locations', 'bookingor') : esc_html__('Locations', 'bookingor'); ?>
                    </span>
                </div>
                <h3 style="margin: 0 0 2px 0; font-size: 16px; font-weight: 800; color: #0f172a;">
                    <?php esc_html_e('Location', 'bookingor'); ?>
                </h3>
                <p style="margin: 0 0 14px 0; font-size: 12px; color: #64748b; line-height: 1.4;">
                    <?php esc_html_e('Branches, stores & venues', 'bookingor'); ?>
                </p>
                <div style="background: #fffdf5; border: 1px solid #fef3c7; border-radius: 10px; padding: 12px 14px; margin-bottom: 16px; display: flex; align-items: baseline; justify-content: space-between;">
                    <span style="font-size: 12px; font-weight: 600; color: #64748b;"><?php esc_html_e('Total Count:', 'bookingor'); ?></span>
                    <span style="font-size: 28px; font-weight: 800; color: #d97706; line-height: 1;">
                        <?php echo number_format_i18n($location_count); ?>
                    </span>
                </div>
            </div>
            <div style="display: flex; gap: 8px;">
                <a href="<?php echo esc_url($url_add_location); ?>" <?php echo $link_target_attr; ?> class="bk-res-primary-btn" style="flex: 1; background: linear-gradient(135deg, #f59e0b, #d97706); color: #ffffff; border: none; border-radius: 8px; font-weight: 700; font-size: 12.5px; height: 36px; line-height: 36px; text-align: center; text-decoration: none; display: inline-flex; align-items: center; justify-content: center; gap: 6px; box-shadow: 0 3px 8px rgba(217, 119, 6, 0.25);">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                    <span><?php esc_html_e('Add Location', 'bookingor'); ?></span>
                    <?php if (!empty($is_cloud_target)): ?><span style="font-size: 10px; opacity: 0.85;">↗</span><?php endif; ?>
                </a>
                <a href="<?php echo esc_url($url_view_location); ?>" <?php echo $link_target_attr; ?> title="<?php esc_attr_e('View in Cloud', 'bookingor'); ?>" class="bk-res-secondary-btn" style="background: #ffffff; border: 1.5px solid #cbd5e1; color: #475569; border-radius: 8px; font-weight: 700; font-size: 12px; height: 36px; padding: 0 11px; display: inline-flex; align-items: center; justify-content: center; text-decoration: none; box-sizing: border-box;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                </a>
            </div>
        </div>

    </div>
</div>

<script>
(function($){
    $(document).ready(function(){
        $(document).on('click', '.bk-quick-create-btn', function(e){
            e.stopPropagation();
            var $menu = $(this).siblings('.bk-quick-create-dropdown');
            $('.bk-quick-create-dropdown').not($menu).hide();
            $menu.toggle();
        });
        $(document).on('click', function(e){
            if (!$(e.target).closest('.bk-quick-create-dropdown, .bk-quick-create-btn').length) {
                $('.bk-quick-create-dropdown').hide();
            }
        });
    });
})(jQuery);
</script>
