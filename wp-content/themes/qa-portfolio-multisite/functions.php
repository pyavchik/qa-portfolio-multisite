<?php
if (!defined('ABSPATH')) {
    exit;
}

function qa_portfolio_theme_setup(): void
{
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script']);
    add_theme_support('align-wide');
    add_theme_support('responsive-embeds');
    add_theme_support('editor-styles');
    add_editor_style('assets/css/editor.css');

    register_nav_menus([
        'primary' => __('Primary Navigation', 'qa-portfolio-multisite'),
        'footer'  => __('Footer Navigation', 'qa-portfolio-multisite'),
    ]);
}
add_action('after_setup_theme', 'qa_portfolio_theme_setup');

function qa_portfolio_enqueue_assets(): void
{
    wp_enqueue_style(
        'qa-portfolio-fonts',
        'https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;700&display=swap',
        [],
        null
    );

    wp_enqueue_style(
        'qa-portfolio-style',
        get_template_directory_uri() . '/assets/css/site.css',
        ['qa-portfolio-fonts'],
        '1.0.0'
    );
}
add_action('wp_enqueue_scripts', 'qa_portfolio_enqueue_assets');

function qa_portfolio_body_classes(array $classes): array
{
    if (is_front_page()) {
        $classes[] = 'qa-front-page';
    }

    return $classes;
}
add_filter('body_class', 'qa_portfolio_body_classes');

function qa_portfolio_excerpt_more(string $more): string
{
    return '...';
}
add_filter('excerpt_more', 'qa_portfolio_excerpt_more');

function qa_portfolio_menu_fallback(array $args = []): void
{
    $menu_id = !empty($args['menu_id']) ? ' id="' . esc_attr((string) $args['menu_id']) . '"' : '';

    echo '<ul class="menu"' . $menu_id . '>';
    wp_list_pages([
        'title_li' => '',
        'depth'    => 1,
    ]);
    echo '</ul>';
}

function qa_portfolio_get_meta_list(int $post_id, string $meta_key): array
{
    $raw = (string) get_post_meta($post_id, $meta_key, true);
    if ($raw === '') {
        return [];
    }

    $items = preg_split('/\r\n|\r|\n/', $raw);
    $items = array_map('trim', $items ?: []);

    return array_values(array_filter($items));
}

function qa_portfolio_render_list(array $items, string $class = 'qa-inline-list'): void
{
    if (!$items) {
        return;
    }

    echo '<ul class="' . esc_attr($class) . '">';
    foreach ($items as $item) {
        echo '<li>' . esc_html($item) . '</li>';
    }
    echo '</ul>';
}

function qa_portfolio_render_post_thumbnail(string $class = 'card-media'): void
{
    if (!has_post_thumbnail()) {
        return;
    }

    echo '<div class="' . esc_attr($class) . '">';
    the_post_thumbnail('large', [
        'loading' => 'lazy',
    ]);
    echo '</div>';
}

function qa_portfolio_render_section_heading(string $eyebrow, string $title, string $copy = ''): void
{
    echo '<div class="section-heading">';
    echo '<p class="eyebrow">' . esc_html($eyebrow) . '</p>';
    echo '<h2>' . esc_html($title) . '</h2>';
    if ($copy !== '') {
        echo '<p class="section-copy">' . esc_html($copy) . '</p>';
    }
    echo '</div>';
}

function qa_portfolio_slugify(string $value): string
{
    $value = strtolower(wp_strip_all_tags($value));
    $value = preg_replace('/[^a-z0-9]+/', '-', $value) ?? '';
    $value = trim($value, '-');

    return $value !== '' ? $value : 'section';
}

