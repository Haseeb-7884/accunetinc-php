<?php

// The questions a new website starts with, by topic (App\Models\Faq::TOPICS). Managed in the admin
// area under FAQs. Values such as {single.price} or {email} are filled in by App\Support\Content.

return [
    'general' => [
        [
            'question' => 'Who is Accunet Inc.?',
            'answer' => 'Accunet Inc. is an internet consulting company in {city}, California, founded in {founded}. We build websites, set up Google Workspace, run cloud systems, set up Microsoft 365, advise small businesses on AI and fix computers remotely for businesses of every size.',
            'home' => true,
        ],
        [
            'question' => 'Where are you located, and do you work with clients outside California?',
            'answer' => 'Our office is at {address}. Most of our work is done remotely, so we help clients across the United States and abroad.',
        ],
        [
            'question' => 'Do you sell fixed packages?',
            'answer' => 'No. Every project is custom. We start by understanding your goals and budget, then recommend only what you need, so you don\'t pay for features you won\'t use.',
        ],
        [
            'question' => 'How do I check the status of my booking or ticket?',
            'answer' => 'Click Track request at the top of any page and enter your booking number from your confirmation. You\'ll see the current status and every note from our team.',
        ],
        [
            'question' => 'How can I pay for your services?',
            'answer' => 'We accept PayPal, and any major debit or credit card through PayPal\'s secure checkout, so you don\'t need a PayPal account. Remote support bookings can be paid right away for priority scheduling, or later once we confirm your time. Project work is paid once you approve the quote.',
        ],
        [
            'question' => 'How do I get a quote?',
            'answer' => 'Send us a message from the contact form or email us with a short description of what you need. We reply with questions or a quote, usually within one business day.',
            'home' => true,
        ],
        [
            'question' => 'How can I contact you?',
            'answer' => 'Email {email}, use the contact form on our home page, or open a ticket on the Help Desk.',
        ],
    ],
    'services' => [
        [
            'question' => 'What services do you offer?',
            'answer' => 'Website design and development, Google Workspace and Microsoft 365 setup and migration, cloud computing on AWS, Google Cloud and Azure, AI consulting for small businesses, and remote IT support.',
            'home' => true,
        ],
        [
            'question' => 'How long does a new website take?',
            'answer' => 'A typical business website takes 3 to 6 weeks from the first call to launch. Larger builds with custom features take longer. We agree on a timeline before we start.',
        ],
        [
            'question' => 'Can you move our email to Google Workspace without losing anything?',
            'answer' => 'Yes. We move email, contacts and calendars, set up your domain and users, and switch over at a quiet time so your team keeps working.',
        ],
        [
            'question' => 'Do you work with Microsoft 365 as well as Google Workspace?',
            'answer' => 'Yes. We set up, migrate and support both. If you\'re not sure which fits your team, our Google Workspace & Microsoft 365 page has a short onboarding form and an assistant that answers common questions.',
        ],
        [
            'question' => 'What does AI consulting for small businesses include?',
            'answer' => 'We look at how your team works, find the tasks where AI could save time, and recommend tools that fit your budget. If you\'d like to go ahead, we set them up, connect them to the systems you use and train your team. You get a clear estimate before any work starts.',
        ],
        [
            'question' => 'Is it safe to use AI with my business data?',
            'answer' => 'It depends on the tool, the plan and its settings. We check each provider\'s data terms, set up accounts and access properly, and help you write simple rules for what staff should never share, such as passwords and customer records.',
        ],
    ],
    'remote-support' => [
        [
            'question' => 'How does remote support work?',
            'answer' => 'Book a session online, download the small {support_app_name} support app, and read your session code to our technician. You watch everything on screen while we fix the problem.',
            'home' => true,
        ],
        [
            'question' => 'Is it safe to let you access my computer?',
            'answer' => 'Yes. Only you can start a session, you see everything we do, and you can disconnect at any time. We never store your files or passwords, and nothing stays open after the session ends.',
            'home' => true,
        ],
        [
            'question' => 'How much does remote support cost?',
            'answer' => '{single.name}: {single.price} {single.unit}. {care.name}: {care.price} {care.unit}. {extra.name}: {extra.price} {extra.unit}.',
        ],
        [
            'question' => 'What happens if the problem needs more time?',
            'answer' => 'We stop and ask you first. Extra time is {extra.price} {extra.unit}, and we only continue once you approve it.',
        ],
        [
            'question' => 'What problems can you fix remotely?',
            'answer' => 'Slow computers, viruses and pop-ups, error messages, email and Office problems, printer setup, software installs and updates. Hardware faults, like a broken screen, need a repair shop.',
        ],
    ],
    'deals' => [
        [
            'question' => 'Do I buy products from Accunet?',
            'answer' => 'No. When you click a deal, we send you to the vendor\'s own website and you buy from them. The vendor handles payment, delivery, returns and warranty.',
            'home' => true,
        ],
        [
            'question' => 'Do I pay more for buying through your link?',
            'answer' => 'No, the price is exactly the same. The vendor pays Accunet a small commission for the referral, which helps keep our advice free.',
        ],
        [
            'question' => 'How do you choose the products you list?',
            'answer' => 'We only list products from approved vendors, and every product is reviewed by our team before it goes live. We recommend what we would use for our own clients.',
        ],
        [
            'question' => 'Who do I contact about an order?',
            'answer' => 'Contact the vendor you bought from, since they handle the order. If you\'re stuck, open a Help Desk ticket and we\'ll help you reach them.',
        ],
    ],
    'vendors' => [
        [
            'question' => 'How do I become a vendor partner?',
            'answer' => 'Apply on our Partners page. We review every application, and once approved you get a vendor dashboard and a sign-in link by email.',
        ],
        [
            'question' => 'When do my products go live?',
            'answer' => 'Only after your vendor account is approved and our team reviews each product. Edited products go back for a quick review before they show again.',
        ],
        [
            'question' => 'How is commission calculated?',
            'answer' => 'You pay a percentage of each sale that comes from an Accunet link. The rate is agreed when you\'re approved and can differ per product. You only pay on real sales.',
        ],
        [
            'question' => 'How are sales tracked?',
            'answer' => 'Every click on your product gets a click ID that we pass to your site. Report the sale from your dashboard, or send it automatically with your private postback link.',
        ],
    ],
];
