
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

// Check whether the status was submitted.

if (!isset($_GET["status"])) {
    header("Location: step1.php");
    exit;
}

$status = $_GET["status"];

// Check whether the status is valid.

if (!in_array($status, array_keys($applications), true)) {
    header("Location: step1.php");
    exit;
}

// Get the companies with the selected status.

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

    <?php

    foreach ($companies as $company) {

        $url = "step3.php?status=" . urlencode($status)
             . "&company=" . urlencode($company);

        echo '<p><a href="' . htmlspecialchars($url) . '">'
             . htmlspecialchars($company)
             . '</a></p>';
    }

    ?>

    <a href="step1.php">Back</a>

</body>
</html>
