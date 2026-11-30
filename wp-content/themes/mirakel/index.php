<?php
/**
 * Fallback for anything without its own template (other pages, posts, search, archives).
 */
defined( 'ABSPATH' ) || exit;
get_header();
?>
<section class="sec wp-fallback">
  <h1 class="wp-fallback__title"><?php
    if ( is_singular() ) {
        single_post_title();
    } elseif ( is_search() ) {
        /* translators: %s: search query */
        printf( esc_html__( 'Zoeken: %s', 'mirakel' ), esc_html( get_search_query() ) );
    } else {
        the_archive_title();
    }
  ?></h1>
  <div class="wp-fallback__content">
    <?php
    if ( have_posts() ) {
        while ( have_posts() ) {
            the_post();
            if ( is_singular() ) {
                the_content();
            } else {
                echo '<h2><a href="' . esc_url( get_permalink() ) . '">' . esc_html( get_the_title() ) . '</a></h2>';
                the_excerpt();
            }
        }
        the_posts_pagination();
    } else {
        echo '<p>' . esc_html__( 'Niets gevonden.', 'mirakel' ) . '</p>';
    }
    ?>
  </div>
</section>
<?php
get_footer();
