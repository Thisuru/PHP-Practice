<?php
    function createCiphers($sentence) {
        $array = explode(" ", $sentence);
        foreach($array as $word) {
            $eachFirstLetter = substr(strtolower($word), 0, 1);
            $eachFirstTwoLetters = substr(strtolower($word), 0, 2);
            $eachLastLetter = substr(strtolower($word), -1, 1);
            $cipher1Array[] = $eachFirstLetter;
            $cipher2Array[] = $eachFirstTwoLetters;
            $cipher3Array[] = $eachLastLetter;
        }
        $finalCipher1String = implode("", $cipher1Array);
        $finalCipher2String = implode("", $cipher2Array);
        $finalCipher3String = implode("", $cipher3Array);
        
        return array($finalCipher1String, $finalCipher2String, $finalCipher3String);
    }

    $sentence = "I need to study PHP very hard";
    $result = createCiphers($sentence);
    echo 'The 3 created ciphers should be: ' . '"' . $result[0]. '" ' . '"' . $result[1] . '" ' . '"' . $result[2] . '".';
?>