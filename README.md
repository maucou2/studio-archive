# Studio Archive

A custom editorial WordPress theme built from scratch,
focused on architecture, visual merchandising, photography,
and creative portfolios.

## Project Status

Under development - v0.1.0

## Technologies

- WordPress
- PHP 8.3
- HTML5
- CSS3
- JavaScript
- MySQL 8.4
- Docker
- Git

## Features

- Custom WordPress theme
- Dynamic content rendering
- Featured image support
- Custom stylesheet
- Docker development environment

## Getting Started

1. Copy .env.example to .env.
2. Configure the environment variables.
3. Start the Docker containers:

   docker compose up -d

4. Access http://localhost:8088.

## Roadmap

- [x] Development environment
- [x] Initial WordPress theme
- [ ] Header and footer
- [ ] Responsive navigation
- [ ] Custom homepage
- [ ] Blog
- [ ] Portfolio gallery
- [ ] Book catalog
- [ ] Custom administrative fields
- [ ] SEO and accessibility
- [ ] Automated testing
- [ ] Production deployment

## Author

Maucou

## License

GNU General Public License v2 or later.

## Version 0.2.0 — Modular Theme Architecture

### Features

- Custom WordPress theme built from scratch.
- Docker-based development environment.
- PHP 8.3 and MySQL 8.4.
- Modular PHP architecture.
- Modular CSS architecture.
- Dynamic and responsive navigation menu.
- Custom front page with reusable hero section.
- Dynamic blog listing.
- Reusable post cards.
- Individual post template.
- Custom page template.
- Category and tag archive templates.
- Custom 404 error page.
- Post pagination.
- SEO-friendly permalinks.
- Reusable template components.

### Validation

- PHP syntax validation inside Docker.
- Manual navigation and integration testing.
- Desktop, tablet and mobile layout checks.

### Next Release — v0.3.0

- Professional visual identity.
- Design system.
- Typography and color palette.
- Advanced responsive navigation.
- Editorial homepage layout.
- Featured images and visual content.

## CSS component library

The theme loads `variables.css → base.css → typography.css → components.css → layout.css → navigation.css → responsive.css`. Component classes use the `sa-` prefix to reduce collisions with WordPress and plugin styles. In the BEM naming convention, `sa-card` is a block, `sa-card__title` is one of its elements, and `sa-card--article` modifies the block. Apply a modifier alongside its block class.

| Component | Classes and responsibilities |
| --- | --- |
| Buttons | `sa-button` provides the interactive base. Add one of `sa-button--primary` for the main action, `sa-button--secondary` for a bordered alternative, or `sa-button--text` for an inline-block text action. |
| Cards | `sa-card` defines the surface and border. Add `sa-card--article` to crop media to 16:9. Use `sa-card__media`, `sa-card__body`, `sa-card__category`, `sa-card__title`, `sa-card__meta`, `sa-card__excerpt`, and `sa-card__action` as needed. The surrounding layout controls card widths and columns. |
| Forms | Opt in with `sa-form`. Use `sa-form__field` to group a `sa-form__label` and `sa-form__control`. Apply the control class to a text-like input, textarea or select. The textarea resizes vertically and the select retains its native affordance. |
| Section headings | `sa-section-heading` adds space below the heading group. Use `sa-section-heading__title` on a heading at the appropriate document level and `sa-section-heading__description` for optional supporting copy. |
| Calls to action | `sa-cta` groups `sa-cta__label`, `sa-cta__title`, `sa-cta__description`, and a direct child with `sa-cta__action`. Combine the action class with a button variant. |

### Portfolio section and card

```html
<section aria-labelledby="projects-title">
    <header class="sa-section-heading">
        <h2 id="projects-title" class="sa-section-heading__title">Projects</h2>
        <p class="sa-section-heading__description">Selected interiors.</p>
    </header>

    <article class="sa-card">
        <div class="sa-card__body">
            <h3 class="sa-card__title"><a href="/projects/studio/">Studio renovation</a></h3>
            <p class="sa-card__excerpt">A workspace for two designers.</p>
            <a class="sa-card__action sa-button sa-button--text" href="/projects/studio/">
                View the project
            </a>
        </div>
    </article>
</section>
```

### Service CTA

