<!Doctype html>
<form method="get" action="lab2.php">
  InputNumber: <input type="number" name="InputNumber">
  <input type="submit">
</form>
</html>

<?php

function numberReverser(int $num = 0) {
    $reversed = strrev($num);
    $processedNum = (int) $reversed;
    $result = $processedNum * 5;
    return $result;
}

$number = $_GET['InputNumber'];
$reversedNumber = numberReverser($number);

if ($reversedNumber < 0) {
    echo "The Number is $reversedNumber <br>";
    echo "The number is empty or negative.";
} else {
    echo "The Number is $reversedNumber <br>";
}
?>
