# Changelog

All notable changes to this project are written here, in plain words.
The layout follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and versions follow [Semantic Versioning](https://semver.org/).

## [Unreleased]

### Added
- A new block theme for Fraser Valley Gaels, built from native WordPress blocks instead of ACF blocks.
- Ready-made sections volunteers can drop into any page: intro, accolades, honours strip, banner photo, mission and values, story rows, sponsors, history timeline, committee photo cards, contact and frequently asked questions.
- Whole-page starting points for Home, History, Committee and Contact Us.
- Locked layouts: each section lets people change words and photos but not break the design.
- A must-use plugin with page descriptions, social share cards and club schema for search engines, plus clean-up of unused WordPress extras.
- Editor guard-rails for non-admins: a short list of blocks, no raw HTML editing, no off-brand patterns.
- Gentle scroll-in motion that switches off for anyone who prefers less motion. The 50/50 photos slide in over their blue panels as you scroll, from the side each one sits on, and slide back out if you scroll up. They glide slowly after the scroll, so a quick scroll doesn’t make them rush. On desktop the photo takes 60% of the row and the words 40%.
- A one-click WordPress Playground preview and a hand-started deploy to Flywheel (staging first).
- `wp fvg seed` to build the main pages on a fresh site.
- A Design system page (/design-system/) showing the site's colours with their contrast ratios, type sizes, spacing, buttons, labels and every section, plus writing and accessibility rules. Anyone can find it: it's linked beside the copyright line in the footer, and search engines can list it.

- Security rules, kept on by the core plugin: WordPress's Theme and Plugin File Editors are switched off, so nobody can change code from the dashboard, and plugins, translations and WordPress security releases update themselves.
- Only trusted scripts run on the public site. A Content Security Policy blocks any script that was injected into a page or the database, and any script from a site that isn't on the allow list (Google Analytics and YouTube or Vimeo embeds are allowed). It also adds the standard nosniff, frame, referrer and permissions headers. The dashboard and editor aren't affected.
- A CLAUDE.md file with the site's security rules, including how to allow a new outside service.
- A Shop link with a jersey icon that opens the club's O'Neills page, replacing the original site's floating shopping cart. There's a "Shop at O’Neills" link in the footer too.
- A "Designed and Developed by Gemma Gentles" credit at the end of the copyright line in the footer, linking to Gemma's portfolio.
- The Facebook and Instagram icons are back where people see them straight away, together with Shop. On desktop all three share a thin tab joined to the right edge of the screen. It always starts 20px below the page heading, on every page, and stays at that height as you scroll, and the part you hover over or reach with the keyboard (Shop, Facebook or Instagram) pushes out by 20px while the rest stays put. White lines the same thickness as the tab’s outline separate the three, and the part that pushes out takes its own outline with it. Pages have slightly wider side margins on smaller desktop windows, so it never covers text or the photo slider's arrows. On tablets and phones they sit in the header bar.
- A "Share a memory" section at the end of the history timeline, with a button that emails the club, so members can send in old photos and stories.
- Icons in the Mission, Vision and Values cards size themselves. Empty edges are trimmed, and each drawing is sized by its area inside the same 80 by 60 space, so any icon a volunteer uploads looks as big as the others and the cards stay lined up. The people icon is bigger as a result. A short tip under the icon in the editor says what kind of picture works best.

### Changed
- Everything on the site now moves at one of three speeds, instead of six. The Design system page has a new Motion section that explains them.
- Links to another part of the same page, like “FAQs below” on the contact page, glide there instead of jumping.
- The line down the middle of the history timeline starts pale and fills with club blue as you scroll from 2014 to 2024.
- On desktop, the 50/50 photos settle sooner, beside their words, instead of trailing behind them. The slide, side and glide are the same.
- Things that sit together arrive in order, a moment apart: Mission, Vision and Values, the competition titles, sponsors, questions and each row of committee cards.
- Words arrive once and stay. Headings and text rise gently into place as they come on screen, instead of fading in step with the scroll, which could leave them half-faded. The opening heading, blue divider and intro on each page arrive too.
- The menu comes back when you scroll up, as a slim bar at the top of the screen, and goes away when you scroll down. It works on phones too.
- The page you’re on keeps a line under its name in the menu, and screen readers announce it.
- Moving between pages is softer. The header and side tab hold still while the page underneath fades across. Older browsers change page as before.
- Every underlined link on the site loses its underline on hover. It fades away and fades back, instead of blinking off. The underline is always there the rest of the time, so links are still easy to spot.
- The Facebook and Instagram buttons on the contact page fade between their two colours, at the same speed as the ones in the footer.
- The phone menu fades out when it closes, at the same speed as it fades in, instead of vanishing.
- Frequently asked questions no longer gain an underline on hover, which was the opposite of the links. They darken softly instead, and the open question's bar fades between its colours.
- The Design system page shows the form fields and explains their rounded corners and faint shadow.
- The Facebook and Instagram buttons in the footer no longer grow on hover. They swap colours instead, from white with blue words to blue with white words and a white outline, the opposite of the ones on the contact page.
- The phone menu icon is now three bolder lines, and sits in the middle of the header bar's height instead of slightly too high.
- Fonts are served from the site itself, and only two weights load. The history page adds one small handwriting font (Caveat) for its polaroids.
- Images are WebP and sized for the space they fill; new uploads are saved as WebP.
- Page titles read "History | Fraser Valley Gaels" with no repeated words.
- The home page no longer repeats the 2024 and 2025 titles under the intro. They now appear once, in the blue honours strip.
- The honours strip adds the 2026 Women’s Junior Vancouver Championship, and every title now leads with the year, team and level in big bold type, with the competition name smaller underneath.
- Every title in the honours strip shows its competition’s own logo instead of a generic shield: Vancouver GAA for the Vancouver Championships, Canada GAA for the Canadian Championship, and the West Coast Sevens logo.
- On phones the honours strip’s titles stay on one line that you slide with your finger, so the strip stays short however many titles the club adds. Keyboard users can reach it with Tab and scroll it with the arrow keys.
- The honours strip lies over the top of the trophy photo. Strong club blue behind the titles fades softly into the photo, so the white text still passes WCAG AA contrast and more of the trophies show.
- Each title in the honours strip has a bigger round logo on top with centred text under it: six in one row on desktop, and two rows of three on tablets, where the photo is a little taller. The heading, “Our latest competition wins”, is read out by screen readers but not shown.
- The 50/50 image-and-text sections get back the blue panel from the original site behind each photo, bleeding off the outer edge of the page. On phones the panels are bigger and alternate sides to match desktop: the first and last come in from the left, the middle one from the right.
- On phones and small tablets, where the footer is one column, everything in it is centred.
- On phones the blue header bar fills the top of the screen from edge to edge, with a bigger Shop link on the left, and the social icons and menu button on the right. The crest sits below it, above the page heading. Small tablets have the same bar with the links showing: Shop comes after Contact Us, followed by the social icons.
- Menu links, in the header and the footer, have a line that slides in underneath from the left on hover or keyboard focus, and slides out to the right.
- No orphan words: headings, paragraphs and list items never end with one word alone on the last line, at any screen size. This also covers anything volunteers add later.
- The sponsor boxes are 20% smaller, with a third box that says "This could be you" in big type over a slanted corner, cut at the same angle as the header’s diagonal lines. It is grey like the logos beside it. On hover, club blue sweeps up to fill the box and "Become a sponsor" slides in. The whole box links to become a sponsor.
- The Mission, Vision and Values icons are 20% bigger, and their headings are the same size as the 50/50 headings.
- There's 25px less empty space between the crest and the page heading, and another 20px less on desktop.
- On desktop the header bar runs through the middle of the crest, like the original, instead of the crest hanging below it.
- The pale diagonal lines behind the menu are back on desktop, like the original site: a white V behind the bar and crest, with sand sloping down from each side. Phones keep the plain sand background, as before.
- Every 50/50 photo is now the same size (4:3, cropped to fill), whatever shape is uploaded, with more space between rows.
- The history page is a timeline instead of a slider, so every team is on the page at once. It starts with the first team in 2014 and you scroll forward to the newest, with big blue years down the middle, each year's photos left and right underneath. Each photo looks like a polaroid: a nearly square white frame with a light shadow, and the team's name and story handwritten on the strip at the bottom. All 14 photos and their captions are kept.
- Team photos on the timeline slide up into place as you scroll down, and develop from dark like a real polaroid. Each year slows right down in the middle of the screen in full colour. Keep scrolling and grey sweeps up its photos while the whole year shrinks into the distance, as if the team is walking away, and then the next year arrives. When a year has more photos than fit side by side, the next one lands on top like a pile of photos. Each one opens full screen when you click or tap it, so people can find themselves. All the photos are the same size, cropped in around the team so only empty space is lost. Five wide photos have a little extra sky or grass added so nobody had to be cut out.
- The enlarge button on photos is a club blue circle that darkens on hover, instead of WordPress's small grey square. It's 44px wide, so it's easier to press.
- The history page has a black and white photo collage in club blue, hidden for now so the page goes straight from the thank-you text to the 2014 team. It can be shown again from the editor. When it’s showing, it opens the page, with "History" across it in big letters. The photos run off both edges of the screen, however wide it is. It also shows the years the men’s and women’s teams were founded. Phones get their own taller version. The collage comes together as you scroll: photos slide in, the players rise up, the football rolls in and "History" appears last. Scrolling back up takes it apart again. Anyone who prefers less motion sees the finished collage straight away.
- History photos are re-made from the original uploads at up to 1200px wide, instead of 640px thumbnails.
- The committee page has photo cards again, like the original Cards with Captions component: photo on top, name and role on a blue panel underneath, four across on desktop, three on tablets and two on phones. There's one card per person, so shared roles are separate cards, and someone with two roles has both on one card. Anyone without a photo yet shows the original blank avatar.
- Every section is locked more tightly: volunteers can change words, links and photos, but can't delete or move a section, or add, move or delete the parts inside it, even through WordPress's "Edit pattern" button. They can still add a paragraph to running text, and add or remove titles in the honours strip's list. Admins can unlock a section to change its layout.
- The last four history photos (both 2023 championship teams and the two 2024 winning teams) are now part of the theme, like the other ten. They used to load from the old site, so they would have disappeared when it was deleted.
- The site no longer allows images from the old site's address.
- The launch plan in the README is now a brand new WordPress install, so nothing from the hacked site's database, plugins, theme files or admin accounts comes across.
- The contact page sits on the same pale grey as the other pages, from the header (with its diagonal lines) down to the end of the contact card.
- The contact page opens with the same kind of intro as the home page: the heading, divider and a short welcome under the crest.
- The contact page has a new two-tone section. A short invitation to send a message, the club's email address, the training pitch with a "Get directions" link, and the social links are on club blue. The form sits beside them in a white box on a map of the pitch, or underneath on phones.
- The map behind the contact form is a saved OpenStreetMap picture, so it shows straight away and loads nothing from other sites. It's zoomed out far enough to see how far the pitch is from downtown.
- On phones and tablets, the top of the contact card is cut into a shallow V, at the same angle as the header's diagonal lines.
- On desktop, the contact card's blue panel runs out to the left edge of the screen, like the blue panels behind the home page photos.
- Facebook and Instagram links across the site, both Shop links to the club’s O’Neills page, and the directions and map credit links on the contact page, open in a new tab, so a half-written message isn't lost. Screen readers say so, and text links show an icon for it. The Facebook, Instagram and header Shop buttons don't, because they already have their own icons.
- The contact page has a "Frequently asked questions" section under the form, with six questions that slide open to show the answer while the plus turns into a minus (or open instantly for anyone who has asked their device for less motion). The welcome at the top of the page links straight to it. It's also a ready-made section for other pages, and it works without JavaScript.
- The Facebook and Instagram buttons on the contact card fill white with blue text when you point at them, instead of growing.
- The contact form is shorter and easier to use: name and email are side by side on bigger screens, each label sits inside a rounded pale grey box with a soft inner shadow, the box you're typing in gets a club blue outline, and the button says "Send message".
- If something is missing, the contact form says what to fix in words under that field's box and moves the cursor there. Messages send without leaving the page, so nothing typed is lost if sending fails. It still works with JavaScript turned off.
- The contact page heading is now "Contact the Fraser Valley Gaels team" instead of "Get in touch", so search engines and screen-reader users know whose contact page it is.

### Removed
- The separate "Where we train" map section. The map is now behind the contact form, the directions link is in the contact details, and the training details are in the frequently asked questions.
- The live OpenStreetMap frame, so the site no longer allows frames from openstreetmap.org.
- The text-only committee role cards, replaced by the photo cards.
- The team photo grid and slider on the history page, and the slider’s script, replaced by the timeline.
- jQuery, the two sliders, two copies of the scroll-animation library, the floating menu and its icon font, and the Google Maps plugin from the front end.
