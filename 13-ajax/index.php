<?php

require "db.php";

$connection = getConnection();

$company = "";
$role = "";
$status = "";
$appliedDate = "";
$link = "";
$salary = "";
$search = "";

$errors = [];

$allowedStatuses = [
    "applied",
    "interview",
    "offer",
    "rejected",
    "ghosted"
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Delete an application.

    if (isset($_POST["delete_id"])) {

        $id = filter_input(
            INPUT_POST,
            "delete_id",
            FILTER_VALIDATE_INT
        );

        if ($id === false || $id === null || $id <= 0) {
            exit("Invalid application ID.");
        }

        $sql = "DELETE FROM applications WHERE id = ?";

        $statement = $connection->prepare($sql);

        if (!$statement) {
            exit("Could not prepare the delete query.");
        }

        $statement->bind_param("i", $id);

        if (!$statement->execute()) {
            exit("Could not delete the application.");
        }

        header("Location: index.php", true, 303);
        exit;
    }

    // Get the submitted values.

    if (isset($_POST["company"]) && is_string($_POST["company"])) {
        $company = trim($_POST["company"]);
    }

    if (isset($_POST["role"]) && is_string($_POST["role"])) {
        $role = trim($_POST["role"]);
    }

    if (isset($_POST["status"]) && is_string($_POST["status"])) {
        $status = $_POST["status"];
    }

    if (isset($_POST["appliedDate"]) && is_string($_POST["appliedDate"])) {
        $appliedDate = $_POST["appliedDate"];
    }

    if (isset($_POST["link"]) && is_string($_POST["link"])) {
        $link = trim($_POST["link"]);
    }

    if (isset($_POST["salary"]) && is_string($_POST["salary"])) {
        $salary = $_POST["salary"];
    }

    // Validate the form.

    if ($company === "") {
        $errors["company"] = "Company is required.";
    }

    if ($role === "") {
        $errors["role"] = "Role is required.";
    }

    if (!in_array($status, $allowedStatuses, true)) {
        $errors["status"] = "Invalid status.";
    }

    if (empty($appliedDate)) {
        $errors["appliedDate"] = "Applied date is required.";
    }

    if ($link !== "" && filter_var($link, FILTER_VALIDATE_URL) === false) {
        $errors["link"] = "Invalid URL.";
    }

    $salaryNumber = filter_input(
        INPUT_POST,
        "salary",
        FILTER_VALIDATE_FLOAT
    );

    if (
        $salaryNumber === false ||
        $salaryNumber === null ||
        $salaryNumber <= 0 ||
        $salaryNumber > 9999999999.99
    ) {

        $errors["salary"] = "Enter a valid positive salary.";
    }

    // Insert an application.

    if (empty($errors)) {

        $sql = "INSERT INTO applications
                (company, role, status, appliedDate, link, salary)
                VALUES (?, ?, ?, ?, ?, ?)";

        $statement = $connection->prepare($sql);

        if (!$statement) {
            exit("Could not prepare the insert query.");
        }

        $statement->bind_param(
            "sssssd",
            $company,
            $role,
            $status,
            $appliedDate,
            $link,
            $salaryNumber
        );

        if (!$statement->execute()) {
            exit("Could not save the application.");
        }

        header("Location: index.php", true, 303);
        exit;
    }
}

// Read the search parameter.

if (isset($_GET["search"]) && is_string($_GET["search"])) {
    $search = trim($_GET["search"]);
}

if ($search === "") {

    $sql = "SELECT * FROM applications ORDER BY id";

    $statement = $connection->prepare($sql);

    if (!$statement) {
        exit("Could not prepare the query.");
    }

} else {

    $sql = "SELECT * FROM applications
            WHERE company = ?
            ORDER BY id";

    $statement = $connection->prepare($sql);

    if (!$statement) {
        exit("Could not prepare the search query.");
    }

    $statement->bind_param("s", $search);
}

if (!$statement->execute()) {
    exit("Could not execute the query.");
}

$result = $statement->get_result();


