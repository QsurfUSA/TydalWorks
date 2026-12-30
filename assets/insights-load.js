/* TydalWorks Insights, only while the visitor allows analytics. */
(function () {
  'use strict';
  var me = document.currentScript, site = me.dataset.site, loaded = false;
  // tydalworks.com only: never a client workspace, a preview or a local copy.
  if (!/^(www\.)?tydalworks\.com$/.test(location.hostname)) return;
  window.insightsConsent = function (allowed) {
    if (navigator.globalPrivacyControl === true) allowed = false;
    if (allowed && !loaded) {
      loaded = true;
      var s = document.createElement('script'); s.async = true;
      s.src = 'https://insights.tydalworks.com/insights.js'; s.setAttribute('data-site', site); document.head.appendChild(s);
    } else if (!allowed) {
      if (window._ti) window._ti.push(['forgetConsentGiven']);
      document.cookie = '_ti_id.' + site + '=; Max-Age=0; Path=/; SameSite=Lax';
      if (loaded) location.reload();
    }
  };
})();
