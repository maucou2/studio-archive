# Changelog

This file follows the [Keep a Changelog](https://keepachangelog.com/en/1.1.0/)
format. Historical entries are based on the repository's Git tags. Publication
dates are omitted where they have not been verified.

## [0.3.0] - 2026-12-10

### Added

- CSS Design Tokens and reusable `sa-` buttons, cards, form fields, section
  headings, and calls to action.
- Self-hosted variable Inter and Playfair Display fonts in WOFF2 with their OFL
  notices.
- An editorial homepage with Hero, Selected Work, About Preview, Latest
  Articles, and Contact CTA sections.
- A mobile menu disclosure with ARIA state, keyboard controls, focus recovery,
  and a visible navigation fallback when JavaScript is unavailable.
- A focus-visible skip link with a shared main-content destination.

### Changed

- Centralized responsive overrides at 1024px, 768px, and 600px.
- Versioned local CSS and JavaScript with `filemtime()`.
- Matched image `sizes` to layout widths. Prioritized the Hero and enabled
  explicit lazy loading for About and homepage article cards.
- Added persistent PHP upload configuration through a read-only Compose mount.
- Expanded documentation for installation, the design system, and release
  validation.

### Fixed

- Improved contrast for the active, hover, and focus states of navigation links.
- Reduced horizontal overflow risks in responsive layouts and constrained
  editorial images to their media boxes.

### Security

- Ignored local `.env` variants while retaining the versioned `.env.example`.

## [0.2.0]

### Added

- Dynamic responsive menu, reusable homepage hero, blog listing, and templates
  for pages, posts, archives, and the 404 response.

### Changed

- Split the header, footer, PHP setup, styles, and reusable content templates
  into modules.

## [0.1.0]

### Added

- Initial custom WordPress theme and Docker development environment.
