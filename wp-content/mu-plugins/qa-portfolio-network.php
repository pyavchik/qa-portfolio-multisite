<?php
/**
 * Plugin Name: QA Portfolio Network Content
 * Description: Registers multisite-friendly QA portfolio content types and admin fields.
 * Version: 1.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

function qa_portfolio_network_register_content(): void
{
    register_post_type('qa_project', [
        'labels' => [
            'name'          => __('QA Projects', 'qa-portfolio-multisite'),
            'singular_name' => __('QA Project', 'qa-portfolio-multisite'),
            'add_new_item'  => __('Add New QA Project', 'qa-portfolio-multisite'),
            'edit_item'     => __('Edit QA Project', 'qa-portfolio-multisite'),
        ],
        'public'       => true,
        'show_in_rest' => true,
        'menu_icon'    => 'dashicons-clipboard',
        'supports'     => ['title', 'editor', 'excerpt', 'thumbnail', 'revisions'],
        'has_archive'  => true,
        'rewrite'      => ['slug' => 'qa-projects'],
    ]);

    register_post_type('qa_artifact', [
        'labels' => [
            'name'          => __('QA Artifacts', 'qa-portfolio-multisite'),
            'singular_name' => __('QA Artifact', 'qa-portfolio-multisite'),
            'add_new_item'  => __('Add New QA Artifact', 'qa-portfolio-multisite'),
            'edit_item'     => __('Edit QA Artifact', 'qa-portfolio-multisite'),
        ],
        'public'       => true,
        'show_in_rest' => true,
        'menu_icon'    => 'dashicons-media-document',
        'supports'     => ['title', 'editor', 'excerpt', 'thumbnail', 'revisions'],
        'has_archive'  => true,
        'rewrite'      => ['slug' => 'qa-artifacts'],
    ]);

    register_post_type('qa_note', [
        'labels' => [
            'name'          => __('QA Notes', 'qa-portfolio-multisite'),
            'singular_name' => __('QA Note', 'qa-portfolio-multisite'),
            'add_new_item'  => __('Add New QA Note', 'qa-portfolio-multisite'),
            'edit_item'     => __('Edit QA Note', 'qa-portfolio-multisite'),
        ],
        'public'       => true,
        'show_in_rest' => true,
        'menu_icon'    => 'dashicons-welcome-write-blog',
        'supports'     => ['title', 'editor', 'excerpt', 'revisions'],
        'has_archive'  => true,
        'rewrite'      => ['slug' => 'qa-notes'],
    ]);

    register_taxonomy('qa_project_category', ['qa_project'], [
        'labels' => [
            'name'          => __('Project Categories', 'qa-portfolio-multisite'),
            'singular_name' => __('Project Category', 'qa-portfolio-multisite'),
        ],
        'public'       => true,
        'show_in_rest' => true,
        'hierarchical' => true,
    ]);

    register_taxonomy('qa_tool', ['qa_project', 'qa_artifact', 'qa_note'], [
        'labels' => [
            'name'          => __('QA Tools', 'qa-portfolio-multisite'),
            'singular_name' => __('QA Tool', 'qa-portfolio-multisite'),
        ],
        'public'       => true,
        'show_in_rest' => true,
        'hierarchical' => false,
    ]);
}
add_action('init', 'qa_portfolio_network_register_content');

function qa_portfolio_network_meta_boxes(): void
{
    add_meta_box('qa-project-details', __('Project Details', 'qa-portfolio-multisite'), 'qa_portfolio_project_meta_box', 'qa_project', 'normal', 'high');
    add_meta_box('qa-artifact-details', __('Artifact Details', 'qa-portfolio-multisite'), 'qa_portfolio_artifact_meta_box', 'qa_artifact', 'normal', 'high');
}
add_action('add_meta_boxes', 'qa_portfolio_network_meta_boxes');

function qa_portfolio_project_meta_box(WP_Post $post): void
{
    wp_nonce_field('qa_portfolio_save_project_meta', 'qa_portfolio_project_nonce');
    $fields = [
        'qa_project_goal'          => 'Goal',
        'qa_project_scope'         => 'Scope of testing',
        'qa_project_testing_types' => 'Types of testing performed (one per line)',
        'qa_project_artifacts'     => 'Test artifacts created (one per line)',
        'qa_project_tools'         => 'Tools used (one per line)',
        'qa_project_findings'      => 'Key findings',
        'qa_project_result'        => 'Result / impact',
    ];

    echo '<div class="qa-meta-grid">';
    foreach ($fields as $key => $label) {
        $value = get_post_meta($post->ID, $key, true);
        echo '<p><label for="' . esc_attr($key) . '"><strong>' . esc_html($label) . '</strong></label><br>';
        echo '<textarea style="width:100%;min-height:90px" id="' . esc_attr($key) . '" name="' . esc_attr($key) . '">' . esc_textarea((string) $value) . '</textarea></p>';
    }
    echo '</div>';
}

function qa_portfolio_artifact_meta_box(WP_Post $post): void
{
    wp_nonce_field('qa_portfolio_save_artifact_meta', 'qa_portfolio_artifact_nonce');
    $fields = [
        'qa_artifact_type'       => 'Artifact type',
        'qa_artifact_objective'  => 'Objective',
        'qa_artifact_coverage'   => 'Coverage',
        'qa_artifact_tools'      => 'Tools used (one per line)',
        'qa_artifact_highlights' => 'Highlights / recruiter notes',
    ];

    foreach ($fields as $key => $label) {
        $value = get_post_meta($post->ID, $key, true);
        echo '<p><label for="' . esc_attr($key) . '"><strong>' . esc_html($label) . '</strong></label><br>';
        echo '<textarea style="width:100%;min-height:90px" id="' . esc_attr($key) . '" name="' . esc_attr($key) . '">' . esc_textarea((string) $value) . '</textarea></p>';
    }
}

function qa_portfolio_network_save_meta(int $post_id): void
{
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    $project_fields = [
        'qa_project_goal',
        'qa_project_scope',
        'qa_project_testing_types',
        'qa_project_artifacts',
        'qa_project_tools',
        'qa_project_findings',
        'qa_project_result',
    ];

    if (isset($_POST['qa_portfolio_project_nonce']) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['qa_portfolio_project_nonce'])), 'qa_portfolio_save_project_meta')) {
        foreach ($project_fields as $field) {
            if (isset($_POST[$field])) {
                update_post_meta($post_id, $field, sanitize_textarea_field(wp_unslash($_POST[$field])));
            }
        }
    }

    $artifact_fields = [
        'qa_artifact_type',
        'qa_artifact_objective',
        'qa_artifact_coverage',
        'qa_artifact_tools',
        'qa_artifact_highlights',
    ];

    if (isset($_POST['qa_portfolio_artifact_nonce']) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['qa_portfolio_artifact_nonce'])), 'qa_portfolio_save_artifact_meta')) {
        foreach ($artifact_fields as $field) {
            if (isset($_POST[$field])) {
                update_post_meta($post_id, $field, sanitize_textarea_field(wp_unslash($_POST[$field])));
            }
        }
    }
}
add_action('save_post', 'qa_portfolio_network_save_meta');

function qa_portfolio_network_add_columns(array $columns): array
{
    $columns['qa_summary'] = __('QA Summary', 'qa-portfolio-multisite');
    return $columns;
}
add_filter('manage_qa_project_posts_columns', 'qa_portfolio_network_add_columns');
add_filter('manage_qa_artifact_posts_columns', 'qa_portfolio_network_add_columns');

function qa_portfolio_network_render_columns(string $column, int $post_id): void
{
    if ($column !== 'qa_summary') {
        return;
    }

    if (get_post_type($post_id) === 'qa_project') {
        echo esc_html(get_post_meta($post_id, 'qa_project_scope', true) ?: 'Set project scope');
        return;
    }

    echo esc_html(get_post_meta($post_id, 'qa_artifact_type', true) ?: 'Set artifact type');
}
add_action('manage_qa_project_posts_custom_column', 'qa_portfolio_network_render_columns', 10, 2);
add_action('manage_qa_artifact_posts_custom_column', 'qa_portfolio_network_render_columns', 10, 2);
