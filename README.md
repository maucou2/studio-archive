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
| More than 600px through 768px | Two columns | Stacked header, tighter menu gaps, smaller site and post titles, and reduced hero padding |
| 600px or less | One column | The 768px adjustments still apply, with 16px container gutters and a single layer of horizontal padding on the 404 page |

A `max-width` query includes its boundary, and smaller viewports can match several queries. The later rule wins when two rules of equal specificity set the same property. The 600px grid rule therefore supersedes the 1024px rule. Mobile First uses narrow-screen defaults and adds wider layouts with `min-width` queries.

Keep fluid values such as title sizes defined with `clamp()` with their base rules. Keep safeguards that apply at any width with their respective module, including shrinkable Flexbox items and code blocks that scroll within the article. Keep focus rules with the base or component styles.

To add a responsive rule, start at the width where the content needs the adjustment and reuse an existing breakpoint when it fits. Add the smallest necessary override in `responsive.css`, with the same selector specificity as its base rule. Check the widths just below, at and just above the threshold. For horizontal overflow, identify the element whose content exceeds its available width. Allow it to shrink, wrap or scroll within a local container as appropriate.
