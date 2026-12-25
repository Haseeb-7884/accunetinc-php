<?php

// Name, search keywords and menus. The company details, prices and texts that change more often
// are in the database: see App\Support\Content and the admin area.

return [
    'name' => 'Accunet Inc.',
    'keywords' => [
        'web development San Ramon',
        'website design',
        'Google Workspace setup',
        'G Suite migration',
        'cloud computing AWS Azure Google Cloud',
        'Microsoft 365 setup',
        'AI consulting for small businesses',
        'remote IT support',
        'computer repair remote',
        'IT consulting San Ramon CA',
    ],

    // Desktop bar and phone menu.
    'nav' => [
        ['href' => '/#services', 'label' => 'Services'],
        ['href' => '/#it-tools', 'label' => 'IT Tools'],
        ['href' => '/#remote-support', 'label' => 'Remote support'],
        ['href' => '/deals', 'label' => 'Deals'],
        ['href' => '/insights', 'label' => 'Insights'],
        ['href' => '/faq', 'label' => 'FAQs'],
    ],

    // Extra links only in the phone menu.
    'nav_mobile_extra' => [
        ['href' => '/help-desk', 'label' => 'Help desk'],
        ['href' => '/tools/website-check', 'label' => 'Website checker'],
        ['href' => '/tools/email-check', 'label' => 'Email setup checker'],
        ['href' => '/tools/cloud-check', 'label' => 'Cloud hosting checker'],
        ['href' => '/tools/system-check', 'label' => 'System check'],
        ['href' => '/#about', 'label' => 'About'],
        ['href' => '/partners', 'label' => 'Become a vendor'],
        ['href' => '/#contact', 'label' => 'Contact'],
        ['href' => '/login', 'label' => 'Partner login'],
    ],

    // "IT Tools" in the footer.
    'footer_tools' => [
        ['href' => '/help-desk', 'label' => 'Help Desk'],
        ['href' => '/#remote-support', 'label' => 'Remote Support'],
        ['href' => '/tools/website-check', 'label' => 'Website Checker'],
        ['href' => '/tools/email-check', 'label' => 'Email Setup Checker'],
        ['href' => '/tools/cloud-check', 'label' => 'Cloud Hosting Checker'],
        ['href' => '/tools/system-check', 'label' => 'System Check'],
        ['href' => '/insights', 'label' => 'IT Insights'],
        ['href' => '/deals', 'label' => 'IT Deals'],
        ['href' => '/faq', 'label' => 'FAQs'],
        ['href' => '/track', 'label' => 'Track my request'],
    ],
];
