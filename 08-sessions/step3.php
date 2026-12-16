
<?php

session_start();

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

// Check whether a status exists.

if (!isset($_SESSION["status"])) {
    header("Location: step1.php");
    exit;
}

$status = $_SESSION["status"];

// Validate the status.

if (!in_array($status, array_keys($applications), true)) {
    header("Location: step1.php");
    exit;
}

// Store the selected company in the session.

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!isset($_POST["company"])) {
        header("Location: step1.php");
        exit;
    }

    if (!in_array($_POST["company"], $applications[$status], true)) {
        header("Location: step1.php");
        exit;
    }

    $_SESSION["company"] = $_POST["company"];


}

// Check whether a company exists.

if (!isset($_SESSION["company"])) {
    header("Location: step1.php");
    exit;
}

$company = $_SESSION["company"];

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

    <a href="reset.php">Start over</a>

</body>
</html>
