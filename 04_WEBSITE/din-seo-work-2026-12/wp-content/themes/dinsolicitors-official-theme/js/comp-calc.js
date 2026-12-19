/**
 * Din Solicitors — shared compensation-calculator wizard engine.
 *
 * Generic, config-driven: the PHP engine (template-parts/comp-calculator.php)
 * renders the steps; each option carries data-lo/data-hi (a bracket), and
 * optional data-mult / data-add modifiers. This script runs the step-by-step
 * flow, computes an indicative estimate, reveals the lead form, and attaches
 * every answer to the Leadstack payload so the solicitor sees the full picture.
 */
(function () {
  'use strict';

  var root = document.querySelector('[data-comp-calc]');
  if (!root) return;

  var steps    = Array.prototype.slice.call(root.querySelectorAll('.cc-step[data-step]'));
  var content  = steps.filter(function (s) { return s.getAttribute('data-step') !== 'result'; });
  var result   = root.querySelector('.cc-step[data-step="result"]');
  var bar      = root.querySelector('.cc-bar');
  var stepno   = root.querySelector('.cc-stepno');
  var total    = content.length;
  var lsSel    = root.getAttribute('data-ls') || '';
  var picks    = {}; // stepIndex -> {key,val,lo,hi,mult,add}

  function gbp(n) { return '£' + Math.round(n).toLocaleString('en-GB'); }
  function roundTo(n, step) { return Math.round(n / step) * step; }

  function show(n) {
    content.forEach(function (s, i) { s.hidden = (i !== n); });
    if (result) result.hidden = (n < total);
    if (n < total) {
      if (bar) bar.style.width = ((n / total) * 100) + '%';
      if (stepno) stepno.textContent = 'Step ' + (n + 1) + ' of ' + total;
      var f = content[n].querySelector('.cc-opt, button, input, select');
      if (f && f.focus) { try { f.focus(); } catch (e) {} }
    } else {
      if (bar) bar.style.width = '100%';
      if (stepno) stepno.textContent = 'Your estimate';
      compute();
      try { root.scrollIntoView({ behavior: 'smooth', block: 'start' }); } catch (e) {}
    }
  }

  function num(el, attr) { var v = parseFloat(el.getAttribute(attr)); return isNaN(v) ? null : v; }

  function compute() {
    var lo = 0, hi = 0, mult = 1, add = 0, answers = {};
    Object.keys(picks).forEach(function (k) {
      var p = picks[k];
      if (p.lo !== null) { lo = p.lo; hi = p.hi; } // the bracket question
      if (p.mult !== null) { mult *= p.mult; }
      if (p.add !== null) { add += p.add; }
      if (p.key) { answers[p.key] = p.val; }
    });
    var estLo = Math.max(0, lo * mult + add);
    var estHi = Math.max(estLo, hi * mult + add);
    var rl = estHi < 5000 ? 10 : 100;
    estLo = roundTo(estLo, rl);
    estHi = roundTo(estHi, rl);

    var amt = root.querySelector('.cc-est-amount');
    if (amt) countUp(amt, estLo, estHi);

    // value meter — fill relative to this calculator's own worst-case bracket
    var meter = root.querySelector('.cc-meter span');
    if (meter) {
      var maxHi = 0;
      root.querySelectorAll('.cc-opt[data-hi]').forEach(function (o) { var h = parseFloat(o.getAttribute('data-hi')); if (h > maxHi) maxHi = h; });
      var pct = maxHi ? Math.max(8, Math.min(100, Math.round(estHi / maxHi * 100))) : 60;
      requestAnimationFrame(function () { meter.style.width = pct + '%'; });
    }

    // attach answers + estimate to the Leadstack lead payload
    if (lsSel && window.Leadstack && Leadstack.capture) {
      answers.estimate = gbp(estLo) + ' – ' + gbp(estHi);
      Leadstack.capture(lsSel + ' form', answers);
    }
  }

  function countUp(el, lo, hi) {
    var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (reduce) { el.textContent = gbp(lo) + ' – ' + gbp(hi); return; }
    var start = null, dur = 750;
    function frame(ts) {
      if (!start) start = ts;
      var t = Math.min(1, (ts - start) / dur);
      var e = 1 - Math.pow(1 - t, 3);
      el.textContent = gbp(lo * e) + ' – ' + gbp(hi * e);
      if (t < 1) { requestAnimationFrame(frame); } else { el.textContent = gbp(lo) + ' – ' + gbp(hi); }
    }
    requestAnimationFrame(frame);
  }

  content.forEach(function (stepEl, idx) {
    stepEl.querySelectorAll('.cc-opt').forEach(function (btn) {
      btn.addEventListener('click', function () {
        stepEl.querySelectorAll('.cc-opt').forEach(function (b) { b.classList.remove('is-sel'); });
        btn.classList.add('is-sel');
        picks[idx] = {
          key:  btn.getAttribute('data-key'),
          val:  btn.getAttribute('data-val') || btn.textContent.trim(),
          lo:   num(btn, 'data-lo'),
          hi:   num(btn, 'data-hi'),
          mult: num(btn, 'data-mult'),
          add:  num(btn, 'data-add')
        };
        show(idx + 1);
      });
    });
    stepEl.querySelectorAll('.cc-back').forEach(function (b) {
      b.addEventListener('click', function () { show(Math.max(0, idx - 1)); });
    });
  });

  root.querySelectorAll('.cc-restart').forEach(function (b) {
    b.addEventListener('click', function () {
      picks = {};
      root.querySelectorAll('.cc-opt.is-sel').forEach(function (x) { x.classList.remove('is-sel'); });
      show(0);
    });
  });

  show(0);
})();
