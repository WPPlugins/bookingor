<?php


// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
} ?>


<div class="wrap bookingor">
    <form id="bookingor-editing-templates" class="">
        <input type="hidden" id="editing-id" name="editing_id" value="2" />
        <div class="bookingor-d-flex justify-content-between mb-2">
            <div>
                <h3><?php esc_html_e('Edit Template 2', 'bookingor'); ?></h3>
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
                        <div id="v-pills-tabContent" class="tab-content bookingor-g-0 bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12 bookingor-col-xxl-10 pt-3 pb-3" style="background: #fff">
                            <div class="tab-pane fade show active" id="pills-colors-n-fonts" role="tabpanel" aria-labelledby="pills-colors-n-fonts">
                                <div class="row">
                                    <div class="row bookingor-col-xl-3 bookingor-col-lg-4 bookingor-col-md-4 bookingor-col-sm-12 bookingor-col-12 ">
                                        <div class="bookingor-col-xl-12 bookingor-g-0">
                                            <div class="main-bd">
                                                <h6 class="h-ct"><?php esc_html_e('Sidebar', 'bookingor'); ?></h6>
                                                <div class="row pt-2 pb-2">
                                                    <div>
                                                        <div class=" row align-items-top">
                                                            <div class="bookingor-col-10 bookingor-col-sm-10 bookingor-col-md-10 bookingor-col-lg-10 bookingor-col-xl-10 pd-1 bookingor-g-0">
                                                                <label class="h-l-n lft bookingor-f-13"><?php esc_html_e('Sidebar Background Color', 'bookingor'); ?></label>

                                                            </div>
                                                            <div class="bookingor-col-2 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-2 bookingor-g-0">
                                                                <div class="form-control-select">
                                                                    <input type="color" name="setting_color_sidebar" value="<?php echo esc_attr(get_option('bookingor_settings_color_sidebar')); ?>">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="bookingor-col-xl-12">
                                                        <div class="form-group row align-items-top ">
                                                            <div class="bookingor-col-10 bookingor-col-sm-10 bookingor-col-md-10 bookingor-col-lg-10 bookingor-col-xl-10 pd-1 bookingor-g-0">
                                                                <label class="h-l-n lft bookingor-f-13"><?php esc_html_e('Sidebar Text Color', 'bookingor'); ?></label>

                                                            </div>
                                                            <div class="bookingor-col-2 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-2 bookingor-g-0">
                                                                <div class="form-control-select">
                                                                    <input type="color" name="setting_color_sidebar_text" value="<?php echo esc_attr(get_option('bookingor_settings_color_sidebar_text')); ?>">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="form-group row align-items-top bdr-b">
                                                        <div class="bookingor-col-10 bookingor-col-sm-10 bookingor-col-md-10 bookingor-col-lg-10 bookingor-col-xl-10 pd-1 bookingor-g-0">
                                                            <label class="h-l-n lft bookingor-f-13"><?php esc_html_e('Service List Text Color', 'bookingor'); ?></label>

                                                        </div>
                                                        <div class="bookingor-col-2 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-2 bookingor-g-0">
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
                                                    <div class="bookingor-col-10 bookingor-col-sm-10 bookingor-col-md-10 bookingor-col-lg-10 bookingor-col-xl-10 pd-1 bookingor-g-0">
                                                        <label class="h-l-n lft bookingor-f-13"><?php esc_html_e('Hover and Active Border Color', 'bookingor'); ?></label>

                                                    </div>
                                                    <div class="bookingor-col-2 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-2 bookingor-g-0">
                                                        <div class="form-control-select">
                                                            <input type="color" name="setting_color_border" value="<?php echo esc_attr(get_option('bookingor_settings_color_border')); ?>">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-6 pd-1 bookingor-g-0">
                                                        <label class="h-l-n lft bookingor-f-13"><?php esc_html_e('Heading Font Family', 'bookingor'); ?></label>
                                                    </div>
                                                    <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-6 bookingor-g-0">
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
                                                    <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-6 pd-1 bookingor-g-0">
                                                        <label class="h-l-n lft bookingor-f-13"><?php esc_html_e('Text Font Family', 'bookingor'); ?></label>
                                                    </div>
                                                    <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-6 bookingor-g-0">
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
                                                    <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-7 bookingor-col-lg-8 bookingor-col-xl-8 pd-1 bookingor-g-0">
                                                        <label class="h-l-n lft bookingor-f-13"><?php esc_html_e('Background Border Radius', 'bookingor'); ?></label>
                                                    </div>
                                                    <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-5 bookingor-col-lg-4 bookingor-col-xl-4 bookingor-g-0">
                                                        <div class="bookingor-d-flex align-items-center bookingor-gap-5">
                                                            <input type="number" class="form-control form-control-sm " min="0" name="settings_background_radius_design_6" tabindex="0" id="setting-background-radius" value="<?php echo esc_attr(str_replace('px', '', get_option('bookingor_settings_background_radius_design_6'))); ?>">
                                                            <div><?php esc_html_e('px', 'bookingor'); ?></div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class=" row align-items-top bdr-b">
                                                    <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-7 bookingor-col-lg-8 bookingor-col-xl-8 pd-1 bookingor-g-0">
                                                        <label class="h-l-n lft bookingor-f-13"><?php esc_html_e('Background Border', 'bookingor'); ?></label>
                                                    </div>
                                                    <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-5 bookingor-col-lg-4 bookingor-col-xl-4 bookingor-g-0">
                                                        <div class="bookingor-d-flex align-items-center bookingor-gap-5">
                                                            <input type="number" class="form-control form-control-sm" min="0" name="settings_background_border_active_design_2" tabindex="0" id="setting-background-border-active" value="<?php echo esc_attr(str_replace('px', '', get_option('bookingor_settings_background_border_active_design_2'))); ?>">
                                                            <input type="color" name="settings_background_border_color_design_2" value="<?php echo esc_attr(get_option('bookingor_settings_background_border_color_design_2')); ?>">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="main-bd bookingor-g-0">
                                            <h6 class="h-ct"><?php esc_html_e('Buttons', 'bookingor'); ?></h6>
                                            <div class="row pt-2 pb-2">
                                                <div class="form-group row align-items-top mb-1 bdr-b">
                                                    <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-7 bookingor-col-xl-7 pd-1 bookingor-g-0">
                                                        <label class="h-l-n lft bookingor-f-13"><?php esc_html_e('Book Button Text:', 'bookingor'); ?></label>
                                                    </div>
                                                    <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-5 bookingor-col-xl-5 bookingor-g-0">
                                                        <div class="form-control-select">
                                                            <input type="text" class="form-control form-control-sm" id="live-continue-btn" name="settings_continue_button_text" value="<?php echo esc_attr(get_option('bookingor_settings_continue_button_text')); ?>">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="bookingor-col-10 bookingor-col-sm-10 bookingor-col-md-10 bookingor-col-lg-10 bookingor-col-xl-10 pd-1 bookingor-g-0">
                                                        <label class="h-l-n lft bookingor-f-13"><?php esc_html_e('Book Button Background:', 'bookingor'); ?></label>
                                                    </div>
                                                    <div class="bookingor-col-2 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-2 bookingor-g-0">
                                                        <div class="form-control-select">
                                                            <input type="color" name="setting_color_continue_button_background" value="<?php echo esc_attr(get_option('bookingor_settings_color_continue_button_background')); ?>">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row mb-2 pb-2 ">
                                                    <div class="bookingor-col-10 bookingor-col-sm-10 bookingor-col-md-10 bookingor-col-lg-10 bookingor-col-xl-10 pd-1 bookingor-g-0">
                                                        <label class="h-l-n lft bookingor-f-13"><?php esc_html_e('Book Button Text Color:', 'bookingor'); ?></label>
                                                    </div>
                                                    <div class="bookingor-col-2 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-2 bookingor-g-0">
                                                        <div class="form-control-select">
                                                            <input type="color" name="setting_color_continue_button_text" value="<?php echo esc_attr(get_option('bookingor_settings_color_continue_button_text')); ?>">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class=" row align-items-top bdr-b mb-1 ">
                                                    <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-7 bookingor-col-lg-7 bookingor-col-xl-8 pd-1 bookingor-g-0">
                                                        <label class="h-l-n lft bookingor-f-13"><?php esc_html_e('Button Border', 'bookingor'); ?></label>
                                                    </div>
                                                    <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-5 bookingor-col-lg-5 bookingor-col-xl-4 bookingor-g-0">
                                                        <div class="bookingor-d-flex align-items-center bookingor-gap-5">
                                                            <input type="number" class="form-control form-control-sm" min="0" name="settings_buttons_border_active" tabindex="0" id="setting-buttons-border-active" value="<?php echo esc_attr(str_replace('px', '', get_option('bookingor_settings_buttons_border_active'))); ?>">
                                                            <input type="color" name="settings_buttons_border_color" value="<?php echo esc_attr(get_option('bookingor_settings_buttons_border_color')); ?>">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class=" row align-items-top mb-1  bdr-b">
                                                    <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-7 bookingor-col-lg-7 bookingor-col-xl-7 pd-1 bookingor-g-0">
                                                        <label class="h-l-n lft bookingor-f-13"><?php esc_html_e('Button Border Radius', 'bookingor'); ?></label>
                                                    </div>
                                                    <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-5 bookingor-col-lg-5 bookingor-col-xl-5">
                                                        <div class="bookingor-d-flex align-items-center bookingor-gap-5">
                                                            <input type="number" class="form-control form-control-sm " min="0" name="settings_buttons_radius" tabindex="0" id="setting-buttons-radius" value="<?php echo esc_attr(str_replace('px', '', get_option('bookingor_settings_buttons_radius'))); ?>">
                                                            <div><?php esc_html_e('px', 'bookingor'); ?></div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-group row align-items-top  bdr-b">
                                                    <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-7 bookingor-col-xl-7 pd-1 mt-1 bookingor-g-0">
                                                        <label class="h-l-n lft bookingor-f-13"><?php esc_html_e('Back Button Text:', 'bookingor'); ?></label>
                                                    </div>
                                                    <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-5 bookingor-col-xl-5 bookingor-g-0">
                                                        <div class="form-control-select">
                                                            <input type="text" class="form-control form-control-sm" name="settings_back_button_text" value="<?php echo esc_attr(get_option('bookingor_settings_back_button_text')); ?>">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="bookingor-col-10 bookingor-col-sm-10 bookingor-col-md-10 bookingor-col-lg-10 bookingor-col-xl-10 pd-1 bookingor-g-0">
                                                        <label class="h-l-n lft bookingor-f-13"><?php esc_html_e('Back Button Background Color:', 'bookingor'); ?></label>
                                                    </div>
                                                    <div class="bookingor-col-2 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-2 bookingor-g-0">
                                                        <div class="form-control-select">
                                                            <input type="color" name="setting_color_back_button_background" value="<?php echo esc_attr(get_option('bookingor_settings_color_back_button_background')); ?>">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="bookingor-col-10 bookingor-col-sm-10 bookingor-col-md-10 bookingor-col-lg-10 bookingor-col-xl-10 pd-1 bookingor-g-0">
                                                        <label class="h-l-n lft bookingor-f-13"><?php esc_html_e('Back Button Text Color:', 'bookingor'); ?></label>
                                                    </div>
                                                    <div class="bookingor-col-2 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-2 bookingor-g-0">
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
                                            <div class="bookingor design-1" id="bookingor-design-2">
                                                <input type="hidden" id="get-time-format" name="get_time_format" value="<?php echo esc_attr(get_option('bookingor_time_format')); ?>">
                                                <div class="bookingor-container w-100 f-h bookingor-g-0 bookingor-flex flex-column">
                                                    <div id="bkinz-booking-design-2" class=" bookingor-flex flex-column h-100">
                                                        <div id="main-book" class="bookingor-ft flex-fill ">
                                                            <div class="row bookingor-g-0 f-height">
                                                                <div id="bookingor-category" class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-4 sidebar-1  flex-column j-width bookingor-g-0 bookingor-category-editing">
                                                                    <div class="card-body flex-fill">
                                                                        <div class="sidebar-category-2 bookingor-flex flex-column flex-fill">
                                                                            <div class="select">
                                                                                <div class="bookingor-flex align-items-center justify-content-between">
                                                                                    <div class="full-head-1 pd-l-o live-category"><?php echo esc_html(get_option('bookingor_settings_category_name')); ?></div>
                                                                                    <div id="categoryWarning" class="category-Warning select_warning bookingor-d-none align-items-center justify-content-center">
                                                                                        <div class="bookingor-d-flex">
                                                                                            <span class="bookingor-flex align-items-center justify-content-center">!</span>
                                                                                            <div>
                                                                                                <?php esc_html_e('Must Select a ', 'bookingor'); ?> <?php echo esc_html(get_option('bookingor_settings_category_name')); ?>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div id="selectListCategory-1" class="select-list-1">
                                                                                    <ul class="main-carousel bookingor-flex flex-wrap">
                                                                                        <li class="full-category-1 bookingor-gap-5 category-list-view boookingor-full-categories carousel-cell bookingor-flex flex-column align-items-center justify-content-center select_list">
                                                                                            <div class="<?php echo esc_attr(get_option('bookingor_settings_category_images_icons')); ?>">
                                                                                                <img class="lgImg" src="<?php echo esc_attr(Bookingor_Admin::$default_img); ?>" alt="" />
                                                                                            </div>
                                                                                            <div class="bookingor-line-h category-inside-text">Category 1</div>
                                                                                        </li>
                                                                                        <li class="full-category-1 bookingor-gap-5 category-list-view boookingor-full-categories carousel-cell bookingor-flex flex-column align-items-center justify-content-center select_list">
                                                                                            <div class="<?php echo esc_attr(get_option('bookingor_settings_category_images_icons')); ?>">
                                                                                                <img class="lgImg" src="<?php echo esc_attr(Bookingor_Admin::$default_img); ?>" alt="" />
                                                                                            </div>
                                                                                            <div class="bookingor-line-h category-inside-text">Category 2</div>
                                                                                        </li>
                                                                                        <li class="full-category-1 bookingor-gap-5 category-list-view boookingor-full-categories carousel-cell bookingor-flex flex-column align-items-center justify-content-center select_list">
                                                                                            <div class="<?php echo esc_attr(get_option('bookingor_settings_category_images_icons')); ?>">
                                                                                                <img class="lgImg" src="<?php echo esc_attr(Bookingor_Admin::$default_img); ?>" alt="" />
                                                                                            </div>
                                                                                            <div class="bookingor-line-h category-inside-text">Category 3</div>
                                                                                        </li>
                                                                                    </ul>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                <div id="bookingor-service" class="hide-category-service bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-8 main bookingor-flex j-width flex-column bookingor-g-0">
                                                                    <div class="card-body">
                                                                        <div class="main-services">
                                                                            <div class="align-items-center justify-content-between ">
                                                                                <div class="main_top pd-serv-header">
                                                                                    <div class="row bookingor-g-0 w-100">
                                                                                        <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-9 bookingor-col-xl-9">
                                                                                            <div class="to-searchs">
                                                                                                <?php if (get_option('bookingor_settings_location_active') === 'on') { ?>
                                                                                                    <div class="editing-search-location" id="the-location-search">
                                                                                                        <input type="text" class="form-control bookingor-searchbar-location" autocomplete="off" id="searchLocation" placeholder="Search <?php echo esc_attr(get_option('bookingor_settings_location_name')); ?>" />
                                                                                                        <div class="bookingor-front-search-show pad-all-l flw-set bookingor-d-none">
                                                                                                            <div id="sugg-show-all-location" class="search-show-all">
                                                                                                                <div class="search-serv">
                                                                                                                    <div class="sug-1">

                                                                                                                        <div class="all-location bookingor-full-location">
                                                                                                                            <div class="text-cr">location Name 1
                                                                                                                            </div>
                                                                                                                        </div>

                                                                                                                    </div>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                <?php } ?>
                                                                                                <div id="the-services-search">
                                                                                                    <div class="bookingor-searchbar-show-now">
                                                                                                        <input type="text" class="form-control bookingor-searchbar-2" autocomplete="off" id="searchService-1" placeholder="Search  <?php echo esc_attr(get_option('bookingor_settings_service_name')); ?>" />
                                                                                                    </div>
                                                                                                    <div class="bookingor-front-search-show pad-all-l flw-set bookingor-d-none">
                                                                                                        <div id="sugg-show-all-service" class="search-show-all">
                                                                                                            <div class="search-serv">
                                                                                                                <div class="sug-1">
                                                                                                                    <div class="bookingor-search-all-service s-label widget-location">
                                                                                                                        Service Dummy Name 1
                                                                                                                    </div>
                                                                                                                    <div class="bookingor-search-all-service s-label widget-location">
                                                                                                                        Service Dummy Name 2
                                                                                                                    </div>

                                                                                                                </div>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="bookingor-gap-5 bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-3 bookingor-col-xl-3 left align-items-center justify-content-end bookingor-g-0 bookingor-flex">
                                                                                            <div class="bookingor-flex bookingor-gap-5">
                                                                                                <div>
                                                                                                    <div class="btn-group">
                                                                                                        <div class="left bookingor-flex align-items-center dropdown bookingor-btn dropdown-toggle" id="dropdownMenuClickableInside" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false" role="button"><?php esc_html_e('Price', 'bookingor'); ?></div>
                                                                                                        <div class="price-abs-menu dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuClickableInside">
                                                                                                            <div id="slider-range"></div>
                                                                                                            <div class="price-inputs bookingor-flex align-items-center justify-content-between">
                                                                                                                <div>
                                                                                                                    <label><?php esc_html_e('min', 'bookingor'); ?></label>
                                                                                                                    <span><?php echo esc_html(get_option('bookingor_settings_currency_symbol')); ?></span><input type="number" min="0" class="form-control" id="minPrice" />
                                                                                                                </div>
                                                                                                                <div>
                                                                                                                    <label><?php esc_html_e('max', 'bookingor'); ?></label>
                                                                                                                    <span><?php echo esc_html(get_option('bookingor_settings_currency_symbol')); ?></span><input type="number" min="0" class="form-control" id="maxPrice" />
                                                                                                                </div>
                                                                                                            </div>
                                                                                                            <div id="applyBtn"><?php esc_html_e('apply', 'bookingor'); ?></div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="bookingor-gap-5 view_icons bookingor-flex align-items-center">
                                                                                                    <div class="bookingor-grid-icons">
                                                                                                        <img id="gridView" src="<?php echo esc_attr(plugin_dir_url(dirname(dirname(__FILE__))) . 'images/svg/grid-view.svg'); ?> " alt="" />
                                                                                                    </div>
                                                                                                    <div class="bookingor-grid-icons">
                                                                                                        <img id="listView" src="<?php echo esc_attr(plugin_dir_url(dirname(dirname(__FILE__))) . 'images/svg/list-view.svg'); ?>" alt="" />
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="select">
                                                                                <div class="bookingor-flex gap-5">
                                                                                    <div class="full-head-1 pd-l-o live-service"><?php echo esc_html(get_option('bookingor_settings_service_name')); ?></div>
                                                                                    <div id="serviceWarning" class="align-items-center justify-content-center">
                                                                                        <span class="select_warning align-items-center bookingor-d-none justify-content-center">
                                                                                            <?php esc_html_e('Select a ', 'bookingor'); ?><?php echo esc_html(get_option('bookingor_settings_service_name')); ?></span>
                                                                                        <span class="blank_wraing bookingor-d-none"><?php esc_html_e('No ', 'bookingor'); ?><?php echo esc_attr(get_option('bookingor_settings_service_name')); ?><?php esc_html_e('Try another', 'bookingor'); ?></span>
                                                                                    </div>
                                                                                </div>
                                                                                <div id="selectService-2" class="select-list-1">
                                                                                    <ul class="main-carousel all-services-shw row">

                                                                                        <li class="full-service-2 bookingor-full-services get_all_data select_list">
                                                                                            <div class="list-f-srvs">
                                                                                                <div class="f-service-image <?php echo esc_attr(get_option('bookingor_settings_service_images_icons')); ?>">
                                                                                                    <img class="serv-icon" src="<?php echo  esc_attr(Bookingor_Admin::$default_img); ?>" alt="" />
                                                                                                </div>
                                                                                                <div class="service-card-contents">
                                                                                                    <div class="service-heading-1">Service Dummy Name 1</div>

                                                                                                    <div class="bookingor-f-content bookingor-line-h">Service Dummy description here to show you how it works</div>

                                                                                                </div>
                                                                                                <div>
                                                                                                    <div class="bookingor-d-flex align-items-center bookingor-gap-5">

                                                                                                        <div class="service-duration">
                                                                                                            <div class="bookingor-d-flex gap-1">
                                                                                                                <div class="bookingor-d-flex"><svg xmlns="http://www.w3.org/2000/svg" class="bookingor-icon-duration" viewBox="0 0 24 24" fill="currentColor">
                                                                                                                        <path d="M12 22C6.47715 22 2 17.5228 2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12C22 17.5228 17.5228 22 12 22ZM12 20C16.4183 20 20 16.4183 20 12C20 7.58172 16.4183 4 12 4C7.58172 4 4 7.58172 4 12C4 16.4183 7.58172 20 12 20ZM13 12H17V14H11V7H13V12Z"></path>
                                                                                                                    </svg></div>
                                                                                                                <div class="bookingor-f-13"><?php echo esc_html(Glue_add_on::convert_duration($value->service_duration)); ?></div>
                                                                                                            </div>
                                                                                                        </div>

                                                                                                        <div class="service-capacity ">
                                                                                                            <div class="bookingor-d-flex align-items-center">
                                                                                                                <div class="bookingor-d-flex gap-1">
                                                                                                                    <svg class="bookingor-icon-capacity" viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                                                                                                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M8 9C8 6.79086 9.79086 5 12 5C14.2091 5 16 6.79086 16 9C16 11.2091 14.2091 13 12 13C9.79086 13 8 11.2091 8 9ZM15.8243 13.6235C17.1533 12.523 18 10.8604 18 9C18 5.68629 15.3137 3 12 3C8.68629 3 6 5.68629 6 9C6 10.8604 6.84668 12.523 8.17572 13.6235C4.98421 14.7459 3 17.2474 3 20C3 20.5523 3.44772 21 4 21C4.55228 21 5 20.5523 5 20C5 17.7306 7.3553 15 12 15C16.6447 15 19 17.7306 19 20C19 20.5523 19.4477 21 20 21C20.5523 21 21 20.5523 21 20C21 17.2474 19.0158 14.7459 15.8243 13.6235Z" fill="#000000" />
                                                                                                                    </svg>
                                                                                                                </div>
                                                                                                                <div class="bookingor-f-13">
                                                                                                                    5
                                                                                                                </div>
                                                                                                            </div>
                                                                                                        </div>

                                                                                                    </div>

                                                                                                    <div class="service-price">
                                                                                                        <div class="<?php echo esc_attr(get_option('bookingor_currency_position_change')); ?> bookingor-flex">
                                                                                                            <div class="<?php echo esc_attr(get_option('bookingor_currency_position_change')); ?>">
                                                                                                                <?php echo esc_html(get_option('bookingor_settings_currency_symbol')); ?>
                                                                                                            </div>
                                                                                                            <div>15</div>
                                                                                                        </div>
                                                                                                    </div>

                                                                                                    <div class="service-location">
                                                                                                        <div class="bookingor-d-flex">
                                                                                                            <div id="bookingor-location-address-active" class="bookingor-f-13">Address</div>
                                                                                                            <div id="bookingor-location-city-active" class="bookingor-f-13">, City</div>
                                                                                                        </div>

                                                                                                    </div>

                                                                                                </div>
                                                                                            </div>
                                                                                        </li>
                                                                                        <li class="full-service-2 bookingor-full-services get_all_data select_list">
                                                                                            <div class="list-f-srvs">
                                                                                                <div class="f-service-image <?php echo esc_attr(get_option('bookingor_settings_service_images_icons')); ?>">
                                                                                                    <img class="serv-icon" src="<?php echo  esc_attr(Bookingor_Admin::$default_img); ?>" alt="" />
                                                                                                </div>
                                                                                                <div class="service-card-contents">
                                                                                                    <div class="service-heading-1">Service Dummy Name 1</div>
                                                                                                    <div class="bookingor-f-content bookingor-line-h">Service Dummy description here to show you how it works</div>
                                                                                                </div>
                                                                                                <div>
                                                                                                    <div class="bookingor-d-flex align-items-center bookingor-gap-5">

                                                                                                        <div class="service-duration">
                                                                                                            <div class="bookingor-d-flex gap-1">
                                                                                                                <div class="bookingor-d-flex"><svg xmlns="http://www.w3.org/2000/svg" class="bookingor-icon-duration" viewBox="0 0 24 24" fill="currentColor">
                                                                                                                        <path d="M12 22C6.47715 22 2 17.5228 2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12C22 17.5228 17.5228 22 12 22ZM12 20C16.4183 20 20 16.4183 20 12C20 7.58172 16.4183 4 12 4C7.58172 4 4 7.58172 4 12C4 16.4183 7.58172 20 12 20ZM13 12H17V14H11V7H13V12Z"></path>
                                                                                                                    </svg></div>
                                                                                                                <div class="bookingor-f-13"><?php echo esc_html(Glue_add_on::convert_duration($value->service_duration)); ?></div>
                                                                                                            </div>
                                                                                                        </div>

                                                                                                        <?php if (get_option('bookingor_settings_service_capacity_show') === 'on') { ?>
                                                                                                            <div class="service-capacity ">
                                                                                                                <div class="bookingor-d-flex align-items-center">
                                                                                                                    <div class="bookingor-d-flex gap-1">
                                                                                                                        <svg class="bookingor-icon-capacity" viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                                                                                                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M8 9C8 6.79086 9.79086 5 12 5C14.2091 5 16 6.79086 16 9C16 11.2091 14.2091 13 12 13C9.79086 13 8 11.2091 8 9ZM15.8243 13.6235C17.1533 12.523 18 10.8604 18 9C18 5.68629 15.3137 3 12 3C8.68629 3 6 5.68629 6 9C6 10.8604 6.84668 12.523 8.17572 13.6235C4.98421 14.7459 3 17.2474 3 20C3 20.5523 3.44772 21 4 21C4.55228 21 5 20.5523 5 20C5 17.7306 7.3553 15 12 15C16.6447 15 19 17.7306 19 20C19 20.5523 19.4477 21 20 21C20.5523 21 21 20.5523 21 20C21 17.2474 19.0158 14.7459 15.8243 13.6235Z" fill="#000000" />
                                                                                                                        </svg>
                                                                                                                    </div>
                                                                                                                    <div class="bookingor-f-13">
                                                                                                                        5
                                                                                                                    </div>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                        <?php } ?>
                                                                                                    </div>
                                                                                                    <?php if (get_option('bookingor_settings_service_price_show') === 'on') { ?>
                                                                                                        <div class="service-price">
                                                                                                            <div class="<?php echo esc_attr(get_option('bookingor_currency_position_change')); ?> bookingor-flex">
                                                                                                                <div class="<?php echo esc_attr(get_option('bookingor_currency_position_change')); ?>">
                                                                                                                    <?php echo esc_html(get_option('bookingor_settings_currency_symbol')); ?>
                                                                                                                </div>
                                                                                                                <div>15</div>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    <?php } ?>
                                                                                                    <?php if (get_option('bookingor_settings_location_active') === 'on') { ?>
                                                                                                        <div class="service-location">
                                                                                                            <div class="bookingor-d-flex">
                                                                                                                <div id="bookingor-location-address-active" class="bookingor-f-13">Address</div>
                                                                                                                <div id="bookingor-location-city-active" class="bookingor-f-13">, City</div>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    <?php } ?>
                                                                                                </div>
                                                                                            </div>
                                                                                        </li>
                                                                                        <li class="full-service-2 bookingor-full-services get_all_data select_list">
                                                                                            <div class="list-f-srvs">
                                                                                                <div class="f-service-image <?php echo esc_attr(get_option('bookingor_settings_service_images_icons')); ?>">
                                                                                                    <img class="serv-icon" src="<?php echo  esc_attr(Bookingor_Admin::$default_img); ?>" alt="" />
                                                                                                </div>
                                                                                                <div class="service-card-contents">
                                                                                                    <div class="service-heading-1">Service Dummy Name 1</div>
                                                                                                    <div class="bookingor-f-content bookingor-line-h">Service Dummy description here to show you how it works</div>

                                                                                                </div>
                                                                                                <div>
                                                                                                    <div class="bookingor-d-flex align-items-center bookingor-gap-5">
                                                                                                        <div class="service-duration">
                                                                                                            <div class="bookingor-d-flex gap-1">
                                                                                                                <div class="bookingor-d-flex"><svg xmlns="http://www.w3.org/2000/svg" class="bookingor-icon-duration" viewBox="0 0 24 24" fill="currentColor">
                                                                                                                        <path d="M12 22C6.47715 22 2 17.5228 2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12C22 17.5228 17.5228 22 12 22ZM12 20C16.4183 20 20 16.4183 20 12C20 7.58172 16.4183 4 12 4C7.58172 4 4 7.58172 4 12C4 16.4183 7.58172 20 12 20ZM13 12H17V14H11V7H13V12Z"></path>
                                                                                                                    </svg></div>
                                                                                                                <div class="bookingor-f-13"><?php echo esc_html(Glue_add_on::convert_duration($value->service_duration)); ?></div>
                                                                                                            </div>
                                                                                                        </div>

                                                                                                        <div class="service-capacity ">
                                                                                                            <div class="bookingor-d-flex align-items-center">
                                                                                                                <div class="bookingor-d-flex gap-1">
                                                                                                                    <svg class="bookingor-icon-capacity" viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                                                                                                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M8 9C8 6.79086 9.79086 5 12 5C14.2091 5 16 6.79086 16 9C16 11.2091 14.2091 13 12 13C9.79086 13 8 11.2091 8 9ZM15.8243 13.6235C17.1533 12.523 18 10.8604 18 9C18 5.68629 15.3137 3 12 3C8.68629 3 6 5.68629 6 9C6 10.8604 6.84668 12.523 8.17572 13.6235C4.98421 14.7459 3 17.2474 3 20C3 20.5523 3.44772 21 4 21C4.55228 21 5 20.5523 5 20C5 17.7306 7.3553 15 12 15C16.6447 15 19 17.7306 19 20C19 20.5523 19.4477 21 20 21C20.5523 21 21 20.5523 21 20C21 17.2474 19.0158 14.7459 15.8243 13.6235Z" fill="#000000" />
                                                                                                                    </svg>
                                                                                                                </div>
                                                                                                                <div class="bookingor-f-13">
                                                                                                                    5
                                                                                                                </div>
                                                                                                            </div>
                                                                                                        </div>

                                                                                                    </div>

                                                                                                    <div class="service-price">
                                                                                                        <div class="<?php echo esc_attr(get_option('bookingor_currency_position_change')); ?> bookingor-flex">
                                                                                                            <div class="<?php echo esc_attr(get_option('bookingor_currency_position_change')); ?>">
                                                                                                                <?php echo esc_html(get_option('bookingor_settings_currency_symbol')); ?>
                                                                                                            </div>
                                                                                                            <div>15</div>
                                                                                                        </div>
                                                                                                    </div>

                                                                                                    <div class="service-location">
                                                                                                        <div class="bookingor-d-flex">
                                                                                                            <div id="bookingor-location-address-active" class="bookingor-f-13">Address</div>
                                                                                                            <div id="bookingor-location-city-active" class="bookingor-f-13">, City</div>
                                                                                                        </div>
                                                                                                    </div>

                                                                                                </div>
                                                                                            </div>
                                                                                        </li>
                                                                                        <li class="full-service-2 bookingor-full-services get_all_data select_list">
                                                                                            <div class="list-f-srvs">
                                                                                                <div class="f-service-image <?php echo esc_attr(get_option('bookingor_settings_service_images_icons')); ?>">
                                                                                                    <img class="serv-icon" src="<?php echo  esc_attr(Bookingor_Admin::$default_img); ?>" alt="" />
                                                                                                </div>
                                                                                                <div class="service-card-contents">
                                                                                                    <div class="service-heading-1">Service Dummy Name 1</div>
                                                                                                    <div class="bookingor-f-content bookingor-line-h">Service Dummy description here to show you how it works</div>

                                                                                                </div>
                                                                                                <div>
                                                                                                    <div class="bookingor-d-flex align-items-center bookingor-gap-5">
                                                                                                        <div class="service-duration">
                                                                                                            <div class="bookingor-d-flex gap-1">
                                                                                                                <div class="bookingor-d-flex"><svg xmlns="http://www.w3.org/2000/svg" class="bookingor-icon-duration" viewBox="0 0 24 24" fill="currentColor">
                                                                                                                        <path d="M12 22C6.47715 22 2 17.5228 2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12C22 17.5228 17.5228 22 12 22ZM12 20C16.4183 20 20 16.4183 20 12C20 7.58172 16.4183 4 12 4C7.58172 4 4 7.58172 4 12C4 16.4183 7.58172 20 12 20ZM13 12H17V14H11V7H13V12Z"></path>
                                                                                                                    </svg></div>
                                                                                                                <div class="bookingor-f-13"><?php echo esc_html(Glue_add_on::convert_duration($value->service_duration)); ?></div>
                                                                                                            </div>
                                                                                                        </div>


                                                                                                        <div class="service-capacity ">
                                                                                                            <div class="bookingor-d-flex align-items-center">
                                                                                                                <div class="bookingor-d-flex gap-1">
                                                                                                                    <svg class="bookingor-icon-capacity" viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                                                                                                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M8 9C8 6.79086 9.79086 5 12 5C14.2091 5 16 6.79086 16 9C16 11.2091 14.2091 13 12 13C9.79086 13 8 11.2091 8 9ZM15.8243 13.6235C17.1533 12.523 18 10.8604 18 9C18 5.68629 15.3137 3 12 3C8.68629 3 6 5.68629 6 9C6 10.8604 6.84668 12.523 8.17572 13.6235C4.98421 14.7459 3 17.2474 3 20C3 20.5523 3.44772 21 4 21C4.55228 21 5 20.5523 5 20C5 17.7306 7.3553 15 12 15C16.6447 15 19 17.7306 19 20C19 20.5523 19.4477 21 20 21C20.5523 21 21 20.5523 21 20C21 17.2474 19.0158 14.7459 15.8243 13.6235Z" fill="#000000" />
                                                                                                                    </svg>
                                                                                                                </div>
                                                                                                                <div class="bookingor-f-13">
                                                                                                                    5
                                                                                                                </div>
                                                                                                            </div>
                                                                                                        </div>

                                                                                                    </div>

                                                                                                    <div class="service-price">
                                                                                                        <div class="<?php echo esc_attr(get_option('bookingor_currency_position_change')); ?> bookingor-flex">
                                                                                                            <div class="<?php echo esc_attr(get_option('bookingor_currency_position_change')); ?>">
                                                                                                                <?php echo esc_html(get_option('bookingor_settings_currency_symbol')); ?>
                                                                                                            </div>
                                                                                                            <div>15</div>
                                                                                                        </div>
                                                                                                    </div>

                                                                                                    <div class="service-location">
                                                                                                        <div class="bookingor-d-flex">
                                                                                                            <div id="bookingor-location-address-active" class="bookingor-f-13">Address</div>
                                                                                                            <div id="bookingor-location-city-active" class="bookingor-f-13">, City</div>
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
                                                                    <div class="main_footer main_botm bookingor-d-flex align-items-center justify-content-end">
                                                                        <div class="bookingor-flex justify-content-end">
                                                                            <button type="button" id="ctBtn" class="btn_orange bookingor-button bookingor-cont-btn"><?php echo esc_html(get_option('bookingor_settings_continue_button_text')); ?></button>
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
                                    <div class="bookingor-col-xl-3 bookingor-col-lg-4 bookingor-col-md-4 bookingor-col-sm-12 bookingor-col-12">
                                        <div class="bookingor-col-xl-12 bookingor-col-lg-12 bookingor-col-md-12 bookingor-col-sm-12 bookingor-col-12" id="category-setting-active">
                                            <div class="main-bd">
                                                <div class="h-ct">
                                                    <div class="inte-inner-h">
                                                        <div>
                                                            <h6><?php esc_html_e('Category', 'bookingor'); ?></h6>
                                                        </div>
                                                        <div class="service-tier-toggle">
                                                            <label class="switch">
                                                                <input type="checkbox" class="form-check-input" class="form-check-input" name="category_front_active" tabindex="0" value="<?php echo esc_attr(get_option('bookingor_settings_category_active')); ?>" id="category-active-toggle">
                                                                <span class="slider round"></span>
                                                            </label>
                                                            <span class="switch-text"><?php esc_html_e('Disabled', 'bookingor'); ?></span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="sub-main-data">
                                                    <div class="form-group row align-items-center mb-2 mt-2">
                                                        <div class="bookingor-col-12 bookingor-col-sm-10 bookingor-col-md-10 bookingor-col-lg-10 bookingor-col-xl-10 pd-1">
                                                            <label class="h-l-n bookingor-f-13"><?php esc_html_e('Category Required', 'bookingor'); ?></label>
                                                        </div>
                                                        <div class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-2 bookingor-g-0">
                                                            <input type="checkbox" class="form-check-input" class="form-check-input" name="settings_category_required" tabindex="0" id="setting-category-required" value="<?php echo esc_attr(get_option('bookingor_settings_category_required')); ?>">
                                                        </div>
                                                    </div>
                                                    <div class="form-group row align-items-center mb-2 mt-2">
                                                        <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-6 bookingor-col-lg-6 bookingor-col-xl-5 pd-1">
                                                            <label class="h-l-n bookingor-f-13"><?php esc_html_e('Category Label', 'bookingor'); ?></label>
                                                        </div>
                                                        <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-6 bookingor-col-lg-6 bookingor-col-xl-7">
                                                            <input type="text" class="form-control form-control-sm" name="settings_category_name" tabindex="0" id="setting-category-name" value="<?php echo esc_attr(get_option('bookingor_settings_category_name')); ?>">
                                                        </div>
                                                    </div>
                                                    <div class="form-group row align-items-center mb-2 mt-2">
                                                        <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-6 bookingor-col-lg-6 bookingor-col-xl-7 pd-1">
                                                            <label class="h-l-n bookingor-f-13"><?php esc_html_e('Category Images/Icons', 'bookingor'); ?></label>
                                                        </div>
                                                        <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-6 bookingor-col-lg-6 bookingor-col-xl-5">
                                                            <div class="row">
                                                                <div>
                                                                    <input type="radio" id="bookingor-category-images-show" name="settings_category_images_icons" value="bookingor-category-images-show" <?php echo esc_attr(get_option('bookingor_settings_category_images_icons') === 'bookingor-category-images-show' ? 'checked' : ''); ?>>
                                                                    <label for="bookingor-category-images-show" class="bookingor-f-13"><?php esc_html_e('Images', 'bookingor'); ?></label>
                                                                </div>
                                                                <div>
                                                                    <input type="radio" id="bookingor-category-icons-show" name="settings_category_images_icons" value="bookingor-category-icons-show" <?php echo esc_attr(get_option('bookingor_settings_category_images_icons') === 'bookingor-category-icons-show' ? 'checked' : ''); ?>>
                                                                    <label for="bookingor-category-icons-show" class="bookingor-f-13"><?php esc_html_e('Icons', 'bookingor'); ?></label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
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
                                                                <div class="bookingor-col-10 bookingor-col-sm-10 bookingor-col-md-10 bookingor-col-lg-10 bookingor-col-xl-10 pd-1">
                                                                    <label class="h-l-n bookingor-f-13"><?php esc_html_e('Service Required', 'bookingor'); ?></label>
                                                                </div>
                                                                <div class="bookingor-col-2 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-2 bookingor-g-0">
                                                                    <input type="checkbox" class="form-check-input" class="form-check-input" name="settings_service_required" tabindex="0" id="setting-service-required" value="<?php echo esc_attr(get_option('bookingor_settings_service_required')); ?>">
                                                                </div>
                                                            </div>
                                                            <div class="form-group row align-items-center mb-2 mt-2">
                                                                <div class="bookingor-col-10 bookingor-col-sm-10 bookingor-col-md-10 bookingor-col-lg-10 bookingor-col-xl-10 pd-1">
                                                                    <label class="h-l-n bookingor-f-13"><?php esc_html_e('Show Service Description in Services', 'bookingor'); ?></label>
                                                                </div>
                                                                <div class="bookingor-col-2 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-2 bookingor-g-0">
                                                                    <input type="checkbox" class="form-check-input" class="form-check-input" name="settings_service_description_show" tabindex="0" id="setting-service-description-show" value="<?php echo esc_attr(get_option('bookingor_settings_service_description_show')); ?>">
                                                                </div>
                                                            </div>
                                                            <div class="form-group row align-items-center mb-2 mt-2">
                                                                <div class="bookingor-col-10 bookingor-col-sm-10 bookingor-col-md-10 bookingor-col-lg-10 bookingor-col-xl-10 pd-1">
                                                                    <label class="h-l-n bookingor-f-13"><?php esc_html_e('Show Service Price in Services', 'bookingor'); ?></label>
                                                                </div>
                                                                <div class="bookingor-col-2 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-2 bookingor-g-0">
                                                                    <input type="checkbox" class="form-check-input" class="form-check-input" name="settings_service_price_show" tabindex="0" id="setting-service-price-show" value="<?php echo esc_attr(get_option('bookingor_settings_service_price_show')); ?>">
                                                                </div>
                                                            </div>
                                                            <div class="form-group row align-items-center mb-2 mt-2">
                                                                <div class="bookingor-col-10 bookingor-col-sm-10 bookingor-col-md-10 bookingor-col-lg-10 bookingor-col-xl-10 pd-1">
                                                                    <label class="h-l-n bookingor-f-13"><?php esc_html_e('Show Service Duration in Services', 'bookingor'); ?></label>
                                                                </div>
                                                                <div class="bookingor-col-2 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-2 bookingor-g-0">
                                                                    <input type="checkbox" class="form-check-input" class="form-check-input" name="settings_service_duration_show" tabindex="0" id="setting-service-duration-show" value="<?php echo esc_attr(get_option('bookingor_settings_service_duration_show')); ?>">
                                                                </div>
                                                            </div>
                                                            <div class="form-group row align-items-center mb-2 mt-2">
                                                                <div class="bookingor-col-10 bookingor-col-sm-10 bookingor-col-md-10 bookingor-col-lg-10 bookingor-col-xl-10 pd-1">
                                                                    <label class="h-l-n bookingor-f-13"><?php esc_html_e('Show Service Capacity in Services', 'bookingor'); ?></label>
                                                                </div>
                                                                <div class="bookingor-col-2 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-2 bookingor-g-0">
                                                                    <input type="checkbox" class="form-check-input" class="form-check-input" name="settings_service_capacity_show" tabindex="0" id="setting-service-capacity-show" value="<?php echo esc_attr(get_option('bookingor_settings_service_capacity_show')); ?>">
                                                                </div>
                                                            </div>
                                                            <div class="form-group row align-items-center mb-2 mt-2">
                                                                <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-5 pd-1">
                                                                    <label class="h-l-n bookingor-f-13"><?php esc_html_e('Service Label', 'bookingor'); ?></label>
                                                                </div>
                                                                <div class="bookingor-col-2 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-7">
                                                                    <input type="text" class="form-control form-control-sm" name="settings_service_name" tabindex="0" id="setting-service-name" value="<?php echo esc_attr(get_option('bookingor_settings_service_name')); ?>">
                                                                </div>
                                                            </div>
                                                            <div class="form-group row align-items-center mb-2 mt-2">
                                                                <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-6 bookingor-col-xl-7 pd-1">
                                                                    <label class="h-l-n bookingor-f-13"><?php esc_html_e('Service Images/Icons', 'bookingor'); ?></label>
                                                                </div>
                                                                <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-6 bookingor-col-xl-5">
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
                                                                    <input type="checkbox" class="form-check-input" class="form-check-input" name="location_front_active" tabindex="0" value="<?php echo esc_attr(get_option('bookingor_settings_location_active')); ?>" id="location-active-toggle">
                                                                    <span class="slider round"></span>
                                                                </label>
                                                                <span class="switch-text"><?php esc_html_e('Disabled', 'bookingor'); ?></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="sub-main-data">

                                                        <div class="form-group row align-items-center mb-2 mt-2">
                                                            <div class="bookingor-col-10 bookingor-col-sm-10 bookingor-col-md-10 bookingor-col-lg-10 bookingor-col-xl-5 pd-1">
                                                                <label class="h-l-n bookingor-f-13"><?php esc_html_e('location Address', 'bookingor'); ?></label>
                                                            </div>
                                                            <div class="bookingor-col-2 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-7">
                                                                <input type="checkbox" class="form-check-input" class="form-check-input" name="settings_location_address" tabindex="0" id="setting-location-address" value="<?php echo esc_attr(get_option('bookingor_settings_location_address')); ?>">
                                                            </div>
                                                        </div>
                                                        <div class="form-group row align-items-center mb-2 mt-2">
                                                            <div class="bookingor-col-10 bookingor-col-sm-10 bookingor-col-md-10 bookingor-col-lg-10 bookingor-col-xl-5 pd-1">
                                                                <label class="h-l-n bookingor-f-13"><?php esc_html_e('Location City', 'bookingor'); ?></label>
                                                            </div>
                                                            <div class="bookingor-col-2 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-7">
                                                                <input type="checkbox" class="form-check-input" class="form-check-input" name="settings_location_city" tabindex="0" id="setting-location-city" value="<?php echo esc_attr(get_option('bookingor_settings_location_city')); ?>">
                                                            </div>
                                                        </div>


                                                    </div>
                                                </div>
                                            </div>


                                        </div>
                                    </div>
                                    <div class="bookingor-col-3 bookingor-col-sm-3 bookingor-col-md-3 bookingor-col-lg-9 bookingor-col-xl-9">
                                        <div class="bookingor design-1" id="bookingor-design-2">
                                            <input type="hidden" id="get-time-format" name="get_time_format" value="<?php echo esc_attr(get_option('bookingor_time_format')); ?>">
                                            <div class="bookingor-container w-100 f-h bookingor-g-0 bookingor-flex flex-column">
                                                <div id="bkinz-booking-design-2" class=" bookingor-flex flex-column h-100">
                                                    <div id="main-book" class="bookingor-ft flex-fill ">
                                                        <div class="row bookingor-g-0 f-height">
                                                            <div id="bookingor-category" class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-4 sidebar-1  flex-column j-width bookingor-g-0 bookingor-category-editing">
                                                                <div class="card-body flex-fill ">
                                                                    <div class="sidebar-category-2 bookingor-flex flex-column flex-fill">
                                                                        <div class="select">
                                                                            <div class="bookingor-flex align-items-center justify-content-between">
                                                                                <div class="full-head-1 pd-l-o live-category"><?php echo esc_html(get_option('bookingor_settings_category_name')); ?></div>
                                                                                <div id="categoryWarning" class="category-Warning select_warning bookingor-d-none align-items-center justify-content-center">
                                                                                    <div class="bookingor-d-flex">
                                                                                        <span class="bookingor-flex align-items-center justify-content-center">!</span>
                                                                                        <div>
                                                                                            <?php esc_html_e('Must Select a ', 'bookingor'); ?> <?php echo esc_html(get_option('bookingor_settings_category_name')); ?>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div id="selectListCategory-1" class="select-list-1">
                                                                                <ul class="main-carousel bookingor-flex flex-wrap">
                                                                                    <li class="full-category-1 bookingor-gap-5 category-list-view boookingor-full-categories carousel-cell bookingor-flex flex-column align-items-center justify-content-center select_list">
                                                                                        <div class="<?php echo esc_attr(get_option('bookingor_settings_category_images_icons')); ?>">
                                                                                            <img class="lgImg" src="<?php echo esc_attr(Bookingor_Admin::$default_img); ?>" alt="" />
                                                                                        </div>
                                                                                        <div class="bookingor-line-h category-inside-text">Category 1</div>
                                                                                    </li>
                                                                                    <li class="full-category-1 bookingor-gap-5 category-list-view boookingor-full-categories carousel-cell bookingor-flex flex-column align-items-center justify-content-center select_list">
                                                                                        <div class="<?php echo esc_attr(get_option('bookingor_settings_category_images_icons')); ?>">
                                                                                            <img class="lgImg" src="<?php echo esc_attr(Bookingor_Admin::$default_img); ?>" alt="" />
                                                                                        </div>
                                                                                        <div class="bookingor-line-h category-inside-text">Category 2</div>
                                                                                    </li>
                                                                                    <li class="full-category-1 bookingor-gap-5 category-list-view boookingor-full-categories carousel-cell bookingor-flex flex-column align-items-center justify-content-center select_list">
                                                                                        <div class="<?php echo esc_attr(get_option('bookingor_settings_category_images_icons')); ?>">
                                                                                            <img class="lgImg" src="<?php echo esc_attr(Bookingor_Admin::$default_img); ?>" alt="" />
                                                                                        </div>
                                                                                        <div class="bookingor-line-h category-inside-text">Category 3</div>
                                                                                    </li>
                                                                                </ul>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div id="bookingor-service" class="hide-category-service bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-8 main bookingor-flex j-width flex-column bookingor-g-0">
                                                                <div class="card-body">
                                                                    <div class="main-services">
                                                                        <div class="align-items-center justify-content-between ">
                                                                            <div class="main_top pd-serv-header">
                                                                                <div class="row bookingor-g-0 w-100">
                                                                                    <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-9 bookingor-col-xl-9">
                                                                                        <div class="to-searchs">
                                                                                            <?php if (get_option('bookingor_settings_location_active') === 'on') { ?>
                                                                                                <div class="editing-search-location" id="the-location-search">
                                                                                                    <input type="text" class="form-control bookingor-searchbar-location" autocomplete="off" id="searchLocation" placeholder="Search <?php echo esc_attr(get_option('bookingor_settings_location_name')); ?>" />
                                                                                                    <div class="bookingor-front-search-show pad-all-l flw-set bookingor-d-none">
                                                                                                        <div id="sugg-show-all-location" class="search-show-all">
                                                                                                            <div class="search-serv">
                                                                                                                <div class="sug-1">

                                                                                                                    <div class="all-location bookingor-full-location">
                                                                                                                        <div class="text-cr">location Name 1
                                                                                                                        </div>
                                                                                                                    </div>

                                                                                                                </div>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            <?php } ?>
                                                                                            <div id="the-services-search">
                                                                                                <div class="bookingor-searchbar-show-now">
                                                                                                    <input type="text" class="form-control bookingor-searchbar-2" autocomplete="off" id="searchService-1" placeholder="Search " <?php echo esc_attr(get_option('bookingor_settings_service_name')); ?> />
                                                                                                </div>
                                                                                                <div class="bookingor-front-search-show pad-all-l flw-set bookingor-d-none">
                                                                                                    <div id="sugg-show-all-service" class="search-show-all">
                                                                                                        <div class="search-serv">
                                                                                                            <div class="sug-1">
                                                                                                                <div class="bookingor-search-all-service s-label widget-location">
                                                                                                                    Service Dummy Name 1
                                                                                                                </div>
                                                                                                                <div class="bookingor-search-all-service s-label widget-location">
                                                                                                                    Service Dummy Name 2
                                                                                                                </div>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="bookingor-gap-5 bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-3 bookingor-col-xl-3 left align-items-center justify-content-end bookingor-g-0 bookingor-flex">
                                                                                        <div class="bookingor-flex bookingor-gap-5">
                                                                                            <div>
                                                                                                <div class="btn-group">
                                                                                                    <div class="left bookingor-flex align-items-center dropdown bookingor-btn dropdown-toggle" id="dropdownMenuClickableInside" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false" role="button"><?php esc_html_e('Price', 'bookingor'); ?></div>
                                                                                                    <div class="price-abs-menu dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuClickableInside">
                                                                                                        <div id="slider-range"></div>
                                                                                                        <div class="price-inputs bookingor-flex align-items-center justify-content-between">
                                                                                                            <div>
                                                                                                                <label><?php esc_html_e('min', 'bookingor'); ?></label>
                                                                                                                <span><?php echo esc_html(get_option('bookingor_settings_currency_symbol')); ?></span><input type="number" min="0" class="form-control" id="minPrice" />
                                                                                                            </div>
                                                                                                            <div>
                                                                                                                <label><?php esc_html_e('max', 'bookingor'); ?></label>
                                                                                                                <span><?php echo esc_html(get_option('bookingor_settings_currency_symbol')); ?></span><input type="number" min="0" class="form-control" id="maxPrice" />
                                                                                                            </div>
                                                                                                        </div>
                                                                                                        <div id="applyBtn"><?php esc_html_e('apply', 'bookingor'); ?></div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="bookingor-gap-5 view_icons bookingor-flex align-items-center">
                                                                                                <div class="bookingor-grid-icons">
                                                                                                    <img id="gridView" src="<?php echo esc_attr(plugin_dir_url(dirname(dirname(__FILE__))) . '/images/svg/grid-view.svg'); ?> " alt="" />
                                                                                                </div>
                                                                                                <div class="bookingor-grid-icons">
                                                                                                    <img id="listView" src="<?php echo esc_attr(plugin_dir_url(dirname(dirname(__FILE__))) . '/images/svg/list-view.svg'); ?>" alt="" />
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="select">
                                                                            <div class="bookingor-flex gap-5">
                                                                                <div class="full-head-1 pd-l-o live-service"><?php echo esc_html(get_option('bookingor_settings_service_name')); ?></div>
                                                                                <div id="serviceWarning" class="align-items-center justify-content-center">
                                                                                    <span class="select_warning align-items-center bookingor-d-none justify-content-center">
                                                                                        <?php esc_html_e('Select a ', 'bookingor'); ?><?php echo esc_html(get_option('bookingor_settings_service_name')); ?></span>
                                                                                    <span class="blank_wraing bookingor-d-none"><?php esc_html_e('No ', 'bookingor'); ?><?php echo esc_attr(get_option('bookingor_settings_service_name')); ?><?php esc_html_e('Try another', 'bookingor'); ?></span>
                                                                                </div>
                                                                            </div>
                                                                            <div id="selectService-2" class="select-list-1">
                                                                                <ul class="main-carousel all-services-shw row">

                                                                                    <li class="full-service-2 bookingor-full-services get_all_data select_list">
                                                                                        <div class="list-f-srvs">
                                                                                            <div class="f-service-image <?php echo esc_attr(get_option('bookingor_settings_service_images_icons')); ?>">
                                                                                                <img class="serv-icon" src="<?php echo  esc_attr(Bookingor_Admin::$default_img); ?>" alt="" />
                                                                                            </div>
                                                                                            <div class="service-card-contents">
                                                                                                <div class="service-heading-1">Service Dummy Name 1</div>
                                                                                                <div class="bookingor-f-content bookingor-line-h">Service Dummy description here to show you how it works</div>

                                                                                            </div>
                                                                                            <div>
                                                                                                <div class="bookingor-d-flex align-items-center bookingor-gap-5">
                                                                                                    <div class="service-duration">
                                                                                                        <div class="bookingor-d-flex gap-1">
                                                                                                            <div class="bookingor-d-flex"><svg xmlns="http://www.w3.org/2000/svg" class="bookingor-icon-duration" viewBox="0 0 24 24" fill="currentColor">
                                                                                                                    <path d="M12 22C6.47715 22 2 17.5228 2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12C22 17.5228 17.5228 22 12 22ZM12 20C16.4183 20 20 16.4183 20 12C20 7.58172 16.4183 4 12 4C7.58172 4 4 7.58172 4 12C4 16.4183 7.58172 20 12 20ZM13 12H17V14H11V7H13V12Z"></path>
                                                                                                                </svg></div>
                                                                                                            <div class="bookingor-f-13"><?php echo esc_html(Glue_add_on::convert_duration($value->service_duration)); ?></div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <div class="service-capacity ">
                                                                                                        <div class="bookingor-d-flex align-items-center">
                                                                                                            <div class="bookingor-d-flex gap-1">
                                                                                                                <svg class="bookingor-icon-capacity" viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                                                                                                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M8 9C8 6.79086 9.79086 5 12 5C14.2091 5 16 6.79086 16 9C16 11.2091 14.2091 13 12 13C9.79086 13 8 11.2091 8 9ZM15.8243 13.6235C17.1533 12.523 18 10.8604 18 9C18 5.68629 15.3137 3 12 3C8.68629 3 6 5.68629 6 9C6 10.8604 6.84668 12.523 8.17572 13.6235C4.98421 14.7459 3 17.2474 3 20C3 20.5523 3.44772 21 4 21C4.55228 21 5 20.5523 5 20C5 17.7306 7.3553 15 12 15C16.6447 15 19 17.7306 19 20C19 20.5523 19.4477 21 20 21C20.5523 21 21 20.5523 21 20C21 17.2474 19.0158 14.7459 15.8243 13.6235Z" fill="#000000" />
                                                                                                                </svg>
                                                                                                            </div>
                                                                                                            <div class="bookingor-f-13">
                                                                                                                5
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="service-price">
                                                                                                    <div class="<?php echo esc_attr(get_option('bookingor_currency_position_change')); ?> bookingor-flex">
                                                                                                        <div class="<?php echo esc_attr(get_option('bookingor_currency_position_change')); ?>">
                                                                                                            <?php echo esc_html(get_option('bookingor_settings_currency_symbol')); ?>
                                                                                                        </div>
                                                                                                        <div>15</div>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="service-location">
                                                                                                    <div class="bookingor-d-flex">
                                                                                                        <div id="bookingor-location-address-active" class="bookingor-f-13">Address</div>
                                                                                                        <div id="bookingor-location-city-active" class="bookingor-f-13">, City</div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </li>
                                                                                    <li class="full-service-2 bookingor-full-services get_all_data select_list">
                                                                                        <div class="list-f-srvs">
                                                                                            <div class="f-service-image <?php echo esc_attr(get_option('bookingor_settings_service_images_icons')); ?>">
                                                                                                <img class="serv-icon" src="<?php echo  esc_attr(Bookingor_Admin::$default_img); ?>" alt="" />
                                                                                            </div>
                                                                                            <div class="service-card-contents">
                                                                                                <div class="service-heading-1">Service Dummy Name 1</div>
                                                                                                <div class="bookingor-f-content bookingor-line-h">Service Dummy description here to show you how it works</div>

                                                                                            </div>
                                                                                            <div>
                                                                                                <div class="bookingor-d-flex align-items-center bookingor-gap-5">
                                                                                                    <div class="service-duration">
                                                                                                        <div class="bookingor-d-flex gap-1">
                                                                                                            <div class="bookingor-d-flex"><svg xmlns="http://www.w3.org/2000/svg" class="bookingor-icon-duration" viewBox="0 0 24 24" fill="currentColor">
                                                                                                                    <path d="M12 22C6.47715 22 2 17.5228 2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12C22 17.5228 17.5228 22 12 22ZM12 20C16.4183 20 20 16.4183 20 12C20 7.58172 16.4183 4 12 4C7.58172 4 4 7.58172 4 12C4 16.4183 7.58172 20 12 20ZM13 12H17V14H11V7H13V12Z"></path>
                                                                                                                </svg></div>
                                                                                                            <div class="bookingor-f-13"><?php echo esc_html(Glue_add_on::convert_duration($value->service_duration)); ?></div>
                                                                                                        </div>
                                                                                                    </div>

                                                                                                    <div class="service-capacity ">
                                                                                                        <div class="bookingor-d-flex align-items-center">
                                                                                                            <div class="bookingor-d-flex gap-1">
                                                                                                                <svg class="bookingor-icon-capacity" viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                                                                                                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M8 9C8 6.79086 9.79086 5 12 5C14.2091 5 16 6.79086 16 9C16 11.2091 14.2091 13 12 13C9.79086 13 8 11.2091 8 9ZM15.8243 13.6235C17.1533 12.523 18 10.8604 18 9C18 5.68629 15.3137 3 12 3C8.68629 3 6 5.68629 6 9C6 10.8604 6.84668 12.523 8.17572 13.6235C4.98421 14.7459 3 17.2474 3 20C3 20.5523 3.44772 21 4 21C4.55228 21 5 20.5523 5 20C5 17.7306 7.3553 15 12 15C16.6447 15 19 17.7306 19 20C19 20.5523 19.4477 21 20 21C20.5523 21 21 20.5523 21 20C21 17.2474 19.0158 14.7459 15.8243 13.6235Z" fill="#000000" />
                                                                                                                </svg>
                                                                                                            </div>
                                                                                                            <div class="bookingor-f-13">
                                                                                                                5
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>

                                                                                                </div>
                                                                                                <div class="service-price">
                                                                                                    <div class="<?php echo esc_attr(get_option('bookingor_currency_position_change')); ?> bookingor-flex">
                                                                                                        <div class="<?php echo esc_attr(get_option('bookingor_currency_position_change')); ?>">
                                                                                                            <?php echo esc_html(get_option('bookingor_settings_currency_symbol')); ?>
                                                                                                        </div>
                                                                                                        <div>15</div>
                                                                                                    </div>
                                                                                                </div>

                                                                                                <div class="service-location">
                                                                                                    <div class="bookingor-d-flex">
                                                                                                        <div id="bookingor-location-address-active" class="bookingor-f-13">Address</div>
                                                                                                        <div id="bookingor-location-city-active" class="bookingor-f-13">, City</div>
                                                                                                    </div>
                                                                                                </div>

                                                                                            </div>
                                                                                        </div>
                                                                                    </li>
                                                                                    <li class="full-service-2 bookingor-full-services get_all_data select_list">
                                                                                        <div class="list-f-srvs">
                                                                                            <div class="f-service-image <?php echo esc_attr(get_option('bookingor_settings_service_images_icons')); ?>">
                                                                                                <img class="serv-icon" src="<?php echo  esc_attr(Bookingor_Admin::$default_img); ?>" alt="" />
                                                                                            </div>
                                                                                            <div class="service-card-contents">
                                                                                                <div class="service-heading-1">Service Dummy Name 1</div>
                                                                                                <div class="bookingor-f-content bookingor-line-h">Service Dummy description here to show you how it works</div>
                                                                                            </div>
                                                                                            <div>
                                                                                                <div class="bookingor-d-flex align-items-center bookingor-gap-5">
                                                                                                    <div class="service-duration">
                                                                                                        <div class="bookingor-d-flex gap-1">
                                                                                                            <div class="bookingor-d-flex"><svg xmlns="http://www.w3.org/2000/svg" class="bookingor-icon-duration" viewBox="0 0 24 24" fill="currentColor">
                                                                                                                    <path d="M12 22C6.47715 22 2 17.5228 2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12C22 17.5228 17.5228 22 12 22ZM12 20C16.4183 20 20 16.4183 20 12C20 7.58172 16.4183 4 12 4C7.58172 4 4 7.58172 4 12C4 16.4183 7.58172 20 12 20ZM13 12H17V14H11V7H13V12Z"></path>
                                                                                                                </svg></div>
                                                                                                            <div class="bookingor-f-13"><?php echo esc_html(Glue_add_on::convert_duration($value->service_duration)); ?></div>
                                                                                                        </div>
                                                                                                    </div>

                                                                                                    <div class="service-capacity ">
                                                                                                        <div class="bookingor-d-flex align-items-center">
                                                                                                            <div class="bookingor-d-flex gap-1">
                                                                                                                <svg class="bookingor-icon-capacity" viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                                                                                                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M8 9C8 6.79086 9.79086 5 12 5C14.2091 5 16 6.79086 16 9C16 11.2091 14.2091 13 12 13C9.79086 13 8 11.2091 8 9ZM15.8243 13.6235C17.1533 12.523 18 10.8604 18 9C18 5.68629 15.3137 3 12 3C8.68629 3 6 5.68629 6 9C6 10.8604 6.84668 12.523 8.17572 13.6235C4.98421 14.7459 3 17.2474 3 20C3 20.5523 3.44772 21 4 21C4.55228 21 5 20.5523 5 20C5 17.7306 7.3553 15 12 15C16.6447 15 19 17.7306 19 20C19 20.5523 19.4477 21 20 21C20.5523 21 21 20.5523 21 20C21 17.2474 19.0158 14.7459 15.8243 13.6235Z" fill="#000000" />
                                                                                                                </svg>
                                                                                                            </div>
                                                                                                            <div class="bookingor-f-13">
                                                                                                                5
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>

                                                                                                </div>
                                                                                                <div class="service-price">
                                                                                                    <div class="<?php echo esc_attr(get_option('bookingor_currency_position_change')); ?> bookingor-flex">
                                                                                                        <div class="<?php echo esc_attr(get_option('bookingor_currency_position_change')); ?>">
                                                                                                            <?php echo esc_html(get_option('bookingor_settings_currency_symbol')); ?>
                                                                                                        </div>
                                                                                                        <div>15</div>
                                                                                                    </div>
                                                                                                </div>

                                                                                                <div class="service-location">
                                                                                                    <div class="bookingor-d-flex">
                                                                                                        <div id="bookingor-location-address-active" class="bookingor-f-13">Address</div>
                                                                                                        <div id="bookingor-location-city-active" class="bookingor-f-13">, City</div>
                                                                                                    </div>
                                                                                                </div>

                                                                                            </div>
                                                                                        </div>
                                                                                    </li>
                                                                                    <li class="full-service-2 bookingor-full-services get_all_data select_list">
                                                                                        <div class="list-f-srvs">
                                                                                            <div class="f-service-image <?php echo esc_attr(get_option('bookingor_settings_service_images_icons')); ?>">
                                                                                                <img class="serv-icon" src="<?php echo  esc_attr(Bookingor_Admin::$default_img); ?>" alt="" />
                                                                                            </div>
                                                                                            <div class="service-card-contents">
                                                                                                <div class="service-heading-1">Service Dummy Name 1</div>
                                                                                                <div class="bookingor-f-content bookingor-line-h">Service Dummy description here to show you how it works</div>
                                                                                            </div>
                                                                                            <div>
                                                                                                <div class="bookingor-d-flex align-items-center bookingor-gap-5">
                                                                                                    <div class="service-duration">
                                                                                                        <div class="bookingor-d-flex gap-1">
                                                                                                            <div class="bookingor-d-flex"><svg xmlns="http://www.w3.org/2000/svg" class="bookingor-icon-duration" viewBox="0 0 24 24" fill="currentColor">
                                                                                                                    <path d="M12 22C6.47715 22 2 17.5228 2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12C22 17.5228 17.5228 22 12 22ZM12 20C16.4183 20 20 16.4183 20 12C20 7.58172 16.4183 4 12 4C7.58172 4 4 7.58172 4 12C4 16.4183 7.58172 20 12 20ZM13 12H17V14H11V7H13V12Z"></path>
                                                                                                                </svg></div>
                                                                                                            <div class="bookingor-f-13"><?php echo esc_html(Glue_add_on::convert_duration($value->service_duration)); ?></div>
                                                                                                        </div>
                                                                                                    </div>

                                                                                                    <div class="service-capacity ">
                                                                                                        <div class="bookingor-d-flex align-items-center">
                                                                                                            <div class="bookingor-d-flex gap-1">
                                                                                                                <svg class="bookingor-icon-capacity" viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                                                                                                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M8 9C8 6.79086 9.79086 5 12 5C14.2091 5 16 6.79086 16 9C16 11.2091 14.2091 13 12 13C9.79086 13 8 11.2091 8 9ZM15.8243 13.6235C17.1533 12.523 18 10.8604 18 9C18 5.68629 15.3137 3 12 3C8.68629 3 6 5.68629 6 9C6 10.8604 6.84668 12.523 8.17572 13.6235C4.98421 14.7459 3 17.2474 3 20C3 20.5523 3.44772 21 4 21C4.55228 21 5 20.5523 5 20C5 17.7306 7.3553 15 12 15C16.6447 15 19 17.7306 19 20C19 20.5523 19.4477 21 20 21C20.5523 21 21 20.5523 21 20C21 17.2474 19.0158 14.7459 15.8243 13.6235Z" fill="#000000" />
                                                                                                                </svg>
                                                                                                            </div>
                                                                                                            <div class="bookingor-f-13">
                                                                                                                5
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="service-price">
                                                                                                    <div class="<?php echo esc_attr(get_option('bookingor_currency_position_change')); ?> bookingor-flex">
                                                                                                        <div class="<?php echo esc_attr(get_option('bookingor_currency_position_change')); ?>">
                                                                                                            <?php echo esc_html(get_option('bookingor_settings_currency_symbol')); ?>
                                                                                                        </div>
                                                                                                        <div>15</div>
                                                                                                    </div>
                                                                                                </div>

                                                                                                <div class="service-location">
                                                                                                    <div class="bookingor-d-flex">
                                                                                                        <div id="bookingor-location-address-active" class="bookingor-f-13">Address</div>
                                                                                                        <div id="bookingor-location-city-active" class="bookingor-f-13">, City</div>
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
                                                                <div class="main_footer main_botm bookingor-d-flex align-items-center justify-content-end">
                                                                    <div class="bookingor-flex justify-content-end">
                                                                        <button type="button" id="ctBtn" class="btn_orange bookingor-button bookingor-cont-btn"><?php echo esc_html(get_option('bookingor_settings_continue_button_text')); ?></button>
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
                            <div class="tab-pane fade" id="v-pills-extras" role="tabpanel" aria-labelledby="v-pills-extras-tab">
                                <div class="row">
                                    <div class="bookingor-col-xl-3 bookingor-col-lg-4 bookingor-col-md-4 bookingor-col-sm-12 bookingor-col-12">
                                        <div class="form-group row align-items-center mb-2 mt-2">
                                            <div class="bookingor-col-12 bookingor-col-sm-10 bookingor-col-md-10 bookingor-col-lg-10 bookingor-col-xl-5 pd-1">
                                                <label class="h-l-n bookingor-f-13"><?php esc_html_e('Extra Required', 'bookingor'); ?></label>
                                            </div>
                                            <div class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-7">
                                                <input type="checkbox" class="form-check-input" class="form-check-input" name="settings_extra_required" tabindex="0" id="setting-extra-required" value="<?php echo esc_attr(get_option('bookingor_settings_extra_required')); ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row align-items-center mb-2 mt-2">
                                            <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-6 bookingor-col-lg-6 bookingor-col-xl-5 pd-1">
                                                <label class="h-l-n bookingor-f-13"><?php esc_html_e('Extra Label', 'bookingor'); ?></label>
                                            </div>
                                            <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-6 bookingor-col-lg-6 bookingor-col-xl-7">
                                                <input type="text" class="form-control form-control-sm" name="settings_extra_name" tabindex="0" id="setting-extra-name" value="<?php echo esc_attr(get_option('bookingor_settings_extra_name')); ?>">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="bookingor-col-xl-9">
                                        <div class="bookingor design-1" id="bookingor-design-2">
                                            <input type="hidden" id="get-time-format" name="get_time_format" value="<?php echo esc_attr(get_option('bookingor_time_format')); ?>">
                                            <div class="bookingor-container w-100 f-h bookingor-g-0 bookingor-flex flex-column">
                                                <div id="bkinz-booking-design-2" class=" bookingor-flex flex-column h-100">
                                                    <div id="main-book" class="bookingor-ft flex-fill">
                                                        <div class="row bookingor-g-0 f-height">
                                                            <?php if (get_option('bookingor_settings_category_active') === 'on') {  ?>
                                                                <div id="bookingor-category" class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-4 sidebar-1  flex-column j-width bookingor-g-0 bookingor-category-editing">
                                                                    <div class="card-body flex-fill">
                                                                        <div class="sidebar-category-2 bookingor-flex flex-column flex-fill">
                                                                            <div class="select">
                                                                                <div class="bookingor-flex align-items-center justify-content-between">
                                                                                    <div class="full-head-1 pd-l-o live-category"><?php echo esc_html(get_option('bookingor_settings_category_name')); ?></div>
                                                                                    <div id="categoryWarning" class="category-Warning select_warning bookingor-d-none align-items-center justify-content-center">
                                                                                        <div class="bookingor-d-flex">
                                                                                            <span class="bookingor-flex align-items-center justify-content-center">!</span>
                                                                                            <div>
                                                                                                <?php esc_html_e('Must Select a ', 'bookingor'); ?> <?php echo esc_html(get_option('bookingor_settings_category_name')); ?>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div id="selectListCategory-1" class="select-list-1">
                                                                                    <ul class="main-carousel bookingor-flex flex-wrap">
                                                                                        <li class="full-category-1 bookingor-gap-5 category-list-view boookingor-full-categories carousel-cell bookingor-flex flex-column align-items-center justify-content-center select_list">
                                                                                            <div class="<?php echo esc_attr(get_option('bookingor_settings_category_images_icons')); ?>">
                                                                                                <img class="lgImg" src="<?php echo esc_attr(Bookingor_Admin::$default_img); ?>" alt="" />
                                                                                            </div>
                                                                                            <div class="bookingor-line-h category-inside-text">Category 1</div>
                                                                                        </li>
                                                                                        <li class="full-category-1 bookingor-gap-5 category-list-view boookingor-full-categories carousel-cell bookingor-flex flex-column align-items-center justify-content-center select_list">
                                                                                            <div class="<?php echo esc_attr(get_option('bookingor_settings_category_images_icons')); ?>">
                                                                                                <img class="lgImg" src="<?php echo esc_attr(Bookingor_Admin::$default_img); ?>" alt="" />
                                                                                            </div>
                                                                                            <div class="bookingor-line-h category-inside-text">Category 2</div>
                                                                                        </li>
                                                                                        <li class="full-category-1 bookingor-gap-5 category-list-view boookingor-full-categories carousel-cell bookingor-flex flex-column align-items-center justify-content-center select_list">
                                                                                            <div class="<?php echo esc_attr(get_option('bookingor_settings_category_images_icons')); ?>">
                                                                                                <img class="lgImg" src="<?php echo esc_attr(Bookingor_Admin::$default_img); ?>" alt="" />
                                                                                            </div>
                                                                                            <div class="bookingor-line-h category-inside-text">Category 3</div>
                                                                                        </li>
                                                                                    </ul>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            <?php }
                                                            if (get_option('bookingor_settings_woocommcerce_payment_active') === 'on') { ?>

                                                                <?php include_once plugin_dir_path(__FILE__) . 'Services/woocommerce-service.php'; ?>
                                                            <?php } else { ?>
                                                                <div id="bookingor-service" class="hide-category-service bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-8 main bookingor-flex j-width flex-column bookingor-g-0">
                                                                    <div class="card-body">
                                                                        <div class="main-services">
                                                                            <div class="align-items-center justify-content-between ">
                                                                                <div class="main_top pd-serv-header">
                                                                                    <div class="row bookingor-g-0 w-100">
                                                                                        <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-9 bookingor-col-xl-9">
                                                                                            <div class="to-searchs">
                                                                                                <?php if (get_option('bookingor_settings_location_active') === 'on') { ?>
                                                                                                    <div class="editing-search-location" id="the-location-search">
                                                                                                        <input type="text" class="form-control bookingor-searchbar-location" autocomplete="off" id="searchLocation" placeholder="Search <?php echo esc_attr(get_option('bookingor_settings_location_name')); ?>" />
                                                                                                        <div class="bookingor-front-search-show pad-all-l flw-set bookingor-d-none">
                                                                                                            <div id="sugg-show-all-location" class="search-show-all">
                                                                                                                <div class="search-serv">
                                                                                                                    <div class="sug-1">

                                                                                                                        <div class="all-location bookingor-full-location">
                                                                                                                            <div class="text-cr">location Name 1
                                                                                                                            </div>
                                                                                                                        </div>

                                                                                                                    </div>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                <?php } ?>
                                                                                                <div id="the-services-search">
                                                                                                    <div class="bookingor-searchbar-show-now">
                                                                                                        <input type="text" class="form-control bookingor-searchbar-2" autocomplete="off" id="searchService-1" placeholder="Search " <?php echo esc_attr(get_option('bookingor_settings_service_name')); ?> />
                                                                                                    </div>
                                                                                                    <div class="bookingor-front-search-show pad-all-l flw-set bookingor-d-none">
                                                                                                        <div id="sugg-show-all-service" class="search-show-all">
                                                                                                            <div class="search-serv">
                                                                                                                <div class="sug-1">
                                                                                                                    <div class="bookingor-search-all-service s-label widget-location">
                                                                                                                        Service Dummy Name 1
                                                                                                                    </div>
                                                                                                                    <div class="bookingor-search-all-service s-label widget-location">
                                                                                                                        Service Dummy Name 2
                                                                                                                    </div>

                                                                                                                </div>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="bookingor-gap-5 bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-3 bookingor-col-xl-3 left align-items-center justify-content-end bookingor-g-0 bookingor-flex">
                                                                                            <div class="bookingor-flex bookingor-gap-5">
                                                                                                <div>
                                                                                                    <div class="btn-group">
                                                                                                        <div class="left bookingor-flex align-items-center dropdown bookingor-btn dropdown-toggle" id="dropdownMenuClickableInside" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false" role="button"><?php esc_html_e('Price', 'bookingor'); ?></div>
                                                                                                        <div class="price-abs-menu dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuClickableInside">
                                                                                                            <div id="slider-range"></div>
                                                                                                            <div class="price-inputs bookingor-flex align-items-center justify-content-between">
                                                                                                                <div>
                                                                                                                    <label><?php esc_html_e('min', 'bookingor'); ?></label>
                                                                                                                    <span><?php echo esc_html(get_option('bookingor_settings_currency_symbol')); ?></span><input type="number" min="0" class="form-control" id="minPrice" />
                                                                                                                </div>
                                                                                                                <div>
                                                                                                                    <label><?php esc_html_e('max', 'bookingor'); ?></label>
                                                                                                                    <span><?php echo esc_html(get_option('bookingor_settings_currency_symbol')); ?></span><input type="number" min="0" class="form-control" id="maxPrice" />
                                                                                                                </div>
                                                                                                            </div>
                                                                                                            <div id="applyBtn"><?php esc_html_e('apply', 'bookingor'); ?></div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="bookingor-gap-5 view_icons bookingor-flex align-items-center">
                                                                                                    <div class="bookingor-grid-icons">
                                                                                                        <img id="gridView" src="<?php echo esc_attr(plugin_dir_url(dirname(dirname(__FILE__))) . '/images/svg/grid-view.svg'); ?> " alt="" />
                                                                                                    </div>
                                                                                                    <div class="bookingor-grid-icons">
                                                                                                        <img id="listView" src="<?php echo esc_attr(plugin_dir_url(dirname(dirname(__FILE__))) . '/images/svg/list-view.svg'); ?>" alt="" />
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="select">
                                                                                <div class="bookingor-flex gap-5">
                                                                                    <div class="full-head-1 pd-l-o live-service"><?php echo esc_html(get_option('bookingor_settings_service_name')); ?></div>
                                                                                    <div id="serviceWarning" class="align-items-center justify-content-center">
                                                                                        <span class="select_warning bookingor-serv-waring align-items-center bookingor-d-none justify-content-center">
                                                                                            <?php esc_html_e('Select a ', 'bookingor'); ?><?php echo esc_html(get_option('bookingor_settings_service_name')); ?></span>
                                                                                        <span class="blank_wraing bookingor-d-none"><?php esc_html_e('No ', 'bookingor'); ?><?php echo esc_attr(get_option('bookingor_settings_service_name')); ?><?php esc_html_e('Try another', 'bookingor'); ?></span>
                                                                                    </div>
                                                                                </div>
                                                                                <div id="selectService-2" class="select-list-1">
                                                                                    <ul class="main-carousel all-services-shw row">

                                                                                        <li class="full-service-2 bookingor-full-services get_all_data select_list">
                                                                                            <div class="list-f-srvs">
                                                                                                <div class="f-service-image <?php echo esc_attr(get_option('bookingor_settings_service_images_icons')); ?>">
                                                                                                    <img class="serv-icon" src="<?php echo  esc_attr(Bookingor_Admin::$default_img); ?>" alt="" />
                                                                                                </div>
                                                                                                <div class="service-card-contents">
                                                                                                    <div class="service-heading-1">Service Dummy Name 1</div>

                                                                                                    <div class="bookingor-f-content bookingor-line-h">Service Dummy description here to show you how it works</div>

                                                                                                </div>
                                                                                                <div>
                                                                                                    <div class="bookingor-d-flex align-items-center bookingor-gap-5">

                                                                                                        <div class="service-duration">
                                                                                                            <div class="bookingor-d-flex gap-1">
                                                                                                                <div class="bookingor-d-flex"><svg xmlns="http://www.w3.org/2000/svg" class="bookingor-icon-duration" viewBox="0 0 24 24" fill="currentColor">
                                                                                                                        <path d="M12 22C6.47715 22 2 17.5228 2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12C22 17.5228 17.5228 22 12 22ZM12 20C16.4183 20 20 16.4183 20 12C20 7.58172 16.4183 4 12 4C7.58172 4 4 7.58172 4 12C4 16.4183 7.58172 20 12 20ZM13 12H17V14H11V7H13V12Z"></path>
                                                                                                                    </svg></div>
                                                                                                                <div class="bookingor-f-13"><?php echo esc_html(Glue_add_on::convert_duration($value->service_duration)); ?></div>
                                                                                                            </div>
                                                                                                        </div>

                                                                                                        <div class="service-capacity ">
                                                                                                            <div class="bookingor-d-flex align-items-center">
                                                                                                                <div class="bookingor-d-flex gap-1">
                                                                                                                    <svg class="bookingor-icon-capacity" viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                                                                                                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M8 9C8 6.79086 9.79086 5 12 5C14.2091 5 16 6.79086 16 9C16 11.2091 14.2091 13 12 13C9.79086 13 8 11.2091 8 9ZM15.8243 13.6235C17.1533 12.523 18 10.8604 18 9C18 5.68629 15.3137 3 12 3C8.68629 3 6 5.68629 6 9C6 10.8604 6.84668 12.523 8.17572 13.6235C4.98421 14.7459 3 17.2474 3 20C3 20.5523 3.44772 21 4 21C4.55228 21 5 20.5523 5 20C5 17.7306 7.3553 15 12 15C16.6447 15 19 17.7306 19 20C19 20.5523 19.4477 21 20 21C20.5523 21 21 20.5523 21 20C21 17.2474 19.0158 14.7459 15.8243 13.6235Z" fill="#000000" />
                                                                                                                    </svg>
                                                                                                                </div>
                                                                                                                <div class="bookingor-f-13">
                                                                                                                    5
                                                                                                                </div>
                                                                                                            </div>
                                                                                                        </div>

                                                                                                    </div>
                                                                                                    <div class="service-price">
                                                                                                        <div class="<?php echo esc_attr(get_option('bookingor_currency_position_change')); ?> bookingor-flex">
                                                                                                            <div class="<?php echo esc_attr(get_option('bookingor_currency_position_change')); ?>">
                                                                                                                <?php echo esc_html(get_option('bookingor_settings_currency_symbol')); ?>
                                                                                                            </div>
                                                                                                            <div>15</div>
                                                                                                        </div>
                                                                                                    </div>

                                                                                                    <div class="service-location">
                                                                                                        <div class="bookingor-d-flex">
                                                                                                            <div id="bookingor-location-address-active" class="bookingor-f-13">Address</div>
                                                                                                            <div id="bookingor-location-city-active" class="bookingor-f-13">, City</div>
                                                                                                        </div>
                                                                                                    </div>

                                                                                                </div>
                                                                                            </div>
                                                                                        </li>
                                                                                        <li class="full-service-2 bookingor-full-services get_all_data select_list">
                                                                                            <div class="list-f-srvs">
                                                                                                <div class="f-service-image <?php echo esc_attr(get_option('bookingor_settings_service_images_icons')); ?>">
                                                                                                    <img class="serv-icon" src="<?php echo  esc_attr(Bookingor_Admin::$default_img); ?>" alt="" />
                                                                                                </div>
                                                                                                <div class="service-card-contents">
                                                                                                    <div class="service-heading-1">Service Dummy Name 1</div>
                                                                                                    <div class="bookingor-f-content bookingor-line-h">Service Dummy description here to show you how it works</div>
                                                                                                </div>
                                                                                                <div>
                                                                                                    <div class="bookingor-d-flex align-items-center bookingor-gap-5">
                                                                                                        <div class="service-duration">
                                                                                                            <div class="bookingor-d-flex gap-1">
                                                                                                                <div class="bookingor-d-flex"><svg xmlns="http://www.w3.org/2000/svg" class="bookingor-icon-duration" viewBox="0 0 24 24" fill="currentColor">
                                                                                                                        <path d="M12 22C6.47715 22 2 17.5228 2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12C22 17.5228 17.5228 22 12 22ZM12 20C16.4183 20 20 16.4183 20 12C20 7.58172 16.4183 4 12 4C7.58172 4 4 7.58172 4 12C4 16.4183 7.58172 20 12 20ZM13 12H17V14H11V7H13V12Z"></path>
                                                                                                                    </svg></div>
                                                                                                                <div class="bookingor-f-13"><?php echo esc_html(Glue_add_on::convert_duration($value->service_duration)); ?></div>
                                                                                                            </div>
                                                                                                        </div>

                                                                                                        <div class="service-capacity ">
                                                                                                            <div class="bookingor-d-flex align-items-center">
                                                                                                                <div class="bookingor-d-flex gap-1">
                                                                                                                    <svg class="bookingor-icon-capacity" viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                                                                                                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M8 9C8 6.79086 9.79086 5 12 5C14.2091 5 16 6.79086 16 9C16 11.2091 14.2091 13 12 13C9.79086 13 8 11.2091 8 9ZM15.8243 13.6235C17.1533 12.523 18 10.8604 18 9C18 5.68629 15.3137 3 12 3C8.68629 3 6 5.68629 6 9C6 10.8604 6.84668 12.523 8.17572 13.6235C4.98421 14.7459 3 17.2474 3 20C3 20.5523 3.44772 21 4 21C4.55228 21 5 20.5523 5 20C5 17.7306 7.3553 15 12 15C16.6447 15 19 17.7306 19 20C19 20.5523 19.4477 21 20 21C20.5523 21 21 20.5523 21 20C21 17.2474 19.0158 14.7459 15.8243 13.6235Z" fill="#000000" />
                                                                                                                    </svg>
                                                                                                                </div>
                                                                                                                <div class="bookingor-f-13">
                                                                                                                    5
                                                                                                                </div>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <div class="service-price">
                                                                                                        <div class="<?php echo esc_attr(get_option('bookingor_currency_position_change')); ?> bookingor-flex">
                                                                                                            <div class="<?php echo esc_attr(get_option('bookingor_currency_position_change')); ?>">
                                                                                                                <?php echo esc_html(get_option('bookingor_settings_currency_symbol')); ?>
                                                                                                            </div>
                                                                                                            <div>15</div>
                                                                                                        </div>
                                                                                                    </div>

                                                                                                    <div class="service-location">
                                                                                                        <div class="bookingor-d-flex">
                                                                                                            <div id="bookingor-location-address-active" class="bookingor-f-13">Address</div>
                                                                                                            <div id="bookingor-location-city-active" class="bookingor-f-13">, City</div>
                                                                                                        </div>
                                                                                                    </div>

                                                                                                </div>
                                                                                            </div>
                                                                                        </li>
                                                                                        <li class="full-service-2 bookingor-full-services get_all_data select_list">
                                                                                            <div class="list-f-srvs">
                                                                                                <div class="f-service-image <?php echo esc_attr(get_option('bookingor_settings_service_images_icons')); ?>">
                                                                                                    <img class="serv-icon" src="<?php echo  esc_attr(Bookingor_Admin::$default_img); ?>" alt="" />
                                                                                                </div>
                                                                                                <div class="service-card-contents">
                                                                                                    <div class="service-heading-1">Service Dummy Name 1</div>
                                                                                                    <div class="bookingor-f-content bookingor-line-h">Service Dummy description here to show you how it works</div>
                                                                                                </div>
                                                                                                <div>
                                                                                                    <div class="bookingor-d-flex align-items-center bookingor-gap-5">

                                                                                                        <div class="service-duration">
                                                                                                            <div class="bookingor-d-flex gap-1">
                                                                                                                <div class="bookingor-d-flex"><svg xmlns="http://www.w3.org/2000/svg" class="bookingor-icon-duration" viewBox="0 0 24 24" fill="currentColor">
                                                                                                                        <path d="M12 22C6.47715 22 2 17.5228 2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12C22 17.5228 17.5228 22 12 22ZM12 20C16.4183 20 20 16.4183 20 12C20 7.58172 16.4183 4 12 4C7.58172 4 4 7.58172 4 12C4 16.4183 7.58172 20 12 20ZM13 12H17V14H11V7H13V12Z"></path>
                                                                                                                    </svg></div>
                                                                                                                <div class="bookingor-f-13"><?php echo esc_html(Glue_add_on::convert_duration($value->service_duration)); ?></div>
                                                                                                            </div>
                                                                                                        </div>

                                                                                                        <div class="service-capacity ">
                                                                                                            <div class="bookingor-d-flex align-items-center">
                                                                                                                <div class="bookingor-d-flex gap-1">
                                                                                                                    <svg class="bookingor-icon-capacity" viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                                                                                                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M8 9C8 6.79086 9.79086 5 12 5C14.2091 5 16 6.79086 16 9C16 11.2091 14.2091 13 12 13C9.79086 13 8 11.2091 8 9ZM15.8243 13.6235C17.1533 12.523 18 10.8604 18 9C18 5.68629 15.3137 3 12 3C8.68629 3 6 5.68629 6 9C6 10.8604 6.84668 12.523 8.17572 13.6235C4.98421 14.7459 3 17.2474 3 20C3 20.5523 3.44772 21 4 21C4.55228 21 5 20.5523 5 20C5 17.7306 7.3553 15 12 15C16.6447 15 19 17.7306 19 20C19 20.5523 19.4477 21 20 21C20.5523 21 21 20.5523 21 20C21 17.2474 19.0158 14.7459 15.8243 13.6235Z" fill="#000000" />
                                                                                                                    </svg>
                                                                                                                </div>
                                                                                                                <div class="bookingor-f-13">
                                                                                                                    5
                                                                                                                </div>
                                                                                                            </div>
                                                                                                        </div>

                                                                                                    </div>
                                                                                                    <div class="service-price">
                                                                                                        <div class="<?php echo esc_attr(get_option('bookingor_currency_position_change')); ?> bookingor-flex">
                                                                                                            <div class="<?php echo esc_attr(get_option('bookingor_currency_position_change')); ?>">
                                                                                                                <?php echo esc_html(get_option('bookingor_settings_currency_symbol')); ?>
                                                                                                            </div>
                                                                                                            <div>15</div>
                                                                                                        </div>
                                                                                                    </div>

                                                                                                    <div class="service-location">
                                                                                                        <div class="bookingor-d-flex">
                                                                                                            <div id="bookingor-location-address-active" class="bookingor-f-13">Address</div>
                                                                                                            <div id="bookingor-location-city-active" class="bookingor-f-13">, City</div>
                                                                                                        </div>
                                                                                                    </div>

                                                                                                </div>
                                                                                            </div>
                                                                                        </li>
                                                                                        <li class="full-service-2 bookingor-full-services get_all_data select_list">
                                                                                            <div class="list-f-srvs">
                                                                                                <div class="f-service-image <?php echo esc_attr(get_option('bookingor_settings_service_images_icons')); ?>">
                                                                                                    <img class="serv-icon" src="<?php echo  esc_attr(Bookingor_Admin::$default_img); ?>" alt="" />
                                                                                                </div>
                                                                                                <div class="service-card-contents">
                                                                                                    <div class="service-heading-1">Service Dummy Name 1</div>
                                                                                                    <div class="bookingor-f-content bookingor-line-h">Service Dummy description here to show you how it works</div>
                                                                                                </div>
                                                                                                <div>
                                                                                                    <div class="bookingor-d-flex align-items-center bookingor-gap-5">
                                                                                                        <div class="service-duration">
                                                                                                            <div class="bookingor-d-flex gap-1">
                                                                                                                <div class="bookingor-d-flex"><svg xmlns="http://www.w3.org/2000/svg" class="bookingor-icon-duration" viewBox="0 0 24 24" fill="currentColor">
                                                                                                                        <path d="M12 22C6.47715 22 2 17.5228 2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12C22 17.5228 17.5228 22 12 22ZM12 20C16.4183 20 20 16.4183 20 12C20 7.58172 16.4183 4 12 4C7.58172 4 4 7.58172 4 12C4 16.4183 7.58172 20 12 20ZM13 12H17V14H11V7H13V12Z"></path>
                                                                                                                    </svg></div>
                                                                                                                <div class="bookingor-f-13"><?php echo esc_html(Glue_add_on::convert_duration($value->service_duration)); ?></div>
                                                                                                            </div>
                                                                                                        </div>

                                                                                                        <div class="service-capacity ">
                                                                                                            <div class="bookingor-d-flex align-items-center">
                                                                                                                <div class="bookingor-d-flex gap-1">
                                                                                                                    <svg class="bookingor-icon-capacity" viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                                                                                                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M8 9C8 6.79086 9.79086 5 12 5C14.2091 5 16 6.79086 16 9C16 11.2091 14.2091 13 12 13C9.79086 13 8 11.2091 8 9ZM15.8243 13.6235C17.1533 12.523 18 10.8604 18 9C18 5.68629 15.3137 3 12 3C8.68629 3 6 5.68629 6 9C6 10.8604 6.84668 12.523 8.17572 13.6235C4.98421 14.7459 3 17.2474 3 20C3 20.5523 3.44772 21 4 21C4.55228 21 5 20.5523 5 20C5 17.7306 7.3553 15 12 15C16.6447 15 19 17.7306 19 20C19 20.5523 19.4477 21 20 21C20.5523 21 21 20.5523 21 20C21 17.2474 19.0158 14.7459 15.8243 13.6235Z" fill="#000000" />
                                                                                                                    </svg>
                                                                                                                </div>
                                                                                                                <div class="bookingor-f-13">
                                                                                                                    5
                                                                                                                </div>
                                                                                                            </div>
                                                                                                        </div>

                                                                                                    </div>
                                                                                                    <div class="service-price">
                                                                                                        <div class="<?php echo esc_attr(get_option('bookingor_currency_position_change')); ?> bookingor-flex">
                                                                                                            <div class="<?php echo esc_attr(get_option('bookingor_currency_position_change')); ?>">
                                                                                                                <?php echo esc_html(get_option('bookingor_settings_currency_symbol')); ?>
                                                                                                            </div>
                                                                                                            <div>15</div>
                                                                                                        </div>
                                                                                                    </div>

                                                                                                    <div class="service-location">
                                                                                                        <div class="bookingor-d-flex">
                                                                                                            <div id="bookingor-location-address-active" class="bookingor-f-13">Address</div>
                                                                                                            <div id="bookingor-location-city-active" class="bookingor-f-13">, City</div>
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
                                                                    <div class="main_footer main_botm bookingor-d-flex align-items-center justify-content-end">
                                                                        <div class="bookingor-flex justify-content-end">
                                                                            <button type="button" id="ctBtn" class="btn_orange bookingor-button bookingor-cont-btn"><?php echo esc_html(get_option('bookingor_settings_continue_button_text')); ?></button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            <?php } ?>
                                                        </div>
                                                        <div class="js-side-nav-container side-nav-container side-nav-visible" id="extra-show">
                                                            <div class="js-side-nav side-nav-extra">
                                                                <div id="extra-book">
                                                                    <div class="row g-0 f-height">
                                                                        <div class="bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12 main bookingor-flex flex-column j-width">
                                                                            <div class="card-body">
                                                                                <div class="main_container-extra">
                                                                                    <div>
                                                                                        <div class="bookingor-flex align-items-center justify-content-between">
                                                                                            <div id="extra-editing" class="full-head-1"><?php esc_html_e('Select ', 'bookingor'); ?><?php echo esc_html(get_option('bookingor_settings_extra_name')); ?></div>
                                                                                            <div id="extraWarning" class="select_warning bookingor-d-none align-items-center justify-content-center">
                                                                                                <span class="bookingor-flex align-items-center justify-content-center">!</span>
                                                                                                <?php esc_html_e('Must Select a Extra Item', 'bookingor'); ?>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div id="selectExtra-2" class="select-list-1">
                                                                                            <ul class="main-carousel bookingor-flex flex-wrap justify-content-between">
                                                                                                <li class="full-extra-2 bookingor-full-extras carousel-cell bookingor-flex align-items-center justify-content-between select_list">
                                                                                                    <div class="extra-card-contents">
                                                                                                        <div class="extra-quantity-numbers mb-2">
                                                                                                            <div class="extra-heading-1">Name 1</div>
                                                                                                            <div class="extra-on-check">
                                                                                                                <input type="checkbox" class="form-check-input" class="form-check-input" class="extra-services" />
                                                                                                            </div>
                                                                                                        </div>
                                                                                                        <div>Time: 20 Min</div>
                                                                                                        <div class="extra-quantity-numbers">
                                                                                                            <div>
                                                                                                                <div class="<?php echo esc_attr(get_option('bookingor_currency_position_change')); ?> bookingor-flex">
                                                                                                                    <div class="<?php echo esc_attr(get_option('bookingor_currency_position_change')); ?>">
                                                                                                                        <?php echo esc_html(get_option('bookingor_settings_currency_symbol')); ?>
                                                                                                                    </div>
                                                                                                                    <div class="sel-extra-price"><?php echo esc_html(Glue_add_on::priceDecimal($value->extra_price)); ?></div>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                            <div class="extra-max-quantity bookingor-flex">
                                                                                                                <span class="minus-counter"><svg xmlns="http://www.w3.org/2000/svg" width="92" height="92" viewBox="0 0 92 92" class="svg-minus">
                                                                                                                        <path d="M68 50.5H24c-2.5 0-4.5-2-4.5-4.5s2-4.5 4.5-4.5h44c2.5 0 4.5 2 4.5 4.5s-2 4.5-4.5 4.5z"></path>
                                                                                                                    </svg></span>
                                                                                                                <input type="number" class="extra-quantity-input" value="1" max="<?php echo esc_attr($value->extra_max_qty); ?>" />
                                                                                                                <span class="plus-counter"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="svg-plus">
                                                                                                                        <g>
                                                                                                                            <g>
                                                                                                                                <rect width="20" height="20" opacity="0" transform="rotate(180 12 12)"></rect>
                                                                                                                                <path d="M19 11h-6V5a1 1 0 0 0-2 0v6H5a1 1 0 0 0 0 2h6v6a1 1 0 0 0 2 0v-6h6a1 1 0 0 0 0-2z"></path>
                                                                                                                            </g>
                                                                                                                        </g>
                                                                                                                    </svg></span>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </li>
                                                                                            </ul>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="main_footer align-items-center justify-content-end main_botm">
                                                                                <div class="bookingor-flex justify-content-between">
                                                                                    <div id="main-back-main" class="n-extra  exttra-back"><?php esc_html_e('Skip', 'bookingor'); ?></div>
                                                                                    <button type="button" id="extra-btn-cont" class="btn_orange bookingor-button bookingor-cont-btn"><?php echo esc_html(get_option('bookingor_settings_continue_button_text')); ?></button>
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
                            <div class="tab-pane fade" id="v-pills-staff-date-time" role="tabpanel" aria-labelledby="v-pills-staff-date-time-tab">
                                <div class="row">
                                    <div class="bookingor-col-xl-3 bookingor-col-lg-4 bookingor-col-md-4 bookingor-col-sm-12 bookingor-col-12">
                                        <div class="bookingor-col-xl-12 bookingor-col-lg-12 bookingor-col-md-12 bookingor-col-sm-12 bookingor-col-12" id="staff-setting-active">
                                            <div class="main-bd">
                                                <div class="h-ct">
                                                    <div class="inte-inner-h">
                                                        <div>
                                                            <h6><?php esc_html_e('Staff', 'bookingor'); ?></h6>
                                                        </div>
                                                        <div class="staff-tier-toggle">
                                                            <label class="switch">
                                                                <input type="checkbox" class="form-check-input" class="form-check-input" name="staff_front_active" tabindex="0" value="<?php echo esc_attr(get_option('bookingor_settings_staff_active')); ?>" id="staff-active-toggle">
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
                                                            <input type="checkbox" class="form-check-input" class="form-check-input" name="settings_staff_required" tabindex="0" id="setting-staff-required" value="<?php echo esc_attr(get_option('bookingor_settings_staff_required')); ?>">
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
                                                            <input type="checkbox" class="form-check-input" class="form-check-input" name="settings_timing_required" tabindex="0" id="setting-timinig-required" value="<?php echo esc_attr(get_option('bookingor_settings_time_required')); ?>">
                                                        </div>
                                                    </div>
                                                    <div class="form-group row align-items-center mb-2 mt-2">
                                                        <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-6 bookingor-col-lg-6 bookingor-col-xl-5 pd-1">
                                                            <label class="h-l-n bookingor-f-13"><?php esc_html_e('Time Label', 'bookingor'); ?></label>
                                                        </div>
                                                        <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-6 bookingor-col-lg-6 bookingor-col-xl-7">
                                                            <input type="text" name="settings_timing_name" tabindex="0" id="setting-date-time-name" value="<?php echo esc_attr(get_option('bookingor_settings_time_name')); ?>">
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
                                                            <h6><?php esc_html_e('Capacity', 'bookingor'); ?></h6>
                                                        </div>
                                                        <div class="service-tier-toggle">
                                                            <label class="switch">
                                                                <input type="checkbox" class="form-check-input" class="form-check-input" name="settings_capacity_required" tabindex="0" value="<?php echo esc_attr(get_option('bookingor_settings_capacity_required')); ?>" id="capacity-required-active-toggle">
                                                                <span class="slider round"></span>
                                                            </label>
                                                            <span class="switch-text"><?php esc_html_e('Disabled', 'bookingor'); ?></span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="sub-main-data">
                                                    <div class="form-group row align-items-center mb-2 mt-2">
                                                        <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-6 bookingor-col-lg-6 bookingor-col-xl-5 pd-1">
                                                            <label class="h-l-n bookingor-f-13"><?php esc_html_e('People Text', 'bookingor'); ?></label>
                                                        </div>
                                                        <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-6 bookingor-col-lg-6 bookingor-col-xl-7">
                                                            <input type="text" name="settings_capacity_people_text" tabindex="0" id="setting-capacity-people-text" value="<?php echo esc_attr(get_option('bookingor_settings_capacity_people_text')); ?>">
                                                        </div>
                                                    </div>
                                                    <div class="form-group row align-items-center mb-2 mt-2">
                                                        <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-6 bookingor-col-lg-6 bookingor-col-xl-5 pd-1">
                                                            <label class="h-l-n bookingor-f-13"><?php echo esc_html(get_option('bookingor_settings_capacity_with_you_text')); ?></label>
                                                        </div>
                                                        <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-6 bookingor-col-lg-6 bookingor-col-xl-7">
                                                            <input type="text" name="settings_capacity_with_you_text" tabindex="0" id="setting-capacity-with-you-text" value="<?php echo esc_attr(get_option('bookingor_settings_capacity_with_you_text')); ?>">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="bookingor-col-9">
                                        <div class="bookingor design-1" id="bookingor-design-2">
                                            <input type="hidden" id="get-time-format" name="get_time_format" value="<?php echo esc_attr(get_option('bookingor_time_format')); ?>">
                                            <div class="bookingor-container w-100 f-h bookingor-g-0 bookingor-flex flex-column">
                                                <div id="bkinz-booking-design-2" class=" bookingor-flex flex-column h-100">
                                                    <div id="second-book" class="bookingor-ft cal-pick">
                                                        <div class="row bookingor-g-0 f-height">
                                                            <div class="bookingor-col-sm-12 bookingor-col-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-4 sidebar-1 j-width bookingor-g-0 bookingor-staff-editing">
                                                                <div class="card-body">
                                                                    <div class="sidebar_container bookingor-flex flex-column">
                                                                        <div class="select">
                                                                            <div id="employeeWarning" class="select_warning bookingor-d-none align-items-center justify-content-center">
                                                                                <span class="bookingor-flex align-items-center justify-content-center">!</span>
                                                                                <?php esc_html_e('Must Select a employee', 'bookingor'); ?>
                                                                            </div>
                                                                            <div class="bookingor-flex align-items-center justify-content-between">
                                                                                <div id="bookingor-staff-editing" class="full-head-1"><?php echo esc_html(get_option('bookingor_settings_staff_name')); ?></div>
                                                                            </div>
                                                                            <div id="selectListEmployee-1" class="select-list-1">
                                                                                <ul class="bookingor-flex emp-g flex-wrap gap-x-10">

                                                                                    <li data-select="select-shop" class="shop-list-1 select_list no-shadow get_all_data">
                                                                                        <div class="bookingor-flex align-items-center">
                                                                                            <i class="fas fa-check-circle"></i>
                                                                                            <div class="right bookingor-flex justify-content-start flex-row">
                                                                                                <div class="bookingor-user-avatar">


                                                                                                    <img class="memeber-ava" src="" data-avatar="Staff Nname" alt="" />

                                                                                                </div>
                                                                                                <div class="staff-data">
                                                                                                    <div class="staff-name">
                                                                                                        Staff Name</div>
                                                                                                    <div class="staff-de">
                                                                                                        <div class="staff-cl">
                                                                                                            <i class="bx bx-phone-call"></i>
                                                                                                            <span class="staff-cl">555 555 222</span>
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
                                                                </div>
                                                            </div>

                                                            <div id="bookingor-ser" class="bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-8 bookingor-g-0 flex-column bookingor-d-flex j-width">
                                                                <div class="card-body">
                                                                    <div id="people-n-custom-duration" class="pd-serv-header ">
                                                                        <div id="max-capacity-show" class="bookingor-d-flex bookingor-gap-10 align-items-center bookingor-col-12">
                                                                            <div id="bookingor-bring-people-all">
                                                                                <label class="form-label" id="bring-with-text" for="people-with-you"><?php echo esc_html(get_option('bookingor_settings_capacity_with_you_text')); ?></label>
                                                                            </div>
                                                                            <div class="bookingor-col-5">
                                                                                <select class="form-select" id="people-with-you">
                                                                                    <option value="">1 <?php echo esc_html(get_option('bookingor_settings_capacity_people_text')); ?></option>
                                                                                    <option value="">2 <?php echo esc_html(get_option('bookingor_settings_capacity_people_text')); ?></option>
                                                                                    <option value="">3 <?php echo esc_html(get_option('bookingor_settings_capacity_people_text')); ?></option>
                                                                                </select>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row bookingor-g-0  bookingor-g-0 tp-pd-oly">
                                                                        <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-8 bookingor-flex flex-column lf-rt-pd">
                                                                            <div class="card-body">
                                                                                <div class="bookingor-flex flex-column">
                                                                                    <div class="select">
                                                                                        <div id="calendar-full"></div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4 bookingor-col-lg-4  bookingor-flex flex-column bookingor-g-0" id="time-slot-sw">
                                                                            <div class="card-body">
                                                                                <div id="main-time-container">
                                                                                    <div class="select">
                                                                                        <div id="picktimeWarning" class="select_warning bookingor-d-none align-items-center justify-content-center">
                                                                                            <span class="bookingor-flex align-items-center justify-content-center">!</span>
                                                                                            <?php esc_html_e('Must Select a Time', 'bookingor'); ?>
                                                                                        </div>
                                                                                        <div class="respon-padd bookingor-flex align-items-center justify-content-between">
                                                                                            <div id="pick-time-editing" class="full-head-1"><?php echo esc_html(get_option('bookingor_settings_time_name')); ?></div>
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
                                                                        <button type="button" id="second-b-back" class="bookingor-btn_back bookingor-button"><?php echo  esc_html(get_option('bookingor_settings_back_button_text')); ?></button>
                                                                    </div>
                                                                    <div class="bookingor-flex justify-content-end" id="check-repeat">
                                                                        <button type="button" id="book-ready-design-2" class="btn_orange bookingor-button ready-b bookingor-cont-btn"><?php esc_html_e('Book', 'bookingor'); ?></button>
                                                                        <?php if (is_plugin_active('bookingor-recurring-appointment/bookingor-recurring-appointment.php')) { ?>
                                                                            <button type="button" id="repeat-cont" class="btn_orange bookingor-button ready-b bookingor-cont-btn"><?php echo esc_html(get_option('bookingor_settings_continue_button_text')); ?></button>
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
                            </div>
                            <?php if (is_plugin_active('bookingor-recurring-appointment/bookingor-recurring-appointment.php')) {
                                require_once wp_normalize_path(WP_PLUGIN_DIR . '/bookingor-recurring-appointment/app/Backend/View/Recurring/Editor/recurring-live-editor.php');
                            } ?>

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
                                                        <input type="checkbox" class="form-check-input" class="form-check-input" name="settings_customer_details_required" tabindex="0" id="setting-customer-required" value="<?php echo esc_attr(get_option('bookingor_settings_customer_details_required')); ?>">
                                                    </div>
                                                </div>
                                                <div class="form-group row align-items-center mb-2 mt-2">
                                                    <div class="bookingor-col-12 bookingor-col-sm-10 bookingor-col-md-10 bookingor-col-lg-10 bookingor-col-xl-10 pd-1">
                                                        <label class="h-l-n bookingor-f-13"><?php esc_html_e('Hide Cart Details', 'bookingor'); ?></label>
                                                    </div>
                                                    <div class="bookingor-col-12 bookingor-col-sm-2 bookingor-col-md-2 bookingor-col-lg-2 bookingor-col-xl-2 bookingor-g-0">
                                                        <input type="checkbox" class="form-check-input" class="form-check-input" name="settings_cart_information_required" tabindex="0" id="setting-cart-details-required" value="<?php echo esc_attr(get_option('bookingor_settings_cart_information_required')); ?>">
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
                                                        <input type="checkbox" class="form-check-input" class="form-check-input" name="settings_customer_first_name_active" tabindex="0" id="setting-customer-first-name-required" value="<?php echo esc_attr(get_option('bookingor_settings_customer_first_name_active')); ?>">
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
                                                        <input type="checkbox" class="form-check-input" class="form-check-input" name="settings_customer_last_name_active" tabindex="0" id="setting-customer-last-name-required" value="<?php echo esc_attr(get_option('bookingor_settings_customer_last_name_active')); ?>">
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
                                                        <input type="checkbox" class="form-check-input" class="form-check-input" name="settings_customer_phone_active" tabindex="0" id="setting-customer-phone-required" value="<?php echo esc_attr(get_option('bookingor_settings_customer_phone_active')); ?>">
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
                                                        <input type="checkbox" class="form-check-input" class="form-check-input" name="settings_customer_email_active" tabindex="0" id="setting-customer-email-required" value="<?php echo esc_attr(get_option('bookingor_settings_customer_email_active')); ?>">
                                                    </div>
                                                </div>
                                                <div class="form-group row align-items-center">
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
                                                                                <label id="customer-label-edit-first-name" class="form-label bk-front-lbl bookingor-f-14"><?php echo esc_html(get_option('bookingor_settings_customer_first_name_label')); ?></label>
                                                                                <input type="text" class="form-control" name="customer_first_name" id="customer-first-name" placeholder="First Name" value="" />
                                                                                <span class="cs-vali"></span>
                                                                            </div>
                                                                            <div id="customer-edit-last-name" class="bookingor-col-sm-6 bookingor-col-md-6 bookingor-col-xl-6 bookingor-col-12 mb-3 customer-edit-last-name">
                                                                                <label id="customer-label-edit-last-name" for="customer-last-name" class="form-label bk-front-lbl bookingor-f-14"><?php echo esc_html(get_option('bookingor_settings_customer_last_name_label')); ?></label>
                                                                                <input type="text" class="form-control" name="customer_last_name" id="customer-last-name" placeholder="Last Name" value="" />
                                                                                <span class="cs-vali"></span>
                                                                            </div>
                                                                            <div id="customer-edit-email" class="bookingor-col-12 mb-3 customer-edit-email">
                                                                                <label id="customer-label-edit-email" for="customer-email-address" class="form-label bk-front-lbl bookingor-f-14"><?php echo esc_html(get_option('bookingor_settings_customer_email_label')); ?></label>
                                                                                <input type="email" class="form-control" name="customer_email_address" id="customer-email-address" placeholder="you@your.com" value="" />
                                                                                <span class="cs-vali"></span>
                                                                            </div>
                                                                            <div id="customer-edit-phone" class="bookingor-col-12 customer-edit-phone">
                                                                                <div>
                                                                                    <label id="customer-label-edit-phone" class="form-label bk-front-lbl bookingor-f-14"><?php echo esc_html(get_option('bookingor_settings_customer_phone_label')); ?></label>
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
                                                                                        <div id="customer-get-service-image"></div>
                                                                                        <div>
                                                                                            <div id="customer-sel-service" class="customer-selected-details csd"></div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <?php if (get_option('bookingor_settings_staff_active') === 'on') { ?>
                                                                                    <div class="c-h" id="cs-selected-employee">
                                                                                        <label id="cart-editing-staff-name" class="checkout-lbl-fw"><?php echo esc_html(get_option('bookingor_settings_staff_name')); ?></label>
                                                                                        <div class="csd" id="customer-sel-employee"><?php esc_html_e('Jhon Doe', 'bookingor'); ?></div>
                                                                                    </div>
                                                                                <?php }
                                                                                if (get_option('bookingor_settings_location_active') === 'on') { ?>
                                                                                    <div class="c-h" id="cs-selected-location">
                                                                                        <label id="cart-editing-location-name" class="checkout-lbl-fw"><?php echo esc_html(get_option('bookingor_settings_location_name')); ?></label>
                                                                                        <div class="csd" id="customer-sel-location"><?php esc_html_e('New York', 'bookingor'); ?></div>
                                                                                    </div>
                                                                                <?php } ?>
                                                                                <div class="c-h" id="cs-selected-date">
                                                                                    <label class="checkout-lbl-fw"><?php esc_html_e('Date:', 'bookingor'); ?></label>
                                                                                    <div id="customer-sel-date"></div>
                                                                                </div>
                                                                                <div class="c-h" id="cs-selected-time">
                                                                                    <label id="cart-editing-time-name" class="checkout-lbl-fw"><?php echo esc_html(get_option('bookingor_settings_time_name')); ?></label>
                                                                                    <div id="customer-sel-time">01:00 PM</div>
                                                                                </div>
                                                                                <div class="c-h" id="cs-selected-service">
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
                                                                                <?php if (get_option('bookingor_settings_extra_active') === 'on') { ?>
                                                                                    <div class="pt-1" id="shw-extra-in-customer">
                                                                                        <div class="c-h-e ckt-pt-1" id="cs-selected-extra">
                                                                                            <div class="checkout-lbl-fw ">
                                                                                                <label class="checkout-lbl-fw"><?php echo esc_html(get_option('bookingor_settings_extra_name')); ?></label>
                                                                                            </div>
                                                                                            <div id="customer-add-extra-details"></div>
                                                                                        </div>
                                                                                    </div>
                                                                                <?php } ?>
                                                                                <div class="c-h" id="shw-selected-recurring"></div>
                                                                            </div>
                                                                            <div class="pt-2 ckt-pt-1">
                                                                                <div class="mb-2">
                                                                                    <div class="mt bookingor-flex mb-3">
                                                                                        <input type="text" name="customer_coupans" class="form-control customer-coupan" placeholder="Coupon Code" />
                                                                                        <button type="button" class="btn-coupon"><?php esc_html_e('ADD', 'bookingor'); ?></button>
                                                                                    </div>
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
                                    <div class="bookingor-col-xl-3 bookingor-col-lg-4 bookingor-col-md-4 bookingor-col-sm-12 bookingor-col-12" id="customer-payment-active">
                                        <div class="main-bd">
                                            <div class="h-ct">
                                                <div class="inte-inner-h">
                                                    <div>
                                                        <h6><?php esc_html_e('Customer Payment', 'bookingor'); ?></h6>
                                                    </div>
                                                    <div class="service-tier-toggle">
                                                        <label class="switch">
                                                            <input type="checkbox" class="form-check-input" class="form-check-input" name="customer_payment_front_active" tabindex="0" value="<?php echo esc_attr(get_option('bookingor_settings_customer_payment_active')); ?>" id="payment-active-toggle">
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
                                                        <input type="checkbox" class="form-check-input" class="form-check-input" name="settings_customer_payment_required" tabindex="0" id="setting-customer-payment-required" value="<?php echo esc_attr(get_option('bookingor_settings_customer_payment_required')); ?>">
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
                                                        <input type="checkbox" class="form-check-input" class="form-check-input" name="settings_cart_information_payment_required" tabindex="0" id="setting-cart-details-payment-required" value="<?php echo esc_attr(get_option('bookingor_settings_cart_payment_information_required')); ?>">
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
                                                                                <div class="d-c-icon"><img src="<?php echo esc_attr(plugin_dir_url(dirname(dirname(__FILE__))) . '/assets/images/icons8-wallet-32.png'); ?>" alt="" /></div>
                                                                                <label id="on-visit-name"><?php echo esc_html(get_option('bookingor_settings_pay_on_visit_name')); ?></label>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <?php if (is_plugin_active('bookingor-paypal-addon/bookingor-paypal-addon.php')) { ?>
                                                                        <div id="paypal-is-active" class="mb-4">
                                                                            <div class="cont-rd">
                                                                                <input type="radio" id="paypal" name="customer_pay" value="paypal" />
                                                                                <span class="checkmark-1"></span>
                                                                                <div class="t-ic">
                                                                                    <div class="d-c-icon"><img src="<?php echo esc_url(plugin_dir_url(dirname(dirname(__FILE__))) . './../assets/images/paypal.png'); ?>" alt="" /></div>
                                                                                    <div><?php esc_html_e('payPal', 'bookingor'); ?></div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    <?php } ?>
                                                                    <?php
                                                                    if (is_plugin_active('bookingor-stripe-addon/bookingor-stripe-addon.php')) {
                                                                        require_once wp_normalize_path(WP_PLUGIN_DIR . '/bookingor-stripe-addon/app/Frontend/View/Templates/Stripe/stripe-payment.php'); ?>
                                                                    <?php
                                                                    } ?>
                                                                    <div class="cs-pay-valid"></div>
                                                                </div>
                                                                <div class="mbg" id="customer-pay-details">

                                                                    <div id="get-customer-cpy" class="mbg g-0">
                                                                        <div class="main-sl">
                                                                            <div class="mb-1 g-0">
                                                                                <div>
                                                                                    <div id="cs-get-service-n-img">
                                                                                        <div id="customer-get-service-image"></div>
                                                                                        <div>
                                                                                            <div id="customer-sel-service" class="customer-selected-details csd"></div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <?php if (get_option('bookingor_settings_staff_active') === 'on') { ?>
                                                                                    <div class="c-h" id="cs-selected-employee">
                                                                                        <label class="checkout-lbl-fw"><?php echo esc_html(get_option('bookingor_settings_staff_name')); ?></label>
                                                                                        <div class="csd" id="customer-sel-employee"><?php esc_html_e('Jhon Doe', 'bookingor'); ?></div>
                                                                                    </div>
                                                                                <?php }
                                                                                if (get_option('bookingor_settings_location_active') === 'on') { ?>
                                                                                    <div class="c-h" id="cs-selected-location">
                                                                                        <label class="checkout-lbl-fw"><?php echo esc_html(get_option('bookingor_settings_location_name')); ?></label>
                                                                                        <div class="csd" id="customer-sel-location"><?php esc_html_e('New York', 'bookingor'); ?></div>
                                                                                    </div>
                                                                                <?php } ?>
                                                                                <div class="c-h" id="cs-selected-date">
                                                                                    <label class="checkout-lbl-fw"><?php esc_html_e('Date:', 'bookingor'); ?></label>
                                                                                    <div id="customer-sel-date"></div>
                                                                                </div>
                                                                                <div class="c-h" id="cs-selected-time">
                                                                                    <label class="checkout-lbl-fw"><?php echo esc_html(get_option('bookingor_settings_time_name')); ?></label>
                                                                                    <div id="customer-sel-time">01:00 PM</div>
                                                                                </div>
                                                                                <div class="c-h" id="cs-selected-service">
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
                                                                                <?php if (get_option('bookingor_settings_extra_active') === 'on') { ?>
                                                                                    <div class="pt-1" id="shw-extra-in-customer">
                                                                                        <div class="c-h-e ckt-pt-1" id="cs-selected-extra">
                                                                                            <div class="checkout-lbl-fw ">
                                                                                                <label class="checkout-lbl-fw"><?php echo esc_html(get_option('bookingor_settings_extra_name')); ?></label>
                                                                                            </div>
                                                                                            <div id="customer-add-extra-details"></div>
                                                                                        </div>
                                                                                    </div>
                                                                                <?php } ?>
                                                                                <div class="c-h" id="shw-selected-recurring"></div>
                                                                            </div>
                                                                            <div class="pt-2 ckt-pt-1">
                                                                                <div class="mb-2">
                                                                                    <div class="mt bookingor-flex mb-3">
                                                                                        <input type="text" name="customer_coupans" class="form-control customer-coupan" placeholder="Coupon Code" />
                                                                                        <button type="button" class="btn-coupon"><?php esc_html_e('ADD', 'bookingor'); ?></button>
                                                                                    </div>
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
                                    <div class="bookingor-col-xl-3 bookingor-col-lg-4 bookingor-col-md-4 bookingor-col-sm-12 bookingor-col-12">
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
                                                            <input type="checkbox" class="form-check-input" class="form-check-input" name="settings_final_page_cart_required" tabindex="0" id="setting-fina-page-cart-required" value="<?php echo esc_attr(get_option('bookingor_settings_final_page_cart_required')); ?>">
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
                                                                    <div id="bookingor-thank-you-text"><?php echo esc_html(get_option('bookingor_settings_booking_thank_you_text')); ?></div>
                                                                    <h2 id="bookingor-front-confirm-text"><?php echo esc_html(get_option('bookingor_settings_booking_confirm_text')); ?></h2>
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

                        <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12 bookingor-col-xxl-2">
                            <div class="align-items-start">
                                <div class="nav flex-column nav-pills me-3" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                                    <button class="nav-link active" id="pills-colors-n-fonts" data-bs-toggle="pill" data-bs-target="#pills-colors-n-fonts" type="button" role="tab" aria-controls="pills-colors-n-fonts" aria-selected="true">Color Scheme & Fonts</button>
                                    <button class="nav-link" id="v-pills-category-services-tab" data-bs-toggle="pill" data-bs-target="#v-pills-category-services" type="button" role="tab" aria-controls="v-pills-category-services" aria-selected="true">Category and Services</button>
                                    <button class="nav-link" id="v-pills-extras-tab" data-bs-toggle="pill" data-bs-target="#v-pills-extras" type="button" role="tab" aria-controls="v-pills-extras" aria-selected="false">Extra</button>
                                    <button class="nav-link" id="v-pills-staff-date-time-tab" data-bs-toggle="pill" data-bs-target="#v-pills-staff-date-time" type="button" role="tab" aria-controls="v-pills-staff-date-time" aria-selected="false">Staff with Date & Time</button>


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