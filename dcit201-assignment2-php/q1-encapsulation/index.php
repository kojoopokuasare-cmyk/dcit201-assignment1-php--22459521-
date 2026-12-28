<?php
// Name: YOUR_FULL_NAME | Student ID: YOUR_STUDENT_ID | Question 1
declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

function show(string $label, bool $added): void
{
    echo $label . ': ' . ($added ? 'added' : 'rejected') . PHP_EOL;
}

$record = new StudentRecord('12345678', '  Ama Mensah  ');
echo "Record: {$record->studentId} - {$record->getName()}\n";
echo "Average with no scores: {$record->getAverage()}\n";

show('DCIT 201 = 85', $record->addScore('DCIT 201', 85));
show('MATH 223 = 72.5', $record->addScore('MATH 223', 72.5));
show('STAT 221 = 44', $record->addScore('STAT 221', 44));
show('UGRC 210 = 105', $record->addScore('UGRC 210', 105));
show('UGRC 210 = -1', $record->addScore('UGRC 210', -1));
show('DCIT 201 again', $record->addScore('DCIT 201', 90));
show('dcit201 (bad code)', $record->addScore('dcit201', 60));

echo "Score for DCIT 201: {$record->getScore('DCIT 201')}\n";
echo "Courses: {$record->getCourseCount()}\n";
echo "Average: {$record->getAverage()}\n";

foreach (['DCIT 201', 'MATH 223', 'STAT 221', 'UGRC 210'] as $code) {
    echo "Grade for $code: {$record->getGrade($code)}\n";
}

try {
    new StudentRecord('1234', 'Kofi');
} catch (InvalidArgumentException $e) {
    echo "Bad ID: {$e->getMessage()}\n";
}

try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo "Empty name: {$e->getMessage()}\n";
}

try {
    echo count($record->scores);
} catch (Error $e) {
    echo "Outside access: {$e->getMessage()}\n";
}

try {
    $record->studentId = '87654321';
} catch (Error $e) {
    echo "Change ID: {$e->getMessage()}\n";
}
