<h2> 1. Základní údaje <h2>
    <?php
$minutes = [25, 50, 19, 65, 40, 20, 75];
$minutes[7] = 35;

echo "Celkový počet tréninků: " .(count($minutes) );
echo "<br>";
echo "První trénink:$minutes[2] min |";
echo "Poslední trénink: $minutes[6] min<br>";
?>
<h2>Tabulka tréninků</h2>

<table border="1">
    <thead>
        <tbody> 
        <h3>Trénink č.</h3>
        <?php
        
        for ($i = 1; $i <9; $i++){
            echo "$i<br>";
        }
        
        ?>
        <h3>Čas(min)</h3>
        <?php
        foreach($minutes as $minute){
        for ($i = 1; $i <2; $i++){
            echo "$minute<br>";
        }
        }
        ?>
        <h3>Typ tréninku</h3>
        <?php
         foreach($minutes as $minute){
        for ($i = 1; $i <2; $i++){
            
        if ($minute < 30){
            echo "Krátký<br>";
        }
        else if ($minute >= 30 && $minute < 60){
            echo "Střední<br>";
        }
        else {echo "Dlouhý<br>";
        }
        }
         }
        ?>
        <h3>Plnění maxima</h3>
        <?php 

        //<progress value="min =19" max="75"></progress>;
        ?>
        </tbody>
        <?php
        $colspan = $minutes[0];$minutes[1];$minutes[2];$minutes[3];$minutes[4];$minutes[5];$minutes[6];$minutes[7];
        echo "$colspan"
        ?>
        <tfoot>
        <?php
        
        ?>
        </tfoot>
    </thead>
</table>





