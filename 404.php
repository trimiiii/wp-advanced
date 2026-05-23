<?php
/**
 * 404 Template
 * 
 * @package DS_Theme
 */

get_header(); ?>

<div class="container">
    <div class="row">
        <main class="main-content">
            <article class="error-404">
                <header class="entry-header">
                    <h1 class="entry-title">
                        <?php esc_html_e( '404: Page Not Found', 'ds-theme' ); ?>
                    </h1>
                </header>
                
                <div class="entry-content">
                    <p>
                        <?php esc_html_e( 'Oops! It looks like the page you\'re looking for doesn\'t exist or has been moved.', 'ds-theme' ); ?>
                    </p>
                    
                    <div class="error-actions">
                        <a href="<?php echo esc_url( home_url() ); ?>" class="button">
                            <?php esc_html_e( 'Go to Homepage', 'ds-theme' ); ?>
                        </a>
                    </div>
                    
                    <div class="error-help">
                        <h3><?php esc_html_e( 'What can you do?', 'ds-theme' ); ?></h3>
                        <ul>
                            <li>
                                <a href="<?php echo esc_url( home_url() ); ?>">
                                    <?php esc_html_e( 'Return to Homepage', 'ds-theme' ); ?>
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo esc_url( wp_login_url() ); ?>">
                                    <?php esc_html_e( 'Log In', 'ds-theme' ); ?>
                                </a>
                            </li>
                        </ul>
                    </div>
                    
                    <h3><?php esc_html_e( 'Search instead', 'ds-theme' ); ?></h3>
                    <?php get_search_form(); ?>
                </div>
            </article>
        </main>
        
        <aside class="sidebar">
            <?php
            if ( is_active_sidebar( 'primary-sidebar' ) ) {
                dynamic_sidebar( 'primary-sidebar' );
            }
            ?>
        </aside>
    </div>
</div>

<?php get_footer(); ?>
