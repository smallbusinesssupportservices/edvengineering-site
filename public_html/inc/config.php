<?php
/**
 * Site-wide content & settings. Edit the bracketed PLACEHOLDER values before launch.
 * Everything the templates render comes from here so there's one place to swap facts.
 */

return [
    // --- Firm identity -----------------------------------------------------
    'firm'        => 'EDV Engineering',           // short form: titles & prose
    'legal_name'  => 'EDV Engineering LLC',       // logo alt text & copyright line
    'tagline'     => 'Water & Wastewater Civil Engineering',
    'region'      => 'South Carolina Lowcountry',
    'founded'     => '[20XX]',          // PLACEHOLDER: founding year
    'years'       => '10+',             // PLACEHOLDER: years in business

    // Cache-buster for /assets/*. No build step here, so bump this by hand
    // whenever CSS or an asset changes — otherwise returning visitors get new
    // markup against a stale stylesheet.
    'asset_ver'   => '2026-08-04',

    // --- Logo -------------------------------------------------------------
    // Which mark to serve by default. Append ?logo=<key> to any URL to switch
    // for that visitor; it sticks in a cookie. See inc/logo.php.
    // 'w'/'h' are each file's true intrinsic size, so the browser reserves the
    // right box — the two marks have different aspect ratios.
    'logo'  => 'original',
    'logos' => [
        'original' => [
            'light' => '/assets/img/logo/edv-wordmark.png',
            'dark'  => '/assets/img/logo/edv-wordmark-white.png',
            'w' => 344, 'h' => 128,
        ],
        'offer' => [
            'light' => '/assets/img/logo/edv-offer.png',
            'dark'  => '/assets/img/logo/edv-offer-white.png',
            'w' => 304, 'h' => 178,
        ],
    ],

    // --- Contact (single biggest conversion fix — fill these in) -----------
    'phone'       => '(843) 000-0000',                  // PLACEHOLDER
    'phone_href'  => '+18430000000',                    // PLACEHOLDER (E.164)
    'email'       => 'evogt@edvengineering.com',
    'address'     => '[Street Address]',                // PLACEHOLDER
    'city_state'  => '[City], SC [ZIP]',                // PLACEHOLDER
    'hours'       => 'Mon–Fri, 8:00am – 5:00pm',

    // --- Credentials (the trust markers this industry buys on) -------------
    'pe_license'  => 'SC PE #[XXXXX]',                  // PLACEHOLDER
    'licensed_in' => 'South Carolina',                  // PLACEHOLDER: states
    'affiliations'=> ['ASCE', 'NSPE', 'ACEC'],          // confirm memberships

    // --- "By the numbers" stats band ---------------------------------------
    'stats' => [
        ['n' => '10+',  'label' => 'Years of practice'],
        ['n' => '[N]',  'label' => 'Projects delivered'],   // PLACEHOLDER
        ['n' => '[N]',  'label' => 'Communities served'],   // PLACEHOLDER
        ['n' => 'PE',   'label' => 'Licensed in SC'],
    ],

    // --- Services ----------------------------------------------------------
    'services' => [
        [
            'slug'  => 'permitting',
            'title' => 'Permitting',
            'lead'  => 'Local, state & federal agency approvals.',
            'scope' => [
                'SCDHEC water & wastewater permits',
                'USACE and local agency coordination',
                'De-risking the approval path before design starts',
            ],
        ],
        [
            'slug'  => 'design',
            'title' => 'Design',
            'lead'  => 'Water & wastewater systems, start to stamp.',
            'scope' => [
                'Water: pipelines, storage tanks, treatment plants',
                'Wastewater: pipelines, pump stations, treatment plants',
                'Hydraulic modeling and rigorous quality control',
            ],
        ],
        [
            'slug'  => 'construction',
            'title' => 'Construction Administration',
            'lead'  => 'From bidding through final inspection.',
            'scope' => [
                'Bidding support and contractor selection',
                'Construction administration',
                'On-site observation and inspection',
            ],
        ],
    ],

    // --- Featured projects (replace with REAL named projects + photos) -----
    'projects' => [
        [
            'name'      => '[Town] Wastewater Pump Station',     // PLACEHOLDER
            'location'  => '[County], SC',
            'type'      => 'Wastewater',
            'challenge' => 'An aging lift station serving [N] homes had reached end of life.',
            'result'    => 'Designed and permitted in [N] months, delivered under budget.',
        ],
        [
            'name'      => '[Utility] Water Treatment Plant Upgrade',
            'location'  => '[City], SC',
            'type'      => 'Water',
            'challenge' => 'Capacity could no longer meet peak demand for a growing service area.',
            'result'    => 'Expanded treatment capacity by [N]% with no service interruption.',
        ],
        [
            'name'      => '[Development] Water Main Extension',
            'location'  => '[Town], SC',
            'type'      => 'Water',
            'challenge' => 'A new development needed potable water infrastructure and DHEC approval.',
            'result'    => 'Permitted and delivered to connect [N] new lots.',
        ],
    ],

    // --- Owner / principal (PLACEHOLDER — confirm before launch) -----------
    'owner' => [
        'name'   => '[First Last], PE',
        'title'  => 'Founder & Principal Engineer',
        'bio'    => '[First] founded EDV Engineering to give Lowcountry communities, utilities, '
                  . 'and developers senior-level water and wastewater engineering without the '
                  . 'overhead of a large firm. Over 10+ years of practice, [he/she] has designed '
                  . 'and permitted water pipelines, storage tanks, pump stations, and treatment '
                  . 'plants across South Carolina — guiding projects from first concept through '
                  . 'agency approval and construction. A licensed Professional Engineer in '
                  . 'South Carolina, [First] holds a B.S. in Civil Engineering from [University] '
                  . 'and is a member of ASCE and NSPE. The focus is simple: infrastructure that '
                  . 'works on day one and keeps working for the community it serves.',
    ],

    // --- Testimonial (replace with a real client quote) --------------------
    'testimonial' => [
        'quote' => 'EDV guided our utility through a complex permitting process and delivered a '
                 . 'pump station that has run flawlessly. Responsive, senior-level attention the '
                 . 'whole way.',
        'cite'  => '[Name, Title — Utility/Municipality]',   // PLACEHOLDER
    ],
];
