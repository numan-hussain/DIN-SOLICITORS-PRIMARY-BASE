<?php
/**
 * Din Solicitors theme functions.
 *
 * @package Din_Solicitors
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // No direct access.
}

if ( ! defined( 'DINSOLICITORS_VERSION' ) ) {
	define( 'DINSOLICITORS_VERSION', '1.0.0' );
}

/**
 * Google Tag Manager container ID.
 *
 * Leave EMPTY to keep tracking off. Setting a valid container ID switches on BOTH
 * GTM and our custom consent layer together (inc/din-consent.php): Consent Mode v2
 * defaults to denied, the cookie banner appears, and tags fire only once the
 * visitor opts in. While empty, no GTM/analytics/pixel code and no banner are
 * output at all, so this file is safe to deploy now. Set your real container
 * (e.g. 'GTM-ABC1234') and redeploy to go live.
 *
 * GA4, Google Ads, Meta Pixel, TikTok Pixel and Microsoft Clarity are all
 * configured INSIDE GTM. Non-Google tags should be gated in GTM on the
 * `din_consent_update` dataLayer event (consent_analytics / consent_marketing).
 */
if ( ! defined( 'DINSOLICITORS_GTM_ID' ) ) {
	define( 'DINSOLICITORS_GTM_ID', 'GTM-WXV3J969' );
}

// Custom cookie consent + Google Consent Mode v2 (replaces the Complianz plugin).
require_once get_template_directory() . '/inc/din-consent.php';

// Front-end security hardening (headers + user-enumeration blocking).
require_once get_template_directory() . '/inc/din-security.php';

// Newsletter signup with Brevo double opt-in (footer "Stay informed" box).
require_once get_template_directory() . '/inc/din-newsletter.php';

// Paid campaign landing pages (/campaign/...): config + template routing + noindex.
require_once get_template_directory() . '/inc/din-campaigns.php';

// Meta instant-form lead webhook (/wp-json/din/v1/meta-lead) → Leadstack. Inert
// until the DIN_META_* secrets are defined in wp-config.php.
require_once get_template_directory() . '/inc/din-meta-leads.php';

// Weekly content digest (new articles + case studies) → Brevo campaign.
require_once get_template_directory() . '/inc/din-content-digest.php';

// Compensation calculator configs (drive template-parts/comp-calculator.php).
require_once get_template_directory() . '/inc/din-comp-calculators.php';

// Context-aware WhatsApp enquiry widget (pre-filled message per service).
require_once get_template_directory() . '/inc/din-whatsapp.php';

// Housing-disrepair landlord-type landing pages (council / HA / private).
require_once get_template_directory() . '/inc/din-housing-landlord-pages.php';

// Local "Solicitors in [City]" pages + Areas We Cover hub (19 Dec 2026).
require_once get_template_directory() . '/inc/din-location-pages.php';

/**
 * Pick a Font Awesome 6 (free, solid) icon for a service by its title.
 * Used for related-service cards (template-parts/service-claim) and elsewhere.
 */
if ( ! function_exists( 'dinsolicitors_service_icon' ) ) {
	function dinsolicitors_service_icon( $title ) {
		$t   = strtolower( (string) $title );
		$map = array(
			'car' => 'fa-car', 'motorbike' => 'fa-motorcycle', 'motorcycle' => 'fa-motorcycle', 'cyclist' => 'fa-bicycle', 'cycle' => 'fa-bicycle', 'bicycle' => 'fa-bicycle', 'pedestrian' => 'fa-person-walking', 'e-scooter' => 'fa-bolt', 'scooter' => 'fa-bolt', 'train' => 'fa-train', 'rail' => 'fa-train', 'bus' => 'fa-bus', 'coach' => 'fa-bus', 'boat' => 'fa-ship', 'ferry' => 'fa-ship', 'ship' => 'fa-ship',
			'slip' => 'fa-person-falling', 'trip' => 'fa-person-falling', 'fall' => 'fa-person-falling', 'supermarket' => 'fa-cart-shopping', 'shopping' => 'fa-bag-shopping', 'holiday' => 'fa-umbrella-beach', 'stair' => 'fa-stairs', 'council' => 'fa-building-columns', 'pavement' => 'fa-road', 'private property' => 'fa-house-chimney',
			'warehouse' => 'fa-warehouse', 'factory' => 'fa-industry', 'machinery' => 'fa-gears', 'manual handling' => 'fa-hand-holding-hand', 'office' => 'fa-briefcase', 'needle' => 'fa-syringe', 'delivery' => 'fa-truck', 'construction' => 'fa-helmet-safety',
			'physical abuse' => 'fa-hand-fist', 'mental' => 'fa-brain', 'scarring' => 'fa-bandage', 'broken bone' => 'fa-bone', 'hit and run' => 'fa-car-burst', 'loss of earnings' => 'fa-sack-dollar',
			'dog' => 'fa-dog', 'faulty product' => 'fa-triangle-exclamation', 'fatal' => 'fa-heart-crack', 'cosmetic' => 'fa-spa', 'catastrophic' => 'fa-wheelchair', 'whiplash' => 'fa-user-injured',
			'hearing' => 'fa-ear-deaf', 'bullying' => 'fa-shield-halved', 'cold injury' => 'fa-snowflake', 'parachute' => 'fa-person-falling-burst', 'training' => 'fa-dumbbell', 'military' => 'fa-medal',
			'housing' => 'fa-house-crack', 'repair' => 'fa-file-contract', 'tenancy deposit' => 'fa-money-bill-wave', 'deposit' => 'fa-money-bill-wave', 'tenant' => 'fa-house-chimney',
			'credit hire' => 'fa-car-side', 'credit repair' => 'fa-screwdriver-wrench', 'storage' => 'fa-warehouse', 'vehicle damage' => 'fa-car-burst',
			'letter before' => 'fa-envelope-open-text', 'pre-action' => 'fa-file-contract', 'invoice' => 'fa-file-invoice-dollar', 'tracing' => 'fa-magnifying-glass', 'dispute resolution' => 'fa-handshake', 'insolvency' => 'fa-scale-unbalanced', 'winding' => 'fa-scale-unbalanced', 'debt' => 'fa-sterling-sign',
			'public place' => 'fa-store', 'work' => 'fa-helmet-safety', 'criminal' => 'fa-gavel', 'specialist' => 'fa-star',
		);
		foreach ( $map as $k => $ic ) {
			if ( false !== strpos( $t, $k ) ) {
				return $ic;
			}
		}
		return 'fa-scale-balanced';
	}
}

/**
 * Banner image (relative theme path) for a page, matching the page banner art
 * convention assets/pages/<breadcrumb>/<slug>/<slug>-banner.webp. The PI hub
 * folder is the plural "personal-injuries"; the front page is "home". Returns
 * '' when no banner image exists for the page (callers fall back gracefully).
 */
function dinsolicitors_banner_rel( $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : (int) get_the_ID();
	if ( ! $post_id ) {
		return '';
	}
	$alias = array( 'personal-injury' => 'personal-injuries' );
	$chain = array();
	foreach ( array_reverse( get_post_ancestors( $post_id ) ) as $aid ) {
		$s = get_post_field( 'post_name', $aid );
		if ( '' === $s || 'services' === $s ) {
			continue;
		}
		$chain[] = isset( $alias[ $s ] ) ? $alias[ $s ] : $s;
	}
	$slug = ( (int) get_option( 'page_on_front' ) === $post_id ) ? 'home' : get_post_field( 'post_name', $post_id );
	if ( '' === $slug ) {
		return '';
	}
	$slug    = isset( $alias[ $slug ] ) ? $alias[ $slug ] : $slug;
	$chain[] = $slug;
	$rel = 'assets/pages/' . implode( '/', $chain ) . '/' . $slug . '-banner.webp';
	return file_exists( get_template_directory() . '/' . $rel ) ? $rel : '';
}

/**
 * URL of the published "Debt Recovery Fees & Costs" page, or '' if it does not
 * exist yet or is still a draft. Lets the hub + Our Fees pages link to it only
 * once it is live, so there are no dead links while it is in COLP review.
 *
 * @return string
 */
function dinsolicitors_debt_costs_url() {
	$page = get_page_by_path( 'services/debt-recovery/costs' );
	return ( $page && 'publish' === $page->post_status ) ? get_permalink( $page ) : '';
}

/**
 * Resolve the GTM container ID, allowing a filter override, and validate its shape
 * so a malformed value can never inject a broken tag into every page.
 */
function dinsolicitors_gtm_id() {
	$id = (string) apply_filters( 'dinsolicitors_gtm_id', DINSOLICITORS_GTM_ID );
	return preg_match( '/^GTM-[A-Z0-9]+$/', $id ) ? $id : '';
}

/**
 * Theme setup.
 */
function dinsolicitors_setup() {
	// Let WordPress manage the document title.
	add_theme_support( 'title-tag' );

	// Featured images for posts / pages (used by the blog templates).
	add_theme_support( 'post-thumbnails' );

	// RSS feed links in <head>.
	add_theme_support( 'automatic-feed-links' );

	// Output valid HTML5 markup for core features.
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);

	// Custom logo — sized to match the header lockup (height 46px in the design).
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 46,
			'width'       => 200,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	// Selective refresh for widgets in the Customizer.
	add_theme_support( 'customize-selective-refresh-widgets' );

	// Navigation menus. The homepage chrome is rendered statically to stay faithful
	// to the locked design, but these locations are registered so the site can be
	// managed from Appearance → Menus later.
	register_nav_menus(
		array(
			'primary'         => __( 'Primary Menu', 'dinsolicitors' ),
			'footer_services' => __( 'Footer — Services', 'dinsolicitors' ),
			'footer_pi'       => __( 'Footer — Personal Injury', 'dinsolicitors' ),
			'footer_company'  => __( 'Footer — Company', 'dinsolicitors' ),
			'footer_legal'    => __( 'Footer — Legal (bottom bar)', 'dinsolicitors' ),
		)
	);
}
add_action( 'after_setup_theme', 'dinsolicitors_setup' );

