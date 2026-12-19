/* ============================================================
   Din Solicitors — Home (Kindred)
   Interactivity ported from the Claude Design prototype.
   No framework: plain state + render functions over the DOM.
   ============================================================ */
(function () {
  'use strict';

  // When this theme is served by WordPress the page lives at the site root, so
  // theme-relative paths like "assets/img/…" must be prefixed with the theme
  // URL. functions.php exposes that base via wp_localize_script (DIN_THEME).
  // Falls back to '' so the file still works as a plain static page.
  var ASSET_BASE = (window.DIN_THEME && window.DIN_THEME.assetBase) || '';
  var HOME_URL = (window.DIN_THEME && window.DIN_THEME.homeUrl) || 'index.html';
  function asset(p) {
    if (!p) return p;
    return /^(https?:)?\/\//.test(p) ? p : ASSET_BASE + p;
  }

  var px = function (id) {
    return 'https://images.pexels.com/photos/' + id + '/pexels-photo-' + id + '.jpeg?auto=compress&cs=tinysrgb&w=800';
  };
  // Real page URLs for the mega-menu (pages created under these slugs in WP).
  var P = 'services/personal-injury/', RTA = P + 'road-traffic-accident/',
      PUB = P + 'accident-in-a-public-place/', WORK = P + 'accident-at-work/',
      CRIM = P + 'criminal-injury/', SPEC = P + 'specialist-injury/',
      RTAL = 'services/road-traffic-accident-losses/', HOUSE = 'services/tenant-housing/',
      DEBT = 'services/debt-recovery/', MIL = 'services/military-personnel/';
  var PATHS = {
    'Personal Injury': P, 'Road Traffic Accident Losses': RTAL, 'Tenant Housing Claim': HOUSE,
    'Debt Recovery': DEBT, 'Military Personnel': MIL, 'Make a Claim': 'make-a-claim/',
    'News': 'news/', 'Case Studies': 'case-studies/', 'Testimonials': 'testimonials/', 'Contact Us': 'make-a-claim/',
    'Personal Injury Claim Calculator': 'personal-injury-claim-calculator/',
    'Credit Hire': RTAL + 'credit-hire/', 'Credit Repair': RTAL + 'credit-repair/', 'Credit Recovery & Storage': RTAL + 'credit-recovery-and-storage/', 'Vehicle Damage': RTAL + 'vehicle-damage/',
    'Car Accident Claim': RTA + 'car-accident-claim/', 'Motorbike Accident Claim': RTA + 'motorbike-accident-claim/', 'Cyclist Accident Claim': RTA + 'cyclist-accident-claim/', 'Pedestrian Accident Claim': RTA + 'pedestrian-accident-claim/', 'E-Scooter Claim': RTA + 'e-scooter-accident-claim/', 'Train & Rail Accident Claim': RTA + 'train-and-rail-accident-claim/', 'Bus & Coach Claim': RTA + 'bus-and-coach-accident-claim/', 'Boat, Ship & Ferry Claim': RTA + 'boat-ship-and-ferry-accident-claim/',
    'Slip, Trip or Fall Claim': PUB + 'slip-trip-and-fall-accident-claim/', 'Supermarket Accident Claim': PUB + 'supermarket-accident-claim/', 'Shopping Accident Claim': PUB + 'shopping-accident-claim/', 'Holiday Accident Claim': PUB + 'holiday-accident-claim/', 'Stair Fall Accident Claim': PUB + 'stair-fall-accident-claim/', 'Claims Against the Council': PUB + 'claims-against-the-council/', 'Pavement Accident Claim': PUB + 'pavement-accident-claim/', 'Accident on Private Property': PUB + 'accident-on-private-property-claim/',
    'Warehouse or Factory Injury': WORK + 'warehouse-or-factory-accident-claim/', 'Machinery Accident Injury': WORK + 'machinery-accident-injury-claim/', 'Manual Handling Injury': WORK + 'manual-handling-injury-claim/', 'Office Place Injury': WORK + 'office-workplace-injury-claim/', 'Needle Stick Injury': WORK + 'needle-stick-injury-claim/', 'Delivery Driver Injury': WORK + 'delivery-driver-injury-claim/', 'Construction Site Injury': WORK + 'construction-site-injury-claim/',
    'Physical Abuse Claim': CRIM + 'physical-abuse-claim/', 'Mental Abuse Claim': CRIM + 'mental-abuse-claim/', 'Scarring Claim': CRIM + 'scarring-claim/', 'Hit and Run Claim': CRIM + 'hit-and-run-claim/', 'Loss of Earnings Claim': CRIM + 'loss-of-earnings-claim/',
    'Dog Bite Injury Claim': SPEC + 'dog-bite-injury-claim/', 'Faulty Product Injury': SPEC + 'faulty-product-injury-claim/', 'Fatal Accident Claim': SPEC + 'fatal-accident-claim/', 'Cosmetic Injury Claim': SPEC + 'cosmetic-injury-claim/', 'Catastrophic Injury Claim': SPEC + 'catastrophic-injury-claim/', 'Brain Injury Claim': SPEC + 'brain-injury-claim/', 'Broken Bone Claim': SPEC + 'broken-bone-claim/',
    'Housing Disrepair Claim': HOUSE + 'housing-disrepair-claim/', 'Housing Repair Breach Claim': HOUSE + 'housing-repair-breach-claim/', 'Tenancy Deposit Claim': HOUSE + 'tenancy-deposit-claim/',
    'Letter Before Action': DEBT + 'letter-before-action/', 'Pre-Action Protocol': DEBT + 'pre-action-protocol/', 'Enforcement': DEBT, 'Invoice Recovery': DEBT + 'invoice-recovery/', 'Tracing Individuals': DEBT + 'tracing-individuals/', 'Alternative Dispute Resolution': DEBT + 'alternative-dispute-resolution/', 'Insolvency & Winding Up Petitions': DEBT + 'insolvency-and-winding-up-petitions/',
    'Military Hearing Loss Claim': MIL + 'military-hearing-loss-claim/', 'Military Bullying & Harassment Claim': MIL + 'military-bullying-and-harassment-claim/', 'Military Non-Freezing Cold Injury Claim': MIL + 'military-non-freezing-cold-injury-claim/', 'Military Parachute Accident Claim': MIL + 'military-parachute-accident-claim/', 'Military Training Accident Claim': MIL + 'military-training-accident-claim/'
  };
  function U(path) { return HOME_URL + (path || ''); }
  function url(name) { if (PATHS[name]) return HOME_URL + PATHS[name]; if (/calculator/i.test(name)) return HOME_URL + 'compensation-calculators/'; return HOME_URL + 'services/'; }
  var svc = function () { return HOME_URL; };

  // Map a menu item to a related Font Awesome icon (keyword match, ordered most-specific first).
  var ICON_MAP = [
    ['motorbike', 'fa-motorcycle'], ['motorcycle', 'fa-motorcycle'],
    ['cyclist', 'fa-bicycle'], ['bicycle', 'fa-bicycle'],
    ['pedestrian', 'fa-person-walking'], ['e-scooter', 'fa-bolt'],
    ['train', 'fa-train'], ['rail', 'fa-train-tram'], ['bus', 'fa-bus'], ['coach', 'fa-bus'],
    ['boat', 'fa-ship'], ['ship', 'fa-ship'], ['ferry', 'fa-ship'],
    ['hit and run', 'fa-car-burst'], ['vehicle damage', 'fa-car-burst'],
    ['credit hire', 'fa-car-side'], ['car', 'fa-car'],
    ['slip', 'fa-person-falling'], ['trip or fall', 'fa-person-falling'], ['stair', 'fa-stairs'],
    ['supermarket', 'fa-cart-shopping'], ['shopping', 'fa-cart-shopping'],
    ['holiday', 'fa-umbrella-beach'], ['council', 'fa-building-columns'],
    ['pavement', 'fa-road'], ['private property', 'fa-house-chimney'],
    ['warehouse', 'fa-warehouse'], ['factory', 'fa-industry'], ['storage', 'fa-warehouse'],
    ['machinery', 'fa-gears'], ['manual handling', 'fa-hand-holding-hand'],
    ['office', 'fa-briefcase'], ['needle', 'fa-syringe'],
    ['delivery', 'fa-truck'], ['construction', 'fa-helmet-safety'],
    ['physical abuse', 'fa-hand-fist'], ['brain injury', 'fa-brain'], ['mental', 'fa-brain'], ['scarring', 'fa-bandage'],
    ['broken bone', 'fa-bone'], ['loss of earnings', 'fa-sack-dollar'],
    ['dog bite', 'fa-dog'], ['faulty product', 'fa-triangle-exclamation'],
    ['fatal', 'fa-heart-crack'], ['cosmetic', 'fa-spa'], ['catastrophic', 'fa-wheelchair'],
    ['hearing loss', 'fa-ear-deaf'], ['bullying', 'fa-shield-halved'], ['harassment', 'fa-shield-halved'],
    ['cold injury', 'fa-snowflake'], ['non-freezing', 'fa-snowflake'],
    ['parachute', 'fa-person-falling-burst'], ['training accident', 'fa-dumbbell'],
    ['housing disrepair', 'fa-house-crack'], ['repair breach', 'fa-house-crack'], ['disrepair', 'fa-house-crack'],
    ['tenancy deposit', 'fa-money-bill-wave'], ['deposit', 'fa-money-bill-wave'],
    ['housing', 'fa-house'], ['tenant', 'fa-house'],
    ['credit repair', 'fa-screwdriver-wrench'],
    ['letter before action', 'fa-envelope-open-text'], ['pre-action', 'fa-file-contract'],
    ['enforcement', 'fa-gavel'], ['invoice', 'fa-file-invoice-dollar'],
    ['tracing', 'fa-magnifying-glass'], ['dispute resolution', 'fa-handshake'],
    ['insolvency', 'fa-scale-unbalanced'], ['winding up', 'fa-scale-unbalanced'],
    ['military', 'fa-shield-halved'], ['debt', 'fa-money-bill-wave'],
    ['road traffic', 'fa-car'], ['personal injury', 'fa-user-injured']
  ];
  function iconFor(name) {
    var n = (name || '').toLowerCase();
    for (var i = 0; i < ICON_MAP.length; i++) { if (n.indexOf(ICON_MAP[i][0]) >= 0) return ICON_MAP[i][1]; }
    return 'fa-scale-balanced';
  }
  function ico(name) {
    return '<i class="fa-solid ' + iconFor(name) + '" style="color:#9a0f1a;font-size:13px;width:16px;text-align:center;flex-shrink:0;"></i>';
  }
  // square service tile (icon chip on top, label below) used inside the megas
  function megaTile(name) {
    return '<a href="' + url(name) + '" class="mega-tile"><span class="tile-ic"><i class="fa-solid ' + iconFor(name) + '"></i></span><span>' + esc(name) + '</span></a>';
  }

  /* ---------------- DATA ---------------- */

  // Hero: typed word + slide image + per-slide review (all synced to one index)
  // Headline phrases — synced to the slides, keyword-aligned (UK SEMrush volumes).
  // "claim" kept where it's the search term; debt recovery intentionally has no "claim".
  var WORDS = [
    'personal injury claim.', 'housing disrepair claim.', 'road traffic accident claim.',
    'debt recovery.', 'military hearing loss claim.'
  ];
  var SLIDES = [
    { img: 'assets/img/personal-injury-claim.webp', label: 'Personal Injury',
      review: { quote: 'They handled everything — the calls, the paperwork — while I simply focused on getting better.', name: 'A. Hussain', source: 'Google', mark: 'G', markColor: '#4285F4' } },
    { img: 'assets/img/housing-disrepair-claim.webp', label: 'Housing Disrepair',
      review: { quote: 'Months of damp my landlord ignored — Din got it fixed and won me compensation.', name: 'S. Walker', source: 'Trustpilot', mark: '★', markColor: '#00b67a' } },
    { img: 'assets/img/road-traffic-accidents-claim.webp', label: 'Road Traffic Accidents',
      review: { quote: 'After my car accident they took the stress away and recovered every penny I was owed.', name: 'J. Brennan', source: 'Google', mark: 'G', markColor: '#4285F4' } },
    { img: 'assets/img/debt-recovery.webp', label: 'Debt Recovery',
      review: { quote: 'Unpaid invoices were crippling my business. They recovered the debt quickly and professionally.', name: 'M. Idris', source: 'ReviewSolicitors', mark: '◆', markColor: '#9a0f1a' } },
    { img: 'assets/img/millitary-hearing-loss.webp', label: 'Military Hearing Loss',
      review: { quote: 'They understood service life and fought my hearing loss claim with real care and respect.', name: 'Cpl. T. Reid', source: 'Google', mark: 'G', markColor: '#4285F4' } }
  ];

  // Personal Injury — tabbed mega
  var PI_TABS = [
    { title: 'Road Traffic Accident Injury', hub: RTA, desc: 'Expert legal support for every type of road traffic accident — helping you secure the compensation you deserve.',
      items: ['Car Accident Claim', 'Motorbike Accident Claim', 'Cyclist Accident Claim', 'Pedestrian Accident Claim', 'E-Scooter Claim', 'Train & Rail Accident Claim', 'Bus & Coach Claim', 'Boat, Ship & Ferry Claim'] },
    { title: 'Accident & Injury in a Public Place', hub: PUB, desc: 'Compensation for accidents that occur in public spaces — our experts guide you through every step.',
      items: ['Slip, Trip or Fall Claim', 'Supermarket Accident Claim', 'Shopping Accident Claim', 'Holiday Accident Claim', 'Stair Fall Accident Claim', 'Claims Against the Council', 'Pavement Accident Claim', 'Accident on Private Property'] },
    { title: 'Accident & Injury at Work', hub: WORK, desc: 'Specialised support for work-related incidents — ensuring you receive fair compensation from your employer.',
      items: ['Warehouse or Factory Injury', 'Machinery Accident Injury', 'Manual Handling Injury', 'Office Place Injury', 'Needle Stick Injury', 'Delivery Driver Injury', 'Construction Site Injury'] },
    { title: 'Criminal Injury Claims', hub: CRIM, desc: 'Support for victims of criminal incidents — handled with sensitivity, discretion and expertise.',
      items: ['Physical Abuse Claim', 'Mental Abuse Claim', 'Scarring Claim', 'Hit and Run Claim', 'Loss of Earnings Claim'] },
    { title: 'Specialist Injury Claims', hub: SPEC, desc: 'Expert handling of complex and specialised injury cases requiring comprehensive, dedicated support.',
      items: ['Brain Injury Claim', 'Broken Bone Claim', 'Dog Bite Injury Claim', 'Faulty Product Injury', 'Fatal Accident Claim', 'Cosmetic Injury Claim', 'Catastrophic Injury Claim'] }
  ];

  // Box-style / image megas
  var BOX = {
    housing: { kind: 'image', path: 'services/tenant-housing/', title: 'Tenant Housing Claim',
      desc: 'Expert guidance on tenant housing claims, addressing disputes and unsafe living conditions for fair compensation.',
      items: [
        { name: 'Housing Disrepair Claim', img: 'assets/img/housing-disrepair-claim.webp' },
        { name: 'Housing Repair Breach Claim', img: px(5669619) },
        { name: 'Tenancy Deposit Claim', img: px(5668882) }
      ] },
    debt: { kind: 'box', path: 'services/debt-recovery/', title: 'Debt Recovery Action',
      desc: 'Recover outstanding debts quickly and effectively with professional legal support and tailored solutions.',
      items: ['Letter Before Action', 'Pre-Action Protocol', 'Enforcement', 'Invoice Recovery', 'Tracing Individuals', 'Alternative Dispute Resolution', 'Insolvency & Winding Up Petitions'] },
    military: { kind: 'box', path: 'services/military-personnel/', title: 'Military Personnel',
      desc: 'Get expert legal support for military personnel dealing with injuries, claims and service-related issues.',
      items: ['Military Hearing Loss Claim', 'Military Bullying & Harassment Claim', 'Military Non-Freezing Cold Injury Claim', 'Military Parachute Accident Claim', 'Military Training Accident Claim'] }
  };
  // Debt Recovery "Fees & Costs" — surfaced in BOTH the desktop mega and the
  // mobile drawer (both read BOX.debt.items). Added ONLY once the page is
  // published; functions.php sends an empty debtCostsUrl while it is a draft,
  // so there is never a menu link pointing at a 404.
  if (window.DIN_THEME && DIN_THEME.debtCostsUrl) {
    PATHS['Fees & Costs'] = 'services/debt-recovery/costs/';
    BOX.debt.items.push('Fees & Costs');
  }
  var RTA_ITEMS = ['Credit Hire', 'Credit Repair', 'Credit Recovery & Storage', 'Vehicle Damage'];
  var CALC_ITEMS = ['Personal Injury Claim Calculator', 'Road Traffic Accident Calculator', 'Housing Disrepair Calculator', 'Military Injury Calculator', 'General Compensation Calculator'];

  // Personal injury "in depth" section (separate from mega)
  var TABS = PI_TABS;

  var TESTI = [
    { quote: 'From the first call they put me at ease. They handled everything — the paperwork, the calls, the negotiations — and I simply focused on getting better.', name: 'A. Hussain', meta: 'PERSONAL INJURY CLAIM', source: 'Google', mark: 'G', markColor: '#4285F4' },
    { quote: 'Professional, transparent and genuinely on my side. I never felt like just another case number, and the result spoke for itself.', name: 'S. Walker', meta: 'HOUSING DISREPAIR CLAIM', source: 'Trustpilot', mark: '★', markColor: '#00b67a' },
    { quote: 'When unpaid invoices threatened my business, Din Solicitors recovered what I was owed quickly and professionally, while keeping the relationship intact.', name: 'M. Idris', meta: 'DEBT RECOVERY', source: 'ReviewSolicitors', mark: '◆', markColor: '#9a0f1a' }
  ];

  var FAQS = [
    { q: 'Who are Din Solicitors?', a: 'Din Solicitors is the trading name of Din & Associates Ltd, a No Win No Fee law firm based in Halifax, West Yorkshire, acting for clients across England and Wales. We have decades of combined experience in personal injury, road traffic accidents, housing disrepair, debt recovery and military claims.' },
    { q: 'What does No Win No Fee mean?', a: 'With a No Win No Fee agreement (a Conditional Fee Agreement) you pay nothing upfront and nothing in legal fees if your claim is unsuccessful. If you win, an agreed success fee is deducted from your compensation, and we explain exactly how much before you commit.' },
    { q: 'How do I know if I can make a claim?', a: 'You may be able to claim if you have suffered an injury, loss or damage in the last three years because of someone else’s negligence. Contact us for a free, no-obligation assessment and we will tell you honestly whether you have a claim.' },
    { q: 'How much compensation could I receive?', a: 'It depends on the severity of your injury or loss and how it has affected your life and finances. After a free assessment we can give you a realistic estimate based on your individual circumstances.' },
    { q: 'How does the claims process work?', a: 'Start with a free consultation. We review your claim, gather evidence, instruct medical experts where needed and deal with the other side on your behalf. The vast majority of claims settle without going to court.' },
    { q: 'How can I contact Din Solicitors?', a: 'Call us on 01422 647175, email info@dinsolicitors.co.uk, or use the enquiry form on our Make a Claim page. We act for clients throughout England and Wales.' }
  ];

  var SEARCH_LINKS = [
    'Personal Injury', 'Road Traffic Accident Losses', 'Tenant Housing Claim',
    'Debt Recovery', 'Military Personnel', 'Make a Claim'
  ];

  // Flat, de-duped index of everything searchable (basic live filter; full search later).
  var SEARCH_INDEX = (function () {
    var s = ['Personal Injury', 'Road Traffic Accident Losses', 'Tenant Housing Claim',
      'Debt Recovery', 'Military Personnel', 'Catastrophic Injury',
      'Make a Claim', 'News', 'Case Studies', 'Testimonials', 'Contact Us'];
    PI_TABS.forEach(function (t) { s.push(t.title); t.items.forEach(function (i) { s.push(i); }); });
    s = s.concat(RTA_ITEMS, CALC_ITEMS);
    BOX.housing.items.forEach(function (i) { s.push(i.name); });
    s = s.concat(BOX.debt.items, BOX.military.items);
    var seen = {}, out = [];
    s.forEach(function (n) { var k = n.toLowerCase(); if (!seen[k]) { seen[k] = 1; out.push(n); } });
    return out;
  })();

  /* ---------------- STATE ---------------- */
  var state = { slide: 0, tab: 0, testi: 0, faq: 0, piTab: 0, openMenu: null, searchOpen: false, typed: 'personal injury claim.' };
  var typeT = null, cycleT = null;

  var $ = function (id) { return document.getElementById(id); };
  var esc = function (s) { return String(s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;'); };

  /* ---------------- RECENTLY VIEWED (privacy-friendly: localStorage only, nothing leaves the browser) ---------------- */
  var DIN_RV_KEY = 'din_recent_v1';
  function rvGet() {
    try { var a = JSON.parse(localStorage.getItem(DIN_RV_KEY) || '[]'); return Array.isArray(a) ? a : []; }
    catch (e) { return []; }
  }
  function rvRecord() {
    try {
      var path = location.pathname + location.search;
      if (/\/(wp-admin|wp-login|thank-you|cart|checkout)(\/|$|\?)/i.test(path)) return;
      var title = (document.title || '').replace(/\s*[|–—-]\s*Din Solicitors.*$/i, '').trim();
      if (!title) return;
      var list = rvGet().filter(function (it) { return it && it.u !== path; });
      list.unshift({ t: title, u: path });
      if (list.length > 6) list = list.slice(0, 6);
      localStorage.setItem(DIN_RV_KEY, JSON.stringify(list));
    } catch (e) {}
  }
  function rvRows(list) {
    return list.map(function (it) {
      return '<a href="' + esc(it.u) + '" class="hov-mega-item" style="text-decoration:none;display:flex;align-items:center;gap:12px;padding:13px 16px;border-radius:12px;background:#faf7f6;border:1px solid #f1e3e2;font-family:\'Manrope\',sans-serif;font-size:14.5px;color:#3a342e;overflow:hidden;">' +
        '<i class="fa-solid fa-clock-rotate-left" style="color:#9a0f1a;font-size:14px;flex:none;"></i>' +
        '<span style="overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">' + esc(it.t) + '</span></a>';
    }).join('');
  }

  /* ---------------- HERO: synced typing + crossfade ---------------- */
  function renderHeroStatic() {
    if (!$('hero-slides')) return;   // homepage-only; skip on inner pages
    var html = '';
    for (var i = 0; i < SLIDES.length; i++) {
      html += '<div class="hero-slide" data-i="' + i + '" style="position:absolute;inset:0;opacity:' + (i === 0 ? 1 : 0) + ';transition:opacity 1.2s ease;">' +
        '<img src="' + asset(SLIDES[i].img) + '" alt="' + esc(SLIDES[i].label) + '" style="width:100%;height:100%;object-fit:cover;display:block;" /></div>';
    }
    $('hero-slides').innerHTML = html;

    var dots = '';
    for (var d = 0; d < SLIDES.length; d++) {
      dots += '<button data-i="' + d + '" aria-label="Slide ' + (d + 1) + '" style="width:6px;height:6px;border-radius:6px;border:none;background:rgba(255,255,255,0.55);cursor:pointer;padding:0;transition:all 0.4s ease;"></button>';
    }
    $('dn-dots').innerHTML = dots;
    Array.prototype.forEach.call($('dn-dots').children, function (btn) {
      btn.addEventListener('click', function () { pickSlide(parseInt(btn.getAttribute('data-i'), 10)); });
    });
    paintSlide();
  }

  function paintSlide() {
    if (!$('hero-slides')) return;
    var cur = state.slide;
    Array.prototype.forEach.call($('hero-slides').children, function (el) {
      el.style.opacity = (parseInt(el.getAttribute('data-i'), 10) === cur) ? '1' : '0';
    });
    Array.prototype.forEach.call($('dn-dots').children, function (btn) {
      var on = parseInt(btn.getAttribute('data-i'), 10) === cur;
      btn.style.width = on ? '26px' : '6px';
      btn.style.background = on ? '#ffffff' : 'rgba(255,255,255,0.55)';
    });
    $('dn-slide-label').textContent = SLIDES[cur].label;
    var r = SLIDES[cur].review;
    $('dn-rev-quote').textContent = '“' + r.quote + '”';
    $('dn-rev-name').textContent = '— ' + r.name;
    $('dn-rev-source').textContent = r.source;
    var m = $('dn-rev-mark');
    m.textContent = r.mark;
    m.style.background = r.markColor;
  }

  function setTyped(v) { state.typed = v; var el = $('dn-typed'); if (el) el.textContent = v; }
  function advance() { goToSlide((state.slide + 1) % SLIDES.length); }
  function goToSlide(i) {
    clearTimeout(typeT); clearTimeout(cycleT);
    state.slide = i;
    paintSlide();
    eraseThenType(WORDS[i]);
  }
  function eraseThenType(target) {
    var cur = state.typed || '';
    if (cur.length > 0) {
      setTyped(cur.slice(0, -1));
      typeT = setTimeout(function () { eraseThenType(target); }, 30);
    } else {
      typeIn(target, 0);
    }
  }
  function typeIn(target, n) {
    if (n <= target.length) {
      setTyped(target.slice(0, n));
      typeT = setTimeout(function () { typeIn(target, n + 1); }, 80);
    } else {
      cycleT = setTimeout(advance, 2800);
    }
  }
  function pickSlide(i) { if (i !== state.slide) goToSlide(i); }

  /* ---------------- HEADER MEGA MENUS ---------------- */
  function megaLeftPanel(box) {
    return '<div style="padding:34px 40px;border-right:1px solid #f4ebea;background:#fdf8f7;display:flex;flex-direction:column;">' +
      '<div style="font-family:\'Jost\',sans-serif;font-size:12px;letter-spacing:2px;color:#9a0f1a;text-transform:uppercase;margin-bottom:14px;">Our service</div>' +
      '<a href="' + U(box.path) + '" class="hov-box-title" style="text-decoration:none;font-family:\'Jost\',sans-serif;font-size:26px;font-weight:300;color:#2c2622;line-height:1.2;margin-bottom:14px;">' + esc(box.title) + '</a>' +
      '<p style="font-size:14.5px;line-height:1.7;color:#6d655c;margin:0 0 24px;">' + esc(box.desc) + '</p>' +
      '<a href="' + U(box.path) + '" class="hov-btn-red" style="display:inline-flex;align-items:center;gap:8px;font-family:\'Jost\',sans-serif;font-size:14px;color:#fff;background:#9a0f1a;border-radius:40px;padding:13px 26px;text-decoration:none;align-self:flex-start;margin-bottom:18px;">View full service →</a>' +
      '<a href="tel:01422647175" style="font-family:\'Jost\',sans-serif;font-size:13.5px;color:#6d655c;text-decoration:none;margin-top:auto;">Speak to a solicitor — <span style="color:#9a0f1a;">01422 647175</span></a>' +
      '</div>';
  }

  function renderMega(key) {
    var html = '';
    if (key === 'pi') {
      var tabsHtml = '';
      for (var i = 0; i < PI_TABS.length; i++) {
        var on = state.piTab === i;
        tabsHtml += '<div data-i="' + i + '" class="pi-mega-tab" style="display:flex;align-items:center;justify-content:space-between;gap:12px;padding:15px 16px;border-radius:12px;cursor:pointer;background:' +
          (on ? '#9a0f1a' : 'transparent') + ';color:' + (on ? '#fff' : '#3a342e') +
          ';font-family:\'Jost\',sans-serif;font-size:13.5px;white-space:nowrap;transition:all 0.18s ease;">' +
          esc(PI_TABS[i].title) + ' <span style="font-size:13px;opacity:' + (on ? '1' : '0') + ';">→</span></div>';
      }
      var active = PI_TABS[state.piTab];
      var piHubs = [RTA, PUB, WORK, CRIM, SPEC];
      var itemsHtml = '';
      for (var j = 0; j < active.items.length; j++) { itemsHtml += megaTile(active.items[j]); }
      html = '<div class="mega-grid" style="max-width:1440px;margin:0 auto;display:grid;grid-template-columns:350px 1fr;">' +
        '<div style="padding:24px;border-right:1px solid #f4ebea;background:#fdf8f7;display:flex;flex-direction:column;gap:6px;">' + tabsHtml +
          '<a href="' + U('services/personal-injury/') + '" style="margin-top:auto;display:flex;align-items:center;gap:8px;padding:13px 16px;font-family:\'Jost\',sans-serif;font-size:13.5px;color:#9a0f1a;text-decoration:none;border-top:1px solid #f4ebea;">View all Personal Injury →</a>' +
        '</div>' +
        '<div style="padding:26px 36px;">' +
          '<div class="mega-tiles">' + itemsHtml + '</div>' +
          '<a href="' + U(piHubs[state.piTab]) + '" class="hov-red" style="display:inline-flex;align-items:center;gap:8px;margin-top:18px;font-family:\'Jost\',sans-serif;font-size:14px;color:#9a0f1a;text-decoration:none;">View all ' + esc(active.title) + ' →</a>' +
        '</div></div>';
    } else if (key === 'housing') {
      var box = BOX.housing;
      var cards = '';
      for (var h = 0; h < box.items.length; h++) {
        cards += '<a href="' + url(box.items[h].name) + '" class="hov-border-red" style="text-decoration:none;display:flex;flex-direction:column;background:#fff;border:1px solid #f1e3e2;border-radius:14px;overflow:hidden;">' +
          '<img src="' + asset(box.items[h].img) + '" alt="' + esc(box.items[h].name) + '" style="width:100%;height:130px;object-fit:cover;display:block;" />' +
          '<div style="display:flex;align-items:center;justify-content:space-between;gap:10px;padding:16px 18px;font-family:\'Jost\',sans-serif;font-size:15px;color:#2c2622;"><span style="display:flex;align-items:center;gap:10px;">' + ico(box.items[h].name) + esc(box.items[h].name) + '</span> <span style="color:#9a0f1a;font-size:13px;flex-shrink:0;">→</span></div></a>';
      }
      html = '<div class="mega-grid" style="max-width:1440px;margin:0 auto;display:grid;grid-template-columns:0.85fr 2fr;">' +
        megaLeftPanel(box) +
        '<div style="padding:34px 40px;">' +
          '<div style="font-family:\'Jost\',sans-serif;font-size:12px;letter-spacing:2px;color:#b9603f;text-transform:uppercase;margin-bottom:18px;">What we handle</div>' +
          '<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;">' + cards + '</div>' +
        '</div></div>';
    } else { // debt / military box
      var bx = BOX[key];
      var bitems = '';
      for (var k = 0; k < bx.items.length; k++) { bitems += megaTile(bx.items[k]); }
      html = '<div class="mega-grid" style="max-width:1440px;margin:0 auto;display:grid;grid-template-columns:0.85fr 2fr;">' +
        megaLeftPanel(bx) +
        '<div style="padding:34px 40px;">' +
          '<div style="font-family:\'Jost\',sans-serif;font-size:12px;letter-spacing:2px;color:#b9603f;text-transform:uppercase;margin-bottom:18px;">What we handle</div>' +
          '<div class="mega-tiles">' + bitems + '</div>' +
        '</div></div>';
    }
    var root = $('mega-root');
    root.innerHTML = html;
    if (key === 'pi') {
      Array.prototype.forEach.call(root.querySelectorAll('.pi-mega-tab'), function (tab) {
        tab.addEventListener('mouseenter', function () {
          var idx = parseInt(tab.getAttribute('data-i'), 10);
          if (idx !== state.piTab) { state.piTab = idx; renderMega('pi'); }
        });
      });
    }
  }

  function setNavActive(key) {
    Array.prototype.forEach.call(document.querySelectorAll('.nav-trigger'), function (t) {
      t.classList.toggle('is-active', t.getAttribute('data-menu') === key);
    });
  }

  function openMega(key) {
    if (state.openMenu === key) return;
    state.openMenu = key;
    setNavActive(key);
    var root = $('mega-root');
    // 'rta' and 'calc' are anchored dropdowns; the rest are full-width megas
    if (key === 'rta' || key === 'calc') {
      root.classList.remove('is-open');
      $('rta-dropdown').classList.toggle('is-open', key === 'rta');
      $('calc-dropdown').classList.toggle('is-open', key === 'calc');
    } else {
      $('rta-dropdown').classList.remove('is-open');
      $('calc-dropdown').classList.remove('is-open');
      renderMega(key);
      root.classList.add('is-open');
    }
  }

  function closeMega() {
    state.openMenu = null;
    setNavActive(null);
    $('mega-root').classList.remove('is-open');
    $('rta-dropdown').classList.remove('is-open');
    $('calc-dropdown').classList.remove('is-open');
  }

  /* ---------------- SPOTLIGHT SEARCH (basic live filter) ---------------- */
  function searchRow(name) {
    return '<a href="' + url(name) + '" class="hov-mega-item" style="text-decoration:none;display:flex;align-items:center;gap:12px;padding:13px 16px;border-radius:12px;background:#faf7f6;border:1px solid #f1e3e2;font-family:\'Manrope\',sans-serif;font-size:14.5px;color:#3a342e;">' +
      ico(name) + esc(name) + '</a>';
  }
  function renderSearch() {
    var q = ($('search-input') && $('search-input').value || '').trim().toLowerCase();
    var label = $('search-label'), box = $('search-links');
    if (!q) {
      box.style.gridTemplateColumns = '1fr 1fr';
      var cur = location.pathname + location.search;
      var rv = rvGet().filter(function (it) { return it.u !== cur; });
      if (rv.length) {
        label.textContent = 'Recently viewed';
        box.innerHTML = rvRows(rv) +
          '<div style="grid-column:1 / -1;margin:10px 2px 2px;font-family:\'Jost\',sans-serif;font-size:11px;letter-spacing:2px;color:#b9603f;text-transform:uppercase;">Popular services</div>' +
          SEARCH_LINKS.map(searchRow).join('');
      } else {
        label.textContent = 'Popular services';
        box.innerHTML = SEARCH_LINKS.map(searchRow).join('');
      }
      return;
    }
    var hits = SEARCH_INDEX.filter(function (n) { return n.toLowerCase().indexOf(q) >= 0; }).slice(0, 8);
    if (!hits.length) {
      label.textContent = 'No matches for “' + q + '”';
      box.innerHTML = '<div style="grid-column:1 / -1;padding:8px 4px 4px;font-family:\'Manrope\',sans-serif;font-size:14px;color:#9a948c;">Try “injury”, “housing”, “debt” or call us on 01422 647175.</div>';
      return;
    }
    label.textContent = hits.length + ' result' + (hits.length > 1 ? 's' : '');
    box.style.gridTemplateColumns = '1fr 1fr';
    box.innerHTML = hits.map(searchRow).join('');
  }
  function setSearchBtn() {
    var b = $('search-btn'), open = state.searchOpen;
    b.style.background = open ? '#9a0f1a' : '#fff';
    b.style.color = open ? '#fff' : '#9a0f1a';
    b.style.borderColor = open ? '#9a0f1a' : '#eaddda';
  }
  function toggleSearch() {
    state.searchOpen = !state.searchOpen;
    closeMega();
    $('search-overlay').style.display = state.searchOpen ? 'flex' : 'none';
    setSearchBtn();
    if (state.searchOpen) {
      var i = $('search-input');
      if (i) { i.value = ''; renderSearch(); setTimeout(function () { i.focus(); }, 30); }
    }
  }
  function closeSearch() {
    state.searchOpen = false;
    $('search-overlay').style.display = 'none';
    setSearchBtn();
  }

  /* ---------------- PERSONAL INJURY "IN DEPTH" SECTION ---------------- */
  function renderPiSection() {
    if (!$('pi-section-tabs')) return;   // homepage-only
    var html = '';
    for (var i = 0; i < TABS.length; i++) {
      var on = state.tab === i;
      html += '<div data-i="' + i + '" class="pi-sec-tab hov-border-soft" style="display:flex;align-items:center;justify-content:space-between;padding:16px 22px;border-radius:40px;cursor:pointer;background:' +
        (on ? '#fff' : 'transparent') + ';border:1px solid ' + (on ? '#e9c6c4' : 'rgba(0,0,0,0.1)') + ';">' +
        '<span style="font-family:\'Jost\',sans-serif;font-size:16px;color:' + (on ? '#2c2622' : '#5d564f') + ';">' + esc(TABS[i].title) + '</span>' +
        '<span style="color:#9a0f1a;">' + (on ? '→' : '') + '</span></div>';
    }
    var box = $('pi-section-tabs');
    box.innerHTML = html;
    Array.prototype.forEach.call(box.children, function (t) {
      t.addEventListener('click', function () { state.tab = parseInt(t.getAttribute('data-i'), 10); renderPiSection(); });
    });
    var active = TABS[state.tab];
    var hubUrl = U(active.hub || 'services/personal-injury/');
    $('pi-sec-title').innerHTML = '<a href="' + hubUrl + '" style="color:inherit;text-decoration:none;">' + esc(active.title) + '</a>';
    $('pi-sec-desc').textContent = active.desc;
    var items = '';
    for (var j = 0; j < active.items.length; j++) {
      items += '<a href="' + url(active.items[j]) + '" class="hov-bg-blush" style="background:#ffffff;border:1px solid #f1e3e2;border-radius:12px;padding:16px 18px;display:flex;align-items:center;gap:12px;text-decoration:none;">' +
        '<span style="color:#9a0f1a;font-size:13px;">→</span>' +
        '<span style="font-size:14px;color:#3a342e;">' + esc(active.items[j]) + '</span></a>';
    }
    // "View all" link to the category hub, spanning both grid columns.
    items += '<a href="' + hubUrl + '" style="grid-column:1 / -1;margin-top:6px;font-family:\'Jost\',sans-serif;font-size:14px;color:#9a0f1a;text-decoration:none;display:inline-flex;align-items:center;gap:8px;">View all ' + esc(active.title) + ' claims <span>→</span></a>';
    $('pi-sec-items').innerHTML = items;
  }

  /* ---------------- TESTIMONIALS ---------------- */
  function renderTesti() {
    if (!$('testi-quote')) return;   // homepage-only
    var t = TESTI[state.testi];
    $('testi-quote').textContent = '“' + t.quote + '”';
    $('testi-name').textContent = t.name;
    $('testi-meta').textContent = t.meta;
    $('testi-source').textContent = t.source;
    var m = $('testi-mark');
    m.textContent = t.mark;
    m.style.background = t.markColor;
    var dots = '';
    for (var i = 0; i < TESTI.length; i++) {
      var on = state.testi === i;
      dots += '<button data-i="' + i + '" aria-label="Story ' + (i + 1) + '" style="width:' + (on ? '26px' : '8px') + ';height:8px;border-radius:8px;border:none;background:' + (on ? '#9a0f1a' : 'rgba(0,0,0,0.18)') + ';cursor:pointer;padding:0;"></button>';
    }
    var box = $('testi-dots');
    box.innerHTML = dots;
    Array.prototype.forEach.call(box.children, function (b) {
      b.addEventListener('click', function () { state.testi = parseInt(b.getAttribute('data-i'), 10); renderTesti(); });
    });
  }
  function prevTesti() { state.testi = (state.testi + TESTI.length - 1) % TESTI.length; renderTesti(); }
  function nextTesti() { state.testi = (state.testi + 1) % TESTI.length; renderTesti(); }

  /* ---------------- FAQ ---------------- */
  function renderFaq() {
    if (!$('faq-list')) return;   // homepage-only
    var html = '';
    for (var i = 0; i < FAQS.length; i++) {
      var open = state.faq === i;
      html += '<div data-i="' + i + '" class="faq-item" style="border:1px solid ' + (open ? '#e9c6c4' : '#f1e3e2') + ';background:' + (open ? '#fff' : 'transparent') + ';border-radius:14px;padding:22px 24px;cursor:pointer;margin-bottom:12px;">' +
        '<div style="display:flex;align-items:center;justify-content:space-between;gap:24px;">' +
          '<span style="font-family:\'Jost\',sans-serif;font-size:18px;color:#2c2622;line-height:1.3;">' + esc(FAQS[i].q) + '</span>' +
          '<span style="color:#9a0f1a;font-size:24px;line-height:1;flex-shrink:0;">' + (open ? '–' : '+') + '</span>' +
        '</div>' +
        (open ? '<p style="font-size:15px;line-height:1.75;color:#6d655c;margin:14px 0 0;max-width:640px;">' + esc(FAQS[i].a) + '</p>' : '') +
        '</div>';
    }
    var box = $('faq-list');
    box.innerHTML = html;
    Array.prototype.forEach.call(box.children, function (el) {
      el.addEventListener('click', function () {
        var i = parseInt(el.getAttribute('data-i'), 10);
        state.faq = (state.faq === i) ? -1 : i;
        renderFaq();
      });
    });
  }

  /* ---------------- MOBILE DRAWER (app-style) ---------------- */
  function buildMobileNav() {
    var groups = [
      { label: 'Personal Injury', hub: 'services/personal-injury/', sub: PI_TABS.map(function (t) { return t.title; }), subHubs: [RTA, PUB, WORK, CRIM, SPEC] },
      { label: 'Road Traffic Accident Losses', hub: RTAL, sub: RTA_ITEMS },
      { label: 'Tenant Housing', hub: HOUSE, sub: BOX.housing.items.map(function (i) { return i.name; }) },
      { label: 'Debt Recovery', hub: DEBT, sub: BOX.debt.items },
      { label: 'Military Personnel', hub: MIL, sub: BOX.military.items },
      { label: 'Claim Calculator', hub: 'compensation-calculators/', sub: CALC_ITEMS }
    ];
    var links = [
      { label: 'Case Studies', href: U('case-studies/') },
      { label: 'Testimonials', href: U('testimonials/') },
      { label: 'News', href: U('news/') },
      { label: 'Contact Us', href: U('contact-us/') }
    ];
    var html = '<a class="m-link" href="' + HOME_URL + '">Home</a>';
    for (var g = 0; g < groups.length; g++) {
      var sub = '';
      for (var s = 0; s < groups[g].sub.length; s++) {
        var sHref = groups[g].subHubs ? U(groups[g].subHubs[s]) : url(groups[g].sub[s]);
        sub += '<a href="' + sHref + '" data-close="1">' + esc(groups[g].sub[s]) + '</a>';
      }
      sub += '<a href="' + U(groups[g].hub) + '" data-close="1" class="m-acc-all">View all ' + esc(groups[g].label) + ' →</a>';
      html += '<div class="m-acc">' +
        '<button class="m-acc-head" type="button"><span>' + esc(groups[g].label) + '</span><span class="m-chev">▾</span></button>' +
        '<div class="m-acc-body">' + sub + '</div></div>';
    }
    for (var l = 0; l < links.length; l++) {
      html += '<a class="m-link" href="' + links[l].href + '" data-close="1">' + esc(links[l].label) + '</a>';
    }
    var nav = $('m-nav');
    nav.innerHTML = html;
    // accordion: single-open
    Array.prototype.forEach.call(nav.querySelectorAll('.m-acc-head'), function (head) {
      head.addEventListener('click', function () {
        var acc = head.parentNode, wasOpen = acc.classList.contains('is-open');
        Array.prototype.forEach.call(nav.querySelectorAll('.m-acc'), function (a) { a.classList.remove('is-open'); });
        if (!wasOpen) acc.classList.add('is-open');
      });
    });
    // any link with data-close shuts the drawer
    Array.prototype.forEach.call(nav.querySelectorAll('[data-close]'), function (a) {
      a.addEventListener('click', closeDrawer);
    });
    Array.prototype.forEach.call(nav.querySelectorAll('.m-link[href="' + HOME_URL + '"]'), function (a) {
      a.addEventListener('click', closeDrawer);
    });
  }
  function openDrawer() {
    closeMega();
    $('m-drawer').classList.add('is-open');
    $('m-scrim').classList.add('is-open');
    $('m-drawer').setAttribute('aria-hidden', 'false');
    $('m-drawer').removeAttribute('inert'); // links focusable only while open
    document.body.classList.add('m-lock');
  }
  function closeDrawer() {
    $('m-drawer').classList.remove('is-open');
    $('m-scrim').classList.remove('is-open');
    $('m-drawer').setAttribute('aria-hidden', 'true');
    $('m-drawer').setAttribute('inert', ''); // remove hidden links from tab order + a11y tree
    document.body.classList.remove('m-lock');
  }
  function openSearchFromDrawer() {
    closeDrawer();
    if (!state.searchOpen) toggleSearch();
  }

  /* ---------------- CLAIM CTA ---------------- */
  function wireClaimButtons() {
    Array.prototype.forEach.call(document.querySelectorAll('.js-claim'), function (b) {
      b.addEventListener('click', function () {
        closeDrawer();
        document.getElementById('contact').scrollIntoView({ behavior: 'smooth' });
      });
    });
  }

  // Pre-select the "Type of claim" dropdown from where the visitor came: an
  // explicit ?service=<slug> wins, otherwise the slug of the same-site page they
  // arrived from (the last path segment of the referrer). Only touches selects
  // that opt in with data-autodetect; the visitor can still change it.
  function autodetectService() {
    var sels = document.querySelectorAll('select[name="din_subject"][data-autodetect]');
    if (!sels.length) return;
    var want = '';
    try { want = new URLSearchParams(window.location.search).get('service') || ''; } catch (e) {}
    if (!want && document.referrer) {
      try {
        var r = new URL(document.referrer);
        if (r.host === window.location.host) {
          var segs = r.pathname.split('/').filter(Boolean);
          want = segs[segs.length - 1] || '';
        }
      } catch (e) {}
    }
    if (!want) return;
    Array.prototype.forEach.call(sels, function (sel) {
      var q = (window.CSS && CSS.escape) ? CSS.escape(want) : want;
      var opt = sel.querySelector('option[data-slug="' + q + '"]');
      if (opt) { sel.value = opt.value; }
    });
  }

  // Progressive enhancement: turn each grouped "Type of claim" <select> into a
  // searchable combobox. The native select stays in the DOM (hidden) as the
  // value/submit source and the no-JS fallback. Group headers become selectable
  // "· all" rows so a main category can be chosen directly.
  function injectDssStyles() {
    if (document.getElementById('dss-styles')) return;
    var s = document.createElement('style');
    s.id = 'dss-styles';
    s.textContent =
      ".dss{position:relative;width:100%;}" +
      ".dss-btn{width:100%;display:flex;align-items:center;justify-content:space-between;gap:10px;text-align:left;background:#faf7f6;border:1px solid #eaddda;border-radius:10px;padding:13px 15px;font-family:'Manrope',sans-serif;font-size:14.5px;color:#3a342e;cursor:pointer;}" +
      ".dss-btn:focus{outline:2px solid #e0a93b;outline-offset:1px;}" +
      ".dss-val{overflow:hidden;text-overflow:ellipsis;white-space:nowrap;}" +
      ".dss-caret{color:#9a948c;font-size:11px;flex:none;transition:transform .2s;}" +
      ".dss[data-open=true] .dss-caret{transform:rotate(180deg);}" +
      ".dss-panel{position:absolute;z-index:60;left:0;right:0;top:calc(100% + 6px);background:#fff;border:1px solid #eaddda;border-radius:12px;box-shadow:0 24px 50px -20px rgba(120,40,40,.4);display:none;}" +
      ".dss[data-open=true] .dss-panel{display:block;}" +
      ".dss-search-wrap{padding:10px;border-bottom:1px solid #f1e3e2;}" +
      ".dss-search{width:100%;border:1px solid #eaddda;border-radius:8px;padding:10px 12px;font-family:'Manrope',sans-serif;font-size:14px;outline:none;box-sizing:border-box;}" +
      ".dss-search:focus{border-color:#9a0f1a;}" +
      ".dss-list{list-style:none;margin:0;padding:6px;max-height:280px;overflow-y:auto;}" +
      ".dss-group{font-family:'Jost',sans-serif;font-size:13px;font-weight:600;color:#9a0f1a;padding:10px 12px 7px;cursor:pointer;border-radius:8px;}" +
      ".dss-group .dss-all{font-weight:400;color:#9a948c;font-size:12px;}" +
      ".dss-group:hover,.dss-group.active{background:#fbeeec;}" +
      ".dss-opt{padding:9px 12px;border-radius:8px;cursor:pointer;font-size:14px;color:#3a342e;}" +
      ".dss-opt.dss-sub{padding-left:24px;}" +
      ".dss-opt:hover,.dss-opt.active{background:#faf6f1;}" +
      ".dss-opt[aria-selected=true],.dss-group[aria-selected=true]{color:#9a0f1a;font-weight:600;}" +
      ".dss-empty{padding:16px;text-align:center;color:#9a948c;font-size:13.5px;}";
    document.head.appendChild(s);
  }

  function enhanceServiceSelects() {
    var selects = document.querySelectorAll('select[name="din_subject"]');
    if (!selects.length) return;
    injectDssStyles();
    Array.prototype.forEach.call(selects, function (sel) {
      if (sel.getAttribute('data-dss') || !sel.querySelector('optgroup')) return;
      sel.setAttribute('data-dss', '1');
      buildDss(sel);
    });
  }

  function buildDss(sel) {
    var wrap = document.createElement('div');
    wrap.className = 'dss';
    wrap.setAttribute('data-open', 'false');
    sel.parentNode.insertBefore(wrap, sel);
    sel.style.display = 'none';
    sel.setAttribute('tabindex', '-1');
    sel.setAttribute('aria-hidden', 'true');
    wrap.appendChild(sel);

    var btn = document.createElement('button');
    btn.type = 'button';
    btn.className = 'dss-btn';
    btn.setAttribute('aria-haspopup', 'listbox');
    btn.setAttribute('aria-expanded', 'false');
    var val = document.createElement('span');
    val.className = 'dss-val';
    var caret = document.createElement('span');
    caret.className = 'dss-caret';
    caret.innerHTML = '&#9662;';
    btn.appendChild(val);
    btn.appendChild(caret);
    wrap.appendChild(btn);

    var panel = document.createElement('div');
    panel.className = 'dss-panel';
    panel.innerHTML = '<div class="dss-search-wrap"><input type="text" class="dss-search" placeholder="Search services…" aria-label="Search services"></div><ul class="dss-list" role="listbox"></ul><div class="dss-empty" hidden>No matching services</div>';
    wrap.appendChild(panel);
    var list = panel.querySelector('.dss-list');
    var search = panel.querySelector('.dss-search');
    var empty = panel.querySelector('.dss-empty');

    function addOpt(opt, sub) {
      var li = document.createElement('li');
      li.className = 'dss-opt' + (sub ? ' dss-sub' : '');
      li.setAttribute('role', 'option');
      li.setAttribute('data-value', opt.value);
      li.textContent = opt.textContent;
      list.appendChild(li);
    }
    Array.prototype.forEach.call(sel.children, function (node) {
      if (node.tagName === 'OPTION') {
        addOpt(node, false);
      } else if (node.tagName === 'OPTGROUP') {
        var gen = node.children[0];
        var gli = document.createElement('li');
        gli.className = 'dss-group';
        gli.setAttribute('role', 'option');
        gli.setAttribute('data-value', gen ? gen.value : node.label);
        gli.appendChild(document.createTextNode(node.label + ' '));
        var all = document.createElement('span');
        all.className = 'dss-all';
        all.textContent = '· all';
        gli.appendChild(all);
        list.appendChild(gli);
        Array.prototype.forEach.call(node.children, function (o, idx) { if (idx > 0) addOpt(o, true); });
      }
    });

    function setLabel() {
      var o = sel.options[sel.selectedIndex];
      val.textContent = o ? o.textContent : 'Choose…';
      Array.prototype.forEach.call(list.children, function (li) {
        li.setAttribute('aria-selected', li.getAttribute('data-value') === sel.value ? 'true' : 'false');
      });
    }
    setLabel();

    var activeIdx = -1;
    function clearActive() { activeIdx = -1; Array.prototype.forEach.call(list.children, function (li) { li.classList.remove('active'); }); }
    function open() { wrap.setAttribute('data-open', 'true'); btn.setAttribute('aria-expanded', 'true'); search.value = ''; filter(''); setTimeout(function () { search.focus(); }, 30); }
    function close() { wrap.setAttribute('data-open', 'false'); btn.setAttribute('aria-expanded', 'false'); clearActive(); }
    btn.addEventListener('click', function () { wrap.getAttribute('data-open') === 'true' ? close() : open(); });

    function pick(li) {
      sel.value = li.getAttribute('data-value');
      try { sel.dispatchEvent(new Event('change', { bubbles: true })); } catch (e) {}
      setLabel();
      close();
      btn.focus();
    }
    list.addEventListener('click', function (e) {
      var li = e.target.closest ? e.target.closest('.dss-opt,.dss-group') : null;
      if (li) pick(li);
    });

    function filter(q) {
      q = (q || '').toLowerCase().trim();
      var rows = Array.prototype.slice.call(list.children);
      rows.forEach(function (li) { if (!li.classList.contains('dss-group')) { li._show = !q || li.textContent.toLowerCase().indexOf(q) > -1; } });
      for (var i = 0; i < rows.length; i++) {
        if (!rows[i].classList.contains('dss-group')) continue;
        var headerMatch = !q || rows[i].textContent.toLowerCase().indexOf(q) > -1;
        var anySub = false, k = i + 1, subs = [];
        while (k < rows.length && !rows[k].classList.contains('dss-group')) {
          if (rows[k].classList.contains('dss-sub')) { subs.push(rows[k]); if (rows[k]._show) anySub = true; }
          k++;
        }
        rows[i]._show = headerMatch || anySub;
        if (headerMatch) subs.forEach(function (s) { s._show = true; });
      }
      var any = false;
      rows.forEach(function (li) { li.style.display = li._show ? '' : 'none'; if (li._show) any = true; });
      empty.hidden = any;
    }
    search.addEventListener('input', function () { filter(search.value); clearActive(); });

    function visibleRows() { return Array.prototype.filter.call(list.children, function (li) { return li.style.display !== 'none'; }); }
    function move(d) {
      var rows = visibleRows();
      if (!rows.length) return;
      activeIdx = (activeIdx + d + rows.length) % rows.length;
      rows.forEach(function (r) { r.classList.remove('active'); });
      rows[activeIdx].classList.add('active');
      rows[activeIdx].scrollIntoView({ block: 'nearest' });
    }
    search.addEventListener('keydown', function (e) {
      if (e.key === 'ArrowDown') { e.preventDefault(); move(1); }
      else if (e.key === 'ArrowUp') { e.preventDefault(); move(-1); }
      else if (e.key === 'Enter') { e.preventDefault(); var rows = visibleRows(); if (activeIdx > -1 && rows[activeIdx]) pick(rows[activeIdx]); else if (rows.length === 1) pick(rows[0]); }
      else if (e.key === 'Escape') { close(); btn.focus(); }
    });

    document.addEventListener('click', function (e) { if (!wrap.contains(e.target)) close(); });
  }

  /* ---------------- SCROLL REVEAL ---------------- */
  function initReveal() {
    if (!('IntersectionObserver' in window)) return;
    if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    var nodes = document.querySelectorAll('section');
    if (!nodes.length) return;
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); }
      });
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.05 });
    Array.prototype.forEach.call(nodes, function (el) {
      el.classList.add('din-reveal');
      io.observe(el);
    });
  }

  /* ---------------- FOOTER WORDMARK (parallax + brand wipe reveal) ---------------- */
  function initFooterMark() {
    var band = document.querySelector('.din-foot-mark');
    if (!band) return;
    var fill = band.querySelector('.din-foot-mark-fill');
    var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (reduce) return; // fill shows fully via CSS; no animation/parallax

    // Slow one-shot brand-colour fill of the WHOLE wordmark when it enters view.
    if (fill && 'IntersectionObserver' in window) {
      var io = new IntersectionObserver(function (entries) {
        entries.forEach(function (en) {
          if (en.isIntersecting) { fill.classList.add('in'); io.unobserve(en.target); }
        });
      }, { threshold: 0.2 });
      io.observe(band);
    } else if (fill) {
      fill.classList.add('in');
    }

    var ticking = false;
    function update() {
      ticking = false;
      var rect = band.getBoundingClientRect();
      var vh = window.innerHeight || document.documentElement.clientHeight;
      if (rect.bottom < 0 || rect.top > vh) return;
      var p = (vh - rect.top) / (vh + rect.height);           // 0..1 through the viewport
      band.style.transform = 'translateY(' + ((0.5 - p) * 56).toFixed(1) + 'px)'; // parallax drift
    }
    function onScroll() { if (!ticking) { ticking = true; requestAnimationFrame(update); } }
    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('resize', onScroll, { passive: true });
    update();
  }

  /* ---------------- SOCIAL-PROOF TOASTS (anonymised, illustrative) ----------------
     Items are generated by combining anonymised building blocks, so there are
     hundreds of unique variations and the rotation never feels repetitive.
     SRA-safe: initials + region only, no full names, results tagged
     "anonymised example", figures illustrative (per the case-studies disclaimer). */
  function initToasts() {
    var CHK = '<i class="fa-solid fa-circle-check"></i>';
    var TOWNS = ['Leeds', 'Bradford', 'Manchester', 'Birmingham', 'Sheffield', 'Liverpool', 'Halifax', 'Huddersfield', 'London', 'Bristol', 'Nottingham', 'Leicester', 'Wakefield', 'Cardiff', 'Swansea', 'Newcastle', 'Hull', 'Preston', 'Bolton', 'Oldham', 'Rochdale', 'Coventry', 'Wolverhampton', 'Derby', 'Stoke-on-Trent', 'Sunderland', 'York', 'Doncaster', 'Barnsley', 'Dewsbury', 'Keighley', 'Burnley', 'Blackburn', 'Wigan', 'Salford', 'Newport', 'Wrexham', 'Brighouse', 'Elland', 'Calderdale'];
    var INITIALS = ['A.K.', 'S.W.', 'M.I.', 'J.B.', 'R.P.', 'T.A.', 'D.H.', 'L.M.', 'K.S.', 'N.R.', 'P.C.', 'H.J.', 'G.O.', 'F.E.', 'C.D.', 'B.N.', 'O.T.', 'E.G.', 'Z.A.', 'Y.K.', 'W.S.', 'V.P.', 'A.M.', 'S.K.', 'M.R.', 'J.H.', 'R.S.', 'D.A.', 'I.B.', 'N.P.'];
    var TIMES = ['just now', '14 minutes ago', '38 minutes ago', 'an hour ago', '2 hours ago', '3 hours ago', '5 hours ago', 'today', 'yesterday', '2 days ago', '3 days ago', '4 days ago', '5 days ago', '6 days ago', '1 week ago', 'last week', '2 weeks ago'];
    var RESULTS = [
      { t: 'Road traffic claim settled', lo: 3, hi: 46, d: function (a) { return '£' + a + ' secured for injuries and lost earnings.'; } },
      { t: 'Whiplash claim settled', lo: 2, hi: 9, d: function (a) { return '£' + a + ' for a rear-end collision injury.'; } },
      { t: 'Car accident claim won', lo: 4, hi: 38, d: function (a) { return '£' + a + ' recovered after a non-fault crash.'; } },
      { t: 'Motorbike accident settled', lo: 6, hi: 55, d: function (a) { return '£' + a + ' for injuries, bike and gear.'; } },
      { t: 'Cyclist accident claim won', lo: 3, hi: 30, d: function (a) { return '£' + a + ' after a careless driver.'; } },
      { t: 'Pedestrian accident settled', lo: 5, hi: 40, d: function (a) { return '£' + a + ' for a serious road injury.'; } },
      { t: 'Housing disrepair claim won', lo: 2, hi: 14, d: function (a) { return 'Repairs ordered, plus £' + a + ' compensation.'; } },
      { t: 'Accident at work settled', lo: 4, hi: 42, d: function (a) { return '£' + a + ' for an unsafe-workplace injury.'; } },
      { t: 'Slip & fall claim settled', lo: 2, hi: 18, d: function (a) { return '£' + a + ' after a fall in a public place.'; } },
      { t: 'Dog bite claim won', lo: 2, hi: 16, d: function (a) { return '£' + a + ' for the injury and scarring.'; } },
      { t: 'Debt recovered for a business', lo: 3, hi: 64, d: function (a) { return '£' + a + ' in unpaid invoices recovered.'; } },
      { t: 'Military hearing loss claim won', lo: 8, hi: 28, d: function (a) { return '£' + a + ' awarded for hearing loss.'; } },
      { t: 'Tenancy deposit claim won', lo: 1, hi: 6, d: function (a) { return '£' + a + ' recovered for an unprotected deposit.'; } },
      { t: 'Council claim settled', lo: 2, hi: 22, d: function (a) { return '£' + a + ' for a pavement trip injury.'; } }
    ];
    var REVIEWS = [
      '“They handled everything — I just focused on getting better.”',
      '“Kept me updated at every step. Couldn’t have asked for more.”',
      '“Recovered my unpaid invoices quickly and professionally.”',
      '“Genuinely on my side from the first call. Highly recommend.”',
      '“Took the stress away completely. Brilliant team.”',
      '“Clear, honest advice and a great result. Thank you.”',
      '“Made a difficult time so much easier. Five stars.”',
      '“Sorted my housing repairs when no one else would listen.”',
      '“Professional, friendly and got me what I deserved.”',
      '“No jargon, no pressure — just real help. Highly recommend.”',
      '“They believed me and fought my corner. So grateful.”',
      '“Fast, fair and kept their word throughout.”',
      '“Couldn’t fault them — start to finish. Thank you so much.”',
      '“Felt looked after the whole way through.”',
      '“Honestly the best decision I made after my accident.”'
    ];
    var SOURCES = ['Google review', 'Trustpilot', 'ReviewSolicitors', 'Google review', 'Google review'];

    function pick(arr) { return arr[Math.floor(Math.random() * arr.length)]; }
    function amount(lo, hi) {
      var k = Math.floor(Math.random() * (hi - lo + 1)) + lo;
      var n = k * 1000 + (Math.random() < 0.5 ? 500 : (Math.random() < 0.5 ? 250 : 0));
      return n.toLocaleString('en-GB');
    }
    function makeItem() {
      if (Math.random() < 0.42) {
        return { rev: true, title: '★★★★★', detail: pick(REVIEWS), meta: pick(INITIALS) + ' · ' + pick(SOURCES) + ' · ' + pick(TIMES) };
      }
      var r = pick(RESULTS);
      return { title: r.t, detail: r.d(amount(r.lo, r.hi)), meta: pick(INITIALS) + ', ' + pick(TOWNS) + ' · ' + pick(TIMES) + ' · anonymised example' };
    }

    var wrap = document.createElement('div');
    wrap.className = 'din-toast-wrap';
    wrap.setAttribute('aria-hidden', 'true');
    document.body.appendChild(wrap);
    var stopped = false, timer = null, last = '';

    function hide(t) { t.classList.remove('in'); setTimeout(function () { if (t.parentNode) t.parentNode.removeChild(t); }, 650); }
    function showNext() {
      if (stopped || document.hidden) { timer = setTimeout(showNext, 4000); return; }
      var d = makeItem(), guard = 0;
      while (d.detail === last && guard++ < 5) { d = makeItem(); } // avoid back-to-back identical
      last = d.detail;
      var t = document.createElement('div');
      t.className = 'din-toast';
      t.innerHTML =
        '<span class="din-toast-ic' + (d.rev ? ' rev' : '') + '">' + (d.rev ? '★★' : CHK) + '</span>' +
        '<span style="flex:1;min-width:0;"><h4>' + d.title + '</h4><p>' + d.detail + '</p>' +
        '<span class="din-toast-meta">' + d.meta + '</span></span>' +
        '<button class="din-toast-x" tabindex="-1" aria-label="Dismiss notifications">&times;</button>';
      wrap.appendChild(t);
      requestAnimationFrame(function () { t.classList.add('in'); });
      t.querySelector('.din-toast-x').addEventListener('click', function () { stopped = true; clearTimeout(timer); hide(t); });
      timer = setTimeout(function () { hide(t); timer = setTimeout(showNext, 8500); }, 6500);
    }
    timer = setTimeout(showNext, 4500);
  }

  /* ---------------- PUBLIC API + INIT ---------------- */
  window.DIN = {
    openMega: openMega, closeMega: closeMega,
    toggleSearch: toggleSearch, closeSearch: closeSearch,
    prevTesti: prevTesti, nextTesti: nextTesti,
    openDrawer: openDrawer, closeDrawer: closeDrawer,
    openSearchFromDrawer: openSearchFromDrawer,
    toggleMobileNav: openDrawer
  };

  /* ---------------- ACTIVE NAV HIGHLIGHT ---------------- */
  // Mark the nav item for the page you're on (desktop + mobile drawer), so the
  // current section is obvious. Prefix-matches, so a deep leaf page lights up
  // its top-level section too.
  function markActiveNav() {
    var cur = (location.pathname || '/').replace(/\/+$/, '') || '/';
    function pathOf(href) {
      try { return ((new URL(href, location.origin)).pathname || '/').replace(/\/+$/, '') || '/'; }
      catch (e) { return ''; }
    }
    function matches(p) {
      if (!p) return false;
      if (p === '/') return cur === '/';                  // Home matches only Home
      if (cur === p) return true;
      if (cur.indexOf(p + '/') === 0) return true;        // current page is inside this section
      // Claim Calculator nav points at /compensation-calculators/ but the live tool
      // lives at /personal-injury-claim-calculator/ — treat any *calculator* page as a match.
      if (p.indexOf('compensation-calculators') > -1 && cur.indexOf('calculator') > -1) return true;
      return false;
    }
    Array.prototype.forEach.call(document.querySelectorAll('.main-nav a[href]'), function (a) {
      if (matches(pathOf(a.getAttribute('href')))) a.classList.add('is-nav-active');
    });
    var mnav = $('m-nav');
    if (mnav) {
      Array.prototype.forEach.call(mnav.querySelectorAll('a[href]'), function (a) {
        if (matches(pathOf(a.getAttribute('href')))) {
          a.classList.add('is-nav-active');
          var acc = a.closest && a.closest('.m-acc');
          if (acc) acc.classList.add('has-active');
        }
      });
    }
  }

  document.addEventListener('DOMContentLoaded', function () {
    rvRecord();
    renderHeroStatic();
    renderSearch();
    renderPiSection();
    renderTesti();
    renderFaq();
    buildMobileNav();
    markActiveNav();
    wireClaimButtons();
    autodetectService();
    enhanceServiceSelects();
    initReveal();
    initFooterMark();
    initToasts();
    setTyped(state.typed);

    // basic live search as you type
    var si = $('search-input');
    if (si) si.addEventListener('input', renderSearch);

    // start the synced hero loop (homepage only)
    if ($('hero-slides')) cycleT = setTimeout(advance, 3200);

    // Escape closes search + megas + drawer
    window.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') { closeSearch(); closeMega(); closeDrawer(); }
    });
  });
})();
