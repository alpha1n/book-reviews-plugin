<?php 

  /**
   * Registers the Book Review Custom Post Type
   */

  defined( 'ABSPATH' ) || exit; 


  /**
   * register_book_review_cpt()
   * 
   * Hooked into 'init' so Wordpress has fully loaded before we try
   * to register anyting. Calling this too early ( e.g. on plugins_loaded )
   * would fail silently 
   * 
   */

  function register_book_review_cpt()
  {

    $labels = array(
      'name' => 'Book Reviews',
      'singular_name' => 'Book Review',
      'add_new_item' => 'Add New Book Review',
      'edit_item' => 'Edit Book Review',
      'new_item' => 'New Book Review',
      'view_item' => 'View Book Review',
      'search_items' => 'Search Book Reviews',
      'not_found' => 'No book reviews found',
      'not_found_in_trash' => 'No book reviews found in trash'
    );

    $args = array(
      'labels' => $labels,

      //Makes the CPT visible in admin menus and on the frontend 
      'public' => true,

      //Adds it to the admin sidebar with its own icon
      'show_in_menu' => true,
      'menu_icon' => 'dashicons-book-alt',

      //Determines which default Wordpress UI elements to enable
      //'title' = the post field 
      //'editor = the main content block editor 
      //'thumbnail' = featured image support 
      'supports' => array( 'title', 'editor', 'thumbnail' ),

      //Exposes this CPT to the REST API - required for Gutenberg 
      'show_in_rest' => true,

      //Enables archive pages at /book-reviews/
      'has_archive' => true,

      //THe URL slug 
      'rewrite' => array( 'slug' => 'book-review' ),
    );

    register_post_type( 'book_review', $args );
  }

  add_action( 'init', 'register_book_review_cpt' );

  /**
   * load_book_review_template()
   * 
   * The 'single_template' filter lets plugins supply a template 
   * when the active theme doesn't have one.
   * Theme templates always take priority - we only step in as a fallback 
   * 
   * @param string $template Path to the template WP resolved so far.
   * @return string Our template path if applicable, otherwise unchanged
   */

  function load_book_review_template( $template )
  {
    if( is_singular( 'book_review' ) )
    {
      $plugin_template = plugin_dir_path( dirname( __FILE__ ) ) . 'templates/single-book-review.php';

      if( file_exists( $plugin_template ) ) 
      {
        return $plugin_template;
      }
    }

    return $template;
  }

  add_filter( 'single_template', 'load_book_review_template' ) ;

