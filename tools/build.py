#!/usr/bin/env python3
"""Builds the static tydalworks.com pages from the product list below.

    python3 tools/build.py

Writes index.html, products/<slug>/index.html, contact/index.html, 404.html and
sitemap.xml at the repository root (the site's web root), using relative links
so the pages also work from a preview copy. Edit the content here, not in the
generated HTML, and commit both. Needs only Python 3 (no packages).
"""
import html
import os
from datetime import date

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
SITE = "https://tydalworks.com"
DESK = "https://desk.tydalworks.com"

# status: available | early | soon
PRODUCTS = [
    dict(slug="hub", name="Hub", folder="hub", status="soon",
         short="One dashboard for the whole suite.",
         headline="Every TydalWorks product, on one screen.",
         lead="Hub brings tickets, devices, alerts and approvals from every TydalWorks product together, so you start the day in one place instead of ten tabs.",
         features=[("One home for everything", "See what needs attention across Desk, Nodes and the rest of the suite at a glance."),
                   ("Your clients, side by side", "Switch between client workspaces without signing in again."),
                   ("Built on TydalWorks ID", "One account and one sign-in for every product you use.")]),
    dict(slug="desk", name="Desk", folder="desk", status="available",
         short="Service desk and ticketing for IT teams.",
         headline="A service desk your clients will actually use.",
         lead="Desk handles requests, incidents and changes from email and a self-service portal, with SLAs, approvals and a knowledge base, in a workspace that carries your client's brand.",
         features=[("Tickets from anywhere", "Email, the self-service portal or your technicians: every request lands in one queue."),
                   ("SLAs and automation", "Response and resolution targets, escalations and business rules that do the routine work."),
                   ("Self-service portal", "Clients raise requests, follow progress and find answers in the knowledge base."),
                   ("Your client's brand", "Each client gets its own workspace at its own address, with its own logo and colors."),
                   ("Reports", "See volumes, SLA performance and workload by team, technician or client.")],
         ctas=[("Start a free trial", DESK + "/signup", "primary"), ("Sign in", DESK + "/find", "ghost")]),
    dict(slug="nodes", name="Nodes", folder="nodes", status="early",
         short="Remote monitoring and management (RMM).",
         headline="Every computer you look after, in one place.",
         lead="Nodes watches Windows and Mac computers, installs updates on your schedule, runs scripts and lets you help people with remote desktop, all from the browser or the Nodes app.",
         features=[("Health and alerts", "Disk, memory, antivirus, encryption and offline alerts, with the details you need to act."),
                   ("Updates on your terms", "Approve or decline updates, set schedules and let people postpone a restart."),
                   ("Scripts and actions", "Run PowerShell, Bash or saved scripts on one device or hundreds, with a full history."),
                   ("Remote desktop", "Connect in seconds with a Connect ID, with consent prompts when you need them."),
                   ("Reports", "Inventory, patch compliance and trends, scheduled to your inbox as PDF or CSV."),
                   ("Mac, iPhone and iPad", "Check alerts and help people from the Nodes app.")]),
    dict(slug="pulse", name="Pulse", folder="pulse", status="soon",
         short="Network monitoring.",
         headline="Know your network is up before anyone asks.",
         lead="Pulse watches routers, switches, firewalls and the services people depend on, and tells you the moment something slows down or drops off.",
         features=[("Uptime and latency", "Continuous checks for devices, links and websites."),
                   ("Clear alerts", "One alert per problem, sent where your team already works."),
                   ("History", "See how the network performed last night, last week or last quarter.")]),
    dict(slug="id", name="ID", folder="id", status="available",
         short="One sign-in for every TydalWorks product.",
         headline="One account. Every product. Strong sign-in.",
         lead="TydalWorks ID is the account behind every TydalWorks product, with passkeys and two-step sign-in built in. It's included with every product.",
         features=[("Single sign-on", "Sign in once and move between TydalWorks products."),
                   ("Passkeys and two-step sign-in", "Phishing-resistant passkeys, or codes and approvals from TydalWorks Token."),
                   ("Included", "Every TydalWorks product signs in with ID at no extra cost.")],
         badge="Included"),
    dict(slug="vault", name="Vault", folder="vault", status="early",
         short="Password manager for teams and clients.",
         headline="Passwords and secrets, shared safely.",
         lead="Vault keeps your team's and your clients' passwords encrypted, organized and shared with exactly the people who need them.",
         features=[("Encrypted end to end", "Secrets are encrypted before they leave your device."),
                   ("Shared by client and team", "Give technicians access to the clients they look after, and nothing else."),
                   ("Desktop app", "Fill and copy passwords from the Vault app on your computer.")]),
    dict(slug="token", name="Token", folder="token", status="soon",
         short="Authenticator: two-step codes and sign-in approvals.",
         headline="Approve sign-ins with a tap.",
         lead="Token is the TydalWorks authenticator app: approve sign-ins to TydalWorks products from your phone, and keep two-step codes for your other accounts in one place.",
         features=[("Sign-in approvals", "See who's signing in and from where, then approve or deny."),
                   ("Two-step codes", "Standard six-digit codes for any service that supports them."),
                   ("Protected by your passkey", "Token opens with your phone's passkey, so a lost phone isn't a lost account.")]),
    dict(slug="shield", name="Shield", folder="shield", status="soon",
         short="Protection and compliance.",
         headline="Show your clients they're protected.",
         lead="Shield checks every device and account against the security standards you choose and turns the gaps into a plan you can act on.",
         features=[("Security baselines", "Encryption, antivirus, firewall, updates and account settings, checked continuously."),
                   ("Compliance evidence", "Reports that show what's in place, ready for audits and insurers."),
                   ("Fix lists", "Every gap comes with the steps to close it.")]),
    dict(slug="atlas", name="Atlas", folder="atlas", status="soon",
         short="A map of every asset and dependency.",
         headline="See how everything connects.",
         lead="Atlas maps your clients' devices, software, services and the links between them, so you know what a change or an outage will touch before it happens.",
         features=[("Every asset", "Computers, servers, network gear, cloud services and licences in one inventory."),
                   ("Dependencies", "Which services rely on which systems, drawn as a map you can explore."),
                   ("Always current", "Kept up to date from Nodes, Desk and Pulse.")]),
    dict(slug="flow", name="Flow", folder="flow", status="soon",
         short="Change management.",
         headline="Changes that go to plan.",
         lead="Flow takes a change from request to review, approval, scheduling and sign-off, so everyone knows what's changing, when, and who agreed to it.",
         features=[("Approvals that fit", "Route changes to the right people based on risk and what they touch."),
                   ("Change calendar", "Plan around maintenance windows and avoid clashes."),
                   ("Built-in history", "Every decision and step recorded for the next audit.")]),
]

