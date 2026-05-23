<?php
/**
 * Search Template
 * 
 * @package DS_Theme
 */

get_header(); ?>

<div class="container">
    <div class="row">
        <main class="main-content">
            <header class="search-header">
                <h1 class="search-title">
                    <?php
                    printf(
                        esc_html__( 'Search Results for: %s', 'ds-theme' ),
                        '<span>' . get_search_query() . '</span>'
                    );
                    ?>
                </h1>
            </header>
            
            <?php
            if ( have_posts() ) {
                while ( have_posts() ) {
                    the_post();
                    ?>
                    <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                        <header class="entry-header">
                            <h2 class="entry-title">
                                <a href="<?php the_permalink(); ?>" rel="bookmark">
                                    <?php the_title(); ?>
                                </a>
                            </h2>
                            <div class="entry-meta">
                                <span class="posted-on">
                                    <?php echo get_the_date(); ?>
                                </span>
                            </div>
                        </header>
                        
                        <div class="entry-content">
                            <?php the_excerpt(); ?>
                            <a href="<?php the_permalink(); ?>" class="read-more">
                                <?php esc_html_e( 'Continue Reading', 'ds-theme' ); ?>
                            </a>
                        </div>
                    </article>
                    <?php
                }
                
                // Pagination
                echo '<nav class="pagination">';
                echo paginate_links();
                echo '</nav>';
            } else {
                ?>
                <article>
                    <h2><?php esc_html_e( 'Nothing Found', 'ds-theme' ); ?></h2>
                    <p>
                        <?php
                        printf(
                            esc_html__( 'Sorry, but nothing matched your search terms: %s. Please try again with different keywords.', 'ds-theme' ),
                            '<strong>' . get_search_query() . '</strong>'
                        );
                        ?>
                    </p>
                    <?php get_search_form(); ?>
                </article>
                <?php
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
