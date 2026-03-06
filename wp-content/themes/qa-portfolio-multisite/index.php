<?php
get_header();
?>
<section class="page-hero">
    <div class="container">
        <div class="page-hero__content">
            <p class="eyebrow">QA Portfolio</p>
            <h1><?php single_post_title(); ?></h1>
            <p class="section-copy">Structured portfolio content for a Manual QA Engineer or QA Specialist, ready to adapt inside a WordPress Multisite network.</p>
        </div>
    </div>
</section>
<section class="section">
    <div class="container cards-grid">
        <?php if (have_posts()) : ?>
            <?php while (have_posts()) : the_post(); ?>
                <article <?php post_class('card'); ?>>
                    <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                    <?php the_excerpt(); ?>
                </article>
            <?php endwhile; ?>
        <?php else : ?>
            <article class="card">
                <h2><?php esc_html_e('No content found', 'qa-portfolio-multisite'); ?></h2>
                <p><?php esc_html_e('Add pages, projects, or QA artifacts from the WordPress admin to populate this site.', 'qa-portfolio-multisite'); ?></p>
            </article>
        <?php endif; ?>
    </div>
</section>
<?php
get_footer();
