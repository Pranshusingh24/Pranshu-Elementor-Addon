<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class PEA_Widget_Testimonials_Section extends \Elementor\Widget_Base {

    public function get_name()        { return 'pea_testimonials_section'; }
    public function get_title()       { return __( 'Testimonials Section', 'pranshu-elementor-addon' ); }
    public function get_icon()        { return 'eicon-testimonial'; }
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
                'default' => 'What Our Clients Are Saying',
            ] );

            $this->add_control( 'section_subtitle', [
                'label'   => __( 'Subtitle', 'pranshu-elementor-addon' ),
                'type'    => \Elementor\Controls_Manager::TEXTAREA,
                'default' => 'Join thousands of satisfied clients who are achieving success with our digital solutions.',
            ] );

        $this->end_controls_section();

        $this->start_controls_section( 'section_testimonials', [
            'label' => __( 'Testimonials', 'pranshu-elementor-addon' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ] );

            $repeater = new \Elementor\Repeater();

            $repeater->add_control( 'testimonial_quote', [
                'label'   => __( 'Quote', 'pranshu-elementor-addon' ),
                'type'    => \Elementor\Controls_Manager::TEXTAREA,
                'default' => 'Great work and professional service!',
                'rows'    => 4,
            ] );

            $repeater->add_control( 'author_initials', [
                'label'       => __( 'Author Initials (Avatar)', 'pranshu-elementor-addon' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'AR',
                'description' => __( '2 letters shown in the avatar circle.', 'pranshu-elementor-addon' ),
            ] );

            $repeater->add_control( 'author_name', [
                'label'   => __( 'Author Name', 'pranshu-elementor-addon' ),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => 'Client Name',
            ] );

            $repeater->add_control( 'author_role', [
                'label'   => __( 'Author Role / Company', 'pranshu-elementor-addon' ),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => 'Founder of Company',
            ] );

            $this->add_control( 'testimonials', [
                'label'       => __( 'Testimonials List', 'pranshu-elementor-addon' ),
                'type'        => \Elementor\Controls_Manager::REPEATER,
                'fields'      => $repeater->get_controls(),
                'default'     => [
                    [
                        'testimonial_quote' => '"From design to deployment, the process was smooth and professional. Highly recommend!"',
                        'author_initials'   => 'AR',
                        'author_name'       => 'Aisha R',
                        'author_role'       => 'Founder of GreenFarm',
                    ],
                    [
                        'testimonial_quote' => '"The AI features implemented in our platform really transformed our business workflow. Excellent work!"',
                        'author_initials'   => 'RS',
                        'author_name'       => 'Rahul S',
                        'author_role'       => 'Director at FinSolve',
                    ],
                    [
                        'testimonial_quote' => '"Pranshu developed our medical website with precision and care, making it user-friendly and professional — our patients love it!"',
                        'author_initials'   => 'DN',
                        'author_name'       => 'Dr. Neha S',
                        'author_role'       => 'Cosmotouch Clinic',
                    ],
                ],
                'title_field' => '{{{ author_name }}} – {{{ author_role }}}',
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

            $this->add_control( 'quote_color', [
                'label'     => __( 'Quote Text Color', 'pranshu-elementor-addon' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [ '{{WRAPPER}} .testimonial-content p' => 'color: {{VALUE}};' ],
            ] );

            $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
                'name'     => 'quote_typography',
                'selector' => '{{WRAPPER}} .testimonial-content p',
            ] );

            $this->add_control( 'author_name_color', [
                'label'     => __( 'Author Name Color', 'pranshu-elementor-addon' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [ '{{WRAPPER}} .author-info h4' => 'color: {{VALUE}};' ],
            ] );

            $this->add_control( 'author_role_color', [
                'label'     => __( 'Author Role Color', 'pranshu-elementor-addon' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [ '{{WRAPPER}} .author-info p' => 'color: {{VALUE}};' ],
            ] );

            $this->add_control( 'avatar_bg_color', [
                'label'     => __( 'Avatar Background Color', 'pranshu-elementor-addon' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [ '{{WRAPPER}} .author-avatar' => 'background-color: {{VALUE}};' ],
            ] );

            $this->add_control( 'avatar_text_color', [
                'label'     => __( 'Avatar Text Color', 'pranshu-elementor-addon' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [ '{{WRAPPER}} .author-avatar' => 'color: {{VALUE}};' ],
            ] );

        $this->end_controls_section();
    }

    protected function render() {
        $s = $this->get_settings_for_display();
        ?>
        <section class="testimonials" id="testimonials">
          <div class="container">
            <div class="section-header">
              <h2><?php echo esc_html( $s['section_title'] ); ?></h2>
              <p><?php echo esc_html( $s['section_subtitle'] ); ?></p>
            </div>
            <div class="testimonials-grid">
              <?php foreach ( $s['testimonials'] as $t ) : ?>
                <div class="testimonial-card fade-in">
                  <div class="testimonial-content">
                    <p><?php echo esc_html( $t['testimonial_quote'] ); ?></p>
                  </div>
                  <div class="testimonial-author">
                    <div class="author-avatar"><?php echo esc_html( $t['author_initials'] ); ?></div>
                    <div class="author-info">
                      <h4><?php echo esc_html( $t['author_name'] ); ?></h4>
                      <p><?php echo esc_html( $t['author_role'] ); ?></p>
                    </div>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        </section>
        <?php
    }
}
