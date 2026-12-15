
<?php

$applications = [
    "applied" => [
        "R+V",
        "C24 Bank",
        "DB Cargo",
        "Seibert Group",
        "IHK Rheinhessen"
    ],

    "interview" => [
        "Aareal Bank",
        "iC-Haus"
    ],

    "offer" => [
        "CHECK24"
    ],

    "rejected" => [
        "Deloitte",
        "Mainzer Mobilität"
    ],

    "ghosted" => [
        "Computerra"
    ]
];

// Check whether both parameters exist.

if (!isset($_GET["status"], $_GET["company"])) {
    header("Location: step1.php");
    exit;
}

$status = $_GET["status"];
$company = $_GET["company"];

// Validate the status.

if (!in_array($status, array_keys($applications), true)) {
    header("Location: step1.php");
    exit;
}

// Validate the company.

if (!in_array($company, $applications[$status], true)) {
    header("Location: step1.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Application Summary</title>
</head>
<body>

    <h1>Step 3 - Application Summary</h1>

    <?php

    echo "<p>Status: " . htmlspecialchars($status) . "</p>";

    echo "<p>Company: " . htmlspecialchars($company) . "</p>";

    ?>

    <a href="step1.php">Start Again</a>

</body>
</html>
