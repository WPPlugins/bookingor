<?php
// Exit if accessed directly
if (! defined('ABSPATH')) exit; ?>
<div class="wrap bookingor">
    <form id="bp-staff-update" name="staff_id">
        <div class="main">
            <div class="row mb-3 align-items-center">
                <div class="bookingor-m-0 p-r up-heading bookingor-col-md-12 bookingor-col-sm-12 bookingor-col-lg-2 bookingor-col-xl-2"><?php esc_html_e('Edit Staff', 'bookingor'); ?></div>
                <div class="bookingor-col-md-12 bookingor-col-sm-12 bookingor-col-lg-10 bookingor-col-xl-10">
                    <div class="main-top-content bookingor-flex justify-content-end">
                        <div class="right btn-top bookingor-g-5">
                            <input type="hidden" name="status" id="service-status" value="0" />

                            <button type="submit" name="status" class="main-top-buttons status btn_gray"><?php esc_html_e('Draft', 'bookingor'); ?></button>
                            <button type="submit" class="status main-top-buttons btn_blue ml-2 valid"><?php esc_html_e('Publish', 'bookingor'); ?></button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="main-content row">
                <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-2 bookingor-col-xl-2 left-f mb-2">
                    <ul class="nav nav-pills bookingor-flex" id="myTab" role="tablist" aria-orientation="vertical">
                        <li class="nav-item" role="presentation">
                            <a class="nav-link active" id="basic-tab" data-bs-toggle="pill" href="#basic" role="tab" aria-controls="basic" aria-selected="true"><?php esc_html_e('Basic Detail', 'bookingor'); ?></a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link" id="weekly-time-tab" data-bs-toggle="pill" href="#weekly-time" role="tab" aria-controls="weekly-time" aria-selected="false"><?php esc_html_e('Working Hours', 'bookingor'); ?></a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link" id="special-day-tab" data-bs-toggle="pill" href="#special-day" role="tab" aria-controls="special-day" aria-selected="false"><?php esc_html_e('Special Days', 'bookingor'); ?></a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link" id="add-holiday-tab" data-bs-toggle="pill" href="#add-holiday" role="tab" aria-controls="add-holiday" aria-selected="false"><?php esc_html_e('Holidays', 'bookingor'); ?></a>
                        </li>
                    </ul>
                </div>
                <?php foreach (BK_NGOR_staffController::bp_get_staff_data()->staffData as $key => $row) { ?>
                    <input type="hidden" name="get_staff_id" id="get-staff-id-ajx" value="<?php echo esc_attr($row->staff_id); ?>" />
                    <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-10 bookingor-col-xl-10">
                        <div class="tab-content">
                            <div class="tab-pane active" id="basic" role="tabpanel" aria-labelledby="basic-tab">
                                <div class="card bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12">
                                    <div class="card-header mt-0 p-4">
                                        <h3><?php esc_html_e('Edit Staff Details', 'bookingor'); ?></h3>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-6">
                                                <div class="form-group row align-items-center mb-3">
                                                    <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-4 pd-1">
                                                        <label class="h-l-n"><?php esc_html_e('Staff First Name', 'bookingor'); ?></label>
                                                    </div>
                                                    <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-8 bookingor-col-xl-7">
                                                        <input type="text" name="staff_first_name" value="<?php echo esc_attr($row->staff_first_name); ?>" class="form-control align-self-start" id="staff-first-name" placeholder="First Name Staff" required />
                                                    </div>
                                                </div>
                                                <div class="form-group row align-items-center mb-3">
                                                    <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-4 pd-1">
                                                        <label class="h-l-n"><?php esc_html_e('Staff Last Name', 'bookingor'); ?></label>
                                                    </div>
                                                    <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-8 bookingor-col-xl-7">
                                                        <input
                                                            type="text"
                                                            name="staff_last_name"
                                                            value="<?php echo esc_attr($row->staff_last_name); ?>"
                                                            class="form-control align-self-start"
                                                            id="staff-last-name"
                                                            placeholder="Last Name Staff"
                                                            required />
                                                    </div>
                                                </div>
                                                <div class="form-group row align-items-center mb-3">
                                                    <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-4 pd-1">
                                                        <label class="h-l-n"><?php esc_html_e('Phone', 'bookingor'); ?></label>
                                                    </div>
                                                    <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-8 bookingor-col-xl-7">
                                                        <input type="text" name="staff_phone" value="<?php echo esc_attr($row->staff_phone); ?>" class="form-control align-self-start" id="staff-phone" placeholder="+00 000 000" />
                                                    </div>
                                                </div>
                                                <div class="form-group row align-items-center mb-3">
                                                    <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-4 pd-1">
                                                        <label class="h-l-n"><?php esc_html_e('Email', 'bookingor'); ?></label>
                                                    </div>
                                                    <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-8 bookingor-col-xl-7">
                                                        <input
                                                            type="email"
                                                            name="staff_email"
                                                            value="<?php echo esc_attr($row->staff_email); ?>"
                                                            class="form-control align-self-start"
                                                            id="staff-email"
                                                            placeholder="me@gmail.com"
                                                            required />
                                                    </div>
                                                </div>
                                                <div class="form-group row align-items-top mb-4">
                                                    <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-4 pd-1">
                                                        <label class="h-l-n"><?php esc_html_e('Assign Service', 'bookingor'); ?></label>
                                                    </div>
                                                    <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-8 bookingor-col-xl-7">
                                                        <div class="form-control-select">
                                                            <select class="form-control staff-assign-data-edit" name="assign_services_in_staff[]" id="staff-get-service" multiple>
                                                                <?php foreach (
                                                                    BK_NGOR_serviceController::bp_view_service() as $key =>
                                                                    $rows
                                                                ) { ?>
                                                                    <option <?php foreach (BK_NGOR_staffController::bp_get_staff_data()->staffAssign as $key => $values) {
                                                                                echo $values->service_get_id === $rows->service_id ? 'selected' : '';
                                                                            } ?> data-service-id="<?php echo esc_attr($rows->service_id); ?>">
                                                                        <?php echo esc_html($rows->service_name); ?></option>
                                                                <?php } ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-group row align-items-top mb-4">
                                                    <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-4 pd-1">
                                                        <label class="h-l-n"><?php esc_html_e('Location', 'bookingor'); ?></label>
                                                    </div>
                                                    <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-8 bookingor-col-xl-7">
                                                        <div class="form-control-select">
                                                            <select class="form-control location-assign-data-edit" name="service_assign_location_updated[]" id="staff-get-location-update" multiple>
                                                                <?php
                                                                foreach (
                                                                    BK_NGOR_locationController::bp_get_location_view() as $key =>
                                                                    $rows
                                                                ) { ?>
                                                                    <option <?php foreach (BK_NGOR_staffController::bp_get_staff_data()->staffLocation as $key => $values) {
                                                                                echo $values->location_get_id === $rows->location_id ? 'selected' : '';
                                                                            } ?> data-location-id="<?php echo esc_attr($rows->location_id);                                                                                                                                                                                     ?>">
                                                                        <?php echo esc_html($rows->location_address); ?>
                                                                    </option>
                                                                <?php } ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-6">
                                                <div class="form-group bookingor-column align-items-center">
                                                    <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-12">
                                                        <label class="h-l-n"><?php esc_html_e('Add Staff Image', 'bookingor'); ?></label>
                                                    </div>
                                                    <?php foreach (BK_NGOR_staffController::bp_get_staff_data()->staffData as $key => $value) { ?>
                                                        <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12">
                                                            <div class="bookingor-c-set">
                                                                <div class="bookingor-circle">
                                                                    <?php if ($value->staff_icon) { ?>
                                                                        <img id="bkinz-staff-img-update" class="bp-icons del-icon" src="<?php echo esc_attr(wp_get_attachment_url($value->staff_icon)); ?>" alt="" />
                                                                    <?php } else { ?>
                                                                        <div>
                                                                            <img id="bkinz-staff-img-update" width="150" height="150" src="" class="bp-icons del-icon" data-avatar="<?php echo esc_attr($value->staff_first_name . ' ' . $value->staff_last_name); ?>" alt="" />
                                                                        </div>
                                                                    <?php } ?>
                                                                    <input type="hidden" name="staff_image" id="staff-image-id" class="check_validation" value="<?php echo esc_attr($value->staff_icon); ?>" />
                                                                </div>
                                                                <div class="p-image">
                                                                    <button type="button" class="bookingor-btn bookingor-btn-primary" id="staff-image"><?php esc_html_e('Upload', 'bookingor'); ?></button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    <?php } ?>
                                                    <?php if (is_plugin_active("bookingor-google-calendar/bookingor-google-calendar.php")) {  ?>
                                                        <?php if (empty($value->google_access_token)) { ?>
                                                            <div id="google-signed-in">
                                                                <div
                                                                    id="google-sign-in-button"
                                                                    data-button="<?php echo esc_attr(get_option('bookingor_settings_google_calendar_active')); ?>"
                                                                    data-staff-id="<?php echo esc_attr($value->staff_id); ?>">
                                                                    <input type="hidden" name="staff_google_id" value="<?php echo esc_attr($value->staff_id); ?>" />
                                                                </div>
                                                            </div>
                                                        <?php } else { ?>
                                                            <button type="button" data-staff-id="<?php echo esc_attr($value->staff_id); ?>" id="google-signed-out" class="bookingor-btn bookingor-g-signout">
                                                                <div id="google-sign-out-button" data-button="">
                                                                    <?php esc_html_e('Signout from Google', 'bookingor'); ?>
                                                                </div>
                                                            </button>
                                                    <?php }
                                                    }                     ?>
                                                </div>
                                                <div class="form-group row align-items-center mb-3 mt-3 bookingor-required-license">
                                                    <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4 bookingor-col-lg-3 bookingor-col-xl-3 pd-1">
                                                        <label class="h-l-n"><?php esc_html_e('Tag Line', 'bookingor'); ?></label>
                                                    </div>
                                                    <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-9 bookingor-col-xl-9">
                                                        <input
                                                            type="text"
                                                            name="staff_tag_line"
                                                            class="form-control align-self-start"
                                                            id="staff-tag-line"
                                                            placeholder="Software Developer , Doctor , Staff"
                                                            value="" />
                                                    </div>
                                                </div>
                                                <div class="form-group row align-items-center mb-3 bookingor-required-license">
                                                    <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4 bookingor-col-lg-3 bookingor-col-xl-3 pd-1">
                                                        <label class="h-l-n"><?php esc_html_e('About', 'bookingor'); ?></label>
                                                    </div>
                                                    <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-9 bookingor-col-xl-9">
                                                        <textarea name="bookingor_staff_about" class="form-control w-100"></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane" id="weekly-time" role="tabpanel" aria-labelledby="weekly-time-tab">
                                <div class="card bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-12 bookingor-col-xl-12">
                                    <div class="card-header mt-0 p-4">
                                        <h3><?php esc_html_e('Working Hour Schedule', 'bookingor'); ?></h3>

                                    </div>
                                    <div>
                                        <div class="wek-sh bookingor-required-license">
                                            <div class="row">
                                                <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12 set-p">
                                                    <div class="row">
                                                        <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-2 g-0">
                                                            <label class="h-l-n"><?php esc_html_e('Monday', 'bookingor'); ?></label>
                                                        </div>
                                                        <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-9 bookingor-col-xl-7 staff-week-day" data-day="Monday">
                                                            <div class="myday align-items-center g-0">
                                                                <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12">
                                                                    <div class="bookingor-flex">
                                                                        <div class="wkly-time">
                                                                            <input class="form-control time day-start" data-time="" value="<?php echo esc_attr($json[0]->Monday === 1 ? '12:00 AM' : Glue_add_on::weekly_time($json[0]->Monday[0])); ?>" type="text" />
                                                                        </div>
                                                                        <span class="time-space">—</span>
                                                                        <div class="wkly-time">
                                                                            <input class="form-control time day-end" data-time="" value="<?php echo esc_attr($json[0]->Monday === 1 ? '12:00 AM' : Glue_add_on::weekly_time($json[0]->Monday[1])); ?>" type="text" />
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12 bookingor-flex">
                                                                    <div class="row">
                                                                        <div class="bookingor-col-12 g-0">
                                                                            <div class="bk-pd"> <a class="adding-b break-time" name="monday_add_break">+ <?php esc_html_e('Add Break Time', 'bookingor'); ?></a>
                                                                            </div>
                                                                        </div>
                                                                        <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12 pr-1">
                                                                            <div class="insert-break"> <?php if (!empty($json[0]->breaks)) {
                                                                                                            foreach ($json[0]->breaks as $key => $value) { ?> <div>
                                                                                            <div class="row add-break align-items-center">
                                                                                                <div class="bookingor-col-10 bookingor-col-xl-8 bookingor-col-lg-8 bookingor-col-sm-12 row g-0">
                                                                                                    <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12">
                                                                                                        <div class="bookingor-flex">
                                                                                                            <div class="wkly-time"> <input class="form-control time break-start" value="<?php echo esc_attr($value[0]); ?>" data-time="<?php echo esc_attr($value[0]); ?>" type="text" /> </div> <span class="time-space">—</span>
                                                                                                            <div class="wkly-time"> <input class="form-control time break-end" value="<?php echo esc_attr($value[1]); ?>" data-time="<?php echo esc_attr($value[1]); ?>" type="text" /> </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="bookingor-col-2"><i class="fa fa-trash remove-break break-delete-i" aria-hidden="true"></i></div>
                                                                                            </div>
                                                                                        </div> <?php }
                                                                                                        }                                                 ?>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="bookingor-col-4 bookingor-col-sm-3 bookingor-col-md-3 bookingor-col-lg-3 bookingor-col-xl-3 pd-tb-1 bookingor-flex">
                                                            <div>
                                                                <label class="switch">
                                                                    <input type="checkbox" name="staff_off_day" tabindex="0" class="removeDay on-days" value="<?php echo esc_attr($json[0]->Monday === 1 ? '1' : '0'); ?>" />
                                                                    <span class="slider round"></span>
                                                                </label>
                                                            </div>
                                                            <div class="switch-txt">
                                                                <span class="switch-text"><?php esc_html_e('Available', 'bookingor'); ?></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12 set-p">
                                                    <div class="row">
                                                        <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-2 g-0">
                                                            <label class="h-l-n"><?php esc_html_e('Tuesday', 'bookingor'); ?></label>
                                                        </div>
                                                        <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-9 bookingor-col-xl-7 staff-week-day" data-day="tuesday">
                                                            <div class="myday align-items-center g-0">
                                                                <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12">
                                                                    <div class="bookingor-flex">
                                                                        <div class="wkly-time">
                                                                            <input class="form-control time day-start" data-time="" value="<?php echo esc_attr($json[1]->tuesday === 1 ? '12:00 AM' : Glue_add_on::weekly_time($json[1]->tuesday[0])); ?>" type="text" />
                                                                        </div>
                                                                        <span class="time-space">—</span>
                                                                        <div class="wkly-time">
                                                                            <input class="form-control time day-end" data-time="" value="<?php echo esc_attr($json[1]->tuesday === 1 ? '12:00 AM' : Glue_add_on::weekly_time($json[1]->tuesday[1])); ?>" type="text" />
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12 bookingor-flex">
                                                                    <div class="row">
                                                                        <div class="bookingor-col-12 g-0">
                                                                            <div class="bk-pd"> <a class="adding-b break-time" name="tues_add_break">+ <?php esc_html_e('Add Break Time', 'bookingor'); ?></a>
                                                                            </div>
                                                                        </div>
                                                                        <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12 pr-1">
                                                                            <div class="insert-break"> <?php if (!empty($json[1]->breaks)) {
                                                                                                            foreach ($json[1]->breaks as $key => $value) { ?> <div>
                                                                                            <div class="row add-break align-items-center">
                                                                                                <div class="bookingor-col-10 bookingor-col-xl-8 bookingor-col-lg-8 bookingor-col-sm-12 row g-0">
                                                                                                    <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12">
                                                                                                        <div class="bookingor-flex">
                                                                                                            <div class="wkly-time"> <input class="form-control time break-start" value="<?php echo esc_attr($value[0]); ?>" data-time="<?php echo esc_attr($value[0]); ?>" type="text" /> </div> <span class="time-space">—</span>
                                                                                                            <div class="wkly-time"> <input class="form-control time break-end" value="<?php echo esc_attr($value[1]); ?>" data-time="<?php echo esc_attr($value[1]); ?>" type="text" /> </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="bookingor-col-2"><i class="fa fa-trash remove-break break-delete-i" aria-hidden="true"></i></div>
                                                                                            </div>
                                                                                        </div> <?php }
                                                                                                        }                                                 ?>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="bookingor-col-4 bookingor-col-sm-3 bookingor-col-md-3 bookingor-col-lg-3 bookingor-col-xl-3 pd-tb-1 bookingor-flex">
                                                            <div>
                                                                <label class="switch">
                                                                    <input type="checkbox" name="staff_off_day" tabindex="0" class="removeDay on-days" value="<?php echo esc_attr($json[1]->tuesday === 1 ? '1' : '0'); ?>" />
                                                                    <span class="slider round"></span>
                                                                </label>
                                                            </div>
                                                            <div class="switch-txt">
                                                                <span class="switch-text"><?php esc_html_e('Available', 'bookingor'); ?></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12 set-p">
                                                    <div class="row">
                                                        <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-2 g-0">
                                                            <label class="h-l-n"><?php esc_html_e('Wednesday', 'bookingor'); ?></label>
                                                        </div>
                                                        <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-9 bookingor-col-xl-7 staff-week-day" data-day="wednesday">
                                                            <div class="myday align-items-center g-0">
                                                                <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12">
                                                                    <div class="bookingor-flex">
                                                                        <div class="wkly-time">
                                                                            <input class="form-control time day-start" data-time="" value="<?php echo esc_attr($json[2]->wednesday === 1 ? '12:00 AM' : Glue_add_on::weekly_time($json[2]->wednesday[0])); ?>" type="text" />
                                                                        </div>
                                                                        <span class="time-space">—</span>
                                                                        <div class="wkly-time">
                                                                            <input class="form-control time day-end" data-time="" value="<?php echo esc_attr($json[2]->wednesday === 1 ? '12:00 AM' : Glue_add_on::weekly_time($json[2]->wednesday[1])); ?>" type="text" />
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12 bookingor-flex">
                                                                    <div class="row">
                                                                        <div class="bookingor-col-12 g-0">
                                                                            <div class="bk-pd"> <a class="adding-b break-time" name="wed_add_break">+ <?php esc_html_e('Add Break Time', 'bookingor'); ?></a>
                                                                            </div>
                                                                        </div>
                                                                        <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12 pr-1">
                                                                            <div class="insert-break"> <?php if (!empty($json[2]->breaks)) {
                                                                                                            foreach ($json[2]->breaks as $key => $value) { ?> <div>
                                                                                            <div class="row add-break align-items-center">
                                                                                                <div class="bookingor-col-10 bookingor-col-xl-8 bookingor-col-lg-8 bookingor-col-sm-12 row g-0">
                                                                                                    <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12">
                                                                                                        <div class="bookingor-flex">
                                                                                                            <div class="wkly-time"> <input class="form-control time break-start" value="<?php echo esc_attr($value[0]); ?>" data-time="<?php echo esc_attr($value[0]); ?>" type="text" /> </div> <span class="time-space">—</span>
                                                                                                            <div class="wkly-time"> <input class="form-control time break-end" value="<?php echo esc_attr($value[1]); ?>" data-time="<?php echo esc_attr($value[1]); ?>" type="text" /> </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="bookingor-col-2"><i class="fa fa-trash remove-break break-delete-i" aria-hidden="true"></i></div>
                                                                                            </div>
                                                                                        </div> <?php }
                                                                                                        }                                                 ?>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="bookingor-col-4 bookingor-col-sm-3 bookingor-col-md-3 bookingor-col-lg-3 bookingor-col-xl-3 pd-tb-1 bookingor-flex">
                                                            <div>
                                                                <label class="switch">
                                                                    <input type="checkbox" name="staff_off_day" tabindex="0" class="removeDay on-days" value="<?php echo esc_attr($json[2]->wednesday === 1 ? '1' : '0'); ?>" />
                                                                    <span class="slider round"></span>
                                                                </label>
                                                            </div>
                                                            <div class="switch-txt">
                                                                <span class="switch-text"><?php esc_html_e('Available', 'bookingor'); ?></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12 set-p">
                                                    <div class="row">
                                                        <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-2 g-0">
                                                            <label class="h-l-n"><?php esc_html_e('Thursday', 'bookingor'); ?></label>
                                                        </div>
                                                        <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-9 bookingor-col-xl-7 staff-week-day" data-day="thursday">
                                                            <div class="myday align-items-center g-0">
                                                                <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12">
                                                                    <div class="bookingor-flex">
                                                                        <div class="wkly-time">
                                                                            <input class="form-control time day-start" data-time="" value="<?php echo esc_attr($json[3]->thursday === 1 ? '12:00 AM' : Glue_add_on::weekly_time($json[3]->thursday[0])); ?>" type="text" />
                                                                        </div>
                                                                        <span class="time-space">—</span>
                                                                        <div class="wkly-time">
                                                                            <input class="form-control time day-end" data-time="" value="<?php echo esc_attr($json[3]->thursday === 1 ? '12:00 AM' : Glue_add_on::weekly_time($json[3]->thursday[1])); ?>" type="text" />
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12 bookingor-flex">
                                                                    <div class="row">
                                                                        <div class="bookingor-col-12 g-0">
                                                                            <div class="bk-pd"> <a class="adding-b break-time" name="monday_add_break">+ <?php esc_html_e('Add Break Time', 'bookingor'); ?></a>
                                                                            </div>
                                                                        </div>
                                                                        <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12 pr-1">
                                                                            <div class="insert-break"> <?php if (!empty($json[3]->breaks)) {
                                                                                                            foreach ($json[3]->breaks as $key => $value) { ?> <div>
                                                                                            <div class="row add-break align-items-center">
                                                                                                <div class="bookingor-col-10 bookingor-col-xl-8 bookingor-col-lg-8 bookingor-col-sm-12 row g-0">
                                                                                                    <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12">
                                                                                                        <div class="bookingor-flex">
                                                                                                            <div class="wkly-time"> <input class="form-control time break-start" value="<?php echo esc_attr($value[0]); ?>" data-time="<?php echo esc_attr($value[0]); ?>" type="text" /> </div> <span class="time-space">—</span>
                                                                                                            <div class="wkly-time"> <input class="form-control time break-end" value="<?php echo esc_attr($value[1]); ?>" data-time="<?php echo esc_attr($value[1]); ?>" type="text" /> </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="bookingor-col-2"><i class="fa fa-trash remove-break break-delete-i" aria-hidden="true"></i></div>
                                                                                            </div>
                                                                                        </div> <?php }
                                                                                                        }                                                 ?>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="bookingor-col-4 bookingor-col-sm-3 bookingor-col-md-3 bookingor-col-lg-3 bookingor-col-xl-3 pd-tb-1 bookingor-flex">
                                                            <div>
                                                                <label class="switch">
                                                                    <input type="checkbox" name="staff_off_day" tabindex="0" class="removeDay on-days" value="<?php echo esc_attr($json[3]->thursday === 1 ? '1' : '0'); ?>" />
                                                                    <span class="slider round"></span>
                                                                </label>
                                                            </div>
                                                            <div class="switch-txt">
                                                                <span class="switch-text"><?php esc_html_e('Available', 'bookingor'); ?></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12 set-p">
                                                    <div class="row">
                                                        <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-2 g-0">
                                                            <label class="h-l-n"><?php esc_html_e('Friday', 'bookingor'); ?></label>
                                                        </div>
                                                        <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-9 bookingor-col-xl-7 staff-week-day" data-day="friday">
                                                            <div class="myday align-items-center g-0">
                                                                <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12">
                                                                    <div class="bookingor-flex">
                                                                        <div class="wkly-time">
                                                                            <input class="form-control time day-start" value="<?php echo esc_attr($json[4]->friday === 1 ? '12:00 AM' : Glue_add_on::weekly_time($json[4]->friday[0])); ?>" type="text" />
                                                                        </div>
                                                                        <span class="time-space">—</span>
                                                                        <div class="wkly-time">
                                                                            <input class="form-control time day-end" value="<?php echo esc_attr($json[4]->friday === 1 ? '12:00 AM' : Glue_add_on::weekly_time($json[4]->friday[1])); ?>" type="text" />
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12 bookingor-flex">
                                                                    <div class="row">
                                                                        <div class="bookingor-col-12 g-0">
                                                                            <div class="bk-pd"> <a class="adding-b break-time" name="monday_add_break">+ <?php esc_html_e('Add Break Time', 'bookingor'); ?></a>
                                                                            </div>
                                                                        </div>
                                                                        <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12 pr-1">
                                                                            <div class="insert-break"> <?php if (!empty($json[4]->breaks)) {
                                                                                                            foreach ($json[4]->breaks as $key => $value) { ?> <div>
                                                                                            <div class="row add-break align-items-center">
                                                                                                <div class="bookingor-col-10 bookingor-col-xl-8 bookingor-col-lg-8 bookingor-col-sm-12 row g-0">
                                                                                                    <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12">
                                                                                                        <div class="bookingor-flex">
                                                                                                            <div class="wkly-time"> <input class="form-control time break-start" value="<?php echo esc_attr($value[0]); ?>" data-time="<?php echo esc_attr($value[0]); ?>" type="text" /> </div> <span class="time-space">—</span>
                                                                                                            <div class="wkly-time"> <input class="form-control time break-end" value="<?php echo esc_attr($value[1]); ?>" data-time="<?php echo esc_attr($value[1]); ?>" type="text" /> </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="bookingor-col-2"><i class="fa fa-trash remove-break break-delete-i" aria-hidden="true"></i></div>
                                                                                            </div>
                                                                                        </div> <?php }
                                                                                                        } ?>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="bookingor-col-4 bookingor-col-sm-3 bookingor-col-md-3 bookingor-col-lg-3 bookingor-col-xl-3 pd-tb-1 bookingor-flex">
                                                            <div>
                                                                <label class="switch">
                                                                    <input type="checkbox" name="staff_off_day" tabindex="0" class="removeDay on-days" value="<?php echo $json[4]->friday === 1 ? '1' : '0'; ?>" />
                                                                    <span class="slider round"></span>
                                                                </label>
                                                            </div>
                                                            <div class="switch-txt">
                                                                <span class="switch-text"><?php esc_html_e('Available', 'bookingor'); ?></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12 set-p">
                                                    <div class="row">
                                                        <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-2 g-0">
                                                            <label class="h-l-n"><?php esc_html_e('Saturday', 'bookingor'); ?></label>
                                                        </div>
                                                        <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-9 bookingor-col-xl-7 staff-week-day" data-day="saturday">
                                                            <div class="myday align-items-center g-0">
                                                                <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12">
                                                                    <div class="bookingor-flex">
                                                                        <div class="wkly-time">
                                                                            <input class="form-control time day-start" data-time="" value="<?php echo esc_attr($json[5]->saturday === 1 ? '12:00 AM' : Glue_add_on::weekly_time($json[5]->saturday[0]));                                             ?>" type="text" />
                                                                        </div>
                                                                        <span class="time-space">—</span>
                                                                        <div class="wkly-time">
                                                                            <input class="form-control time day-end" data-time="" value="<?php echo esc_attr($json[5]->saturday === 1 ? '12:00 AM' : Glue_add_on::weekly_time($json[5]->saturday[1]));                                             ?>" type="text" />
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12 bookingor-flex">
                                                                    <div class="row">
                                                                        <div class="bookingor-col-12 g-0">
                                                                            <div class="bk-pd"> <a class="adding-b break-time" name="monday_add_break">+ <?php esc_html_e('Add Break Time', 'bookingor'); ?></a>
                                                                            </div>
                                                                        </div>
                                                                        <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12 pr-1">
                                                                            <div class="insert-break"> <?php if (!empty($json[5]->breaks)) {
                                                                                                            foreach ($json[5]->breaks as $key => $value) { ?> <div>
                                                                                            <div class="row add-break align-items-center">
                                                                                                <div class="bookingor-col-10 bookingor-col-xl-8 bookingor-col-lg-8 bookingor-col-sm-12 row g-0">
                                                                                                    <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12">
                                                                                                        <div class="bookingor-flex">
                                                                                                            <div class="wkly-time"> <input class="form-control time break-start" value="<?php echo esc_attr($value[0]); ?>" data-time="<?php echo esc_attr($value[0]); ?>" type="text" /> </div> <span class="time-space">—</span>
                                                                                                            <div class="wkly-time"> <input class="form-control time break-end" value="<?php echo esc_attr($value[1]); ?>" data-time="<?php echo esc_attr($value[1]); ?>" type="text" /> </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="bookingor-col-2"><i class="fa fa-trash remove-break break-delete-i" aria-hidden="true"></i></div>
                                                                                            </div>
                                                                                        </div> <?php }
                                                                                                        }                                                 ?>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="bookingor-col-4 bookingor-col-sm-3 bookingor-col-md-3 bookingor-col-lg-3 bookingor-col-xl-3 pd-tb-1 bookingor-flex">
                                                            <div>
                                                                <label class="switch">
                                                                    <input type="checkbox" name="staff_off_day" tabindex="0" class="removeDay on-days" value="<?php echo $json[5]->saturday === 1 ? '1' : '0'; ?>" />
                                                                    <span class="slider round"></span>
                                                                </label>
                                                            </div>
                                                            <div class="switch-txt">
                                                                <span class="switch-text"><?php esc_html_e('Available', 'bookingor'); ?></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12 set-p">
                                                    <div class="row">
                                                        <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-2 g-0">
                                                            <label class="h-l-n"><?php esc_html_e('Sunday', 'bookingor'); ?></label>
                                                        </div>
                                                        <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-9 bookingor-col-xl-7 staff-week-day" data-day="sunday">
                                                            <div class="myday sun align-items-center g-0 row">
                                                                <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12">
                                                                    <div class="bookingor-flex">
                                                                        <div class="wkly-time">
                                                                            <input class="form-control time day-start" data-time="" value="<?php echo esc_attr(date('H:i', strtotime($json[6]->sunday)) ? date('H:i', strtotime($json[6]->sunday)) : date('H:i', strtotime($json[6]->sunday[0]))); ?>" type="text" />
                                                                        </div>
                                                                        <span class="time-space">—</span>
                                                                        <div class="wkly-time">
                                                                            <input class="form-control time day-end" data-time="" value="<?php echo esc_attr(date('H:i', strtotime($json[6]->sunday)) ? date('H:i', strtotime($json[6]->sunday)) : date('H:i', strtotime($json[6]->sunday[1]))); ?>" type="text" />
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12 bookingor-flex">
                                                                    <div class="row">
                                                                        <div class="bookingor-col-12 g-0">
                                                                            <div class="bk-pd"> <a class="adding-b break-time" name="monday_add_break">+ <?php esc_html_e('Add Break Time', 'bookingor'); ?></a>
                                                                            </div>
                                                                        </div>
                                                                        <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12 pr-1">
                                                                            <div class="insert-break"> <?php if (!empty($json[6]->breaks)) {
                                                                                                            foreach ($json[6]->breaks as $key => $value) { ?> <div>
                                                                                            <div class="row add-break align-items-center">
                                                                                                <div class="bookingor-col-10 bookingor-col-xl-8 bookingor-col-lg-8 bookingor-col-sm-12 row g-0">
                                                                                                    <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12">
                                                                                                        <div class="bookingor-flex">
                                                                                                            <div class="wkly-time"> <input class="form-control time break-start" value="<?php echo esc_attr($value[0]); ?>" data-time="<?php echo esc_attr($value[0]); ?>" type="text" /> </div> <span class="time-space">—</span>
                                                                                                            <div class="wkly-time"> <input class="form-control time break-end" value="<?php echo esc_attr($value[1]); ?>" data-time="<?php echo esc_attr($value[1]); ?>" type="text" /> </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="bookingor-col-2"><i class="fa fa-trash remove-break break-delete-i" aria-hidden="true"></i></div>
                                                                                            </div>
                                                                                        </div> <?php }
                                                                                                        }                                                 ?>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="bookingor-col-4 bookingor-col-sm-3 bookingor-col-md-3 bookingor-col-lg-3 bookingor-col-xl-3 pd-tb-1 bookingor-flex">
                                                            <div>
                                                                <label class="switch">
                                                                    <input
                                                                        type="checkbox"
                                                                        name="sun_off"
                                                                        value="<?php echo esc_attr(isset($json[6]) && $json[6]->sunday === 1 ? $json[6]->sunday : '0'); ?>"
                                                                        tabindex="0"
                                                                        class="removeDay off_sunday" />
                                                                    <span class="slider round"></span>
                                                                </label>
                                                            </div>
                                                            <div class="switch-txt">
                                                                <span class="switch-text"><?php esc_html_e('OFF', 'bookingor'); ?></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane" id="special-day" role="tabpanel" aria-labelledby="special-day-tab">
                                <div class="card bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-12 bookingor-col-xl-12">
                                    <div class="card-header mt-0 p-4">
                                        <h3><?php esc_html_e('Special Day', 'bookingor'); ?></h3>
                                    </div>
                                    <div class="card-body">
                                        <div class="update-special-day staff-sp-day">

                                        </div>
                                        <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12 bookingor-required-license">
                                            <a class="bookingor-btn bookingor-btn-primary add-special-day adding-spl-break" id="add-special-day"><?php esc_html_e('Add Special Days', 'bookingor'); ?></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane" id="add-holiday" role="tabpanel" aria-labelledby="add-holiday-tab">
                                <div class="card bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-12 bookingor-col-xl-12">
                                    <div class="card-header mt-0 p-4">
                                        <h3><?php esc_html_e('Holiday', 'bookingor'); ?></h3>
                                    </div>
                                    <div class="card-body bookingor-required-license">

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
    </form>
</div>