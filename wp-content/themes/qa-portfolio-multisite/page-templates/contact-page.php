<?php
/*
Template Name: Contact Page
*/
get_header();

$email = qa_portfolio_get_profile_value('email');
$linkedin_url = qa_portfolio_get_profile_value('linkedin_url');
$github_url = qa_portfolio_get_profile_value('github_url');
$telegram_url = qa_portfolio_get_profile_value('telegram_url');
$contact_heading = qa_portfolio_get_profile_value('contact_heading');
$contact_cta = qa_portfolio_get_profile_value('contact_cta');
?>
<section class="page-hero"><div class="container"><div class="page-hero__content"><p class="eyebrow">Contact</p><h1><?php the_title(); ?></h1><p class="section-copy">Simple, recruiter-friendly contact options with a form area that can be replaced by a shortcode from the preferred form plugin.</p></div></div></section>
<section class="section"><div class="container grid-2">
    <article class="contact-card">
        <h2><?php echo esc_html($contact_heading); ?></h2>
        <ul class="icon-list">
            <?php if ($email !== '') : ?><li><span>Email</span><strong><?php echo esc_html($email); ?></strong></li><?php endif; ?>
            <?php if ($linkedin_url !== '') : ?><li><span>LinkedIn</span><strong><?php echo esc_html($linkedin_url); ?></strong></li><?php endif; ?>
            <?php if ($github_url !== '') : ?><li><span>GitHub</span><strong><?php echo esc_html($github_url); ?></strong></li><?php endif; ?>
            <?php if ($telegram_url !== '') : ?><li><span>Telegram</span><strong><?php echo esc_html($telegram_url); ?></strong></li><?php endif; ?>
        </ul>
        <p><?php echo esc_html($contact_cta); ?></p>
    </article>
    <article class="contact-card">
        <h2>Contact form</h2>
        <form>
            <div class="form-grid">
                <label><span class="screen-reader-text">Name</span><input type="text" placeholder="Your name"></label>
                <label><span class="screen-reader-text">Email</span><input type="email" placeholder="Your email"></label>
                <label class="full"><span class="screen-reader-text">Company</span><input type="text" placeholder="Company / role"></label>
                <label class="full"><span class="screen-reader-text">Message</span><textarea placeholder="Tell me about the role or project"></textarea></label>
                <div class="full"><button type="submit">Send inquiry</button></div>
            </div>
        </form>
        <p>In production, replace this form with a shortcode from Fluent Forms, Gravity Forms, or Contact Form 7 if network policy allows plugins.</p>
    </article>
</div></section>
<?php get_footer();
