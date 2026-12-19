
<?php

function getConnection() {

    mysqli_report(MYSQLI_REPORT_OFF);

    $connection = @new mysqli(
        "127.0.0.1",
        "root",
        "",
        "tracker"
    );

    if ($connection->connect_error) {
        error_log($connection->connect_error);
        http_response_code(503);
        exit("Database is unavailable. Please try again later.");
    }

    if (!$connection->set_charset("utf8mb4")) {
        error_log($connection->error);
        exit("Database configuration error.");
    }

    return $connection;
}