/**
 * Content width.
 */
function dinsolicitors_content_width() {
	$GLOBALS['content_width'] = 1100;
}
add_action( 'after_setup_theme', 'dinsolicitors_content_width', 0 );

/**
 * Enqueue styles and scripts.
 */
function dinsolicitors_assets() {
	$theme_uri = get_template_directory_uri();
	$theme_dir = get_template_directory();

	// Google Fonts: Jost (display/UI) + Manrope (body).
	wp_enqueue_style(
		'dinsolicitors-fonts',
		'https://fonts.googleapis.com/css2?family=Jost:wght@300;400;500;600&family=Manrope:wght@300;400;500;600;700&display=swap',
		array(),
		null
	);

	// Font Awesome (icons used in nav megas, search and "what we handle" tiles).
	wp_enqueue_style(
		'font-awesome',
		'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css',
		array(),
		'6.5.2'
	);

	// Main design system stylesheet.
	$styles_path = $theme_dir . '/css/styles.css';
	wp_enqueue_style(
		'dinsolicitors-main',
		$theme_uri . '/css/styles.css',
		array( 'dinsolicitors-fonts' ),
		file_exists( $styles_path ) ? filemtime( $styles_path ) : DINSOLICITORS_VERSION
	);

	// Theme header stylesheet (inner-page shell styling lives here too).
	$style_css_path = $theme_dir . '/style.css';
	wp_enqueue_style(
		'dinsolicitors-style',
		get_stylesheet_uri(),
		array( 'dinsolicitors-main' ),
		file_exists( $style_css_path ) ? filemtime( $style_css_path ) : DINSOLICITORS_VERSION
	);

	// Front-end interactivity (mega menus, hero slider, tabs, FAQ, drawer, search).
	$main_js_path = $theme_dir . '/js/main.js';
	wp_enqueue_script(
		'dinsolicitors-script',
		$theme_uri . '/js/main.js',
		array(),
		file_exists( $main_js_path ) ? filemtime( $main_js_path ) : DINSOLICITORS_VERSION,
		true
	);

	// Expose the theme asset base so main.js can resolve image paths once the site
	// is served from the WordPress site root rather than the theme folder.
	wp_localize_script(
		'dinsolicitors-script',
		'DIN_THEME',
		array(
			'assetBase'    => trailingslashit( $theme_uri ),
			'homeUrl'      => trailingslashit( home_url( '/' ) ),
			// Empty while the Debt Recovery fees page is a draft; main.js only adds
			// the menu item when this is a real URL, so no menu link to a 404.
			'debtCostsUrl' => dinsolicitors_debt_costs_url(),
		)
	);

	// Conversion event layer — pushes dataLayer events for GTM (lead, phone,
	// email, WhatsApp and CTA clicks). Sets no cookies; safe to load pre-consent.
	$tracking_js_path = $theme_dir . '/js/tracking.js';
	wp_enqueue_script(
		'dinsolicitors-tracking',
		$theme_uri . '/js/tracking.js',
		array(),
		file_exists( $tracking_js_path ) ? filemtime( $tracking_js_path ) : DINSOLICITORS_VERSION,
		true
	);

	// Shared form enhancements (phone country chip + normalisation/validation on
	// every form). Loads site-wide; targets input[type="tel"].
	$din_forms_js_path = $theme_dir . '/js/din-forms.js';
	wp_enqueue_script(
		'dinsolicitors-forms',
		$theme_uri . '/js/din-forms.js',
		array(),
		file_exists( $din_forms_js_path ) ? filemtime( $din_forms_js_path ) : DINSOLICITORS_VERSION,
		true
	);
	// Expose the reCAPTCHA v3 site key (public) so din-forms.js can token every
	// form. The secret stays server-side in Leadstack settings.
	$din_ls_settings = function_exists( 'leadstack_settings' ) ? leadstack_settings() : array();
	wp_localize_script(
		'dinsolicitors-forms',
		'DIN_FORMS',
		array(
			'recaptchaKey' => isset( $din_ls_settings['recaptcha_site'] ) ? $din_ls_settings['recaptcha_site'] : '',
		)
	);

	// Threaded comments on single posts/pages.
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}

	// Reading experience (reading time, scroll progress, table of contents,
	// browser "Listen" TTS) — single blog posts only.
	if ( is_singular( 'post' ) ) {
		$din_read_css = $theme_dir . '/css/din-reading.css';
		wp_enqueue_style(
			'dinsolicitors-reading',
			$theme_uri . '/css/din-reading.css',
			array( 'dinsolicitors-main' ),
			file_exists( $din_read_css ) ? filemtime( $din_read_css ) : DINSOLICITORS_VERSION
		);
		$din_read_js = $theme_dir . '/js/din-reading.js';
		wp_enqueue_script(
			'dinsolicitors-reading',
			$theme_uri . '/js/din-reading.js',
			array(),
			file_exists( $din_read_js ) ? filemtime( $din_read_js ) : DINSOLICITORS_VERSION,
			true
		);
	}
}
add_action( 'wp_enqueue_scripts', 'dinsolicitors_assets' );

/**
 * Load Font Awesome without blocking render. The icon CSS is non-critical (small
 * UI glyphs), so we fetch it with media="print" and flip to "all" on load — this
 * moves its ~1s cross-origin download off the critical render path (improves
 * FCP/LCP). A <noscript> copy keeps icons working when JavaScript is disabled.
 */
function dinsolicitors_async_font_awesome( $tag, $handle ) {
	if ( 'font-awesome' !== $handle ) {
		return $tag;
	}
	$async = str_replace(
		" media='all'",
		" media='print' onload=\"this.media='all';this.onload=null;\"",
		$tag
	);
	return $async . '<noscript>' . $tag . '</noscript>';
}
add_filter( 'style_loader_tag', 'dinsolicitors_async_font_awesome', 10, 2 );

/**
 * Disable comments site-wide. This is a regulated legal site with no need for
 * public comment threads (spam + moderation burden), so comments and pings are
 * closed on every post type, existing comments are hidden, and the admin UI is
 * removed.
 */
function dinsolicitors_disable_comments() {
	foreach ( get_post_types() as $din_pt ) {
		if ( post_type_supports( $din_pt, 'comments' ) ) {
			remove_post_type_support( $din_pt, 'comments' );
			remove_post_type_support( $din_pt, 'trackbacks' );
		}
	}
}
add_action( 'init', 'dinsolicitors_disable_comments' );
add_filter( 'comments_open', '__return_false', 20 );
add_filter( 'pings_open', '__return_false', 20 );
add_filter( 'comments_array', '__return_empty_array', 20 );

// Remove Comments from the admin menu and toolbar.
add_action( 'admin_menu', function () {
	remove_menu_page( 'edit-comments.php' );
} );
add_action( 'admin_bar_menu', function ( $din_bar ) {
	$din_bar->remove_node( 'comments' );
}, 999 );

/**
 * Never expose the WordPress publishing account on the front end. Article bylines
 * and any author display read as the firm's team instead of the real username.
 */
function dinsolicitors_author_display_name( $name ) {
	return is_admin() ? $name : 'Din Solicitors Team';
}
add_filter( 'the_author', 'dinsolicitors_author_display_name' );
add_filter( 'get_the_author_display_name', 'dinsolicitors_author_display_name' );

/**
 * Google Tag Manager — container snippet in <head>.
 *
 * Output only when a valid container ID is configured AND consent management is
 * expected to be live (see DINSOLICITORS_GTM_ID). Priority 5 keeps it high in the
 * <head> but still AFTER our Consent Mode v2 default (inc/din-consent.php, priority 1).
 */
function dinsolicitors_gtm_head() {
	$id = dinsolicitors_gtm_id();
	if ( '' === $id ) {
		return;
	}
	?>
<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','<?php echo esc_js( $id ); ?>');</script>
<!-- End Google Tag Manager -->
	<?php
}
add_action( 'wp_head', 'dinsolicitors_gtm_head', 5 );

/**
 * Google Tag Manager — <noscript> fallback immediately after <body>.
 */
function dinsolicitors_gtm_body() {
	$id = dinsolicitors_gtm_id();
	if ( '' === $id ) {
		return;
	}
	?>
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=<?php echo esc_attr( $id ); ?>"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
	<?php
}
add_action( 'wp_body_open', 'dinsolicitors_gtm_body' );

/**
 * Preconnect to the Google Fonts hosts (matches the original template's <head>).
 *
 * @param array  $hints    URLs to print for the given relation.
 * @param string $relation The relation type the URLs are printed for.
 * @return array
 */
function dinsolicitors_resource_hints( $hints, $relation ) {
	if ( 'preconnect' === $relation ) {
		$hints[] = 'https://fonts.googleapis.com';
		$hints[] = array(
			'href'        => 'https://fonts.gstatic.com',
			'crossorigin' => 'anonymous',
		);
	}
	return $hints;
}
add_filter( 'wp_resource_hints', 'dinsolicitors_resource_hints', 10, 2 );

/**
 * Output the marketing meta description on the homepage (carried over from the
 * original static template). An SEO plugin, if installed, will take precedence.
 */
function dinsolicitors_meta_description() {
	if ( is_front_page() && ! defined( 'WPSEO_VERSION' ) && ! class_exists( 'RankMath' ) ) {
		echo '<meta name="description" content="Din Solicitors: West Yorkshire&#39;s trusted No Win, No Fee solicitors. Personal injury, road traffic, tenant housing, debt recovery and military claims. SRA regulated, 45+ years&#39; experience.">' . "\n";
	}
}
add_action( 'wp_head', 'dinsolicitors_meta_description', 1 );

/**
 * Match the original template's homepage <title> exactly (unless an SEO plugin
 * is managing titles).
 *
 * @param array $parts The document title parts.
 * @return array
 */
