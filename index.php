<?php get_header(); ?>

<div class="container">
    <div class="row">
        <main class="main-content">
            <?php
            if ( have_posts() ) {
                while ( have_posts() ) {
                    the_post();
                    ?>
                    <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                        <header class="entry-header">
                            <h1 class="entry-title"><?php the_title(); ?></h1>
                            <div class="entry-meta">
                                <span class="posted-on">
                                    Posted on <?php echo get_the_date(); ?>
                                </span>
                                <span class="byline">
                                    by <?php the_author(); ?>
                                </span>
                            </div>
                        </header>
                        
                        <?php
                        if ( has_post_thumbnail() ) {
                            echo '<div class="entry-image">';
                            the_post_thumbnail( 'large' );
                            echo '</div>';
                        }
                        ?>
                        
                        <div class="entry-content">
                            <?php
                            if ( is_singular() ) {
                                the_content();
                            } else {
                                the_excerpt();
                            }
                            ?>
                        </div>
                    </article>
                    <?php
                }
                echo '<nav class="pagination">';
                echo paginate_links();
                echo '</nav>';
            } else {
                ?>
                <article>
                    <h2>No Posts Found</h2>
                    <p>Sorry, no posts were found. Please try a different search.</p>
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