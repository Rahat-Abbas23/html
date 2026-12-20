<?php
// Day 1, conditions
function grade($marks) {
    if ($marks >= 80) return 'A';
    elseif ($marks >= 60) return 'B';
    elseif ($marks >= 40) return 'C';
    else return 'Fail';
}
echo grade(85) . ' ' . grade(62) . ' ' . grade(30) . "\n";
var_dump(85 === '85');
