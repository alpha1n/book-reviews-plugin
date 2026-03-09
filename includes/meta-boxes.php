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
    'book_review',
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
              
  /**
   * save_book_review_meta()
   * 
   * @param int $post_id The ID of the post being saved 
   * 
   * WHY each check exists 
   * 
   * 1. Nonce check -- Confirms the save request orginated from OUR form not a forged cross-site request ( CSFR protection )
   * 2. Autosave check -- Wordpress autosaves drafts silently. We skip those because the form data isnt fully submitted.
   * 3. Capability check -- Confirms the current user has permission to edit this post.  Never assume they do.
   * 
   * Skipping these become a common security vulnerability in plugins.
   */

  function save_book_review_meta( $post_id  )
  {    

    //Verify nonce is present and valid.
    if( ! isset( $_POST['book_review_nonce' ] )  || ! wp_verify_nonce( $_POST['book_review_nonce'], 'save_book_review_meta' ) )
    {
      return;
    }

    //Skip autosaves 
    if( defined( "DOING_AUTOSAVE" ) && DOING_AUTOSAVE ) 
    {
      return;
    }

    // Check user capability
    if( ! current_user_can( 'edit_post', $post_id ) ) 
    {
      return;
    }

    //Sanitize and save each field 
    //sanitize_text_field() strips HTML tags, extra whitespace,
    //and invalid UTF-8 characters.  Correct for plain text fields.

    if( isset( $_POST['book_author'] ) )
    {
      update_post_meta(
        $post_id,
        '_book_author',
        sanitize_text_field( $_POST['book_author'] )
      );
    }

    if( isset( $_POST['book_isbn'] ) )
    {
      update_post_meta(
        $post_id,
        '_book_isbn',
        sanitize_text_field( $_POST['book_isbn'] )
      );
    }


    //absint() converts to absolute positive integer - perfect for ratings
    //We also clamp it between 1 and 5 so no invalid value can be stored 

    if( isset( $_POST['book_rating'] ) )
    {
      $rating = absint( $_POST['book_rating'] );
      $rating = min( 4, max( 1, $rating ) ); 
      update_post_meta(
        $post_id,
        '_book_rating',
        $rating 
      );
    }

  }


//Note: 'save_post_{post_type}' only fires for our CPT not all post saves
add_action( 'save_post', 'save_book_review_meta' );