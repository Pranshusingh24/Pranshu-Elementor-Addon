<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class PEA_Widget_Why_Work_With_Me extends \Elementor\Widget_Base {

    public function get_name()        { return 'pea_why_work_with_me'; }
    public function get_title()       { return __( 'Why Work With Me', 'pranshu-elementor-addon' ); }
    public function get_icon()        { return 'eicon-check-circle'; }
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
                'default' => 'Why Work With Me',
            ] );

            $this->add_control( 'section_subtitle', [
                'label'   => __( 'Subtitle', 'pranshu-elementor-addon' ),
                'type'    => \Elementor\Controls_Manager::TEXTAREA,
                'default' => 'Full-stack expertise, performance-driven solutions, and client-focused support for measurable results.',
            ] );

        $this->end_controls_section();

        $this->start_controls_section( 'section_cards', [
            'label' => __( 'Process Cards', 'pranshu-elementor-addon' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ] );

            $repeater = new \Elementor\Repeater();

            $repeater->add_control( 'card_icon', [
                'label'   => __( 'Icon', 'pranshu-elementor-addon' ),
                'type'    => \Elementor\Controls_Manager::ICONS,
                'default' => [ 'value' => 'fas fa-search', 'library' => 'fa-solid' ],
            ] );

            $repeater->add_control( 'card_title', [
                'label'   => __( 'Title', 'pranshu-elementor-addon' ),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => 'Step Title',
            ] );

            $repeater->add_control( 'card_desc', [
                'label'   => __( 'Description', 'pranshu-elementor-addon' ),
                'type'    => \Elementor\Controls_Manager::TEXTAREA,
                'default' => 'Step description here.',
            ] );

            $this->add_control( 'process_cards', [
                'label'       => __( 'Cards', 'pranshu-elementor-addon' ),
                'type'        => \Elementor\Controls_Manager::REPEATER,
                'fields'      => $repeater->get_controls(),
                'default'     => [
                    [
                        'card_icon'  => [ 'value' => 'fas fa-compass-drafting', 'library' => 'fa-solid' ],
                        'card_title' => 'Research & Discovery (RND)',
                        'card_desc'  => 'Understand your business, audience, and define project goals.',
                    ],
                    [
                        'card_icon'  => [ 'value' => 'fas fa-pen-to-square', 'library' => 'fa-solid' ],
                        'card_title' => 'Design & UI/UX Overview',
                        'card_desc'  => 'Create wireframes and pixel-perfect UI/UX mockups for seamless user experience.',
                    ],
                    [
                        'card_icon'  => [ 'value' => 'fas fa-code', 'library' => 'fa-solid' ],
                        'card_title' => 'Development',
                        'card_desc'  => 'Transform designs into responsive, secure, and high-performing frontend and backend digital solutions.',
                    ],
                    [
                        'card_icon'  => [ 'value' => 'fas fa-rocket', 'library' => 'fa-solid' ],
                        'card_title' => 'Deployment & Testing',
                        'card_desc'  => 'Launch the project with thorough testing, optimization, and ongoing support.',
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
                'selector' => '{{WRAPPER}} .section-header h2',
            ] );

            $this->add_control( 'card_title_color', [
                'label'     => __( 'Card Title Color', 'pranshu-elementor-addon' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [ '{{WRAPPER}} .feature-card h3' => 'color: {{VALUE}};' ],
            ] );

            $this->add_control( 'card_desc_color', [
                'label'     => __( 'Card Description Color', 'pranshu-elementor-addon' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [ '{{WRAPPER}} .feature-card p' => 'color: {{VALUE}};' ],
            ] );

            $this->add_control( 'icon_color', [
                'label'     => __( 'Icon Color', 'pranshu-elementor-addon' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [ '{{WRAPPER}} .feature-icon i' => 'color: {{VALUE}};' ],
            ] );

        $this->end_controls_section();
    }

    protected function render() {
        $s = $this->get_settings_for_display();
        ?>
        <section class="features" id="solutions">
          <div class="container">
            <div class="section-header">
              <h2><?php echo esc_html( $s['section_title'] ); ?></h2>
              <p><?php echo esc_html( $s['section_subtitle'] ); ?></p>
            </div>
            <div class="features-grid">
              <?php foreach ( $s['process_cards'] as $card ) : ?>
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
