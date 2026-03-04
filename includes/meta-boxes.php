<?php 

/**
 * Meta box registration for Book Reviews 
 */

defined( "ABSPATH" ) || exit; 

/**
 * add_book_review_meta_box
 * 
 * 'add_meta_boxes' fires afer all built-in meta boxes are added,
 * makeing it the correct hook for registering your own.
 */

function add_book_review_meta_box()
{

  add_meta_box(
    'book_review_details',
    'Book Details',
    'render_book_review_meta_box',
    'book-review',
    'normal',
    'high'
  );
}

add_action( 'add_meta_boxes', 'add_book_review_meta_box' );

/**
 * render_book_review_meta_box
 * 
 * @param WP_Post $post  The current post object, passed automatically by WP.
 * 
 * wp_nonce_field() outputs a hidden input we'll verify on save.
 * It ties the nonce to a specific action string so it can't be 
 * reused for a differnt form or action 
 * 
 * get_post_meta() retrieves saved values so the form prefills
 * when editing an existing post 
 */

function render_book_review_meta_box( $post )
{
  //Generate nonce - first arg is the action name we'll verify against on save 
  wp_nonce_field( 'save_book_review_meta', 'book_review_nonce' );

  //Retrieve existing values (empty string if not yet saved )
  $author = get_post_meta( $post->ID, '_book_author', true );
  $isbn = get_post_meta( $post->ID, '_book_isbn', true );
  $rating = get_post_meta( $post->ID, '_book_rating', true );

  ?>


    <table class="form-table">
      <tr>  
        <th>
          <label for="book_author">Author</label>
        </th>
        <td>  
          <!-- esc_attr() prevents XSS if a saved value contains quotes or HTML -->
          <input type="text" id="book_author" name="book_author" value="<?php echo esc_attr( $author ) ?>" class="regular-text">
        </td>
      </tr>

      <tr>
        <th>
          <label for="book_isbn">ISBN</label>
        </th>
        <td>
          <input type="text" id="book_isbn" name="book_isbn" value="<?php echo esc_attr( $isbn ); ?> " class="regular-text">
        </td>
      </tr>

      <tr>
        <th>
          <label for="book_rating">Rating ( 1-5 )</label>
        </th>
        <td>
          <select name="book_rating" id="book_rating">
            <?php for( $i = 1; $i <= 5; $i++ ) : ?>
              <option value="<?php echo $i; ?>" <?php selected( $rating, $i ); //Outputs selected="selected" when values match. ?> >
              <?php echo $i; ?> Star<?php echo $i > 1 ? 's' : ''; ?> 

            <?php endfor; ?>
          </select>
        </td>
      </tr>
    </table>


  <?php 




}