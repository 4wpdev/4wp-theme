# 4WP Theme — template map

Minimal FSE template set for agency sites.

| File | WordPress use |
|------|----------------|
| `front-page.html` | Static homepage (`post-content` only, no title) |
| `home.html` | Blog index when a separate **Posts page** is set |
| `index.html` | Fallback blog archive |
| `page.html` | Default pages (title + content) |
| `page-no-title.html` | Pages without theme title (landing-style) |
| `single.html` | Default single posts (constrained) |
| `single-wide.html` | Single posts at `wideSize` (1200px) |
| `archive.html` | Categories, tags, author, date archives |
| `search.html` | Search results |
| `404.html` | Not found |

## Custom templates

Registered in `theme.json` → `customTemplates`. Assign per page/post in the editor: **Template** sidebar → **Page (no title)** or **Single (wide)**.

## Reading settings

- **Homepage = static page** → `front-page.html`
- **Posts page** assigned → that page uses `home.html` for the post list URL
- Everything else follows core template hierarchy