function dinsolicitors_front_title( $parts ) {
	if ( is_front_page() && ! defined( 'WPSEO_VERSION' ) && ! class_exists( 'RankMath' ) ) {
		$parts['title'] = 'Din Solicitors — No Win, No Fee Solicitors in Halifax, West Yorkshire';
		unset( $parts['tagline'] );
	}
	return $parts;
}
add_filter( 'document_title_parts', 'dinsolicitors_front_title' );

/**
 * Helper: absolute, escaped URL for a theme asset.
 *
 * @param string $path Path relative to the theme root (e.g. "assets/img/logo.webp").
 * @return string
 */
function dinsolicitors_asset( $path ) {
	return esc_url( trailingslashit( get_template_directory_uri() ) . ltrim( $path, '/' ) );
}

/**
 * The full service tree, grouped for a "Type of claim" dropdown, built live from
 * the pages under /services/ (so it stays in sync as services are added) and
 * cached. Personal Injury contributes one group per area (Road Traffic Accident,
 * etc.); the other hubs each form one group. Each group leads with a
 * "— general enquiry" catch-all, then its specific leaf claims.
 *
 * @return array[] [ ['label'=>, 'slug'=>, 'items'=>[ ['label'=>,'slug'=>,'value'=>], ... ] ], ... ]
 */
function dinsolicitors_service_groups() {
	$cached = get_transient( 'din_service_groups' );
	if ( is_array( $cached ) ) {
		return $cached;
	}
	$groups   = array();
	$services = get_page_by_path( 'services' );
	if ( $services ) {
		$args = array( 'post_status' => 'publish', 'sort_column' => 'menu_order,post_title', 'sort_order' => 'ASC', 'hierarchical' => false );
		foreach ( (array) get_pages( array_merge( $args, array( 'parent' => $services->ID ) ) ) as $hub ) {
			if ( 'personal-injury' === $hub->post_name ) {
				foreach ( (array) get_pages( array_merge( $args, array( 'parent' => $hub->ID ) ) ) as $area ) {
					$groups[] = dinsolicitors_service_group_build( $area, $args );
				}
			} else {
				$groups[] = dinsolicitors_service_group_build( $hub, $args );
			}
		}
	}
	set_transient( 'din_service_groups', $groups, 12 * HOUR_IN_SECONDS );
	return $groups;
}

/** Build one dropdown group (a hub/area + its leaf children). */
function dinsolicitors_service_group_build( $node, $args ) {
	$label = get_the_title( $node );
	$items = array(
		array( 'label' => $label . ' — general enquiry', 'slug' => $node->post_name, 'value' => $label ),
	);
	foreach ( (array) get_pages( array_merge( $args, array( 'parent' => $node->ID ) ) ) as $kid ) {
		$kt      = get_the_title( $kid );
		$items[] = array( 'label' => $kt, 'slug' => $kid->post_name, 'value' => $label . ' — ' . $kt );
	}
	return array( 'label' => $label, 'slug' => $node->post_name, 'items' => $items );
}

/**
 * <optgroup>/<option> HTML for the full service list, for use inside any
 * <select name="din_subject">. Pass a page slug to pre-select the matching
 * service (used on service pages); leave empty for the generic default.
 *
 * @param string $selected_slug Page slug to mark selected.
 * @return string
 */
function dinsolicitors_service_options_html( $selected_slug = '' ) {
	$out = '<option value="General enquiry"' . ( '' === $selected_slug ? ' selected' : '' ) . '>I&rsquo;m not sure &mdash; general enquiry</option>';
	foreach ( dinsolicitors_service_groups() as $grp ) {
		$out .= '<optgroup label="' . esc_attr( $grp['label'] ) . '">';
		foreach ( $grp['items'] as $it ) {
			$sel  = ( $selected_slug && $selected_slug === $it['slug'] ) ? ' selected' : '';
			$out .= '<option value="' . esc_attr( $it['value'] ) . '" data-slug="' . esc_attr( $it['slug'] ) . '"' . $sel . '>' . esc_html( $it['label'] ) . '</option>';
		}
		$out .= '</optgroup>';
	}
	$out .= '<option value="Other"' . ( 'other' === $selected_slug ? ' selected' : '' ) . ' data-slug="other">Other / something else</option>';
	return $out;
}

/**
 * Narrow service dropdown for a single (leaf) service page: only the page's
 * sibling services in the same category, plus "Other" — not the full site-wide
 * list. The current page is pre-selected. Used by template-parts/service-claim.
 *
 * @param int $post_id The current service page.
 * @return string
 */
function dinsolicitors_service_siblings_html( $post_id ) {
	$post_id = (int) $post_id;
	$parent  = wp_get_post_parent_id( $post_id );
	$out     = '';
	if ( $parent ) {
		$sibs = get_pages( array(
			'parent'       => $parent,
			'post_status'  => 'publish',
			'sort_column'  => 'menu_order,post_title',
			'sort_order'   => 'ASC',
			'hierarchical' => false,
		) );
		foreach ( (array) $sibs as $s ) {
			$title = get_the_title( $s );
			$sel   = ( (int) $s->ID === $post_id ) ? ' selected' : '';
			$out  .= '<option value="' . esc_attr( $title ) . '" data-slug="' . esc_attr( $s->post_name ) . '"' . $sel . '>' . esc_html( $title ) . '</option>';
		}
	}
	if ( '' === $out ) {
		$title = get_the_title( $post_id );
		$out   = '<option value="' . esc_attr( $title ) . '" selected>' . esc_html( $title ) . '</option>';
	}
	$out .= '<option value="Other / something else" data-slug="other">Other / something else</option>';
	return $out;
}

// Refresh the cached service dropdown whenever a page is created/edited/deleted.
add_action( 'save_post_page', function () { delete_transient( 'din_service_groups' ); } );
add_action( 'deleted_post', function () { delete_transient( 'din_service_groups' ); } );

/**
 * Optional marketing-consent checkbox, shared by every enquiry form.
 *
 * UK PECR/GDPR: this must be separate from the (required) enquiry consent and
 * unticked by default — a positive, granular opt-in for email/SMS/WhatsApp
 * marketing. The value is captured in dinsolicitors_handle_enquiry() and stored
 * against the lead. Pass $mode 'cons' for forms that style their consent line
 * with the `.cons` class; otherwise an inline-styled label is rendered.
 *
 * @param string $mode 'inline' (default) or 'cons'.
 */
function dinsolicitors_marketing_consent( $mode = 'inline' ) {
	$text = "Optional: I'd also like to receive helpful legal updates, guidance and news from Din Solicitors by email, SMS or WhatsApp. I can unsubscribe at any time.";
	if ( 'cons' === $mode ) {
		echo '<label class="cons" style="margin-top:9px;"><input type="checkbox" name="din_marketing" value="1" style="width:auto;margin:3px 0 0;"> ' . esc_html( $text ) . '</label>';
		return;
	}
	echo '<label style="display:flex;gap:9px;align-items:flex-start;font-size:11.5px;line-height:1.5;color:#8a8178;font-family:\'Manrope\',sans-serif;margin:9px 0 0;cursor:pointer;"><input type="checkbox" name="din_marketing" value="1" style="width:auto;margin:2px 0 0;flex:none;"><span>' . esc_html( $text ) . '</span></label>';
}

/**
 * Helper: the firm's primary phone number, filterable for reuse across templates.
 *
 * @return array { display, tel }
 */
function dinsolicitors_phone() {
	return apply_filters(
		'dinsolicitors_phone',
		array(
			'display' => '01422 647175',
			'tel'     => '01422647175',
		)
	);
}

/**
 * Helper: the firm's WhatsApp number, filterable. Matches the wa.me number used
 * across the site (footer floating button, contact + make-a-claim pages).
 *
 * @return array { number (wa.me digits), display }
 */
function dinsolicitors_whatsapp() {
	return apply_filters(
		'dinsolicitors_whatsapp',
		array(
			'number'  => '447424536233',
			'display' => '07424 536233',
		)
	);
}

/**
 * Build a wa.me link to the firm's WhatsApp with an optional pre-filled message.
 *
 * @param string $text Plain-text message to pre-fill (will be URL-encoded).
 * @return string
 */
function dinsolicitors_whatsapp_link( $text = '' ) {
	$wa  = dinsolicitors_whatsapp();
	$url = 'https://wa.me/' . preg_replace( '/\D/', '', $wa['number'] );
	if ( '' !== $text ) {
		$url = add_query_arg( 'text', rawurlencode( $text ), $url );
	}
	return $url;
}

/**
 * Numbered pagination styled for the theme.
 */
function dinsolicitors_pagination() {
	$links = paginate_links(
		array(
			'type'      => 'array',
			'mid_size'  => 2,
			'prev_text' => '&larr;',
			'next_text' => '&rarr;',
		)
	);

	if ( empty( $links ) ) {
		return;
	}

	echo '<nav class="din-pagination" aria-label="' . esc_attr__( 'Posts navigation', 'dinsolicitors' ) . '">';
	echo implode( '', $links ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- paginate_links() returns safe markup.
	echo '</nav>';
}

/**
 * Register widget areas (footer + blog sidebar) for later management.
 */
function dinsolicitors_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'Blog Sidebar', 'dinsolicitors' ),
			'id'            => 'sidebar-blog',
			'description'   => __( 'Appears beside posts and the blog archive.', 'dinsolicitors' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		)
	);
}
add_action( 'widgets_init', 'dinsolicitors_widgets_init' );

/**
 * Trim the auto-excerpt length for the blog cards.
 *
 * @param int $length Default excerpt length.
 * @return int
 */
function dinsolicitors_excerpt_length( $length ) {
	return 24;
}
add_filter( 'excerpt_length', 'dinsolicitors_excerpt_length' );

/**
 * Keep empty "Coming Soon" pages out of the search index (thin content).
 * As soon as a page gets real content it becomes indexable automatically.
 *
 * @param array $robots Robots directives.
 * @return array
 */
