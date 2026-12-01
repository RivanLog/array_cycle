<?php
$matrix = [
[9,10,5],
[1,3,7],
[8,5,16],
];
$sum = 0;

foreach ($matrix as $rowIndex => $row) {
    $sum += $row[$rowIndex];
}
echo $sum;
?>