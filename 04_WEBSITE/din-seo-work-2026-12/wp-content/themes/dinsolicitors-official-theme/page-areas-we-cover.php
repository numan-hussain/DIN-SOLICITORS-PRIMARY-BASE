<?php
/**
 * Page template: Areas We Cover (slug: areas-we-cover).
 * Hub for the local "Solicitors in [City]" pages (inc/din-location-pages.php).
 * Lists only cities that have a page: no duplicates, no dead links.
 *
 * @package Din_Solicitors
 */

get_header();

$din_regions = function_exists( 'dinsolicitors_location_regions' ) ? dinsolicitors_location_regions() : array();
$din_photos  = function_exists( 'dinsolicitors_location_photos' ) ? dinsolicitors_location_photos() : array();

get_template_part(
	'template-parts/page-hero',
	null,
	array(
		'crumbs'   => array( array( 'Home', home_url( '/' ) ), array( 'Areas We Cover', '' ) ),
		'eyebrow'  => 'England &amp; Wales',
		'h1'       => 'Areas We Cover',
		'subtitle' => 'No Win No Fee solicitors for people across England &amp; Wales',
		'cta_title' => 'Free, no-obligation eligibility check',
		'cta_text'  => 'Tell us what happened and we’ll tell you, honestly, whether you can claim. No Win No Fee: nothing to pay upfront.',
		'desc'     => 'Din Solicitors is based in Halifax, West Yorkshire, and acts for clients in towns and cities across <strong>England &amp; Wales</strong>: housing disrepair, personal injury, road traffic accidents, accidents at work, military claims and debt recovery. Choose your area below.',
	)
);
?>

<section style="padding:56px 48px 24px;">
	<div class="wrap-pad" style="max-width:820px;margin:0 auto;">
		<p style="font-family:'Manrope',sans-serif;font-size:16.5px;line-height:1.8;color:#6d655c;margin:0 0 16px;">Wherever you live, you can make a claim with us without visiting an office. We work by phone, email and post, arrange any medical examination close to home, and keep you updated throughout. Each local page below explains how we help people in that area, the districts we cover, and the local issues we see most often.</p>
	</div>
</section>

<section style="padding:24px 48px 64px;">
	<div class="wrap-pad" style="max-width:1100px;margin:0 auto;">
		<?php foreach ( $din_regions as $din_region => $din_cities ) : ?>
			<h2 style="font-family:'Jost',sans-serif;font-weight:300;font-size:28px;color:#2c2622;margin:34px 0 16px;"><?php echo esc_html( $din_region ); ?></h2>
			<div class="grid-3" style="display:grid;grid-template-columns:repeat(3,1fr);gap:20px;">
				<?php foreach ( $din_cities as $din_slug => $din_label ) : ?>
					<?php
					$din_card = 'assets/pages/' . $din_slug . '/' . $din_slug . '-card.webp';
					$din_has  = file_exists( get_template_directory() . '/' . $din_card );
					?>
					<a href="<?php echo esc_url( home_url( '/' . $din_slug . '/' ) ); ?>" class="hov-card" style="display:block;background:#fff;border:1px solid #ead7d5;border-radius:16px;overflow:hidden;text-decoration:none;">
						<?php if ( $din_has ) : ?>
							<img src="<?php echo esc_url( get_template_directory_uri() . '/' . $din_card ); ?>" alt="<?php echo esc_attr( isset( $din_photos[ $din_slug ] ) ? $din_photos[ $din_slug ]['alt'] : $din_label ); ?>" width="600" height="400" loading="lazy" style="display:block;width:100%;height:auto;aspect-ratio:3/2;object-fit:cover;">
						<?php endif; ?>
						<span style="display:flex;justify-content:space-between;align-items:center;padding:16px 20px;font-family:'Jost',sans-serif;font-size:18px;color:#2c2622;">Solicitors in <?php echo esc_html( $din_label ); ?> <span style="color:#9a0f1a;">→</span></span>
					</a>
				<?php endforeach; ?>
			</div>
		<?php endforeach; ?>
	</div>
</section>

<section style="background:#fdf8f7;padding:64px 48px;">
	<div class="wrap-pad" style="max-width:820px;margin:0 auto;">
		<h2 style="font-family:'Jost',sans-serif;font-weight:300;font-size:30px;color:#2c2622;margin:0 0 16px;">Don’t see your town?</h2>
		<p style="font-family:'Manrope',sans-serif;font-size:16.5px;line-height:1.8;color:#6d655c;margin:0 0 16px;">We act for clients everywhere in England &amp; Wales, not only the places listed here. Whether you need help with <a href="<?php echo esc_url( home_url( '/services/tenant-housing/housing-disrepair-claim/' ) ); ?>" style="color:#9a0f1a;">housing disrepair</a>, a <a href="<?php echo esc_url( home_url( '/services/personal-injury/' ) ); ?>" style="color:#9a0f1a;">personal injury claim</a>, a <a href="<?php echo esc_url( home_url( '/services/personal-injury/road-traffic-accident/' ) ); ?>" style="color:#9a0f1a;">road traffic accident</a> or an <a href="<?php echo esc_url( home_url( '/services/personal-injury/accident-at-work/' ) ); ?>" style="color:#9a0f1a;">accident at work</a>, get in touch and we will tell you honestly whether we can help.</p>
	</div>
</section>

<section style="background:linear-gradient(120deg,#9a0f1a,#7d0c14);padding:56px 48px;text-align:center;">
	<div class="wrap-pad" style="max-width:700px;margin:0 auto;">
		<h2 style="font-family:'Jost',sans-serif;font-weight:300;font-size:32px;color:#fff;margin:0 0 12px;">Find out if you can claim</h2>
		<p style="font-family:'Manrope',sans-serif;font-size:16px;color:rgba(255,255,255,0.88);margin:0 0 24px;">A free, no-obligation eligibility check. No Win No Fee: nothing to pay upfront.</p>
		<a href="<?php echo esc_url( home_url( '/make-a-claim/' ) ); ?>" style="font-family:'Jost',sans-serif;font-size:15px;color:#9a0f1a;background:#fff;border-radius:40px;padding:15px 30px;text-decoration:none;">Start your claim →</a>
	</div>
</section>

<section style="padding:0 48px 40px;">
	<div class="wrap-pad" style="max-width:1100px;margin:0 auto;font-family:'Manrope',sans-serif;font-size:11.5px;line-height:1.7;color:#9a9087;">
		Photos (cropped), via Wikimedia Commons:
		<?php
		$din_bits = array();
		foreach ( $din_photos as $din_ph ) {
			$din_bits[] = esc_html( $din_ph['title'] ) . ' by ' . esc_html( $din_ph['author'] ) . ' (<a href="' . esc_url( $din_ph['source'] ) . '" rel="nofollow noopener" target="_blank" style="color:#9a9087;">source</a>, <a href="' . esc_url( $din_ph['licence_url'] ) . '" rel="nofollow noopener license" target="_blank" style="color:#9a9087;">' . esc_html( $din_ph['licence'] ) . '</a>)';
		}
		echo implode( '; ', $din_bits ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above.
		?>
	</div>
</section>

<?php
get_footer();
