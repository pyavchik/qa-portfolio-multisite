<?php
get_header();
?>
<?php while (have_posts()) : the_post(); ?>
<section class="page-hero"><div class="container"><div class="page-hero__content"><p class="eyebrow">QA Artifact</p><h1><?php the_title(); ?></h1><p class="section-copy"><?php echo esc_html(get_the_excerpt() ?: 'Documentation sample that demonstrates structure, traceability, and QA reasoning.'); ?></p></div></div></section>
<section class="section"><div class="container grid-2">
  <article class="artifact-card">
    <?php qa_portfolio_render_post_thumbnail(); ?>
    <h2>Artifact content</h2>
    <?php the_content(); ?>
  </article>
  <article class="artifact-card"><h2>Artifact details</h2>
    <p><strong>Type:</strong> <?php echo esc_html(get_post_meta(get_the_ID(), 'qa_artifact_type', true)); ?></p>
    <p><strong>Objective:</strong> <?php echo esc_html(get_post_meta(get_the_ID(), 'qa_artifact_objective', true)); ?></p>
    <p><strong>Coverage:</strong> <?php echo esc_html(get_post_meta(get_the_ID(), 'qa_artifact_coverage', true)); ?></p>
    <h3>Tools</h3><?php qa_portfolio_render_list(qa_portfolio_get_meta_list(get_the_ID(), 'qa_artifact_tools')); ?>
    <p><strong>Recruiter note:</strong> <?php echo esc_html(get_post_meta(get_the_ID(), 'qa_artifact_highlights', true)); ?></p>
  </article>
</div></section>
<?php endwhile; ?>
<?php get_footer();
