<?php
get_header();

$featured_projects = new WP_Query([
    'post_type'      => 'qa_project',
    'posts_per_page' => 3,
]);

$featured_artifacts = new WP_Query([
    'post_type'      => 'qa_artifact',
    'posts_per_page' => 3,
]);

$featured_notes = new WP_Query([
    'post_type'      => 'qa_note',
    'posts_per_page' => 2,
]);

$full_name = qa_portfolio_get_profile_value('full_name');
$role_title = qa_portfolio_get_profile_value('role_title');
$hero_summary = qa_portfolio_get_profile_value('hero_summary');
$hero_supporting = qa_portfolio_get_profile_value('hero_supporting');
$cv_url = qa_portfolio_get_profile_value('cv_url');
$email = qa_portfolio_get_profile_value('email');
$linkedin_url = qa_portfolio_get_profile_value('linkedin_url');
$github_url = qa_portfolio_get_profile_value('github_url');
$telegram_url = qa_portfolio_get_profile_value('telegram_url');
$contact_heading = qa_portfolio_get_profile_value('contact_heading');
$contact_cta = qa_portfolio_get_profile_value('contact_cta');
?>
<section class="hero">
    <div class="container hero-grid">
        <div class="hero-copy">
            <p class="eyebrow">Quality First</p>
            <h1><?php echo esc_html($full_name); ?></h1>
            <p class="hero-lead"><?php echo esc_html($role_title); ?></p>
            <p><?php echo esc_html($hero_summary); ?></p>
            <p><?php echo esc_html($hero_supporting); ?></p>
            <div class="hero-actions">
                <a class="button" href="<?php echo esc_url(home_url('/projects')); ?>">View My QA Projects</a>
                <?php if ($cv_url !== '') : ?>
                    <a class="button button--ghost" href="<?php echo esc_url($cv_url); ?>">Download CV</a>
                <?php endif; ?>
                <a class="button button--ghost" href="<?php echo esc_url(home_url('/contact')); ?>">Contact Me</a>
            </div>
        </div>
        <aside class="hero-panel" aria-label="QA profile summary">
            <div class="hero-panel__head">
                <div>
                    <h2>QA Snapshot</h2>
                    <p>Practical coverage for web products, APIs, documentation, and release quality.</p>
                </div>
                <span class="status-pill">Open to QA roles</span>
            </div>
            <ul class="metric-list">
                <li><span>Core focus</span><strong>Web + API testing</strong></li>
                <li><span>Documentation</span><strong>Test cases, bug reports, reports</strong></li>
                <li><span>Technical literacy</span><strong>HTML, CSS, SQL, client-server</strong></li>
                <li><span>Collaboration</span><strong>Developers, PMs, designers</strong></li>
            </ul>
            <?php qa_portfolio_render_list(['Postman', 'TestRail', 'Confluence', 'Chrome DevTools', 'Git', 'MySQL']); ?>
        </aside>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php qa_portfolio_render_section_heading('Core Strengths', 'Key skills overview', 'A recruiter should be able to scan this section and see practical QA coverage, not just tool names.'); ?>
        <div class="grid-4">
            <article class="card">
                <span class="badge">Web Testing</span>
                <h3>Functional and responsive validation</h3>
                <p>Validate key user flows across browsers, breakpoints, and device classes with clear evidence and reproducible findings.</p>
            </article>
            <article class="card">
                <span class="badge">API Testing</span>
                <h3>CRUD scenarios in Postman</h3>
                <p>Design chained multi-step API scenarios with environment variables, collection variables, and response assertions.</p>
            </article>
            <article class="card">
                <span class="badge">Documentation</span>
                <h3>Traceable, actionable artifacts</h3>
                <p>Create test cases, checklists, bug reports, and summary reports that support release decisions and team alignment.</p>
            </article>
            <article class="card">
                <span class="badge badge--success">Analysis</span>
                <h3>Requirement and mockup review</h3>
                <p>Identify ambiguity, contradictions, missing acceptance criteria, and UI inconsistencies before defects reach production.</p>
            </article>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php qa_portfolio_render_section_heading('Recruiter Fit', 'Why I am a strong fit for this QA role', 'This content is written to address the hiring manager’s question: can this candidate contribute to product quality from planning through reporting?'); ?>
        <div class="grid-3">
            <article class="fit-card">
                <h3>Structured testing mindset</h3>
                <p>I break features into clear scopes, risks, and measurable checks so testing remains systematic instead of ad hoc.</p>
            </article>
            <article class="fit-card">
                <h3>Balanced technical understanding</h3>
                <p>I use HTML, CSS, browser tools, SQL basics, and client-server knowledge to investigate issues faster and communicate root causes clearly.</p>
            </article>
            <article class="fit-card">
                <h3>Reliable communication</h3>
                <p>I work comfortably with developers, PMs, and designers by reporting what matters, asking precise questions, and documenting impact.</p>
            </article>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php qa_portfolio_render_section_heading('Featured Work', 'Featured QA projects', 'Use the custom post type to manage projects per subsite. If no projects exist yet, the template shows implementation-ready examples.'); ?>
        <div class="cards-grid">
            <?php if ($featured_projects->have_posts()) : ?>
                <?php while ($featured_projects->have_posts()) : $featured_projects->the_post(); ?>
                    <article class="project-card">
                        <?php qa_portfolio_render_post_thumbnail(); ?>
                        <span class="badge"><?php echo esc_html(get_post_meta(get_the_ID(), 'qa_project_scope', true) ?: 'QA Project'); ?></span>
                        <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                        <p><?php echo esc_html(get_the_excerpt() ?: 'Detailed case study covering scope, artifacts, findings, and impact.'); ?></p>
                        <?php qa_portfolio_render_list(qa_portfolio_get_meta_list(get_the_ID(), 'qa_project_testing_types')); ?>
                    </article>
                <?php endwhile; wp_reset_postdata(); ?>
            <?php else : ?>
                <article class="project-card">
                    <span class="badge">Web Testing Project</span>
                    <h3>E-commerce checkout validation</h3>
                    <p>Responsive UI and cross-browser testing of catalog, cart, checkout, and payment confirmation flows.</p>
                    <?php qa_portfolio_render_list(['Responsive testing', 'Cross-browser testing', 'Regression checks']); ?>
                </article>
                <article class="project-card">
                    <span class="badge">API Testing Project</span>
                    <h3>REST API CRUD workflow in Postman</h3>
                    <p>Multi-step scenario with token handling, related entities, response validation, and negative-path checks.</p>
                    <?php qa_portfolio_render_list(['CRUD operations', 'Chained requests', 'Assertions']); ?>
                </article>
                <article class="project-card">
                    <span class="badge">Documentation Project</span>
                    <h3>Test documentation package</h3>
                    <p>Test plan, checklist, detailed test cases, and summary report prepared for release readiness review.</p>
                    <?php qa_portfolio_render_list(['Test plan', 'Checklist', 'Summary report']); ?>
                </article>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php qa_portfolio_render_section_heading('Tools', 'Testing tools and technologies', 'Keep this section short on the homepage and link deeper details to the Tools page.'); ?>
        <div class="grid-4">
            <article class="tool-card"><h3>Postman</h3><p>API collections, variables, assertions, and scenario chaining.</p></article>
            <article class="tool-card"><h3>TestRail</h3><p>Structured test case management and execution tracking.</p></article>
            <article class="tool-card"><h3>Chrome DevTools</h3><p>UI inspection, responsive checks, network diagnostics.</p></article>
            <article class="tool-card"><h3>MySQL / SQL</h3><p>Data verification, query-based validation, state checks.</p></article>
        </div>
    </div>
