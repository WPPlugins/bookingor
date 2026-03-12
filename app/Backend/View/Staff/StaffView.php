<?php

use Bookingor\Backend\Controller\Staff\StaffControl;


// Exit if accessed directly
if (! defined('ABSPATH')) exit; ?>
<div class="wrap bookingor">
  <header>
    <div class="bookingor-header">
      <div class="bookingor-flex bookingor-justify-b bookingor-width bookingor-align-items-c p-0-1">
        <div class="bookingor-flex bookingor-align-items-c">
          <div class="bookingor-m-0 p-r up-heading"><?php esc_html_e("Staff", "bookingor"); ?></div>
          <a href="<?php echo sanitize_text_field(isset($_SERVER['REQUEST_URI'])) ? esc_url(sanitize_text_field(wp_unslash($_SERVER['REQUEST_URI'] . '&type=add-team'))) : ''; ?>" class="bookingor-btn bookingor-btn-primary bookingor-flex"><span><?php esc_html_e("Add Staff", "bookingor"); ?></span></a>
        </div>
      </div>
    </div>
  </header>
  <div class="tcn">
    <div id="myTable" class="bookingor-admin-bg t-p-all bookingor-d-none">
      <table id="example" class="table table-sm cards">
        <thead class="bookingor-t-head bookingor-t-h-r">
          <tr>
            <th></th>
          </tr>
        </thead>
        <tbody class="row">
          <?php
          foreach (StaffControl::bp_view_staff() as $key => $row) { ?>
            <tr class="bookingor-col-sm-6 bookingor-col-lg-4 bookingor-col-xxl-3  ">

              <td class="card-inner card card-bordered  bookingor-staff-border ">
                <div class="bookingor-d-flex flex-column align-items-center  text-center">
                  <div class="user-avatar-staff">
                    <?php if ($row->staff_icon) { ?>
                      <img class="memeber-ava" src="<?php echo esc_attr(wp_get_attachment_url($row->staff_icon));  ?>" alt="" />
                    <?php } else { ?>
                      <img class="memeber-ava" src=""
                        data-avatar="<?php echo esc_attr($row->staff_first_name . " " . $row->staff_last_name); ?>" alt="" />
                    <?php } ?>
                  </div>
                  <div class="bookingor-staff-name"><?php echo esc_html($row->staff_first_name . " " . $row->staff_last_name); ?></div>
                  <div class=""><?php echo esc_html($row->staff_email); ?></div>
                  <?php if (!empty($row->staff_phone)) { ?>
                    <div class=""><?php echo esc_html($row->staff_phone); ?></div>
                  <?php } else { ?>
                    <div>-</div>
                  <?php    } ?>
                  <div class="bookingor-f-12">
                    <?php echo esc_html($row->location_address); ?>
                  </div>
                  <div class=""><?php esc_html_e("activated", "bookingor"); ?></div>
                  <div class="bookingor-backend-staff-dropdown">
                    <div class="bookignor-backend-staff-ids"><?php echo esc_html__('ID:', 'bookingor') . ' ' . esc_html($row->staff_id); ?> </div>
                    <div class=" dropdown c-drop">
                      <a href="#" class="btn dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="bkingor-svg">
                          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                            <path
                              d="M12,7a2,2,0,1,0-2-2A2,2,0,0,0,12,7Zm0,10a2,2,0,1,0,2,2A2,2,0,0,0,12,17Zm0-7a2,2,0,1,0,2,2A2,2,0,0,0,12,10Z">
                            </path>
                          </svg>
                        </div>
                      </a>
                      <div class="dropdown-menu bookingor-dropdown">
                        <ul class="bookingor-list-link">
                          <li>
                            <a class="bp-staff_update"
                              href="<?php echo sanitize_text_field(isset($_SERVER['REQUEST_URI'])) ? esc_url(sanitize_text_field(wp_unslash($_SERVER['REQUEST_URI'] . '&type=edit-team&id=' . (isset($row->staff_id) ? $row->staff_id : '')))) : ''; ?>"
                              name="bp_staff_id" data-id="<?php echo esc_attr($row->staff_id); ?>"><?php esc_html_e("Edit", "bookingor"); ?></a>
                          </li>
                          <li>
                            <a class="bkinz-delete-staff" name="bp_staff_delete"
                              data-id="<?php echo esc_attr($row->staff_id); ?>"><?php esc_html_e("Remove", "bookingor"); ?></a>
                          </li>
                        </ul>
                      </div>

                    </div>
                  </div>

                </div>
              </td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>
  <div class="mt-2 bookingor-d-flex bookingor-g-5 bookingor-doc-help">
    <a href="https://bookingor.com/documentation/add-staff" target="_blank" class=" bookingor-f-13">Documentation</a>
    <div> | </div>
    <a href="https://bookingor.com/contact-support" target="_blank" class="bookingor-f-13">Need Help?</a>
  </div>
</div>