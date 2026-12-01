<?php
$arr = [2, 7, 12, 25, 30];

$minKey = array_search(min($arr), $arr);
$maxKey = array_search(max($arr), $arr);

[$arr[$minKey], $arr[$maxKey]] = [$arr[$maxKey], $arr[$minKey]];

print_r($arr);
?>