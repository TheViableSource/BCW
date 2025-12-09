<?php
/**
 * AJAX Handler
 * 
 * Handles all AJAX requests
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class C7WSF_AJAX {
	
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
		// AJAX actions for logged in and non-logged in users
		add_action( 'wp_ajax_c7wsf_search_wines', array( $this, 'search_wines' ) );
		add_action( 'wp_ajax_nopriv_c7wsf_search_wines', array( $this, 'search_wines' ) );
		
		add_action( 'wp_ajax_c7wsf_get_filter_options', array( $this, 'get_filter_options' ) );
		add_action( 'wp_ajax_nopriv_c7wsf_get_filter_options', array( $this, 'get_filter_options' ) );
	}
	
	/**
	 * Search wines via AJAX
	 */
	public function search_wines() {
		// Verify nonce
		if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'c7wsf_nonce' ) ) {
			wp_send_json_error( array(
				'message' => __( 'Security check failed', 'c7-wine-search-filter' ),
			) );
		}
		
		// Get search parameters
		$search_term = isset( $_POST['search'] ) ? sanitize_text_field( $_POST['search'] ) : '';
		$filters = array();
		
		if ( isset( $_POST['varietal'] ) && ! empty( $_POST['varietal'] ) ) {
			$filters['varietal'] = sanitize_text_field( $_POST['varietal'] );
		}
		
		if ( isset( $_POST['type'] ) && ! empty( $_POST['type'] ) ) {
			$filters['type'] = sanitize_text_field( $_POST['type'] );
		}
		
		if ( isset( $_POST['vintage'] ) && ! empty( $_POST['vintage'] ) ) {
			$filters['vintage'] = sanitize_text_field( $_POST['vintage'] );
		}
		
		if ( isset( $_POST['min_price'] ) && ! empty( $_POST['min_price'] ) ) {
			$filters['min_price'] = floatval( $_POST['min_price'] );
		}
		
		if ( isset( $_POST['max_price'] ) && ! empty( $_POST['max_price'] ) ) {
			$filters['max_price'] = floatval( $_POST['max_price'] );
		}
		
		if ( isset( $_POST['sort'] ) && ! empty( $_POST['sort'] ) ) {
			$filters['sort'] = sanitize_text_field( $_POST['sort'] );
		}
		
		if ( isset( $_POST['page'] ) && ! empty( $_POST['page'] ) ) {
			$filters['page'] = intval( $_POST['page'] );
		}
		
		// Get API instance
		$api = C7WSF_API::get_instance();
		
		// Search products
		$result = $api->search_products( $search_term, $filters );
		
		if ( is_wp_error( $result ) ) {
			wp_send_json_error( array(
				'message' => $result->get_error_message(),
			) );
		}
		
		// Filter by settings (hidden items)
		if ( isset( $result['products'] ) && is_array( $result['products'] ) ) {
			$result['products'] = $api->filter_products_by_settings( $result['products'] );
		}
		
		// Format response
		$response = array(
			'success'    => true,
			'products'   => isset( $result['products'] ) ? $result['products'] : array(),
			'total'      => isset( $result['total'] ) ? $result['total'] : 0,
			'page'       => isset( $result['page'] ) ? $result['page'] : 1,
			'totalPages' => isset( $result['totalPages'] ) ? $result['totalPages'] : 1,
			'html'       => $this->render_products( isset( $result['products'] ) ? $result['products'] : array() ),
		);
		
		wp_send_json_success( $response );
	}
	
	/**
	 * Get filter options via AJAX
	 */
	public function get_filter_options() {
		// Verify nonce
		if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'c7wsf_nonce' ) ) {
			wp_send_json_error( array(
				'message' => __( 'Security check failed', 'c7-wine-search-filter' ),
			) );
		}
		
		$api = C7WSF_API::get_instance();
		$settings = get_option( 'c7wsf_settings', array() );
		
		$response = array();
		
		// Get varietals
		if ( isset( $settings['enabled_filters']['varietal'] ) && $settings['enabled_filters']['varietal'] ) {
			$varietals = $api->get_varietals();
			$hidden_varietals = isset( $settings['hidden_varietals'] ) ? $settings['hidden_varietals'] : array();
			
			// Filter out hidden varietals
			$varietals = array_diff( $varietals, $hidden_varietals );
			
			$response['varietals'] = array_values( $varietals );
		}
		
		// Get types
		if ( isset( $settings['enabled_filters']['type'] ) && $settings['enabled_filters']['type'] ) {
			$types = $api->get_types();
			$hidden_types = isset( $settings['hidden_types'] ) ? $settings['hidden_types'] : array();
			
			// Filter out hidden types
			$types = array_diff( $types, $hidden_types );
			
			$response['types'] = array_values( $types );
		}
		
		// Get vintages
		if ( isset( $settings['enabled_filters']['vintage'] ) && $settings['enabled_filters']['vintage'] ) {
			$response['vintages'] = array_values( $api->get_vintages() );
		}
		
		wp_send_json_success( $response );
	}
	
	/**
	 * Render products HTML
	 *
	 * @param array $products Products array
	 * @return string
	 */
	private function render_products( $products ) {
		if ( empty( $products ) ) {
			return '<div class="c7wsf-no-results">' . esc_html__( 'No wines found matching your criteria.', 'c7-wine-search-filter' ) . '</div>';
		}
		
		ob_start();
		
		$template_file = C7WSF_PLUGIN_DIR . 'templates/product-grid.php';
		
		if ( file_exists( $template_file ) ) {
			include $template_file;
		} else {
			// Fallback inline template
			echo '<div class="c7wsf-products-grid">';
			foreach ( $products as $product ) {
				$this->render_product_card( $product );
			}
			echo '</div>';
		}
		
		return ob_get_clean();
	}
	
	/**
	 * Render single product card
	 *
	 * @param array $product Product data
	 */
	private function render_product_card( $product ) {
		$product_id = isset( $product['id'] ) ? $product['id'] : '';
		$product_slug = isset( $product['slug'] ) ? $product['slug'] : '';
		$title = isset( $product['title'] ) ? $product['title'] : '';
		$price = isset( $product['priceRetail'] ) ? $product['priceRetail'] : 0;
		$image = isset( $product['images'][0]['url'] ) ? $product['images'][0]['url'] : '';
		$varietal = isset( $product['varietal'] ) ? $product['varietal'] : '';
		$vintage = isset( $product['vintage'] ) ? $product['vintage'] : '';
		$in_stock = isset( $product['inventory']['inventoryStatus'] ) && 'inStock' === $product['inventory']['inventoryStatus'];
		
		?>
		<div class="c7wsf-product-card" data-product-id="<?php echo esc_attr( $product_id ); ?>">
			<?php if ( $image ) : ?>
				<div class="c7wsf-product-image">
					<img src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( $title ); ?>" loading="lazy" />
					<?php if ( ! $in_stock ) : ?>
						<span class="c7wsf-out-of-stock-badge"><?php esc_html_e( 'Out of Stock', 'c7-wine-search-filter' ); ?></span>
					<?php endif; ?>
				</div>
			<?php endif; ?>
			
			<div class="c7wsf-product-info">
				<h3 class="c7wsf-product-title"><?php echo esc_html( $title ); ?></h3>
				
				<?php if ( $varietal || $vintage ) : ?>
					<div class="c7wsf-product-meta">
						<?php if ( $varietal ) : ?>
							<span class="c7wsf-varietal"><?php echo esc_html( $varietal ); ?></span>
						<?php endif; ?>
						<?php if ( $vintage ) : ?>
							<span class="c7wsf-vintage"><?php echo esc_html( $vintage ); ?></span>
						<?php endif; ?>
					</div>
				<?php endif; ?>
				
				<div class="c7wsf-product-price">
					<?php echo esc_html( $this->format_price( $price ) ); ?>
				</div>
				
				<div class="c7wsf-product-actions">
					<?php if ( $in_stock ) : ?>
						<div class="c7-buy-product" data-product-slug="<?php echo esc_attr( $product_slug ); ?>"></div>
					<?php else : ?>
						<button class="c7wsf-btn c7wsf-btn-disabled" disabled>
							<?php esc_html_e( 'Out of Stock', 'c7-wine-search-filter' ); ?>
						</button>
					<?php endif; ?>
				</div>
			</div>
		</div>
		<?php
	}
	
	/**
	 * Format price
	 *
	 * @param float $price Price value
	 * @return string
	 */
	private function format_price( $price ) {
		return '$' . number_format( $price, 2 );
	}
}