if ($result === false) {
    exit("Could not load the applications.");
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Application Tracker - Prepared Statements</title>

    <style>
        table {
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid black;
            padding: 8px;
        }

        .error {
            color: red;
        }
    </style>
</head>

<body>

    <h1>Job Applications</h1>

    <h2>Search Applications</h2>

    <form action="index.php" method="get">

        <label for="search">Company:</label>

        <input type="text" id="search" name="search" value="<?php echo htmlspecialchars($search); ?>"
            placeholder="Company name">

        <button type="submit">Search</button>

        <a href="index.php">Show all</a>

    </form>

    <p>
        Applications found:
        <?php echo mysqli_num_rows($result); ?>
    </p>

    <table>

        <thead>
            <tr>
                <th>Company</th>
                <th>Role</th>
                <th>Status</th>
                <th>Applied Date</th>
                <th>Link</th>
                <th>Salary (€)</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>

            <?php

            while ($app = mysqli_fetch_assoc($result)) {

                echo "<tr>";

                echo "<td>" . htmlspecialchars($app["company"]) . "</td>";

                echo "<td>" . htmlspecialchars($app["role"]) . "</td>";

                echo "<td>" . htmlspecialchars($app["status"]) . "</td>";

                echo "<td>" . htmlspecialchars($app["appliedDate"]) . "</td>";

                echo "<td>" . htmlspecialchars((string) $app["link"]) . "</td>";

                echo "<td>" . htmlspecialchars((string) $app["salary"]) . "</td>";

                echo '<td>
                        <form action="index.php" method="post">
                            <input type="hidden" name="delete_id" value="'
                    . (int) $app["id"] . '">
                            <button type="submit">Delete</button>
                        </form>
                      </td>';

                echo "</tr>";
            }

            ?>

        </tbody>

    </table>

    <h2>Add Application</h2>

    <form action="index.php" method="post">

        <p>
            <label for="company">Company:</label>

            <input type="text" id="company" name="company" 
                value="<?php echo htmlspecialchars($company); ?>" required>

            <?php
            if (isset($errors["company"])) {
                echo '<span class="error">' . $errors["company"] . '</span>';
            }
            ?>
        </p>

        <p>
            <label for="role">Role:</label>

            <input type="text" id="role" name="role" value="<?php echo htmlspecialchars($role); ?>"
                required>

            <?php
            if (isset($errors["role"])) {
                echo '<span class="error">' . $errors["role"] . '</span>';
            }
            ?>
        </p>

        <p>
            <label for="status">Status:</label>

            <select id="status" name="status" required>

                <option value="">Select a status</option>

                <option value="applied" <?php if ($status === "applied") {
                    echo "selected";
                } ?>>
                    Applied
                </option>

                <option value="interview" <?php if ($status === "interview") {
                    echo "selected";
                } ?>>
                    Interview
                </option>

                <option value="offer" <?php if ($status === "offer") {
                    echo "selected";
                } ?>>
                    Offer
                </option>

                <option value="rejected" <?php if ($status === "rejected") {
                    echo "selected";
                } ?>>
                    Rejected
                </option>

                <option value="ghosted" <?php if ($status === "ghosted") {
                    echo "selected";
                } ?>>
                    Ghosted
                </option>

            </select>

            <?php
            if (isset($errors["status"])) {
                echo '<span class="error">' . $errors["status"] . '</span>';
            }
            ?>
        </p>

        <p>
            <label for="appliedDate">Applied Date:</label>

            <input type="date" id="appliedDate" name="appliedDate" value="<?php echo htmlspecialchars($appliedDate); ?>"
                required>

            <?php
            if (isset($errors["appliedDate"])) {
                echo '<span class="error">' . $errors["appliedDate"] . '</span>';
            }
            ?>
        </p>

        <p>
            <label for="link">Link:</label>

            <input type="url" id="link" name="link" value="<?php echo htmlspecialchars($link); ?>">

            <?php
            if (isset($errors["link"])) {
                echo '<span class="error">' . $errors["link"] . '</span>';
            }
            ?>
        </p>

        <p>
            <label for="salary">Salary Expectation (€):</label>

            <input type="number" id="salary" name="salary" step="100" value="<?php echo htmlspecialchars($salary); ?>"
                required>

            <?php
            if (isset($errors["salary"])) {
                echo '<span class="error">' . $errors["salary"] . '</span>';
            }
            ?>
        </p>

        <button type="submit">Add Application</button>

    </form>

</body>

</html>