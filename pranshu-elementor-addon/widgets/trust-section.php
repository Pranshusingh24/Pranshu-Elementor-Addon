<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class PEA_Widget_Trust_Section extends \Elementor\Widget_Base {

    public function get_name()        { return 'pea_trust_section'; }
    public function get_title()       { return __( 'Trust Section', 'pranshu-elementor-addon' ); }
    public function get_icon()        { return 'eicon-counter'; }
    public function get_categories()  { return [ 'pranshu-widgets' ]; }

    protected function register_controls() {

        // ── CONTENT ──────────────────────────────────────────────────
        $this->start_controls_section( 'section_trust_heading', [
            'label' => __( 'Heading', 'pranshu-elementor-addon' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ] );

            $this->add_control( 'trust_heading', [
                'label'   => __( 'Section Heading', 'pranshu-elementor-addon' ),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => 'Trusted by Businesses & Entrepreneurs Worldwide',
            ] );

        $this->end_controls_section();

        // Repeater for stats
        $this->start_controls_section( 'section_trust_stats', [
            'label' => __( 'Stats', 'pranshu-elementor-addon' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ] );

            $repeater = new \Elementor\Repeater();

            $repeater->add_control( 'stat_number', [
                'label'   => __( 'Number', 'pranshu-elementor-addon' ),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => '30+',
            ] );

            $repeater->add_control( 'stat_label', [
                'label'   => __( 'Label', 'pranshu-elementor-addon' ),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => 'Happy Clients',
            ] );

            $this->add_control( 'trust_stats', [
                'label'       => __( 'Stats List', 'pranshu-elementor-addon' ),
                'type'        => \Elementor\Controls_Manager::REPEATER,
                'fields'      => $repeater->get_controls(),
                'default'     => [
                    [ 'stat_number' => '30+',  'stat_label' => 'Happy Clients' ],
                    [ 'stat_number' => '50+',  'stat_label' => 'Projects Delivered' ],
                    [ 'stat_number' => '4+',   'stat_label' => 'Countries Served' ],
                    [ 'stat_number' => '24/7', 'stat_label' => 'Support & Maintenance' ],
                ],
                'title_field' => '{{{ stat_number }}} – {{{ stat_label }}}',
            ] );

        $this->end_controls_section();

        // ── STYLE ────────────────────────────────────────────────────
        $this->start_controls_section( 'section_trust_style', [
            'label' => __( 'Typography & Colors', 'pranshu-elementor-addon' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ] );

            $this->add_control( 'heading_color', [
                'label'     => __( 'Heading Color', 'pranshu-elementor-addon' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [ '{{WRAPPER}} .trust-content > p' => 'color: {{VALUE}};' ],
            ] );

            $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
                'name'     => 'heading_typography',
                'label'    => __( 'Heading Typography', 'pranshu-elementor-addon' ),
                'selector' => '{{WRAPPER}} .trust-content > p',
            ] );

            $this->add_control( 'number_color', [
                'label'     => __( 'Stat Number Color', 'pranshu-elementor-addon' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [ '{{WRAPPER}} .trust-stat .number' => 'color: {{VALUE}};' ],
            ] );

            $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
                'name'     => 'number_typography',
                'label'    => __( 'Number Typography', 'pranshu-elementor-addon' ),
                'selector' => '{{WRAPPER}} .trust-stat .number',
            ] );

            $this->add_control( 'label_color', [
                'label'     => __( 'Stat Label Color', 'pranshu-elementor-addon' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [ '{{WRAPPER}} .trust-stat .label' => 'color: {{VALUE}};' ],
            ] );

            $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
                'name'     => 'label_typography',
                'label'    => __( 'Label Typography', 'pranshu-elementor-addon' ),
                'selector' => '{{WRAPPER}} .trust-stat .label',
            ] );

        $this->end_controls_section();
    }

    protected function render() {
        $s = $this->get_settings_for_display();
        ?>
        <section class="trust-section">
          <div class="container">
            <div class="trust-content">
              <p><?php echo esc_html( $s['trust_heading'] ); ?></p>
              <div class="trust-stats">
                <?php foreach ( $s['trust_stats'] as $stat ) : ?>
                  <div class="trust-stat fade-in">
                    <span class="number"><?php echo esc_html( $stat['stat_number'] ); ?></span>
                    <span class="label"><?php echo esc_html( $stat['stat_label'] ); ?></span>
                  </div>
                <?php endforeach; ?>
              </div>
            </div>
          </div>
        </section>
        <?php
    }
}