STATUS = {"available": ("Available", "available"), "early": ("Early access", "early"), "soon": ("Coming soon", "soon")}
ORDER = ["desk", "nodes", "id", "vault", "token", "hub", "pulse", "shield", "atlas", "flow"]
BY_SLUG = {p["slug"]: p for p in PRODUCTS}
PRODUCTS.sort(key=lambda p: ORDER.index(p["slug"]))

e = html.escape


def mark(p, prefix, kind="ocean"):
    return f'{prefix}logos/{p["folder"]}/TydalWorks-{p["name"]}-{kind}.svg'


def lockup(p, prefix, kind="ocean"):
    return f'{prefix}logos/{p["folder"]}/lockups/TydalWorks-{p["name"]}-lockup-{kind}.svg'


def badge(p):
    label, cls = STATUS[p["status"]]
    return f'<span class="badge {cls}">{e(p.get("badge", label))}</span>'


def page(prefix, title, description, body, path, current=""):
    canonical = SITE + path
    nav_products = ' aria-current="page"' if current == "products" else ""
    nav_contact = ' aria-current="page"' if current == "contact" else ""
    product_links = "\n".join(f'          <li><a href="{prefix}products/{p["slug"]}/">{e(p["name"])}</a></li>' for p in PRODUCTS[:5])
    product_links2 = "\n".join(f'          <li><a href="{prefix}products/{p["slug"]}/">{e(p["name"])}</a></li>' for p in PRODUCTS[5:])
    return f"""<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{e(title)}</title>
  <meta name="description" content="{e(description)}">
  <link rel="canonical" href="{canonical}">
  <meta property="og:title" content="{e(title)}">
  <meta property="og:description" content="{e(description)}">
  <meta property="og:url" content="{canonical}">
  <meta property="og:image" content="{SITE}/logos/master/PNG/TydalWorks-Master-app-icon-512.png">
  <link rel="icon" href="{prefix}logos/master/TydalWorks-Master-favicon.ico" sizes="any">
  <link rel="icon" href="{prefix}logos/master/TydalWorks-Master-app-icon.svg" type="image/svg+xml">
  <link rel="apple-touch-icon" href="{prefix}logos/master/PNG/TydalWorks-Master-app-icon-256.png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Space+Grotesk:wght@500;600;700&display=swap">
  <link rel="stylesheet" href="{prefix}brand/colors/tydalworks-colors.css">
  <link rel="stylesheet" href="{prefix}assets/site.css">
</head>
<body>
  <a class="skip" href="#main">Skip to content</a>
  <header class="site-header">
    <div class="wrap">
      <a class="brand" href="{prefix or './'}" aria-label="TydalWorks home">
        <img src="{prefix}logos/master/TydalWorks-Master-ocean.svg" alt="" width="36" height="36">
        <span class="wordmark"><b>Tydal</b><span>Works</span></span>
      </a>
      <nav class="nav" aria-label="Main">
        <a href="{prefix}#products"{nav_products}>Products</a>
        <a class="hide-xs" href="{prefix}contact/"{nav_contact}>Contact</a>
        <a class="hide-sm" href="{DESK}/find">Sign in</a>
        <a class="btn btn-primary" href="{prefix}contact/">Talk to us</a>
      </nav>
    </div>
  </header>
  <main id="main">
{body}
  </main>
  <footer class="site-footer">
    <div class="wrap">
      <div class="cols">
        <div>
          <a class="brand" href="{prefix or './'}" aria-label="TydalWorks home">
            <img src="{prefix}logos/master/TydalWorks-Master-dark.svg" alt="" width="34" height="34">
            <span class="wordmark"><b>Tydal</b><span>Works</span></span>
          </a>
          <address><span data-company="name">TydalWorks</span><br><span data-company="address"></span></address>
          <p data-company-hide hidden style="margin-top:10px"><span data-company="phone"></span></p>
        </div>
        <div>
          <h4>Products</h4>
          <ul>
{product_links}
          </ul>
        </div>
        <div>
          <h4>More</h4>
          <ul>
{product_links2}
          </ul>
        </div>
        <div>
          <h4>Company</h4>
          <ul>
            <li><a href="{prefix}contact/">Contact</a></li>
            <li><a href="{DESK}/find">Sign in</a></li>
            <li><a href="{DESK}/terms">Terms of Service</a></li>
            <li><a href="{DESK}/privacy">Privacy Policy</a></li>
          </ul>
        </div>
      </div>
      <div class="legal">
        <span>&copy; {date.today().year} <span data-company="name">TydalWorks</span>. All rights reserved.</span>
        <span>IT operations software for service providers.</span>
      </div>
    </div>
  </footer>
  <script src="{prefix}assets/company.js" defer></script>
</body>
</html>
"""


