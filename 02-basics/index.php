<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Variables, Strings and Comparisons</h1>
    <?php 
    $company = "CHECK24";
    $role = "DevOps Entwickler";
    $status = "offer";
    $appliedDate = "2026-11-14";
    ?>

    <h2>Job Application</h2>

    <p>
        <?php echo "I applied to $company for the position of
    $role on $applieddate. The current status is $status.";
    ?>
    </p>

     <p>
        <?php
        echo "I applied to " . $company . " for the position of " . $role . " on " . $appliedDate . ". The current status is " . $status . ".";
        ?>
    </p>

    <h2>Comparisons</h2>

     <pre>
<?php
// Prediction: true
echo '1. 0 == "0": ';
var_dump(0 == "0");

// Prediction: false
echo '2. "1" === 1: ';
var_dump("1" === 1);

// Prediction: false
echo '3. "10" == "010": ';
var_dump("10" == "010");

// Prediction: true
echo '4. 0 == "": ';
var_dump(0 == "");

// Prediction: false
echo '5. true == "false": ';
var_dump(true == "false");

// Prediction: true
echo '6. 5 === 5: ';
var_dump(5 === 5);
?>
    </pre>


</body>
</html>