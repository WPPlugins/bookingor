<?php
// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) exit; ?>
<div class="wrap bookingor">
  <form id="bp-add-services">
    <div class="main">
      <div class="row bookingor-g-0">
        <div class="bookingor-col-xl-12 main-top">
          <div class="row align-content-center mb-3">
          <div class="bkinz-m-0 p-r up-heading mt-3 mb-3 bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-2 bookingor-col-xl-2 bookingor-col-xxl-2"><?php esc_html_e("Add Services", "bookingor"); ?></div>
          
          <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-10 bookingor-col-xl-10 bookingor-col-xxl-10 ">
            <div class="main-top-content bookingor-flex justify-content-end">
              <div class="right btn-top bookingor-gap-10">
                <input type="hidden" name="status" id="service-status" value="0" />
                <button type="submit" name="status" class="main-top-buttons status btn_gray"><?php esc_html_e("Draft", "bookingor"); ?></button>
                <button type="submit" class="status main-top-buttons btn_blue ml-2 valid"><?php esc_html_e("Publish", "bookingor"); ?></button>
              </div>
            </div>
          </div>
          </div>
          <div class="row justify-content-between top-reverse bookingor-g-0">
            <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12 bookingor-col-xxl-8 ">
              <div class="row bookingor-g-0">
                <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-4  mb-3">
                  <div class="row form-group bookingor-flex align-items-top">
                    <div class="bookingor-col-12 bookingor-col-sm-3 bookingor-col-md-12 bookingor-col-lg-2 bookingor-col-xl-4 align-self-center">
                      <label class="h-l-n"><?php esc_html_e("Category", "bookingor"); ?></label>
                    </div>
                    <div class="bookingor-col-12 bookingor-col-sm-9 bookingor-col-md-12 bookingor-col-lg-10 bookingor-col-xl-7">
                      <div class="form-control-select">
                        <select class="form-control" name="service_get_category_id" id="service-get-category">
                          <option value=""><?php esc_html_e("Select Category", "bookingor"); ?></option>
                          <?php foreach (
                            BK_NGOR_serviceController::bp_get_category_for_services() as $key =>
                            $row
                          ) { ?>
                            <option value="<?php echo esc_attr($row->category_id); ?>" data-id="<?php echo esc_attr($row->category_id); ?>"><?php echo esc_html($row->category_name); ?></option>
                          <?php } ?>
                        </select>
                      </div>
                      <div class="ad-valid"></div>
                    </div>
                  </div>
                </div>
                <?php
                if (is_plugin_active('bookingor-subcategory-addon/bookingor-subcategory-addon.php')) {
                  $file_path = WP_PLUGIN_DIR . '/bookingor-subcategory-addon/admin/partials/service-subcategory/service-subcategory-create.php';
                  include_once  $file_path;
                ?>
                <?php } ?>
                <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-4 mb-3">
                  <div class="row form-group bookingor-flex align-items-top mb-3">
                    <div class="bookingor-col-12 bookingor-col-sm-3 bookingor-col-md-12 bookingor-col-lg-2 bookingor-col-xl-4  align-self-center">
                      <label class="h-l-n"><?php esc_html_e("Assignee", "bookingor"); ?></label>
                    </div>
                    <div class="bookingor-col-12 bookingor-col-sm-9 bookingor-col-md-12 bookingor-col-lg-10 bookingor-col-xl-7 bookingor-col-xxl-7">
                      <select class="form-control slt2-assign-staff align-self-start" name="assign_staff_in_service[]" id="select-employees-in-service" multiple>
                        <?php
                        foreach (
                          BK_NGOR_staffController::bp_view_staff() as $key =>
                          $value
                        ) {
                        ?>
                          <option value="<?php echo esc_attr($value->staff_first_name . ' ' . $value->staff_last_name); ?>" data-staff-id="<?php echo esc_attr($value->staff_id); ?>"><?php echo esc_html($value->staff_first_name . ' ' . $value->staff_last_name); ?></option>
                        <?php }
                        ?>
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
          <ul class="nav nav-pills bookingor-flex" id="myTab" role="tablist" aria-orientation="vertical">
            <li class="nav-item" role="presentation">
              <a class="nav-link" id="basic-tab" data-bs-toggle="pill" href="#basic" role="tab" aria-controls="basic" aria-selected="true"><?php esc_html_e("Basic", "bookingor"); ?></a>
              <div class="adm-valid-tabs-txt"></div>
            </li>
            <li class="nav-item" role="presentation">
              <a class="nav-link" id="service-price-tab" data-bs-toggle="pill" href="#service-price" role="tab" aria-controls="service-price" aria-selected="false"><?php esc_html_e(" Price & Duration", "bookingor"); ?></a>
              <div class="adm-valid-tabs-txt"></div>
            </li>
            <!-- tire pricing -->
            <li class="nav-item" role="presentation">
              <a class="nav-link" id="add-extra-tab" data-bs-toggle="pill" href="#add-extra" role="tab" aria-controls="add-extra" aria-selected="false"><?php esc_html_e("Add Extra's", "bookingor"); ?></a>
            </li>
            <li class="nav-item" role="presentation">
              <a class="nav-link" id="service-advance-tab" data-bs-toggle="pill" href="#service-advance" role="tab" aria-controls="service-advance" aria-selected="false"><?php esc_html_e("Advance Settings", "bookingor"); ?></a>
            </li>
            <li class="nav-item" role="presentation">
              <a class="nav-link" id="service-location-tab" data-bs-toggle="pill" href="#service-location" role="tab" aria-controls="service-location" aria-selected="false"><?php esc_html_e("Location", "bookingor"); ?></a>
            </li>
          </ul>
        </div>
        <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-6 fix-wh">
          <div class="tab-content">
            <div class="tab-pane" id="basic" role="tabpanel" aria-labelledby="basic-tab">
              <div class="card bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12">
                <div class="card-header mt-0 p-4">
                  <h3><?php esc_html_e("ADD Service", "bookingor"); ?></h3>
                </div>
                <div class="card-body ">
                  <div class="two-sides-container-service-service">
                    <div class="bookingor-col-12 bookingor-col-sm-10 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12">
                      <div class="row form-group bookingor-flex align-items-top mb-3">
                        <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-3 ">
                          <label class="h-l-n"><?php esc_html_e("Service Name", "bookingor"); ?></label>
                          <span class="info-detail pd-b-1"><?php esc_html_e("Only add one Service Name", "bookingor"); ?></span>
                        </div>
                        <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-8 bookingor-col-xl-9">
                          <input type="text" name="service_name" class="form-control align-self-start service-name" id="service-name-input" placeholder="Health Checkup, Doctor" />
                          <div class="ad-valid"></div>
                          <section class="section-helper box-shadow-z4 title-helper">
                            <div class="hover-bridge"></div>
                            <header>
                              <h6>
                                <span class="helper-heading"><?php esc_html_e("Service Title", "bookingor"); ?></span>
                              </h6>
                            </header>
                            <div class="helper-text">
                              <p class="co-text-medium"><?php esc_html_e("Service Title display on the booking form where customer can able to book service", "bookingor"); ?></p>
                              <div class="co-text-medium">
                              </div>
                            </div>
                          </section>
                        </div>
                      </div>
                      <div class="row form-group bookingor-flex align-items-top mb-3 bookingor-required-license">
                        <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-3 ">
                          <label class="h-l-n"><?php esc_html_e("Service Description", "bookingor"); ?></label>
                        </div>
                        <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-8 bookingor-col-xl-9">
                          <textarea name="service_description" class="form-control align-self-start service-description" id="service-description-input" placeholder="Services description"></textarea>
                          <span class="info-detail pd-b-1"><?php esc_html_e("Write some info about Services", "bookingor"); ?></span>
                          <section class="section-helper box-shadow-z4 description-helper">
                            <div class="hover-bridge"></div>
                            <header>
                              <h6>
                                <span class="helper-heading"><?php esc_html_e("Service Description", "bookingor"); ?></span>
                              </h6>
                            </header>
                            <div class="helper-text">
                              <p class="co-text-medium"><?php esc_html_e("Service Description is a small text that display on blow in service Title.", "bookingor"); ?></p>
                            </div>
                          </section>
                        </div>
                      </div>
                    </div>
                    <div class="bookingor-col-12 bookingor-col-sm-10 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12">
                      <div class="row form-group bookingor-flex align-items-top mb-3">
                        <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-4">
                          <label class="h-l-n"><?php esc_html_e("Service Icon", "bookingor"); ?></label>
                        </div>
                      </div>
                      <div class="bookingor-col-12 bookingor-col-sm-10 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-6">
                        <div class="bookingor-c-set">
                          <div class="bookingor-circle">
                            <img id="bkinz-service-icon-add" class="bp-icons del-icon" src="<?php echo esc_attr(Bookingor_Admin::$default_img ? Bookingor_Admin::$default_img :  wp_get_attachment_url($value->service_icon)); ?>" alt="" />
                            <input type="hidden" name="service_icon_id" id="service-icon-id" class="check_validation" value="" />
                          </div>
                          <div class="p-image">
                            <button type="button" class="bookingor-btn bookingor-btn-primary" id="bp-service-icon"><?php esc_html_e("Upload", "bookingor"); ?></button>
                            <div class="remove_icon" id="service-upload-icon" data-id="vali_icon" aria-hidden="true"></div>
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
                <div class="card-body service-single-price">
                  <div class="two-sides-container-service">
                    <div class="bookingor-col-12 bookingor-col-sm-10 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12">
                      <div class="row form-group bookingor-flex align-items-top mb-3">
                        <div class="bookingor-col-12 bookingor-col-sm-4 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-4 ">
                          <label class="h-l-n lft"><?php esc_html_e("Cost", "bookingor"); ?></label>
                          <span class="info-detail pd-b-1"><?php esc_html_e("cost of services", "bookingor"); ?></span>
                        </div>
                        <div class="bookingor-col-12 bookingor-col-sm-8 bookingor-col-md-8 bookingor-col-lg-8 bookingor-col-xl-8">
                          <div class="bookingor-flex">
                            <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-4 bookingor-col-xl-12">
                              <div class="form-control-wrap">
                                <div class="input-group flex-nowrap">
                                    <span class="input-group-text" id="basic-addon1"><?php echo esc_html(get_option("bookingor_settings_currency_symbol")); ?></span>
                                  <input type="number" step="0.01" name="service_cost" id="services-cost" class="form-control" placeholder="00.00" />
                                  <section class="section-helper box-shadow-z4 service-cost-helper">
                                    <div class="hover-bridge"></div>
                                    <header>
                                      <h6>
                                        <span class="helper-heading"><?php esc_html_e("Service Cost", "bookingor"); ?></span>
                                      </h6>
                                    </header>
                                    <div class="helper-text">
                                      <div class="co-text-medium">
                                        <?php esc_html_e("Fixed Cost of your service that you are offering.if you want to change the currency or symbol goto settings or link on blow", "bookingor"); ?>
                                      </div>
                                      <div class="co-text-medium">
                                        <a href="<?php ?>admin.php?page=booking-settings" target="_blank"><?php esc_html_e("Change Currency", "bookingor"); ?></a>
                                      </div>
                                    </div>
                                  </section>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <!-- deposit code here -->
                      
                      <div class="row form-group bookingor-flex align-items-center mb-3 bookingor-required-license">
                        <div class="bookingor-col-12 bookingor-col-sm-4 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-4 ">
                          <label class="h-l-n lft"><?php esc_html_e("Tax", "bookingor"); ?></label>
                        </div>
                        <div class="bookingor-col-12 bookingor-col-sm-8 bookingor-col-md-8 bookingor-col-lg-4 bookingor-col-xl-3">
                          <div class="form-control-wrap">
                            <div class="input-group flex-nowrap">
                                <span class="input-group-text" id="basic-addon1"><?php echo esc_html(get_option("bookingor_settings_currency_symbol")); ?></span>
                              <input value="" type="number" name="service_tax" id="services-tax" class="form-control align-self-start" placeholder="0.0" />
                            </div>
                          </div>
                          <section class="section-helper box-shadow-z4 service-tax-helper">
                            <div class="hover-bridge"></div>
                            <header>
                              <h6>
                                <span class="helper-heading"><?php esc_html_e("Service Tax", "bookingor"); ?></span>
                              </h6>
                            </header>
                            <div class="helper-text">
                              <div class="co-text-medium"><?php esc_html_e("Add taxes to your service By default tax is off", "bookingor"); ?></div>
                            </div>
                          </section>
                        </div>
                      </div>
                      <div class="row form-group bookingor-flex align-items-top mb-3 bookingor-required-license">
                        <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-4 ">
                          <label class="h-l-n lft"><?php esc_html_e("Set Service Capacity Limit", "bookingor"); ?></label>
                          <span class="info-detail pd-b-1"><?php esc_html_e("Set a limit of space/size can book this service", "bookingor"); ?></span>
                        </div>
                        <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-8 bookingor-col-xl-8">
                          <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-7">
                            <div class="service-capacity-toggle">
                              <label class="switch">
                                <input type="checkbox" class="form-check-input" name="service_space_toggle" tabindex="0" id="capacity-services" />
                                <span class="slider round"></span>
                              </label>
                              <span class="switch-text"><?php esc_html_e("Single", "bookingor"); ?></span>
                            </div>
                          </div>
                          <div class="capacity-add">
                            <div class="row bookingor-g-0 bookingor-gap-5 ">
                              <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-8 bookingor-col-xl-3">
                                <span class="info-detail pd-b-1"><?php esc_html_e("Minimum Limit", "bookingor"); ?></span>
                                <input type="number" name="service_min_capacity" id="service-min-capacity" class="form-control align-self-start" placeholder="0" value="1" />
                              </div>
                              <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-8 bookingor-col-xl-3">
                                <span class="info-detail pd-b-1"><?php esc_html_e("Maximum Limit", "bookingor"); ?></span>
                                <input type="number" name="service_max_capacity" id="service-max-capacity" class="form-control align-self-start" placeholder="0" value="1" />
                              </div>
                            </div>
                          </div>
                          <section class="section-helper box-shadow-z4 service-capacity-helper">
                            <div class="hover-bridge"></div>
                            <header>
                              <h6>
                                <span class="helper-heading"><?php esc_html_e("Capacity Limit", "bookingor"); ?></span>
                              </h6>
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
                    <div class="bookingor-col-12 bookingor-col-sm-10 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12">
                      <div class="row form-group bookingor-flex align-items-top mb-3" id="helper-duration">
                        <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-4 ">
                          <label class="h-l-n lft"><?php esc_html_e("Total Service Duration", "bookingor"); ?></label>
                        </div>
                        <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-8 bookingor-col-xl-8">
                          <div class="row bookingor-g-0" id="adding-multiple-duration">
                            <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-10 bookingor-col-lg-9 bookingor-col-xl-9">
                              <div class="row ">
                                <div class="bookingor-col-12 bookingor-col-sm-4 bookingor-col-md-4 bookingor-col-lg-3 bookingor-col-xl-3 bookingor-g-0 mb-2">
                                  <div class="form-control-wrap">
                                    <div class="input-group add-duration bookingor-gap-2">
                                      <input type="number" class="form-control align-self-start" id="new_Day" id="add-duration-h-m" id="add-duration-text" type="text" name="service_duration" value="" placeholder="00:00" />
                                    </div>
                                  </div>
                                </div>
                                <div class="bookingor-col-12 bookingor-col-sm-8 bookingor-col-md-8 bookingor-col-lg-6 bookingor-col-xl-6">
                                  <div class="form-control-select" id="slot-change" data-slot-change="<?php echo  esc_attr(get_option('bpro_settings_default_time_slot')); ?>">
                                    <select class="form-control change-duration" id="service-duration-ch" name="duration_type">
                                      <?php
                                      foreach (Glue_add_on::$service_duration_select  as $key => $value_select) {
                                      ?>
                                        <option value="<?php echo esc_attr(esc_attr($key)); ?>"><?php echo esc_html($value_select); ?></option>
                                      <?php
                                      } ?>
                                    </select>
                                  </div>
                                </div>
                              </div>
                              <span class="info-detail pd-b-1 price-tab-info"><?php esc_html_e(" Add time in minutes or hours", "bookingor"); ?></span>
                            </div>
                          </div>
                          <section class="section-helper box-shadow-z4 service-duration-helper">
                            <div class="hover-bridge"></div>
                            <header>
                              <h6>
                                <span class="helper-heading"><?php esc_html_e("Pick Service Duration", "bookingor"); ?></span>
                              </h6>
                            </header>
                            <div class="helper-text">
                              <p class="co-text-medium"><?php esc_html_e("Set Duration by Minutes, Hours, Daily, Weekly", "bookingor"); ?></p>
                            </div>
                          </section>
                        </div>
                      </div>
                      <div class="row form-group bookingor-flex align-items-top mb-4 bookingor-required-license" id="time-slot-helper">
                        <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-4 ">
                          <label class="h-l-n lft"><?php esc_html_e("Start Time Slot Increments", "bookingor"); ?></label>
                          <span class="info-detail pd-b-1"><?php esc_html_e("Time slot space of service is total number of slots available", "bookingor"); ?></span>
                        </div>
                        <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-8 bookingor-col-xl-8">
                          <div class="row bookingor-g-0">
                            <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-3">
                              <div class="service-t-slot-toggle">
                                <label class="switch">
                                  <input type="checkbox" class="form-check-input" name="service_slot_available" value="0" tabindex="0" id="TimeSlot-ON" />
                                  <span class="slider round"></span>
                                </label>
                                <span class="switch-text"><?php esc_html_e("OFF", "bookingor"); ?></span>
                              </div>
                            </div>
                            <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-4 bookingor-col-xl-8">
                              <div class="form-control-wrap">
                                <div class="input-group">
                                  <div id="get_duration" class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-4 bookingor-col-xl-12 mrgn-r-3"></div>
                                </div>
                              </div>
                            </div>
                            <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-8 bookingor-col-xl-12">
                              <div class="row start-end bookingor-g-0">
                                <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-4 bookingor-col-xl-5 ">
                                  <div class="form-control-wrap">
                                    <label><?php esc_html_e("Time Slot After Every", "bookingor"); ?></label>
                                  </div>
                                </div>
                                <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-6 bookingor-col-xl-5">
                                  <div class="form-control-wrap">
                                    <div class="input-group">
                                      <select id="input_time_slot_length" class="form-control required" name="service_time_slot">
                                        <?php
                                        foreach (
                                          Glue_add_on::slot_24_hours() as $key =>
                                          $value_select
                                        ) { ?>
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
                            </div>
                          </div>
                        </div>
                        <section class="section-helper box-shadow-z4 service-time-slot-helper">
                          <div class="hover-bridge"></div>
                          <header>
                            <h6>
                              <span class="helper-heading"><?php esc_html_e("Time Slot Increment", "bookingor"); ?></span>
                            </h6>
                          </header>
                          <div class="helper-text">
                            <p class="co-text-medium"><?php esc_html_e("Time Slot increment base on duration that you set in above", "bookingor"); ?></p>
                          </div>
                        </section>
                      </div>
                      <div class="row form-group bookingor-flex align-items-top mb-3 bookingor-required-license" id="buffer-helper">
                        <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-4 ">
                          <label class="h-l-n lft"><?php esc_html_e("Buffer Time", "bookingor"); ?></label>
                          <span class="info-detail pd-b-1"><?php esc_html_e("Service Duration time period between the start Service and the finished.", "bookingor"); ?></span>
                        </div>
                        <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-8 bookingor-col-xl-6 ">
                          <div class="row gap-input bookingor-g-0">
                            <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-12 bookingor-col-xl-12">
                              <label class="above-label pd-b-1"><?php esc_html_e("Before Buffer Time", "bookingor"); ?></label>
                              <select class="form-control required" name="service_padding_before" id="service-padding-before">
                                <?php
                                foreach (
                                  Glue_add_on::buffer_select()  as $key =>
                                  $value_select
                                ) { ?>
                                  <option value="<?php echo esc_attr($value_select[0]); ?>">
                                    <?php echo esc_html(Glue_add_on::convert_duration($value_select[0])); ?>
                                  </option>
                                <?php
                                }
                                ?>
                              </select>
                            </div>
                            <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-12 bookingor-col-xl-12">
                              <label class="above-label pd-b-1"><?php esc_html_e("After Buffer Time", "bookingor"); ?></label>
                              <select class="form-control required" name="service_padding_after" id="service-padding-after">
                                <?php
                                foreach (
                                  Glue_add_on::buffer_select()  as $key =>
                                  $value_select
                                ) { ?>
                                  <option value="<?php echo esc_attr($value_select[0]); ?>">
                                    <?php echo esc_html(Glue_add_on::convert_duration($value_select[0])); ?>
                                  </option>
                                <?php
                                }
                                ?>
                              </select>
                            </div>
                          </div>
                        </div>
                        <section class="section-helper box-shadow-z4 service-buffer-helper">
                          <div class="hover-bridge"></div>
                          <header>
                            <h6>
                              <span class="helper-heading"><?php esc_html_e("Service Buffer Time", "bookingor"); ?></span>
                            </h6>
                          </header>
                          <div class="helper-text">
                            <p class="co-text-medium"><?php esc_html_e("Buffer is padding time allow user before and after service", "bookingor"); ?></p>
                          </div>
                        </section>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="tab-pane" id="add-extra" role="tabpanel" aria-labelledby="add-extra-tab">
              <div class="card bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12">
                <div class="card-header mt-0 p-4">
                  <h3><?php esc_html_e("Add Extra's", "bookingor"); ?></h3>
                </div>
                <div class="card-body ">
                  <div class="add-extra">
                    <div class="extra bookingor-required-license">
                      <div class="bookingor-btn bookingor-btn-primary add-extras"><?php esc_html_e("Add Extra", "bookingor"); ?></div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="tab-pane" id="service-advance" role="tabpanel" aria-labelledby="service-advance">
              <div class="card bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12">
                <div class="card-header mt-0 p-4">
                  <h3><?php esc_html_e("Advance Service Settings", "bookingor"); ?></h3>
                </div>
                <div class="card-body ">    
                  <div class="two-sides-container-service">
                    <div class="bookingor-col-12 bookingor-col-sm-10 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12 mb-2">
                      <?php if (is_plugin_active('woocommerce/woocommerce.php') && get_option("bookingor_settings_woocommcerce_payment_active") === "on") { ?>
                        <div class="row form-group bookingor-flex align-items-top ">
                          <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-4 ">
                            <label class="h-l-n lft"><?php esc_html_e("wooCommerce Product Name ", "bookingor"); ?></label>
                            <span class="info-detail pd-b-1"><?php esc_html_e("Add WooCommerce product name to use WooCommerce payment", "bookingor"); ?></span>
                          </div>
                          <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-4 bookingor-col-lg-8 bookingor-col-xl-8">
                            <div class="mb-3">
                              <select class="form-select" name="bookingor_woocommerce_product" id="bookingor-woo-product">
                                <?php foreach (BK_NGOR_wooCommercePayment_Service::get_all_wooCommerce_products() as $key => $value) { ?>
                                  <option value="<?php echo esc_attr($value->id); ?>"><?php echo esc_html($value->name); ?></option>
                                <?php  } ?>
                              </select>
                            </div>
                          </div>
                        </div>
                      <?php  } ?>
                      <div class="row form-group bookingor-flex align-items-top bookingor-required-license">
                        <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-6 ">
                          <label class="h-l-n lft"><?php esc_html_e("Minimum Time Required Before Book", "bookingor"); ?></label>
                          <span class="info-detail pd-b-1"><?php esc_html_e("Set Minimum time for customer to book before the booking time near to Start", "bookingor"); ?></span>
                        </div>
                        <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-5 bookingor-col-lg-3 bookingor-col-xl-3">
                          <div class="form-control-select">
                            <select class="form-control" name="service_advance[min_book_time]" id="service-setting-allowed-time">
                              <?php
                              foreach (
                                Glue_add_on::notice_select() as $key =>
                                $value_select
                              ) { ?>
                                <option value="<?php echo esc_attr($value_select[0]); ?>">
                                  <?php echo esc_html(Glue_add_on::convert_duration_to_twenty_four_hours($value_select[0])); ?>
                                </option>
                              <?php
                              } ?>
                            </select>
                          </div>
                        </div>
                      </div>
                      <div class="row form-group bookingor-flex align-items-top bookingor-required-license">
                        <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-6 ">
                          <label class="h-l-n lft"><?php esc_html_e("Minimum Time Required Before Cancel Booking", "bookingor") ?></label>
                          <span class="info-detail pd-b-1"><?php esc_html_e("Set time for a Customer to cancel the booking before start", "bookingor"); ?></span>
                        </div>
                        <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-3 bookingor-col-xl-3">
                          <div class="form-control-select">
                            <select class="form-control" name="service_advance[cancel_booking]">
                              <?php
                              foreach (
                                Glue_add_on::notice_select() as $key =>
                                $value_select
                              ) { ?>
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
                  </div>
                </div>
              </div>
            </div>
            <div class="tab-pane" id="service-location" role="tabpanel" aria-labelledby="service-location-tab">
              <div class="card bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12">
                <div class="card-header mt-0 p-4">
                  <h3><?php esc_html_e("Location", "bookingor"); ?></h3>
                </div>
                <div class="card-body ">
                  <div class="two-sides-container-service">
                    <div class="bookingor-col-12 bookingor-col-sm-10 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12">
                      <div class="row form-group bookingor-flex align-items-top">
                        <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-4 bookingor-col-lg-4 bookingor-col-xl-4 ">
                          <label class="h-l-n lft"><?php esc_html_e("Location", "bookingor"); ?></label>
                          <span class="info-detail pd-b-1"><?php esc_html_e("Add service location for service", "bookingor"); ?></span>
                        </div>
                        <div class="bookingor-col-12 bookingor-col-sm-6 bookingor-col-md-12 bookingor-col-lg-7 bookingor-col-xl-7 bookingor-col-xxl-8">
                          <div class="form-control-select">
                            <select class="form-control" name="service_get_location_id[]" id="service-get-location" multiple="multiple">
                              <option value=""><?php esc_html_e("Select Category", "bookingor"); ?></option>
                              <?php foreach (BK_NGOR_locationController::$location_get_data as $key => $row) { ?>
                                <option value="<?php echo esc_attr($row->location_id); ?>" data-location-id="<?php echo esc_attr($row->location_id); ?>"><?php echo esc_html($row->location_address); ?></option>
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