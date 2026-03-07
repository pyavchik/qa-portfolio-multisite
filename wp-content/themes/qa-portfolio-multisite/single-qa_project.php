<?php
get_header();
?>
<?php while (have_posts()) : the_post(); ?>
<section class="page-hero"><div class="container"><div class="page-hero__content"><p class="eyebrow">QA Project</p><h1><?php the_title(); ?></h1><p class="section-copy"><?php echo esc_html(get_the_excerpt() ?: 'Case study covering goal, scope, testing types, artifacts, tools, findings, and impact.'); ?></p></div></div></section>
<section class="section"><div class="container grid-2">
  <article class="project-card">
    <?php qa_portfolio_render_post_thumbnail(); ?>
    <h2>Overview</h2>
    <?php the_content(); ?>
  </article>
  <article class="project-card"><h2>Project details</h2>
    <p><strong>Goal:</strong> <?php echo esc_html(get_post_meta(get_the_ID(), 'qa_project_goal', true)); ?></p>
    <p><strong>Scope:</strong> <?php echo esc_html(get_post_meta(get_the_ID(), 'qa_project_scope', true)); ?></p>
    <p><strong>Key findings:</strong> <?php echo esc_html(get_post_meta(get_the_ID(), 'qa_project_findings', true)); ?></p>
    <p><strong>Result / impact:</strong> <?php echo esc_html(get_post_meta(get_the_ID(), 'qa_project_result', true)); ?></p>
    <h3>Testing types</h3><?php qa_portfolio_render_list(qa_portfolio_get_meta_list(get_the_ID(), 'qa_project_testing_types')); ?>
    <h3>Artifacts</h3><?php qa_portfolio_render_list(qa_portfolio_get_meta_list(get_the_ID(), 'qa_project_artifacts')); ?>
    <h3>Tools</h3><?php qa_portfolio_render_list(qa_portfolio_get_meta_list(get_the_ID(), 'qa_project_tools')); ?>
  </article>
</div></section>
<?php endwhile; ?>
<?php get_footer();
