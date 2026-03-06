<?php
/*
Template Name: QA Artifacts Page
*/
get_header();
?>
<section class="page-hero"><div class="container"><div class="page-hero__content"><p class="eyebrow">QA Artifacts</p><h1><?php the_title(); ?></h1><p class="section-copy">Structured samples that show QA logic, traceability, and report quality.</p></div></div></section>
<section class="section"><div class="container grid-2">
    <article class="artifact-card"><h2>Test cases</h2><div class="table-wrap"><table><thead><tr><th>ID</th><th>Scenario</th><th>Expected Result</th></tr></thead><tbody><tr><td>TC-01</td><td>User logs in with valid credentials</td><td>Dashboard loads and session is created</td></tr><tr><td>TC-02</td><td>Password field left empty</td><td>Validation message appears and login is blocked</td></tr></tbody></table></div></article>
    <article class="artifact-card"><h2>Checklists</h2><details open><summary>Release smoke checklist</summary><p>Login, navigation, main CTA actions, browser console review, and critical business path validation.</p></details><details><summary>Responsive design checklist</summary><p>Breakpoints, spacing, image scaling, button accessibility, mobile menu, and form usability.</p></details></article>
    <article class="artifact-card"><h2>Bug reports</h2><p><strong>Title:</strong> Checkout total does not update after quantity change on mobile.</p><p><strong>Severity:</strong> Major</p><p><strong>Steps:</strong> Open cart on mobile width, update item quantity, observe stale total amount.</p><p><strong>Expected:</strong> Cart total refreshes immediately and matches the backend response.</p></article>
    <article class="artifact-card"><h2>Test summary reports</h2><p>Summary by scope, executed coverage, blocked items, open defects by severity, residual risk, and release recommendation.</p></article>
    <article class="artifact-card"><h2>Requirement review notes</h2><p>Flag ambiguous field validation, undefined error states, missing acceptance criteria for empty states, and unclear permission rules.</p></article>
    <article class="artifact-card"><h2>API scenario documentation</h2><p>Document preconditions, endpoints, request bodies, auth model, variable dependencies, and expected response state after each step.</p></article>
</div></section>
<?php get_footer();
