<?php
get_header();
?>
<section class="page-hero"><div class="container"><div class="page-hero__content"><p class="eyebrow">QA Projects</p><h1>QA Projects</h1><p class="section-copy">Structured portfolio entries showing testing scope, artifacts, tools, findings, and impact.</p></div></div></section>
<section class="section"><div class="container cards-grid">
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>
  <article class="project-card">
    <?php qa_portfolio_render_post_thumbnail(); ?>
    <span class="badge">QA Project</span>
    <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
    <p><?php echo esc_html(get_the_excerpt()); ?></p>
    <p class="project-meta"><strong>Scope:</strong> <?php echo esc_html(get_post_meta(get_the_ID(), 'qa_project_scope', true) ?: 'Set project scope'); ?></p>
    <?php qa_portfolio_render_list(qa_portfolio_get_meta_list(get_the_ID(), 'qa_project_testing_types')); ?>
  </article>
<?php endwhile; else : ?>
  <article class="project-card"><h2>No projects yet</h2><p>Create QA Project posts to populate this archive.</p></article>
<?php endif; ?>
</div></section>
<?php get_footer();
