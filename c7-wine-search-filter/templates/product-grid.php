<?php
/**
 * Product Grid Template
 * 
 * This template can be overridden by copying it to yourtheme/c7-wine-search-filter/product-grid.php
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( empty( $products ) ) {
	echo '<div class="c7wsf-no-results">' . esc_html__( 'No wines found matching your criteria.', 'c7-wine-search-filter' ) . '</div>';
	return;
}
?>

<div class="c7wsf-products-grid">
	<?php foreach ( $products as $product ) : 
		$product_id = isset( $product['id'] ) ? $product['id'] : '';
		$product_slug = isset( $product['slug'] ) ? $product['slug'] : '';
		$title = isset( $product['title'] ) ? $product['title'] : '';
		$price = isset( $product['priceRetail'] ) ? $product['priceRetail'] : 0;
		$image = isset( $product['images'][0]['url'] ) ? $product['images'][0]['url'] : '';
		$varietal = isset( $product['varietal'] ) ? $product['varietal'] : '';
		$vintage = isset( $product['vintage'] ) ? $product['vintage'] : '';
		$type = isset( $product['type'] ) ? $product['type'] : '';
		$description = isset( $product['description'] ) ? wp_trim_words( $product['description'], 20 ) : '';
		$in_stock = isset( $product['inventory']['inventoryStatus'] ) && 'inStock' === $product['inventory']['inventoryStatus'];
	?>
		
		<div class="c7wsf-product-card <?php echo $in_stock ? '' : 'c7wsf-out-of-stock'; ?>" data-product-id="<?php echo esc_attr( $product_id ); ?>">
			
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
				
				<?php if ( $varietal || $vintage || $type ) : ?>
					<div class="c7wsf-product-meta">
						<?php if ( $varietal ) : ?>
							<span class="c7wsf-varietal"><?php echo esc_html( $varietal ); ?></span>
						<?php endif; ?>
						<?php if ( $vintage ) : ?>
							<span class="c7wsf-vintage"><?php echo esc_html( $vintage ); ?></span>
						<?php endif; ?>
						<?php if ( $type ) : ?>
							<span class="c7wsf-type"><?php echo esc_html( $type ); ?></span>
						<?php endif; ?>
					</div>
				<?php endif; ?>
				
				<?php if ( $description ) : ?>
					<div class="c7wsf-product-description">
						<?php echo esc_html( $description ); ?>
					</div>
				<?php endif; ?>
				
				<div class="c7wsf-product-footer">
					<div class="c7wsf-product-price">
						<?php echo esc_html( '$' . number_format( $price, 2 ) ); ?>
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
			
		</div>
		
	<?php endforeach; ?>
</div>
