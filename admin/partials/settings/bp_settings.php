<?php
// Exit if accessed directly
if (! defined('ABSPATH')) exit; ?>
<form id="bp-settings-save">
    <div class="main bookingor">
        <div class="row">
            <div class="bookingor-col-md-12 main-top justify-content-between align-content-center mt-5 bookingor-d-flex ">
                <div class="bkinz-m-0 p-r up-heading"><?php esc_html_e("Settings", "bookingor"); ?></div>
                <div class="main-top-content bookingor-flex  justify-content-end">
                    <div class="right btn-top">
                        <button type="submit" class="status main-top-buttons btn_blue ml-2"><?php esc_html_e("Save", "bookingor"); ?></button>
                    </div>
                </div>
            </div>
        </div>
        <div class="main-content row">
            <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-3 bookingor-col-xl-2 left-f mb-2">
                <ul class="nav nav-pills bookingor-flex " id="myTab" role="tablist" aria-orientation="vertical">
                    <li class="nav-item" role="presentation">
                        <a class="nav-link active" id="basic-tab" data-bs-toggle="pill" href="#basic" role="tab" aria-controls="basic" aria-selected="true"><?php esc_html_e("Basic", "bookingor"); ?></a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" id="payment-tab" data-bs-toggle="pill" href="#payment" role="tab" aria-controls="payment" aria-selected="false"><?php esc_html_e("Payment", "bookingor"); ?></a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" id="email-setting-tab" data-bs-toggle="pill" href="#email-setting" role="tab" aria-controls="email-setting" aria-selected="false"><?php esc_html_e("Email Settings", "bookingor"); ?></a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" id="integration-tab" data-bs-toggle="pill" href="#integration" role="tab" aria-controls="integration" aria-selected="false"><?php esc_html_e("Integration", "bookingor"); ?></a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" id="role-settings-tab" data-bs-toggle="pill" href="#role-settings" role="tab" aria-controls="role-settings" aria-selected="false"><?php esc_html_e("Role Settings", "bookingor"); ?></a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" id="ui-design-tab" data-bs-toggle="pill" href="#ui-design" role="tab" aria-controls="ui-design" aria-selected="false"><?php esc_html_e("UI Design Settings", "bookingor"); ?></a>
                    </li>
                </ul>
            </div>
            <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-9 bookingor-col-xl-10">
                <div class="tab-content">
                    <div class="tab-pane active" id="basic" role="tabpanel" aria-labelledby="basic-tab">
                        <div class="card bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12">
                            <div class="card-header mt-0 p-4">
                                <h3><?php esc_html_e("Basic Settings", "bookingor"); ?></h3>
                            </div>
                            <div class="card-body p-cards">
                                <div class="two-sides-container">
                                    <div class="bookingor-col-12 bookingor-col-sm-10 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12">
                                        <div class="form-group row align-items-top mb-4 pb-3 bdr-b">
                                            <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4  bookingor-col-lg-4 bookingor-col-xl-3 pd-1">
                                                <label class="h-l-n"><?php esc_html_e("Default Time Slot Increment Length", "bookingor") ?></label>
                                            </div>
                                            <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-8 bookingor-col-xl-8">
                                                <div class="form-control-wrap">
                                                    <div class="input-group">
                                                        <select id="input_time_slot_length" class="form-control required" name="bpro_settings_default_time_slot">
                                                            <?php
                                                            foreach (Glue_add_on::default_slot_increment_settings() as $key => $value_select) {  ?>
                                                                <option value="<?php echo esc_attr($value_select[0]); ?>">
                                                                    <?php echo esc_html(Glue_add_on::convert_duration_to_twenty_four_hours($value_select[0])); ?>
                                                                </option>
                                                            <?php
                                                            } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group row align-items-top mb-3 pb-3 bdr-b">
                                            <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-3 pd-1">
                                                <label class="h-l-n"><?php esc_html_e("Default Appointment Status", "bookingor"); ?></label>
                                            </div>
                                            <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-8">
                                                <div class="form-control-select">
                                                    <select class="form-control" name="bkinz_setting_default_booking_status">
                                                        <option value="approved" <?php echo  get_option('bookingor_settings_default_booking_status') === 'approved' ? 'selected' : ''; ?>><?php esc_html_e("Approved", "bookingor"); ?></option>
                                                        <option value="pending" <?php echo  get_option('bookingor_settings_default_booking_status') === 'pending' ? 'selected' : ''; ?>><?php esc_html_e("Pending", "bookingor"); ?></option>
                                                        <option value="cancel" <?php echo  get_option('bookingor_settings_default_booking_status') === 'cancel' ? 'selected' : ''; ?>><?php esc_html_e("Cancel", "bookingor"); ?></option>
                                                        <option value="rejected" <?php echo  get_option('bookingor_settings_default_booking_status') === 'rejected' ? 'selected' : ''; ?>><?php esc_html_e("Rejected", "bookingor"); ?></option>
                                                        <option value="terminate" <?php echo  get_option('bookingor_settings_default_booking_status') === 'terminate' ? 'selected' : ''; ?>><?php esc_html_e("Terminate", "bookingor"); ?></option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group row align-items-top mb-3 pb-3 bdr-b">
                                            <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-3 pd-1">
                                                <label class="h-l-n"><?php esc_html_e("Set Weekly Time Sheet", "bookingor"); ?></label>
                                            </div>
                                            <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-8">
                                                <div class="form-control-select">
                                                    <select class="form-control" name="bookingor_setting_set_default_time_sheet">
                                                        <option value="business-time-sheet" <?php echo  get_option('bookingor_settings_default_time_sheet') === 'business-time-sheet' ? 'selected' : ''; ?>><?php esc_html_e("Business Hours", "bookingor"); ?></option>

                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="bookingor-col-12 bookingor-col-sm-10 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12">
                                        <div class="form-group row align-items-top mb-3 pb-3 bdr-b">
                                            <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-3 pd-1">
                                                <label class="h-l-n"><?php esc_html_e("Duration Conversion", "bookingor"); ?></label>
                                            </div>
                                            <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-8 bookingor-col-xl-4">
                                                <div class="form-control-select">
                                                    <select class="form-control" name="settings_duration_convert">
                                                        <option value="minutes-to-hours" <?php echo  get_option('bookingor_settings_convert_duration') === 'minutes-to-hours' ? 'selected' : ''; ?>><?php esc_html_e("Convert Duration (eg. Minutes to Hours)", "bookingor"); ?></option>
                                                        <option value="minutes-equal-minutes" <?php echo  get_option('bookingor_settings_convert_duration') === 'minutes-equal-minutes' ? 'selected' : ''; ?>><?php esc_html_e("Do not Convert Duration", "bookingor"); ?></option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group row align-items-top mb-3 pb-3 bdr-b">
                                            <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-3 pd-1">
                                                <label class="h-l-n"><?php esc_html_e("Date Format", "bookingor"); ?></label>
                                            </div>
                                            <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-8 bookingor-col-xl-4">
                                                <div class="form-control-select">
                                                    <select class="form-control" name="bkinz_setting_date_format">
                                                        <option value="m-d-Y" <?php echo  get_option('bookingor_date_format') === 'm-d-Y' ? 'selected' : ''; ?>>mm-dd-yyyy</option>
                                                        <option value="d-m-Y" <?php echo  get_option('bookingor_date_format') === 'd-m-Y' ? 'selected' : ''; ?>>dd-mm-yyyy</option>
                                                        <option value="Y-m-d" <?php echo  get_option('bookingor_date_format') === 'Y-m-d' ? 'selected' : ''; ?>>yyyy-mm-dd</option>
                                                        <option value="m/d/Y" <?php echo  get_option('bookingor_date_format') === 'm/d/Y' ? 'selected' : ''; ?>>mm/dd/yyyy</option>
                                                        <option value="d/m/Y" <?php echo  get_option('bookingor_date_format') === 'd/m/Y' ? 'selected' : ''; ?>>dd/mm/yyyy</option>
                                                        <option value="Y/d/m" <?php echo  get_option('bookingor_date_format') === 'Y/d/m' ? 'selected' : ''; ?>>yyyy/dd/mm</option>
                                                        <option value="M j, Y" <?php echo  get_option('bookingor_date_format') === 'M j, Y' ? 'selected' : ''; ?>><?php esc_html_e("Mon, Date, Year (short Dae)", "bookingor"); ?></option>
                                                        <option value="F j, Y" <?php echo  get_option('bookingor_date_format') === 'F j, Y' ? 'selected' : ''; ?>><?php esc_html_e("Week Month Date, Year (Long Date)", "bookingor"); ?></option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group row align-items-top mb-3 pb-3 bdr-b">
                                            <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-3 pd-1">
                                                <label class="h-l-n"><?php esc_html_e("Time Format", "bookingor"); ?></label>
                                            </div>
                                            <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-8 bookingor-col-xl-4">
                                                <div class="form-control-select">
                                                    <select class="form-control" name="bkinz_setting_time_format">
                                                        <option value="g:i a" <?php echo  get_option('bookingor_time_format') === 'g:i a' ? 'selected' : ''; ?>>12 <?php esc_html_e("Hour", "bookingor"); ?></option>
                                                        <option value="H:i:s" <?php echo  get_option('bookingor_time_format') === 'H:i:s' ? 'selected' : ''; ?>>24 <?php esc_html_e("Hour", "bookingor"); ?></option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane" id="payment" role="tabpanel" aria-labelledby="payment-tab">
                        <div class="card bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-12 bookingor-col-xl-12">
                            <div class="card-header mt-0 p-4">
                                <h3><?php esc_html_e("Payment", "bookingor"); ?></h3>
                            </div>
                            <div class="card-body p-cards">
                                <div class="two-sides-container">
                                    <div class="bookingor-col-12 bookingor-col-sm-10 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12">
                                        <h5><?php esc_html_e("Payment Settings", "bookingor"); ?></h5>
                                        <div class="bookingor-col-12 bookingor-col-sm-10 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12">
                                            <div class="row">
                                                <div class="form-group  bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-6 bookingor-col-xl-6 align-items-top mb-4">
                                                    <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-4 pd-1">
                                                        <label class="h-l-n"><?php esc_html_e("Currency", "bookingor"); ?></label>
                                                    </div>
                                                    <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-8 bookingor-col-xl-8">
                                                        <div class="form-control-select">
                                                            <select class="form-control currency-select2" id="setting-country-currency" name="settings_country_currency">
                                                                <?php foreach (settingsController::Currency_lists() as $code => $currency) {
                                                                    $selected = get_option('bookingor_settings_country_currency') === $code ? 'selected' : '';
                                                                ?>
                                                                    <option <?php echo esc_attr($selected); ?> data-symbol="<?php echo esc_attr($currency['symbol']) ?>" value="<?php echo esc_attr($code) ?>">
                                                                        <?php echo esc_html($currency['name']) ?>(<?php echo esc_html($code); ?>)</option>
                                                                <?php } ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-group  bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-6 bookingor-col-xl-6 align-items-top mb-4">
                                                    <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-4 bookingor-col-lg-12 bookingor-col-xl-12 pd-1">
                                                        <label class="h-l-n"><?php esc_html_e("Currency Symbol", "bookingor"); ?></label>
                                                    </div>
                                                    <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-8 bookingor-col-xl-8">
                                                        <div class="form-control-select">
                                                            <input type="text" name="bpro_settings_Country_price_symobl" id="setting-country-symbol" value="<?php echo esc_attr(get_option('bookingor_settings_currency_symbol') ? get_option('bookingor_settings_currency_symbol') : '$'); ?>">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="bookingor-col-12 bookingor-col-sm-10 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12">
                                            <div class="row">
                                                <div class="form-group  bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-6 bookingor-col-xl-6 align-items-top mb-4">
                                                    <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-4 bookingor-col-lg-12 bookingor-col-xl-12 pd-1">
                                                        <label class="h-l-n"><?php esc_html_e("Currency Format", "bookingor"); ?></label>
                                                    </div>
                                                    <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-8 bookingor-col-xl-8">
                                                        <div class="form-control-select">
                                                            <select class="form-control" name="bkinz_setting_currency_position">
                                                                <option value="cur-poz-strt-no-sp" <?php echo esc_attr(get_option('bookingor_bookingor_currency_position_change') === 'cur-poz-strt-no-sp' ? 'selected' : ''); ?>><?php echo esc_html(get_option('bookingor_settings_currency_symbol')); ?>100</option>
                                                                <option value="cur-poz-end-no-sp" <?php echo  esc_attr(get_option('bookingor_bookingor_currency_position_change') === 'cur-poz-end-no-sp' ? 'selected' : ''); ?>>100<?php echo esc_html(get_option('bookingor_settings_currency_symbol')); ?></option>
                                                                <option value="cur-poz-strt-w-sp" <?php echo  esc_attr(get_option('bookingor_bookingor_currency_position_change') === 'cur-poz-strt-w-sp' ? 'selected' : ''); ?>><?php echo esc_html(get_option('bookingor_settings_currency_symbol')); ?> 100</option>
                                                                <option value="cur-poz-end-w-sp" <?php echo   esc_attr(get_option('bookingor_bookingor_currency_position_change') === 'cur-poz-end-w-sp' ? 'selected' : ''); ?>>100 <?php echo esc_html(get_option('bookingor_settings_currency_symbol')); ?></option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-group  bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-6 bookingor-col-xl-6 align-items-top mb-4">
                                                    <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-8 pd-1">
                                                        <label class="h-l-n"><?php esc_html_e("Currency Decimal", "bookingor"); ?></label>
                                                    </div>
                                                    <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-8 bookingor-col-xl-8">
                                                        <div class="form-control-select">
                                                            <select class="form-control" name="bkinz_setting_currency_decimal">
                                                                <option value="0" <?php echo esc_attr(get_option('bookingor_currency_decimal_point') === '0' ? 'selected' : ''); ?>>00</option>
                                                                <option value="1" <?php echo esc_attr(get_option('bookingor_currency_decimal_point') === '1' ? 'selected' : ''); ?>>00.0</option>
                                                                <option value="2" <?php echo esc_attr(get_option('bookingor_currency_decimal_point') === '2' ? 'selected' : ''); ?>>00.00</option>
                                                                <option value="3" <?php echo esc_attr(get_option('bookingor_currency_decimal_point') === '3' ? 'selected' : ''); ?>>00.000</option>
                                                                <option value="4" <?php echo esc_attr(get_option('bookingor_currency_decimal_point') === '4' ? 'selected' : ''); ?>>00.0000</option>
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
                    <div class="tab-pane" id="email-setting" role="tabpanel" aria-labelledby="email-setting-tab">
                        <div class="card bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12">
                            <div class="card-header mt-0 p-4">
                                <h3><?php esc_html_e("Email", "bookingor"); ?></h3>
                            </div>
                            <div class="card-body p-cards">
                                <div class="two-sides-container">
                                    <div class="bookingor-col-12 bookingor-col-sm-10 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12">
                                        <div class="form-group row align-items-top mb-4">
                                            <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4  bookingor-col-lg-4 bookingor-col-xl-4 pd-1">
                                                <label class="h-l-n"><?php esc_html_e("Email Setup", "bookingor"); ?></label>
                                            </div>
                                            <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-8 bookingor-col-xl-8">
                                                <div class="form-control-wrap">
                                                    <div class="input-group">
                                                        <select id="settings-email-setup" class="form-control required" name="settings_email_type">
                                                            <?php
                                                            foreach (Glue_add_on::$email_type as $key => $value) { ?>
                                                                <option id="<?php echo esc_attr($key); ?>" value="<?php echo esc_attr($key); ?>" <?php echo esc_attr((get_option('bookingor_settings_email_type') === $key) ? 'selected' : ''); ?>><?php echo esc_html($value); ?></option>
                                                            <?php }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div id="email-wordpress">
                                            <div class="form-group row align-items-top mb-4">
                                                <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4  bookingor-col-lg-4 bookingor-col-xl-4 pd-1">
                                                    <label class="h-l-n"><?php esc_html_e("Sender Email", "bookingor"); ?></label>
                                                </div>
                                                <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-8 bookingor-col-xl-8">
                                                    <div class="form-control-wrap">
                                                        <div class="input-group">
                                                            <input class="form-control" name="bkinz_setting_wp_sender_email" value="<?php echo esc_attr((get_option('bookingor_settings_wp_email_sender') !== '') ? get_option('bookingor_settings_wp_email_sender') :  get_option("admin_email")); ?>" type="email">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group row align-items-top mb-4">
                                                <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4  bookingor-col-lg-4 bookingor-col-xl-4 pd-1">
                                                    <label class="h-l-n"><?php esc_html_e("Sender Name", "bookingor"); ?></label>
                                                </div>
                                                <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-8 bookingor-col-xl-8">
                                                    <div class="form-control-wrap">
                                                        <div class="input-group">
                                                            <input class="form-control" name="bkinz_setting_wp_email_sender_name" value="<?php echo esc_attr((get_option('bookingor_settings_wp_sender_name') !== '') ? get_option('bookingor_settings_wp_sender_name') :  get_option("blogname")); ?>" type="text">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <button class="bookingor-btn bookingor-btn-primary test-setting-emails" data-email="test-wp-mail"><?php esc_html_e("Test Email Wp Mail", "bookingor"); ?></button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane" id="integration" role="tabpanel" aria-labelledby="integration-tab">
                        <div class="card bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12">
                            <div class="card-header mt-0 p-4">
                                <h3><?php esc_html_e("Integrations", "bookingor"); ?></h3>
                            </div>
                            <div class="bookingor card-body p-cards">
                                <div class="bookingor-col-12 bookingor-col-sm-10 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12">
                                    <div>
                                        <div>
                                            <ul class="nav n-resp nav-pills n-links" id="setting-integrations-tabs" role="tablist">
                                                <li class="nav-item" role="presentation">
                                                    <a class="ank-links" id="paypal-tab" data-bs-toggle="pill" role="tab" aria-controls="paypal" aria-selected="true" href="#paypal" class="ank-links active-ank"><?php esc_html_e("PayPal", "bookingor"); ?></a>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <a class="ank-links" id="stripe-integration-tab" data-bs-toggle="pill" role="tab" aria-controls="stripe-integration" aria-selected="false" href="#stripe-integration" class="ank-links"><?php esc_html_e("Stripe", "bookingor"); ?></a>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <a class="ank-links" id="google-calendar-tab" data-bs-toggle="pill" role="tab" aria-controls="google-calendar" aria-selected="false" href="#google-calendar" class="ank-links"><?php esc_html_e("Google Calender", "bookingor"); ?></a>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <a class="ank-links" id="pills-zoom-tab" data-bs-toggle="pill" role="tab" aria-controls="pills-zoom" aria-selected="false" href="#zoom" class="ank-links"><?php esc_html_e("Zoom", "bookingor"); ?></a>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <a class="ank-links" id="google-maps-tab" data-bs-toggle="pill" role="tab" aria-controls="google-maps" aria-selected="false" href="#google-maps" class="ank-links"><?php esc_html_e("Google Maps", "bookingor"); ?></a>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <a class="ank-links" id="woocommerce-payment-tab" data-bs-toggle="pill" role="tab" aria-controls="woocommerce-payment" aria-selected="false" href="#woocommerce-payment" class="ank-links"><?php esc_html_e("woocommerce", "bookingor"); ?></a>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="tab-content all-tabs">
                                            <div class="tab-pane fade show bookingor-required-license" id="paypal" role="tabpanel" aria-labelledby="paypal-tab">
                                                <div class="bookingor-col-xl-6 bookingor-col-lg-6 bookingor-col-md-12 bookingor-col-sm-12 bookingor-col-12" id="paypal-sandbox-api">
                                                    <div class="main-bd">
                                                        <div class="h-ct">
                                                            <div class="inte-inner-h">
                                                                <div>
                                                                    <h6><?php esc_html_e("Paypal Stand box API", "bookingor"); ?></h6>
                                                                </div>
                                                                <div class="service-tier-toggle">
                                                                    <label class="switch">
                                                                        <input type="checkbox" name="payment_paypal_active" tabindex="0" id="paypal-toggle">
                                                                        <span class="slider round"></span>
                                                                    </label>
                                                                    <span class="switch-text"><?php esc_html_e("Disabled", "bookingor"); ?></span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="dis-yes" id="setting-paypal-sandbox-active">
                                                            <div class="form-group row align-items-center mb-2 mt-2">
                                                                <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4  bookingor-col-lg-4 bookingor-col-xl-4 pd-1">
                                                                    <label class="h-l-n"><?php esc_html_e("Paypal Public Key", "bookingor"); ?></label>
                                                                </div>
                                                                <div class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-7">
                                                                    <input type="text" class="form-control align-self-start" id="payment-paypal-public-key">
                                                                </div>
                                                            </div>
                                                            <div class="form-group row align-items-center mb-2">
                                                                <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4  bookingor-col-lg-4 bookingor-col-xl-4 pd-1">
                                                                    <label class="h-l-n"><?php esc_html_e("Paypal Secret Key", "bookingor"); ?></label>
                                                                </div>
                                                                <div class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-7">
                                                                    <input type="text" class="form-control align-self-start" id="payment-paypal-client-secret">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="bookingor-col-xl-6 bookingor-col-lg-6 bookingor-col-md-12 bookingor-col-sm-12 bookingor-col-12" id="paypal-live-api">
                                                    <div class="main-bd">
                                                        <div class="h-ct">
                                                            <div class="inte-inner-h">
                                                                <div>
                                                                    <h6><?php esc_html_e("Paypal Live API", "bookingor"); ?></h6>
                                                                </div>
                                                                <div class="service-tier-toggle">
                                                                    <label class="switch">
                                                                        <input type="checkbox" id="paypal-live-toggle">
                                                                        <span class="slider round"></span>
                                                                    </label>
                                                                    <span class="switch-text"><?php esc_html_e("Disabled", "bookingor"); ?></span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="dis-yes" id="setting-paypal-live-active">
                                                            <div class="form-group row align-items-center mb-2 mt-2">
                                                                <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4  bookingor-col-lg-4 bookingor-col-xl-4 pd-1">
                                                                    <label class="h-l-n"><?php esc_html_e("Paypal Public Key", "bookingor"); ?></label>
                                                                </div>
                                                                <div class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-7">
                                                                    <input type="text" class="form-control align-self-start" id="payment-paypal-live-public-key">
                                                                </div>
                                                            </div>
                                                            <div class="form-group row align-items-center mb-2">
                                                                <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4  bookingor-col-lg-4 bookingor-col-xl-4 pd-1">
                                                                    <label class="h-l-n"><?php esc_html_e("Paypal Secret Key", "bookingor"); ?></label>
                                                                </div>
                                                                <div class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-7">
                                                                    <input type="text" class="form-control align-self-start" id="payment-paypal-live-client-secret">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tab-pane fade bookingor-required-license" id="stripe-integration" role="tabpanel" aria-labelledby="stripe-integration-tab">
                                                <div class="bookingor-col-xl-6 bookingor-col-lg-6 bookingor-col-md-12 bookingor-col-sm-12 bookingor-col-12" id="strip-sandbox-api">
                                                    <div class="main-bd">
                                                        <div class="h-ct">
                                                            <div class="inte-inner-h">
                                                                <div>
                                                                    <h6><?php esc_html_e("Stripe Stand box API", "bookingor"); ?></h6>
                                                                </div>
                                                                <div class="service-tier-toggle">
                                                                    <label class="switch">
                                                                        <input type="checkbox" name="payment_stripe_sandbox" tabindex="0" id="stripe-toggle">
                                                                        <span class="slider round"></span>
                                                                    </label>
                                                                    <span class="switch-text"><?php esc_html_e("Disabled", "bookingor"); ?></span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="dis-yes" id="setting-stripe-sandbox-active">
                                                            <div class="form-group row align-items-center mb-2 mt-2">
                                                                <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4  bookingor-col-lg-4 bookingor-col-xl-4 pd-1">
                                                                    <label class="h-l-n"><?php esc_html_e("Stripe Public Key", "bookingor"); ?></label>
                                                                </div>
                                                                <div class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-7">
                                                                    <input type="text" class="form-control align-self-start" id="payment-stripe-public-key" name="payment_stripe_sandbox_public_key" placeholder="Add Public Key">
                                                                </div>
                                                            </div>
                                                            <div class="form-group row align-items-center mb-2">
                                                                <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4  bookingor-col-lg-4 bookingor-col-xl-4 pd-1">
                                                                    <label class="h-l-n"><?php esc_html_e("Stripe Secret Key", "bookingor"); ?></label>
                                                                </div>
                                                                <div class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-7">
                                                                    <input type="text" class="form-control align-self-start" id="payment-stripe-client-secret" name="payment_stripe_sandbox_secret_key" placeholder="Add Secret Key">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="bookingor-col-xl-6 bookingor-col-lg-6 bookingor-col-md-12 bookingor-col-sm-12 bookingor-col-12" id="strip-live-api">
                                                    <div class="main-bd">
                                                        <div class="h-ct">
                                                            <div class="inte-inner-h">
                                                                <div>
                                                                    <h6><?php esc_html_e("Stripe Live API", "bookingor"); ?></h6>
                                                                </div>
                                                                <div class="service-tier-toggle">
                                                                    <label class="switch">
                                                                        <input type="checkbox" name="payment_stripe_active" tabindex="0" value="<?php echo esc_attr(get_option('bookingor_settings_stripe_active')); ?>" id="stripe-live-toggle">
                                                                        <span class="slider round"></span>
                                                                    </label>
                                                                    <span class="switch-text"><?php esc_html_e("Disabled", "bookingor"); ?></span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="dis-yes" id="setting-stripe-live-active">
                                                            <div class="form-group row align-items-center mb-2 mt-2">
                                                                <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4  bookingor-col-lg-4 bookingor-col-xl-4 pd-1">
                                                                    <label class="h-l-n"><?php esc_html_e("Stripe Public Key", "bookingor"); ?></label>
                                                                </div>
                                                                <div class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-7">
                                                                    <input type="text" class="form-control align-self-start" id="payment-stripe-live-public-key" name="payment_stripe_live_public_key" placeholder="Add Public Key">
                                                                </div>
                                                            </div>
                                                            <div class="form-group row align-items-center mb-2">
                                                                <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4  bookingor-col-lg-4 bookingor-col-xl-4 pd-1">
                                                                    <label class="h-l-n"><?php esc_html_e("Stripe Secret Key", "bookingor"); ?></label>
                                                                </div>
                                                                <div class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-7">
                                                                    <input type="text" class="form-control align-self-start" id="payment-stripe-live-client-secret" name="payment_stripe_live_secret_key" placeholder="Add Secret Key">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tab-pane fade bookingor-required-license" id="google-calendar" role="tabpanel" aria-labelledby="google-calendar-tab">
                                                <div class="row">
                                                    <div class="bookingor-col-xl-12 bookingor-col-lg-12 bookingor-col-md-12 bookingor-col-sm-12 bookingor-col-12" id="google-api">
                                                        <div class="main-bd">
                                                            <div class="h-ct">
                                                                <div class="inte-inner-h">
                                                                    <div>
                                                                        <h6><?php esc_html_e("Google Calendar API", "bookingor"); ?></h6>
                                                                    </div>
                                                                    <div class="service-tier-toggle">
                                                                        <label class="switch">
                                                                            <input type="checkbox" name="google_calendar_active" tabindex="0" value="<?php echo esc_attr(get_option('bookingor_settings_google_calendar_active')); ?>" id="google-calendar-toggle">
                                                                            <span class="slider round"></span>
                                                                        </label>
                                                                        <span class="switch-text"><?php esc_html_e("Disabled", "bookingor"); ?></span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="dis-yes" id="setting-google-active">
                                                                <div class="form-group row align-items-center mb-2 mt-2">
                                                                    <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4  bookingor-col-lg-4 bookingor-col-xl-4 pd-1">
                                                                        <label class="h-l-n"><?php esc_html_e("Client ID", "bookingor"); ?></label>
                                                                    </div>
                                                                    <div class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-7">
                                                                        <input type="text" class="form-control align-self-start" id="google-calendar-client-id" name="google_calendar_client_id" placeholder="Add Public Key" value="<?php echo esc_attr(get_option('bookingor_settings_google_calendar_client_id')); ?>">
                                                                    </div>
                                                                </div>
                                                                <div class="form-group row align-items-center mb-2">
                                                                    <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4  bookingor-col-lg-4 bookingor-col-xl-4 pd-1">
                                                                        <label class="h-l-n"><?php esc_html_e("Client Secret Key", "bookingor"); ?></label>
                                                                    </div>
                                                                    <div class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-7">
                                                                        <input type="text" class="form-control align-self-start" id="google-calendar-client-secret" name="google_calendar_client_secret" placeholder="Add Secret Key" value="<?php echo esc_attr(get_option('bookingor_settings_google_calendar_client_secret')); ?>">
                                                                    </div>
                                                                </div>
                                                                <div class="form-group row align-items-center mb-2">
                                                                    <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4  bookingor-col-lg-4 bookingor-col-xl-4 pd-1">
                                                                        <label class="h-l-n"><?php esc_html_e("Redirect URI", "bookingor"); ?></label>
                                                                    </div>
                                                                    <div class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-7">
                                                                        <input type="text" class="form-control align-self-start" id="google-calendar-redirect-uri" name="google_calendar_redirect_uri" placeholder="URL" value="<?php echo esc_attr(get_option('bookingor_settings_google_calendar_redirect_uri')); ?>">
                                                                    </div>
                                                                </div>
                                                                <div class="form-group row align-items-center mb-2">
                                                                    <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4  bookingor-col-lg-4 bookingor-col-xl-4 pd-1">
                                                                        <label class="h-l-n"><?php esc_html_e("Enable Google Meet", "bookingor"); ?></label>
                                                                    </div>
                                                                    <div class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-7">
                                                                        <div class="service-tier-toggle">
                                                                            <label class="switch">
                                                                                <input type="checkbox" name="google_meet_active" tabindex="0" value="<?php echo esc_attr(get_option('bookingor_settings_google_meet_active')); ?>" id="google-meet-toggle">
                                                                                <span class="slider round"></span>
                                                                            </label>
                                                                            <span class="switch-text"><?php esc_html_e("Disabled", "bookingor"); ?></span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="form-group row align-items-center mb-2">
                                                                    <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4  bookingor-col-lg-4 bookingor-col-xl-4 pd-1">
                                                                        <label class="h-l-n"><?php esc_html_e("Add Attendee to Google Calendar", "bookingor"); ?></label>
                                                                    </div>
                                                                    <div class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-7">
                                                                        <div class="service-tier-toggle">
                                                                            <label class="switch">
                                                                                <input type="checkbox" tabindex="0" value="<?php echo esc_attr(get_option('')); ?>" id="google-attendee-toggle">
                                                                                <span class="slider round"></span>
                                                                            </label>
                                                                            <span class="switch-text"><?php esc_html_e("Disabled", "bookingor"); ?></span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="form-group row align-items-center mb-2">
                                                                    <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4  bookingor-col-lg-4 bookingor-col-xl-4 pd-1">
                                                                        <label class="h-l-n"><?php esc_html_e("Customer view other Attendees", "bookingor"); ?></label>
                                                                    </div>
                                                                    <div class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-7">
                                                                        <div class="service-tier-toggle">
                                                                            <label class="switch">
                                                                                <input type="checkbox" tabindex="0" value="<?php echo esc_attr(get_option('')); ?>" id="customer-attendee-toggle">
                                                                                <span class="slider round"></span>
                                                                            </label>
                                                                            <span class="switch-text"><?php esc_html_e("Disabled", "bookingor"); ?></span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="bookingor-col-xl-12 bookingor-col-lg-12 bookingor-col-md-12 bookingor-col-sm-12 bookingor-col-12">
                                                                    <div class="main-bd">
                                                                        <div class="h-ct">
                                                                            <div class="inte-inner-h">
                                                                                <div>
                                                                                    <h6><?php esc_html_e("Google Calender Preview Setting", "bookingor"); ?></h6>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="row">
                                                                            <div class="bookingor-col-xl-9 bookingor-col-lg-9 bookingor-col-md-12 bookingor-col-sm-12 bookingor-col-12">
                                                                                <div id="setting-google-calendar-active">
                                                                                    <div class="form-group row align-items-center mb-2 mt-2">
                                                                                        <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4  bookingor-col-lg-4 bookingor-col-xl-4 pd-1">
                                                                                            <label class="h-l-n"><?php esc_html_e("Title", "bookingor"); ?></label>
                                                                                        </div>
                                                                                        <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-8 bookingor-col-xl-8">
                                                                                            <input type="text" class="form-control align-self-start" id="google-calendar-event-title" name="google_calendar_event_title" placeholder="Title" value="<?php echo esc_attr(get_option('bookingor_settings_google_calendar_event_title')); ?>">
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="form-group row align-items-center mb-2">
                                                                                        <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4  bookingor-col-lg-4 bookingor-col-xl-4 pd-1">
                                                                                            <label class="h-l-n"><?php esc_html_e("Description", "bookingor"); ?></label>
                                                                                        </div>
                                                                                        <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-8 bookingor-col-xl-8">
                                                                                            <textarea class="form-control align-self-start" id="google-calendar-event-description" name="google_calendar_event_description" placeholder="Description"><?php echo esc_html(get_option('bookingor_settings_google_calendar_event_description')); ?></textarea>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="bookingor-col-xl-3 bookingor-col-lg-3 bookingor-col-md-12 bookingor-col-sm-12 bookingor-col-12">
                                                                                <div class="accordion accordion-flush" id="accordionFlushExample2">
                                                                                    <div class="g-api-acodin">
                                                                                        <h2 class="accordion-header">
                                                                                            <button class="accordion-button acc-btn collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#string-category" aria-expanded="false" aria-controls="string-category">
                                                                                                Category
                                                                                            </button>
                                                                                        </h2>
                                                                                        <div id="string-category" class="accordion-collapse collapse" aria-labelledby="string-category" data-bs-parent="#accordionFlushExample">
                                                                                            <div>
                                                                                                <ul>
                                                                                                    <li><?php esc_html_e("[#category_name]", "bookingor"); ?></li>
                                                                                                    <li><?php esc_html_e("[#subcategory_name]", "bookingor"); ?></li>
                                                                                                </ul>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="g-api-acodin">
                                                                                        <h2 class="accordion-header">
                                                                                            <button class="accordion-button acc-btn collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#string-services" aria-expanded="false" aria-controls="string-services">
                                                                                                Services
                                                                                            </button>
                                                                                        </h2>
                                                                                        <div id="string-services" class="accordion-collapse collapse" aria-labelledby="string-services" data-bs-parent="#accordionFlushExample">
                                                                                            <div>
                                                                                                <ul>
                                                                                                    <li><?php esc_html_e("[#Service_name]", "bookingor"); ?></li>
                                                                                                    <li><?php esc_html_e("[#service_cost]", "bookingor"); ?></li>
                                                                                                    <li><?php esc_html_e("[#service_duration]", "bookingor"); ?></li>
                                                                                                    <li><?php esc_html_e("[#service_tax]", "bookingor"); ?></li>
                                                                                                    <li><?php esc_html_e("[#service_discount]", "bookingor"); ?></li>
                                                                                                    <li><?php esc_html_e("[#padding_start_time]", "bookingor"); ?></li>
                                                                                                </ul>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="g-api-acodin">
                                                                                        <h2 class="accordion-header">
                                                                                            <button class="accordion-button acc-btn collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#string-extra" aria-expanded="false" aria-controls="string-extra">
                                                                                                Extra
                                                                                            </button>
                                                                                        </h2>
                                                                                        <div id="string-extra" class="accordion-collapse collapse" aria-labelledby="string-extra" data-bs-parent="#accordionFlushExample">
                                                                                            <ul>
                                                                                                <li><?php esc_html_e("[#extra_name]", "bookingor"); ?></li>
                                                                                                <li><?php esc_html_e("[#extra_cost]", "bookingor"); ?></li>
                                                                                                <li><?php esc_html_e("[#extra_duration]", "bookingor"); ?></li>
                                                                                            </ul>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="g-api-acodin">
                                                                                        <h2 class="accordion-header">
                                                                                            <button class="accordion-button acc-btn collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#string-location" aria-expanded="false" aria-controls="string-location">
                                                                                                Location
                                                                                            </button>
                                                                                        </h2>
                                                                                        <div id="string-location" class="accordion-collapse collapse" aria-labelledby="string-location" data-bs-parent="#accordionFlushExample">
                                                                                            <div>
                                                                                                <ul>
                                                                                                    <li><?php esc_html_e("[#location_city]", "bookingor"); ?></li>
                                                                                                    <li><?php esc_html_e("[#location_phone]", "bookingor"); ?></li>
                                                                                                    <li><?php esc_html_e("[#location_address]", "bookingor"); ?></li>
                                                                                                    <li><?php esc_html_e("[#zip_code]", "bookingor"); ?></li>
                                                                                                </ul>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="g-api-acodin">
                                                                                        <h2 class="accordion-header">
                                                                                            <button class="accordion-button acc-btn collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#string-staff" aria-expanded="false" aria-controls="string-staff">
                                                                                                Employee
                                                                                            </button>
                                                                                        </h2>
                                                                                        <div id="string-staff" class="accordion-collapse collapse" aria-labelledby="string-staff" data-bs-parent="#accordionFlushExample">
                                                                                            <div>
                                                                                                <ul>
                                                                                                    <li><?php esc_html_e("[#staff_first_name]", "bookingor"); ?></li>
                                                                                                    <li><?php esc_html_e("[#staff_last_name]", "bookingor"); ?></li>
                                                                                                    <li><?php esc_html_e("[#staff_email]", "bookingor"); ?></li>
                                                                                                    <li><?php esc_html_e("[#staff_phone]", "bookingor"); ?></li>
                                                                                                    <li><?php esc_html_e("[#staff_about]", "bookingor"); ?></li>
                                                                                                    <li><?php esc_html_e("[#staff_image]", "bookingor"); ?></li>
                                                                                                </ul>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="g-api-acodin">
                                                                                        <h2 class="accordion-header">
                                                                                            <button class="accordion-button acc-btn collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#string-customer" aria-expanded="false" aria-controls="string-customer">
                                                                                                Customer
                                                                                            </button>
                                                                                        </h2>
                                                                                        <div id="string-customer" class="accordion-collapse collapse" aria-labelledby="string-customer" data-bs-parent="#accordionFlushExample">
                                                                                            <div>
                                                                                                <ul>
                                                                                                    <li><?php esc_html_e("[#customer_name]", "bookingor"); ?></li>
                                                                                                    <li><?php esc_html_e("[#customer_first_name]", "bookingor"); ?></li>
                                                                                                    <li><?php esc_html_e("[#customer_last_name]", "bookingor"); ?></li>
                                                                                                    <li><?php esc_html_e("[#customer_phone]", "bookingor"); ?></li>
                                                                                                    <li><?php esc_html_e("[#customer_email]", "bookingor"); ?></li>
                                                                                                    <li><?php esc_html_e("[#customer_email]", "bookingor"); ?></li>
                                                                                                </ul>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="g-api-acodin">
                                                                                        <h2 class="accordion-header">
                                                                                            <button class="accordion-button acc-btn collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#string-appointment" aria-expanded="false" aria-controls="string-appointment">
                                                                                                Appointment
                                                                                            </button>
                                                                                        </h2>
                                                                                        <div id="string-appointment" class="accordion-collapse collapse" aria-labelledby="string-appointment" data-bs-parent="#accordionFlushExample">
                                                                                            <div>
                                                                                                <ul>
                                                                                                    <li><?php esc_html_e("[#appointment_name]", "bookingor"); ?></li>
                                                                                                    <li><?php esc_html_e("[#appointment_phone]", "bookingor"); ?></li>
                                                                                                    <li><?php esc_html_e("[#appointment_email]", "bookingor"); ?></li>
                                                                                                    <li><?php esc_html_e("[#appointment_email]", "bookingor"); ?></li>
                                                                                                </ul>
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
                                            </div>
                                            <div class="tab-pane fade bookingor-required-license" id="pills-zoom" role="tabpanel" aria-labelledby="pills-zoom-tab">
                                                zoom Integration
                                            </div>
                                            <div class="tab-pane fade bookingor-required-license" id="google-maps" role="tabpanel" aria-labelledby="google-maps-tab">
                                                <div class="bookingor-col-xl-8 bookingor-col-lg-8 bookingor-col-md-12 bookingor-col-sm-12 bookingor-col-12" id="google-maps-api">
                                                    <div class="main-bd">
                                                        <div class="h-ct">
                                                            <div class="inte-inner-h">
                                                                <div>
                                                                    <h6><?php esc_html_e("Google Map API", "bookingor"); ?></h6>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div id="setting-google-maps-active">
                                                            <div class="form-group row align-items-center mb-2 mt-2">
                                                                <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4  bookingor-col-lg-4 bookingor-col-xl-4 pd-1">
                                                                    <label class="h-l-n"><?php esc_html_e("API Key", "bookingor"); ?></label>
                                                                </div>
                                                                <div class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-7">
                                                                    <input type="text" class="form-control align-self-start" id="maps-google-api-key" name="google_maps_api_key" placeholder="Add Public Key" value="<?php echo esc_attr(get_option('bookingor_settings_google_maps_api_key')); ?>">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tab-pane fade" id="woocommerce-payment" role="tabpanel" aria-labelledby="woocommerce-payment-tab">
                                                <div class="row">
                                                    <div class="bookingor-col-xl-12 bookingor-col-lg-12 bookingor-col-md-12 bookingor-col-sm-12 bookingor-col-12" id="woocommerce-api">
                                                        <div class="main-bd">
                                                            <div class="h-ct">
                                                                <div class="inte-inner-h">
                                                                    <div>
                                                                        <h6><?php esc_html_e("woocommerce Payment", "bookingor"); ?></h6>
                                                                    </div>
                                                                    <div class="service-tier-toggle">
                                                                        <label class="switch">
                                                                            <input type="checkbox" name="payment_woocommerce_active" tabindex="0" value="<?php echo esc_attr(get_option('bookingor_settings_woocommcerce_payment_active')); ?>" id="bookingor-woocommcerce-payment-toggle">
                                                                            <span class="slider round"></span>
                                                                        </label>
                                                                        <span class="switch-text"><?php esc_html_e("Disabled", "bookingor"); ?></span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="dis-yes" id="setting-woocommerce-payment-active">
                                                                <div class="form-group row align-items-center mb-2 mt-2">
                                                                    <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4  bookingor-col-lg-4 bookingor-col-xl-4 pd-1">
                                                                        <label class="h-l-n"><?php esc_html_e("Default Page", "bookingor"); ?></label>
                                                                    </div>
                                                                    <div class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-7">
                                                                        <div class="mb-3">
                                                                            <select class="form-select" name="woocommerce_payment_page">
                                                                                <option value="woocommerce-cart" <?php echo  get_option('bookingor_settings_woocommcerce_payment_page') === 'woocommerce-cart' ? 'selected' : ''; ?>><?php esc_html_e("Cart", "bookingor"); ?></option>
                                                                                <option value="woocommerce-checkout" <?php echo  get_option('bookingor_settings_woocommcerce_payment_page') === 'woocommerce-checkout' ? 'selected' : ''; ?>><?php esc_html_e("Checkout", "bookingor"); ?></option>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="bookingor-col-xl-12 bookingor-col-lg-12 bookingor-col-md-12 bookingor-col-sm-12 bookingor-col-12 bookingor-required-license">
                                                                    <div class="main-bd">
                                                                        <div class="h-ct">
                                                                            <div class="inte-inner-h">
                                                                                <div>
                                                                                    <h6><?php esc_html_e("Woocommcerce Additional Data", "bookingor"); ?></h6>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="row">
                                                                            <div class="bookingor-col-xl-9 bookingor-col-lg-9 bookingor-col-md-12 bookingor-col-sm-12 bookingor-col-12">
                                                                                <div id="setting-woocommcerce-payment-active">
                                                                                    <div class="form-group row align-items-center mb-2">
                                                                                        <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4  bookingor-col-lg-4 bookingor-col-xl-4 pd-1">
                                                                                            <label class="h-l-n"><?php esc_html_e("Meta Data", "bookingor"); ?></label>
                                                                                        </div>
                                                                                        <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-8 bookingor-col-xl-8">
                                                                                            <textarea class="form-control align-self-start" id="woocommcerce-description" name="google_calendar_event_description" placeholder="Description"><?php echo esc_html(get_option('bookingor_settings_google_calendar_event_description')); ?></textarea>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="bookingor-col-xl-3 bookingor-col-lg-3 bookingor-col-md-12 bookingor-col-sm-12 bookingor-col-12">
                                                                                <div class="accordion accordion-flush" id="accordionFlushExample">
                                                                                    <div class="g-api-acodin">
                                                                                        <h2 class="accordion-header">
                                                                                            <button class="accordion-button acc-btn collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#string-category-woo" aria-expanded="false" aria-controls="string-category-woo">
                                                                                                Category
                                                                                            </button>
                                                                                        </h2>
                                                                                        <div id="string-category-woo" class="accordion-collapse collapse" aria-labelledby="string-category-woo" data-bs-parent="#accordionFlushExample">
                                                                                            <div>
                                                                                                <ul>
                                                                                                    <li><?php esc_html_e("[#category_name]", "bookingor"); ?></li>
                                                                                                    <li><?php esc_html_e("[#subcategory_name]", "bookingor"); ?></li>
                                                                                                </ul>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="g-api-acodin">
                                                                                        <h2 class="accordion-header">
                                                                                            <button class="accordion-button acc-btn collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#string-services-woo" aria-expanded="false" aria-controls="string-services-woo">
                                                                                                Services
                                                                                            </button>
                                                                                        </h2>
                                                                                        <div id="string-services-woo" class="accordion-collapse collapse" aria-labelledby="string-services-woo" data-bs-parent="#accordionFlushExample">
                                                                                            <div>
                                                                                                <ul>
                                                                                                    <li><?php esc_html_e("[#Service_name]", "bookingor"); ?></li>
                                                                                                    <li><?php esc_html_e("[#service_cost]", "bookingor"); ?></li>
                                                                                                    <li><?php esc_html_e("[#service_duration]", "bookingor"); ?></li>
                                                                                                    <li><?php esc_html_e("[#service_tax]", "bookingor"); ?></li>
                                                                                                    <li><?php esc_html_e("[#service_discount]", "bookingor"); ?></li>
                                                                                                    <li><?php esc_html_e("[#padding_start_time]", "bookingor"); ?></li>
                                                                                                </ul>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="g-api-acodin">
                                                                                        <h2 class="accordion-header">
                                                                                            <button class="accordion-button acc-btn collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#string-extra-woo" aria-expanded="false" aria-controls="string-extra-woo">
                                                                                                Extra
                                                                                            </button>
                                                                                        </h2>
                                                                                        <div id="string-extra-woo" class="accordion-collapse collapse" aria-labelledby="string-extra-woo" data-bs-parent="#accordionFlushExample">
                                                                                            <ul>
                                                                                                <li><?php esc_html_e("[#extra_name]", "bookingor"); ?></li>
                                                                                                <li><?php esc_html_e("[#extra_cost]", "bookingor"); ?></li>
                                                                                                <li><?php esc_html_e("[#extra_duration]", "bookingor"); ?></li>
                                                                                            </ul>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="g-api-acodin">
                                                                                        <h2 class="accordion-header">
                                                                                            <button class="accordion-button acc-btn collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#string-location-woo" aria-expanded="false" aria-controls="string-location-woo">
                                                                                                Location
                                                                                            </button>
                                                                                        </h2>
                                                                                        <div id="string-location-woo" class="accordion-collapse collapse" aria-labelledby="string-location-woo" data-bs-parent="#accordionFlushExample">
                                                                                            <div>
                                                                                                <ul>
                                                                                                    <li><?php esc_html_e("[#location_city]", "bookingor"); ?></li>
                                                                                                    <li><?php esc_html_e("[#location_phone]", "bookingor"); ?></li>
                                                                                                    <li><?php esc_html_e("[#location_address]", "bookingor"); ?></li>
                                                                                                    <li><?php esc_html_e("[#zip_code]", "bookingor"); ?></li>
                                                                                                </ul>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="g-api-acodin">
                                                                                        <h2 class="accordion-header">
                                                                                            <button class="accordion-button acc-btn collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#string-staff-woo" aria-expanded="false" aria-controls="string-staff-woo">
                                                                                                Employee
                                                                                            </button>
                                                                                        </h2>
                                                                                        <div id="string-staff-woo" class="accordion-collapse collapse" aria-labelledby="string-staff-woo" data-bs-parent="#accordionFlushExample">
                                                                                            <div>
                                                                                                <ul>
                                                                                                    <li><?php esc_html_e("[#staff_first_name]", "bookingor"); ?></li>
                                                                                                    <li><?php esc_html_e("[#staff_last_name]", "bookingor"); ?></li>
                                                                                                    <li><?php esc_html_e("[#staff_email]", "bookingor"); ?></li>
                                                                                                    <li><?php esc_html_e("[#staff_phone]", "bookingor"); ?></li>
                                                                                                    <li><?php esc_html_e("[#staff_about]", "bookingor"); ?></li>
                                                                                                    <li><?php esc_html_e("[#staff_image]", "bookingor"); ?></li>
                                                                                                </ul>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="g-api-acodin">
                                                                                        <h2 class="accordion-header">
                                                                                            <button class="accordion-button acc-btn collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#string-customer-woo" aria-expanded="false" aria-controls="string-customer-woo">
                                                                                                Customer
                                                                                            </button>
                                                                                        </h2>
                                                                                        <div id="string-customer-woo" class="accordion-collapse collapse" aria-labelledby="string-customer-woo" data-bs-parent="#accordionFlushExample">
                                                                                            <div>
                                                                                                <ul>
                                                                                                    <li><?php esc_html_e("[#customer_first_name]", "bookingor"); ?></li>
                                                                                                    <li><?php esc_html_e("[#customer_last_name]", "bookingor"); ?></li>
                                                                                                    <li><?php esc_html_e("[#customer_phone]", "bookingor"); ?></li>
                                                                                                    <li><?php esc_html_e("[#customer_email]", "bookingor"); ?></li>
                                                                                                </ul>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="g-api-acodin">
                                                                                        <h2 class="accordion-header">
                                                                                            <button class="accordion-button acc-btn collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#string-appointment" aria-expanded="false" aria-controls="string-appointment-woo">
                                                                                                Appointment
                                                                                            </button>
                                                                                        </h2>
                                                                                        <div id="string-appointment-woo" class="accordion-collapse collapse" aria-labelledby="string-appointment-woo" data-bs-parent="#accordionFlushExample">
                                                                                            <div>
                                                                                                <ul>
                                                                                                    <li><?php esc_html_e("[#appointment_name]", "bookingor"); ?></li>
                                                                                                    <li><?php esc_html_e("[#appointment_phone]", "bookingor"); ?></li>
                                                                                                    <li><?php esc_html_e("[#appointment_email]", "bookingor"); ?></li>
                                                                                                    <li><?php esc_html_e("[#appointment_email]", "bookingor"); ?></li>
                                                                                                </ul>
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
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane" id="role-settings" role="tabpanel" aria-labelledby="role-settings-tab">
                        <div class="tab-content">
                            <div class="tab-pane active" id="user-role" role="tabpanel">
                                <div class="card bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12">
                                    <div class="card-header mt-0 p-4">
                                        <h3><?php esc_html_e("User Role Settings", "bookingor"); ?></h3>
                                    </div>
                                    <div class="card-body p-cards">
                                        <div class="two-sides-container">
                                            <div>
                                                <ul class="nav nav-pills" id="pills-tab" role="tablist">
                                                    <li class="nav-item" role="presentation">
                                                        <a class="nav-link active" id="customer-role-tab" data-bs-toggle="pill" href="#customer-role" role="tab" aria-controls="customer-role" aria-selected="true"><?php esc_html_e("Customer", "bookingor"); ?></a>
                                                    </li>
                                                    <li class="nav-item" role="presentation">
                                                        <a class="nav-link" id="staff-role-tab" data-bs-toggle="pill" href="#staff-role" role="tab" aria-controls="staff-role" aria-selected="false"><?php esc_html_e("Staff", "bookingor"); ?></a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="tab-content" id="pills-tabContent-customer-role">
                                                <div class="tab-pane fade show active  bookingor-required-license" id="customer-role" role="tabpanel" aria-labelledby="customer-role-tab">
                                                    <div class="bookingor-col-xl-8 bookingor-col-lg-8 bookingor-col-md-12 bookingor-col-sm-12 bookingor-col-12" id="customer-role-settings">
                                                        <div class="main-bd">
                                                            <div class="h-ct">
                                                                <div class="inte-inner-h flex-bookingor-column">
                                                                    <div>
                                                                        <h6><?php esc_html_e("Customer Role Settings", "bookingor"); ?></h6>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="pd-1">
                                                                <div class="form-group row align-items-top mb-4 bookingor-flex">
                                                                    <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4  bookingor-col-lg-4 bookingor-col-xl-5 pd-1">
                                                                        <label class="h-l-n"><?php esc_html_e("Create an Wordpress Bookingor Account when Customer booking", "bookingor"); ?></label>
                                                                    </div>
                                                                    <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-8 bookingor-col-xl-4">
                                                                        <div class="service-tier-toggle">
                                                                            <label class="switch">
                                                                                <input type="checkbox" name="settings_customer_create_account" tabindex="0" value="<?php echo esc_attr(get_option('bookingor_settings_customer_create_account')); ?>" id="customer-create-account">
                                                                                <span class="slider round"></span>
                                                                            </label>
                                                                            <span class="switch-text"><?php esc_html_e("Disabled", "bookingor"); ?></span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="tab-pane fade bookingor-required-license" id="staff-role" role="tabpanel" aria-labelledby="staff-role-tab">
                                                    <div class="bookingor-col-xl-8 bookingor-col-lg-8 bookingor-col-md-12 bookingor-col-sm-12 bookingor-col-12" id="staff-role-settings">
                                                        <div class="main-bd">
                                                            <div class="h-ct">
                                                                <div class="inte-inner-h flex-bookingor-column">
                                                                    <div>
                                                                        <h6><?php esc_html_e("Staff Role Settings", "bookingor"); ?></h6>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="pd-1">
                                                                <div class="form-group row align-items-top mb-4 bookingor-flex">
                                                                    <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4  bookingor-col-lg-4 bookingor-col-xl-5 pd-1">
                                                                        <label class="h-l-n"><?php esc_html_e("Allow Staff to create an Wordpress Bookingor Account", "bookingor"); ?></label>
                                                                    </div>
                                                                    <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-8 bookingor-col-xl-4">
                                                                        <div class="service-tier-toggle">
                                                                            <label class="switch">
                                                                                <input type="checkbox" name="settings_staff_allow_account" tabindex="0" value="<?php echo esc_attr(get_option('bookingor_settings_staff_allow_account')); ?>" id="staff-allow-account">
                                                                                <span class="slider round"></span>
                                                                            </label>
                                                                            <span class="switch-text"><?php esc_html_e("Disabled", "bookingor"); ?></span>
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
                        </div>
                    </div>
                    <div class="tab-pane" id="ui-design" role="tabpanel" aria-labelledby="ui-design-tab">
                        <div class="tab-content">
                            <div class="tab-pane active" id="user-role2" role="tabpanel">
                                <div class="card bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12">
                                    <div class="card-header mt-0 p-4">
                                        <h3><?php esc_html_e("Design Settings", "bookingor"); ?></h3>
                                    </div>
                                    <div class="card-body p-cards">
                                        <div class="two-sides-container">
                                            <div class="row">
                                                <div class="bookingor-col-xl-12 bookingor-col-lg-12 bookingor-col-md-12 bookingor-col-sm-12 bookingor-col-12" id="category-setting-active">
                                                    <div class="main-bd">
                                                        <div class="h-ct">
                                                            <div class="inte-inner-h">
                                                                <div>
                                                                    <h6><?php esc_html_e("Category", "bookingor"); ?></h6>
                                                                </div>
                                                                <div class="service-tier-toggle">
                                                                    <label class="switch">
                                                                        <input type="checkbox" name="category_front_active" tabindex="0" value="<?php echo esc_attr(get_option('bookingor_settings_category_active')); ?>" id="category-active-toggle">
                                                                        <span class="slider round"></span>
                                                                    </label>
                                                                    <span class="switch-text"><?php esc_html_e("Disabled", "bookingor"); ?></span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div>
                                                            <div class="form-group row align-items-center mb-2 mt-2">
                                                                <div class="bookingor-col-12 bookingor-col-sm-10 bookingor-col-md-10 bookingor-col-lg-10 bookingor-col-xl-4 pd-1">
                                                                    <label class="h-l-n"><?php esc_html_e("Category Required", "bookingor"); ?></label>
                                                                </div>
                                                                <div class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-7">
                                                                    <input type="checkbox" name="settings_category_required" tabindex="0" id="setting-category-required" value="<?php echo esc_attr(get_option('bookingor_settings_category_required')); ?>">
                                                                </div>
                                                            </div>
                                                            <div class="form-group row align-items-center mb-2 mt-2">
                                                                <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-6 bookingor-col-lg-6 bookingor-col-xl-4 pd-1">
                                                                    <label class="h-l-n"><?php esc_html_e("Category Label", "bookingor"); ?></label>
                                                                </div>
                                                                <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-6 bookingor-col-lg-6 bookingor-col-xl-7">
                                                                    <input type="text" name="settings_category_name" tabindex="0" id="setting-category-name" value="<?php echo esc_attr(get_option('bookingor_settings_category_name')); ?>">
                                                                </div>
                                                            </div>
                                                            <div class="form-group row align-items-center mb-2 mt-2">
                                                                <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-6 bookingor-col-lg-6 bookingor-col-xl-4 pd-1">
                                                                    <label class="h-l-n"><?php esc_html_e("Category Position", "bookingor"); ?></label>
                                                                </div>
                                                                <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-6 bookingor-col-lg-6 bookingor-col-xl-7">
                                                                    <input type="text" name="settings_category_set_position" tabindex="0" id="setting-category-position" value="<?php echo esc_attr(get_option('bookingor_settings_category_position')); ?>">
                                                                </div>
                                                            </div>
                                                            <div class="form-group row align-items-center mb-2 mt-2">
                                                                <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-6 bookingor-col-lg-6 bookingor-col-xl-4 pd-1">
                                                                    <label class="h-l-n"><?php esc_html_e("Show Categry Images/Icons", "bookingor"); ?></label>
                                                                </div>
                                                                <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-6 bookingor-col-lg-6 bookingor-col-xl-7">
                                                                    <div class="bookingor-d-flex">
                                                                        <input type="radio" id="bookingor-category-images-show" name="settings_category_images_icons" value="bookingor-category-images-show" <?php echo esc_attr(get_option('bookingor_settings_category_images_icons') === 'bookingor-category-images-show' ? 'checked' : ''); ?>>
                                                                        <label for="bookingor-category-images-show"><?php esc_html_e("Images", "bookingor"); ?></label>
                                                                        <input type="radio" id="bookingor-category-icons-show" name="settings_category_images_icons" value="bookingor-category-icons-show" <?php echo esc_attr(get_option('bookingor_settings_category_images_icons') === 'bookingor-category-icons-show' ? 'checked' : ''); ?>>
                                                                        <label for="bookingor-category-icons-show"><?php esc_html_e("Icons", "bookingor"); ?></label>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="bookingor-col-xl-12 bookingor-col-lg-12 bookingor-col-md-12 bookingor-col-sm-12 bookingor-col-12" id="service-setting-active">
                                                    <div class="main-bd">
                                                        <div class="h-ct">
                                                            <div class="inte-inner-h">
                                                                <div>
                                                                    <h6><?php esc_html_e("Services", "bookingor"); ?></h6>
                                                                </div>
                                                                <div class="service-tier-toggle">
                                                                    <label class="switch">
                                                                        <input type="checkbox" name="service_front_active" tabindex="0" value="<?php echo esc_attr(get_option('bookingor_settings_service_active')); ?>" id="service-active-toggle">
                                                                        <span class="slider round"></span>
                                                                    </label>
                                                                    <span class="switch-text"><?php esc_html_e("Disabled", "bookingor"); ?></span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div>
                                                            <div class="form-group row align-items-center mb-2 mt-2">
                                                                <div class="bookingor-col-12 bookingor-col-sm-10 bookingor-col-md-10 bookingor-col-lg-10 bookingor-col-xl-4 pd-1">
                                                                    <label class="h-l-n"><?php esc_html_e("Service Required", "bookingor"); ?></label>
                                                                </div>
                                                                <div class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-7">
                                                                    <input type="checkbox" name="settings_service_required" tabindex="0" id="setting-service-required" value="<?php echo esc_attr(get_option('bookingor_settings_service_required')); ?>">
                                                                </div>
                                                            </div>
                                                            <div class="form-group row align-items-center mb-2 mt-2">
                                                                <div class="bookingor-col-12 bookingor-col-sm-10 bookingor-col-md-10 bookingor-col-lg-10 bookingor-col-xl-4 pd-1">
                                                                    <label class="h-l-n"><?php esc_html_e("Show Service Description in Services", "bookingor"); ?></label>
                                                                </div>
                                                                <div class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-7">
                                                                    <input type="checkbox" name="settings_service_description_show" tabindex="0" id="setting-service-description-show" value="<?php echo esc_attr(get_option('bookingor_settings_service_description_show')); ?>">
                                                                </div>
                                                            </div>
                                                            <div class="form-group row align-items-center mb-2 mt-2">
                                                                <div class="bookingor-col-12 bookingor-col-sm-10 bookingor-col-md-10 bookingor-col-lg-10 bookingor-col-xl-4 pd-1">
                                                                    <label class="h-l-n"><?php esc_html_e("Show Service Price in Services", "bookingor"); ?></label>
                                                                </div>
                                                                <div class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-7">
                                                                    <input type="checkbox" name="settings_service_price_show" tabindex="0" id="setting-service-price-show" value="<?php echo esc_attr(get_option('bookingor_settings_service_price_show')); ?>">
                                                                </div>
                                                            </div>
                                                            <div class="form-group row align-items-center mb-2 mt-2">
                                                                <div class="bookingor-col-12 bookingor-col-sm-10 bookingor-col-md-10 bookingor-col-lg-10 bookingor-col-xl-4 pd-1">
                                                                    <label class="h-l-n"><?php esc_html_e("Show Service Duration in Services", "bookingor"); ?></label>
                                                                </div>
                                                                <div class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-7">
                                                                    <input type="checkbox" name="settings_service_duration_show" tabindex="0" id="setting-service-duration-show" value="<?php echo esc_attr(get_option('bookingor_settings_service_duration_show')); ?>">
                                                                </div>
                                                            </div>
                                                            <div class="form-group row align-items-center mb-2 mt-2">
                                                                <div class="bookingor-col-12 bookingor-col-sm-10 bookingor-col-md-10 bookingor-col-lg-10 bookingor-col-xl-4 pd-1">
                                                                    <label class="h-l-n"><?php esc_html_e("Show Service Capacity in Services", "bookingor"); ?></label>
                                                                </div>
                                                                <div class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-7">
                                                                    <input type="checkbox" name="settings_service_capacity_show" tabindex="0" id="setting-service-capacity-show" value="<?php echo esc_attr(get_option('bookingor_settings_service_capacity_show')); ?>">
                                                                </div>
                                                            </div>
                                                            <div class="form-group row align-items-center mb-2 mt-2">
                                                                <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-6 bookingor-col-lg-6 bookingor-col-xl-4 pd-1">
                                                                    <label class="h-l-n"><?php esc_html_e("Service Label", "bookingor"); ?></label>
                                                                </div>
                                                                <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-6 bookingor-col-lg-6 bookingor-col-xl-7">
                                                                    <input type="text" name="settings_service_name" tabindex="0" id="setting-service-name" value="<?php echo esc_attr(get_option('bookingor_settings_service_name')); ?>">
                                                                </div>
                                                            </div>
                                                            <div class="form-group row align-items-center mb-2 mt-2">
                                                                <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-10 bookingor-col-lg-6 bookingor-col-xl-4 pd-1">
                                                                    <label class="h-l-n"><?php esc_html_e("Show Service Images/Icons", "bookingor"); ?></label>
                                                                </div>
                                                                <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-2 bookingor-col-lg-6 bookingor-col-xl-7">
                                                                    <div class="bookingor-d-flex">
                                                                        <input type="radio" id="bookingor-service-images-show" name="settings_service_images_icons" value="bookingor-service-images-show" <?php echo get_option('bookingor_settings_service_images_icons') === 'bookingor-service-images-show' ? 'checked' : ''; ?>>
                                                                        <label for="bookingor-service-images-show"><?php esc_html_e("Images", "bookingor"); ?></label>
                                                                        <input type="radio" id="bookingor-service-icons-show" name="settings_service_images_icons" value="bookingor-service-icons-show" <?php echo get_option('bookingor_settings_service_images_icons') === 'bookingor-service-icons-show' ? 'checked' : ''; ?>>
                                                                        <label for="bookingor-service-icons-show"><?php esc_html_e("Icons", "bookingor"); ?></label>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="bookingor-col-xl-12 bookingor-col-lg-12 bookingor-col-md-12 bookingor-col-sm-12 bookingor-col-12" id="staff-setting-active">
                                                    <div class="main-bd">
                                                        <div class="h-ct">
                                                            <div class="inte-inner-h">
                                                                <div>
                                                                    <h6><?php esc_html_e("Staff", "bookingor"); ?></h6>
                                                                </div>
                                                                <div class="staff-tier-toggle">
                                                                    <label class="switch">
                                                                        <input type="checkbox" name="staff_front_active" tabindex="0" value="<?php echo esc_attr(get_option('bookingor_settings_staff_active')); ?>" id="staff-active-toggle">
                                                                        <span class="slider round"></span>
                                                                    </label>
                                                                    <span class="switch-text"><?php esc_html_e("Disabled", "bookingor"); ?></span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div>
                                                            <div class="form-group row align-items-center mb-2 mt-2">
                                                                <div class="bookingor-col-12 bookingor-col-sm-10 bookingor-col-md-10 bookingor-col-lg-10 bookingor-col-xl-4 pd-1">
                                                                    <label class="h-l-n"><?php esc_html_e("Staff Required", "bookingor"); ?></label>
                                                                </div>
                                                                <div class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-7">
                                                                    <input type="checkbox" name="settings_staff_required" tabindex="0" id="setting-staff-required" value="<?php echo esc_attr(get_option('bookingor_settings_staff_required')); ?>">
                                                                </div>
                                                            </div>
                                                            <div class="form-group row align-items-center mb-2 mt-2">
                                                                <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-6 bookingor-col-lg-6 bookingor-col-xl-4 pd-1">
                                                                    <label class="h-l-n"><?php esc_html_e("Staff Label", "bookingor"); ?></label>
                                                                </div>
                                                                <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-6 bookingor-col-lg-6 bookingor-col-xl-7">
                                                                    <input type="text" name="settings_staff_name" tabindex="0" id="setting-staff-name" value="<?php echo esc_attr(get_option('bookingor_settings_staff_name')); ?>">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="bookingor-col-xl-12 bookingor-col-lg-12 bookingor-col-md-12 bookingor-col-sm-12 bookingor-col-12" id="location-setting-active">
                                                    <div class="main-bd">
                                                        <div class="h-ct">
                                                            <div class="inte-inner-h">
                                                                <div>
                                                                    <h6><?php esc_html_e("Location", "bookingor"); ?></h6>
                                                                </div>
                                                                <div class="service-tier-toggle">
                                                                    <label class="switch">
                                                                        <input type="checkbox" name="location_front_active" tabindex="0" value="<?php echo esc_attr(get_option('bookingor_settings_location_active')); ?>" id="location-active-toggle">
                                                                        <span class="slider round"></span>
                                                                    </label>
                                                                    <span class="switch-text"><?php esc_html_e("Disabled", "bookingor"); ?></span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div>
                                                            <div class="form-group row align-items-center mb-2 mt-2">
                                                                <div class="bookingor-col-12 bookingor-col-sm-10 bookingor-col-md-10 bookingor-col-lg-10 bookingor-col-xl-4 pd-1">
                                                                    <label class="h-l-n"><?php esc_html_e("location Required", "bookingor"); ?></label>
                                                                </div>
                                                                <div class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-7">
                                                                    <input type="checkbox" name="settings_location_required" tabindex="0" id="setting-location-required" value="<?php echo esc_attr(get_option('bookingor_settings_location_required')); ?>">
                                                                </div>
                                                            </div>
                                                            <div class="form-group row align-items-center mb-2 mt-2">
                                                                <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-6 bookingor-col-lg-6 bookingor-col-xl-4 pd-1">
                                                                    <label class="h-l-n"><?php esc_html_e("Location Label", "bookingor"); ?></label>
                                                                </div>
                                                                <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-6 bookingor-col-lg-6 bookingor-col-xl-7">
                                                                    <input type="text" name="settings_location_name" tabindex="0" id="setting-location-name" value="<?php echo esc_attr(get_option('bookingor_settings_location_name')); ?>">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="bookingor-col-xl-12 bookingor-col-lg-12 bookingor-col-md-12 bookingor-col-sm-12 bookingor-col-12" id="date-time-setting-active">
                                                    <div class="main-bd">
                                                        <div class="h-ct">
                                                            <div class="inte-inner-h">
                                                                <div>
                                                                    <h6><?php esc_html_e("Date and Time", "bookingor"); ?></h6>
                                                                </div>
                                                                <div class="service-tier-toggle">
                                                                    <label class="switch">
                                                                        <input type="checkbox" name="date_time_front_active" tabindex="0" value="<?php echo esc_attr(get_option('bookingor_settings_time_active')); ?>" id="date-time-active-toggle">
                                                                        <span class="slider round"></span>
                                                                    </label>
                                                                    <span class="switch-text"><?php esc_html_e("Disabled", "bookingor"); ?></span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div>
                                                            <div class="form-group row align-items-center mb-2 mt-2">
                                                                <div class="bookingor-col-12 bookingor-col-sm-10 bookingor-col-md-10 bookingor-col-lg-10 bookingor-col-xl-4 pd-1">
                                                                    <label class="h-l-n"><?php esc_html_e("Time Required", "bookingor"); ?></label>
                                                                </div>
                                                                <div class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-7">
                                                                    <input type="checkbox" name="settings_timing_required" tabindex="0" id="setting-timinig-required" value="<?php echo esc_attr(get_option('bookingor_settings_time_required')); ?>">
                                                                </div>
                                                            </div>
                                                            <div class="form-group row align-items-center mb-2 mt-2">
                                                                <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-6 bookingor-col-lg-6 bookingor-col-xl-4 pd-1">
                                                                    <label class="h-l-n"><?php esc_html_e("Date Time Label", "bookingor"); ?></label>
                                                                </div>
                                                                <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-6 bookingor-col-lg-6 bookingor-col-xl-7">
                                                                    <input type="text" name="settings_timing_name" tabindex="0" id="setting-date-time-name" value="<?php echo esc_attr(get_option('bookingor_settings_time_name')); ?>">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="bookingor-col-xl-12 bookingor-col-lg-12 bookingor-col-md-12 bookingor-col-sm-12 bookingor-col-12" id="customer-details-active">
                                                    <div class="main-bd">
                                                        <div class="h-ct">
                                                            <div class="inte-inner-h">
                                                                <div>
                                                                    <h6><?php esc_html_e("Customer Details", "bookingor"); ?></h6>
                                                                </div>
                                                                <div class="service-tier-toggle">
                                                                    <label class="switch">
                                                                        <input type="checkbox" name="date_time_front_active" tabindex="0" value="<?php echo esc_attr(get_option('bookingor_settings_date_time_active')); ?>" id="customer-details-toggle">
                                                                        <span class="slider round"></span>
                                                                    </label>
                                                                    <span class="switch-text"><?php esc_html_e("Disabled", "bookingor"); ?></span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div>
                                                            <div class="form-group row align-items-center mb-2 mt-2">
                                                                <div class="bookingor-col-12 bookingor-col-sm-10 bookingor-col-md-10 bookingor-col-lg-10 bookingor-col-xl-4 pd-1">
                                                                    <label class="h-l-n"><?php esc_html_e("Customer Details Required", "bookingor"); ?></label>
                                                                </div>
                                                                <div class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-7">
                                                                    <input type="checkbox" name="settings_location_required" tabindex="0" id="setting-customer-required" value="<?php echo esc_attr(get_option('bookingor_settings_location_required')); ?>">
                                                                </div>
                                                            </div>
                                                            <div class="form-group row align-items-center mb-2 mt-2">
                                                                <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-6 bookingor-col-lg-6 bookingor-col-xl-4 pd-1">
                                                                    <label class="h-l-n"><?php esc_html_e("Customer Details Label", "bookingor"); ?></label>
                                                                </div>
                                                                <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-6 bookingor-col-lg-6 bookingor-col-xl-7">
                                                                    <input type="text" name="settings_customer_book_name" tabindex="0" id="setting-customer-book-name" value="<?php echo esc_attr(get_option('bookingor_settings_customer_book_name')); ?>">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="bookingor-col-xl-12 bookingor-col-lg-12 bookingor-col-md-12 bookingor-col-sm-12 bookingor-col-12" id="customer-payment-active">
                                                    <div class="main-bd">
                                                        <div class="h-ct">
                                                            <div class="inte-inner-h">
                                                                <div>
                                                                    <h6><?php esc_html_e("Customer Payment", "bookingor"); ?></h6>
                                                                </div>
                                                                <div class="service-tier-toggle">
                                                                    <label class="switch">
                                                                        <input type="checkbox" name="date_time_front_active" tabindex="0" value="<?php echo esc_attr(get_option('bookingor_settings_date_time_active')); ?>" id="customer-payment-toggle">
                                                                        <span class="slider round"></span>
                                                                    </label>
                                                                    <span class="switch-text"><?php esc_html_e("Disabled", "bookingor"); ?></span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div>
                                                            <div class="form-group row align-items-center mb-2 mt-2">
                                                                <div class="bookingor-col-12 bookingor-col-sm-10 bookingor-col-md-10 bookingor-col-lg-10 bookingor-col-xl-4 pd-1">
                                                                    <label class="h-l-n"><?php esc_html_e("Customer Payment Required", "bookingor"); ?></label>
                                                                </div>
                                                                <div class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-7">
                                                                    <input type="checkbox" name="settings_location_required" tabindex="0" id="setting-customer-payment-required" value="<?php echo esc_attr(get_option('bookingor_settings_location_required')); ?>">
                                                                </div>
                                                            </div>
                                                            <div class="form-group row align-items-center mb-2 mt-2">
                                                                <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-6 bookingor-col-lg-6 bookingor-col-xl-4 pd-1">
                                                                    <label class="h-l-n"><?php esc_html_e("Customer Details Label", "bookingor"); ?></label>
                                                                </div>
                                                                <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-6 bookingor-col-lg-6 bookingor-col-xl-7">
                                                                    <input type="text" name="settings_customer_payment_name" tabindex="0" id="setting-customer-payment-name" value="<?php echo esc_attr(get_option('bookingor_settings_customer_payment_name')); ?>">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="bookingor-col-xl-12 bookingor-col-lg-12 bookingor-col-md-12 bookingor-col-sm-12 bookingor-col-12" id="business-active">
                                                    <div class="main-bd">
                                                        <div class="h-ct">
                                                            <div class="inte-inner-h">
                                                                <div>
                                                                    <h6><?php esc_html_e("Business Details", "bookingor"); ?></h6>
                                                                </div>
                                                                <div class="service-tier-toggle">
                                                                    <label class="switch">
                                                                        <input type="checkbox" name="settings_business_details_active" tabindex="0" value="<?php echo esc_attr(get_option('bookingor_settings_business_details_active')); ?>" id="settings-business-details-toggle">
                                                                        <span class="slider round"></span>
                                                                    </label>
                                                                    <span class="switch-text"><?php esc_html_e("Disabled", "bookingor"); ?></span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div>
                                                            <div class="form-group row align-items-center mb-2 mt-2">
                                                                <div class="bookingor-col-12 bookingor-col-sm-10 bookingor-col-md-10 bookingor-col-lg-10 bookingor-col-xl-4 pd-1">
                                                                    <label class="h-l-n"><?php esc_html_e("Show Business Logo", "bookingor"); ?></label>
                                                                </div>
                                                                <div class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-7">
                                                                    <input type="checkbox" name="settings_business_logo_required" tabindex="0" id="setting-business-logo-required" value="<?php echo esc_attr(get_option('bookingor_settings_business_logo_required')); ?>">
                                                                </div>
                                                            </div>
                                                            <div class="form-group row align-items-center mb-2 mt-2">
                                                                <div class="bookingor-col-12 bookingor-col-sm-10 bookingor-col-md-10 bookingor-col-lg-10 bookingor-col-xl-4 pd-1">
                                                                    <label class="h-l-n"><?php esc_html_e("Show Business Description", "bookingor"); ?></label>
                                                                </div>
                                                                <div class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-7">
                                                                    <input type="checkbox" name="settings_business_description_required" tabindex="0" id="setting-business-description-required" value="<?php echo esc_attr(get_option('bookingor_settings_business_description_required')); ?>">
                                                                </div>
                                                            </div>
                                                            <div class="form-group row align-items-center mb-2 mt-2">
                                                                <div class="bookingor-col-12 bookingor-col-sm-10 bookingor-col-md-10 bookingor-col-lg-10 bookingor-col-xl-4 pd-1">
                                                                    <label class="h-l-n"><?php esc_html_e("Show Business Name", "bookingor"); ?></label>
                                                                </div>
                                                                <div class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-7">
                                                                    <input type="checkbox" name="settings_business_name_required" tabindex="0" id="setting-business-name-required" value="<?php echo esc_attr(get_option('bookingor_settings_business_name_required')); ?>">
                                                                </div>
                                                            </div>
                                                            <div class="form-group row align-items-center mb-2 mt-2">
                                                                <div class="bookingor-col-12 bookingor-col-sm-10 bookingor-col-md-10 bookingor-col-lg-10 bookingor-col-xl-4 pd-1">
                                                                    <label class="h-l-n"><?php esc_html_e("Show Business Phone Number", "bookingor"); ?></label>
                                                                </div>
                                                                <div class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-7">
                                                                    <input type="checkbox" name="settings_business_phone_required" tabindex="0" id="setting-business-phone-required" value="<?php echo esc_attr(get_option('bookingor_settings_business_phone_required') ? 'on' : "off"); ?>">
                                                                </div>
                                                            </div>
                                                            <div class="form-group row align-items-center mb-2 mt-2">
                                                                <div class="bookingor-col-12 bookingor-col-sm-10 bookingor-col-md-10 bookingor-col-lg-10 bookingor-col-xl-4 pd-1">
                                                                    <label class="h-l-n"><?php esc_html_e("Show Business Email", "bookingor"); ?></label>
                                                                </div>
                                                                <div class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-7">
                                                                    <input type="checkbox" name="settings_business_email_required" tabindex="0" id="setting-business-email-required" value="<?php echo esc_attr(get_option('bookingor_settings_business_email_required')); ?>">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div>
                                                <div>
                                                    <div class="form-group row align-items-top mb-3 pb-3 bdr-b">
                                                        <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-3 pd-1">
                                                            <label class="h-l-n lft"><?php esc_html_e("Sidebar Background Color", "bookingor"); ?></label>
                                                            <span class="info-detail pd-b-1"><?php esc_html_e("Set predefined or use website fonts", "bookingor"); ?></span>
                                                        </div>
                                                        <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-5 bookingor-col-lg-5 bookingor-col-xl-5">
                                                            <div class="form-control-select">
                                                                <input type="color" name="setting_color_sidebar" value="<?php echo esc_attr(get_option('bookingor_settings_color_sidebar')); ?>">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="form-group row align-items-top mb-3 pb-3 bdr-b">
                                                        <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-3 pd-1">
                                                            <label class="h-l-n lft"><?php esc_html_e("Sidebar Text Color", "bookingor"); ?></label>
                                                            <span class="info-detail pd-b-1"><?php esc_html_e("Set predefined or use website fonts", "bookingor"); ?></span>
                                                        </div>
                                                        <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-5 bookingor-col-lg-5 bookingor-col-xl-5">
                                                            <div class="form-control-select">
                                                                <input type="color" name="setting_color_sidebar_text" value="<?php echo esc_attr(get_option('bookingor_settings_color_sidebar_text')); ?>">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="form-group row align-items-top mb-3 pb-3 bdr-b">
                                                        <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-3 pd-1">
                                                            <label class="h-l-n lft"><?php esc_html_e("Sidebar Text Active Color", "bookingor"); ?></label>
                                                            <span class="info-detail pd-b-1"><?php esc_html_e("Set predefined or use website fonts", "bookingor"); ?></span>
                                                        </div>
                                                        <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-5 bookingor-col-lg-5 bookingor-col-xl-5">
                                                            <div class="form-control-select">
                                                                <input type="color" name="setting_color_sidebar_text_active" value="<?php echo esc_attr(get_option('bookingor_settings_color_sidebar_text_active')); ?>">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="form-group row align-items-top mb-3 pb-3 bdr-b">
                                                        <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-3 pd-1">
                                                            <label class="h-l-n lft"><?php esc_html_e("Border Color", "bookingor"); ?></label>
                                                            <span class="info-detail pd-b-1"><?php esc_html_e("Set predefined or use website fonts", "bookingor"); ?></span>
                                                        </div>
                                                        <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-5 bookingor-col-lg-5 bookingor-col-xl-5">
                                                            <div class="form-control-select">
                                                                <input type="color" name="setting_color_border" value="<?php echo esc_attr(get_option("bookingor_settings_color_border")); ?>">
                                                            </div>
                                                        </div>
                                                        <div class="form-group row align-items-top mb-3 pb-3 bdr-b">
                                                            <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-3 pd-1">
                                                                <label class="h-l-n lft"><?php esc_html_e("Continue Button Background:", "bookingor"); ?></label>
                                                                <span class="info-detail pd-b-1"><?php esc_html_e("Set predefined or use website fonts", "bookingor"); ?></span>
                                                            </div>
                                                            <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-5 bookingor-col-lg-5 bookingor-col-xl-5">
                                                                <div class="form-control-select">
                                                                    <input type="color" name="setting_color_continue_button_background" value="<?php echo esc_attr(get_option('bookingor_settings_color_continue_button_background')); ?>">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group row align-items-top mb-3 pb-3 bdr-b">
                                                            <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-3 pd-1">
                                                                <label class="h-l-n lft"><?php esc_html_e("Continue Button Text Color:", "bookingor"); ?></label>
                                                                <span class="info-detail pd-b-1"><?php esc_html_e("Set predefined or use website fonts", "bookingor"); ?></span>
                                                            </div>
                                                            <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-5 bookingor-col-lg-5 bookingor-col-xl-5">
                                                                <div class="form-control-select">
                                                                    <input type="color" name="setting_color_continue_button_text" value="<?php echo esc_attr(get_option('bookingor_settings_color_continue_button_text')); ?>">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group row align-items-top mb-3 pb-3 bdr-b">
                                                            <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-3 pd-1">
                                                                <label class="h-l-n lft"><?php esc_html_e("Back Button Background:", "bookingor"); ?></label>
                                                                <span class="info-detail pd-b-1"><?php esc_html_e("Set predefined or use website fonts", "bookingor"); ?></span>
                                                            </div>
                                                            <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-5 bookingor-col-lg-5 bookingor-col-xl-5">
                                                                <div class="form-control-select">
                                                                    <input type="color" name="setting_color_back_button_background" value="<?php echo esc_attr(get_option('bookingor_settings_color_back_button_background')); ?>">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group row align-items-top mb-3 pb-3 bdr-b">
                                                            <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-3 pd-1">
                                                                <label class="h-l-n lft"><?php esc_html_e("Back Button Text Color:", "bookingor"); ?></label>
                                                                <span class="info-detail pd-b-1"><?php esc_html_e("Set predefined or use website fonts", "bookingor"); ?></span>
                                                            </div>
                                                            <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-5 bookingor-col-lg-5 bookingor-col-xl-5">
                                                                <div class="form-control-select">
                                                                    <input type="color" name="setting_color_back_button_text" value="<?php echo esc_attr(get_option('bookingor_settings_color_back_button_text')); ?>">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group row align-items-top mb-3 pb-3 bdr-b">
                                                            <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-3 pd-1">
                                                                <label class="h-l-n lft"><?php esc_html_e("Continue Button Text:", "bookingor"); ?></label>
                                                                <span class="info-detail pd-b-1"><?php esc_html_e("Set Text for Continue Button", "bookingor"); ?></span>
                                                            </div>
                                                            <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-5 bookingor-col-lg-5 bookingor-col-xl-5">
                                                                <div class="form-control-select">
                                                                    <input type="text" name="settings_continue_button_text" value="<?php echo esc_attr(get_option('bookingor_settings_continue_button_text')); ?>">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group row align-items-top mb-3 pb-3 bdr-b">
                                                            <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-3 pd-1">
                                                                <label class="h-l-n lft"><?php esc_html_e("Continue Button Text:", "bookingor"); ?></label>
                                                                <span class="info-detail pd-b-1"><?php esc_html_e("Set Text for Back Button", "bookingor"); ?></span>
                                                            </div>
                                                            <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-5 bookingor-col-lg-5 bookingor-col-xl-5">
                                                                <div class="form-control-select">
                                                                    <input type="text" name="settings_back_button_text" value="<?php echo esc_attr(get_option('bookingor_settings_back_button_text')); ?>">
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
                </div>
            </div>
        </div>
    </div>
</form>