```html
<section class="sa-cta" aria-labelledby="estimate-title">
    <p class="sa-cta__label">Services</p>
    <h2 id="estimate-title" class="sa-cta__title">Plan your renovation</h2>
    <p class="sa-cta__description">Tell us about your project.</p>
    <a class="sa-cta__action sa-button sa-button--primary" href="/contact/">
        Request an estimate
    </a>
</section>
```

### Opt-in contact fields

```html
<div class="sa-form">
    <div class="sa-form__field">
        <label class="sa-form__label" for="project-email">Email</label>
        <input class="sa-form__control" id="project-email" name="email" type="email"
               autocomplete="email">
    </div>
    <div class="sa-form__field">
        <label class="sa-form__label" for="project-type">Project type</label>
        <select class="sa-form__control" id="project-type" name="project_type">
            <option value="interior">Interior design</option>
            <option value="retail">Retail design</option>
        </select>
    </div>
    <div class="sa-form__field">
        <label class="sa-form__label" for="project-details">Project details</label>
        <textarea class="sa-form__control" id="project-details" name="details"></textarea>
    </div>
    <button class="sa-button sa-button--secondary" type="button">Preview</button>
</div>
```

Use anchors with valid destinations for navigation and native buttons for actions within the current page. Associate each label with a unique control ID. The contact fields are a markup example. Field validation, submission and the preview behavior belong to the project that adopts them.

To reuse the library in another WordPress theme, enqueue a token stylesheet and the theme's base typography before `components.css`. Keep the `--color-*`, `--spacing-*` and other referenced token names available, then adjust their values to the destination theme. Use that theme's layout classes for grids and responsive behavior. When porting the Studio Archive typography itself, copy its local fonts and license files along with the typography stylesheet.

## Responsive layout

The theme uses a Desktop First cascade. Typography, layout, components and navigation define the default styles. `responsive.css` loads last and contains viewport-width overrides, ordered from the widest to the narrowest threshold.

| Viewport width | Blog and archive grid | Other changes |
| --- | --- | --- |
| Above 1024px | Three columns | Default layout and typography |
| More than 768px through 1024px | Two columns | Default header, typography and hero |
| More than 600px through 768px | Two columns | Title and menu toggle in the header, vertical mobile links, smaller site and post titles, and reduced hero padding |
| 600px or less | One column | The 768px adjustments still apply, with 16px container gutters and a single layer of horizontal padding on the 404 page |

A `max-width` query includes its boundary, and smaller viewports can match several queries. The later rule wins when two rules of equal specificity set the same property. The 600px grid rule therefore supersedes the 1024px rule. Mobile First uses narrow-screen defaults and adds wider layouts with `min-width` queries.

Keep fluid values such as title sizes defined with `clamp()` with their base rules. Keep safeguards that apply at any width with their respective module, including shrinkable Flexbox items and code blocks that scroll within the article. Keep focus rules with the base or component styles.

To add a responsive rule, start at the width where the content needs the adjustment and reuse an existing breakpoint when it fits. Add the smallest necessary override in `responsive.css`, with the same selector specificity as its base rule. Check the widths just below, at and just above the threshold. For horizontal overflow, identify the element whose content exceeds its available width. Allow it to shrink, wrap or scroll within a local container as appropriate.

## PHP upload configuration

The WordPress service loads [docker/php/custom.ini](docker/php/custom.ini) through
a read-only bind mount at `/usr/local/etc/php/conf.d/zz-studio-archive.ini`. The
PHP image scans this directory for configuration fragments in filename order.
The existing named volumes continue to hold WordPress and database data.

| Setting | Value | Purpose |
| --- | --- | --- |
| `upload_max_filesize` | `32M` | Maximum size of a single uploaded file. |
| `post_max_size` | `64M` | Maximum size of the entire POST body, including all files, form fields and multipart overhead. |
| `memory_limit` | `256M` | Memory limit for a PHP script, including work such as reading and resizing an image. |
| `max_execution_time` | `120` | PHP script execution time limit in seconds for web requests. |
| `max_input_time` | `120` | Time PHP allows to parse request input, in seconds. |
| `max_file_uploads` | `20` | Maximum number of files PHP accepts in one request. |

Edit `docker/php/custom.ini` to change the limits. Keep `post_max_size` above
`upload_max_filesize` to leave room for multipart overhead and other form
fields. Multiple uploads share the same POST budget.

