<?php
declare(strict_types=1);

const APP_NAME = 'ICE_QUIZ';

/** Countdown timer per quiz (seconds). */
const QUIZ_TIME_LIMIT_SECONDS = 480;

/** MySQL/MariaDB — user accounts (see schema.sql). XAMPP defaults; change for production. */
const DB_HOST = '127.0.0.1';
const DB_NAME = 'quizlab';
const DB_USER = 'root';
const DB_PASS = '';
const DB_CHARSET = 'utf8mb4';

/** @var array<string, array{label: string, description: string, accent: string, icon: string}> */
const SUBJECTS = [
    'web' => [
        'label' => 'Web Programming',
        'description' => 'HTML, CSS, JavaScript, and how web pages are built.',
        'accent' => 'web',
        'icon' => '💻',
    ],
    'architecture' => [
        'label' => 'Computer Architecture and Microcontroller Design',
        'description' => 'CPU, memory, binary basics, and what a microcontroller is.',
        'accent' => 'architecture',
        'icon' => '🖥️',
    ],
    'dbms' => [
        'label' => 'Database Management System',
        'description' => 'Tables, rows, SQL, and how a DBMS stores data.',
        'accent' => 'dbms',
        'icon' => '🗄️',
    ],
    'signals' => [
        'label' => 'Signals and System',
        'description' => 'Analog vs digital, inputs and outputs, and simple signal ideas.',
        'accent' => 'signals',
        'icon' => '📡',
    ],
];

function subject_exists(string $slug): bool
{
    return isset(SUBJECTS[$slug]);
}
