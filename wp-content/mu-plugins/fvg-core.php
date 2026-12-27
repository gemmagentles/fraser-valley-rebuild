<?php
/**
 * Plugin Name: Fraser Valley Gaels core
 * Description: Speed clean-up, SEO tags and schema, editor guard-rails, and a set-up command. Must-use, so it can't be switched off by accident.
 * Version: 0.1.0
 * Author: Gemma Gentles
 *
 * @package fvg
 */

defined( 'ABSPATH' ) || exit;

/* -------------------------------------------------------------------------
 * 1. Speed: stop loading things the site never uses.
 * ---------------------------------------------------------------------- */
add_action(
	'init',
	function () {
		remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
		remove_action( 'wp_print_styles', 'print_emoji_styles' );
		remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
		remove_action( 'admin_print_styles', 'print_emoji_styles' );
		remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
		remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
		remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
		remove_action( 'wp_head', 'rsd_link' );
		remove_action( 'wp_head', 'wlwmanifest_link' );
		remove_action( 'wp_head', 'wp_generator' );
		remove_action( 'wp_head', 'wp_shortlink_wp_head' );
		remove_action( 'wp_head', 'wp_oembed_add_host_js' );
	}
);

// Dashicons are only needed when the admin bar shows.
add_action(
	'wp_enqueue_scripts',
	function () {
		if ( ! is_user_logged_in() ) {
			wp_dequeue_style( 'dashicons' );
		}
	},
	100
);

// XML-RPC is an old remote-publishing door that bots love. The club doesn't use it.
add_filter( 'xmlrpc_enabled', '__return_false' );

// New uploads are saved as WebP, which is much smaller than JPEG.
add_filter(
	'image_editor_output_format',
	function ( $formats ) {
		$formats['image/jpeg'] = 'image/webp';
		$formats['image/png']  = 'image/webp';
		return $formats;
	}
);

/* -------------------------------------------------------------------------
 * 2. SEO: clean titles, descriptions, social cards and schema.
 *    Stands down if a full SEO plugin is active, so nothing doubles up.
 * ---------------------------------------------------------------------- */
function fvg_seo_plugin_active() {
	return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) || class_exists( 'The_SEO_Framework\Load' );
}

add_action(
	'init',
	function () {
		add_post_type_support( 'page', 'excerpt' );
	}
);

add_filter(
	'document_title_separator',
	function () {
		return '|';
	}
);

add_filter(
	'document_title_parts',
	function ( $parts ) {
		if ( fvg_seo_plugin_active() ) {
			return $parts;
		}
		if ( is_front_page() ) {
			return array( 'title' => 'Fraser Valley Gaels', 'tagline' => 'Gaelic Football Club in Vancouver' );
		}
		$parts['site'] = 'Fraser Valley Gaels';
		unset( $parts['tagline'] );
		return $parts;
	}
);

/**
 * The page's description: its excerpt, else a written default for the core pages.
 */
function fvg_description() {
	$defaults = array(
		'front'      => 'Looking to pick up Gaelic football in Vancouver? Fraser Valley Gaels has men’s and women’s teams, great training and a big social scene. All levels welcome.',
		'history'    => 'Fraser Valley Gaels was founded in 2014, the second Gaelic football club in Vancouver. See our teams and titles from every season.',
		'committee'  => 'Meet the volunteer committee who run Fraser Valley Gaels, a Gaelic football club in Vancouver run by players, for players.',
		'contact-us' => 'Moving to Vancouver or looking to meet people? Contact Fraser Valley Gaels about joining our Gaelic football club. We train in Kitsilano.',
		'design-system' => 'The colours, type, spacing and sections behind the Fraser Valley Gaels website.',
	);
	if ( is_front_page() ) {
		$post = get_queried_object();
		$ex   = $post instanceof WP_Post ? trim( $post->post_excerpt ) : '';
		return $ex ? $ex : $defaults['front'];
	}
	if ( is_singular() ) {
		$post = get_queried_object();
		if ( $post instanceof WP_Post ) {
			if ( trim( $post->post_excerpt ) ) {
				return trim( $post->post_excerpt );
			}
			if ( isset( $defaults[ $post->post_name ] ) ) {
				return $defaults[ $post->post_name ];
			}
			return wp_trim_words( wp_strip_all_tags( strip_shortcodes( $post->post_content ) ), 28, '…' );
		}
	}
	return get_bloginfo( 'description' );
}

