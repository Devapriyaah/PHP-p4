<?php
// Program 4: Future Value Calculator Enhancement
// TODO 1: Initialise the variables used by the form and error message.

// TODO 2: When the form is submitted, validate the investment amount,
// yearly interest rate (greater than 0 and <= 15), and number of years
// (greater than 0 and <= 50). Keep the error message rules from Program 2.

// TODO 3: If all entries are valid, calculate the future value using
// yearly compounding and prepare the formatted result values.

// TODO 4: After a successful calculation, set $investment, $interest_rate,
// and $years to empty strings so the text boxes are cleared.
// On validation errors, retain the entered values so they can be corrected.

// TODO 5: Display the current date at the bottom of the page using date('d/m/Y').
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
    "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <title>Future Value Calculator</title>
    <link rel="stylesheet" type="text/css" href="main.css"/>
</head>

<body>
    <div id="content">
    <h1>Future Value Calculator</h1>
    <?php if (!empty($error_message)) { ?>
        <p class="error"><?php echo $error_message; ?></p>
    <?php } // end if ?>
    <form action="index.php" method="post">

        <div id="data">
            <label>Investment Amount:</label>
            <input type="text" name="investment"
                   value="<?php echo $investment; ?>"/><br />

            <label>Yearly Interest Rate:</label>
            <input type="text" name="interest_rate"
                   value="<?php echo $interest_rate; ?>"/><br />

            <label>Number of Years:</label>
            <input type="text" name="years"
                   value="<?php echo $years; ?>"/><br />
        </div>

        <div id="buttons">
            <label>&nbsp;</label>
            <input type="submit" value="Calculate"/><br />
        </div>

    </form>
    </div>
</body>
</html>