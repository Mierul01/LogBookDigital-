<?php

return [

    /*
     | Public demo mode, for the live site. Visitors can open the student, supervisor and
     | coordinator accounts with one click, account and semester changes, password changes
     | and file uploads are turned off, and the data is reset each time the server starts.
     | Never turn this on for the real faculty system.
     */
    'demo' => (bool) env('DEMO_MODE', false),

    // The sample account each demo button opens (seeded by Database\Seeders\DemoSeeder).
    'demo_accounts' => [
        'student' => 'A192910',
        'supervisor' => 'dr.aisyah',
        'coordinator' => 'coordinator',
    ],

];
