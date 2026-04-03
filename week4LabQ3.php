<html>
<head>
<title>Number form</title>
</head>
<body>
<?php
	$DisplayForm = TRUE;
	$MortgageAmount = 0;
    $Rate = 0;
    $Years = 0;
	
	if (isset($_POST['Submit'])) {
		$MortgageAmount = $_POST['Mortgage'];
        $Rate = $_POST['Rate'];
        $Years = $_POST['Years'];
		if (!empty($MortgageAmount) && !empty($Rate) && !empty($Years)) {
			$DisplayForm = FALSE;
		} else {
			echo "<p>All the fields must be filled.</p>\n";
			$DisplayForm = TRUE;
		}
	}
	if ($DisplayForm) {
		?>
		<form name="NumberForm" action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
		<p>Amount of Mortgage: <input type="number" name="Mortgage" value="<?php echo $MortgageAmount; ?>" /></p>
        <p>Interest Rate: <input type="number" name="Rate" value="<?php echo $Rate; ?>" step="any" /></p>
        <p>Number of Years: <input type="number" name="Years" value="<?php echo $Years; ?>" /></p>
		&nbsp;<input type="submit" name="Submit" value="Send Form" /></p>
		</form>
		<?php
	}
	else {
		echo "<p>Thank you for participating this calculation.</p>\n";
        $finalRate = $Rate / 12;
        $paymentNumber = $Years * 12;
		$monthlyPayment = ($MortgageAmount * $finalRate) / (1 - (1/pow(1+$finalRate, $paymentNumber)));

        echo "<p>Your monthly payment is: " . $monthlyPayment . "</p>\n";
	}
?>
</body>
</html>

