<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php bloginfo( 'description' ); ?>">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
    
    <header class="site-header">
        <div class="container">
            <div class="header-content">
                <div class="site-branding">
                    <?php
                    if ( has_custom_logo() ) {
                        the_custom_logo();
                    }
                    ?>
                    <div class="site-info">
                        <h1 class="site-title">
                            <a href="<?php echo esc_url( home_url() ); ?>" rel="home">
                                <?php bloginfo( 'name' ); ?>
                            </a>
                        </h1>
                        <p class="site-description"><?php bloginfo( 'description' ); ?></p>
                    </div>
                </div>
                <nav class="primary-navigation" role="navigation" aria-label="Primary Menu">
                    <?php
                    wp_nav_menu( array(
                        'theme_location' => 'primary',
                        'menu_class'     => 'primary-menu',
                        'fallback_cb'    => 'wp_page_menu',
                    ) );
                    ?>
                </nav>
            </div>
        </div>
    </header>