
<?php

$formSubmitted = isset(
    $_GET["company"],
    $_GET["role"],
    $_GET["status"],
    $_GET["appliedDate"]
);

if ($formSubmitted) {
    $company = $_GET["company"];
    $role = $_GET["role"];
    $status = $_GET["status"];
    $appliedDate = $_GET["appliedDate"];

    if (empty($_GET["link"])) {
        $link = "";
    } else {
        $link = $_GET["link"];
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Application Details - GET</title>
</head>
<body>

    <h1>Application Details</h1>

    <?php

    if ($formSubmitted) {
        echo "<p>Company: " . htmlspecialchars($company) . "</p>";
        echo "<p>Role: " . htmlspecialchars($role) . "</p>";
        echo "<p>Status: " . htmlspecialchars($status) . "</p>";
        echo "<p>Applied Date: " . htmlspecialchars($appliedDate) . "</p>";
        echo "<p>Link: " . htmlspecialchars($link) . "</p>";
    } else {
        echo "<p>No application data was submitted.</p>";
    }

    ?>

    <a href="form.html">Back to form</a>

</body>
</html>
