<?php
// Cookie notice and settings panel, shown by page_foot(). Behavior: assets/consent.js. Same cookie as TydalWorks Desk;
// the wording also explains TydalWorks Insights' basic counting (page views, no cookie) before a choice.
function cookie_notice(): void { ?>
<div id="twCookie" class="tw-cookie" role="region" aria-label="Cookie consent" hidden>
  <div class="tw-cookie-bar">
    <p><b>We use cookies</b><br>Necessary cookies keep the site working. We count page views without cookies. With your permission we also use a statistics cookie to understand how the site is used. If you reject, we count nothing. <a href="<?= TW_PRIVACY ?>">Privacy Policy</a></p>
    <div class="tw-cookie-actions">
      <button type="button" class="btn btn-ghost" data-tw="customize">Customize</button>
      <button type="button" class="btn btn-primary" data-tw="reject">Reject all</button>
      <button type="button" class="btn btn-primary" data-tw="accept">Accept all</button>
    </div>
  </div>
</div>
<div id="twCookiePanel" class="tw-cookie-modal" role="dialog" aria-modal="true" aria-labelledby="twCookieTitle" hidden>
  <div class="tw-cookie-card">
    <div class="tw-cookie-head"><h2 id="twCookieTitle">Cookie settings</h2><button type="button" class="tw-cookie-x" data-tw="close" aria-label="Close">×</button></div>
    <p>Choose which cookies we can use. You can change this at any time from “Cookie settings” at the bottom of every page.</p>
    <div class="tw-cookie-row"><div><b>Strictly necessary</b><span>Remember your cookie choice. Always on.</span></div><input type="checkbox" checked disabled aria-label="Strictly necessary cookies"></div>
    <div class="tw-cookie-row"><div><b>Analytics</b><span>Help us understand how the site is used, with one statistics cookie. No advertising profiles. Turned off, we count nothing.</span></div><input type="checkbox" data-cat="analytics" aria-label="Analytics cookies"></div>
    <div class="tw-cookie-actions">
      <button type="button" class="btn btn-ghost" data-tw="save">Save my choices</button>
      <button type="button" class="btn btn-primary" data-tw="reject">Reject all</button>
      <button type="button" class="btn btn-primary" data-tw="accept">Accept all</button>
    </div>
  </div>
</div>
<?php }
