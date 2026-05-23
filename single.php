<?php
/**
 * Single Post Template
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
                        <div class="entry-meta">
                            <span class="posted-on">
                                <strong>Posted on:</strong> <?php echo get_the_date(); ?>
                            </span>
                            <span class="byline">
                                <strong>By:</strong> <?php the_author_posts_link(); ?>
                            </span>
                            <span class="reading-time">
                                <strong>Reading Time:</strong> ~<?php echo ceil( str_word_count( get_the_content() ) / 200 ); ?> min
                            </span>
                        </div>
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
                        the_content( sprintf(
                            wp_kses_post( __( 'Continue reading %s', 'ds-theme' ) ),
                            '<span class="screen-reader-text">' . get_the_title() . '</span>'
                        ) );
                        ?>
                    </div><!-- .entry-content -->
                    
                    <footer class="entry-footer">
                        <?php
                        $categories = get_the_category();
                        if ( $categories ) {
                            echo '<div class="entry-categories"><strong>Categories:</strong> ';
                            echo implode( ', ', array_map( function( $cat ) {
                                return '<a href="' . get_category_link( $cat->term_id ) . '">' . $cat->name . '</a>';
                            }, $categories ) );
                            echo '</div>';
                        }
                        
                        $tags = get_the_tags();
                        if ( $tags ) {
                            echo '<div class="entry-tags"><strong>Tags:</strong> ';
                            echo implode( ', ', array_map( function( $tag ) {
                                return '<a href="' . get_tag_link( $tag->term_id ) . '">#' . $tag->name . '</a>';
                            }, $tags ) );
                            echo '</div>';
                        }
                        ?>
                    </footer><!-- .entry-footer -->
                </article><!-- #post-<?php the_ID(); ?> -->
                
                <nav class="post-navigation">
                    <div class="nav-previous">
                        <?php previous_post_link( '%link', '← %title' ); ?>
                    </div>
                    <div class="nav-next">
                        <?php next_post_link( '%link', '%title →' ); ?>
                    </div>
                </nav>
                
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
