# Commerce7 Wine Search & Filter

A powerful WordPress plugin that extends Commerce7 integration with advanced wine search and filtering capabilities.

## Features

### 🔍 Search Functionality
- Full-text search across wine titles and descriptions
- Real-time AJAX search results
- Keyboard shortcuts (Enter to search)

### 🎯 Advanced Filters
- **Varietal Filter** - Filter by grape variety (Cabernet Sauvignon, Chardonnay, etc.)
- **Wine Type Filter** - Filter by wine type (Red, White, Rosé, Sparkling, etc.)
- **Vintage Filter** - Filter by year
- **Price Range Filter** - Set minimum and maximum price
- **Stock Status** - Option to show/hide out of stock items

### 🎨 Customizable Display
- Grid or List layout options
- Adjustable columns (2, 3, or 4)
- Responsive design for all devices
- Beautiful product cards with images
- Commerce7 buy buttons integrated

### ⚙️ Admin Controls
- Show/hide specific varietals
- Show/hide specific wine types
- Show/hide specific categories
- Enable/disable individual filters
- Configure default sort order
- Set items per page
- Cache management

### 🚀 Easy Integration
- Shortcode: `[c7_wine_search]`
- Gutenberg block: "C7 Wine Search"
- Compatible with all page builders
- Works seamlessly with Commerce7 for WordPress plugin

## Installation

1. Upload the plugin files to `/wp-content/plugins/c7-wine-search-filter/` directory
2. Activate the plugin through the 'Plugins' menu in WordPress
3. Go to **C7 Wine Search** in the WordPress admin menu
4. Configure your settings

## Configuration

### Required Settings

1. **Tenant ID**: Your Commerce7 tenant identifier
   - If you have "Commerce7 for WordPress" plugin installed, this will be auto-detected
   - Otherwise, enter it manually from your Commerce7 account

2. **API Key** (Optional): For authenticated API requests
   - Get this from your Commerce7 admin panel
   - Required only if you need access to private product data

### Display Settings

- **Show Out of Stock Items**: Choose whether to display wines that are currently out of stock
- **Default Sort Order**: Set how wines are sorted by default (Name, Price, Vintage)
- **Items Per Page**: Number of wines to display per page (default: 12)

### Filter Options

Enable or disable specific filters:
- Search Box
- Varietal Filter
- Type Filter
- Vintage Filter
- Price Range Filter

### Hide Content

Select specific varietals, types, or categories to hide from your wine listings. This is useful for:
- Hiding discontinued products
- Hiding private label wines
- Hiding specific wine types you don't want to promote

## Usage

### Using the Shortcode

Add the shortcode to any page, post, or widget:

```
[c7_wine_search]
```

#### Shortcode Parameters

Customize the display with these optional parameters:

```
[c7_wine_search layout="grid" columns="3" show_filters="yes" show_search="yes" show_sort="yes"]
```

- `layout` - "grid" or "list" (default: "grid")
- `columns` - "2", "3", or "4" (default: "3")
- `show_filters` - "yes" or "no" (default: "yes")
- `show_search` - "yes" or "no" (default: "yes")
- `show_sort` - "yes" or "no" (default: "yes")

### Using the Gutenberg Block

1. In the block editor, click the "+" button
2. Search for "C7 Wine Search"
3. Add the block to your page
4. Configure settings in the block sidebar:
   - Layout (Grid/List)
   - Columns (2/3/4)
   - Show/Hide Search Box
   - Show/Hide Filters
   - Show/Hide Sort Options

## Customization

### Template Override

You can override the product grid template by copying it to your theme:

```
/wp-content/themes/your-theme/c7-wine-search-filter/product-grid.php
```

### Custom CSS

Add your own styles by targeting these classes:

```css
.c7wsf-search-container { }
.c7wsf-filters-wrapper { }
.c7wsf-products-grid { }
.c7wsf-product-card { }
.c7wsf-product-image { }
.c7wsf-product-info { }
.c7wsf-product-title { }
.c7wsf-product-meta { }
.c7wsf-product-price { }
```

## Cache Management

The plugin caches API responses for better performance:
- Product listings: 5 minutes
- Individual products: 10 minutes
- Filter options (varietals, types, vintages): 1 hour

To clear the cache:
1. Go to **C7 Wine Search** settings
2. Scroll to **Cache Management**
3. Click **Clear Cache** button

The cache is automatically cleared when you update plugin settings.

## Integration with Commerce7 for WordPress

This plugin is designed to work alongside the official "Commerce7 for WordPress" plugin:

- Automatically detects Tenant ID from Commerce7 for WordPress
- Uses the same Commerce7 JavaScript widgets for buy buttons
- Maintains consistent styling with Commerce7 widgets
- Follows the same routing structure

## API Endpoints Used

The plugin interacts with these Commerce7 API endpoints:

- `GET /v1/product` - Fetch products
- `GET /v1/product/{id}` - Fetch single product

Query parameters supported:
- `search` - Search term
- `varietal` - Filter by varietal
- `type` - Filter by type
- `vintage` - Filter by vintage
- `minPrice` - Minimum price
- `maxPrice` - Maximum price
- `inventoryStatus` - Filter by stock status
- `sort` - Sort order
- `page` - Page number
- `limit` - Items per page

## Requirements

- WordPress 6.0 or higher
- PHP 7.4 or higher
- Commerce7 account with API access
- jQuery (included with WordPress)

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Mobile browsers (iOS Safari, Chrome Mobile)

## Troubleshooting

### Wines not loading?

1. Check your Tenant ID is correct
2. Verify your Commerce7 account has products
3. Check that products are published and have inventory
4. Clear the plugin cache
5. Check browser console for JavaScript errors

### Filters not working?

1. Make sure filters are enabled in plugin settings
2. Verify your products have varietal/type/vintage data in Commerce7
3. Clear browser cache and plugin cache
4. Check for JavaScript conflicts with other plugins

### Styling issues?

1. Check your theme's CSS isn't overriding plugin styles
2. Try adding custom CSS to fix conflicts
3. Check that Commerce7 CSS is loading (view page source)
4. Disable other plugins to check for conflicts

## Support

For support, please contact the plugin developer or visit the plugin's support forum.

## Changelog

### Version 1.0.0
- Initial release
- Search functionality
- Filter by varietal, type, vintage, price
- Show/hide out of stock items
- Admin settings for hiding specific content
- Shortcode and Gutenberg block
- Responsive design
- Commerce7 API integration
- Caching system
- Template override support

## License

GPL-3.0 License

## Credits

Developed to extend the Commerce7 for WordPress plugin with advanced search and filtering capabilities.
