<?php

// The guided chat assistant. Each entry is one bot message with its follow-up choices;
// an option's 'to' is the key of the next message.
// Values such as {single.price} or {email} are filled in by App\Support\Content.

return [
    'root' => [
        'text' => 'Hi! I\'m the Accunet assistant. Tap an option below and I\'ll walk you through it.',
        'actions' => [],
        'options' => [
            ['label' => '💻 Fix my computer', 'to' => 'remote'],
            ['label' => '🛠 Our services', 'to' => 'services'],
            ['label' => '🎫 Get help now', 'to' => 'help'],
            ['label' => '💲 Prices & plans', 'to' => 'prices'],
            ['label' => '🛒 IT deals & vendors', 'to' => 'deals'],
            ['label' => '🏢 About Accunet', 'to' => 'about'],
            ['label' => '❓ FAQs', 'to' => 'faq'],
            ['label' => '✉️ Talk to a person', 'to' => 'contact'],
        ],
    ],
    'services' => [
        'text' => "We offer five main services:\n• Website development\n• Google Workspace & Microsoft 365\n• Cloud computing on AWS, Google Cloud and Azure\n• AI consulting for small businesses\n• Remote IT support for computer and software problems\n\nEvery solution is custom-built around your goals. Which one would you like to hear more about?",
        'actions' => [
            ['label' => 'See services', 'href' => '/#services'],
        ],
        'options' => [
            ['label' => 'Websites', 'to' => 'web'],
            ['label' => 'Google Workspace & Microsoft 365', 'to' => 'workspace'],
            ['label' => 'Cloud computing', 'to' => 'cloud'],
            ['label' => 'AI consulting', 'to' => 'ai'],
            ['label' => 'Remote IT support', 'to' => 'remote'],
            ['label' => 'How you work', 'to' => 'process'],
        ],
    ],
    'web' => [
        'text' => 'We build brand-new websites and redesign existing ones. Our sites look professional, load quickly and offer the latest functionality. We work in PHP, WordPress, Java and modern JavaScript, and search engine optimization is built in.',
        'actions' => [
            ['label' => 'Get started', 'href' => '/services/website-development'],
        ],
        'options' => [
            ['label' => 'Check my website', 'to' => 'webcheck'],
            ['label' => 'How much does it cost?', 'to' => 'pricing'],
            ['label' => 'Start a project', 'to' => 'contact'],
        ],
    ],
    'webcheck' => [
        'text' => 'Our free Website Checker reviews your site\'s security, Google (SEO), speed and mobile basics in about 10 seconds. Each problem comes with a plain-English fix, and the assistant beside it can explain anything. If you\'d like us to fix it, send the report to our team in one tap.',
        'actions' => [
            ['label' => 'Check my website', 'href' => '/tools/website-check'],
        ],
        'options' => [
            ['label' => 'Websites', 'to' => 'web'],
            ['label' => 'Start a project', 'to' => 'contact'],
        ],
    ],
    'workspace' => [
        'text' => 'We set up Google Workspace or Microsoft 365 for businesses: professional email on your own domain, shared files and calendars, and Meet or Teams. We handle migration from your current email provider and provide ongoing admin and user support. Not sure which one fits? We\'ll help you choose.',
        'actions' => [
            ['label' => 'Get started', 'href' => '/services/google-workspace-microsoft-365'],
        ],
        'options' => [
            ['label' => 'How much does it cost?', 'to' => 'pricing'],
            ['label' => 'Migration checklist', 'to' => 'insights'],
            ['label' => 'Start a project', 'to' => 'contact'],
        ],
    ],
    'cloud' => [
        'text' => 'We provide custom cloud solutions and ongoing support for your environments on AWS, Google Cloud and Microsoft Azure. That includes cloud migration, DevOps and monitoring. DevOps engineering is one of our strongest skills.',
        'actions' => [
            ['label' => 'Get started', 'href' => '/services/cloud-computing'],
        ],
        'options' => [
            ['label' => 'How much does it cost?', 'to' => 'pricing'],
            ['label' => 'Your skills', 'to' => 'skills'],
            ['label' => 'Start a project', 'to' => 'contact'],
        ],
    ],
    'ai' => [
        'text' => 'We help small businesses use AI in a practical way. We look at where your team loses time, recommend tools that fit your work and budget, set them up with the systems you already use, and train your team. If a simpler fix would do the job better than AI, we\'ll tell you.',
        'actions' => [
            ['label' => 'Get started', 'href' => '/services/ai-consulting'],
        ],
        'options' => [
            ['label' => 'Is my data safe with AI?', 'to' => 'ai_safety'],
            ['label' => 'How much does it cost?', 'to' => 'pricing'],
            ['label' => 'Start a project', 'to' => 'contact'],
        ],
    ],
    'ai_safety' => [
        'text' => 'It depends on the tool, the plan and its settings. We check each provider\'s data terms, set up accounts and access properly, and help you write simple rules for what staff should never share, such as passwords and customer records.',
        'actions' => [
            ['label' => 'Ask about AI', 'href' => '/services/ai-consulting#ask'],
        ],
        'options' => [
            ['label' => 'AI consulting', 'to' => 'ai'],
            ['label' => 'Start a project', 'to' => 'contact'],
        ],
    ],
    'process' => [
        'text' => "We work in four steps:\n1. Discover: we learn your organization's long-term goals.\n2. Plan: we design a custom solution with a clear scope, timeline and budget.\n3. Build: our full-time US team develops and migrates, keeping you informed.\n4. Support: after launch we maintain, optimize and grow it with you.",
        'actions' => [
            ['label' => 'Start a project', 'href' => '/#contact'],
        ],
        'options' => [
            ['label' => 'Success rate', 'to' => 'success'],
            ['label' => 'How much does it cost?', 'to' => 'pricing'],
            ['label' => 'Start a project', 'to' => 'contact'],
        ],
    ],
    'remote' => [
        'text' => "Yes! Our technicians can fix most software problems remotely, such as a slow computer, viruses, errors, email setup, printers and software installs. How it works:\n1. Book and pay for a session online.\n2. Download the small {support_app_name} support app.\n3. Read us your session code. You watch everything and can end the session anytime.\n4. We fix the problem. If it needs more time, we ask you first.",
        'actions' => [
            ['label' => 'See plans', 'href' => '/#support-plans'],
            ['label' => 'Download support app', 'href' => '{support_app_url}'],
        ],
        'options' => [
            ['label' => 'Is it safe?', 'to' => 'remote_safety'],
            ['label' => 'How much is it?', 'to' => 'remote_pricing'],
            ['label' => 'What if it takes longer?', 'to' => 'remote_extra'],
            ['label' => 'Book a session', 'to' => 'book'],
        ],
    ],
    'remote_safety' => [
        'text' => "Yes, it's safe and you stay in control:\n• We only connect when you share your session code.\n• You see everything we do and can disconnect with one click.\n• We only open what's needed for the fix, and never store your files or passwords.\n• Access ends when the session ends.\n• Only the computer's owner, or someone they authorize, can start a session.",
        'actions' => [
            ['label' => 'Read more', 'href' => '/#remote-support'],
        ],
        'options' => [
            ['label' => 'How much is it?', 'to' => 'remote_pricing'],
            ['label' => 'Book a session', 'to' => 'book'],
        ],
    ],
    'remote_pricing' => [
        'text' => 'Remote IT support has simple, upfront prices: {single.name} {single.price} {single.unit}, {extra.name} {extra.price} {extra.unit}, or the {care.name} at {care.price} {care.unit}. Extra time is only added after you approve it.',
        'actions' => [
            ['label' => 'See plans', 'href' => '/#support-plans'],
        ],
        'options' => [
            ['label' => 'Is it safe?', 'to' => 'remote_safety'],
            ['label' => 'Book a session', 'to' => 'book'],
        ],
    ],
    'remote_extra' => [
        'text' => 'No problem. If a job needs more than one session, our technician tells you first. Once you approve, you can add {extra.name} at {extra.price} {extra.unit}. If you need help regularly, the {care.name} ({care.price} {care.unit}) includes up to 5 sessions a month with priority scheduling.',
        'actions' => [
            ['label' => 'See plans', 'href' => '/#support-plans'],
        ],
        'options' => [
            ['label' => 'Book a session', 'to' => 'book'],
            ['label' => 'See all prices', 'to' => 'remote_pricing'],
        ],
    ],
    'book' => [
        'text' => 'Great! Pick a plan on the booking page: {single.name} ({single.price} {single.unit}), {care.name} ({care.price} {care.unit}), {extra.name} ({extra.price} {extra.unit}). Choose a date and time there, then pay by PayPal or any card, right away or after we confirm.',
        'actions' => [
            ['label' => 'Book a session', 'href' => '/book'],
        ],
        'options' => [
            ['label' => 'Is it safe?', 'to' => 'remote_safety'],
            ['label' => 'Open a ticket instead', 'to' => 'helpdesk'],
        ],
    ],
    'help' => [
        'text' => 'How would you like to get help?',
        'actions' => [],
        'options' => [
            ['label' => 'Open a support ticket', 'to' => 'helpdesk'],
            ['label' => 'Fix it remotely now', 'to' => 'remote'],
            ['label' => 'Check my system', 'to' => 'systemcheck'],
            ['label' => 'Check my website', 'to' => 'webcheck'],
            ['label' => 'Try a quick fix myself', 'to' => 'insights'],
        ],
    ],
    'helpdesk' => [
        'text' => 'You can open a support ticket on our Help Desk page. Pick a category and priority, describe the problem, and you\'ll get a reference number straight away. You can also attach your system details so we can help faster.',
        'actions' => [
            ['label' => 'Open a ticket', 'href' => '/help-desk'],
        ],
        'options' => [
            ['label' => 'Check my system first', 'to' => 'systemcheck'],
            ['label' => 'Fix it remotely', 'to' => 'remote'],
        ],
    ],
    'systemcheck' => [
        'text' => 'Our free System Check tool shows your operating system, browser, screen and connection type, and measures your response time to our server. You can copy the report or attach it to a ticket.',
        'actions' => [
            ['label' => 'Run System Check', 'href' => '/tools/system-check'],
        ],
        'options' => [
            ['label' => 'Open a ticket', 'to' => 'helpdesk'],
            ['label' => 'Fix it remotely', 'to' => 'remote'],
        ],
    ],
    'insights' => [
        'text' => 'Our IT Insights section has practical guides, like fixing a slow computer, spotting phishing emails, moving to Google Workspace and choosing between Google Workspace and Microsoft 365.',
        'actions' => [
            ['label' => 'Read IT Insights', 'href' => '/insights'],
        ],
        'options' => [
            ['label' => 'Open a ticket', 'to' => 'helpdesk'],
            ['label' => 'Fix it remotely', 'to' => 'remote'],
        ],
    ],
    'prices' => [
        'text' => 'Which prices would you like to see?',
        'actions' => [],
        'options' => [
            ['label' => 'Remote IT support', 'to' => 'remote_pricing'],
            ['label' => 'Websites & projects', 'to' => 'pricing'],
        ],
    ],
    'pricing' => [
        'text' => 'For websites, cloud and other projects we don\'t sell fixed packages. Each solution is custom, so pricing depends on your goals and scope, and we\'ll send you a clear estimate. Remote IT support is the exception, with fixed prices starting at {single.price} {single.unit}.',
        'actions' => [
            ['label' => 'Request a quote', 'href' => '/#contact'],
            ['label' => 'See plans', 'href' => '/#support-plans'],
        ],
        'options' => [
            ['label' => 'Start a project', 'to' => 'contact'],
            ['label' => 'Remote support prices', 'to' => 'remote_pricing'],
        ],
    ],
    'deals' => [
        'text' => 'We recommend software, hardware and IT services from vetted vendor partners. You buy directly from the vendor through our link, at no extra cost to you.',
        'actions' => [
            ['label' => 'Browse deals', 'href' => '/deals'],
        ],
        'options' => [
            ['label' => 'How do your links work?', 'to' => 'affiliate'],
            ['label' => 'I\'m a vendor', 'to' => 'vendor'],
        ],
    ],
    'affiliate' => [
        'text' => 'When you click "View deal", we note the click and send you to the vendor\'s own page. If you buy, the vendor pays Accunet a small commission. Your price stays the same, and we only list products we\'d recommend to our own clients.',
        'actions' => [
            ['label' => 'Browse deals', 'href' => '/deals'],
        ],
        'options' => [
            ['label' => 'I\'m a vendor', 'to' => 'vendor'],
        ],
    ],
    'vendor' => [
        'text' => "Vendors can list their products with us:\n1. Apply on the Partners page.\n2. Once approved, you get a vendor dashboard.\n3. Add products with photos and your product links.\n4. We share them through tracked links, and you pay commission only on real sales.",
        'actions' => [
            ['label' => 'Apply as a vendor', 'href' => '/partners'],
            ['label' => 'Partner login', 'href' => '/login'],
        ],
        'options' => [
            ['label' => 'How do your links work?', 'to' => 'affiliate'],
        ],
    ],
    'faq' => [
        'text' => 'Our FAQ page answers the most common questions in five topics: general, services, remote IT support, IT deals, and vendors. Pick a topic to jump straight to it.',
        'actions' => [
            ['label' => 'All FAQs', 'href' => '/faq'],
            ['label' => 'Remote support FAQs', 'href' => '/faq#remote-support'],
            ['label' => 'Deals FAQs', 'href' => '/faq#deals'],
            ['label' => 'Vendor FAQs', 'href' => '/faq#vendors'],
        ],
        'options' => [
            ['label' => 'Is remote support safe?', 'to' => 'remote_safety'],
            ['label' => 'How do your links work?', 'to' => 'affiliate'],
            ['label' => 'Talk to a person', 'to' => 'contact'],
        ],
    ],
    'about' => [
        'text' => 'Accunet Inc. is an internet consulting company founded in {founded}, with full-time staff in our US office in {city}, California. We provide web design, application development, SEO and IT services, and we take on projects from clients committed to building high-end solutions.',
        'actions' => [
            ['label' => 'About us', 'href' => '/#about'],
        ],
        'options' => [
            ['label' => 'Your skills', 'to' => 'skills'],
            ['label' => 'Success rate', 'to' => 'success'],
            ['label' => 'Where are you?', 'to' => 'location'],
            ['label' => 'Are you hiring?', 'to' => 'careers'],
        ],
    ],
    'skills' => [
        'text' => 'Our core skills are DevOps engineering, Java development, PHP & WordPress, and jQuery & JavaScript, alongside Google Workspace, AWS, Google Cloud and Azure.',
        'actions' => [
            ['label' => 'Our skills', 'href' => '/#about'],
        ],
        'options' => [
            ['label' => 'Our services', 'to' => 'services'],
            ['label' => 'Start a project', 'to' => 'contact'],
        ],
    ],
    'success' => [
        'text' => 'We have a 100% project success rate and we guarantee project success. Our valued customers are our biggest reference. If you\'d like to discuss past work, our team can share relevant examples.',
        'actions' => [
            ['label' => 'Contact form', 'href' => '/#contact'],
        ],
        'options' => [
            ['label' => 'How you work', 'to' => 'process'],
            ['label' => 'Start a project', 'to' => 'contact'],
        ],
    ],
    'location' => [
        'text' => 'Our office is at {address}.',
        'actions' => [
            ['label' => 'Open in Maps', 'href' => '{maps_url}'],
            ['label' => 'See map', 'href' => '/#contact'],
        ],
        'options' => [
            ['label' => 'Talk to a person', 'to' => 'contact'],
        ],
    ],
    'careers' => [
        'text' => 'Yes, we\'re hiring! We\'re looking for DevOps engineers, Java developers and web specialists. Send us a message with your CV and choose "Careers" on the contact form.',
        'actions' => [
            ['label' => 'Apply now', 'href' => '/#contact'],
            ['label' => 'Email us', 'href' => 'mailto:{email}'],
        ],
        'options' => [
            ['label' => 'Your skills', 'to' => 'skills'],
        ],
    ],
    'contact' => [
        'text' => 'We don\'t list a phone number or office hours online. The best way to reach us is by email at {email}, or through the contact form on this page. We reply within one business day.',
        'actions' => [
            ['label' => 'Email us', 'href' => 'mailto:{email}'],
            ['label' => 'Contact form', 'href' => '/#contact'],
            ['label' => 'Open a ticket', 'href' => '/help-desk'],
        ],
        'options' => [
            ['label' => 'Where are you?', 'to' => 'location'],
            ['label' => 'Open a ticket', 'to' => 'helpdesk'],
        ],
    ],
];
