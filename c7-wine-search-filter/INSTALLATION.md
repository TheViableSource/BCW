# Installation Guide - Commerce7 Wine Search & Filter

## Quick Start (5 Minutes)

### Step 1: Install the Plugin
1. Download the plugin ZIP file
2. Go to WordPress Admin → Plugins → Add New
3. Click "Upload Plugin"
4. Choose the ZIP file and click "Install Now"
5. Click "Activate" when installation completes

### Step 2: Configure Settings
1. Go to **C7 Wine Search** in the WordPress admin menu
2. Enter your **Tenant ID** (or it will be auto-detected from Commerce7 for WordPress plugin)
3. Optionally add your **API Key**
4. Click **Save Changes**

### Step 3: Add to a Page
Choose one of these methods:

**Method A - Shortcode**:
1. Edit any page
2. Add this shortcode: `[c7_wine_search]`
3. Publish

**Method B - Gutenberg Block**:
1. Edit any page in block editor
2. Click "+" to add a block
3. Search for "C7 Wine Search"
4. Add the block
5. Publish

**Method C - Page Builder**:
1. Add a shortcode/HTML module
2. Paste: `[c7_wine_search]`
3. Save

### Step 4: Test It Out
1. Visit the page you just created
2. You should see your wine catalog
3. Try searching and filtering

That's it! Your wine search is now live.

---

## Detailed Installation Instructions

### Prerequisites

Before installing, ensure you have:
- [ ] WordPress 6.0 or higher
- [ ] PHP 7.4 or higher
- [ ] Commerce7 account with products
- [ ] Commerce7 Tenant ID
- [ ] (Recommended) Commerce7 for WordPress plugin installed

### Installation Method 1: WordPress Admin

1. **Download the Plugin**
   - Download `c7-wine-search-filter.zip`

2. **Upload via WordPress**
   ```
   WordPress Admin → Plugins → Add New → Upload Plugin
   ```

3. **Install and Activate**
   - Click "Install Now"
   - Wait for installation to complete
   - Click "Activate"

4. **Verify Installation**
   - Look for "C7 Wine Search" in the admin menu
   - If you see it, installation was successful!

### Installation Method 2: FTP Upload

1. **Extract the ZIP**
   - Extract `c7-wine-search-filter.zip` to your computer

2. **Upload via FTP**
   ```
   Upload the entire folder to:
   /wp-content/plugins/c7-wine-search-filter/
   ```

3. **Set Permissions**
   ```
   Folders: 755
   Files: 644
   ```

4. **Activate**
   - Go to WordPress Admin → Plugins
   - Find "Commerce7 Wine Search & Filter"
   - Click "Activate"

### Installation Method 3: WP-CLI

If you have WP-CLI installed:

```bash
# Navigate to WordPress root
cd /path/to/wordpress

# Install and activate
wp plugin install c7-wine-search-filter.zip --activate
```

---

## Configuration Guide

### Essential Settings

#### 1. API Configuration

**Tenant ID** (Required)
- Location: C7 Wine Search → Commerce7 API Settings
- Where to find it:
  - Auto-detected if Commerce7 for WordPress is installed
  - Or get from Commerce7 Admin → Settings → Developer
  - Example: `yourwinery`

**API Key** (Optional)
- Location: Same section
- When needed: For accessing private products
- How to get: Commerce7 Admin → Settings → API Keys

#### 2. Display Settings

**Show Out of Stock Items**
- Default: No
- Recommendation: Keep as "No" for better customer experience

**Default Sort Order**
- Options: Name, Price, Vintage
- Recommendation: "Name (A-Z)" for easy browsing

**Items Per Page**
- Default: 12
- Recommendation: 12-20 for optimal performance

#### 3. Filter Options

Enable the filters you want customers to use:
- ✅ Search Box (highly recommended)
- ✅ Varietal Filter (recommended for wineries)
- ✅ Type Filter (recommended for diverse catalogs)
- ☐ Vintage Filter (optional)
- ☐ Price Range Filter (optional)

#### 4. Hide Content

Select specific items to hide:
- **Hidden Varietals**: Hide specific grape varieties
- **Hidden Types**: Hide specific wine types
- **Hidden Categories**: Hide specific categories

Use cases:
- Hide discontinued products
- Hide private label wines
- Hide club-only wines
- Hide seasonal items

### Advanced Configuration

#### Custom Routes (if using Commerce7 for WordPress)

The plugin automatically works with your Commerce7 routes:
- Product pages: `/product/wine-name`
- Collection pages: `/collection/collection-name`

No additional configuration needed!

#### Cache Settings

Cache duration:
- Product listings: 5 minutes
- Individual products: 10 minutes
- Filter options: 1 hour

To clear cache:
1. Go to C7 Wine Search settings
2. Scroll to "Cache Management"
3. Click "Clear Cache"

---

## Integration with Existing Setup

### If You Have Commerce7 for WordPress

Perfect! The plugins work together seamlessly:

