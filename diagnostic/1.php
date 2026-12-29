<?php

$prices = [8000,5000,15000,3000,12000];

$total = 0;

$count = 0;

foreach ($prices as $price){
$total += $price;

if ($price > 7000){
    $count++;
}}

echo $total;
echo "<br>";
echo $count;
