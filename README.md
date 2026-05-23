# DS Theme Advanced - WordPress Theme

## 🚀 Overview

**DS Theme Advanced** is a modern, professional WordPress theme built with best practices, accessibility, and performance in mind. Perfect for blogs, portfolios, educational sites, and business websites.

### ✨ Features

- **Responsive Design** - Mobile-first approach with fluid, flexible layouts
- **Dark Mode Support** - Built-in dark mode toggle with localStorage persistence
- **Modern Typography** - Poppins + Playfair Display fonts for professional appearance
- **SEO Optimized** - Proper semantic HTML5, schema markup, and accessibility
- **Performance** - Optimized CSS animations, lazy loading support
- **Accessibility** - WCAG compliant, keyboard navigation, screen reader friendly
- **WordPress Best Practices** - Proper hooks, filters, and theme support
- **Customizable** - Easy-to-modify CSS variables for quick theming
- **Dark Mode** - Automatic and manual dark mode support

## 📋 Requirements

- WordPress 5.0+
- PHP 7.4+
- No additional plugins required

## 🎨 Customization

### CSS Variables

Edit `style.css` root variables to customize colors globally:

```css
:root {
    --primary-color: #2563eb;
    --secondary-color: #10b981;
    --accent-color: #f59e0b;
    --text-dark: #1f2937;
    /* ... more variables */
}
```

### Theme Support

The theme supports:
- Custom Logo
- Featured Images
- Post Thumbnails
- Navigation Menus (Primary + Footer)
- Widgets & Sidebars
- HTML5 markup

## 📁 File Structure

```
footer.php              - Footer template with widgets
functions.php           - Theme setup, enqueue scripts/styles
header.php              - Header with navigation
index.php               - Main template/blog listing
style.css               - Main stylesheet with CSS variables
js/custom.js            - Interactive features and animations
README.md               - This file
```

## 🔎 SEO Features

- Proper title tag management with `wp_title()`
- Semantic HTML5 structure
- Open Graph ready
- Social meta tags support
- Mobile optimized
- Fast loading times

## ♿ Accessibility

- WCAG 2.1 AA compliant
- Keyboard navigation support
- Screen reader optimized
- Proper heading hierarchy
- Color contrast standards
- Focus states on interactive elements

## 🌙 Dark Mode

Users can toggle dark mode which:
- Persists using localStorage
- Automatically detects system preference
- Smooth transitions between modes
- Maintains contrast and readability

## 📱 Responsive Breakpoints

- **Desktop**: 1200px+
- **Tablet**: 769px - 1199px
- **Mobile**: 480px - 768px
- **Small Mobile**: Below 480px

## 🚀 Performance

- Optimized animations (GPU-accelerated)
- Minimal CSS footprint
- Deferred JavaScript loading
- Efficient DOM queries
- Color scheme transitions

## 🔧 Development

### Adding New Pages

Create new template files following WordPress naming conventions:
- `page.php` - For pages
- `single.php` - For individual posts
- `archive.php` - For archives
- `search.php` - For search results

### Hooks & Filters

The theme includes these custom filters:
- `excerpt_length` - Customize excerpt length (default: 25 words)
- `excerpt_more` - Customize "Read More" text

## 📝 Changelog

### Version 2.0
- Complete redesign with modern features
- Added dark mode support
- Improved accessibility
- Better responsive design
- Enhanced animations
- CSS variables for easy customization
- Better documentation

### Version 1.0
- Initial release

## 📄 License

This theme is licensed under GNU General Public License v2 or later. See LICENSE file for details.

## 👨‍💻 Author

**Eldon Krasniqi**
- Website: https://digitalschool.eu/

## 🆘 Support

For issues, feature requests, or improvements, please visit:
- Digital School: https://digitalschool.eu/
- GitHub Issues (if available)

## 🎓 Educational Purpose

This theme is designed for learning purposes, particularly for Digital School students. It demonstrates WordPress theme development best practices including:

- Proper WordPress hooks and filters
- Semantic HTML5
- Responsive CSS design
- JavaScript for interactivity
- Accessibility standards
- Theme customization

---

**Made with ❤️ for Digital School**
