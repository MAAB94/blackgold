<?php

/*
| Rig Intelligence & Availability Hub (/rig-hub)
|
| Everything on the page comes from this file, so the desk can update it without touching the design.
|
| LEAD PROTECTION: never put a contractor's name, website, phone or email in this file. Listings are
| shown only by their Black Gold reference (BG-<country>-<number>), and every inquiry goes through the forms.
*/

return [

    // Date shown as "Last updated" on the page. Change it whenever you update the figures below.
    'updated' => '2026-12-27',

    // Estimated crew = active rigs x this number. It is an average for one rig across both rotations
    // (drill crew, rig management, maintenance and camp). Change it if your own average differs.
    'crew_per_rig' => 40,

    // Headline benchmark for the summary strip (public, dated source).
    'benchmark' => [
        'label' => 'Middle East oil rigs active',
        'value' => 336,
        'source' => 'Baker Hughes international rig count',
        'period' => 'Nov 2026',
    ],

    /*
    | Country table. Leave a figure as null until it is verified: the page shows "Pending" for it.
    | active: reference count of active rigs, with the source and month in active_source.
    | contractors: number of drilling contractors active in the country (your desk's own count).
    | Idle / stacked counts are worked out from the verified listings below.
    */
    'countries' => [
        ['code' => 'IQ', 'name' => 'Iraq', 'active' => 24, 'active_source' => 'Baker Hughes, Oct 2026', 'contractors' => null],
        ['code' => 'KW', 'name' => 'Kuwait', 'active' => null, 'active_source' => null, 'contractors' => null],
        ['code' => 'SA', 'name' => 'Saudi Arabia', 'active' => null, 'active_source' => null, 'contractors' => null],
        ['code' => 'AE', 'name' => 'UAE', 'active' => null, 'active_source' => null, 'contractors' => null],
        ['code' => 'QA', 'name' => 'Qatar', 'active' => null, 'active_source' => null, 'contractors' => null],
        ['code' => 'OM', 'name' => 'Oman', 'active' => null, 'active_source' => null, 'contractors' => null],
        ['code' => 'LY', 'name' => 'Libya', 'active' => null, 'active_source' => null, 'contractors' => null],
    ],

    // Choices used by the filters, the rig cards and both forms.
    'rig_types' => ['Land rig', 'Workover rig', 'Offshore jack-up', 'Offshore semi-submersible'],
    'offshore_types' => ['Offshore jack-up', 'Offshore semi-submersible'],
    'hp_ratings' => ['1000 HP', '1500 HP', '2000 HP', '3000 HP', 'Other'],
    'owner_statuses' => ['Warm stacked', 'Cold stacked', 'Idle', 'Coming off contract'],
    'extra_services' => ['Manpower supply', 'Third-party inspection & certification', 'Mud logging', 'HSE training'],

    /*
    | Anonymized rig listings.
    | sample => true marks an example card: it carries an "Example listing" label and is left out of every
    | count. Delete the examples once real, verified rigs are added (set sample to false or remove the line).
    | status: one of owner_statuses. "Coming off contract" counts as active; the others as stacked / idle.
    */
    'listings' => [
        [
            'ref' => 'BG-IRQ-01', 'sample' => true, 'country' => 'IQ', 'area' => 'Basra',
            'type' => 'Land rig', 'hp' => '2000 HP', 'status' => 'Warm stacked',
            'depth' => '20,000 ft', 'available' => 'Immediate',
            'specs' => ['Top drive', '3 × 1,600 HP mud pumps', '13⅝" 10K BOP stack'],
        ],
        [
            'ref' => 'BG-KWT-04', 'sample' => true, 'country' => 'KW', 'area' => 'Arabian Gulf',
            'type' => 'Offshore jack-up', 'hp' => '3000 HP', 'status' => 'Idle',
            'depth' => '30,000 ft', 'available' => 'Ready to mobilize',
            'specs' => ['350 ft water depth', 'Accommodation for 120', 'Cantilever drilling'],
        ],
        [
            'ref' => 'BG-IRQ-02', 'sample' => true, 'country' => 'IQ', 'area' => 'Kirkuk',
            'type' => 'Land rig', 'hp' => '1500 HP', 'status' => 'Cold stacked',
            'depth' => '16,000 ft', 'available' => '60 to 90 days reactivation',
            'specs' => ['Mechanical rig', '2 × 1,300 HP mud pumps', '13⅝" 5K BOP stack'],
        ],
        [
            'ref' => 'BG-UAE-01', 'sample' => true, 'country' => 'AE', 'area' => 'Abu Dhabi',
            'type' => 'Land rig', 'hp' => '3000 HP', 'status' => 'Coming off contract',
            'depth' => '25,000 ft', 'available' => 'Q2 2027',
            'specs' => ['AC-VFD with top drive', 'Sour service (H₂S) ready', 'Walking system'],
        ],
        [
            'ref' => 'BG-OMN-01', 'sample' => true, 'country' => 'OM', 'area' => 'Central Oman',
            'type' => 'Land rig', 'hp' => '1000 HP', 'status' => 'Warm stacked',
            'depth' => '12,000 ft', 'available' => 'Immediate',
            'specs' => ['Trailer-mounted, fast rig moves', '2 × 1,000 HP mud pumps', '11" 5K BOP stack'],
        ],
        [
            'ref' => 'BG-QAT-01', 'sample' => true, 'country' => 'QA', 'area' => 'Offshore Qatar',
            'type' => 'Offshore jack-up', 'hp' => '3000 HP', 'status' => 'Coming off contract',
            'depth' => '35,000 ft', 'available' => 'Q3 2027',
            'specs' => ['400 ft water depth', 'HPHT capable', '15K BOP stack'],
        ],
    ],
];
