<html> 
    <head>
        <title>Test Page</title>
    </head>
    <body>
        <?php
            function FahToCel($f) {
                $c = ($f - 32) * 5/9;
                return $c;
            }
        ?>
        <table border=1>
            <tr><th>Fahrenheit</th><th>Celsius</th></tr>
        <?php
            for ($f=0; $f < 100; $f++) {   
                $c = FahToCel($f);
                echo "<tr><td>" . $f . "</td><td>" .$c . "</td></tr>";
            }
        ?>
        </table>
    </body>
</html>