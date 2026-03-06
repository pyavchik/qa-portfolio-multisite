<?php
/*
Template Name: Skills Page
*/
get_header();
?>
<section class="page-hero">
    <div class="container"><div class="page-hero__content"><p class="eyebrow">Skills</p><h1><?php the_title(); ?></h1><p class="section-copy">Grouped skills with explanation, tools, practical examples, and confidence labels.</p></div></div>
</section>
<section class="section"><div class="container table-wrap">
<table>
    <thead><tr><th>Skill Group</th><th>Explanation</th><th>Tools Used</th><th>Practical Examples</th><th>Confidence</th></tr></thead>
    <tbody>
        <tr><td>Web Testing</td><td>Functional, non-functional, responsive, cross-browser, regression, smoke, and UI validation for web products.</td><td>Chrome DevTools, BrowserStack concept, WordPress, issue trackers</td><td>Checkout flow, user profile forms, responsive navigation, browser-specific UI defects</td><td><span class="badge">Strong</span></td></tr>
        <tr><td>API Testing</td><td>Functional API cases, CRUD operations, chained requests, variable management, and response validation.</td><td>Postman, JSON, API docs</td><td>Auth token flow, create-update-delete entity lifecycle, negative response checks</td><td><span class="badge">Strong</span></td></tr>
        <tr><td>Test Documentation</td><td>Test cases, checklists, test plans, bug reports, summary reports, and traceability thinking.</td><td>TestRail, Confluence, spreadsheets</td><td>Release checklist, full test case set, severity-based bug report, summary by risk area</td><td><span class="badge">Strong</span></td></tr>
        <tr><td>Test Design</td><td>Apply EP, BVA, decision tables, state transitions, pairwise, and error guessing where they fit best.</td><td>Mind maps, matrices, notes</td><td>Boundary checks on forms, decision rules for permissions, state transitions for order lifecycle</td><td><span class="badge badge--success">Applied in practice</span></td></tr>
        <tr><td>Technical Skills</td><td>HTML, CSS, SQL, client-server architecture, DevTools, Git, terminal, Ubuntu, Docker, WordPress Multisite basics.</td><td>Git, Ubuntu, Docker, MySQL, browser network tools</td><td>DOM inspection, SQL verification, basic CLI work, environment setup support</td><td><span class="badge">Working proficiency</span></td></tr>
    </tbody>
</table>
</div></section>
<section class="section"><div class="container grid-2">
    <article class="card"><h2>What I check in responsive design</h2><?php qa_portfolio_render_list(['Breakpoints and layout shifts', 'Text wrapping and truncation', 'Touch target size', 'Navigation and modal behavior', 'Form usability on mobile']); ?></article>
    <article class="card"><h2>What I validate in API CRUD flows</h2><?php qa_portfolio_render_list(['Authentication and authorization', 'Status codes and response schema', 'Entity relationships', 'Negative paths and invalid data', 'Data persistence after actions']); ?></article>
</div></section>
<?php get_footer();
