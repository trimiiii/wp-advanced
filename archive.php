<?php
/**
 * Archive Template
 * 
 * @package DS_Theme
 */

get_header(); ?>

<div class="container">
    <div class="row">
        <main class="main-content">
            <header class="archive-header">
                <?php
                the_archive_title( '<h1 class="archive-title">', '</h1>' );
                the_archive_description( '<div class="archive-description">', '</div>' );
                ?>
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
                                <span class="byline">
                                    by <?php the_author_posts_link(); ?>
                                </span>
                            </div>
                        </header>
                        
                        <?php
                        if ( has_post_thumbnail() ) {
                            echo '<div class="entry-image">';
                            echo '<a href="' . get_the_permalink() . '">';
                            the_post_thumbnail( 'medium' );
                            echo '</a>';
                            echo '</div>';
                        }
                        ?>
                        
                        <div class="entry-content">
                            <?php the_excerpt(); ?>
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
                    <h2><?php esc_html_e( 'No posts found', 'ds-theme' ); ?></h2>
                    <p><?php esc_html_e( 'Sorry, no posts match your criteria.', 'ds-theme' ); ?></p>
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
