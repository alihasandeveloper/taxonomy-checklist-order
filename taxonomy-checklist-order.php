<?php
/**
 * Plugin Name:       Taxonomy Checklist Order
 * Plugin URI:        https://github.com/alihasandeveloper
 * Description:       Taxonomy Checklist Order is a lightweight WordPress plugin that preserves the category and taxonomy hierarchy on the post editing screen.
 * Version:           1.0.0
 * Requires at least: 5.0
 * Requires PHP:      7.4
 * Author:            Ali Hasan
 * Author URI:        https://profiles.wordpress.org/alihasanbd/
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       taxonomy-checklist-order
 */

// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Main Plugin Class.
 */
class Taxonomy_Checklist_Order {

	/**
	 * Instance of this class.
	 *
	 * @var object
	 */
	private static $instance = null;

	/**
	 * Initialize the plugin.
	 */
	public function __construct() {
		add_filter( 'wp_terms_checklist_args', array( $this, 'change_taxonomy_checkbox_list_order' ), 10, 2 );
	}

	/**
	 * Get the singleton instance.
	 *
	 * @return Taxonomy_Checklist_Order
	 */
	public static function get_instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Disables the 'checked_ontop' argument to preserve hierarchy.
	 *
	 * @param array $args    The checklist arguments.
	 * @param int   $post_id The post ID.
	 * @return array
	 */
	public function change_taxonomy_checkbox_list_order( $args, $post_id ) {
		if ( isset( $args['taxonomy'] ) ) {
			$args['checked_ontop'] = false;
		}

		return $args;
	}
}

/**
 * Execute the plugin.
 */
function run_wp_taxonomy_checklist_order() {
	return Taxonomy_Checklist_Order::get_instance();
}

run_wp_taxonomy_checklist_order();

