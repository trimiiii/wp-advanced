<?php
/**
 * Page Template
 * 
 * @package DS_Theme
 */

get_header(); ?>

<div class="container">
    <div class="row">
        <main class="main-content">
            <?php
            while ( have_posts() ) {
                the_post();
                ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                    <header class="entry-header">
                        <h1 class="entry-title"><?php the_title(); ?></h1>
                    </header>
                    
                    <?php
                    if ( has_post_thumbnail() ) {
                        echo '<div class="entry-image featured-image">';
                        the_post_thumbnail( 'large' );
                        echo '</div>';
                    }
                    ?>
                    
                    <div class="entry-content">
                        <?php
                        the_content();
                        
                        wp_link_pages( array(
                            'before' => '<nav class="page-links">',
                            'after'  => '</nav>',
                        ) );
                        ?>
                    </div><!-- .entry-content -->
                </article><!-- #post-<?php the_ID(); ?> -->
                
                <?php
                // Comments
                if ( comments_open() || get_comments_number() ) :
                    comments_template();
                endif;
            }
            ?>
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
