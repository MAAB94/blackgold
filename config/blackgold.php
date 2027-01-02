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
            'phone' => env('BG_PHONE_PK', '+92 300 832 9158'),
            'whatsapp' => env('BG_WHATSAPP_PK', '923005609796'),
            'address' => 'Ground Floor, Street No. 77, Sector I-14/4, Islamabad, Pakistan',
        ],
        'qatar' => [
            'label' => 'Qatar',
            'phone' => env('BG_PHONE_QA', '+974 5526 8294'),
            'whatsapp' => env('BG_WHATSAPP_QA', ''),  // CONFIRM: digits only, e.g. 974XXXXXXXX
            'address' => 'Al Mannai Building, First Floor, Office No. 5, Old Airport Road, next to Al Matar Center, Doha, Qatar, P.O. Box 80486',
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

    'countries' => ['Qatar', 'Pakistan', 'Iraq', 'Libya', 'Saudi Arabia', 'UAE', 'Oman', 'Kuwait', 'Italy', 'Germany', 'Belgium', 'Spain', 'Türkiye', 'Egypt', 'Sudan', 'Kazakhstan', 'USA', 'Canada', 'Other'],

    // Employer form "Industry" dropdown: mirrors the 6 service cards on the home page.
    'form_industries' => ['Manpower Recruitment', 'Training', 'Consultancy', 'Audit & ISO', 'Third-Party Certifications', 'HSE Equipment Inspection'],

    // Home page hero slider. Images live in public/images/slider/.
    'slides' => [
        ['image' => 'slide-2-drilling.jpg', 'eyebrow' => 'Who we are · Drilling & Workover', 'title' => 'Oil &amp; gas manpower, training and <span class="gold">compliance partner</span>', 'text' => 'Derrickmen, floormen, drillers, toolpushers, and mechanics for onshore and offshore rigs, backed by HSE training, audits, and rig intelligence from one team.'],
        ['image' => 'slide-1-offshore.jpg', 'eyebrow' => 'Offshore', 'title' => 'Efficient <span class="gold">manpower solutions</span> for offshore clients worldwide', 'text' => 'Rig crews, marine, and lifting personnel for offshore platforms and vessels, sourced and screened through our international talent networks.'],
        ['image' => 'slide-3-production.jpg', 'eyebrow' => 'Production', 'title' => 'Recruitment for <span class="gold">production</span> operations', 'text' => 'Operators, technicians, and HSE staff for production plants and refineries, from single specialists to full shift teams.'],
        ['image' => 'slide-5-construction.jpg', 'eyebrow' => 'Construction & Infrastructure', 'title' => 'Recruiting manpower for the <span class="gold">construction sector</span>', 'text' => 'Skilled and semi-skilled trades for building, bridge, and infrastructure projects across the Middle East and our project delivery networks.'],
        ['image' => 'slide-6-training.jpg', 'eyebrow' => 'Training & Consultancy', 'title' => '<span class="gold">Training</span> and consultancy', 'text' => 'ASP / CSP / PMP exam preparation, practical HSE, technical courses, and ISO consultancy for safer, compliant teams.'],
        ['image' => 'slide-7-rig-hub.jpg', 'eyebrow' => 'Rig Hub', 'title' => 'Rig availability and <span class="gold">market intelligence</span>', 'text' => 'Track active and stacked rigs, list an idle rig, or request a charter, with crew and contractor support coordinated through one desk.', 'actions' => 'rig'],
        ['image' => 'slide-8-audits.jpg', 'eyebrow' => 'Audits & Inspections', 'title' => 'Audits, inspections and <span class="gold">compliance assurance</span>', 'text' => 'Third-party certification support, HSE equipment inspection, and ISO audits that get your site and rig ready for client acceptance.', 'link' => ['route' => 'services', 'hash' => '#equipment-inspection', 'label' => 'See audit & inspection services']],
    ],

    'industries' => [
        ['key' => 'offshore', 'title' => 'Offshore', 'text' => 'Rig crews, marine, and lifting personnel for offshore platforms and vessels.', 'link' => 'offshore'],
        ['key' => 'drilling', 'title' => 'Drilling & Workover', 'text' => 'Derrickmen, floormen, drillers, toolpushers, and mechanics for onshore and offshore rigs.', 'link' => 'drilling'],
        ['key' => 'production', 'title' => 'Production & Refinery', 'text' => 'Operators, technicians, and HSE staff for production plants and refineries.', 'link' => 'production'],
        ['key' => 'construction', 'title' => 'Construction & Bridges', 'text' => 'Welders, fitters, riggers, supervisors, and engineers for civil and bridge projects.', 'link' => 'construction'],
    ],

    'markets' => [
        ['country' => 'Qatar', 'code' => 'QA', 'text' => 'Office presence and active deployments across oil and gas projects.'],
        ['country' => 'Iraq', 'code' => 'IQ', 'text' => 'Active field presence supplying drilling and production crews.'],
        ['country' => 'Libya', 'code' => 'LY', 'text' => 'Proven project delivery supplying technical and HSE manpower.'],
        ['country' => 'Pakistan', 'code' => 'PK', 'text' => 'Head office in Islamabad for sourcing, trade testing and training.'],
    ],

    // World map (Markets page + homepage). lon/lat place the pin; label = where its name sits (t, b, l, r).
    // type: hq, office, core (field presence / project delivery), field (industry associates), partner (alliance).
    'presence' => [
        ['code' => 'QA', 'country' => 'Qatar', 'city' => 'Doha', 'type' => 'hq', 'role' => 'Head office', 'lon' => 51.53, 'lat' => 25.29, 'label' => 'b', 'continent' => 'Middle East', 'address' => 'Al Mannai Building, First Floor, Office No. 5, Old Airport Road, next to Al Matar Center, Doha, Qatar, P.O. Box 80486', 'phones' => ['+974 5526 8294'], 'email' => true, 'cta' => 'qa',
            'text' => 'Our global head office in Doha, coordinating client requirements, workforce mobilisation, and active deployments across oil, gas, and construction projects.',
            'supply' => ['Offshore crews', 'Drilling & workover', 'Production & refinery', 'HSE staff', 'Technical sourcing', 'ISO & third-party audit']],
        ['code' => 'PK', 'country' => 'Pakistan', 'city' => 'Islamabad', 'type' => 'office', 'role' => 'Office & training hub', 'lon' => 72.95, 'lat' => 33.65, 'label' => 'b', 'continent' => 'Asia', 'address' => 'Ground Floor, Street No. 77, Sector I-14/4, Islamabad, Pakistan', 'phones' => ['+92 300 832 9158'], 'email' => true, 'cta' => 'pk',
            'text' => 'Our Islamabad office manages candidate sourcing, trade testing, mobilisation documentation, and HSE & ISO training.',
            'supply' => ['Candidate sourcing', 'Trade testing', 'Visa & mobilisation', 'HSE & ISO training', 'ASP / CSP / PMP prep', 'Technical screening']],
        ['code' => 'IT', 'country' => 'Italy', 'city' => null, 'type' => 'field', 'role' => 'Industry associates', 'lon' => 12.5, 'lat' => 41.9, 'label' => 'r', 'continent' => 'Europe', 'phones' => ['+39 393 001 7176'], 'coverage' => 'Italy & Mediterranean projects',
            'text' => 'Supported by trusted industry associates to coordinate client liaison, technical sourcing, and project manpower across Italy, Europe, and the Mediterranean, managed through our Doha head office.',
            'supply' => ['Client liaison', 'Partner coordination', 'Technical manpower', 'Offshore & energy', 'Industrial workers', 'Mobilisation support']],
        ['code' => 'DE', 'country' => 'Germany', 'city' => null, 'type' => 'field', 'role' => 'Industry associates', 'lon' => 9.52, 'lat' => 53.93, 'label' => 't', 'continent' => 'Europe', 'coverage' => 'Germany & Northern Europe projects',
            'text' => 'Supported by trusted industry associates to coordinate engineering, technical, and HSE personnel for energy and industrial projects in Germany, managed through our Doha head office.',
            'supply' => ['Engineering staff', 'Technical manpower', 'HSE officers', 'QA/QC specialists', 'Commissioning support', 'Mobilisation support']],
        ['code' => 'BE', 'country' => 'Belgium', 'city' => null, 'type' => 'field', 'role' => 'Industry associates', 'lon' => 4.37, 'lat' => 50.86, 'label' => 'l', 'continent' => 'Europe',
            'text' => 'Supported by trusted industry associates to coordinate technical, construction, and HSE personnel for industrial and energy projects in Belgium, managed through our Doha head office.',
            'supply' => ['Technical manpower', 'Construction trades', 'Skilled workers', 'QA/QC specialists', 'Maintenance technicians', 'Mobilisation support']],
        ['code' => 'ES', 'country' => 'Spain', 'city' => null, 'type' => 'field', 'role' => 'Industry associates', 'lon' => -3.7, 'lat' => 40.4, 'label' => 'l', 'continent' => 'Europe',
            'text' => 'Supported by trusted industry associates to coordinate technical, construction, and maintenance personnel for energy and industrial projects in Spain, managed through our Doha head office.',
            'supply' => ['Technical manpower', 'Construction trades', 'Maintenance technicians', 'Industrial workers', 'Shutdown & turnaround', 'Mobilisation support']],
        ['code' => 'TR', 'country' => 'Türkiye', 'city' => null, 'type' => 'field', 'role' => 'Industry associates', 'lon' => 32.85, 'lat' => 39.93, 'label' => 't', 'continent' => 'Europe & Middle East',
            'text' => 'Supported by trusted industry associates to coordinate drilling, pipeline, and technical personnel for onshore and offshore energy projects in Türkiye, managed through our Doha head office.',
            'supply' => ['Drilling crews', 'Offshore & onshore', 'Pipeline & industrial', 'Rig maintenance', 'Mud logging crews', 'Mobilisation support']],
        ['code' => 'AE', 'country' => 'UAE', 'city' => null, 'type' => 'partner', 'role' => 'Alliance partner', 'lon' => 55.27, 'lat' => 25.2, 'label' => 'r', 'continent' => 'Middle East',
            'text' => 'Supported by our strategic alliance partner to deliver oil, gas, construction, and HSE personnel for projects in the United Arab Emirates, coordinated through our Doha head office.',
            'supply' => ['Offshore crews', 'Construction trades', 'Third-party audit', 'Onshore & drilling', 'Process-safety support', 'Mobilisation support']],
        ['code' => 'IQ', 'country' => 'Iraq', 'city' => null, 'type' => 'core', 'role' => 'Field presence', 'lon' => 44.4, 'lat' => 33.3, 'label' => 't', 'continent' => 'Middle East',
            'text' => 'Active field presence with hands-on experience supplying drilling, production, maintenance, and HSE crews for oil and gas projects in Iraq, coordinated through our Doha head office.',
            'supply' => ['Drilling crews', 'Production operators', 'Maintenance technicians', 'HSE officers', 'Workover & rig crews', 'Mobilisation support']],
        ['code' => 'LY', 'country' => 'Libya', 'city' => null, 'type' => 'core', 'role' => 'Project delivery', 'lon' => 13.2, 'lat' => 32.9, 'label' => 'b', 'continent' => 'Africa',
            'text' => 'Proven track record supplying technical, construction, and HSE manpower for oil, gas, and industrial projects in Libya, coordinated through our Doha head office.',
            'supply' => ['Technical manpower', 'HSE officers', 'Construction trades', 'Drilling & field support', 'Maintenance technicians', 'Mobilisation support']],
        ['code' => 'EG', 'country' => 'Egypt', 'city' => null, 'type' => 'field', 'role' => 'Industry associates', 'lon' => 31.2, 'lat' => 30.0, 'label' => 'b', 'continent' => 'Africa',
            'text' => 'Supported by trusted industry associates to coordinate drilling, production, and drilling engineering personnel for oil and gas projects in Egypt, managed through our Doha head office.',
            'supply' => ['Drilling crews', 'Production operators', 'Drilling engineers', 'Maintenance technicians', 'Offshore & onshore support', 'Mobilisation support']],
        ['code' => 'SD', 'country' => 'Sudan', 'city' => null, 'type' => 'field', 'role' => 'Industry associates', 'lon' => 32.56, 'lat' => 15.5, 'label' => 'b', 'continent' => 'Africa',
            'text' => 'Supported by trusted industry associates to coordinate drilling, field maintenance, and technical personnel for onshore oil and gas projects in Sudan, managed through our Doha head office.',
            'supply' => ['Drilling crews', 'Technical manpower', 'Rig maintenance', 'Field technicians', 'Pipeline & civil crews', 'Workover support']],
        ['code' => 'KZ', 'country' => 'Kazakhstan', 'city' => null, 'type' => 'field', 'role' => 'Industry associates', 'lon' => 71.43, 'lat' => 51.13, 'label' => 't', 'continent' => 'Central Asia',
            'text' => 'Supported by trusted industry associates to coordinate drilling, production, and technical personnel for onshore oil, gas, and pipeline projects in Kazakhstan, managed through our Doha head office.',
            'supply' => ['Drilling crews', 'Production operators', 'Pipeline & field crews', 'Rig maintenance', 'Technical manpower', 'Mobilisation support']],
        ['code' => 'US', 'country' => 'USA', 'city' => null, 'type' => 'field', 'role' => 'Industry associates', 'lon' => -83.0, 'lat' => 39.98, 'label' => 'b', 'continent' => 'North America',
            'text' => 'Supported by trusted industry associates to coordinate skilled rig crews, technical specialists, and field support personnel for oil and gas projects in the United States, managed through our Doha head office.',
            'supply' => ['Rig crews', 'Technical manpower', 'Wellsite specialists', 'Completions & workover', 'Mechanical & electrical', 'Pipeline & field support']],
        ['code' => 'SA', 'country' => 'Saudi Arabia', 'city' => null, 'type' => 'partner', 'role' => 'Alliance partner', 'lon' => 46.68, 'lat' => 24.71, 'label' => 'l', 'continent' => 'Middle East',
            'text' => 'Supported by our strategic alliance partner for oil, gas, and industrial projects across the Kingdom of Saudi Arabia, coordinated through our Doha head office.',
            'supply' => ['Local project support', 'Manpower deployment', 'Shutdown & turnaround', 'Onshore & drilling crews', 'Industrial & plant support', 'QA/QC inspection']],
        ['code' => 'CA', 'country' => 'Canada', 'city' => null, 'type' => 'partner', 'role' => 'Alliance partner', 'lon' => -97, 'lat' => 53, 'label' => 't', 'continent' => 'North America',
            'text' => 'Home of New HSE Horizon, our strategic alliance partner for process safety, HSE systems, and technical training, supporting energy and industrial clients worldwide.',
            'supply' => ['Process safety', 'HSE systems', 'Training & certification', 'PSM & risk management', 'Safety audits & advisory', 'Technical consultancy']],
    ],

    'faqs' => [
        ['q' => 'Does Black Gold charge candidates any fee to apply?', 'a' => 'No. Applying through our website is free, and we never charge candidates recruitment or placement fees. Never pay anyone who claims to represent Black Gold without contacting our official office first.'],
        ['q' => 'Which countries do you recruit for?', 'a' => 'Our core hands-on experience covers Qatar, Iraq, and Pakistan, alongside proven project delivery in markets such as Libya. For Europe, Africa, Kazakhstan, and the USA, support is coordinated through trusted industry associates and regional sourcing networks, subject to local licensing, compliance, and client requirements.'],
        ['q' => 'How quickly can you mobilise a crew?', 'a' => 'Timelines depend on the scope, headcount, and trades, plus trade testing, medicals, visas, and local compliance steps. Share your requirement, and we will send a mobilisation plan with realistic dates.'],
        ['q' => 'How do I apply for a job?', 'a' => 'Open the "I\'m a candidate" tab and submit your CV with your trade, or click Apply Now on any listed job. Our team contacts shortlisted candidates.'],
        ['q' => 'Do you provide safety training?', 'a' => 'Yes. We run ASP, CSP, and PMP® exam preparation, plus practical HSE courses that prepare crews for site. Final certifications are issued by the relevant awarding bodies.'],
        ['q' => 'Can you help us with ISO certification?', 'a' => 'Yes. We support ISO 9001, 14001, and 45001 implementation, readiness reviews, gap analysis, and internal audits. The certificate itself is issued by an accredited certification body, and we prepare you for that audit.'],
        ['q' => 'Do you support rig intelligence, third-party certifications, and equipment inspections?', 'a' => 'Yes. Our Rig Hub tracks rig availability and connects rig owners with operators. We also coordinate third-party certification and HSE equipment inspection with approved bodies and partners, within the agreed project scope.'],
    ],
];
