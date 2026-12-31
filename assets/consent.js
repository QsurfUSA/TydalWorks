/* Cookie notice and settings. Same choice as the other TydalWorks products: the cookie "tw_consent", kept 180 days on
   this host only. Other scripts can use twConsent.has('analytics') or listen for the "tw:consent" event.
   TydalWorks Insights runs in basic mode (page views, no cookie) until a choice: Accept sends allowAll,
   Reject or a Global Privacy Control signal sends stopAll. */
(function () {
  'use strict';
  var bar = document.getElementById('twCookie'), panel = document.getElementById('twCookiePanel');
  if (!bar || !panel) return;
  var gpc = navigator.globalPrivacyControl === true, box = panel.querySelector('[data-cat=analytics]'), opener = null;
  function read() {
    var m = document.cookie.match(/(?:^|;\s*)tw_consent=([^;]+)/);
    if (!m) return null;
    try { var v = JSON.parse(decodeURIComponent(m[1])); return v && v.v === 1 ? v : null; } catch (e) { return null; }
  }
  var state = read();
  function insights(on) { window._ti = window._ti || []; window._ti.push([on && !gpc ? 'allowAll' : 'stopAll']); }
  function allowed() { return !gpc && !!(state && state.analytics === true); }
  function write(analytics) {
    state = { v: 1, at: new Date().toISOString().slice(0, 10), preferences: false, analytics: !!analytics && !gpc, marketing: false };
    document.cookie = 'tw_consent=' + encodeURIComponent(JSON.stringify(state)) + ';path=/;max-age=' + (180 * 86400) + ';SameSite=Lax' + (location.protocol === 'https:' ? ';Secure' : '');
    bar.hidden = true; close();
    document.dispatchEvent(new CustomEvent('tw:consent', { detail: Object.assign({}, state) }));
    insights(state.analytics);
  }
  function open() { opener = document.activeElement; box.checked = allowed(); panel.hidden = false; panel.querySelector('[data-tw=close]').focus(); }
  function close() { if (panel.hidden) return; panel.hidden = true; if (opener && opener.focus) opener.focus(); }
  window.twConsent = { has: function (c) { return c === 'necessary' || (c === 'analytics' && allowed()); }, open: open, get: function () { return state && Object.assign({}, state); } };
  document.addEventListener('click', function (e) {
    var b = e.target.closest('[data-tw],[data-cookie-settings]'); if (!b) return;
    if (b.hasAttribute('data-cookie-settings')) { e.preventDefault(); open(); return; }
    var a = b.getAttribute('data-tw');
    if (a === 'accept') write(true); else if (a === 'reject') write(false); else if (a === 'save') write(box.checked);
    else if (a === 'customize') open(); else if (a === 'close') close();
  });
  panel.addEventListener('click', function (e) { if (e.target === panel) close(); });
  document.addEventListener('keydown', function (e) {
    if (panel.hidden) return;
    if (e.key === 'Escape') { close(); return; }
    if (e.key !== 'Tab') return;
    var f = panel.querySelectorAll('button,input:not([disabled]),a[href]'), first = f[0], end = f[f.length - 1];
    if (e.shiftKey && document.activeElement === first) { e.preventDefault(); end.focus(); }
    else if (!e.shiftKey && document.activeElement === end) { e.preventDefault(); first.focus(); }
  });
  // A browser that sends Global Privacy Control has already said no, so it isn't asked.
  // A saved choice (or Global Privacy Control) already reached Insights before it loaded: assets/insights-choice.js.
  if (gpc) box.disabled = true;
  else if (!state) bar.hidden = false; // no choice yet: Insights keeps to basic counting

})();
