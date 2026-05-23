
    <footer class="site-footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-widgets">
                    <?php
                    for ( $i = 1; $i <= 3; $i++ ) {
                        if ( is_active_sidebar( "footer-$i" ) ) {
                            echo '<div class="footer-widget-area">';
                            dynamic_sidebar( "footer-$i" );
                            echo '</div>';
                        }
                    }
                    ?>
                </div>
            </div>
            <div class="footer-bottom">
                <div class="footer-nav">
                    <?php
                    wp_nav_menu( array(
                        'theme_location' => 'footer',
                        'menu_class'     => 'footer-menu',
                        'fallback_cb'    => false,
                    ) );
                    ?>
                </div>
                <p class="copyright">
                    &copy; <?php echo esc_html( date( 'Y' ) ); ?> 
                    <a href="<?php echo esc_url( home_url() ); ?>" rel="home">
                        <?php bloginfo( 'name' ); ?>
                    </a>
                    • All rights reserved
                </p>
            </div>
        </div>
    </footer>
    
    <?php wp_footer(); ?>
</body>
</html>
