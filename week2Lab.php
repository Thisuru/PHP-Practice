<?php 

echo "<table border=1>";
echo "<tr><th>Fahrenheit</th><th>Celsius</th></tr>";

for ($f = 0; $f < 100; $f++) { 
    $c = (5/9) * ($f - 32);
    echo "<tr><td>" . $c . "</td><td>" . $f . "</td></tr>";
}


echo "</table>";
echo "<br /><br />";
echo "<p>---------------------------<p/>"
?>

<?php 
    function FahtoCel(int $fahrenheit = 0) {
        $celsius = ($fahrenheit - 32) * 5 / 9;
        $result = (float) $celsius;
        return $celsius;
    }

    echo FahtoCel($fahrenheit = 100);
?>