function qa_portfolio_enhance_document_markup(string $content): string
{
    $content = preg_replace_callback('/<a([^>]*)href=("|\')(https?:\/\/[^"\']+\/browse\/[A-Z]+-\d+)\\2([^>]*)>(.*?)<\/a>/is', function (array $matches): string {
        $before = (string) $matches[1];
        $quote = (string) $matches[2];
        $href = (string) $matches[3];
        $after = (string) $matches[4];
        $label = trim(wp_strip_all_tags((string) $matches[5]));

        if ($label === '') {
            return $matches[0];
        }

        $attrs = $before . $after;

        if (preg_match('/\sclass=("|\')(.*?)\1/i', $attrs, $class_match)) {
            $classes = trim($class_match[2] . ' doc-issue-link');
            $attrs = preg_replace('/\sclass=("|\')(.*?)\1/i', ' class="' . esc_attr($classes) . '"', $attrs) ?? $attrs;
        } else {
            $attrs .= ' class="doc-issue-link"';
        }

        return sprintf('<a%s href=%s%s%s>%s</a>', $attrs, $quote, esc_url($href), $quote, esc_html($label));
    }, $content) ?? $content;

    $statuses = [
        '🔴 Highest' => 'doc-status doc-status--removed',
        '🟠 High'    => 'doc-status doc-status--inprogress',
        '🟡 Low'     => 'doc-status doc-status--moved',
        'Highest'    => 'doc-status doc-status--removed',
        'High'       => 'doc-status doc-status--inprogress',
        'Low'        => 'doc-status doc-status--moved',
    ];

    foreach ($statuses as $label => $classes) {
        $replacement = sprintf('<span class="%s">%s</span>', esc_attr($classes), esc_html($label));
        $content = str_replace($label, $replacement, $content);
    }

    return $content;
}

function qa_portfolio_prepare_document_content(string $content): array
{
    $outline = [];
    $used_ids = [];

    $prepared = preg_replace_callback('/<h([2-4])([^>]*)>(.*?)<\/h\1>/is', function (array $matches) use (&$outline, &$used_ids): string {
        $level = (int) $matches[1];
        $attributes = (string) $matches[2];
        $inner_html = (string) $matches[3];
        $title = trim(wp_strip_all_tags($inner_html));

        if ($title === '') {
            return $matches[0];
        }

        if (preg_match('/\sid=("|\')(.*?)\1/i', $attributes, $id_match)) {
            $anchor = sanitize_title($id_match[2]);
        } else {
            $anchor = qa_portfolio_slugify($title);
        }

        if (isset($used_ids[$anchor])) {
            $used_ids[$anchor]++;
            $anchor .= '-' . $used_ids[$anchor];
        } else {
            $used_ids[$anchor] = 1;
        }

        $outline[] = [
            'level' => $level,
            'title' => $title,
            'id'    => $anchor,
        ];

        $clean_attributes = preg_replace('/\sid=("|\')(.*?)\1/i', '', $attributes) ?? $attributes;

        return sprintf(
            '<h%d%s id="%s"><a class="doc-anchor-link" href="#%s" aria-label="%s">%s</a></h%d>',
            $level,
            $clean_attributes,
            esc_attr($anchor),
            esc_attr($anchor),
            esc_attr(sprintf(__('Link to section: %s', 'qa-portfolio-multisite'), $title)),
            $inner_html,
            $level
        );
    }, $content);

    $prepared = qa_portfolio_enhance_document_markup($prepared ?? $content);

    return [
        'content' => $prepared,
        'outline' => $outline,
    ];
}

function qa_portfolio_estimated_read_time(string $content): int
{
    $word_count = str_word_count(wp_strip_all_tags($content));
    $minutes = (int) ceil($word_count / 220);

    return max(1, $minutes);
}

function qa_portfolio_register_pattern_category(): void
{
    if (function_exists('register_block_pattern_category')) {
        register_block_pattern_category('qa-portfolio', [
            'label' => __('QA Portfolio', 'qa-portfolio-multisite'),
        ]);
    }
}
add_action('init', 'qa_portfolio_register_pattern_category');

