<?php
    function FahtoCel(int $fahrenheit) : float {
        $c = ($fahrenheit - 32) * 5/9;
        return (float) $c;
    }
?>