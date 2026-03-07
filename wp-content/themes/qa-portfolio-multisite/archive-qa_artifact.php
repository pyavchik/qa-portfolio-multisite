<?php
get_header();
?>
<section class="page-hero"><div class="container"><div class="page-hero__content"><p class="eyebrow">QA Artifacts</p><h1>QA Artifacts</h1><p class="section-copy">Recruiter-friendly QA documentation examples managed as reusable content entries.</p></div></div></section>
<section class="section"><div class="container cards-grid">
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>
  <article class="artifact-card">
    <?php qa_portfolio_render_post_thumbnail(); ?>
    <span class="badge badge--success"><?php echo esc_html(get_post_meta(get_the_ID(), 'qa_artifact_type', true) ?: 'QA Artifact'); ?></span>
    <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
    <p><?php echo esc_html(get_the_excerpt()); ?></p>
  </article>
<?php endwhile; else : ?>
  <article class="artifact-card"><h2>No artifacts yet</h2><p>Create QA Artifact posts to populate this archive.</p></article>
<?php endif; ?>
</div></section>
<?php get_footer();
