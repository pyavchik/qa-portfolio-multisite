<?php
/*
Template Name: Projects Page
*/
get_header();
if (have_posts()) {
    the_post();
}

$page_content = trim((string) get_post_field('post_content', get_the_ID()));
$projects = new WP_Query([
    'post_type'      => 'qa_project',
    'posts_per_page' => 12,
]);
?>
<section class="page-hero"><div class="container"><div class="page-hero__content"><p class="eyebrow">Projects</p><h1><?php the_title(); ?></h1><p class="section-copy">Case studies showing scope, testing types, artifacts, findings, and impact.</p></div></div></section>
<?php if ($page_content !== '') : ?>
<section class="section"><div class="container card rich-text"><?php echo apply_filters('the_content', $page_content); ?></div></section>
<?php endif; ?>
<section class="section"><div class="container cards-grid">
<?php if ($projects->have_posts()) : while ($projects->have_posts()) : $projects->the_post(); ?>
    <article class="project-card">
        <?php qa_portfolio_render_post_thumbnail(); ?>
        <span class="badge">QA Project</span>
        <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
        <p><?php echo esc_html(get_the_excerpt()); ?></p>
        <p class="project-meta"><strong>Scope:</strong> <?php echo esc_html(get_post_meta(get_the_ID(), 'qa_project_scope', true) ?: 'UI, API, compatibility, and release coverage as relevant to the feature.'); ?></p>
        <p><strong>Goal:</strong> <?php echo esc_html(get_post_meta(get_the_ID(), 'qa_project_goal', true) ?: 'Define the product risk, target flow, and expected business outcome.'); ?></p>
        <p><strong>Key findings:</strong> <?php echo esc_html(get_post_meta(get_the_ID(), 'qa_project_findings', true) ?: 'List defects, risk themes, and quality observations with clear impact.'); ?></p>
        <p><strong>Result / impact:</strong> <?php echo esc_html(get_post_meta(get_the_ID(), 'qa_project_result', true) ?: 'Explain how the findings helped improve release quality or reduce production risk.'); ?></p>
        <?php qa_portfolio_render_list(qa_portfolio_get_meta_list(get_the_ID(), 'qa_project_tools')); ?>
    </article>
<?php endwhile; wp_reset_postdata(); else : ?>
    <article class="project-card"><span class="badge">Web Testing Project</span><h2>E-commerce website testing</h2><p>Validated product listing, cart logic, checkout, form behavior, and responsive layout across breakpoints and browsers.</p><p><strong>Goal:</strong> Confirm the purchase flow works reliably for desktop and mobile users.</p><p><strong>Scope of testing:</strong> Catalog, cart, checkout, confirmation, validation messages, and browser compatibility.</p><p><strong>Types of testing performed:</strong> Functional, responsive, cross-browser, regression, smoke.</p><p><strong>Result / impact:</strong> Critical checkout issues found before release; mobile layout defects documented with clear reproduction steps.</p></article>
    <article class="project-card"><span class="badge">API Testing Project</span><h2>REST API testing in Postman</h2><p>Executed CRUD operations with token-based auth, chained requests, variable reuse, and response assertions.</p><p><strong>Goal:</strong> Validate that entity creation, updates, retrieval, and deletion behave consistently.</p><p><strong>Scope of testing:</strong> Authentication, data relationships, negative cases, response structure, and status codes.</p><p><strong>Types of testing performed:</strong> Functional API, negative testing, multi-step scenarios.</p><p><strong>Result / impact:</strong> Identified inconsistent validation and authorization gaps before integration testing.</p></article>
    <article class="project-card"><span class="badge">Documentation Project</span><h2>Requirement and mockup analysis</h2><p>Reviewed product requirements and UI mockups for ambiguity, contradictions, and missing edge cases.</p><p><strong>Goal:</strong> Reduce avoidable rework and prevent defects caused by incomplete specifications.</p><p><strong>Scope of testing:</strong> Acceptance criteria review, state coverage, field rules, and missing design states.</p><p><strong>Types of testing performed:</strong> Static testing, analysis, documentation review.</p><p><strong>Result / impact:</strong> Clarified business rules before implementation and improved testability of the feature set.</p></article>
<?php endif; ?>
</div></section>
<?php get_footer();
