<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class PEA_Widget_CTA_Section extends \Elementor\Widget_Base {

    public function get_name()        { return 'pea_cta_section'; }
    public function get_title()       { return __( 'CTA Section', 'pranshu-elementor-addon' ); }
    public function get_icon()        { return 'eicon-call-to-action'; }
    public function get_categories()  { return [ 'pranshu-widgets' ]; }

    protected function register_controls() {

        // ── CONTENT ──────────────────────────────────────────────────
        $this->start_controls_section( 'section_cta_content', [
            'label' => __( 'CTA Content', 'pranshu-elementor-addon' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ] );

            $this->add_control( 'cta_heading', [
                'label'   => __( 'Heading', 'pranshu-elementor-addon' ),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => 'Ready to Bring Your Ideas to Life?',
            ] );

            $this->add_control( 'cta_subtext', [
                'label'   => __( 'Subtext', 'pranshu-elementor-addon' ),
                'type'    => \Elementor\Controls_Manager::TEXTAREA,
                'default' => 'Have an idea for a website, app, or AI project? Reach out now',
            ] );

            $this->add_control( 'cta_btn_text', [
                'label'   => __( 'Button Label', 'pranshu-elementor-addon' ),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => 'Start on WhatsApp',
            ] );

            $this->add_control( 'cta_btn_url', [
                'label'   => __( 'WhatsApp URL', 'pranshu-elementor-addon' ),
                'type'    => \Elementor\Controls_Manager::URL,
                'default' => [
                    'url'         => 'https://wa.me/+917389723757?text=Hi%20Pranshu!%20I%20visited%20your%20portfolio%20and%20would%20like%20to%20discuss%20a%20project.',
                    'is_external' => true,
                    'nofollow'    => true,
                ],
            ] );

            $this->add_control( 'cta_icon_url', [
                'label'       => __( 'Lord Icon JSON URL', 'pranshu-elementor-addon' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'https://cdn.lordicon.com/dnphlhar.json',
                'description' => __( 'URL of the LordIcon JSON animation.', 'pranshu-elementor-addon' ),
            ] );

        $this->end_controls_section();

        // ── STYLE ────────────────────────────────────────────────────
        $this->start_controls_section( 'section_style', [
            'label' => __( 'Typography & Colors', 'pranshu-elementor-addon' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ] );

            $this->add_control( 'heading_color', [
                'label'     => __( 'Heading Color', 'pranshu-elementor-addon' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [ '{{WRAPPER}} .cta-content h2' => 'color: {{VALUE}};' ],
            ] );

            $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
                'name'     => 'heading_typography',
                'selector' => '{{WRAPPER}} .cta-content h2',
            ] );

            $this->add_control( 'subtext_color', [
                'label'     => __( 'Subtext Color', 'pranshu-elementor-addon' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [ '{{WRAPPER}} .cta-content p' => 'color: {{VALUE}};' ],
            ] );

            $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
                'name'     => 'subtext_typography',
                'selector' => '{{WRAPPER}} .cta-content p',
            ] );

            $this->add_control( 'btn_bg_color', [
                'label'     => __( 'Button Background', 'pranshu-elementor-addon' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [ '{{WRAPPER}} .whatsapp-btn' => 'background-color: {{VALUE}};' ],
            ] );

            $this->add_control( 'btn_text_color', [
                'label'     => __( 'Button Text Color', 'pranshu-elementor-addon' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [ '{{WRAPPER}} .whatsapp-btn' => 'color: {{VALUE}};' ],
            ] );

            $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
                'name'     => 'btn_typography',
                'selector' => '{{WRAPPER}} .whatsapp-btn',
            ] );

        $this->end_controls_section();
    }

    protected function render() {
        $s   = $this->get_settings_for_display();
        $url = isset( $s['cta_btn_url']['url'] ) ? esc_url( $s['cta_btn_url']['url'] ) : '#';
        $rel = ! empty( $s['cta_btn_url']['nofollow'] ) ? ' rel="noopener noreferrer nofollow"' : ' rel="noopener noreferrer"';
        ?>
        <section class="cta-section">
          <div class="container">
            <div class="cta-content">
              <h2><?php echo esc_html( $s['cta_heading'] ); ?></h2>
              <p><?php echo esc_html( $s['cta_subtext'] ); ?></p>
              <a href="<?php echo $url; ?>" class="whatsapp-btn" target="_blank"<?php echo $rel; ?>>
                <span class="icon">
                  <lord-icon
                    src="<?php echo esc_url( $s['cta_icon_url'] ); ?>"
                    trigger="morph"
                    state="morph-circle"
                    colors="primary:#ffffff,secondary:#ffffff"
                    style="width:50px;height:50px">
                  </lord-icon>
                </span>
                <span><?php echo esc_html( $s['cta_btn_text'] ); ?></span>
              </a>
            </div>
          </div>
        </section>
        <?php
    }
}