function dinsolicitors_noindex_coming_soon( $robots ) {
	if ( is_page() && ! is_front_page() ) {
		$pid     = get_queried_object_id();
		$slug    = get_post_field( 'post_name', $pid );
		$has_tpl = $slug && '' !== locate_template( 'page-' . $slug . '.php' );
		$content = get_post_field( 'post_content', $pid );
		$kids    = get_pages( array( 'parent' => $pid, 'number' => 1, 'post_status' => 'publish' ) );
		// Coming-soon = no dedicated template, no child pages (hubs stay indexable)
		// and no editor content.
		if ( ! $has_tpl && empty( $kids ) && '' === trim( wp_strip_all_tags( (string) $content ) ) ) {
			$robots['noindex']  = true;
			$robots['nofollow'] = false; // still let crawlers follow the in-page links
		}
	}
	return $robots;
}
add_filter( 'wp_robots', 'dinsolicitors_noindex_coming_soon' );

/**
 * Apply the generic service-hub template to any page that has child pages and
 * would otherwise fall back to page.php. Bespoke page-{slug}.php templates win.
 */
function dinsolicitors_service_template( $template ) {
	if ( ! is_page() || 'page.php' !== basename( $template ) ) {
		return $template;
	}
	$kids = get_pages( array( 'parent' => get_queried_object_id(), 'number' => 1, 'post_status' => 'publish' ) );
	if ( ! empty( $kids ) ) {
		$hub = locate_template( 'template-service-hub.php' );
		if ( $hub ) {
			return $hub;
		}
	}
	return $template;
}
add_filter( 'template_include', 'dinsolicitors_service_template', 20 );

/**
 * Output favicon / touch-icon tags (only if WordPress's Site Icon isn't set).
 * Uses the brand logo from the theme. Replace assets/img/favicon.png with a
 * square icon for best results.
 */
function dinsolicitors_favicon() {
	if ( has_site_icon() ) {
		return; // Customizer Site Icon already handles this.
	}
	$dir  = get_template_directory();
	$icon = file_exists( $dir . '/assets/img/favicon.png' )
		? get_template_directory_uri() . '/assets/img/favicon.png'
		: get_template_directory_uri() . '/assets/img/logo.webp';
	$type = str_ends_with( $icon, '.webp' ) ? 'image/webp' : 'image/png';
	printf(
		'<link rel="icon" href="%1$s" type="%2$s"><link rel="apple-touch-icon" href="%1$s"><meta name="msapplication-TileColor" content="#9a0f1a">' . "\n",
		esc_url( $icon ),
		esc_attr( $type )
	);
}
add_action( 'wp_head', 'dinsolicitors_favicon', 2 );

/**
 * Case Study custom post type — lets the firm manage case studies in wp-admin.
 * Title = headline (e.g. "Road Traffic Accident — £18,500 secured"), excerpt =
 * the short anonymised story, featured image optional. Rendered by page-case-studies.php.
 */
function dinsolicitors_case_study_cpt() {
	register_post_type( 'case_study', array(
		'labels'       => array(
			'name'          => __( 'Case Studies', 'dinsolicitors' ),
			'singular_name' => __( 'Case Study', 'dinsolicitors' ),
			'add_new_item'  => __( 'Add New Case Study', 'dinsolicitors' ),
			'edit_item'     => __( 'Edit Case Study', 'dinsolicitors' ),
		),
		'public'       => true,
		'has_archive'  => false,
		'menu_icon'    => 'dashicons-awards',
		'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail' ),
		'taxonomies'   => array( 'category' ),
		'show_in_rest' => true,
		'rewrite'      => array( 'slug' => 'case-study' ),
	) );
}

/**
 * Editable meta for case studies (headline figure, its label, and timeframe).
 * Shown on the cards + single template; editable in wp-admin and via REST.
 */
function dinsolicitors_case_study_meta() {
	foreach ( array( 'din_amount', 'din_amount_label', 'din_timeframe' ) as $din_k ) {
		register_post_meta( 'case_study', $din_k, array(
			'type'              => 'string',
			'single'            => true,
			'show_in_rest'      => true,
			'sanitize_callback' => 'sanitize_text_field',
			'auth_callback'     => function () { return current_user_can( 'edit_posts' ); },
		) );
	}
}
add_action( 'init', 'dinsolicitors_case_study_meta' );

/**
 * Editable meta box on the Case Study editor for the headline figure, label and
 * timeframe (REST meta-write was being dropped on this CPT, so we save directly).
 */
function dinsolicitors_case_study_metabox() {
	add_meta_box( 'din_cs_fields', __( 'Case outcome (shown on cards)', 'dinsolicitors' ), 'dinsolicitors_case_study_box', 'case_study', 'side', 'high' );
}
add_action( 'add_meta_boxes_case_study', 'dinsolicitors_case_study_metabox' );

function dinsolicitors_case_study_box( $post ) {
	wp_nonce_field( 'din_cs_save', 'din_cs_nonce' );
	$fields = array(
		'din_amount'       => __( 'Headline figure (e.g. £18,500)', 'dinsolicitors' ),
		'din_amount_label' => __( 'Label (e.g. Compensation Secured)', 'dinsolicitors' ),
		'din_timeframe'    => __( 'Timeframe (e.g. Settled in 9 months)', 'dinsolicitors' ),
	);
	foreach ( $fields as $key => $label ) {
		$val = esc_attr( get_post_meta( $post->ID, $key, true ) );
		echo '<p style="margin:0 0 12px;"><label for="' . esc_attr( $key ) . '" style="display:block;font-weight:600;margin-bottom:4px;">' . esc_html( $label ) . '</label><input type="text" id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '" value="' . $val . '" style="width:100%;" /></p>';
	}
	echo '<p class="description">' . esc_html__( 'Leave the figure blank to show the title instead. Set a Category (right) for the badge.', 'dinsolicitors' ) . '</p>';
}

function dinsolicitors_case_study_save( $post_id ) {
	if ( ! isset( $_POST['din_cs_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['din_cs_nonce'] ), 'din_cs_save' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	foreach ( array( 'din_amount', 'din_amount_label', 'din_timeframe' ) as $key ) {
		if ( isset( $_POST[ $key ] ) ) {
			update_post_meta( $post_id, $key, sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) );
		}
	}
}
add_action( 'save_post_case_study', 'dinsolicitors_case_study_save' );
add_action( 'init', 'dinsolicitors_case_study_cpt' );

/**
 * Apply our per-page SEO titles (stored in the rank_math_title meta) to the
 * document <title>, reliably, regardless of plugin caching. Falls through to
 * the existing title when no custom one is set.
 */
function dinsolicitors_document_title( $title ) {
	if ( is_singular() ) {
		$custom = get_post_meta( get_queried_object_id(), 'rank_math_title', true );
		if ( $custom ) {
			return $custom;
		}
	}
	return $title;
}
add_filter( 'pre_get_document_title', 'dinsolicitors_document_title', 99 );

/**
 * Force our per-page SEO title + meta description through Rank Math's own
 * frontend pipeline (Rank Math outputs the <title>/meta itself).
 */
function dinsolicitors_rm_title( $title ) {
	if ( is_singular() ) {
		$c = get_post_meta( get_queried_object_id(), 'rank_math_title', true );
		if ( $c ) {
			return $c;
		}
	}
	return $title;
}
add_filter( 'rank_math/frontend/title', 'dinsolicitors_rm_title' );

function dinsolicitors_rm_description( $desc ) {
	if ( is_singular() ) {
		$c = get_post_meta( get_queried_object_id(), 'rank_math_description', true );
		if ( $c ) {
			return $c;
		}
	}
	// Category/tag archives usually have no meta description — generate a clean,
	// unique one (uses the term's own description if it has one).
	if ( ( is_category() || is_tag() || is_tax() ) && empty( $desc ) ) {
		$term = get_queried_object();
		if ( $term && ! empty( $term->name ) ) {
			if ( ! empty( $term->description ) ) {
				return wp_strip_all_tags( $term->description );
			}
			return sprintf(
				'%s news, guides and updates from Din Solicitors — No Win No Fee solicitors helping people across England &amp; Wales. Free, no-obligation advice.',
				$term->name
			);
		}
	}
	return $desc;
}
add_filter( 'rank_math/frontend/description', 'dinsolicitors_rm_description' );

/**
 * Output a meta description (+ og:description) for singular pages, since Rank
 * Math's description module currently emits none. Uses our rank_math_description
 * meta, falling back to the excerpt.
 */
function dinsolicitors_output_description() {
	if ( ! is_singular() ) {
		return;
	}
	$d = get_post_meta( get_queried_object_id(), 'rank_math_description', true );
	if ( ! $d && has_excerpt() ) {
		$d = get_the_excerpt();
	}
	if ( ! $d ) {
		return;
	}
	$d = esc_attr( wp_strip_all_tags( $d ) );
	echo '<meta name="description" content="' . $d . '">' . "\n";
	echo '<meta property="og:description" content="' . $d . '">' . "\n";
}
add_action( 'wp_head', 'dinsolicitors_output_description', 1 );

/**
 * Open Graph + Twitter Card tags sitewide (Rank Math's social module emits none).
 * og:description is handled per-page by dinsolicitors_output_description().
 */
function dinsolicitors_open_graph() {
	$title = wp_get_document_title();
	$url   = ( is_front_page() ) ? home_url( '/' ) : get_permalink();
	if ( ! $url ) {
		$url = home_url( add_query_arg( null, null ) );
	}
	$img  = dinsolicitors_asset( 'assets/img/logo.webp' );
	$type = ( is_singular() && ! is_front_page() && ! is_page() ) ? 'article' : 'website';

	echo '<meta property="og:type" content="' . esc_attr( $type ) . '">' . "\n";
	echo '<meta property="og:site_name" content="Din Solicitors">' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( $title ) . '">' . "\n";
	echo '<meta property="og:url" content="' . esc_url( $url ) . '">' . "\n";
	echo '<meta property="og:locale" content="en_GB">' . "\n";
	echo '<meta property="og:image" content="' . esc_url( $img ) . '">' . "\n";
	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
	echo '<meta name="twitter:title" content="' . esc_attr( $title ) . '">' . "\n";
	echo '<meta name="twitter:image" content="' . esc_url( $img ) . '">' . "\n";
}
add_action( 'wp_head', 'dinsolicitors_open_graph', 2 );

/**
 * Organization / LegalService JSON-LD on the homepage so Google can resolve the
 * "Din Solicitors" brand entity (helps brand ranking + knowledge panel). sameAs
 * uses the firm's verified social profiles.
 */
function dinsolicitors_org_schema() {
	if ( ! is_front_page() ) {
		return;
	}
	$phone = dinsolicitors_phone();
	$tel   = '+44' . ltrim( preg_replace( '/\D/', '', $phone['tel'] ), '0' );

	$schema = array(
		'@context'    => 'https://schema.org',
		'@type'       => 'LegalService',
		'@id'         => home_url( '/#organization' ),
		'name'        => 'Din Solicitors',
		'legalName'   => 'Din & Associates Ltd',
		'alternateName' => 'Din & Associates Ltd',
		'url'         => home_url( '/' ),
		'logo'        => dinsolicitors_asset( 'assets/img/logo.webp' ),
		'image'       => dinsolicitors_asset( 'assets/img/logo.webp' ),
		'description' => 'Din Solicitors (Din & Associates Ltd) is a No Win No Fee law firm in Halifax, West Yorkshire, helping people across England & Wales with personal injury, road traffic, housing disrepair, debt recovery and military claims.',
		'telephone'   => $tel,
		'email'       => 'info@dinsolicitors.co.uk',
		'address'     => array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => 'Venture House',
			'addressLocality' => 'Halifax',
			'addressRegion'   => 'West Yorkshire',
			'postalCode'      => 'HX1 1HS',
			'addressCountry'  => 'GB',
		),
		'areaServed'  => array( 'England and Wales', 'Halifax', 'West Yorkshire' ),
		'identifier'  => array(
			'@type' => 'PropertyValue',
			'name'  => 'SRA ID',
			'value' => '8008984',
		),
		'sameAs'      => array(
			'https://www.facebook.com/dinsolicitors',
			'https://x.com/DinSolicitors',
			'https://uk.linkedin.com/company/dinsolicitors',
			'https://www.instagram.com/dinsolicitors',
			'https://www.tiktok.com/@dinsolicitors',
		),
	);
	echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}
