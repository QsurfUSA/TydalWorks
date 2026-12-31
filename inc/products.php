<?php
// The TydalWorks product family: one entry per product, in the order shown on the site.
// slug = folder under logos/ and the page address (/products/<slug>/).
// status: 'live' shows the product's links; 'soon' shows "Coming soon" and a sales contact.
// url: the product's own site (default https://<slug>.tydalworks.com/). signup/signin: optional extra buttons.
// anim: optional animated mark from logos/<slug>/animation/, shown on the product page.
// short: the "Covers" wording from brand/brand-kit-README.md.
// category: key from tw_categories(). features: six [title, text]. faq: [question, answer]. pairs: products it works with.

function tw_categories(): array
{
    return [
        'service'  => ['Service management', 'Run requests, changes and assets from one desk.'],
        'ops'      => ['Monitoring & management', 'Watch every device, network and website, and fix problems remotely.'],
        'security' => ['Identity & security', 'Sign-in, passwords, two-step and compliance in one place.'],
        'platform' => ['Platform', 'One view across the whole suite.'],
    ];
}

return [
    'hub' => [
        'name' => 'Hub', 'category' => 'platform', 'status' => 'live',
        'short' => 'Dashboard of the suite',
        'tagline' => 'Every product, every client, one screen.',
        'lead' => 'Hub brings every TydalWorks product you use and every workspace you manage into one dashboard, so you can see what needs attention today and get there in one click.',
        'features' => [
            ['Everything at a glance', 'Open tickets, offline devices, expiring passwords and pending changes from across the suite, side by side.'],
            ['One sign-in', 'Move between products with your TydalWorks account, without signing in again.'],
            ['Client switcher', 'Jump between client workspaces in a click, each in its own branding.'],
            ['Shared billing', 'See plans, add-ons and invoices for every product in one account.'],
            ['App launcher', 'Turn products on for a workspace and give people the apps they need.'],
            ['Activity feed', 'A single timeline of what changed across your products today.'],
        ],
        'faq' => [
            ['Do I need Hub to use other products?', 'No. Every product works on its own. Hub is the place to see them together once you use more than one.'],
            ['Can my clients see Hub?', 'Hub is for your team. Clients see their own branded portal and the products you give them.'],
        ],
        'pairs' => ['desk', 'nodes', 'id'],
    ],
    'desk' => [
        'name' => 'Desk', 'category' => 'service', 'status' => 'live',
        'url' => 'https://desk.tydalworks.com/', 'signup' => 'https://desk.tydalworks.com/signup', 'signin' => 'https://desk.tydalworks.com/find',
        'short' => 'Service desk & ticketing',
        'tagline' => 'Service management that flows.',
        'lead' => 'A complete IT service desk: requests, SLAs, approvals, changes, assets and a self-service portal your users will actually use, branded as your own.',
        'features' => [
            ['Requests and SLAs', 'Incidents and service requests with templates, business-hours SLAs, escalations and automatic assignment.'],
            ['Self-service portal', 'A branded portal with a service catalog, knowledge base, approvals and request tracking.'],
            ['Form builder', 'Build request forms with conditions, approvals and tasks, and preview them before you publish.'],
            ['Problems, changes and releases', 'Change approvals with a change board, releases and projects with milestones.'],
            ['Assets and contracts', 'An asset inventory with relationships, contracts with renewal reminders and purchase orders.'],
            ['Reports and dashboards', 'Ready-made reports and live dashboards for volume, SLA and team workload.'],
        ],
        'faq' => [
            ['Is there a free trial?', 'Yes. The trial unlocks every feature so you can set up a real workspace before you choose a plan.'],
            ['Can each client have its own branding?', 'Yes. Every workspace has its own logo, colors and address, and its portal looks like the client\'s own.'],
            ['Does it work with Microsoft 365 sign-in?', 'Yes. Each workspace can sign people in with Microsoft Entra ID, Google or another standard provider.'],
        ],
        'pairs' => ['nodes', 'flow', 'atlas'],
    ],
    'sign' => [
        'name' => 'Sign', 'category' => 'service', 'status' => 'live',
        'url' => 'https://sign.tydalworks.com/',
        'short' => 'Document signing & e-signatures',
        'anim' => 'logos/sign/animation/TydalWorks-Sign-sign-dark.svg',
        'tagline' => 'Signed, sealed, delivered.',
        'lead' => 'Send contracts, approvals and forms for electronic signature, track every signer, and keep the signed copy with the record it belongs to.',
        'features' => [
            ['Send for signature', 'Upload a document, place signature, initial, date and text fields, and send it to one or many signers.'],
            ['Signing order', 'Set who signs first, who signs together and who only needs a copy.'],
            ['Sign on any device', 'Signers open a secure link and sign in their browser, on a phone or a computer, without an account.'],
            ['Templates', 'Reuse your contracts, onboarding packs and approval forms with the fields already in place.'],
            ['Audit trail', 'Every view, signature and change is time-stamped, with a completion certificate on every finished document.'],
            ['Your brand', 'Signing pages and emails carry your client\'s logo and colors, not ours.'],
        ],
        'faq' => [
            ['Do signers need an account?', 'No. Signers get a secure link by email and sign in their browser.'],
            ['Does it work with Desk?', 'Send a document for signature from a ticket or request, and the signed copy is attached when everyone has signed.'],
        ],
        'pairs' => ['desk', 'id', 'vault'],
    ],
    'nodes' => [
        'name' => 'Nodes', 'category' => 'ops', 'status' => 'live',
        'short' => 'Remote monitoring & management (RMM)',
        'tagline' => 'Every endpoint, in reach.',
        'lead' => 'Keep every endpoint healthy: monitor, patch and reach your devices from anywhere, and turn problems into tickets before users notice.',
        'features' => [
            ['Device monitoring', 'Health, disk, services and uptime for every endpoint, with thresholds you set.'],
            ['Remote access', 'Reach a device\'s screen or command line when a user needs help.'],
            ['Patching', 'Schedule operating system and app updates by client, site or group.'],
            ['Scripts and automation', 'Run scripts on one device or a whole client, on demand or on a schedule.'],
            ['Alerts to tickets', 'Alerts open tickets in Desk on the right asset, with the details attached.'],
            ['Inventory', 'Hardware and software details collected automatically and kept up to date.'],
        ],
        'faq' => [
            ['Which devices does Nodes support?', 'Ask us about the operating systems you manage and we\'ll walk you through coverage.'],
            ['Do my users see anything?', 'Remote sessions can ask the user for permission first, so they always know when someone connects.'],
        ],
        'pairs' => ['desk', 'pulse', 'atlas'],
    ],
    'pulse' => [
        'name' => 'Pulse', 'category' => 'ops', 'status' => 'soon',
        'short' => 'Network monitoring',
        'tagline' => 'Hear the network before users do.',
        'lead' => 'Know the moment a link, switch or site goes quiet, with alerts that point to the cause and history that proves your SLAs.',
        'features' => [
            ['Live network view', 'Uptime, latency and bandwidth for the devices and links that matter.'],
            ['Site maps', 'See each client site and how its network is connected.'],
            ['Smart alerts', 'Alert on what changed, not on every blip, and route it to the right team.'],
            ['Alerts to tickets', 'Outages open tickets in Desk automatically and close them when service returns.'],
            ['History and trends', 'Weeks and months of data to plan capacity and show uptime.'],
            ['Client reports', 'Clear uptime reports you can send each client.'],
        ],
        'faq' => [
            ['What can Pulse monitor?', 'Routers, switches, firewalls, access points, servers and internet links, using standard network protocols.'],
            ['Does it replace Nodes?', 'No. Nodes looks after endpoints; Pulse watches the network between them. They work best together.'],
        ],
        'pairs' => ['nodes', 'desk', 'atlas'],
    ],
    'insights' => [
        'name' => 'Insights', 'category' => 'ops', 'status' => 'live',
        'url' => 'https://insights.tydalworks.com/',
        'short' => 'Web analytics',
        'anim' => 'logos/insights/animation/TydalWorks-Insights-trend-dark.svg',
        'tagline' => 'See what moves your website.',
        'lead' => 'See who visits your websites, where they came from and what they did next, with what changed told in one plain sentence.',
        'features' => [
            ['What changed', 'Every day opens with one sentence about your visits and what moved them.'],
            ['Where visits come from', 'Search, social, campaigns, other sites and AI assistants, followed through to the result.'],
            ['Goals and journeys', 'See how many people finish each step, and where the rest give up.'],
            ['Heatmaps and replays', 'See where people click and watch a visit happen, with everything typed kept hidden.'],
            ['Alerts and reports', 'Get an email when a number moves, or a summary every week.'],
            ['Privacy built in', 'IP addresses are shortened before they are saved, and it can wait for consent or run without cookies.'],
        ],
        'faq' => [
            ['How is Insights priced?', 'By the actions on your websites each month, such as page views and downloads, not per technician. Prices are on insights.tydalworks.com.'],
            ['Can I look after several clients?', 'Yes. Each client gets their own account and sees only their own websites, and you switch between them with one sign-in.'],
        ],
        'pairs' => ['desk', 'pulse', 'hub'],
    ],
    'id' => [
        'name' => 'ID', 'category' => 'security', 'status' => 'live',
        'short' => 'Single sign-on',
        'tagline' => 'One account, every app.',
        'lead' => 'One TydalWorks account for every product, with passkeys and two-step sign-in built in, and connections to the identity providers your clients already use.',
        'features' => [
            ['Single sign-on', 'Sign in once and move between TydalWorks products and connected apps.'],
            ['Passkeys', 'Sign in with a face, fingerprint or security key instead of a password.'],
            ['Two-step sign-in', 'Codes and one-tap approvals from TydalWorks Token.'],
            ['Bring your provider', 'Connect Microsoft Entra ID, Google or any standard OIDC provider.'],
            ['Access control', 'Decide who can use which products and workspaces.'],
            ['Sign-in history', 'See every sign-in, where it came from and how it was verified.'],
        ],
        'faq' => [
            ['Do my users need a new password?', 'Not if they sign in with passkeys or with the Microsoft or Google account they already have.'],
            ['Is ID included with other products?', 'Every product uses your TydalWorks account. Talk to us about advanced sign-in features for your clients.'],
        ],
        'pairs' => ['token', 'vault', 'hub'],
    ],
    'flow' => [
        'name' => 'Flow', 'category' => 'service', 'status' => 'soon',
        'short' => 'Change management',
        'tagline' => 'Changes without surprises.',
        'lead' => 'Plan, approve and roll out changes with a clear trail, so nothing ships by surprise and everyone knows what is happening and when.',
        'features' => [
            ['Change requests', 'Capture risk, impact and rollback plans the same way every time.'],
            ['Approvals', 'Route changes to the right approvers or change board, with reminders.'],
            ['Change calendar', 'Every planned change and freeze window in one calendar.'],
            ['Impact from Atlas', 'See which services and people a change affects before you approve it.'],
            ['Stages and tasks', 'Plan, build, test and release stages with tasks for each team.'],
            ['Audit trail', 'Who approved what, when, and what actually happened.'],
        ],
        'faq' => [
            ['How is Flow different from changes in Desk?', 'Desk handles everyday changes. Flow adds planning, calendars and impact analysis for teams that run many changes.'],
            ['Can approvals happen by email?', 'Approvers get an email with the details and a link to approve or reject.'],
        ],
        'pairs' => ['desk', 'atlas', 'hub'],
    ],
    'atlas' => [
        'name' => 'Atlas', 'category' => 'service', 'status' => 'soon',
        'short' => 'Map of every asset & dependency',
        'tagline' => 'Know what depends on what.',
        'lead' => 'See what you own, where it lives and what depends on it, so you know who is affected before you touch anything.',
        'features' => [
            ['Asset inventory', 'Hardware, software, licenses and cloud services in one searchable place.'],
            ['Dependency map', 'Follow the links between services, servers and the people who rely on them.'],
            ['Impact at a glance', 'Know who is affected before a change or during an outage.'],
            ['Automatic discovery', 'Devices found by Nodes and Pulse appear in Atlas on their own.'],
            ['Licenses and renewals', 'Track license counts and renewal dates before they lapse.'],
            ['Import and API', 'Bring assets in from a spreadsheet or keep them in sync through the API.'],
        ],
        'faq' => [
            ['Do I have to enter everything by hand?', 'No. Import a spreadsheet, connect Nodes and Pulse, or use the API to keep Atlas current.'],
            ['Does it work with Desk?', 'Yes. Tickets and changes link to the assets they affect.'],
        ],
        'pairs' => ['desk', 'flow', 'nodes'],
    ],
    'shield' => [
        'name' => 'Shield', 'category' => 'security', 'status' => 'soon',
        'short' => 'Protection & compliance',
        'tagline' => 'Prove you are protected.',
        'lead' => 'Track each client\'s security posture and keep the evidence auditors ask for in one place, ready when they ask.',
        'features' => [
            ['Security baseline', 'Check devices and accounts against the policies you set.'],
            ['Risk score', 'A clear score per client that shows where to focus first.'],
            ['Controls library', 'Map your controls to the frameworks your clients follow.'],
            ['Evidence locker', 'Keep reviews, screenshots and documents with the control they prove.'],
            ['Reviews and reminders', 'Schedule access reviews and policy checks so nothing lapses.'],
            ['Client reports', 'A plain-language summary each client can read and share.'],
        ],
        'faq' => [
            ['Which frameworks does Shield cover?', 'Tell us which frameworks your clients follow and we\'ll show you how Shield maps to them.'],
            ['Does Shield use data from other products?', 'Yes. Device data from Nodes and sign-in data from ID feed the baseline automatically.'],
        ],
        'pairs' => ['nodes', 'id', 'vault'],
    ],
    'vault' => [
        'name' => 'Vault', 'category' => 'security', 'status' => 'live',
        'short' => 'Password manager',
        'tagline' => 'Secrets, kept.',
        'lead' => 'Store and share passwords and secrets safely, for your team and for every client, with a full record of who used what.',
        'features' => [
            ['Encrypted vaults', 'Personal, team and client vaults, encrypted before anything leaves the device.'],
            ['Safe sharing', 'Share a login with the right people, and take it back in one click.'],
            ['Client separation', 'Each client\'s secrets stay in that client\'s vault.'],
            ['Password generator', 'Strong, unique passwords created for every account.'],
            ['Audit trail', 'See who opened or changed what, and when.'],
            ['Sign in with ID', 'Unlock with your TydalWorks account and passkey.'],
        ],
        'faq' => [
            ['Can TydalWorks read my passwords?', 'No. Vault data is encrypted on your device before it is stored.'],
            ['Can I import from another password manager?', 'Yes. Import from a standard export file.'],
        ],
        'pairs' => ['id', 'token', 'shield'],
    ],
    'token' => [
        'name' => 'Token', 'category' => 'security', 'status' => 'live',
        'short' => 'Authenticator: two-step codes & sign-in approvals',
        'store' => 'TydalWorks Token: Authenticator',
        'tagline' => 'Approve with a tap.',
        'lead' => 'Two-step codes and one-tap sign-in approvals for your TydalWorks account and any app that supports authenticator codes.',
        'features' => [
            ['Sign-in approvals', 'Approve a TydalWorks sign-in with one tap, protected by your device\'s passkey.'],
            ['Authenticator codes', 'Standard six-digit codes for any service that supports authenticator apps.'],
            ['Locked by default', 'The app opens only after your face, fingerprint or device passcode.'],
            ['Number matching', 'Match the number on screen so a stray tap can\'t approve someone else.'],
            ['Backup and restore', 'Move to a new phone without setting up every account again.'],
            ['Works with ID', 'The built-in second step for every TydalWorks sign-in.'],
        ],
        'faq' => [
            ['Where do I get Token?', 'From your phone\'s app store, listed as "TydalWorks Token: Authenticator".'],
            ['Can I use it for other accounts?', 'Yes. Add any service that supports authenticator codes.'],
        ],
        'pairs' => ['id', 'vault', 'shield'],
    ],
];
