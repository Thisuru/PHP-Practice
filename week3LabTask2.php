<!Doctype html>
<html>
    <head>
        <title>Week 3 Lab Task 2</title>
    </head>
    <body>
        <h1>Week 3 Lab Task 2</h1>
        <form method="get" action="week3LabTask2.php">
            <label for="Input">Enter a string:</label><br />
            <input type="text" id="Input" name="Input"><br />
            <input type="submit" value="Submit">
        </form>
        <br />
        <?php
            if (isset($_GET['Input'])) {
                $userInput = $_GET['Input']; 
                generateCiphers($userInput);
            }

            function generateCiphers ($input) {
                $wordArray = explode(" ", $input);
                $cipher1String = "";
                $cipher2String = "";
                // $cipher3String = "";

                foreach ($wordArray as $word) {
                    if ($word != "") {
                        $cipher1 = substr($word, 0, 1);
                        $cipher1String .= strtolower($cipher1);
                        $cipher2 = substr($word, 0, 2);
                        $cipher2String .= strtolower($cipher2);
                    }
                }

                if ($cipher1String == "") {
                    echo "Cipher 1: No input provided";
                } else {
                    echo "Cipher 1: " . $cipher1String . "<br />";
                }

                echo "<br />";

                if ($cipher2String == "") {
                    echo "Cipher 2: No input provided";
                } else {
                    echo "Cipher 2: " . $cipher2String . "<br />";
                }

            }
        ?>
    </body>
</html>