def card(p, prefix):
    return f"""        <a class="card" href="{prefix}products/{p["slug"]}/">
          <div class="top"><img src="{mark(p, prefix)}" alt="" width="44" height="44"><h3>{e(p["name"])}</h3><span style="margin-left:auto">{badge(p)}</span></div>
          <p>{e(p["short"])}</p>
          <span class="more">Learn more &rarr;</span>
        </a>"""


def home():
    prefix = ""
    marks = "\n".join(f'        <a href="products/{p["slug"]}/" title="TydalWorks {e(p["name"])}"><img src="{mark(p, prefix)}" alt="TydalWorks {e(p["name"])}" width="64" height="64"></a>' for p in PRODUCTS)
    cards = "\n".join(card(p, prefix) for p in PRODUCTS)
    body = f"""    <div class="hero">
      <div class="wrap">
        <div>
          <div class="eyebrow">IT operations software</div>
          <h1>Run IT for every client from one family of tools.</h1>
          <p class="lead">TydalWorks brings together the service desk, device management, monitoring and security tools that IT service providers use every day, with one sign-in and your brand on every client workspace.</p>
          <div class="actions">
            <a class="btn btn-primary" href="{DESK}/signup">Try TydalWorks Desk free</a>
            <a class="btn btn-ghost" href="#products">See the products</a>
          </div>
        </div>
        <div class="hero-marks" aria-label="TydalWorks products">
{marks}
        </div>
      </div>
    </div>
    <section id="products">
      <div class="wrap">
        <div class="section-head">
          <h2>The TydalWorks family</h2>
          <p>Start with the product you need today and add the rest as you grow. They share one account, one look and one place to manage your clients.</p>
        </div>
        <div class="grid">
{cards}
        </div>
      </div>
    </section>
    <section class="band">
      <div class="wrap">
        <div class="section-head">
          <h2>Built for service providers</h2>
          <p>TydalWorks is made for teams that look after IT for other organizations.</p>
        </div>
        <div class="points">
          <div><h3>Your brand, not ours</h3><p>Every client gets its own workspace at its own address, with its own logo and colors.</p></div>
          <div><h3>One sign-in</h3><p>TydalWorks ID signs your team into every product, with passkeys and two-step sign-in.</p></div>
          <div><h3>Clients kept apart</h3><p>Each client's data stays in its own workspace, and technicians see only the clients they look after.</p></div>
        </div>
      </div>
    </section>
    <section class="cta">
      <div class="wrap">
        <h2>See TydalWorks for yourself</h2>
        <p class="muted">Start a free Desk trial today, or talk to us about early access to the rest of the family.</p>
        <div class="actions">
          <a class="btn btn-primary" href="{DESK}/signup">Start a free trial</a>
          <a class="btn btn-ghost" href="contact/">Talk to us</a>
        </div>
      </div>
    </section>"""
    return page(prefix, "TydalWorks: IT operations software for service providers",
                "Service desk, remote monitoring and management, single sign-on and more for IT service providers, with your brand on every client workspace.",
                body, "/")


