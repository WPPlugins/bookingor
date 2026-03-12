<?php

use Bookingor\Frontend\Controller\Category\CategoryControlFront;
use Bookingor\Helper\HelperControl;
use Bookingor\Frontend\Controller\Staff\StaffControlFront;
use Bookingor\Frontend\Controller\Service\ServiceControlFront;
use Bookingor\Frontend\Controller\Location\LocationControlFront;

// Exit if accessed directly
if (! defined('ABSPATH')) exit; ?>
<div class="bookingor" id="bookingor-design-5">

    <div id="bookingor-design-eight">
        <div class="bookingor-loader-container ">
            <div class="bookingor-d-flex align-items-center justify-content-center pt-3 pb-3">
                <div class="bookingor-loader">
                    <div class="bookingor-loader-wheel"></div>
                    <div class="bookingor-loader-text bookingor-d-flex"></div>
                </div>
            </div>
        </div>
        <form id="bookingor-widget-design-8" class="bookingor-v-none">
            <div id="main-book" class="bookingor-ft flex-fill bookingor-d-none">
                <div class="row bookingor-g-0 f-height w-100">
                    <?php if (get_option('bookingor_settings_category_active') === 'on') {  ?>
                        <div id="bookingor-category" class="bookingor-category-active bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-4 sidebar-1  flex-column j-width bookingor-g-0">
                            <div class="card-body flex-fill">
                                <div class="sidebar-category-2 bookingor-flex flex-column flex-fill">
                                    <div class="select">
                                        <div class="bookingor-flex align-items-center justify-content-between">
                                            <div class="full-head-1 pd-l-o bookingor-category-heading"><?php echo esc_html(get_option('bookingor_settings_category_name')); ?></div>
                                            <div id="categoryWarning" class="select_warning bookingor-d-none align-items-center justify-content-center">
                                                <span class="bookingor-flex align-items-center justify-content-center">!</span><?php esc_html_e('Must Select a ', 'bookingor'); ?> <?php echo esc_html(get_option('bookingor_settings_category_name')); ?>
                                            </div>
                                        </div>
                                        <div id="selectListCategory-1" class="select-list-1">
                                            <ul class="main-carousel bookingor-flex flex-wrap">
                                                <?php foreach (
                                                    CategoryControlFront::$f_widget_category as $key => $value
                                                ) { ?>
                                                    <li data-category-id="<?php echo esc_attr($value->category_id); ?>" class="full-category-1 bookingor-gap-5 category-list-view boookingor-full-categories carousel-cell bookingor-flex flex-column align-items-center justify-content-center select_list">
                                                        <div class="<?php echo esc_attr(get_option('bookingor_settings_category_images_icons')); ?>">
                                                            <img class="lgImg" src="<?php echo esc_attr($value->icon ? wp_get_attachment_url($value->icon) : $this->f_image_default); ?>" alt="" />
                                                        </div>
                                                        <div class="bookingor-line-h"><?php echo esc_html($value->category_name); ?></div>
                                                    </li>
                                                    <?php
                                                    if (class_exists('Bookingor\Frontend\Controller\ServiceSubcategory\ServiceSubcategoryControl')) {
                                                        require wp_normalize_path(WP_PLUGIN_DIR . '/bookingor-subcategory-addon/app/Frontend/View/Subcategory/design-2-subcategory.php'); ?>
                                                    <?php
                                                    } ?>
                                                <?php
                                                } ?>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
            <!-- Modal -->
            <div class="custom-popup js-custom-popup bookingor-d-none" id="custom-popup" data-popup="custom-popup">
                <div class="custom-popup__holder js-custom-popup-holder bookingor-d-flex">
                    <div class="bookingor-my-model">
                        <div class="custom-popup__close js-close-popup mb-2 bookingor-d-none"></div>
                        <?php include_once plugin_dir_path(__FILE__) . 'tabs/extra-tab.php'; ?>
                        <?php is_plugin_active('bookingor-recurring-appointment/bookingor-recurring-appointment.php') ? require_once wp_normalize_path(WP_PLUGIN_DIR . '/bookingor-recurring-appointment/app/Frontend/View/Recurring/recurring.php') : ''; ?>
                        <?php include_once plugin_dir_path(__FILE__) . 'tabs/customer-book.php'; ?>
                        <?php include_once plugin_dir_path(__FILE__) . 'tabs/customer-book.php'; ?>
                        <?php include_once plugin_dir_path(__FILE__) . 'tabs/customer-payment.php'; ?>
                        <?php include_once plugin_dir_path(__FILE__) . 'tabs/customer-thankyou.php'; ?>
                    </div>
                </div>
            </div>
        </form>
    </div>

</div>