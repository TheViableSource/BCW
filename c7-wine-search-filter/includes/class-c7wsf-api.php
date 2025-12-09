<?php
/**
 * Commerce7 API Handler
 * 
 * Handles all API requests to Commerce7
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class C7WSF_API {
	
	/**
	 * Single instance
	 */
	private static $instance = null;
	
	/**
	 * API Base URL
	 */
	private $api_base = 'https://api.commerce7.com/v1';
	
	/**
	 * Tenant ID
	 */
	private $tenant_id;
	
	/**
	 * API Key
	 */
	private $api_key;
	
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
		$settings = get_option( 'c7wsf_settings', array() );
		
		// Try to get tenant from Commerce7 for WordPress plugin if not set
		$c7wp_settings = get_option( 'c7wp_settings', array() );
		
		$this->tenant_id = ! empty( $settings['c7_tenant_id'] ) 
			? $settings['c7_tenant_id'] 
			: ( ! empty( $c7wp_settings['c7wp_tenant'] ) ? $c7wp_settings['c7wp_tenant'] : '' );
			
		$this->api_key = ! empty( $settings['c7_api_key'] ) ? $settings['c7_api_key'] : '';
	}
	
	/**
	 * Make API request
	 *
	 * @param string $endpoint API endpoint
	 * @param array  $args     Request arguments
	 * @return array|WP_Error
	 */
	private function make_request( $endpoint, $args = array() ) {
		if ( empty( $this->tenant_id ) ) {
			return new WP_Error( 'missing_tenant', __( 'Commerce7 Tenant ID is not configured', 'c7-wine-search-filter' ) );
		}
		
		$url = $this->api_base . $endpoint;
		
		$default_args = array(
			'headers' => array(
				'tenant' => $this->tenant_id,
			),
			'timeout' => 30,
		);
		
		// Add API key if provided
		if ( ! empty( $this->api_key ) ) {
			$default_args['headers']['Authorization'] = 'Bearer ' . $this->api_key;
		}
		
		$request_args = wp_parse_args( $args, $default_args );
		
		$response = wp_remote_get( $url, $request_args );
		
		if ( is_wp_error( $response ) ) {
			return $response;
		}
		
		$body = wp_remote_retrieve_body( $response );
		$data = json_decode( $body, true );
		
		$response_code = wp_remote_retrieve_response_code( $response );
		
		if ( $response_code !== 200 ) {
			return new WP_Error(
				'api_error',
				isset( $data['message'] ) ? $data['message'] : __( 'API request failed', 'c7-wine-search-filter' ),
				array( 'status' => $response_code )
			);
		}
		
		return $data;
	}
	
	/**
	 * Get all products
	 *
	 * @param array $params Query parameters
	 * @return array|WP_Error
	 */
	public function get_products( $params = array() ) {
		$cache_key = 'c7wsf_products_' . md5( serialize( $params ) );
		$cached = get_transient( $cache_key );
		
		if ( false !== $cached ) {
			return $cached;
		}
		
		$endpoint = '/product';
		
		// Build query string
		if ( ! empty( $params ) ) {
			$endpoint .= '?' . http_build_query( $params );
		}
		
		$result = $this->make_request( $endpoint );
		
		if ( ! is_wp_error( $result ) ) {
			// Cache for 5 minutes
			set_transient( $cache_key, $result, 5 * MINUTE_IN_SECONDS );
		}
		
		return $result;
	}
	
	/**
	 * Search products
	 *
	 * @param string $search_term Search term
	 * @param array  $filters     Additional filters
	 * @return array|WP_Error
	 */
	public function search_products( $search_term = '', $filters = array() ) {
		$params = array();
		
		// Add search term
		if ( ! empty( $search_term ) ) {
			$params['search'] = sanitize_text_field( $search_term );
		}
		
		// Add filters
		$settings = get_option( 'c7wsf_settings', array() );
		
		// Stock filter
		if ( isset( $settings['show_out_of_stock'] ) && 'no' === $settings['show_out_of_stock'] ) {
			$params['inventoryStatus'] = 'inStock';
		}
		
		// Varietal filter
		if ( ! empty( $filters['varietal'] ) ) {
			$params['varietal'] = sanitize_text_field( $filters['varietal'] );
		}
		
		// Type filter
		if ( ! empty( $filters['type'] ) ) {
			$params['type'] = sanitize_text_field( $filters['type'] );
		}
		
		// Vintage filter
		if ( ! empty( $filters['vintage'] ) ) {
			$params['vintage'] = sanitize_text_field( $filters['vintage'] );
		}
		
		// Price range filter
		if ( ! empty( $filters['min_price'] ) ) {
			$params['minPrice'] = floatval( $filters['min_price'] );
		}
		if ( ! empty( $filters['max_price'] ) ) {
			$params['maxPrice'] = floatval( $filters['max_price'] );
		}
		
		// Sorting
		if ( ! empty( $filters['sort'] ) ) {
			$params['sort'] = sanitize_text_field( $filters['sort'] );
		} elseif ( isset( $settings['default_sort'] ) ) {
			$params['sort'] = $settings['default_sort'];
		}
		
		// Pagination
		if ( ! empty( $filters['page'] ) ) {
			$params['page'] = intval( $filters['page'] );
		}
		
		if ( ! empty( $filters['limit'] ) ) {
			$params['limit'] = intval( $filters['limit'] );
		} elseif ( isset( $settings['items_per_page'] ) ) {
			$params['limit'] = intval( $settings['items_per_page'] );
		}
		
		return $this->get_products( $params );
	}
	
	/**
	 * Get product by ID
	 *
	 * @param string $product_id Product ID
	 * @return array|WP_Error
	 */
	public function get_product( $product_id ) {
		$cache_key = 'c7wsf_product_' . $product_id;
		$cached = get_transient( $cache_key );
		
		if ( false !== $cached ) {
			return $cached;
		}
		
		$endpoint = '/product/' . sanitize_text_field( $product_id );
		$result = $this->make_request( $endpoint );
		
		if ( ! is_wp_error( $result ) ) {
			// Cache for 10 minutes
			set_transient( $cache_key, $result, 10 * MINUTE_IN_SECONDS );
		}
		
		return $result;
	}
	
	/**
	 * Get available varietals
	 *
	 * @return array
	 */
	public function get_varietals() {
		$cache_key = 'c7wsf_varietals';
		$cached = get_transient( $cache_key );
		
		if ( false !== $cached ) {
			return $cached;
		}
		
		$products = $this->get_products( array( 'limit' => 1000 ) );
		
		if ( is_wp_error( $products ) ) {
			return array();
		}
		
		$varietals = array();
		
		if ( isset( $products['products'] ) && is_array( $products['products'] ) ) {
			foreach ( $products['products'] as $product ) {
				if ( ! empty( $product['varietal'] ) ) {
					$varietals[ $product['varietal'] ] = $product['varietal'];
				}
			}
		}
		
		// Sort alphabetically
		asort( $varietals );
		
		// Cache for 1 hour
		set_transient( $cache_key, $varietals, HOUR_IN_SECONDS );
		
		return $varietals;
	}
	
	/**
	 * Get available wine types
	 *
	 * @return array
	 */
	public function get_types() {
		$cache_key = 'c7wsf_types';
		$cached = get_transient( $cache_key );
		
		if ( false !== $cached ) {
			return $cached;
		}
		
		$products = $this->get_products( array( 'limit' => 1000 ) );
		
		if ( is_wp_error( $products ) ) {
			return array();
		}
		
		$types = array();
		
		if ( isset( $products['products'] ) && is_array( $products['products'] ) ) {
			foreach ( $products['products'] as $product ) {
				if ( ! empty( $product['type'] ) ) {
					$types[ $product['type'] ] = $product['type'];
				}
			}
		}
		
		// Sort alphabetically
		asort( $types );
		
		// Cache for 1 hour
		set_transient( $cache_key, $types, HOUR_IN_SECONDS );
		
		return $types;
	}
	
	/**
	 * Get available vintages
	 *
	 * @return array
	 */
	public function get_vintages() {
		$cache_key = 'c7wsf_vintages';
		$cached = get_transient( $cache_key );
		
		if ( false !== $cached ) {
			return $cached;
		}
		
		$products = $this->get_products( array( 'limit' => 1000 ) );
		
		if ( is_wp_error( $products ) ) {
			return array();
		}
		
		$vintages = array();
		
		if ( isset( $products['products'] ) && is_array( $products['products'] ) ) {
			foreach ( $products['products'] as $product ) {
				if ( ! empty( $product['vintage'] ) ) {
					$vintages[ $product['vintage'] ] = $product['vintage'];
				}
			}
		}
		
		// Sort in descending order (newest first)
		rsort( $vintages );
		
		// Cache for 1 hour
		set_transient( $cache_key, $vintages, HOUR_IN_SECONDS );
		
		return $vintages;
	}
	
	/**
	 * Clear all cache
	 */
	public function clear_cache() {
		global $wpdb;
		
		$wpdb->query(
			"DELETE FROM {$wpdb->options} 
			WHERE option_name LIKE '_transient_c7wsf_%' 
			OR option_name LIKE '_transient_timeout_c7wsf_%'"
		);
	}
	
	/**
	 * Filter products by settings
	 *
	 * @param array $products Products array
	 * @return array Filtered products
	 */
	public function filter_products_by_settings( $products ) {
		$settings = get_option( 'c7wsf_settings', array() );
		
		if ( empty( $products ) || ! is_array( $products ) ) {
			return $products;
		}
		
		$filtered = array();
		
		foreach ( $products as $product ) {
			// Check if varietal is hidden
			if ( ! empty( $settings['hidden_varietals'] ) 
				&& is_array( $settings['hidden_varietals'] ) 
				&& ! empty( $product['varietal'] )
				&& in_array( $product['varietal'], $settings['hidden_varietals'] ) ) {
				continue;
			}
			
			// Check if type is hidden
			if ( ! empty( $settings['hidden_types'] ) 
				&& is_array( $settings['hidden_types'] ) 
				&& ! empty( $product['type'] )
				&& in_array( $product['type'], $settings['hidden_types'] ) ) {
				continue;
			}
			
			// Check if category is hidden
			if ( ! empty( $settings['hidden_categories'] ) 
				&& is_array( $settings['hidden_categories'] ) 
				&& ! empty( $product['category'] )
				&& in_array( $product['category'], $settings['hidden_categories'] ) ) {
				continue;
			}
			
			$filtered[] = $product;
		}
		
		return $filtered;
	}
}