function qa_portfolio_profile_defaults(): array
{
    return [
        'full_name'         => 'Name Placeholder',
        'role_title'        => 'Manual QA Engineer / QA Specialist',
        'hero_summary'      => 'Manual QA Engineer / QA Specialist focused on web testing, API validation, structured documentation, and defect prevention from requirement review through release reporting.',
        'hero_supporting'   => 'I help teams reduce release risk by combining careful test design, practical UI and API coverage, and documentation that developers and product managers can act on quickly.',
        'cv_url'            => '',
        'email'             => 'email@example.com',
        'linkedin_url'      => 'https://linkedin.com',
        'github_url'        => '',
        'telegram_url'      => '',
        'contact_cta'       => 'If you need a QA specialist who can test web products thoroughly, document clearly, and work effectively with cross-functional teams, let’s talk.',
        'contact_heading'   => 'Open to QA opportunities',
    ];
}

function qa_portfolio_get_profile_value(string $key): string
{
    $defaults = qa_portfolio_profile_defaults();
    $fallback = $defaults[$key] ?? '';
    $value = get_option('qa_portfolio_' . $key, $fallback);

    return is_string($value) ? $value : $fallback;
}

function qa_portfolio_get_meta_description(): string
{
    if (is_front_page()) {
        return qa_portfolio_get_profile_value('hero_summary');
    }

    if (is_page_template('page-templates/about-page.php')) {
        return 'Learn how this QA specialist approaches testing, requirement analysis, UI validation, and cross-functional collaboration.';
    }

    if (is_page_template('page-templates/skills-page.php')) {
        return 'Structured overview of QA skills including web testing, API testing, test design techniques, documentation, HTML/CSS, SQL, and client-server knowledge.';
    }

    if (is_page_template('page-templates/projects-page.php') || is_post_type_archive('qa_project')) {
        return 'Case studies showing QA work in web testing, API validation, documentation, bug reporting, and requirement analysis.';
    }

    if (is_page_template('page-templates/artifacts-page.php') || is_post_type_archive('qa_artifact')) {
        return 'Examples of test cases, checklists, bug reports, summary reports, and QA review notes presented in a recruiter-friendly format.';
    }

    if (is_page_template('page-templates/tools-page.php')) {
        return 'Practical QA toolset including Postman, TestRail, Confluence, DevTools, Git, Ubuntu, Docker, SQL, and WordPress Multisite.';
    }

    if (is_page_template('page-templates/contact-page.php')) {
        return 'Contact a Manual QA Engineer candidate for opportunities involving web testing, API validation, and QA documentation.';
    }

    if (is_post_type_archive('qa_note')) {
        return 'Short QA notes on testing process, requirement analysis, bug reporting, and practical quality thinking.';
    }

    if (is_singular()) {
        $excerpt = trim(wp_strip_all_tags((string) get_the_excerpt()));
        if ($excerpt !== '') {
            return $excerpt;
        }

        $content = trim(wp_strip_all_tags((string) get_post_field('post_content', get_queried_object_id())));
        if ($content !== '') {
            return wp_trim_words($content, 26, '...');
        }
    }

    return '';
}

function qa_portfolio_print_meta_description(): void
{
    if (class_exists('WPSEO_Frontend') || defined('RANK_MATH_VERSION') || defined('SEOPRESS_VERSION')) {
        return;
    }

    $description = qa_portfolio_get_meta_description();
    if ($description === '') {
        return;
    }

    echo '<meta name="description" content="' . esc_attr($description) . '">' . "\n";
}
add_action('wp_head', 'qa_portfolio_print_meta_description', 1);

