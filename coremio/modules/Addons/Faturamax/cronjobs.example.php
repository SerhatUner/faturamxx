<?php
/**
 * First-install template for Faturamax.
 * Existing installations must keep their live cronjobs.php file.
 */
return [
    'last-run-time' => 0,
    'tasks' => [
        'trackable-checking' => [
            'time' => 0,
            'period' => 'none',
            'last-run-time' => 0,
            'next-run-time' => 0,
        ],
        'define-pdf-file' => [
            'time' => 0,
            'period' => 'none',
            'last-run-time' => 0,
            'next-run-time' => 0,
        ],
        'invoices-to-be-formalized' => [
            'time' => 3,
            'period' => 'minute',
            'last-run-time' => 0,
            'next-run-time' => 0,
            'settings' => [
                'day' => 7,
            ],
        ],
    ],
];
