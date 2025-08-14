<?php

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
} ?>


<div class="wrap bookingor">
    <form id="bookingor-editing-templates" class="">
        <input type="hidden" id="editing-id" name="editing_id" value="6" />
        <div class="bookingor-d-flex justify-content-between mb-2">
            <div>
                <h3><?php esc_html_e('Edit Template 6', 'bookingor'); ?></h3>
            </div>
            <div>
                <button type="submit" class="main-top-buttons btn_blue ml-2">Publish</button>
            </div>
        </div>
        <div class="main bookingor">
            <div class="row bookingor-g-0">
                <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12 main bookingor-flex j-width flex-column bookingor-g-0">
                </div>
            </div>
            <div class="row bookingor-g-0">
                <div class="bookingor-col-xl-12 main-top">

                    <div class="row justify-content-between">
                        <div id="v-pills-tabContent" class="tab-content bookingor-g-0 bookingor-col-3 bookingor-col-sm-3 bookingor-col-md-10 bookingor-col-lg-10 bookingor-col-xl-10 pt-3 pb-3" style="background: #fff">
                            <div class="tab-pane fade show active" id="pills-colors-n-fonts" role="tabpanel" aria-labelledby="pills-colors-n-fonts">
                                <div class="row">
                                    <div class="row bookingor-col-xl-3 ">
                                        <div class="bookingor-col-xl-12 bookingor-g-0">
                                            <div class="main-bd">
                                                <h6 class="h-ct"><?php esc_html_e('Sidebar', 'bookingor'); ?></h6>
                                                <div class="row pt-2 pb-2">
                                                    <div>
                                                        <div class=" row align-items-top">
                                                            <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-4 bookingor-col-lg-10 bookingor-col-xl-10 pd-1">
                                                                <label class="h-l-n lft bookingor-f-13"><?php esc_html_e('Sidebar Background Color', 'bookingor'); ?></label>

                                                            </div>
                                                            <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-5 bookingor-col-lg-2 bookingor-col-xl-2 bookingor-g-0">
                                                                <div class="form-control-select">
                                                                    <input type="color" name="setting_color_sidebar" value="<?php echo esc_attr(get_option('bookingor_settings_color_sidebar')); ?>">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="bookingor-col-xl-12">
                                                        <div class="form-group row align-items-top ">
                                                            <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-4 bookingor-col-lg-10 bookingor-col-xl-10 pd-1">
                                                                <label class="h-l-n lft bookingor-f-13"><?php esc_html_e('Sidebar Text Color', 'bookingor'); ?></label>

                                                            </div>
                                                            <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-5 bookingor-col-lg-2 bookingor-col-xl-2 bookingor-g-0">
                                                                <div class="form-control-select">
                                                                    <input type="color" name="setting_color_sidebar_text" value="<?php echo esc_attr(get_option('bookingor_settings_color_sidebar_text')); ?>">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="form-group row align-items-top bdr-b">
                                                        <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-4 bookingor-col-lg-10 bookingor-col-xl-10 pd-1">
                                                            <label class="h-l-n lft bookingor-f-13"><?php esc_html_e('Service List Text Color', 'bookingor'); ?></label>

                                                        </div>
                                                        <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-5 bookingor-col-lg-5 bookingor-col-xl-2 bookingor-g-0">
                                                            <div class="form-control-select">
                                                                <input type="color" name="setting_color_sidebar_text_active" value="<?php echo esc_attr(get_option('bookingor_settings_color_sidebar_text_active')); ?>">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="main-bd bookingor-g-0">
                                            <h6 class="h-ct"><?php esc_html_e('Fonts and Style', 'bookingor'); ?></h6>
                                            <div class="row pt-2 pb-2">
                                                <div class="form-group row align-items-top  bdr-b">
                                                    <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-10 pd-1">
                                                        <label class="h-l-n lft bookingor-f-13"><?php esc_html_e('Hover and Active Border Color', 'bookingor'); ?></label>

                                                    </div>
                                                    <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-5 bookingor-col-lg-5 bookingor-col-xl-2 bookingor-g-0">
                                                        <div class="form-control-select">
                                                            <input type="color" name="setting_color_border" value="<?php echo esc_attr(get_option('bookingor_settings_color_border')); ?>">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-6 pd-1">
                                                        <label class="h-l-n lft bookingor-f-13"><?php esc_html_e('Heading Font Family', 'bookingor'); ?></label>
                                                    </div>
                                                    <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-5 bookingor-col-lg-5 bookingor-col-xl-6 bookingor-g-0">
                                                        <div class="form-control-select form-control-select-sm">
                                                            <div class="mb-3">
                                                                <select class="form-select form-select-sm" name="settings_headings_font_family" id="heading-font-family">
                                                                    <option value="">Theme Heading Fonts</option>
                                                                    <option value="Lato" <?php echo  get_option('bookingor_settings_fonts_headings') === 'Lato' ? 'selected' : ''; ?>><?php esc_html_e('Lato', 'bookingor'); ?></option>
                                                                    <option value="Roboto" <?php echo  get_option('bookingor_settings_fonts_headings') === 'Roboto' ? 'selected' : ''; ?>><?php esc_html_e('Roboto', 'bookingor'); ?></option>
                                                                    <option value="Merriweather" <?php echo  get_option('bookingor_settings_fonts_headings') === 'Merriweather' ? 'selected' : ''; ?>><?php esc_html_e('Merriweather', 'bookingor'); ?></option>
                                                                    <option value="Montserrat" <?php echo  get_option('bookingor_settings_fonts_headings') === 'Montserrat' ? 'selected' : ''; ?>><?php esc_html_e('Montserrat', 'bookingor'); ?></option>
                                                                    <option value="Mulish" <?php echo  get_option('bookingor_settings_fonts_headings') === 'Mulish' ? 'selected' : ''; ?>><?php esc_html_e('Mulish', 'bookingor'); ?></option>
                                                                    <option value="Nunito" <?php echo  get_option('bookingor_settings_fonts_headings') === 'Nunito' ? 'selected' : ''; ?>><?php esc_html_e('Nunito', 'bookingor'); ?></option>
                                                                    <option value="Asap Condensed" <?php echo  get_option('bookingor_settings_fonts_headings') === 'Asap Condensed' ? 'selected' : ''; ?>><?php esc_html_e('Asap Condensed', 'bookingor'); ?></option>
                                                                    <option value="Open Sans" <?php echo  get_option('bookingor_settings_fonts_headings') === 'Open Sans' ? 'selected' : ''; ?>><?php esc_html_e('Open Sans', 'bookingor'); ?></option>
                                                                    <option value="Barlow" <?php echo  get_option('bookingor_settings_fonts_headings') === 'Barlow' ? 'selected' : ''; ?>><?php esc_html_e('Barlow', 'bookingor'); ?></option>
                                                                    <option value="Oswald" <?php echo  get_option('bookingor_settings_fonts_headings') === 'Oswald' ? 'selected' : ''; ?>><?php esc_html_e('Oswald', 'bookingor'); ?></option>
                                                                    <option value="Bitter" <?php echo  get_option('bookingor_settings_fonts_headings') === 'Bitter' ? 'selected' : ''; ?>><?php esc_html_e('Bitter', 'bookingor'); ?></option>
                                                                    <option value="Poppins" <?php echo  get_option('bookingor_settings_fonts_headings') === 'Poppins' ? 'selected' : ''; ?>><?php esc_html_e('Poppins', 'bookingor'); ?></option>
                                                                    <option value="Carme" <?php echo  get_option('bookingor_settings_fonts_headings') === 'Carme' ? 'selected' : ''; ?>><?php esc_html_e('Carme', 'bookingor'); ?></option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-6 pd-1">
                                                        <label class="h-l-n lft bookingor-f-13"><?php esc_html_e('Text Font Family', 'bookingor'); ?></label>
                                                    </div>
                                                    <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-5 bookingor-col-lg-5 bookingor-col-xl-6 bookingor-g-0">
                                                        <div class="form-control-select form-control-select-sm">
                                                            <div class="mb-3">
                                                                <select class="form-select form-select-sm" name="settings_all_font_family" id="all-other-font-family">
                                                                    <option value="" selected>Theme Text Fonts</option>
                                                                    <option value="Lato" <?php echo  get_option('bookingor_settings_fonts_all_other') === 'Lato' ? 'selected' : ''; ?>><?php esc_html_e('Lato', 'bookingor'); ?></option>
                                                                    <option value="Roboto" <?php echo  get_option('bookingor_settings_fonts_all_other') === 'Roboto' ? 'selected' : ''; ?>><?php esc_html_e('Roboto', 'bookingor'); ?></option>
                                                                    <option value="Merriweather" <?php echo  get_option('bookingor_settings_fonts_all_other') === 'Merriweather' ? 'selected' : ''; ?>><?php esc_html_e('Merriweather', 'bookingor'); ?></option>
                                                                    <option value="Montserrat" <?php echo  get_option('bookingor_settings_fonts_all_other') === 'Montserrat' ? 'selected' : ''; ?>><?php esc_html_e('Montserrat', 'bookingor'); ?></option>
                                                                    <option value="Mulish" <?php echo  get_option('bookingor_settings_fonts_all_other') === 'Mulish' ? 'selected' : ''; ?>><?php esc_html_e('Mulish', 'bookingor'); ?></option>
                                                                    <option value="Nunito" <?php echo  get_option('bookingor_settings_fonts_all_other') === 'Nunito' ? 'selected' : ''; ?>><?php esc_html_e('Nunito', 'bookingor'); ?></option>
                                                                    <option value="Asap Condensed" <?php echo  get_option('bookingor_settings_fonts_all_other') === 'Asap Condensed' ? 'selected' : ''; ?>><?php esc_html_e('Asap Condensed', 'bookingor'); ?></option>
                                                                    <option value="Open Sans" <?php echo  get_option('bookingor_settings_fonts_all_other') === 'Open Sans' ? 'selected' : ''; ?>><?php esc_html_e('Open Sans', 'bookingor'); ?></option>
                                                                    <option value="Barlow" <?php echo  get_option('bookingor_settings_fonts_all_other') === 'Barlow' ? 'selected' : ''; ?>><?php esc_html_e('Barlow', 'bookingor'); ?></option>
                                                                    <option value="Oswald" <?php echo  get_option('bookingor_settings_fonts_all_other') === 'Oswald' ? 'selected' : ''; ?>><?php esc_html_e('Oswald', 'bookingor'); ?></option>
                                                                    <option value="Bitter" <?php echo  get_option('bookingor_settings_fonts_all_other') === 'Bitter' ? 'selected' : ''; ?>><?php esc_html_e('Bitter', 'bookingor'); ?></option>
                                                                    <option value="Poppins" <?php echo  get_option('bookingor_settings_fonts_all_other') === 'Poppins' ? 'selected' : ''; ?>><?php esc_html_e('Poppins', 'bookingor'); ?></option>
                                                                    <option value="Carme" <?php echo  get_option('bookingor_settings_fonts_all_other') === 'Carme' ? 'selected' : ''; ?>><?php esc_html_e('Carme', 'bookingor'); ?></option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="main-bd bookingor-g-0">
                                            <h6 class="h-ct"><?php esc_html_e('Background', 'bookingor'); ?></h6>
                                            <div class="row pt-2 pb-2">
                                                <div class=" row align-items-top mb-1  bdr-b">
                                                    <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-8 pd-1">
                                                        <label class="h-l-n lft bookingor-f-13"><?php esc_html_e('Background Border Radius', 'bookingor'); ?></label>
                                                    </div>
                                                    <div class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-4">
                                                        <div class="bookingor-d-flex align-items-center bookingor-gap-5">
                                                            <input type="number" class="form-control form-control-sm " min="0" name="settings_background_radius_design_6" tabindex="0" id="setting-background-radius" value="<?php echo esc_attr(str_replace('px', '', get_option('bookingor_settings_background_radius_design_6'))); ?>">
                                                            <div><?php esc_html_e('px', 'bookingor'); ?></div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class=" row align-items-top bdr-b">
                                                    <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-8 pd-1">
                                                        <label class="h-l-n lft bookingor-f-13"><?php esc_html_e('Background Border', 'bookingor'); ?></label>
                                                    </div>
                                                    <div class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-4 bookingor-g-0">
                                                        <div class="bookingor-d-flex align-items-center bookingor-gap-5">
                                                            <input type="number" class="form-control form-control-sm" min="0" name="settings_background_border_active_design_6" tabindex="0" id="setting-background-border-active" value="<?php echo esc_attr(str_replace('px', '', get_option('bookingor_settings_background_border_active_design_6'))); ?>">
                                                            <input type="color" name="settings_background_border_color_design_6" value="<?php echo esc_attr(get_option('bookingor_settings_background_border_color_design_6')); ?>">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="main-bd bookingor-g-0">
                                            <h6 class="h-ct"><?php esc_html_e('Buttons', 'bookingor'); ?></h6>
                                            <div class="row pt-2 pb-2">
                                                <div class="form-group row align-items-top mb-1 bdr-b">
                                                    <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-7 pd-1">
                                                        <label class="h-l-n lft bookingor-f-13"><?php esc_html_e('Book Button Text:', 'bookingor'); ?></label>
                                                    </div>
                                                    <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-5 bookingor-col-lg-5 bookingor-col-xl-5 bookingor-g-0">
                                                        <div class="form-control-select">
                                                            <input type="text" class="form-control form-control-sm" id="live-book-btn" name="settings_button_text_book" value="<?php echo esc_attr(get_option('bookingor_settings_button_text_book')); ?>">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-10 pd-1">
                                                        <label class="h-l-n lft bookingor-f-13"><?php esc_html_e('Book Button Background:', 'bookingor'); ?></label>
                                                    </div>
                                                    <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-5 bookingor-col-lg-5 bookingor-col-xl-2 bookingor-g-0">
                                                        <div class="form-control-select">
                                                            <input type="color" name="setting_color_continue_button_background" value="<?php echo esc_attr(get_option('bookingor_settings_color_continue_button_background')); ?>">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row mb-2 pb-2 ">
                                                    <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-10 pd-1">
                                                        <label class="h-l-n lft bookingor-f-13"><?php esc_html_e('Book Button Text Color:', 'bookingor'); ?></label>
                                                    </div>
                                                    <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-5 bookingor-col-lg-5 bookingor-col-xl-2 bookingor-g-0">
                                                        <div class="form-control-select">
                                                            <input type="color" name="setting_color_continue_button_text" value="<?php echo esc_attr(get_option('bookingor_settings_color_continue_button_text')); ?>">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class=" row align-items-top bdr-b mb-1 ">
                                                    <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-8 pd-1">
                                                        <label class="h-l-n lft bookingor-f-13"><?php esc_html_e('Button Border', 'bookingor'); ?></label>
                                                    </div>
                                                    <div class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-4 bookingor-g-0">
                                                        <div class="bookingor-d-flex align-items-center bookingor-gap-5">
                                                            <input type="number" class="form-control form-control-sm" min="0" name="settings_buttons_border_active" tabindex="0" id="setting-buttons-border-active" value="<?php echo esc_attr(str_replace('px', '', get_option('bookingor_settings_buttons_border_active'))); ?>">
                                                            <input type="color" name="settings_buttons_border_color" value="<?php echo esc_attr(get_option('bookingor_settings_buttons_border_color')); ?>">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class=" row align-items-top mb-1  bdr-b">
                                                    <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-8 pd-1">
                                                        <label class="h-l-n lft bookingor-f-13"><?php esc_html_e('Button Border Radius', 'bookingor'); ?></label>
                                                    </div>
                                                    <div class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-4">
                                                        <div class="bookingor-d-flex align-items-center bookingor-gap-5">
                                                            <input type="number" class="form-control form-control-sm " min="0" name="settings_buttons_radius" tabindex="0" id="setting-buttons-radius" value="<?php echo esc_attr(str_replace('px', '', get_option('bookingor_settings_buttons_radius'))); ?>">
                                                            <div><?php esc_html_e('px', 'bookingor'); ?></div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-group row align-items-top  bdr-b">
                                                    <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-7 pd-1 mt-1">
                                                        <label class="h-l-n lft bookingor-f-13"><?php esc_html_e('Back Button Text:', 'bookingor'); ?></label>
                                                    </div>
                                                    <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-5 bookingor-col-lg-5 bookingor-col-xl-5 bookingor-g-0">
                                                        <div class="form-control-select">
                                                            <input type="text" class="form-control form-control-sm" name="settings_back_button_text" value="<?php echo esc_attr(get_option('bookingor_settings_back_button_text')); ?>">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-10 pd-1">
                                                        <label class="h-l-n lft bookingor-f-13"><?php esc_html_e('Back Button Background Color:', 'bookingor'); ?></label>
                                                    </div>
                                                    <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-5 bookingor-col-lg-5 bookingor-col-xl-2 bookingor-g-0">
                                                        <div class="form-control-select">
                                                            <input type="color" name="setting_color_back_button_background" value="<?php echo esc_attr(get_option('bookingor_settings_color_back_button_background')); ?>">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-10 pd-1">
                                                        <label class="h-l-n lft bookingor-f-13"><?php esc_html_e('Back Button Text Color:', 'bookingor'); ?></label>
                                                    </div>
                                                    <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-5 bookingor-col-lg-5 bookingor-col-xl-2 bookingor-g-0">
                                                        <div class="form-control-select">
                                                            <input type="color" name="setting_color_back_button_text" value="<?php echo esc_attr(get_option('bookingor_settings_color_back_button_text')); ?>">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="bookingor-col-3 bookingor-col-sm-3 bookingor-col-md-3 bookingor-col-lg-9 bookingor-col-xl-9">
                                        <div class="tab-pane fade show active" id="pills-colors-n-fonts" role="tabpanel" aria-labelledby="pills-colors-n-fonts">
                                            <div class="bookingor design-1">

                                                <input type="hidden" id="get-time-format" name="get_time_format" value="<?php echo esc_attr(get_option('bookingor_time_format')); ?>">
                                                <div class="bookingor-container w-100 f-h bookingor-g-0 bookingor-flex flex-column">
                                                    <div id="bkinz-booking-design-2" class=" bookingor-flex flex-column h-100">
                                                        <div id="second-book" class="bookingor-ft  cal-pick ">
                                                            <div class="row bookingor-g-0 f-height">
                                                                <div class="bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-5 sidebar-1 bookingor-flex j-width bookingor-g-0">
                                                                    <div class="card-body">
                                                                        <div class="sidebar_container bookingor-flex flex-column live-category">
                                                                            <div class="mb-2 editing-business-details">

                                                                                <div class="bookingor-f-business-logo">
                                                                                    <img src="<?php echo esc_attr(!empty(get_option('bookingor_business_logo')) ? wp_get_attachment_url(get_option('bookingor_business_logo')) : Bookingor_Admin::$default_img); ?>" alt="">
                                                                                </div>

                                                                                <div>
                                                                                    <div class="bookingor-f-business-name">
                                                                                        <?php echo esc_html(get_option('bookingor_business_name')); ?>
                                                                                    </div>
                                                                                    <div class="bookingor-f-13 bookingor-f-business-descri"><?php echo esc_html(get_option('bookingor_business_description')); ?></div>

                                                                                    <div class="bookingor-f-business-phone"><?php echo esc_html(get_option('bookingor_business_phone')); ?></div>

                                                                                    <div class="bookingor-f-business-email"><?php echo esc_html(get_option('bookingor_business_email')); ?></div>

                                                                                </div>
                                                                            </div>
                                                                            <div class="flex-column bookingor-staff-editing-6">
                                                                                <div class="select">
                                                                                    <div id="employeeWarning" class="select_warning bookingor-d-none align-items-center justify-content-center">
                                                                                        <span class="bookingor-flex align-items-center justify-content-center">!</span>
                                                                                        <?php esc_html_e('Must Select a employee', 'bookingor'); ?>
                                                                                    </div>
                                                                                    <div class="bookingor-flex align-items-center justify-content-between">
                                                                                        <div id="bookingor-staff-editing" class="full-head-1"><?php echo esc_html(get_option('bookingor_settings_staff_name')); ?></div>
                                                                                    </div>
                                                                                    <div id="selectListEmployee-1" class="select-list-1 bookingor-staff-panel-6">
                                                                                        <ul class="bookingor-flex emp-g flex-wrap gap-x-10">

                                                                                            <li data-select="select-shop" class="shop-list-1 select_list no-shadow get_all_data">
                                                                                                <div class="bookingor-flex align-items-center">
                                                                                                    <i class="fas fa-check-circle"></i>
                                                                                                    <div class="right bookingor-flex justify-content-start flex-row">
                                                                                                        <div class="bookingor-user-avatar">

                                                                                                            <img class="memeber-ava" src="" data-avatar="Staff Name" alt="" />

                                                                                                        </div>
                                                                                                        <div class="staff-data live-category">
                                                                                                            <div class="staff-name">
                                                                                                                Staff Name</div>
                                                                                                            <div class="staff-de">
                                                                                                                <div class="staff-cl">
                                                                                                                    <i class="bx bx-phone-call"></i>
                                                                                                                    <span class="staff-cl">555 555 555</span>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </li>

                                                                                        </ul>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="select">
                                                                                <div class="bookingor-flex gap-5">
                                                                                    <div class="full-head-1 live-service"><?php echo esc_html(get_option('bookingor_settings_service_name')); ?></div>
                                                                                    <div id="serviceWarning" class="align-items-center justify-content-center">
                                                                                        <span class="select_warning align-items-center bookingor-d-none justify-content-center">
                                                                                            <?php esc_html_e("Select a ", "bookingor"); ?><?php echo esc_html(get_option('bookingor_settings_service_name')); ?></span>
                                                                                        <span class="blank_wraing bookingor-d-none"><?php esc_html_e("No ", "bookingor"); ?><?php echo esc_html(get_option('bookingor_settings_service_name')); ?><?php esc_html_e(" Try another", "bookingor"); ?></span>
                                                                                    </div>
                                                                                </div>
                                                                                <div id="selectService-2" class="select-list-1">
                                                                                    <ul class="main-carousel all-services-shw row">

                                                                                        <li class="full-service-2 bookingor-full-services get_all_data select_list service-list-view">
                                                                                            <div class="list-f-srvs">
                                                                                                <div class="serv-detal bookingor-d-flex w-100">
                                                                                                    <div class="service-card-contents">
                                                                                                        <div class="service-heading-1">Service Name Dummy 1</div>
                                                                                                    </div>
                                                                                                    <div class="bookingor-d-flex">



                                                                                                        <div class="w-100">
                                                                                                            <div class="bookingor-f-content bookingor-line-h">Service Dummy description here to show you how it works</div>

                                                                                                            <div class="service-duration mb-1">
                                                                                                                <div class="bookingor-d-flex gap-1 ">
                                                                                                                    <div class="bookingor-d-flex"><svg xmlns="http://www.w3.org/2000/svg" class="bookingor-icon-duration" viewBox="0 0 24 24" fill="currentColor">
                                                                                                                            <path d="M12 22C6.47715 22 2 17.5228 2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12C22 17.5228 17.5228 22 12 22ZM12 20C16.4183 20 20 16.4183 20 12C20 7.58172 16.4183 4 12 4C7.58172 4 4 7.58172 4 12C4 16.4183 7.58172 20 12 20ZM13 12H17V14H11V7H13V12Z"></path>
                                                                                                                        </svg></div>
                                                                                                                    <div class="bookingor-f-15">30 Min</div>
                                                                                                                </div>
                                                                                                            </div>

                                                                                                            <div class="service-location mb-1">
                                                                                                                <div class="bookingor-d-flex gap-1 align-items-start">
                                                                                                                    <div class="bookingor-d-flex pt-1">
                                                                                                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="bookingor-icon-location" fill="currentColor">
                                                                                                                            <path d="M12 20.8995L16.9497 15.9497C19.6834 13.2161 19.6834 8.78392 16.9497 6.05025C14.2161 3.31658 9.78392 3.31658 7.05025 6.05025C4.31658 8.78392 4.31658 13.2161 7.05025 15.9497L12 20.8995ZM12 23.7279L5.63604 17.364C2.12132 13.8492 2.12132 8.15076 5.63604 4.63604C9.15076 1.12132 14.8492 1.12132 18.364 4.63604C21.8787 8.15076 21.8787 13.8492 18.364 17.364L12 23.7279ZM12 13C13.1046 13 14 12.1046 14 11C14 9.89543 13.1046 9 12 9C10.8954 9 10 9.89543 10 11C10 12.1046 10.8954 13 12 13ZM12 15C9.79086 15 8 13.2091 8 11C8 8.79086 9.79086 7 12 7C14.2091 7 16 8.79086 16 11C16 13.2091 14.2091 15 12 15Z"></path>
                                                                                                                        </svg>
                                                                                                                    </div>
                                                                                                                    <div class="bookingor-f-12 bookingor-f-location-address">Address, City</div>
                                                                                                                </div>
                                                                                                            </div>

                                                                                                            <div class="service-price">
                                                                                                                <div class="bokingor-f-cost <?php echo esc_attr(get_option('bookingor_currency_position_change')); ?> bookingor-flex">
                                                                                                                    <div class="<?php echo esc_attr(get_option('bookingor_currency_position_change')); ?>">
                                                                                                                        <?php echo esc_html(get_option('bookingor_settings_currency_symbol')); ?>
                                                                                                                    </div>
                                                                                                                    <div>15</div>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                        </div>

                                                                                                        <div class="f-service-image <?php echo esc_attr(get_option("bookingor_settings_service_images_icons")); ?>">
                                                                                                            <img class="serv-icon" src="<?php echo esc_attr(Bookingor_Admin::$default_img); ?>" alt="" />
                                                                                                        </div>

                                                                                                    </div>
                                                                                                </div>

                                                                                            </div>
                                                                                        </li>

                                                                                    </ul>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div id=" bookingor-serv-6" class="bookingor-col-sm-12 bookingor-col-md-12 j-width bookingor-col-lg-12 bookingor-col-xl-7 bookingor-g-0 flex-column bookingor-d-flex">
                                                                    <div class="card-body">

                                                                        <div class="row bookingor-g-0  bookingor-g-0 tp-pd-oly">
                                                                            <div class="bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-8 bookingor-flex flex-column lf-rt-pd">
                                                                                <div class="card-body">
                                                                                    <div class="bookingor-flex flex-column">
                                                                                        <div class="select">
                                                                                            <div class="calendar-full-all" id="calendar-full"></div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="bookingor-col-sm-12 bookingor-col-md-4 bookingor-col-lg-4  bookingor-flex flex-column bookingor-g-0" id="time-slot-sw">
                                                                                <div class="card-body">
                                                                                    <div id="main-time-container">
                                                                                        <div class="select">
                                                                                            <div id="picktimeWarning" class="select_warning bookingor-d-none align-items-center justify-content-center">
                                                                                                <span class="bookingor-flex align-items-center justify-content-center">!</span>
                                                                                                <?php esc_html_e("Must Select a Time", "bookingor"); ?>
                                                                                            </div>
                                                                                            <div class="bookingor-flex align-items-center justify-content-between">
                                                                                                <div class="full-head-1 lf-pd-time pick-time-editing-c"><?php echo esc_html(get_option("bookingor_settings_time_name"), "bookingor"); ?></div>
                                                                                            </div>
                                                                                            <div id="selectPickTime-1" class="select-list-1">
                                                                                                <ul class="bookingor-flex flex-wrap all-pick-time select-four max-h-156">
                                                                                                    <li class="select-picktime-1 select_list no-shadow">
                                                                                                        <div class="t-bg">09:00 - 10:00 AM</div>
                                                                                                    </li>
                                                                                                    <li class="select-picktime-1 select_list no-shadow">
                                                                                                        <div class="t-bg">10:00 - 11:00 AM</div>
                                                                                                    </li>
                                                                                                    <li class="select-picktime-1 select_list no-shadow">
                                                                                                        <div class="t-bg">11:00 - 12:00 AM</div>
                                                                                                    </li>
                                                                                                    <li class="select-picktime-1 select_list no-shadow">
                                                                                                        <div class="t-bg">12:00 - 01:00 AM</div>
                                                                                                    </li>
                                                                                                    <li class="select-picktime-1 select_list no-shadow">
                                                                                                        <div class="t-bg">01:00 - 02:00 AM</div>
                                                                                                    </li>
                                                                                                    <li class="select-picktime-1 select_list no-shadow">
                                                                                                        <div class="t-bg">02:00 - 03:00 AM</div>
                                                                                                    </li>
                                                                                                    <li class="select-picktime-1 select_list no-shadow">
                                                                                                        <div class="t-bg">03:00 - 04:00 AM</div>
                                                                                                    </li>
                                                                                                    <li class="select-picktime-1 select_list no-shadow">
                                                                                                        <div class="t-bg">04:00 - 05:00 AM</div>
                                                                                                    </li>
                                                                                                </ul>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="main_footer bookingor-d-flex align-items-center justify-content-between main_botm">
                                                                        <div class="bookingor-flex justify-content-start">
                                                                        </div>
                                                                        <div class="bookingor-flex justify-content-end" id="check-repeat">
                                                                            <button type="button" id="book-ready-design-2" class="btn_orange bookingor-button ready-b ready-book bookingor-cont-btn"><?php echo esc_html(get_option("bookingor_settings_button_text_book")); ?></button>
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
                            <div class="tab-pane fade" id="v-pills-category-services" role="tabpanel" aria-labelledby="v-pills-category-services-tab">
                                <div class="row">
                                    <div class="bookingor-col-xl-3">
                                        <div class="bookingor-col-xl-12 bookingor-col-lg-12 bookingor-col-md-12 bookingor-col-sm-12 bookingor-col-12" id="category-setting-active">

                                            <div>
                                                <div class="bookingor-col-xl-12 bookingor-col-lg-12 bookingor-col-md-12 bookingor-col-sm-12 bookingor-col-12" id="service-setting-active">
                                                    <div class="main-bd">
                                                        <div class="h-ct">
                                                            <div class="inte-inner-h">
                                                                <div>
                                                                    <h6><?php esc_html_e('Services', 'bookingor'); ?></h6>
                                                                </div>

                                                            </div>
                                                        </div>
                                                        <div class="sub-main-data">
                                                            <div class="form-group row align-items-center mb-2 mt-2">
                                                                <div class="bookingor-col-12 bookingor-col-sm-10 bookingor-col-md-10 bookingor-col-lg-10 bookingor-col-xl-10 pd-1">
                                                                    <label class="h-l-n bookingor-f-13"><?php esc_html_e('Service Required', 'bookingor'); ?></label>
                                                                </div>
                                                                <div class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-2 bookingor-g-0">
                                                                    <input type="checkbox" name="settings_service_required" tabindex="0" id="setting-service-required" value="<?php echo esc_attr(get_option('bookingor_settings_service_required')); ?>">
                                                                </div>
                                                            </div>
                                                            <div class="form-group row align-items-center mb-2 mt-2">
                                                                <div class="bookingor-col-12 bookingor-col-sm-10 bookingor-col-md-10 bookingor-col-lg-10 bookingor-col-xl-10 pd-1">
                                                                    <label class="h-l-n bookingor-f-13"><?php esc_html_e('Show Service Description in Services', 'bookingor'); ?></label>
                                                                </div>
                                                                <div class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-2 bookingor-g-0">
                                                                    <input type="checkbox" name="settings_service_description_show" tabindex="0" id="setting-service-description-show" value="<?php echo esc_attr(get_option('bookingor_settings_service_description_show')); ?>">
                                                                </div>
                                                            </div>
                                                            <div class="form-group row align-items-center mb-2 mt-2">
                                                                <div class="bookingor-col-12 bookingor-col-sm-10 bookingor-col-md-10 bookingor-col-lg-10 bookingor-col-xl-10 pd-1">
                                                                    <label class="h-l-n bookingor-f-13"><?php esc_html_e('Show Service Price in Services', 'bookingor'); ?></label>
                                                                </div>
                                                                <div class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-2 bookingor-g-0">
                                                                    <input type="checkbox" name="settings_service_price_show" tabindex="0" id="setting-service-price-show" value="<?php echo esc_attr(get_option('bookingor_settings_service_price_show')); ?>">
                                                                </div>
                                                            </div>
                                                            <div class="form-group row align-items-center mb-2 mt-2">
                                                                <div class="bookingor-col-12 bookingor-col-sm-10 bookingor-col-md-10 bookingor-col-lg-10 bookingor-col-xl-10 pd-1">
                                                                    <label class="h-l-n bookingor-f-13"><?php esc_html_e('Show Service Duration in Services', 'bookingor'); ?></label>
                                                                </div>
                                                                <div class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-2 bookingor-g-0">
                                                                    <input type="checkbox" name="settings_service_duration_show" tabindex="0" id="setting-service-duration-show" value="<?php echo esc_attr(get_option('bookingor_settings_service_duration_show')); ?>">
                                                                </div>
                                                            </div>

                                                            <div class="form-group row align-items-center mb-2 mt-2">
                                                                <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-6 bookingor-col-lg-6 bookingor-col-xl-5 pd-1">
                                                                    <label class="h-l-n bookingor-f-13"><?php esc_html_e('Service Label', 'bookingor'); ?></label>
                                                                </div>
                                                                <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-6 bookingor-col-lg-6 bookingor-col-xl-7">
                                                                    <input type="text" class="form-control form-control-sm" name="settings_service_name" tabindex="0" id="setting-service-name" value="<?php echo esc_attr(get_option('bookingor_settings_service_name')); ?>">
                                                                </div>
                                                            </div>
                                                            <div class="form-group row align-items-center mb-2 mt-2">
                                                                <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-10 bookingor-col-lg-6 bookingor-col-xl-7 pd-1">
                                                                    <label class="h-l-n bookingor-f-13"><?php esc_html_e('Service Images/Icons', 'bookingor'); ?></label>
                                                                </div>
                                                                <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-2 bookingor-col-lg-6 bookingor-col-xl-5">
                                                                    <div class="row">
                                                                        <div>
                                                                            <input type="radio" id="bookingor-service-images-show" name="settings_service_images_icons" value="bookingor-service-images-show" <?php echo get_option('bookingor_settings_service_images_icons') === 'bookingor-service-images-show' ? 'checked' : ''; ?>>
                                                                            <label for="bookingor-service-images-show" class="bookingor-f-13"><?php esc_html_e('Images', 'bookingor'); ?></label>
                                                                        </div>
                                                                        <div>
                                                                            <input type="radio" id="bookingor-service-icons-show" name="settings_service_images_icons" value="bookingor-service-icons-show" <?php echo get_option('bookingor_settings_service_images_icons') === 'bookingor-service-icons-show' ? 'checked' : ''; ?>>
                                                                            <label for="bookingor-service-icons-show" class="bookingor-f-13"><?php esc_html_e('Icons', 'bookingor'); ?></label>

                                                                        </div>
                                                                    </div>
                                                                </div>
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
                                                                <h6><?php esc_html_e('Location', 'bookingor'); ?></h6>
                                                            </div>
                                                            <div class="service-tier-toggle">
                                                                <label class="switch">
                                                                    <input type="checkbox" name="location_front_active" tabindex="0" value="<?php echo esc_attr(get_option('bookingor_settings_location_active')); ?>" id="location-active-toggle">
                                                                    <span class="slider round"></span>
                                                                </label>
                                                                <span class="switch-text"><?php esc_html_e('Disabled', 'bookingor'); ?></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="sub-main-data">

                                                        <div class="form-group row align-items-center mb-2 mt-2">
                                                            <div class="bookingor-col-12 bookingor-col-sm-10 bookingor-col-md-10 bookingor-col-lg-10 bookingor-col-xl-5 pd-1">
                                                                <label class="h-l-n bookingor-f-13"><?php esc_html_e('location Address', 'bookingor'); ?></label>
                                                            </div>
                                                            <div class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-7">
                                                                <input type="checkbox" name="settings_location_address" tabindex="0" id="setting-location-address" value="<?php echo esc_attr(get_option('bookingor_settings_location_address')); ?>">
                                                            </div>
                                                        </div>
                                                        <div class="form-group row align-items-center mb-2 mt-2">
                                                            <div class="bookingor-col-12 bookingor-col-sm-10 bookingor-col-md-10 bookingor-col-lg-10 bookingor-col-xl-5 pd-1">
                                                                <label class="h-l-n bookingor-f-13"><?php esc_html_e('Location City', 'bookingor'); ?></label>
                                                            </div>
                                                            <div class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-7">
                                                                <input type="checkbox" name="settings_location_city" tabindex="0" id="setting-location-city" value="<?php echo esc_attr(get_option('bookingor_settings_location_city')); ?>">
                                                            </div>
                                                        </div>


                                                    </div>
                                                </div>
                                            </div>
                                            <div class="main-bd">
                                                <div class="h-ct">
                                                    <div class="inte-inner-h">
                                                        <div>
                                                            <h6><?php esc_html_e('Staff', 'bookingor'); ?></h6>
                                                        </div>
                                                        <div class="staff-tier-toggle">
                                                            <label class="switch">
                                                                <input type="checkbox" name="staff_front_active" tabindex="0" value="<?php echo esc_attr(get_option('bookingor_settings_staff_active')); ?>" id="staff-active-toggle">
                                                                <span class="slider round"></span>
                                                            </label>
                                                            <span class="switch-text"><?php esc_html_e('Disabled', 'bookingor'); ?></span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="sub-main-data">
                                                    <div class="form-group row align-items-center mb-2 mt-2">
                                                        <div class="bookingor-col-12 bookingor-col-sm-10 bookingor-col-md-10 bookingor-col-lg-10 bookingor-col-xl-5 pd-1">
                                                            <label class="h-l-n bookingor-f-13"><?php esc_html_e('Staff Required', 'bookingor'); ?></label>
                                                        </div>
                                                        <div class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-7">
                                                            <input type="checkbox" name="settings_staff_required" tabindex="0" id="setting-staff-required" value="<?php echo esc_attr(get_option('bookingor_settings_staff_required')); ?>">
                                                        </div>
                                                    </div>
                                                    <div class="form-group row align-items-center mb-2 mt-2">
                                                        <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-6 bookingor-col-lg-6 bookingor-col-xl-5 pd-1">
                                                            <label class="h-l-n bookingor-f-13"><?php esc_html_e('Staff Label', 'bookingor'); ?></label>
                                                        </div>
                                                        <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-6 bookingor-col-lg-6 bookingor-col-xl-7">
                                                            <input type="text" name="settings_staff_name" tabindex="0" id="setting-staff-name" value="<?php echo esc_attr(get_option('bookingor_settings_staff_name')); ?>">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                    <div class="bookingor-col-3 bookingor-col-sm-3 bookingor-col-md-3 bookingor-col-lg-9 bookingor-col-xl-9">
                                        <div class="bookingor design-1">

                                            <input type="hidden" id="get-time-format" name="get_time_format" value="<?php echo esc_attr(get_option('bookingor_time_format')); ?>">
                                            <div class="bookingor-container w-100 f-h bookingor-g-0 bookingor-flex flex-column">
                                                <div id="bkinz-booking-design-2" class=" bookingor-flex flex-column h-100">
                                                    <div id="second-book" class="bookingor-ft  cal-pick ">
                                                        <div class="row bookingor-g-0 f-height">
                                                            <div class="bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-5 sidebar-1 bookingor-flex j-width bookingor-g-0">
                                                                <div class="card-body">
                                                                    <div class="sidebar_container bookingor-flex flex-column live-category">
                                                                        <div class="mb-2 editing-business-details">

                                                                            <div class="bookingor-f-business-logo">
                                                                                <img src="<?php echo esc_attr(!empty(get_option('bookingor_business_logo')) ? wp_get_attachment_url(get_option('bookingor_business_logo')) : Bookingor_Admin::$default_img); ?>" alt="">
                                                                            </div>

                                                                            <div>
                                                                                <div class="bookingor-f-business-name">
                                                                                    <?php echo esc_html(get_option('bookingor_business_name')); ?>
                                                                                </div>
                                                                                <div class="bookingor-f-13 bookingor-f-business-descri"><?php echo esc_html(get_option('bookingor_business_description')); ?></div>

                                                                                <div class="bookingor-f-business-phone"><?php echo esc_html(get_option('bookingor_business_phone')); ?></div>

                                                                                <div class="bookingor-f-business-email"><?php echo esc_html(get_option('bookingor_business_email')); ?></div>

                                                                            </div>
                                                                        </div>
                                                                        <div class=" flex-column bookingor-staff-editing-6">
                                                                            <div class="select">
                                                                                <div id="employeeWarning" class="select_warning bookingor-d-none align-items-center justify-content-center">
                                                                                    <span class="bookingor-flex align-items-center justify-content-center">!</span>
                                                                                    <?php esc_html_e('Must Select a employee', 'bookingor'); ?>
                                                                                </div>
                                                                                <div class="bookingor-flex align-items-center justify-content-between">
                                                                                    <div id="bookingor-staff-editing" class="full-head-1 live-staff-name"><?php echo esc_html(get_option('bookingor_settings_staff_name')); ?></div>
                                                                                </div>
                                                                                <div id="selectListEmployee-1" class="select-list-1 bookingor-staff-panel-6">
                                                                                    <ul class="bookingor-flex emp-g flex-wrap gap-x-10">

                                                                                        <li data-select="select-shop" class="shop-list-1 select_list no-shadow get_all_data">
                                                                                            <div class="bookingor-flex align-items-center">
                                                                                                <i class="fas fa-check-circle"></i>
                                                                                                <div class="right bookingor-flex justify-content-start flex-row">
                                                                                                    <div class="bookingor-user-avatar">

                                                                                                        <img class="memeber-ava" src="" data-avatar="Staff Name" alt="" />

                                                                                                    </div>
                                                                                                    <div class="staff-data">
                                                                                                        <div class="staff-name">
                                                                                                            Staff Name</div>
                                                                                                        <div class="staff-de">
                                                                                                            <div class="staff-cl">
                                                                                                                <i class="bx bx-phone-call"></i>
                                                                                                                <span class="staff-cl">555 555 555</span>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </li>

                                                                                    </ul>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="select">
                                                                            <div class="bookingor-flex gap-5">
                                                                                <div class="full-head-1 live-service"><?php echo esc_html(get_option('bookingor_settings_service_name')); ?></div>
                                                                                <div id="serviceWarning" class="align-items-center justify-content-center">
                                                                                    <span class="select_warning align-items-center bookingor-d-none justify-content-center">
                                                                                        <?php esc_html_e("Select a ", "bookingor"); ?><?php echo esc_html(get_option('bookingor_settings_service_name')); ?></span>
                                                                                    <span class="blank_wraing bookingor-d-none"><?php esc_html_e("No ", "bookingor"); ?><?php echo esc_html(get_option('bookingor_settings_service_name')); ?><?php esc_html_e(" Try another", "bookingor"); ?></span>
                                                                                </div>
                                                                            </div>
                                                                            <div id="selectService-2" class="select-list-1">
                                                                                <ul class="main-carousel all-services-shw row">

                                                                                    <li class="full-service-2 bookingor-full-services get_all_data select_list service-list-view">
                                                                                        <div class="list-f-srvs">
                                                                                            <div class="serv-detal bookingor-d-flex w-100">
                                                                                                <div class="service-card-contents">
                                                                                                    <div class="service-heading-1">Service Name Dummy 1</div>
                                                                                                </div>
                                                                                                <div class="bookingor-f-content bookingor-line-h">Service Dummy description here to show you how it works</div>

                                                                                                <div class="service-duration mb-1">
                                                                                                    <div class="bookingor-d-flex gap-1 ">
                                                                                                        <div class="bookingor-d-flex"><svg xmlns="http://www.w3.org/2000/svg" class="bookingor-icon-duration" viewBox="0 0 24 24" fill="currentColor">
                                                                                                                <path d="M12 22C6.47715 22 2 17.5228 2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12C22 17.5228 17.5228 22 12 22ZM12 20C16.4183 20 20 16.4183 20 12C20 7.58172 16.4183 4 12 4C7.58172 4 4 7.58172 4 12C4 16.4183 7.58172 20 12 20ZM13 12H17V14H11V7H13V12Z"></path>
                                                                                                            </svg></div>
                                                                                                        <div class="bookingor-f-15">30 Min</div>
                                                                                                    </div>
                                                                                                </div>

                                                                                                <div class="service-location mb-1">
                                                                                                    <div class="bookingor-d-flex gap-1 align-items-start">
                                                                                                        <div class="bookingor-d-flex pt-1">
                                                                                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="bookingor-icon-location" fill="currentColor">
                                                                                                                <path d="M12 20.8995L16.9497 15.9497C19.6834 13.2161 19.6834 8.78392 16.9497 6.05025C14.2161 3.31658 9.78392 3.31658 7.05025 6.05025C4.31658 8.78392 4.31658 13.2161 7.05025 15.9497L12 20.8995ZM12 23.7279L5.63604 17.364C2.12132 13.8492 2.12132 8.15076 5.63604 4.63604C9.15076 1.12132 14.8492 1.12132 18.364 4.63604C21.8787 8.15076 21.8787 13.8492 18.364 17.364L12 23.7279ZM12 13C13.1046 13 14 12.1046 14 11C14 9.89543 13.1046 9 12 9C10.8954 9 10 9.89543 10 11C10 12.1046 10.8954 13 12 13ZM12 15C9.79086 15 8 13.2091 8 11C8 8.79086 9.79086 7 12 7C14.2091 7 16 8.79086 16 11C16 13.2091 14.2091 15 12 15Z"></path>
                                                                                                            </svg>
                                                                                                        </div>
                                                                                                        <div class="bookingor-f-12 bookingor-f-location-address">Address, City</div>
                                                                                                    </div>
                                                                                                </div>

                                                                                                <div class="service-price">
                                                                                                    <div class="bokingor-f-cost <?php echo esc_attr(get_option('bookingor_currency_position_change')); ?> bookingor-flex">
                                                                                                        <div class="<?php echo esc_attr(get_option('bookingor_currency_position_change')); ?>">
                                                                                                            <?php echo esc_html(get_option('bookingor_settings_currency_symbol')); ?>
                                                                                                        </div>
                                                                                                        <div>15</div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="f-service-image <?php echo esc_attr(get_option("bookingor_settings_service_images_icons")); ?>">
                                                                                                <img class="serv-icon" src="<?php echo esc_attr(Bookingor_Admin::$default_img); ?>" alt="" />
                                                                                            </div>
                                                                                        </div>
                                                                                    </li>

                                                                                </ul>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div id="bookingor-serv-6" class="bookingor-col-sm-12 bookingor-col-md-12 j-width bookingor-col-lg-12 bookingor-col-xl-7 bookingor-g-0 flex-column bookingor-d-flex">
                                                                <div class="card-body">

                                                                    <div class="row bookingor-g-0  bookingor-g-0 tp-pd-oly">
                                                                        <div class="bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-8 bookingor-flex flex-column lf-rt-pd">
                                                                            <div class="card-body">
                                                                                <div class="bookingor-flex flex-column">
                                                                                    <div class="select">
                                                                                        <div class="calendar-full-all" id="calendar-full"></div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="bookingor-col-sm-12 bookingor-col-md-4 bookingor-col-lg-4  bookingor-flex flex-column bookingor-g-0" id="time-slot-sw">
                                                                            <div class="card-body">
                                                                                <div id="main-time-container">
                                                                                    <div class="select">
                                                                                        <div id="picktimeWarning" class="select_warning bookingor-d-none align-items-center justify-content-center">
                                                                                            <span class="bookingor-flex align-items-center justify-content-center">!</span>
                                                                                            <?php esc_html_e("Must Select a Time", "bookingor"); ?>
                                                                                        </div>
                                                                                        <div class="bookingor-flex align-items-center justify-content-between">
                                                                                            <div class="full-head-1 lf-pd-time pick-time-editing-c"><?php echo esc_html(get_option("bookingor_settings_time_name"), "bookingor"); ?></div>
                                                                                        </div>
                                                                                        <div id="selectPickTime-1" class="select-list-1">
                                                                                            <ul class="bookingor-flex flex-wrap all-pick-time select-four max-h-156">
                                                                                                <li class="select-picktime-1 select_list no-shadow">
                                                                                                    <div class="t-bg">09:00 - 10:00 AM</div>
                                                                                                </li>
                                                                                                <li class="select-picktime-1 select_list no-shadow">
                                                                                                    <div class="t-bg">10:00 - 11:00 AM</div>
                                                                                                </li>
                                                                                                <li class="select-picktime-1 select_list no-shadow">
                                                                                                    <div class="t-bg">11:00 - 12:00 AM</div>
                                                                                                </li>
                                                                                                <li class="select-picktime-1 select_list no-shadow">
                                                                                                    <div class="t-bg">12:00 - 01:00 AM</div>
                                                                                                </li>
                                                                                                <li class="select-picktime-1 select_list no-shadow">
                                                                                                    <div class="t-bg">01:00 - 02:00 AM</div>
                                                                                                </li>
                                                                                                <li class="select-picktime-1 select_list no-shadow">
                                                                                                    <div class="t-bg">02:00 - 03:00 AM</div>
                                                                                                </li>
                                                                                                <li class="select-picktime-1 select_list no-shadow">
                                                                                                    <div class="t-bg">03:00 - 04:00 AM</div>
                                                                                                </li>
                                                                                                <li class="select-picktime-1 select_list no-shadow">
                                                                                                    <div class="t-bg">04:00 - 05:00 AM</div>
                                                                                                </li>
                                                                                            </ul>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="main_footer bookingor-d-flex align-items-center justify-content-between main_botm">
                                                                    <div class="bookingor-flex justify-content-start">
                                                                    </div>
                                                                    <div class="bookingor-flex justify-content-end" id="check-repeat">
                                                                        <button type="button" id="book-ready-design-2" class="btn_orange bookingor-button ready-b ready-book bookingor-cont-btn"><?php echo esc_html(get_option("bookingor_settings_button_text_book")); ?></button>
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
                            <div class="tab-pane fade" id="v-pills-business-details" role="tabpanel" aria-labelledby="v-pills-business-details-tab">
                                <div class="row">
                                    <div class="bookingor-col-xl-3">
                                        <div class="bookingor-col-xl-12 bookingor-col-lg-12 bookingor-col-md-12 bookingor-col-sm-12 bookingor-col-12" id="category-setting-active">


                                            <div class="bookingor-col-xl-12 bookingor-col-lg-12 bookingor-col-md-12 bookingor-col-sm-12 bookingor-col-12" id="date-time-setting-active">
                                                <div class="main-bd">
                                                    <div class="h-ct">
                                                        <div class="inte-inner-h">
                                                            <div>
                                                                <h6><?php esc_html_e('Date and Time', 'bookingor'); ?></h6>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="sub-main-data">
                                                        <div class="form-group row align-items-center mb-2 mt-2">
                                                            <div class="bookingor-col-12 bookingor-col-sm-10 bookingor-col-md-10 bookingor-col-lg-10 bookingor-col-xl-5 pd-1">
                                                                <label class="h-l-n bookingor-f-13"><?php esc_html_e('Time Required', 'bookingor'); ?></label>
                                                            </div>
                                                            <div class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-7">
                                                                <input type="checkbox" name="settings_timing_required" tabindex="0" id="setting-timinig-required" value="<?php echo esc_attr(get_option('bookingor_settings_time_required')); ?>">
                                                            </div>
                                                        </div>
                                                        <div class="form-group row align-items-center mb-2 mt-2">
                                                            <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-6 bookingor-col-lg-6 bookingor-col-xl-5 pd-1">
                                                                <label class="h-l-n bookingor-f-13"><?php esc_html_e('Time Label', 'bookingor'); ?></label>
                                                            </div>
                                                            <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-6 bookingor-col-lg-6 bookingor-col-xl-7">
                                                                <input type="text" class="form-control form-control-sm" name="settings_timing_name" tabindex="0" id="setting-date-time-name" value="<?php echo esc_attr(get_option('bookingor_settings_time_name')); ?>">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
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
                                                <div class="sub-main-data">
                                                    <div class="form-group row align-items-center mb-2 mt-2">
                                                        <div class="bookingor-col-12 bookingor-col-sm-10 bookingor-col-md-10 bookingor-col-lg-10 bookingor-col-xl-9 pd-1">
                                                            <label class="h-l-n"><?php esc_html_e("Show Business Logo", "bookingor"); ?></label>
                                                        </div>
                                                        <div class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-3">
                                                            <input type="checkbox" name="settings_business_logo_required" tabindex="0" id="setting-business-logo-required" value="<?php echo esc_attr(get_option('bookingor_settings_business_logo_required')); ?>">
                                                        </div>
                                                    </div>
                                                    <div class="form-group row align-items-center mb-2 mt-2">
                                                        <div class="bookingor-col-12 bookingor-col-sm-10 bookingor-col-md-10 bookingor-col-lg-10 bookingor-col-xl-9 pd-1">
                                                            <label class="h-l-n"><?php esc_html_e("Show Business Description", "bookingor"); ?></label>
                                                        </div>
                                                        <div class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-3">
                                                            <input type="checkbox" name="settings_business_description_required" tabindex="0" id="setting-business-description-required" value="<?php echo esc_attr(get_option('bookingor_settings_business_description_required')); ?>">
                                                        </div>
                                                    </div>
                                                    <div class="form-group row align-items-center mb-2 mt-2">
                                                        <div class="bookingor-col-12 bookingor-col-sm-10 bookingor-col-md-10 bookingor-col-lg-10 bookingor-col-xl-9 pd-1">
                                                            <label class="h-l-n"><?php esc_html_e("Show Business Name", "bookingor"); ?></label>
                                                        </div>
                                                        <div class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-3">
                                                            <input type="checkbox" name="settings_business_name_required" tabindex="0" id="setting-business-name-required" value="<?php echo esc_attr(get_option('bookingor_settings_business_name_required')); ?>">
                                                        </div>
                                                    </div>
                                                    <div class="form-group row align-items-center mb-2 mt-2">
                                                        <div class="bookingor-col-12 bookingor-col-sm-10 bookingor-col-md-10 bookingor-col-lg-10 bookingor-col-xl-9 pd-1">
                                                            <label class="h-l-n"><?php esc_html_e("Show Business Phone Number", "bookingor"); ?></label>
                                                        </div>
                                                        <div class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-3">
                                                            <input type="checkbox" name="settings_business_phone_required" tabindex="0" id="setting-business-phone-required" value="<?php echo esc_attr(get_option('bookingor_settings_business_phone_required') ? 'on' : "off"); ?>">
                                                        </div>
                                                    </div>
                                                    <div class="form-group row align-items-center mb-2 mt-2">
                                                        <div class="bookingor-col-12 bookingor-col-sm-10 bookingor-col-md-10 bookingor-col-lg-10 bookingor-col-xl-9 pd-1">
                                                            <label class="h-l-n"><?php esc_html_e("Show Business Email", "bookingor"); ?></label>
                                                        </div>
                                                        <div class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-3">
                                                            <input type="checkbox" name="settings_business_email_required" tabindex="0" id="setting-business-email-required" value="<?php echo esc_attr(get_option('bookingor_settings_business_email_required')); ?>">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                    <div class="bookingor-col-3 bookingor-col-sm-3 bookingor-col-md-3 bookingor-col-lg-9 bookingor-col-xl-9">
                                        <div class="bookingor design-1">

                                            <input type="hidden" id="get-time-format" name="get_time_format" value="<?php echo esc_attr(get_option('bookingor_time_format')); ?>">
                                            <div class="bookingor-container w-100 f-h bookingor-g-0 bookingor-flex flex-column">
                                                <div id="bkinz-booking-design-2" class=" bookingor-flex flex-column h-100">
                                                    <div id="second-book" class="bookingor-ft  cal-pick ">
                                                        <div class="row bookingor-g-0 f-height">
                                                            <div class="bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-5 sidebar-1 bookingor-flex j-width bookingor-g-0">
                                                                <div class="card-body">
                                                                    <div class="sidebar_container bookingor-flex flex-column live-category">
                                                                        <div class="mb-2 editing-business-details">

                                                                            <div class="bookingor-f-business-logo">
                                                                                <img src="<?php echo esc_attr(!empty(get_option('bookingor_business_logo')) ? wp_get_attachment_url(get_option('bookingor_business_logo')) : Bookingor_Admin::$default_img); ?>" alt="">
                                                                            </div>

                                                                            <div>
                                                                                <div class="bookingor-f-business-name">
                                                                                    <?php echo esc_html(get_option('bookingor_business_name')); ?>
                                                                                </div>
                                                                                <div class="bookingor-f-13 bookingor-f-business-descri"><?php echo esc_html(get_option('bookingor_business_description')); ?></div>

                                                                                <div class="bookingor-f-business-phone"><?php echo esc_html(get_option('bookingor_business_phone')); ?></div>

                                                                                <div class="bookingor-f-business-email"><?php echo esc_html(get_option('bookingor_business_email')); ?></div>

                                                                            </div>
                                                                        </div>
                                                                        <div class="flex-column bookingor-staff-editing-6">
                                                                            <div class="select">
                                                                                <div id="employeeWarning" class="select_warning bookingor-d-none align-items-center justify-content-center">
                                                                                    <span class="bookingor-flex align-items-center justify-content-center">!</span>
                                                                                    <?php esc_html_e('Must Select a employee', 'bookingor'); ?>
                                                                                </div>
                                                                                <div class="bookingor-flex align-items-center justify-content-between">
                                                                                    <div id="bookingor-staff-editing" class="full-head-1 live-staff-name"><?php echo esc_html(get_option('bookingor_settings_staff_name')); ?></div>
                                                                                </div>
                                                                                <div id="selectListEmployee-1" class="select-list-1 bookingor-staff-panel-6">
                                                                                    <ul class="bookingor-flex emp-g flex-wrap gap-x-10">

                                                                                        <li data-select="select-shop" class="shop-list-1 select_list no-shadow get_all_data">
                                                                                            <div class="bookingor-flex align-items-center">
                                                                                                <i class="fas fa-check-circle"></i>
                                                                                                <div class="right bookingor-flex justify-content-start flex-row">
                                                                                                    <div class="bookingor-user-avatar">

                                                                                                        <img class="memeber-ava" src="" data-avatar="Staff Name" alt="" />

                                                                                                    </div>
                                                                                                    <div class="staff-data">
                                                                                                        <div class="staff-name">
                                                                                                            Staff Name</div>
                                                                                                        <div class="staff-de">
                                                                                                            <div class="staff-cl">
                                                                                                                <i class="bx bx-phone-call"></i>
                                                                                                                <span class="staff-cl">555 555 555</span>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </li>

                                                                                    </ul>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="select">
                                                                            <div class="bookingor-flex gap-5">
                                                                                <div class="full-head-1 live-service"><?php echo esc_html(get_option('bookingor_settings_service_name')); ?></div>
                                                                                <div id="serviceWarning" class="align-items-center justify-content-center">
                                                                                    <span class="select_warning align-items-center bookingor-d-none justify-content-center">
                                                                                        <?php esc_html_e("Select a ", "bookingor"); ?><?php echo esc_html(get_option('bookingor_settings_service_name')); ?></span>
                                                                                    <span class="blank_wraing bookingor-d-none"><?php esc_html_e("No ", "bookingor"); ?><?php echo esc_html(get_option('bookingor_settings_service_name')); ?><?php esc_html_e(" Try another", "bookingor"); ?></span>
                                                                                </div>
                                                                            </div>
                                                                            <div id="selectService-2" class="select-list-1">
                                                                                <ul class="main-carousel all-services-shw row">

                                                                                    <li class="full-service-2 bookingor-full-services get_all_data select_list service-list-view">
                                                                                        <div class="list-f-srvs">
                                                                                            <div class="serv-detal bookingor-d-flex w-100">
                                                                                                <div class="service-card-contents">
                                                                                                    <div class="service-heading-1">Service Name Dummy 1</div>
                                                                                                </div>
                                                                                                <div class="bookingor-f-content bookingor-line-h">Service Dummy description here to show you how it works</div>

                                                                                                <div class="service-duration mb-1">
                                                                                                    <div class="bookingor-d-flex gap-1 ">
                                                                                                        <div class="bookingor-d-flex"><svg xmlns="http://www.w3.org/2000/svg" class="bookingor-icon-duration" viewBox="0 0 24 24" fill="currentColor">
                                                                                                                <path d="M12 22C6.47715 22 2 17.5228 2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12C22 17.5228 17.5228 22 12 22ZM12 20C16.4183 20 20 16.4183 20 12C20 7.58172 16.4183 4 12 4C7.58172 4 4 7.58172 4 12C4 16.4183 7.58172 20 12 20ZM13 12H17V14H11V7H13V12Z"></path>
                                                                                                            </svg></div>
                                                                                                        <div class="bookingor-f-15">30 Min</div>
                                                                                                    </div>
                                                                                                </div>

                                                                                                <div class="service-location mb-1">
                                                                                                    <div class="bookingor-d-flex gap-1 align-items-start">
                                                                                                        <div class="bookingor-d-flex pt-1">
                                                                                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="bookingor-icon-location" fill="currentColor">
                                                                                                                <path d="M12 20.8995L16.9497 15.9497C19.6834 13.2161 19.6834 8.78392 16.9497 6.05025C14.2161 3.31658 9.78392 3.31658 7.05025 6.05025C4.31658 8.78392 4.31658 13.2161 7.05025 15.9497L12 20.8995ZM12 23.7279L5.63604 17.364C2.12132 13.8492 2.12132 8.15076 5.63604 4.63604C9.15076 1.12132 14.8492 1.12132 18.364 4.63604C21.8787 8.15076 21.8787 13.8492 18.364 17.364L12 23.7279ZM12 13C13.1046 13 14 12.1046 14 11C14 9.89543 13.1046 9 12 9C10.8954 9 10 9.89543 10 11C10 12.1046 10.8954 13 12 13ZM12 15C9.79086 15 8 13.2091 8 11C8 8.79086 9.79086 7 12 7C14.2091 7 16 8.79086 16 11C16 13.2091 14.2091 15 12 15Z"></path>
                                                                                                            </svg>
                                                                                                        </div>
                                                                                                        <div class="bookingor-f-12 bookingor-f-location-address">Address, City</div>
                                                                                                    </div>
                                                                                                </div>

                                                                                                <div class="service-price">
                                                                                                    <div class="bokingor-f-cost <?php echo esc_attr(get_option('bookingor_currency_position_change')); ?> bookingor-flex">
                                                                                                        <div class="<?php echo esc_attr(get_option('bookingor_currency_position_change')); ?>">
                                                                                                            <?php echo esc_html(get_option('bookingor_settings_currency_symbol')); ?>
                                                                                                        </div>
                                                                                                        <div>15</div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="f-service-image <?php echo esc_attr(get_option("bookingor_settings_service_images_icons")); ?>">
                                                                                                <img class="serv-icon" src="<?php echo esc_attr(Bookingor_Admin::$default_img); ?>" alt="" />
                                                                                            </div>
                                                                                        </div>
                                                                                    </li>

                                                                                </ul>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div id="bookingor-serv-6" class="bookingor-col-sm-12 bookingor-col-md-12 j-width bookingor-col-lg-12 bookingor-col-xl-7 bookingor-g-0 flex-column bookingor-d-flex">
                                                                <div class="card-body">

                                                                    <div class="row bookingor-g-0  bookingor-g-0 tp-pd-oly">
                                                                        <div class="bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-8 bookingor-flex flex-column lf-rt-pd">
                                                                            <div class="card-body">
                                                                                <div class="bookingor-flex flex-column">
                                                                                    <div class="select">
                                                                                        <div class="calendar-full-all" id="calendar-full"></div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="bookingor-col-sm-12 bookingor-col-md-4 bookingor-col-lg-4  bookingor-flex flex-column bookingor-g-0" id="time-slot-sw">
                                                                            <div class="card-body">
                                                                                <div id="main-time-container">
                                                                                    <div class="select">
                                                                                        <div id="picktimeWarning" class="select_warning bookingor-d-none align-items-center justify-content-center">
                                                                                            <span class="bookingor-flex align-items-center justify-content-center">!</span>
                                                                                            <?php esc_html_e("Must Select a Time", "bookingor"); ?>
                                                                                        </div>
                                                                                        <div class="bookingor-flex align-items-center justify-content-between">
                                                                                            <div class="full-head-1 lf-pd-time pick-time-editing-c"><?php echo esc_html(get_option("bookingor_settings_time_name"), "bookingor"); ?></div>
                                                                                        </div>
                                                                                        <div id="selectPickTime-1" class="select-list-1">
                                                                                            <ul class="bookingor-flex flex-wrap all-pick-time select-four max-h-156">
                                                                                                <li class="select-picktime-1 select_list no-shadow">
                                                                                                    <div class="t-bg">09:00 - 10:00 AM</div>
                                                                                                </li>
                                                                                                <li class="select-picktime-1 select_list no-shadow">
                                                                                                    <div class="t-bg">10:00 - 11:00 AM</div>
                                                                                                </li>
                                                                                                <li class="select-picktime-1 select_list no-shadow">
                                                                                                    <div class="t-bg">11:00 - 12:00 AM</div>
                                                                                                </li>
                                                                                                <li class="select-picktime-1 select_list no-shadow">
                                                                                                    <div class="t-bg">12:00 - 01:00 AM</div>
                                                                                                </li>
                                                                                                <li class="select-picktime-1 select_list no-shadow">
                                                                                                    <div class="t-bg">01:00 - 02:00 AM</div>
                                                                                                </li>
                                                                                                <li class="select-picktime-1 select_list no-shadow">
                                                                                                    <div class="t-bg">02:00 - 03:00 AM</div>
                                                                                                </li>
                                                                                                <li class="select-picktime-1 select_list no-shadow">
                                                                                                    <div class="t-bg">03:00 - 04:00 AM</div>
                                                                                                </li>
                                                                                                <li class="select-picktime-1 select_list no-shadow">
                                                                                                    <div class="t-bg">04:00 - 05:00 AM</div>
                                                                                                </li>
                                                                                            </ul>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="main_footer bookingor-d-flex align-items-center justify-content-between main_botm">
                                                                    <div class="bookingor-flex justify-content-start">
                                                                    </div>
                                                                    <div class="bookingor-flex justify-content-end" id="check-repeat">
                                                                        <button type="button" id="book-ready-design-2" class="btn_orange bookingor-button ready-b ready-book bookingor-cont-btn"><?php echo esc_html(get_option("bookingor_settings_button_text_book")); ?></button>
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

                            <div class="tab-pane fade" id="v-pills-customer-info" role="tabpanel" aria-labelledby="v-pills-customer-info-tab">
                                <div class="row">
                                    <div class="bookingor-col-xl-3 bookingor-col-lg-3 bookingor-col-md-12 bookingor-col-sm-12 bookingor-col-3" id="customer-details-active">
                                        <div class="main-bd">
                                            <div class="h-ct">
                                                <div class="inte-inner-h">
                                                    <div>
                                                        <h6><?php esc_html_e('Customer Details', 'bookingor'); ?></h6>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="form-group row align-items-center mb-2 mt-2">
                                                    <div class="bookingor-col-12 bookingor-col-sm-10 bookingor-col-md-10 bookingor-col-lg-10 bookingor-col-xl-10 pd-1">
                                                        <label class="h-l-n bookingor-f-13"><?php esc_html_e('Customer Details Required', 'bookingor'); ?></label>
                                                    </div>
                                                    <div class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-2 bookingor-g-0">
                                                        <input type="checkbox" name="settings_customer_details_required" tabindex="0" id="setting-customer-required" value="<?php echo esc_attr(get_option('bookingor_settings_customer_details_required')); ?>">
                                                    </div>
                                                </div>
                                                <div class="form-group row align-items-center mb-2 mt-2">
                                                    <div class="bookingor-col-12 bookingor-col-sm-10 bookingor-col-md-10 bookingor-col-lg-10 bookingor-col-xl-10 pd-1">
                                                        <label class="h-l-n bookingor-f-13"><?php esc_html_e('Cart Details', 'bookingor'); ?></label>
                                                    </div>
                                                    <div class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-2 bookingor-g-0">
                                                        <input type="checkbox" name="settings_cart_information_required" tabindex="0" id="setting-cart-details-required" value="<?php echo esc_attr(get_option('bookingor_settings_cart_information_required')); ?>">
                                                    </div>
                                                </div>
                                                <div class="form-group row align-items-center">
                                                    <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-6 bookingor-col-lg-6 bookingor-col-xl-6 pd-1">
                                                        <label class="h-l-n bookingor-f-13"><?php esc_html_e('Customer Heading', 'bookingor'); ?></label>
                                                    </div>
                                                    <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-6 bookingor-col-lg-6 bookingor-col-xl-6">
                                                        <input type="text" class="form-control form-control-sm" name="settings_customer_book_name" tabindex="0" id="setting-customer-book-name" value="<?php echo esc_attr(get_option('bookingor_settings_customer_book_name')); ?>">
                                                    </div>
                                                </div>
                                                <div class="form-group row align-items-center">
                                                    <div class="bookingor-col-12 bookingor-col-sm-10 bookingor-col-md-10 bookingor-col-lg-10 bookingor-col-xl-10 pd-1">
                                                        <label class="h-l-n bookingor-f-13"><?php esc_html_e('First Name', 'bookingor'); ?></label>
                                                    </div>
                                                    <div class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-2 bookingor-g-0">
                                                        <input type="checkbox" name="settings_customer_first_name_active" tabindex="0" id="setting-customer-first-name-required" value="<?php echo esc_attr(get_option('bookingor_settings_customer_first_name_active')); ?>">
                                                    </div>
                                                </div>
                                                <div class="form-group row align-items-center">
                                                    <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-6 bookingor-col-lg-6 bookingor-col-xl-6 pd-1">
                                                        <label class="h-l-n bookingor-f-13"><?php esc_html_e('First Name Label', 'bookingor'); ?></label>
                                                    </div>
                                                    <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-6 bookingor-col-lg-6 bookingor-col-xl-6">
                                                        <input type="text" class="form-control form-control-sm" name="settings_customer_first_name_label" tabindex="0" id="setting-customer-first-name-label" value="<?php echo esc_attr(get_option('bookingor_settings_customer_first_name_label')); ?>">
                                                    </div>
                                                </div>
                                                <div class="form-group row align-items-center">
                                                    <div class="bookingor-col-12 bookingor-col-sm-10 bookingor-col-md-10 bookingor-col-lg-10 bookingor-col-xl-10 pd-1">
                                                        <label class="h-l-n bookingor-f-13"><?php esc_html_e('Last Name', 'bookingor'); ?></label>
                                                    </div>
                                                    <div class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-2 bookingor-g-0">
                                                        <input type="checkbox" name="settings_customer_last_name_active" tabindex="0" id="setting-customer-last-name-required" value="<?php echo esc_attr(get_option('bookingor_settings_customer_last_name_active')); ?>">
                                                    </div>
                                                </div>
                                                <div class="form-group row align-items-center">
                                                    <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-6 bookingor-col-lg-6 bookingor-col-xl-6 pd-1">
                                                        <label class="h-l-n bookingor-f-13"><?php esc_html_e('Last Name Label', 'bookingor'); ?></label>
                                                    </div>
                                                    <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-6 bookingor-col-lg-6 bookingor-col-xl-6">
                                                        <input type="text" class="form-control form-control-sm" name="settings_customer_last_name_label" tabindex="0" id="setting-customer-last-name-label" value="<?php echo esc_attr(get_option('bookingor_settings_customer_last_name_label')); ?>">
                                                    </div>
                                                </div>
                                                <div class="form-group row align-items-center">
                                                    <div class="bookingor-col-12 bookingor-col-sm-10 bookingor-col-md-10 bookingor-col-lg-10 bookingor-col-xl-10 pd-1">
                                                        <label class="h-l-n bookingor-f-13"><?php esc_html_e('Phone', 'bookingor'); ?></label>
                                                    </div>
                                                    <div class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-2 bookingor-g-0">
                                                        <input type="checkbox" name="settings_customer_phone_active" tabindex="0" id="setting-customer-phone-required" value="<?php echo esc_attr(get_option('bookingor_settings_customer_phone_active')); ?>">
                                                    </div>
                                                </div>
                                                <div class="form-group row align-items-center">
                                                    <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-6 bookingor-col-lg-6 bookingor-col-xl-6 pd-1">
                                                        <label class="h-l-n bookingor-f-13"><?php esc_html_e('Phone Label', 'bookingor'); ?></label>
                                                    </div>
                                                    <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-6 bookingor-col-lg-6 bookingor-col-xl-6">
                                                        <input type="text" class="form-control form-control-sm" name="settings_customer_phone_label" tabindex="0" id="setting-customer-phone-label" value="<?php echo esc_attr(get_option('bookingor_settings_customer_phone_label')); ?>">
                                                    </div>
                                                </div>
                                                <div class="form-group row align-items-center">
                                                    <div class="bookingor-col-12 bookingor-col-sm-10 bookingor-col-md-10 bookingor-col-lg-10 bookingor-col-xl-10 pd-1">
                                                        <label class="h-l-n bookingor-f-13"><?php esc_html_e('Email', 'bookingor'); ?></label>
                                                    </div>
                                                    <div class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-2 bookingor-g-0">
                                                        <input type="checkbox" name="settings_customer_email_active" tabindex="0" id="setting-customer-email-required" value="<?php echo esc_attr(get_option('bookingor_settings_customer_email_active')); ?>">
                                                    </div>
                                                </div>
                                                <div class="form-group row align-items-center mb-2">
                                                    <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-6 bookingor-col-lg-6 bookingor-col-xl-6 pd-1">
                                                        <label class="h-l-n bookingor-f-13"><?php esc_html_e('Email Label', 'bookingor'); ?></label>
                                                    </div>
                                                    <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-6 bookingor-col-lg-6 bookingor-col-xl-6">
                                                        <input type="text" class="form-control form-control-sm" name="settings_customer_email_label" tabindex="0" id="setting-customer-email-label" value="<?php echo esc_attr(get_option('bookingor_settings_customer_email_label')); ?>">
                                                    </div>
                                                </div>


                                            </div>
                                        </div>
                                    </div>
                                    <div class="bookingor-col-xl-9">
                                        <div class="bookingor design-1" id="bookingor-design-2">
                                            <div class="bookingor-container w-100 f-h bookingor-g-0 bookingor-flex flex-column">
                                                <div id="bkinz-booking-design-2" class=" bookingor-flex flex-column h-100">
                                                    <div id="customer-book" class="bookingor-ft ">
                                                        <div class="t-b-set">
                                                            <div class="customer-book-details bk-pd-all f-height">
                                                                <div id="front-customer-info">
                                                                    <div id="customer-editing-heading" class="frm-details-h full-head-1 mb-2"><?php echo esc_html(get_option('bookingor_settings_customer_book_name')); ?></div>
                                                                    <div class="mb-5 low-mb">
                                                                        <div class="row">
                                                                            <div id="customer-edit-first-name" class="bookingor-col-sm-6 bookingor-col-md-6 bookingor-col-xl-6 bookingor-col-12 mb-3 customer-edit-first-name">
                                                                                <label id="customer-label-edit-first-name" class="form-label bk-front-lbl bookingor-f-14"><?php echo esc_html(get_option('bookingor_settings_customer_first_name_label'), "bookingor"); ?></label>
                                                                                <input type="text" class="form-control" name="customer_first_name" id="customer-first-name" placeholder="First Name" value="" />
                                                                                <span class="cs-vali"></span>
                                                                            </div>
                                                                            <div id="customer-edit-last-name" class="bookingor-col-sm-6 bookingor-col-md-6 bookingor-col-xl-6 bookingor-col-12 mb-3 customer-edit-last-name">
                                                                                <label id="customer-label-edit-last-name" for="customer-last-name" class="form-label bk-front-lbl bookingor-f-14"><?php echo esc_html(get_option('bookingor_settings_customer_last_name_label'), "bookingor"); ?></label>
                                                                                <input type="text" class="form-control" name="customer_last_name" id="customer-last-name" placeholder="Last Name" value="" />
                                                                                <span class="cs-vali"></span>
                                                                            </div>
                                                                            <div id="customer-edit-email" class="bookingor-col-12 mb-3 customer-edit-email">
                                                                                <label id="customer-label-edit-email" for="customer-email-address" class="form-label bk-front-lbl bookingor-f-14"><?php echo esc_html(get_option('bookingor_settings_customer_email_label'), "bookingor"); ?></label>
                                                                                <input type="email" class="form-control" name="customer_email_address" id="customer-email-address" placeholder="you@your.com" value="" />
                                                                                <span class="cs-vali"></span>
                                                                            </div>
                                                                            <div id="customer-edit-phone" class="bookingor-col-12 customer-edit-phone">
                                                                                <div>
                                                                                    <label id="customer-label-edit-phone" class="form-label bk-front-lbl bookingor-f-14"><?php echo esc_html(get_option('bookingor_settings_customer_phone_label'), "bookingor");; ?></label>
                                                                                </div>
                                                                                <input type="tel" name="customer_phone" class="form-control" id="customer-phone" placeholder="000 000 000" value="" />
                                                                                <span class="cs-vali"></span>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div id="front-customer-comp">
                                                                    <div id="get-customer-cpy" class="mbg g-0">
                                                                        <div class="main-sl">
                                                                            <div class="mb-1 g-0">
                                                                                <div>
                                                                                    <div id="cs-get-service-n-img">
                                                                                        <div id="customer-get-service-image">
                                                                                            <img src="<?php echo esc_attr(Bookingor_Admin::$default_img); ?>">
                                                                                        </div>
                                                                                        <div>
                                                                                            <div id="customer-sel-service" class="customer-selected-details csd">Service Dummy Name</div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <?php if (get_option('bookingor_settings_staff_active') === 'on') { ?>
                                                                                    <div class="c-h bookingor-staff-editing-6" id="cs-selected-employee">
                                                                                        <label id="cart-editing-staff-name" class="checkout-lbl-fw"><?php echo esc_html(get_option('bookingor_settings_staff_name')); ?></label>
                                                                                        <div class="csd" id="customer-sel-employee"><?php esc_html_e('Jhon Doe', 'bookingor'); ?></div>
                                                                                    </div>
                                                                                <?php }
                                                                                if (get_option('bookingor_settings_location_active') === 'on') { ?>
                                                                                    <div class="c-h service-location" id="cs-selected-location">
                                                                                        <label id="cart-editing-location-name" class="checkout-lbl-fw"><?php echo esc_html(get_option('bookingor_settings_location_name')); ?></label>
                                                                                        <div class="csd" id="customer-sel-location"><?php esc_html_e('New York', 'bookingor'); ?></div>
                                                                                    </div>
                                                                                <?php } ?>
                                                                                <div class="c-h" id="cs-selected-date">
                                                                                    <label class="checkout-lbl-fw"><?php esc_html_e('Date:', 'bookingor'); ?></label>
                                                                                    <div id="customer-sel-date"><?php echo esc_html(date("Y-m-d"), "bookingor"); ?></div>
                                                                                </div>
                                                                                <div class="c-h" id="cs-selected-time">
                                                                                    <label id="cart-editing-time-name" class="checkout-lbl-fw"><?php echo esc_html(get_option('bookingor_settings_time_name')); ?></label>
                                                                                    <div id="customer-sel-time">01:00 PM</div>
                                                                                </div>
                                                                                <div class="c-h service-price" id="cs-selected-service">
                                                                                    <div>
                                                                                        <label id="cart-editing-service-name" class="checkout-lbl-fw"><?php echo esc_html(get_option('bookingor_settings_service_name')); ?></label>
                                                                                    </div>
                                                                                    <div class="service-price">
                                                                                        <div class="<?php echo esc_attr(get_option('bookingor_currency_position_change')); ?> bookingor-flex">
                                                                                            <div class="<?php echo esc_attr(get_option('bookingor_currency_position_change')); ?>"><?php echo esc_html(get_option('bookingor_settings_currency_symbol')); ?></div>
                                                                                            <div class="csd" id="customer-service-price">00.00</div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>

                                                                            </div>
                                                                            <div class="pt-2 ckt-pt-1 service-price">
                                                                                <div class="mb-2">

                                                                                    <div class="sub-price">
                                                                                        <div><?php esc_html_e('SubTotal', 'bookingor'); ?></div>
                                                                                        <div class="service-sub-price">
                                                                                            <div class="<?php echo esc_attr(get_option('bookingor_currency_position_change')); ?> bookingor-flex">
                                                                                                <div class="<?php echo esc_attr(get_option('bookingor_currency_position_change')); ?>">
                                                                                                    <?php echo esc_html(get_option('bookingor_settings_currency_symbol')); ?>
                                                                                                </div>
                                                                                                <div id="subtotal-cost">00.00</div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="discount-price">
                                                                                        <div><?php esc_html_e('Discount', 'bookingor'); ?></div>
                                                                                        <div>
                                                                                            <div class="<?php echo esc_attr(get_option('bookingor_currency_position_change')); ?> bookingor-flex">
                                                                                                <div class="<?php echo esc_attr(get_option('bookingor_currency_position_change')); ?>">
                                                                                                    <?php echo esc_html(get_option('bookingor_settings_currency_symbol')); ?>
                                                                                                </div>
                                                                                                <div id="service-discount-price">00.00</div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="tax-price">
                                                                                        <div><?php esc_html_e('VAT(TAX)', 'bookingor'); ?></div>
                                                                                        <div>
                                                                                            <div class="<?php echo esc_attr(get_option('bookingor_currency_position_change')); ?> bookingor-flex">
                                                                                                <div class="<?php echo esc_attr(get_option('bookingor_currency_position_change')); ?>">
                                                                                                    <?php echo esc_html(get_option('bookingor_settings_currency_symbol')); ?>
                                                                                                </div>
                                                                                                <div id="service-vat-cost">00.00</div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="total-price">
                                                                                        <div><?php esc_html_e('Total', 'bookingor'); ?></div>
                                                                                        <div class="total-price">
                                                                                            <div class="<?php echo esc_attr(get_option('bookingor_currency_position_change')); ?> bookingor-flex">
                                                                                                <div class="<?php echo esc_attr(get_option('bookingor_currency_position_change')); ?>">
                                                                                                    <?php echo esc_html(get_option('bookingor_settings_currency_symbol')); ?>
                                                                                                </div>
                                                                                                <div id="total-calc-cost">00.00</div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>

                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="two-tbs main_botm progress-bar-to-show">
                                                                <div class="bookingor-flex justify-content-between">
                                                                    <button type="button" id="customer-back-main" class="bookingor-btn_back bookingor-button"><?php echo esc_html(get_option('bookingor_settings_back_button_text')); ?></button>
                                                                    <?php if (get_option('bookingor_settings_woocommcerce_payment_active') === 'on') { ?>
                                                                        <button type="button" id="customer-woocommcerce-cont" class="btn_orange bookingor-button bookingor-woocommcerce bookingor-cont-btn">Confirm
                                                                        <?php } else { ?>
                                                                            <button type="button" id="customer-design-cont" class="btn_orange bookingor-button bookingor-cont-btn"><?php esc_html_e('Confirm Book', 'bookingor'); ?></button>
                                                                        <?php } ?>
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
                            <div class="tab-pane fade" id="v-pills-payment" role="tabpanel" aria-labelledby="v-pills-payment-tab">
                                <div class="row">
                                    <div class="bookingor-col-xl-3 bookingor-col-lg-3 bookingor-col-md-12 bookingor-col-sm-12 bookingor-col-12" id="customer-payment-active">
                                        <div class="main-bd">
                                            <div class="h-ct">
                                                <div class="inte-inner-h">
                                                    <div>
                                                        <h6><?php esc_html_e('Customer Payment', 'bookingor'); ?></h6>
                                                    </div>
                                                    <div class="service-tier-toggle">
                                                        <label class="switch">
                                                            <input type="checkbox" name="customer_payment_front_active" tabindex="0" value="<?php echo esc_attr(get_option('bookingor_settings_customer_payment_active')); ?>" id="payment-active-toggle">
                                                            <span class="slider round"></span>
                                                        </label>
                                                        <span class="switch-text"><?php esc_html_e('Disabled', 'bookingor'); ?></span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="sub-main-data">

                                                <div class="form-group row align-items-center mb-2 mt-2">
                                                    <div class="bookingor-col-12 bookingor-col-sm-10 bookingor-col-md-10 bookingor-col-lg-10 bookingor-col-xl-5 pd-1">
                                                        <label class="h-l-n bookingor-f-13"><?php esc_html_e('Payment Required', 'bookingor'); ?></label>
                                                    </div>
                                                    <div class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-7">
                                                        <input type="checkbox" name="settings_customer_payment_required" tabindex="0" id="setting-customer-payment-required" value="<?php echo esc_attr(get_option('bookingor_settings_customer_payment_required')); ?>">
                                                    </div>
                                                </div>
                                                <div class="form-group row align-items-center mb-2 mt-2">
                                                    <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-6 bookingor-col-lg-6 bookingor-col-xl-5 pd-1">
                                                        <label class="h-l-n bookingor-f-13"><?php esc_html_e('Payment Heading', 'bookingor'); ?></label>
                                                    </div>
                                                    <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-6 bookingor-col-lg-6 bookingor-col-xl-7">
                                                        <input type="text" class="form-control form-control-sm" name="settings_customer_payment_name" tabindex="0" id="setting-customer-payment-name" value="<?php echo esc_attr(get_option('bookingor_settings_customer_payment_name')); ?>">
                                                    </div>
                                                </div>

                                                <div class="form-group row align-items-center mb-2 mt-2">
                                                    <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-6 bookingor-col-lg-6 bookingor-col-xl-6 pd-1">
                                                        <label class="h-l-n bookingor-f-13"><?php esc_html_e('Pay On Visit Text', 'bookingor'); ?></label>
                                                    </div>
                                                    <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-6 bookingor-col-lg-6 bookingor-col-xl-6">
                                                        <input type="text" class="form-control form-control-sm" name="settings_pay_on_visit_name" tabindex="0" id="setting-pay-on-visit-text" value="<?php echo esc_attr(get_option('bookingor_settings_pay_on_visit_name')); ?>">
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                        <div class="main-bd">
                                            <div class="h-ct">
                                                <div class="inte-inner-h">
                                                    <div>
                                                        <h6><?php esc_html_e('Cart', 'bookingor'); ?></h6>
                                                    </div>

                                                </div>
                                            </div>
                                            <div class="sub-main-data">
                                                <div class="form-group row align-items-center mb-2 mt-2">
                                                    <div class="bookingor-col-12 bookingor-col-sm-10 bookingor-col-md-10 bookingor-col-lg-10 bookingor-col-xl-10 pd-1">
                                                        <label class="h-l-n bookingor-f-13"><?php esc_html_e('Cart Details', 'bookingor'); ?></label>
                                                    </div>
                                                    <div class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-2 bookingor-g-0">
                                                        <input type="checkbox" name="settings_cart_information_payment_required" tabindex="0" id="setting-cart-details-payment-required" value="<?php echo esc_attr(get_option('bookingor_settings_cart_payment_information_required')); ?>">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="bookingor-col-xl-9">
                                        <div class="bookingor design-1" id="bookingor-design-2">
                                            <div class="bookingor-container w-100 f-h bookingor-g-0 bookingor-flex flex-column">
                                                <div id="bkinz-booking-design-2" class=" bookingor-flex flex-column h-100">
                                                    <div id="customer-payment" class="bookingor-ft   f-height">
                                                        <div class="t-b-set">
                                                            <div class="customer-payment-details bk-pd-all f-height">
                                                                <div id="front-customer-pay">
                                                                    <div id="setting-edit-payment-name" class="mb-3 full-head-1"><?php echo esc_html(get_option('bookingor_settings_customer_payment_name')); ?></div>
                                                                    <div id="on-visit-is-active" class="mb-4">
                                                                        <div class="cont-rd">
                                                                            <div>
                                                                                <input type="radio" id="on-visit" name="customer_pay" value="on-visit" />
                                                                                <span class="checkmark-1"></span>
                                                                            </div>
                                                                            <div class="t-ic">
                                                                                <div class="d-c-icon"><img src="<?php echo esc_attr(plugin_dir_url(dirname(dirname(__FILE__))) . 'images/icons8-wallet-32.png'); ?>" alt="" /></div>
                                                                                <label id="on-visit-name"><?php echo esc_html(get_option('bookingor_settings_pay_on_visit_name'), "bookingor");; ?></label>
                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                    <div class="cs-pay-valid"></div>
                                                                </div>
                                                                <div class="mbg" id="customer-pay-details">

                                                                    <div id="get-customer-cpy" class="mbg g-0">
                                                                        <div class="main-sl">
                                                                            <div class="mb-1 g-0">
                                                                                <div>
                                                                                    <div id="cs-get-service-n-img">
                                                                                        <div id="customer-get-service-image">
                                                                                            <img src="<?php echo esc_attr(Bookingor_Admin::$default_img); ?>">
                                                                                        </div>
                                                                                        <div>
                                                                                            <div id="customer-sel-service" class="customer-selected-details csd">Service Dummy Name</div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <?php if (get_option('bookingor_settings_staff_active') === 'on') { ?>
                                                                                    <div class="c-h bookingor-staff-editing-6" id="cs-selected-employee">
                                                                                        <label class="checkout-lbl-fw"><?php echo esc_html(get_option('bookingor_settings_staff_name')); ?></label>
                                                                                        <div class="csd" id="customer-sel-employee"><?php esc_html_e('Jhon Doe', 'bookingor'); ?></div>
                                                                                    </div>
                                                                                <?php }
                                                                                if (get_option('bookingor_settings_location_active') === 'on') { ?>
                                                                                    <div class="c-h service-location" id="cs-selected-location">
                                                                                        <label class="checkout-lbl-fw"><?php echo esc_html(get_option('bookingor_settings_location_name')); ?></label>
                                                                                        <div class="csd" id="customer-sel-location"><?php esc_html_e('New York', 'bookingor'); ?></div>
                                                                                    </div>
                                                                                <?php } ?>
                                                                                <div class="c-h" id="cs-selected-date">
                                                                                    <label class="checkout-lbl-fw"><?php esc_html_e('Date:', 'bookingor'); ?></label>
                                                                                    <div id="customer-sel-date"><?php echo esc_html(date("Y-m-d"), 'bookingor'); ?></div>
                                                                                </div>
                                                                                <div class="c-h" id="cs-selected-time">
                                                                                    <label class="checkout-lbl-fw"><?php echo esc_html(get_option('bookingor_settings_time_name')); ?></label>
                                                                                    <div id="customer-sel-time">01:00 PM</div>
                                                                                </div>
                                                                                <div class="c-h service-price" id="cs-selected-service">
                                                                                    <div>
                                                                                        <label class="checkout-lbl-fw"><?php echo esc_html(get_option('bookingor_settings_service_name')); ?></label>
                                                                                    </div>
                                                                                    <div class="service-price">
                                                                                        <div class="<?php echo esc_attr(get_option('bookingor_currency_position_change')); ?> bookingor-flex">
                                                                                            <div class="<?php echo esc_attr(get_option('bookingor_currency_position_change')); ?>"><?php echo esc_html(get_option('bookingor_settings_currency_symbol')); ?></div>
                                                                                            <div class="csd" id="customer-service-price">00.00</div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>

                                                                            </div>
                                                                            <div class="pt-2 ckt-pt-1 service-price">
                                                                                <div class="mb-2">

                                                                                    <div class="sub-price">
                                                                                        <div><?php esc_html_e('SubTotal', 'bookingor'); ?></div>
                                                                                        <div class="service-sub-price">
                                                                                            <div class="<?php echo esc_attr(get_option('bookingor_currency_position_change')); ?> bookingor-flex">
                                                                                                <div class="<?php echo esc_attr(get_option('bookingor_currency_position_change')); ?>">
                                                                                                    <?php echo esc_html(get_option('bookingor_settings_currency_symbol')); ?>
                                                                                                </div>
                                                                                                <div id="subtotal-cost">00.00</div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="discount-price">
                                                                                        <div><?php esc_html_e('Discount', 'bookingor'); ?></div>
                                                                                        <div>
                                                                                            <div class="<?php echo esc_attr(get_option('bookingor_currency_position_change')); ?> bookingor-flex">
                                                                                                <div class="<?php echo esc_attr(get_option('bookingor_currency_position_change')); ?>">
                                                                                                    <?php echo esc_html(get_option('bookingor_settings_currency_symbol')); ?>
                                                                                                </div>
                                                                                                <div id="service-discount-price">00.00</div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="tax-price">
                                                                                        <div><?php esc_html_e('VAT(TAX)', 'bookingor'); ?></div>
                                                                                        <div>
                                                                                            <div class="<?php echo esc_attr(get_option('bookingor_currency_position_change')); ?> bookingor-flex">
                                                                                                <div class="<?php echo esc_attr(get_option('bookingor_currency_position_change')); ?>">
                                                                                                    <?php echo esc_html(get_option('bookingor_settings_currency_symbol')); ?>
                                                                                                </div>
                                                                                                <div id="service-vat-cost">00.00</div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="total-price">
                                                                                        <div><?php esc_html_e('Total', 'bookingor'); ?></div>
                                                                                        <div class="total-price">
                                                                                            <div class="<?php echo esc_attr(get_option('bookingor_currency_position_change')); ?> bookingor-flex">
                                                                                                <div class="<?php echo esc_attr(get_option('bookingor_currency_position_change')); ?>">
                                                                                                    <?php echo esc_html(get_option('bookingor_settings_currency_symbol')); ?>
                                                                                                </div>
                                                                                                <div id="total-calc-cost">00.00</div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                </div>
                                                            </div>
                                                            <div class="two-tbs main_botm progress-bar-to-show">
                                                                <div class="bookingor-flex justify-content-between" id="bookingor-paying-now">
                                                                    <button type="button" id="customer-book-back" class="bookingor-btn_back bookingor-button"><?php echo esc_html(get_option('bookingor_settings_back_button_text')); ?></button>
                                                                    <button id="customer-design-finish" class="btn_orange bookingor-button bookingor-cont-btn"><?php esc_html_e('Confirm Payment', 'bookingor'); ?></button>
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
                            <div class="tab-pane fade" id="v-pills-final-done" role="tabpanel" aria-labelledby="v-pills-final-done-tab">
                                <div class="row">
                                    <div class="bookingor-col-xl-3">
                                        <div class="bookingor-col-xl-12 bookingor-col-lg-12 bookingor-col-md-12 bookingor-col-sm-12 bookingor-col-12" id="date-time-setting-active">
                                            <div class="main-bd">
                                                <div class="h-ct">
                                                    <div class="inte-inner-h">
                                                        <div>
                                                            <h6><?php esc_html_e('Last Step', 'bookingor'); ?></h6>
                                                        </div>

                                                    </div>
                                                </div>
                                                <div class="sub-main-data">
                                                    <div class="form-group row align-items-center mb-2 mt-2">
                                                        <div class="bookingor-col-12 bookingor-col-sm-10 bookingor-col-md-10 bookingor-col-lg-10 bookingor-col-xl-5 pd-1">
                                                            <label class="h-l-n bookingor-f-13"><?php esc_html_e('show Cart', 'bookingor'); ?></label>
                                                        </div>
                                                        <div class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-7">
                                                            <input type="checkbox" name="settings_final_page_cart_required" tabindex="0" id="setting-fina-page-cart-required" value="<?php echo esc_attr(get_option('bookingor_settings_final_page_cart_required')); ?>">
                                                        </div>
                                                    </div>
                                                    <div class="form-group row align-items-center mb-2 mt-2">
                                                        <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-6 bookingor-col-lg-6 bookingor-col-xl-5 pd-1">
                                                            <label class="h-l-n bookingor-f-13"><?php esc_html_e('Thank you Text', 'bookingor'); ?></label>
                                                        </div>
                                                        <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-6 bookingor-col-lg-6 bookingor-col-xl-7">
                                                            <textarea class="form-control form-control-sm" name="settings_booking_thank_you_text" tabindex="0" id="setting-booking-thank-you-text"><?php echo esc_attr(get_option('bookingor_settings_booking_thank_you_text')); ?></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="form-group row align-items-center mb-2 mt-2">
                                                        <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-6 bookingor-col-lg-6 bookingor-col-xl-6 pd-1">
                                                            <label class="h-l-n bookingor-f-13"><?php esc_html_e('Booking Confirm Text', 'bookingor'); ?></label>
                                                        </div>
                                                        <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-6 bookingor-col-lg-6 bookingor-col-xl-6">
                                                            <input type="text" class="form-control form-control-sm" name="settings_booking_confirm_text" tabindex="0" id="setting-booking-confirm-text" value="<?php echo esc_attr(get_option('bookingor_settings_booking_confirm_text')); ?>">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="bookingor-col-xl-9">
                                        <div class="bookingor design-1" id="bookingor-design-2">
                                            <input type="hidden" id="get-time-format" name="get_time_format" value="<?php echo esc_attr(get_option('bookingor_time_format')); ?>">
                                            <div class="bookingor-container w-100 f-h bookingor-g-0 bookingor-flex flex-column">
                                                <div id="bkinz-booking-design-2" class=" bookingor-flex flex-column h-100">
                                                    <div id="final-show" class="bookingor-ft  bk-pd-all f-height">
                                                        <div class="row justify-content-between f-height align-items-center">
                                                            <div class="bookingor-col-lg-12 bookingor-d-flex flex-column align-content-center align-items-center">
                                                                <div class="min-chk-mrk">
                                                                    <svg class="checkmark" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 52 52">
                                                                        <circle class="checkmark__circle" cx="26" cy="26" r="25" fill="none"></circle>
                                                                        <path class="checkmark__check" fill="none" d="M14.1 27.2l7.1 7.2 16.7-16.8"></path>
                                                                    </svg>
                                                                </div>
                                                                <div class="t-cnter mt-4">
                                                                    <div id="bookingor-thank-you-text"><?php echo esc_html(get_option('bookingor_settings_booking_thank_you_text'), "bookingor"); ?></div>
                                                                    <h2 id="bookingor-front-confirm-text"><?php echo esc_html(get_option('bookingor_settings_booking_confirm_text'), "bookingor"); ?></h2>
                                                                </div>
                                                                <div class="bookingor-final-calendars-all">
                                                                    <div class="t-cnter bookingor-final-calendars-show">
                                                                        <button type="button" id="bookingor-customer-add-google-calendar" class="bookingor-customer-thankyou-calendar bookingor-btn"><?php esc_html_e('Add to Google Calendar', 'bookingor'); ?></button>
                                                                        <button type="button" id="bookingor-customer-add-outlook-calendar" class="bookingor-customer-thankyou-calendar bookingor-btn"><?php esc_html_e('Add to Outlook Calendar', 'bookingor'); ?></button>
                                                                        <button type="button" id="bookingor-customer-add-yahoo-calendar" class="bookingor-customer-thankyou-calendar bookingor-btn"><?php esc_html_e('Add to Yahoo Calendar', 'bookingor'); ?></button>
                                                                        <button type="button" id="bookingor-customer-add-ical-calendar" class="bookingor-customer-thankyou-calendar bookingor-btn"><?php esc_html_e('Add to iCal', 'bookingor'); ?></button>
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

                        <div class="bookingor-col-3 bookingor-col-sm-3 bookingor-col-md-3 bookingor-col-lg-3 bookingor-col-xl-2">
                            <div class="align-items-start">
                                <div class="nav flex-column nav-pills me-3" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                                    <button class="nav-link active" id="pills-colors-n-fonts" data-bs-toggle="pill" data-bs-target="#pills-colors-n-fonts" type="button" role="tab" aria-controls="pills-colors-n-fonts" aria-selected="true">Color Scheme & Fonts</button>
                                    <button class="nav-link" id="v-pills-category-services-tab" data-bs-toggle="pill" data-bs-target="#v-pills-category-services" type="button" role="tab" aria-controls="v-pills-category-services" aria-selected="true">Services | Location | Staff</button>
                                    <button class="nav-link" id="v-pills-business-details-tab" data-bs-toggle="pill" data-bs-target="#v-pills-business-details" type="button" role="tab" aria-controls="v-pills-business-deteails" aria-selected="true">Business Details | Time</button>
                                    <button class="nav-link" id="v-pills-customer-info-tab" data-bs-toggle="pill" data-bs-target="#v-pills-customer-info" type="button" role="tab" aria-controls="v-pills-customer-info" aria-selected="false">Customer Information</button>
                                    <button class="nav-link" id="v-pills-payment-tab" data-bs-toggle="pill" data-bs-target="#v-pills-payment" type="button" role="tab" aria-controls="v-pills-payment" aria-selected="false">Payment</button>
                                    <button class="nav-link" id="v-pills-final-done-tab" data-bs-toggle="pill" data-bs-target="#v-pills-final-done" type="button" role="tab" aria-controls="v-pills-final-done" aria-selected="false">Done</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>