add_action( 'wp_head', 'dinsolicitors_org_schema', 3 );

/**
 * Ensure Rank Math's LocalBusiness / LegalService schema always carries the firm's
 * postal address. Without it Rank Math emitted an invalid LocalBusiness node on
 * 80+ pages (missing the required `address` field), which crashed the Site Audit
 * "Markups" score. Mirrors the canonical NAP in dinsolicitors_org_schema().
 */
function dinsolicitors_rankmath_business_address( $data, $jsonld ) {
	$din_address = array(
		'@type'           => 'PostalAddress',
		'streetAddress'   => 'Venture House',
		'addressLocality' => 'Halifax',
		'addressRegion'   => 'West Yorkshire',
		'postalCode'      => 'HX1 1HS',
		'addressCountry'  => 'GB',
	);
	foreach ( $data as $din_key => $din_node ) {
		if ( empty( $din_node['@type'] ) ) {
			continue;
		}
		$din_types  = array_map( 'strtolower', (array) $din_node['@type'] );
		$din_is_biz = array_intersect( $din_types, array( 'localbusiness', 'legalservice', 'attorney', 'organization' ) );
		if ( $din_is_biz && empty( $din_node['address'] ) ) {
			$data[ $din_key ]['address'] = $din_address;
		}
	}
	return $data;
}
add_filter( 'rank_math/json_ld', 'dinsolicitors_rankmath_business_address', 99, 2 );

/**
 * Self-contained enquiry form handler (no plugin) for the Contact / Make a Claim
 * pages: nonce + honeypot + sanitisation + email to the firm + PRG redirect.
 */
/**
 * Normalise a phone number to E.164 (+44…). 07…→+44 7…, 44…→+44…, +… kept.
 * Server-side guarantee mirroring js/din-forms.js so a name can't be saved as a
 * phone and every stored number is dial-ready.
 */
function dinsolicitors_normalize_phone( $raw ) {
	$v = preg_replace( '/[^\d+]/', '', (string) $raw );
	if ( '' === $v ) {
		return '';
	}
	if ( '+' === $v[0] ) {
		return '+' . preg_replace( '/\D/', '', $v );
	}
	if ( 0 === strpos( $v, '44' ) && strlen( $v ) >= 11 ) {
		return '+' . $v;
	}
	if ( '0' === $v[0] ) {
		return '+44' . substr( $v, 1 );
	}
	return '+44' . $v;
}

/** True when a normalised number looks like a real phone (+ and 10–15 digits). */
function dinsolicitors_valid_phone( $e164 ) {
	return (bool) preg_match( '/^\+\d{10,15}$/', (string) $e164 );
}

/**
 * Send a warm, branded confirmation email to the CLIENT after they submit any
 * lead form. Reassures them, gives every way to reach us (WhatsApp / phone /
 * email / website), sets expectations, and gently cross-sells — so the enquiry
 * feels handled and the follow-up loop is open. Delivered via ZeptoMail.
 *
 * @param string $email Client email (validated by caller).
 * @param string $name  Client name.
 * @param array  $args  Optional: 'subject_line' (their enquiry topic).
 */
