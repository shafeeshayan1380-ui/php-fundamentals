<?php

require_once __DIR__ . "/../db.php";

header("Content-Type: application/json");
header("Cache-Control: no-store");

$company = trim((string) filter_input(INPUT_GET, "company"));
$role = trim((string) filter_input(INPUT_GET, "role"));
$status = filter_input(INPUT_GET, "status");
$appliedDate = filter_input(INPUT_GET, "appliedDate");
$link = trim((string) filter_input(INPUT_GET, "link"));
$salary = filter_input(INPUT_GET, "salary", FILTER_VALIDATE_FLOAT);

$allowedStatuses = [
    "applied",
    "interview",
    "offer",
    "rejected",
    "ghosted"
];

$error = [];


// Validate the input.

if ($company === "") {
    $error["company"] = "Company is required.";
}

if ($role === "") {
    $error["role"] = "Role is required.";
}

if (!in_array($status, $allowedStatuses, true)) {
    $error["status"] = "Invalid status.";
}

if (empty($appliedDate)) {
    $error["appliedDate"] = "Date is required.";
}

if ($link !== "" &&
    filter_var($link, FILTER_VALIDATE_URL) === false) {

    $error["link"] = "Invalid link.";
}

if ($salary === false ||
    $salary === null ||
    $salary <= 0 ||
    $salary > 9999999999.99) {

    $error["salary"] = "Enter a valid positive salary.";
}


// Return validation errors.

if (!empty($error)) {

    http_response_code(400);

    echo json_encode([
        "success" => false,
        "message" => implode(" ", $error)
    ]);

    exit;
}


// Connect to the database.

$connection = getConnection();

$sql = "INSERT INTO applications
        (company, role, status, appliedDate, link, salary)
        VALUES (?, ?, ?, ?, ?, ?)";

$statement = $connection->prepare($sql);

if ($statement === false) {

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Could not prepare the query."
    ]);

    exit;
}

$statement->bind_param(
    "sssssd",
    $company,
    $role,
    $status,
    $appliedDate,
    $link,
    $salary
);


// Execute the prepared statement.

if ($statement->execute()) {

    echo json_encode([
        "success" => true,
        "message" => "Application saved successfully."
    ]);

} else {

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Could not save the application."
    ]);
}

$statement->close();

mysqli_close($connection);