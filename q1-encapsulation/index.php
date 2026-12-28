<?php
declare(strict_types=1);

// Name: Doe Benjamin Mawuenyegah
// Student ID: 22439113
// DCIT 201 Assignment 2 - Question 1 (Encapsulation)

require_once __DIR__ . '/StudentRecord.php';

// Adds a score and shows the result next to the result we expect.
function tryScore(StudentRecord $record, string $code, float $score, bool $expected): void
{
    $got = $record->addScore($code, $score);
    printf(
        "%-9s %6.1f  expected %-5s  got %-5s  %s\n",
        $code,
        $score,
        $expected ? 'true' : 'false',
        $got ? 'true' : 'false',
        $got === $expected ? 'OK' : 'WRONG'
    );
}

$record = new StudentRecord('10987654', '  Ama Mensah ');

echo "--- New record ---\n";
echo "ID: {$record->studentId}\n";
echo "Name: [{$record->getName()}]\n";
echo "Courses: {$record->getCourseCount()}\n";
printf("Average with no scores: %.2f\n", $record->getAverage());

echo "--- Valid scores ---\n";
tryScore($record, 'DCIT 201', 82.5, true);
tryScore($record, 'DCIT 203', 74, true);
tryScore($record, 'MATH 223', 58, true);
tryScore($record, 'UGRC 210', 0, true);
tryScore($record, 'STAT 221', 100, true);

echo "--- Rejected scores ---\n";
tryScore($record, 'DCIT 205', 100.5, false);
tryScore($record, 'DCIT 205', -1, false);
tryScore($record, 'DCIT 201', 90, false);
tryScore($record, 'dcit 205', 70, false);
tryScore($record, 'DCIT205', 70, false);
tryScore($record, 'DCIT 2055', 70, false);

echo "--- Results ---\n";
echo "Courses: {$record->getCourseCount()}\n";
printf("DCIT 201 score: %.1f\n", $record->getScore('DCIT 201'));
printf("Average: %.2f\n", $record->getAverage());
foreach (['DCIT 201', 'DCIT 203', 'MATH 223', 'UGRC 210', 'DCIT 205'] as $code) {
    echo "Grade for {$code}: {$record->getGrade($code)}\n";
}

echo "--- Grade boundaries ---\n";
$limits = new StudentRecord('10123456', 'Kofi Boateng');
foreach ([100, 80, 79.5, 79, 75, 74, 70, 69, 65, 64, 60, 59, 55, 54, 50, 49, 45, 44, 0] as $i => $score) {
    $code = 'TEST ' . (100 + $i);
    $limits->addScore($code, $score);
    echo "{$score} = {$limits->getGrade($code)}\n";
}

echo "--- Names ---\n";
$record->setName('  Ama Serwaa Mensah  ');
echo "Changed to: [{$record->getName()}]\n";
try {
    $record->setName('   ');
    echo "WRONG: empty name was accepted\n";
} catch (InvalidArgumentException $e) {
    echo "Empty name caught: {$e->getMessage()}\n";
}
echo "Still: [{$record->getName()}]\n";

echo "--- Invalid records ---\n";
foreach (['1098765', '109876543', '1098765A'] as $badId) {
    try {
        new StudentRecord($badId, 'Ama Mensah');
        echo "WRONG: ID {$badId} was accepted\n";
    } catch (InvalidArgumentException $e) {
        echo "ID {$badId} caught: {$e->getMessage()}\n";
    }
}

// PHP throws an Error, not an Exception, when the access rules of a class are broken.
echo "--- Protected data ---\n";
try {
    print_r($record->scores);
    echo "WRONG: scores were read\n";
} catch (Error $e) {
    echo "Reading scores caught: {$e->getMessage()}\n";
}
try {
    $record->scores['DCIT 201'] = 100;
    echo "WRONG: scores were changed\n";
} catch (Error $e) {
    echo "Changing scores caught: {$e->getMessage()}\n";
}
try {
    $record->studentId = '10000000';
    echo "WRONG: student ID was changed\n";
} catch (Error $e) {
    echo "Changing ID caught: {$e->getMessage()}\n";
}
echo "ID is still: {$record->studentId}\n";
