<?php

// The remote support prices a new website starts with. Managed in the admin area under
// Prices & details. PLACEHOLDERS until the client confirms the real prices.

return [
    [
        'id' => 'single',
        'name' => 'Quick Fix Session',
        'amount' => 49,
        'unit' => 'per session',
        'description' => 'One remote session for a single problem, up to 60 minutes.',
        'features' => [
            'Up to 60 minutes with a technician',
            'Diagnosis and fix, including problems found by our free checkers',
            'Short summary of what we did',
        ],
        'cta' => 'Book a session',
        'featured' => false,
    ],
    [
        'id' => 'care',
        'name' => 'Monthly Care Plan',
        'amount' => 99,
        'unit' => 'per month',
        'description' => 'Ongoing help for a home office or small business.',
        'features' => [
            'Up to 5 remote sessions a month',
            'Priority scheduling',
            'Monthly health check and updates',
            'Monthly website, email and cloud hosting check report',
            'Cancel anytime',
        ],
        'cta' => 'Start the plan',
        'featured' => true,
    ],
    [
        'id' => 'extra',
        'name' => 'Extra Time',
        'amount' => 35,
        'unit' => 'per 30 minutes',
        'description' => 'For bigger jobs that need more than one session.',
        'features' => [
            'Only after you approve it',
            'Billed in 30-minute blocks',
            'Same technician continues',
            'Ideal for fixing a full checker report',
        ],
        'cta' => 'Add more time',
        'featured' => false,
    ],
];
