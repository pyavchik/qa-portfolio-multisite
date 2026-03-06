<?php
get_header();
?>
<?php while (have_posts()) : the_post(); ?>
    <section class="page-hero">
        <div class="container">
            <div class="page-hero__content">
                <p class="eyebrow"><?php echo esc_html(get_post_type_object(get_post_type())->labels->singular_name ?? 'Entry'); ?></p>
                <h1><?php the_title(); ?></h1>
                <p class="section-copy"><?php echo esc_html(get_the_date()); ?></p>
            </div>
        </div>
    </section>
    <section class="section">
        <div class="container card">
            <?php the_content(); ?>
        </div>
    </section>
<?php endwhile; ?>
<?php
get_footer();
