<?php

// The company details a new website starts with. Managed in the admin area under Prices & details.
// The payment terms are a draft for the client to confirm.

return [
    'title' => 'Accunet Inc. | Web Development, Microsoft 365 & IT Support',
    'description' => 'San Ramon, CA IT consulting since 2004: web development, Google Workspace and Microsoft 365, cloud, AI consulting and remote IT support for businesses.',
    'email' => 'info@accunetinc.net',
    'street' => '2010 Crow Canyon Place, Ste 100',
    'city' => 'San Ramon',
    'region' => 'CA',
    'postal_code' => '94583',
    'maps_url' => 'https://maps.app.goo.gl/5EJAn43MTcXBBm8w9',
    'founded' => '2004',
    'support_app_name' => 'RustDesk',
    'support_app_url' => 'https://rustdesk.com/',
    'pay_now_gets' => [
        'Priority: handled before pay-later bookings',
        'Your chosen time is locked in straight away',
        'Confirmation within 2 business hours',
        'Free reschedule up to 2 hours before',
    ],
    'pay_later_gets' => ['No payment today', 'Confirmation within 1 business day'],
    'pay_later_terms' => [
        'Your time is a request until we confirm it, and may move if it\'s taken',
        'Scheduled after priority (paid) bookings',
        'Payment is due within 24 hours of our confirmation, or the slot is released',
        'The session starts only once payment is received',
    ],
];