1. **Tenant ID**: Automatically detected
2. **Buy Buttons**: Use Commerce7 widgets
3. **Routing**: Follows Commerce7 routes
4. **Styling**: Matches Commerce7 theme

Just install, activate, and add the shortcode!

### If You Don't Have Commerce7 for WordPress

That's okay! This plugin works standalone:

1. **Enter Tenant ID manually**
2. **Buy buttons will still work** (using Commerce7 CDN)
3. **All features available**

Note: You'll need to ensure Commerce7 JavaScript loads on your pages.

### With Page Builders

#### Elementor
1. Add "Shortcode" widget
2. Paste: `[c7_wine_search]`
3. Style with Elementor tools

#### Beaver Builder
1. Add "HTML" module
2. Add shortcode
3. Configure layout

#### Divi
1. Add "Code" module
2. Paste shortcode
3. Design with Divi builder

#### Oxygen
1. Add "Code Block"
2. Insert shortcode
3. Style with Oxygen

#### WPBakery
1. Add "Raw HTML" element
2. Paste shortcode
3. Configure column layout

---

## Post-Installation Checklist

After installation, verify these items:

### Frontend Checks
- [ ] Wine catalog displays correctly
- [ ] Search box works
- [ ] Filters populate with options
- [ ] Products have images
- [ ] Prices display correctly
- [ ] Buy buttons appear
- [ ] Out of stock items handled correctly
- [ ] Pagination works
- [ ] Mobile responsive

### Backend Checks
- [ ] Admin menu item appears
- [ ] Settings save correctly
- [ ] Varietals list populates
- [ ] Types list populates
- [ ] No PHP errors in debug log
- [ ] Cache can be cleared

### Performance Checks
- [ ] Page loads in under 3 seconds
- [ ] AJAX requests complete quickly
- [ ] Images load progressively
- [ ] No console errors

---

## Troubleshooting Installation

### Plugin Won't Activate

**Error: "Plugin requires WordPress 6.0 or higher"**
- Solution: Update WordPress to latest version

**Error: "Plugin requires PHP 7.4 or higher"**
- Solution: Contact your hosting provider to upgrade PHP

### Settings Page Blank

**Possible causes:**
- PHP error
- Memory limit too low
- Plugin conflict

**Solutions:**
1. Enable WordPress debug mode
2. Check error logs
3. Deactivate other plugins temporarily
4. Increase PHP memory limit to 256M

### Shortcode Displays as Text

**Cause**: Visual editor is encoding the shortcode

**Solution:**
1. Switch to "Text" editor
2. Add shortcode there
3. Don't switch back to "Visual"

Or:
1. Use the Gutenberg block instead
2. More reliable than shortcodes

### No Wines Displaying

**Check these:**
1. Tenant ID is correct
2. Products exist in Commerce7
3. Products are published
4. Products have inventory
5. Cache has been cleared

**Debug steps:**
1. Open browser console (F12)
2. Look for JavaScript errors
3. Check Network tab for failed requests
4. Check if Commerce7 API is accessible

---

## Uninstallation

To remove the plugin:

### Standard Uninstall
1. Go to Plugins → Installed Plugins
2. Deactivate "Commerce7 Wine Search & Filter"
3. Click "Delete"
4. Confirm deletion

### Clean Uninstall
If you want to remove all data:

1. Deactivate the plugin
2. Delete the plugin
3. Run these MySQL queries:
   ```sql
   DELETE FROM wp_options WHERE option_name LIKE 'c7wsf_%';
   DELETE FROM wp_options WHERE option_name LIKE '%c7wsf_%';
   ```

### Keep Settings
To keep settings for future reinstallation:
- Just deactivate the plugin
- Don't delete it
- Settings will remain in database

---

## Getting Help

### Before Contacting Support

1. **Check Requirements**
   - WordPress version
   - PHP version
   - Commerce7 account status

2. **Try These Steps**
   - Clear plugin cache
   - Clear browser cache
   - Deactivate other plugins
   - Switch to default theme

3. **Gather Information**
   - WordPress version
   - Plugin version
   - PHP version
   - Theme name
   - Error messages
   - Browser console errors

### Support Resources

- Plugin Documentation: README.md
- Usage Examples: USAGE_EXAMPLES.md
- Commerce7 API Docs: https://api.commerce7.com/docs

---

## Next Steps

After installation:

1. **Customize Appearance**
   - Add custom CSS
   - Override template files
   - Match your brand colors

2. **Configure Filters**
   - Enable relevant filters
   - Hide unwanted content
   - Set appropriate defaults

3. **Optimize Performance**
   - Test page load speed
   - Optimize images in Commerce7
   - Enable server-side caching

4. **Test User Experience**
   - Try searching for wines
   - Test all filters
   - Check on mobile devices
   - Verify buy buttons work

5. **Monitor and Maintain**
   - Check for updates regularly
   - Clear cache periodically
   - Review Analytics data
   - Adjust settings based on usage

Enjoy your new wine search functionality!
