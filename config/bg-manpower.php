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
        ['image' => 'images/slider/slide-1-offshore.jpg', 'icon' => 'rig', 'title' => 'Offshore platform facilities',
         'text' => 'Manpower for international offshore drilling operations.'],
        ['image' => 'images/slider/slide-2-drilling.jpg', 'icon' => 'wave', 'title' => 'Subsea & floating facilities',
         'text' => 'Manpower for operators, explorers, OSPs and EPCs across the whole project lifecycle.'],
        ['image' => 'images/slider/slide-3-production.jpg', 'icon' => 'crane', 'title' => 'Onshore oil & gas operations',
         'text' => 'Manpower for international onshore drilling and maintenance operations.'],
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
         'items' => ['Chief Mechanic', 'Rig Mechanic', 'Chief Electrician', 'Rig Electrician', 'Chief Electronic Technician (ETO)', 'Electronic Technician (ET)', 'Maintenance Supervisor', 'Chief Engineer', '1st Engineer', '2nd Engineer']],
    ],

    // "Other services": wider recruitment sectors
    'other' => [
        ['id' => 'construction', 'icon' => 'crane', 'title' => 'Construction', 'text' => 'Skilled and semi-skilled trades for building, road and infrastructure projects.',
         'items' => ['Asphalt Worker', 'Welder', 'Carpenter', 'Scaffolding Worker', 'Concrete Worker', 'Sandblaster', 'Earthwork Operator', 'Steel Fixer', 'Electrician', 'Sheet Metal Worker', 'Gypsum Worker', 'Plasterer', 'Fitter', 'Mason', 'Rigger', 'Tire Man', 'Tiler', 'Erector', 'Painter', 'Plumber', 'Road Surveyor', 'AC Installer']],
        ['id' => 'engineering', 'icon' => 'clipboard', 'title' => 'Engineers & Technicians', 'text' => 'Qualified engineers and technicians for plants, projects and maintenance.',
         'items' => ['Chemical Engineer', 'Planning Engineer', 'Civil Engineer', 'Process Engineer', 'Electrical Engineer', 'Production Engineer', 'Environment Engineer', 'Refrigeration Mechanic', 'Maintenance Engineer', 'Safety Engineer', 'Instrumentation Technician', 'Shift Engineer', 'Insulation Technician']],
        ['id' => 'oil-gas', 'icon' => 'rig', 'title' => 'Oil & Gas', 'text' => 'Field, plant and rig personnel for upstream operations.',
         'items' => ['Driller', 'Maintenance Technician', 'Drilling Engineer', 'Petroleum Engineer', 'Drilling Superintendent', 'Plant Operation Engineer', 'Field Service Technician', 'Wireline Operator', 'Operations Manager', 'Rig Superintendent', 'Rig Manager', 'OIM', 'Senior Toolpusher', 'Toolpusher', 'Night Pusher']],
        ['id' => 'it', 'icon' => 'globe', 'title' => 'IT & Technology', 'text' => 'Technology staff for offices, projects and site systems.',
         'items' => ['AutoCAD Draftsman', 'IT Engineer', 'Computer Engineer', 'IT Support', 'Computer Operator', 'IT Technician', 'Computer Technician', 'Network Technician', 'System Administrator', 'Consultant / Trainer', 'Project Manager']],
        ['id' => 'hospitality', 'icon' => 'users', 'title' => 'Restaurant & Hospitality', 'text' => 'Service and support staff for camps, hotels and restaurants.',
         'items' => ['Bartender', 'Gardener', 'Waiter / Waitress', 'Guest Service Attendant', 'Butcher', 'Cook', 'Hairdresser', 'Counter Attendant', 'Janitor', 'Dishwasher', 'Laundry Worker', 'Taxi Driver', 'Food Maker']],
        ['id' => 'manufacturing', 'icon' => 'factory', 'title' => 'Manufacturing', 'text' => 'Factory and workshop workers for production lines.',
         'items' => ['Aluminium & Glass Worker', 'Processing Worker', 'Assembler', 'Storekeeper', 'Carry Man', 'Tailor', 'Electronics Worker', 'Textile Worker', 'Machine Cleaner', 'Tire & Tube Repairer', 'Mould Cleaner']],
    ],
];
