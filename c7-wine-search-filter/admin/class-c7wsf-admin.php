<?php
/**
 * Admin Settings
 * 
 * Handles all admin panel functionality
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class C7WSF_Admin {
	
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
		add_action( 'admin_menu', array( $this, 'add_admin_menu' ) );
		add_action( 'admin_init', array( $this, 'register_settings' ) );
		add_action( 'admin_post_c7wsf_clear_cache', array( $this, 'clear_cache' ) );
	}
	
	/**
	 * Add admin menu
	 */
	public function add_admin_menu() {
		add_menu_page(
			__( 'C7 Wine Search', 'c7-wine-search-filter' ),
			__( 'C7 Wine Search', 'c7-wine-search-filter' ),
			'manage_options',
			'c7-wine-search-filter',
			array( $this, 'settings_page' ),
			'dashicons-search',
			80
		);
	}
	
	/**
	 * Register settings
	 */
	public function register_settings() {
		register_setting(
			'c7wsf_settings_group',
			'c7wsf_settings',
			array( $this, 'sanitize_settings' )
		);
		
		// API Settings Section
		add_settings_section(
			'c7wsf_api_section',
			__( 'Commerce7 API Settings', 'c7-wine-search-filter' ),
			array( $this, 'api_section_callback' ),
			'c7-wine-search-filter'
		);
		
		add_settings_field(
			'c7_tenant_id',
			__( 'Tenant ID', 'c7-wine-search-filter' ),
			array( $this, 'tenant_id_callback' ),
			'c7-wine-search-filter',
			'c7wsf_api_section'
		);
		
		add_settings_field(
			'c7_api_key',
			__( 'API Key', 'c7-wine-search-filter' ),
			array( $this, 'api_key_callback' ),
			'c7-wine-search-filter',
			'c7wsf_api_section'
		);
		
		// Display Settings Section
		add_settings_section(
			'c7wsf_display_section',
			__( 'Display Settings', 'c7-wine-search-filter' ),
			array( $this, 'display_section_callback' ),
			'c7-wine-search-filter'
		);
		
		add_settings_field(
			'show_out_of_stock',
			__( 'Show Out of Stock Items', 'c7-wine-search-filter' ),
			array( $this, 'show_out_of_stock_callback' ),
			'c7-wine-search-filter',
			'c7wsf_display_section'
		);
		
		add_settings_field(
			'default_sort',
			__( 'Default Sort Order', 'c7-wine-search-filter' ),
			array( $this, 'default_sort_callback' ),
			'c7-wine-search-filter',
			'c7wsf_display_section'
		);
		
		add_settings_field(
			'items_per_page',
			__( 'Items Per Page', 'c7-wine-search-filter' ),
			array( $this, 'items_per_page_callback' ),
			'c7-wine-search-filter',
			'c7wsf_display_section'
		);
		
		// Filter Settings Section
		add_settings_section(
			'c7wsf_filter_section',
			__( 'Filter Options', 'c7-wine-search-filter' ),
			array( $this, 'filter_section_callback' ),
			'c7-wine-search-filter'
		);
		
		add_settings_field(
			'enabled_filters',
			__( 'Enabled Filters', 'c7-wine-search-filter' ),
			array( $this, 'enabled_filters_callback' ),
			'c7-wine-search-filter',
			'c7wsf_filter_section'
		);
		
		// Hidden Content Section
		add_settings_section(
			'c7wsf_hidden_section',
			__( 'Hide Specific Content', 'c7-wine-search-filter' ),
			array( $this, 'hidden_section_callback' ),
			'c7-wine-search-filter'
		);
		
		add_settings_field(
			'hidden_varietals',
			__( 'Hidden Varietals', 'c7-wine-search-filter' ),
			array( $this, 'hidden_varietals_callback' ),
			'c7-wine-search-filter',
			'c7wsf_hidden_section'
		);
		
		add_settings_field(
			'hidden_types',
			__( 'Hidden Types', 'c7-wine-search-filter' ),
			array( $this, 'hidden_types_callback' ),
			'c7-wine-search-filter',
			'c7wsf_hidden_section'
		);
	}
	
	/**
	 * Sanitize settings
	 */
	public function sanitize_settings( $input ) {
		$sanitized = array();
		
		if ( isset( $input['c7_tenant_id'] ) ) {
			$sanitized['c7_tenant_id'] = sanitize_text_field( $input['c7_tenant_id'] );
		}
		
		if ( isset( $input['c7_api_key'] ) ) {
			$sanitized['c7_api_key'] = sanitize_text_field( $input['c7_api_key'] );
		}
		
		$sanitized['show_out_of_stock'] = isset( $input['show_out_of_stock'] ) ? 'yes' : 'no';
		
		if ( isset( $input['default_sort'] ) ) {
			$sanitized['default_sort'] = sanitize_text_field( $input['default_sort'] );
		}
		
		if ( isset( $input['items_per_page'] ) ) {
			$sanitized['items_per_page'] = absint( $input['items_per_page'] );
		}
		
		// Enabled filters
		$sanitized['enabled_filters'] = array(
			'search'  => isset( $input['enabled_filters']['search'] ),
			'varietal' => isset( $input['enabled_filters']['varietal'] ),
			'type'    => isset( $input['enabled_filters']['type'] ),
			'vintage' => isset( $input['enabled_filters']['vintage'] ),
			'price'   => isset( $input['enabled_filters']['price'] ),
		);
		
		// Hidden items
		if ( isset( $input['hidden_varietals'] ) && is_array( $input['hidden_varietals'] ) ) {
			$sanitized['hidden_varietals'] = array_map( 'sanitize_text_field', $input['hidden_varietals'] );
		} else {
			$sanitized['hidden_varietals'] = array();
		}
		
		if ( isset( $input['hidden_types'] ) && is_array( $input['hidden_types'] ) ) {
			$sanitized['hidden_types'] = array_map( 'sanitize_text_field', $input['hidden_types'] );
		} else {
			$sanitized['hidden_types'] = array();
		}
		
		if ( isset( $input['hidden_categories'] ) && is_array( $input['hidden_categories'] ) ) {
			$sanitized['hidden_categories'] = array_map( 'sanitize_text_field', $input['hidden_categories'] );
		} else {
			$sanitized['hidden_categories'] = array();
		}
		
		// Clear cache when settings are updated
		C7WSF_API::get_instance()->clear_cache();
		
		return $sanitized;
	}
	
	/**
	 * Section callbacks
	 */
	public function api_section_callback() {
		echo '<p>' . esc_html__( 'Configure your Commerce7 API credentials. If you have Commerce7 for WordPress plugin installed, the Tenant ID will be automatically detected.', 'c7-wine-search-filter' ) . '</p>';
	}
	
	public function display_section_callback() {
		echo '<p>' . esc_html__( 'Configure how wines are displayed on your site.', 'c7-wine-search-filter' ) . '</p>';
	}
	
	public function filter_section_callback() {
		echo '<p>' . esc_html__( 'Choose which filters to enable on the frontend.', 'c7-wine-search-filter' ) . '</p>';
	}
	
	public function hidden_section_callback() {
		echo '<p>' . esc_html__( 'Select specific varietals, types, or categories to hide from your wine listings.', 'c7-wine-search-filter' ) . '</p>';
	}
	
	/**
	 * Field callbacks
	 */
	public function tenant_id_callback() {
		$settings = get_option( 'c7wsf_settings', array() );
		$value = isset( $settings['c7_tenant_id'] ) ? $settings['c7_tenant_id'] : '';
		
		// Check if Commerce7 for WordPress is installed
		$c7wp_settings = get_option( 'c7wp_settings', array() );
		$c7wp_tenant = ! empty( $c7wp_settings['c7wp_tenant'] ) ? $c7wp_settings['c7wp_tenant'] : '';
		
		if ( empty( $value ) && ! empty( $c7wp_tenant ) ) {
			echo '<p class="description">' . sprintf(
				esc_html__( 'Tenant ID detected from Commerce7 for WordPress: %s', 'c7-wine-search-filter' ),
				'<strong>' . esc_html( $c7wp_tenant ) . '</strong>'
			) . '</p>';
		}
		
		echo '<input type="text" name="c7wsf_settings[c7_tenant_id]" value="' . esc_attr( $value ) . '" class="regular-text" />';
		echo '<p class="description">' . esc_html__( 'Your Commerce7 tenant identifier.', 'c7-wine-search-filter' ) . '</p>';
	}
	
	public function api_key_callback() {
		$settings = get_option( 'c7wsf_settings', array() );
		$value = isset( $settings['c7_api_key'] ) ? $settings['c7_api_key'] : '';
		
		echo '<input type="password" name="c7wsf_settings[c7_api_key]" value="' . esc_attr( $value ) . '" class="regular-text" />';
		echo '<p class="description">' . esc_html__( 'Optional API key for authenticated requests. Leave empty for public product access.', 'c7-wine-search-filter' ) . '</p>';
	}
	
	public function show_out_of_stock_callback() {
		$settings = get_option( 'c7wsf_settings', array() );
		$checked = isset( $settings['show_out_of_stock'] ) && 'yes' === $settings['show_out_of_stock'];
		
		echo '<label><input type="checkbox" name="c7wsf_settings[show_out_of_stock]" value="yes" ' . checked( $checked, true, false ) . ' /> ';
		echo esc_html__( 'Show wines that are out of stock', 'c7-wine-search-filter' ) . '</label>';
	}
	
	public function default_sort_callback() {
		$settings = get_option( 'c7wsf_settings', array() );
		$value = isset( $settings['default_sort'] ) ? $settings['default_sort'] : 'name';
		
		$options = array(
			'name'      => __( 'Name (A-Z)', 'c7-wine-search-filter' ),
			'-name'     => __( 'Name (Z-A)', 'c7-wine-search-filter' ),
			'price'     => __( 'Price (Low to High)', 'c7-wine-search-filter' ),
			'-price'    => __( 'Price (High to Low)', 'c7-wine-search-filter' ),
			'vintage'   => __( 'Vintage (Old to New)', 'c7-wine-search-filter' ),
			'-vintage'  => __( 'Vintage (New to Old)', 'c7-wine-search-filter' ),
		);
		
		echo '<select name="c7wsf_settings[default_sort]">';
		foreach ( $options as $key => $label ) {
			echo '<option value="' . esc_attr( $key ) . '" ' . selected( $value, $key, false ) . '>' . esc_html( $label ) . '</option>';
		}
		echo '</select>';
	}
	
	public function items_per_page_callback() {
		$settings = get_option( 'c7wsf_settings', array() );
		$value = isset( $settings['items_per_page'] ) ? $settings['items_per_page'] : 12;
		
		echo '<input type="number" name="c7wsf_settings[items_per_page]" value="' . esc_attr( $value ) . '" min="1" max="100" />';
		echo '<p class="description">' . esc_html__( 'Number of wines to display per page.', 'c7-wine-search-filter' ) . '</p>';
	}
	
	public function enabled_filters_callback() {
		$settings = get_option( 'c7wsf_settings', array() );
		$enabled = isset( $settings['enabled_filters'] ) ? $settings['enabled_filters'] : array(
			'search'  => true,
			'varietal' => true,
			'type'    => true,
			'vintage' => true,
			'price'   => true,
		);
		
		$filters = array(
			'search'  => __( 'Search Box', 'c7-wine-search-filter' ),
			'varietal' => __( 'Varietal Filter', 'c7-wine-search-filter' ),
			'type'    => __( 'Type Filter', 'c7-wine-search-filter' ),
			'vintage' => __( 'Vintage Filter', 'c7-wine-search-filter' ),
			'price'   => __( 'Price Range Filter', 'c7-wine-search-filter' ),
		);
		
		foreach ( $filters as $key => $label ) {
			$checked = isset( $enabled[ $key ] ) && $enabled[ $key ];
			echo '<label style="display: block; margin-bottom: 10px;">';
			echo '<input type="checkbox" name="c7wsf_settings[enabled_filters][' . esc_attr( $key ) . ']" value="1" ' . checked( $checked, true, false ) . ' /> ';
			echo esc_html( $label );
			echo '</label>';
		}
	}
	
	public function hidden_varietals_callback() {
		$settings = get_option( 'c7wsf_settings', array() );
		$hidden = isset( $settings['hidden_varietals'] ) ? $settings['hidden_varietals'] : array();
		
		$api = C7WSF_API::get_instance();
		$varietals = $api->get_varietals();
		
		if ( empty( $varietals ) ) {
			echo '<p>' . esc_html__( 'No varietals found. Make sure your API credentials are correct.', 'c7-wine-search-filter' ) . '</p>';
			return;
		}
		
		echo '<div style="max-height: 200px; overflow-y: auto; border: 1px solid #ddd; padding: 10px; background: #fff;">';
		foreach ( $varietals as $varietal ) {
			$checked = in_array( $varietal, $hidden );
			echo '<label style="display: block; margin-bottom: 5px;">';
			echo '<input type="checkbox" name="c7wsf_settings[hidden_varietals][]" value="' . esc_attr( $varietal ) . '" ' . checked( $checked, true, false ) . ' /> ';
			echo esc_html( $varietal );
			echo '</label>';
		}
		echo '</div>';
		echo '<p class="description">' . esc_html__( 'Select varietals to hide from your wine listings.', 'c7-wine-search-filter' ) . '</p>';
	}
	
	public function hidden_types_callback() {
		$settings = get_option( 'c7wsf_settings', array() );
		$hidden = isset( $settings['hidden_types'] ) ? $settings['hidden_types'] : array();
		
		$api = C7WSF_API::get_instance();
		$types = $api->get_types();
		
		if ( empty( $types ) ) {
			echo '<p>' . esc_html__( 'No wine types found. Make sure your API credentials are correct.', 'c7-wine-search-filter' ) . '</p>';
			return;
		}
		
		echo '<div style="max-height: 200px; overflow-y: auto; border: 1px solid #ddd; padding: 10px; background: #fff;">';
		foreach ( $types as $type ) {
			$checked = in_array( $type, $hidden );
			echo '<label style="display: block; margin-bottom: 5px;">';
			echo '<input type="checkbox" name="c7wsf_settings[hidden_types][]" value="' . esc_attr( $type ) . '" ' . checked( $checked, true, false ) . ' /> ';
			echo esc_html( $type );
			echo '</label>';
		}
		echo '</div>';
		echo '<p class="description">' . esc_html__( 'Select wine types to hide from your wine listings.', 'c7-wine-search-filter' ) . '</p>';
	}
	
	/**
	 * Settings page
	 */
	public function settings_page() {
		?>
		<div class="wrap">
			<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
			
			<?php settings_errors( 'c7wsf_settings' ); ?>
			
			<form method="post" action="options.php">
				<?php
				settings_fields( 'c7wsf_settings_group' );
				do_settings_sections( 'c7-wine-search-filter' );
				submit_button();
				?>
			</form>
			
			<hr />
			
			<h2><?php esc_html_e( 'Cache Management', 'c7-wine-search-filter' ); ?></h2>
			<p><?php esc_html_e( 'Clear the plugin cache if you\'re not seeing updated wine information.', 'c7-wine-search-filter' ); ?></p>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="c7wsf_clear_cache" />
				<?php wp_nonce_field( 'c7wsf_clear_cache', 'c7wsf_clear_cache_nonce' ); ?>
				<?php submit_button( __( 'Clear Cache', 'c7-wine-search-filter' ), 'secondary' ); ?>
			</form>
			
			<hr />
			
			<h2><?php esc_html_e( 'Usage', 'c7-wine-search-filter' ); ?></h2>
			<p><?php esc_html_e( 'Add the wine search and filter to any page using the shortcode:', 'c7-wine-search-filter' ); ?></p>
			<code>[c7_wine_search]</code>
			<p><?php esc_html_e( 'Or use the Gutenberg block "C7 Wine Search" in the block editor.', 'c7-wine-search-filter' ); ?></p>
		</div>
		<?php
	}
	
	/**
	 * Clear cache
	 */
	public function clear_cache() {
		// Verify nonce
		if ( ! isset( $_POST['c7wsf_clear_cache_nonce'] ) 
			|| ! wp_verify_nonce( $_POST['c7wsf_clear_cache_nonce'], 'c7wsf_clear_cache' ) ) {
			wp_die( esc_html__( 'Security check failed', 'c7-wine-search-filter' ) );
		}
		
		// Check permissions
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have permission to perform this action', 'c7-wine-search-filter' ) );
		}
		
		// Clear cache
		C7WSF_API::get_instance()->clear_cache();
		
		// Redirect back with success message
		wp_redirect( add_query_arg(
			array(
				'page'    => 'c7-wine-search-filter',
				'message' => 'cache_cleared',
			),
			admin_url( 'admin.php' )
		) );
		exit;
	}
}
