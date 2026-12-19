<?php
/**
 * Plugin Name: Din Solicitors — Legacy URL Redirects
 * Description: 301 redirects from old Elementor/legacy URLs that now 404 after the
 *              site rebuild to their closest equivalent on the new site. Recovers the
 *              SEO equity (rankings + backlinks) lost in the relaunch. Runs as an
 *              mu-plugin so it loads before the theme and regular plugins, takes
 *              precedence, and is always active. Built from a Google Search Console
 *              16-month audit (50 ranking URLs found 404ing).
 * Author:      Devute
 * Version:     1.0.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * old path => new path. Both root-relative with leading + trailing slash, lowercase.
 * Only URLs that currently 404 are listed; anything already redirected elsewhere is
 * deliberately omitted so this never conflicts with existing rules.
 *
 * @return array<string,string>
 */
function din_legacy_redirect_map() {
	return array(
		// ---- Old /our-services/ tree -> new /services/ tree ----
		'/our-services/'                                                              => '/services/',
		'/our-services/personal-injury/specialist-injury-claims/catastrophic-injury/' => '/services/personal-injury/specialist-injury/catastrophic-injury-claim/',
		'/our-services/personal-injury/specialist-injury-claims/'                     => '/services/personal-injury/specialist-injury/',
		'/our-services/personal-injury/accident-injury-at-work/'                      => '/services/personal-injury/accident-at-work/',
		'/our-services/personal-injury/road-traffic-accident-injury/'                 => '/services/personal-injury/road-traffic-accident/',
		'/our-services/personal-injury/accident-injury-in-a-public-place/'            => '/services/personal-injury/accident-in-a-public-place/',
		'/our-services/personal-injury/criminal-injury-claim/'                        => '/services/personal-injury/criminal-injury/',
		'/our-services/personal-injury/noise-induced-hearing-loss/'                   => '/services/personal-injury/accident-at-work/',
		'/our-services/tenant-housing-claim/'                                         => '/services/tenant-housing/',
		'/our-services/tenant-housing-claim/housing-disrepair/'                       => '/services/tenant-housing/housing-disrepair-claim/',
		'/our-services/tenant-housing-claim/housing-disrepair-make-claim/'            => '/services/tenant-housing/housing-disrepair-claim/',
		'/our-services/medical-negligence/'                                           => '/services/',
		'/our-services/road-traffic-accident-losses/debt-recovery/'                   => '/services/debt-recovery/',
		'/our-services/road-traffic-accident-losses/credit-hire/'                     => '/services/road-traffic-accident-losses/',
		'/our-services/debt-recovery-action/'                                         => '/services/debt-recovery/',
		'/our-services/data-breach-loss/'                                             => '/services/',
		'/our-services/data-breach-loss/mod-data-breach/'                             => '/services/',

		// ---- Moved pages (2026-10-11) ----
		'/services/personal-injury/criminal-injury/broken-bone-claim/'                => '/services/personal-injury/specialist-injury/broken-bone-claim/',

		// ---- Removed pages -> closest relevant page ----
		'/our-fees/'                                                                  => '/no-win-no-fee-solicitors/',
		'/services/personal-injury/accident-at-work/military-injury-claim/'           => '/services/military-personnel/',

		// ---- Old blog posts / pages -> closest relevant page ----
		'/housing-disrepair-in-the-uk-what-it-is-claims-and-compensation-explained/'  => '/services/tenant-housing/housing-disrepair-claim/',
		'/allocation-rules-and-costs-for-disrepair-cases/'                            => '/services/tenant-housing/housing-disrepair-claim/',
		'/understanding-your-rights-the-housing-disrepair-claim-process-explained/'   => '/services/tenant-housing/housing-disrepair-claim/',
		'/our-expert-explains-how-to-make-a-housing-disrepair-claim/'                 => '/services/tenant-housing/housing-disrepair-claim/',
		'/application-for-injunction-defective-premises/'                             => '/services/tenant-housing/housing-disrepair-claim/',
		'/revisiting-the-tragic-case-of-awaab-ishak/'                                 => '/services/tenant-housing/housing-disrepair-claim/',
		'/housing-disrepair-compensation-checker/'                                    => '/services/tenant-housing/housing-disrepair-claim/',
		'/what-is-credit-hire/'                                                       => '/services/road-traffic-accident-losses/',
		'/car-credit-hire/'                                                           => '/services/road-traffic-accident-losses/',
		'/the-burden-of-financial-disclosure-in-credit-hire-cases-a-cost-bearing-exercise/' => '/services/road-traffic-accident-losses/',
		'/new-criteria-required-for-valid-credit-hire-recovery-applications/'         => '/services/road-traffic-accident-losses/',
		'/personal-injury-claims-in-the-uk-guide-to-accident-workplace-injuries/'     => '/services/personal-injury/',
		'/personal-injury-claims-after-the-reforms-from-31st-may-2021/'               => '/services/personal-injury/',
		'/recoverability-of-translation-fees-in-personal-injury-cases/'              => '/services/personal-injury/',
		'/personal-injury-compensation-calculator/'                                   => '/personal-injury-claim-calculator/',
		'/what-now-for-smart-motorways/'                                              => '/services/personal-injury/road-traffic-accident/',
		'/finding-myself-through-my-career/'                                          => '/career/',
		'/uk-ministry-of-defence-admits-more-afghan-data-breaches/'                   => '/services/military-personnel/',
		'/successful-resolution-of-a-high-value-personal-injury-claim/'               => '/case-studies/',
		'/nihl/'                                                                      => '/services/personal-injury/accident-at-work/',
		'/claim/nihl/'                                                                => '/services/personal-injury/accident-at-work/',
		'/noise-induced-hearing-loss-nihl-causes-statistics-diagnosis/'               => '/services/personal-injury/accident-at-work/',
		'/category/noise-induced-hearing-loss/'                                       => '/services/personal-injury/accident-at-work/',
		'/make-a-claim/commercial-services-claim/'                                    => '/services/debt-recovery/',
		'/spring-detox-and-inspiration/'                                              => '/news/',
		'/well-being-in-the-garden/'                                                  => '/news/',
		'/landing-page-1/'                                                            => '/',
		'/landing-page-cosmoshanu/'                                                   => '/',
	);
}

