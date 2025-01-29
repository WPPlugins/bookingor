<?php
// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) exit; ?>
<div id="customer-payment" class="bookingor-ft bookingor-d-none   f-height">
    <div class="t-b-set">
        <div class="customer-book-details bk-pd-all f-height">
            <div id="front-customer-pay" >
                <div class="mb-3 full-head-1"><?php echo esc_html(get_option('bookingor_settings_customer_payment_name')); ?></div>
                <div id="on-visit-is-active" class="mb-4">
                    <div class="cont-rd">
                        <div>
                            <input type="radio" id="on-visit" name="customer_pay" value="on-visit" />
                            <span class="checkmark-1"></span>
                        </div>
                        <div class="t-ic">
                            <div class="d-c-icon"><img src="<?php echo esc_url(plugin_dir_url(__DIR__) . './../images/icons8-wallet-32.png'); ?>" alt="" /></div>
                            <label><?php esc_html_e("Pay On visit", "bookingor"); ?></label>
                        </div>
                    </div>
                </div>
            
                <div class="cs-pay-valid"></div>
            </div>
            <div class="mbg" id="customer-pay-details"></div>
        </div>
        <div class="two-tbs main_botm progress-bar-to-show">
            <div class="bookingor-flex justify-content-between">
                <button type="button" id="customer-book-back" class="bookingor-btn_back bookingor-button"><?php echo esc_html(get_option("bookingor_settings_back_button_text")); ?></button>
                <button type="submit" id="customer-design-finish" class="btn_orange bookingor-button bookingor-cont-btn"><?php esc_html_e("Confirm Payment", "bookingor"); ?></button>
            </div>
        </div>
    </div>
</div>