function dinsolicitors_send_client_confirmation( $email, $name, $args = array() ) {
	if ( ! is_email( $email ) ) {
		return false;
	}

	$first   = trim( (string) $name );
	$first   = $first ? ucfirst( strtok( $first, ' ' ) ) : 'there';
	$topic   = isset( $args['subject_line'] ) ? trim( (string) $args['subject_line'] ) : '';
	$phone   = dinsolicitors_phone();
	$wa      = dinsolicitors_whatsapp();
	$wa_url  = dinsolicitors_whatsapp_link( 'Hi Din Solicitors, I have just submitted an enquiry' . ( $topic ? ' about ' . preg_replace( '/\s*claim$/i', '', $topic ) : '' ) . ' and would like to chat.' );
	$logo    = dinsolicitors_asset( 'assets/img/logo.png' );
	$home    = home_url( '/' );
	$brand   = '#9a0f1a';

	$btn = function ( $href, $label, $bg, $fg = '#ffffff' ) {
		return '<a href="' . esc_url( $href ) . '" style="display:inline-block;background:' . $bg . ';color:' . $fg . ';font-family:Arial,Helvetica,sans-serif;font-size:15px;font-weight:bold;text-decoration:none;padding:13px 22px;border-radius:40px;margin:4px 6px 4px 0;">' . $label . '</a>';
	};

	$step = function ( $n, $title, $text ) use ( $brand ) {
		return '<tr>'
			. '<td width="34" valign="top" style="padding:6px 12px 6px 0;"><div style="width:28px;height:28px;border-radius:50%;background:#fbe9e8;color:' . $brand . ';font-family:Arial,Helvetica,sans-serif;font-weight:bold;font-size:13px;text-align:center;line-height:28px;">' . (int) $n . '</div></td>'
			. '<td valign="top" style="padding:6px 0;font-family:Arial,Helvetica,sans-serif;">'
			. '<div style="font-size:15px;font-weight:bold;color:#2c2622;">' . esc_html( $title ) . '</div>'
			. '<div style="font-size:14px;color:#6d655c;line-height:1.6;">' . esc_html( $text ) . '</div>'
			. '</td></tr>';
	};

	$upsell = function ( $href, $label ) use ( $brand ) {
		return '<a href="' . esc_url( $href ) . '" style="color:' . $brand . ';font-family:Arial,Helvetica,sans-serif;font-size:14px;text-decoration:none;">&rarr; ' . esc_html( $label ) . '</a><br>';
	};

	$html = '<div style="background:#f4f0ee;padding:24px 12px;font-family:Arial,Helvetica,sans-serif;">'
		. '<div style="max-width:560px;margin:0 auto;background:#fff;border-radius:12px;overflow:hidden;border:1px solid #ece4e2;">'
		// header — white so the maroon logo is visible, with a brand accent rule.
		. '<div style="background:#ffffff;padding:22px 26px 18px;text-align:center;border-top:4px solid ' . $brand . ';border-bottom:1px solid #efe6dc;">'
		. '<img src="' . esc_url( $logo ) . '" alt="Din Solicitors" width="190" style="height:auto;max-width:190px;display:inline-block;">'
		. '</div>'
		// body
		. '<div style="padding:26px 26px 8px;">'
		. '<div style="font-size:11px;letter-spacing:1.5px;color:#9a6647;text-transform:uppercase;">' . esc_html__( 'Enquiry received', 'dinsolicitors' ) . '</div>'
		. '<h1 style="font-size:23px;color:#2c2622;margin:6px 0 12px;font-weight:normal;">' . sprintf( esc_html__( 'Thank you, %s.', 'dinsolicitors' ), esc_html( $first ) ) . '</h1>'
		. '<p style="font-size:15px;line-height:1.7;color:#4a443e;margin:0 0 8px;">' . esc_html__( 'We’ve received your details and a specialist solicitor will call you back shortly — usually within one working day. There’s nothing more you need to do.', 'dinsolicitors' ) . '</p>'
		. ( $topic ? '<p style="font-size:14px;color:#8a8178;margin:0 0 14px;">' . esc_html__( 'Your enquiry:', 'dinsolicitors' ) . ' <strong style="color:#2c2622;">' . esc_html( $topic ) . '</strong></p>' : '' )
		// contact buttons
		. '<div style="margin:16px 0 6px;">'
		. $btn( $wa_url, '&#128172; ' . esc_html__( 'Chat on WhatsApp', 'dinsolicitors' ), '#25D366' )
		. $btn( 'tel:' . $phone['tel'], '&#128222; ' . esc_html__( 'Call', 'dinsolicitors' ) . ' ' . esc_html( $phone['display'] ), $brand )
		. '</div>'
		. '<p style="font-size:13px;color:#8a8178;margin:6px 0 20px;">' . esc_html__( 'Prefer email? Just reply to this message. Or visit', 'dinsolicitors' ) . ' <a href="' . esc_url( $home ) . '" style="color:' . $brand . ';">dinsolicitors.co.uk</a>.</p>'
		// what happens next
		. '<div style="border-top:1px solid #f0e9e7;padding-top:16px;">'
		. '<div style="font-size:11px;letter-spacing:1.5px;color:#9a6647;text-transform:uppercase;margin-bottom:8px;">' . esc_html__( 'What happens next', 'dinsolicitors' ) . '</div>'
		. '<table role="presentation" cellpadding="0" cellspacing="0" style="width:100%;">'
		. $step( 1, __( 'A quick, free chat', 'dinsolicitors' ), __( 'A solicitor reviews your details and calls to understand what happened.', 'dinsolicitors' ) )
		. $step( 2, __( 'We check if you can claim', 'dinsolicitors' ), __( 'No obligation, and no pressure — just clear, honest advice.', 'dinsolicitors' ) )
		. $step( 3, __( 'We handle it — No Win No Fee', 'dinsolicitors' ), __( 'If you have a claim, we take it from here on a No Win No Fee basis.', 'dinsolicitors' ) )
		. '</table>'
		. '</div>'
		// reassurance strip
		. '<div style="background:#faf6f1;border:1px solid #f1e3e2;border-radius:10px;padding:12px 14px;margin:18px 0 6px;font-size:13px;color:#6d655c;text-align:center;">'
		. '&#9733;&#9733;&#9733;&#9733;&#9733; &nbsp;·&nbsp; ' . esc_html__( 'No Win No Fee', 'dinsolicitors' ) . ' &nbsp;·&nbsp; ' . esc_html__( 'SRA-regulated (No. 8008984)', 'dinsolicitors' ) . ' &nbsp;·&nbsp; ' . esc_html__( 'England & Wales', 'dinsolicitors' )
		. '</div>'
		// soft upsell
		. '<div style="padding:12px 0 4px;">'
		. '<div style="font-size:11px;letter-spacing:1.5px;color:#9a6647;text-transform:uppercase;margin-bottom:10px;">' . esc_html__( 'While you wait', 'dinsolicitors' ) . '</div>'
		// prominent, clickable free-calculator card
		. '<a href="' . esc_url( home_url( '/personal-injury-claim-calculator/' ) ) . '" style="display:block;text-decoration:none;background:linear-gradient(135deg,#fff6e3,#ffe9c2);border:1px solid #f0d49a;border-radius:12px;padding:16px 18px;margin:0 0 14px;">'
		. '<table role="presentation" cellpadding="0" cellspacing="0" style="width:100%;"><tr>'
		. '<td width="52" valign="middle" style="padding-right:14px;"><div style="width:44px;height:44px;border-radius:10px;background:' . $brand . ';color:#fff;font-size:22px;text-align:center;line-height:44px;">&#128181;</div></td>'
		. '<td valign="middle">'
		. '<div style="font-family:Arial,Helvetica,sans-serif;font-size:16px;font-weight:bold;color:#2c2622;">' . esc_html__( 'Estimate your claim — free calculator', 'dinsolicitors' ) . '</div>'
		. '<div style="font-family:Arial,Helvetica,sans-serif;font-size:13px;color:#6d655c;">' . esc_html__( 'See what your claim could be worth in under a minute.', 'dinsolicitors' ) . ' <span style="color:' . $brand . ';font-weight:bold;white-space:nowrap;">' . esc_html__( 'Try it', 'dinsolicitors' ) . ' &rarr;</span></div>'
		. '</td></tr></table></a>'
		. $upsell( home_url( '/make-a-claim/' ), __( 'Think you have more than one claim? Tell us', 'dinsolicitors' ) )
		. $upsell( home_url( '/about-us/' ), __( 'Meet the team who’ll be looking after you', 'dinsolicitors' ) )
		. '</div>'
		. '</div>'
		// footer
		. '<div style="padding:16px 26px;background:#2c2622;color:#b9aca3;font-size:12px;line-height:1.6;text-align:center;">'
		. 'Din Solicitors is the trading name of Din &amp; Associates Ltd, authorised &amp; regulated by the Solicitors Regulation Authority (SRA No. 8008984). Registered in England &amp; Wales, company no. 10528272.<br>'
		. '<a href="tel:' . esc_attr( $phone['tel'] ) . '" style="color:#e6d8ce;text-decoration:none;">' . esc_html( $phone['display'] ) . '</a> &nbsp;·&nbsp; <a href="' . esc_url( $home ) . '" style="color:#e6d8ce;text-decoration:none;">dinsolicitors.co.uk</a>'
		. '</div>'
		. '</div></div>';

	$subject = __( 'Thank you — we’ve received your enquiry', 'dinsolicitors' );
	$headers = array(
		'Content-Type: text/html; charset=UTF-8',
		'From: Din Solicitors <noreply@dinsolicitors.co.uk>',
		'Reply-To: Din Solicitors <info@dinsolicitors.co.uk>',
	);

	return wp_mail( $email, $subject, $html, $headers );
}

/* ------------------------- Brevo (email marketing) ------------------------ */

/** The Brevo v3 API key (server-side only; set via option, never in git). */
function dinsolicitors_brevo_api_key() {
	if ( defined( 'DIN_BREVO_API_KEY' ) && DIN_BREVO_API_KEY ) {
		return DIN_BREVO_API_KEY;
	}
	return trim( (string) get_option( 'din_brevo_api_key', '' ) );
}

/** Brevo list id that marketing-opt-in leads are added to (filterable). */
function dinsolicitors_brevo_marketing_list() {
	return (int) apply_filters( 'dinsolicitors_brevo_marketing_list', 7 ); // "Website Leads – Marketing opt-in"
}

/**
 * Add / update a contact in Brevo and subscribe them to one or more lists.
 * FAIL-OPEN: never blocks or throws — if the key is missing or Brevo errors,
 * the lead is unaffected (it's already stored in Leadstack).
 *
 * @param string $email    Contact email.
 * @param string $name     Full name (split into FIRSTNAME/LASTNAME).
 * @param array  $list_ids Brevo list ids to add to.
 * @param array  $attrs    Extra Brevo attributes.
 * @return bool
 */
function dinsolicitors_brevo_add_contact( $email, $name = '', $list_ids = array(), $attrs = array() ) {
	$key = dinsolicitors_brevo_api_key();
	if ( ! $key || ! is_email( $email ) ) {
		return false;
	}
	$name  = trim( (string) $name );
	$first = '';
	$last  = '';
	if ( $name ) {
		$parts = preg_split( '/\s+/', $name, 2 );
		$first = $parts[0];
		$last  = isset( $parts[1] ) ? $parts[1] : '';
	}
	$attributes = array_filter( array_merge( array( 'FIRSTNAME' => $first, 'LASTNAME' => $last ), (array) $attrs ) );
	$body = array(
		'email'         => $email,
		'attributes'    => $attributes,
		'listIds'       => array_values( array_map( 'intval', (array) $list_ids ) ),
		'updateEnabled' => true, // update the contact + merge lists if they already exist
	);
	$resp = wp_remote_post(
		'https://api.brevo.com/v3/contacts',
		array(
			'timeout' => 6,
			'headers' => array(
				'api-key'      => $key,
				'content-type' => 'application/json',
				'accept'       => 'application/json',
			),
			'body'    => wp_json_encode( $body ),
		)
	);
	return ! is_wp_error( $resp );
}

/**
 * Who receives INTERNAL new-lead notifications.
 *
 * Deliberately separate from the firm's PUBLIC address (info@…), which stays on
 * the website, schema and client-facing Reply-To headers. Change it here (or via
 * the filter) and every notification path follows: the theme enquiry handler,
 * the Meta instant-form webhook, and Leadstack forms.
 *
 * @return string|string[] One address, or an array/comma list for several.
 */
function dinsolicitors_lead_notification_email() {
	return apply_filters( 'dinsolicitors_lead_notification_email', 'n.hussain@dinsolicitors.co.uk' );
}

/**
 * Point Leadstack's notifications at the same address, so the Leads plugin does
 * not have to be configured separately in wp-admin.
 */
add_filter( 'leadstack_settings', function ( $s ) {
	$to = dinsolicitors_lead_notification_email();
	$to = is_array( $to ) ? implode( ',', $to ) : (string) $to;
	// Never leave this empty: Leadstack falls back to the WordPress admin_email
	// when recipients is blank, which would quietly send leads elsewhere.
	if ( '' !== trim( $to ) ) {
		$s['recipients'] = $to;
	}
	return $s;
}, 20 );

/**
 * Send the client confirmation for leads captured through Leadstack forms
 * (calculators etc.), and push marketing opt-ins to Brevo. Theme enquiry forms
 * do this directly. Skips spam-flagged leads and leads with no email.
 */
add_action( 'leadstack_lead_created', 'dinsolicitors_client_confirmation_for_leadstack', 10, 2 );
function dinsolicitors_client_confirmation_for_leadstack( $lead_id, $payload ) {
	if ( ! class_exists( 'Leadstack_DB' ) ) {
		return;
	}
	$lead = Leadstack_DB::find( $lead_id );
	if ( ! $lead || empty( $lead->email ) || ! is_email( $lead->email ) ) {
		return;
	}
	if ( isset( $lead->status ) && 'spam' === $lead->status ) {
		return;
	}
	// Housing calculators/forms captured via Leadstack: if the tenant said their
	// landlord is PRIVATE, we don't act — flag it in the Leads inbox and send an
	// honest reply instead of the standard "a solicitor will call you back".
	$din_ll = ( is_array( $payload ) && isset( $payload['landlord'] ) ) ? $payload['landlord'] : '';
	if ( 'private' === $din_ll ) {
		if ( method_exists( 'Leadstack_DB', 'update' ) && ! empty( $lead->source ) && false === stripos( $lead->source, 'PRIVATE LANDLORD' ) ) {
			Leadstack_DB::update( $lead_id, array(
				'source' => '⚠ PRIVATE LANDLORD (not eligible) — ' . $lead->source,
				// Park it under "Not Eligible" so it never sits in the New queue
				// waiting to be assigned to a solicitor.
				'status' => 'not-eligible',
			) );
		}
		dinsolicitors_send_private_landlord_reply( $lead->email, $lead->name );
		return; // ineligible: no standard confirmation, no marketing add.
	}

	dinsolicitors_send_client_confirmation( $lead->email, $lead->name, array( 'subject_line' => $lead->source ) );

	// Only marketing opt-ins go to the Brevo marketing list (PECR/GDPR-safe).
	if ( ! empty( $lead->marketing ) ) {
		dinsolicitors_brevo_add_contact( $lead->email, $lead->name, array( dinsolicitors_brevo_marketing_list() ) );
	}
}

