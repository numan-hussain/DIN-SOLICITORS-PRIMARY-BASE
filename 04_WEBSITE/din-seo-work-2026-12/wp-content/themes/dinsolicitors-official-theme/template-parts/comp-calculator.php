<?php
/**
 * Shared compensation-calculator engine (config-driven).
 *
 * Renders a full, SEO-friendly calculator page body from a $args config:
 * banner → step-by-step wizard → indicative estimate → Leadstack lead form
 * (redirects to /thank-you/) → "how it's calculated" → eligibility → FAQ
 * (+ FAQPage schema) → related calculators → legal disclaimer.
 *
 * Estimate figures are indicative general-damages guides (Judicial College
 * Guidelines / the relevant fixed tariff) — never a quote. Every option's
 * bracket/modifiers live in the config; the maths runs in js/comp-calc.js.
 *
 * @package Din_Solicitors
 */

defined( 'ABSPATH' ) || exit;

$cfg = is_array( $args ) ? $args : array();
if ( empty( $cfg['ls_id'] ) ) {
	return;
}

$din_phone = dinsolicitors_phone();
$din_ty    = esc_url_raw( add_query_arg(
	array(
		'lead' => 'calculator',
		'src'  => rawurlencode( $cfg['source'] ),
	),
	home_url( '/thank-you/' )
) );

// Shared wizard engine.
$din_ccjs = get_template_directory() . '/js/comp-calc.js';
wp_enqueue_script( 'din-comp-calc', get_template_directory_uri() . '/js/comp-calc.js', array(), file_exists( $din_ccjs ) ? filemtime( $din_ccjs ) : '1.0', true );

// A relevant animated badge icon per calculator (Font Awesome).
$din_icon_map = array(
	'accident-at-work' => 'fa-helmet-safety',
	'whiplash'         => 'fa-car-burst',
	'criminal-injury'  => 'fa-shield-halved',
	'car-accident'     => 'fa-car-side',
	'dog-bite'         => 'fa-dog',
	'hearing-loss'     => 'fa-ear-listen',
);
$din_icon = 'fa-scale-balanced';
foreach ( $din_icon_map as $din_k => $din_v ) {
	if ( false !== strpos( $cfg['source'], $din_k ) ) {
		$din_icon = $din_v;
		break;
	}
}
?>

