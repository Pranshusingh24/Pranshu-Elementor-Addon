<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class PEA_Widget_What_I_Do extends \Elementor\Widget_Base {

    public function get_name()        { return 'pea_what_i_do'; }
    public function get_title()       { return __( 'What I Do Section', 'pranshu-elementor-addon' ); }
    public function get_icon()        { return 'eicon-services'; }
    public function get_categories()  { return [ 'pranshu-widgets' ]; }

    protected function register_controls() {

        // ── CONTENT ──────────────────────────────────────────────────
        $this->start_controls_section( 'section_header', [
            'label' => __( 'Section Header', 'pranshu-elementor-addon' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ] );

            $this->add_control( 'section_title', [
                'label'   => __( 'Title', 'pranshu-elementor-addon' ),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => 'What I Do',
            ] );

            $this->add_control( 'section_subtitle', [
                'label'   => __( 'Subtitle', 'pranshu-elementor-addon' ),
                'type'    => \Elementor\Controls_Manager::TEXTAREA,
                'default' => 'Deliver end-to-end web, eCommerce, and AI-powered solutions tailored to your business goals.',
            ] );

        $this->end_controls_section();

        // Repeater for feature cards
        $this->start_controls_section( 'section_cards', [
            'label' => __( 'Feature Cards', 'pranshu-elementor-addon' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ] );

            $repeater = new \Elementor\Repeater();

            $repeater->add_control( 'card_icon', [
                'label'   => __( 'Icon (FA class)', 'pranshu-elementor-addon' ),
                'type'    => \Elementor\Controls_Manager::ICONS,
                'default' => [ 'value' => 'fab fa-wordpress', 'library' => 'fa-brands' ],
            ] );

            $repeater->add_control( 'card_title', [
                'label'   => __( 'Card Title', 'pranshu-elementor-addon' ),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => 'Service Title',
            ] );

            $repeater->add_control( 'card_desc', [
                'label'   => __( 'Card Description', 'pranshu-elementor-addon' ),
                'type'    => \Elementor\Controls_Manager::TEXTAREA,
                'default' => 'Short description of the service.',
            ] );

            $this->add_control( 'feature_cards', [
                'label'       => __( 'Cards', 'pranshu-elementor-addon' ),
                'type'        => \Elementor\Controls_Manager::REPEATER,
                'fields'      => $repeater->get_controls(),
                'default'     => [
                    [
                        'card_icon'  => [ 'value' => 'fab fa-wordpress', 'library' => 'fa-brands' ],
                        'card_title' => 'Custom WordPress Themes & Plugins',
                        'card_desc'  => 'Tailored solutions to match your brand identity and deliver seamless user experiences.',
                    ],
                    [
                        'card_icon'  => [ 'value' => 'fab fa-shopify', 'library' => 'fa-brands' ],
                        'card_title' => 'Shopify Stores',
                        'card_desc'  => 'Build and customize high-converting, scalable eCommerce platforms.',
                    ],
                    [
                        'card_icon'  => [ 'value' => 'fab fa-react', 'library' => 'fa-brands' ],
                        'card_title' => 'React-Based Applications',
                        'card_desc'  => 'Modern, responsive web apps with dynamic UI and powerful functionality.',
                    ],
                    [
                        'card_icon'  => [ 'value' => 'fas fa-robot', 'library' => 'fa-solid' ],
                        'card_title' => 'AI-Powered Projects',
                        'card_desc'  => 'Implement intelligent features, automation, and analytics to enhance your digital products.',
                    ],
                ],
                'title_field' => '{{{ card_title }}}',
            ] );

        $this->end_controls_section();

        // ── STYLE ────────────────────────────────────────────────────
        $this->start_controls_section( 'section_style', [
            'label' => __( 'Typography & Colors', 'pranshu-elementor-addon' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ] );

            $this->add_control( 'title_color', [
                'label'     => __( 'Section Title Color', 'pranshu-elementor-addon' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [ '{{WRAPPER}} .section-header h2' => 'color: {{VALUE}};' ],
            ] );

            $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
                'name'     => 'title_typography',
                'label'    => __( 'Section Title Typography', 'pranshu-elementor-addon' ),
                'selector' => '{{WRAPPER}} .section-header h2',
            ] );

            $this->add_control( 'subtitle_color', [
                'label'     => __( 'Subtitle Color', 'pranshu-elementor-addon' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [ '{{WRAPPER}} .section-header p' => 'color: {{VALUE}};' ],
            ] );

            $this->add_control( 'card_title_color', [
                'label'     => __( 'Card Title Color', 'pranshu-elementor-addon' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [ '{{WRAPPER}} .feature-card h3' => 'color: {{VALUE}};' ],
            ] );

            $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
                'name'     => 'card_title_typography',
                'label'    => __( 'Card Title Typography', 'pranshu-elementor-addon' ),
                'selector' => '{{WRAPPER}} .feature-card h3',
            ] );

            $this->add_control( 'card_desc_color', [
                'label'     => __( 'Card Description Color', 'pranshu-elementor-addon' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [ '{{WRAPPER}} .feature-card p' => 'color: {{VALUE}};' ],
            ] );

            $this->add_control( 'card_icon_color', [
                'label'     => __( 'Icon Color', 'pranshu-elementor-addon' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [ '{{WRAPPER}} .feature-icon i' => 'color: {{VALUE}};' ],
            ] );

        $this->end_controls_section();
    }

    protected function render() {
        $s = $this->get_settings_for_display();
        ?>
        <section class="features" id="features">
          <div class="container">
            <div class="section-header">
              <h2><?php echo esc_html( $s['section_title'] ); ?></h2>
              <p><?php echo esc_html( $s['section_subtitle'] ); ?></p>
            </div>
            <div class="features-grid">
              <?php foreach ( $s['feature_cards'] as $card ) : ?>
                <div class="feature-card fade-in">
                  <div class="feature-icon">
                    <?php \Elementor\Icons_Manager::render_icon( $card['card_icon'], [ 'aria-hidden' => 'true' ] ); ?>
                  </div>
                  <h3><?php echo esc_html( $card['card_title'] ); ?></h3>
                  <p><?php echo esc_html( $card['card_desc'] ); ?></p>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        </section>
        <?php
    }
}
