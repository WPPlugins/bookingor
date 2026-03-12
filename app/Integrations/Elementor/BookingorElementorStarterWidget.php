<?php

namespace Bookingor\Integrations\Elementor;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Control_Media;
use Elementor\Control_Color;


class BookingorElementorStarterWidget extends Widget_Base
{
    public $version =   BOOKINGOR_VERSION;
    public $plugin_name = 'bookingor';

    public function get_name()
    {
        return 'bookingor_design_starter_widget';
    }

    public function get_title()
    {
        return __('Bookingor Starter Design', 'bookingor');
    }


    public function get_icon()
    {
        return 'eicon-info-box';
    }

    public function get_categories()
    {
        return ['general'];
    }

    protected function _register_controls()
    {
        $this->start_controls_section(
            'section_button',
            [
                'label' => __('Design Templates', 'bookingor'),
            ]
        );

        $this->add_control(
            'bookingor_starter_bookings',
            [
                'label' => __('Bookingor Starter', 'bookingor'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'design_service' => __('Services', 'bookingor'),
                    'design_staff' => __('Staff', 'bookingor'),
                    'design_category' => __('Category', 'bookingor'),
                ],
                'default' => 'design_service',
            ]
        );

        $this->end_controls_section();

        // Style Section

    }

    protected function render()
    {

        $settings = $this->get_settings_for_display();

        if (!\Elementor\Plugin::$instance->editor->is_edit_mode()) {

            // Switch case for modal body content
            switch ($settings['bookingor_starter_bookings']) {
                case 'design_service':
                    wp_enqueue_style($this->plugin_name . '-design-service', plugin_dir_url(dirname(dirname(__FILE__))) . 'Frontend/assets/css/design-start/design-service.css', [], $this->version, "all");
                    wp_enqueue_style($this->plugin_name . '-bootstrap', plugin_dir_url(dirname(dirname(__FILE__))) . 'includes/bootstrap/bootstrap.min.css', [], '5.3.3', 'all');
                    wp_enqueue_style('jquery-ui-slider', plugin_dir_url(dirname(dirname(__FILE__))) . 'includes/jquery/jquery-ui.css', [], '1.12.1', 'all');
                    wp_enqueue_script($this->plugin_name . '-bootstrap', plugin_dir_url(dirname(dirname(__FILE__))) . 'includes/bootstrap/bootstrap.bundle.min.js', ['jquery'], '5.3.3', true);
                    wp_enqueue_script($this->plugin_name . 'starter-design', plugin_dir_url(dirname(dirname(__FILE__))) . 'Frontend/assets/js/design-service/design-service-homepage.js', ['jquery'], $this->version, true);

                    echo do_shortcode('[BOOKINGOR_STARTER view="service" ]');
                    break;
                case 'design_staff':
                    wp_enqueue_style($this->plugin_name . '-design-staff', plugin_dir_url(dirname(dirname(__FILE__))) . 'Frontend/assets/css/design-start/design-staff.css', [], $this->version, "all");
                    wp_enqueue_style($this->plugin_name . '-bootstrap', plugin_dir_url(dirname(dirname(__FILE__))) . 'includes/bootstrap/bootstrap.min.css', [], '5.3.3', 'all');
                    wp_enqueue_style('jquery-ui-slider', plugin_dir_url(dirname(dirname(__FILE__))) . 'includes/jquery/jquery-ui.css', [], '1.12.1', 'all');
                    wp_enqueue_script($this->plugin_name . 'starter-design-js', plugin_dir_url(dirname(dirname(__FILE__))) . 'Frontend/assets/js/design-4/design-4.js', ['jquery'], $this->version, true);

                    wp_enqueue_script($this->plugin_name . '-bootstrap', plugin_dir_url(dirname(dirname(__FILE__))) . 'includes/bootstrap/bootstrap.bundle.min.js', ['jquery'], '5.3.3', true);

                    echo do_shortcode('[BOOKINGOR_STARTER view="staff" ]');
                    break;
                case 'design_category':
                    wp_enqueue_style($this->plugin_name . '-design-3', plugin_dir_url(dirname(dirname(__FILE__))) . 'Frontend/assets/css/design-3/design-3.css', [], $this->version, "all");
                    wp_enqueue_style($this->plugin_name . '-bootstrap', plugin_dir_url(dirname(dirname(__FILE__))) . 'includes/bootstrap/bootstrap.min.css', [], '5.3.3', 'all');
                    wp_enqueue_style('jquery-ui-slider', plugin_dir_url(dirname(dirname(__FILE__))) . 'includes/jquery/jquery-ui.css', [], '1.12.1', 'all');
                    wp_enqueue_script($this->plugin_name . '-design-3', plugin_dir_url(dirname(dirname(__FILE__))) . 'Frontend/assets/js/design-3/design-3.js', ['jquery'], $this->version, true);

                    wp_enqueue_script($this->plugin_name . '-bootstrap', plugin_dir_url(dirname(dirname(__FILE__))) . 'includes/bootstrap/bootstrap.bundle.min.js', ['jquery'], '5.3.3', true);

                    echo do_shortcode('[BOOKINGOR_STARTER view="category" ]');
                    break;
                case 'design_6':
                    wp_enqueue_style($this->plugin_name . '-design-6', plugin_dir_url(dirname(dirname(__FILE__))) . 'Frontend/assets/css/design-6/design-6.css', [], $this->version, "all");
                    wp_enqueue_style($this->plugin_name . '-bootstrap', plugin_dir_url(dirname(dirname(__FILE__))) . 'includes/bootstrap/bootstrap.min.css', [], '5.3.3', 'all');
                    wp_enqueue_style('jquery-ui-slider', plugin_dir_url(dirname(dirname(__FILE__))) . 'includes/jquery/jquery-ui.css', [], '1.12.1', 'all');
                    wp_enqueue_script($this->plugin_name . '-design-6', plugin_dir_url(dirname(dirname(__FILE__))) . 'Frontend/assets/js/design-6/design-6.js', ['jquery'], $this->version, true);

                    wp_enqueue_script($this->plugin_name . '-bootstrap', plugin_dir_url(dirname(dirname(__FILE__))) . 'includes/bootstrap/bootstrap.bundle.min.js', ['jquery'], '5.3.3', true);

                    echo do_shortcode('[BOOKINGOR_DESIGN_6]');
                    break;
                default:
                    echo 'Default modal content';
                    break;
            }
        }
    }

    protected function _content_template()
    {

?>
        <#

            if (typeof settings==='undefined' || !settings) {
            var settings={};
            }

            var designs=settings.bookingor_starter_bookings || 'design_service' ;
            var shortcodeText='Select Shortcode from Menu' ;

            switch (designs) {
            case 'design_service' :
            shortcodeText='[BOOKINGOR_STARTER view="service" ]' ;
            break;
            case 'design_staff' :
            shortcodeText='[BOOKINGOR_STARTER view="staff" ]' ;
            break;
            case 'design_category' :
            shortcodeText='[BOOKINGOR_STARTER view="category" ]' ;
            break;
            default:
            shortcodeText='[BOOKINGOR_STARTER view="service" ]' ;
            break;
            }
            #>
            <div class="bookingor-shortcode-preview">{{{ shortcodeText }}}</div>
    <?php
    }
}
