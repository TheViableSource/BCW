# Quick Start Guide - Commerce7 Wine Search & Filter

## ⚡ Get Started in 5 Minutes

### Step 1: Install (1 minute)
```
WordPress Admin → Plugins → Add New → Upload Plugin
Choose: c7-wine-search-filter.zip
Click: Install Now → Activate
```

### Step 2: Configure (2 minutes)
```
Go to: C7 Wine Search (in admin menu)
Enter: Your Tenant ID (or auto-detected)
Click: Save Changes
```

### Step 3: Add to Page (1 minute)
```
Edit any page
Add shortcode: [c7_wine_search]
Publish
```

### Step 4: Done! (1 minute)
```
Visit your page
See your wine catalog
Test search and filters
```

---

## 🎯 What You Get

✅ **Search Bar** - Find wines by name  
✅ **Varietal Filter** - Filter by grape type  
✅ **Wine Type Filter** - Red, White, Rosé, etc.  
✅ **Vintage Filter** - Filter by year  
✅ **Price Filter** - Min/max price range  
✅ **Sort Options** - Name, Price, Vintage  
✅ **Buy Buttons** - Commerce7 integration  
✅ **Mobile Friendly** - Works on all devices  
✅ **Fast Loading** - Smart caching  

---

## 📋 Common Tasks

### Hide Out of Stock Wines
```
C7 Wine Search → Display Settings
Show Out of Stock Items: [ ] No
Save Changes
```

### Hide Specific Varietals
```
C7 Wine Search → Hide Specific Content
Check boxes next to varietals to hide
Save Changes
```

### Change Layout
```
Use shortcode parameters:
[c7_wine_search columns="2"]      // 2 columns
[c7_wine_search columns="4"]      // 4 columns
[c7_wine_search layout="list"]    // List view
```

### Disable Filters
```
C7 Wine Search → Filter Options
Uncheck filters you don't want
Save Changes
```

---

## 🔧 Troubleshooting

### Wines Not Showing?
1. Check Tenant ID is correct
2. Verify products exist in Commerce7
3. Click "Clear Cache" in settings

### Filters Empty?
1. Wait 1-2 minutes for cache to build
2. Or click "Clear Cache" button

### Styling Issues?
1. Your theme CSS might be conflicting
2. Add custom CSS to override
3. See USAGE_EXAMPLES.md for CSS examples

---

## 💡 Pro Tips

1. **Start Simple**: Use default shortcode first, customize later
2. **Cache Management**: Clear cache after updating Commerce7 products
3. **Mobile Test**: Always check on mobile devices
4. **Filter Selection**: Only enable filters customers will actually use
5. **Stock Management**: Hide out of stock items for better UX

---

## 📦 What's in the Box

```
Plugin Files:
├── Complete admin panel
├── Search functionality
├── 5 different filters
├── Responsive design
├── Caching system
├── Gutenberg block
├── Shortcode support
├── Template overrides
└── Full documentation
```

---

## 🎨 Customization Examples

### Two-Column Red Wines
```
[c7_wine_search columns="2"]
+ In admin: Hide all types except "Red"
```

### Search Only
```
[c7_wine_search show_filters="no"]
```

### Premium Wines
```
In admin:
- Items per page: 20
- Default sort: Price (High to Low)
```

---

## 📞 Need Help?

1. Read **README.md** for complete documentation
2. Check **USAGE_EXAMPLES.md** for real examples
3. See **INSTALLATION.md** for detailed setup

---

## ✅ Quick Checklist

After installation, verify:

- [ ] Plugin activated
- [ ] Settings page accessible
- [ ] Tenant ID configured
- [ ] Shortcode added to page
- [ ] Wines display on frontend
- [ ] Search works
- [ ] Filters populate
- [ ] Buy buttons appear
- [ ] Mobile responsive
- [ ] No console errors

---

## 🚀 Advanced Usage

### Custom CSS
```css
/* Add to Appearance → Customize → Additional CSS */
.c7wsf-product-card {
    border: 2px solid #8B0000;
    border-radius: 15px;
}
```

### Multiple Instances
```
Red Wines Page: [c7_wine_search]
+ Hide all except Red type

White Wines Page: [c7_wine_search]
+ Hide all except White type
```

### Template Override
```
Copy: plugins/c7-wine-search-filter/templates/product-grid.php
To: themes/your-theme/c7-wine-search-filter/product-grid.php
Edit: Customize HTML/PHP as needed
```

---

## 🎯 Key Settings Explained

| Setting | Recommended | Why |
|---------|-------------|-----|
| Show Out of Stock | No | Better UX |
| Items Per Page | 12-20 | Performance |
| Default Sort | Name (A-Z) | Easy browsing |
| Search Filter | Enabled | Most used |
| Varietal Filter | Enabled | Important for wine |
| Type Filter | Enabled | Essential |
| Vintage Filter | Optional | Depends on catalog |
| Price Filter | Optional | Depends on customers |

---

## 📈 Best Practices

1. **Enable Core Filters**
   - Search: Yes
   - Varietal: Yes
   - Type: Yes
   
2. **Hide Unavailable Products**
   - Show out of stock: No
   - Hide discontinued varietals
   
3. **Optimize Performance**
   - Set reasonable items per page
   - Don't clear cache too often
   - Optimize Commerce7 images
   
4. **Monitor Usage**
   - Check what customers search for
   - See which filters are used
   - Adjust settings accordingly

5. **Test Regularly**
   - Test after Commerce7 updates
   - Check mobile experience
   - Verify buy buttons work

---

## 🔄 Common Workflows

### Add New Wine
```
1. Add product in Commerce7
2. Wait 5 minutes (cache refresh)
3. Or clear plugin cache manually
4. Wine appears on site
```

### Update Wine Info
```
1. Update in Commerce7
2. Clear plugin cache
3. Changes reflect immediately
```

### Seasonal Update
```
1. Hide out-of-season varietals
2. Update featured types
3. Adjust price filters if needed
```

---

## 💻 Developer Quick Reference

### Shortcode
```php
[c7_wine_search 
    layout="grid" 
    columns="3" 
    show_filters="yes" 
    show_search="yes" 
    show_sort="yes"]
```

### Template Location
```
plugins/c7-wine-search-filter/templates/product-grid.php
```

### Main Classes
```
- C7_Wine_Search_Filter (main)
- C7WSF_API (API handler)
- C7WSF_AJAX (AJAX handler)
- C7WSF_Admin (admin panel)
- C7WSF_Shortcodes (shortcodes)
- C7WSF_Blocks (Gutenberg)
```

### CSS Classes
```
.c7wsf-search-container
.c7wsf-products-grid
.c7wsf-product-card
.c7wsf-filters-wrapper
```

---

**Ready to launch? Install the plugin and start in 5 minutes!**

Questions? Check the full README.md for complete documentation.
