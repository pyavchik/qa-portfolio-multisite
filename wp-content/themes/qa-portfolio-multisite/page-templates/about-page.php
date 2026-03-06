<?php
/*
Template Name: About Page
*/
get_header();
?>
<section class="page-hero">
    <div class="container">
        <div class="page-hero__content">
            <p class="eyebrow">About Me</p>
            <h1><?php the_title(); ?></h1>
            <p class="section-copy">Professional summary, testing mindset, technical understanding, and collaboration approach presented in recruiter-friendly language.</p>
        </div>
    </div>
</section>
<section class="section">
    <div class="container grid-2">
        <article class="card">
            <h2>Professional summary</h2>
            <p>Manual QA Engineer with practical experience in testing web applications, validating APIs, documenting findings, and supporting release decisions with structured evidence.</p>
            <p>I focus on finding issues early, clarifying requirements before execution, and producing documentation that helps teams fix defects efficiently.</p>
        </article>
        <article class="card">
            <h2>QA approach and mindset</h2>
            <p>I approach testing as risk analysis plus clear communication. The goal is not only to find bugs, but to understand what matters most to users, business workflows, and release quality.</p>
            <?php qa_portfolio_render_list(['Clarify scope and assumptions', 'Design coverage intentionally', 'Prioritize reproducible evidence', 'Communicate severity and impact']); ?>
        </article>
    </div>
</section>
<section class="section">
    <div class="container grid-3">
        <article class="timeline-card">
            <h3>Web application testing</h3>
            <p>Functional validation of end-to-end flows, negative scenarios, regression suites, smoke checks, and UI consistency across core pages.</p>
        </article>
        <article class="timeline-card">
            <h3>Responsive and cross-browser testing</h3>
            <p>Check layout integrity, component behavior, navigation, forms, and interactive states across desktop, tablet, and mobile breakpoints.</p>
        </article>
        <article class="timeline-card">
            <h3>Client-server understanding</h3>
            <p>Use browser DevTools, request and response inspection, and status code analysis to connect UI behavior with backend responses.</p>
        </article>
        <article class="timeline-card">
            <h3>HTML and CSS in UI testing</h3>
            <p>Inspect DOM structure, states, styles, and layout rules to explain issues precisely and verify fixes with confidence.</p>
        </article>
        <article class="timeline-card">
            <h3>Database knowledge</h3>
            <p>Use SQL basics to validate records, confirm state changes after API or UI actions, and investigate data-related inconsistencies.</p>
        </article>
        <article class="timeline-card">
            <h3>Cross-functional communication</h3>
            <p>Collaborate with developers, PMs, and designers by asking precise questions, surfacing risks, and keeping defect reports actionable.</p>
        </article>
    </div>
</section>
<section class="section">
    <div class="container grid-2">
        <article class="note-card">
            <h2>Requirement analysis</h2>
            <p>I review requirements for ambiguity, completeness, consistency, and measurability. Missing acceptance criteria, unclear business rules, and undefined error handling are treated as quality risks.</p>
        </article>
        <article class="note-card">
            <h2>Mockup analysis</h2>
            <p>I inspect mockups for visual consistency, missing states, responsive behavior, contradictory labels, and details that can create implementation gaps later.</p>
        </article>
    </div>
</section>
<?php
get_footer();
