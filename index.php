<?php
    function sayHello($name = "Guest") {
        echo "Good Morning $name";
    }

    sayHello();

    function formatProduct($product) {
        return "<br /> <br /> {$product['name']} costs {$product['price']} and is described as: {$product['description']}";
    }

    $formatted = formatProduct([
        'name' => "Laptop",
        'price' => 1000,
        'description' => "A high-performance laptop for all your needs."
    ]);

    echo $formatted;

    function multiCalc($n1, $n2, $n3) {
        $sum = $n1+$n2+$n3; //$res[] = $n1+$n2+$n3;
        $prod = $n1*$n2*$n3; //$res[] = $n1*$n2*$n3;
        return array($sum, $prod); //return $res;
    }
    $result = multiCalc(5, 6, 7);
    echo "<br /> Results are: ", $result[0], " and ", $result[1];

    $count = 0;

    function valueIncrementer($value) {
        $value++;
        return $value;
    }

    function referenceIncrementer(&$value) {
        $value++;
        return $value;
    }

    echo "<br /><br /> Initial count: ", $count;
    echo "<br /> Value incrementer: ", valueIncrementer($count);
    echo "<br /> Count is still: ", $count;
    echo "<br /> Reference incrementer: ", referenceIncrementer($count);
    echo "<br /> Count is now: ", $count;
    echo "<br /> \$ <br />";

    $numbers = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10];

    foreach ($numbers as $n1) {
        echo $n1, " ";
    }

    function FahtoCel($f) {
        $c = ($f - 32) * 5 / 9;
        return $c;
    }

    $fahrenheit = 100;

    echo "<br /><br />";

    $test = "Testable";
    echo "The temperate is {$test}";

    echo "<br /><br />";

    $testStirng = "This is a test string.";
    echo "<br />The length of the string is: ", strlen($testStirng);
    echo "<br />The word count of the string is: ", str_word_count($testStirng);
    echo "<br />The reversed string is: ", strrev($testStirng);
    echo "<br /> Sting to uppercase: ", strtoupper($testStirng);
    echo "<br /> Sting to lowercase: ", strtolower($testStirng);
    echo "<br /> Sting with trimmed whitespace: ", trim("   $testStirng   ");


    echo "<br /><br />";
    $ExampleString = "woodworking project";
    echo substr($ExampleString,4) . "<br />\n";
    echo substr($ExampleString,4,7) . "<br />\n";
    echo substr($ExampleString,0,8) . "<br />\n";
    echo substr($ExampleString,-7) . "<br />\n";
    echo substr($ExampleString,-12,4) . "<br />\n";
    echo substr($ExampleString,5,-2) . "<br />\n";

    echo "<br /><br />";
    echo strrev($ExampleString) . "<br />\n";
    echo str_shuffle($ExampleString) . "<br />\n";

    echo "<br /><br />";

    $subjects = "CSIT128; CSIT884; CSIT323; MTS9307";
    $subjectsArray = explode(";", $subjects);
    foreach ($subjectsArray as $subject) {
    echo "$subject <br />";
    }

    echo "<br /><br />";

    $subjectsArray = array("CSIT128","CSIT884","CSIT323","MTS9307");
    
    $subjects = implode(", ", $subjectsArray);
    echo $subjects;

    echo "<p>---------------------------</p>";

    $my_str = "Bob is working";
    echo "<p>$my_str</p>";

    $my_str[0] = "R";
    echo "<p>$my_str</p>";
    
    for($i=0; $i< strlen($my_str); $i++)
        echo "<p>$my_str[$i]</p>";

    echo "<p>---------------------------</p>";

    $num = 12345;

    $reversed = strrev($num);
    $num = (int)$reversed;

    echo $reversed;
    echo gettype($num);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
</body>
</html>