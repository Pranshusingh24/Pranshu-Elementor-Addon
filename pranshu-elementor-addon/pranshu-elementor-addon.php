<?php
/**
 * Plugin Name: Pranshu Elementor Addon
 * Description: A custom Elementor addon plugin that converts every section of any page into a fully editable Elementor widget. No coding required — edit all text, colors, typography, links, and repeatable items directly from the Elementor panel.
 * Version:     1.0.0
 * Author:      Pranshu Singh
 * Text Domain: pranshu-elementor-addon
 */

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'PEA_VERSION', '1.0.0' );
define( 'PEA_PATH',    plugin_dir_path( __FILE__ ) );
define( 'PEA_URL',     plugin_dir_url( __FILE__ ) );

final class Pranshu_Elementor_Addon {

    private static $_instance = null;

    public static function instance() {
        if ( is_null( self::$_instance ) ) {
            self::$_instance = new self();
        }
        return self::$_instance;
    }

    public function __construct() {
        add_action( 'plugins_loaded', [ $this, 'init' ] );
    }

    public function init() {
        if ( ! did_action( 'elementor/loaded' ) ) {
            add_action( 'admin_notices', [ $this, 'admin_notice_missing_elementor' ] );
            return;
        }
        add_action( 'elementor/elements/categories_registered', [ $this, 'register_category' ] );
        add_action( 'elementor/widgets/register', [ $this, 'register_widgets' ] );
    }

    public function register_category( $elements_manager ) {
        $elements_manager->add_category( 'pranshu-widgets', [
            'title' => __( 'Pranshu Widgets', 'pranshu-elementor-addon' ),
            'icon'  => 'fa fa-plug',
        ] );
    }

    public function register_widgets( $widgets_manager ) {
        $widgets = [
            'hero-section'          => 'PEA_Widget_Hero_Section',
            'trust-section'         => 'PEA_Widget_Trust_Section',
            'what-i-do-section'     => 'PEA_Widget_What_I_Do',
            'why-work-with-me'      => 'PEA_Widget_Why_Work_With_Me',
            'portfolio-section'     => 'PEA_Widget_Portfolio_Section',
            'testimonials-section'  => 'PEA_Widget_Testimonials_Section',
            'cta-section'           => 'PEA_Widget_CTA_Section',
        ];
        foreach ( $widgets as $file => $class ) {
            $path = PEA_PATH . 'widgets/' . $file . '.php';
            if ( file_exists( $path ) ) {
                require_once $path;
                $widgets_manager->register( new $class() );
            }
        }
    }

    public function admin_notice_missing_elementor() {
        echo '<div class="notice notice-error"><p><strong>Pranshu Elementor Addon</strong> requires <strong>Elementor</strong> to be installed and activated.</p></div>';
    }
}

Pranshu_Elementor_Addon::instance();
