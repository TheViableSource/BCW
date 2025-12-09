# Usage Examples for Commerce7 Wine Search & Filter

## Basic Implementation

### Example 1: Simple Wine Grid
Add this shortcode to any page to display a searchable wine grid:

```
[c7_wine_search]
```

### Example 2: Two-Column Layout
Display wines in a two-column grid:

```
[c7_wine_search columns="2"]
```

### Example 3: List View
Display wines in a list format:

```
[c7_wine_search layout="list"]
```

### Example 4: Search Only (No Filters)
Show search box but hide all filters:

```
[c7_wine_search show_filters="no"]
```

### Example 5: Minimal Interface
Only display the wine grid with sort options:

```
[c7_wine_search show_search="no" show_filters="no" show_sort="yes"]
```

## Advanced Configurations

### Example 6: Shop Page Layout
Create a full-featured wine shop page:

```
[c7_wine_search layout="grid" columns="3" show_filters="yes" show_search="yes" show_sort="yes"]
```

### Example 7: Simple Product Showcase
Display wines without search or filters (just sorted products):

```
[c7_wine_search show_search="no" show_filters="no" columns="4"]
```

## Real-World Scenarios

### Scenario 1: Main Shop Page

**Goal**: Full wine catalog with all features

**Shortcode**:
```
[c7_wine_search]
```

**Admin Settings**:
- Enable all filters
- Show out of stock: No
- Default sort: Name (A-Z)
- Items per page: 12

### Scenario 2: Red Wines Only Page

**Goal**: Show only red wines with filtering

**Implementation**:
1. Create a custom page template
2. Add this shortcode: `[c7_wine_search]`
3. In Admin Settings > Hide Content:
   - Hide all wine types except "Red"

### Scenario 3: Featured Wines Widget

**Goal**: Display featured wines in sidebar

**Shortcode**:
```
[c7_wine_search show_search="no" show_filters="no" show_sort="no" columns="1"]
```

**Note**: Use in a widget area or page builder widget

### Scenario 4: Wine Club Page

**Goal**: Show only wines available for club members

**Implementation**:
1. Create dedicated page
2. Use shortcode: `[c7_wine_search]`
3. In Admin Settings:
   - Hide specific varietals/types that aren't club-eligible
   - Enable all filters for member convenience

## Gutenberg Block Examples

### Example 1: Basic Block
1. Add new page/post
2. Click "+" to add block
3. Search "C7 Wine Search"
4. Insert block
5. Publish

### Example 2: Customized Block
1. Add "C7 Wine Search" block
2. In right sidebar, configure:
   - Layout: Grid
   - Columns: 3
   - Show Search Box: Yes
   - Show Filters: Yes
   - Show Sort Options: Yes
3. Publish

### Example 3: Two Column Mobile-Friendly
1. Add "C7 Wine Search" block
2. Configure:
   - Layout: Grid
   - Columns: 2
   - Enable all features
3. Saves automatically

## Page Builder Integration

### Elementor
1. Add "Shortcode" widget
2. Paste: `[c7_wine_search]`
3. Style the section as needed

### Beaver Builder
1. Add "Text Editor" module
2. Switch to Text tab
3. Add: `[c7_wine_search]`
4. Save

### Divi
1. Add "Text" module
2. Paste shortcode in content
3. Configure module settings

## Custom CSS Examples

### Example 1: Change Primary Color
```css
.c7wsf-btn,
.c7wsf-product-price {
    background-color: #8B0000; /* Wine red */
    color: #fff;
}
```

### Example 2: Adjust Card Spacing
```css
.c7wsf-products-grid {
    gap: 40px;
}
```

### Example 3: Larger Product Images
```css
.c7wsf-product-image {
    padding-top: 150%; /* Taller images */
}
```

### Example 4: Custom Filter Background
```css
.c7wsf-filters-wrapper {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: #fff;
}

.c7wsf-filters-wrapper label {
    color: #fff;
}
```

### Example 5: Round Product Cards
```css
.c7wsf-product-card {
    border-radius: 20px;
}

.c7wsf-product-image {
    border-radius: 20px 20px 0 0;
}
```

## PHP Customization Examples

