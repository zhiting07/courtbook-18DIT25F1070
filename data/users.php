<?php
/*
 * Full Name: Lim Zhi Ting
 * Student Reg. Number: 18DIT25F1070
 * Class: DIT4E
 * Track & Group: SW4_G1
 * Course: DFP40443 - Full Stack Web Development
 * Assessment: Practical Work 1
 * Academic Session: Session II : 2026/2027
 */

declare(strict_types=1);

return [
    'ali@example.com' => [
        'name' => 'Ali bin Abu',
        'password' => password_hash('CourtBook@123', PASSWORD_DEFAULT)
    ],
    'siti@example.com' => [
        'name' => 'Siti binti Ahmad',
        'password' => password_hash('SitiBook@456', PASSWORD_DEFAULT)
    ],
    'ahmad@example.com' => [
        'name' => 'Ahmad bin Hassan',
        'password' => password_hash('AhmadBook@789', PASSWORD_DEFAULT)
    ]
];