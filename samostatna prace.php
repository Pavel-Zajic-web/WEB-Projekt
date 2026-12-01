<?php
$points = [18,24,12,30,27,9,21,15];
$points[8] = 24;

count($points) : <br>;
echo $points[0] : <br>;
echo $points[8] : <br>;

echo "<ul>";
foreach ($points as $point) {
    echo "<li>$point</li>";
}
echo "</ul>";
