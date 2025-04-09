<?php
// Exit if accessed directly
if (! defined('ABSPATH')) exit; ?>
<div class="wrap bookingor">
  <header>
    <div class="bookingor-header">
      <div class="bookingor-flex bookingor-justify-b bookingor-width bookingor-align-items-c p-0-1">
        <div class="bookingor-flex bookingor-align-items-c">
          <input type="hidden" id="bookingor-limited-free" name="" value="<?php echo esc_attr(BK_NGOR_serviceController::count_limit()); ?>" id="">
          <div class="bookingor-m-0 p-r up-heading"><?php esc_html_e("Services", "bookingor"); ?></div>
          <a href="<?php echo sanitize_text_field(isset($_SERVER['REQUEST_URI'])) ? esc_url(sanitize_text_field(wp_unslash($_SERVER['REQUEST_URI'] . '&type=add-service#basic'))) : ''; ?>" class="bookingor-btn bookingor-btn-primary bookingor-flex bookingor-c-white "><span><?php esc_html_e("Add Services", "bookingor"); ?></span></a>
        </div>

      </div>
    </div>
  </header>
  <div class="bookingor">
    <div id="myTable" class="bookingor-admin-bg t-p-all">
      <table id="example" class="table table-hover mb-0 table table-bordered">
        <thead class="bookingor-t-head bookingor-t-h-r">
          <tr>
            <th class="bookingor-t-h-f">
              <div class="custom-control custom-checkbox">
                <input id="selectAll" type="checkbox" class="form-check-input custom-control-input" />
              </div>
            </th>
            <th class="bookingor-t-h-f"><?php esc_html_e("Services Name", "bookingor"); ?></th>
            <th class="bookingor-t-h-f"><?php esc_html_e("category Name", "bookingor"); ?></th>
            <th class="bookingor-t-h-f"><?php esc_html_e("Price", "bookingor"); ?></th>
            <th class="bookingor-t-h-f"><?php esc_html_e("Duration", "bookingor"); ?></th>
            <th class="bookingor-t-h-f"><?php esc_html_e("Status", "bookingor"); ?></th>
            <th class="bookingor-t-h-f"><?php esc_html_e("Action", "bookingor"); ?></th>
          </tr>
        </thead>
        <tbody>
          <?php foreach (
            BK_NGOR_serviceController::bp_view_service() as $key =>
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
                  <div class="bookingor-table-icon-view">
                    <img
                      class="bookingor-cate-icon"
                      src="<?php echo esc_attr(!empty($row->service_icon) ?   wp_get_attachment_url($row->service_icon) :  BK_NGOR_serviceController::$default_img);  ?> "
                      data-img-id="<?php echo esc_attr(($row->service_icon)); ?>"
                      alt="" />
                  </div>
                  <div><?php echo esc_html($row->service_name); ?></div>
                </div>
              </td>
              <td class="bookingor-t-f"><?php echo esc_html($row->category_name); ?></td>
              <td class="bookingor-t-f">
                <div class="<?php echo esc_attr(get_option('bookingor_currency_position_change')); ?> bookingor-flex">
                  <div class="<?php echo esc_attr(get_option('bookingor_currency_position_change')); ?>"><?php echo esc_html(get_option("bookingor_settings_currency_symbol")); ?></div>
                  <div><?php echo esc_html(Glue_add_on::priceDecimal($row->service_cost)); ?></div>
                </div>
              </td>
              <td class="bookingor-t-f"><?php echo esc_html(Glue_add_on::convert_duration($row->service_duration)); ?></td>
              <td class="bookingor-t-f"><?php echo esc_html(($row->status === "1") ? 'Active' : 'Draft'); ?></td>
              <td class="bookingor-t-f">
                <div class="dropdown c-drop">
                  <a href="#" class="dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                    <div class="bkingor-svg">
                      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                        <path d="M12,7a2,2,0,1,0-2-2A2,2,0,0,0,12,7Zm0,10a2,2,0,1,0,2,2A2,2,0,0,0,12,17Zm0-7a2,2,0,1,0,2,2A2,2,0,0,0,12,10Z"></path>
                      </svg>
                    </div>
                  </a>
                  <div class="dropdown-menu bookingor-dropdown">
                    <ul class="bookingor-list-link">
                      <li>
                        <a
                          href="<?php echo sanitize_text_field(isset($_SERVER['REQUEST_URI'])) ? esc_url(sanitize_text_field(wp_unslash($_SERVER['REQUEST_URI'] . '&type=edit-service&id=' . (isset($row->service_id) ? $row->service_id : '')))) : ''; ?>"
                          name="bookingor_service_edit"
                          data-id="<?php echo esc_attr($row->service_id); ?>"
                          class="bookingor-service-view-update"><?php esc_html_e("Edit", "bookingor"); ?></a>
                      </li>
                      <li>
                        <a name="bookingor_service_delete" class="bookingor-delete-service" data-id="<?php echo esc_attr($row->service_id); ?>"><?php esc_html_e("Remove", "bookingor"); ?></a>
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
    <a href="https://bookingor.com/documentation/add-services" target="_blank" class=" bookingor-f-13">Documentation</a>
    <div> | </div>
    <a href="https://youtu.be/YpC3ascDukg" target="_blank" class="bookingor-f-13">Video Tutorial</a>
    <div> | </div>
    <a href="https://bookingor.com/contact-support" target="_blank" class="bookingor-f-13">Need Help?</a>
  </div>
</div>
<div class="clear"></div>