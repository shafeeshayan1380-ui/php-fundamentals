
<?php

session_start();

$company = "";
$role = "";
$status = "";
$appliedDate = "";
$link = "";
$salary = "";

$errors = [];
$formSubmitted = false;

$allowedStatuses = [
    "applied",
    "interview",
    "offer",
    "rejected",
    "ghosted"
];

// Read the cookie when the page opens.

if ($_SERVER["REQUEST_METHOD"] === "GET") {

    if (isset($_COOKIE["last_status"])) {

        if (in_array($_COOKIE["last_status"], $allowedStatuses, true)) {
            $status = $_COOKIE["last_status"];
        }
    }
}

// Process the submitted form.

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (isset($_POST["company"]) && is_string($_POST["company"])) {
        $company = $_POST["company"];
    }

    if (isset($_POST["role"]) && is_string($_POST["role"])) {
        $role = $_POST["role"];
    }

    if (isset($_POST["status"]) && is_string($_POST["status"])) {
        $status = $_POST["status"];
    }

    if (isset($_POST["appliedDate"]) && is_string($_POST["appliedDate"])) {
        $appliedDate = $_POST["appliedDate"];
    }

    if (isset($_POST["link"]) && is_string($_POST["link"])) {
        $link = $_POST["link"];
    }

    if (isset($_POST["salary"]) && is_string($_POST["salary"])) {
        $salary = $_POST["salary"];
    }

    // Validate company.

    if (trim($company) === "") {
        $errors["company"] = "Company is required.";
    }

    // Validate role.

    if (trim($role) === "") {
        $errors["role"] = "Role is required.";
    }

    // Validate status.

    if (!in_array($status, $allowedStatuses, true)) {
        $errors["status"] = "Invalid status.";
    } else {

        // Save the status in a cookie for 7 days.

        setcookie("last_status", $status, time() + 7 * 24 * 60 * 60);

        // Save the same status in the session.

        $_SESSION["last_status"] = $status;
    }

    // Validate applied date.

    if (empty($appliedDate)) {
        $errors["appliedDate"] = "Applied date is required.";
    }

    // Validate salary.

    $salaryNumber = filter_input(
        INPUT_POST,
        "salary",
        FILTER_VALIDATE_FLOAT
    );

    if ($salaryNumber === false || $salaryNumber === null || $salaryNumber <= 0) {
        $errors["salary"] = "Salary must be a positive number.";
    }

    if (empty($errors)) {
        $formSubmitted = true;
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Application - Cookies and Sessions</title>

    <style>
        .error {
            color: red;
        }
    </style>
</head>
<body>

    <h1>Add Application</h1>

    <form action="index.php" method="post">

        <p>
            <label for="company">Company:</label>

            <input type="text"
                   id="company"
                   name="company"
                   value="<?php echo htmlspecialchars($company); ?>"
                   required>

            <?php
            if (isset($errors["company"])) {
                echo '<span class="error">' . $errors["company"] . '</span>';
            }
            ?>
        </p>

        <p>
            <label for="role">Role:</label>

            <input type="text"
                   id="role"
                   name="role"
                   value="<?php echo htmlspecialchars($role); ?>"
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

                <option value="applied"
                    <?php if ($status === "applied") { echo "selected"; } ?>>
                    Applied
                </option>

                <option value="interview"
                    <?php if ($status === "interview") { echo "selected"; } ?>>
                    Interview
                </option>

                <option value="offer"
                    <?php if ($status === "offer") { echo "selected"; } ?>>
                    Offer
                </option>

                <option value="rejected"
                    <?php if ($status === "rejected") { echo "selected"; } ?>>
                    Rejected
                </option>

                <option value="ghosted"
                    <?php if ($status === "ghosted") { echo "selected"; } ?>>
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

            <input type="date"
                   id="appliedDate"
                   name="appliedDate"
                   value="<?php echo htmlspecialchars($appliedDate); ?>"
                   required>

            <?php
            if (isset($errors["appliedDate"])) {
                echo '<span class="error">' . $errors["appliedDate"] . '</span>';
            }
            ?>
        </p>

        <p>
            <label for="link">Link:</label>

            <input type="url"
                   id="link"
                   name="link"
                   value="<?php echo htmlspecialchars($link); ?>">
        </p>

        <p>
            <label for="salary">Salary Expectation (€):</label>

            <input type="number"
                   id="salary"
                   name="salary"
                   step="any"
                   value="<?php echo htmlspecialchars($salary); ?>"
                   required>

            <?php
            if (isset($errors["salary"])) {
                echo '<span class="error">' . $errors["salary"] . '</span>';
            }
            ?>
        </p>

        <button type="submit">Add Application</button>

    </form>

    <?php

    if ($formSubmitted) {
        echo "<h2>Submitted Application</h2>";
        echo "<p>Company: " . htmlspecialchars($company) . "</p>";
        echo "<p>Role: " . htmlspecialchars($role) . "</p>";
        echo "<p>Status: " . htmlspecialchars($status) . "</p>";
        echo "<p>Applied Date: " . htmlspecialchars($appliedDate) . "</p>";
        echo "<p>Link: " . htmlspecialchars($link) . "</p>";
        echo "<p>Salary Expectation: " . htmlspecialchars($salary) . " €</p>";
    }

    ?>

    <hr>

    <h2>Cookie and Session</h2>

    <?php

    if (isset($_COOKIE["last_status"]) && is_string($_COOKIE["last_status"])) {
        echo "<p>Cookie value: " . htmlspecialchars($_COOKIE["last_status"]) . "</p>";
    } else {
        echo "<p>Cookie value: Not set</p>";
    }

    if (isset($_SESSION["last_status"])) {
        echo "<p>Session value: " . htmlspecialchars($_SESSION["last_status"]) . "</p>";
    } else {
        echo "<p>Session value: Not set</p>";
    }

    ?>

    <a href="index.php">Open form again</a>

</body>
</html>
