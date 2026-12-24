# CLAUDE.md

Rules for working on the Fraser Valley Gaels rebuild. See README.md for how the repo is laid out.

## Security rules (always on)

- **Dashboard code editing stays off.** `wp-content/mu-plugins/fvg-core.php` defines `DISALLOW_FILE_EDIT`, which removes WordPress's Theme File Editor and Plugin File Editor. Never remove or weaken it, and don't add another way to edit code from the dashboard. All code changes go through GitHub and the deploy workflow.
- **Auto-updates stay on.** `fvg-core.php` turns on automatic updates for plugins, translations and WordPress security releases. Never turn them off. If a plugin can't auto-update (a paid plugin without a licence, for example), flag it to Gemma instead of leaving it to go out of date.
- **Keep plugins to a minimum.** Prefer a few lines of theme or `fvg-core.php` code over a new plugin, and remove plugins the site no longer uses. The live site was hacked through an out-of-date map plugin (WP Google Maps 9.0.17).
- **Never save and show visitor input.** The contact form only emails the club. Anything that stores what visitors type and shows it on a page needs sanitising, escaping and a nonce, and needs Gemma's OK first.
