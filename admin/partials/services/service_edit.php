<?php
// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) exit; ?>
<div class="wrap bookingor">
        <form id="bp-update-services">
            <?php
            foreach (BK_NGOR_serviceController::bp_update_service()->servicesDetails as $key => $value) { ?>
                <input type="hidden" name="get_service_id" id="get-service-id-ajx" value="<?php echo esc_attr($value->service_id); ?>">
                <div class="main">
                    <div class="row bookingor-g-0">
                        <div class="bookingor-col-xl-12 main-top">
                            <div class="row">
                            <div class="bkinz-m-0 p-r up-heading mb-3 mt-3 bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-2 bookingor-col-xl-2 bookingor-col-xxl-2"><?php esc_html_e("Edit Services", "bookingor"); ?></div>
                            <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-10 bookingor-col-xl-10 bookingor-col-xxl-10 ">
                                <div class="main-top-content bookingor-flex  justify-content-end mb-4">
                                    <div class="right btn-top bookingor-gap-10">
                                        <input type="hidden" name="status" id="service-status" value="0">
                                        <button type="submit" name="status" class="main-top-buttons status btn_gray"><?php esc_html_e("Draft", "bookingor"); ?></button>
                                        <button type="submit" class="status main-top-buttons btn_blue ml-2 valid"><?php esc_html_e("Publish", "bookingor"); ?></button>
                                    </div>
                                </div>
                            </div>
                            </div>
                            <div class="row justify-content-between top-reverse bookingor-g-0">
                                <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12 bookingor-col-xxl-8 ">
                                    <div class="row bookingor-g-0">
                                        <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4 bookingor-col-lg-6 bookingor-col-xl-4  mb-3">
                                            <div class="row form-group bookingor-flex align-items-top">
                                                <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-4 bookingor-col-xl-4 align-self-center">
                                                    <label class="h-l-n"><?php esc_html_e("Category", "bookingor"); ?></label>
                                                </div>
                                                <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-8 bookingor-col-xl-7">
                                                    <div class="form-control-select">
                                                        <input type="hidden" name="get_category_ax" id="get-category-id-ax" value="<?php echo esc_attr($value->category_get_id); ?>">
                                                    <?php  } ?>
                                                    <select class="form-control" name="service_get_category_id" id="service-get-category">
                                                        <option value=""><?php esc_html_e("Select Category", "bookingor"); ?></option>
                                                        <?php foreach (BK_NGOR_serviceController::bp_get_category_for_services() as $key => $row) {
                                                            if ($value->category_get_id === $row->category_id) {
                                                        ?>
                                                                <option selected="selected" value="<?php echo esc_attr($row->category_id); ?>" data-id="<?php echo esc_attr($row->category_id); ?>"><?php echo esc_html($row->category_name); ?></option>
                                                            <?php
                                                            } else {
                                                            ?>
                                                                <option value="<?php echo esc_attr($row->category_id); ?>" data-id="<?php echo esc_attr($row->category_id); ?>"><?php echo esc_html($row->category_name); ?></option>
                                                        <?php
                                                            }
                                                        } ?>
                                                    </select>
                                                    </div>
                                                    <div class="ad-valid"></div>
                                                </div>
                                            </div>
                                        </div>
                                        <?php
                                        if (is_plugin_active('bookingor-subcategory-addon/bookingor-subcategory-addon.php')) {
                                            $file_path = WP_PLUGIN_DIR . '/bookingor-subcategory-addon/admin/partials/service-subcategory/service-subcategory-edit.php';
                                            include_once  $file_path;
                                        ?>
                                        <?php } ?>
                                        <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-4 mb-3">
                                            <div class="row   form-group bookingor-flex align-items-top mb-3">
                                                <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12  bookingor-col-lg-2 bookingor-col-xl-4 align-self-center">
                                                    <label class="h-l-n "><?php esc_html_e("Assignee", "bookingor"); ?></label>
                                                </div>
                                                <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-10 bookingor-col-xl-7 bookingor-col-xxl-7">
                                                    <select class="form-control  slt2-assign-staff  align-self-start" name="assign_staff_in_service[]" id="select-employees-in-service" multiple>
                                                        <?php
                                                        foreach (BK_NGOR_staffController::bp_view_staff() as $key => $row) {
                                                        ?>
                                                            <option <?php foreach (BK_NGOR_serviceController::bp_update_service()->staffDetails as $key => $values) {
                                                                        echo ($values->staff_get_id === $row->staff_id) ?  "selected" : "";
                                                                    } ?> data-staff-id="<?php echo esc_attr($row->staff_id); ?>"><?php echo esc_html($row->staff_first_name . " " . $row->staff_last_name); ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="main-content row">
                        <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-2 left-f mb-2">
                            <ul class="nav nav-pills bookingor-flex  " id="myTab" role="tablist" aria-orientation="vertical">
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link active" id="basic-tab" data-bs-toggle="pill" href="#basic" role="tab" aria-controls="basic" aria-selected="true"><?php esc_html_e("Basic", "bookingor"); ?></a>
                                    <div class="adm-valid-tabs-txt"></div>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link" id="service-price-tab" data-bs-toggle="pill" href="#service-price" role="tab" aria-controls="service-price" aria-selected="false"><?php esc_html_e(" Price & Duration", "bookingor"); ?></a>
                                    <div class="adm-valid-tabs-txt"></div>
                                </li>
                                <!-- tire tab here -->
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link" id="add-extra-tab" data-bs-toggle="pill" href="#add-extra" role="tab" aria-controls="add-extra" aria-selected="false"><?php esc_html_e("Add Extra's", "bookingor"); ?></a>
                                </li>
                                <?php
                                if (is_plugin_active('bookingor-service-schedule/bookingor-service-schedule.php')) {
                                    require_once(ABSPATH . 'wp-content/plugins/bookingor-service-schedule/admin/partials/service-time-sheet/service-timesheet-tab.php');
                                ?>
                                <?php } ?>
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link" id="service-advance-tab" data-bs-toggle="pill" href="#service-advance" role="tab" aria-controls="service-advance" aria-selected="false"><?php esc_html_e("Advance Settings", "bookingor"); ?></a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link" id="service-location-tab" data-bs-toggle="pill" href="#service-location" role="tab" aria-controls="service-location" aria-selected="false"><?php esc_html_e("Location", "bookingor"); ?></a>
                                </li>
                            </ul>
                        </div>
                        <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-6  fix-wh">
                            <div class="tab-content">
                                <?php foreach (BK_NGOR_serviceController::bp_update_service()->servicesDetails as $key => $value) {   ?>
                                    <div class="tab-pane active" id="basic" role="tabpanel" aria-labelledby="basic-tab">
                                        <div class="card bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12">
                                            <div class="card-header mt-0 p-4">
                                                <h3><?php esc_html_e("Edit Service", "bookingor"); ?></h3>
                                            </div>
                                            <div class="card-body p-cards ">
                                                <div class="two-sides-container-service-service">
                                                    <div class="bookingor-col-12 bookingor-col-sm-10 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12">
                                                        <div class="row  form-group bookingor-flex align-items-top mb-3">
                                                            <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4  bookingor-col-lg-4 bookingor-col-xl-3 ">
                                                                <label class="h-l-n "><?php esc_html_e("Service Name", "bookingor"); ?></label>
                                                                <span class="info-detail pd-b-1"><?php esc_html_e("Only add one Service Name", "bookingor"); ?></span>
                                                            </div>
                                                            <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-8 bookingor-col-xl-9">
                                                                <input type="text" name="service_name" class="form-control align-self-start service-name" id="category-name" placeholder="Health Checkup, Doctor" value="<?php echo esc_attr($value->service_name); ?>">
                                                                <div class="ad-valid"></div>
                                                            </div>
                                                        </div>
                                                        <div class="row  form-group bookingor-flex align-items-top mb-3 bookingor-required-license">
                                                            <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4  bookingor-col-lg-4 bookingor-col-xl-3 ">
                                                                <label class="h-l-n "><?php esc_html_e("Service Description", "bookingor"); ?></label>
                                                            </div>
                                                            <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-8 bookingor-col-xl-9">
                                                                <textarea name="service_description" class="form-control align-self-start service-description" id="category-description" placeholder="Services description"></textarea>
                                                                <span class="info-detail pd-b-1"><?php esc_html_e("Write some info about Services", "bookingor"); ?></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="bookingor-col-12 bookingor-col-sm-10 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12 ">
                                                        <div class="row form-group bookingor-flex align-items-top mb-3">
                                                            <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-4">
                                                                <label class="h-l-n"><?php esc_html_e("Service Icon", "bookingor"); ?></label>
                                                            </div>
                                                        </div>
                                                        <div class="bookingor-col-12 bookingor-col-sm-10 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-6">
                                                            <div class="bkinz-c-set row">
                                                                <div class="bkinz-circle bookingor-admin-srv-img">
                                                                    <img class="bp-service-icon-add del-icon" id="service_icon_update" src="<?php echo esc_attr(!empty(wp_get_attachment_url($value->service_icon)) ?  wp_get_attachment_url($value->service_icon) : Bookingor_Admin::$default_img); ?>">
                                                                    <input type="hidden" name="service_icon_id" id="service-icon-id" class="check_validation" value="<?php echo esc_attr($value->service_icon); ?>">
                                                                </div>
                                                                <div class="p-image">
                                                                    <button type="button" class="bookingor-btn  bookingor-btn-primary" id="bp-service-icon"><?php esc_html_e("Upload", "bookingor"); ?></button>
                                                                    <div class="remove_icon" id="service-upload-icon" data-id="vali_icon"></div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane" id="service-price" role="tabpanel" aria-labelledby="service-price-tab">
                                        <div class="card bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-12 bookingor-col-xl-12">
                                            <div class="card-header mt-0 p-4">
                                                <h3><?php esc_html_e("Price and Duration", "bookingor"); ?></h3>
                                            </div>
                                            <div class="card-body service-single-price ">
                                                <div class="two-sides-container-service">
                                                    <div class="bookingor-col-12 bookingor-col-sm-10 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12">
                                                        <div class="row  form-group bookingor-flex align-items-top mb-3">
                                                            <div class="bookingor-col-12 bookingor-col-sm-4 bookingor-col-md-4  bookingor-col-lg-4 bookingor-col-xl-4 ">
                                                                <label class="h-l-n lft"><?php esc_html_e("Cost", "bookingor"); ?></label>
                                                                <span class="info-detail pd-b-1"><?php esc_html_e("cost of services", "bookingor"); ?></span>
                                                            </div>
                                                            <div class="bookingor-col-12 bookingor-col-sm-8 bookingor-col-md-8 bookingor-col-lg-8 bookingor-col-xl-8">
                                                                <div class="bookingor-flex">
                                                                    <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-4 bookingor-col-xl-12">
                                                                        <div class="form-control-wrap">
                                                                            <div class="input-group flex-nowrap">
                                                                                <span class="input-group-text"><?php echo esc_html(get_option("bookingor_settings_currency_symbol")); ?></span>
                                                                                <input type="number" value="<?php echo esc_attr($value->service_cost); ?>" step="0.01" name="service_cost" id="services-cost" class="form-control" placeholder="00.00">
                                                                                <section class="section-helper box-shadow-z4 service-cost-helper">
                                                                                    <div class="hover-bridge"></div>
                                                                                    <header>
                                                                                        <h6><span class="helper-heading"><?php esc_html_e("Service Cost", "bookingor"); ?></span></h6>
                                                                                    </header>
                                                                                    <div class="helper-text">
                                                                                        <div class="co-text-medium">
                                                                                            <?php esc_html_e("Fixed Cost of your service that you are offering.if you want to change the currency or symbol goto settings or link on blow", "bookingor"); ?>
                                                                                        </div>
                                                                                        <div class="co-text-medium"><a href="<?php ?>admin.php?page=booking-settings" target="_blank"><?php esc_html_e("Change Currency", "bookingor"); ?></a></div>
                                                                                    </div>
                                                                                </section>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                             
                                                        <div class="row form-group bookingor-flex align-items-center mb-3 bookingor-required-license">
                                                            <div class="bookingor-col-12 bookingor-col-sm-4 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-4 ">
                                                                <label class="h-l-n lft"><?php esc_html_e("Tax", "bookingor"); ?></label>
                                                            </div>
                                                            <div class="bookingor-col-12 bookingor-col-sm-8 bookingor-col-md-8 bookingor-col-lg-4 bookingor-col-xl-5">

                                                                <div class="form-control-wrap">
                                                                    <div class="input-group flex-nowrap">
                                                                        <span class="input-group-text" id="basic-addon1"><?php echo esc_html(get_option("bookingor_settings_currency_symbol")); ?></span>
                                                                        <input type="number" name="service_tax" id="services-tax" value="<?php echo esc_attr($value->service_tax); ?>" class="form-control align-self-start" placeholder="0.0">
                                                                    </div>
                                                                </div>
                                                                <section class="section-helper box-shadow-z4 service-tax-helper">
                                                                    <div class="hover-bridge"></div>
                                                                    <header>
                                                                        <h6><span class="helper-heading"><?php esc_html_e("Service Tax", "bookingor"); ?></span></h6>
                                                                    </header>
                                                                    <div class="helper-text">
                                                                        <div class="co-text-medium"><?php esc_html_e("Add taxes to your service By default tax is off", "bookingor"); ?></div>
                                                                    </div>
                                                                </section>
                                                            </div>
                                                        </div>
                                                        <div class="row form-group bookingor-flex align-items-top mb-3 bookingor-required-license">
                                                            <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-4 ">
                                                                <label class="h-l-n lft"><?php esc_html_e("Limit Booking", "bookingor"); ?></label>
                                                                <span class="info-detail pd-b-1"><?php esc_html_e("Total number of space available can book this service", "bookingor"); ?></span>
                                                            </div>
                                                            <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-8 bookingor-col-xl-8">
                                                                <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-7">
                                                                    <div class="service-capacity-toggle">
                                                                        <label class="switch">
                                                                            <input type="checkbox" name="service_space_toggle" tabindex="0" id="capacity-services" value="<?php echo esc_attr(($value->service_capacity_max > 1) ? 1 : 0); ?>">
                                                                            <span class="slider round"></span>
                                                                        </label>
                                                                        <span class="switch-text"><?php esc_html_e("Single", "bookingor"); ?></span>
                                                                    </div>
                                                                </div>
                                                                <div class="capacity-add" id="capacity-edit">
                                                                    <div class="row bookingor-g-0 bookingor-gap-5">
                                                                        <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-8 bookingor-col-xl-3">
                                                                            <span class="info-detail pd-b-1"><?php esc_html_e("Minimum Space", "bookingor"); ?></span>
                                                                            <input type="number"  id="min-capacity" class="form-control align-self-start" placeholder="0" value="1">
                                                                        </div>
                                                                        <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-8 bookingor-col-xl-3">
                                                                            <span class="info-detail pd-b-1"><?php esc_html_e("Maximum Space", "bookingor"); ?></span>
                                                                            <input type="number" id="max-capacity" class="form-control align-self-start" placeholder="0" value="1">
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <section class="section-helper box-shadow-z4 service-capacity-helper">
                                                                    <div class="hover-bridge"></div>
                                                                    <header>
                                                                        <h6><span class="helper-heading"><?php esc_html_e("Capacity Limit", "bookingor"); ?></span></h6>
                                                                    </header>
                                                                    <div class="helper-text">
                                                                        <div class="co-text-medium">
                                                                            <div><?php esc_html_e("Set How many people can book the same time", "bookingor"); ?></div>
                                                                            <div><?php esc_html_e("Usage:", "bookingor"); ?></div>
                                                                            <ul>
                                                                                <li><?php esc_html_e("Group Booking", "bookingor"); ?></li>
                                                                                <li><?php esc_html_e("Session Group", "bookingor"); ?></li>
                                                                                <li><?php esc_html_e("Seats Limit Booking", "bookingor"); ?></li>
                                                                            </ul>
                                                                            <div><?php esc_html_e("Note", "bookingor"); ?></div>
                                                                            <div><?php esc_html_e("Group Capacity based on Time Slots per Day e.g: set capacity 2 12:00 pm customer can book max 2 slots", "bookingor"); ?></div>
                                                                        </div>
                                                                    </div>
                                                                </section>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="bookingor-col-12 bookingor-col-sm-10 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12 ">
                                                        <div class="row form-group bookingor-flex align-items-top mb-3">
                                                            <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-4 ">
                                                                <label class="h-l-n lft"><?php esc_html_e("Total Service Duration", "bookingor"); ?></label>
                                                            </div>
                                                            <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-8 bookingor-col-xl-8">
                                                                <div class="row bookingor-g-0">
                                                                    <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-3 bookingor-col-xl-3">
                                                                        <div class="form-control-wrap">
                                                                            <div class="input-group add-duration">
                                                                                <?php
                                                                                if ($value->service_duration_type === "minute") { ?>
                                                                                    <input type="number" class="get-duration  just-duration form-control align-self-start" type="text" name="service_duration" value="<?php echo esc_attr($value->service_duration); ?>" placeholder="00:00" />
                                                                                <?php
                                                                                }
                                                                                if ($value->service_duration_type === "hour") { ?>
                                                                                    <input class="get-duration  just-duration precisionTime5 form-control align-self-start" type="text" name="service_duration" value="<?php echo esc_attr(Glue_add_on::convert_duration($value->service_duration, '%02d:%02d')); ?>" placeholder="00:00" />
                                                                                <?php
                                                                                }
                                                                                if ($value->service_duration_type === "day") { ?>
                                                                                    <input type="number" id="add-duration-days" class="get-duration days form-control" name="service_duration" placeholder="1-31" min="1" max="31" value="<?php echo esc_attr(Glue_add_on::convert_day($value->service_duration)); ?>">
                                                                                <?php
                                                                                }
                                                                                ?>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-4 bookingor-col-xl-6 mrgn-r-3">
                                                                        <div class="form-control-select  form-group">
                                                                            <select class="form-control change-duration" id="duration" name="duration_type">
                                                                                <?php
                                                                                foreach (Glue_add_on::$service_duration_select  as $key => $value_select) {
                                                                                    if ($value->service_duration_type === $key) {
                                                                                ?>
                                                                                        <option selected="selected" value="<?php echo esc_attr($key); ?>"><?php echo esc_html($value_select); ?></option>
                                                                                    <?php
                                                                                    } else {
                                                                                    ?>
                                                                                        <option value="<?php echo esc_attr($key); ?>"><?php echo esc_html($value_select); ?></option>
                                                                                <?php }
                                                                                } ?>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <span class="info-detail pd-b-1 price-tab-info"><?php esc_html_e("Add time in minutes or hours", "bookingor"); ?></span>
                                                            </div>
                                                        </div>
                                                        <div class="row form-group bookingor-flex align-items-top mb-4 bookingor-required-license">
                                                            <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-4 ">
                                                                <label class="h-l-n lft"><?php esc_html_e("Start Time Slot Increments", "bookingor"); ?></label>
                                                                <span class="info-detail pd-b-1"><?php esc_html_e("Time slot space of service is total number of slots available", "bookingor"); ?></span>
                                                            </div>
                                                            <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-8 bookingor-col-xl-8">
                                                                <div class="row bookingor-g-0">
                                                                    <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-4">
                                                                        <div class="service-t-slot-toggle">
                                                                            <label class="switch">
                                                                                <input type="checkbox" name="service_slot_available" value="<?php echo esc_attr($value->service_slot_increment); ?>" tabindex="0" id="TimeSlot-ON">
                                                                                <span class="slider round"></span>
                                                                            </label>
                                                                            <span class="switch-text"><?php esc_html_e("OFF", "bookingor"); ?></span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-4 bookingor-col-xl-8">
                                                                        <div class="form-control-wrap">
                                                                            <div class="input-group">
                                                                                <div id="get_duration" class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-4 bookingor-col-xl-12 mrgn-r-3">
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-8 bookingor-col-xl-12">
                                                                        <div class="row start-end  bookingor-g-0 ">
                                                                            <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-4 bookingor-col-xl-5  ">
                                                                                <div class="form-control-wrap">
                                                                                    <label><?php esc_html_e("Time Slot After Every", "bookingor"); ?></label>
                                                                                </div>
                                                                            </div>
                                                                            <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-6 bookingor-col-xl-5 ">
                                                                                <div class="form-control-wrap">
                                                                                    <div class="input-group">
                                                                                        <select id="input_time_slot_length" class="form-control required" name="service_time_slot">
                                                                                            <?php
                                                                                            foreach (Glue_add_on::slot_increment()  as $key => $value_select) {
                                                                                                if ($value->timeslot_length === $value_select[0]) {
                                                                                            ?>
                                                                                                    <option selected="selected" value="<?php echo esc_attr($value->timeslot_length); ?>"><?php echo esc_html(Glue_add_on::convert_duration_week_month($value->timeslot_length));  ?></option>
                                                                                                <?php
                                                                                                } else {
                                                                                                ?>
                                                                                                    <option value="<?php echo esc_attr($value_select[0]); ?>"><?php echo esc_html(Glue_add_on::convert_duration_week_month($value_select[0])); ?></option>
                                                                                            <?php }
                                                                                            } ?>
                                                                                        </select>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="row form-group bookingor-flex align-items-top mb-3 bookingor-required-license">
                                                            <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-4 ">
                                                                <label class="h-l-n lft"><?php esc_html_e("Buffer Time", "bookingor"); ?></label>
                                                                <span class="info-detail pd-b-1"><?php esc_html_e("Service Duration time period between the start Service and the finished.", "bookingor"); ?></span>
                                                            </div>
                                                            <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-8 bookingor-col-xl-6 ">
                                                                <div class="row gap-input bookingor-g-0">
                                                                    <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-12 bookingor-col-xl-12">
                                                                        <label class="above-label pd-b-1"><?php esc_html_e("Before Buffer Time", "bookingor"); ?></label>
                                                                        <select class="form-control required" name="service_padding_before" id="service-padding-before">
      
                                                                        </select>
                                                                    </div>
                                                                    <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-12 bookingor-col-xl-12">
                                                                        <label class="above-label pd-b-1"><?php esc_html_e("After Buffer Time", "bookingor"); ?></label>
                                                                        <select class="form-control required" name="service_padding_after" id="service-padding-after">
                                                                           
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php } ?>
                                <!-- service tire tab here -->
                                <div class="tab-pane" id="add-extra" role="tabpanel" aria-labelledby="add-extra-tab">
                                    <div class="card bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12">
                                        <div class="card-header mt-0 p-4">
                                            <h3><?php esc_html_e("Add Extra's", "bookingor"); ?></h3>
                                        </div>
                                        <div class="card-body p-cards">
                                      
                                            <div class="add-extra">
                                                <div class="extra bookingor-required-license">
                                                    <div class="bookingor-btn bookingor-btn-primary add-extras"><?php esc_html_e("Add Extra", "bookingor"); ?></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- timesheet edit -->
                                <?php
                                if (is_plugin_active('bookingor-service-schedule/bookingor-service-schedule.php')) {
                                    require_once(ABSPATH . 'wp-content/plugins/bookingor-service-schedule/admin/partials/service-time-sheet/service-timesheet-edit.php');
                                ?>
                                <?php } ?>
                                <div class="tab-pane" id="service-advance" role="tabpanel" aria-labelledby="service-advance">
                                    <div class="card bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12">
                                        <div class="card-header mt-0 p-4">
                                            <h3><?php esc_html_e("Advance Service Settings", "bookingor"); ?></h3>
                                        </div>
                                        <?php foreach (BK_NGOR_serviceController::bp_update_service()->servicesDetails as $key => $value) {   ?>
                                            <div class="card-body p-cards">
                                                <div class="two-sides-container-service">
                                                    <div class="bookingor-col-12 bookingor-col-sm-10 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12">
                                                        <?php if (is_plugin_active('woocommerce/woocommerce.php') && get_option("bookingor_settings_woocommcerce_payment_active") === "on") { ?>
                                                            <div class="form-group bookingor-flex align-items-top">
                                                                <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-4 ">
                                                                    <label class="h-l-n lft"><?php esc_html_e("wooCommerce Product Name ", "bookingor"); ?></label>
                                                                    <span class="info-detail pd-b-1"><?php esc_html_e("Add WooCommerce product name to use WooCommerce payment", "bookingor"); ?></span>
                                                                </div>
                                                                <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4 bookingor-col-lg-8 bookingor-col-xl-8">
                                                                    <div class="mb-3">
                                                                        <select class="form-select" name="bookingor_woocommerce_product" id="bookingor-woo-product">
                                                                            <?php foreach (BK_NGOR_wooCommercePayment_Service::get_all_wooCommerce_products() as $key => $value_select) {
                                                                                if ($value->wc_id === $value_select->id) {
                                                                            ?>
                                                                                    <option selected="selected" value="<?php echo esc_attr($value->id); ?>"><?php echo esc_html($value->name); ?></option>
                                                                                <?php
                                                                                } else {
                                                                                ?>
                                                                                    <option value="<?php echo esc_attr($value_select->id); ?>"><?php echo esc_html($value_select->name); ?></option>
                                                                            <?php  }
                                                                            } ?>
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        <?php  } ?>
                                                        <div class="row form-group bookingor-flex align-items-top bookingor-required-license">
                                                            <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-4 ">
                                                                <label class="h-l-n lft"><?php esc_html_e("Minimum Time Required Before Book", "bookingor"); ?></label>
                                                                <span class="info-detail pd-b-1"><?php esc_html_e("Set Minimum time for customer to book before the booking time near to Start", "bookingor"); ?></span>
                                                            </div>
                                                            <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-5 bookingor-col-lg-5 bookingor-col-xl-5">
                                                                <div class="form-control-select">
                                                                    <select class="form-control">
                                                                  
                                                                    </select>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="row form-group bookingor-flex align-items-top bookingor-required-license">
                                                            <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-4 ">
                                                                <label class="h-l-n lft"><?php esc_html_e("Cancel Booking", "bookingor"); ?></label>
                                                                <span class="info-detail pd-b-1"><?php esc_html_e("Set the time to Customer can cancel booking the before booking start", "bookingor"); ?></span>
                                                            </div>
                                                            <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-5 bookingor-col-xl-5">
                                                                <div class="form-control-select">
                                                                    <select class="form-control" >
                                                                   
                                                                    </select>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php } ?>
                                    </div>
                                </div>
                                <div class="tab-pane" id="service-location" role="tabpanel" aria-labelledby="service-location-tab">
                                    <div class="card bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12">
                                        <div class="card-header mt-0 p-4">
                                            <h3><?php esc_html_e("Location", "bookingor"); ?></h3>
                                        </div>
                                        <div class="card-body p-cards">
                                            <div class="two-sides-container-service">
                                                <div class="bookingor-col-12 bookingor-col-sm-10 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12">
                                                    <div class="row form-group bookingor-flex align-items-top">
                                                        <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-4 ">
                                                            <label class="h-l-n lft"><?php esc_html_e("Location", "bookingor"); ?></label>
                                                            <span class="info-detail pd-b-1"><?php esc_html_e("Add service location for service", "bookingor"); ?></span>
                                                        </div>
                                                        <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-12 bookingor-col-lg-7 bookingor-col-xl-7 bookingor-col-xxl-8">
                                                            <div class="form-control-select">
                                                                <select class="form-control " name="service_get_location_id[]" id="service-get-location-update" multiple="multiple">
                                                                    <option value=""><?php esc_html_e("Select Category", "bookingor"); ?></option>
                                                                    <?php
                                                                    foreach (BK_NGOR_locationController::bp_get_location_view() as $key => $row) {
                                                                    ?>
                                                                        <option <?php foreach (BK_NGOR_serviceController::bp_update_service()->locationDetails as $key => $values) {
                                                                                    echo ($values->location_get_id === $row->location_id) ?  "selected" : "";
                                                                                } ?> data-location-id="<?php echo esc_attr($row->location_id); ?>"><?php echo esc_html($row->location_address); ?></option>
                                                                    <?php } ?>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
        </form>
    </div>