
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

// Store the selected status in the session.

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!isset($_POST["status"])) {
        header("Location: step1.php");
        exit;
    }

    if (!in_array($_POST["status"], array_keys($applications), true)) {
        header("Location: step1.php");
        exit;
    }

    $_SESSION["status"] = $_POST["status"];

    unset($_SESSION["company"]);

}

// Check whether the session contains a status.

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

$companies = $applications[$status];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Select Company</title>
</head>
<body>

    <h1>Step 2 - Select a Company</h1>

    <p>
        Selected Status:
        <?php echo htmlspecialchars($status); ?>
    </p>

    <form action="step3.php" method="post">

        <?php

        foreach ($companies as $company) {

            echo '<p><button type="submit" name="company" value="'
                 . htmlspecialchars($company) . '">'
                 . htmlspecialchars($company)
                 . '</button></p>';
        }

        ?>

    </form>

    <a href="step1.php">Back</a>

</body>
</html>
