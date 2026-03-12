<?php

use Bookingor\Backend\Controller\Notification\NotificationControl;
// Exit if accessed directly
if (! defined('ABSPATH')) exit; ?>
<div class="bookingor containers">



  <ul class="nav nav-pills mb-3 n-tabs">
    <li class="nav-item" role="presentation">
      <button class=" tab-btn active active-tbs" id="email-notification-tab" data-bs-toggle="pill" data-bs-target="#email-notification" type="button" aria-controls="email-notification"><?php esc_html_e("Email Notifications", "bookingor");  ?>
      </button>
      <?php if (class_exists('Bookingor\Backend\Controller\Twilio\TwilioController')) { ?>
        <button class="tab-btn" id="sms-notification-tab" data-bs-toggle="pill" data-bs-target="#sms-notification" type="button" aria-controls="sms-notification"><?php esc_html_e("SMS Notifications", "bookingor");  ?>
        </button>
      <?php }
      if (class_exists('Bookingor\Backend\Whatsapp\WhatsappControl')) { ?>
        <button class="tab-btn" id="whatsapp-notification-tab" data-bs-toggle="pill" data-bs-target="#whatsapp-notification" type="button" aria-controls="whatsapp-notification"><?php esc_html_e("Whatsapp Notifications", "bookingor");  ?>
        </button>
      <?php } ?>
    </li>
  </ul>
  <div class="tab-content" id="pills-tabContent">

    <div class=" tab-pane fade show active" id="email-notification" aria-labelledby="email-notification-tab">
      <form id="email-notification-all">
        <input type="hidden" id="get-email-id" name="get_email_id" value="" />
        <input type="hidden" id="notification-type" name="notification_type" value="email" />
        <div class="row">
          <div class="bookingor-col-xl-3 bookingor-col-lg-12 bookingor-col-md-12 bookingor-col-sm-12 bookingor-col-12">
            <div class="lg-bk mb-2">
              <div class="tab-content" id="pills-tabContent">
                <form action="" id="bkinz-send-emails">
                  <div>
                    <ul class="nav nav-pills mb-3 u-tbs">
                      <li class="nav-item tg-button">
                        <button class="tb-btn active active-tb" id="pills-customer-tab" data-bs-toggle="pill" data-bs-target="#pills-customer" type="button" aria-controls="pills-customer"><?php esc_html_e("To Customer", "bookingor"); ?></button>
                      </li>
                      <li class="nav-item tg-button">
                        <button class="tb-btn" id="pills-Employee-tab" data-bs-toggle="pill"
                          data-bs-target="#pills-Employee" type="button" aria-controls="pills-Employee"><?php esc_html_e("To Employee", "bookingor"); ?></button>
                        </button>
                      </li>
                    </ul>
                    <div class="tab-content" id="pills-tabContent">
                      <div class="tab-pane fade show active" id="pills-customer" aria-labelledby="pills-customer-tab">
                        <div>
                          <h6><?php esc_html_e("Customer Notifications", "bookingor"); ?></h6>
                        </div>
                        <div class="c-level">
                          <div class="all-pd">
                            <ul class="nav nav-ct nav-pills mb-3">
                              <?php foreach (
                                NotificationControl::bp_get_emails_all() as $key =>
                                $value
                              ) {
                                if ($value->send_to === "customer") { ?>
                                  <li class="nt-emails" data-email-id="<?php echo esc_attr($value->id); ?>">
                                    <div class="bookingor-active" id="<?php echo esc_attr($value->name_action); ?>-tab">
                                      <div class="m-b">
                                        <label class="lb-ap">
                                          <a href="" class="s-hf"><?php echo esc_html($value->name); ?></a>
                                        </label>
                                      </div>
                                    </div>
                                  </li>
                              <?php
                                }
                              } ?>
                            </ul>
                          </div>
                        </div>
                      </div>
                      <div class="tab-pane fade" id="pills-Employee" aria-labelledby="pills-Employee-tab">
                        <div>
                          <h6><?php esc_html_e("Employee Notifications", "bookingor"); ?></h6>
                        </div>
                        <div class="c-level">
                          <div class="all-pd">
                            <ul class="nav nav-ct nav-pills mb-3">
                              <?php foreach (
                                NotificationControl::bp_get_emails_all() as $key =>
                                $value
                              ) {
                                if ($value->send_to === "employee") { ?>
                                  <li class="nt-emails" data-email-id="<?php echo esc_attr($value->id); ?>">
                                    <div id="<?php echo esc_attr($value->name_action); ?>-tab">
                                      <div class="m-b">
                                        <label class="lb-ap">
                                          <a href="" class="s-hf"><?php echo esc_html($value->name); ?></a>
                                        </label>
                                      </div>
                                    </div>
                                  </li>
                              <?php
                                }
                              } ?>
                            </ul>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </form>
              </div>
            </div>
          </div>
          <div class="bookingor-col-xl-9 bookingor-col-lg-12 bookingor-col-md-12 bookingor-col-sm-12 bookingor-col-12 bookingor-g-0">
            <div class="row ">
              <div class="bookingor-col-xl-9 bookingor-col-lg-9 bookingor-col-md-12 bookingor-col-sm-12 bookingor-col-12">
                <div class="tab-content" id="get-all-emails">
                  <?php foreach (
                    NotificationControl::bp_get_emails_all() as $key =>
                    $value
                  ) { ?>
                    <div class="bookingor-ac-email tab-pane fade" data-email-id="<?php echo esc_attr($value->id); ?>" id="<?php echo esc_attr($value->name_action); ?>">
                      <div class="lg-bk">
                        <div>
                          <h6><?php echo esc_html($value->name); ?></h6>
                        </div>
                        <div class="pb-4">
                          <label><?php esc_html_e("Subject", "bookingor"); ?></label>
                          <input type="text" name="cs_email_subject[]" id="cs-email-subject-<?php echo esc_attr($value->id); ?>"
                            class="form-control s-ip" value="<?php echo esc_attr($value->subject); ?>" />
                        </div>
                        <div id="customer-email-text-<?php echo esc_attr($value->id); ?>">
                          <div id="<?php echo esc_attr($value->name_action); ?>_text" data-text="">
                            <div class="ql-editor" data-gramm="false" contenteditable="true" spellcheck="false">
                              <?php echo wp_kses_decode_entities($value->text); ?></div>
                          </div>
                        </div>
                      </div>
                    </div>
                  <?php
                  }
                  ?>
                </div>
                <div class="st-btns mt-3">
                  <button type="submit" class="status main-top-buttons btn_blue ml-2 valid"><?php esc_html_e("Save", "bookingor"); ?></button>
                </div>
              </div>
              <div class="bookingor-col-xl-3 bookingor-col-lg-3 bookingor-col-md-12 bookingor-col-sm-12 bookingor-col-12">
                <div class="accordion accordion-flush" id="accordionFlushExample">
                  <div class="g-api-acodin">
                    <h2 class="accordion-header" id="flush-headingOne">
                      <button class="accordion-button acc-btn collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#string-category" aria-expanded="false" aria-controls="string-category">
                        <?php esc_html_e("Category", "bookingor"); ?>
                      </button>
                    </h2>
                    <div id="string-category" class="accordion-collapse collapse" aria-labelledby="flush-headingOne"
                      data-bs-parent="#accordionFlushExample">
                      <div>
                        <ul>
                          <li><?php esc_html_e("[#category_name]", "bookingor"); ?></li>
                        </ul>
                      </div>
                    </div>
                  </div>
                  <div class="g-api-acodin">
                    <h2 class="accordion-header" id="flush-headingTwo">
                      <button class="accordion-button acc-btn collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#string-services" aria-expanded="false" aria-controls="string-services">
                        <?php esc_html_e("Services", "bookingor"); ?>
                      </button>
                    </h2>
                    <div id="string-services" class="accordion-collapse collapse" aria-labelledby="string-services"
                      data-bs-parent="#accordionFlushExample">
                      <div>
                        <ul>
                          <li><?php esc_html_e("[#currency_symbol]", "bookingor"); ?></li>
                          <li><?php esc_html_e("[#service_name]", "bookingor"); ?></li>
                          <li><?php esc_html_e("[#service_description]", "bookingor"); ?></li>
                          <li><?php esc_html_e("[#service_cost]", "bookingor"); ?></li>
                          <li><?php esc_html_e("[#service_deposit]", "bookingor"); ?></li>
                          <li><?php esc_html_e("[#service_deposit_type]", "bookingor"); ?></li>
                          <li><?php esc_html_e("[#service_tax]", "bookingor"); ?></li>
                          <li><?php esc_html_e("[#service_duration]", "bookingor"); ?></li>
                          <li><?php esc_html_e("[#service_duration_type]", "bookingor"); ?></li>
                          <li><?php esc_html_e("[#timeslot_length]", "bookingor"); ?></li>
                          <li><?php esc_html_e("[#service_slot_increment]", "bookingor"); ?></li>
                          <li><?php esc_html_e("[#padding_before]", "bookingor"); ?></li>
                          <li><?php esc_html_e("[#padding_after]", "bookingor"); ?></li>
                          <li><?php esc_html_e("[#service_capacity_min]", "bookingor"); ?></li>
                          <li><?php esc_html_e("[#service_capacity_max]", "bookingor"); ?></li>
                          <li><?php esc_html_e("[#recurring_status]", "bookingor"); ?></li>
                          <li><?php esc_html_e("[#recurring_type]", "bookingor"); ?></li>
                          <li><?php esc_html_e("[#recurring_payment]", "bookingor"); ?></li>
                          <li><?php esc_html_e("[#status]", "bookingor"); ?></li>
                          <li><?php esc_html_e("[#zoom_meeting_url]", "bookingor"); ?></li>
                          <li><?php esc_html_e("[#zoom_join_url]", "bookingor"); ?></li>
                        </ul>
                      </div>
                    </div>
                  </div>

                  <div class="g-api-acodin">
                    <h2 class="accordion-header" id="flush-heading6">
                      <button class="accordion-button acc-btn collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#string-location" aria-expanded="false" aria-controls="string-location">
                        <?php esc_html_e("Location", "bookingor"); ?>
                      </button>
                    </h2>
                    <div id="string-location" class="accordion-collapse collapse" aria-labelledby="string-location"
                      data-bs-parent="#accordionFlushExample">
                      <div>
                        <ul>
                          <li><?php esc_html_e("[#location_name]", "bookingor"); ?></li>
                          <li><?php esc_html_e("[#location_country]", "bookingor"); ?></li>
                          <li><?php esc_html_e("[#location_city]", "bookingor"); ?></li>
                          <li><?php esc_html_e("[#location_address]", "bookingor"); ?></li>
                          <li><?php esc_html_e("[#location_phone]", "bookingor"); ?></li>
                        </ul>
                      </div>
                    </div>
                  </div>
                  <div class="g-api-acodin">
                    <h2 class="accordion-header" id="flush-heading5">
                      <button class="accordion-button acc-btn collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#string-staff" aria-expanded="false" aria-controls="string-staff">
                        <?php esc_html_e("Employee", "bookingor"); ?>
                      </button>
                    </h2>
                    <div id="string-staff" class="accordion-collapse collapse" aria-labelledby="string-staff"
                      data-bs-parent="#accordionFlushExample">
                      <div>
                        <ul>
                          <li><?php esc_html_e("[#staff_first_name]", "bookingor"); ?></li>
                          <li><?php esc_html_e("[#staff_last_name]", "bookingor"); ?></li>
                          <li><?php esc_html_e("[#staff_email]", "bookingor"); ?></li>
                          <li><?php esc_html_e("[#staff_phone]", "bookingor"); ?></li>
                        </ul>
                      </div>
                    </div>
                  </div>
                  <div class="g-api-acodin">
                    <h2 class="accordion-header">
                      <button class="accordion-button acc-btn collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#string-customer" aria-expanded="false" aria-controls="string-customer">
                        <?php esc_html_e("Customer", "bookingor"); ?>
                      </button>
                    </h2>
                    <div id="string-customer" class="accordion-collapse collapse" aria-labelledby="string-customer"
                      data-bs-parent="#accordionFlushExample">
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
                    <h2 class="accordion-header" id="flush-headingThree">
                      <button class="accordion-button acc-btn collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#string-appointment" aria-expanded="false"
                        aria-controls="string-appointment"><?php esc_html_e("Appointment", "bookingor"); ?></button>
                    </h2>
                    <div id="string-appointment" class="accordion-collapse collapse" aria-labelledby="string-appointment"
                      data-bs-parent="#accordionFlushExample">
                      <div>
                        <ul>
                          <li><?php esc_html_e("[#book_start_time]", "bookingor"); ?></li>
                          <li><?php esc_html_e("[#book_end_time]", "bookingor"); ?></li>
                          <li><?php esc_html_e("[#book_date]", "bookingor"); ?></li>
                          <li><?php esc_html_e("[#book_payment_method]", "bookingor"); ?></li>
                          <li><?php esc_html_e("[#book_paid_amount]", "bookingor"); ?></li>
                        </ul>
                      </div>
                    </div>
                  </div>
                  <div class="g-api-acodin">
                    <h2 class="accordion-header" id="flush-headingFour">
                      <button class="accordion-button acc-btn collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#string-business" aria-expanded="false"
                        aria-controls="string-business"><?php esc_html_e("Business", "bookingor"); ?></button>
                    </h2>
                    <div id="string-business" class="accordion-collapse collapse" aria-labelledby="string-business"
                      data-bs-parent="#accordionFlushExample">
                      <div>
                        <ul>
                          <li><?php esc_html_e("[#business_name]", "bookingor"); ?></li>
                          <li><?php esc_html_e("[#business_email]", "bookingor"); ?></li>
                          <li><?php esc_html_e("[#business_phone]", "bookingor"); ?></li>
                          <li><?php esc_html_e("[#business_website]", "bookingor"); ?></li>
                        </ul>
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
    <?php if (class_exists('Bookingor\Backend\Controller\Twilio\TwilioController')) {

      require_once(ABSPATH . 'wp-content/plugins/bookingor-sms/admin/partials/bookingor-sms-admin-display.php');
    }
    if (class_exists('Bookingor\Backend\Whatsapp\WhatsappControl')) {
      require_once(ABSPATH . 'wp-content/plugins/bookingor-whatsapp/app/Backend/View/Whatsapp/whatsapp-notification.php');
    }
    ?>

  </div>

</div>