<?php
if (!defined('ABSPATH')) {
    exit;
}
?>
</main>
<footer class="site-footer">
    <div class="container site-footer__inner">
        <p class="footer-note">Built for WordPress Multisite with reusable QA portfolio sections, structured content, and recruiter-friendly presentation.</p>
        <nav class="footer-nav" aria-label="<?php esc_attr_e('Footer menu', 'qa-portfolio-multisite'); ?>">
            <?php
            wp_nav_menu([
                'theme_location' => 'footer',
                'container'      => false,
                'menu_class'     => 'menu',
                'fallback_cb'    => 'qa_portfolio_menu_fallback',
            ]);
            ?>
        </nav>
    </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
