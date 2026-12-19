<?php
/**
 * Template Name: Location Page
 *
 * Local "Solicitors in [City]" page. Config in inc/din-location-pages.php, keyed
 * by page slug. The editor content (post_content) is the page's unique intro.
 *
 * NOTE: the "Template Name" header is REQUIRED so WordPress registers this as a
 * selectable template (otherwise Quick Edit resets it).
 *
 * Banner photo: assets/pages/<slug>/<slug>-banner.webp (auto-resolved by
 * page-hero). Credit shown below the hero from dinsolicitors_location_photos().
 *
 * British English. England & Wales.
 *
 * @package Din_Solicitors
 */

get_header();

$din_slug = get_post_field( 'post_name', get_the_ID() );
$din_cfg  = function_exists( 'dinsolicitors_location_config' ) ? dinsolicitors_location_config( $din_slug ) : null;

if ( ! $din_cfg ) {
	while ( have_posts() ) {
		the_post();
		echo '<div style="max-width:820px;margin:60px auto;padding:0 24px;">' . wp_kses_post( get_the_content() ) . '</div>';
	}
	get_footer();
	return;
}

$din_phone  = dinsolicitors_phone();
$din_city   = $din_cfg['city'];
$din_svcs   = dinsolicitors_location_service_urls();
$din_photos = function_exists( 'dinsolicitors_location_photos' ) ? dinsolicitors_location_photos() : array();
$din_photo  = isset( $din_photos[ $din_slug ] ) ? $din_photos[ $din_slug ] : null;
$din_all    = dinsolicitors_location_all();
$din_hub    = get_page_by_path( 'areas-we-cover' );
$din_hub_url = $din_hub ? get_permalink( $din_hub ) : home_url( '/areas-we-cover/' );

$din_crumbs = array( array( 'Home', home_url( '/' ) ) );
$din_crumbs[] = array( 'Areas We Cover', $din_hub_url );
$din_crumbs[] = array( 'Solicitors in ' . $din_city, '' );

get_template_part(
	'template-parts/page-hero',
	null,
	array(
		'crumbs'     => $din_crumbs,
		'eyebrow'    => $din_cfg['eyebrow'],
		'h1'         => 'Solicitors in ' . $din_city,
		'subtitle'   => $din_cfg['subtitle'],
		'desc'       => $din_cfg['desc'],
		'cta_title'  => 'Free, no-obligation eligibility check',
		'cta_text'   => 'Tell us what happened and we’ll tell you, honestly, whether you can claim. No Win No Fee: nothing to pay upfront.',
		'banner_alt' => $din_photo ? $din_photo['alt'] : 'Solicitors in ' . $din_city,
	)
);

