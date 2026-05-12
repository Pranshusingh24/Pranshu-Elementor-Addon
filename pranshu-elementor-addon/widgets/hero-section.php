<?php
/**
 * Widget: Hero Section
 * Matches: <section class="hero" id="home"> in home-template.php
 */

if ( ! defined( 'ABSPATH' ) ) exit;

class PEA_Widget_Hero_Section extends \Elementor\Widget_Base {

    public function get_name()  { return 'pea_hero_section'; }
    public function get_title() { return __( 'Hero Section', 'pranshu-elementor-addon' ); }
    public function get_icon()  { return 'eicon-banner'; }
    public function get_categories() { return [ 'pranshu-widgets' ]; }

    /* ---------------------------------------------------------------
     * CONTROLS  (all editable fields)
     * ------------------------------------------------------------- */
    protected function register_controls() {

        // ── CONTENT TAB ──────────────────────────────────────────────

        /* --- Left Column: Text --- */
        $this->start_controls_section( 'section_hero_text', [
            'label' => __( 'Hero Text', 'pranshu-elementor-addon' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ] );

            $this->add_control( 'hero_heading', [
                'label'   => __( 'Heading', 'pranshu-elementor-addon' ),
                'type'    => \Elementor\Controls_Manager::TEXTAREA,
                'default' => "India's Trusted Full-Stack Developer & Digital Solutions Partner",
                'rows'    => 3,
            ] );

            $this->add_control( 'hero_heading_highlight', [
                'label'       => __( 'Highlighted Word(s)', 'pranshu-elementor-addon' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => '',
                'description' => __( 'Optional: wrap a phrase in &lt;span&gt; manually inside Heading, or leave blank.', 'pranshu-elementor-addon' ),
            ] );

            $this->add_control( 'hero_description', [
                'label'   => __( 'Description', 'pranshu-elementor-addon' ),
                'type'    => \Elementor\Controls_Manager::TEXTAREA,
                'default' => 'Join businesses and entrepreneurs who trust me to bring their web and AI ideas to life. From custom WordPress themes and Shopify stores to React-based applications and AI-powered projects, I design and develop high-performing digital solutions tailored to your goals.',
                'rows'    => 5,
            ] );

        $this->end_controls_section();

        /* --- CTA Buttons --- */
        $this->start_controls_section( 'section_hero_buttons', [
            'label' => __( 'CTA Buttons', 'pranshu-elementor-addon' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ] );

            $this->add_control( 'btn_primary_text', [
                'label'   => __( 'Button 1 Label', 'pranshu-elementor-addon' ),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => 'Start Your Project',
            ] );

            $this->add_control( 'btn_primary_url', [
                'label'       => __( 'Button 1 URL', 'pranshu-elementor-addon' ),
                'type'        => \Elementor\Controls_Manager::URL,
                'placeholder' => '#features',
                'default'     => [ 'url' => '#features' ],
            ] );

            $this->add_control( 'btn_secondary_text', [
                'label'   => __( 'Button 2 Label', 'pranshu-elementor-addon' ),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => 'View My Work',
            ] );

            $this->add_control( 'btn_secondary_url', [
                'label'       => __( 'Button 2 URL', 'pranshu-elementor-addon' ),
                'type'        => \Elementor\Controls_Manager::URL,
                'placeholder' => '#portfolio',
                'default'     => [ 'url' => '#portfolio' ],
            ] );

        $this->end_controls_section();

        /* --- Right Column: Card --- */
        $this->start_controls_section( 'section_hero_card', [
            'label' => __( 'Hero Card (Right Side)', 'pranshu-elementor-addon' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ] );

            $this->add_control( 'card_logo', [
                'label'   => __( 'Brand Logo', 'pranshu-elementor-addon' ),
                'type'    => \Elementor\Controls_Manager::MEDIA,
                'default' => [ 'url' => \Elementor\Utils::get_placeholder_image_src() ],
            ] );

            $this->add_control( 'card_heading', [
                'label'   => __( 'Card Heading', 'pranshu-elementor-addon' ),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => 'Trusted by 30+ Clients Across India & Worldwide',
            ] );

            $this->add_control( 'card_subtext', [
                'label'   => __( 'Card Subtext', 'pranshu-elementor-addon' ),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => '50+ Projects Delivered | 4+ Countries Served',
            ] );

            $this->add_control( 'card_btn_text', [
                'label'   => __( 'Card Button Label', 'pranshu-elementor-addon' ),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => 'Join Now',
            ] );

            $this->add_control( 'card_btn_url', [
                'label'   => __( 'Card Button URL (WhatsApp)', 'pranshu-elementor-addon' ),
                'type'    => \Elementor\Controls_Manager::URL,
                'default' => [
                    'url'         => 'https://wa.me/+917389723757?text=Hi%20Pranshu!%20I%20visited%20your%20portfolio%20and%20would%20like%20to%20discuss%20a%20project.',
                    'is_external' => true,
                    'nofollow'    => false,
                ],
            ] );

        $this->end_controls_section();

        // ── STYLE TAB ────────────────────────────────────────────────

        /* --- Heading Typography --- */
        $this->start_controls_section( 'section_style_text', [
            'label' => __( 'Heading & Text Styles', 'pranshu-elementor-addon' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ] );

            $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
                'name'     => 'heading_typography',
                'label'    => __( 'Heading Typography', 'pranshu-elementor-addon' ),
                'selector' => '{{WRAPPER}} .hero-text h1',
            ] );

            $this->add_control( 'heading_color', [
                'label'     => __( 'Heading Color', 'pranshu-elementor-addon' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [ '{{WRAPPER}} .hero-text h1' => 'color: {{VALUE}};' ],
            ] );

            $this->add_control( 'highlight_color', [
                'label'     => __( 'Highlight / Span Color', 'pranshu-elementor-addon' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [ '{{WRAPPER}} .hero-text h1 span' => 'color: {{VALUE}};' ],
            ] );

            $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
                'name'     => 'desc_typography',
                'label'    => __( 'Description Typography', 'pranshu-elementor-addon' ),
                'selector' => '{{WRAPPER}} .hero-text p',
            ] );

            $this->add_control( 'desc_color', [
                'label'     => __( 'Description Color', 'pranshu-elementor-addon' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [ '{{WRAPPER}} .hero-text p' => 'color: {{VALUE}};' ],
            ] );

        $this->end_controls_section();

        /* --- Button Styles --- */
        $this->start_controls_section( 'section_style_buttons', [
            'label' => __( 'Button Styles', 'pranshu-elementor-addon' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ] );

            $this->add_control( 'btn_bg_color', [
                'label'     => __( 'Button Background', 'pranshu-elementor-addon' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [ '{{WRAPPER}} .hero-cta .btn' => 'background-color: {{VALUE}};' ],
            ] );

            $this->add_control( 'btn_text_color', [
                'label'     => __( 'Button Text Color', 'pranshu-elementor-addon' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [ '{{WRAPPER}} .hero-cta .btn' => 'color: {{VALUE}};' ],
            ] );

            $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
                'name'     => 'btn_typography',
                'label'    => __( 'Button Typography', 'pranshu-elementor-addon' ),
                'selector' => '{{WRAPPER}} .hero-cta .btn',
            ] );

        $this->end_controls_section();
    }

    /* ---------------------------------------------------------------
     * RENDER  (outputs the exact same HTML your theme expects)
     * ------------------------------------------------------------- */
    protected function render() {
        $s = $this->get_settings_for_display();

        $btn1_url = isset( $s['btn_primary_url']['url'] )   ? esc_url( $s['btn_primary_url']['url'] )   : '#features';
        $btn2_url = isset( $s['btn_secondary_url']['url'] ) ? esc_url( $s['btn_secondary_url']['url'] ) : '#portfolio';
        $card_url = isset( $s['card_btn_url']['url'] )      ? esc_url( $s['card_btn_url']['url'] )      : '#';

        $btn1_target = ! empty( $s['btn_primary_url']['is_external'] )   ? ' target="_blank"' : '';
        $btn2_target = ! empty( $s['btn_secondary_url']['is_external'] ) ? ' target="_blank"' : '';
        $card_target = ! empty( $s['card_btn_url']['is_external'] )      ? ' target="_blank"' : '';
        ?>

        <section class="hero" id="home">
          <div class="container">
            <div class="hero-content">

              <!-- Left: Text -->
              <div class="hero-text">
                <h1><?php echo wp_kses_post( $s['hero_heading'] ); ?></h1>
                <p><?php echo esc_html( $s['hero_description'] ); ?></p>
                <div class="hero-cta">
                  <a href="<?php echo $btn1_url; ?>" class="btn btn-primary"<?php echo $btn1_target; ?>>
                    <?php echo esc_html( $s['btn_primary_text'] ); ?>
                  </a>
                  <a href="<?php echo $btn2_url; ?>" class="btn btn-primary"<?php echo $btn2_target; ?>>
                    <?php echo esc_html( $s['btn_secondary_text'] ); ?>
                  </a>
                </div>
              </div>

              <!-- Right: Card -->
              <div class="hero-visual">
                <div class="hero-card">
                  <div class="hero-card-content">
                    <?php if ( ! empty( $s['card_logo']['url'] ) ) : ?>
                      <img src="<?php echo esc_url( $s['card_logo']['url'] ); ?>" alt="Brand Logo">
                    <?php endif; ?>
                    <h3><?php echo esc_html( $s['card_heading'] ); ?></h3>
                    <p><?php echo esc_html( $s['card_subtext'] ); ?></p><br>
                    <a href="<?php echo $card_url; ?>" class="btn btn-primary"<?php echo $card_target; ?>>
                      <?php echo esc_html( $s['card_btn_text'] ); ?>
                    </a>
                  </div>
                </div>
              </div>

            </div>
          </div>
        </section>

        <?php
    }
}
