<?php
/*
Template Name: Contact Page
*/
get_header();
if (have_posts()) {
    the_post();
}

$email = qa_portfolio_get_profile_value('email');
$linkedin_url = qa_portfolio_get_profile_value('linkedin_url');
$github_url = qa_portfolio_get_profile_value('github_url');
$telegram_url = qa_portfolio_get_profile_value('telegram_url');
$contact_heading = qa_portfolio_get_profile_value('contact_heading');
$contact_cta = qa_portfolio_get_profile_value('contact_cta');
$page_content = trim((string) get_post_field('post_content', get_the_ID()));
?>
<section class="page-hero"><div class="container"><div class="page-hero__content"><p class="eyebrow">Contact</p><h1><?php the_title(); ?></h1><p class="section-copy">Simple, recruiter-friendly contact options with a form area that can be replaced by a shortcode from the preferred form plugin.</p></div></div></section>
<section class="section"><div class="container grid-2">
    <article class="contact-card">
        <h2><?php echo esc_html($contact_heading); ?></h2>
        <ul class="icon-list">
            <?php if ($email !== '') : ?><li><span>Email</span><strong><a href="mailto:<?php echo antispambot(esc_attr($email)); ?>"><?php echo esc_html($email); ?></a></strong></li><?php endif; ?>
            <?php if ($linkedin_url !== '') : ?><li><span>LinkedIn</span><strong><a href="<?php echo esc_url($linkedin_url); ?>">Open profile</a></strong></li><?php endif; ?>
            <?php if ($github_url !== '') : ?><li><span>GitHub</span><strong><a href="<?php echo esc_url($github_url); ?>">View repositories</a></strong></li><?php endif; ?>
            <?php if ($telegram_url !== '') : ?><li><span>Telegram</span><strong><a href="<?php echo esc_url($telegram_url); ?>">Start chat</a></strong></li><?php endif; ?>
        </ul>
        <p><?php echo esc_html($contact_cta); ?></p>
    </article>
    <article class="contact-card">
        <h2><?php echo $page_content !== '' ? 'Get in touch' : 'Contact form'; ?></h2>
        <?php if ($page_content !== '') : ?>
            <div class="rich-text">
                <?php echo apply_filters('the_content', $page_content); ?>
            </div>
        <?php else : ?>
            <form>
                <div class="form-grid">
                    <label><span class="screen-reader-text">Name</span><input type="text" placeholder="Your name"></label>
                    <label><span class="screen-reader-text">Email</span><input type="email" placeholder="Your email"></label>
                    <label class="full"><span class="screen-reader-text">Company</span><input type="text" placeholder="Company / role"></label>
                    <label class="full"><span class="screen-reader-text">Message</span><textarea placeholder="Tell me about the role or project"></textarea></label>
                    <div class="full"><button type="submit">Send inquiry</button></div>
                </div>
            </form>
            <p>Replace this fallback with a shortcode in the page editor if the network uses Fluent Forms, Gravity Forms, or Contact Form 7.</p>
        <?php endif; ?>
    </article>
</div></section>
<?php get_footer();