def product(p):
    prefix = "../../"
    ctas = p.get("ctas")
    if not ctas:
        ctas = [("Request early access" if p["status"] == "early" else "Get notified", prefix + "contact/", "primary")]
    buttons = "\n".join(f'          <a class="btn btn-{kind}" href="{e(href)}">{e(label)}</a>' for label, href, kind in ctas)
    feats = "\n".join(f'          <div class="feature"><h3>{e(t)}</h3><p>{e(d)}</p></div>' for t, d in p["features"])
    family = "\n".join(f'        <a href="{prefix}products/{o["slug"]}/"><img src="{mark(o, prefix)}" alt="" width="26" height="26">{e(o["name"])}</a>' for o in PRODUCTS if o is not p)
    body = f"""    <div class="product-hero">
      <div class="wrap">
        <div class="crumbs"><a href="{prefix}#products">Products</a> / TydalWorks {e(p["name"])}</div>
        <img class="lockup" src="{lockup(p, prefix)}" alt="TydalWorks {e(p["name"])}" height="64">
        <h1>{e(p["headline"])}</h1>
        <p class="lead">{e(p["lead"])}</p>
        <div class="actions">
{buttons}
          {badge(p)}
        </div>
      </div>
    </div>
    <section>
      <div class="wrap">
        <div class="section-head"><h2>What {e(p["name"])} does</h2></div>
        <div class="features">
{feats}
        </div>
      </div>
    </section>
    <section style="padding-top:0">
      <div class="wrap">
        <div class="section-head"><h2>The rest of the family</h2><p>Every TydalWorks product shares one account and one place to manage your clients.</p></div>
        <div class="family">
{family}
        </div>
      </div>
    </section>"""
    return page(prefix, f"TydalWorks {p['name']}: {p['short'].rstrip('.')}", p["lead"], body, f"/products/{p['slug']}/", "products")


