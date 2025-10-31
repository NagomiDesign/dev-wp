# WP Theme FLOCSS Starter

A minimal WordPress starter theme structured with FLOCSS.

## Quick Start

1. Copy the folder to `wp-content/themes/wp-theme-flocss-starter`.
2. Install dev deps (optional, requires Node 18+):
   ```bash
   npm i
   npm run build
   ```
3. Activate the theme in WordPress admin.

## Development

- Sass source: `src/scss/index.scss`
- Compiles to: `assets/css/main.css`

### Scripts

- `npm run dev` — watch & compile
- `npm run build` — one-time build

## Template files included

- `index.php`, `front-page.php`, `home.php`, `single.php`, `page.php`  
- `archive.php`, `taxonomy.php`, `category.php`, `tag.php`, `search.php`, `404.php`  
- `header.php`, `footer.php`, `sidebar.php`, `comments.php`  
- `template-parts/loop/*`, `template-parts/content/*`

You can add more specific templates like `single-news.php`, `archive-news.php`, `taxonomy-topic.php` as needed.
