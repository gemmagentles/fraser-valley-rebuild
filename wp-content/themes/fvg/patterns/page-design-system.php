<?php
/**
 * Title: Design system page
 * Slug: fvg/page-design-system
 * Categories: fvg-pages
 * Description: Colours, type, spacing, buttons and sections of the club site, on one page.
 * Block Types: core/post-content
 * Post Types: page
 * Template Types: page
 * Viewport Width: 1400
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","templateLock":"contentOnly","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}}},"backgroundColor":"sand","layout":{"type":"constrained"},"lock":{"move":true,"remove":true},"allowedBlocks":["core/paragraph"]} -->
<section class="wp-block-group alignfull has-sand-background-color has-background" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)"><!-- wp:heading {"level":1,"textAlign":"center","lock":{"move":true,"remove":true}} -->
<h1 class="wp-block-heading has-text-align-center">Design system</h1>
<!-- /wp:heading -->

<!-- wp:separator {"className":"fvg-divider","lock":{"move":true,"remove":true}} -->
<hr class="wp-block-separator has-alpha-channel-opacity fvg-divider"/>
<!-- /wp:separator -->

<!-- wp:paragraph {"align":"center","lock":{"move":true,"remove":true}} -->
<p class="has-text-align-center">The colours, type, spacing and building blocks behind fraservalleygaels.com. Use this page to check a new section looks like the rest of the club’s site. Every text colour pair here meets WCAG 2.2 AA.</p>
<!-- /wp:paragraph --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","templateLock":"contentOnly","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|40"}}},"layout":{"type":"constrained","contentSize":"1160px"},"lock":{"move":true,"remove":true},"allowedBlocks":["core/paragraph"]} -->
<section class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--40)"><!-- wp:paragraph {"className":"fvg-eyebrow","lock":{"move":true,"remove":true}} -->
<p class="fvg-eyebrow">Foundations</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textColor":"slate","lock":{"move":true,"remove":true}} -->
<h2 class="wp-block-heading has-slate-color has-text-color">Colour</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"lock":{"move":true,"remove":true}} -->
<p>Club blue is the club. Sand is the quiet second ground. There is one light theme and no dark mode.</p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"fvg-swatches","lock":{"move":true,"remove":true}} -->
<ul class="wp-block-list fvg-swatches"><!-- wp:list-item {"className":"fvg-swatch is-blue"} -->
<li class="fvg-swatch is-blue"><strong>Club blue</strong><code>#094D8B</code> <span>Headings, links, buttons, header bar, honours strip. 8.6:1 on white, 7.9:1 on sand.</span></li>
<!-- /wp:list-item -->

<!-- wp:list-item {"className":"fvg-swatch is-blue-dark"} -->
<li class="fvg-swatch is-blue-dark"><strong>Deep blue</strong><code>#06345E</code> <span>Button hover. White text on it is 12.6:1. Never use as text on club blue (1.5:1).</span></li>
<!-- /wp:list-item -->

<!-- wp:list-item {"className":"fvg-swatch is-sand"} -->
<li class="fvg-swatch is-sand"><strong>Sand</strong><code>#F6F5F2</code> <span>The quiet second background: intros, header band and sponsor sections.</span></li>
<!-- /wp:list-item -->

<!-- wp:list-item {"className":"fvg-swatch is-white"} -->
<li class="fvg-swatch is-white"><strong>White</strong><code>#FFFFFF</code> <span>Main background, and text on blue and night.</span></li>
<!-- /wp:list-item -->

<!-- wp:list-item {"className":"fvg-swatch is-ink"} -->
<li class="fvg-swatch is-ink"><strong>Ink</strong><code>#29292B</code> <span>Body text. 14.5:1 on white, 13.3:1 on sand.</span></li>
<!-- /wp:list-item -->

<!-- wp:list-item {"className":"fvg-swatch is-slate"} -->
<li class="fvg-swatch is-slate"><strong>Slate</strong><code>#4A4A50</code> <span>Story headings and captions. 8.8:1 on white, 8.1:1 on sand.</span></li>
<!-- /wp:list-item -->

<!-- wp:list-item {"className":"fvg-swatch is-rule"} -->
<li class="fvg-swatch is-rule"><strong>Rule grey</strong><code>#CACACA</code> <span>Decorative lines only, such as sponsor tile borders. 1.6:1 on white, so never for text or form borders.</span></li>
<!-- /wp:list-item -->

<!-- wp:list-item {"className":"fvg-swatch is-night"} -->
<li class="fvg-swatch is-night"><strong>Night</strong><code>#040707</code> <span>Copyright bar only. White text on it is 20.2:1.</span></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","templateLock":"contentOnly","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"}}},"layout":{"type":"constrained","contentSize":"1160px"},"lock":{"move":true,"remove":true},"allowedBlocks":["core/paragraph"]} -->
<section class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40)"><!-- wp:paragraph {"className":"fvg-eyebrow","lock":{"move":true,"remove":true}} -->
<p class="fvg-eyebrow">Foundations</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textColor":"slate","lock":{"move":true,"remove":true}} -->
<h2 class="wp-block-heading has-slate-color has-text-color">Type</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"lock":{"move":true,"remove":true}} -->
<p>One family, Roboto Condensed, served from the site in two weights: regular and bold. Headings are bold and blue. Labels are uppercase and tracked wide.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"fvg-eyebrow","lock":{"move":true,"remove":true}} -->
<p class="fvg-eyebrow">Page heading</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"fvg-type-sample","fontSize":"xx-large","lock":{"move":true,"remove":true}} -->
<p class="fvg-type-sample has-xx-large-font-size">The people of the Valley</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"fvg-eyebrow","lock":{"move":true,"remove":true}} -->
<p class="fvg-eyebrow">Section heading</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"fvg-type-sample","fontSize":"x-large","lock":{"move":true,"remove":true}} -->
<p class="fvg-type-sample has-x-large-font-size">Our sponsors</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"fvg-eyebrow","lock":{"move":true,"remove":true}} -->
<p class="fvg-eyebrow">Large</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"fvg-type-sample","fontSize":"large","lock":{"move":true,"remove":true}} -->
<p class="fvg-type-sample has-large-font-size">Mission</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"fvg-eyebrow","lock":{"move":true,"remove":true}} -->
<p class="fvg-eyebrow">Body</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"fvg-type-sample","fontSize":"medium","lock":{"move":true,"remove":true}} -->
<p class="fvg-type-sample has-medium-font-size">We are more than a football team, we are a community.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"fvg-eyebrow","lock":{"move":true,"remove":true}} -->
<p class="fvg-eyebrow">Small</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"fvg-type-sample","fontSize":"small","lock":{"move":true,"remove":true}} -->
<p class="fvg-type-sample has-small-font-size">Training is typically based in Kitsilano.</p>
<!-- /wp:paragraph --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","templateLock":"contentOnly","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"}}},"layout":{"type":"constrained","contentSize":"1160px"},"lock":{"move":true,"remove":true},"allowedBlocks":["core/paragraph"]} -->
<section class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40)"><!-- wp:paragraph {"className":"fvg-eyebrow","lock":{"move":true,"remove":true}} -->
<p class="fvg-eyebrow">Foundations</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textColor":"slate","lock":{"move":true,"remove":true}} -->
<h2 class="wp-block-heading has-slate-color has-text-color">Spacing and shape</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"lock":{"move":true,"remove":true}} -->
<p>Spacing grows with the screen. Photos and panels have square corners. Anything you press, plus the header bar and logo badges, is a pill. Form fields are the one exception: 12px corners and a faint inner shadow. Nothing else has a shadow, and there are no gradients.</p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"fvg-spaces","lock":{"move":true,"remove":true}} -->
<ul class="wp-block-list fvg-spaces"><!-- wp:list-item {"className":"fvg-space"} -->
<li class="fvg-space"><strong>XS</strong>0.5rem</li>
<!-- /wp:list-item -->

<!-- wp:list-item {"className":"fvg-space"} -->
<li class="fvg-space"><strong>S</strong>1rem</li>
<!-- /wp:list-item -->

<!-- wp:list-item {"className":"fvg-space"} -->
<li class="fvg-space"><strong>M</strong>1.5–2rem</li>
<!-- /wp:list-item -->

<!-- wp:list-item {"className":"fvg-space"} -->
<li class="fvg-space"><strong>L</strong>2–3.75rem</li>
<!-- /wp:list-item -->

<!-- wp:list-item {"className":"fvg-space"} -->
<li class="fvg-space"><strong>XL</strong>3–6.25rem</li>
<!-- /wp:list-item -->

<!-- wp:list-item {"className":"fvg-space"} -->
<li class="fvg-space"><strong>XXL</strong>4–7.5rem</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","templateLock":"contentOnly","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"}}},"layout":{"type":"constrained","contentSize":"1160px"},"lock":{"move":true,"remove":true},"allowedBlocks":["core/paragraph"]} -->
<section class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40)"><!-- wp:paragraph {"className":"fvg-eyebrow","lock":{"move":true,"remove":true}} -->
<p class="fvg-eyebrow">Foundations</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textColor":"slate","lock":{"move":true,"remove":true}} -->
<h2 class="wp-block-heading has-slate-color has-text-color">Motion</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"lock":{"move":true,"remove":true}} -->
<p>Photos follow your scroll, words arrive once and stay, and the menu comes back when you scroll up. Nothing bounces, loops or flashes.</p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"fvg-roles","lock":{"move":true,"remove":true}} -->
<ul class="wp-block-list fvg-roles"><!-- wp:list-item -->
<li><strong>Quick, 0.2 seconds</strong>Hovers and buttons.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>Medium, 0.3 seconds</strong>Menus, questions, moving between pages, and hovers that slide or fill.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>Slow, 0.6 seconds</strong>Words and groups arriving. Things side by side start 0.07 seconds apart.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>With the scroll</strong>Photos, the history collage and the line down the timeline move only when you do.</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","templateLock":"contentOnly","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}}},"backgroundColor":"sand","layout":{"type":"constrained","contentSize":"1160px"},"lock":{"move":true,"remove":true},"allowedBlocks":["core/paragraph"]} -->
<section class="wp-block-group alignfull has-sand-background-color has-background" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)"><!-- wp:paragraph {"className":"fvg-eyebrow","lock":{"move":true,"remove":true}} -->
<p class="fvg-eyebrow">Components</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textColor":"slate","lock":{"move":true,"remove":true}} -->
<h2 class="wp-block-heading has-slate-color has-text-color">Buttons, labels and dividers</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"lock":{"move":true,"remove":true}} -->
<p>Buttons are short and start with a verb. The eyebrow label sits above a heading, and the short blue divider sits under a page heading.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"left"},"lock":{"move":true,"remove":true}} -->
<div class="wp-block-buttons"><!-- wp:button {"lock":{"move":true,"remove":true}} -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/contact-us/">Join the team</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:paragraph {"className":"fvg-eyebrow","lock":{"move":true,"remove":true}} -->
<p class="fvg-eyebrow">Eyebrow label</p>
<!-- /wp:paragraph -->

<!-- wp:separator {"className":"fvg-divider","lock":{"move":true,"remove":true}} -->
<hr class="wp-block-separator has-alpha-channel-opacity fvg-divider"/>
<!-- /wp:separator -->

<!-- wp:paragraph {"lock":{"move":true,"remove":true}} -->
<p>Focus: every link, button and field shows a 3px blue outline (white on blue or night backgrounds) when you move to it with the keyboard.</p>
<!-- /wp:paragraph --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","templateLock":"contentOnly","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|40"}}},"layout":{"type":"constrained","contentSize":"1160px"},"lock":{"move":true,"remove":true},"allowedBlocks":["core/paragraph"]} -->
<section class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--40)"><!-- wp:paragraph {"className":"fvg-eyebrow","lock":{"move":true,"remove":true}} -->
<p class="fvg-eyebrow">Components</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textColor":"slate","lock":{"move":true,"remove":true}} -->
<h2 class="wp-block-heading has-slate-color has-text-color">Form fields</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"lock":{"move":true,"remove":true}} -->
<p>The contact form’s fields, always on white. Each is a sand box with 12px corners, a faint inner shadow and a grey line along the top that keeps it 3:1 against the sand. The label sits inside the box in bold club blue, and what you type is Arial so it’s easy to read.</p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"fvg-field-samples","lock":{"move":true,"remove":true}} -->
<ul class="wp-block-list fvg-field-samples"><!-- wp:list-item {"className":"fvg-form__field"} -->
<li class="fvg-form__field"><strong>Resting</strong>Sand box, grey top line</li>
<!-- /wp:list-item -->

<!-- wp:list-item {"className":"fvg-form__field is-focus"} -->
<li class="fvg-form__field is-focus"><strong>Typing</strong>2px club blue outline</li>
<!-- /wp:list-item -->

<!-- wp:list-item {"className":"fvg-form__field is-error"} -->
<li class="fvg-form__field is-error"><strong>Needs fixing</strong>2px red line, with a message underneath</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","templateLock":"contentOnly","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|40"}}},"layout":{"type":"constrained","contentSize":"1160px"},"lock":{"move":true,"remove":true},"allowedBlocks":["core/paragraph"]} -->
<section class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--40)"><!-- wp:paragraph {"className":"fvg-eyebrow","lock":{"move":true,"remove":true}} -->
<p class="fvg-eyebrow">Building blocks</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textColor":"slate","lock":{"move":true,"remove":true}} -->
<h2 class="wp-block-heading has-slate-color has-text-color">Sections</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"lock":{"move":true,"remove":true}} -->
<p>Every page is built from these locked sections. In the editor, find them under Patterns, Fraser Valley sections. Words and photos can change; the layout can’t break.</p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"fvg-roles","lock":{"move":true,"remove":true}} -->
<ul class="wp-block-list fvg-roles"><!-- wp:list-item -->
<li><strong>Page intro with headline</strong>Big heading, short blue divider and centred text on sand.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>Honours strip</strong>A row of titles, each with its competition’s round logo above the year, team and level. Over a photo, the club blue behind them fades into it.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>Full-width banner photo</strong>Edge-to-edge photo that settles in with a slight zoom.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>Mission, vision and values</strong>Three sand cards with an icon each. Any icon uploaded is trimmed and sized to match the others.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>Photo and text rows (50/50)</strong>4:3 photo on a blue panel that bleeds off the page edge, beside an eyebrow, heading and text.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>Our sponsors</strong>Grey logos on white tiles that turn to colour on hover, and a “This could be you” box that fills with club blue on hover and links to becoming a sponsor.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>History collage</strong>Black and white photos of club members with club blue accents, running off both edges of the screen, behind big sand lettering.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>Team timeline</strong>Every team photo on a centre line, oldest first. Big blue years in the middle, with that year’s photos left and right below. Each photo is a white polaroid with the team’s name handwritten (Caveat) on the bottom strip. That font is only for the polaroids. Each year slows down in the middle of the screen: its photos start in colour, then grey sweeps up them as you scroll and the year shrinks into the distance, like the team walking away, and the next year arrives.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>Share a memory</strong>The crest at the end of the timeline, and a button to send the club old photos.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>Committee photo cards</strong>One card per person: photo on top, name and role on a blue panel underneath. Four across on desktop, two on phones.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>Get in touch</strong>The contact details on blue, beside a short email form in a white box on a map of the training pitch.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>Frequently asked questions</strong>Sand bars that open to show the answer. The open question turns club blue.</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","templateLock":"contentOnly","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained","contentSize":"1160px"},"lock":{"move":true,"remove":true},"allowedBlocks":["core/paragraph"]} -->
<section class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:paragraph {"className":"fvg-eyebrow","lock":{"move":true,"remove":true}} -->
<p class="fvg-eyebrow">Writing</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textColor":"slate","lock":{"move":true,"remove":true}} -->
<h2 class="wp-block-heading has-slate-color has-text-color">Voice and accessibility</h2>
<!-- /wp:heading -->

<!-- wp:list {"lock":{"move":true,"remove":true}} -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li>Friendly, direct, community first. Always say both teams: women’s and men’s.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Sentence case for headings. Curly apostrophes, and the middle dot · as a separator.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>No exclamation marks, emoji or hype words.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Every photo gets alt text that says what is in it.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Text meets WCAG 2.2 AA: at least 4.5:1, or 3:1 for large text. Form borders and other controls are at least 3:1.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Motion is gentle, and switches off for anyone who prefers less motion.</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></section>
<!-- /wp:group -->
