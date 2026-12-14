
<?php

$apps = [
    [
        "company" => "R+V",
        "role" => "Software Developer",
        "status" => "applied",
        "appliedDate" => "2026-09-15",
        "link" => ""
    ],
    [
        "company" => "Aareal Bank",
        "role" => "IT Working Student",
        "status" => "interview",
        "appliedDate" => "2026-09-18",
        "link" => ""
    ],
    [
        "company" => "Deloitte",
        "role" => "IT Consultant",
        "status" => "rejected",
        "appliedDate" => "2026-09-20",
        "link" => ""
    ],
    [
        "company" => "C24 Bank",
        "role" => "Frontend Developer",
        "status" => "applied",
        "appliedDate" => "2026-09-22",
        "link" => ""
    ],
    [
        "company" => "iC-Haus",
        "role" => "Software Developer",
        "status" => "interview",
        "appliedDate" => "2026-09-24",
        "link" => ""
    ],
    [
        "company" => "DB Cargo",
        "role" => "IT Working Student",
        "status" => "applied",
        "appliedDate" => "2026-09-26",
        "link" => ""
    ],
    [
        "company" => "Mainzer Mobilität",
        "role" => "IT Support",
        "status" => "rejected",
        "appliedDate" => "2026-09-28",
        "link" => ""
    ],
    [
        "company" => "Seibert Group",
        "role" => "Web Developer",
        "status" => "applied",
        "appliedDate" => "2026-10-01",
        "link" => ""
    ],
    [
        "company" => "Computerra",
        "role" => "Software Developer",
        "status" => "ghosted",
        "appliedDate" => "2026-10-03",
        "link" => ""
    ],
    [
        "company" => "IHK Rheinhessen",
        "role" => "IT Working Student",
        "status" => "applied",
        "appliedDate" => "2026-10-05",
        "link" => ""
    ]
];

// Append one more application.
$apps[] = [
    "company" => "CHECK24",
    "role" => "DevOps Entwickler",
    "status" => "offer",
    "appliedDate" => "2026-11-14",
    "link" => ""
];

// Count the applications.
$appCount = count($apps);

// Create an array with sparse indexes.
$a = [0 => "a", 5 => "b"];

// Append a new value.
$a[] = "c";

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Job Applications</title>
</head>
<body>

    <h1>Job Applications</h1>

    <p>Total applications: <?php echo $appCount; ?></p>

    <table>
        <thead>
            <tr>
                <th>Company</th>
                <th>Role</th>
                <th>Status</th>
                <th>Applied Date</th>
                <th>Link</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($apps as $app): ?>
                <tr>
                    <td><?php echo htmlspecialchars($app["company"]); ?></td>
                    <td><?php echo htmlspecialchars($app["role"]); ?></td>
                    <td><?php echo htmlspecialchars($app["status"]); ?></td>
                    <td><?php echo htmlspecialchars($app["appliedDate"]); ?></td>
                    <td>
                        <?php
                        if ($app["link"] !== "") {
                            echo '<a href="' . htmlspecialchars($app["link"]) . '">View</a>';
                        } else {
                            echo "Not provided";
                        }
                        ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h2>Sparse Array</h2>

    <pre>
        <?php var_dump($a); ?>
    </pre>

    <p>Number of elements: <?php echo count($a); ?></p>

</body>
</html>
