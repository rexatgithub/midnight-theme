# Midnight Theme

A custom WordPress theme built with a component-based architecture and modern development tools.

## Prerequisites

- **Advanced Custom Fields (ACF) Pro** - This theme uses ACF blocks. Make sure ACF Pro is installed and activated.
Note that the license code is for [for evaluation purposes only and cant be use for production.](https://github.com/wordpress-premium/advanced-custom-fields-pro?tab=readme-ov-file#license-code)
- **Node.js & npm** - Required for building assets
- **Contact Form 7** - Required WP Plugin for input form.
- **Social Icon** - Required WP Plugin for Social Media Icon

## Overview

The Midnight theme is designed with a component-based architecture, making it easy to maintain and extend. All custom blocks are built using **Advanced Custom Fields (ACF)**, which provides a powerful and flexible way to create custom Gutenberg blocks with custom fields.

## Custom ACF Blocks

The theme includes 6 custom ACF blocks that can be used in the WordPress block editor:

### 1. **Hero - Estatein** (`estatein/hero`)
- Full-width hero section block
- Perfect for landing page headers
- Supports full alignment
- Configured through ACF fields

### 2. **Call To Action Links** (`estatein/cta`)
- CTA section with customizable links
- Full-width layout support
- Ideal for conversion-focused sections
- Managed via ACF field groups

### 3. **Featured Cards** (`estatein/featured-cards`)
- Displays featured property cards
- **AJAX-powered pagination** for seamless content loading
- Responsive grid layout (3 columns on desktop, 1 on mobile)
- Dynamically loads content without page refresh
- ACF fields control display settings

### 4. **Review Cards** (`estatein/review-cards`)
- Client testimonials and reviews display
- **AJAX-powered pagination** for smooth user experience
- Responsive card grid layout
- Includes "View Testimonials" CTA button
- Content managed through ACF

### 5. **FAQ Cards** (`estatein/faq-cards`)
- Frequently Asked Questions section
- **AJAX-powered** for dynamic content loading
- Clean, organized card-based layout
- ACF repeater fields for FAQ items

### 6. **Footer Banner** (`estatein/footer-banner`)
- Promotional banner for footer sections
- Full-width layout
- Perfect for newsletter signups or promotional content
- Customizable through ACF fields

**Note:** All blocks are registered in `functions.php` and use ACF's `renderTemplate` to render their PHP templates. Block configuration and field groups should be set up in ACF.

## Tech Stack

### Frontend & Build Tools
- **Vite 7.3** - Modern build tool for fast development and optimized production builds
- **Tailwind CSS 3.4** - Utility-first CSS framework
  - Custom color palette (primary, secondary, light-gray, lighter-gray, gray-60)
  - Custom font family (Urbanist)
- **PostCSS 8.5** - CSS processing tool
- **Autoprefixer** - Automatic vendor prefixing for CSS

### Architecture

1. **Component-Based Structure**
   - Reusable components in `/components/` directory
   - Separation of concerns (query logic, views, AJAX handlers)
   - Easy to maintain and extend

2. **ACF Block Integration**
   - All blocks use ACF's block registration system
   - Custom fields managed through ACF field groups
   - Live preview support in WordPress block editor

3. **AJAX-Powered Dynamic Content**
   - Smooth pagination without page reloads
   - Better user experience
   - Reduced server load
   - AJAX handlers in component directories

4. **Modern Build Pipeline**
   - Vite handles asset bundling and optimization
   - Automatic CSS/JS minification in production
   - Version-based cache busting for assets

## File Structure

```
midnight/
├── blocks/              # Custom ACF blocks
│   ├── hero-estatein/   # Hero block
│   ├── cta/             # CTA block
│   ├── featured-cards/  # Featured cards block
│   ├── review-cards/    # Review cards block
│   ├── faq-cards/       # FAQ cards block
│   └── footer-banner/   # Footer banner block
├── components/          # Reusable PHP components
│   ├── reviews/        # Review components with AJAX
│   │   ├── ajax.php    # AJAX handler
│   │   ├── query.php   # Query logic
│   │   ├── review-card.php  # Card template
│   │   └── view.php    # Main view
│   ├── faqs/           # FAQ components with AJAX
│   │   ├── ajax.php
│   │   ├── query.php
│   │   ├── faq-card.php
│   │   └── view.php
│   ├── featured-properties/  # Property components with AJAX
│   │   ├── ajax.php
│   │   ├── query.php
│   │   ├── property-card.php
│   │   └── view.php
│   └── page-control.php # Pagination component
├── resources/          # Source files (JS, CSS)
│   ├── js/            # JavaScript source
│   │   └── app.js     # Main JS file
│   ├── css/           # CSS source
│   │   ├── app.css    # Main CSS file
│   │   └── _fonts.css # Font definitions
│   └── images/        # Theme images
├── dist/              # Compiled assets (generated)
│   ├── app.css        # Compiled CSS
│   └── app.js         # Compiled JS
├── functions.php      # Theme setup and block registration
├── header.php         # Theme header
├── footer.php         # Theme footer
├── index.php          # Main template
├── style.css          # Theme stylesheet (required by WordPress)
├── package.json       # npm dependencies
├── vite.config.js     # Vite configuration
├── tailwind.config.js # Tailwind CSS configuration
└── postcss.config.js  # PostCSS configuration
```

## Building Assets

```bash
cd wordpress/wp-content/themes/midnight
npm install          # Install dependencies (first time only)
npm run build        # Build for production
npm run dev          # Build with watch mode for development
```

**Note:** Only the compiled files in `dist/` are used by WordPress. The `node_modules` directory can be safely deleted after building.

## Block Development

To add a new ACF block:

1. Create a new directory in `/blocks/` with your block name
2. Create `block.json` with block configuration (must include ACF renderTemplate)
3. Create `render.php` with your block template
4. Register the block in `functions.php` using `register_block_type()`
5. Create ACF field groups in WordPress admin for your block

Example `block.json`:
```json
{
    "apiVersion": 2,
    "name": "estatein/your-block",
    "title": "Your Block",
    "category": "layout",
    "acf": {
        "mode": "preview",
        "renderTemplate": "render.php"
    }
}
```

## Features

- **Custom Navigation Walkers** - Desktop and mobile menu walkers with custom styling
- **AJAX Pagination** - Smooth content loading for featured properties, reviews, and FAQs
- **Responsive Design** - Mobile-first approach with Tailwind CSS
- **Asset Versioning** - Automatic cache busting based on file modification time
- **Component Reusability** - Modular component structure for easy maintenance
