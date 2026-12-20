<?php
// Day 1 mini project, student result
$students = [
    ['name' => 'Fatima', 'marks' => 92],
    ['name' => 'Ali', 'marks' => 64],
    ['name' => 'Hassan', 'marks' => 35],
];
function grade($marks) {
    if ($marks >= 80) return 'A';
    if ($marks >= 60) return 'B';
    if ($marks >= 40) return 'C';
    return 'Fail';
}
foreach ($students as $s) {
    $status = $s['marks'] >= 40 ? 'Passed' : 'Failed';
    echo $s['name'] . ', marks ' . $s['marks'] . ', grade ' . grade($s['marks']) . ", $status\n";
}
