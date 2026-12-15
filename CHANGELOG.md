# Changelog

All notable changes to this project are written here, in plain words.
The layout follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and versions follow [Semantic Versioning](https://semver.org/).

## [Unreleased]

### Added
- A new block theme for Fraser Valley Gaels, built from native WordPress blocks instead of ACF blocks.
- Ready-made sections volunteers can drop into any page: intro, accolades, honours strip, banner photo, mission and values, story rows, sponsors, history timeline, committee roles, contact and training location.
- Whole-page starting points for Home, History, Committee and Contact Us.
- Locked layouts: each section lets people change words and photos but not break the design.
- A must-use plugin with page descriptions, social share cards and club schema for search engines, plus clean-up of unused WordPress extras.
- Editor guard-rails for non-admins: a short list of blocks, no raw HTML editing, no off-brand patterns.
- Gentle scroll-in motion that switches off for anyone who prefers less motion.
- A one-click WordPress Playground preview and a hand-started deploy to Flywheel (staging first).
- `wp fvg seed` to build the four main pages on a fresh site.

### Changed
- Fonts are served from the site itself, and only two weights load.
- Images are WebP and sized for the space they fill; new uploads are saved as WebP.
- The contact page map is a "Get directions" link instead of a 20-script map plugin.
- Page titles read "History | Fraser Valley Gaels" with no repeated words.
- The home page no longer repeats the 2024 and 2025 titles under the intro. They now appear once, in the blue honours strip.
- The honours strip adds the 2026 Women’s Junior Vancouver Championship, and every title now reads year, team and level on top, with the competition name underneath.
- Every title in the honours strip shows its competition’s own logo instead of a generic shield: Vancouver GAA for the Vancouver Championships, Canada GAA for the Canadian Championship, and the West Coast Sevens logo.
- The honours strip lines its titles up in tidy rows and columns (three across on desktop, two on tablets, one on phones), and every logo sits in its white circle with the same margin.
- The 50/50 image-and-text sections get back the blue panel from the original site behind each photo, bleeding off the outer edge of the page. On phones the panels are bigger and alternate sides to match desktop: the first and last come in from the left, the middle one from the right.
- On phones the crest now hangs from the middle of the header bar, like the original site, with the menu button on the right.
- On desktop the header bar runs through the middle of the crest, like the original, instead of the crest hanging below it.
- Every 50/50 photo is now the same size (4:3, cropped to fill), whatever shape is uploaded, with more space between rows.

### Removed
- jQuery, the two sliders, two copies of the scroll-animation library, the floating menu and its icon font, and the Google Maps plugin from the front end.
