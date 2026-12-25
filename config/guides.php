<?php

// Onboarding questions, assistant answers and issue checks for each service page.
//
// The service assistant is rule-based on purpose (no AI service or API key). It only says
// what is written here, so every answer and every diagnosis has been reviewed by a person.
// When a question isn't covered it says so and hands over to the team, instead of guessing.
//
//  slugs, title_words  which services use the guide ('general' is used when none match)
//  checker             the free checker on the page: website, email or cloud
//  keywords            words or short phrases a visitor might type; phrases count double
//  level               quick: the client can usually fix it; team: we should look; urgent: act now

return [
    'website' => [
        'slugs' => ['website-development'],
        'title_words' => ['website', 'web development', 'web design'],
        'checker' => 'website',
        'fields' => [
            [
                'name' => 'project',
                'label' => 'What do you need?',
                'type' => 'select',
                'required' => true,
                'options' => ['A brand-new website', 'A redesign of my current site', 'Fixes or updates to my site', 'An online store', 'A web application', 'Not sure yet'],
            ],
            [
                'name' => 'current_url',
                'label' => 'Current website (if any)',
                'type' => 'text',
                'placeholder' => 'https://',
            ],
            [
                'name' => 'pages',
                'label' => 'Roughly how many pages?',
                'type' => 'select',
                'options' => ['1–5', '6–15', '16–40', 'More than 40', 'Not sure'],
            ],
            [
                'name' => 'features',
                'label' => 'Features you\'d like',
                'type' => 'chips',
                'hint' => 'Pick any',
                'options' => ['Contact forms', 'Online payments', 'Bookings', 'Blog / news', 'Member login', 'Multiple languages', 'SEO', 'Content writing'],
            ],
            [
                'name' => 'timeline',
                'label' => 'When do you need it?',
                'type' => 'select',
                'options' => ['As soon as possible', 'Within 1–3 months', 'In 3+ months', 'Flexible'],
            ],
        ],
        'details_prompt' => 'Anything else we should know? Sites you like, your audience, or problems with your current site.',
        'qa' => [
            [
                'q' => 'How much does a website cost?',
                'keywords' => ['cost', 'price', 'pricing', 'how much', 'quote', 'estimate', 'budget', 'charge', 'fee'],
                'a' => 'We don\'t sell fixed packages. Each site is priced on its scope: the number of pages, the features and the content. Fill in the onboarding form and we\'ll send a clear, fixed-scope estimate within one business day.',
            ],
            [
                'q' => 'How long does a website take?',
                'keywords' => ['how long', 'timeline', 'time', 'weeks', 'deadline', 'when', 'duration', 'fast'],
                'a' => 'Timing depends on scope, and we agree the timeline with you in the plan before any work starts. A small business site is usually much quicker than a custom web application. Tell us your deadline in the form and we\'ll say honestly whether it\'s realistic.',
            ],
            [
                'q' => 'What technologies do you use?',
                'keywords' => ['technology', 'technologies', 'tech', 'tech stack', 'languages', 'programming', 'web app', 'web application', 'saas', 'portal', 'php', 'javascript', 'typescript', 'react', 'next', 'nextjs', 'next.js', 'node', 'nodejs', 'mern', 'mongodb', 'tailwind', 'supabase', 'firebase', 'platform', 'framework', 'stack'],
                'a' => 'We build with React, Next.js and TypeScript on the front end, and PHP or Node.js (the MERN stack: MongoDB, Express, React, Node) on the back end, styled with Tailwind CSS or Bootstrap. For databases and logins we also use Supabase and Firebase. Every site is responsive and mobile-first. We pick the stack that suits your goals.',
            ],
            [
                'q' => 'Do you build mobile apps too?',
                'keywords' => ['mobile app', 'mobile apps', 'phone app', 'android app', 'ios app', 'iphone app', 'react native', 'expo', 'play store', 'app store'],
                'a' => 'Yes. Alongside websites we build mobile apps with React Native (Expo) and TypeScript, which run on both Android and iPhone from one codebase. They can share the same database and logins as your website, for example through Firebase or Supabase.',
            ],
            [
                'q' => 'Can I update the site myself?',
                'keywords' => ['update myself', 'edit', 'cms', 'manage content', 'change content', 'admin panel', 'myself'],
                'a' => 'Yes. If you want to edit pages, posts or products yourself, we build you a simple admin panel (or connect a content management system) and show you how to use it.',
            ],
            [
                'q' => 'Do you redesign existing websites?',
                'keywords' => ['redesign', 'existing', 'old site', 'refresh', 'modernize', 'revamp', 'current site'],
                'a' => 'Yes. We redesign existing sites to look professional, load quickly and work well on phones, and we keep your important content and search rankings in place with proper redirects.',
            ],
            [
                'q' => 'Is SEO included?',
                'keywords' => ['seo', 'google', 'search', 'ranking', 'rank', 'search engine', 'found online'],
                'a' => 'Search engine optimization is built into every site: fast pages, clean structure, page titles and descriptions, and a sitemap. Ongoing SEO work can be added. Note that no honest agency can guarantee a #1 ranking.',
            ],
            [
                'q' => 'Will it work on phones?',
                'keywords' => ['mobile', 'phone', 'responsive', 'tablet', 'iphone', 'android'],
                'a' => 'Yes. Every site we build is responsive, so it works on phones, tablets and desktops, and we test it on all three.',
            ],
            [
                'q' => 'Can you build an online store?',
                'keywords' => ['store', 'shop', 'ecommerce', 'e-commerce', 'sell', 'payments', 'checkout', 'woocommerce'],
                'a' => 'Yes. We build online stores with product pages, a cart and secure online payments through a payment provider. Your customers\' card details are handled by the provider, not stored on your site.',
            ],
            [
                'q' => 'Do you host and maintain the site?',
                'keywords' => ['host', 'hosting', 'maintain', 'maintenance', 'support', 'after launch', 'backup', 'updates'],
                'a' => 'After launch we can maintain your site: updates, backups, security fixes and small changes. We\'ll recommend hosting that fits your site, or work with your current host.',
            ],
            [
                'q' => 'What do you need from me to start?',
                'keywords' => ['start', 'begin', 'need from me', 'get started', 'onboarding', 'first step', 'requirements'],
                'a' => 'Just the onboarding form on this page. After that we have a short call about your goals, then send a plan with the scope, timeline and estimate. You\'ll need your logo and any content you have, but we can help write it too.',
            ],
        ],
        'diag_title' => 'Check a website problem',
        'diag_start' => 'what',
        'steps' => [
            'what' => [
                'q' => 'What\'s going wrong with your website?',
                'options' => [
                    ['label' => 'It\'s down or won\'t load', 'next' => 'down_who'],
                    ['label' => 'It\'s very slow', 'next' => 'slow'],
                    ['label' => 'It\'s not showing on Google', 'next' => 'google'],
                    ['label' => 'Contact form emails don\'t arrive', 'result' => 'forms'],
                    ['label' => 'It looks broken on phones', 'result' => 'mobile'],
                    ['label' => 'Strange content, pop-ups or redirects', 'result' => 'hacked'],
                ],
            ],
            'down_who' => [
                'q' => 'Is it down for everyone, or just you?',
                'help' => 'Try opening it on your phone using mobile data (Wi-Fi off).',
                'options' => [
                    ['label' => 'It works on my phone\'s mobile data', 'result' => 'local'],
                    ['label' => 'It\'s down there too', 'next' => 'down_error'],
                ],
            ],
            'down_error' => [
                'q' => 'What do you see when you open it?',
                'options' => [
                    ['label' => 'A "domain expired" or parking page', 'result' => 'domain'],
                    ['label' => 'A "Not secure" or certificate warning', 'result' => 'ssl'],
                    ['label' => 'An error like 500, or a blank white page', 'result' => 'server_error'],
                    ['label' => 'It times out or "can\'t be reached"', 'result' => 'hosting'],
                ],
            ],
            'slow' => [
                'q' => 'Is it slow on every page, or only some?',
                'options' => [
                    ['label' => 'Every page, even simple ones', 'result' => 'slow_all'],
                    ['label' => 'Only some pages (often ones with images or video)', 'result' => 'slow_some'],
                ],
            ],
            'google' => [
                'q' => 'How long has the site been live at this address?',
                'options' => [
                    ['label' => 'Less than about 3 months', 'result' => 'seo_new'],
                    ['label' => 'Longer, and it used to show up', 'result' => 'seo_dropped'],
                    ['label' => 'Longer, but it never ranked well', 'result' => 'seo_never'],
                ],
            ],
        ],
        'results' => [
            'local' => [
                'level' => 'quick',
                'title' => 'Likely a problem on your own network or device',
                'finding' => 'Your website is up for other people, so the problem is between your device and the internet, not the website itself.',
                'try_now' => ['Restart your router and computer.', 'Try a different browser, or clear your browser\'s cache.', 'Run our free System Check to test your connection.'],
                'we_do' => 'If it still won\'t load for you, our remote support team can check your computer and network.',
            ],
            'domain' => [
                'level' => 'urgent',
                'title' => 'Your domain name has probably expired',
                'finding' => 'A parking or "expired" page usually means the domain registration lapsed. Email on the same domain may stop working too.',
                'try_now' => [
                    'Log in to your domain registrar (where you bought the domain) and renew it now.',
                    'Check that auto-renew is on and the card on file is valid.',
                ],
                'we_do' => 'If you can\'t access the registrar account, we can help recover the domain and restore the site and email settings.',
            ],
            'ssl' => [
                'level' => 'team',
                'title' => 'The security certificate (SSL) needs attention',
                'finding' => 'A "Not secure" warning on the whole site usually means the SSL certificate has expired or isn\'t set up for this address.',
                'try_now' => [
                    'Check whether the warning appears on both the www and non-www address.',
                    'If your host offers free certificates (often called Let\'s Encrypt or AutoSSL), check that it is turned on.',
                ],
                'we_do' => 'We can install or renew the certificate and make sure every page loads securely.',
            ],
            'server_error' => [
                'level' => 'team',
                'title' => 'The website\'s server or code is failing',
                'finding' => 'A 500 error or blank page means the server is reachable but the site\'s code or database is failing. A recent update or a plugin conflict is a common cause.',
                'try_now' => [
                    'Think about what changed recently: an update, a new plugin or a theme change.',
                    'Don\'t keep re-installing or updating things; it can make recovery harder.',
                ],
                'we_do' => 'We\'ll read the server error logs, find the cause, and restore the site, from a backup if needed.',
            ],
            'hosting' => [
                'level' => 'team',
                'title' => 'The hosting server isn\'t responding',
                'finding' => 'When the site times out for everyone, the hosting server is usually down, overloaded or suspended.',
                'try_now' => [
                    'Check your hosting company\'s status page or email for outage or billing notices.',
                    'Make sure your hosting account is paid up.',
                ],
                'we_do' => 'We can work with your host to get it back online, or move the site to more reliable hosting.',
            ],
            'slow_all' => [
                'level' => 'team',
                'title' => 'Likely a hosting or caching problem',
                'finding' => 'When even simple pages are slow, the usual causes are underpowered hosting, no page caching, or too many heavy plugins.',
                'try_now' => [
                    'Run our System Check to rule out your own internet connection.',
                    'Test the site at a quiet time of day to see if it\'s always slow.',
                ],
                'we_do' => 'We\'ll measure the site\'s speed, add caching, remove what slows it down, and advise if the hosting needs an upgrade.',
            ],
            'slow_some' => [
                'level' => 'quick',
                'title' => 'Likely large images or heavy content',
                'finding' => 'When only some pages are slow, it\'s usually oversized images, videos or embeds on those pages.',
                'try_now' => [
                    'Check the size of images on the slow pages; photos straight from a camera are often several MB each.',
                    'Resize images to the size they\'re shown at before uploading.',
                ],
                'we_do' => 'We can optimize images and media across the site so pages load quickly without losing quality.',
            ],
            'seo_new' => [
                'level' => 'quick',
                'title' => 'Google may not have indexed it yet',
                'finding' => 'New sites can take weeks to appear in Google, and longer to rank. This is normal.',
                'try_now' => [
                    'Add your site to Google Search Console and submit your sitemap.',
                    'Search for site:yourdomain.com to see which pages Google already knows about.',
                ],
                'we_do' => 'We can set up Search Console, check for indexing problems and improve your pages\' titles and content.',
            ],
            'seo_dropped' => [
                'level' => 'team',
                'title' => 'Something may be blocking Google',
                'finding' => 'A sudden drop often follows a redesign or move without redirects, or a setting that tells Google not to index the site.',
                'try_now' => [
                    'Check whether "Discourage search engines" (WordPress) or a "noindex" setting was turned on.',
                    'Check Google Search Console for errors or manual actions.',
                ],
                'we_do' => 'We\'ll audit the site for blocked pages, missing redirects and technical errors, and fix them.',
            ],
            'seo_never' => [
                'level' => 'team',
                'title' => 'The site needs search engine optimization',
                'finding' => 'If the site has never ranked, it usually needs better content, page structure and local SEO rather than a quick fix.',
                'try_now' => [
                    'Make sure each page has a clear title and description.',
                    'Claim your Google Business Profile if you serve local customers.',
                ],
                'we_do' => 'We\'ll review your site and competitors, and plan SEO work with realistic goals.',
            ],
            'forms' => [
                'level' => 'team',
                'title' => 'The site\'s emails are probably being blocked',
                'finding' => 'Contact form emails often land in spam or get rejected because the site sends mail without proper email authentication (SPF, DKIM).',
                'try_now' => [
                    'Check your spam or junk folder for the form emails.',
                    'Submit the form yourself and note the time, so we can trace it.',
                ],
                'we_do' => 'We\'ll set the form up to send through a proper mail service with SPF and DKIM, so messages arrive reliably.',
            ],
            'mobile' => [
                'level' => 'team',
                'title' => 'The site isn\'t fully responsive',
                'finding' => 'Older sites often weren\'t built for phones, or a theme update broke the mobile layout.',
                'try_now' => [
                    'Note which pages and phones it happens on, and take a screenshot.',
                ],
                'we_do' => 'We can fix the mobile layout or, for older sites, recommend a redesign that works on every screen size.',
            ],
            'hacked' => [
                'level' => 'urgent',
                'title' => 'Your site may have been hacked',
                'finding' => 'Unexpected content, pop-ups or redirects to other sites are common signs of malware.',
                'try_now' => [
                    'Change your website, hosting and email passwords from a clean device.',
                    'Don\'t download anything the site prompts you to.',
                    'Contact us before deleting files, so evidence and backups aren\'t lost.',
                ],
                'we_do' => 'We\'ll clean the site, close the hole the attackers used, restore from a clean backup if needed, and add security hardening.',
            ],
        ],
    ],
    'productivity' => [
        'slugs' => ['google-workspace-microsoft-365', 'google-workspace', 'microsoft-365'],
        'title_words' => ['workspace', 'microsoft 365', 'office 365', 'g suite', 'outlook', 'gmail', 'onedrive', 'sharepoint', 'exchange', 'microsoft teams'],
        'checker' => 'email',
        'fields' => [
            [
                'name' => 'platform',
                'label' => 'Which platform?',
                'type' => 'select',
                'required' => true,
                'options' => ['Google Workspace', 'Microsoft 365', 'Not sure, help me choose'],
            ],
            [
                'name' => 'need',
                'label' => 'What do you need?',
                'type' => 'select',
                'required' => true,
                'options' => ['New setup', 'Move from another email provider', 'Switch between Google and Microsoft', 'Support for my current setup', 'Fix a problem'],
            ],
            [
                'name' => 'users',
                'label' => 'How many users?',
                'type' => 'select',
                'options' => ['1–5', '6–25', '26–100', 'More than 100'],
            ],
            [
                'name' => 'current',
                'label' => 'Current email provider',
                'type' => 'select',
                'options' => ['None yet', 'Free Gmail / Outlook.com', 'Google Workspace', 'Microsoft 365 / Exchange', 'Email from my web host (cPanel, GoDaddy, etc.)', 'Other / not sure'],
            ],
            [
                'name' => 'domain',
                'label' => 'Your domain',
                'type' => 'text',
                'placeholder' => 'yourcompany.com',
            ],
            [
                'name' => 'extras',
                'label' => 'Also interested in',
                'type' => 'chips',
                'hint' => 'Pick any',
                'options' => ['Shared calendars', 'Shared drives / SharePoint', 'Teams or Meet', 'Email security', 'Backups', 'Staff training'],
            ],
        ],
        'details_prompt' => 'Anything else? Deadlines, how much email you have, or problems you\'re having now.',
        'qa' => [
            [
                'q' => 'Google Workspace or Microsoft 365: which is better?',
                'keywords' => ['which', 'better', 'choose', 'compare', 'difference', 'vs', 'versus', 'or microsoft', 'or google'],
                'a' => 'Both are excellent. Google Workspace suits teams that work in the browser and collaborate live on documents. Microsoft 365 suits teams that rely on desktop Word, Excel and Outlook, or need tight Windows integration. Choose "Not sure" in the form and we\'ll recommend one based on how your team works.',
            ],
            [
                'q' => 'How much does it cost?',
                'keywords' => ['cost', 'price', 'pricing', 'how much', 'licence', 'license', 'subscription', 'per user', 'fee', 'charge'],
                'a' => 'There are two parts. Licences are billed by Google or Microsoft per user, per month, and the price depends on the plan you pick. Our setup, migration and support work is quoted separately, based on your number of users and how much needs moving. We\'ll send a clear quote after the onboarding form.',
            ],
            [
                'q' => 'Will I lose my old emails when we move?',
                'keywords' => ['lose', 'old emails', 'keep', 'migrate', 'migration', 'move', 'transfer', 'history', 'data'],
                'a' => 'No. We migrate your existing email, and where possible contacts, calendars and files, before switching your domain over. We check everything arrived before the old system is turned off.',
            ],
            [
                'q' => 'Will email stop working during the move?',
                'keywords' => ['downtime', 'stop working', 'interruption', 'offline', 'during', 'outage', 'switch over', 'cutover'],
                'a' => 'We plan the switch so email keeps flowing. The change of your domain\'s mail records (MX) can take a few hours to spread across the internet, so we schedule it at a quiet time and copy any late emails across afterwards.',
            ],
            [
                'q' => 'Can I use my own domain name?',
                'keywords' => ['own domain', 'domain', 'custom domain', 'my name', '@company', 'address'],
                'a' => 'Yes. Both platforms give you professional addresses like you@yourcompany.com. We set up the domain records for you, including the ones that stop your email going to spam (SPF, DKIM and DMARC).',
            ],
            [
                'q' => 'Can I keep using Outlook?',
                'keywords' => ['outlook', 'keep using', 'desktop', 'app', 'phone app', 'iphone', 'android', 'mail app'],
                'a' => 'Yes. Microsoft 365 works natively with Outlook. Google Workspace also works with Outlook and with the mail apps on iPhone and Android. We help set up each person\'s devices.',
            ],
            [
                'q' => 'Is it secure?',
                'keywords' => ['secure', 'security', 'safe', 'hack', 'phishing', '2-step', 'two factor', 'mfa', '2fa', 'spam'],
                'a' => 'Both platforms have strong security. We turn on 2-step verification for every user, set up spam and phishing protection, and configure your domain\'s email authentication.',
            ],
            [
                'q' => 'Can we share calendars and files?',
                'keywords' => ['share', 'shared', 'calendar', 'files', 'drive', 'onedrive', 'sharepoint', 'folders', 'collaborate'],
                'a' => 'Yes. Google Workspace uses shared calendars and Shared drives. Microsoft 365 uses shared calendars, OneDrive and SharePoint. We set up shared spaces so files belong to the company, not to one person.',
            ],
            [
                'q' => 'What about video meetings?',
                'keywords' => ['meet', 'teams', 'video', 'meeting', 'call', 'zoom', 'chat'],
                'a' => 'Google Workspace includes Google Meet and Chat. Microsoft 365 business plans include Microsoft Teams. We can set these up and show your team the basics.',
            ],
            [
                'q' => 'What happens when someone leaves the company?',
                'keywords' => ['leaves', 'leaver', 'remove user', 'offboard', 'employee left', 'former', 'delete user', 'add user', 'new employee'],
                'a' => 'As admin you can suspend their account straight away and pass their email and files to a colleague before removing the licence. We can handle new starters and leavers for you as part of ongoing support.',
            ],
        ],
        'diag_title' => 'Check an email or account problem',
        'diag_start' => 'platform',
        'steps' => [
            'platform' => [
                'q' => 'Which platform does your business use?',
                'options' => [
                    ['label' => 'Google Workspace', 'next' => 'what'],
                    ['label' => 'Microsoft 365', 'next' => 'what'],
                    ['label' => 'Not sure', 'next' => 'what'],
                ],
            ],
            'what' => [
                'q' => 'What\'s the problem?',
                'options' => [
                    ['label' => 'I can\'t sign in', 'next' => 'signin'],
                    ['label' => 'I\'m not receiving emails', 'next' => 'receive'],
                    ['label' => 'My emails go to spam or bounce back', 'result' => 'deliverability'],
                    ['label' => 'Mailbox or storage is full', 'result' => 'storage'],
                    ['label' => 'Email won\'t sync on my phone or Outlook', 'result' => 'sync'],
                    ['label' => 'I need to add or remove a user', 'result' => 'users'],
                ],
            ],
            'signin' => [
                'q' => 'What happens when you try to sign in?',
                'options' => [
                    ['label' => 'I forgot my password or lost my 2-step code', 'result' => 'reset'],
                    ['label' => 'It says my account is suspended or disabled', 'result' => 'suspended'],
                    ['label' => 'It says "wrong password", but I\'m sure it\'s right', 'result' => 'compromised'],
                ],
            ],
            'receive' => [
                'q' => 'Is it all emails, or only from some senders?',
                'options' => [
                    ['label' => 'No emails at all are arriving', 'result' => 'mx'],
                    ['label' => 'Only some senders', 'result' => 'filtered'],
                ],
            ],
        ],
        'results' => [
            'reset' => [
                'level' => 'quick',
                'title' => 'Your admin can reset your access',
                'finding' => 'Forgotten passwords and lost 2-step devices are reset by your organization\'s admin, not by Google or Microsoft support.',
                'try_now' => [
                    'Ask your company\'s admin to reset your password or issue backup codes.',
                    'Use the "Forgot password" link if your admin set up self-service recovery.',
                ],
                'we_do' => 'If no one has admin access, we can help you recover the admin account and set up safer recovery options.',
            ],
            'suspended' => [
                'level' => 'team',
                'title' => 'The account was suspended by an admin or for billing',
                'finding' => 'Suspensions usually come from an unpaid subscription, a removed licence, or an automatic security block.',
                'try_now' => [
                    'Ask your admin to check billing and whether your licence was removed.',
                    'Check the admin\'s email for notices from Google or Microsoft.',
                ],
                'we_do' => 'We\'ll find out why it was suspended, restore access and fix the billing or licence setup.',
            ],
            'compromised' => [
                'level' => 'urgent',
                'title' => 'Your password may have been changed by someone else',
                'finding' => 'If a password you\'re sure of stops working, it\'s possible someone else changed it after a phishing attack.',
                'try_now' => [
                    'Ask your admin to reset your password and sign out all sessions now.',
                    'Warn colleagues not to open unexpected emails from your address.',
                    'Turn on 2-step verification once you\'re back in.',
                ],
                'we_do' => 'We\'ll secure the account, check for forwarding rules or emails sent by the attacker, and harden security for the whole team.',
            ],
            'mx' => [
                'level' => 'team',
                'title' => 'Your domain\'s email settings likely need checking',
                'finding' => 'When no email arrives at all, the usual causes are wrong domain records (MX), an expired domain, or a suspended subscription.',
                'try_now' => [
                    'Make sure your domain hasn\'t expired at your registrar.',
                    'Ask your admin to check that the subscription is active.',
                    'Send yourself a test from a personal address and note any bounce message.',
                ],
                'we_do' => 'We\'ll check your domain\'s records and mail routing and fix them, usually the same day.',
            ],
            'filtered' => [
                'level' => 'quick',
                'title' => 'Those emails are probably being filtered',
                'finding' => 'When only some senders are missing, their emails are usually in spam, quarantine, or caught by a filter or rule.',
                'try_now' => [
                    'Check your spam or junk folder.',
                    'Check for mail rules or filters that move or delete messages.',
                    'Mark the sender as "not spam" or add them to your contacts.',
                ],
                'we_do' => 'If they\'re not there, we can check the admin quarantine and message logs to see what happened to them.',
            ],
            'deliverability' => [
                'level' => 'team',
                'title' => 'Your domain\'s email authentication needs setting up',
                'finding' => 'Emails going to spam or bouncing is most often caused by missing or wrong SPF, DKIM or DMARC records on your domain.',
                'try_now' => [
                    'Note the exact bounce message if you get one; it tells us the cause.',
                    'Avoid sending large batches of marketing email from your everyday mailbox.',
                ],
                'we_do' => 'We\'ll set up SPF, DKIM and DMARC correctly and check your domain isn\'t on any block lists.',
            ],
            'storage' => [
                'level' => 'quick',
                'title' => 'Storage is full',
                'finding' => 'Mailbox and file storage are shared or limited per user depending on your plan. When it\'s full, new emails can bounce.',
                'try_now' => [
                    'Empty the trash and delete large old attachments.',
                    'Check large files in Drive or OneDrive, which may count towards the same limit.',
                ],
                'we_do' => 'We can archive old email, move files to shared storage, or upgrade the plan for the users who need it.',
            ],
            'sync' => [
                'level' => 'quick',
                'title' => 'The device needs to reconnect',
                'finding' => 'Sync problems usually come from an expired sign-in, an old account setup, or a security setting that blocks older apps.',
                'try_now' => [
                    'Remove the account from the phone or Outlook and add it again.',
                    'Update the app and your device.',
                    'Use the official Gmail or Outlook app if a built-in mail app keeps failing.',
                ],
                'we_do' => 'If it still won\'t sync, we\'ll check the admin settings and set up the device for you remotely.',
            ],
            'users' => [
                'level' => 'quick',
                'title' => 'This is done in the admin console',
                'finding' => 'Adding or removing a user is done by your admin in the Google Admin console or the Microsoft 365 admin center. Each user needs a licence.',
                'try_now' => [
                    'Before removing a user, pass their email and files to a colleague.',
                    'Suspend the account first if the person has just left.',
                ],
                'we_do' => 'We can handle new starters and leavers for you, including licences and moving their data.',
            ],
        ],
    ],
    'cloud' => [
        'slugs' => ['cloud-computing'],
        'title_words' => ['cloud', 'aws', 'azure', 'devops'],
        'checker' => 'cloud',
        'fields' => [
            [
                'name' => 'provider',
                'label' => 'Cloud provider',
                'type' => 'select',
                'required' => true,
                'options' => ['AWS', 'Google Cloud', 'Microsoft Azure', 'Not on the cloud yet', 'Not sure'],
            ],
            [
                'name' => 'need',
                'label' => 'What do you need?',
                'type' => 'select',
                'required' => true,
                'options' => ['Move to the cloud', 'Set up a new environment', 'Lower my cloud bill', 'DevOps / automated deployments', 'Monitoring and ongoing support', 'Fix a problem'],
            ],
            [
                'name' => 'workloads',
                'label' => 'What runs on it?',
                'type' => 'chips',
                'hint' => 'Pick any',
                'options' => ['Website or web app', 'Databases', 'File storage / backups', 'Internal tools', 'Email or office systems', 'Not sure'],
            ],
            [
                'name' => 'spend',
                'label' => 'Monthly cloud spend',
                'type' => 'select',
                'options' => ['Nothing yet', 'Under $500', '$500–$5,000', 'Over $5,000', 'Not sure'],
            ],
        ],
        'details_prompt' => 'Anything else? Current setup, pain points, deadlines or compliance needs.',
        'qa' => [
            [
                'q' => 'Which cloud provider should I use?',
                'keywords' => ['which', 'choose', 'aws or', 'azure or', 'google cloud or', 'best provider', 'compare', 'difference', 'vs'],
                'a' => 'AWS, Google Cloud and Microsoft Azure can all run most workloads well. The right choice depends on what you already use (Microsoft-heavy businesses often suit Azure), the services you need, and cost. We\'ll recommend one after learning your setup.',
            ],
            [
                'q' => 'How much does the cloud cost?',
                'keywords' => ['cost', 'price', 'pricing', 'how much', 'bill', 'expensive', 'fee', 'charge'],
                'a' => 'Cloud providers bill for what you use, so cost depends on your workloads. Our setup and support work is quoted separately after we understand your needs. If your bill is already high, a cost review often finds savings in unused or oversized resources.',
            ],
            [
                'q' => 'Can you move our systems to the cloud?',
                'keywords' => ['migrate', 'migration', 'move', 'lift', 'transfer', 'on-premise', 'on premise', 'server room', 'existing servers'],
                'a' => 'Yes. We plan the move system by system, test each one in the cloud first, and switch over at a quiet time so your team isn\'t interrupted. We keep a way back until everything is confirmed working.',
            ],
            [
                'q' => 'Can you lower our cloud bill?',
                'keywords' => ['lower', 'reduce', 'save', 'savings', 'optimize', 'cut', 'too high', 'bill'],
                'a' => 'Usually, yes. Common savings come from removing unused resources, right-sizing servers, storage tiers and reserved or committed-use pricing. We start with a review and show you the savings before changing anything.',
            ],
            [
                'q' => 'What is DevOps and do I need it?',
                'keywords' => ['devops', 'ci', 'cd', 'pipeline', 'deploy', 'deployment', 'automation', 'docker', 'kubernetes', 'infrastructure as code', 'terraform'],
                'a' => 'DevOps means automating how software is built, tested and released, so updates are faster and safer. If your team deploys changes by hand or deployments often break, it\'s worth it. DevOps engineering is one of our strongest skills.',
            ],
            [
                'q' => 'Do you provide ongoing support and monitoring?',
                'keywords' => ['support', 'monitor', 'monitoring', 'alerts', '24/7', 'maintenance', 'manage', 'managed'],
                'a' => 'Yes. We set up monitoring and alerts, apply updates, check backups and handle issues, so problems are caught before your customers notice.',
            ],
            [
                'q' => 'Is the cloud secure?',
                'keywords' => ['secure', 'security', 'safe', 'compliance', 'hipaa', 'encryption', 'access', 'iam', 'breach'],
                'a' => 'The big providers are very secure, but most cloud incidents come from misconfiguration. We set up least-privilege access, multi-factor authentication, encryption and logging, and review your setup against the provider\'s security best practices.',
            ],
            [
                'q' => 'What about backups and disaster recovery?',
                'keywords' => ['backup', 'backups', 'restore', 'disaster', 'recovery', 'dr', 'lose data', 'snapshot'],
                'a' => 'We set up automatic backups kept separately from your main systems, and we test restoring them. A backup that has never been restored is only a hope. We\'ll agree how much data and downtime your business can accept.',
            ],
        ],
        'diag_title' => 'Check a cloud problem',
        'diag_start' => 'what',
        'steps' => [
            'what' => [
                'q' => 'What\'s happening?',
                'options' => [
                    ['label' => 'Our app or site on the cloud is down', 'next' => 'down_change'],
                    ['label' => 'The bill is higher than expected', 'result' => 'bill'],
                    ['label' => 'Things are slow', 'next' => 'slow'],
                    ['label' => 'Deployments keep failing', 'result' => 'deploy'],
                    ['label' => 'Security alert or suspicious activity', 'result' => 'security'],
                    ['label' => 'Worried about backups', 'next' => 'backups'],
                ],
            ],
            'down_change' => [
                'q' => 'Did anything change shortly before it went down?',
                'help' => 'For example a deployment, a settings change, or an expired certificate.',
                'options' => [
                    ['label' => 'Yes, something changed', 'result' => 'rollback'],
                    ['label' => 'No, or not sure', 'result' => 'outage'],
                ],
            ],
            'slow' => [
                'q' => 'Do your monitoring graphs show high CPU or memory?',
                'options' => [
                    ['label' => 'Yes, they\'re near the limit', 'result' => 'capacity'],
                    ['label' => 'No, they look normal', 'result' => 'slow_other'],
                    ['label' => 'We don\'t have monitoring', 'result' => 'no_monitoring'],
                ],
            ],
            'backups' => [
                'q' => 'Do you have backups, and have you tested restoring them?',
                'options' => [
                    ['label' => 'We have backups, but never tested a restore', 'result' => 'backup_untested'],
                    ['label' => 'We don\'t have backups, or not sure', 'result' => 'backup_none'],
                ],
            ],
        ],
        'results' => [
            'rollback' => [
                'level' => 'team',
                'title' => 'The recent change is the most likely cause',
                'finding' => 'Most outages follow a change. Rolling back to the last working version is usually the fastest fix.',
                'try_now' => ['Roll back the last deployment or setting change if you can.', 'Write down exactly what changed and when.'],
                'we_do' => 'We\'ll restore service first, then find the root cause and add checks so the same change can\'t break production again.',
            ],
            'outage' => [
                'level' => 'team',
                'title' => 'Check for a provider outage, then the logs',
                'finding' => 'With no recent change, the cause is often a provider issue, an expired certificate or credential, a full disk, or a resource that was stopped.',
                'try_now' => [
                    'Check your provider\'s status page (AWS Health, Google Cloud Status or Azure Status).',
                    'Check for billing or account warnings in the console.',
                ],
                'we_do' => 'We\'ll read the logs and metrics, find what failed, and bring the service back up.',
            ],
            'bill' => [
                'level' => 'team',
                'title' => 'A cost review will find where the money goes',
                'finding' => 'Surprise bills usually come from resources left running, oversized servers, data transfer charges, old disks and snapshots, or logs kept forever.',
                'try_now' => [
                    'Open the billing dashboard and sort costs by service to see what grew.',
                    'Set a budget alert so you\'re warned next time.',
                ],
                'we_do' => 'We\'ll review your account line by line and show you the savings before changing anything.',
            ],
            'capacity' => [
                'level' => 'team',
                'title' => 'Your servers need more capacity, or to scale',
                'finding' => 'When CPU or memory is near the limit, the system can\'t keep up with demand.',
                'try_now' => ['Check whether the slowdowns match busy times of day.'],
                'we_do' => 'We\'ll right-size the servers or set up automatic scaling, so you only pay for extra capacity when you need it.',
            ],
            'slow_other' => [
                'level' => 'team',
                'title' => 'The bottleneck is likely the database or the code',
                'finding' => 'If servers aren\'t busy, slowness usually comes from slow database queries, an external service, or network settings.',
                'try_now' => ['Note which pages or actions are slow and when.'],
                'we_do' => 'We\'ll trace slow requests end to end and fix the bottleneck.',
            ],
            'no_monitoring' => [
                'level' => 'team',
                'title' => 'You need monitoring to find the cause',
                'finding' => 'Without monitoring, there\'s no reliable way to see what\'s slow. Guessing often leads to paying for bigger servers that don\'t help.',
                'try_now' => ['Note when it\'s slow and what users were doing.'],
                'we_do' => 'We\'ll set up monitoring and alerts first, then use the data to fix the real cause.',
            ],
            'deploy' => [
                'level' => 'team',
                'title' => 'Your deployment pipeline needs attention',
                'finding' => 'Repeated failures usually come from differences between environments, expired credentials, or missing automated tests.',
                'try_now' => [
                    'Save the error log from the last failed deployment.',
                    'Check whether any access keys or tokens used by the pipeline recently expired.',
                ],
                'we_do' => 'We\'ll fix the pipeline and set up automated, repeatable deployments with safe rollback.',
            ],
            'security' => [
                'level' => 'urgent',
                'title' => 'Treat this as a possible security incident',
                'finding' => 'Unexpected logins, new users, unknown servers or a sudden cost spike can mean someone has access to your account.',
                'try_now' => [
                    'Turn on multi-factor authentication for every account now.',
                    'Rotate (replace) any access keys that may have been exposed.',
                    'Don\'t delete anything yet; logs are needed to see what happened.',
                ],
                'we_do' => 'We\'ll lock down the account, investigate what was accessed, remove anything the attacker created, and harden your setup.',
            ],
            'backup_untested' => [
                'level' => 'quick',
                'title' => 'Test a restore soon',
                'finding' => 'Backups are only useful if they can be restored. Many are found to be incomplete only when they\'re needed.',
                'try_now' => ['Restore one backup to a test environment and check the data.'],
                'we_do' => 'We can set up regular, automated restore tests and a simple recovery plan.',
            ],
            'backup_none' => [
                'level' => 'urgent',
                'title' => 'Set up backups as soon as possible',
                'finding' => 'Without backups, a mistake, an attack or a provider issue could mean losing data permanently.',
                'try_now' => [
                    'Turn on your provider\'s built-in snapshot or backup feature for your most important data today.',
                ],
                'we_do' => 'We\'ll set up automated backups stored separately from your systems, and test that they restore.',
            ],
        ],
    ],
    'ai' => [
        'slugs' => ['ai-consulting'],
        'title_words' => ['ai consulting', 'artificial intelligence', 'chatgpt', 'ai tools', 'ai assistant', 'ai for'],
        'checker' => null,
        'fields' => [
            [
                'name' => 'goal',
                'label' => 'What would you like AI to help with?',
                'type' => 'select',
                'required' => true,
                'options' => ['Not sure, help me find out', 'Save time on repetitive work', 'Answer customers faster', 'Marketing and content', 'Reports and data', 'Train my team', 'Fix or improve AI we already use'],
            ],
            [
                'name' => 'team',
                'label' => 'Team size',
                'type' => 'select',
                'options' => ['Just me', '2–10', '11–50', 'More than 50'],
            ],
            [
                'name' => 'usage',
                'label' => 'Did you use AI?',
                'type' => 'select',
                'options' => ['Not yet', 'A few people use it on their own', 'Yes, across the team', 'Not sure'],
            ],
            [
                'name' => 'industry',
                'label' => 'Your Business Information',
                'type' => 'text',
                'placeholder' => 'e.g. dental office, retail',
            ],
            [
                'name' => 'tools',
                'label' => 'Tools you use now',
                'type' => 'chips',
                'hint' => 'Pick any',
                'options' => ['Google Workspace', 'Microsoft 365', 'QuickBooks or accounting', 'CRM', 'Online store', 'Booking system', 'Mostly spreadsheets'],
            ],
            [
                'name' => 'timeline',
                'label' => 'When would you like to start?',
                'type' => 'select',
                'options' => ['As soon as possible', 'Within 1–3 months', 'In 3+ months', 'Just exploring'],
            ],
        ],
        'details_prompt' => 'Tell us about a task that takes too long, or a question you have about AI. Please don\'t include passwords or customer data.',
        'qa' => [
            [
                'q' => 'How can AI help a small business?',
                'keywords' => ['help', 'small business', 'use ai', 'benefit', 'benefits', 'examples', 'what can ai', 'useful', 'ideas', 'why'],
                'a' => 'The best starting points are usually small, repetitive tasks: drafting emails and quotes, summarizing meetings and documents, answering common customer questions, sorting enquiries, and turning spreadsheets into reports. We look at how your team works and suggest the one or two uses most likely to be worth it.',
            ],
            [
                'q' => 'What does AI consulting include?',
                'keywords' => ['include', 'included', 'consulting', 'what do you do', 'service', 'offer', 'process', 'steps', 'audit', 'assessment', 'roadmap'],
                'a' => 'We start by learning how your business works and where time is lost. Then we recommend specific uses and tools, with the costs and risks of each. If you\'d like to go ahead, we can set up a small trial, connect it to the tools you use, train your team and support it afterwards. The scope is agreed with you in writing first.',
            ],
            [
                'q' => 'How much does it cost?',
                'keywords' => ['cost', 'price', 'pricing', 'how much', 'quote', 'estimate', 'budget', 'fee', 'charge', 'subscription', 'expensive', 'afford'],
                'a' => 'There are two parts. Our consulting work is quoted for your business once we know what you need, and you get a clear estimate before any work starts. AI tools are billed separately by their providers, usually per user or by usage. We include those running costs in our recommendation so there are no surprises.',
            ],
            [
                'q' => 'Do I need technical knowledge?',
                'keywords' => ['technical', 'technical knowledge', 'knowledge', 'beginner', 'non-technical', 'difficult', 'hard', 'complicated', 'skills', 'it team', 'never used'],
                'a' => 'No. We explain everything in plain English and pick tools your team can use day to day. You know your business best; we take care of the technical side.',
            ],
            [
                'q' => 'Is my business data safe with AI?',
                'keywords' => ['data', 'safe', 'secure', 'security', 'privacy', 'private', 'confidential', 'customer data', 'gdpr', 'hipaa', 'compliance', 'risk', 'leak'],
                'a' => 'It depends on the tool, the plan and its settings. Some AI tools may use what you type to improve their models unless you turn that off or use a business plan. We check each provider\'s data terms, set up accounts and access properly, and help you write simple rules for what staff should never paste in. If you handle regulated data, such as health records, tell us in the form so we can review that first.',
            ],
            [
                'q' => 'Can AI answer my customers?',
                'keywords' => ['chatbot', 'chat bot', 'website chatbot', 'customers', 'answer customers', 'customer service', 'customer support', 'enquiries', 'inquiries', 'reply', 'assistant'],
                'a' => 'Yes, for common questions such as opening hours, services and order steps. AI can give wrong answers, so we limit it to information you\'ve approved and hand anything sensitive or unclear to a person. Sometimes a simpler assistant with fixed answers, like this one, is the better choice, and we\'ll say so.',
            ],
            [
                'q' => 'Will it work with the tools we already use?',
                'keywords' => ['work with', 'integrate', 'integration', 'connect', 'existing tools', 'our tools', 'google workspace', 'microsoft 365', 'gmail', 'outlook', 'quickbooks', 'crm', 'excel', 'spreadsheet', 'copilot', 'gemini'],
                'a' => 'Often, yes. Google Workspace and Microsoft 365 both offer built-in AI features on some plans, and many other business tools can be connected. We check what you already pay for first, because you may not need a new tool at all.',
            ],
            [
                'q' => 'Which AI tool should we use?',
                'keywords' => ['which', 'best', 'choose', 'chatgpt', 'claude', 'gemini', 'copilot', 'compare', 'recommend', 'vs', 'better'],
                'a' => 'It depends on the task, the tools you already use, your budget and how sensitive your data is. AI products change quickly, so we compare the current options for your case instead of pushing one brand, and test the choice on your real work before you commit.',
            ],
            [
                'q' => 'Will AI replace my staff?',
                'keywords' => ['replace', 'staff', 'jobs', 'job', 'employees', 'layoff'],
                'a' => 'Our aim is to take repetitive work off your team, not to replace them. AI makes mistakes, so people still need to check its work and make the decisions. We help you decide which tasks to hand over and which to keep with a person.',
            ],
            [
                'q' => 'Can you train our team?',
                'keywords' => ['train', 'training', 'teach', 'learn', 'workshop', 'course', 'show us', 'onboard'],
                'a' => 'Yes. We can run practical sessions based on your team\'s own tasks: how to ask for good results, how to check answers, and what not to share. We can also write a short AI use policy for your staff.',
            ],
            [
                'q' => 'How long before we see results?',
                'keywords' => ['how long', 'results', 'time', 'timeline', 'weeks', 'when', 'fast', 'quickly', 'roi', 'worth it'],
                'a' => 'It depends on the task and the state of your data, so we don\'t promise a fixed figure. We suggest starting with one small trial, agreeing how to measure it (for example, hours saved each week), and only expanding if it proves useful.',
            ],
            [
                'q' => 'What do you need from me to start?',
                'keywords' => ['start', 'begin', 'get started', 'need from me', 'first step', 'requirements', 'prepare', 'next step'],
                'a' => 'Just the form on this page. It helps to list two or three tasks that take too long and the tools you use today. We reply within one business day and book a short call to go through them.',
            ],
        ],
        'diag_title' => 'Check an AI problem or idea',
        'diag_start' => 'what',
        'steps' => [
            'what' => [
                'q' => 'What best describes your situation?',
                'options' => [
                    ['label' => 'I don\'t know where AI would help', 'next' => 'where'],
                    ['label' => 'We use AI, but the answers are wrong or poor', 'next' => 'quality'],
                    ['label' => 'I\'m worried about what staff share with AI', 'next' => 'data'],
                    ['label' => 'We pay for AI tools nobody uses', 'result' => 'adoption'],
                    ['label' => 'An AI tool or automation stopped working', 'next' => 'broken'],
                    ['label' => 'Our AI costs are too high', 'result' => 'cost'],
                ],
            ],
            'where' => [
                'q' => 'Where does your team lose the most time?',
                'options' => [
                    ['label' => 'Emails, quotes and documents', 'result' => 'writing'],
                    ['label' => 'Answering the same customer questions', 'result' => 'customers'],
                    ['label' => 'Copying data between systems', 'result' => 'automation'],
                    ['label' => 'Reports and spreadsheets', 'result' => 'reports'],
                ],
            ],
            'quality' => [
                'q' => 'What kind of answers are wrong?',
                'options' => [
                    ['label' => 'Facts about our own business', 'result' => 'grounding'],
                    ['label' => 'It invents facts, figures or sources', 'result' => 'invented'],
                    ['label' => 'The writing is generic or off-brand', 'result' => 'prompts'],
                ],
            ],
            'data' => [
                'q' => 'Has sensitive information already been shared?',
                'help' => 'For example customer records, health or payment details, passwords or contracts.',
                'options' => [
                    ['label' => 'Yes, or I think so', 'result' => 'exposed'],
                    ['label' => 'No, but we have no rules yet', 'result' => 'policy'],
                ],
            ],
            'broken' => [
                'q' => 'What did you notice first?',
                'options' => [
                    ['label' => 'Sign-in, billing or limit messages', 'result' => 'access'],
                    ['label' => 'It runs, but the results changed', 'result' => 'changed'],
                    ['label' => 'It stopped passing data to another app', 'result' => 'integration'],
                ],
            ],
        ],
        'results' => [
            'writing' => [
                'level' => 'quick',
                'title' => 'Start with AI-assisted drafting',
                'finding' => 'Drafting and summarizing are among the easiest places to start, because a person reads the result before it goes out.',
                'try_now' => [
                    'Pick one document you write every week and try an AI draft of it.',
                    'Leave out customer names and private details while you test.',
                    'Always read and correct the draft before sending.',
                ],
                'we_do' => 'We\'ll find the best tool for your team, set up reusable templates in your style, and show everyone how to use them.',
            ],
            'customers' => [
                'level' => 'team',
                'title' => 'A customer assistant could help',
                'finding' => 'If most questions are repeats, an assistant that uses only approved answers can handle many of them and pass the rest to your team.',
                'try_now' => [
                    'Write down the ten questions customers ask most, with your best answers.',
                    'Add them to an FAQ page; it helps customers straight away.',
                ],
                'we_do' => 'We\'ll advise whether you need AI or simple fixed answers, then set it up with a clear hand-off to a person.',
            ],
            'automation' => [
                'level' => 'team',
                'title' => 'This may need automation more than AI',
                'finding' => 'Copying data between systems can often be solved by connecting them directly, which is usually cheaper and more predictable than AI.',
                'try_now' => [
                    'List each system involved and what gets copied.',
                    'Check whether the tools already offer a connection to each other.',
                ],
                'we_do' => 'We\'ll map the steps, recommend the simplest reliable fix, and add AI only where it\'s needed.',
            ],
            'reports' => [
                'level' => 'team',
                'title' => 'Your data is worth a closer look',
                'finding' => 'AI can help summarize and explain data, but it can also get calculations wrong. Clean data and checked formulas come first.',
                'try_now' => ['Choose the one report that takes the most time.', 'Note where its numbers come from and who uses it.'],
                'we_do' => 'We\'ll automate the report where possible, and use AI for the summary with the figures checked against the source.',
            ],
            'grounding' => [
                'level' => 'team',
                'title' => 'The AI doesn\'t know your business',
                'finding' => 'General AI tools don\'t know your prices, policies or products unless they are given that information, so they guess.',
                'try_now' => [
                    'Give the tool your approved text in the question and ask it to use only that.',
                    'Don\'t let it reply to customers without a check for now.',
                ],
                'we_do' => 'We\'ll connect it to your approved information, test it with real questions, and make it say when it doesn\'t know.',
            ],
            'invented' => [
                'level' => 'quick',
                'title' => 'AI tools can sound sure and still be wrong',
                'finding' => 'Invented facts and sources are a known limit of AI. Important details always need checking.',
                'try_now' => [
                    'Check every figure, name, quote and link against the original source.',
                    'Ask for sources, then open them to confirm they exist.',
                    'Don\'t rely on AI alone for legal, medical, tax or financial decisions.',
                ],
                'we_do' => 'We\'ll set up a simple review step and choose tools that show where their answers come from.',
            ],
            'prompts' => [
                'level' => 'quick',
                'title' => 'Better instructions will likely fix this',
                'finding' => 'Generic answers usually come from short, general requests.',
                'try_now' => ['Say who the text is for, the goal, the tone and the length.', 'Include one or two examples of your own writing.', 'Ask for changes instead of starting again.'],
                'we_do' => 'We can build a set of ready-to-use prompts in your brand\'s style and train your team.',
            ],
            'exposed' => [
                'level' => 'urgent',
                'title' => 'Find out what was shared, and where',
                'finding' => 'What happens next depends on the tool, the type of account and the data. Acting early limits the risk.',
                'try_now' => [
                    'Stop sharing sensitive data with the tool, and note what was shared, when and by whom.',
                    'Change any passwords or keys that were pasted in.',
                    'Check the tool\'s settings for chat history, data use and deletion.',
                    'If personal or regulated data is involved, ask your legal advisor whether you must notify anyone.',
                ],
                'we_do' => 'We\'ll review the accounts and settings, help you remove what can be removed, and put safer tools and rules in place.',
            ],
            'policy' => [
                'level' => 'quick',
                'title' => 'Set simple rules before use grows',
                'finding' => 'Staff often use AI on personal accounts without knowing what is safe to share. A short policy prevents most problems.',
                'try_now' => [
                    'Tell staff not to paste in passwords, customer records or contracts.',
                    'List the AI tools people already use.',
                    'Ask people to use company accounts, not personal ones.',
                ],
                'we_do' => 'We\'ll write a short AI use policy with you, set up business accounts and train the team.',
            ],
            'adoption' => [
                'level' => 'team',
                'title' => 'The tool may not fit how your team works',
                'finding' => 'Unused tools usually mean people weren\'t shown how it helps with their own tasks, or it was the wrong tool.',
                'try_now' => ['Check the admin page to see who uses it.', 'Ask two or three people what stopped them.', 'Pause unused licences before the next renewal.'],
                'we_do' => 'We\'ll review what you pay for, keep what\'s useful, and train the team on their real tasks.',
            ],
            'access' => [
                'level' => 'quick',
                'title' => 'Check the account and plan first',
                'finding' => 'Sudden stops with a sign-in, billing or limit message usually come from an expired card, a removed licence or a usage limit.',
                'try_now' => ['Check the billing page and the card on file.', 'Look at the usage limits for your plan.', 'Check the provider\'s status page for an outage.'],
                'we_do' => 'If it still won\'t work, we\'ll trace the cause and set up alerts so it doesn\'t stop without warning.',
            ],
            'changed' => [
                'level' => 'team',
                'title' => 'The AI model or your data may have changed',
                'finding' => 'Providers update their models, and results can change even when you changed nothing. Edited instructions or source files can do the same.',
                'try_now' => ['Save examples of good and bad results.', 'Check whether the instructions or source files were edited.', 'Have a person check the results until it\'s fixed.'],
                'we_do' => 'We\'ll compare the results, adjust the setup, and add regular tests so changes are caught early.',
            ],
            'integration' => [
                'level' => 'team',
                'title' => 'The connection between the apps has likely failed',
                'finding' => 'Connections often break when a password changes, access expires, or one of the apps is updated.',
                'try_now' => ['Reconnect the account in the automation tool\'s settings.', 'Look for an error message in its run history.', 'Note the last time it worked.'],
                'we_do' => 'We\'ll repair the connection, recover missed items where possible, and add alerts for future failures.',
            ],
            'cost' => [
                'level' => 'team',
                'title' => 'A cost review is the place to start',
                'finding' => 'High AI costs often come from overlapping subscriptions, unused licences, or using a more powerful model than the task needs.',
                'try_now' => ['List every AI subscription and who uses it.', 'Set a spending limit or alert if the provider offers one.'],
                'we_do' => 'We\'ll review your tools and usage and show you where you could save before anything is changed.',
            ],
        ],
    ],
    'general' => [
        'slugs' => [],
        'title_words' => [],
        'checker' => null,
        'fields' => [
            [
                'name' => 'need',
                'label' => 'What do you need?',
                'type' => 'select',
                'required' => true,
                'options' => ['Something new', 'Improve what I have', 'Fix a problem', 'Ongoing support', 'Not sure yet'],
            ],
            [
                'name' => 'timeline',
                'label' => 'When?',
                'type' => 'select',
                'options' => ['As soon as possible', 'Within 1–3 months', 'In 3+ months', 'Flexible'],
            ],
        ],
        'details_prompt' => 'Tell us about your project or problem.',
        'qa' => [
            [
                'q' => 'How much does it cost?',
                'keywords' => ['cost', 'price', 'pricing', 'how much', 'quote', 'estimate'],
                'a' => 'Each solution is custom, so pricing depends on scope. Fill in the onboarding form and we\'ll send a clear estimate within one business day.',
            ],
            [
                'q' => 'How do you work?',
                'keywords' => ['how', 'process', 'work', 'steps', 'start'],
                'a' => 'We work in four steps: we learn your goals, plan a custom solution with a clear scope and budget, build it while keeping you informed, and support it after launch.',
            ],
        ],
        'diag_title' => 'Describe a problem',
        'diag_start' => 'what',
        'steps' => [
            'what' => [
                'q' => 'How urgent is the problem?',
                'options' => [
                    ['label' => 'Work has stopped', 'result' => 'urgent'],
                    ['label' => 'It\'s slowing us down', 'result' => 'soon'],
                    ['label' => 'It can wait', 'result' => 'planned'],
                ],
            ],
        ],
        'results' => [
            'urgent' => [
                'level' => 'urgent',
                'title' => 'We\'ll treat this as urgent',
                'finding' => 'Send the form below with as much detail as you can, and we\'ll prioritize it.',
                'try_now' => ['Note any error messages and when the problem started.'],
                'we_do' => 'Our team will reply as soon as possible, within one business day.',
            ],
            'soon' => [
                'level' => 'team',
                'title' => 'Our team should take a look',
                'finding' => 'Send the form below with details and we\'ll suggest a fix.',
                'try_now' => ['Note when it happens and any error messages.'],
                'we_do' => 'We\'ll review it and reply within one business day.',
            ],
            'planned' => [
                'level' => 'quick',
                'title' => 'Let\'s plan it properly',
                'finding' => 'Send the form below and we\'ll schedule a short call.',
                'try_now' => [],
                'we_do' => 'We\'ll reply within one business day to plan next steps.',
            ],
        ],
    ],
];
