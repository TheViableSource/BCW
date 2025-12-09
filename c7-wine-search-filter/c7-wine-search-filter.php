<?php
/**
 * Plugin Name: Commerce7 Wine Search & Filter
 * Plugin URI: https://yoursite.com
 * Description: Advanced wine search and filtering for Commerce7 integration with customizable frontend and backend controls
 * Version: 1.0.0
 * Author: Your Name
 * Author URI: https://yoursite.com
 * Requires at least: 6.0
 * Tested up to: 6.8
 * Requires PHP: 7.4
 * License: GPL3
 * License URI: https://www.gnu.org/licenses/gpl-3.0.en.html
 * Text Domain: c7-wine-search-filter
 * Domain Path: /languages
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

// Define plugin constants
define( 'C7WSF_VERSION', '1.0.0' );
define( 'C7WSF_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'C7WSF_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'C7WSF_PLUGIN_FILE', __FILE__ );

/**
 * Main Plugin Class
 */
class C7_Wine_Search_Filter {
	
	/**
	 * Single instance
	 */
	private static $instance = null;
	
	/**
	 * Get instance
	 */
	public static function get_instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}
	
	/**
	 * Constructor
	 */
	private function __construct() {
		$this->load_dependencies();
		$this->init_hooks();
	}
	
	/**
	 * Load required files
	 */
	private function load_dependencies() {
		require_once C7WSF_PLUGIN_DIR . 'includes/class-c7wsf-api.php';
		require_once C7WSF_PLUGIN_DIR . 'includes/class-c7wsf-ajax.php';
		require_once C7WSF_PLUGIN_DIR . 'includes/class-c7wsf-shortcodes.php';
		require_once C7WSF_PLUGIN_DIR . 'admin/class-c7wsf-admin.php';
		
		// Load Gutenberg block if WordPress version supports it
		if ( version_compare( $GLOBALS['wp_version'], '5.4', '>' ) ) {
			require_once C7WSF_PLUGIN_DIR . 'includes/class-c7wsf-blocks.php';
		}
	}
	
	/**
	 * Initialize hooks
	 */
	private function init_hooks() {
		add_action( 'plugins_loaded', array( $this, 'init' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_scripts' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'admin_enqueue_scripts' ) );
		
		// Activation hook
		register_activation_hook( __FILE__, array( $this, 'activate' ) );
		
		// Deactivation hook
		register_deactivation_hook( __FILE__, array( $this, 'deactivate' ) );
	}
	
	/**
	 * Initialize plugin
	 */
	public function init() {
		// Load text domain
		load_plugin_textdomain( 'c7-wine-search-filter', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
		
		// Initialize components
		C7WSF_Admin::get_instance();
		C7WSF_AJAX::get_instance();
		C7WSF_Shortcodes::get_instance();
		
		if ( class_exists( 'C7WSF_Blocks' ) ) {
			C7WSF_Blocks::get_instance();
		}
	}
	
	/**
	 * Enqueue frontend scripts and styles
	 */
	public function enqueue_scripts() {
		// CSS
		wp_enqueue_style(
			'c7wsf-frontend',
			C7WSF_PLUGIN_URL . 'assets/css/frontend.css',
			array(),
			C7WSF_VERSION
		);
		
		// JavaScript
		wp_enqueue_script(
			'c7wsf-frontend',
			C7WSF_PLUGIN_URL . 'assets/js/frontend.js',
			array( 'jquery' ),
			C7WSF_VERSION,
			true
		);
		
		// Localize script for AJAX
		wp_localize_script(
			'c7wsf-frontend',
			'c7wsfAjax',
			array(
				'ajaxurl' => admin_url( 'admin-ajax.php' ),
				'nonce'   => wp_create_nonce( 'c7wsf_nonce' ),
			)
		);
	}
	
	/**
	 * Enqueue admin scripts and styles
	 */
	public function admin_enqueue_scripts( $hook ) {
		// Only load on plugin settings page
		if ( 'toplevel_page_c7-wine-search-filter' !== $hook ) {
			return;
		}
		
		wp_enqueue_style(
			'c7wsf-admin',
			C7WSF_PLUGIN_URL . 'assets/css/admin.css',
			array(),
			C7WSF_VERSION
		);
		
		wp_enqueue_script(
			'c7wsf-admin',
			C7WSF_PLUGIN_URL . 'assets/js/admin.js',
			array( 'jquery' ),
			C7WSF_VERSION,
			true
		);
	}
	
	/**
	 * Plugin activation
	 */
	public function activate() {
		// Set default options
		$default_options = array(
			'c7_tenant_id'           => '',
			'c7_api_key'             => '',
			'show_out_of_stock'      => 'no',
			'default_sort'           => 'name',
			'items_per_page'         => 12,
			'enabled_filters'        => array(
				'search'  => true,
				'varietal' => true,
				'type'    => true,
				'vintage' => true,
				'price'   => true,
			),
			'hidden_categories'      => array(),
			'hidden_varietals'       => array(),
			'hidden_types'           => array(),
		);
		
		add_option( 'c7wsf_settings', $default_options );
		
		// Flush rewrite rules
		flush_rewrite_rules();
	}
	
	/**
	 * Plugin deactivation
	 */
	public function deactivate() {
		flush_rewrite_rules();
	}
}

/**
 * Initialize plugin
 */
function c7wsf_init() {
	return C7_Wine_Search_Filter::get_instance();
}

// Start the plugin
c7wsf_init();
