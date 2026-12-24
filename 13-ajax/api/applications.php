<?php

require_once __DIR__ . "/../db.php";

$connection = getConnection();

header("Content-Type: application/json");


$sql = "SELECT * FROM applications";

$result = mysqli_query($connection, $sql);

if (!$result) {
    error_log($connection->error);
    http_response_code(500);
    echo json_encode(["error" => "Database query failed."]);
    exit;
}

$applications = [];

while ($row = mysqli_fetch_assoc($result)) {
    $applications[] = $row;
}

echo json_encode($applications);

mysqli_close($connection);