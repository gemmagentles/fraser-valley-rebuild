<?php
/**
 * Title: Get in touch
 * Slug: fvg/contact
 * Categories: fvg-sections
 * Description: Contact heading and the email form, like the original site.
 * Viewport Width: 1400
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","templateLock":"contentOnly","align":"full","className":"fvg-contact fvg-reveal","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained","contentSize":"660px"},"lock":{"move":true,"remove":true},"allowedBlocks":[],"metadata":{"name":"Get in touch"}} -->
<section class="wp-block-group alignfull fvg-contact fvg-reveal" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:heading {"level":1,"textAlign":"center","textColor":"slate","lock":{"move":true,"remove":true}} -->
<h1 class="wp-block-heading has-text-align-center has-slate-color has-text-color">Get in touch</h1>
<!-- /wp:heading -->

<!-- wp:shortcode {"lock":{"move":true,"remove":true}} -->
[fvg_contact_form]
<!-- /wp:shortcode --></section>
<!-- /wp:group -->
