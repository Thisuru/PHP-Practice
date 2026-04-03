<!DOCTYPE html>
<html>
<head>
    <title>Dream Home Finance</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f8fb;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 500px;
            margin: 40px auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h1 {
            text-align: center;
            color: #1c4e80;
        }
        p {
            color: #333;
        }
        label {
            display: inline-block;
            width: 160px;
            margin-bottom: 10px;
        }
        input[type="number"] {
            width: 250px;
            padding: 6px;
        }
        input[type="submit"] {
            background-color: #1c4e80;
            color: white;
            border: none;
            padding: 10px 20px;
            cursor: pointer;
            border-radius: 5px;
        }
        .error {
            color: red;
            font-weight: bold;
        }
        .result {
            color: green;
            font-weight: bold;
            font-size: 18px;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Dream Home Finance</h1>
    <p>Use our mortgage calculator to estimate your monthly payment.</p>

<?php
$DisplayForm = true;
$MortgageAmount = "";
$Rate = "";
$Years = "";
$errorMessage = "";
$monthlyPayment = "";

if (isset($_POST['Submit'])) {
    $MortgageAmount = trim($_POST['Mortgage']);
    $Rate = trim($_POST['Rate']);
    $Years = trim($_POST['Years']);

    if ($MortgageAmount == "" || $Rate == "" || $Years == "") {
        $errorMessage = "All fields are required.";
    } elseif (!is_numeric($MortgageAmount) || !is_numeric($Rate) || !is_numeric($Years)) {
        $errorMessage = "Please enter valid numeric values in all fields.";
    } elseif ($MortgageAmount <= 0 || $Rate < 0 || $Years <= 0) {
        $errorMessage = "Mortgage amount and years must be greater than 0, and interest rate cannot be negative.";
    } else {
        $paymentNumber = $Years * 12;

        if ($Rate == 0) {
            $monthlyPayment = $MortgageAmount / $paymentNumber;
        } else {
            $finalRate = ($Rate / 100) / 12;
            $monthlyPayment = ($MortgageAmount * $finalRate) / (1 - (1 / pow(1 + $finalRate, $paymentNumber)));
        }

        $DisplayForm = false;
    }
}

if ($errorMessage != "") {
    echo "<p class='error'>$errorMessage</p>";
}

if ($DisplayForm) {
?>
    <form name="MortgageForm" action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
        <fieldset>
            <legend>Mortgage Details</legend>

            <p>
                <label for="Mortgage">Amount of Mortgage:</label>
                <input type="number" name="Mortgage" id="Mortgage" step="0.01" value="<?php echo $MortgageAmount; ?>" />
            </p>

            <p>
                <label for="Rate">Interest Rate (%):</label>
                <input type="number" name="Rate" id="Rate" step="0.01" value="<?php echo $Rate; ?>" />
            </p>

            <p>
                <label for="Years">Number of Years:</label>
                <input type="number" name="Years" id="Years" value="<?php echo $Years; ?>" />
            </p>

            <p>
                <input type="submit" name="Submit" value="Calculate" />
            </p>
        </fieldset>
    </form>
<?php
} else {
    echo "<p class='result'>Monthly Payment: $" . number_format($monthlyPayment, 2) . "</p>";
}
?>

</div>
</body>
</html>