<?php
// Exit if accessed directly
if (! defined('ABSPATH')) exit; ?>
<div class="wrap bookingor">
  <header>
    <div class="bookingor-header">
      <div class="bookingor-flex bookingor-justify-b bookingor-width bookingor-align-items-c p-0-1">
        <div class="bookingor-flex bookingor-align-items-c">
          <input type="hidden" id="bookingor-limited-free" name="" value="<?php echo esc_attr(BK_NGOR_staffController::count_limit()); ?>" id="">

          <div class="bookingor-m-0 p-r up-heading"><?php esc_html_e("Staff", "bookingor"); ?></div>
          <a href="<?php echo sanitize_text_field(isset($_SERVER['REQUEST_URI'])) ? esc_url(sanitize_text_field(wp_unslash($_SERVER['REQUEST_URI'] . '&type=add-team'))) : ''; ?>" class="bookingor-btn bookingor-btn-primary bookingor-flex bookingor-c-white"><span><?php esc_html_e("Add Staff", "bookingor"); ?></span></a>
        </div>
      </div>
    </div>
  </header>
  <div class="tcn">
    <div id="myTable" class="bookingor-admin-bg t-p-all">
      <table id="example" class="table table-hover mb-0 table table-bordered">
        <thead class="bookingor-t-head bookingor-t-h-r">
          <tr>
            <th class="bookingor-t-h-f">
              <div class="custom-control custom-checkbox">
                <input id="selectAll" type="checkbox" class="form-check-input custom-control-input" />
              </div>
            </th>
            <th class="bookingor-t-h-f"><?php esc_html_e("Staff Profile", "bookingor"); ?></th>
            <th class="bookingor-t-h-f"><?php esc_html_e("Email", "bookingor"); ?></th>
            <th class="bookingor-t-h-f"><?php esc_html_e("Phone", "bookingor"); ?></th>
            <th class="bookingor-t-h-f"><?php esc_html_e("Status", "bookingor"); ?></th>
            <th class="bookingor-t-h-f"><?php esc_html_e("Action", "bookingor"); ?></th>
          </tr>
        </thead>
        <tbody>
          <?php foreach (
            BK_NGOR_staffController::bp_view_staff() as $key =>
            $row
          ) { ?>
            <tr class="bookingor-t-row">
              <td class="bookingor-t-f">
                <div class="custom-control custom-checkbox c-marked">
                  <input type="checkbox" class="form-check-input selectedId custom-control-input" />
                  <label class="custom-control-label"></label>
                </div>
              </td>
              <td class="bookingor-t-f">
                <div class="bookingor-flex align-items-center">
                  <div class="user-avatar">
                    <?php if (!empty($row->staff_icon)) { ?>
                      <img class="memeber-ava" src="<?php echo esc_attr(wp_get_attachment_url($row->staff_icon));  ?>" alt="" />
                    <?php } else { ?>
                      <img class="memeber-ava" src=""
                        data-avatar="<?php echo esc_attr($row->staff_first_name . " " . $row->staff_last_name); ?>" alt="" />
                    <?php } ?>
                  </div>
                  <div><?php echo esc_html($row->staff_first_name . " " . $row->staff_last_name); ?></div>
                </div>
              </td>
              <td class="bookingor-t-f"><?php echo esc_html($row->staff_email); ?></td>
              <td class="bookingor-t-f"><?php echo esc_html($row->staff_phone); ?></td>
              <td class="bookingor-t-f"><?php esc_html_e("activated", "bookingor"); ?></td>
              <td class="bookingor-t-f">
                <div class="dropdown c-drop">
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