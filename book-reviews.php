<?php 

/**
 * Plugin Name: Book Reviews 
 * Plugin URI: https://github.com/alpha1n/book-reviews-plugin 
 * Description: A progressive plugin build for advancing Wordpress development skillset.
 * Version: 0.1.0
 * Author: Derrick Rippy
 * Author URI: https://derrickrippy.com/portfolio
 * License: GPL-2.0-or-service 
 * Text Domain: book-reviews 
 */

defined( 'ABSPATH' ) || exit;

//Load post type registration 
require_once plugin_dir_path( __FILE__ ) . 'includes/post-types.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/meta-boxes.php';
