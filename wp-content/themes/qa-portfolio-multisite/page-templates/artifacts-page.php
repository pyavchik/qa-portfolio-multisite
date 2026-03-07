<?php
/*
Template Name: QA Artifacts Page
*/
get_header();
if (have_posts()) {
    the_post();
}

$page_content = trim((string) get_post_field('post_content', get_the_ID()));
$artifacts = new WP_Query([
    'post_type'      => 'qa_artifact',
    'posts_per_page' => 12,
]);
?>
<section class="page-hero"><div class="container"><div class="page-hero__content"><p class="eyebrow">QA Artifacts</p><h1><?php the_title(); ?></h1><p class="section-copy">Structured samples that show QA logic, traceability, and report quality.</p></div></div></section>
<?php if ($page_content !== '') : ?>
<section class="section"><div class="container card rich-text"><?php echo apply_filters('the_content', $page_content); ?></div></section>
<?php endif; ?>
<section class="section"><div class="container grid-2">
    <?php if ($artifacts->have_posts()) : while ($artifacts->have_posts()) : $artifacts->the_post(); ?>
        <article class="artifact-card">
            <?php qa_portfolio_render_post_thumbnail(); ?>
            <span class="badge badge--success"><?php echo esc_html(get_post_meta(get_the_ID(), 'qa_artifact_type', true) ?: 'QA Artifact'); ?></span>
            <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
            <p><?php echo esc_html(get_the_excerpt() ?: get_post_meta(get_the_ID(), 'qa_artifact_highlights', true) ?: 'Structured QA documentation sample.'); ?></p>
            <p><strong>Objective:</strong> <?php echo esc_html(get_post_meta(get_the_ID(), 'qa_artifact_objective', true) ?: 'Clarify why this artifact exists and what quality risk it addresses.'); ?></p>
            <p><strong>Coverage:</strong> <?php echo esc_html(get_post_meta(get_the_ID(), 'qa_artifact_coverage', true) ?: 'Show scope, assumptions, and what is intentionally covered by this artifact.'); ?></p>
            <?php qa_portfolio_render_list(qa_portfolio_get_meta_list(get_the_ID(), 'qa_artifact_tools')); ?>
        </article>
    <?php endwhile; wp_reset_postdata(); else : ?>
        <article class="artifact-card"><h2>Test cases</h2><div class="table-wrap"><table><thead><tr><th>ID</th><th>Scenario</th><th>Expected Result</th></tr></thead><tbody><tr><td>TC-01</td><td>User logs in with valid credentials</td><td>Dashboard loads and session is created</td></tr><tr><td>TC-02</td><td>Password field left empty</td><td>Validation message appears and login is blocked</td></tr></tbody></table></div></article>
        <article class="artifact-card"><h2>Checklists</h2><details open><summary>Release smoke checklist</summary><p>Login, navigation, main CTA actions, browser console review, and critical business path validation.</p></details><details><summary>Responsive design checklist</summary><p>Breakpoints, spacing, image scaling, button accessibility, mobile menu, and form usability.</p></details></article>
        <article class="artifact-card"><h2>Bug reports</h2><p><strong>Title:</strong> Checkout total does not update after quantity change on mobile.</p><p><strong>Severity:</strong> Major</p><p><strong>Steps:</strong> Open cart on mobile width, update item quantity, observe stale total amount.</p><p><strong>Expected:</strong> Cart total refreshes immediately and matches the backend response.</p></article>
        <article class="artifact-card"><h2>Test summary reports</h2><p>Summary by scope, executed coverage, blocked items, open defects by severity, residual risk, and release recommendation.</p></article>
        <article class="artifact-card"><h2>Requirement review notes</h2><p>Flag ambiguous field validation, undefined error states, missing acceptance criteria for empty states, and unclear permission rules.</p></article>
        <article class="artifact-card"><h2>API scenario documentation</h2><p>Document preconditions, endpoints, request bodies, auth model, variable dependencies, and expected response state after each step.</p></article>
    <?php endif; ?>
</div></section>
<?php get_footer();
