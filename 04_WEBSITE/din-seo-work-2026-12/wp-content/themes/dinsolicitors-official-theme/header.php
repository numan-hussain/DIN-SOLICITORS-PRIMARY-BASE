<?php
/**
 * The header: opens the document and renders the sticky site header
 * (top utility bar, logo + actions, nav with mega menus, and the search overlay).
 *
 * @package Din_Solicitors
 */

$din_phone = dinsolicitors_phone();
$din_home  = esc_url( home_url( '/' ) );
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php
  // LCP: the homepage hero slideshow is injected by JS, so its first image is
  // discovered late. Preload it (front page only) with high priority so the
  // largest contentful paint isn't blocked on script execution.
  if ( is_front_page() ) :
  ?>
  <link rel="preload" as="image" fetchpriority="high" href="<?php echo dinsolicitors_asset( 'assets/img/personal-injury-claim.webp' ); ?>">
  <?php endif; ?>
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- ================= HEADER ================= -->
<header class="site-header" onmouseleave="DIN.closeMega()" style="position:sticky;top:0;z-index:50;background:rgba(255,255,255,0.94);-webkit-backdrop-filter:blur(8px);backdrop-filter:blur(8px);border-bottom:1px solid rgba(0,0,0,0.06);">

  <!-- top utility bar -->
  <div style="background:#fbf4f3;border-bottom:1px solid rgba(0,0,0,0.05);">
    <div class="topbar-inner wrap-pad" style="display:flex;justify-content:space-between;align-items:center;gap:20px;flex-wrap:wrap;padding:9px 48px;max-width:1440px;margin:0 auto;font-size:11.5px;letter-spacing:1.2px;color:#8a8178;">
      <span class="topbar-left" style="display:flex;align-items:center;gap:14px;">
        <a href="<?php echo esc_url( home_url( '/no-win-no-fee-solicitors/' ) ); ?>" style="display:flex;align-items:center;gap:7px;color:#9a0f1a;font-weight:700;letter-spacing:1.4px;text-decoration:none;animation:dnPulse 1.5s ease-in-out infinite;"><span style="width:7px;height:7px;border-radius:50%;background:#9a0f1a;"></span>NO WIN · NO FEE GUARANTEE</a>
        <span style="color:rgba(0,0,0,0.18);">|</span>
        <span>AUTHORISED &amp; REGULATED BY THE SRA</span>
      </span>
      <span class="topbar-right" style="display:flex;gap:20px;align-items:center;">
        <span class="tb-rating" style="display:flex;align-items:center;gap:7px;"><span style="color:#e0a93b;letter-spacing:1px;">★★★★★</span> <span class="tb-rating-txt">Rated Excellent</span></span>
        <span class="tb-sep" style="color:rgba(0,0,0,0.18);">|</span>
        <span class="tb-hours">MON–FRI&nbsp; 9:00–17:30</span>
        <span class="tb-sep" style="color:rgba(0,0,0,0.18);">|</span>
        <a href="tel:<?php echo esc_attr( $din_phone['tel'] ); ?>" class="tb-phone" style="color:#9a0f1a;text-decoration:none;letter-spacing:1px;font-weight:600;"><?php echo esc_html( $din_phone['display'] ); ?></a>
      </span>
    </div>
  </div>

  <!-- logo + actions row -->
  <div class="wrap-pad" style="display:flex;justify-content:space-between;align-items:center;gap:24px;padding:14px 40px;max-width:1440px;margin:0 auto;">
    <a href="<?php echo $din_home; ?>" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?> — home" style="display:flex;align-items:center;flex-shrink:0;text-decoration:none;">
      <?php if ( has_custom_logo() ) : ?>
        <?php the_custom_logo(); ?>
      <?php else : ?>
        <picture>
          <source srcset="<?php echo dinsolicitors_asset( 'assets/img/logo.webp' ); ?>" type="image/webp">
          <img src="<?php echo dinsolicitors_asset( 'assets/img/logo.png' ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" width="173" height="46" style="height:46px;width:auto;max-width:100%;display:block;" />
        </picture>
      <?php endif; ?>
    </a>
    <div style="display:flex;align-items:center;gap:14px;flex-shrink:0;">
      <button id="search-btn" class="hov-search-btn" onclick="DIN.toggleSearch()" aria-label="Search" style="width:46px;height:46px;border-radius:50%;border:1px solid #eaddda;background:#fff;display:flex;align-items:center;justify-content:center;cursor:pointer;color:#9a0f1a;">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
      </button>

      <!-- live "are we open" status → drives the CALL US TODAY label + mobile bottom-bar dot -->
      <style>
        @keyframes din-hpulse{0%{box-shadow:0 0 0 0 rgba(31,170,89,.5);}70%{box-shadow:0 0 0 7px rgba(31,170,89,0);}100%{box-shadow:0 0 0 0 rgba(31,170,89,0);}}
        .din-callstat{display:flex;align-items:center;gap:7px;}
        .din-callstat-dot{width:8px;height:8px;border-radius:50%;background:#b3aaa0;flex:none;}
        html.din-open .din-callstat-dot{background:#1faa59;animation:din-hpulse 1.6s infinite;}
        .din-callstat .cs-open,.din-callstat .cs-closed{display:none;font-size:10.5px;letter-spacing:1.4px;font-family:'Jost',sans-serif;}
        html.din-open .din-callstat .cs-open{display:inline;color:#1a7a44;font-weight:600;}
        html.din-closed .din-callstat .cs-closed{display:inline;color:#9a6647;font-weight:600;}
        /* hover dropdown on the CALL US TODAY block (desktop): claim-first */
        .din-callpop{position:absolute;top:calc(100% + 12px);right:0;width:238px;background:#fff;border:1px solid #ece1de;border-radius:13px;box-shadow:0 16px 38px -16px rgba(70,30,30,.32);padding:12px;z-index:1300;opacity:0;visibility:hidden;transform:translateY(-5px);transition:opacity .15s ease,transform .15s ease,visibility .15s;}
        .din-callpop::before{content:"";position:absolute;top:-6px;right:30px;width:12px;height:12px;background:#fff;border-left:1px solid #ece1de;border-top:1px solid #ece1de;transform:rotate(45deg);}
        .din-callwrap:hover .din-callpop,.din-callwrap:focus-within .din-callpop{opacity:1;visibility:visible;transform:none;}
        .din-callpop-head{display:flex;align-items:center;gap:8px;margin-bottom:3px;font-family:'Jost',sans-serif;font-size:13px;color:#2c2622;font-weight:600;letter-spacing:0;}
        .din-callpop-note{font-family:'Manrope',sans-serif;font-size:11.5px;line-height:1.45;color:#857c70;margin:0 0 10px;}
        .din-callpop .cs-open,.din-callpop .cs-closed{display:none;}
        html.din-open .din-callpop .cs-open{display:inline;}
        html.din-closed .din-callpop .cs-closed{display:inline;}
        .din-callpop-act{display:flex;align-items:center;gap:9px;padding:8px 10px;border-radius:9px;text-decoration:none;font-family:'Jost',sans-serif;font-size:13px;color:#2c2622;border:1px solid #f1e3e2;margin-bottom:6px;transition:border-color .14s ease,background .14s ease;}
        .din-callpop-act:last-child{margin-bottom:0;}
        .din-callpop-act:hover{border-color:#9a0f1a;background:#fdf2f1;}
        .din-callpop-act i{width:24px;height:24px;border-radius:7px;display:flex;align-items:center;justify-content:center;font-size:11.5px;flex:none;}
        .din-callpop-act.claim i{background:#9a0f1a;color:#fff;}
        .din-callpop-act.call i{background:#fbe9e8;color:#9a0f1a;}
        .din-callpop-act.wa i{background:#25D366;color:#fff;}
        .din-callpop-act.call{display:none;}
        html.din-open .din-callpop-act.call{display:flex;}
        /* mobile bottom-bar "Call": a green live dot that only shows while we're open */
        .m-bb-dot{display:none;position:absolute;top:6px;left:calc(50% + 8px);width:8px;height:8px;border-radius:50%;background:#1faa59;}
        html.din-open .m-bb-dot{display:block;animation:din-hpulse 1.6s infinite;}
      </style>
      <script>
      (function(){
        function ukNow(){ try{ var p=new Intl.DateTimeFormat('en-GB',{timeZone:'Europe/London',weekday:'short',hour:'2-digit',minute:'2-digit',hour12:false}).formatToParts(new Date()),m={}; p.forEach(function(x){m[x.type]=x.value;}); var d={Sun:0,Mon:1,Tue:2,Wed:3,Thu:4,Fri:5,Sat:6}; return {day:d[m.weekday],mins:parseInt(m.hour,10)*60+parseInt(m.minute,10)}; }catch(e){ var n=new Date(); return {day:n.getDay(),mins:n.getHours()*60+n.getMinutes()}; } }
        function render(){ var t=ukNow(), open=(t.day>=1&&t.day<=5&&t.mins>=540&&t.mins<1050), h=document.documentElement; h.classList.toggle('din-open',open); h.classList.toggle('din-closed',!open); }
        render(); setInterval(render,60000);
      })();
      </script>

      <div class="din-callwrap hide-phone" style="position:relative;">
        <a href="tel:<?php echo esc_attr( $din_phone['tel'] ); ?>" style="text-decoration:none;display:flex;align-items:center;gap:11px;">
          <span style="width:44px;height:44px;border-radius:50%;background:#fbe9e8;display:flex;align-items:center;justify-content:center;color:#9a0f1a;flex-shrink:0;"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"></path></svg></span>
          <span class="call-text" style="display:flex;flex-direction:column;line-height:1.25;gap:3px;">
            <span class="din-callstat"><span class="din-callstat-dot"></span><span class="cs-open">WE’RE ONLINE NOW</span><span class="cs-closed">CURRENTLY CLOSED</span></span>
            <span style="font-family:'Jost',sans-serif;font-size:18px;color:#2c2622;letter-spacing:0.3px;"><?php echo esc_html( $din_phone['display'] ); ?></span>
          </span>
        </a>
        <div class="din-callpop" role="menu" aria-label="Ways to reach us">
          <div class="din-callpop-head"><span class="din-callstat-dot"></span><span class="cs-open">We’re online now</span><span class="cs-closed">We’re closed right now</span></div>
          <p class="din-callpop-note"><span class="cs-open">A specialist is ready — claim now, call us, or message on WhatsApp.</span><span class="cs-closed">But you can still claim now — start online or message us and we’ll get back to you.</span></p>
          <a class="din-callpop-act claim" role="menuitem" href="<?php echo esc_url( home_url( '/make-a-claim/' ) ); ?>"><i class="fa-solid fa-file-signature"></i>Claim now</a>
          <a class="din-callpop-act call" role="menuitem" href="tel:<?php echo esc_attr( $din_phone['tel'] ); ?>"><i class="fa-solid fa-phone"></i>Call <?php echo esc_html( $din_phone['display'] ); ?></a>
          <a class="din-callpop-act wa" role="menuitem" href="https://wa.me/447424536233" target="_blank" rel="noopener"><i class="fa-brands fa-whatsapp"></i>Message on WhatsApp</a>
        </div>
      </div>
      <a href="<?php echo esc_url( home_url( '/make-a-claim/' ) ); ?>" class="hov-btn-red hide-phone" style="font-family:'Jost',sans-serif;font-size:14px;letter-spacing:0.5px;color:#fff;background:#9a0f1a;border:none;padding:13px 26px;border-radius:40px;white-space:nowrap;text-decoration:none;display:inline-flex;align-items:center;">Make a Claim</a>
      <button class="mobile-toggle" onclick="DIN.openDrawer()" aria-label="Menu">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
      </button>
    </div>
  </div>

  <!-- nav row -->
  <div style="border-top:1px solid #f4ebea;background:#fff;">
    <nav class="main-nav wrap-pad" id="main-nav" style="max-width:1440px;margin:0 auto;display:flex;align-items:center;gap:0;padding:0 40px;font-family:'Jost',sans-serif;font-size:15px;color:#5d564f;">
      <a href="<?php echo $din_home; ?>" onmouseenter="DIN.closeMega()" aria-label="Home" style="display:flex;align-items:center;padding:15px 16px 15px 0;color:#5d564f;text-decoration:none;" class="hov-red">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 11l9-8 9 8"></path><path d="M5 10v10h14V10"></path></svg>
      </a>
      <span class="nav-trigger" data-menu="pi" onmouseenter="DIN.openMega('pi')">
        <a class="nav-label" href="<?php echo esc_url( home_url( '/services/personal-injury/' ) ); ?>" style="cursor:pointer;display:flex;align-items:center;gap:5px;white-space:nowrap;padding:15px 8px;border-bottom:2px solid transparent;color:#5d564f;text-decoration:none;">Personal Injury <span style="font-size:9px;">▾</span></a>
      </span>
      <span class="nav-trigger" data-menu="rta" onmouseenter="DIN.openMega('rta')" style="position:relative;display:inline-flex;align-items:center;">
        <a class="nav-label" href="<?php echo esc_url( home_url( '/services/road-traffic-accident-losses/' ) ); ?>" style="cursor:pointer;display:flex;align-items:center;gap:5px;white-space:nowrap;padding:15px 8px;border-bottom:2px solid transparent;color:#5d564f;text-decoration:none;">Road Traffic Accident Losses <span style="font-size:9px;">▾</span></a>
        <div class="rta-dropdown" id="rta-dropdown" style="position:absolute;top:100%;left:0;min-width:300px;background:#fff;border:1px solid #f1e3e2;border-radius:14px;box-shadow:0 24px 50px -22px rgba(80,30,30,0.3);padding:10px;z-index:60;">
          <a href="<?php echo esc_url( home_url( '/services/road-traffic-accident-losses/credit-hire/' ) ); ?>" class="hov-rta-item" style="text-decoration:none;display:flex;align-items:center;justify-content:space-between;gap:12px;padding:12px 14px;border-radius:10px;font-family:'Manrope',sans-serif;font-size:14.5px;color:#3a342e;"><span style="display:flex;align-items:center;gap:10px;"><i class="fa-solid fa-car-side" style="color:#9a0f1a;font-size:13px;width:16px;text-align:center;"></i>Credit Hire</span> <span style="color:#cbb;font-size:12px;">→</span></a>
          <a href="<?php echo esc_url( home_url( '/services/road-traffic-accident-losses/credit-repair/' ) ); ?>" class="hov-rta-item" style="text-decoration:none;display:flex;align-items:center;justify-content:space-between;gap:12px;padding:12px 14px;border-radius:10px;font-family:'Manrope',sans-serif;font-size:14.5px;color:#3a342e;"><span style="display:flex;align-items:center;gap:10px;"><i class="fa-solid fa-screwdriver-wrench" style="color:#9a0f1a;font-size:13px;width:16px;text-align:center;"></i>Credit Repair</span> <span style="color:#cbb;font-size:12px;">→</span></a>
          <a href="<?php echo esc_url( home_url( '/services/road-traffic-accident-losses/credit-recovery-and-storage/' ) ); ?>" class="hov-rta-item" style="text-decoration:none;display:flex;align-items:center;justify-content:space-between;gap:12px;padding:12px 14px;border-radius:10px;font-family:'Manrope',sans-serif;font-size:14.5px;color:#3a342e;"><span style="display:flex;align-items:center;gap:10px;"><i class="fa-solid fa-warehouse" style="color:#9a0f1a;font-size:13px;width:16px;text-align:center;"></i>Credit Recovery &amp; Storage</span> <span style="color:#cbb;font-size:12px;">→</span></a>
          <a href="<?php echo esc_url( home_url( '/services/road-traffic-accident-losses/vehicle-damage/' ) ); ?>" class="hov-rta-item" style="text-decoration:none;display:flex;align-items:center;justify-content:space-between;gap:12px;padding:12px 14px;border-radius:10px;font-family:'Manrope',sans-serif;font-size:14.5px;color:#3a342e;"><span style="display:flex;align-items:center;gap:10px;"><i class="fa-solid fa-car-burst" style="color:#9a0f1a;font-size:13px;width:16px;text-align:center;"></i>Vehicle Damage</span> <span style="color:#cbb;font-size:12px;">→</span></a>
          <a href="<?php echo esc_url( home_url( '/services/road-traffic-accident-losses/' ) ); ?>" style="display:flex;align-items:center;gap:8px;margin-top:6px;padding:12px 14px;border-top:1px solid #f4ebea;font-family:'Jost',sans-serif;font-size:13.5px;color:#9a0f1a;text-decoration:none;">View full service →</a>
        </div>
      </span>
      <span class="nav-trigger" data-menu="housing" onmouseenter="DIN.openMega('housing')">
        <a class="nav-label" href="<?php echo esc_url( home_url( '/services/tenant-housing/' ) ); ?>" style="cursor:pointer;display:flex;align-items:center;gap:5px;white-space:nowrap;padding:15px 8px;border-bottom:2px solid transparent;color:#5d564f;text-decoration:none;">Tenant Housing <span style="font-size:9px;">▾</span></a>
      </span>
      <span class="nav-trigger" data-menu="debt" onmouseenter="DIN.openMega('debt')">
        <a class="nav-label" href="<?php echo esc_url( home_url( '/services/debt-recovery/' ) ); ?>" style="cursor:pointer;display:flex;align-items:center;gap:5px;white-space:nowrap;padding:15px 8px;border-bottom:2px solid transparent;color:#5d564f;text-decoration:none;">Debt Recovery <span style="font-size:9px;">▾</span></a>
      </span>
      <span class="nav-trigger" data-menu="military" onmouseenter="DIN.openMega('military')">
        <a class="nav-label" href="<?php echo esc_url( home_url( '/services/military-personnel/' ) ); ?>" style="cursor:pointer;display:flex;align-items:center;gap:5px;white-space:nowrap;padding:15px 8px;border-bottom:2px solid transparent;color:#5d564f;text-decoration:none;">Military Personnel <span style="font-size:9px;">▾</span></a>
      </span>
      <span class="nav-trigger" data-menu="calc" onmouseenter="DIN.openMega('calc')" style="position:relative;display:inline-flex;align-items:center;">
        <a class="nav-label" href="<?php echo esc_url( home_url( '/compensation-calculators/' ) ); ?>" style="cursor:pointer;display:flex;align-items:center;gap:5px;white-space:nowrap;padding:15px 8px;border-bottom:2px solid transparent;color:#5d564f;text-decoration:none;">Claim Calculator <span style="font-size:9px;">▾</span></a>
        <div class="rta-dropdown" id="calc-dropdown" style="position:absolute;top:100%;left:0;min-width:336px;background:#fff;border:1px solid #f1e3e2;border-radius:14px;box-shadow:0 24px 50px -22px rgba(80,30,30,0.3);padding:10px;z-index:60;">
          <a href="<?php echo esc_url( home_url( '/personal-injury-claim-calculator/' ) ); ?>" class="hov-rta-item" style="text-decoration:none;display:flex;align-items:center;justify-content:space-between;gap:12px;padding:12px 14px;border-radius:10px;font-family:'Manrope',sans-serif;font-size:14.5px;color:#3a342e;"><span style="display:flex;align-items:center;gap:10px;"><i class="fa-solid fa-user-injured" style="color:#9a0f1a;font-size:13px;width:16px;text-align:center;"></i>Personal Injury Claim Calculator</span> <span style="color:#cbb;font-size:12px;">→</span></a>
          <a href="<?php echo esc_url( home_url( '/compensation-calculators/' ) ); ?>" class="hov-rta-item" style="text-decoration:none;display:flex;align-items:center;justify-content:space-between;gap:12px;padding:12px 14px;border-radius:10px;font-family:'Manrope',sans-serif;font-size:14.5px;color:#3a342e;"><span style="display:flex;align-items:center;gap:10px;"><i class="fa-solid fa-car" style="color:#9a0f1a;font-size:13px;width:16px;text-align:center;"></i>Road Traffic Accident Calculator</span> <span style="color:#cbb;font-size:12px;">→</span></a>
          <a href="<?php echo esc_url( home_url( '/housing-disrepair-compensation-calculator/' ) ); ?>" class="hov-rta-item" style="text-decoration:none;display:flex;align-items:center;justify-content:space-between;gap:12px;padding:12px 14px;border-radius:10px;font-family:'Manrope',sans-serif;font-size:14.5px;color:#3a342e;"><span style="display:flex;align-items:center;gap:10px;"><i class="fa-solid fa-house-crack" style="color:#9a0f1a;font-size:13px;width:16px;text-align:center;"></i>Housing Disrepair Calculator</span> <span style="color:#cbb;font-size:12px;">→</span></a>
          <a href="<?php echo esc_url( home_url( '/compensation-calculators/' ) ); ?>" class="hov-rta-item" style="text-decoration:none;display:flex;align-items:center;justify-content:space-between;gap:12px;padding:12px 14px;border-radius:10px;font-family:'Manrope',sans-serif;font-size:14.5px;color:#3a342e;"><span style="display:flex;align-items:center;gap:10px;"><i class="fa-solid fa-shield-halved" style="color:#9a0f1a;font-size:13px;width:16px;text-align:center;"></i>Military Injury Calculator</span> <span style="color:#cbb;font-size:12px;">→</span></a>
          <a href="<?php echo esc_url( home_url( '/compensation-calculators/' ) ); ?>" style="display:flex;align-items:center;gap:10px;margin-top:6px;padding:12px 14px;border-top:1px solid #f4ebea;font-family:'Jost',sans-serif;font-size:13.5px;color:#9a0f1a;text-decoration:none;"><i class="fa-solid fa-calculator" style="font-size:13px;width:16px;text-align:center;"></i>General Compensation Calculator →</a>
        </div>
      </span>
      <a href="<?php echo esc_url( home_url( '/case-studies/' ) ); ?>" onmouseenter="DIN.closeMega()" class="hov-red" style="text-decoration:none;color:#5d564f;cursor:pointer;white-space:nowrap;padding:15px 8px;border-bottom:2px solid transparent;">Case Studies</a>
      <a href="<?php echo esc_url( home_url( '/testimonials/' ) ); ?>" onmouseenter="DIN.closeMega()" class="hov-red" style="text-decoration:none;color:#5d564f;cursor:pointer;white-space:nowrap;padding:15px 8px;border-bottom:2px solid transparent;">Testimonials</a>
      <a href="<?php echo esc_url( home_url( '/news/' ) ); ?>" onmouseenter="DIN.closeMega()" class="hov-red" style="text-decoration:none;color:#5d564f;cursor:pointer;white-space:nowrap;padding:15px 8px;border-bottom:2px solid transparent;">News</a>
      <a href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>" onmouseenter="DIN.closeMega()" class="hov-red" style="text-decoration:none;color:#5d564f;cursor:pointer;white-space:nowrap;padding:15px 8px;border-bottom:2px solid transparent;">Contact Us</a>
    </nav>
  </div>

  <!-- full-width mega menu mount (filled by JS) -->
  <div id="mega-root" class="mega-panel" onmouseleave="DIN.closeMega()" style="position:absolute;left:0;right:0;top:100%;background:#fff;border-top:1px solid #f1e3e2;box-shadow:0 30px 60px -28px rgba(80,30,30,0.28);"></div>

</header>

<!-- spotlight search — kept OUTSIDE <header> so the scrim covers the navbar as one
     continuous layer; inside the header it painted over the header's opaque white
     background and showed a lighter maroon band/seam across the nav. -->
<div id="search-overlay" onclick="DIN.closeSearch()" style="display:none;position:fixed;inset:0;z-index:1200;background:radial-gradient(125% 110% at 50% 0%, rgba(122,12,20,0.62), rgba(16,9,9,0.90) 58%);backdrop-filter:blur(18px) saturate(115%);-webkit-backdrop-filter:blur(18px) saturate(115%);align-items:flex-start;justify-content:center;padding:0 20px;">
  <div onclick="event.stopPropagation()" style="margin-top:13vh;width:660px;max-width:100%;background:#fff;border-radius:18px;box-shadow:0 40px 90px -30px rgba(0,0,0,0.5);overflow:hidden;">
    <div style="display:flex;align-items:center;gap:16px;padding:22px 26px;border-bottom:1px solid #f1e3e2;">
      <span style="color:#9a0f1a;display:flex;"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg></span>
      <input id="search-input" placeholder="Search services, guides and news…" style="flex:1;border:none;outline:none;font-size:20px;font-family:'Jost',sans-serif;color:#2c2622;background:transparent;" />
      <span style="font-family:'Jost',sans-serif;font-size:11px;letter-spacing:1px;color:#9a948c;border:1px solid #eaddda;border-radius:6px;padding:5px 9px;">ESC</span>
    </div>
    <div style="padding:18px 22px 24px;">
      <div id="search-label" style="font-family:'Jost',sans-serif;font-size:11px;letter-spacing:2px;color:#b9603f;text-transform:uppercase;margin-bottom:14px;">Popular services</div>
      <div id="search-links" style="display:grid;grid-template-columns:1fr 1fr;gap:8px;"></div>
    </div>
  </div>
</div>
