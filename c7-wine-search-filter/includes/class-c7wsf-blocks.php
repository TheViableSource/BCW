<?php
/**
 * Gutenberg Blocks Handler
 * 
 * Handles Gutenberg block registration
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class C7WSF_Blocks {
	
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
		add_action( 'init', array( $this, 'register_blocks' ) );
		add_action( 'enqueue_block_editor_assets', array( $this, 'enqueue_block_editor_assets' ) );
	}
	
	/**
	 * Register blocks
	 */
	public function register_blocks() {
		// Register block type
		register_block_type( 'c7wsf/wine-search', array(
			'render_callback' => array( $this, 'render_block' ),
			'attributes'      => array(
				'layout' => array(
					'type'    => 'string',
					'default' => 'grid',
				),
				'columns' => array(
					'type'    => 'string',
					'default' => '3',
				),
				'showFilters' => array(
					'type'    => 'boolean',
					'default' => true,
				),
				'showSearch' => array(
					'type'    => 'boolean',
					'default' => true,
				),
				'showSort' => array(
					'type'    => 'boolean',
					'default' => true,
				),
			),
		) );
	}
	
	/**
	 * Enqueue block editor assets
	 */
	public function enqueue_block_editor_assets() {
		wp_enqueue_script(
			'c7wsf-blocks',
			C7WSF_PLUGIN_URL . 'assets/js/blocks.js',
			array( 'wp-blocks', 'wp-element', 'wp-editor', 'wp-components', 'wp-i18n' ),
			C7WSF_VERSION,
			true
		);
		
		wp_enqueue_style(
			'c7wsf-blocks-editor',
			C7WSF_PLUGIN_URL . 'assets/css/blocks-editor.css',
			array( 'wp-edit-blocks' ),
			C7WSF_VERSION
		);
	}
	
	/**
	 * Render block
	 *
	 * @param array $attributes Block attributes
	 * @return string
	 */
	public function render_block( $attributes ) {
		$atts = array(
			'layout'       => isset( $attributes['layout'] ) ? $attributes['layout'] : 'grid',
			'columns'      => isset( $attributes['columns'] ) ? $attributes['columns'] : '3',
			'show_filters' => isset( $attributes['showFilters'] ) && $attributes['showFilters'] ? 'yes' : 'no',
			'show_search'  => isset( $attributes['showSearch'] ) && $attributes['showSearch'] ? 'yes' : 'no',
			'show_sort'    => isset( $attributes['showSort'] ) && $attributes['showSort'] ? 'yes' : 'no',
		);
		
		return C7WSF_Shortcodes::get_instance()->wine_search_shortcode( $atts );
	}
}