</section>

<section class="section">
    <div class="container grid-2">
        <article class="process-card">
            <p class="eyebrow">Testing Mindset</p>
            <h2>My testing process</h2>
            <ul class="check-list">
                <li><span>1. Clarify</span><strong>Review requirements, mockups, edge cases, and risks</strong></li>
                <li><span>2. Design</span><strong>Choose coverage using EP, BVA, decision tables, and error guessing</strong></li>
                <li><span>3. Execute</span><strong>Run structured UI, API, database, and regression checks</strong></li>
                <li><span>4. Report</span><strong>Document defects with evidence, impact, and reproduction steps</strong></li>
            </ul>
        </article>
        <article class="process-card">
            <p class="eyebrow">Recommendations</p>
            <h2>Testimonials placeholder</h2>
            <p>“Reliable in finding edge cases early, documenting issues clearly, and keeping quality visible across the team.”</p>
            <p>“Strong attention to detail and good judgment about what should block a release versus what should be monitored.”</p>
            <a class="button button--ghost" href="<?php echo esc_url(home_url('/about')); ?>">Read more about my QA approach</a>
        </article>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php qa_portfolio_render_section_heading('Artifacts', 'Examples of QA documentation', 'Recruiters often respond well to visible artifacts because they show working style, not just claims.'); ?>
        <div class="cards-grid">
            <?php if ($featured_artifacts->have_posts()) : ?>
                <?php while ($featured_artifacts->have_posts()) : $featured_artifacts->the_post(); ?>
                    <article class="artifact-card">
                        <?php qa_portfolio_render_post_thumbnail(); ?>
                        <span class="badge badge--success"><?php echo esc_html(get_post_meta(get_the_ID(), 'qa_artifact_type', true) ?: 'QA Artifact'); ?></span>
                        <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                        <p><?php echo esc_html(get_the_excerpt() ?: 'Structured artifact demonstrating QA logic, documentation quality, and practical reporting.'); ?></p>
                    </article>
                <?php endwhile; wp_reset_postdata(); ?>
            <?php else : ?>
                <article class="artifact-card"><h3>Test case set</h3><p>Clear preconditions, steps, expected results, and coverage notes.</p></article>
                <article class="artifact-card"><h3>Bug report sample</h3><p>Reproducible issue record with evidence, severity, actual result, and expected result.</p></article>
                <article class="artifact-card"><h3>Requirement review notes</h3><p>Ambiguities, contradictions, and missing scenarios captured before implementation.</p></article>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php if ($featured_notes->have_posts()) : ?>
