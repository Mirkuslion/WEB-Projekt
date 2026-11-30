<h1>Ukol A</h1>
<?php
$movies = [
"Spider Vepř", 
"Pomalu a v klidu", 
"Železný muž", 
"Špatná prasátka"
];
echo $movies[0];
echo "<br>";
echo $movies[3];

$movies[4] = ["Naštvaní ptáci"];
echo "<br>";
echo count($movies);
?>



<h1>Ukol B</h1>
<?php
$movies = [
    "Spider Vepř",
    "Pomalu a v klidu",
    "Železný muž",
    "Špatná prasátka",
    "Naštvaní ptáci"
];
echo "<h2><Strong>Filmy</Strong></h2>";
?>

<ol>
    <?php foreach ($movies as $movie): ?>
        <li><?= htmlspecialchars($movie, ENT_QUOTES, 'UTF-8') ?></li>
    <?php endforeach; ?>
</ol>



<h1>Ukol C</h1>
<?php
$grades = [1, 2, 1, 3, 2, 1, 4];
$sum = 0;

foreach ($grades as $grade) {
    $sum += $grade;
}
$average = $sum / count($grades);
echo round($average, 2);
?>



<h1>Ukol D</h1>
<?php
$pocet = 0;
$temperatures = [18, 22, 25, 19, 27, 24, 16];
foreach ($temperatures as $temperature) {
    if ($temperature >= 23){
        echo $temperature."<br>";
        $pocet++;
    };
};
echo "<br>";
echo "Počet čísel je: ". $pocet;
?>