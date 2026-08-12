<?php

use Bookingor\Frontend\Controller\Category\CategoryControlFront;
use Bookingor\Helper\HelperControl;
use Bookingor\Frontend\Controller\Staff\StaffControlFront;
use Bookingor\Frontend\Controller\Service\ServiceControlFront;
use Bookingor\Frontend\Controller\Location\LocationControlFront;

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

$design_id = 3;
$align = get_option('bookingor_settings_alignment_design_' . $design_id, 'center');
$width_val = get_option('bookingor_settings_width_value_design_' . $design_id, '900');
$width_unit = get_option('bookingor_settings_width_unit_design_' . $design_id, 'px');

if ($width_val === '') {
    $width_val = '900';
    $width_unit = 'px';
}

$style_parts = [];
$style_parts[] = 'max-width: ' . $width_val . $width_unit . ' !important;';
$style_parts[] = 'width: 100% !important;';

if ($align === 'center') {
    $style_parts[] = 'margin-left: auto !important; margin-right: auto !important;';
} elseif ($align === 'left') {
    $style_parts[] = 'margin-left: 0 !important; margin-right: auto !important;';
} elseif ($align === 'right') {
    $style_parts[] = 'margin-left: auto !important; margin-right: 0 !important;';
}
$inline_style = implode(' ', $style_parts);
?>
<style>
#bookingor-design-<?php echo $design_id; ?> .bookingor-container,
#bookingor-design-<?php echo $design_id; ?> .ma-container,
#bookingor-design-<?php echo $design_id; ?> #bookingor-design-eight {
    max-width: 100% !important;
    width: 100% !important;
}
</style>
<div class="bookingor design-1 bookingor-design-6" id="bookingor-design-<?php echo $design_id; ?>" data-design-id="<?php echo isset($get_design_id) ? esc_attr($get_design_id) : ''; ?>" style="<?php echo esc_attr($inline_style); ?>">
    <input type="hidden" id="get-time-format" name="get_time_format" value="<?php echo esc_attr(get_option('bookingor_time_format')); ?>">
    <div id="bookingor-all-tabs-height" class="bookingor-container w-100 f-h bookingor-g-0 bookingor-flex flex-column">
        <div class="bookingor-loader-container bookingor-d-flex align-items-center justify-content-center pt-3 pb-3">
            <div>
                <div class="bookingor-loader">
                    <div class="bookingor-loader-wheel"></div>
                    <div class="bookingor-loader-text bookingor-d-flex"></div>
                </div>
            </div>
        </div>
        <form id="bkinz-booking-design-3" class="bookingor-side-bar-status bookingor-d-none bookingor-min-h  h-100">
            <input type="hidden" id="get-design-type" name="get_design_type" value="3">
            <div id="bookingor-all-status" class="sidebar-1 bookingor-flex flex-column j-width bookingor-g-0 bookingor-col-12 bookingor-sm-12 bookingor-md-12">
                <div class="card-body flex-fill">
                    <div id="bookingor-sidebar-steps" class="sidebar-category-2 bookingor-flex  flex-fill">
                        <?php if (get_option('bookingor_settings_service_required') === "on") {  ?>
                            <div class="select-status" id="bookingor-services-line">
                                <div class="line-with-cricle">
                                    <div class="bookingor-status-circle cr-1 bookingor-status-inactive-line"></div>
                                    <div class="bookingor-g-line line-1 active-line"></div>
                                </div>
                                <div class="bookingor-flex bookingor-w-100 align-items-center justify-content-between">
                                    <div class="bookingor-status-head bookingor-service-heading"><?php echo esc_html(get_option('bookingor_settings_service_name')); ?></div>
                                </div>
                            </div>
                            <div class="select-status bookingor-d-none" id="bookingor-extra-line" data-extra-show="0">
                                <div class="line-with-cricle">
                                    <div class="bookingor-status-circle cr-1 bookingor-status-inactive-line"></div>
                                    <div class="bookingor-g-line line-1 active-line"></div>
                                </div>
                                <div class="bookingor-flex bookingor-w-100 align-items-center justify-content-between">
                                    <div class="bookingor-status-head bookingor-extra-heading"><?php echo esc_html(get_option('bookingor_settings_extra_name')); ?></div>
                                </div>
                            </div>
                        <?php }
                        if (get_option('bookingor_settings_staff_active') === "on") { ?>
                            <div class="select-status bookingor-staff-handle" id="bookingor-staff-line">
                                <div class="line-with-cricle ">
                                    <div class="bookingor-status-circle  cr-1 bookingor-status-inactive-line"></div>
                                    <div class="bookingor-g-line line-1 active-line"></div>
                                </div>
                                <div class="bookingor-flex bookingor-w-100 align-items-center justify-content-between">
                                    <div class="bookingor-status-head bookingor-staff-heading"><?php echo esc_html(get_option('bookingor_settings_staff_name')); ?></div>
                                </div>
                            </div>
                        <?php }
                        if (get_option('bookingor_settings_location_active') === "on") { ?>
                            <div class="select-status bookingor-location-active" id="bookingor-location-line">
                                <div class="line-with-cricle">
                                    <div class="bookingor-status-circle cr-1 bookingor-status-inactive-line"></div>
                                    <div class="bookingor-g-line line-1 active-line"></div>
                                </div>
                                <div class="bookingor-flex bookingor-w-100 align-items-center justify-content-between">
                                    <div class="bookingor-status-head bookingor-location-heading"><?php echo esc_html(get_option('bookingor_settings_location_name')); ?></div>
                                </div>
                            </div>
                        <?php } ?>
                        <div class="select-status" id="bookingor-date-time-line">
                            <div class="line-with-cricle ">
                                <div class="bookingor-status-circle bookingor-w-100 cr-1 bookingor-status-inactive-line"></div>
                                <div class="bookingor-g-line line-1 active-line"></div>
                            </div>
                            <div class="bookingor-flex bookingor-w-100 align-items-center justify-content-between">
                                <div class="bookingor-status-head bookingor-time-heading"><?php echo esc_html(get_option('bookingor_settings_date_time_name')); ?></div>
                            </div>
                        </div>
                        <?php if (is_plugin_active('bookingor-recurring-appointment/bookingor-recurring-appointment.php')) { ?>
                            <div class="select-status bookingor-d-none " id="bookingor-repeat-book-line">
                                <div class="line-with-cricle">
                                    <div class="bookingor-status-circle cr-1 bookingor-status-inactive-line"></div>
                                    <div class="bookingor-g-line line-1 active-line"></div>
                                </div>
                                <div class="bookingor-flex bookingor-w-100 align-items-center justify-content-between">
                                    <div class="bookingor-status-head bookingor-repeat-heading"><?php echo esc_html(get_option('bookingor_settings_repeat_book_name')); ?></div>
                                </div>
                            </div>
                        <?php  } ?>
                        <div class="select-status" id="bookingor-customer-book-line">
                            <div class="line-with-cricle ">
                                <div class="bookingor-status-circle cr-1 bookingor-status-inactive-line"></div>
                                <div class="bookingor-g-line line-1 active-line"></div>
                            </div>
                            <div class="bookingor-flex bookingor-w-100 align-items-center justify-content-between">
                                <div class="bookingor-status-head bookingor-cart-heading"><?php echo esc_html(get_option('bookingor_settings_customer_book_name')); ?></div>
                            </div>
                        </div>
                        <div class="select-status" id="bookingor-customer-payment-line">
                            <div class="line-with-cricle">
                                <div class="bookingor-status-circle cr-1 bookingor-status-inactive-line"></div>
                                <div class="bookingor-g-line line-1 active-line"></div>
                            </div>
                            <div class="bookingor-flex bookingor-w-100 align-items-center justify-content-between">
                                <div class="bookingor-status-head bookingor-payment-heading"><?php echo esc_html(get_option('bookingor_settings_customer_payment_name')); ?></div>
                            </div>
                        </div>
                        <div class="select-status" id="bookingor-customer-done">
                            <div class="line-with-cricle">
                                <div class="bookingor-status-circle cr-1 bookingor-status-inactive-line"></div>
                            </div>
                            <div class="bookingor-flex bookingor-w-100 align-items-center justify-content-between">
                                <div class="bookingor-status-head bookingor-done-heading"><?php esc_html_e("Done", "bookingor"); ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bookingor-grid-design-6 bookingor-col-12 bookingor-sm-12 bookingor-md-12">
                <div id="main-book-3" class="bookingor-ft flex-fill">
                    <div class="row bookingor-g-0 f-height">
                        <?php if (get_option("bookingor_settings_woocommcerce_payment_active") === "on") { ?>
                            <?php include_once plugin_dir_path(__FILE__) . 'Services/woocommerce-service.php'; ?>
                        <?php } else { ?>
                            <div id="bookingor-service" class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12 main bookingor-flex j-width flex-column bookingor-g-0">
                                <div class="card-body">
                                    <div class="main-services">
                                        <div class="main_top align-items-center justify-content-between pd-serv-header mb-2">
                                            <div class="row bookingor-g-0 align-content-center">
                                                <div class="bookingor-col-12 bookingor-col-sm-12 j-width bookingor-col-md-12 bookingor-col-lg-9 bookingor-col-xl-9">
                                                    <div class="bookingor-my-grid bookingor-grid-t-column bookingor-gap-5">
                                                        <?php if (get_option("bookingor_settings_category_active") === "on") { ?>
                                                            <div id="the-category-select-3">
                                                                <select class="form-select" id="bookingor-6-category">
                                                                    <option value=""><?php esc_html_e("Select", 'bookingor');  echo ' '; ?><?php echo esc_html(get_option('bookingor_settings_category_name')); ?></option>
                                                                    <?php foreach (CategoryControlFront::bp_font_category_view() as $key => $value) {
                                                                    ?>
                                                                        <option data-category-id="<?php echo esc_attr($value->category_id); ?>" value="<?php echo esc_attr($value->category_name); ?>"><?php echo esc_html($value->category_name); ?></option>
                                                                    <?php } ?>
                                                                </select>
                                                            </div>
                                                        <?php } ?>
                                                        <div id="the-services-search">
                                                            <div class="bookingor-searchbar-show-now">
                                                                <input type="text" class="form-control bookingor-searchbar-2" autocomplete="off" id="searchService-3" placeholder="Search <?php echo esc_attr(get_option('bookingor_settings_service_name')); ?>" />
                                                            </div>
                                                            <div class="bookingor-front-search-show pad-all-l flw-set bookingor-d-none">
                                                                <div id="sugg-show-all-service" class="search-show-all">
                                                                    <div class="search-serv">
                                                                        <div class="sug-1">
                                                                            <?php
                                                                            foreach (
                                                                                ServiceControlFront::$f_service_all as $key =>
                                                                                $value
                                                                            ) { ?>
                                                                                <div class="bookingor-search-all-service s-label widget-location" data-get-category-id="<?php echo esc_attr($value->category_get_id); ?>" data-get-service-id="<?php echo esc_attr($value->service_id); ?>" data-get-service-name="<?php echo esc_attr($value->service_name); ?>">
                                                                                    <?php echo esc_html($value->service_name); ?></div>
                                                                            <?php } ?>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="bookingor-gap-5 bookingor-col-12 j-width bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-3 bookingor-col-xl-3 left bookingor-flex align-items-center justify-content-end">
                                                    <div>
                                                        <div class="btn-group">
                                                            <div class="left bookingor-flex align-items-center dropdown bookingor-btn dropdown-toggle" id="dropdownMenuClickableInside" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false" role="button">Price</div>
                                                            <div class="price-abs-menu dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuClickableInside">
                                                                <div id="slider-range"></div>
                                                                <div class="price-inputs bookingor-flex align-items-center justify-content-between">
                                                                    <div>
                                                                        <label><?php esc_html_e("min", "bookingor"); ?></label>
                                                                        <span><?php echo esc_html(get_option('bookingor_settings_currency_symbol')); ?></span><input type="number" min="0" class="form-control" id="minPrice" />
                                                                    </div>
                                                                    <div>
                                                                        <label><?php esc_html_e("max", "bookingor"); ?></label>
                                                                        <span><?php echo esc_html(get_option('bookingor_settings_currency_symbol')); ?></span><input type="number" min="0" class="form-control" id="maxPrice" />
                                                                    </div>
                                                                </div>
                                                                <div id="applyBtn"><?php esc_html_e("Apply", "bookingor"); ?></div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="bookingor-grid-list-hide">
                                                        <div class="bookingor-gap-5 view_icons bookingor-flex align-items-center">
                                                            <div class="bookingor-grid-icons">
                                                                <img id="gridView" src="<?php echo esc_attr(plugin_dir_url(dirname(dirname(__FILE__))) . 'assets/images/design-svg/grid-view.svg'); ?> " alt="" />
                                                            </div>
                                                            <div class="bookingor-grid-icons">
                                                                <img id="listView" src="<?php echo esc_attr(plugin_dir_url(dirname(dirname(__FILE__))) . 'assets/images/design-svg/list-view.svg'); ?>" alt="" />
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="select">
                                            <div class="bookingor-flex gap-5">
                                                <div class="full-head-1 pd-l-o bookingor-service-heading"><?php echo esc_html(get_option('bookingor_settings_service_name')); ?></div>
                                                <div id="serviceWarning" class="align-items-center justify-content-center">
                                                    <span class="select_warning align-items-center bookingor-d-none justify-content-center"><?php esc_html_e('Select a', 'bookingor'); echo ' '; ?><?php echo esc_html(get_option('bookingor_settings_service_name')); ?></span>
                                                    <span class="blank_wraing bookingor-d-none"><?php esc_html_e("No", 'bookingor');  echo ' '; ?><?php echo esc_html(get_option('bookingor_settings_service_name')); ?><?php esc_html_e("Try Another. Services Not Found", "bookingor"); ?></span>
                                                </div>
                                            </div>
                                            <div id="selectService-3" class="select-list-1">
                                                <ul class="main-carousel all-services-shw row">
                                                    <?php foreach (
                                                        ServiceControlFront::$f_service_all as $key => $value
                                                    ) {  ?>
                                                        <li data-get-location-id="<?php echo esc_attr($value->location_get_id); ?>" data-get-category-id="<?php echo esc_attr($value->category_get_id); ?>" <?php echo esc_attr(isset($value->subcategories) ? 'data-subcategory-id="' . $value->subcategories . '"' : ''); ?> data-repeat-status="<?php echo esc_attr($value->recurring_status); ?>" data-repeat-type="<?php echo esc_attr($value->recurring_type); ?>" data-service-id="<?php echo esc_attr($value->service_id); ?>" data-get-service-price="<?php echo esc_attr($value->service_cost); ?>" data-get-duration="<?php echo esc_attr($value->service_duration); ?>" class="full-service-2 bookingor-full-services-3 get_all_data select_list">
                                                            <div class="list-f-srvs">
                                                                <div class="f-service-image <?php echo esc_attr(get_option("bookingor_settings_service_images_icons")); ?>">
                                                                    <img class="serv-icon" src="<?php echo esc_attr($value->service_icon ? wp_get_attachment_url($value->service_icon) : $this->f_image_default); ?>" alt="" />
                                                                </div>
                                                                <div class="service-card-contents">
                                                                    <?php if (get_option("bookingor_settings_category_active") === "on") { ?>
                                                                        <div class="bookingor-f-category-name"><?php echo esc_html($value->category_name); ?></div>
                                                                    <?php } ?>
                                                                    <div class="service-heading-1"><?php echo esc_html($value->service_name); ?></div>
                                                                    <div class="bookingor-f-content"><?php echo esc_html($value->service_description); ?></div>
                                                                </div>
                                                                <div>
                                                                    <div class="bookingor-d-flex align-items-center bookingor-gap-5">
                                                                        <?php if (get_option("bookingor_settings_service_duration_show") === "on" && $value->service_duration_type !== 'hour-period') { ?>
                                                                            <div class="service-duration">
                                                                                <div class="bookingor-d-flex gap-1">
                                                                                    <div class="bookingor-d-flex"><svg xmlns="http://www.w3.org/2000/svg" class="bookingor-icon-duration" viewBox="0 0 24 24" fill="currentColor">
                                                                                            <path d="M12 22C6.47715 22 2 17.5228 2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12C22 17.5228 17.5228 22 12 22ZM12 20C16.4183 20 20 16.4183 20 12C20 7.58172 16.4183 4 12 4C7.58172 4 4 7.58172 4 12C4 16.4183 7.58172 20 12 20ZM13 12H17V14H11V7H13V12Z"></path>
                                                                                        </svg></div>
                                                                                    <div class="bookingor-f-14"><?php echo esc_html(HelperControl::convert_duration($value->service_duration, '%d %s', $value->service_duration_type)); ?></div>
                                                                                </div>
                                                                            </div>
                                                                        <?php } ?>
                                                                        <?php if (get_option("bookingor_settings_service_capacity_show") === "on") { ?>
                                                                            <div class="service-capacity bookingor-d-flex align-items-center">
                                                                                <div class="bookingor-d-flex gap-1">
                                                                                    <svg class="bookingor-icon-capacity" viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                                                                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M8 9C8 6.79086 9.79086 5 12 5C14.2091 5 16 6.79086 16 9C16 11.2091 14.2091 13 12 13C9.79086 13 8 11.2091 8 9ZM15.8243 13.6235C17.1533 12.523 18 10.8604 18 9C18 5.68629 15.3137 3 12 3C8.68629 3 6 5.68629 6 9C6 10.8604 6.84668 12.523 8.17572 13.6235C4.98421 14.7459 3 17.2474 3 20C3 20.5523 3.44772 21 4 21C4.55228 21 5 20.5523 5 20C5 17.7306 7.3553 15 12 15C16.6447 15 19 17.7306 19 20C19 20.5523 19.4477 21 20 21C20.5523 21 21 20.5523 21 20C21 17.2474 19.0158 14.7459 15.8243 13.6235Z" fill="#000000" />
                                                                                    </svg>
                                                                                </div>
                                                                                <div class="bookingor-f-14">
                                                                                    1
                                                                                </div>
                                                                            </div>
                                                                        <?php } ?>
                                                                    </div>
                                                                    <?php if (get_option("bookingor_settings_service_price_show") === "on") { ?>
                                                                        <div class="service-price">
                                                                            <div class="<?php echo esc_attr(get_option('bookingor_currency_position_change')); ?> bookingor-flex">
                                                                                <div class="<?php echo esc_attr(get_option('bookingor_currency_position_change')); ?>">
                                                                                    <?php echo esc_html(get_option('bookingor_settings_currency_symbol')); ?>
                                                                                </div>
                                                                                <div><?php echo esc_html(HelperControl::priceDecimal($value->service_cost)) . ($value->service_duration_type === 'hour-period' ? ' /hr' : ''); ?></div>
                                                                            </div>
                                                                        </div>
                                                                    <?php } ?>
                                                                </div>
                                                            </div>
                                                        </li>
                                                    <?php } ?>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="main_footer main_botm bookingor-d-flex align-items-center justify-content-end">
                                    <div class="bookingor-flex justify-content-end">
                                        <button type="button" id="ctBtn-3" class="btn_orange bookingor-button bookingor-cont-btn"><?php echo esc_html(get_option("bookingor_settings_continue_button_text")); ?></button>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>
                <?php if (get_option("bookingor_settings_staff_active") === "on") { ?>
                    <div id="second-book-3" class="bookingor-staff-active bookingor-ft flex-fill g-0 f-height bookingor-d-none">
                        <div class="row bookingor-g-0 f-height">
                            <div class="bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12  bookingor-flex j-width bookingor-g-0 bookingor-flex j-width flex-column ">
                                <div class="card-body">
                                    <div class="sidebar_container bookingor-flex flex-column pd-serv-header">
                                        <div class="select">
                                            <div id="employeeWarning" class="select_warning bookingor-d-none align-items-center justify-content-center">
                                                <span class="bookingor-flex align-items-center justify-content-center">!</span><?php esc_html_e('Must Select a', 'bookingor'); echo ' '; ?><?php echo esc_html(get_option('bookingor_settings_staff_name')); ?>
                                            </div>
                                            <div class="bookingor-flex align-items-center justify-content-between">
                                                <div class="full-head-1 bookingor-staff-heading"><?php echo esc_html(get_option('bookingor_settings_staff_name')); ?></div>
                                            </div>
                                            <div id="selectListEmployee-3" class="select-list-1">
                                                <ul class="emp-g bookingor-d-flex flex-wrap gap-x-10">
                                                    <?php
                                                    foreach (
                                                        StaffControlFront::$f_staff as $key =>
                                                        $value
                                                    ) { ?>
                                                        <li data-select="select-shop" data-get-service-id="<?php echo esc_attr($value->service_get_id); ?>" data-staff-id="<?php echo esc_attr($value->staff_id); ?>" class="shop-list-1 select_list no-shadow get_all_data">
                                                            <div class="bookingor-flex align-items-center">
                                                                <div class="right bookingor-flex justify-content-start flex-column">
                                                                    <div class="user-avatar">
                                                                        <?php if ($value->staff_icon) { ?>
                                                                            <img class="memeber-ava" src="<?php echo esc_attr(wp_get_attachment_url($value->staff_icon));  ?>" alt="" />
                                                                        <?php } else { ?>
                                                                            <img class="memeber-ava" src="" data-avatar="<?php echo esc_attr($value->staff_first_name . " " . $value->staff_last_name); ?>" alt="" />
                                                                        <?php } ?>
                                                                    </div>
                                                                    <div class="staff-data">
                                                                        <div class="staff-name" data-staff-name="<?php echo esc_attr($value->staff_first_name . ' ' . $value->staff_last_name); ?>">
                                                                            <?php echo esc_html($value->staff_first_name . " " . $value->staff_last_name); ?></div>
                                                                        <div class="staff-de">
                                                                            <div class="staff-cl">
                                                                                <i class="bx bx-phone-call"></i>
                                                                                <span class="staff-cl"><?php echo esc_html($value->staff_phone); ?></span>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </li>
                                                    <?php
                                                    }
                                                    ?>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="main_footer d-m bookingor-d-flex align-items-center justify-content-between main_botm">
                                    <div class="bookingor-flex justify-content-start">
                                        <button type="button" id="back-employee" class="bookingor-btn_back bookingor-button"><?php echo  esc_html(get_option("bookingor_settings_back_button_text")); ?></button>
                                    </div>
                                    <div class="bookingor-flex justify-content-end">
                                        <button type="button" id="next-employee" class="btn_orange bookingor-button bookingor-cont-btn"><?php echo esc_html(get_option("bookingor_settings_continue_button_text")); ?></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php }
                if (get_option("bookingor_settings_location_active") === "on") { ?>
                    <div id="location-book" class="bookingor-location-active bookingor-ft bookingor-d-none flex-fill g-0 f-height cal-pick" data-location-book="">
                        <div class="row bookingor-g-0 f-height">
                            <div class="bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12  flex-column bookingor-d-flex j-width bookingor-g-0">
                                <div class="card-body">
                                    <div class="sidebar_container  bookingor-d-flex flex-column pd-serv-header">
                                        <div id="the-service-search">
                                            <input type="text" class="form-control bookingor-searchbar-location" autocomplete="off" id="searchLocation" placeholder="Search <?php echo esc_attr(get_option('bookingor_settings_location_name')); ?>" />
                                            <div class="bookingor-front-search-show pad-all-l flw-set bookingor-d-none">
                                                <div id="sugg-show-all-location" class="search-show-all">
                                                    <div class="search-serv">
                                                        <div class="sug-1">
                                                            <?php
                                                            foreach (
                                                                LocationControlFront::service_location_assign() as $key =>
                                                                $value
                                                            ) { ?>
                                                                <div class="all-location bookingor-full-location" data-get-location-id="<?php echo esc_attr($value->location_id); ?>" data-get-service-id="<?php echo esc_attr($value->service_get_id); ?>" data-get-location-name="<?php echo esc_attr($value->location_address); ?>"><?php echo esc_html($value->location_address); ?></div>
                                                            <?php } ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div id="select-Location-1" class="select-list-1">
                                            <div class="full-head-1 bookingor-location-heading"><?php echo esc_html(get_option('bookingor_settings_location_name')); ?></div>
                                            <ul class="bookingor-d-flex emp-g flex-wrap gap-x-10">
                                                <?php
                                                foreach (
                                                    LocationControlFront::$f_location_assign as $key =>
                                                    $value
                                                ) { ?>
                                                    <li data-select="select-location" data-get-service-id="<?php echo esc_attr($value->service_get_id); ?>" data-location-id="<?php echo esc_attr($value->location_id); ?>" class="location-list bookingor-location-all no-shadow get_all_data">
                                                        <div class="bookingor-d-flex align-items-center">
                                                            <div class="bookingor-d-flex justify-content-start bookingor-my-direction">
                                                                <div class="location-image">
                                                                    <?php if ($value->location_icon) { ?>
                                                                        <img class="location-set-image" src="<?php echo esc_attr(wp_get_attachment_url($value->location_icon));  ?>" alt="" />
                                                                    <?php } else { ?>
                                                                        <img class="location-set-image" src="<?php echo esc_attr(plugin_dir_url(dirname(dirname(__FILE__))) . 'assets/images/location_icons_2.png'); ?>" alt="">
                                                                    <?php } ?>
                                                                </div>
                                                                <div class="location-data">
                                                                    <div class="location-title"><?php echo esc_html($value->location_title); ?></div>
                                                                    <div class="location-details">
                                                                        <div class="lc-gp mb-2  bookingor-d-flex align-items-center">
                                                                            <div class="bookingor-d-flex"><svg class="bookingor-location-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                                                                                    <path d="M12 20.8995L16.9497 15.9497C19.6834 13.2161 19.6834 8.78392 16.9497 6.05025C14.2161 3.31658 9.78392 3.31658 7.05025 6.05025C4.31658 8.78392 4.31658 13.2161 7.05025 15.9497L12 20.8995ZM12 23.7279L5.63604 17.364C2.12132 13.8492 2.12132 8.15076 5.63604 4.63604C9.15076 1.12132 14.8492 1.12132 18.364 4.63604C21.8787 8.15076 21.8787 13.8492 18.364 17.364L12 23.7279ZM12 13C13.1046 13 14 12.1046 14 11C14 9.89543 13.1046 9 12 9C10.8954 9 10 9.89543 10 11C10 12.1046 10.8954 13 12 13ZM12 15C9.79086 15 8 13.2091 8 11C8 8.79086 9.79086 7 12 7C14.2091 7 16 8.79086 16 11C16 13.2091 14.2091 15 12 15Z"></path>
                                                                                </svg></div>
                                                                            <div class="location-address"><?php echo esc_html($value->location_address); ?></div>
                                                                        </div>
                                                                        <div class="lc-gp  bookingor-d-flex align-items-center">
                                                                            <div class="bookingor-d-flex">
                                                                                <svg class="bookingor-tele-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                                                                                    <path d="M7 4V20H17V4H7ZM6 2H18C18.5523 2 19 2.44772 19 3V21C19 21.5523 18.5523 22 18 22H6C5.44772 22 5 21.5523 5 21V3C5 2.44772 5.44772 2 6 2ZM12 17C12.5523 17 13 17.4477 13 18C13 18.5523 12.5523 19 12 19C11.4477 19 11 18.5523 11 18C11 17.4477 11.4477 17 12 17Z"></path>
                                                                                </svg>
                                                                            </div>
                                                                            <span class="location-phone"><?php echo esc_html($value->location_phone); ?></span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </li>
                                                <?php
                                                }
                                                ?>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="main_footer d-m bookingor-d-flex align-items-center justify-content-between main_botm">
                                    <div class="bookingor-flex justify-content-start">
                                        <button type="button" id="back-location-btn" class="bookingor-btn_back bookingor-button"><?php echo  esc_html(get_option("bookingor_settings_back_button_text")); ?></button>
                                    </div>
                                    <div class="bookingor-flex justify-content-end">
                                        <button type="button" id="next-location-btn" class="btn_orange bookingor-button bookingor-cont-btn"><?php echo esc_html(get_option("bookingor_settings_continue_button_text")); ?></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php } ?>
                <div id="bookingor-pick-date-time-book" class="bookingor-ft bookingor-d-none bookingor-ft flex-fill g-0 f-height">
                    <div class="row bookingor-g-0 f-height">
                        <div class="bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 t-b-set ">
                            <div class="select bookingor-fiting">
                                <div class="row bookingor-g-0 f-height ">
                                    <
                                    <div class="bookingor-col-sm-12 bookingor-col-md-8 j-width bookingor-col-lg-8 bookingor-flex flex-column bk-pd-time">
                                        <div class="card-body">
                                            <div class="bookingor-flex flex-column">
                                                <div id="calendar-full-3"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="bookingor-col-sm-12 bookingor-col-md-4 j-width bookingor-col-lg-4 bookingor-flex flex-column bookingor-g-0" id="time-slot-sw">
                                        <div class="card-body">
                                            <div class="pd-l-0" id="main-time-container">
                                                <div id="picktimeWarning" class="select_warning bookingor-d-none align-items-center justify-content-center">
                                                    <span class="bookingor-flex align-items-center justify-content-center">!</span><?php esc_html_e("Must Select a Time", "bookingor"); ?>
                                                </div>
                                                <div class="bookingor-flex align-items-center justify-content-between bk-pd-time-l">
                                                    <div class="full-head-1 tim-hads"><?php echo esc_html(get_option("bookingor_settings_time_name")); ?></div>
                                                </div>
                                                <div id="selectPickTime-3" class="select-list-1">
                                                    <ul class="bookingor-flex flex-wrap all-pick-time select-four max-h-156"></ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="main_footer d-m bookingor-d-flex align-items-center justify-content-between main_botm">
                                <div class="bookingor-flex justify-content-start">
                                    <button type="button" id="bookingor-time-back-btn" class="bookingor-btn_back bookingor-button"><?php echo  esc_html(get_option("bookingor_settings_back_button_text")); ?></button>
                                </div>
                                <div class="bookingor-flex justify-content-end" id="check-repeat">
                                    <?php if (is_plugin_active('bookingor-recurring-appointment/bookingor-recurring-appointment.php')) { ?>
                                        <button type="button" id="repeat-cont" class="btn_orange bookingor-button bookingor-cont-btn ready-b"><?php echo esc_html(get_option("bookingor_settings_continue_button_text")); ?></button>
                                    <?php } else { ?>
                                        <button type="button" id="book-ready-design-3" class="btn_orange bookingor-button ready-b bookingor-cont-btn"><?php esc_html_e("Book", "bookingor"); ?></button>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
                if (is_plugin_active('bookingor-recurring-appointment/bookingor-recurring-appointment.php')) {
                    require_once wp_normalize_path(WP_PLUGIN_DIR . '/bookingor-recurring-appointment/app/Frontend/View/Recurring/recurring.php');
                }
                ?>
                <?php include plugin_dir_path(__FILE__) . 'tabs/customer-book.php'; ?>
                <?php include plugin_dir_path(__FILE__) . 'tabs/customer-payment.php'; ?>
                <?php include plugin_dir_path(__FILE__) . 'tabs/customer-thankyou.php'; ?>
            </div>
        </form>
    </div>
</div>