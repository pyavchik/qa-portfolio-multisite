<?php
get_header();
?>
<section class="doc-shell section">
    <div class="container">
        <div class="doc-page">
            <header class="doc-header-card">
                <div class="doc-breadcrumbs" aria-label="<?php esc_attr_e('Document location', 'qa-portfolio-multisite'); ?>">
                    <span class="doc-breadcrumbs__item"><?php esc_html_e('QA Portfolio Space', 'qa-portfolio-multisite'); ?></span>
                    <span class="doc-breadcrumbs__sep" aria-hidden="true">/</span>
                    <span class="doc-breadcrumbs__item"><?php esc_html_e('QA Notes', 'qa-portfolio-multisite'); ?></span>
                </div>
                <div class="doc-header-main">
                    <p class="eyebrow">QA Notes</p>
                    <h1 class="doc-title">QA Notes</h1>
                    <p class="doc-summary">Short entries on testing approach, requirement analysis, bug reporting, and practical QA decision-making.</p>
                </div>
                <div class="doc-meta-row">
                    <span class="doc-meta-item doc-meta-item--primary"><?php esc_html_e('Knowledge Base', 'qa-portfolio-multisite'); ?></span>
                    <span class="doc-meta-sep" aria-hidden="true">•</span>
                    <span class="doc-meta-item"><?php esc_html_e('Documentation-style notes', 'qa-portfolio-multisite'); ?></span>
                </div>
            </header>

            <div class="grid-2">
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
        </div>
    </div>
</section>
<?php
get_footer();
