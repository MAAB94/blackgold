<?php

/*
|--------------------------------------------------------------------------
| Black Gold Consultants: site content and contact details
|--------------------------------------------------------------------------
| Values marked "CONFIRM" must be checked with Black Gold before launch.
| Contact numbers can be overridden from .env without touching code.
*/

return [
    'name' => 'Black Gold Consultants',
    'tagline' => 'Oil & Gas and Construction Manpower, Training and ISO Consultancy',

    'contacts' => [
        'pakistan' => [
            'label' => 'Pakistan',
            'phone' => env('BG_PHONE_PK', '+92 300 8329158'),
            'whatsapp' => env('BG_WHATSAPP_PK', '923005609796'),
            'address' => 'Office Ground Floor, I-14/4, Street No. 77, Islamabad, Pakistan',
        ],
        'qatar' => [
            'label' => 'Qatar',
            'phone' => env('BG_PHONE_QA', '+974 5526 8294'),
            'whatsapp' => env('BG_WHATSAPP_QA', ''),  // CONFIRM: digits only, e.g. 974XXXXXXXX
            'address' => 'Al Shoumoukh Towers, Tower A, 6th Floor, Unit 4, C Ring Road, Doha, Qatar',
        ],
    ],

    // Where website form submissions (CVs, manpower requests) are emailed.
    'notify_email' => env('BG_NOTIFY_EMAIL', 'info@blackgoldconsultants.com'),

    // Bump this when the privacy notice changes; each consent record stores the version agreed to.
    'privacy_version' => '2026-12-25',

    'email' => env('BG_EMAIL', 'info@blackgoldconsultants.com'), // CONFIRM
    'hours' => 'Mon to Sat, 9:00 AM to 6:00 PM (PKT)',
    'licence' => env('BG_OEP_LICENCE', ''), // CONFIRM: OEP / Bureau of Emigration licence no.

    'whatsapp_message' => 'Hello Black Gold Consultants, I found you on your website and would like to know more.',

    'social' => [
        'linkedin' => env('BG_LINKEDIN', ''),
        'facebook' => env('BG_FACEBOOK', ''),
        'instagram' => env('BG_INSTAGRAM', ''),
        'youtube' => env('BG_YOUTUBE', ''),
    ],

    // Optional "service scope" checkboxes on the employer form.
    'service_scopes' => ['Manpower Recruitment', 'Training & ISO', 'Audits & Inspections', 'Third-Party Certifications', 'Equipment Inspection', 'Rig Hub'],

    'countries' => ['Qatar', 'Iraq', 'Libya', 'Pakistan', 'Saudi Arabia', 'UAE', 'Oman', 'Kuwait', 'Other'],

    // Home page hero slider. Images live in public/images/slider/.
    'slides' => [
        ['image' => 'slide-2-drilling.jpg', 'eyebrow' => 'Who we are · Drilling & Workover', 'title' => 'Oil &amp; gas manpower, training and <span class="gold">compliance partner</span>', 'text' => 'Derrickmen, floormen, drillers, toolpushers and mechanics for onshore and offshore rigs, backed by HSE training, audits and rig intelligence from one team.'],
        ['image' => 'slide-1-offshore.jpg', 'eyebrow' => 'Offshore', 'title' => 'Efficient <span class="gold">manpower solutions</span> for offshore clients worldwide', 'text' => 'Rig crews, marine and lifting personnel for offshore platforms and vessels, sourced and screened through our international talent corridors.'],
        ['image' => 'slide-3-production.jpg', 'eyebrow' => 'Production', 'title' => 'Recruitment for <span class="gold">production</span> operations', 'text' => 'Operators, technicians and HSE staff for production plants and refineries, from single specialists to full shift teams.'],
        ['image' => 'slide-5-construction.jpg', 'eyebrow' => 'Construction & Infrastructure', 'title' => 'Recruiting manpower for the <span class="gold">construction sector</span>', 'text' => 'Skilled and semi-skilled trades for building, bridge and infrastructure projects across the Middle East and our project corridors.'],
        ['image' => 'slide-6-training.jpg', 'eyebrow' => 'Training & Consultancy', 'title' => '<span class="gold">Training</span> and consultancy', 'text' => 'ASP / CSP exam preparation, practical HSE and technical courses, and ISO consultancy for safer, compliant teams.'],
        ['image' => 'slide-7-rig-hub.jpg', 'eyebrow' => 'Rig Hub', 'title' => 'Rig availability and <span class="gold">market intelligence</span>', 'text' => 'Track active and stacked rigs, list an idle rig or request a charter, with crews and contractor routing through one desk.', 'link' => ['route' => 'rig-hub', 'label' => 'Explore the Rig Hub']],
        ['image' => 'slide-8-audits.jpg', 'eyebrow' => 'Audits & Inspections', 'title' => 'Audits, inspections and <span class="gold">compliance assurance</span>', 'text' => 'Third-party certification support, HSE equipment inspection and ISO audits that get your site and rig ready for client acceptance.', 'link' => ['route' => 'services', 'hash' => '#equipment-inspection', 'label' => 'See audit & inspection services']],
    ],

    'industries' => [
        ['key' => 'offshore', 'title' => 'Offshore', 'text' => 'Rig crews, marine and lifting personnel for offshore platforms and vessels.', 'link' => 'offshore'],
        ['key' => 'drilling', 'title' => 'Drilling & Workover', 'text' => 'Derrickmen, floormen, drillers, toolpushers and mechanics for onshore and offshore rigs.', 'link' => 'drilling'],
        ['key' => 'production', 'title' => 'Production & Refinery', 'text' => 'Operators, technicians and HSE staff for production plants and refineries.', 'link' => 'production'],
        ['key' => 'construction', 'title' => 'Construction & Bridges', 'text' => 'Welders, fitters, riggers, supervisors and engineers for civil and bridge projects.', 'link' => 'construction'],
    ],

    'markets' => [
        ['country' => 'Qatar', 'code' => 'QA', 'text' => 'Office presence and active deployments across oil and gas projects.'],
        ['country' => 'Iraq', 'code' => 'IQ', 'text' => 'Core hands-on experience supplying drilling and production crews.'],
        ['country' => 'Libya', 'code' => 'LY', 'text' => 'Project-corridor coordination supplying technical and HSE manpower.'],
        ['country' => 'Pakistan', 'code' => 'PK', 'text' => 'Head office in Islamabad for sourcing, trade testing and training.'],
    ],

    // World map (Markets page + homepage). lon/lat place the pin; label = where its name sits (t, b, l, r).
    'presence' => [
        ['code' => 'QA', 'country' => 'Qatar', 'city' => 'Doha', 'type' => 'hq', 'role' => 'Head office', 'lon' => 51.53, 'lat' => 25.29, 'address' => 'Al Shoumoukh Towers, Tower A, 6th Floor, Unit 4, C Ring Road, Doha, Qatar', 'phones' => ['+974 5526 8294'], 'label' => 'b', 'continent' => 'Middle East',
            'text' => 'Our head office in Doha, coordinating clients and active deployments across oil and gas projects.',
            'supply' => ['Offshore crews', 'Drilling & workover', 'Production & refinery', 'HSE staff']],
        ['code' => 'PK', 'country' => 'Pakistan', 'city' => 'Islamabad', 'type' => 'office', 'role' => 'Recruitment & training hub', 'lon' => 72.95, 'lat' => 33.65, 'address' => 'Office Ground Floor, I-14/4, Street No. 77, Islamabad, Pakistan', 'phones' => ['+92 300 8329158'], 'label' => 'b', 'continent' => 'Asia',
            'text' => 'Our Islamabad office runs candidate sourcing, trade testing, documentation and HSE training.',
            'supply' => ['Candidate sourcing', 'Trade testing', 'Visa & documentation', 'ASP / CSP & HSE training']],
        ['code' => 'IT', 'country' => 'Italy', 'city' => null, 'type' => 'field', 'role' => 'Partner corridor', 'lon' => 12.5, 'lat' => 41.9, 'label' => 'r', 'continent' => 'Europe',
            'text' => 'Partner corridor supporting clients and projects across Europe and the Mediterranean.',
            'supply' => ['Client support', 'Partner liaison', 'Recruitment coordination']],
        ['code' => 'DE', 'country' => 'Germany', 'city' => null, 'type' => 'field', 'role' => 'Partner corridor', 'lon' => 9.52, 'lat' => 53.93, 'address' => 'WGFC+82J Itzehoe, Germany', 'phones' => ['+49 151 28425200'], 'label' => 't', 'continent' => 'Europe',
            'text' => 'Partner corridor supplying engineering and technical personnel to projects in Germany.',
            'supply' => ['Engineering staff', 'Technical manpower', 'HSE officers']],
        ['code' => 'BE', 'country' => 'Belgium', 'city' => null, 'type' => 'field', 'role' => 'Partner corridor', 'lon' => 4.37, 'lat' => 50.86, 'address' => 'Avenue de la Reine 39, 1030 Schaerbeek, Brussels, Belgium', 'phones' => ['+32 466 31 31 32'], 'label' => 'l', 'continent' => 'Europe',
            'text' => 'Partner corridor supplying technical and construction personnel to projects in Belgium.',
            'supply' => ['Technical manpower', 'Construction trades', 'HSE officers']],
        ['code' => 'ES', 'country' => 'Spain', 'city' => null, 'type' => 'field', 'role' => 'Partner corridor', 'lon' => -3.7, 'lat' => 40.4, 'address' => 'Calle de Lucano 45, 3B, 28022 Madrid, Spain', 'phones' => [], 'label' => 'l', 'continent' => 'Europe',
            'text' => 'Partner corridor supplying technical and maintenance personnel to projects in Spain.',
            'supply' => ['Technical manpower', 'Construction trades', 'Maintenance technicians']],
        ['code' => 'AE', 'country' => 'UAE', 'city' => null, 'type' => 'field', 'role' => 'Partner corridor', 'lon' => 55.27, 'lat' => 25.2, 'label' => 'r', 'continent' => 'Middle East',
            'text' => 'Partner corridor supplying oil, gas and construction personnel to projects in the United Arab Emirates.',
            'supply' => ['Offshore crews', 'Construction trades', 'HSE officers']],
        ['code' => 'IQ', 'country' => 'Iraq', 'city' => null, 'type' => 'field', 'role' => 'Core operations', 'lon' => 44.4, 'lat' => 33.3, 'label' => 't', 'continent' => 'Middle East',
            'text' => 'Core hands-on experience supplying drilling and production crews.',
            'supply' => ['Drilling crews', 'Production operators', 'Maintenance technicians']],
        ['code' => 'LY', 'country' => 'Libya', 'city' => null, 'type' => 'field', 'role' => 'Project corridor', 'lon' => 13.2, 'lat' => 32.9, 'label' => 'b', 'continent' => 'Africa',
            'text' => 'Project-corridor coordination supplying technical and HSE manpower.',
            'supply' => ['Technical manpower', 'HSE officers', 'Construction trades']],
        ['code' => 'EG', 'country' => 'Egypt', 'city' => null, 'type' => 'field', 'role' => 'Partner corridor', 'lon' => 31.2, 'lat' => 30.0, 'address' => '1 Ferdous St., Haram, Giza, Cairo, Egypt', 'phones' => ['+20 111 694 4438', '+20 151 584 6470'], 'label' => 't', 'continent' => 'Africa',
            'text' => 'Partner corridor supplying drilling, production and HSE personnel to projects in Egypt.',
            'supply' => ['Drilling crews', 'Production operators', 'HSE officers']],
        ['code' => 'SD', 'country' => 'Sudan', 'city' => null, 'type' => 'field', 'role' => 'Partner corridor', 'lon' => 32.56, 'lat' => 15.5, 'address' => 'Building 107, Trade Centre, Gabra District, Khartoum, Sudan', 'phones' => ['+249 912 122 607', '+249 912 351 281'], 'label' => 'b', 'continent' => 'Africa',
            'text' => 'Partner corridor supplying oil and gas personnel to projects in Sudan.',
            'supply' => ['Drilling crews', 'Technical manpower', 'HSE officers']],
        ['code' => 'US', 'country' => 'USA', 'city' => null, 'type' => 'field', 'role' => 'Partner corridor', 'lon' => -83.0, 'lat' => 39.98, 'address' => '353 E 13th Ave, Apt 1B, Columbus, OH 43201, USA', 'phones' => ['+1 614 406 8246'], 'label' => 'b', 'continent' => 'North America',
            'text' => 'Partner corridor supplying skilled oil and gas personnel to projects in the United States.',
            'supply' => ['Rig crews', 'Technical manpower', 'HSE officers']],
        ['code' => 'SA', 'country' => 'Saudi Arabia', 'city' => null, 'type' => 'partner', 'role' => 'Alliance partner', 'lon' => 46.68, 'lat' => 24.71, 'label' => 'l', 'continent' => 'Middle East',
            'text' => 'Alliance partner supporting our clients and projects across the Kingdom of Saudi Arabia.',
            'supply' => ['Local project support', 'Manpower deployment', 'HSE support']],
        ['code' => 'CA', 'country' => 'Canada', 'city' => null, 'type' => 'partner', 'role' => 'Alliance partner', 'lon' => -97, 'lat' => 53, 'label' => 't', 'continent' => 'North America',
            'text' => 'Home of New HSE Horizon, our alliance partner for process safety and HSE systems.',
            'supply' => ['Process safety', 'HSE systems', 'Training & certification']],
    ],

    'faqs' => [
        ['q' => 'Does Black Gold charge candidates any fee to apply?', 'a' => 'No. Applying through our website is free, and we never charge candidates recruitment or placement fees. Never pay anyone who claims to represent Black Gold without contacting our official office first.'],
        ['q' => 'Which countries do you recruit for?', 'a' => 'Our core hands-on experience covers Qatar, Iraq and Pakistan, alongside project-corridor coordination in markets such as Libya. For Europe and wider regional corridors, support is coordinated through partner-enabled channels, subject to local licensing, compliance and client requirements.'],
        ['q' => 'How quickly can you mobilise a crew?', 'a' => 'Timelines depend on the scope, headcount and trades, plus trade testing, medicals, visas and local compliance steps. Share your requirement and we will send a mobilisation plan with realistic dates.'],
        ['q' => 'How do I apply for a job?', 'a' => 'Open the "I\'m a candidate" tab and submit your CV with your trade, or click Apply Now on any listed job. Our team contacts shortlisted candidates.'],
        ['q' => 'Do you provide safety training?', 'a' => 'Yes. We run ASP and CSP exam preparation aligned to the BCSP blueprints, plus practical HSE courses that prepare crews for site. Final certifications are issued by the relevant awarding bodies.'],
        ['q' => 'Can you help us with ISO certification?', 'a' => 'Yes. We support ISO 9001, 14001 and 45001 implementation, readiness reviews, gap analysis and internal audits. The certificate itself is issued by an accredited certification body, and we prepare you for that audit.'],
        ['q' => 'Do you support rig intelligence, third-party certifications and equipment inspections?', 'a' => 'Yes. Our Rig Hub tracks rig availability and connects rig owners with operators. We also coordinate third-party certification and HSE equipment inspection with approved bodies and partners, within the agreed project scope.'],
    ],
];
