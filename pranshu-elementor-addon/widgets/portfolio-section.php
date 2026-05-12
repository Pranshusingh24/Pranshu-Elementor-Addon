<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class PEA_Widget_Portfolio_Section extends \Elementor\Widget_Base {

    public function get_name()        { return 'pea_portfolio_section'; }
    public function get_title()       { return __( 'Portfolio Section', 'pranshu-elementor-addon' ); }
    public function get_icon()        { return 'eicon-gallery-grid'; }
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
                'default' => 'My Portfolio',
            ] );

            $this->add_control( 'section_subtitle', [
                'label'   => __( 'Subtitle', 'pranshu-elementor-addon' ),
                'type'    => \Elementor\Controls_Manager::TEXTAREA,
                'default' => 'Showcasing some of my recent projects with full-stack, frontend, and backend expertise.',
            ] );

        $this->end_controls_section();

        $this->start_controls_section( 'section_projects', [
            'label' => __( 'Portfolio Items', 'pranshu-elementor-addon' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ] );

            $repeater = new \Elementor\Repeater();

            $repeater->add_control( 'project_icon', [
                'label'   => __( 'Icon', 'pranshu-elementor-addon' ),
                'type'    => \Elementor\Controls_Manager::ICONS,
                'default' => [ 'value' => 'fas fa-globe', 'library' => 'fa-solid' ],
            ] );

            $repeater->add_control( 'project_title', [
                'label'   => __( 'Project Title', 'pranshu-elementor-addon' ),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => 'Project Name – Category',
            ] );

            $repeater->add_control( 'project_desc', [
                'label'   => __( 'Description', 'pranshu-elementor-addon' ),
                'type'    => \Elementor\Controls_Manager::TEXTAREA,
                'default' => 'Short description of the project.',
            ] );

            $repeater->add_control( 'project_btn_text', [
                'label'   => __( 'Button Label', 'pranshu-elementor-addon' ),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => 'Learn More',
            ] );

            $repeater->add_control( 'project_btn_url', [
                'label'       => __( 'Button URL', 'pranshu-elementor-addon' ),
                'type'        => \Elementor\Controls_Manager::URL,
                'placeholder' => 'https://...',
                'default'     => [ 'url' => '#', 'is_external' => true ],
            ] );

            $this->add_control( 'portfolio_items', [
                'label'       => __( 'Projects', 'pranshu-elementor-addon' ),
                'type'        => \Elementor\Controls_Manager::REPEATER,
                'fields'      => $repeater->get_controls(),
                'default'     => [
                    [
                        'project_icon'     => [ 'value' => 'fas fa-shopping-cart', 'library' => 'fa-solid' ],
                        'project_title'    => 'Robonence – E-Commerce',
                        'project_desc'     => 'A scalable online store with user-friendly product management and checkout system.',
                        'project_btn_text' => 'Learn More',
                        'project_btn_url'  => [ 'url' => 'https://raw.githubusercontent.com/PranshuSingh19/pranshu_portfolio/main/1.webp', 'is_external' => true ],
                    ],
                    [
                        'project_icon'     => [ 'value' => 'fas fa-kit-medical', 'library' => 'fa-solid' ],
                        'project_title'    => 'Cosmotouch – Medical',
                        'project_desc'     => 'A modern medical services website with booking and information management features.',
                        'project_btn_text' => 'Learn More',
                        'project_btn_url'  => [ 'url' => 'https://raw.githubusercontent.com/PranshuSingh19/pranshu_portfolio/main/2.webp', 'is_external' => true ],
                    ],
                    [
                        'project_icon'     => [ 'value' => 'fas fa-building', 'library' => 'fa-solid' ],
                        'project_title'    => 'Anbruch – Real Estate',
                        'project_desc'     => 'Property listing and management site with advanced search and contact features.',
                        'project_btn_text' => 'Learn More',
                        'project_btn_url'  => [ 'url' => 'https://raw.githubusercontent.com/PranshuSingh19/pranshu_portfolio/main/3.webp', 'is_external' => true ],
                    ],
                    [
                        'project_icon'     => [ 'value' => 'fas fa-bag-shopping', 'library' => 'fa-solid' ],
                        'project_title'    => 'Enwrape – E-Commerce',
                        'project_desc'     => 'A responsive online store with custom UI/UX and secure payment integrations.',
                        'project_btn_text' => 'Learn More',
                        'project_btn_url'  => [ 'url' => 'https://raw.githubusercontent.com/PranshuSingh19/pranshu_portfolio/main/4.webp', 'is_external' => true ],
                    ],
                    [
                        'project_icon'     => [ 'value' => 'fas fa-wheat-awn', 'library' => 'fa-solid' ],
                        'project_title'    => 'G3 Partners – Farming',
                        'project_desc'     => 'An agriculture-focused platform connecting farmers and suppliers with dynamic tools.',
                        'project_btn_text' => 'Learn More',
                        'project_btn_url'  => [ 'url' => 'https://raw.githubusercontent.com/PranshuSingh19/pranshu_portfolio/main/5.webp', 'is_external' => true ],
                    ],
                    [
                        'project_icon'     => [ 'value' => 'fas fa-users', 'library' => 'fa-solid' ],
                        'project_title'    => 'HireInIndia – Staffing',
                        'project_desc'     => 'A staffing and recruitment platform with job listings and application management.',
                        'project_btn_text' => 'Learn More',
                        'project_btn_url'  => [ 'url' => 'https://raw.githubusercontent.com/PranshuSingh19/pranshu_portfolio/main/6.webp', 'is_external' => true ],
                    ],
                    [
                        'project_icon'     => [ 'value' => 'fas fa-coins', 'library' => 'fa-solid' ],
                        'project_title'    => 'BalancedLife365 – Financial',
                        'project_desc'     => 'A financial planning and investment platform with personalized advice and tools.',
                        'project_btn_text' => 'Learn More',
                        'project_btn_url'  => [ 'url' => 'https://raw.githubusercontent.com/PranshuSingh19/pranshu_portfolio/main/7.webp', 'is_external' => true ],
                    ],
                    [
                        'project_icon'     => [ 'value' => 'fas fa-shirt', 'library' => 'fa-solid' ],
                        'project_title'    => 'Rozalie – Fashion',
                        'project_desc'     => 'A stylish online store featuring personalized shopping and quick, secure checkout.',
                        'project_btn_text' => 'Learn More',
                        'project_btn_url'  => [ 'url' => 'https://raw.githubusercontent.com/PranshuSingh19/pranshu_portfolio/main/12.webp', 'is_external' => true ],
                    ],
                ],
                'title_field' => '{{{ project_title }}}',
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
                'selectors' => [ '{{WRAPPER}} .brand-card h3' => 'color: {{VALUE}};' ],
            ] );

            $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
                'name'     => 'card_title_typography',
                'selector' => '{{WRAPPER}} .brand-card h3',
            ] );

            $this->add_control( 'card_desc_color', [
                'label'     => __( 'Card Description Color', 'pranshu-elementor-addon' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [ '{{WRAPPER}} .brand-card p' => 'color: {{VALUE}};' ],
            ] );

            $this->add_control( 'btn_bg_color', [
                'label'     => __( 'Button Background', 'pranshu-elementor-addon' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [ '{{WRAPPER}} .brand-card .btn' => 'background-color: {{VALUE}};' ],
            ] );

            $this->add_control( 'btn_text_color', [
                'label'     => __( 'Button Text Color', 'pranshu-elementor-addon' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [ '{{WRAPPER}} .brand-card .btn' => 'color: {{VALUE}};' ],
            ] );

        $this->end_controls_section();
    }

    protected function render() {
        $s = $this->get_settings_for_display();
        ?>
        <section class="portfolio" id="portfolio">
          <div class="container">
            <div class="section-header">
              <h2><?php echo esc_html( $s['section_title'] ); ?></h2>
              <p><?php echo esc_html( $s['section_subtitle'] ); ?></p>
            </div>
            <div class="brands-grid">
              <?php foreach ( $s['portfolio_items'] as $item ) :
                $url    = isset( $item['project_btn_url']['url'] ) ? esc_url( $item['project_btn_url']['url'] ) : '#';
                $target = ! empty( $item['project_btn_url']['is_external'] ) ? ' target="_blank"' : '';
              ?>
                <div class="brand-card fade-in">
                  <div class="brand-logo">
                    <div class="feature-icon">
                      <?php \Elementor\Icons_Manager::render_icon( $item['project_icon'], [ 'aria-hidden' => 'true' ] ); ?>
                    </div>
                  </div>
                  <h3><?php echo esc_html( $item['project_title'] ); ?></h3>
                  <p><?php echo esc_html( $item['project_desc'] ); ?></p>
                  <a href="<?php echo $url; ?>" class="btn btn-primary"<?php echo $target; ?>>
                    <?php echo esc_html( $item['project_btn_text'] ); ?>
                  </a>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        </section>
        <?php
    }
}