def contact():
    prefix = "../"
    opts = "\n".join(f'            <li><a href="{prefix}products/{p["slug"]}/">TydalWorks {e(p["name"])}</a>: {e(p["short"])}</li>' for p in PRODUCTS)
    body = f"""    <div class="product-hero">
      <div class="wrap">
        <h1>Talk to us</h1>
        <p class="lead">Questions about TydalWorks, pricing or early access? Email the team below and we'll get back to you within one business day.</p>
      </div>
    </div>
    <section>
      <div class="wrap">
        <div class="contact-grid">
          <div class="card"><h3>Sales and early access</h3><p>Trials, pricing and joining early access.</p><span data-company="emails.sales"><a href="{DESK}/contact">Contact form</a></span></div>
          <div class="card"><h3>Support</h3><p>Help with a TydalWorks product you already use.</p><span data-company="emails.support"><a href="{DESK}/contact">Contact form</a></span></div>
          <div class="card" data-company-hide hidden><h3>Phone</h3><p>Monday to Friday, business hours (Eastern).</p><span data-company="phone"></span></div>
          <div class="card"><h3>Security</h3><p>Report a vulnerability or security concern.</p><span data-company="emails.security"><a href="{DESK}/.well-known/security.txt">security.txt</a></span></div>
        </div>
        <div class="section-head" style="margin-top:56px"><h2>Our products</h2></div>
        <ul>
{opts}
        </ul>
      </div>
    </section>"""
    return page(prefix, "Contact TydalWorks", "Contact TydalWorks sales and support.", body, "/contact/", "contact")


def notfound():
    # Served for any path, so links are absolute from the site root.
    body = """    <section class="cta">
      <div class="wrap">
        <h1>Page not found</h1>
        <p class="muted">That page doesn't exist or has moved.</p>
        <div class="actions"><a class="btn btn-primary" href="/">Go to the home page</a><a class="btn btn-ghost" href="/contact/">Contact us</a></div>
      </div>
    </section>"""
    return page("/", "Page not found · TydalWorks", "Page not found.", body, "/404")


def write(rel, text):
    path = os.path.join(ROOT, rel)
    os.makedirs(os.path.dirname(path), exist_ok=True)
    with open(path, "w", encoding="utf-8") as f:
        f.write(text)


def main():
    write("index.html", home())
    for p in PRODUCTS:
        for f in (mark(p, ""), lockup(p, "")):
            if not os.path.exists(os.path.join(ROOT, f)):
                raise SystemExit("missing logo file: " + f)
        write(f"products/{p['slug']}/index.html", product(p))
    write("contact/index.html", contact())
    write("404.html", notfound())
    urls = ["/", "/contact/"] + [f"/products/{p['slug']}/" for p in PRODUCTS]
    write("sitemap.xml", '<?xml version="1.0" encoding="UTF-8"?>\n<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">\n'
          + "".join(f"  <url><loc>{SITE}{u}</loc></url>\n" for u in urls) + "</urlset>\n")
    print("built", 3 + len(PRODUCTS), "pages")


if __name__ == "__main__":
    main()