### Example 1: Custom Template in Theme
Create file: `wp-content/themes/your-theme/c7-wine-search-filter/product-grid.php`

```php
<?php
// Custom product grid template
if ( empty( $products ) ) {
    echo '<p>No wines available.</p>';
    return;
}
?>

<div class="custom-wine-grid">
    <?php foreach ( $products as $product ) : ?>
        <div class="custom-wine-card">
            <h3><?php echo esc_html( $product['title'] ); ?></h3>
            <img src="<?php echo esc_url( $product['images'][0]['url'] ); ?>" />
            <p class="price">$<?php echo number_format( $product['priceRetail'], 2 ); ?></p>
            <div class="c7-buy-product" data-product-slug="<?php echo esc_attr( $product['slug'] ); ?>"></div>
        </div>
    <?php endforeach; ?>
</div>
```

### Example 2: Custom Filter Hook
Add to your theme's `functions.php`:

```php
// Modify API query parameters
add_filter( 'c7wsf_api_params', function( $params ) {
    // Only show wines above $50
    $params['minPrice'] = 50;
    return $params;
} );
```

### Example 3: Custom Product Display
```php
// Add custom data to products
add_filter( 'c7wsf_product_data', function( $product ) {
    // Add custom badge for award-winning wines
    if ( isset( $product['awards'] ) && ! empty( $product['awards'] ) ) {
        $product['custom_badge'] = 'Award Winner';
    }
    return $product;
} );
```

## Troubleshooting Examples

### Issue: Wines Not Displaying

**Check 1**: View page source and look for:
```html
<div class="c7wsf-search-container">
```

**Check 2**: Open browser console (F12) and look for errors

**Check 3**: Verify admin settings:
- Tenant ID is correct
- Products exist in Commerce7
- Filters aren't hiding all products

### Issue: Filters Empty

**Solution**: Clear plugin cache
1. Go to C7 Wine Search settings
2. Click "Clear Cache"
3. Reload your page

### Issue: Styling Conflicts

**Solution**: Add CSS specificity
```css
.c7wsf-search-container .c7wsf-product-card {
    /* Your styles here with higher specificity */
}
```

## Performance Tips

### Tip 1: Optimize Items Per Page
Set to 12-20 items for best performance

### Tip 2: Enable Caching
The plugin caches automatically, but ensure:
- Object caching is enabled on your server
- Transients aren't being cleared by other plugins

### Tip 3: Image Optimization
Ensure Commerce7 product images are optimized:
- Recommended size: 800x1200px
- Format: JPG or WebP
- Compression: 80% quality

## SEO Examples

### Example 1: Wine Category Pages
Create separate pages for each wine type:

**Red Wines Page**:
```
Title: Premium Red Wines | Your Winery
URL: /shop/red-wines/
Content: [c7_wine_search]
Admin: Hide all types except "Red"
```

**White Wines Page**:
```
Title: Crisp White Wines | Your Winery
URL: /shop/white-wines/
Content: [c7_wine_search]
Admin: Hide all types except "White"
```

### Example 2: Featured Wines Landing Page
```html
<h1>Our Award-Winning Wines</h1>
<p>Discover our collection of premium wines...</p>

[c7_wine_search columns="3"]

<h2>About Our Wines</h2>
<p>Additional SEO-friendly content here...</p>
```

## Integration with Commerce7 Widgets

The plugin automatically works with Commerce7 buy buttons:

```html
<!-- This is automatically added to each product -->
<div class="c7-buy-product" data-product-slug="cabernet-sauvignon-2019"></div>
```

When Commerce7 JavaScript loads, it converts these divs into functional buy buttons.

## Common Customizations

### Hide Specific Products
Use admin settings to hide:
1. Out of season wines
2. Sold out vintages
3. Private label products
4. Club-only wines

### Custom Sort Orders
Default options:
- Name (A-Z, Z-A)
- Price (Low-High, High-Low)
- Vintage (Old-New, New-Old)

### Filter Presets
Create different pages with different filter combinations:
- All Wines (all filters enabled)
- Red Wines Only (type filter pre-selected)
- Premium Wines ($50+) (price filter pre-set)
- Current Vintage (vintage filter pre-selected)
