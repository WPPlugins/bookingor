<?php
// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) exit; ?>
<div class="wrap bookingor">
  <header>
    <div class="bookingor-header">
      <div class="bookingor-flex bkinz-justify-b bkinz-width bkinz-align-items-c p-0-1"></div>
      <!-- Modal -->
      <div class="modal fade" id="locationEditModal" aria-labelledby="ModalLabelEdit" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
          <div class="modal-content bkings_pro-model">
            <div class="modal-header flex-column">
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              <div class="boookingor-popup-text">
                <h3 class="modal-title" id="categoryModalLabel"><?php echo esc_html('Edit Location'); ?></h3>
                <div class="boookingor-popup-text">
                  <span><?php esc_html_e("Edit Location details", "bookingor"); ?></span>
                </div>
              </div>
            </div>
            <form id="bp-update-location">
              <div class="modal-body ">
                <ul class="nav nav-tabs" id="myTab" role="tablist">
                  <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="basic-tab-edit" data-bs-toggle="tab" data-bs-target="#basic-tab-edit-pane" type="button" role="tab" aria-controls="basic-tab-edit-pane" aria-selected="true"><?php esc_html_e("Basic", "bookingor"); ?></button>
                  </li>
                  <?php
                  if (is_plugin_active('bookingor-location-timesheet/bookingor-location-timesheet.php')) {
                    $file_path = WP_PLUGIN_DIR . '/bookingor-location-timesheet/admin/partials/location-timesheet/location-tab.php';
                    include_once  $file_path;
                  ?>
                  <?php } ?>
                </ul>
                <div class="tab-content" id="myTabContent">
                  <div class="tab-pane fade show active" id="basic-tab-edit-pane" role="tabpanel" aria-labelledby="basic-tab-edit" tabindex="0">
                    <div class="row bookingor-g-0">
                      <div class="form-group align-items-center bookingor-col-xl-12">
                        <div class="row">
                          <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-3 bookingor-col-xl-3">
                            <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12">
                              <div class="upload bookingor-c-set">
                                <div class="bookingor-circle mb-3">
                                  <img id="bookingor-location-icon-update" class="del-icon" src="<?php echo esc_attr(!empty(Bookingor_Admin::$default_img) ? Bookingor_Admin::$default_img : wp_get_attachment_url()); ?>" alt="">
                                  <input type="hidden" name="location_icon_id_update" id="bookingor-location-icon-id-update">
                                </div>
                                <div class="p-image">
                                  <button type="button" class="bookingor-btn bookingor-btn-primary" id="bookingor-location-icon-upload-update"><?php esc_html_e("Upload", "bookingor"); ?></button>
                                </div>
                              </div>
                            </div>
                          </div>
                          <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-9 bookingor-col-xl-9">
                            <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-12 bookingor-col-lg-12 bookingor-col-xl-12">
                              <div class="bookingor-flex up-dn">
                                <div class="bookingor-col-12 col-sm-12 pd-1">
                                  <label class="h-l-n"><?php esc_html_e("Name", "bookingor"); ?></label>
                                </div>
                                <div class="bookingor-col-12 col-sm-12">
                                  <input type="text" class="form-control align-self-start" id="bookingor-location-title" name="bookingor_location_title" placeholder="Title" />
                                </div>
                              </div>
                            </div>
                            <div class="gap-input justify-content-between g-2 mb-3 bookingor-required-license">
                              <div class="bookingor-col-12 bookingor-g-0">
                                <div class="bookingor-flex up-dn">
                                  <div class="bookingor-col-12 col-sm-12 pd-1">
                                    <label class="h-l-n"><?php esc_html_e("Country", "bookingor"); ?></label>
                                  </div>
                                  <div class="bookingor-col-12 col-sm-12">
                                    <select class="form-control bookingor-loc-select2" name="bp_location_country" id="country-lists-update" data-country="">
                                      <option value="none"><?php esc_html_e("Select Country", "bookingor"); ?></option>
                                    </select>
                                  </div>
                                </div>
                              </div>
                              
                              <div class="bookingor-col-12 bookingor-g-0">
                                <div class="bookingor-flex up-dn">
                                  <div class="bookingor-col-12 col-sm-12 pd-1">
                                    <label class="h-l-n"><?php esc_html_e("City", "bookingor"); ?></label>
                                  </div>
                                  <div class="bookingor-col-12 col-sm-12">
                                    <input type="text" class="form-control align-self-start" id="bp-lc-city-update" name="bp_location_city_name" placeholder="Landon" />
                                  </div>
                                </div>
                              </div>
                            </div>
                            <div class="bookingor-col-5 mb-3">
                              <div class="bookingor-flex up-dn">
                                <div class="bookingor-col-12 col-sm-12 bookingor-col pd-1">
                                  <label class="h-l-n"><?php esc_html_e("Phone Number", "bookingor"); ?></label>
                                </div>
                                <div class="bookingor-col-12 col-sm-12">
                                  <input type="text" class="form-control align-self-start bookingor-location-phone" id="bookingor-lc-phone-update" name="bp_location_phone_number" placeholder="000-000-000" />
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="bookingor-flex up-dn mb-2">
                          <div class="bookingor-col-12 col-sm-12 bookingor-col pd-1">
                            <label class="h-l-n"><?php esc_html_e("Address", "bookingor"); ?></label>
                          </div>
                          <div class="bookingor-col-12 col-sm-12">
                            <input type="text" class="form-control align-self-start" id="bp-lc-address-update" name="bp_location_streetAddress" placeholder="Street Address" />
                          </div>
                        </div>
                        <!-- maps -->
                        <?php
                        if (is_plugin_active('bookingor-google-maps/bookingor-google-maps.php')) {
                          $file_path = WP_PLUGIN_DIR . '/bookingor-google-maps/admin/partials/google-maps/loaction-google-map-edit.php';
                          include_once  $file_path;
                        ?>
                        <?php } ?>
                        <div class="row justify-content-between bookingor-g-0 bookingor-required-license">
                          <div class="bookingor-col-6 bookingor-g-0">
                            <div class="bookingor-flex up-dn">
                              <div class="bookingor-col-12 col-sm-12 bookingor-col pd-1">
                                <label class="h-l-n"><?php esc_html_e("Latitude", "bookingor"); ?></label>
                              </div>
                              <div class="bookingor-col-12 col-sm-12">
                                <input type="text" class="form-control align-self-start" id="bp-lc-lati-update" name="bp_location_lati" />
                              </div>
                            </div>
                          </div>
                          <div class="bookingor-col-5">
                            <div class="bookingor-flex up-dn">
                              <div class="bookingor-col-12 col-sm-12 bookingor-col pd-1">
                                <label class="h-l-n"><?php esc_html_e("Longitude", "bookingor"); ?></label>
                              </div>
                              <div class="bookingor-col-12 col-sm-12">
                                <input type="text" class="form-control align-self-start" id="bp-lc-longi-update" name="bp_location_langi" />
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <!-- location content tab -->
                  <?php
                  if (is_plugin_active('bookingor-location-timesheet/bookingor-location-timesheet.php')) {
                    $file_path = WP_PLUGIN_DIR . '/bookingor-location-timesheet/admin/partials/location-timesheet/location-timesheet-edit.php';
                    include_once  $file_path;
                  ?>
                  <?php } ?>
                </div>
              </div>
              <div class="modal-footer">
                <input type="hidden" name="location_id" id="update-location-id" />
                <button type="submit" name="tcn_category_draft" class="bookingor-btn bookingor-btn-secondary bkinz-status" data-dismiss="modal"><?php esc_html_e("Draft", "bookingor"); ?></button>
                <button type="submit" name="tcn_booking_category_save" class="bookingor-btn bookingor-btn-primary bkinz-status"><?php esc_html_e("Update Location", "bookingor"); ?></button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </header>
</div>