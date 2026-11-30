<h1>Vyhodnocení písemného testu</h1>
<?php
echo "<h2>Část A</h2>";
$points = [18, 24, 12, 30, 27, 9, 21, 15];
$points[] = 24;
echo "Počet žáků: " .(count($points) );
echo "<br>";
echo "První výsledek: ".$points[0]." bodů";
echo "<br>";
echo "Poslední výsledek: ".$points[8]." bodů";


echo "<h2>Část B</h2>";
echo "<ol>";
foreach($points as $point){
    echo "<li>"."Žák získal".$point."<br>"."</li>";
};
echo "</ol>";


echo "<h2>Část C</h2>";
$sum = 0;
foreach ($points as $point){
    $sum += $point;
    }
$average = $sum / count($points);
echo "Celkový součet bodů: ".$sum;
echo "<br>";
echo "Aritmetický průměr bodů: ".$average;


echo "<h2>Část D</h2>";
$passed = 0;
$failed = 0;
foreach ($points as $point) {
    if ($point >= 15) {
        $passed++;
    } else {
        $failed++;
    }
}
echo "Počet žáků, kteří test splnili: ".$passed;
echo "<br>";
echo "Počet žáků, kteří test nesplnili: ".$failed;

echo "<h2>Část E</h2>";
$excellent = 0;
$max = $points[0];
foreach ($points as $point) {
    if ($point >= 25) {
        $excellent++;
    }
    if ($point > $max) {
        $max = $point;
    }
}
echo "Počet žáků s alespoň 25 body: ".$excellent;
echo "<br>";
echo "Nejvyšší dosažený počet bodů: ".$max;
?>