function qa_portfolio_register_profile_settings(): void
{
    $fields = array_keys(qa_portfolio_profile_defaults());
    foreach ($fields as $field) {
        register_setting('qa_portfolio_profile', 'qa_portfolio_' . $field, [
            'type'              => 'string',
            'sanitize_callback' => 'sanitize_text_field',
            'default'           => qa_portfolio_profile_defaults()[$field],
        ]);
    }

    register_setting('qa_portfolio_profile', 'qa_portfolio_hero_summary', [
        'type'              => 'string',
        'sanitize_callback' => 'sanitize_textarea_field',
        'default'           => qa_portfolio_profile_defaults()['hero_summary'],
    ]);
    register_setting('qa_portfolio_profile', 'qa_portfolio_hero_supporting', [
        'type'              => 'string',
        'sanitize_callback' => 'sanitize_textarea_field',
        'default'           => qa_portfolio_profile_defaults()['hero_supporting'],
    ]);
    register_setting('qa_portfolio_profile', 'qa_portfolio_contact_cta', [
        'type'              => 'string',
        'sanitize_callback' => 'sanitize_textarea_field',
        'default'           => qa_portfolio_profile_defaults()['contact_cta'],
    ]);
}
add_action('admin_init', 'qa_portfolio_register_profile_settings');

function qa_portfolio_add_profile_page(): void
{
    add_menu_page(
        __('Candidate Profile', 'qa-portfolio-multisite'),
        __('Candidate Profile', 'qa-portfolio-multisite'),
        'manage_options',
        'qa-portfolio-profile',
        'qa_portfolio_render_profile_page',
        'dashicons-id',
        61
    );
}
add_action('admin_menu', 'qa_portfolio_add_profile_page');

function qa_portfolio_render_profile_field(string $label, string $option_key, string $type = 'text', string $description = ''): void
{
    $value = qa_portfolio_get_profile_value($option_key);
    echo '<tr>';
    echo '<th scope="row"><label for="qa_portfolio_' . esc_attr($option_key) . '">' . esc_html($label) . '</label></th>';
    echo '<td>';
    if ($type === 'textarea') {
        echo '<textarea class="large-text" rows="4" id="qa_portfolio_' . esc_attr($option_key) . '" name="qa_portfolio_' . esc_attr($option_key) . '">' . esc_textarea($value) . '</textarea>';
    } else {
        echo '<input class="regular-text" type="' . esc_attr($type) . '" id="qa_portfolio_' . esc_attr($option_key) . '" name="qa_portfolio_' . esc_attr($option_key) . '" value="' . esc_attr($value) . '">';
    }
    if ($description !== '') {
        echo '<p class="description">' . esc_html($description) . '</p>';
    }
    echo '</td>';
    echo '</tr>';
}

function qa_portfolio_render_profile_page(): void
{
    if (!current_user_can('manage_options')) {
        return;
    }
    ?>
    <div class="wrap">
        <h1><?php esc_html_e('Candidate Profile', 'qa-portfolio-multisite'); ?></h1>
        <p><?php esc_html_e('These fields are saved per subsite and power the homepage and contact sections.', 'qa-portfolio-multisite'); ?></p>
        <form method="post" action="options.php">
            <?php settings_fields('qa_portfolio_profile'); ?>
            <table class="form-table" role="presentation">
                <tbody>
                    <?php
                    qa_portfolio_render_profile_field('Full name', 'full_name');
                    qa_portfolio_render_profile_field('Role title', 'role_title');
                    qa_portfolio_render_profile_field('Hero summary', 'hero_summary', 'textarea');
                    qa_portfolio_render_profile_field('Hero supporting copy', 'hero_supporting', 'textarea');
                    qa_portfolio_render_profile_field('CV URL', 'cv_url', 'url');
                    qa_portfolio_render_profile_field('Email', 'email', 'email');
                    qa_portfolio_render_profile_field('LinkedIn URL', 'linkedin_url', 'url');
                    qa_portfolio_render_profile_field('GitHub URL', 'github_url', 'url');
                    qa_portfolio_render_profile_field('Telegram URL', 'telegram_url', 'url', 'Use a full URL such as https://t.me/username');
                    qa_portfolio_render_profile_field('Contact heading', 'contact_heading');
                    qa_portfolio_render_profile_field('Contact CTA', 'contact_cta', 'textarea');
                    ?>
                </tbody>
            </table>
            <?php submit_button(); ?>
        </form>
    </div>
    <?php
}
