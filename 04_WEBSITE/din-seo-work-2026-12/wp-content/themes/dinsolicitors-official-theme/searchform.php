<?php
/**
 * Custom search form, styled for the theme.
 *
 * @package Din_Solicitors
 */

$din_unique = wp_unique_id( 'search-field-' );
?>
<form role="search" method="get" class="din-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>" style="display:flex;gap:10px;">
	<label for="<?php echo esc_attr( $din_unique ); ?>" class="screen-reader-text"><?php esc_html_e( 'Search for:', 'dinsolicitors' ); ?></label>
	<input
		type="search"
		id="<?php echo esc_attr( $din_unique ); ?>"
		class="search-field"
		placeholder="<?php echo esc_attr_x( 'Search services, guides &amp; news…', 'placeholder', 'dinsolicitors' ); ?>"
		value="<?php echo get_search_query(); ?>"
		name="s"
		style="flex:1;border:1px solid #f1e3e2;border-radius:40px;padding:13px 20px;font-family:'Manrope',sans-serif;font-size:15px;outline:none;"
	/>
	<button type="submit" class="search-submit btn-red"><?php echo esc_html_x( 'Search', 'submit button', 'dinsolicitors' ); ?></button>
</form>
