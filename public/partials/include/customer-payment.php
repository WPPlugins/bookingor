<?php
// Exit if accessed directly
if (! defined('ABSPATH')) exit; ?>
<div id="customer-payment" class="bookingor-ft bookingor-d-none   f-height">
    <div class="t-b-set">
        <div class="customer-book-details bk-pd-all f-height">
            <?php if (get_option("bookingor_settings_customer_payment_active") === "on") {
            ?>
                <div id="front-customer-pay">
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
                    <?php if (get_option("bookingor_settings_customer_payment_required") === "on") {
                    ?>
                        <div class="cs-pay-valid"></div>
                    <?php } ?>
                </div>

            <?php } else {
            ?>
                <input class="bookingor-d-none" type="radio" id="on-visit" name="customer_pay" value="NIL" checked />
                <div class="bookingor-d-none cs-pay-valid"></div>

            <?php
            }
            if (get_option("bookingor_settings_cart_payment_information_required") === "on") { ?>
                <div class="mbg" id="customer-pay-details">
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
                                    <?php if (get_option('bookingor_settings_staff_active') === "on") { ?>
                                        <div class="c-h" id="cs-selected-employee">
                                            <label class="checkout-lbl-fw"><?php esc_html_e("Employee:", "bookingor"); ?></label>
                                            <div class="csd" id="customer-sel-employee"><?php esc_html_e("Jhon Doe", "bookingor"); ?></div>
                                        </div>
                                    <?php }
                                    if (get_option('bookingor_settings_location_active') === "on") { ?>
                                        <div class="c-h" id="cs-selected-location">
                                            <label class="checkout-lbl-fw"><?php esc_html_e("Location:", "bookingor"); ?></label>
                                            <div class="csd" id="customer-sel-location"><?php esc_html_e("New York", "bookingor"); ?></div>
                                        </div>
                                    <?php } ?>
                                    <div class="c-h" id="cs-selected-date">
                                        <label class="checkout-lbl-fw"><?php esc_html_e("Date:", "bookingor"); ?></label>
                                        <div id="customer-sel-date"></div>
                                    </div>
                                    <div class="c-h" id="cs-selected-time">
                                        <label class="checkout-lbl-fw"><?php esc_html_e("Time:", "bookingor"); ?></label>
                                        <div id="customer-sel-time">01:00 PM</div>
                                    </div>
                                    <?php if (get_option('bookingor_settings_service_price_show') === "on") { ?>

                                        <div class="c-h" id="cs-selected-service">
                                            <div>
                                                <label class="checkout-lbl-fw"><?php esc_html_e("Service:", "bookingor"); ?></label>
                                            </div>
                                            <div class="service-price">
                                                <div class="<?php echo esc_attr(get_option('bookingor_currency_position_change')); ?> bookingor-flex">
                                                    <div class="<?php echo esc_attr(get_option('bookingor_currency_position_change')); ?>"><?php echo esc_html(get_option("bookingor_settings_currency_symbol")); ?></div>
                                                    <div class="csd" id="customer-service-price">00.00</div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php }
                                    if (get_option('bookingor_settings_extra_active') === "on") { ?>
                                        <div class="pt-1" id="shw-extra-in-customer">
                                            <div class="c-h-e ckt-pt-1" id="cs-selected-extra">
                                                <div class="checkout-lbl-fw ">
                                                    <label class="checkout-lbl-fw"><?php esc_html_e("Extra:", "bookingor"); ?></label>
                                                </div>
                                                <div id="customer-add-extra-details"></div>
                                            </div>
                                        </div>
                                    <?php } ?>
                                </div>
                                <?php if (get_option('bookingor_settings_extra_active') === "on") { ?>

                                    <div class="pt-2 ckt-pt-1">
                                        <div class="mb-2">
                                            <div class="sub-price">
                                                <div><?php esc_html_e("SubTotal", "bookingor"); ?></div>
                                                <div class="service-sub-price">
                                                    <div class="<?php echo esc_attr(get_option('bookingor_currency_position_change')); ?> bookingor-flex">
                                                        <div class="<?php echo esc_attr(get_option('bookingor_currency_position_change')); ?>">
                                                            <?php echo esc_html(get_option("bookingor_settings_currency_symbol")); ?>
                                                        </div>
                                                        <div id="subtotal-cost">00.00</div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="total-price">
                                                <div><?php esc_html_e("Total", "bookingor"); ?></div>
                                                <div class="total-price">
                                                    <div class="<?php echo esc_attr(get_option('bookingor_currency_position_change')); ?> bookingor-flex">
                                                        <div class="<?php echo esc_attr(get_option('bookingor_currency_position_change')); ?>">
                                                            <?php echo esc_html(get_option("bookingor_settings_currency_symbol")); ?>
                                                        </div>
                                                        <div id="total-calc-cost">00.00</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
        <div class="two-tbs main_botm progress-bar-to-show">
            <div class="bookingor-flex justify-content-between">
                <button type="button" id="customer-book-back" class="bookingor-btn_back bookingor-button"><?php echo esc_html(get_option("bookingor_settings_back_button_text")); ?></button>
                <button type="submit" id="customer-design-finish" class="btn_orange bookingor-button bookingor-cont-btn"><?php esc_html_e("Confirm Payment", "bookingor"); ?></button>
            </div>
        </div>
    </div>
</div>