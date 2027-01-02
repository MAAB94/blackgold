<?php

/*
| Content for the Manpower Recruitment page (/manpower-recruitment).
| Taken from the live blackgoldconsultants.com page, with spelling tidied.
| Edit role lists here; the page counts them automatically.
*/

return [

    // "Oil & Gas Manpower Supplies" sectors
    'sectors' => [
        ['icon' => 'search', 'name' => 'Exploration'],
        ['icon' => 'wave', 'name' => 'Offshore operations'],
        ['icon' => 'rig', 'name' => 'Onshore operations'],
        ['icon' => 'crane', 'name' => 'Field development'],
        ['icon' => 'factory', 'name' => 'Downstream & refineries'],
    ],

    // Facility types we staff
    'facilities' => [
        ['image' => 'images/slider/slide-1-offshore.jpg', 'icon' => 'wave', 'title' => 'Offshore platform facilities',
         'text' => 'Manpower for international offshore drilling operations.'],
        ['image' => 'images/slider/slide-2-drilling.jpg', 'icon' => 'globe', 'title' => 'Subsea & floating facilities',
         'text' => 'Manpower for operators, explorers, EPCs, and offshore service providers across the whole project lifecycle.'],
        ['image' => 'images/slider/slide-3-production.jpg', 'icon' => 'rig', 'title' => 'Onshore oil & gas operations',
         'text' => 'Drilling, production, and maintenance crews for onshore fields and plants.'],
    ],

    // "How we serve": core oil & gas role groups
    'roles' => [
        ['id' => 'offshore-drilling', 'icon' => 'rig', 'image' => 'images/manpower/offshore-drilling.jpg', 'title' => 'Offshore Drilling Operations',
         'items' => ['Area Manager', 'Operations Manager', 'Rig Superintendent', 'Rig Manager', 'OIM', 'Senior Toolpusher', 'Toolpusher', 'Night Pusher', 'Driller', 'Assistant Driller', 'Derrickman', 'Roustabout', 'Floorman']],
        ['id' => 'marine', 'icon' => 'wave', 'image' => 'images/manpower/marine.jpg', 'title' => 'Marine Operations',
         'items' => ['Captain / Master Mariner', 'Marine OIM', 'Barge Engineer / Master', 'Night Barge Engineer / Master', '1st Officer', '2nd Officer', 'Senior DPO', 'Maintenance Supervisor', 'Chief Engineer', '1st Engineer', '2nd Engineer']],
        ['id' => 'onshore-drilling', 'icon' => 'crane', 'image' => 'images/manpower/onshore-drilling.jpg', 'title' => 'Onshore Drilling Operations',
         'items' => ['Operations Manager', 'Rig Superintendent', 'Rig Manager', 'Senior Toolpusher', 'Toolpusher', 'Night Pusher', 'Directional Driller', 'Driller', 'Assistant Driller', 'Derrickman', 'Floorman']],
        ['id' => 'maintenance', 'icon' => 'factory', 'image' => 'images/manpower/maintenance.jpg', 'title' => 'Maintenance Crew',
         'items' => ['Maintenance Supervisor', 'Chief Mechanic', 'Rig Mechanic', 'Chief Electrician', 'Rig Electrician', 'Chief Electronic Technician (ETO)', 'Electronic Technician (ET)', 'Hydraulic Technician', 'Instrument Technician', 'Rig Welder']],
        ['id' => 'well-services', 'icon' => 'wave', 'image' => 'images/services/mud-logging.svg', 'title' => 'Well Services & Logging',
         'items' => ['Mud Logging Geologist', 'Data Engineer', 'Mud Logger / Sample Catcher', 'Wireline Logging Engineer', 'Wireline Operator', 'Mud Engineer (Drilling Fluids)', 'Coiled Tubing Operator', 'Well Testing Operator', 'Field Technician']],
        ['id' => 'inspection-crew', 'icon' => 'clipboard', 'image' => 'images/services/audit-iso.jpg', 'title' => 'Third-Party & Inspection Crew',
         'items' => ['Rig Inspector (Independent)', 'Lifting Equipment Inspector', 'NDT Technician', 'QA/QC Inspector', 'Certification Coordinator', 'Equipment Assurance Specialist', 'HSE Auditor']],
    ],

    // "Other services": wider recruitment sectors
    'other' => [
        ['id' => 'construction', 'icon' => 'crane', 'title' => 'Construction', 'cta' => 'Request construction staff', 'text' => 'Skilled and semi-skilled trades for building, road, and infrastructure projects.',
         'items' => ['Asphalt Worker', 'Welder', 'Carpenter', 'Scaffolding Worker', 'Concrete Worker', 'Sandblaster', 'Earthwork Operator', 'Steel Fixer', 'Electrician', 'Sheet Metal Worker', 'Gypsum Worker', 'Plasterer', 'Fitter', 'Mason', 'Rigger', 'Tyre Fitter', 'Tiler', 'Erector', 'Painter', 'Plumber', 'Road Surveyor', 'AC Technician']],
        ['id' => 'engineering', 'icon' => 'clipboard', 'title' => 'Engineers & Technicians', 'cta' => 'Request engineers & technicians', 'text' => 'Qualified engineers and technicians for plants, projects, and maintenance.',
         'items' => ['Chemical Engineer', 'Planning Engineer', 'Civil Engineer', 'Process Engineer', 'Electrical Engineer', 'Production Engineer', 'Environment Engineer', 'Refrigeration Mechanic', 'Maintenance Engineer', 'Safety Engineer (HSE / site compliance)', 'Instrumentation Technician', 'Shift Engineer', 'Insulation Technician']],
        ['id' => 'oil-gas', 'icon' => 'rig', 'title' => 'Oilfield Support Trades', 'cta' => 'Request oilfield support staff', 'text' => 'Field, plant, and support personnel for upstream projects, alongside our dedicated oil & gas crews above.',
         'items' => ['Driller', 'Maintenance Technician', 'Drilling Engineer', 'Petroleum Engineer', 'Drilling Superintendent', 'Plant Operation Engineer', 'Field Service Technician', 'Wireline Operator', 'Operations Manager', 'Rig Superintendent', 'Rig Manager', 'OIM', 'Senior Toolpusher', 'Toolpusher', 'Night Pusher']],
        ['id' => 'it', 'icon' => 'globe', 'title' => 'IT & Technology', 'cta' => 'Request IT & technology staff', 'text' => 'Technology staff for offices, projects, and site systems.',
         'items' => ['AutoCAD Draftsman', 'IT / Computer Engineer', 'IT Support Specialist', 'Computer Operator', 'IT Technician', 'Hardware Technician', 'Network Technician', 'System Administrator', 'Database Administrator', 'IT Trainer', 'IT Project Manager']],
        ['id' => 'hospitality', 'icon' => 'users', 'title' => 'Restaurant & Hospitality', 'cta' => 'Request hospitality staff', 'text' => 'Service and support staff for camps, hotels, and restaurants.',
         'items' => ['Camp Boss', 'Cook', 'Assistant Cook', 'Butcher', 'Waiter / Waitress', 'Guest Service Attendant', 'Counter Attendant', 'Housekeeper', 'Janitor', 'Dishwasher', 'Laundry Worker', 'Gardener', 'Food Production Worker']],
        ['id' => 'manufacturing', 'icon' => 'factory', 'title' => 'Manufacturing', 'cta' => 'Request manufacturing staff', 'text' => 'Factory and workshop workers for production lines.',
         'items' => ['Aluminium & Glass Worker', 'Processing Worker', 'Assembler', 'Storekeeper', 'Material Handler / Loader', 'Tailor', 'Electronics Worker', 'Textile Worker', 'Machine Cleaner', 'Tyre & Tube Repairer', 'Mould Cleaning Operator']],
    ],
];
