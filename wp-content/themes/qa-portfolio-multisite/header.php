<?php
if (!defined('ABSPATH')) {
    exit;
}
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#content"><?php esc_html_e('Skip to content', 'qa-portfolio-multisite'); ?></a>
<header class="site-header">
    <div class="container site-header__inner">
        <div class="branding">
            <a class="branding__title" href="<?php echo esc_url(home_url('/')); ?>"><?php bloginfo('name'); ?></a>
            <span class="branding__tag"><?php bloginfo('description'); ?></span>
        </div>
        <button class="nav-toggle button button--ghost" type="button" data-nav-toggle aria-expanded="false" aria-controls="primary-menu">
            Menu
        </button>
        <nav class="main-nav" aria-label="<?php esc_attr_e('Primary menu', 'qa-portfolio-multisite'); ?>">
            <?php
            wp_nav_menu([
                'theme_location' => 'primary',
                'container'      => false,
                'menu_class'     => 'menu',
                'menu_id'        => 'primary-menu',
                'items_wrap'     => '<ul id="%1$s" class="%2$s" data-nav-menu>%3$s</ul>',
                'fallback_cb'    => 'qa_portfolio_menu_fallback',
            ]);
            ?>
        </nav>
    </div>
</header>
<main id="content">
