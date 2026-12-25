<?php

// The articles a new website starts with. Managed in the admin area under Insights.
// App\Models\Article explains how the text is written.

return [
    [
        'slug' => 'speed-up-a-slow-computer',
        'title' => '7 quick fixes for a slow computer',
        'excerpt' => 'Before you replace your PC, try these safe fixes that solve most slowdowns in under 30 minutes.',
        'category' => 'Troubleshooting',
        'published_on' => '2026-12-08',
        'read_mins' => 4,
        'body' => <<<'TEXT'
            A computer that used to feel fast rarely slows down because the hardware has worn out. Most of the time it is software piling up in the background. Work through these steps in order and test after each one.

            ## 1. Restart properly

            Shutting the lid or using sleep does not clear memory. Do a full restart, especially if the computer has not been restarted in days. It also finishes pending updates.

            ## 2. Check what is using resources

            On Windows press Ctrl + Shift + Esc to open Task Manager; on a Mac open Activity Monitor. Sort by CPU and Memory. A single app at the top of the list is usually the culprit.

            ## 3. Trim startup apps

            Many programs quietly launch at startup. In Task Manager's Startup tab (or System Settings > General > Login Items on a Mac), disable anything you do not need straight away.

            ## 4. Free up disk space

            Computers slow down noticeably when the main drive is more than about 90% full. Empty the recycle bin, clear your Downloads folder and run Disk Cleanup or Storage Management.

            ## 5. Install updates

            Operating system and driver updates often include performance and security fixes. Run Windows Update or Software Update and restart when asked.

            ## 6. Scan for malware

            Unexpected pop-ups, a browser homepage that changed by itself or a fan that runs constantly can all point to malware. Run a full scan with your security software.

            ## 7. Tame your browser

            Dozens of open tabs and old extensions use a surprising amount of memory. Close tabs you do not need and remove extensions you do not recognise.

            > Still slow after all seven steps? Book a remote session and one of our technicians can look at it with you, usually without you leaving your desk.
            TEXT,
    ],
    [
        'slug' => 'spot-a-phishing-email',
        'title' => 'How to spot a phishing email in 30 seconds',
        'excerpt' => 'Phishing is still the most common way businesses get hacked. These five checks catch nearly every fake.',
        'category' => 'Security',
        'published_on' => '2026-12-03',
        'read_mins' => 3,
        'body' => <<<'TEXT'
            Phishing emails pretend to come from someone you trust, such as your bank, a supplier or even your own boss, to trick you into clicking a link or sharing a password. Use these checks before you click anything.

            ## The five-point check

            - Look at the real sender address, not just the display name. A message from "Microsoft" sent from a random domain is fake.
            - Hover over links before clicking. If the address shown does not match the company, do not click.
            - Be suspicious of urgency: "your account will be closed today" is a classic pressure tactic.
            - Never enter a password on a page you reached from an email. Go to the website directly instead.
            - Unexpected attachments, invoices or shared files deserve a quick call to the sender to confirm.

            ## What to do if you clicked

            Do not panic and do not hide it. Change the password of the affected account straight away, turn on two-step verification and let your IT support know so they can check for anything suspicious.

            > Accunet can set up email filtering, two-step verification and short staff training to cut phishing risk across your whole team.
            TEXT,
    ],
    [
        'slug' => 'move-business-email-to-google-workspace',
        'title' => 'Moving your business email to Google Workspace: a checklist',
        'excerpt' => 'Planning a switch from another email provider? Follow this checklist for a smooth move with no lost mail.',
        'category' => 'Google Workspace',
        'published_on' => '2026-11-26',
        'read_mins' => 5,
        'body' => <<<'TEXT'
            Google Workspace gives your team professional Gmail on your own domain, plus Drive, Docs, Meet and Calendar. A well-planned migration takes days, not weeks, and your team keeps every old message.

            ## Before the move

            - List every mailbox, shared inbox and email alias you use today.
            - Confirm who manages your domain's DNS settings, because you will need to update them.
            - Choose the right Workspace plan for storage and features.
            - Tell your team the migration date and what will change for them.

            ## During the move

            - Verify your domain in the Google Admin console.
            - Create user accounts and groups to match your old setup.
            - Copy existing email, contacts and calendars with Google's migration tools.
            - Switch your MX records so new mail arrives in Gmail.

            ## After the move

            Run a final sync to catch any mail that arrived during the switch, set up SPF, DKIM and DMARC records so your messages do not land in spam, and help everyone set up Gmail on their phones.

            > We handle Google Workspace migrations end to end, including DNS, data transfer and user support afterwards.
            TEXT,
    ],
    [
        'slug' => 'google-workspace-or-microsoft-365',
        'title' => 'Google Workspace or Microsoft 365: which fits your business?',
        'excerpt' => 'Both give you professional email, files and meetings. The right choice depends on how your team already works.',
        'category' => 'Microsoft 365',
        'published_on' => '2026-11-18',
        'read_mins' => 4,
        'body' => <<<'TEXT'
            Google Workspace and Microsoft 365 both give a business professional email on its own domain, shared calendars, cloud file storage, video meetings and strong security. Neither is simply better. The best choice is the one that fits how your team works today.

            ## Google Workspace tends to suit teams that

            - Work mostly in the web browser, on any computer.
            - Edit documents together in real time, often at the same moment.
            - Want a simple admin console and fewer settings to manage.
            - Already use Gmail or Google Drive personally.

            ## Microsoft 365 tends to suit teams that

            - Rely on desktop Word, Excel and Outlook, including complex spreadsheets and macros.
            - Use Windows computers that they want to manage centrally.
            - Exchange many Office files with clients and suppliers.
            - Already chat and meet in Microsoft Teams.

            ## Questions to ask before you choose

            - Which apps does your team open first thing every morning?
            - Do any of your business tools only work with one of the two?
            - How much email and how many files would need to move?
            - Who will manage users, passwords and devices day to day?

            Switching later is possible, but it takes planning, so it is worth choosing carefully. Licences are billed per user, per month by Google or Microsoft, and both offer several plan levels.

            > Not sure which one fits? Our Google Workspace & Microsoft 365 page has a short onboarding form and an assistant that answers common questions, and we'll recommend the right platform for your team.
            TEXT,
    ],
];
