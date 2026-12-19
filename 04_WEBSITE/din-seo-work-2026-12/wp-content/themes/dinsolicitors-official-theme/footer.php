<?php
/**
 * The footer: light multi-tier footer (brand + newsletter, link columns,
 * accreditations with the live SRA badge, regulatory disclaimer, bottom bar),
 * the floating WhatsApp button, the mobile drawer and the mobile bottom action bar.
 *
 * @package Din_Solicitors
 */

$din_phone = dinsolicitors_phone();
$din_home  = esc_url( home_url( '/' ) );
?>

<style>
  .din-foot{background:#fbf4f3;color:#6d655c;position:relative;}
  .din-foot .din-fhead{font-family:'Jost',sans-serif;font-size:12.5px;letter-spacing:2px;color:#2c2622;margin-bottom:22px;}
  .din-ai-btn{display:inline-flex;align-items:center;gap:8px;background:#fff;border:1px solid #f1e3e2;border-radius:40px;padding:9px 16px;font-family:'Jost',sans-serif;font-size:13.5px;color:#3a342e;text-decoration:none;transition:border-color .2s ease,color .2s ease,transform .2s ease,box-shadow .2s ease;}
  .din-ai-btn:hover{border-color:var(--ai);color:var(--ai);transform:translateY(-2px);box-shadow:0 10px 22px -14px var(--ai);}
  .din-ai-btn:focus-visible{outline:2px solid var(--ai);outline-offset:2px;}
  .din-ai-ic{display:inline-flex;color:var(--ai);}
  @media(max-width:600px){ .din-ai{padding:22px 24px !important;} .din-ai-btn{font-size:12.5px;padding:8px 13px;} }
  @media(prefers-reduced-motion:reduce){ .din-ai-btn{transition:none;} }
  .din-foot a.din-flink{color:#6d655c;text-decoration:none;transition:color .15s ease;}
  .din-foot a.din-flink:hover{color:#9a0f1a;text-decoration:none;}
  .din-foot .din-fdiv{border-bottom:1px solid #f1e3e2;}
  .din-foot .din-fsoc{width:40px;height:40px;border:1px solid #e9c6c4;border-radius:50%;display:flex;align-items:center;justify-content:center;color:#9a0f1a;text-decoration:none;font-size:14px;transition:all .15s ease;}
  .din-foot .din-fsoc:hover{background:#9a0f1a;color:#fff;border-color:#9a0f1a;}
  .din-foot .din-chip{border:1px solid #ead9d6;border-radius:8px;padding:9px 16px;font-family:'Jost',sans-serif;font-size:13px;color:#5d564f;background:#fff;}
  .din-foot .din-live{display:inline-flex;align-items:center;gap:8px;font-family:'Manrope',sans-serif;font-size:13px;color:#857c70;}
  .din-foot .din-live .din-live-dot{width:9px;height:9px;border-radius:50%;background:#b3aaa0;flex:none;}
  .din-foot .din-live.is-open .din-live-dot{background:#1faa59;animation:din-pulse 1.8s infinite;}
  .din-foot .din-live.is-open .din-live-text{color:#1a7a44;font-weight:600;}
  @keyframes din-pulse{0%{box-shadow:0 0 0 0 rgba(31,170,89,0.5);}70%{box-shadow:0 0 0 7px rgba(31,170,89,0);}100%{box-shadow:0 0 0 0 rgba(31,170,89,0);}}
  .din-foot .din-fmore{display:flex;flex-wrap:wrap;gap:11px 22px;font-size:13.5px;line-height:1.5;}
  /* ---- context-aware WhatsApp panel ---- */
  /* [hidden] must beat the class display rules below, or the panel can never be hidden. */
  .din-wa-panel[hidden],.din-wa-scrim[hidden]{display:none !important;}
  .din-wa-scrim{position:fixed;inset:0;background:rgba(30,24,22,0.45);z-index:130;}
  .din-wa-panel{position:fixed;right:26px;bottom:96px;z-index:140;width:min(380px,calc(100vw - 32px));max-height:min(76vh,640px);display:flex;flex-direction:column;background:#fff;border-radius:16px;overflow:hidden;box-shadow:0 26px 60px -18px rgba(20,16,14,0.45);font-family:'Manrope',sans-serif;}
  .din-wa-head{display:flex;align-items:flex-start;gap:12px;padding:16px 18px;background:#075E54;color:#fff;}
  .din-wa-badge{width:38px;height:38px;border-radius:50%;background:#fff;display:flex;align-items:center;justify-content:center;flex:none;}
  .din-wa-htext{flex:1;display:flex;flex-direction:column;gap:2px;}
  .din-wa-htext strong{font-family:'Jost',sans-serif;font-weight:500;font-size:16px;}
  .din-wa-htext span{font-size:12.5px;line-height:1.45;color:rgba(255,255,255,0.85);}
  .din-wa-x{background:rgba(255,255,255,0.18);border:none;color:#fff;width:26px;height:26px;border-radius:50%;font-size:18px;line-height:1;cursor:pointer;flex:none;}
  .din-wa-back{background:none;border:none;color:#075E54;font-family:'Jost',sans-serif;font-size:13px;padding:10px 18px 2px;text-align:left;cursor:pointer;}
  .din-wa-list{flex:1;overflow-y:auto;padding:6px 0;}
  .din-wa-item{width:100%;display:flex;align-items:center;justify-content:space-between;gap:14px;background:none;border:none;border-bottom:1px solid #f2ece9;padding:15px 18px;font-family:'Manrope',sans-serif;font-size:14.5px;color:#2c2622;text-align:left;cursor:pointer;transition:background .15s ease;}
  .din-wa-item:hover,.din-wa-item:focus-visible{background:#f3faf6;}
  .din-wa-item i{color:#25D366;font-style:normal;flex:none;}
  .din-wa-go{display:block;margin:12px 18px 6px;background:#25D366;color:#fff;text-align:center;border-radius:40px;padding:13px 18px;font-family:'Jost',sans-serif;font-size:14.5px;text-decoration:none;}
  .din-wa-note{padding:16px 18px;font-size:14px;line-height:1.65;color:#4a443e;background:#fff4e0;border-top:1px solid #f0d49a;border-bottom:1px solid #f0d49a;}
  .din-wa-note a{color:#9a0f1a;}
  .din-wa-foot{border-top:1px solid #f2ece9;padding:12px 18px 14px;background:#fbf8f7;}
  .din-wa-hours{font-size:12.5px;color:#3a342e;font-weight:600;margin-bottom:5px;}
  .din-wa-foot p{font-size:11.5px;line-height:1.5;color:#8a8178;margin:0;}
  .din-wa-foot a{color:#9a0f1a;}
  @media(max-width:520px){ .din-wa-panel{right:12px;left:12px;bottom:88px;width:auto;max-height:74vh;} }
  @media(prefers-reduced-motion:reduce){ .din-wa-item{transition:none;} }
</style>

<!-- ================= FOOTER ================= -->
<footer id="contact" class="din-foot">
  <div style="height:4px;background:linear-gradient(90deg,#9a0f1a 0%, #c9a24b 50%, #9a0f1a 100%);"></div>

  <!-- tier 1: brand + newsletter -->
  <div class="footer-brand grid-2 wrap-pad din-fdiv" style="max-width:1440px;margin:0 auto;display:grid;grid-template-columns:1.25fr 1fr;gap:64px;padding:62px 48px 46px;align-items:center;">
    <div>
      <a href="<?php echo $din_home; ?>" style="display:inline-block;margin-bottom:20px;">
        <picture>
          <source srcset="<?php echo dinsolicitors_asset( 'assets/img/logo.webp' ); ?>" type="image/webp">
          <img src="<?php echo dinsolicitors_asset( 'assets/img/logo.png' ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" width="181" height="48" style="height:48px;width:auto;max-width:100%;display:block;" />
        </picture>
      </a>
      <p style="font-size:16px;line-height:1.7;color:#6d655c;margin:0;max-width:440px;">Trusted No Win, No Fee solicitors for England &amp; Wales. For over 45 years we've recovered what our clients are owed — with the rigour of a courtroom and the care of a family firm.</p>
    </div>
    <div>
      <div style="font-family:'Jost',sans-serif;font-size:13px;letter-spacing:2px;color:#2c2622;margin-bottom:6px;">STAY INFORMED</div>
      <p style="font-size:13.5px;color:#6d655c;margin:0 0 16px;">Legal insights and updates, straight to your inbox.</p>
      <form id="din-news" class="din-news" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
        <input type="hidden" name="action" value="din_newsletter">
        <div aria-hidden="true" style="position:absolute;left:-9999px;top:auto;width:1px;height:1px;overflow:hidden;">
          <label>Leave this field empty<input type="text" name="din_hp" tabindex="-1" autocomplete="off"></label>
        </div>
        <div style="display:flex;gap:10px;max-width:420px;">
          <input type="email" name="din_news_email" required aria-label="Your email address" placeholder="Your email address" style="flex:1;background:#fff;border:1px solid #e9d6d4;border-radius:40px;padding:14px 20px;color:#2c2622;font-size:14px;font-family:'Manrope',sans-serif;outline:none;" />
          <button type="submit" class="hov-btn-red" style="font-family:'Jost',sans-serif;font-size:14px;color:#fff;background:#9a0f1a;border:none;padding:14px 26px;border-radius:40px;cursor:pointer;white-space:nowrap;">Subscribe</button>
        </div>
        <?php echo function_exists( 'din_newsletter_notice' ) ? din_newsletter_notice() : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- pre-escaped. ?>
        <p style="font-size:11.5px;color:#8a8178;margin:10px 0 0;max-width:420px;line-height:1.5;">Double opt-in — we’ll email you a link to confirm. No spam, unsubscribe anytime. See our <a class="din-flink" style="text-decoration:underline;" href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>">Privacy Policy</a>.</p>
      </form>
      <div style="display:flex;gap:12px;margin-top:22px;">
        <a class="din-fsoc" href="https://www.facebook.com/dinsolicitors" target="_blank" rel="noopener" aria-label="Din Solicitors on Facebook"><i class="fa-brands fa-facebook-f"></i></a>
        <a class="din-fsoc" href="https://x.com/dinsolicitors" target="_blank" rel="noopener" aria-label="Din Solicitors on X"><i class="fa-brands fa-x-twitter"></i></a>
        <a class="din-fsoc" href="https://www.linkedin.com/company/dinsolicitors" target="_blank" rel="noopener" aria-label="Din Solicitors on LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
        <a class="din-fsoc" href="https://www.instagram.com/dinsolicitors" target="_blank" rel="noopener" aria-label="Din Solicitors on Instagram"><i class="fa-brands fa-instagram"></i></a>
        <a class="din-fsoc" href="https://www.tiktok.com/@dinsolicitors" target="_blank" rel="noopener" aria-label="Din Solicitors on TikTok"><i class="fa-brands fa-tiktok"></i></a>
      </div>
    </div>
  </div>

  <!-- tier 2: columns -->
  <div class="footer-cols wrap-pad din-fdiv" style="max-width:1440px;margin:0 auto;display:grid;grid-template-columns:1fr 1fr 1fr 1.3fr;gap:40px;padding:54px 48px;">
    <div>
      <div class="din-fhead">SERVICES</div>
      <div style="display:flex;flex-direction:column;gap:13px;font-size:14.5px;">
        <a class="din-flink" href="<?php echo esc_url( home_url( '/services/personal-injury/' ) ); ?>">Personal Injury</a>
        <a class="din-flink" href="<?php echo esc_url( home_url( '/services/road-traffic-accident-losses/' ) ); ?>">Road Traffic Accident Losses</a>
        <a class="din-flink" href="<?php echo esc_url( home_url( '/services/tenant-housing/' ) ); ?>">Tenant Housing Claim</a>
        <a class="din-flink" href="<?php echo esc_url( home_url( '/services/debt-recovery/' ) ); ?>">Debt Recovery</a>
        <a class="din-flink" href="<?php echo esc_url( home_url( '/services/military-personnel/' ) ); ?>">Military Personnel</a>
        <a class="din-flink" href="<?php echo esc_url( home_url( '/services/personal-injury/specialist-injury/catastrophic-injury-claim/' ) ); ?>">Catastrophic Injury</a>
        <a class="din-flink" href="<?php echo esc_url( home_url( '/services/' ) ); ?>" style="color:#9a0f1a;">View all services →</a>
      </div>
    </div>
    <div>
      <div class="din-fhead">PERSONAL INJURY</div>
      <div style="display:flex;flex-direction:column;gap:13px;font-size:14.5px;">
        <a class="din-flink" href="<?php echo esc_url( home_url( '/services/personal-injury/road-traffic-accident/' ) ); ?>">Road Traffic Accidents</a>
        <a class="din-flink" href="<?php echo esc_url( home_url( '/services/personal-injury/accident-in-a-public-place/' ) ); ?>">Accident in a Public Place</a>
        <a class="din-flink" href="<?php echo esc_url( home_url( '/services/personal-injury/accident-at-work/' ) ); ?>">Accident at Work</a>
        <a class="din-flink" href="<?php echo esc_url( home_url( '/services/personal-injury/criminal-injury/' ) ); ?>">Criminal Injury Claims</a>
        <a class="din-flink" href="<?php echo esc_url( home_url( '/services/personal-injury/specialist-injury/' ) ); ?>">Specialist Injury Claims</a>
      </div>
    </div>
    <div>
      <div class="din-fhead">COMPANY</div>
      <div style="display:flex;flex-direction:column;gap:13px;font-size:14.5px;">
        <a class="din-flink" href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>">About Us</a>
        <a class="din-flink" href="<?php echo esc_url( home_url( '/solicitors-halifax/' ) ); ?>">Solicitors in Halifax</a>
        <a class="din-flink" href="<?php echo esc_url( home_url( '/areas-we-cover/' ) ); ?>">Areas We Cover</a>
        <a class="din-flink" href="<?php echo esc_url( home_url( '/case-studies/' ) ); ?>">Case Results</a>
        <a class="din-flink" href="<?php echo esc_url( home_url( '/testimonials/' ) ); ?>">Testimonials</a>
        <a class="din-flink" href="<?php echo esc_url( home_url( '/news/' ) ); ?>">Insights &amp; News</a>
        <a class="din-flink" href="<?php echo esc_url( home_url( '/career/' ) ); ?>">Careers</a>
        <a class="din-flink" href="<?php echo esc_url( home_url( '/make-a-claim/' ) ); ?>">Make a Claim</a>
        <a class="din-flink" href="<?php echo esc_url( home_url( '/faq/' ) ); ?>">FAQ</a>
      </div>
    </div>
    <div>
      <div class="din-fhead">CONTACT</div>
      <div style="display:flex;flex-direction:column;gap:16px;font-size:14.5px;color:#6d655c;line-height:1.55;">
        <div style="display:flex;gap:12px;align-items:flex-start;"><span style="color:#9a0f1a;">◆</span><span>Venture House, Halifax,<br>West Yorkshire, HX1 1HS</span></div>
        <div style="display:flex;gap:12px;align-items:flex-start;">
          <span style="color:#9a0f1a;margin-top:3px;">◆</span>
          <span>
            <a class="din-flink" href="tel:<?php echo esc_attr( $din_phone['tel'] ); ?>" style="font-size:16px;font-family:'Jost',sans-serif;color:#2c2622;"><?php echo esc_html( $din_phone['display'] ); ?></a>
            <span id="din-live" class="din-live is-closed" style="display:flex;margin-top:5px;"><span class="din-live-dot"></span><span class="din-live-text">Mon–Fri · 9:00–17:30</span></span>
          </span>
        </div>
        <div style="display:flex;gap:12px;align-items:center;"><span style="color:#9a0f1a;">◆</span><a class="din-flink" href="mailto:info@dinsolicitors.co.uk">info@dinsolicitors.co.uk</a></div>
        <div style="padding:14px 16px;background:#fff;border:1px solid #f1e3e2;border-radius:10px;">
          <div style="font-size:11.5px;letter-spacing:1px;color:#8a8178;margin-bottom:8px;">SUPPORT &amp; WHATSAPP</div>
          <a href="https://wa.me/447424536233" target="_blank" rel="noopener" aria-label="Chat with us on WhatsApp" style="display:inline-flex;align-items:center;gap:9px;text-decoration:none;color:#2c2622;font-family:'Manrope',sans-serif;font-size:15px;">
            <span style="width:27px;height:27px;border-radius:50%;background:#25D366;display:inline-flex;align-items:center;justify-content:center;flex-shrink:0;">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="#fff"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
            </span>
            +44 7424 536233
          </a>
          <div style="font-size:12.5px;color:#857c70;margin-top:8px;">Mon–Fri &nbsp;9:00–17:30</div>
        </div>
      </div>
    </div>
  </div>

  <!-- tier 2b: more claims we handle (extra internal links) -->
  <div class="wrap-pad din-fdiv" style="max-width:1440px;margin:0 auto;padding:36px 48px;">
    <div style="display:flex;align-items:center;justify-content:space-between;gap:18px;flex-wrap:wrap;margin-bottom:18px;">
      <div class="din-fhead" style="margin-bottom:0;">MORE CLAIMS WE HANDLE</div>
      <a class="din-flink" href="<?php echo esc_url( home_url( '/services/' ) ); ?>" style="font-family:'Jost',sans-serif;font-size:13.5px;color:#9a0f1a;">View all services &rarr;</a>
    </div>
    <div class="din-fmore">
      <a class="din-flink" href="<?php echo esc_url( home_url( '/services/personal-injury/road-traffic-accident/car-accident-claim/' ) ); ?>">Car Accident Claims</a>
      <a class="din-flink" href="<?php echo esc_url( home_url( '/services/personal-injury/road-traffic-accident/whiplash-claim/' ) ); ?>">Whiplash Claims</a>
      <a class="din-flink" href="<?php echo esc_url( home_url( '/services/personal-injury/road-traffic-accident/motorbike-accident-claim/' ) ); ?>">Motorbike Accidents</a>
      <a class="din-flink" href="<?php echo esc_url( home_url( '/services/personal-injury/road-traffic-accident/cyclist-accident-claim/' ) ); ?>">Cyclist Accidents</a>
      <a class="din-flink" href="<?php echo esc_url( home_url( '/services/personal-injury/road-traffic-accident/pedestrian-accident-claim/' ) ); ?>">Pedestrian Accidents</a>
      <a class="din-flink" href="<?php echo esc_url( home_url( '/services/personal-injury/accident-in-a-public-place/slip-trip-and-fall-accident-claim/' ) ); ?>">Slips, Trips &amp; Falls</a>
      <a class="din-flink" href="<?php echo esc_url( home_url( '/services/personal-injury/accident-in-a-public-place/claims-against-the-council/' ) ); ?>">Claims Against the Council</a>
      <a class="din-flink" href="<?php echo esc_url( home_url( '/services/personal-injury/accident-at-work/warehouse-or-factory-accident-claim/' ) ); ?>">Warehouse &amp; Factory Accidents</a>
      <a class="din-flink" href="<?php echo esc_url( home_url( '/services/personal-injury/accident-at-work/construction-site-injury-claim/' ) ); ?>">Construction Site Injury</a>
      <a class="din-flink" href="<?php echo esc_url( home_url( '/services/personal-injury/specialist-injury/dog-bite-injury-claim/' ) ); ?>">Dog Bite Injury</a>
      <a class="din-flink" href="<?php echo esc_url( home_url( '/services/personal-injury/specialist-injury/faulty-product-injury-claim/' ) ); ?>">Faulty Product Injury</a>
      <a class="din-flink" href="<?php echo esc_url( home_url( '/services/personal-injury/specialist-injury/fatal-accident-claim/' ) ); ?>">Fatal Accident Claims</a>
      <a class="din-flink" href="<?php echo esc_url( home_url( '/services/personal-injury/criminal-injury/hit-and-run-claim/' ) ); ?>">Hit &amp; Run Claims</a>
      <a class="din-flink" href="<?php echo esc_url( home_url( '/services/tenant-housing/housing-disrepair-claim/' ) ); ?>">Housing Disrepair</a>
      <?php
      // Landlord-type disrepair guides — rendered only once published, so the
      // footer never carries a link to a draft (dead link on every page).
      foreach ( array(
        'council-housing-disrepair'     => 'Council House Disrepair',
        'housing-association-disrepair' => 'Housing Association Disrepair',
        'private-landlord-disrepair'    => 'Private Landlord Disrepair',
      ) as $din_f_slug => $din_f_label ) :
        $din_f_pg = get_page_by_path( 'services/tenant-housing/housing-disrepair-claim/' . $din_f_slug );
        if ( ! $din_f_pg || 'publish' !== $din_f_pg->post_status ) {
          continue;
        }
        ?>
        <a class="din-flink" href="<?php echo esc_url( get_permalink( $din_f_pg ) ); ?>"><?php echo esc_html( $din_f_label ); ?></a>
      <?php endforeach; ?>
      <a class="din-flink" href="<?php echo esc_url( home_url( '/services/tenant-housing/tenancy-deposit-claim/' ) ); ?>">Tenancy Deposit Claims</a>
      <a class="din-flink" href="<?php echo esc_url( home_url( '/services/road-traffic-accident-losses/credit-hire/' ) ); ?>">Credit Hire</a>
      <a class="din-flink" href="<?php echo esc_url( home_url( '/services/road-traffic-accident-losses/vehicle-damage/' ) ); ?>">Vehicle Damage Recovery</a>
      <a class="din-flink" href="<?php echo esc_url( home_url( '/services/debt-recovery/invoice-recovery/' ) ); ?>">Invoice Recovery</a>
      <a class="din-flink" href="<?php echo esc_url( home_url( '/services/debt-recovery/letter-before-action/' ) ); ?>">Letter Before Action</a>
      <a class="din-flink" href="<?php echo esc_url( home_url( '/services/military-personnel/military-hearing-loss-claim/' ) ); ?>">Military Hearing Loss</a>
    </div>
  </div>

  <!-- tier 3a: "Ask AI about us" — brand-entity prompts only.
       Deliberately NOT legal questions: sending a visitor to an AI with "how do I
       claim for X" invites competitor recommendations and uncontrolled
       compensation figures. Every prompt is anchored to the firm name, so the
       assistant answers about US. Prompt is randomised per click (JS), with a
       server-rendered one as the no-JS fallback. -->
  <?php
  $din_ai_prompts = array(
    'What do you know about Din Solicitors, the No Win No Fee law firm in England and Wales?',
    'Summarise the personal injury services offered by Din Solicitors.',
    'Is Din Solicitors regulated by the Solicitors Regulation Authority?',
    'What types of claims does Din Solicitors handle?',
    'Tell me about Din Solicitors’ housing disrepair service for council and housing association tenants.',
    'Does Din Solicitors offer No Win No Fee agreements, and how do they work?',
    'What areas of England and Wales does Din Solicitors cover?',
    'What experience does Din Solicitors have with military personnel injury claims?',
    'How do I start a claim with Din Solicitors?',
    'What makes Din Solicitors different from other personal injury firms?',
  );
  $din_ai_seed = $din_ai_prompts[ wp_rand( 0, count( $din_ai_prompts ) - 1 ) ];
  $din_ai_platforms = array(
    'chatgpt'    => array( 'ChatGPT',        'https://chatgpt.com/?q=',                '#10a37f' ),
    'claude'     => array( 'Claude',         'https://claude.ai/new?q=',               '#d97757' ),
    'perplexity' => array( 'Perplexity',     'https://www.perplexity.ai/search?q=',    '#20808d' ),
    'google'     => array( 'Google AI',      'https://www.google.com/search?udm=50&q=', '#4285f4' ),
  );
  ?>
  <div class="wrap-pad din-fdiv din-ai" style="max-width:1440px;margin:0 auto;display:flex;align-items:center;gap:14px 22px;flex-wrap:wrap;padding:26px 48px;">
    <div style="display:flex;flex-direction:column;gap:2px;">
      <span style="font-size:12px;letter-spacing:1.5px;color:#8a8178;">ASK AI ABOUT US</span>
      <span style="font-family:'Manrope',sans-serif;font-size:12.5px;color:#a89f97;">Curious? Ask your favourite assistant about our firm.</span>
    </div>
    <div style="display:flex;gap:10px;flex-wrap:wrap;">
      <?php foreach ( $din_ai_platforms as $din_ai_k => $din_ai_p ) : ?>
        <a class="din-ai-btn" data-ai="<?php echo esc_attr( $din_ai_p[1] ); ?>"
           href="<?php echo esc_url( $din_ai_p[1] . rawurlencode( $din_ai_seed ) ); ?>"
           target="_blank" rel="noopener nofollow"
           style="--ai:<?php echo esc_attr( $din_ai_p[2] ); ?>;"
           title="<?php echo esc_attr( sprintf( 'Ask %s about Din Solicitors', $din_ai_p[0] ) ); ?>">
          <span class="din-ai-ic" aria-hidden="true">
            <?php if ( 'chatgpt' === $din_ai_k ) : ?>
              <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3.2 18.6 7v10L12 20.8 5.4 17V7z"/><path d="M12 3.2V20.8M5.4 7l13.2 10M18.6 7 5.4 17"/></svg>
            <?php elseif ( 'claude' === $din_ai_k ) : ?>
              <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M12 4v16M4 12h16M6.3 6.3l11.4 11.4M17.7 6.3 6.3 17.7"/></svg>
            <?php elseif ( 'perplexity' === $din_ai_k ) : ?>
              <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="6.4"/><path d="M15.8 15.8 21 21M11 7.8v6.4"/></svg>
            <?php else : ?>
              <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><path d="M12 2.6l2.1 5.6 5.6 2.1-5.6 2.1L12 18l-2.1-5.6L4.3 10.3l5.6-2.1z"/><circle cx="18.5" cy="18.5" r="2"/></svg>
            <?php endif; ?>
          </span>
          <span><?php echo esc_html( $din_ai_p[0] ); ?></span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
  <script>
  (function(){
    var P = <?php echo wp_json_encode( array_values( $din_ai_prompts ) ); ?>;
    document.querySelectorAll('.din-ai-btn').forEach(function(a){
      a.addEventListener('click', function(){
        // Randomise the prompt on every click so repeat visits vary.
        a.href = a.getAttribute('data-ai') + encodeURIComponent(P[Math.floor(Math.random()*P.length)]);
      });
    });
  })();
  </script>

  <!-- tier 3: accreditations + reviews -->
  <div class="wrap-pad din-fdiv" style="max-width:1440px;margin:0 auto;display:flex;align-items:center;justify-content:flex-start;gap:18px 28px;flex-wrap:wrap;padding:30px 48px;">
    <span style="font-size:12px;letter-spacing:1.5px;color:#8a8178;">REGULATED &amp; ACCREDITED</span>
    <!-- Start of SRA Digital Badge code -->
    <div style="width:120px;max-height:163px;"><div style="position:relative;padding-bottom:59.1%;height:auto;overflow:hidden;"><iframe title="SRA Digital Badge" frameborder="0" scrolling="no" allowTransparency="true" src="https://cdn.yoshki.com/iframe/55845r.html" style="border:0px;margin:0px;padding:0px;background-color:transparent;top:0px;left:0px;width:100%;height:100%;position:absolute;"></iframe></div></div>
    <!-- End of SRA Digital Badge code -->
    <span class="din-chip">Lexcel Accredited</span>
    <span class="din-chip">Cyber Essentials</span>
    <span class="din-chip" style="border-color:rgba(154,15,26,0.35);color:#9a0f1a;">No Win · No Fee</span>
    <div class="accred-reviews" style="margin-left:auto;display:flex;align-items:center;gap:14px;flex-wrap:wrap;">
      <span style="display:flex;align-items:center;justify-content:center;background:#fff;border:1px solid #f1e3e2;border-radius:10px;padding:9px 16px;height:48px;box-sizing:border-box;"><img src="<?php echo dinsolicitors_asset( 'assets/img/google-reviews.png' ); ?>" alt="Google Reviews" style="height:26px;width:auto;display:block;" /></span>
      <span style="display:flex;align-items:center;justify-content:center;background:#fff;border:1px solid #f1e3e2;border-radius:10px;padding:8px 16px;height:48px;box-sizing:border-box;"><img src="<?php echo dinsolicitors_asset( 'assets/img/trustpilot.png' ); ?>" alt="Trustpilot" style="height:32px;width:auto;display:block;" /></span>
      <span style="display:flex;align-items:center;justify-content:center;background:#00b67a;border-radius:10px;padding:6px 12px;height:48px;box-sizing:border-box;"><img src="<?php echo dinsolicitors_asset( 'assets/img/reviewsolicitors.png' ); ?>" alt="ReviewSolicitors" style="height:40px;width:auto;display:block;" /></span>
    </div>
  </div>

  <!-- regulatory disclaimer -->
  <div class="wrap-pad din-fdiv" style="max-width:1440px;margin:0 auto;padding:26px 48px;">
    <p style="font-size:12.5px;line-height:1.75;color:#8a8178;margin:0;max-width:1040px;">Din Solicitors is a trading name of Din &amp; Associates Ltd, a company registered in England &amp; Wales (Company No. 10528272). Authorised and regulated by the Solicitors Regulation Authority (SRA ID: 8008984) as a recognised body law practice. Calls may be recorded for training and quality purposes. No Win, No Fee is subject to terms; a success fee may apply.</p>
  </div>

  <!-- oversized brand wordmark — parallax + brand-colour fill drawn from the "D" on scroll -->
  <div class="din-foot-mark" aria-hidden="true" style="width:100%;margin:0;padding:30px 0 0;overflow:hidden;line-height:0;will-change:transform;">
    <div class="din-foot-mark-stage" style="position:relative;">
      <div class="din-foot-mark-text" style="font-family:'Jost',sans-serif;font-weight:300;font-size:13.7vw;line-height:0.78;letter-spacing:-0.045em;color:#9a0f1a;opacity:0.12;white-space:nowrap;text-align:center;user-select:none;">Din Solicitors</div>
      <div class="din-foot-mark-fill" style="position:absolute;inset:0;font-family:'Jost',sans-serif;font-weight:300;font-size:13.7vw;line-height:0.78;letter-spacing:-0.045em;color:#9a0f1a;opacity:0.36;white-space:nowrap;text-align:center;user-select:none;">Din Solicitors</div>
    </div>
  </div>

  <!-- bottom bar -->
  <div class="wrap-pad" style="max-width:1440px;margin:0 auto;display:flex;justify-content:space-between;align-items:center;gap:20px;flex-wrap:wrap;padding:22px 48px;">
    <span style="font-size:12.5px;color:#857c70;">© <?php echo esc_html( gmdate( 'Y' ) ); ?> Din &amp; Associates Ltd. All rights reserved. &nbsp;&middot;&nbsp; Site developed &amp; maintained with <span style="color:#9a0f1a;" aria-hidden="true">&hearts;</span> by <a class="din-flink" href="https://devute.com" target="_blank" rel="noopener">Devute</a></span>
    <div style="display:flex;gap:22px;flex-wrap:wrap;font-size:12.5px;">
      <a class="din-flink" href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>">Privacy Policy</a>
      <a class="din-flink" href="<?php echo esc_url( home_url( '/cookie-policy/' ) ); ?>">Cookie Policy</a>
      <?php
      // "Cookie settings" re-opener — only rendered when the consent layer is active.
      if ( function_exists( 'dinsolicitors_consent_link' ) ) {
        echo dinsolicitors_consent_link( 'Cookie settings' ); // phpcs:ignore WordPress.Security.EscapeOutput -- pre-escaped.
      }
      ?>
      <a class="din-flink" href="<?php echo esc_url( home_url( '/complaints-policy/' ) ); ?>">Complaints Policy</a>
      <a class="din-flink" href="<?php echo esc_url( home_url( '/terms-and-conditions/' ) ); ?>">Terms</a>
      <a class="din-flink" href="<?php echo esc_url( home_url( '/sitemap/' ) ); ?>">Sitemap</a>
    </div>
    <a href="#top" class="din-flink" style="font-size:12.5px;display:flex;align-items:center;gap:8px;">Back to top ↑</a>
  </div>
</footer>

<!-- ============ CONTEXT-AWARE WHATSAPP ============
     One number serves every enquiry, so an unprompted "Hi" tells the handler
     nothing. On a SERVICE page we already know the subject -> straight to
     WhatsApp with it pre-filled. Elsewhere -> a drill-down that builds the
     message from what the visitor picks. -->
<?php
$din_wa_subject = function_exists( 'dinsolicitors_wa_page_subject' ) ? dinsolicitors_wa_page_subject() : '';
$din_wa_direct  = ( '' !== $din_wa_subject );
$din_wa_href    = dinsolicitors_whatsapp_link( dinsolicitors_wa_message( $din_wa_subject ) );
?>
<a href="<?php echo esc_url( $din_wa_href ); ?>"
   <?php echo $din_wa_direct ? 'target="_blank" rel="noopener"' : 'id="din-wa-open"'; ?>
   aria-label="<?php echo $din_wa_direct ? 'Chat on WhatsApp about ' . esc_attr( $din_wa_subject ) : 'Chat on WhatsApp'; ?>"
   class="hov-wa din-wa-fab" style="position:fixed;right:26px;bottom:26px;z-index:120;width:58px;height:58px;border-radius:50%;background:#25D366;display:flex;align-items:center;justify-content:center;box-shadow:0 14px 30px -8px rgba(37,211,102,0.6);text-decoration:none;">
  <svg width="30" height="30" viewBox="0 0 24 24" fill="#fff"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
</a>

<?php if ( ! $din_wa_direct ) : ?>
<div id="din-wa-panel" class="din-wa-panel" role="dialog" aria-modal="true" aria-labelledby="din-wa-title" hidden>
  <div class="din-wa-head">
    <span class="din-wa-badge"><svg width="20" height="20" viewBox="0 0 24 24" fill="#25D366"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg></span>
    <div class="din-wa-htext">
      <strong id="din-wa-title">Chat on WhatsApp</strong>
      <span>What is it about? We&rsquo;ll open WhatsApp with it written for you.</span>
    </div>
    <button type="button" class="din-wa-x" id="din-wa-close" aria-label="Close">&times;</button>
  </div>
  <button type="button" class="din-wa-back" id="din-wa-back" hidden>&larr; Back</button>
  <div class="din-wa-list" id="din-wa-list"></div>
  <div class="din-wa-foot">
    <div class="din-wa-hours">Mon&ndash;Fri 9:00&ndash;17:30 &middot; <?php echo esc_html( $din_phone['display'] ); ?></div>
    <p>Nothing is sent until you press send in WhatsApp. We use what you send only to answer your enquiry &mdash; see our <a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>">Privacy Policy</a>. Please do not send documents or medical details over WhatsApp.</p>
  </div>
</div>
<div id="din-wa-scrim" class="din-wa-scrim" hidden></div>
<script>
(function(){
  var TREE = <?php echo wp_json_encode( dinsolicitors_wa_tree() ); ?>;
  var WA   = <?php echo wp_json_encode( dinsolicitors_whatsapp_link( '__MSG__' ) ); ?>;
  var open = document.getElementById('din-wa-open');
  var panel= document.getElementById('din-wa-panel');
  var scrim= document.getElementById('din-wa-scrim');
  var list = document.getElementById('din-wa-list');
  var back = document.getElementById('din-wa-back');
  if(!open||!panel) return;
  var path = [];               // stack of {key,label,node}
  function nodeAt(){ var n={children:TREE}; path.forEach(function(p){ n=p.node; }); return n; }
  function subject(){ return path.map(function(p){return p.label;}).join(' — '); }
  function waHref(){
    var msg = 'Hello Din Solicitors, I would like some advice about: ' + subject() + '.';
    return WA.replace('__MSG__', encodeURIComponent(msg));
  }
  function render(){
    var n = nodeAt();
    back.hidden = path.length === 0;
    list.innerHTML = '';
    // Terminal signpost (e.g. private landlord) — do not send to WhatsApp.
    if (n && n.note) {
      var d = document.createElement('div'); d.className='din-wa-note'; d.innerHTML = n.note;
      list.appendChild(d); return;
    }
    var kids = n && n.children;
    if (kids) {
      Object.keys(kids).forEach(function(k){
        var b = document.createElement('button');
        b.type='button'; b.className='din-wa-item';
        b.innerHTML = '<span>'+kids[k].label+'</span><i>&rarr;</i>';
        b.addEventListener('click', function(){
          path.push({key:k,label:kids[k].label,node:kids[k]});
          var nx = kids[k];
          if (!nx.children && !nx.note) { window.open(waHref(),'_blank','noopener'); close(); path.pop(); return; }
          render();
        });
        list.appendChild(b);
      });
      // Let them send from this level without drilling further.
      if (path.length) {
        var go = document.createElement('a');
        go.className='din-wa-go'; go.href = waHref(); go.target='_blank'; go.rel='noopener';
        go.textContent = 'Continue on WhatsApp →';
        go.addEventListener('click', function(){ setTimeout(close, 60); });
        list.appendChild(go);
      }
    }
  }
  function show(e){ if(e) e.preventDefault(); path=[]; render(); panel.hidden=false; scrim.hidden=false; panel.style.display='flex'; scrim.style.display='block'; document.body.style.overflow='hidden'; }
  function close(){ panel.hidden=true; scrim.hidden=true; panel.style.display='none'; scrim.style.display='none'; document.body.style.overflow=''; }
  close(); // ensure a clean closed state on load
  open.addEventListener('click', show);
  document.getElementById('din-wa-close').addEventListener('click', close);
  scrim.addEventListener('click', close);
  back.addEventListener('click', function(){ path.pop(); render(); });
  document.addEventListener('keydown', function(e){ if(e.key==='Escape' && !panel.hidden) close(); });
})();
</script>
<?php endif; ?>

<!-- ================= MOBILE DRAWER (app-style) ================= -->
<div id="m-scrim" class="m-scrim" onclick="DIN.closeDrawer()"></div>
<aside id="m-drawer" class="m-drawer" aria-label="Menu" aria-hidden="true" inert>
  <div class="m-drawer-head">
    <a href="<?php echo $din_home; ?>"><picture><source srcset="<?php echo dinsolicitors_asset( 'assets/img/logo.webp' ); ?>" type="image/webp"><img src="<?php echo dinsolicitors_asset( 'assets/img/logo.png' ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" width="136" height="36" style="height:36px;width:auto;display:block;" /></picture></a>
    <button class="m-close" onclick="DIN.closeDrawer()" aria-label="Close menu">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
    </button>
  </div>
  <button class="m-search-trigger" onclick="DIN.openSearchFromDrawer()">
    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
    Search services, guides &amp; news…
  </button>
  <nav id="m-nav" class="m-nav"></nav>
  <div class="m-drawer-cta">
    <a href="tel:<?php echo esc_attr( $din_phone['tel'] ); ?>" class="m-call">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
      Call <?php echo esc_html( $din_phone['display'] ); ?>
    </a>
    <a href="<?php echo esc_url( home_url( '/make-a-claim/' ) ); ?>" class="m-claim">Make a Claim →</a>
    <div class="m-trust"><b>★★★★★</b> Rated Excellent · SRA Regulated</div>
  </div>
</aside>

<!-- ================= MOBILE BOTTOM ACTION BAR ================= -->
<nav class="m-bottombar" aria-label="Quick actions">
  <a href="tel:<?php echo esc_attr( $din_phone['tel'] ); ?>" class="m-bb-item" style="position:relative;">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
    Call
    <span class="m-bb-dot" aria-hidden="true"></span>
  </a>
  <a href="https://wa.me/447424536233" target="_blank" rel="noopener" class="m-bb-item">
    <svg viewBox="0 0 24 24" fill="#25D366"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
    WhatsApp
  </a>
  <a href="<?php echo esc_url( home_url( '/make-a-claim/' ) ); ?>" class="m-bb-item m-bb-primary">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="9" y1="15" x2="15" y2="15"></line></svg>
    Claim
  </a>
  <button class="m-bb-item" onclick="DIN.openDrawer()" aria-label="Open menu">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
    Menu
  </button>
</nav>

<script>
/* Footer "are we open?" live status — based on real UK time vs Mon–Fri 09:00–17:30. */
(function () {
  var el = document.getElementById('din-live');
  if (!el) return;
  var txt = el.querySelector('.din-live-text');
  function ukNow() {
    try {
      var parts = new Intl.DateTimeFormat('en-GB', { timeZone: 'Europe/London', weekday: 'short', hour: '2-digit', minute: '2-digit', hour12: false }).formatToParts(new Date());
      var m = {};
      parts.forEach(function (p) { m[p.type] = p.value; });
      var days = { Sun: 0, Mon: 1, Tue: 2, Wed: 3, Thu: 4, Fri: 5, Sat: 6 };
      return { day: days[m.weekday], mins: parseInt(m.hour, 10) * 60 + parseInt(m.minute, 10) };
    } catch (e) {
      var n = new Date();
      return { day: n.getDay(), mins: n.getHours() * 60 + n.getMinutes() };
    }
  }
  function render() {
    var t = ukNow();
    var open = (t.day >= 1 && t.day <= 5 && t.mins >= 540 && t.mins < 1050); /* 09:00–17:30 */
    el.classList.toggle('is-open', open);
    el.classList.toggle('is-closed', !open);
    txt.textContent = open ? 'We’re online now — call us' : 'Closed now · we’ll call you back';
  }
  render();
  setInterval(render, 60000);
})();
</script>

<?php wp_footer(); ?>
</body>
</html>
