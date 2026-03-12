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


class BookingorElementorTemplateWidget extends Widget_Base
{
    public $version =   BOOKINGOR_VERSION;
    public $plugin_name = 'bookingor';

    public function get_name()
    {
        return 'bookingor_design_template_widget';
    }

    public function get_title()
    {
        return __('Bookingor UI Designs', 'bookingor');
    }


    public function get_icon()
    {
        return 'eicon-kit-parts';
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
            'bookingor_design_bookings',
            [
                'label' => __('Bookingor Designs', 'bookingor'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'design_one' => __('Design 1', 'bookingor'),
                    'design_two' => __('Design 2', 'bookingor'),
                    'design_three' => __('Design 3', 'bookingor'),
                    'design_four' => __('Design 4', 'bookingor'),
                    'design_five' => __('Design 5', 'bookingor'),
                    'design_six' => __('Design 6', 'bookingor'),
                ],
                'default' => 'design_two',
            ]
        );

        $this->end_controls_section();

        // Style Section

    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();

        $settings['content'] = '[BOOKINGOR_DESIGN_2]'; // Set the content property



        if (!\Elementor\Plugin::$instance->editor->is_edit_mode()) {
            wp_enqueue_style($this->plugin_name . '-design-2', plugin_dir_url(dirname(dirname(__FILE__))) . 'Frontend/assets/css/design-2/design-2.css', [], $this->version, "all");
            wp_enqueue_style($this->plugin_name . '-bootstrap', plugin_dir_url(dirname(dirname(__FILE__))) . 'includes/bootstrap/bootstrap.min.css', [], '5.3.3', 'all');
            wp_enqueue_style('jquery-ui-slider', plugin_dir_url(dirname(dirname(__FILE__))) . 'includes/jquery/jquery-ui.css', [], '1.12.1', 'all');
            wp_enqueue_script($this->plugin_name . '-design-2-js', plugin_dir_url(dirname(dirname(__FILE__))) . 'Frontend/assets/js/design-2/design-2.js', ['jquery'], $this->version, true);
        }
        // Switch case for modal body content
        switch ($settings['bookingor_design_bookings']) {
            case 'design_one':
                wp_enqueue_style($this->plugin_name . '-design-1', plugin_dir_url(dirname(dirname(__FILE__))) . 'Frontend/assets/css/design-1/design-1.css', [], $this->version, "all");
                wp_enqueue_style($this->plugin_name . '-bootstrap', plugin_dir_url(dirname(dirname(__FILE__))) . 'includes/bootstrap/bootstrap.min.css', [], '5.3.3', 'all');
                wp_enqueue_style('jquery-ui-slider', plugin_dir_url(dirname(dirname(__FILE__))) . 'includes/jquery/jquery-ui.css', [], '1.12.1', 'all');
                wp_enqueue_script($this->plugin_name . '-bootstrap', plugin_dir_url(dirname(dirname(__FILE__))) . 'includes/bootstrap/bootstrap.bundle.min.js', ['jquery'], '5.3.3', true);
                wp_enqueue_script($this->plugin_name . '-design-1', plugin_dir_url(dirname(dirname(__FILE__))) . 'Frontend/assets/js/design-1/design-1.js', ['jquery'], $this->version, true);

                echo do_shortcode('[BOOKINGOR_DESIGN_1]');
                break;
            case 'design_two':
                wp_enqueue_style($this->plugin_name . '-design-2', plugin_dir_url(dirname(dirname(__FILE__))) . 'Frontend/assets/css/design-2/design-2.css', [], $this->version, "all");
                wp_enqueue_style($this->plugin_name . '-bootstrap', plugin_dir_url(dirname(dirname(__FILE__))) . 'includes/bootstrap/bootstrap.min.css', [], '5.3.3', 'all');
                wp_enqueue_style('jquery-ui-slider', plugin_dir_url(dirname(dirname(__FILE__))) . 'includes/jquery/jquery-ui.css', [], '1.12.1', 'all');
                wp_enqueue_script($this->plugin_name . '-design-2-js', plugin_dir_url(dirname(dirname(__FILE__))) . 'Frontend/assets/js/design-2/design-2.js', ['jquery'], $this->version, true);

                wp_enqueue_script($this->plugin_name . '-bootstrap', plugin_dir_url(dirname(dirname(__FILE__))) . 'includes/bootstrap/bootstrap.bundle.min.js', ['jquery'], '5.3.3', true);

                echo do_shortcode('[BOOKINGOR_DESIGN_2]');
                break;
            case 'design_three':
                wp_enqueue_style($this->plugin_name . '-design-3', plugin_dir_url(dirname(dirname(__FILE__))) . 'Frontend/assets/css/design-3/design-3.css', [], $this->version, "all");
                wp_enqueue_style($this->plugin_name . '-bootstrap', plugin_dir_url(dirname(dirname(__FILE__))) . 'includes/bootstrap/bootstrap.min.css', [], '5.3.3', 'all');
                wp_enqueue_style('jquery-ui-slider', plugin_dir_url(dirname(dirname(__FILE__))) . 'includes/jquery/jquery-ui.css', [], '1.12.1', 'all');
                wp_enqueue_script($this->plugin_name . '-design-3', plugin_dir_url(dirname(dirname(__FILE__))) . 'Frontend/assets/js/design-3/design-3.js', ['jquery'], $this->version, true);

                wp_enqueue_script($this->plugin_name . '-bootstrap', plugin_dir_url(dirname(dirname(__FILE__))) . 'includes/bootstrap/bootstrap.bundle.min.js', ['jquery'], '5.3.3', true);

                echo do_shortcode('[BOOKINGOR_DESIGN_3]');
                break;
            case 'design_four':
                wp_enqueue_style($this->plugin_name . '-bootstraps', plugin_dir_url(dirname(dirname(__FILE__))) . 'includes/bootstrap/bootstrap.min.css', [], '5.3.3', 'all');
                wp_enqueue_style($this->plugin_name . '-design-4', plugin_dir_url(dirname(dirname(__FILE__))) . 'Frontend/assets/css/design-4/design-4.css', [], $this->version, "all");
                wp_enqueue_style('jquery-ui-slider', plugin_dir_url(dirname(dirname(__FILE__))) . 'includes/jquery/jquery-ui.css', [], '1.12.1', 'all');
                wp_enqueue_script($this->plugin_name . '-design-4', plugin_dir_url(dirname(dirname(__FILE__))) . 'Frontend/assets/js/design-4/design-4.js', ['jquery'], $this->version, true);
                wp_localize_script($this->plugin_name . '-design-4', 'TCN_BIND_FRONT', array('GET_URL' => admin_url('admin-ajax.php')));
                wp_enqueue_script($this->plugin_name . '-bootstrap', plugin_dir_url(dirname(dirname(__FILE__))) . 'includes/bootstrap/bootstrap.bundle.min.js', ['jquery'], '5.3.3', true);

                echo do_shortcode('[BOOKINGOR_DESIGN_4]');
                break;
            case 'design_five':
                wp_enqueue_style($this->plugin_name . '-design-5', plugin_dir_url(dirname(dirname(__FILE__))) . 'Frontend/assets/css/design-5/design-5.css', [], $this->version, "all");
                wp_enqueue_style($this->plugin_name . '-bootstrap', plugin_dir_url(dirname(dirname(__FILE__))) . 'includes/bootstrap/bootstrap.min.css', [], '5.3.3', 'all');
                wp_enqueue_style('jquery-ui-slider', plugin_dir_url(dirname(dirname(__FILE__))) . 'includes/jquery/jquery-ui.css', [], '1.12.1', 'all');
                wp_enqueue_script($this->plugin_name . '-slick', plugin_dir_url(dirname(dirname(__FILE__))) . 'includes/slick/slick.js', ['jquery'], $this->version, true);
                wp_enqueue_script($this->plugin_name . '-bootstrap', plugin_dir_url(dirname(dirname(__FILE__))) . 'includes/bootstrap/bootstrap.bundle.min.js', ['jquery'], '5.3.3', true);

                echo do_shortcode('[BOOKINGOR_DESIGN_5]');
                break;
            case 'design_six':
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

        // }
    }

    protected function _content_template()
    {

?>
        <#
            // Guard against `settings` being undefined in some editor contexts.
            if (typeof settings==='undefined' || !settings) {
            var settings={};
            }

            var design=settings.bookingor_design_bookings || 'design_two' ;
            var shortcodeText='Select Shortcode from Menu' ;

            switch (design) {
            case 'design_one' :
            shortcodeText='[BOOKINGOR_DESIGN_1]' ;
            break;
            case 'design_two' :
            shortcodeText='[BOOKINGOR_DESIGN_2]' ;
            break;
            case 'design_three' :
            shortcodeText='[BOOKINGOR_DESIGN_3]' ;
            break;
            case 'design_four' :
            shortcodeText='[BOOKINGOR_DESIGN_4]' ;
            break;
            case 'design_five' :
            shortcodeText='[BOOKINGOR_DESIGN_5]' ;
            break;
            case 'design_six' :
            shortcodeText='[BOOKINGOR_DESIGN_6]' ;
            break;
            }
            #>
            <div class="bookingor-shortcode-preview">{{{ shortcodeText }}}</div>
    <?php
    }
}
