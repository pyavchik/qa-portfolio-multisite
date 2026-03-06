<?php
/*
Template Name: Tools Page
*/
get_header();
?>
<section class="page-hero"><div class="container"><div class="page-hero__content"><p class="eyebrow">Tools</p><h1><?php the_title(); ?></h1><p class="section-copy">Tooling overview presented as practical QA capabilities instead of a generic logo wall.</p></div></div></section>
<section class="section"><div class="container grid-4">
    <article class="tool-card"><h2>Postman</h2><p>API collections, environments, chained requests, assertions, and response validation.</p></article>
    <article class="tool-card"><h2>TestRail</h2><p>Test cases, execution tracking, coverage organization, and reporting support.</p></article>
    <article class="tool-card"><h2>Confluence</h2><p>Test plans, review notes, defect context, and collaboration artifacts.</p></article>
    <article class="tool-card"><h2>Chrome DevTools</h2><p>DOM inspection, responsive mode, network analysis, and frontend debugging support.</p></article>
    <article class="tool-card"><h2>Git</h2><p>Basic source control workflows and collaboration with development teams.</p></article>
    <article class="tool-card"><h2>Ubuntu</h2><p>Terminal basics, local environment familiarity, and practical QA workflows.</p></article>
    <article class="tool-card"><h2>Docker</h2><p>Basic environment awareness and containerized test setup familiarity.</p></article>
    <article class="tool-card"><h2>MySQL / SQL</h2><p>Data validation, record checks, and query-based verification during testing.</p></article>
    <article class="tool-card"><h2>Cross-browser concepts</h2><p>BrowserStack or equivalent workflows for compatibility verification.</p></article>
    <article class="tool-card"><h2>WordPress Multisite</h2><p>Practical use of subsites, reusable content structure, and admin-friendly maintenance.</p></article>
</div></section>
<?php get_footer();
