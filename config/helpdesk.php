<?php

return [
    'use_database' => env('HELPDESK_USE_DATABASE', false),

    'demo_password' => 'Demo1234!',

    'roles' => [
        'analyst' => 'System Analyst',
        'officer' => 'Technical Officer',
        'agent' => 'Agent',
    ],

    'users' => [
        'analyst' => ['name' => 'System Analyst', 'role' => 'analyst'],
        'officer' => ['name' => 'Technical Officer', 'role' => 'officer'],
        'agent1' => ['name' => 'Agent 1', 'role' => 'agent'],
        'agent2' => ['name' => 'Agent 2', 'role' => 'agent'],
        'agent3' => ['name' => 'Agent 3', 'role' => 'agent'],
    ],

    'tickets' => [
        1 => [
            'title' => 'Projector has no signal in Lab 1',
            'status' => 'Open',
            'assigned_to' => null,
        ],
        2 => [
            'title' => 'Printer is jammed in the staff room',
            'status' => 'Open',
            'assigned_to' => null,
        ],
        3 => [
            'title' => 'Lab 2 computer cannot connect to Wi-Fi',
            'status' => 'Open',
            'assigned_to' => null,
        ],
        4 => [
            'title' => 'Staff computer does not start after a power cut',
            'status' => 'Open',
            'assigned_to' => null,
        ],
        5 => [
            'title' => 'Microphone audio cuts out in the seminar room',
            'status' => 'Open',
            'assigned_to' => null,
        ],
        6 => [
            'title' => 'Install spreadsheet software on the training lab computers',
            'status' => 'Open',
            'assigned_to' => null,
        ],
        7 => [
            'title' => 'Replace a faulty keyboard at the library desk',
            'status' => 'Open',
            'assigned_to' => null,
        ],
        8 => [
            'title' => 'Restore wired network access in the examination room',
            'status' => 'Open',
            'assigned_to' => null,
        ],
        9 => [
            'title' => 'Shared scanner cannot send documents to the office computer',
            'status' => 'Open',
            'assigned_to' => null,
        ],
    ],
];