function fvg_share_image() {
	if ( is_singular() && has_post_thumbnail() ) {
		$src = wp_get_attachment_image_src( get_post_thumbnail_id(), 'large' );
		if ( $src ) {
			return $src[0];
		}
	}
	return get_theme_file_uri( 'assets/images/team-trophies.webp' );
}

add_action(
	'wp_head',
	function () {
		if ( fvg_seo_plugin_active() ) {
			return;
		}
		$desc  = fvg_description();
		$title = wp_get_document_title();
		$url   = is_singular() ? get_permalink() : home_url( add_query_arg( array() ) );
		$tags  = array(
			array( 'name', 'description', $desc ),
			array( 'property', 'og:type', is_singular( 'post' ) ? 'article' : 'website' ),
			array( 'property', 'og:site_name', 'Fraser Valley Gaels' ),
			array( 'property', 'og:title', $title ),
			array( 'property', 'og:description', $desc ),
			array( 'property', 'og:url', $url ),
			array( 'property', 'og:image', fvg_share_image() ),
			array( 'property', 'og:locale', 'en_CA' ),
			array( 'name', 'twitter:card', 'summary_large_image' ),
		);
		foreach ( $tags as $t ) {
			printf( '<meta %s="%s" content="%s">' . "\n", esc_attr( $t[0] ), esc_attr( $t[1] ), esc_attr( $t[2] ) );
		}

		$org = array(
			'@context'     => 'https://schema.org',
			'@type'        => 'SportsOrganization',
			'@id'          => home_url( '/#club' ),
			'name'         => 'Fraser Valley Gaels Gaelic Football Club',
			'alternateName'=> 'Fraser Valley Gaels',
			'url'          => home_url( '/' ),
			'logo'         => get_theme_file_uri( 'assets/images/crest.png' ),
			'image'        => get_theme_file_uri( 'assets/images/team-trophies.webp' ),
			'sport'        => 'Gaelic football',
			'foundingDate' => '2014',
			'email'        => 'info@fraservalleygaels.com',
			'description'  => fvg_description(),
			'address'      => array(
				'@type'           => 'PostalAddress',
				'addressLocality' => 'Vancouver',
				'addressRegion'   => 'BC',
				'addressCountry'  => 'CA',
			),
			'sameAs'       => array( 'https://www.facebook.com/FraserValleyG', 'https://www.instagram.com/fraservalleygaels/' ),
		);
		echo '<script type="application/ld+json">' . wp_json_encode( $org, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
	},
	5
);

/* -------------------------------------------------------------------------
 * 3. Editor guard-rails: volunteers get the blocks they need and nothing that
 *    can break the design. Admins keep everything.
 * ---------------------------------------------------------------------- */
add_filter(
	'allowed_block_types_all',
	function ( $allowed, $context ) {
		if ( current_user_can( 'manage_options' ) ) {
			return $allowed;
		}
		return array(
			'core/paragraph', 'core/heading', 'core/list', 'core/list-item', 'core/quote',
			'core/image', 'core/gallery', 'core/buttons', 'core/button', 'core/separator',
			'core/embed', 'core/table', 'core/details', 'core/group', 'core/columns', 'core/column',
			'core/pattern', 'core/block', 'core/shortcode', 'wpforms/form-selector',
		);
	},
	10,
	2
);

add_filter(
	'block_editor_settings_all',
	function ( $settings ) {
		if ( ! current_user_can( 'manage_options' ) ) {
			$settings['codeEditingEnabled']       = false; // No raw HTML editing.
			$settings['canLockBlocks']            = false; // Can't unlock a locked section.
			$settings['enableOpenverseMediaCategory'] = false;
			$settings['fontLibraryEnabled']       = false;
		}
		return $settings;
	}
);

// Only the theme's own patterns, so the inserter isn't full of off-brand layouts.
add_filter( 'should_load_remote_block_patterns', '__return_false' );
remove_action( 'enqueue_block_editor_assets', 'wp_enqueue_editor_block_directory_assets' );

/* -------------------------------------------------------------------------
 * 4. Set-up command: `wp fvg seed` builds the four pages from the theme's
 *    page patterns, sets the home page and pretty links. Safe to re-run:
 *    it never overwrites a page that already exists.
 * ---------------------------------------------------------------------- */
/**
 * Expand <!-- wp:pattern {"slug":"…"} /--> references into real blocks.
 *
 * @param string $content Block markup.
 * @param int    $depth   Guard against loops.
 * @return string
 */
function fvg_expand_patterns( $content, $depth = 0 ) {
	if ( $depth > 3 ) {
		return $content;
	}
	return preg_replace_callback(
		'/<!-- wp:pattern \{"slug":"([^"]+)"\} \/-->/',
		function ( $m ) use ( $depth ) {
			$p = WP_Block_Patterns_Registry::get_instance()->get_registered( $m[1] );
			return $p ? fvg_expand_patterns( $p['content'], $depth + 1 ) : '';
		},
		$content
	);
}

/**
 * Build the four core pages from the theme's page patterns.
 *
 * @param callable $log Receives one line of progress at a time.
 */
function fvg_seed_pages( $log ) {
	$pages = array(
		'home'       => array( 'Home', 'fvg/page-home' ),
		'history'    => array( 'History', 'fvg/page-history' ),
		'committee'  => array( 'Committee', 'fvg/page-committee' ),
		'contact-us'    => array( 'Contact Us', 'fvg/page-contact' ),
		'design-system' => array( 'Design system', 'fvg/page-design-system' ),
	);
	$reg = WP_Block_Patterns_Registry::get_instance();
	foreach ( $pages as $slug => $p ) {
		if ( get_page_by_path( $slug ) ) {
			$log( "Skipped {$p[0]}: it already exists." );
			continue;
		}
		$pattern = $reg->get_registered( $p[1] );
		if ( ! $pattern ) {
			$log( "Pattern {$p[1]} not found. Is the Fraser Valley theme active?" );
			continue;
		}
		$id = wp_insert_post(
			array(
				'post_type'     => 'page',
				'post_status'   => 'publish',
				'post_title'    => $p[0],
				'post_name'     => $slug,
				'post_content'  => wp_slash( fvg_expand_patterns( $pattern['content'] ) ),
				'page_template' => 'page-no-title',
			)
		);
		$log( "Created {$p[0]} (#{$id})." );
	}
	$home = get_page_by_path( 'home' );
	if ( $home ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $home->ID );
	}
	update_option( 'blogname', 'Fraser Valley Gaels' );
	update_option( 'blogdescription', 'Gaelic Football Club in Vancouver' );
	update_option( 'permalink_structure', '/%postname%/' );
	flush_rewrite_rules();
}

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	WP_CLI::add_command(
		'fvg seed',
		function () {
			fvg_seed_pages( array( 'WP_CLI', 'log' ) );
			WP_CLI::success( 'Fraser Valley pages are ready.' );
		}
	);
}

