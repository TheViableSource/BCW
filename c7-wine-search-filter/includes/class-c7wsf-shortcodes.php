<?php
/**
 * Shortcodes Handler
 * 
 * Handles all shortcodes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class C7WSF_Shortcodes {
	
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
		add_shortcode( 'c7_wine_search', array( $this, 'wine_search_shortcode' ) );
	}
	
	/**
	 * Wine search shortcode
	 *
	 * @param array $atts Shortcode attributes
	 * @return string
	 */
	public function wine_search_shortcode( $atts ) {
		$atts = shortcode_atts( array(
			'layout'          => 'grid', // grid or list
			'columns'         => '3',
			'show_filters'    => 'yes',
			'show_search'     => 'yes',
			'show_sort'       => 'yes',
		), $atts, 'c7_wine_search' );
		
		ob_start();
		$this->render_search_interface( $atts );
		return ob_get_clean();
	}
	
	/**
	 * Render search interface
	 *
	 * @param array $atts Attributes
	 */
	private function render_search_interface( $atts ) {
		$settings = get_option( 'c7wsf_settings', array() );
		$enabled_filters = isset( $settings['enabled_filters'] ) ? $settings['enabled_filters'] : array();
		
		?>
		<div class="c7wsf-search-container" data-layout="<?php echo esc_attr( $atts['layout'] ); ?>" data-columns="<?php echo esc_attr( $atts['columns'] ); ?>">
			
			<?php if ( 'yes' === $atts['show_search'] || 'yes' === $atts['show_filters'] || 'yes' === $atts['show_sort'] ) : ?>
				<div class="c7wsf-filters-wrapper">
					
					<?php if ( 'yes' === $atts['show_search'] && isset( $enabled_filters['search'] ) && $enabled_filters['search'] ) : ?>
						<div class="c7wsf-search-box">
							<input 
								type="text" 
								id="c7wsf-search-input" 
								class="c7wsf-input" 
								placeholder="<?php esc_attr_e( 'Search wines...', 'c7-wine-search-filter' ); ?>"
							/>
							<button type="button" class="c7wsf-search-btn" id="c7wsf-search-btn">
								<?php esc_html_e( 'Search', 'c7-wine-search-filter' ); ?>
							</button>
						</div>
					<?php endif; ?>
					
					<?php if ( 'yes' === $atts['show_filters'] ) : ?>
						<div class="c7wsf-filters">
							
							<?php if ( isset( $enabled_filters['varietal'] ) && $enabled_filters['varietal'] ) : ?>
								<div class="c7wsf-filter">
									<label for="c7wsf-varietal"><?php esc_html_e( 'Varietal', 'c7-wine-search-filter' ); ?></label>
									<select id="c7wsf-varietal" class="c7wsf-select c7wsf-filter-select">
										<option value=""><?php esc_html_e( 'All Varietals', 'c7-wine-search-filter' ); ?></option>
									</select>
								</div>
							<?php endif; ?>
							
							<?php if ( isset( $enabled_filters['type'] ) && $enabled_filters['type'] ) : ?>
								<div class="c7wsf-filter">
									<label for="c7wsf-type"><?php esc_html_e( 'Type', 'c7-wine-search-filter' ); ?></label>
									<select id="c7wsf-type" class="c7wsf-select c7wsf-filter-select">
										<option value=""><?php esc_html_e( 'All Types', 'c7-wine-search-filter' ); ?></option>
									</select>
								</div>
							<?php endif; ?>
							
							<?php if ( isset( $enabled_filters['vintage'] ) && $enabled_filters['vintage'] ) : ?>
								<div class="c7wsf-filter">
									<label for="c7wsf-vintage"><?php esc_html_e( 'Vintage', 'c7-wine-search-filter' ); ?></label>
									<select id="c7wsf-vintage" class="c7wsf-select c7wsf-filter-select">
										<option value=""><?php esc_html_e( 'All Vintages', 'c7-wine-search-filter' ); ?></option>
									</select>
								</div>
							<?php endif; ?>
							
							<?php if ( isset( $enabled_filters['price'] ) && $enabled_filters['price'] ) : ?>
								<div class="c7wsf-filter c7wsf-price-filter">
									<label><?php esc_html_e( 'Price Range', 'c7-wine-search-filter' ); ?></label>
									<div class="c7wsf-price-inputs">
										<input 
											type="number" 
											id="c7wsf-min-price" 
											class="c7wsf-input c7wsf-price-input" 
											placeholder="<?php esc_attr_e( 'Min', 'c7-wine-search-filter' ); ?>"
											min="0"
											step="0.01"
										/>
										<span class="c7wsf-price-separator">-</span>
										<input 
											type="number" 
											id="c7wsf-max-price" 
											class="c7wsf-input c7wsf-price-input" 
											placeholder="<?php esc_attr_e( 'Max', 'c7-wine-search-filter' ); ?>"
											min="0"
											step="0.01"
										/>
									</div>
								</div>
							<?php endif; ?>
							
							<div class="c7wsf-filter-actions">
								<button type="button" class="c7wsf-btn c7wsf-apply-filters" id="c7wsf-apply-filters">
									<?php esc_html_e( 'Apply Filters', 'c7-wine-search-filter' ); ?>
								</button>
								<button type="button" class="c7wsf-btn-link c7wsf-clear-filters" id="c7wsf-clear-filters">
									<?php esc_html_e( 'Clear All', 'c7-wine-search-filter' ); ?>
								</button>
							</div>
						</div>
					<?php endif; ?>
					
					<?php if ( 'yes' === $atts['show_sort'] ) : ?>
						<div class="c7wsf-sort">
							<label for="c7wsf-sort"><?php esc_html_e( 'Sort by:', 'c7-wine-search-filter' ); ?></label>
							<select id="c7wsf-sort" class="c7wsf-select c7wsf-sort-select">
								<option value="name"><?php esc_html_e( 'Name (A-Z)', 'c7-wine-search-filter' ); ?></option>
								<option value="-name"><?php esc_html_e( 'Name (Z-A)', 'c7-wine-search-filter' ); ?></option>
								<option value="price"><?php esc_html_e( 'Price (Low to High)', 'c7-wine-search-filter' ); ?></option>
								<option value="-price"><?php esc_html_e( 'Price (High to Low)', 'c7-wine-search-filter' ); ?></option>
								<option value="vintage"><?php esc_html_e( 'Vintage (Old to New)', 'c7-wine-search-filter' ); ?></option>
								<option value="-vintage"><?php esc_html_e( 'Vintage (New to Old)', 'c7-wine-search-filter' ); ?></option>
							</select>
						</div>
					<?php endif; ?>
					
				</div>
			<?php endif; ?>
			
			<div class="c7wsf-results-info">
				<span class="c7wsf-results-count"></span>
			</div>
			
			<div class="c7wsf-loading" style="display: none;">
				<div class="c7wsf-spinner"></div>
				<p><?php esc_html_e( 'Loading wines...', 'c7-wine-search-filter' ); ?></p>
			</div>
			
			<div class="c7wsf-products-container"></div>
			
			<div class="c7wsf-pagination"></div>
			
		</div>
		<?php
	}
}
