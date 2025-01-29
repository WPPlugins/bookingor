<?php
// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) exit; ?>
<div class="wrap bookingor">
  <form id="bp-add-staff">
    <div class="main">
      <div class="row justify-content-between mb-3 align-items-center">
        <div class="bookingor-m-0 up-heading bookingor-col-xl-8 p-r"><?php esc_html_e("Add Staff", "bookingor"); ?></div>
        <div class="bookingor-col-md-12 bookingor-col-12 bookingor-col-xl-4">
          <div class="main-top-content bookingor-flex justify-content-end">
            <div class="right btn-top">
              <input type="hidden" name="status" id="staff-status" value="0" />
              <button type="submit" class="status main-top-buttons btn_blue ml-2"><?php esc_html_e("Publish", "bookingor"); ?></button>
            </div>
          </div>
        </div>
      </div>
      <div class="main-content row">
        <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-2 left-f mb-2">
          <ul class="nav nav-pills bookingor-flex" id="myTab" role="tablist" aria-orientation="vertical">
            <li class="nav-item" role="presentation">
              <a class="nav-link active" id="basic-tab" data-bs-toggle="pill" href="#basic" role="tab" aria-controls="basic" aria-selected="true"><?php esc_html_e("Basic Detail", "bookingor"); ?></a>
            </li>
            <li class="nav-item" role="presentation">
              <a class="nav-link" id="weekly-time-tab" data-bs-toggle="pill" href="#weekly-time" role="tab" aria-controls="weekly-time" aria-selected="false"><?php esc_html_e("Working Hours", "bookingor"); ?></a>
            </li>
            <li class="nav-item" role="presentation">
              <a class="nav-link" id="special-day-tab" data-bs-toggle="pill" href="#special-day" role="tab" aria-controls="special-day" aria-selected="false"><?php esc_html_e("Special Days", "bookingor"); ?></a>
            </li>
            <li class="nav-item" role="presentation">
              <a class="nav-link" id="add-holiday-tab" data-bs-toggle="pill" href="#add-holiday" role="tab" aria-controls="add-holiday" aria-selected="false"><?php esc_html_e("Holidays", "bookingor"); ?></a>
            </li>
          </ul>
        </div>
        <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-10">
          <div class="tab-content">
            <div class="tab-pane active" id="basic" role="tabpanel" aria-labelledby="basic-tab">
              <div class="card bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12">
                <div class="card-header mt-0 p-4">
                  <h3><?php esc_html_e("Add Staff", "bookingor"); ?></h3>
                </div>
                <div class="card-body">
                  <div class="row">
                    <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-6">
                      <div class="form-group row align-items-center mb-3">
                        <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-4 pd-1">
                          <label class="h-l-n"><?php esc_html_e("Staff First Name", "bookingor"); ?></label>
                        </div>
                        <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-8 bookingor-col-xl-7">
                          <input type="text" name="staff_first_name" class="form-control align-self-start" id="staff-first-name" placeholder="First Name Staff" required />
                        </div>
                      </div>
                      <div class="form-group row align-items-center mb-3">
                        <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-4 pd-1">
                          <label class="h-l-n"><?php esc_html_e("Staff Last Name", "bookingor"); ?></label>
                        </div>
                        <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-8 bookingor-col-xl-7">
                          <input type="text" name="staff_last_name" class="form-control align-self-start" id="staff-last-name" placeholder="Last Name Staff" required />
                        </div>
                      </div>
                      <div class="form-group row align-items-center mb-3">
                        <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-4 pd-1">
                          <label class="h-l-n"><?php esc_html_e("Phone", "bookingor"); ?></label>
                        </div>
                        <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-8 bookingor-col-xl-7">
                          <input type="text" name="staff_phone" class="form-control align-self-start" id="staff-phone" placeholder="+00 000 000" />
                        </div>
                      </div>
                      <div class="form-group row align-items-center mb-3 ">
                        <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-4 pd-1">
                          <label class="h-l-n"><?php esc_html_e("Email", "bookingor"); ?></label>
                        </div>
                        <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-8 bookingor-col-xl-7">
                          <input type="email" name="staff_email" class="form-control align-self-start" id="staff-email" placeholder="me@gmail.com" required />
                        </div>
                      </div>
                      <div class="form-group row align-items-top mb-4">
                        <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-4 pd-1">
                          <label class="h-l-n"><?php esc_html_e("Assign Service", "bookingor"); ?></label>
                        </div>
                        <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-8 bookingor-col-xl-7">
                          <div class="form-control-select">
                            <select class="form-control staff-assign-data" name="assign_services_in_staff[]" id="staff-get-service" multiple>
                              <?php foreach (
                                BK_NGOR_serviceController::bp_view_service() as $key =>
                                $value
                              ) { ?>
                                <option data-service-id="<?php echo esc_attr($value->service_id); ?>"><?php echo esc_html($value->service_name); ?></option>
                              <?php }
                              ?>
                            </select>
                          </div>
                        </div>
                      </div>
                      <div class="form-group row align-items-top mb-4">
                        <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-4 pd-1">
                          <label class="h-l-n"><?php esc_html_e("Location", "bookingor"); ?></label>
                        </div>
                        <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-8 bookingor-col-xl-7">
                          <div class="form-control-select">
                            <select class="form-control staff-location-data" name="assign_locations_in_staff[]" id="staff-get-location">
                              <?php foreach (
                                BK_NGOR_locationController::bp_get_location_view() as $key =>
                                $value
                              ) { ?>
                                <option data-location-id="<?php echo esc_attr($value->location_id); ?>"><?php echo esc_html($value->location_address); ?></option>
                              <?php }
                              ?>
                            </select>
                          </div>
                        </div>
                      </div>
                      <div class="form-group row align-items-center mb-4 bookingor-required-license">
                        <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-4 pd-1">
                          <label class="h-l-n"><?php esc_html_e("Wordpress Login:", "bookingor"); ?></label>
                        </div>
                        <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-8 bookingor-col-xl-7 bookingor-flex align-items-center">
                          <div >
                            <label class="switch">
                              <input type="checkbox" name="bp_new_user_create" tabindex="0" id="wp-user-create" />
                              <span class="slider round"></span>
                            </label>
                          </div>
                          <div>
                            <span class="switch-text"><?php esc_html_e("OFF", "bookingor"); ?></span>
                          </div>
                        </div>
                      </div>

                    </div>
                    <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-6">
                      <div class="form-group bookingor-column align-items-center">
                        <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-12">
                          <label class="h-l-n"><?php esc_html_e("Add Staff Image", "bookingor"); ?></label>
                        </div>
                        <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12">
                          <div class="bookingor-c-set">
                          <div class="bookingor-circle">
                              <img id="bkinz-service-icon-add" class="bp-icons del-icon" src="<?php echo esc_attr(Bookingor_Admin::$default_img ? Bookingor_Admin::$default_img :  wp_get_attachment_url($value->service_icon)); ?>" alt="" />
                              <input type="hidden" name="staff_image" id="staff-image-id" class="check_validation" value="" />
                            </div>
                            <div class="p-image">
                              <button type="button" class="bookingor-btn bookingor-btn-primary" id="staff-image"><?php esc_html_e("Upload", "bookingor"); ?></button>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="form-group row align-items-center mb-3 mt-3 bookingor-required-license">
                        <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4 bookingor-col-lg-3 bookingor-col-xl-3 pd-1">
                          <label class="h-l-n"><?php esc_html_e("Tag Line", "bookingor"); ?></label>
                        </div>
                        <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-9 bookingor-col-xl-9">
                          <input type="text" name="staff_tag_line" class="form-control align-self-start" id="staff-tag-line" placeholder="Software Developer , Doctor , Staff" />
                        </div>
                      </div>
                      <div class="form-group row align-items-center mb-3 bookingor-required-license">
                        <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4 bookingor-col-lg-3 bookingor-col-xl-3 pd-1">
                          <label class="h-l-n"><?php esc_html_e("About", "bookingor"); ?></label>
                        </div>
                        <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-9 bookingor-col-xl-9">
                          <textarea name="bookingor_staff_about" class="from-control w-100"></textarea>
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
                  <h3><?php esc_html_e("Working Hour Schedule", "bookingor"); ?></h3>
                </div>
                <div>
                  <div class="wek-sh">
                    <div class="row bookingor-required-license">
                      <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12 set-p">
                        <div class="row">
                          <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-2 g-0">
                            <label class="h-l-n"><?php esc_html_e("Monday", "bookingor"); ?></label>
                          </div>
                          <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-9 bookingor-col-xl-7 staff-week-day" data-day="Monday">
                            <div class="myday align-items-center g-0">
                              <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12">
                                <div class="bookingor-flex">
                                  <div class="wkly-time">
                                    <input class="form-control time day-start" value="09:00" type="text" />
                                  </div>
                                  <span class="time-space">—</span>
                                  <div class="wkly-time">
                                    <input class="form-control time day-end" value="17:00" type="text" />
                                  </div>
                                </div>
                              </div>
                              <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12 bookingor-flex">
                                <div class="row">
                                  <div class="bookingor-col-12 g-0">
                                    <div class="bk-pd">
                                      <a class="adding-b break-time" name="monday_add_break">+ <?php esc_html_e("Add Break Time", "bookingor"); ?></a>
                                    </div>
                                  </div>
                                  <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12 pr-1">
                                    <div class="insert-break bookingor-gap-5"></div>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                          <div class="bookingor-col-4 bookingor-col-sm-3 bookingor-col-md-3 bookingor-col-lg-3 bookingor-col-xl-3 pd-tb-1 bookingor-flex">
                            <div >
                              <label class="switch">
                                <input type="checkbox" name="staff_off_day" tabindex="0" class="removeDay on-days" value="0" />
                                <span class="slider round"></span>
                              </label>
                            </div>
                            <div class="switch-txt">
                              <span class="switch-text"><?php esc_html_e("Available", "bookingor"); ?></span>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12 set-p">
                        <div class="row">
                          <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-2 g-0">
                            <label class="h-l-n"><?php esc_html_e("Tuesday", "bookingor"); ?></label>
                          </div>
                          <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-9 bookingor-col-xl-7 staff-week-day" data-day="tuesday">
                            <div class="myday align-items-center g-0">
                              <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12">
                                <div class="bookingor-flex">
                                  <div class="wkly-time">
                                    <input class="form-control time day-start" value="09:00" type="text" />
                                  </div>
                                  <span class="time-space">—</span>
                                  <div class="wkly-time">
                                    <input class="form-control time day-end" value="17:00" type="text" />
                                  </div>
                                </div>
                              </div>
                              <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12 bookingor-flex">
                                <div class="row">
                                  <div class="bookingor-col-12 g-0">
                                    <div class="bk-pd">
                                      <a class="adding-b break-time" name="tues_add_break">+ <?php esc_html_e("Add Break Time", "bookingor"); ?></a>
                                    </div>
                                  </div>
                                  <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12 pr-1">
                                    <div class="insert-break bookingor-gap-5"></div>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                          <div class="bookingor-col-4 bookingor-col-sm-3 bookingor-col-md-3 bookingor-col-lg-3 bookingor-col-xl-3 pd-tb-1 bookingor-flex">
                            <div >
                              <label class="switch">
                                <input type="checkbox" name="staff_off_day" tabindex="0" class="removeDay on-days" value="0" />
                                <span class="slider round"></span>
                              </label>
                            </div>
                            <div class="switch-txt">
                              <span class="switch-text"><?php esc_html_e("Available", "bookingor"); ?></span>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12 set-p">
                        <div class="row">
                          <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-2 g-0">
                            <label class="h-l-n"><?php esc_html_e("Wednesday", "bookingor"); ?></label>
                          </div>
                          <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-9 bookingor-col-xl-7 staff-week-day" data-day="wednesday">
                            <div class="myday align-items-center g-0">
                              <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12">
                                <div class="bookingor-flex">
                                  <div class="wkly-time">
                                    <input class="form-control time day-start" value="09:00" type="text" />
                                  </div>
                                  <span class="time-space">—</span>
                                  <div class="wkly-time">
                                    <input class="form-control time day-end" value="17:00" type="text" />
                                  </div>
                                </div>
                              </div>
                              <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12 bookingor-flex">
                                <div class="row">
                                  <div class="bookingor-col-12 g-0">
                                    <div class="bk-pd">
                                      <a class="adding-b break-time" name="wed_add_break">+ <?php esc_html_e("Add Break Time", "bookingor"); ?></a>
                                    </div>
                                  </div>
                                  <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12 pr-1">
                                    <div class="insert-break bookingor-gap-5"></div>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                          <div class="bookingor-col-4 bookingor-col-sm-3 bookingor-col-md-3 bookingor-col-lg-3 bookingor-col-xl-3 pd-tb-1 bookingor-flex">
                            <div >
                              <label class="switch">
                                <input type="checkbox" name="staff_off_day" tabindex="0" class="removeDay on-days" value="0" />
                                <span class="slider round"></span>
                              </label>
                            </div>
                            <div class="switch-txt">
                              <span class="switch-text"><?php esc_html_e("Available", "bookingor"); ?></span>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12 set-p">
                        <div class="row">
                          <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-2 g-0">
                            <label class="h-l-n"><?php esc_html_e("Thursday", "bookingor"); ?></label>
                          </div>
                          <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-9 bookingor-col-xl-7 staff-week-day" data-day="thursday">
                            <div class="myday align-items-center g-0">
                              <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12">
                                <div class="bookingor-flex">
                                  <div class="wkly-time">
                                    <input class="form-control time day-start" value="09:00" type="text" />
                                  </div>
                                  <span class="time-space">—</span>
                                  <div class="wkly-time">
                                    <input class="form-control time day-end" value="17:00" type="text" />
                                  </div>
                                </div>
                              </div>
                              <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12 bookingor-flex">
                                <div class="row">
                                  <div class="bookingor-col-12 g-0">
                                    <div class="bk-pd">
                                      <a class="adding-b break-time" name="monday_add_break">+ <?php esc_html_e("Add Break Time", "bookingor"); ?></a>
                                    </div>
                                  </div>
                                  <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12 pr-1">
                                    <div class="insert-break bookingor-gap-5"></div>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                          <div class="bookingor-col-4 bookingor-col-sm-3 bookingor-col-md-3 bookingor-col-lg-3 bookingor-col-xl-3 pd-tb-1 bookingor-flex">
                            <div >
                              <label class="switch">
                                <input type="checkbox" name="staff_off_day" tabindex="0" class="removeDay on-days" value="0" />
                                <span class="slider round"></span>
                              </label>
                            </div>
                            <div class="switch-txt">
                              <span class="switch-text"><?php esc_html_e("Available", "bookingor"); ?></span>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12 set-p">
                        <div class="row">
                          <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-2 g-0">
                            <label class="h-l-n"><?php esc_html_e("Friday", "bookingor"); ?></label>
                          </div>
                          <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-9 bookingor-col-xl-7 staff-week-day" data-day="friday">
                            <div class="myday align-items-center g-0">
                              <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12">
                                <div class="bookingor-flex">
                                  <div class="wkly-time">
                                    <input class="form-control time day-start" value="09:00" type="text" />
                                  </div>
                                  <span class="time-space">—</span>
                                  <div class="wkly-time">
                                    <input class="form-control time day-end" value="17:00" type="text" />
                                  </div>
                                </div>
                              </div>
                              <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12 bookingor-flex">
                                <div class="row">
                                  <div class="bookingor-col-12 g-0">
                                    <div class="bk-pd">
                                      <a class="adding-b break-time" name="monday_add_break">+ <?php esc_html_e("Add Break Time", "bookingor"); ?></a>
                                    </div>
                                  </div>
                                  <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12 pr-1">
                                    <div class="insert-break bookingor-gap-5"></div>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                          <div class="bookingor-col-4 bookingor-col-sm-3 bookingor-col-md-3 bookingor-col-lg-3 bookingor-col-xl-3 pd-tb-1 bookingor-flex">
                            <div >
                              <label class="switch">
                                <input type="checkbox" name="staff_off_day" tabindex="0" class="removeDay on-days" value="0" />
                                <span class="slider round"></span>
                              </label>
                            </div>
                            <div class="switch-txt">
                              <span class="switch-text"><?php esc_html_e("Available", "bookingor"); ?></span>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12 set-p">
                        <div class="row">
                          <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-2 g-0">
                            <label class="h-l-n"><?php esc_html_e("Saturday", "bookingor"); ?></label>
                          </div>
                          <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-9 bookingor-col-xl-7 staff-week-day" data-day="saturday">
                            <div class="myday align-items-center g-0">
                              <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12">
                                <div class="bookingor-flex">
                                  <div class="wkly-time">
                                    <input class="form-control time day-start" value="09:00" type="text" />
                                  </div>
                                  <span class="time-space">—</span>
                                  <div class="wkly-time">
                                    <input class="form-control time day-end" value="17:00" type="text" />
                                  </div>
                                </div>
                              </div>
                              <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12 bookingor-flex">
                                <div class="row">
                                  <div class="bookingor-col-12 g-0">
                                    <div class="bk-pd">
                                      <a class="adding-b break-time" name="monday_add_break">+ <?php esc_html_e("Add Break Time", "bookingor"); ?></a>
                                    </div>
                                  </div>
                                  <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12 pr-1">
                                    <div class="insert-break bookingor-gap-5"></div>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                          <div class="bookingor-col-4 bookingor-col-sm-3 bookingor-col-md-3 bookingor-col-lg-3 bookingor-col-xl-3 pd-tb-1 bookingor-flex">
                            <div >
                              <label class="switch">
                                <input type="checkbox" name="staff_off_day" tabindex="0" class="removeDay on-days" value="0" />
                                <span class="slider round"></span>
                              </label>
                            </div>
                            <div class="switch-txt">
                              <span class="switch-text"><?php esc_html_e("Available", "bookingor"); ?></span>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12 set-p">
                        <div class="row">
                          <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-2 g-0">
                            <label class="h-l-n"><?php esc_html_e("Sunday", "bookingor"); ?></label>
                          </div>
                          <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-9 bookingor-col-xl-7 staff-week-day" data-day="sunday">
                            <div class="myday sun align-items-center g-0 row">
                              <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12">
                                <div class="bookingor-flex">
                                  <div class="wkly-time">
                                    <input class="form-control time day-start" value="09:00" type="text" />
                                  </div>
                                  <span class="time-space">—</span>
                                  <div class="wkly-time">
                                    <input class="form-control time day-end" value="17:00" type="text" />
                                  </div>
                                </div>
                              </div>
                              <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12 bookingor-flex">
                                <div class="row">
                                  <div class="bookingor-col-12 g-0">
                                    <div class="bk-pd">
                                      <a class="adding-b break-time" name="monday_add_break">+ <?php esc_html_e("Add Break Time", "bookingor"); ?></a>
                                    </div>
                                  </div>
                                  <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12 pr-1">
                                    <div class="insert-break bookingor-gap-5"></div>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                          <div class="bookingor-col-4 bookingor-col-sm-3 bookingor-col-md-3 bookingor-col-lg-3 bookingor-col-xl-3 pd-tb-1 bookingor-flex">
                            <div >
                              <label class="switch">
                                <input type="checkbox" name="sun_off" value="1" tabindex="0" class="removeDay off_sunday" />
                                <span class="slider round"></span>
                              </label>
                            </div>
                            <div class="switch-txt">
                              <span class="switch-text"><?php esc_html_e("OFF", "bookingor"); ?></span>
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
                  <h3><?php esc_html_e("Special Day", "bookingor"); ?></h3>
                </div>
                <div class="card-body">
                  <div class="insert-special-day staff-sp-day"></div>
                  <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12 bookingor-required-license">
                    <a class="bookingor-btn bookingor-btn-primary add-special-day adding-spl-break" id="add-special-day"><?php esc_html_e("Add Special Days", "bookingor"); ?></a>
                  </div>
                </div>
              </div>
            </div>
            <div class="tab-pane" id="add-holiday" role="tabpanel" aria-labelledby="add-holiday-tab">
              <div class="card bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-12 bookingor-col-xl-12">
                <div class="card-header mt-0 p-4">
                  <h3><?php esc_html_e("Holiday", "bookingor"); ?></h3>
                </div>
                <div class="card-body bookingor-required-license">
                  <?php
                  foreach (BK_NGOR_staffController::bp_get_staff_data()->staffDataLeave as $key => $value) {
                    $a = $value->holiday_date;
                  } ?>
                  <div id="calendar" class="calendar" data-date="<?php echo  wp_json_encode(BK_NGOR_staffController::bp_get_staff_data()->staffDataLeave); ?>"></div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </form>
</div>