/* -------------------------------------------------------------------------
 * 5. Contact page: a light email form and a map of the training pitch.
 *    Replaces WPForms and WP Google Maps on the front end. The form posts to
 *    admin-post.php and emails the club; the map is a lazy-loaded
 *    OpenStreetMap frame, with no map scripts on the page.
 * ---------------------------------------------------------------------- */
/**
 * Where contact messages go. Change with the fvg_contact_to filter.
 *
 * @return string
 */
function fvg_contact_to() {
	return apply_filters( 'fvg_contact_to', 'info@fraservalleygaels.com' );
}

add_shortcode(
	'fvg_contact_form',
	function () {
		$sent   = isset( $_GET['fvg-sent'] ) ? sanitize_key( wp_unslash( $_GET['fvg-sent'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$notice = '';
		if ( 'yes' === $sent ) {
			$notice = '<p id="fvg-form-notice" class="fvg-form__notice" role="status" tabindex="-1">' . esc_html__( 'Thanks, your message is on its way. Someone from the committee will get back to you.', 'fvg' ) . '</p>';
		} elseif ( 'no' === $sent ) {
			$notice = '<p id="fvg-form-notice" class="fvg-form__notice is-error" role="alert" tabindex="-1">' . sprintf(
				/* translators: %s: club email address */
				esc_html__( 'Sorry, that didn’t send. Please check every field is filled in, or email us at %s.', 'fvg' ),
				'<a href="mailto:' . esc_attr( fvg_contact_to() ) . '">' . esc_html( fvg_contact_to() ) . '</a>'
			) . '</p>';
		}
		add_action( 'wp_footer', 'fvg_contact_form_script' );
		ob_start();
		?>
		<form class="fvg-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<?php echo $notice; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<p class="fvg-form__field">
				<label for="fvg-name"><?php esc_html_e( 'Name', 'fvg' ); ?></label>
				<input id="fvg-name" name="fvg_name" type="text" autocomplete="name" required maxlength="120">
			</p>
			<p class="fvg-form__field">
				<label for="fvg-email"><?php esc_html_e( 'Email', 'fvg' ); ?></label>
				<input id="fvg-email" name="fvg_email" type="email" autocomplete="email" required maxlength="200">
			</p>
			<p class="fvg-form__field">
				<label for="fvg-message"><?php esc_html_e( 'Your message', 'fvg' ); ?></label>
				<textarea id="fvg-message" name="fvg_message" rows="8" required maxlength="5000"></textarea>
			</p>
			<p class="fvg-form__hp" aria-hidden="true">
				<label for="fvg-website">Leave this empty</label>
				<input id="fvg-website" name="fvg_website" type="text" tabindex="-1" autocomplete="off">
			</p>
			<input type="hidden" name="action" value="fvg_contact">
			<input type="hidden" name="fvg_back" value="<?php echo esc_url( get_permalink() ); ?>">
			<?php wp_nonce_field( 'fvg_contact', 'fvg_nonce' ); ?>
			<button type="submit" class="wp-element-button"><?php esc_html_e( 'Send message', 'fvg' ); ?></button>
			<p class="fvg-form__hint"><?php esc_html_e( 'All fields are required.', 'fvg' ); ?></p>
		</form>
		<?php
		return ob_get_clean();
	}
);

/**
 * Friendlier contact form: a message in each field that needs fixing, and
 * sending without leaving the page, so nothing typed is lost if it fails.
 * Without JavaScript the browser's own checks and a normal submit still work.
 */
function fvg_contact_form_script() {
	$text = array(
		'fvg_name'    => __( 'Enter your name.', 'fvg' ),
		'fvg_email'   => __( 'Enter your email address, like name@example.com.', 'fvg' ),
		'fvg_message' => __( 'Write your message.', 'fvg' ),
		'sending'     => __( 'Sending…', 'fvg' ),
		'failed'      => sprintf(
			/* translators: %s: club email address */
			__( 'Sorry, that didn’t send. Your message is still here, so please try again, or email us at %s.', 'fvg' ),
			fvg_contact_to()
		),
	);
	$js = <<<'JS'
( function ( text ) {
	const form = document.querySelector( '.fvg-form' );
	if ( ! form ) { return; }
	const fields = [ ...form.querySelectorAll( '[required]' ) ];
	const button = form.querySelector( 'button[type="submit"]' );
	const label = button.textContent;
	form.noValidate = true;

	const check = ( field ) => {
		const ok = field.value.trim() !== '' && field.validity.valid;
		let error = document.getElementById( field.id + '-error' );
		if ( ok && error ) {
			error.remove();
			field.removeAttribute( 'aria-invalid' );
			field.removeAttribute( 'aria-describedby' );
		} else if ( ! ok && ! error ) {
			error = document.createElement( 'span' );
			error.id = field.id + '-error';
			error.className = 'fvg-form__error';
			error.textContent = text[ field.name ];
			field.before( error );
			field.setAttribute( 'aria-invalid', 'true' );
			field.setAttribute( 'aria-describedby', error.id );
		}
		return ok;
	};
	const notify = ( message, isError ) => {
		form.querySelector( '.fvg-form__notice' )?.remove();
		const notice = document.createElement( 'p' );
		notice.id = 'fvg-form-notice';
		notice.className = 'fvg-form__notice' + ( isError ? ' is-error' : '' );
		notice.tabIndex = -1;
		notice.textContent = message;
		form.prepend( notice );
		notice.focus();
	};

	// Once a field has an error, clear it as soon as it's fixed.
	fields.forEach( ( field ) => field.addEventListener( 'input', () => {
		if ( field.hasAttribute( 'aria-invalid' ) ) { check( field ); }
	} ) );

	form.addEventListener( 'submit', async ( event ) => {
		event.preventDefault();
		if ( button.getAttribute( 'aria-disabled' ) === 'true' ) { return; }
		const wrong = fields.filter( ( field ) => ! check( field ) );
		if ( wrong.length ) { wrong[ 0 ].focus(); return; }
		button.setAttribute( 'aria-disabled', 'true' );
		button.textContent = text.sending;
		let page = null;
		try {
			const reply = await fetch( form.getAttribute( 'action' ), { method: 'POST', body: new FormData( form ) } );
			if ( new URL( reply.url ).searchParams.get( 'fvg-sent' ) === 'yes' ) {
				page = new DOMParser().parseFromString( await reply.text(), 'text/html' );
			}
		} catch ( e ) {} // Offline or blocked: the failed message below covers it.
		button.removeAttribute( 'aria-disabled' );
		button.textContent = label;
		const thanks = page?.querySelector( '.fvg-form__notice' )?.textContent;
		if ( thanks ) { form.reset(); }
		notify( thanks || text.failed, ! thanks );
	} );
} )
JS;
	wp_print_inline_script_tag( $js . '( ' . wp_json_encode( $text ) . ' );' );
}

/**
 * Send a contact message, then go back to the page with a thank-you or an error.
 */
function fvg_handle_contact() {
	$back = isset( $_POST['fvg_back'] ) ? esc_url_raw( wp_unslash( $_POST['fvg_back'] ) ) : home_url( '/contact-us/' );
	$back = wp_validate_redirect( $back, home_url( '/contact-us/' ) );
	$ok   = false;
	if ( isset( $_POST['fvg_nonce'] ) && wp_verify_nonce( sanitize_key( wp_unslash( $_POST['fvg_nonce'] ) ), 'fvg_contact' ) ) {
		$name  = sanitize_text_field( wp_unslash( $_POST['fvg_name'] ?? '' ) );
		$email = sanitize_email( wp_unslash( $_POST['fvg_email'] ?? '' ) );
		$msg   = sanitize_textarea_field( wp_unslash( $_POST['fvg_message'] ?? '' ) );
		$trap  = sanitize_text_field( wp_unslash( $_POST['fvg_website'] ?? '' ) );
		if ( '' !== $trap ) {
			$ok = true; // A bot filled the hidden field: pretend it worked, send nothing.
		} elseif ( $name && is_email( $email ) && $msg ) {
			$ok = wp_mail(
				fvg_contact_to(),
				sprintf( 'Website message from %s', $name ),
				"Name: {$name}\nEmail: {$email}\n\n{$msg}\n",
				array( 'Reply-To: ' . $name . ' <' . $email . '>' )
			);
		}
	}
	wp_safe_redirect( add_query_arg( 'fvg-sent', $ok ? 'yes' : 'no', $back ) . '#fvg-form-notice' );
	exit;
}
add_action( 'admin_post_nopriv_fvg_contact', 'fvg_handle_contact' );
add_action( 'admin_post_fvg_contact', 'fvg_handle_contact' );

/**
 * Keep the live map hidden over its picture until it has had time to draw.
 */
function fvg_map_script() {
	$js = <<<'JS'
document.querySelectorAll( '.fvg-map__live iframe' ).forEach( ( map ) => {
	map.classList.add( 'is-loading' );
	map.addEventListener( 'load', () => setTimeout( () => map.classList.remove( 'is-loading' ), 1500 ), { once: true } );
} );
JS;
	wp_print_inline_script_tag( $js );
}

add_shortcode(
	'fvg_map',
	function () {
		$lat = 49.2431792;
		$lng = -123.159205;
		// On wide screens the white card covers the middle of the map, so that
		// map is centred further west to put the pin in the open space beside the
		// card. CSS shows one map at a time, and the hidden one never loads.
		$maps = array(
			'narrow' => 0,
			'wide'   => 0.019,
		);
		$html = '';
		foreach ( $maps as $name => $west ) {
			$src   = sprintf(
				'https://www.openstreetmap.org/export/embed.html?bbox=%1$F%%2C%2$F%%2C%3$F%%2C%4$F&layer=mapnik&marker=%5$F%%2C%6$F',
				$lng - $west - 0.03,
				$lat - 0.012,
				$lng - $west + 0.03,
				$lat + 0.012,
				$lat,
				$lng
			);
			$html .= sprintf(
				'<iframe class="fvg-map__%s" src="%s" title="%s" loading="lazy" referrerpolicy="no-referrer"></iframe>',
				esc_attr( $name ),
				esc_url( $src ),
				esc_attr__( 'Map of the Prince of Wales football pitch in Kitsilano, Vancouver', 'fvg' )
			);
		}
		// A saved picture of the same map shows straight away. The live map takes a
		// few seconds to arrive from OpenStreetMap, then fades in over the top.
		$picture = '<picture class="fvg-map__picture">';
		foreach ( array( 'phone' => 474, 'tablet' => 899 ) as $name => $max ) {
			$picture .= sprintf( '<source media="(max-width: %dpx)" srcset="%s">', $max, esc_url( get_theme_file_uri( "assets/images/training-map-{$name}.webp" ) ) );
		}
		$picture .= sprintf( '<img src="%s" alt="" decoding="async"></picture>', esc_url( get_theme_file_uri( 'assets/images/training-map-wide.webp' ) ) );
		$picture .= '<span class="fvg-map__credit">© OpenStreetMap contributors</span>';

		add_action( 'wp_footer', 'fvg_map_script' );
		return '<div class="fvg-map__frame"><div class="fvg-map__live">' . $picture . $html . '</div></div>';
	}
);

/* -------------------------------------------------------------------------
 * 6. Security rules (keep these on; see CLAUDE.md).
 *    - No code editing from the dashboard: the Theme File Editor and Plugin
 *      File Editor are removed, so a stolen admin login can't add code there.
 *      Code changes go through GitHub. Plugin updates still work.
 *    - Plugins and translations update themselves, so known holes get closed
 *      quickly. WordPress already installs its own security releases.
 * ---------------------------------------------------------------------- */
if ( ! defined( 'DISALLOW_FILE_EDIT' ) ) {
	define( 'DISALLOW_FILE_EDIT', true );
}
add_filter( 'auto_update_plugin', '__return_true' );
add_filter( 'auto_update_translation', '__return_true' );
add_filter( 'allow_minor_auto_core_updates', '__return_true' );

/*
 * - Only trusted scripts run on the public site (Content Security Policy).
 *   Every script WordPress prints gets a one-time nonce; a script without it,
 *   such as one injected into a page or a database field, is blocked, and so
 *   is any script from a site not listed below. To use a new outside service
 *   (a booking widget, a video host), add its address to fvg_csp_sources().
 *   The dashboard and editor are left alone so editing keeps working.
 */

/**
 * The nonce for this page load.
 *
 * @return string
 */
function fvg_csp_nonce() {
	static $nonce = null;
	if ( null === $nonce ) {
		$nonce = base64_encode( random_bytes( 18 ) ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_encode
	}
	return $nonce;
}

/**
 * Outside addresses the site may load from, by type. Filterable with fvg_csp_sources.
 *
 * @return array<string, string[]>
 */
function fvg_csp_sources() {
	return apply_filters(
		'fvg_csp_sources',
		array(
			// Google Analytics.
			'script'  => array( 'https://www.googletagmanager.com', 'https://www.google-analytics.com' ),
			'connect' => array( 'https://*.google-analytics.com', 'https://*.analytics.google.com', 'https://*.googletagmanager.com' ),
			// Gravatar, analytics pixels.
			'img'     => array( '*.gravatar.com', 'https://*.google-analytics.com', 'https://*.googletagmanager.com' ),
			// The training map, and video embeds volunteers can add.
			'frame'   => array( 'https://www.openstreetmap.org', 'https://www.youtube.com', 'https://www.youtube-nocookie.com', 'https://player.vimeo.com' ),
		)
	);
}

/**
 * Whether this request gets the policy: public pages only.
 *
 * @return bool
 */
function fvg_csp_applies() {
	return ! is_admin() && ! wp_doing_ajax() && ! wp_is_json_request() && ! ( defined( 'REST_REQUEST' ) && REST_REQUEST ) && ! is_customize_preview() && ! isset( $_GET['preview'] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
}

$fvg_add_nonce = function ( $attributes ) {
	if ( fvg_csp_applies() ) {
		$attributes['nonce'] = fvg_csp_nonce();
	}
	return $attributes;
};
add_filter( 'wp_script_attributes', $fvg_add_nonce );
add_filter( 'wp_inline_script_attributes', $fvg_add_nonce );

add_action(
	'send_headers',
	function () {
		if ( ! fvg_csp_applies() || headers_sent() ) {
			return;
		}
		$src = fvg_csp_sources();
		$csp = array(
			"default-src 'self'",
			"script-src 'self' 'nonce-" . fvg_csp_nonce() . "' " . implode( ' ', $src['script'] ),
			"style-src 'self' 'unsafe-inline'",
			"img-src 'self' data: " . implode( ' ', $src['img'] ),
			"font-src 'self' data:",
			"connect-src 'self' " . implode( ' ', $src['connect'] ),
			'frame-src ' . implode( ' ', $src['frame'] ),
			"form-action 'self'",
			"frame-ancestors 'self'",
			"base-uri 'self'",
			"object-src 'none'",
		);
		if ( is_ssl() ) {
			$csp[] = 'upgrade-insecure-requests';
		}
		header( 'Content-Security-Policy: ' . implode( '; ', $csp ) );
		header( 'X-Content-Type-Options: nosniff' );
		header( 'X-Frame-Options: SAMEORIGIN' );
		header( 'Referrer-Policy: strict-origin-when-cross-origin' );
		header( 'Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=()' );
	}
);
