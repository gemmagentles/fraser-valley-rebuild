<?php
/**
 * Title: Get in touch
 * Slug: fvg/contact
 * Categories: fvg-sections
 * Description: The club's contact details on blue, beside the email form on a map of the training pitch.
 * Viewport Width: 1400
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","templateLock":"contentOnly","align":"full","className":"fvg-contact","style":{"spacing":{"padding":{"top":"0","bottom":"var:preset|spacing|60"}}},"backgroundColor":"sand","layout":{"type":"constrained","contentSize":"1160px"},"lock":{"move":true,"remove":true},"allowedBlocks":[],"metadata":{"name":"Get in touch"}} -->
<section class="wp-block-group alignfull fvg-contact has-sand-background-color has-background" style="padding-top:0;padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:group {"className":"fvg-contact__card","layout":{"type":"default"},"lock":{"move":true,"remove":true},"templateLock":"all"} -->
<div class="wp-block-group fvg-contact__card"><!-- wp:group {"className":"fvg-contact__panel","backgroundColor":"blue","textColor":"white","layout":{"type":"default"},"templateLock":"all"} -->
<div class="wp-block-group fvg-contact__panel has-white-color has-blue-background-color has-text-color has-background"><!-- wp:heading {"textColor":"white","lock":{"move":true,"remove":true}} -->
<h2 class="wp-block-heading has-white-color has-text-color">Contact details</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"lock":{"move":true,"remove":true}} -->
<p>Send us a message via the contact form and one of our committee members will get back to you as soon as possible.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"textColor":"white","lock":{"move":true,"remove":true}} -->
<h3 class="wp-block-heading has-white-color has-text-color">Email directly</h3>
<!-- /wp:heading -->

<!-- wp:list {"className":"fvg-contact__details","lock":{"move":true,"remove":true}} -->
<ul class="wp-block-list fvg-contact__details"><!-- wp:list-item {"className":"is-email"} -->
<li class="is-email"><a href="mailto:info@fraservalleygaels.com">info@fraservalleygaels.com</a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:heading {"level":3,"textColor":"white","lock":{"move":true,"remove":true}} -->
<h3 class="wp-block-heading has-white-color has-text-color">Location of training</h3>
<!-- /wp:heading -->

<!-- wp:list {"className":"fvg-contact__details","lock":{"move":true,"remove":true}} -->
<ul class="wp-block-list fvg-contact__details"><!-- wp:list-item {"className":"is-place"} -->
<li class="is-place">Prince of Wales football pitch, Kitsilano, Vancouver<br><a href="https://www.google.com/maps/search/?api=1&amp;query=Prince+of+Wales+Park+Vancouver+BC" target="_blank" rel="noreferrer noopener">Get directions<span class="screen-reader-text"> (opens in a new tab)</span></a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:social-links {"iconColor":"white","iconColorValue":"#FFFFFF","openInNewTab":true,"showLabels":true,"className":"is-style-logos-only fvg-contact__social","lock":{"move":true,"remove":true}} -->
<ul class="wp-block-social-links has-visible-labels has-icon-color is-style-logos-only fvg-contact__social"><!-- wp:social-link {"url":"https://www.facebook.com/FraserValleyG","service":"facebook","label":"Facebook"} /-->

<!-- wp:social-link {"url":"https://www.instagram.com/fraservalleygaels/","service":"instagram","label":"Instagram"} /--></ul>
<!-- /wp:social-links --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"fvg-contact__map","layout":{"type":"default"},"templateLock":"all"} -->
<div class="wp-block-group fvg-contact__map"><!-- wp:shortcode {"lock":{"move":true,"remove":true}} -->
[fvg_contact_form]
<!-- /wp:shortcode -->

<!-- wp:paragraph {"className":"fvg-contact__credit","lock":{"move":true,"remove":true}} -->
<p class="fvg-contact__credit">© <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noreferrer noopener">OpenStreetMap contributors<span class="screen-reader-text"> (opens in a new tab)</span></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
