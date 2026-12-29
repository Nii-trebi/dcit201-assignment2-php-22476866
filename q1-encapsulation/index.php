<?php
declare(strict_types=1);

// Name: Abraham Ashitei | Student ID: 22476866 | Question 1
require_once __DIR__ . '/StudentRecord.php';

$record = new StudentRecord('22476866', ' Abraham Ashitei ');
echo 'Student: ' . $record->getName() . ' (' . $record->studentId . ')' . PHP_EOL;
echo 'Add DCIT 201 (82): ' . ($record->addScore('DCIT 201', 82.0) ? 'true' : 'false') . PHP_EOL;
echo 'Add DCIT 202 (76): ' . ($record->addScore('DCIT 202', 76.0) ? 'true' : 'false') . PHP_EOL;
echo 'Reject score above 100: ' . ($record->addScore('DCIT 203', 105.0) ? 'true' : 'false') . PHP_EOL;
echo 'Reject duplicate course: ' . ($record->addScore('DCIT 201', 90.0) ? 'true' : 'false') . PHP_EOL;
echo 'Reject bad course code: ' . ($record->addScore('dcit 204', 65.0) ? 'true' : 'false') . PHP_EOL;
echo 'Course count: ' . $record->getCourseCount() . PHP_EOL;
echo 'Average: ' . number_format($record->getAverage(), 2) . PHP_EOL;
echo 'DCIT 201 grade: ' . $record->getGrade('DCIT 201') . PHP_EOL;
echo 'DCIT 202 grade: ' . $record->getGrade('DCIT 202') . PHP_EOL;
echo 'Missing course grade: ' . $record->getGrade('DCIT 299') . PHP_EOL;

try {
    $record->setName('   ');
} catch (InvalidArgumentException $error) {
    echo 'Empty name rejected: ' . $error->getMessage() . PHP_EOL;
}

try {
    /** @phpstan-ignore-next-line Intentional access to demonstrate private-property protection. */
    var_dump($record->scores);
} catch (Throwable $error) {
    echo 'Private scores access rejected: ' . $error->getMessage() . PHP_EOL;
}

try {
    $record->studentId = '12345678';
} catch (Throwable $error) {
    echo 'Readonly student ID change rejected: ' . $error->getMessage() . PHP_EOL;
}
