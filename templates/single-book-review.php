<?php 

/**
 * Template for single Book Review posts.
 * 
 * Wordpress checks for this file in the THEME folder first( template hierarchy )
 * We load it fom the plugin as a fallback using the 'single_template' filter.
 * 
 */

defined( 'ABSPATH' ) || exit;

get_header();

?>

  <main id="main" class="site-main">
    <?php while ( have_posts() ) : the_post(); ?>

    <article id="post-<?php the_ID(); ?>" <?php post_class(); ?> >

      <header>
        <h1>
          <?php the_title(); ?> 
        </h1>
      </header>

      <?php 
        $author = get_post_meta( get_the_id(), '_book_author', true);
        $isbn = get_post_meta( get_the_id(), '_book_isbn', true );
        $rating = get_post_meta( get_the_id(), '_book_rating', true );

      ?>

      <div class="book-details">

        <?php if( $author ) : ?>
          <p><strong>Author: </strong><?php echo esc_html( $author ); ?></p>
        <?php endif; ?>

        <?php if( $isbn ) : ?>
          <p><strong>ISBN: </strong><?php echo esc_html( $isbn ) ; ?></p>
        <?php endif; ?>

        <?php if( $rating ) : ?>
          <p><strong>Rating: </strong>
          <?php 
            //Build star display without echoing raw integers
            $stars = str_repeat( '★', (int) $rating );
            $empty = str_repeat( '☆', 5 - (int) $rating );
            echo esc_html( $stars . $empty ) . ' (' . absint( $rating ) . ' /5)' ;
          ?>
          </p>
        <?php endif; ?>
      </div>

      <div class="book-review-content">
        <?php the_content(); ?>
      </div>

    </article>

    <?php endwhile; ?>
  </main>



<?php 

    get_footer();