<?php
/**
 * The TydalWorks product family. Logos come from logos/<slug>/ (see logos/README.md).
 * status: 'live' (people can use it today) or 'soon' (coming soon).
 * app: where people sign in, for live products. Only claim what the product does today.
 */
const PRODUCTS = [
    'desk' => [
        'name' => 'Desk', 'file' => 'Desk', 'status' => 'live', 'app' => DESK_URL,
        'tagline' => 'Service desk and ticketing',
        'summary' => 'Incidents, service requests, assets and changes, behind a self-service portal with your clients’ own branding.',
        'features' => [
            ['Incidents and requests', 'SLAs, auto-assignment, merging, worklogs, tasks and approvals.'],
            ['Your brand, your portal', 'Logo, colors, custom domain and a familiar self-service portal.'],
            ['Service catalog', 'Onboarding, hardware and access requests with custom forms and approval workflows.'],
            ['Assets and CMDB', 'Hardware, software, licenses, contracts, vendors and how they relate.'],
            ['Problem and change', 'ITIL-aligned problem and change management with CAB approvals.'],
            ['Reports and dashboards', 'SLA compliance, CSAT, workload, aging and trends.'],
            ['Automation', 'Business rules, escalations and email-to-ticket.'],
            ['Secure by default', 'Passkeys, two-step sign-in, roles and an audit log.'],
        ],
        'cta' => ['Start free trial', DESK_URL . '/signup'],
        'cta2' => ['See pricing', DESK_URL . '/pricing'],
        'note' => '14-day free trial with every feature. No credit card needed.',
    ],
    'nodes' => [
        'name' => 'Nodes', 'file' => 'Nodes', 'status' => 'live', 'app' => 'https://nodes.tydalworks.com',
        'tagline' => 'Remote monitoring and management',
        'summary' => 'Keep an eye on every Windows, Mac and Linux device you look after, and reach them when something needs fixing.',
        'features' => [
            ['Every platform', 'Agents for Windows, macOS and Linux.'],
            ['One console', 'Your devices in one place, signed in with your TydalWorks account.'],
        ],
    ],
    'vault' => [
        'name' => 'Vault', 'file' => 'Vault', 'status' => 'live', 'app' => 'https://vault.tydalworks.com',
        'tagline' => 'Password manager',
        'summary' => 'Keep your team’s passwords in one safe place instead of spreadsheets and sticky notes.',
        'features' => [
            ['One place for passwords', 'Store the passwords your team uses every day.'],
            ['Your TydalWorks account', 'Sign in with the same account you use for every TydalWorks app.'],
        ],
    ],
    'id' => [
        'name' => 'ID', 'file' => 'ID', 'status' => 'live', 'app' => 'https://id.tydalworks.com',
        'tagline' => 'One account for every app',
        'summary' => 'The TydalWorks account behind every app: sign in once and move between Desk, Nodes and Vault.',
        'features' => [
            ['Single sign-on', 'One account and one sign-in for every TydalWorks app.'],
            ['Passkeys', 'Sign in with Face ID, Touch ID or Windows Hello instead of a password.'],
            ['Two-step sign-in', 'Codes from any authenticator app, with recovery codes as a backup.'],
            ['You stay in control', 'See where you’re signed in and sign out devices you don’t recognise.'],
        ],
        'cta' => ['Your account', 'https://id.tydalworks.com/account'],
    ],
    'token' => [
        'name' => 'Token', 'file' => 'Token', 'status' => 'soon',
        'tagline' => 'Authenticator',
        'summary' => 'Two-step codes and sign-in approvals on your phone.',
    ],
    'hub' => [
        'name' => 'Hub', 'file' => 'Hub', 'status' => 'soon',
        'tagline' => 'Your suite at a glance',
        'summary' => 'One dashboard for everything happening across your TydalWorks apps.',
    ],
    'pulse' => [
        'name' => 'Pulse', 'file' => 'Pulse', 'status' => 'soon',
        'tagline' => 'Network monitoring',
        'summary' => 'Know when something on the network goes down, before your users do.',
    ],
    'flow' => [
        'name' => 'Flow', 'file' => 'Flow', 'status' => 'soon',
        'tagline' => 'Change management',
        'summary' => 'Plan, approve and track changes from request to done.',
    ],
    'atlas' => [
        'name' => 'Atlas', 'file' => 'Atlas', 'status' => 'soon',
        'tagline' => 'Assets and dependencies',
        'summary' => 'A map of every asset and what depends on it.',
    ],
    'shield' => [
        'name' => 'Shield', 'file' => 'Shield', 'status' => 'soon',
        'tagline' => 'Protection and compliance',
        'summary' => 'Keep devices protected and show you meet the rules.',
    ],
];

/** Path to a product logo file: kind 'ocean' | 'dark' | 'app-icon' | 'lockup-ocean' | 'lockup-dark'. */
function product_logo(string $slug, string $kind): string
{
    $f = PRODUCTS[$slug]['file'];
    return str_starts_with($kind, 'lockup-')
        ? asset("logos/$slug/lockups/TydalWorks-$f-$kind.svg")
        : asset("logos/$slug/TydalWorks-$f-$kind.svg");
}
