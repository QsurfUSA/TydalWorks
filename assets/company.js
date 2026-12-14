// Company details (name, address, phone, contact emails) come from one place:
// TydalWorks Desk > Platform settings > Company details, published at
// https://desk.tydalworks.com/company.json. Never hard-code them in this site.
//
// Mark an element with data-company="<key>" to fill it:
//   name, address (multi-line), address.one_line, phone,
//   emails.sales, emails.support, emails.privacy, emails.security, emails.accounting
// Emails and the phone number become links. Elements with data-company-hide
// stay hidden until their value arrives (so nothing shows half-empty).
(function () {
  var SOURCE = 'https://desk.tydalworks.com/company.json';
  function get(obj, path) {
    return path.split('.').reduce(function (o, k) { return o && o[k] != null ? o[k] : null; }, obj);
  }
  function fill(c) {
    document.querySelectorAll('[data-company]').forEach(function (el) {
      var key = el.getAttribute('data-company');
      var v = key === 'address' ? get(c, 'address.lines') : get(c, key);
      if (!v || (Array.isArray(v) && !v.length)) return;
      el.textContent = '';
      if (Array.isArray(v)) {
        v.forEach(function (line, i) { if (i) el.appendChild(document.createElement('br')); el.appendChild(document.createTextNode(line)); });
      } else if (key.indexOf('emails.') === 0) {
        var a = document.createElement('a'); a.href = 'mailto:' + v; a.textContent = v; el.appendChild(a);
      } else if (key === 'phone') {
        var p = document.createElement('a'); p.href = 'tel:' + String(v).replace(/[^\d+]/g, ''); p.textContent = v; el.appendChild(p);
      } else {
        el.textContent = v;
      }
      var box = el.closest('[data-company-hide]');
      if (box) box.hidden = false;
    });
  }
  try {
    fetch(SOURCE, { credentials: 'omit' })
      .then(function (r) { return r.ok ? r.json() : null; })
      .then(function (c) { if (c) fill(c); })
      .catch(function () {});
  } catch (e) {}
})();
