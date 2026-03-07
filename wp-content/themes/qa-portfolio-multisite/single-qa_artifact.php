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
$artifact_type = (string) get_post_meta(get_the_ID(), 'qa_artifact_type', true);
$objective = (string) get_post_meta(get_the_ID(), 'qa_artifact_objective', true);
$coverage = (string) get_post_meta(get_the_ID(), 'qa_artifact_coverage', true);
$highlight = (string) get_post_meta(get_the_ID(), 'qa_artifact_highlights', true);
$tools = qa_portfolio_get_meta_list(get_the_ID(), 'qa_artifact_tools');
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
                    <span class="doc-breadcrumbs__item"><?php echo esc_html($artifact_type !== '' ? $artifact_type : 'QA Artifact'); ?></span>
                </div>
                <div class="doc-header-main">
                    <p class="eyebrow">QA Artifact</p>
                    <div class="doc-title-row">
                        <h1 class="doc-title"><?php the_title(); ?></h1>
                        <a class="doc-copy-link" href="<?php echo esc_url($permalink); ?>"><?php esc_html_e('Copy link', 'qa-portfolio-multisite'); ?></a>
                    </div>
                    <p class="doc-summary"><?php echo esc_html(get_the_excerpt() ?: 'Structured QA artifact presented in a documentation-first layout with section anchors, traceability context, and recruiter-friendly formatting.'); ?></p>
                </div>
                <div class="doc-meta-row">
                    <span class="doc-meta-item doc-meta-item--primary"><?php echo esc_html($artifact_type !== '' ? $artifact_type : 'QA Documentation'); ?></span>
                    <span class="doc-meta-sep" aria-hidden="true">•</span>
                    <span class="doc-meta-item"><?php echo esc_html(sprintf(_n('%d min read', '%d min read', $read_time, 'qa-portfolio-multisite'), $read_time)); ?></span>
                    <span class="doc-meta-sep" aria-hidden="true">•</span>
                    <span class="doc-meta-item"><?php echo esc_html(get_the_date()); ?></span>
                </div>
                <div class="doc-byline">
                    <div class="doc-avatar" aria-hidden="true"><?php echo esc_html(strtoupper(substr($author_name, 0, 1))); ?></div>
                    <div>
                        <p class="doc-byline-label"><?php esc_html_e('By', 'qa-portfolio-multisite'); ?> <?php echo esc_html($author_name); ?></p>
                        <p class="doc-byline-meta"><?php echo esc_html($highlight !== '' ? $highlight : 'Documentation structure focused on clarity, traceability, and testability.'); ?></p>
                    </div>
                </div>
            </header>

            <div class="doc-layout">
                <div class="doc-content-column">
                    <article class="doc-content-surface">
                        <?php if (has_post_thumbnail()) : ?>
                            <div class="doc-cover">
                                <?php qa_portfolio_render_post_thumbnail('doc-cover-media'); ?>
                            </div>
                        <?php endif; ?>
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
                        <h2><?php esc_html_e('Artifact Details', 'qa-portfolio-multisite'); ?></h2>
                        <dl class="doc-facts">
                            <div>
                                <dt><?php esc_html_e('Type', 'qa-portfolio-multisite'); ?></dt>
                                <dd><?php echo esc_html($artifact_type !== '' ? $artifact_type : 'QA Artifact'); ?></dd>
                            </div>
                            <div>
                                <dt><?php esc_html_e('Objective', 'qa-portfolio-multisite'); ?></dt>
                                <dd><?php echo esc_html($objective !== '' ? $objective : 'Clarify expected behavior, quality risk, and traceability.'); ?></dd>
                            </div>
                            <div>
                                <dt><?php esc_html_e('Coverage', 'qa-portfolio-multisite'); ?></dt>
                                <dd><?php echo esc_html($coverage !== '' ? $coverage : 'Focused on practical coverage, assumptions, and QA decision points.'); ?></dd>
                            </div>
                        </dl>
                    </section>

                    <?php if (!empty($tools)) : ?>
                        <section class="doc-sidebar-card">
                            <h2><?php esc_html_e('Tools', 'qa-portfolio-multisite'); ?></h2>
                            <?php qa_portfolio_render_list($tools); ?>
                        </section>
                    <?php endif; ?>
                </aside>
            </div>
        </article>
    </div>
</section>
<?php endwhile; ?>
<?php get_footer();
