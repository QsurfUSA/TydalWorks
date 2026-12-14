<?php
// The TydalWorks product family: one entry per product, in the order shown on the site.
// slug = folder under logos/ and the page address (/products/<slug>/).
// status: 'live' shows "Available now" and the product's links; 'soon' shows "Coming soon" and a sales contact.
// url: the product's own site (default https://<slug>.tydalworks.com/). signup/signin: optional extra buttons.
return [
    'hub' => [
        'name'    => 'Hub',
        'short'   => 'Dashboard of the suite',
        'status'  => 'live',
        'lead'    => 'One place to see every TydalWorks product you use, every workspace you manage, and what needs attention today.',
        'points'  => [
            ['Everything at a glance', 'Open tickets, devices, alerts and renewals from across the suite on one dashboard.'],
            ['One sign-in', 'Move between products without signing in again, with your TydalWorks account.'],
            ['Built for MSPs', 'Switch between client workspaces in a click, each with its own branding.'],
        ],
    ],
    'desk' => [
        'name'    => 'Desk',
        'short'   => 'Service desk & ticketing',
        'status'  => 'live',
        'url'     => 'https://desk.tydalworks.com/',
        'signup'  => 'https://desk.tydalworks.com/signup',
        'signin'  => 'https://desk.tydalworks.com/find',
        'lead'    => 'A complete IT service desk: requests, SLAs, approvals, changes, assets and a self-service portal your users will actually use.',
        'points'  => [
            ['Requests and SLAs', 'Incidents and service requests with templates, business-hours SLAs, escalations and automatic assignment.'],
            ['Self-service portal', 'A branded portal with a service catalog, knowledge base, approvals and request tracking.'],
            ['Beyond the ticket', 'Problems, changes with CAB approvals, releases, projects, assets, contracts and purchasing.'],
            ['Your brand, your domain', 'Every workspace carries the client\'s own logo and colors, on its own address.'],
        ],
    ],
    'nodes' => [
        'name'    => 'Nodes',
        'short'   => 'Remote monitoring & management',
        'status'  => 'live',
        'lead'    => 'Keep every endpoint healthy: monitor, patch and reach your devices from anywhere.',
        'points'  => [
            ['Monitoring', 'Health, disk, services and uptime for every endpoint, with alerts that open tickets in Desk.'],
            ['Remote access', 'Reach a device\'s screen or command line without asking the user to install anything new.'],
            ['Patching and scripts', 'Schedule updates and run scripts across one device or a whole client.'],
        ],
    ],
    'pulse' => [
        'name'    => 'Pulse',
        'short'   => 'Network monitoring',
        'status'  => 'live',
        'lead'    => 'Know the moment a link, switch or site goes quiet, before your users call.',
        'points'  => [
            ['Live network view', 'Uptime, latency and bandwidth for the devices and links that matter.'],
            ['Smart alerts', 'Alert on what changed, not on every blip, and route it to the right team.'],
            ['History', 'See trends over weeks and months to plan capacity and prove SLAs.'],
        ],
    ],
    'id' => [
        'name'    => 'ID',
        'short'   => 'Single sign-on',
        'status'  => 'live',
        'lead'    => 'One TydalWorks account for every product, with passkeys and two-step sign-in built in.',
        'points'  => [
            ['Single sign-on', 'Sign in once and move between TydalWorks products and connected apps.'],
            ['Strong by default', 'Passkeys and two-step verification, with sign-in approvals from TydalWorks Token.'],
            ['Works with what you have', 'Connect Microsoft Entra ID, Google or any standard OIDC provider.'],
        ],
    ],
    'flow' => [
        'name'    => 'Flow',
        'short'   => 'Change management',
        'status'  => 'live',
        'lead'    => 'Plan, approve and roll out changes with a clear trail, so nothing ships by surprise.',
        'points'  => [
            ['Change requests', 'Capture risk, impact and rollback plans in a form your team fills out the same way every time.'],
            ['Approvals', 'Route changes to the right approvers or change board, with reminders.'],
            ['Calendar', 'See every planned change and freeze window in one calendar.'],
        ],
    ],
    'atlas' => [
        'name'    => 'Atlas',
        'short'   => 'Map of every asset & dependency',
        'status'  => 'live',
        'lead'    => 'See what you own, where it lives and what depends on it, before you touch it.',
        'points'  => [
            ['Asset inventory', 'Hardware, software, licenses and cloud services in one searchable place.'],
            ['Dependency map', 'Follow the links between services, servers and the people who rely on them.'],
            ['Impact at a glance', 'Know who is affected before a change or an outage.'],
        ],
    ],
    'shield' => [
        'name'    => 'Shield',
        'short'   => 'Protection & compliance',
        'status'  => 'live',
        'lead'    => 'Track your security posture and the evidence auditors ask for, client by client.',
        'points'  => [
            ['Security baseline', 'Check devices and accounts against the policies you set.'],
            ['Compliance evidence', 'Keep controls, reviews and proof together, ready for an audit.'],
            ['Clear reports', 'Share a plain-language summary with each client.'],
        ],
    ],
    'vault' => [
        'name'    => 'Vault',
        'short'   => 'Password manager',
        'status'  => 'live',
        'lead'    => 'Store and share passwords and secrets safely, for your team and for every client.',
        'points'  => [
            ['Encrypted vaults', 'Personal, team and client vaults, encrypted before anything leaves the device.'],
            ['Safe sharing', 'Share a login with the right people, and take it back in one click.'],
            ['Audit trail', 'See who opened or changed what, and when.'],
        ],
    ],
    'token' => [
        'name'    => 'Token',
        'short'   => 'Authenticator: codes & sign-in approvals',
        'store'   => 'TydalWorks Token: Authenticator',
        'status'  => 'live',
        'lead'    => 'Two-step codes and one-tap sign-in approvals for your TydalWorks account and any app that supports authenticator codes.',
        'points'  => [
            ['Sign-in approvals', 'Approve a TydalWorks sign-in with one tap, protected by your device\'s passkey.'],
            ['Authenticator codes', 'Standard six-digit codes for any service that supports authenticator apps.'],
            ['Locked by default', 'The app opens only after your face, fingerprint or device passcode.'],
        ],
    ],
];
