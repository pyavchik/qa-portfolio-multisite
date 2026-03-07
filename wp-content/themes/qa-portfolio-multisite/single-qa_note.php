<?php
get_header();
?>
<?php while (have_posts()) : the_post(); ?>
    <?php
    $raw_content = apply_filters('the_content', get_the_content());
    $document = qa_portfolio_prepare_document_content($raw_content);
    $outline = $document['outline'];
    $profile_name = qa_portfolio_get_profile_value('full_name');
    $author_name = $profile_name !== '' && $profile_name !== 'Name Placeholder' ? $profile_name : get_the_author();
    $read_time = qa_portfolio_estimated_read_time($raw_content);
    $permalink = get_permalink();
    ?>
    <section class="doc-shell section">
        <div class="container">
            <article class="doc-page">
                <header class="doc-header-card">
                    <div class="doc-breadcrumbs" aria-label="<?php esc_attr_e('Document location', 'qa-portfolio-multisite'); ?>">
                        <span class="doc-breadcrumbs__item"><?php esc_html_e('QA Portfolio Space', 'qa-portfolio-multisite'); ?></span>
                        <span class="doc-breadcrumbs__sep" aria-hidden="true">/</span>
                        <span class="doc-breadcrumbs__item"><?php esc_html_e('QA Notes', 'qa-portfolio-multisite'); ?></span>
                    </div>
                    <div class="doc-header-main">
                        <p class="eyebrow">QA Note</p>
                        <div class="doc-title-row">
                            <h1 class="doc-title"><?php the_title(); ?></h1>
                            <a class="doc-copy-link" href="<?php echo esc_url($permalink); ?>"><?php esc_html_e('Copy link', 'qa-portfolio-multisite'); ?></a>
                        </div>
                        <p class="doc-summary"><?php echo esc_html(get_the_excerpt() ?: 'Short QA note that explains testing logic, review decisions, or practical quality risks in a documentation-friendly format.'); ?></p>
                    </div>
                    <div class="doc-meta-row">
                        <span class="doc-meta-item doc-meta-item--primary"><?php esc_html_e('QA Note', 'qa-portfolio-multisite'); ?></span>
                        <span class="doc-meta-sep" aria-hidden="true">•</span>
                        <span class="doc-meta-item"><?php echo esc_html(sprintf(_n('%d min read', '%d min read', $read_time, 'qa-portfolio-multisite'), $read_time)); ?></span>
                        <span class="doc-meta-sep" aria-hidden="true">•</span>
                        <span class="doc-meta-item"><?php echo esc_html(get_the_date()); ?></span>
                    </div>
                    <div class="doc-byline">
                        <div class="doc-avatar" aria-hidden="true"><?php echo esc_html(strtoupper(substr($author_name, 0, 1))); ?></div>
                        <div>
                            <p class="doc-byline-label"><?php esc_html_e('By', 'qa-portfolio-multisite'); ?> <?php echo esc_html($author_name); ?></p>
                            <p class="doc-byline-meta"><?php esc_html_e('Practical QA thinking on coverage, risk, documentation, and product quality decisions.', 'qa-portfolio-multisite'); ?></p>
                        </div>
                    </div>
                </header>

                <div class="doc-layout">
                    <div class="doc-content-column">
                        <article class="doc-content-surface">
                            <div class="doc-content rich-text">
                                <?php echo $document['content']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                            </div>
                        </article>
                    </div>

                    <aside class="doc-sidebar">
                        <?php if (!empty($outline)) : ?>
                            <section class="doc-sidebar-card">
                                <h2><?php esc_html_e('On This Page', 'qa-portfolio-multisite'); ?></h2>
                                <ol class="doc-outline">
                                    <?php foreach ($outline as $item) : ?>
                                        <li class="doc-outline__item doc-outline__item--level-<?php echo (int) $item['level']; ?>">
                                            <a href="#<?php echo esc_attr($item['id']); ?>"><?php echo esc_html($item['title']); ?></a>
                                        </li>
                                    <?php endforeach; ?>
                                </ol>
                            </section>
                        <?php endif; ?>

                        <section class="doc-sidebar-card">
                            <h2><?php esc_html_e('Note Details', 'qa-portfolio-multisite'); ?></h2>
                            <dl class="doc-facts">
                                <div>
                                    <dt><?php esc_html_e('Type', 'qa-portfolio-multisite'); ?></dt>
                                    <dd><?php esc_html_e('QA Note', 'qa-portfolio-multisite'); ?></dd>
                                </div>
                                <div>
                                    <dt><?php esc_html_e('Published', 'qa-portfolio-multisite'); ?></dt>
                                    <dd><?php echo esc_html(get_the_date()); ?></dd>
                                </div>
                                <div>
                                    <dt><?php esc_html_e('Focus', 'qa-portfolio-multisite'); ?></dt>
                                    <dd><?php echo esc_html(get_the_excerpt() ?: 'Testing approach, requirement review, or defect analysis.'); ?></dd>
                                </div>
                            </dl>
                        </section>
                    </aside>
                </div>
            </article>
        </div>
    </section>
<?php endwhile; ?>
<?php
get_footer();