/**
 * Fallback for legacy URLs that are NOT in the explicit map above.
 *
 * Scoped deliberately to the old URL trees only ( /our-services/ and /claim/ ),
 * so it can never interfere with a current URL. Takes the last slug segment and
 * looks for a matching published page, trying the naming variations used in the
 * rebuild (e.g. old "dog-bite-injury" -> new "dog-bite-injury-claim"). If no page
 * matches, it sends the visitor to the closest section hub rather than a 404.
 *
 * @param string $path Lower-cased request path with a trailing slash.
 * @return string|false New root-relative path, or false to leave it alone.
 */
function din_legacy_redirect_fallback( $path ) {
	$prefixes = array( '/our-services/', '/claim/' );
	$matched  = false;
	foreach ( $prefixes as $p ) {
		if ( 0 === strpos( $path, $p ) ) {
			$matched = true;
			break;
		}
	}
	if ( ! $matched ) {
		return false;
	}

	$segments = array_values( array_filter( explode( '/', $path ) ) );
	$slug     = end( $segments );
	if ( ! $slug ) {
		return '/services/';
	}

	// Try the slug as-is, then the suffix variants used by the new site.
	$candidates = array( $slug );
	foreach ( array( '-claim', '-claims', '-injury-claim', '-accident-claim' ) as $suffix ) {
		$candidates[] = $slug . $suffix;
	}
	// And the reverse: old slug already had a suffix the new one drops.
	foreach ( array( '-claim', '-claims', '-injury' ) as $suffix ) {
		if ( substr( $slug, -strlen( $suffix ) ) === $suffix ) {
			$candidates[] = substr( $slug, 0, -strlen( $suffix ) );
		}
	}

	foreach ( array_unique( $candidates ) as $try ) {
		$page = get_posts( array(
			'post_type'        => 'page',
			'post_status'      => 'publish',
			'name'             => sanitize_title( $try ),
			'numberposts'      => 1,
			'fields'           => 'ids',
			'suppress_filters' => false,
		) );
		if ( $page ) {
			$rel = wp_make_link_relative( get_permalink( (int) $page[0] ) );
			if ( $rel && untrailingslashit( $rel ) !== untrailingslashit( $path ) ) {
				return $rel;
			}
		}
	}

	// Nothing matched — send them to the most relevant hub we can infer.
	$hubs = array(
		'housing'         => '/services/tenant-housing/',
		'tenant'          => '/services/tenant-housing/',
		'disrepair'       => '/services/tenant-housing/',
		'debt'            => '/services/debt-recovery/',
		'military'        => '/services/military-personnel/',
		'personal-injury' => '/services/personal-injury/',
		'accident'        => '/services/personal-injury/',
		'injury'          => '/services/personal-injury/',
	);
	foreach ( $hubs as $needle => $hub ) {
		if ( false !== strpos( $path, $needle ) ) {
			return $hub;
		}
	}
	return '/services/';
}

/**
 * Perform the 301 as early as possible on the front end.
 */
function din_do_legacy_redirect() {
	if ( is_admin() || ( defined( 'DOING_AJAX' ) && DOING_AJAX ) || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
		return;
	}

	$req = isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
	$path = wp_parse_url( $req, PHP_URL_PATH );
	if ( empty( $path ) ) {
		return;
	}

	$path = strtolower( $path );
	// Normalise to a trailing slash unless it's a real file (has an extension).
	if ( '/' !== substr( $path, -1 ) && ! preg_match( '/\.[a-z0-9]{2,5}$/', $path ) ) {
		$path .= '/';
	}

	$map = din_legacy_redirect_map();
	if ( ! isset( $map[ $path ] ) ) {
		// Safety net: the map above came from a GSC audit, so it only covers URLs
		// that were ranking at that moment. Any OTHER old URL under the legacy
		// trees would still 404 and lose its equity. Resolve those by their last
		// slug segment, falling back to the section hub.
		$fallback = din_legacy_redirect_fallback( $path );
		if ( ! $fallback ) {
			return;
		}
		$map[ $path ] = $fallback;
	}

	$target = home_url( $map[ $path ] );
	// Guard against accidental self-redirect loops.
	if ( untrailingslashit( $target ) === untrailingslashit( home_url( $path ) ) ) {
		return;
	}

	wp_redirect( esc_url_raw( $target ), 301 ); // phpcs:ignore WordPress.Security.SafeRedirect
	exit;
}
add_action( 'template_redirect', 'din_do_legacy_redirect', 1 );
