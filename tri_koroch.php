<?php
$arr = [12, 3, 37, 73, 33, 7, 7, 7, 17, 69 , 62, 51, 67, 99];
 
$max = 0;
$count = 0;
$prev = null;

foreach ($arr as $num) {
    $count = ($num === $prev) ? $count + 1 : 1;
    $max = max($max, $count);
    $prev = $num;
}

echo $max;
?>