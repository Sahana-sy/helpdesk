<?php

return [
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
    ],
];