/**
 * Landlord types for housing-disrepair enquiries. We act for COUNCIL and
 * HOUSING-ASSOCIATION tenants only — 'private' is not eligible and is flagged so
 * it is never assigned to a solicitor by mistake. 'unsure' is allowed through.
 *
 * @return array key => label
 */
function dinsolicitors_landlord_options() {
	return array(
		'council'             => __( 'Council / local authority', 'dinsolicitors' ),
		'housing-association' => __( 'Housing association', 'dinsolicitors' ),
		'private'             => __( 'Private landlord', 'dinsolicitors' ),
		'unsure'              => __( 'Not sure', 'dinsolicitors' ),
	);
}

/** Human label for a landlord-type key. */
function dinsolicitors_landlord_label( $key ) {
	$o = dinsolicitors_landlord_options();
	return isset( $o[ $key ] ) ? $o[ $key ] : '';
}

/**
 * The polite "we don't act on private tenancies" notice, hidden until the user
 * selects "Private landlord" (js/din-forms.js reveals it). Signposts Shelter +
 * Citizens Advice so the tenant still gets somewhere to turn.
 *
 * @return string
 */
function dinsolicitors_private_landlord_notice() {
	return '<div class="din-landlord-msg" hidden role="status" style="background:#fff4e0;border:1px solid #f0d49a;border-radius:10px;padding:12px 14px;margin-top:6px;font-family:\'Manrope\',sans-serif;font-size:12.5px;line-height:1.6;color:#7a5a12;">'
		. esc_html__( 'We’re sorry — we’re currently only able to help council and housing-association tenants with disrepair claims, not private tenancies.', 'dinsolicitors' )
		. ' ' . sprintf(
			/* translators: 1: Shelter link, 2: Citizens Advice link */
			esc_html__( 'If your landlord is private, %1$s (0808 800 4444) or your local %2$s can give you free, expert advice.', 'dinsolicitors' ),
			'<a href="https://www.shelter.org.uk/" target="_blank" rel="noopener nofollow" style="color:#9a0f1a;">Shelter</a>',
			'<a href="https://www.citizensadvice.org.uk/" target="_blank" rel="noopener nofollow" style="color:#9a0f1a;">Citizens Advice</a>'
		)
		. '</div>';
}

/**
 * "Who is your landlord?" block for the GENERAL enquiry forms (make-a-claim /
 * contact). Hidden by default; js/din-forms.js reveals it only when the chosen
 * subject is a housing-disrepair one, and reveals the notice on "Private".
 *
 * @return string
 */
function dinsolicitors_landlord_block() {
	$out  = '<label class="din-landlord-cond" hidden style="display:none;flex-direction:column;gap:7px;">';
	$out .= '<span style="font-family:\'Jost\',sans-serif;font-size:13px;color:#2c2622;">' . esc_html__( 'Who is your landlord?', 'dinsolicitors' ) . ' *</span>';
	$out .= '<select name="din_landlord" class="din-landlord" style="border:1.5px solid #eaddda;border-radius:10px;padding:13px 15px;font-family:\'Manrope\',sans-serif;font-size:15px;outline:none;background:#fff;">';
	$out .= '<option value="">' . esc_html__( 'Please choose…', 'dinsolicitors' ) . '</option>';
	foreach ( dinsolicitors_landlord_options() as $k => $v ) {
		$out .= '<option value="' . esc_attr( $k ) . '">' . esc_html( $v ) . '</option>';
	}
	$out .= '</select></label>';
	$out .= dinsolicitors_private_landlord_notice();
	return $out;
}

/**
 * Tailored, polite reply to a PRIVATE-landlord enquiry (instead of the standard
 * "a solicitor will call you back" confirmation, which would be misleading).
 *
 * @param string $email Client email.
 * @param string $name  Client name.
 * @return bool
 */
function dinsolicitors_send_private_landlord_reply( $email, $name ) {
	if ( ! is_email( $email ) ) {
		return false;
	}
	$first = trim( (string) $name );
	$first = $first ? ucfirst( strtok( $first, ' ' ) ) : 'there';
	$logo  = dinsolicitors_asset( 'assets/img/logo.png' );
	$html  = '<div style="background:#f4f0ee;padding:24px 12px;font-family:Arial,Helvetica,sans-serif;"><div style="max-width:560px;margin:0 auto;background:#fff;border-radius:12px;overflow:hidden;border:1px solid #ece4e2;">'
		. '<div style="background:#ffffff;padding:22px 26px 18px;text-align:center;border-top:4px solid #9a0f1a;border-bottom:1px solid #efe6dc;"><img src="' . esc_url( $logo ) . '" alt="Din Solicitors" width="190" style="height:auto;max-width:190px;display:inline-block;"></div>'
		. '<div style="padding:26px 26px 20px;">'
		. '<h1 style="font-size:22px;color:#2c2622;margin:0 0 12px;font-weight:normal;">' . sprintf( esc_html__( 'Thank you, %s', 'dinsolicitors' ), esc_html( $first ) ) . '</h1>'
		. '<p style="font-size:15px;line-height:1.7;color:#4a443e;margin:0 0 12px;">' . esc_html__( 'Thank you for getting in touch about your housing disrepair. Unfortunately, we’re currently only able to help tenants of councils and housing associations — we can’t take on private-tenancy cases.', 'dinsolicitors' ) . '</p>'
		. '<p style="font-size:15px;line-height:1.7;color:#4a443e;margin:0 0 12px;">' . esc_html__( 'You may still have strong rights, and there is free, expert help available for private tenants:', 'dinsolicitors' ) . '</p>'
		. '<ul style="font-size:15px;line-height:1.8;color:#4a443e;margin:0 0 12px;padding-left:20px;">'
		. '<li><a href="https://www.shelter.org.uk/" style="color:#9a0f1a;">Shelter</a> — housing advice helpline 0808 800 4444</li>'
		. '<li><a href="https://www.citizensadvice.org.uk/" style="color:#9a0f1a;">Citizens Advice</a> — free local advice</li>'
		. '</ul>'
		. '<p style="font-size:14px;line-height:1.7;color:#6d655c;margin:0;">' . esc_html__( 'We’re sorry we can’t assist on this occasion, and we wish you the very best in getting it resolved.', 'dinsolicitors' ) . '</p>'
		. '</div>'
		. '<div style="padding:16px 26px;background:#2c2622;color:#b9aca3;font-size:12px;line-height:1.6;text-align:center;">Din Solicitors is the trading name of Din &amp; Associates Ltd, authorised &amp; regulated by the SRA (No. 8008984).</div>'
		. '</div></div>';
	$headers = array(
		'Content-Type: text/html; charset=UTF-8',
		'From: Din Solicitors <noreply@dinsolicitors.co.uk>',
		'Reply-To: Din Solicitors <info@dinsolicitors.co.uk>',
	);
	return wp_mail( $email, __( 'About your housing disrepair enquiry', 'dinsolicitors' ), $html, $headers );
}

