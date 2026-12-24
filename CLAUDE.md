# CLAUDE.md

Rules for working on the Fraser Valley Gaels rebuild. See README.md for how the repo is laid out.

## Security rules (always on)

- **Dashboard code editing stays off.** `wp-content/mu-plugins/fvg-core.php` defines `DISALLOW_FILE_EDIT`, which removes WordPress's Theme File Editor and Plugin File Editor. Never remove or weaken it, and don't add another way to edit code from the dashboard. All code changes go through GitHub and the deploy workflow.
- **Auto-updates stay on.** `fvg-core.php` turns on automatic updates for plugins, translations and WordPress security releases. Never turn them off. If a plugin can't auto-update (a paid plugin without a licence, for example), flag it to Gemma instead of leaving it to go out of date.
- **Only trusted scripts run on the public site.** `fvg-core.php` sends a Content Security Policy on every public page. Each script WordPress prints gets a one-time nonce, and anything else is blocked, along with scripts from any site not on the allow list. Never loosen it with `'unsafe-inline'`, `'unsafe-eval'` or `*`, and never switch it off. Echo scripts through `wp_print_script_tag()`, `wp_print_inline_script_tag()` or `wp_enqueue_script()` so they get the nonce, never as raw `<script>` tags.
  - **To allow a new outside service** (a booking widget, a video host, a form), add its exact address (for example `https://widget.example.com`) to the right list in `fvg_csp_sources()` in `fvg-core.php`: `script` for scripts, `frame` for embedded frames, `img` for images, and `connect` for data it fetches. Only add what it needs, test the page in the browser console for "Content Security Policy" errors, and note the service in CHANGELOG.md. Ask Gemma before adding a service she hasn't asked for.
- **Keep plugins to a minimum.** Prefer a few lines of theme or `fvg-core.php` code over a new plugin, and remove plugins the site no longer uses. The live site was hacked through an out-of-date map plugin (WP Google Maps 9.0.17).
- **Never save and show visitor input.** The contact form only emails the club. Anything that stores what visitors type and shows it on a page needs sanitising, escaping and a nonce, and needs Gemma's OK first.
