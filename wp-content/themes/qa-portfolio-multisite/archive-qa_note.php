<?php
get_header();
?>
<section class="page-hero">
    <div class="container">
        <div class="page-hero__content">
            <p class="eyebrow">QA Notes</p>
            <h1>QA Notes</h1>
            <p class="section-copy">Short entries on testing approach, requirement analysis, bug reporting, and practical QA decision-making.</p>
        </div>
    </div>
</section>
<section class="section">
    <div class="container grid-2">
        <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
            <article class="note-card">
                <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                <p class="project-meta"><strong>Published:</strong> <?php echo esc_html(get_the_date()); ?></p>
                <p><?php echo esc_html(get_the_excerpt() ?: 'Short QA note on testing practice, reporting quality, or requirement review.'); ?></p>
                <a class="button button--ghost" href="<?php the_permalink(); ?>">Read note</a>
            </article>
        <?php endwhile; else : ?>
            <article class="note-card">
                <h2>No QA notes yet</h2>
                <p>Create QA Note posts to publish short thought pieces, review notes, or process write-ups.</p>
            </article>
        <?php endif; ?>
    </div>
</section>
<?php
get_footer();
