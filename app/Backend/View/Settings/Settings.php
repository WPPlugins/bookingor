<?php

use Bookingor\Backend\Controller\Settings\SettingsControl;
use Bookingor\Helper\HelperControl;

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
} ?>
<form id="bp-settings-save">
    <div class="main bookingor">
        <div class="row">
            <div
                class="bookingor-col-md-12 main-top justify-content-between align-content-center mt-5 bookingor-d-flex ">
                <div class="bkinz-m-0 p-r up-heading"><?php esc_html_e('Settings', 'bookingor'); ?></div>
                <div class="main-top-content bookingor-flex  justify-content-end">
                    <div class="right btn-top">
                        <button type="submit"
                            class="status main-top-buttons btn_blue ml-2"><?php esc_html_e('Save', 'bookingor'); ?></button>
                    </div>
                </div>
            </div>
        </div>
        <div class="main-content row">
            <div
                class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-3 bookingor-col-xxl-2 left-f mb-2">
                <ul class="nav nav-pills bookingor-flex " id="myTab" role="tablist" aria-orientation="vertical">
                    <li class="nav-item" role="presentation">
                        <a class="nav-link active" id="basic-tab" data-bs-toggle="pill" href="#basic" role="tab"
                            aria-controls="basic" aria-selected="true"><svg xmlns="http://www.w3.org/2000/svg"
                                class="bookingor-back-icons" viewBox="0 0 2048 2048">
                                <path fill="#000"
                                    d="M1792 569v1038l-832 417l-832-417V569l832-417zM960 296L335 608l625 312l625-312zM256 1528l640 321v-817L256 711zm1408 0V711l-640 321v817z" />
                            </svg> <?php esc_html_e('Basic', 'bookingor'); ?></a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" id="payment-tab" data-bs-toggle="pill" href="#payment" role="tab"
                            aria-controls="payment" aria-selected="false">
                            <svg xmlns="http://www.w3.org/2000/svg" class="bookingor-back-icons" viewBox="0 0 512 512">
                                <path fill="#000"
                                    d="M472 72H40a24.03 24.03 0 0 0-24 24v320a24.03 24.03 0 0 0 24 24h432a24.03 24.03 0 0 0 24-24V96a24.03 24.03 0 0 0-24-24m-8 32v64H48v-64ZM48 408V232h416v176Z" />
                                <path fill="#000" d="M88 312h64v32H88zm96 0h64v32h-64z" />
                            </svg>
                            <?php esc_html_e('Payment', 'bookingor'); ?></a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" id="email-setting-tab" data-bs-toggle="pill" href="#email-setting"
                            role="tab" aria-controls="email-setting" aria-selected="false">
                            <svg xmlns="http://www.w3.org/2000/svg" class="bookingor-back-icons" viewBox="0 0 24 24">
                                <path fill="#000"
                                    d="M2 6a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2zm3.519 0L12 11.671L18.481 6zM20 7.329l-7.341 6.424a1 1 0 0 1-1.318 0L4 7.329V18h16z" />
                            </svg>
                            <?php esc_html_e('Email Settings', 'bookingor'); ?></a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" id="integration-tab" data-bs-toggle="pill" href="#integration" role="tab"
                            aria-controls="integration" aria-selected="false">
                            <svg xmlns="http://www.w3.org/2000/svg" class="bookingor-back-icons" viewBox="0 0 32 32">
                                <path fill="#000"
                                    d="M6.5 4a2.5 2.5 0 1 0 0 5a2.5 2.5 0 0 0 0-5M2 6.5a4.5 4.5 0 1 1 8.31 2.396l3.294 3.294A4.5 4.5 0 0 1 16 11.5c.88 0 1.702.253 2.396.69l3.294-3.294a4.5 4.5 0 1 1 1.414 1.414l-3.294 3.294A4.5 4.5 0 0 1 20.5 16a4.5 4.5 0 0 1-.69 2.396l3.294 3.294a4.5 4.5 0 1 1-1.414 1.414l-3.294-3.294A4.5 4.5 0 0 1 16 20.5a4.5 4.5 0 0 1-2.396-.69l-3.294 3.294a4.5 4.5 0 1 1-1.414-1.414l3.294-3.294A4.5 4.5 0 0 1 11.5 16c0-.88.253-1.702.69-2.396L8.896 10.31A4.5 4.5 0 0 1 2 6.5M25.5 4a2.5 2.5 0 1 0 0 5a2.5 2.5 0 0 0 0-5M4 25.5a2.5 2.5 0 1 0 5 0a2.5 2.5 0 0 0-5 0m12-12a2.5 2.5 0 1 0 0 5a2.5 2.5 0 0 0 0-5m7 12a2.5 2.5 0 1 0 5 0a2.5 2.5 0 0 0-5 0" />
                            </svg>
                            <?php esc_html_e('Integration', 'bookingor'); ?></a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" id="role-settings-tab" data-bs-toggle="pill" href="#role-settings"
                            role="tab" aria-controls="role-settings" aria-selected="false">
                            <svg xmlns="http://www.w3.org/2000/svg" class="bookingor-back-icons" viewBox="0 0 24 24">
                                <path fill="#000"
                                    d="M4 18v-.65c0-.34.16-.66.41-.81C6.1 15.53 8.03 15 10 15c.03 0 .05 0 .08.01c.1-.7.3-1.37.59-1.98c-.22-.02-.44-.03-.67-.03c-2.42 0-4.68.67-6.61 1.82c-.88.52-1.39 1.5-1.39 2.53V20h9.26c-.42-.6-.75-1.28-.97-2zm6-6c2.21 0 4-1.79 4-4s-1.79-4-4-4s-4 1.79-4 4s1.79 4 4 4m0-6c1.1 0 2 .9 2 2s-.9 2-2 2s-2-.9-2-2s.9-2 2-2m10.75 10c0-.22-.03-.42-.06-.63l1.14-1.01l-1-1.73l-1.45.49q-.48-.405-1.08-.63L18 11h-2l-.3 1.49q-.6.225-1.08.63l-1.45-.49l-1 1.73l1.14 1.01c-.03.21-.06.41-.06.63s.03.42.06.63l-1.14 1.01l1 1.73l1.45-.49q.48.405 1.08.63L16 21h2l.3-1.49q.6-.225 1.08-.63l1.45.49l1-1.73l-1.14-1.01c.03-.21.06-.41.06-.63M17 18c-1.1 0-2-.9-2-2s.9-2 2-2s2 .9 2 2s-.9 2-2 2" />
                            </svg>
                            <?php esc_html_e('Role Settings', 'bookingor'); ?></a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" id="license-activation-tab" data-bs-toggle="pill" href="#license-activation"
                            role="tab" aria-controls="role-settings" aria-selected="false">
                            <svg xmlns="http://www.w3.org/2000/svg" class="bookingor-back-icons" viewBox="0 0 24 24">
                                <path fill="none" stroke="#000" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M15 15a6 6 0 1 0-5.743-4.257L9 11l-5.707 5.707a1 1 0 0 0-.293.707V20a1 1 0 0 0 1 1h2a1 1 0 0 0 1-1a1 1 0 0 1 1-1a1 1 0 0 0 1-1a1 1 0 0 1 1-1h.586a1 1 0 0 0 .707-.293L13 15l.257-.257A6 6 0 0 0 15 15m2-6a2 2 0 0 0-2-2" />
                            </svg>
                            <?php esc_html_e('Activation', 'bookingor'); ?></a>
                    </li>
                </ul>
            </div>
            <div
                class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-8 bookingor-col-xxl-10">
                <div class="tab-content">
                    <div class="tab-pane active" id="basic" role="tabpanel" aria-labelledby="basic-tab">
                        <div
                            class="card bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12">
                            <div class="card-header mt-0 p-4">
                                <h3><?php esc_html_e('Basic Settings', 'bookingor'); ?></h3>
                            </div>
                            <div class="card-body p-cards">
                                <div class="two-sides-container ">
                                    <div
                                        class="bookingor-col-12 bookingor-col-sm-10 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12">
                                        <div class="form-group row align-items-top mb-4 pb-3 bdr-b">
                                            <div
                                                class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4  bookingor-col-lg-4 bookingor-col-xl-3 pd-1">
                                                <label
                                                    class="h-l-n"><?php esc_html_e('Default Time Slot Increment Length', 'bookingor'); ?></label>
                                            </div>
                                            <div
                                                class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-8 bookingor-col-xl-8">
                                                <div class="form-control-wrap">
                                                    <div class="input-group">
                                                        <select id="input_time_slot_length"
                                                            class="form-control required"
                                                            name="bpro_settings_default_time_slot">
                                                            <?php
                                                            foreach (HelperControl::default_slot_increment_settings() as $key => $value_select) { ?>
                                                                <option value="<?php echo esc_attr($value_select[0]); ?>">
                                                                    <?php echo esc_html(HelperControl::convert_duration_to_twenty_four_hours($value_select[0])); ?>
                                                                </option>
                                                            <?php
                                                            } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group row align-items-top mb-3 pb-3 bdr-b">
                                            <div
                                                class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-3 pd-1">
                                                <label
                                                    class="h-l-n"><?php esc_html_e('Default Appointment Status', 'bookingor'); ?></label>
                                            </div>
                                            <div
                                                class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-8">
                                                <div class="form-control-select">
                                                    <select class="form-control" name="setting_default_booking_status">
                                                        <option value="approved" <?php echo get_option('bookingor_settings_default_booking_status') === 'approved' ? 'selected' : ''; ?>>
                                                            <?php esc_html_e('Approved', 'bookingor'); ?>
                                                        </option>
                                                        <option value="pending" <?php echo get_option('bookingor_settings_default_booking_status') === 'pending' ? 'selected' : ''; ?>>
                                                            <?php esc_html_e('Pending', 'bookingor'); ?>
                                                        </option>
                                                        <option value="cancel" <?php echo get_option('bookingor_settings_default_booking_status') === 'cancel' ? 'selected' : ''; ?>>
                                                            <?php esc_html_e('Cancel', 'bookingor'); ?>
                                                        </option>
                                                        <option value="rejected" <?php echo get_option('bookingor_settings_default_booking_status') === 'rejected' ? 'selected' : ''; ?>>
                                                            <?php esc_html_e('Rejected', 'bookingor'); ?>
                                                        </option>
                                                        <option value="terminate" <?php echo get_option('bookingor_settings_default_booking_status') === 'terminate' ? 'selected' : ''; ?>>
                                                            <?php esc_html_e('Terminate', 'bookingor'); ?>
                                                        </option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group row align-items-top mb-3 pb-3 bdr-b">
                                            <div
                                                class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-3 pd-1">
                                                <label
                                                    class="h-l-n"><?php esc_html_e('Set Weekly Time Sheet', 'bookingor'); ?></label>
                                            </div>
                                            <div
                                                class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-8">
                                                <div class="form-control-select">
                                                    <select class="form-control"
                                                        name="bookingor_setting_set_default_time_sheet">
                                                        <option value="business-time-sheet" <?php echo get_option('bookingor_settings_default_time_sheet') === 'business-time-sheet' ? 'selected' : ''; ?>>
                                                            <?php esc_html_e('Business Hours', 'bookingor'); ?>
                                                        </option>
                                                        <option value="staff-time-sheet" disabled="disabled">
                                                            <?php esc_html_e('Staff Hours ( Only availale in Pro Verson)', 'bookingor'); ?>
                                                        </option>
                                                        <option value="location-time-sheet" disabled="disabled">
                                                            <?php esc_html_e('Location Hours ( Only availale in Pro Verson)', 'bookingor'); ?>
                                                        </option>
                                                        <option value="services-time-sheet" disabled="disabled">
                                                            <?php esc_html_e('Use Each Service Hour ( Only availale in Pro Verson)', 'bookingor'); ?>
                                                        </option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div
                                        class="bookingor-col-12 bookingor-col-sm-10 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12">
                                        <div class="form-group row align-items-top mb-3 pb-3 bdr-b">
                                            <div
                                                class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-3 pd-1">
                                                <label
                                                    class="h-l-n"><?php esc_html_e('Duration Conversion', 'bookingor'); ?></label>
                                            </div>
                                            <div
                                                class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-8 bookingor-col-xl-4">
                                                <div class="form-control-select">
                                                    <select class="form-control" name="settings_duration_convert">
                                                        <option value="minutes-to-hours" <?php echo get_option('bookingor_settings_convert_duration') === 'minutes-to-hours' ? 'selected' : ''; ?>>
                                                            <?php esc_html_e('Convert Duration (eg. Minutes to Hours)', 'bookingor'); ?>
                                                        </option>
                                                        <option value="minutes-equal-minutes" <?php echo get_option('bookingor_settings_convert_duration') === 'minutes-equal-minutes' ? 'selected' : ''; ?>>
                                                            <?php esc_html_e('Do not Convert Duration', 'bookingor'); ?>
                                                        </option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group row align-items-top mb-3 pb-3 bdr-b">
                                            <div
                                                class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-3 pd-1">
                                                <label
                                                    class="h-l-n"><?php esc_html_e('Date Format', 'bookingor'); ?></label>
                                            </div>
                                            <div
                                                class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-8 bookingor-col-xl-4">
                                                <div class="form-control-select">
                                                    <select class="form-control" name="setting_date_format">
                                                        <option value="m-d-Y" <?php echo get_option('bookingor_date_format') === 'm-d-Y' ? 'selected' : ''; ?>>mm-dd-yyyy</option>
                                                        <option value="d-m-Y" <?php echo get_option('bookingor_date_format') === 'd-m-Y' ? 'selected' : ''; ?>>dd-mm-yyyy</option>
                                                        <option value="Y-m-d" <?php echo get_option('bookingor_date_format') === 'Y-m-d' ? 'selected' : ''; ?>>yyyy-mm-dd</option>
                                                        <option value="m/d/Y" <?php echo get_option('bookingor_date_format') === 'm/d/Y' ? 'selected' : ''; ?>>mm/dd/yyyy</option>
                                                        <option value="d/m/Y" <?php echo get_option('bookingor_date_format') === 'd/m/Y' ? 'selected' : ''; ?>>dd/mm/yyyy</option>
                                                        <option value="Y/d/m" <?php echo get_option('bookingor_date_format') === 'Y/d/m' ? 'selected' : ''; ?>>yyyy/dd/mm</option>
                                                        <option value="M j, Y" <?php echo get_option('bookingor_date_format') === 'M j, Y' ? 'selected' : ''; ?>>
                                                            <?php esc_html_e('Mon, Date, Year (short Dae)', 'bookingor'); ?>
                                                        </option>
                                                        <option value="F j, Y" <?php echo get_option('bookingor_date_format') === 'F j, Y' ? 'selected' : ''; ?>>
                                                            <?php esc_html_e('Week Month Date, Year (Long Date)', 'bookingor'); ?>
                                                        </option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group row align-items-top mb-3 pb-3 bdr-b">
                                            <div
                                                class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-3 pd-1">
                                                <label
                                                    class="h-l-n"><?php esc_html_e('Time Format', 'bookingor'); ?></label>
                                            </div>
                                            <div
                                                class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-8 bookingor-col-xl-4">
                                                <div class="form-control-select">
                                                    <select class="form-control" name="setting_time_format">
                                                        <option value="g:i a" <?php echo get_option('bookingor_time_format') === 'g:i a' ? 'selected' : ''; ?>>12 <?php esc_html_e('Hour', 'bookingor'); ?>
                                                        </option>
                                                        <option value="H:i:s" <?php echo get_option('bookingor_time_format') === 'H:i:s' ? 'selected' : ''; ?>>24 <?php esc_html_e('Hour', 'bookingor'); ?>
                                                        </option>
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
                        <div
                            class="card bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-12 bookingor-col-xl-12">
                            <div class="card-header mt-0 p-4">
                                <h3><?php esc_html_e('Payment', 'bookingor'); ?></h3>
                            </div>
                            <div class="card-body p-cards">
                                <div class="two-sides-container">
                                    <div
                                        class="bookingor-col-12 bookingor-col-sm-10 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12">
                                        <h5><?php esc_html_e('Payment Settings', 'bookingor'); ?></h5>
                                        <div
                                            class="bookingor-col-12 bookingor-col-sm-10 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12">
                                            <div class="row">
                                                <div
                                                    class="form-group  bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-6 bookingor-col-xl-6 align-items-top mb-4">
                                                    <div
                                                        class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-4 pd-1">
                                                        <label
                                                            class="h-l-n"><?php esc_html_e('Currency', 'bookingor'); ?></label>
                                                    </div>
                                                    <div
                                                        class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-8 bookingor-col-xl-8">
                                                        <div class="form-control-select">
                                                            <select class="form-control currency-select2"
                                                                id="setting-country-currency"
                                                                name="settings_country_currency">
                                                                <?php foreach (SettingsControl::Currency_lists() as $code => $currency) {
                                                                    $selected = get_option('bookingor_settings_country_currency') === $code ? 'selected' : ''; ?>
                                                                    <option <?php echo esc_attr($selected); ?>
                                                                        data-symbol="<?php echo esc_attr($currency['symbol']); ?>"
                                                                        value="<?php echo esc_attr($code); ?>">
                                                                        <?php echo esc_html($currency['name']); ?>(<?php echo esc_html($code); ?>)
                                                                    </option>
                                                                <?php
                                                                } ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div
                                                    class="form-group  bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-6 bookingor-col-xl-6 align-items-top mb-4">
                                                    <div
                                                        class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-4 bookingor-col-lg-12 bookingor-col-xl-12 pd-1">
                                                        <label
                                                            class="h-l-n"><?php esc_html_e('Currency Symbol', 'bookingor'); ?></label>
                                                    </div>
                                                    <div
                                                        class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-8 bookingor-col-xl-8">
                                                        <div class="form-control-select">
                                                            <input type="text" class="form-control"
                                                                name="bpro_settings_Country_price_symobl"
                                                                id="setting-country-symbol"
                                                                value="<?php echo esc_attr(get_option('bookingor_settings_currency_symbol') ? get_option('bookingor_settings_currency_symbol') : '$'); ?>">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div
                                            class="bookingor-col-12 bookingor-col-sm-10 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12">
                                            <div class="row">
                                                <div
                                                    class="form-group  bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-6 bookingor-col-xl-6 align-items-top mb-4">
                                                    <div
                                                        class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-4 bookingor-col-lg-12 bookingor-col-xl-12 pd-1">
                                                        <label
                                                            class="h-l-n"><?php esc_html_e('Currency Format', 'bookingor'); ?></label>
                                                    </div>
                                                    <div
                                                        class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-8 bookingor-col-xl-8">
                                                        <div class="form-control-select">
                                                            <select class="form-control"
                                                                name="setting_currency_position">
                                                                <option value="cur-poz-strt-no-sp" <?php echo esc_attr(get_option('bookingor_currency_position_change') === 'cur-poz-strt-no-sp' ? 'selected' : ''); ?>>
                                                                    <?php echo esc_html(get_option('bookingor_settings_currency_symbol')); ?>100
                                                                </option>
                                                                <option value="cur-poz-end-no-sp" <?php echo esc_attr(get_option('bookingor_currency_position_change') === 'cur-poz-end-no-sp' ? 'selected' : ''); ?>>
                                                                    100<?php echo esc_html(get_option('bookingor_settings_currency_symbol')); ?>
                                                                </option>
                                                                <option value="cur-poz-strt-w-sp" <?php echo esc_attr(get_option('bookingor_currency_position_change') === 'cur-poz-strt-w-sp' ? 'selected' : ''); ?>>
                                                                    <?php echo esc_html(get_option('bookingor_settings_currency_symbol')); ?>
                                                                    100
                                                                </option>
                                                                <option value="cur-poz-end-w-sp" <?php echo esc_attr(get_option('bookingor_currency_position_change') === 'cur-poz-end-w-sp' ? 'selected' : ''); ?>>100
                                                                    <?php echo esc_html(get_option('bookingor_settings_currency_symbol')); ?>
                                                                </option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div
                                                    class="form-group  bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-6 bookingor-col-xl-6 align-items-top mb-4">
                                                    <div
                                                        class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-8 pd-1">
                                                        <label
                                                            class="h-l-n"><?php esc_html_e('Currency Decimal', 'bookingor'); ?></label>
                                                    </div>
                                                    <div
                                                        class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-8 bookingor-col-xl-8">
                                                        <div class="form-control-select">
                                                            <select class="form-control"
                                                                name="setting_currency_decimal">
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
                        <div
                            class="card bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12">
                            <div class="card-header mt-0 p-4">
                                <h3><?php esc_html_e('Email', 'bookingor'); ?></h3>
                            </div>
                            <div class="card-body p-cards">
                                <div class="two-sides-container">
                                    <div
                                        class="bookingor-col-12 bookingor-col-sm-10 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12">
                                        <div class="form-group row align-items-top mb-4">
                                            <div
                                                class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4  bookingor-col-lg-4 bookingor-col-xl-4 pd-1">
                                                <label
                                                    class="h-l-n"><?php esc_html_e('Email Setup', 'bookingor'); ?></label>
                                            </div>
                                            <div
                                                class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-8 bookingor-col-xl-8">
                                                <div class="form-control-wrap">
                                                    <div class="input-group">
                                                        <select id="settings-email-setup" class="form-control required"
                                                            name="settings_email_type">
                                                            <?php
                                                            foreach (HelperControl::$email_type as $key => $value) { ?>
                                                                <option id="<?php echo esc_attr($key); ?>"
                                                                    value="<?php echo esc_attr($key); ?>" <?php echo esc_attr((get_option('bookingor_settings_email_type') === $key) ? 'selected' : ''); ?> <?php echo ($key === 'smtp') ? 'disabled' : ''; ?>><?php echo esc_html($value); ?>
                                                                </option>
                                                            <?php }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div id="email-wordpress">
                                            <div class="form-group row align-items-top mb-4">
                                                <div
                                                    class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4  bookingor-col-lg-4 bookingor-col-xl-4 pd-1">
                                                    <label
                                                        class="h-l-n"><?php esc_html_e('Sender Email', 'bookingor'); ?></label>
                                                </div>
                                                <div
                                                    class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-8 bookingor-col-xl-8">
                                                    <div class="form-control-wrap">
                                                        <div class="input-group">
                                                            <input class="form-control" name="setting_wp_sender_email"
                                                                value="<?php echo esc_attr((get_option('bookingor_settings_wp_email_sender') !== '') ? get_option('bookingor_settings_wp_email_sender') : get_option('admin_email')); ?>"
                                                                type="email">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group row align-items-top mb-4">
                                                <div
                                                    class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4  bookingor-col-lg-4 bookingor-col-xl-4 pd-1">
                                                    <label
                                                        class="h-l-n"><?php esc_html_e('Sender Name', 'bookingor'); ?></label>
                                                </div>
                                                <div
                                                    class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-8 bookingor-col-xl-8">
                                                    <div class="form-control-wrap">
                                                        <div class="input-group">
                                                            <input class="form-control"
                                                                name="setting_wp_email_sender_name"
                                                                value="<?php echo esc_attr((get_option('bookingor_settings_wp_sender_name') !== '') ? get_option('bookingor_settings_wp_sender_name') : get_option('blogname')); ?>"
                                                                type="text">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <button type="button" class="bookingor-btn bookingor-btn-primary test-setting-emails"
                                                data-email="test-wp-mail"><?php esc_html_e('Test Email Wp Mail', 'bookingor'); ?></button>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane" id="integration" role="tabpanel" aria-labelledby="integration-tab">
                        <div
                            class="card bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12">
                            <div class="card-header mt-0 p-4">
                                <h3><?php esc_html_e('Integrations', 'bookingor'); ?></h3>
                            </div>
                            <div class="bookingor card-body p-cards">
                                <div
                                    class="bookingor-col-12 bookingor-col-sm-10 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12">
                                    <div>
                                        <div>
                                            <ul class="nav n-resp nav-pills n-links" id="setting-integrations-tabs"
                                                role="tablist">
                                                <li class="nav-item" role="presentation">
                                                    <a class="ank-links" id="paypal-tab" data-bs-toggle="pill"
                                                        role="tab" aria-controls="paypal" aria-selected="true"
                                                        href="#paypal"
                                                        class="ank-links active-ank"><?php esc_html_e('PayPal', 'bookingor'); ?></a>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <a class="ank-links" id="stripe-integration-tab"
                                                        data-bs-toggle="pill" role="tab"
                                                        aria-controls="stripe-integration" aria-selected="false"
                                                        href="#stripe-integration"
                                                        class="ank-links"><?php esc_html_e('Stripe', 'bookingor'); ?></a>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <a class="ank-links" id="google-calendar-tab" data-bs-toggle="pill"
                                                        role="tab" aria-controls="google-calendar" aria-selected="false"
                                                        href="#google-calendar"
                                                        class="ank-links"><?php esc_html_e('Google Calender', 'bookingor'); ?></a>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <a class="ank-links" id="zoom-meeting-tab" data-bs-toggle="pill"
                                                        role="tab" aria-controls="zoom-meeting" aria-selected="false"
                                                        href="#zoom-meeting"
                                                        class="ank-links"><?php esc_html_e('Zoom', 'bookingor'); ?></a>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <a class="ank-links" id="google-maps-tab" data-bs-toggle="pill"
                                                        role="tab" aria-controls="google-maps" aria-selected="false"
                                                        href="#google-maps"
                                                        class="ank-links"><?php esc_html_e('Google Maps', 'bookingor'); ?></a>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <a class="ank-links" id="woocommerce-payment-tab"
                                                        data-bs-toggle="pill" role="tab"
                                                        aria-controls="woocommerce-payment" aria-selected="false"
                                                        href="#woocommerce-payment"
                                                        class="ank-links"><?php esc_html_e('WooCommerce', 'bookingor'); ?></a>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <a class="ank-links" id="twilio-sms-integration-tab"
                                                        data-bs-toggle="pill" role="tab"
                                                        aria-controls="twilio-sms-integration" aria-selected="false"
                                                        href="#twilio-sms-integration"
                                                        class="ank-links"><?php esc_html_e('twilio', 'bookingor'); ?></a>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <a class="ank-links" id="whatsapp-message-integration-tab"
                                                        data-bs-toggle="pill" role="tab"
                                                        aria-controls="whatsapp-message-integration"
                                                        aria-selected="false" href="#whatsapp-message-integration"
                                                        class="ank-links"><?php esc_html_e('Whatsapp', 'bookingor'); ?></a>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="tab-content all-tabs">
                                            <div class="tab-pane fade bookingor-required-license" id="paypal" role="tabpanel" aria-labelledby="paypal-tab">
                                                <div class="bookingor-col-xl-6 bookingor-col-lg-6 bookingor-col-md-12 bookingor-col-sm-12 bookingor-col-12"
                                                    id="paypal-sandbox-api">
                                                    <div class="main-bd">
                                                        <div class="h-ct">
                                                            <div class="inte-inner-h">
                                                                <div>
                                                                    <h6><?php esc_html_e('Paypal Stand box API', 'bookingor'); ?>
                                                                    </h6>
                                                                </div>
                                                                <div class="service-tier-toggle">
                                                                    <label class="switch">
                                                                        <input type="checkbox"
                                                                            name="payment_paypal_active" tabindex="0"
                                                                            value="<?php echo esc_attr(get_option('bookingor_settings_paypal_sandbox')); ?>"
                                                                            id="paypal-toggle">
                                                                        <span class="slider round"></span>
                                                                    </label>
                                                                    <span
                                                                        class="switch-text"><?php esc_html_e('Disabled', 'bookingor'); ?></span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="dis-yes" id="setting-paypal-sandbox-active">
                                                            <div class="form-group row align-items-center mb-2 mt-2">
                                                                <div
                                                                    class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4  bookingor-col-lg-4 bookingor-col-xl-4 pd-1">
                                                                    <label
                                                                        class="h-l-n"><?php esc_html_e('Paypal Public Key', 'bookingor'); ?></label>
                                                                </div>
                                                                <div
                                                                    class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-7">
                                                                    <input type="text"
                                                                        class="form-control align-self-start"
                                                                        id="payment-paypal-public-key"
                                                                        name="payment_paypal_sandbox_client_id"
                                                                        placeholder="Add Public Key"
                                                                        value="<?php echo esc_attr(get_option('bookingor_settings_paypal_sandbox_client_id')); ?>">
                                                                </div>
                                                            </div>
                                                            <div class="form-group row align-items-center mb-2">
                                                                <div
                                                                    class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4  bookingor-col-lg-4 bookingor-col-xl-4 pd-1">
                                                                    <label
                                                                        class="h-l-n"><?php esc_html_e('Paypal Secret Key', 'bookingor'); ?></label>
                                                                </div>
                                                                <div
                                                                    class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-7">
                                                                    <input type="text"
                                                                        class="form-control align-self-start"
                                                                        id="payment-paypal-client-secret"
                                                                        name="payment_paypal_sandbox_client_secret"
                                                                        placeholder="Add Secret Key"
                                                                        value="<?php echo esc_attr(get_option('bookingor_settings_paypal_sandbox_client_secret')); ?>">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="bookingor-col-xl-6 bookingor-col-lg-6 bookingor-col-md-12 bookingor-col-sm-12 bookingor-col-12"
                                                    id="paypal-live-api">
                                                    <div class="main-bd">
                                                        <div class="h-ct">
                                                            <div class="inte-inner-h">
                                                                <div>
                                                                    <h6><?php esc_html_e('Paypal Live API', 'bookingor'); ?>
                                                                    </h6>
                                                                </div>
                                                                <div class="service-tier-toggle">
                                                                    <label class="switch">
                                                                        <input type="checkbox"
                                                                            name="payment_paypal_active" tabindex="0"
                                                                            value="<?php echo esc_attr(get_option('bookingor_settings_paypal_active')); ?>"
                                                                            id="paypal-live-toggle">
                                                                        <span class="slider round"></span>
                                                                    </label>
                                                                    <span
                                                                        class="switch-text"><?php esc_html_e('Disabled', 'bookingor'); ?></span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="dis-yes" id="setting-paypal-live-active">
                                                            <div class="form-group row align-items-center mb-2 mt-2">
                                                                <div
                                                                    class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4  bookingor-col-lg-4 bookingor-col-xl-4 pd-1">
                                                                    <label
                                                                        class="h-l-n"><?php esc_html_e('Paypal Public Key', 'bookingor'); ?></label>
                                                                </div>
                                                                <div
                                                                    class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-7">
                                                                    <input type="text"
                                                                        class="form-control align-self-start"
                                                                        id="payment-paypal-live-public-key"
                                                                        name="payment_paypal_live_client_id"
                                                                        placeholder="Add Public Key"
                                                                        value="<?php echo esc_attr(get_option('bookingor_settings_paypal_live_client_id')); ?>">
                                                                </div>
                                                            </div>
                                                            <div class="form-group row align-items-center mb-2">
                                                                <div
                                                                    class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4  bookingor-col-lg-4 bookingor-col-xl-4 pd-1">
                                                                    <label
                                                                        class="h-l-n"><?php esc_html_e('Paypal Secret Key', 'bookingor'); ?></label>
                                                                </div>
                                                                <div
                                                                    class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-7">
                                                                    <input type="text"
                                                                        class="form-control align-self-start"
                                                                        id="payment-paypal-live-client-secret"
                                                                        name="payment_paypal_live_client_secret"
                                                                        placeholder="Add Secret Key"
                                                                        value="<?php echo esc_attr(get_option('bookingor_settings_paypal_live_client_secret')); ?>">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tab-pane fade bookingor-required-license" id="stripe-integration" role="tabpanel"
                                                aria-labelledby="stripe-integration-tab">
                                                <div class="bookingor-col-xl-6 bookingor-col-lg-6 bookingor-col-md-12 bookingor-col-sm-12 bookingor-col-12"
                                                    id="strip-sandbox-api">
                                                    <div class="main-bd">
                                                        <div class="h-ct">
                                                            <div class="inte-inner-h">
                                                                <div>
                                                                    <h6><?php esc_html_e('Stripe Stand box API', 'bookingor'); ?>
                                                                    </h6>
                                                                </div>
                                                                <div class="service-tier-toggle">
                                                                    <label class="switch">
                                                                        <input type="checkbox"
                                                                            name="payment_stripe_sandbox" tabindex="0"
                                                                            value=""
                                                                            id="stripe-toggle">
                                                                        <span class="slider round"></span>
                                                                    </label>
                                                                    <span
                                                                        class="switch-text"><?php esc_html_e('Disabled', 'bookingor'); ?></span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="dis-yes" id="setting-stripe-sandbox-active">
                                                            <div class="form-group row align-items-center mb-2 mt-2">
                                                                <div
                                                                    class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4  bookingor-col-lg-4 bookingor-col-xl-4 pd-1">
                                                                    <label
                                                                        class="h-l-n"><?php esc_html_e('Stripe Public Key', 'bookingor'); ?></label>
                                                                </div>
                                                                <div
                                                                    class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-7">
                                                                    <input type="text"
                                                                        class="form-control align-self-start"
                                                                        id="payment-stripe-public-key"
                                                                        name="payment_stripe_sandbox_public_key"
                                                                        placeholder="Add Public Key"
                                                                        value="">
                                                                </div>
                                                            </div>
                                                            <div class="form-group row align-items-center mb-2">
                                                                <div
                                                                    class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4  bookingor-col-lg-4 bookingor-col-xl-4 pd-1">
                                                                    <label
                                                                        class="h-l-n"><?php esc_html_e('Stripe Secret Key', 'bookingor'); ?></label>
                                                                </div>
                                                                <div
                                                                    class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-7">
                                                                    <input type="text"
                                                                        class="form-control align-self-start"
                                                                        id="payment-stripe-client-secret"
                                                                        name="payment_stripe_sandbox_secret_key"
                                                                        placeholder="Add Secret Key"
                                                                        value="">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="bookingor-col-xl-6 bookingor-col-lg-6 bookingor-col-md-12 bookingor-col-sm-12 bookingor-col-12"
                                                    id="strip-live-api">
                                                    <div class="main-bd">
                                                        <div class="h-ct">
                                                            <div class="inte-inner-h">
                                                                <div>
                                                                    <h6><?php esc_html_e('Stripe Live API', 'bookingor'); ?>
                                                                    </h6>
                                                                </div>
                                                                <div class="service-tier-toggle">
                                                                    <label class="switch">
                                                                        <input type="checkbox"
                                                                            name="payment_stripe_active" tabindex="0"
                                                                            value="<?php echo esc_attr(get_option('bookingor_settings_stripe_active')); ?>"
                                                                            id="stripe-live-toggle">
                                                                        <span class="slider round"></span>
                                                                    </label>
                                                                    <span
                                                                        class="switch-text"><?php esc_html_e('Disabled', 'bookingor'); ?></span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="dis-yes" id="setting-stripe-live-active">
                                                            <div class="form-group row align-items-center mb-2 mt-2">
                                                                <div
                                                                    class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4  bookingor-col-lg-4 bookingor-col-xl-4 pd-1">
                                                                    <label
                                                                        class="h-l-n"><?php esc_html_e('Stripe Public Key', 'bookingor'); ?></label>
                                                                </div>
                                                                <div
                                                                    class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-7">
                                                                    <input type="text"
                                                                        class="form-control align-self-start"
                                                                        id="payment-stripe-live-public-key"
                                                                        name="payment_stripe_live_public_key"
                                                                        placeholder="Add Public Key"
                                                                        value="<?php echo esc_attr(get_option('bookingor_settings_stripe_live_public_key')); ?>">
                                                                </div>
                                                            </div>
                                                            <div class="form-group row align-items-center mb-2">
                                                                <div
                                                                    class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4  bookingor-col-lg-4 bookingor-col-xl-4 pd-1">
                                                                    <label
                                                                        class="h-l-n"><?php esc_html_e('Stripe Secret Key', 'bookingor'); ?></label>
                                                                </div>
                                                                <div
                                                                    class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-7">
                                                                    <input type="text"
                                                                        class="form-control align-self-start"
                                                                        id="payment-stripe-live-client-secret"
                                                                        name="payment_stripe_live_secret_key"
                                                                        placeholder="Add Secret Key"
                                                                        value="<?php echo esc_attr(get_option('bookingor_settings_stripe_live_secret_key')); ?>">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tab-pane fade bookingor-required-license" id="google-calendar" role="tabpanel"
                                                aria-labelledby="google-calendar-tab">
                                                <div class="row">
                                                    <div class="bookingor-col-xl-12 bookingor-col-lg-12 bookingor-col-md-12 bookingor-col-sm-12 bookingor-col-12"
                                                        id="google-api">
                                                        <div class="main-bd">
                                                            <div class="h-ct">
                                                                <div class="inte-inner-h">
                                                                    <div>
                                                                        <h6><?php esc_html_e('Google Calendar API', 'bookingor'); ?>
                                                                        </h6>
                                                                    </div>
                                                                    <div class="service-tier-toggle">
                                                                        <label class="switch">
                                                                            <input type="checkbox"
                                                                                name="google_calendar_active"
                                                                                tabindex="0"
                                                                                value="<?php echo esc_attr(get_option('bookingor_settings_google_calendar_active')); ?>"
                                                                                id="google-calendar-toggle">
                                                                            <span class="slider round"></span>
                                                                        </label>
                                                                        <span
                                                                            class="switch-text"><?php esc_html_e('Disabled', 'bookingor'); ?></span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="dis-yes" id="setting-google-active">
                                                                <div
                                                                    class="form-group row align-items-center mb-2 mt-2">
                                                                    <div
                                                                        class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4  bookingor-col-lg-4 bookingor-col-xl-4 pd-1">
                                                                        <label
                                                                            class="h-l-n"><?php esc_html_e('Client ID', 'bookingor'); ?></label>
                                                                    </div>
                                                                    <div
                                                                        class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-7">
                                                                        <input type="text"
                                                                            class="form-control align-self-start"
                                                                            id="google-calendar-client-id"
                                                                            name="google_calendar_client_id"
                                                                            placeholder="Add Public Key"
                                                                            value="<?php echo esc_attr(get_option('bookingor_settings_google_calendar_client_id')); ?>">
                                                                    </div>
                                                                </div>
                                                                <div class="form-group row align-items-center mb-2">
                                                                    <div
                                                                        class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4  bookingor-col-lg-4 bookingor-col-xl-4 pd-1">
                                                                        <label
                                                                            class="h-l-n"><?php esc_html_e('Client Secret Key', 'bookingor'); ?></label>
                                                                    </div>
                                                                    <div
                                                                        class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-7">
                                                                        <input type="text"
                                                                            class="form-control align-self-start"
                                                                            id="google-calendar-client-secret"
                                                                            name="google_calendar_client_secret"
                                                                            placeholder="Add Secret Key"
                                                                            value="<?php echo esc_attr(get_option('bookingor_settings_google_calendar_client_secret')); ?>">
                                                                    </div>
                                                                </div>
                                                                <div class="form-group row align-items-center mb-2">
                                                                    <div
                                                                        class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4  bookingor-col-lg-4 bookingor-col-xl-4 pd-1">
                                                                        <label
                                                                            class="h-l-n"><?php esc_html_e('Staff Admin Redirect URI', 'bookingor'); ?></label>
                                                                    </div>
                                                                    <div
                                                                        class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-7">
                                                                        <input type="text"
                                                                            class="form-control align-self-start"
                                                                            id="google-calendar-redirect-uri"
                                                                            name="google_calendar_redirect_uri"
                                                                            placeholder="URL"
                                                                            value="<?php echo esc_attr(get_option('bookingor_settings_google_calendar_redirect_uri') ?: admin_url('admin.php?page=bookingor-staff')); ?>">
                                                                    </div>
                                                                </div>
                                                                <div class="form-group row align-items-center mb-2">
                                                                    <div
                                                                        class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4  bookingor-col-lg-4 bookingor-col-xl-4 pd-1">
                                                                        <label
                                                                            class="h-l-n"><?php esc_html_e('Frontend Login Redirect URI', 'bookingor'); ?></label>
                                                                    </div>
                                                                    <div
                                                                        class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-7">
                                                                        <input type="text"
                                                                            class="form-control align-self-start"
                                                                            id="google-calendar-frontend-redirect-uri"
                                                                            name="google_calendar_frontend_redirect_uri"
                                                                            placeholder="URL"
                                                                            value="<?php echo esc_attr(get_option('bookingor_settings_google_calendar_frontend_redirect_uri') ?: home_url('/')); ?>">
                                                                    </div>
                                                                </div>
                                                                <div class="form-group row align-items-center mb-2">
                                                                    <div
                                                                        class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4  bookingor-col-lg-4 bookingor-col-xl-4 pd-1">
                                                                        <label
                                                                            class="h-l-n"><?php esc_html_e('Enable Google Meet', 'bookingor'); ?></label>
                                                                    </div>
                                                                    <div
                                                                        class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-7">
                                                                        <div class="service-tier-toggle">
                                                                            <label class="switch">
                                                                                <input type="checkbox"
                                                                                    name="google_meet_active"
                                                                                    tabindex="0"
                                                                                    value="<?php echo esc_attr(get_option('bookingor_settings_google_meet_active')); ?>"
                                                                                    id="google-meet-toggle">
                                                                                <span class="slider round"></span>
                                                                            </label>
                                                                            <span
                                                                                class="switch-text"><?php esc_html_e('Disabled', 'bookingor'); ?></span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="form-group row align-items-center mb-2">
                                                                    <div
                                                                        class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4  bookingor-col-lg-4 bookingor-col-xl-4 pd-1">
                                                                        <label
                                                                            class="h-l-n"><?php esc_html_e('Add Attendee to Google Calendar', 'bookingor'); ?></label>
                                                                    </div>
                                                                    <div
                                                                        class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-7">
                                                                        <div class="service-tier-toggle">
                                                                            <label class="switch">
                                                                                <input type="checkbox" tabindex="0"
                                                                                    value="<?php echo esc_attr(get_option('')); ?>"
                                                                                    id="google-attendee-toggle">
                                                                                <span class="slider round"></span>
                                                                            </label>
                                                                            <span
                                                                                class="switch-text"><?php esc_html_e('Disabled', 'bookingor'); ?></span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="form-group row align-items-center mb-2">
                                                                    <div
                                                                        class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4  bookingor-col-lg-4 bookingor-col-xl-4 pd-1">
                                                                        <label
                                                                            class="h-l-n"><?php esc_html_e('Customer view other Attendees', 'bookingor'); ?></label>
                                                                    </div>
                                                                    <div
                                                                        class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-7">
                                                                        <div class="service-tier-toggle">
                                                                            <label class="switch">
                                                                                <input type="checkbox" tabindex="0"
                                                                                    value="<?php echo esc_attr(get_option('')); ?>"
                                                                                    id="customer-attendee-toggle">
                                                                                <span class="slider round"></span>
                                                                            </label>
                                                                            <span
                                                                                class="switch-text"><?php esc_html_e('Disabled', 'bookingor'); ?></span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div
                                                                    class="bookingor-col-xl-12 bookingor-col-lg-12 bookingor-col-md-12 bookingor-col-sm-12 bookingor-col-12">
                                                                    <div class="main-bd">
                                                                        <div class="h-ct">
                                                                            <div class="inte-inner-h">
                                                                                <div>
                                                                                    <h6><?php esc_html_e('Google Calender Preview Setting', 'bookingor'); ?>
                                                                                    </h6>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="row">
                                                                            <div
                                                                                class="bookingor-col-xl-9 bookingor-col-lg-9 bookingor-col-md-12 bookingor-col-sm-12 bookingor-col-12">
                                                                                <div
                                                                                    id="setting-google-calendar-active">
                                                                                    <div
                                                                                        class="form-group row align-items-center mb-2 mt-2">
                                                                                        <div
                                                                                            class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4  bookingor-col-lg-4 bookingor-col-xl-4 pd-1">
                                                                                            <label
                                                                                                class="h-l-n"><?php esc_html_e('Title', 'bookingor'); ?></label>
                                                                                        </div>
                                                                                        <div
                                                                                            class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-8 bookingor-col-xl-8">
                                                                                            <input type="text"
                                                                                                class="form-control align-self-start"
                                                                                                id="google-calendar-event-title"
                                                                                                name="google_calendar_event_title"
                                                                                                placeholder="Title"
                                                                                                value="<?php echo esc_attr(get_option('bookingor_settings_google_calendar_event_title') === "" ? "[#service_name]" : get_option('bookingor_settings_google_calendar_event_title')); ?>">
                                                                                        </div>
                                                                                    </div>
                                                                                    <div
                                                                                        class="form-group row align-items-center mb-2">
                                                                                        <div
                                                                                            class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4  bookingor-col-lg-4 bookingor-col-xl-4 pd-1">
                                                                                            <label
                                                                                                class="h-l-n"><?php esc_html_e('Description', 'bookingor'); ?></label>
                                                                                        </div>
                                                                                        <div
                                                                                            class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-8 bookingor-col-xl-8">
                                                                                            <textarea
                                                                                                class="form-control align-self-start"
                                                                                                id="google-calendar-event-description"
                                                                                                name="google_calendar_event_description"
                                                                                                placeholder="Description"><?php echo esc_html(get_option('bookingor_settings_google_calendar_event_description') === "" ? "Appointment from [#customer_first_name] [#customer_last_name] on [#book_date] at [#book_start_time] - [#book_end_time]" : get_option('bookingor_settings_google_calendar_event_description')); ?></textarea>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div
                                                                                class="bookingor-col-xl-3 bookingor-col-lg-3 bookingor-col-md-12 bookingor-col-sm-12 bookingor-col-12">
                                                                                <div class="accordion accordion-flush"
                                                                                    id="accordionFlushExample2">
                                                                                    <div class="g-api-acodin">
                                                                                        <h2 class="accordion-header">
                                                                                            <button
                                                                                                class="accordion-button acc-btn collapsed"
                                                                                                type="button"
                                                                                                data-bs-toggle="collapse"
                                                                                                data-bs-target="#string-category"
                                                                                                aria-expanded="false"
                                                                                                aria-controls="string-category">
                                                                                                Category
                                                                                            </button>
                                                                                        </h2>
                                                                                        <div id="string-category"
                                                                                            class="accordion-collapse collapse"
                                                                                            aria-labelledby="string-category"
                                                                                            data-bs-parent="#accordionFlushExample">
                                                                                            <div>
                                                                                                <ul>
                                                                                                    <li><?php esc_html_e('[#category_name]', 'bookingor'); ?>
                                                                                                    </li>

                                                                                                </ul>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="g-api-acodin">
                                                                                        <h2 class="accordion-header">
                                                                                            <button
                                                                                                class="accordion-button acc-btn collapsed"
                                                                                                type="button"
                                                                                                data-bs-toggle="collapse"
                                                                                                data-bs-target="#string-services"
                                                                                                aria-expanded="false"
                                                                                                aria-controls="string-services">
                                                                                                Services
                                                                                            </button>
                                                                                        </h2>
                                                                                        <div id="string-services"
                                                                                            class="accordion-collapse collapse"
                                                                                            aria-labelledby="string-services"
                                                                                            data-bs-parent="#accordionFlushExample">
                                                                                            <div>
                                                                                                <ul>

                                                                                                    <li><?php echo esc_html_e('[#service_name]', 'bookingor'); ?>
                                                                                                    </li>
                                                                                                    <li><?php echo esc_html_e('[#service_description]', 'bookingor'); ?>
                                                                                                    </li>
                                                                                                    <li><?php echo esc_html_e('[#service_cost]', 'bookingor'); ?>
                                                                                                    </li>
                                                                                                    <li><?php echo esc_html_e('[#service_deposit]', 'bookingor'); ?>
                                                                                                    </li>
                                                                                                    <li><?php echo esc_html_e('[#service_deposit_type]', 'bookingor'); ?>
                                                                                                    </li>
                                                                                                    <li><?php echo esc_html_e('[#service_tax]', 'bookingor'); ?>
                                                                                                    </li>
                                                                                                    <li><?php echo esc_html_e('[#service_duration]', 'bookingor'); ?>
                                                                                                    </li>
                                                                                                    <li><?php echo esc_html_e('[#service_duration_type]', 'bookingor'); ?>
                                                                                                    </li>
                                                                                                    <li><?php echo esc_html_e('[#timeslot_length]', 'bookingor'); ?>
                                                                                                    </li>
                                                                                                    <li><?php echo esc_html_e('[#service_slot_increment]', 'bookingor'); ?>
                                                                                                    </li>
                                                                                                    <li><?php echo esc_html_e('[#padding_before]', 'bookingor'); ?>
                                                                                                    </li>
                                                                                                    <li><?php echo esc_html_e('[#padding_after]', 'bookingor'); ?>
                                                                                                    </li>
                                                                                                    <li><?php echo esc_html_e('[#service_capacity_min]', 'bookingor'); ?>
                                                                                                    </li>
                                                                                                    <li><?php echo esc_html_e('[#service_capacity_max]', 'bookingor'); ?>
                                                                                                    </li>
                                                                                                    <li><?php echo esc_html_e('[#recurring_status]', 'bookingor'); ?>
                                                                                                    </li>
                                                                                                    <li><?php echo esc_html_e('[#recurring_type]', 'bookingor'); ?>
                                                                                                    </li>
                                                                                                    <li><?php echo esc_html_e('[#recurring_payment]', 'bookingor'); ?>
                                                                                                    </li>
                                                                                                    <li><?php echo esc_html_e('[#status]', 'bookingor'); ?>
                                                                                                    </li>
                                                                                                    <li><?php echo esc_html_e('[#currency_symbol]', 'bookingor'); ?>
                                                                                                    </li>
                                                                                                </ul>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="g-api-acodin">
                                                                                        <h2 class="accordion-header">
                                                                                            <button
                                                                                                class="accordion-button acc-btn collapsed"
                                                                                                type="button"
                                                                                                data-bs-toggle="collapse"
                                                                                                data-bs-target="#string-staff"
                                                                                                aria-expanded="false"
                                                                                                aria-controls="string-staff">
                                                                                                Staff
                                                                                            </button>
                                                                                        </h2>
                                                                                        <div id="string-staff"
                                                                                            class="accordion-collapse collapse"
                                                                                            aria-labelledby="string-staff"
                                                                                            data-bs-parent="#accordionFlushExample">
                                                                                            <ul>
                                                                                                <li><?php echo esc_html_e("[#staff_first_name]", 'bookingor'); ?>
                                                                                                </li>
                                                                                                <li><?php echo esc_html_e("[#staff_last_name]", 'bookingor'); ?>
                                                                                                </li>
                                                                                                <li><?php echo esc_html_e("[#staff_email]", 'bookingor'); ?>
                                                                                                </li>
                                                                                                <li><?php echo esc_html_e("[#staff_phone]", 'bookingor'); ?>
                                                                                                </li>
                                                                                                <li><?php echo esc_html_e("[#status]", 'bookingor'); ?>
                                                                                                </li>
                                                                                            </ul>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="g-api-acodin">
                                                                                        <h2 class="accordion-header">
                                                                                            <button
                                                                                                class="accordion-button acc-btn collapsed"
                                                                                                type="button"
                                                                                                data-bs-toggle="collapse"
                                                                                                data-bs-target="#string-customer"
                                                                                                aria-expanded="false"
                                                                                                aria-controls="string-customer">
                                                                                                Customer
                                                                                            </button>
                                                                                        </h2>
                                                                                        <div id="string-customer"
                                                                                            class="accordion-collapse collapse"
                                                                                            aria-labelledby="string-customer"
                                                                                            data-bs-parent="#accordionFlushExample">
                                                                                            <div>
                                                                                                <ul>
                                                                                                    <li><?php echo esc_html_e('[#customer_first_name]', 'bookingor'); ?>
                                                                                                    </li>
                                                                                                    <li><?php echo esc_html_e('[#customer_last_name]', 'bookingor'); ?>
                                                                                                    </li>
                                                                                                    <li><?php echo esc_html_e('[#customer_email]', 'bookingor'); ?>
                                                                                                    </li>
                                                                                                    <li><?php echo esc_html_e('[#customer_phone]', 'bookingor'); ?>
                                                                                                    </li>
                                                                                                </ul>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="g-api-acodin">
                                                                                        <h2 class="accordion-header">
                                                                                            <button
                                                                                                class="accordion-button acc-btn collapsed"
                                                                                                type="button"
                                                                                                data-bs-toggle="collapse"
                                                                                                data-bs-target="#string-appointment"
                                                                                                aria-expanded="false"
                                                                                                aria-controls="string-appointment">
                                                                                                Appointment
                                                                                            </button>
                                                                                        </h2>
                                                                                        <div id="string-appointment"
                                                                                            class="accordion-collapse collapse"
                                                                                            aria-labelledby="string-appointment"
                                                                                            data-bs-parent="#accordionFlushExample">
                                                                                            <div>
                                                                                                <ul>
                                                                                                    <li><?php echo esc_html_e('[#book_start_time]', 'bookingor'); ?>
                                                                                                    </li>
                                                                                                    <li><?php echo esc_html_e('[#book_end_time]', 'bookingor'); ?>
                                                                                                    </li>
                                                                                                    <li><?php echo esc_html_e('[#book_date]', 'bookingor'); ?>
                                                                                                    </li>
                                                                                                    <li><?php echo esc_html_e('[#book_discount_price]', 'bookingor'); ?>
                                                                                                    </li>
                                                                                                    <li><?php echo esc_html_e('[#book_status]', 'bookingor'); ?>
                                                                                                    </li>
                                                                                                    <li><?php echo esc_html_e('[#book_tax_amount]', 'bookingor'); ?>
                                                                                                    </li>
                                                                                                    <li><?php echo esc_html_e('[#book_payment_method]', 'bookingor'); ?>
                                                                                                    </li>
                                                                                                    <li><?php echo esc_html_e('[#book_paid_amount]', 'bookingor'); ?>
                                                                                                    </li>
                                                                                                </ul>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="g-api-acodin">
                                                                                        <h2 class="accordion-header">
                                                                                            <button
                                                                                                class="accordion-button acc-btn collapsed"
                                                                                                type="button"
                                                                                                data-bs-toggle="collapse"
                                                                                                data-bs-target="#string-location"
                                                                                                aria-expanded="false"
                                                                                                aria-controls="string-location">
                                                                                                Location
                                                                                            </button>
                                                                                        </h2>
                                                                                        <div id="string-location"
                                                                                            class="accordion-collapse collapse"
                                                                                            aria-labelledby="string-location"
                                                                                            data-bs-parent="#accordionFlushExample">
                                                                                            <div>
                                                                                                <ul>
                                                                                                    <li><?php echo esc_html_e('[#location_name]', 'bookingor'); ?>
                                                                                                    </li>
                                                                                                    <li><?php echo esc_html_e('[#location_country]', 'bookingor'); ?>
                                                                                                    </li>
                                                                                                    <li><?php echo esc_html_e('[#location_city]', 'bookingor'); ?>
                                                                                                    </li>
                                                                                                    <li><?php echo esc_html_e('[#location_address]', 'bookingor'); ?>
                                                                                                    </li>
                                                                                                    <li><?php echo esc_html_e('[#location_phone]', 'bookingor'); ?>
                                                                                                    </li>
                                                                                                </ul>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="g-api-acodin">
                                                                                        <h2 class="accordion-header"
                                                                                            id="flush-headingThree">
                                                                                            <button
                                                                                                class="accordion-button acc-btn collapsed"
                                                                                                type="button"
                                                                                                data-bs-toggle="collapse"
                                                                                                data-bs-target="#string-business"
                                                                                                aria-expanded="false"
                                                                                                aria-controls="string-business"><?php esc_html_e('Business Details', 'bookingor'); ?></button>
                                                                                        </h2>
                                                                                        <div id="string-business"
                                                                                            class="accordion-collapse collapse"
                                                                                            aria-labelledby="string-business"
                                                                                            data-bs-parent="#accordionFlushExample">
                                                                                            <div>
                                                                                                <ul>
                                                                                                    <li><?php echo esc_html_e('[#business_name]', 'bookingor'); ?>
                                                                                                    </li>
                                                                                                    <li><?php echo esc_html_e('[#business_email]', 'bookingor'); ?>
                                                                                                    </li>
                                                                                                    <li><?php echo esc_html_e('[#business_phone]', 'bookingor'); ?>
                                                                                                    </li>
                                                                                                    <li><?php echo esc_html_e('[#business_website]', 'bookingor'); ?>
                                                                                                    </li>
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
                                            <div class="tab-pane fade bookingor-required-license" id="zoom-meeting" role="tabpanel"
                                                aria-labelledby="zoom-meeting-tab">
                                                <div class="bookingor-col-xl-6 bookingor-col-lg-6 bookingor-col-md-12 bookingor-col-sm-12 bookingor-col-12"
                                                    id="strip-sandbox-api">
                                                    <div class="main-bd">
                                                        <div class="h-ct">
                                                            <div class="inte-inner-h">
                                                                <div>
                                                                    <h6><?php esc_html_e('Zoom ', 'bookingor'); ?>
                                                                    </h6>
                                                                </div>
                                                                <div class="service-tier-toggle">
                                                                    <label class="switch">
                                                                        <input type="checkbox" name="sms_twilio_live"
                                                                            tabindex="0"
                                                                            value="<?php echo esc_attr(get_option('bookingor_settings_zoom_server_to_server')); ?>"
                                                                            id="zoom-toggle">
                                                                        <span class="slider round"></span>
                                                                    </label>
                                                                    <span
                                                                        class="switch-text"><?php esc_html_e('Disabled', 'bookingor'); ?></span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="" id="setting-stripe-sandbox-active">
                                                            <div class="form-group row align-items-center mb-2 mt-2">
                                                                <div
                                                                    class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4  bookingor-col-lg-4 bookingor-col-xl-4 pd-1">
                                                                    <label
                                                                        class="h-l-n"><?php esc_html_e('Account SID', 'bookingor'); ?></label>
                                                                </div>
                                                                <div
                                                                    class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-7">
                                                                    <input type="text"
                                                                        class="form-control align-self-start"
                                                                        id="zoom-account-id" name="zoom_account_id"
                                                                        placeholder="S ID"
                                                                        value="<?php echo esc_attr(get_option('bookingor_settings_zoom_account_id')); ?>">
                                                                </div>
                                                            </div>
                                                            <div class="form-group row align-items-center mb-2">
                                                                <div
                                                                    class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4  bookingor-col-lg-4 bookingor-col-xl-4 pd-1">
                                                                    <label
                                                                        class="h-l-n"><?php esc_html_e('Client ID', 'bookingor'); ?></label>
                                                                </div>
                                                                <div
                                                                    class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-7">
                                                                    <input type="text"
                                                                        class="form-control align-self-start"
                                                                        id="zoom-client-id" name="zoom_client_id"
                                                                        placeholder="Client ID"
                                                                        value="<?php echo esc_attr(get_option('bookingor_settings_zoom_client_id')); ?>">
                                                                </div>
                                                            </div>
                                                            <div class="form-group row align-items-center mb-2">
                                                                <div
                                                                    class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4  bookingor-col-lg-4 bookingor-col-xl-4 pd-1">
                                                                    <label
                                                                        class="h-l-n"><?php esc_html_e('Client Secret', 'bookingor'); ?></label>
                                                                </div>
                                                                <div
                                                                    class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-7">
                                                                    <input type="text"
                                                                        class="form-control align-self-start"
                                                                        id="client-secret-key" name="zoom_client_secret"
                                                                        placeholder="Client Secret"
                                                                        value="<?php echo esc_attr(get_option('bookingor_settings_zoom_client_secret')); ?>">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div
                                                    class="bookingor-col-xl-12 bookingor-col-lg-12 bookingor-col-md-12 bookingor-col-sm-12 bookingor-col-12">
                                                    <div class="main-bd">
                                                        <div class="h-ct">
                                                            <div class="inte-inner-h">
                                                                <div>
                                                                    <h6><?php esc_html_e('Zoom Meeting Data Setting', 'bookingor'); ?>
                                                                    </h6>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div
                                                                class="bookingor-col-xl-9 bookingor-col-lg-9 bookingor-col-md-12 bookingor-col-sm-12 bookingor-col-12">
                                                                <div id="setting-google-calendar-active">
                                                                    <div
                                                                        class="form-group row align-items-center mb-2 mt-2">
                                                                        <div
                                                                            class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4  bookingor-col-lg-4 bookingor-col-xl-4 pd-1">
                                                                            <label
                                                                                class="h-l-n"><?php esc_html_e('Meeting Title', 'bookingor'); ?></label>
                                                                        </div>
                                                                        <div
                                                                            class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-8 bookingor-col-xl-8">
                                                                            <input type="text"
                                                                                class="form-control align-self-start"
                                                                                id="zoom-meeting-title"
                                                                                name="zoom_meeting_title"
                                                                                placeholder="Title"
                                                                                value="<?php echo esc_attr(get_option('bookingor_settings_zoom_meeting_title')); ?>">
                                                                        </div>
                                                                    </div>
                                                                    <div class="form-group row align-items-center mb-2">
                                                                        <div
                                                                            class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4  bookingor-col-lg-4 bookingor-col-xl-4 pd-1">
                                                                            <label
                                                                                class="h-l-n"><?php esc_html_e('Meeting Agenda', 'bookingor'); ?></label>
                                                                        </div>
                                                                        <div
                                                                            class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-8 bookingor-col-xl-8">
                                                                            <textarea
                                                                                class="form-control align-self-start"
                                                                                id="zoom-meeting-agenda-description"
                                                                                name="zoom_meeting_description"
                                                                                placeholder="Description"><?php echo esc_html(get_option('bookingor_settings_zoom_meeting_description')); ?></textarea>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div
                                                                class="bookingor-col-xl-3 bookingor-col-lg-3 bookingor-col-md-12 bookingor-col-sm-12 bookingor-col-12">
                                                                <div class="accordion accordion-flush"
                                                                    id="accordionFlushExample2">
                                                                    <div class="g-api-acodin">
                                                                        <h2 class="accordion-header">
                                                                            <button
                                                                                class="accordion-button acc-btn collapsed"
                                                                                type="button" data-bs-toggle="collapse"
                                                                                data-bs-target="#string-category"
                                                                                aria-expanded="false"
                                                                                aria-controls="string-category">
                                                                                Category
                                                                            </button>
                                                                        </h2>
                                                                        <div id="string-category"
                                                                            class="accordion-collapse collapse"
                                                                            aria-labelledby="string-category"
                                                                            data-bs-parent="#accordionFlushExample">
                                                                            <div>
                                                                                <ul>
                                                                                    <li><?php esc_html_e('[#category_name]', 'bookingor'); ?>
                                                                                    </li>
                                                                                    <li><?php esc_html_e('[#subcategory_name]', 'bookingor'); ?>
                                                                                    </li>
                                                                                </ul>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="g-api-acodin">
                                                                        <h2 class="accordion-header">
                                                                            <button
                                                                                class="accordion-button acc-btn collapsed"
                                                                                type="button" data-bs-toggle="collapse"
                                                                                data-bs-target="#string-services"
                                                                                aria-expanded="false"
                                                                                aria-controls="string-services">
                                                                                Services
                                                                            </button>
                                                                        </h2>
                                                                        <div id="string-services"
                                                                            class="accordion-collapse collapse"
                                                                            aria-labelledby="string-services"
                                                                            data-bs-parent="#accordionFlushExample">
                                                                            <div>
                                                                                <ul>
                                                                                    <li><?php esc_html_e('[#service_name]', 'bookingor'); ?>
                                                                                    </li>
                                                                                    <li><?php esc_html_e('[#service_cost]', 'bookingor'); ?>
                                                                                    </li>
                                                                                    <li><?php esc_html_e('[#service_duration]', 'bookingor'); ?>
                                                                                    </li>
                                                                                    <li><?php esc_html_e('[#service_tax]', 'bookingor'); ?>
                                                                                    </li>
                                                                                    <li><?php esc_html_e('[#service_discount]', 'bookingor'); ?>
                                                                                    </li>
                                                                                    <li><?php esc_html_e('[#padding_start_time]', 'bookingor'); ?>
                                                                                    </li>
                                                                                </ul>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="g-api-acodin">
                                                                        <h2 class="accordion-header">
                                                                            <button
                                                                                class="accordion-button acc-btn collapsed"
                                                                                type="button" data-bs-toggle="collapse"
                                                                                data-bs-target="#string-extra"
                                                                                aria-expanded="false"
                                                                                aria-controls="string-extra">
                                                                                Extra
                                                                            </button>
                                                                        </h2>
                                                                        <div id="string-extra"
                                                                            class="accordion-collapse collapse"
                                                                            aria-labelledby="string-extra"
                                                                            data-bs-parent="#accordionFlushExample">
                                                                            <ul>
                                                                                <li><?php esc_html_e('[#extra_name]', 'bookingor'); ?>
                                                                                </li>
                                                                                <li><?php esc_html_e('[#extra_cost]', 'bookingor'); ?>
                                                                                </li>
                                                                                <li><?php esc_html_e('[#extra_duration]', 'bookingor'); ?>
                                                                                </li>
                                                                            </ul>
                                                                        </div>
                                                                    </div>
                                                                    <div class="g-api-acodin">
                                                                        <h2 class="accordion-header">
                                                                            <button
                                                                                class="accordion-button acc-btn collapsed"
                                                                                type="button" data-bs-toggle="collapse"
                                                                                data-bs-target="#string-location"
                                                                                aria-expanded="false"
                                                                                aria-controls="string-location">
                                                                                Location
                                                                            </button>
                                                                        </h2>
                                                                        <div id="string-location"
                                                                            class="accordion-collapse collapse"
                                                                            aria-labelledby="string-location"
                                                                            data-bs-parent="#accordionFlushExample">
                                                                            <div>
                                                                                <ul>
                                                                                    <li><?php esc_html_e('[#location_city]', 'bookingor'); ?>
                                                                                    </li>
                                                                                    <li><?php esc_html_e('[#location_phone]', 'bookingor'); ?>
                                                                                    </li>
                                                                                    <li><?php esc_html_e('[#location_address]', 'bookingor'); ?>
                                                                                    </li>
                                                                                    <li><?php esc_html_e('[#zip_code]', 'bookingor'); ?>
                                                                                    </li>
                                                                                </ul>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="g-api-acodin">
                                                                        <h2 class="accordion-header">
                                                                            <button
                                                                                class="accordion-button acc-btn collapsed"
                                                                                type="button" data-bs-toggle="collapse"
                                                                                data-bs-target="#string-appointment"
                                                                                aria-expanded="false"
                                                                                aria-controls="string-appointment">
                                                                                Employee
                                                                            </button>
                                                                        </h2>
                                                                        <div id="string-appointment"
                                                                            class="accordion-collapse collapse"
                                                                            aria-labelledby="string-appointment"
                                                                            data-bs-parent="#accordionFlushExample">
                                                                            <div>
                                                                                <ul>
                                                                                    <li><?php esc_html_e('[#staff_first_name]', 'bookingor'); ?>
                                                                                    </li>
                                                                                    <li><?php esc_html_e('[#staff_last_name]', 'bookingor'); ?>
                                                                                    </li>
                                                                                    <li><?php esc_html_e('[#staff_email]', 'bookingor'); ?>
                                                                                    </li>
                                                                                    <li><?php esc_html_e('[#staff_phone]', 'bookingor'); ?>
                                                                                    </li>
                                                                                    <li><?php esc_html_e('[#staff_about]', 'bookingor'); ?>
                                                                                    </li>
                                                                                    <li><?php esc_html_e('[#staff_image]', 'bookingor'); ?>
                                                                                    </li>
                                                                                </ul>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="g-api-acodin">
                                                                        <h2 class="accordion-header">
                                                                            <button
                                                                                class="accordion-button acc-btn collapsed"
                                                                                type="button" data-bs-toggle="collapse"
                                                                                data-bs-target="#string-location"
                                                                                aria-expanded="false"
                                                                                aria-controls="string-location">
                                                                                Customer
                                                                            </button>
                                                                        </h2>
                                                                        <div id="string-location"
                                                                            class="accordion-collapse collapse"
                                                                            aria-labelledby="string-location"
                                                                            data-bs-parent="#accordionFlushExample">
                                                                            <div>
                                                                                <ul>
                                                                                    <li><?php esc_html_e('[#customer_name]', 'bookingor'); ?>
                                                                                    </li>
                                                                                    <li><?php esc_html_e('[#customer_first_name]', 'bookingor'); ?>
                                                                                    </li>
                                                                                    <li><?php esc_html_e('[#customer_last_name]', 'bookingor'); ?>
                                                                                    </li>
                                                                                    <li><?php esc_html_e('[#customer_phone]', 'bookingor'); ?>
                                                                                    </li>
                                                                                    <li><?php esc_html_e('[#customer_email]', 'bookingor'); ?>
                                                                                    </li>
                                                                                    <li><?php esc_html_e('[#customer_email]', 'bookingor'); ?>
                                                                                    </li>
                                                                                </ul>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="g-api-acodin">
                                                                        <h2 class="accordion-header">
                                                                            <button
                                                                                class="accordion-button acc-btn collapsed"
                                                                                type="button" data-bs-toggle="collapse"
                                                                                data-bs-target="#string-business"
                                                                                aria-expanded="false"
                                                                                aria-controls="string-business">
                                                                                Appointment
                                                                            </button>
                                                                        </h2>
                                                                        <div id="string-business"
                                                                            class="accordion-collapse collapse"
                                                                            aria-labelledby="string-business"
                                                                            data-bs-parent="#accordionFlushExample">
                                                                            <div>
                                                                                <ul>
                                                                                    <li><?php esc_html_e('[#appointment_name]', 'bookingor'); ?>
                                                                                    </li>
                                                                                    <li><?php esc_html_e('[#appointment_phone]', 'bookingor'); ?>
                                                                                    </li>
                                                                                    <li><?php esc_html_e('[#appointment_email]', 'bookingor'); ?>
                                                                                    </li>
                                                                                    <li><?php esc_html_e('[#appointment_email]', 'bookingor'); ?>
                                                                                    </li>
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
                                            <div class="tab-pane fade bookingor-required-license" id="google-maps" role="tabpanel"
                                                aria-labelledby="google-maps-tab">
                                                <div class="bookingor-col-xl-8 bookingor-col-lg-8 bookingor-col-md-12 bookingor-col-sm-12 bookingor-col-12"
                                                    id="google-maps-api">
                                                    <div class="main-bd">
                                                        <div class="h-ct">
                                                            <div class="inte-inner-h">
                                                                <div>
                                                                    <h6><?php esc_html_e('Google Map API', 'bookingor'); ?>
                                                                    </h6>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div id="setting-google-maps-active">
                                                            <div class="form-group row align-items-center mb-2 mt-2">
                                                                <div
                                                                    class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4  bookingor-col-lg-4 bookingor-col-xl-4 pd-1">
                                                                    <label
                                                                        class="h-l-n"><?php esc_html_e('API Key', 'bookingor'); ?></label>
                                                                </div>
                                                                <div
                                                                    class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-7">
                                                                    <input type="text"
                                                                        class="form-control align-self-start"
                                                                        id="maps-google-api-key"
                                                                        name="google_maps_api_key"
                                                                        placeholder="Add Public Key"
                                                                        value="<?php echo esc_attr(get_option('bookingor_settings_google_maps_api_key')); ?>">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tab-pane fade" id="woocommerce-payment" role="tabpanel"
                                                aria-labelledby="woocommerce-payment-tab">
                                                <div class="row">
                                                    <div class="bookingor-col-xl-12 bookingor-col-lg-12 bookingor-col-md-12 bookingor-col-sm-12 bookingor-col-12"
                                                        id="woocommerce-api">
                                                        <div class="mt-2 bookingor-d-flex justify-content-end bookingor-g-5 bookingor-doc-help">
                                                            <a href="https://bookingor.com/documentation/woocommerce-integration/" target="_blank" class=" bookingor-f-13">Documentation</a>
                                                            <div> | </div>
                                                            <a href="https://youtu.be/20S6_k1g_gA" target="_blank" class="bookingor-f-13">Video Tutorial</a>
                                                        </div>
                                                        <div class="main-bd">
                                                            <div class="h-ct">
                                                                <div class="inte-inner-h">
                                                                    <div>
                                                                        <h6><?php esc_html_e('woocommerce Payment', 'bookingor'); ?>
                                                                        </h6>
                                                                    </div>

                                                                    <div class="service-tier-toggle">
                                                                        <label class="switch">
                                                                            <input type="checkbox"
                                                                                name="payment_woocommerce_active"
                                                                                tabindex="0"
                                                                                value="<?php echo esc_attr(get_option('bookingor_settings_woocommcerce_payment_active')); ?>"
                                                                                id="bookingor-woocommcerce-payment-toggle">
                                                                            <span class="slider round"></span>
                                                                        </label>
                                                                        <span
                                                                            class="switch-text"><?php esc_html_e('Disabled', 'bookingor'); ?></span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="dis-yes"
                                                                id="setting-woocommerce-payment-active">
                                                                <div
                                                                    class="form-group row align-items-center mb-2 mt-2">
                                                                    <div
                                                                        class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4  bookingor-col-lg-4 bookingor-col-xl-4 pd-1">
                                                                        <label
                                                                            class="h-l-n"><?php esc_html_e('Default Page', 'bookingor'); ?></label>
                                                                    </div>
                                                                    <div
                                                                        class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-7">
                                                                        <div class="mb-3">
                                                                            <select class="form-select"
                                                                                name="woocommerce_payment_page">
                                                                                <option value="woocommerce-cart" <?php echo get_option('bookingor_settings_woocommcerce_payment_page') === 'woocommerce-cart' ? 'selected' : ''; ?>>
                                                                                    <?php esc_html_e('Cart', 'bookingor'); ?>
                                                                                </option>
                                                                                <option value="woocommerce-checkout"
                                                                                    <?php echo get_option('bookingor_settings_woocommcerce_payment_page') === 'woocommerce-checkout' ? 'selected' : ''; ?>>
                                                                                    <?php esc_html_e('Checkout', 'bookingor'); ?>
                                                                                </option>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div
                                                                    class="bookingor-col-xl-12 bookingor-col-lg-12 bookingor-col-md-12 bookingor-col-sm-12 bookingor-col-12">
                                                                    <div class="sub-main-bd">
                                                                        <div class="h-ct">
                                                                            <div class="inte-inner-h">
                                                                                <div>
                                                                                    <h6><?php esc_html_e('Woocommcerce Additional Data', 'bookingor'); ?>
                                                                                    </h6>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="row sub-main-pd-innr bookingor-required-license">
                                                                            <div
                                                                                class="bookingor-col-xl-9 bookingor-col-lg-9 bookingor-col-md-12 bookingor-col-sm-12 bookingor-col-12">
                                                                                <div
                                                                                    id="setting-woocommcerce-payment-active">
                                                                                    <div
                                                                                        class="form-group row align-items-center mb-2">
                                                                                        <div
                                                                                            class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4  bookingor-col-lg-4 bookingor-col-xl-4 pd-1">
                                                                                            <label
                                                                                                class="h-l-n"><?php esc_html_e('Meta Data', 'bookingor'); ?></label>
                                                                                        </div>
                                                                                        <div
                                                                                            class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-8 bookingor-col-xl-8">
                                                                                            <textarea
                                                                                                class="form-control align-self-start"
                                                                                                id="woocommcerce-description"
                                                                                                name="woocommerce_text_description"
                                                                                                placeholder="Description"
                                                                                                wrap="hard"><?php echo esc_html(get_option('bookingor_settings_woocommerce_text_description')); ?>
                                                                                            </textarea>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div
                                                                                class="bookingor-col-xl-3 bookingor-col-lg-3 bookingor-col-md-12 bookingor-col-sm-12 bookingor-col-12">
                                                                                <div class="accordion accordion-flush"
                                                                                    id="accordionFlushExample">
                                                                                    <div class="g-api-acodin">
                                                                                        <h2 class="accordion-header">
                                                                                            <button
                                                                                                class="accordion-button acc-btn collapsed"
                                                                                                type="button"
                                                                                                data-bs-toggle="collapse"
                                                                                                data-bs-target="#string-category-woo"
                                                                                                aria-expanded="false"
                                                                                                aria-controls="string-category-woo">
                                                                                                Category
                                                                                            </button>
                                                                                        </h2>
                                                                                        <div id="string-category-woo"
                                                                                            class="accordion-collapse collapse"
                                                                                            aria-labelledby="string-category-woo"
                                                                                            data-bs-parent="#accordionFlushExample">
                                                                                            <div>
                                                                                                <ul>
                                                                                                    <li><?php esc_html_e('[#category_name]', 'bookingor'); ?>
                                                                                                    </li>
                                                                                                    <li><?php esc_html_e('[#subcategory_name]', 'bookingor'); ?>
                                                                                                    </li>
                                                                                                </ul>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="g-api-acodin">
                                                                                        <h2 class="accordion-header">
                                                                                            <button
                                                                                                class="accordion-button acc-btn collapsed"
                                                                                                type="button"
                                                                                                data-bs-toggle="collapse"
                                                                                                data-bs-target="#string-services-woo"
                                                                                                aria-expanded="false"
                                                                                                aria-controls="string-services-woo">
                                                                                                Services
                                                                                            </button>
                                                                                        </h2>
                                                                                        <div id="string-services-woo"
                                                                                            class="accordion-collapse collapse"
                                                                                            aria-labelledby="string-services-woo"
                                                                                            data-bs-parent="#accordionFlushExample">
                                                                                            <div>
                                                                                                <ul>
                                                                                                    <li><?php esc_html_e('[#service_name]', 'bookingor'); ?>
                                                                                                    </li>
                                                                                                    <li><?php esc_html_e('[#service_cost]', 'bookingor'); ?>
                                                                                                    </li>
                                                                                                    <li><?php esc_html_e('[#service_duration]', 'bookingor'); ?>
                                                                                                    </li>
                                                                                                    <li><?php esc_html_e('[#service_tax]', 'bookingor'); ?>
                                                                                                    </li>
                                                                                                    <li><?php esc_html_e('[#service_discount]', 'bookingor'); ?>
                                                                                                    </li>
                                                                                                    <li><?php esc_html_e('[#padding_start_time]', 'bookingor'); ?>
                                                                                                    </li>
                                                                                                </ul>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="g-api-acodin">
                                                                                        <h2 class="accordion-header">
                                                                                            <button
                                                                                                class="accordion-button acc-btn collapsed"
                                                                                                type="button"
                                                                                                data-bs-toggle="collapse"
                                                                                                data-bs-target="#string-extra-woo"
                                                                                                aria-expanded="false"
                                                                                                aria-controls="string-extra-woo">
                                                                                                Extra
                                                                                            </button>
                                                                                        </h2>
                                                                                        <div id="string-extra-woo"
                                                                                            class="accordion-collapse collapse"
                                                                                            aria-labelledby="string-extra-woo"
                                                                                            data-bs-parent="#accordionFlushExample">
                                                                                            <ul>
                                                                                                <li><?php esc_html_e('[#extra_name]', 'bookingor'); ?>
                                                                                                </li>
                                                                                                <li><?php esc_html_e('[#extra_cost]', 'bookingor'); ?>
                                                                                                </li>
                                                                                                <li><?php esc_html_e('[#extra_duration]', 'bookingor'); ?>
                                                                                                </li>
                                                                                            </ul>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="g-api-acodin">
                                                                                        <h2 class="accordion-header">
                                                                                            <button
                                                                                                class="accordion-button acc-btn collapsed"
                                                                                                type="button"
                                                                                                data-bs-toggle="collapse"
                                                                                                data-bs-target="#string-location-woo"
                                                                                                aria-expanded="false"
                                                                                                aria-controls="string-location-woo">
                                                                                                Location
                                                                                            </button>
                                                                                        </h2>
                                                                                        <div id="string-location-woo"
                                                                                            class="accordion-collapse collapse"
                                                                                            aria-labelledby="string-location-woo"
                                                                                            data-bs-parent="#accordionFlushExample">
                                                                                            <div>
                                                                                                <ul>
                                                                                                    <li><?php esc_html_e('[#location_city]', 'bookingor'); ?>
                                                                                                    </li>
                                                                                                    <li><?php esc_html_e('[#location_phone]', 'bookingor'); ?>
                                                                                                    </li>
                                                                                                    <li><?php esc_html_e('[#location_address]', 'bookingor'); ?>
                                                                                                    </li>
                                                                                                    <li><?php esc_html_e('[#zip_code]', 'bookingor'); ?>
                                                                                                    </li>
                                                                                                </ul>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="g-api-acodin">
                                                                                        <h2 class="accordion-header">
                                                                                            <button
                                                                                                class="accordion-button acc-btn collapsed"
                                                                                                type="button"
                                                                                                data-bs-toggle="collapse"
                                                                                                data-bs-target="#string-appointment-woo"
                                                                                                aria-expanded="false"
                                                                                                aria-controls="string-appointment-woo">
                                                                                                Employee
                                                                                            </button>
                                                                                        </h2>
                                                                                        <div id="string-appointment-woo"
                                                                                            class="accordion-collapse collapse"
                                                                                            aria-labelledby="string-appointment-woo"
                                                                                            data-bs-parent="#accordionFlushExample">
                                                                                            <div>
                                                                                                <ul>
                                                                                                    <li><?php esc_html_e('[#staff_first_name]', 'bookingor'); ?>
                                                                                                    </li>
                                                                                                    <li><?php esc_html_e('[#staff_last_name]', 'bookingor'); ?>
                                                                                                    </li>
                                                                                                    <li><?php esc_html_e('[#staff_email]', 'bookingor'); ?>
                                                                                                    </li>
                                                                                                    <li><?php esc_html_e('[#staff_phone]', 'bookingor'); ?>
                                                                                                    </li>
                                                                                                    <li><?php esc_html_e('[#staff_about]', 'bookingor'); ?>
                                                                                                    </li>
                                                                                                    <li><?php esc_html_e('[#staff_image]', 'bookingor'); ?>
                                                                                                    </li>
                                                                                                </ul>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="g-api-acodin">
                                                                                        <h2 class="accordion-header">
                                                                                            <button
                                                                                                class="accordion-button acc-btn collapsed"
                                                                                                type="button"
                                                                                                data-bs-toggle="collapse"
                                                                                                data-bs-target="#string-location-woo"
                                                                                                aria-expanded="false"
                                                                                                aria-controls="string-location-woo">
                                                                                                Customer
                                                                                            </button>
                                                                                        </h2>
                                                                                        <div id="string-location-woo"
                                                                                            class="accordion-collapse collapse"
                                                                                            aria-labelledby="string-location-woo"
                                                                                            data-bs-parent="#accordionFlushExample">
                                                                                            <div>
                                                                                                <ul>
                                                                                                    <li><?php esc_html_e('[#customer_first_name]', 'bookingor'); ?>
                                                                                                    </li>
                                                                                                    <li><?php esc_html_e('[#customer_last_name]', 'bookingor'); ?>
                                                                                                    </li>
                                                                                                    <li><?php esc_html_e('[#customer_phone]', 'bookingor'); ?>
                                                                                                    </li>
                                                                                                    <li><?php esc_html_e('[#customer_email]', 'bookingor'); ?>
                                                                                                    </li>
                                                                                                </ul>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="g-api-acodin">
                                                                                        <h2 class="accordion-header"
                                                                                            id="flush-headingThree">
                                                                                            <button
                                                                                                class="accordion-button acc-btn collapsed"
                                                                                                type="button"
                                                                                                data-bs-toggle="collapse"
                                                                                                data-bs-target="#string-business"
                                                                                                aria-expanded="false"
                                                                                                aria-controls="string-business"><?php esc_html_e('Appointment', 'bookingor'); ?></button>
                                                                                        </h2>
                                                                                        <div id="string-business"
                                                                                            class="accordion-collapse collapse"
                                                                                            aria-labelledby="string-business"
                                                                                            data-bs-parent="#accordionFlushExample">
                                                                                            <div>
                                                                                                <ul>
                                                                                                    <li><?php esc_html_e('[#book_start_time]', 'bookingor'); ?>
                                                                                                    </li>
                                                                                                    <li><?php esc_html_e('[#book_end_time]', 'bookingor'); ?>
                                                                                                    </li>
                                                                                                    <li><?php esc_html_e('[#book_date]', 'bookingor'); ?>
                                                                                                    </li>
                                                                                                </ul>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="g-api-acodin">
                                                                                        <h2 class="accordion-header"
                                                                                            id="flush-headingFour">
                                                                                            <button
                                                                                                class="accordion-button acc-btn collapsed"
                                                                                                type="button"
                                                                                                data-bs-toggle="collapse"
                                                                                                data-bs-target="#string-business"
                                                                                                aria-expanded="false"
                                                                                                aria-controls="string-business"><?php esc_html_e('Business', 'bookingor'); ?></button>
                                                                                        </h2>
                                                                                        <div id="string-business"
                                                                                            class="accordion-collapse collapse"
                                                                                            aria-labelledby="string-business"
                                                                                            data-bs-parent="#accordionFlushExample">
                                                                                            <div>
                                                                                                <ul>
                                                                                                    <li><?php esc_html_e('[#business_name]', 'bookingor'); ?>
                                                                                                    </li>
                                                                                                    <li><?php esc_html_e('[#business_email]', 'bookingor'); ?>
                                                                                                    </li>
                                                                                                    <li><?php esc_html_e('[#business_phone]', 'bookingor'); ?>
                                                                                                    </li>
                                                                                                    <li><?php esc_html_e('[#business_website]', 'bookingor'); ?>
                                                                                                    </li>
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
                                            <div class="tab-pane fade bookingor-required-license" id="twilio-sms-integration" role="tabpanel"
                                                aria-labelledby="twilio-sms-integration-tab">
                                                <div class="bookingor-col-xl-6 bookingor-col-lg-6 bookingor-col-md-12 bookingor-col-sm-12 bookingor-col-12"
                                                    id="strip-sandbox-api">
                                                    <div class="main-bd">
                                                        <div class="h-ct">
                                                            <div class="inte-inner-h">
                                                                <div>
                                                                    <h6><?php esc_html_e('Twillo ', 'bookingor'); ?>
                                                                    </h6>
                                                                </div>
                                                                <div class="service-tier-toggle">
                                                                    <label class="switch">
                                                                        <input type="checkbox" name="sms_twilio_active"
                                                                            tabindex="0"
                                                                            value="<?php echo esc_attr(get_option('bookingor_settings_twilio_active')); ?>"
                                                                            id="twilio-toggle">
                                                                        <span class="slider round"></span>
                                                                    </label>
                                                                    <span
                                                                        class="switch-text"><?php esc_html_e('Disabled', 'bookingor'); ?></span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="dis-yes" id="setting-twilio-active">
                                                            <div class="form-group row align-items-center mb-2 mt-2">
                                                                <div
                                                                    class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4  bookingor-col-lg-4 bookingor-col-xl-4 pd-1">
                                                                    <label
                                                                        class="h-l-n"><?php esc_html_e('Account SID', 'bookingor'); ?></label>
                                                                </div>
                                                                <div
                                                                    class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-7">
                                                                    <input type="text"
                                                                        class="form-control align-self-start"
                                                                        id="twilio-account-s-id"
                                                                        name="twilio_account_sid_key" placeholder="S ID"
                                                                        value="<?php echo esc_attr(get_option('bookingor_settings_twilio_account_sid_key')); ?>">
                                                                </div>
                                                            </div>
                                                            <div class="form-group row align-items-center mb-2">
                                                                <div
                                                                    class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4  bookingor-col-lg-4 bookingor-col-xl-4 pd-1">
                                                                    <label
                                                                        class="h-l-n"><?php esc_html_e('Auth Token', 'bookingor'); ?></label>
                                                                </div>
                                                                <div
                                                                    class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-7">
                                                                    <input type="text"
                                                                        class="form-control align-self-start"
                                                                        id="twilio-auth-token-secret"
                                                                        name="twilio_auth_token_secret_key"
                                                                        placeholder="Add Secret Key"
                                                                        value="<?php echo esc_attr(get_option('bookingor_settings_twilio_auth_token_secret_key')); ?>">
                                                                </div>
                                                            </div>
                                                            <div class="form-group row align-items-center mb-2">
                                                                <div
                                                                    class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4  bookingor-col-lg-4 bookingor-col-xl-4 pd-1">
                                                                    <label
                                                                        class="h-l-n"><?php esc_html_e('Twilio phone number', 'bookingor'); ?></label>
                                                                </div>
                                                                <div
                                                                    class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-7">
                                                                    <input type="text"
                                                                        class="form-control align-self-start"
                                                                        id="twilio-phone-number"
                                                                        name="twilio_phone_number"
                                                                        placeholder="Phone number"
                                                                        value="<?php echo esc_attr(get_option('bookingor_settings_twilio_phone_number')); ?>">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tab-pane fade bookingor-required-license" id="whatsapp-message-integration" role="tabpanel"
                                                aria-labelledby="whatsapp-message-integration-tab">
                                                <div class="bookingor-col-xl-8 bookingor-col-lg-8 bookingor-col-md-12 bookingor-col-sm-12 bookingor-col-12"
                                                    id="whatsapp-sandbox-api">
                                                    <div class="main-bd">
                                                        <div class="h-ct">
                                                            <div class="inte-inner-h">
                                                                <div>
                                                                    <h6><?php esc_html_e('Whatsapp', 'bookingor'); ?>
                                                                    </h6>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div id="setting-whatsapp-active">
                                                            <div class="form-group row align-items-center mb-2 mt-2">
                                                                <div
                                                                    class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4  bookingor-col-lg-4 bookingor-col-xl-4 pd-1">
                                                                    <label
                                                                        class="h-l-n"><?php esc_html_e('Phone Number ID', 'bookingor'); ?></label>
                                                                </div>
                                                                <div
                                                                    class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-7">
                                                                    <input type="text"
                                                                        class="form-control align-self-start"
                                                                        id="whatsapp-phone-number-id"
                                                                        name="settings_whatsapp_phone_number_id"
                                                                        placeholder="Phone Number ID"
                                                                        value="<?php echo esc_attr(get_option('bookingor_settings_whatsapp_phone_number_id')); ?>">
                                                                </div>
                                                            </div>
                                                            <div class="form-group row align-items-center mb-2 mt-2">
                                                                <div
                                                                    class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4  bookingor-col-lg-4 bookingor-col-xl-4 pd-1">
                                                                    <label
                                                                        class="h-l-n"><?php esc_html_e('Permanent Access Token', 'bookingor'); ?></label>
                                                                </div>
                                                                <div
                                                                    class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-7">
                                                                    <input type="text"
                                                                        class="form-control align-self-start"
                                                                        id="whatsapp-permanent-access-token"
                                                                        name="settings_whatsapp_permanent_access_token"
                                                                        placeholder="Permanent Access Token"
                                                                        value="<?php echo esc_html(get_option('bookingor_settings_whatsapp_permanent_access_token')); ?>">
                                                                </div>
                                                            </div>
                                                            <div class="form-group row align-items-center mb-2 mt-2">
                                                                <div
                                                                    class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4  bookingor-col-lg-4 bookingor-col-xl-4 pd-1">
                                                                    <label
                                                                        class="h-l-n"><?php esc_html_e('Whatsapp Business Account ID', 'bookingor'); ?></label>
                                                                </div>
                                                                <div
                                                                    class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-7">
                                                                    <input type="text"
                                                                        class="form-control align-self-start"
                                                                        id="whatsapp-business-account-id"
                                                                        name="settings_whatsapp_business_account_id"
                                                                        placeholder="Whatsapp Business Account ID"
                                                                        value="<?php echo esc_attr(get_option('bookingor_settings_whatsapp_business_account_id')); ?>">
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
                                <div
                                    class="card bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12">
                                    <div class="card-header mt-0 p-4">
                                        <h3><?php esc_html_e('User Role Settings', 'bookingor'); ?></h3>
                                    </div>
                                    <div class="card-body p-cards">
                                        <div class="two-sides-container bookingor-required-license">
                                            <div>
                                                <ul class="nav nav-pills" id="pills-tab" role="tablist">
                                                    <li class="nav-item" role="presentation">
                                                        <a class="nav-link active" id="customer-role-tab"
                                                            data-bs-toggle="pill" href="#customer-role" role="tab"
                                                            aria-controls="customer-role"
                                                            aria-selected="true"><?php esc_html_e('Customer', 'bookingor'); ?></a>
                                                    </li>
                                                    <li class="nav-item" role="presentation">
                                                        <a class="nav-link" id="staff-role-tab" data-bs-toggle="pill"
                                                            href="#staff-role" role="tab" aria-controls="staff-role"
                                                            aria-selected="false"><?php esc_html_e('Staff', 'bookingor'); ?></a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="tab-content" id="pills-tabContent-customer-role">
                                                <div class="tab-pane fade show active" id="customer-role"
                                                    role="tabpanel" aria-labelledby="customer-role-tab">
                                                    <div class="bookingor-col-xl-8 bookingor-col-lg-8 bookingor-col-md-12 bookingor-col-sm-12 bookingor-col-12"
                                                        id="customer-role-settings">
                                                        <div class="main-bd">
                                                            <div class="h-ct">
                                                                <div class="inte-inner-h flex-bookingor-column">
                                                                    <div>
                                                                        <h6><?php esc_html_e('Customer Role Settings', 'bookingor'); ?>
                                                                        </h6>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="pd-1">
                                                                <div
                                                                    class="form-group row align-items-top mb-4 bookingor-flex">
                                                                    <div
                                                                        class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4  bookingor-col-lg-4 bookingor-col-xl-5 pd-1">
                                                                        <label
                                                                            class="h-l-n"><?php esc_html_e('Create an Wordpress Bookingor Account when Customer booking', 'bookingor'); ?></label>
                                                                    </div>
                                                                    <div
                                                                        class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-8 bookingor-col-xl-4">
                                                                        <div class="service-tier-toggle">
                                                                            <label class="switch">
                                                                                <input type="checkbox"
                                                                                    name="settings_customer_create_account"
                                                                                    tabindex="0"
                                                                                    value="<?php echo esc_attr(get_option('bookingor_settings_customer_create_account')); ?>"
                                                                                    id="customer-create-account">
                                                                                <span class="slider round"></span>
                                                                            </label>
                                                                            <span
                                                                                class="switch-text"><?php esc_html_e('Disabled', 'bookingor'); ?></span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="form-group row align-items-top mb-4">
                                                                    <div
                                                                        class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4  bookingor-col-lg-4 bookingor-col-xl-4 pd-1">
                                                                        <label
                                                                            class="h-l-n"><?php esc_html_e('Customer Dashboard Page', 'bookingor'); ?></label>
                                                                    </div>
                                                                    <div
                                                                        class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-8 bookingor-col-xl-8">
                                                                        <div class="form-control-wrap">
                                                                            <div class="input-group">
                                                                                <input class="form-control"
                                                                                    name="settings_customer_dashboard_page"
                                                                                    type="text"
                                                                                    value="<?php echo esc_attr(get_option('bookingor_customer_dashboard_page')); ?>">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="tab-pane fade" id="staff-role" role="tabpanel"
                                                    aria-labelledby="staff-role-tab">
                                                    <div class="bookingor-col-xl-8 bookingor-col-lg-8 bookingor-col-md-12 bookingor-col-sm-12 bookingor-col-12"
                                                        id="staff-role-settings">
                                                        <div class="main-bd">
                                                            <div class="h-ct">
                                                                <div class="inte-inner-h flex-bookingor-column">
                                                                    <div>
                                                                        <h6><?php esc_html_e('Staff Role Settings', 'bookingor'); ?>
                                                                        </h6>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="pd-1">
                                                                <div
                                                                    class="form-group row align-items-top mb-4 bookingor-flex">
                                                                    <div
                                                                        class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4  bookingor-col-lg-4 bookingor-col-xl-5 pd-1">
                                                                        <label
                                                                            class="h-l-n"><?php esc_html_e('Allow Staff to create an Wordpress Bookingor Account', 'bookingor'); ?></label>
                                                                    </div>
                                                                    <div
                                                                        class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-8 bookingor-col-xl-4">
                                                                        <div class="service-tier-toggle">
                                                                            <label class="switch">
                                                                                <input type="checkbox"
                                                                                    name="settings_staff_allow_account"
                                                                                    tabindex="0"
                                                                                    value="<?php echo esc_attr(get_option('bookingor_settings_staff_allow_account')); ?>"
                                                                                    id="staff-allow-account">
                                                                                <span class="slider round"></span>
                                                                            </label>
                                                                            <span
                                                                                class="switch-text"><?php esc_html_e('Disabled', 'bookingor'); ?></span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="form-group row align-items-top mb-4">
                                                                    <div
                                                                        class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4  bookingor-col-lg-4 bookingor-col-xl-4 pd-1">
                                                                        <label
                                                                            class="h-l-n"><?php esc_html_e('Staff Dashboard Page', 'bookingor'); ?></label>
                                                                    </div>
                                                                    <div
                                                                        class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-8 bookingor-col-xl-8">
                                                                        <div class="form-control-wrap">
                                                                            <div class="input-group">
                                                                                <input class="form-control"
                                                                                    name="settings_staff_dashboard_page"
                                                                                    type="text"
                                                                                    value="<?php echo esc_attr(get_option('bookingor_staff_dashboard_page')); ?>">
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
                    <div class="tab-pane" id="license-activation" role="tabpanel"
                        aria-labelledby="license-activation-tab">
                        <div class="tab-content">
                            <div class="tab-pane active" id="user-role" role="tabpanel">
                                <div
                                    class="card bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12">
                                    <div class="card-header mt-0 p-4">
                                        <h3><?php esc_html_e('Activate License', 'bookingor'); ?></h3>
                                    </div>
                                    <div class="card-body p-cards bookingor-required-license">
                                        <div class="two-sides-container">
                                            <!-- <form id="license-activate-form"> -->
                                            <div>


                                                <div class="form-group row align-items-top mb-4">
                                                    <div
                                                        class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4  bookingor-col-lg-4 bookingor-col-xl-4 pd-1">
                                                        <label
                                                            class="h-l-n"><?php esc_html_e('Select Plan', 'bookingor'); ?></label>
                                                    </div>
                                                    <div
                                                        class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-8 bookingor-col-xl-8">
                                                        <div class="form-control-wrap">
                                                            <div class="input-group">
                                                                <select name="settings_license_code_id"
                                                                    class="form-control">

                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-group row align-items-top mb-4">
                                                    <div
                                                        class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4  bookingor-col-lg-4 bookingor-col-xl-4 pd-1">
                                                        <label
                                                            class="h-l-n"><?php esc_html_e('Activation Code', 'bookingor'); ?></label>
                                                    </div>
                                                    <div
                                                        class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-8 bookingor-col-xl-8">
                                                        <div class="form-control-wrap">
                                                            <div class="input-group">
                                                                <input class="form-control" id="bookingor-lc-code"
                                                                    name="settings_license_code"
                                                                    value="<?php echo esc_attr(get_option('bookingor_settings_p_ky')); ?>"
                                                                    type="text">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div type="submit"
                                                    class="bookingor-btn bookingor-btn-primary bookingor-pln-akt"
                                                    id="secure-this-bookingor" data-activate="license-activate">
                                                    <?php esc_html_e('Activate', 'bookingor'); ?>
                                                </div>
                                            </div>
                                            <!-- </form> -->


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