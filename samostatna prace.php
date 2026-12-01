<?php
$points = [18,24,12,30,27,9,21,15];
$points[9] = 24;
echo $points[0] : <br>;
echo $points[9] : <br>;

echo "<ul>";
foreach ($points as $point) {
    echo "<li>$point</li>";
}
echo "</ul>";