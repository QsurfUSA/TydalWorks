/* Runs before TydalWorks Insights loads (inc/site.php), so a saved cookie choice applies from the first hit:
   no choice yet: basic counting; Accept: allowAll; Reject or Global Privacy Control: stopAll.
   Later changes come from assets/consent.js. */
(function () {
  var q = window._ti = window._ti || [], m = document.cookie.match(/(?:^|;\s*)tw_consent=([^;]+)/), s = null;
  try { s = m ? JSON.parse(decodeURIComponent(m[1])) : null; } catch (e) { s = null; }
  if (navigator.globalPrivacyControl === true) q.push(['stopAll']);
  else if (s && s.v === 1) q.push([s.analytics === true ? 'allowAll' : 'stopAll']);
})();