<style>
/* ===== Compensation calculator (scoped .cc-) ===== */
.cc-banner{background:radial-gradient(circle at 50% -20%,rgba(154,15,26,.12),transparent 45%),#fbf6f4;padding:64px 24px 40px;text-align:center;}
.cc-banner .eyebrow{font-family:'Jost',sans-serif;font-size:12.5px;letter-spacing:3px;color:#9a6647;text-transform:uppercase;}
.cc-banner h1{font-family:'Jost',sans-serif;font-weight:300;font-size:clamp(30px,4.2vw,46px);line-height:1.1;letter-spacing:-.5px;color:#2c2622;margin:12px 0 14px;}
.cc-banner p{font-family:'Manrope',sans-serif;font-size:18px;line-height:1.7;color:#6d655c;max-width:600px;margin:0 auto 22px;}
.cc-banner .cc-down{display:inline-flex;align-items:center;gap:9px;font-family:'Jost',sans-serif;font-size:15px;color:#fff;background:#9a0f1a;border-radius:40px;padding:13px 26px;text-decoration:none;}
.cc-wrap{max-width:760px;margin:-24px auto 0;padding:0 18px 10px;}
.cc-app{background:#fff;border:1px solid #efe0dd;border-radius:18px;box-shadow:0 30px 70px -40px rgba(120,40,40,.5);padding:26px 26px 30px;position:relative;}
.cc-progress{height:6px;border-radius:6px;background:#f2e6e3;overflow:hidden;margin-bottom:8px;}
.cc-bar{display:block;height:100%;width:0;background:linear-gradient(90deg,#9a0f1a,#c2564b);transition:width .35s ease;}
.cc-stepno{font-family:'Jost',sans-serif;font-size:12px;letter-spacing:1px;color:#b5847c;margin-bottom:16px;}
.cc-q{font-family:'Jost',sans-serif;font-weight:400;font-size:clamp(20px,2.6vw,26px);color:#2c2622;margin:0 0 6px;line-height:1.25;}
.cc-help{font-size:14px;color:#8a8178;margin:0 0 16px;line-height:1.6;}
.cc-opts{display:grid;gap:10px;}
.cc-opt{display:flex;align-items:center;justify-content:space-between;gap:14px;text-align:left;background:#faf7f6;border:1.5px solid #efe0dd;border-radius:12px;padding:16px 18px;font-family:'Manrope',sans-serif;font-size:15.5px;color:#2c2622;cursor:pointer;transition:border-color .18s ease,background .18s ease,transform .05s ease;}
.cc-opt:hover{border-color:#c98f88;background:#fff;}
.cc-opt:active{transform:translateY(1px);}
.cc-opt.is-sel{border-color:#9a0f1a;background:#fff;box-shadow:0 0 0 2px rgba(154,15,26,.12);}
.cc-opt .cc-o-sub{display:block;font-size:12.5px;color:#8a8178;margin-top:3px;}
.cc-opt .cc-arrow{color:#9a0f1a;font-size:17px;flex:none;}
.cc-back{margin-top:16px;background:none;border:none;color:#8a8178;font-family:'Jost',sans-serif;font-size:14px;cursor:pointer;padding:4px 0;}
.cc-back:hover{color:#9a0f1a;}
.cc-result{text-align:center;}
.cc-result-ic{width:70px;height:70px;border-radius:50%;background:#e8f6ee;color:#1f9d55;display:flex;align-items:center;justify-content:center;font-size:32px;margin:0 auto 16px;}
.cc-est-label{font-family:'Jost',sans-serif;font-size:13px;letter-spacing:.5px;color:#9a6647;text-transform:uppercase;}
.cc-est-amount{font-family:'Jost',sans-serif;font-weight:300;font-size:clamp(34px,7vw,50px);letter-spacing:-1px;color:#1f9d55;line-height:1;margin:6px 0 10px;}
.cc-est-note{font-size:12.8px;line-height:1.65;color:#8a8178;max-width:520px;margin:0 auto 20px;}
.cc-form-head{font-family:'Jost',sans-serif;font-size:19px;color:#2c2622;margin:6px 0 4px;}
.cc-form-sub{font-size:14px;color:#6d655c;margin:0 auto 14px;max-width:460px;line-height:1.6;}
.cc-restart{margin-top:12px;background:none;border:none;color:#8a8178;font-family:'Jost',sans-serif;font-size:14px;cursor:pointer;}
.cc-restart:hover{color:#9a0f1a;}
.cc-sec{padding:64px 24px;}
.cc-sec .in{max-width:820px;margin:0 auto;}
.cc-sec h2{font-family:'Jost',sans-serif;font-weight:300;font-size:clamp(26px,3.2vw,34px);color:#2c2622;margin:0 0 20px;text-align:center;}
.cc-sec p{font-family:'Manrope',sans-serif;font-size:15.5px;line-height:1.8;color:#5d564f;margin:0 0 16px;}
.cc-elig{display:grid;gap:12px;max-width:640px;margin:0 auto;}
.cc-elig li{display:flex;gap:12px;align-items:flex-start;background:#faf7f6;border:1px solid #f1e3e2;border-radius:12px;padding:15px 18px;font-size:15px;color:#3a342e;list-style:none;line-height:1.55;}
.cc-elig li i{color:#1f9d55;margin-top:3px;}
.cc-faq{border:1px solid #f1e3e2;border-radius:12px;margin-bottom:12px;background:#fff;}
.cc-faq summary{cursor:pointer;list-style:none;padding:18px 22px;font-family:'Jost',sans-serif;font-size:17px;color:#2c2622;display:flex;justify-content:space-between;gap:14px;align-items:center;}
.cc-faq summary::-webkit-details-marker{display:none;}
.cc-faq summary .s{color:#9a0f1a;font-size:20px;line-height:1;}
.cc-faq .a{padding:0 22px 20px;font-size:15px;line-height:1.75;color:#6d655c;}
.cc-related{display:grid;grid-template-columns:repeat(3,1fr);gap:16px;}
.cc-rel{display:block;background:#fff;border:1px solid #f1e3e2;border-radius:14px;padding:20px;text-decoration:none;transition:transform .2s ease,border-color .2s ease,box-shadow .2s ease;}
.cc-rel:hover{transform:translateY(-3px);border-color:#e0c9b6;box-shadow:0 20px 40px -26px rgba(120,40,40,.35);}
.cc-rel .t{font-family:'Jost',sans-serif;font-size:16px;color:#2c2622;margin:0 0 6px;}
.cc-rel .g{font-family:'Jost',sans-serif;font-size:13px;color:#9a0f1a;}
.cc-disc{max-width:820px;margin:0 auto;font-size:12.5px;line-height:1.7;color:#8a8178;background:#faf7f6;border:1px solid #efe6dc;border-radius:12px;padding:16px 18px;}
@media(max-width:640px){.cc-related{grid-template-columns:1fr;}.cc-app{padding:20px 16px 24px;}.cc-sec{padding:48px 18px;}}
/* form fields read left-aligned even inside the centred result */
.cc-result .leadstack,.cc-result .ls-form,.cc-result .ls-field,.cc-result .ls-consent,.cc-result label{text-align:left;}
/* animated 3D-style hero badge */
.cc-hero-ic{width:82px;height:82px;margin:0 auto 8px;border-radius:22px;background:linear-gradient(145deg,#b3141f,#7d0c14);color:#fff;display:flex;align-items:center;justify-content:center;font-size:33px;box-shadow:0 24px 44px -20px rgba(154,15,26,.7),inset 0 2px 7px rgba(255,255,255,.28);transform:perspective(620px) rotateX(12deg);animation:cc-float 4s ease-in-out infinite;}
@keyframes cc-float{0%,100%{transform:perspective(620px) rotateX(12deg) translateY(0);}50%{transform:perspective(620px) rotateX(12deg) translateY(-8px);}}
.cc-opt{transform-style:preserve-3d;}
.cc-opt:hover{transform:perspective(720px) rotateX(2deg) translateY(-2px);}
.cc-result-ic{transform:perspective(600px) rotateX(10deg);}
/* value meter */
.cc-meter{max-width:360px;margin:2px auto 14px;height:10px;border-radius:10px;background:#ece3df;overflow:hidden;}
.cc-meter span{display:block;height:100%;width:0;border-radius:10px;background:linear-gradient(90deg,#1f9d55,#2fbf6b);transition:width 1.1s cubic-bezier(.2,.8,.2,1);}
.cc-guide{display:inline-block;background:#fff4e0;color:#8a5a00;border:1px solid #f0d49a;border-radius:20px;padding:3px 12px;font-family:'Jost',sans-serif;font-size:11.5px;letter-spacing:.5px;margin-bottom:10px;}
/* ===== credibility / trust bar (scoped .cc-trust) ===== */
.cc-trust{max-width:760px;margin:20px auto 0;padding:0 18px;}
.cc-trust-in{background:#fff;border:1px solid #efe0dd;border-radius:16px;padding:20px 22px;box-shadow:0 22px 55px -42px rgba(120,40,40,.5);animation:cc-rise .6s ease both;}
.cc-trust-top{display:flex;align-items:center;justify-content:space-between;gap:16px 22px;flex-wrap:wrap;}
.cc-sra{display:flex;align-items:center;gap:13px;min-width:0;}
.cc-sra-ic{width:46px;height:46px;flex:none;border-radius:13px;background:linear-gradient(145deg,#b3141f,#7d0c14);color:#fff;display:flex;align-items:center;justify-content:center;font-size:20px;box-shadow:0 12px 24px -14px rgba(154,15,26,.85),inset 0 1px 4px rgba(255,255,255,.25);}
.cc-sra-t{font-family:'Jost',sans-serif;font-size:14.5px;color:#2c2622;line-height:1.3;}
.cc-sra-t small{display:block;font-family:'Manrope',sans-serif;font-size:12.5px;color:#8a8178;margin-top:2px;}
.cc-sra-t a{color:#9a0f1a;text-decoration:none;border-bottom:1px solid rgba(154,15,26,.3);}
.cc-sra-t a:hover{border-bottom-color:#9a0f1a;}
.cc-rv{display:flex;align-items:center;gap:9px;flex-wrap:wrap;}
.cc-rv span{display:flex;align-items:center;justify-content:center;background:#fff;border:1px solid #f1e3e2;border-radius:9px;padding:7px 13px;height:42px;box-sizing:border-box;}
.cc-rv span.gr{background:#00b67a;border-color:#00b67a;}
.cc-trust-chips{display:flex;align-items:center;gap:9px 16px;flex-wrap:wrap;border-top:1px solid #f4e9e6;margin-top:15px;padding-top:14px;}
.cc-trust-chips .c{display:inline-flex;align-items:center;gap:7px;font-family:'Manrope',sans-serif;font-size:13px;color:#4a443d;}
.cc-trust-chips .c i{color:#1f9d55;font-size:13.5px;}
.cc-form-trust{display:flex;align-items:center;justify-content:center;gap:8px;flex-wrap:wrap;font-family:'Manrope',sans-serif;font-size:12.5px;color:#6d655c;margin:0 auto 14px;}
.cc-form-trust i{color:#9a0f1a;}
@keyframes cc-rise{from{opacity:0;transform:translateY(12px);}to{opacity:1;transform:none;}}
@media(max-width:640px){.cc-trust-top{gap:14px;}.cc-sra-t{font-size:13.5px;}}
@media(prefers-reduced-motion:reduce){.cc-hero-ic{animation:none;}.cc-meter span{transition:none;}.cc-opt:hover{transform:none;}.cc-trust-in{animation:none;}}
</style>

<!-- banner -->
<section class="cc-banner">
	<div class="cc-hero-ic"><i class="fa-solid <?php echo esc_attr( $din_icon ); ?>"></i></div>
	<div class="eyebrow"><?php echo esc_html( $cfg['eyebrow'] ); ?></div>
	<h1><?php echo esc_html( $cfg['h1'] ); ?></h1>
	<p><?php echo wp_kses_post( $cfg['lede'] ); ?></p>
	<a class="cc-down" href="#cc-checker"><?php esc_html_e( 'Calculate my estimate', 'dinsolicitors' ); ?> ↓</a>
</section>

<!-- calculator -->
<div class="cc-wrap" id="cc-checker">
	<div class="cc-app" data-comp-calc data-ls="#ls-<?php echo esc_attr( $cfg['ls_id'] ); ?>">
		<div class="cc-progress"><span class="cc-bar"></span></div>
		<div class="cc-stepno"><?php esc_html_e( 'Step 1', 'dinsolicitors' ); ?></div>

		<?php foreach ( $cfg['steps'] as $din_i => $din_step ) : ?>
			<div class="cc-step" data-step="<?php echo (int) ( $din_i + 1 ); ?>"<?php echo $din_i ? ' hidden' : ''; ?>>
				<h3 class="cc-q"><?php echo esc_html( $din_step['q'] ); ?></h3>
				<?php if ( ! empty( $din_step['help'] ) ) : ?><p class="cc-help"><?php echo esc_html( $din_step['help'] ); ?></p><?php endif; ?>
				<div class="cc-opts">
					<?php foreach ( $din_step['opts'] as $din_o ) : ?>
						<button type="button" class="cc-opt"
							data-key="<?php echo esc_attr( $din_step['key'] ); ?>"
							data-val="<?php echo esc_attr( isset( $din_o['val'] ) ? $din_o['val'] : $din_o['l'] ); ?>"
							<?php echo isset( $din_o['lo'] ) ? ' data-lo="' . esc_attr( $din_o['lo'] ) . '"' : ''; ?>
							<?php echo isset( $din_o['hi'] ) ? ' data-hi="' . esc_attr( $din_o['hi'] ) . '"' : ''; ?>
							<?php echo isset( $din_o['mult'] ) ? ' data-mult="' . esc_attr( $din_o['mult'] ) . '"' : ''; ?>
							<?php echo isset( $din_o['add'] ) ? ' data-add="' . esc_attr( $din_o['add'] ) . '"' : ''; ?>>
							<span><?php echo esc_html( $din_o['l'] ); ?><?php echo ! empty( $din_o['sub'] ) ? '<span class="cc-o-sub">' . esc_html( $din_o['sub'] ) . '</span>' : ''; ?></span>
							<span class="cc-arrow">→</span>
						</button>
					<?php endforeach; ?>
				</div>
				<?php if ( $din_i > 0 ) : ?><button type="button" class="cc-back">← <?php esc_html_e( 'Back', 'dinsolicitors' ); ?></button><?php endif; ?>
			</div>
		<?php endforeach; ?>

		<!-- result -->
		<div class="cc-step cc-result" data-step="result" hidden>
			<div class="cc-result-ic"><i class="fa-solid <?php echo esc_attr( $din_icon ); ?>"></i></div>
			<span class="cc-guide"><?php esc_html_e( 'GUIDE ONLY — NOT A QUOTE', 'dinsolicitors' ); ?></span>
			<div class="cc-est-label"><?php esc_html_e( 'Claims like yours are often guided in the region of', 'dinsolicitors' ); ?></div>
			<div class="cc-est-amount">£0 – £0</div>
			<div class="cc-meter"><span></span></div>
			<div class="cc-est-note"><?php echo esc_html( ! empty( $cfg['result_note'] ) ? $cfg['result_note'] : __( 'An indicative guide for the injury itself (general damages), based on the Judicial College Guidelines. Not a quote or a guarantee — every claim is decided on its own facts, and your financial losses are claimed on top. A solicitor will confirm an accurate figure for free.', 'dinsolicitors' ) ); ?></div>
			<div class="cc-form-head"><?php esc_html_e( 'Get your free, no-obligation case review', 'dinsolicitors' ); ?></div>
			<p class="cc-form-sub"><?php esc_html_e( 'Share your details and a specialist solicitor will call you back to confirm what your claim could really be worth.', 'dinsolicitors' ); ?></p>
			<div class="cc-form-trust"><i class="fa-solid fa-lock"></i> <?php esc_html_e( '100% confidential · No Win, No Fee · Regulated by the SRA (No. 8008984)', 'dinsolicitors' ); ?></div>
			<?php
			if ( function_exists( 'leadstack_form' ) ) {
				leadstack_form( array(
					'id'       => $cfg['ls_id'],
					'fields'   => array( 'name', 'phone', 'email', 'message', 'consent', 'marketing' ),
					'submit'   => __( 'Check my claim →', 'dinsolicitors' ),
					'source'   => $cfg['source'],
					'compact'  => true,
					'redirect' => $din_ty,
				) );
			} else {
				echo '<a class="cc-down" href="' . esc_url( home_url( '/make-a-claim/' ) ) . '">' . esc_html__( 'Start your free claim check →', 'dinsolicitors' ) . '</a>';
			}
			?>
			<button type="button" class="cc-restart">↺ <?php esc_html_e( 'Start again', 'dinsolicitors' ); ?></button>
		</div>
	</div>
</div>

<!-- credibility / trust bar -->
<div class="cc-trust">
	<div class="cc-trust-in">
		<div class="cc-trust-top">
			<div class="cc-sra">
				<div class="cc-sra-ic"><i class="fa-solid fa-scale-balanced"></i></div>
				<div class="cc-sra-t"><?php esc_html_e( 'Regulated by the Solicitors Regulation Authority', 'dinsolicitors' ); ?>
					<small>SRA No. 8008984 &middot; <a href="https://www.sra.org.uk/consumers/register/" target="_blank" rel="noopener"><?php esc_html_e( 'Verify on the SRA register ↗', 'dinsolicitors' ); ?></a></small>
				</div>
			</div>
			<div class="cc-rv" aria-label="<?php esc_attr_e( 'Client review platforms', 'dinsolicitors' ); ?>">
				<span><img src="<?php echo esc_url( dinsolicitors_asset( 'assets/img/google-reviews.png' ) ); ?>" alt="<?php esc_attr_e( 'Din Solicitors on Google Reviews', 'dinsolicitors' ); ?>" style="height:22px;width:auto;display:block;" loading="lazy" /></span>
				<span><img src="<?php echo esc_url( dinsolicitors_asset( 'assets/img/trustpilot.png' ) ); ?>" alt="<?php esc_attr_e( 'Din Solicitors on Trustpilot', 'dinsolicitors' ); ?>" style="height:28px;width:auto;display:block;" loading="lazy" /></span>
				<span class="gr"><img src="<?php echo esc_url( dinsolicitors_asset( 'assets/img/reviewsolicitors.png' ) ); ?>" alt="<?php esc_attr_e( 'Din Solicitors on ReviewSolicitors', 'dinsolicitors' ); ?>" style="height:34px;width:auto;display:block;" loading="lazy" /></span>
			</div>
		</div>
		<div class="cc-trust-chips">
			<span class="c"><i class="fa-solid fa-circle-check"></i> <?php esc_html_e( 'No Win, No Fee', 'dinsolicitors' ); ?></span>
			<span class="c"><i class="fa-solid fa-circle-check"></i> <?php esc_html_e( 'Specialist solicitors', 'dinsolicitors' ); ?></span>
			<span class="c"><i class="fa-solid fa-circle-check"></i> <?php esc_html_e( 'England &amp; Wales', 'dinsolicitors' ); ?></span>
			<span class="c"><i class="fa-solid fa-circle-check"></i> <?php esc_html_e( '100% confidential &amp; no obligation', 'dinsolicitors' ); ?></span>
		</div>
	</div>
</div>

<!-- how it's calculated -->
<section class="cc-sec" style="background:#faf6f1;">
	<div class="in">
		<h2><?php echo esc_html( ! empty( $cfg['how_h2'] ) ? $cfg['how_h2'] : __( 'How this compensation is calculated', 'dinsolicitors' ) ); ?></h2>
		<?php foreach ( (array) $cfg['how_p'] as $din_p ) : ?><p><?php echo wp_kses_post( $din_p ); ?></p><?php endforeach; ?>
		<?php if ( ! empty( $cfg['service_url'] ) ) : ?>
			<p style="text-align:center;margin-top:8px;"><a class="cc-down" style="background:#fff;color:#9a0f1a;border:1px solid #e3cdb6;" href="<?php echo esc_url( home_url( $cfg['service_url'] ) ); ?>"><?php echo esc_html( sprintf( __( 'More about %s →', 'dinsolicitors' ), $cfg['service_label'] ) ); ?></a></p>
		<?php endif; ?>
	</div>
</section>

<?php if ( ! empty( $cfg['elig'] ) ) : ?>
<section class="cc-sec" style="background:#fff;">
	<div class="in">
		<h2><?php echo esc_html( ! empty( $cfg['elig_h2'] ) ? $cfg['elig_h2'] : __( 'Do I have a claim?', 'dinsolicitors' ) ); ?></h2>
		<ul class="cc-elig">
			<?php foreach ( $cfg['elig'] as $din_e ) : ?><li><i class="fa-solid fa-circle-check"></i><span><?php echo wp_kses_post( $din_e ); ?></span></li><?php endforeach; ?>
		</ul>
	</div>
</section>
<?php endif; ?>

<!-- FAQ -->
<section class="cc-sec" style="background:#faf6f1;">
	<div class="in">
		<h2><?php echo esc_html( ! empty( $cfg['faq_h2'] ) ? $cfg['faq_h2'] : __( 'Your questions answered', 'dinsolicitors' ) ); ?></h2>
		<?php foreach ( (array) $cfg['faqs'] as $din_f ) : ?>
			<details class="cc-faq">
				<summary><?php echo wp_kses_post( $din_f[0] ); ?><span class="s">+</span></summary>
				<div class="a"><?php echo wp_kses_post( $din_f[1] ); ?></div>
			</details>
		<?php endforeach; ?>
	</div>
</section>

<?php if ( ! empty( $cfg['related'] ) ) : ?>
<section class="cc-sec" style="background:#fff;">
	<div class="in">
		<h2><?php esc_html_e( 'Other free calculators', 'dinsolicitors' ); ?></h2>
		<div class="cc-related">
			<?php foreach ( $cfg['related'] as $din_r ) : ?>
				<a class="cc-rel" href="<?php echo esc_url( home_url( $din_r[0] ) ); ?>"><div class="t"><?php echo esc_html( $din_r[1] ); ?></div><span class="g"><?php esc_html_e( 'Calculate →', 'dinsolicitors' ); ?></span></a>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<?php endif; ?>

<!-- disclaimer -->
<section class="cc-sec" style="background:#faf6f1;padding-top:0;">
	<div class="cc-disc">
		<?php esc_html_e( 'This calculator gives a general, indicative guide only and is not legal advice, a valuation or a guarantee. Compensation depends on the full facts and medical evidence, and is decided on a case-by-case basis. Din Solicitors is the trading name of Din & Associates Ltd, authorised and regulated by the Solicitors Regulation Authority (SRA No. 8008984), for clients across England & Wales on a No Win No Fee basis.', 'dinsolicitors' ); ?>
	</div>
</section>

<?php
// FAQPage structured data.
if ( ! empty( $cfg['faqs'] ) ) {
	$din_ld = array( '@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => array() );
	foreach ( $cfg['faqs'] as $din_f ) {
		$din_ld['mainEntity'][] = array(
			'@type'          => 'Question',
			'name'           => wp_strip_all_tags( $din_f[0] ),
			'acceptedAnswer' => array( '@type' => 'Answer', 'text' => wp_strip_all_tags( $din_f[1] ) ),
		);
	}
	echo '<script type="application/ld+json">' . wp_json_encode( $din_ld, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>';
}
