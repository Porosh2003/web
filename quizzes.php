<?php
declare(strict_types=1);

/**
 * One quiz per subject — exactly five questions each.
 *
 * @return array{title: string, questions: list<array{question: string, options: list<string>, correct: int}>}|null
 */
function get_quiz_for_subject(string $subject): ?array
{
    $all = quiz_definitions();

    return $all[$subject] ?? null;
}

/**
 * @return array<string, array{title: string, questions: list<array{question: string, options: list<string>, correct: int}>}>
 */
function quiz_definitions(): array
{
    return [
        'web' => [
            'title' => 'Web Programming',
            'questions' => [
                q('What does HTML stand for?', ['HyperText Markup Language', 'High Tech Modern Language', 'Hyperlink Transfer Mode', 'Home Tool Markup Language'], 0),
                q('Which tag is usually used for the main heading on a page?', ['h1', 'p', 'div', 'span'], 0),
                q('What is CSS mainly used for?', ['Styling and layout', 'Running a database', 'Compiling the server', 'Sending email'], 0),
                q('Which language is most often used to add interactivity in the browser?', ['JavaScript', 'HTML', 'CSS', 'SQL'], 0),
                q('Which file extension is common for an HTML page?', ['.html', '.css', '.jpg', '.py'], 0),
            ],
        ],
        'architecture' => [
            'title' => 'Computer Architecture and Microcontroller Design',
            'questions' => [
                q('What does CPU stand for?', ['Central Processing Unit', 'Computer Personal Unit', 'Central Power Unit', 'Control Program Utility'], 0),
                q('Binary numbers use which two digits?', ['0 and 1', '1 and 2', '0 and 9', 'A and B'], 0),
                q('RAM is usually described as which kind of memory?', ['Volatile (cleared when power is off)', 'Permanent (never loses data)', 'Read-only forever', 'Only for photos'], 0),
                q('A microcontroller is best described as ___.', ['A small computer on a single chip', 'A large desktop tower', 'Only a display screen', 'A type of cable'], 0),
                q('Inside digital systems, numbers are most often represented in ___.', ['Binary', 'Base 10 only on the chip', 'Roman numerals', 'Random letters'], 0),
            ],
        ],
        'dbms' => [
         'title' => 'Database Management System',
            'questions' => [
                q('What does DBMS stand for?', ['Database Management System', 'Data Base Music System', 'Digital Binary Memory Storage', 'Disk Backup Management Service'], 0),
                q('In a relational database, data is usually stored in ___.', ['Tables', 'Triangles', 'Folders on the desktop only', 'Email messages'], 0),
                q('SQL is mainly used to ___.', ['Query and manage data in databases', 'Draw images', 'Compile C++ code', 'Run the operating system'], 0),
                q('A single horizontal line of data in a table is often called a ___.', ['Row or record', 'Column only', 'Database engine', 'Primary cable'], 0),
                q('A column in a table usually represents one ___.', ['Field or attribute', 'Entire database', 'Computer brand', 'User password only'], 0),
            ],
        ],
        'signals' => [
            'title' => 'Signals and System',
            'questions' => [
                q('In simple terms, a signal is something that ___.', ['Changes or carries information over time', 'Never changes', 'Is only a power cable', 'Only exists on paper'], 0),
                q('An analog signal can take ___.', ['Many values along a continuous range', 'Only exactly two fixed numbers', 'Only zero', 'Only text characters'], 0),
                q('A common digital signal uses which two symbol levels?', ['0 and 1', '2 and 3', 'A and Z', 'Red and blue'], 0),
                q('A sine wave is a simple example of a ___ waveform.', ['Periodic (repeating)', 'Completely random with no pattern', 'Only straight line', 'Only digital'], 0),
                q('A system, in this course context, often takes an ___ and produces an output.', ['Input', 'Ice cream', 'Empty box', 'Printer ink'], 0),
            ],
        ],
    ];
}

/**
 * @param list<string> $options
 * @return array{question: string, options: list<string>, correct: int}
 */
function q(string $question, array $options, int $correctIndex): array
{
    return [
        'question' => $question,
        'options' => $options,
        'correct' => $correctIndex,
    ];
}