<section class="section">
    <div class="container">
        <?php qa_portfolio_render_section_heading('QA Notes', 'Short notes on testing approach', 'Optional thought pieces and review notes that show how QA thinking is applied beyond checklist execution.'); ?>
        <div class="grid-2">
            <?php while ($featured_notes->have_posts()) : $featured_notes->the_post(); ?>
                <article class="note-card">
                    <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                    <p><?php echo esc_html(get_the_excerpt() ?: 'Short QA note on requirements, reporting, or practical test thinking.'); ?></p>
                    <a class="button button--ghost" href="<?php the_permalink(); ?>">Read note</a>
                </article>
            <?php endwhile; wp_reset_postdata(); ?>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="section">
    <div class="container grid-2">
        <article class="contact-card">
            <p class="eyebrow">Contact</p>
            <h2><?php echo esc_html($contact_heading); ?></h2>
            <p><?php echo esc_html($contact_cta); ?></p>
            <div class="hero-actions">
                <?php if ($email !== '') : ?>
                    <a class="button" href="mailto:<?php echo antispambot(esc_attr($email)); ?>"><?php echo esc_html($email); ?></a>
                <?php endif; ?>
                <?php if ($linkedin_url !== '') : ?>
                    <a class="button button--ghost" href="<?php echo esc_url($linkedin_url); ?>">LinkedIn</a>
                <?php endif; ?>
                <?php if ($github_url !== '') : ?>
                    <a class="button button--ghost" href="<?php echo esc_url($github_url); ?>">GitHub</a>
                <?php endif; ?>
                <?php if ($telegram_url !== '') : ?>
                    <a class="button button--ghost" href="<?php echo esc_url($telegram_url); ?>">Telegram</a>
                <?php endif; ?>
            </div>
        </article>
        <article class="contact-card">
            <p class="eyebrow">How I Work</p>
            <h2>What I validate in real projects</h2>
            <?php qa_portfolio_render_list(['Functional flows and edge cases', 'Responsive behavior and layout consistency', 'Cross-browser compatibility', 'API contracts and CRUD paths', 'Data persistence and UI-data alignment', 'Release-risk summary for stakeholders'], 'check-list'); ?>
        </article>
    </div>
</section>
<?php
get_footer();