$din_h2 = "font-family:'Jost',sans-serif;font-weight:300;font-size:32px;color:#2c2622;margin:0 0 16px;";
$din_p  = "font-family:'Manrope',sans-serif;font-size:16.5px;line-height:1.8;color:#6d655c;margin:0 0 16px;";
?>
<style>.din-loc a{color:#9a0f1a;text-decoration:underline;text-underline-offset:3px;}</style>

<?php if ( $din_photo ) : ?>
<div class="wrap-pad" style="max-width:1100px;margin:0 auto;padding:8px 48px 0;font-family:'Manrope',sans-serif;font-size:11.5px;color:#9a9087;text-align:right;">
	Photo: <?php echo esc_html( $din_photo['title'] ); ?> by <?php echo esc_html( $din_photo['author'] ); ?>, <a href="<?php echo esc_url( $din_photo['source'] ); ?>" rel="nofollow noopener" target="_blank" style="color:#9a9087;">Wikimedia Commons</a>, <a href="<?php echo esc_url( $din_photo['licence_url'] ); ?>" rel="nofollow noopener license" target="_blank" style="color:#9a9087;"><?php echo esc_html( $din_photo['licence'] ); ?></a> (cropped)
</div>
<?php endif; ?>

<section style="padding:56px 48px;">
	<div class="wrap-pad din-loc-intro" style="max-width:820px;margin:0 auto;">
		<h2 style="<?php echo esc_attr( $din_h2 ); ?>">Helping people in <?php echo esc_html( $din_city ); ?></h2>
		<div style="<?php echo esc_attr( $din_p ); ?>">
			<?php
			while ( have_posts() ) {
				the_post();
				the_content();
			}
			?>
		</div>
	</div>
</section>

<section style="background:#fdf8f7;padding:64px 48px;">
	<div class="wrap-pad" style="max-width:1100px;margin:0 auto;">
		<h2 style="text-align:center;font-family:'Jost',sans-serif;font-weight:300;font-size:34px;color:#2c2622;margin:0 0 36px;">How we help people in <?php echo esc_html( $din_city ); ?></h2>
		<div class="grid-3" style="display:grid;grid-template-columns:repeat(3,1fr);gap:20px;">
			<?php foreach ( $din_cfg['services'] as $din_key => $din_line ) : ?>
				<?php if ( empty( $din_svcs[ $din_key ] ) ) { continue; } ?>
				<a href="<?php echo esc_url( home_url( $din_svcs[ $din_key ][1] ) ); ?>" class="hov-card" style="display:block;background:#fff;border:1px solid #f1e3e2;border-radius:16px;padding:26px 24px;text-decoration:none;">
					<h3 style="font-family:'Jost',sans-serif;font-weight:400;font-size:19px;color:#2c2622;margin:0 0 8px;"><?php echo esc_html( $din_svcs[ $din_key ][0] . ' in ' . $din_city ); ?></h3>
					<p style="font-family:'Manrope',sans-serif;font-size:14px;line-height:1.65;color:#6d655c;margin:0 0 14px;"><?php echo esc_html( $din_line ); ?></p>
					<span style="font-family:'Jost',sans-serif;font-size:14px;color:#9a0f1a;">Learn more →</span>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="din-loc" style="padding:64px 48px;">
	<div class="wrap-pad" style="max-width:820px;margin:0 auto;">
		<?php foreach ( $din_cfg['local'] as $din_l ) : ?>
			<h2 style="<?php echo esc_attr( $din_h2 ); ?>margin-top:8px;"><?php echo esc_html( $din_l[0] ); ?></h2>
			<p style="<?php echo esc_attr( $din_p ); ?>margin-bottom:34px;"><?php echo wp_kses_post( $din_l[1] ); ?></p>
		<?php endforeach; ?>
	</div>
</section>

<section style="background:#fdf8f7;padding:64px 48px;">
	<div class="wrap-pad" style="max-width:960px;margin:0 auto;">
		<h2 style="<?php echo esc_attr( $din_h2 ); ?>text-align:center;">Areas we cover in and around <?php echo esc_html( $din_city ); ?></h2>
		<p style="<?php echo esc_attr( $din_p ); ?>text-align:center;"><?php echo esc_html( $din_cfg['areas_p'] ); ?></p>
		<ul style="list-style:none;padding:0;margin:24px 0 0;display:flex;flex-wrap:wrap;gap:10px;justify-content:center;">
			<?php foreach ( $din_cfg['areas'] as $din_a ) : ?>
				<li style="font-family:'Manrope',sans-serif;font-size:14.5px;color:#2c2622;background:#fff;border:1px solid #ead7d5;border-radius:40px;padding:8px 16px;"><?php echo esc_html( $din_a ); ?></li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

<section style="padding:64px 48px;">
	<div class="wrap-pad" style="max-width:820px;margin:0 auto;">
		<h2 style="<?php echo esc_attr( $din_h2 ); ?>">How it works, without visiting an office</h2>
		<p style="<?php echo esc_attr( $din_p ); ?>">Our office is in Halifax, West Yorkshire, but you do not need to travel to us. We act for clients in <?php echo esc_html( $din_city ); ?> by phone, email and post:</p>
		<ol style="font-family:'Manrope',sans-serif;font-size:16px;line-height:1.8;color:#6d655c;padding-left:22px;margin:0 0 16px;">
			<li><strong>Tell us what happened.</strong> Call <a href="tel:<?php echo esc_attr( $din_phone['tel'] ); ?>" style="color:#9a0f1a;"><?php echo esc_html( $din_phone['display'] ); ?></a> or <a href="<?php echo esc_url( home_url( '/make-a-claim/' ) ); ?>" style="color:#9a0f1a;">start your claim online</a>.</li>
			<li><strong>We check your claim</strong> and explain your options in plain English, with no obligation.</li>
			<li><strong>We gather the evidence</strong>, such as photos, repair records or your medical records from <?php echo esc_html( $din_cfg['hospital'] ); ?>, and arrange any medical examination near you.</li>
			<li><strong>We deal with the other side</strong> and keep you updated until your claim is settled.</li>
		</ol>
	</div>
</section>

<section class="din-loc" style="background:#fdf8f7;padding:64px 48px;">
	<div class="wrap-pad" style="max-width:820px;margin:0 auto;">
		<h2 style="font-family:'Jost',sans-serif;font-weight:300;font-size:34px;color:#2c2622;margin:0 0 26px;text-align:center;">Solicitors in <?php echo esc_html( $din_city ); ?>: your questions answered</h2>
		<?php foreach ( $din_cfg['faqs'] as $din_f ) : ?>
			<details style="border:1px solid #f1e3e2;border-radius:12px;margin-bottom:12px;background:#fff;">
				<summary style="cursor:pointer;list-style:none;padding:18px 22px;font-family:'Jost',sans-serif;font-size:17px;color:#2c2622;display:flex;justify-content:space-between;align-items:center;gap:14px;"><?php echo wp_kses_post( $din_f[0] ); ?><span style="color:#9a0f1a;font-size:20px;line-height:1;">+</span></summary>
				<div style="padding:0 22px 20px;font-family:'Manrope',sans-serif;font-size:15.5px;line-height:1.75;color:#6d655c;"><?php echo wp_kses_post( $din_f[1] ); ?></div>
			</details>
		<?php endforeach; ?>
	</div>
	<?php
	$din_ld = array( '@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => array() );
	foreach ( $din_cfg['faqs'] as $din_f ) {
		$din_ld['mainEntity'][] = array( '@type' => 'Question', 'name' => wp_strip_all_tags( $din_f[0] ), 'acceptedAnswer' => array( '@type' => 'Answer', 'text' => wp_strip_all_tags( $din_f[1] ) ) );
	}
	echo '<script type="application/ld+json">' . wp_json_encode( $din_ld, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>';

	$din_served = array();
	foreach ( $din_cfg['served'] as $din_s ) {
		$din_served[] = array( '@type' => 'Place', 'name' => $din_s );
	}
	$din_lb = array(
		'@context'    => 'https://schema.org',
		'@type'       => 'LegalService',
		'name'        => 'Din Solicitors',
		'description' => 'Solicitors acting for clients in ' . $din_city . ': housing disrepair, personal injury, road traffic and accident at work claims on a No Win No Fee basis. Office in Halifax, West Yorkshire.',
		'url'         => get_permalink(),
		'telephone'   => $din_phone['display'],
		'areaServed'  => $din_served,
		'address'     => array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => 'Venture House',
			'addressLocality' => 'Halifax',
			'addressRegion'   => 'West Yorkshire',
			'postalCode'      => 'HX1 1HS',
			'addressCountry'  => 'GB',
		),
	);
	echo '<script type="application/ld+json">' . wp_json_encode( $din_lb, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>';
	?>
</section>

<section style="padding:56px 48px;">
	<div class="wrap-pad" style="max-width:960px;margin:0 auto;text-align:center;">
		<h2 style="<?php echo esc_attr( $din_h2 ); ?>">Nearby areas we cover</h2>
		<div style="display:flex;flex-wrap:wrap;gap:12px;justify-content:center;margin:20px 0 18px;">
			<?php foreach ( $din_cfg['nearby'] as $din_n ) : ?>
				<?php
				if ( 'solicitors-halifax' === $din_n ) {
					$din_label = 'Halifax';
				} elseif ( isset( $din_all[ $din_n ] ) ) {
					$din_label = $din_all[ $din_n ]['city'];
				} else {
					continue;
				}
				?>
				<a href="<?php echo esc_url( home_url( '/' . $din_n . '/' ) ); ?>" class="hov-card" style="font-family:'Jost',sans-serif;font-size:15px;color:#2c2622;background:#fff;border:1px solid #ead7d5;border-radius:40px;padding:10px 20px;text-decoration:none;">Solicitors in <?php echo esc_html( $din_label ); ?></a>
			<?php endforeach; ?>
		</div>
		<a href="<?php echo esc_url( $din_hub_url ); ?>" style="font-family:'Jost',sans-serif;font-size:15px;color:#9a0f1a;">See all areas we cover across England &amp; Wales →</a>
	</div>
</section>

<section style="background:linear-gradient(120deg,#9a0f1a,#7d0c14);padding:56px 48px;text-align:center;">
	<div class="wrap-pad" style="max-width:700px;margin:0 auto;">
		<h2 style="font-family:'Jost',sans-serif;font-weight:300;font-size:32px;color:#fff;margin:0 0 12px;">Need a solicitor in <?php echo esc_html( $din_city ); ?>?</h2>
		<p style="font-family:'Manrope',sans-serif;font-size:16px;color:rgba(255,255,255,0.88);margin:0 0 24px;">A free, no-obligation eligibility check. No Win No Fee: nothing to pay upfront, and our agreed fee only applies if your claim succeeds.</p>
		<a href="<?php echo esc_url( home_url( '/make-a-claim/' ) ); ?>" style="font-family:'Jost',sans-serif;font-size:15px;color:#9a0f1a;background:#fff;border-radius:40px;padding:15px 30px;text-decoration:none;">Start your claim →</a>
	</div>
</section>

<?php
get_footer();
