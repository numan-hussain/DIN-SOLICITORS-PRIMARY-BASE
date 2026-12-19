<?php
/**
 * Plugin Name: Din Solicitors — SEO sitemap fixes
 * Description: (1) Stops Rank Math serving a stale cached XML sitemap: posts published
 *              since 6 Nov 2026 were missing from post-sitemap.xml and its lastmod dates
 *              were frozen at 28 Oct. (2) Keeps noindex and redirecting URLs (/campaign/…,
 *              /thank-you/) out of the sitemap, because the theme sets their noindex at
 *              render time, which Rank Math's sitemap builder cannot see.
 *              Runs as an mu-plugin so it is independent of theme deploys.
 * Author:      Devute
 * Version:     1.0.0
 *
 * Found in the 7 Dec 2026 SEO pass. Not runtime-tested; check the sitemap after upload.
 */

defined( 'ABSPATH' ) || exit;

/*
 * 1. Build the sitemap fresh on each request instead of from Rank Math's transient cache.
 *    The site has about 160 URLs, so the cost per request is small, and sitemap requests
 *    are rare (search engine crawlers only).
 */
add_filter( 'rank_math/sitemap/enable_caching', '__return_false' );

/**
 * Paths that must never appear in the XML sitemap: paid-ad landing pages (noindex),
 * the form thank-you page (noindex) and the /campaign/ parent (301 to the home page).
 *
 * @return string[] Root-relative path prefixes.
 */
function din_seo_sitemap_excluded_prefixes() {
	return array( '/campaign/', '/thank-you/' );
}

/*
 * 2. Drop excluded entries. Rank Math calls this filter for every URL entry; returning
 *    false removes it. $url['loc'] holds the absolute URL.
 */
add_filter(
	'rank_math/sitemap/entry',
	function ( $url, $type, $object ) {
		if ( ! is_array( $url ) || empty( $url['loc'] ) ) {
			return $url;
		}
		$path = wp_parse_url( $url['loc'], PHP_URL_PATH );
		$path = '/' . trim( (string) $path, '/' ) . '/';
		foreach ( din_seo_sitemap_excluded_prefixes() as $prefix ) {
			if ( 0 === strpos( $path, $prefix ) ) {
				return false;
			}
		}
		return $url;
	},
	10,
	3
);