function dinsolicitors_handle_enquiry() {
	$redirect = wp_get_referer() ? wp_get_referer() : home_url( '/contact-us/' );

	// Honeypot — bots fill this hidden field. Renamed from din_company (which had a
	// "Company" label) because browsers/password managers autofilled it on real
	// users, tripping this check and SILENTLY dropping genuine leads. The new field
	// is label-less with a neutral name so autofill has nothing to match.
	if ( ! empty( $_POST['din_hp'] ) ) {
		wp_safe_redirect( home_url( '/thank-you/' ) );
		exit;
	}
	// The nonce is intentionally NOT enforced. These forms sit on full-page /
	// edge-cached pages, where a cached page serves a stale nonce — which made
	// wp_verify_nonce() fail and silently dropped real enquiries. The honeypot
	// above is the spam defence instead (cache-safe).

	// Per-IP throttle — EMAIL ONLY. A genuine enquiry is ALWAYS captured in the
	// Leads inbox: we never silently drop a real lead (the old "drop after 5"
	// rule lost enquiries from shared/office IPs and during testing). We only
	// stop sending notification emails once one IP submits an implausible number
	// in a short window, to prevent email-bombing — the lead is still saved. The
	// honeypot + link checks above/below remain the actual spam defence.
	$din_skip_email = false;
	$din_ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	if ( '' !== $din_ip ) {
		$din_rk   = 'din_enq_' . md5( $din_ip );
		$din_hits = (int) get_transient( $din_rk );
		set_transient( $din_rk, $din_hits + 1, 10 * MINUTE_IN_SECONDS );
		if ( $din_hits >= 10 ) {
			$din_skip_email = true;
		}
	}

	$name    = isset( $_POST['din_name'] ) ? sanitize_text_field( wp_unslash( $_POST['din_name'] ) ) : '';
	$email   = isset( $_POST['din_email'] ) ? sanitize_email( wp_unslash( $_POST['din_email'] ) ) : '';
	$phone   = isset( $_POST['din_phone'] ) ? dinsolicitors_normalize_phone( wp_unslash( $_POST['din_phone'] ) ) : '';
	$subject = isset( $_POST['din_subject'] ) ? sanitize_text_field( wp_unslash( $_POST['din_subject'] ) ) : '';
	$message = isset( $_POST['din_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['din_message'] ) ) : '';
	$landlord       = isset( $_POST['din_landlord'] ) ? sanitize_key( wp_unslash( $_POST['din_landlord'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$landlord_label = dinsolicitors_landlord_label( $landlord );
	// We do not act on private tenancies — detect it (the din_landlord field, or a
	// legacy "… Private landlord" subject) so the lead is flagged, never assigned.
	$din_is_private = ( 'private' === $landlord ) || ( false !== stripos( $subject, 'private landlord' ) );
	// What the Leads inbox shows as the source: flag private first so it stands out.
	$lead_source = $subject;
	if ( $din_is_private ) {
		$lead_source = '⚠ PRIVATE LANDLORD (not eligible) — ' . $subject;
	} elseif ( $landlord_label ) {
		$lead_source = trim( $subject . ' (' . $landlord_label . ')' );
	}
	// Optional, separate marketing opt-in (UK PECR/GDPR: must be unticked by default
	// and never bundled with the enquiry consent). Stored against the lead.
	$marketing = empty( $_POST['din_marketing'] ) ? 0 : 1; // phpcs:ignore WordPress.Security.NonceVerification

	// All four are required on every enquiry form: name, phone, a valid email and
	// explicit consent. (HTML 'required' enforces this client-side; this is the
	// server-side guarantee so a submission missing any of them is rejected.)
	if ( '' === $name || ! dinsolicitors_valid_phone( $phone ) || ! is_email( $email ) || empty( $_POST['din_consent'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		wp_safe_redirect( add_query_arg( 'sent', 'invalid', $redirect ) );
		exit;
	}

	// Content-based spam heuristics (cache-safe). A real caller's name never
	// contains a URL or BBCode, and genuine enquiries rarely paste several
	// links. Drop link-stuffed bot submissions silently (as per honeypot).
	$din_spam = false;
	if ( preg_match( '#https?://|www\.|\[url|\[link|<a\s#i', $name ) ) {
		$din_spam = true; // a name field should never hold a link
	}
	if ( preg_match_all( '#https?://#i', $message, $din_links ) && count( $din_links[0] ) > 2 ) {
		$din_spam = true; // link-stuffed message body
	}
	if ( $din_spam ) {
		wp_safe_redirect( home_url( '/thank-you/' ) );
		exit;
	}

	// reCAPTCHA v3 (fail-open): a confident low score is filed under Spam and the
	// alert email is skipped, but the lead is still stored and the user still gets
	// the thank-you — a genuine enquiry is never blocked.
	$din_rc_spam = false;
	if ( function_exists( 'leadstack_verify_recaptcha' ) ) {
		$din_rc      = leadstack_verify_recaptcha( isset( $_POST['g_recaptcha_token'] ) ? wp_unslash( $_POST['g_recaptcha_token'] ) : '', $din_ip ); // phpcs:ignore WordPress.Security.NonceVerification
		$din_rc_spam = ! empty( $din_rc['spam'] );
	}

	// Capture the enquiry in the Leads inbox so it is never lost — even if the
	// email fails to send (requires the Leadstack plugin to be active).
	if ( class_exists( 'Leadstack_DB' ) ) {
		Leadstack_DB::insert( array(
			// Private-landlord enquiries are parked under "Not Eligible" so they
			// never sit in the New queue waiting to be assigned to a solicitor.
			'status'     => $din_rc_spam ? 'spam' : ( $din_is_private ? 'not-eligible' : 'new' ),
			'form_id'    => 'enquiry',
			'source'     => $lead_source,
			'name'       => $name,
			'email'      => $email,
			'phone'      => $phone,
			'message'    => $message,
			'consent'    => ! empty( $_POST['din_consent'] ) ? 1 : 0,
			'marketing'  => $marketing,
			'page_url'   => esc_url_raw( $redirect ),
			'referer'    => esc_url_raw( $redirect ),
			'ip'         => isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '',
			'user_agent' => isset( $_SERVER['HTTP_USER_AGENT'] ) ? substr( sanitize_text_field( wp_unslash( $_SERVER['HTTP_USER_AGENT'] ) ), 0, 255 ) : '',
		) );
	}

	// Branded HTML email to the firm (delivered via ZeptoMail).
	$din_row = function ( $label, $value, $link = '' ) {
		$value = ( '' === $value ) ? '—' : $value;
		$v     = $link ? '<a href="' . esc_attr( $link ) . '" style="color:#9a0f1a;text-decoration:none;">' . esc_html( $value ) . '</a>' : esc_html( $value );
		return '<tr><td style="padding:10px 0;border-bottom:1px solid #f0e9e7;color:#8a8178;font-size:13px;width:140px;vertical-align:top;">' . esc_html( $label ) . '</td><td style="padding:10px 0;border-bottom:1px solid #f0e9e7;color:#2c2622;font-size:14px;font-weight:600;">' . $v . '</td></tr>';
	};
	$din_rows  = $din_row( 'Phone', $phone, $phone ? 'tel:' . preg_replace( '/[^0-9+]/', '', $phone ) : '' );
	$din_rows .= $din_row( 'Email', $email, ( $email && is_email( $email ) ) ? 'mailto:' . $email : '' );
	$din_rows .= $din_row( 'Enquiry', $subject );
	if ( $landlord_label ) {
		$din_rows .= $din_row( 'Landlord type', $landlord_label );
	}
	$din_rows .= $din_row( 'Marketing opt-in', $marketing ? 'YES — email / SMS / WhatsApp' : 'No' );
	// Prominent red flag row (first in the table) for private-landlord leads.
	if ( $din_is_private ) {
		$din_rows = '<tr><td colspan="2" style="padding:12px 14px;background:#fdecea;border:1px solid #f5c2c0;border-radius:8px;color:#9a0f1a;font-size:13px;font-weight:bold;line-height:1.5;">⚠ PRIVATE LANDLORD — we do not act on private tenancies. Please do not assign this to a solicitor.</td></tr>' . $din_rows;
	}
	$din_msg   = $message ? '<div style="font-size:11px;letter-spacing:1.5px;color:#9a6647;text-transform:uppercase;margin:24px 0 6px;font-family:Arial,Helvetica,sans-serif;">Message</div><div style="background:#faf7f6;border:1px solid #f0e9e7;border-radius:8px;padding:14px 16px;color:#2c2622;font-size:14px;line-height:1.6;">' . nl2br( esc_html( $message ) ) . '</div>' : '';
	$body      = '<div style="background:#f4f0ee;padding:24px 12px;font-family:Arial,Helvetica,sans-serif;"><div style="max-width:560px;margin:0 auto;background:#fff;border-radius:12px;overflow:hidden;border:1px solid #ece4e2;"><div style="background:#9a0f1a;padding:22px 26px;"><div style="font-size:11px;letter-spacing:1.5px;color:#f4c9cd;">NEW ENQUIRY</div><div style="font-size:22px;font-weight:bold;margin-top:4px;color:#ffffff;">' . esc_html( $name ) . '</div></div><div style="padding:14px 26px 24px;"><table style="width:100%;border-collapse:collapse;">' . $din_rows . '</table>' . $din_msg . '</div><div style="padding:14px 26px;background:#faf7f6;color:#9a948c;font-size:12px;">Sent automatically from the website enquiry form.</div></div></div>';

	$headers = array( 'Content-Type: text/html; charset=UTF-8' );
	// Send as the ZeptoMail-verified sender so SMTP delivery is accepted.
	$headers[] = 'From: Din Solicitors <noreply@dinsolicitors.co.uk>';
	if ( $email && is_email( $email ) ) {
		$headers[] = 'Reply-To: ' . $name . ' <' . $email . '>';
	}
	$din_mail_subject = $din_is_private ? '⚠ PRIVATE LANDLORD (not eligible) — enquiry from ' . $name : 'New enquiry from ' . $name;
	if ( ! $din_skip_email && ! $din_rc_spam ) {
		wp_mail( dinsolicitors_lead_notification_email(), $din_mail_subject, $body, $headers );
	}

	// Confirmation email to the CLIENT (not for spam-flagged submissions). Private
	// landlords get a polite "we can't help + where to turn" reply instead of the
	// standard "a solicitor will call you back" (which would be misleading).
	if ( ! $din_rc_spam && is_email( $email ) ) {
		if ( $din_is_private ) {
			dinsolicitors_send_private_landlord_reply( $email, $name );
		} else {
			dinsolicitors_send_client_confirmation( $email, $name, array( 'subject_line' => $subject ) );
		}
	}

	// Marketing opt-in → add to the Brevo marketing list for email marketing.
	if ( ! $din_rc_spam && $marketing && is_email( $email ) ) {
		dinsolicitors_brevo_add_contact( $email, $name, array( dinsolicitors_brevo_marketing_list() ) );
	}

	// Tag the thank-you URL so the conversion only fires for genuine, server-
	// confirmed enquiries. Honeypot/bot submissions (above) redirect WITHOUT these
	// args and are therefore never counted as leads.
	$thank_you = add_query_arg(
		array(
			'lead' => 'enquiry',
			'src'  => rawurlencode( $subject ? $subject : 'enquiry' ),
		),
		home_url( '/thank-you/' )
	);
	wp_safe_redirect( $thank_you );
	exit;
}
add_action( 'admin_post_din_enquiry', 'dinsolicitors_handle_enquiry' );
add_action( 'admin_post_nopriv_din_enquiry', 'dinsolicitors_handle_enquiry' );

/**
 * Keep the Thank You page out of search results (no SEO value, avoids indexing).
 */
add_filter( 'wp_robots', function ( $robots ) {
	if ( is_page( 'thank-you' ) ) {
		$robots['noindex']  = true;
		$robots['nofollow'] = true;
		unset( $robots['index'], $robots['follow'] );
	}
	return $robots;
} );
add_filter( 'rank_math/frontend/robots', function ( $robots ) {
	if ( is_page( 'thank-you' ) ) {
		$robots['index'] = 'noindex';
	}
	return $robots;
} );