Validate the Compose file and recreate only WordPress from the project root:

```powershell
docker compose config --quiet
docker compose up -d --no-deps --force-recreate wordpress
```

Verify the loaded configuration and its values in PowerShell:

```powershell
docker compose exec -T wordpress php --ini

@'
<?php
$settings = parse_ini_file('/usr/local/etc/php/conf.d/zz-studio-archive.ini', false, INI_SCANNER_RAW);
if ($settings === false) { exit(1); }
foreach ([
    'upload_max_filesize', 'post_max_size', 'memory_limit',
    'max_execution_time', 'max_input_time', 'max_file_uploads',
] as $setting) {
    printf("%s: ini=%s, CLI=%s\n", $setting, $settings[$setting], ini_get($setting));
}
'@ | docker compose exec -T wordpress php
```

The `ini` column shows the values in the mounted fragment and `CLI` shows the effective
value for the command-line process. PHP CLI can apply different time limits.
For web values, check **Tools → Site Health → Info → Server** in WordPress.
Then open **Media → Add New**, confirm the displayed limit and try a supported
image larger than 2 MiB and smaller than 32 MiB. Multisite settings, plugins or
a reverse proxy can impose a lower limit.

## Mobile navigation

The primary menu uses the WordPress menu assigned to the existing `primary`
location. Above 768px, the links remain available in the desktop header.
At 768px and below, the navigation expands vertically in the page flow.

`header.php` renders a native button with the `navigation-toggle` class.
Its `aria-controls` value matches the ID of the controlled `nav`, and
`aria-expanded` reflects whether the links are visible. The SVG icons are
decorative and CSS switches between them using that same attribute.
`navigation.css` owns the control and visibility rules, and `responsive.css`
owns the layout at the mobile breakpoint.

The footer script validates the button, the target and its first link before
showing the control. It uses `matchMedia` with the same breakpoint as the CSS.
On mobile entry the menu closes, and on desktop entry the links become
visible. Escape closes an open mobile menu and returns focus to the button.
If a viewport change would hide the focused control or link, the script
moves focus to a visible counterpart. The browser handles Tab, Enter and
Space through native HTML behavior.

The button starts hidden and the links start visible. When JavaScript is
unavailable or the initialization guards fail, the links remain available,
including in the stacked mobile layout.

To reuse the disclosure in another theme, copy the button and navigation
markup, the navigation script and the corresponding CSS rules. Give the
controlled navigation a unique ID and use that value in `aria-controls`.
Keep the CSS and JavaScript breakpoint in sync, use the destination theme's
menu location and translation domain, and enqueue the script in the footer.

## Editorial homepage

`front-page.php` resolves publicly viewable destination pages and calls five
template parts in order. Each part owns its markup and renders an optional link
only when WordPress provides a permalink.

| Template | Responsibility |
| --- | --- |
| `hero.php` | Main heading, portfolio link, optional featured image from the static homepage. |
| `featured-work.php` | Institutional cards describing the studio's areas of work while the portfolio is in development. |
| `about-preview.php` | Studio introduction, About link and optional featured image from About. |
| `latest-posts.php` | Up to three published posts and a link to the page assigned as the posts page. |
| `contact-cta.php` | Dark contact panel using the shared CTA and button styles. |

The homepage copy is rendered by the theme. The Home page body remains stored
in WordPress. To add editorial images, assign featured images to Home and About.
Use a 4:5 portrait for the hero (for example, 1600 by 2000 pixels) and a 4:3
landscape for About (1600 by 1200 pixels). Set alt text for informative images
in the Media Library. The hero image loads eagerly. Both sections use their
text-only layout when a featured image is unavailable.

The article query sorts by publication date, skips sticky prioritization and
omits pagination counts. Its loop passes heading level 3 to the shared article
card; the blog and archive keep level 2. `wp_reset_postdata()` restores the
global post after the loop. A text state covers zero results, and cards without
a featured image render their text directly. One or two posts use a reduced
column count.

To reuse a section, copy its template and pass the expected values through
`get_template_part()` arguments. Carry over the relevant layout rules along
with `sa-card`, `sa-section-heading`, `sa-button` and `sa-cta` as needed.
Keep the article card shared so that titles, metadata and links use the same
WordPress data on the homepage and in the archive.
