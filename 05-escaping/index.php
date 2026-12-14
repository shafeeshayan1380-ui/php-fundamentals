
<?php

$formSubmitted = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (isset(
        $_POST["company"],
        $_POST["role"],
        $_POST["status"],
        $_POST["appliedDate"]
    )) {
        $company = $_POST["company"];
        $role = $_POST["role"];
        $status = $_POST["status"];
        $appliedDate = $_POST["appliedDate"];

        if (empty($_POST["link"])) {
            $link = "";
        } else {
            $link = $_POST["link"];
        }

        $formSubmitted = true;
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Application - Escape Output</title>
</head>
<body>

    <h1>Add Application</h1>

    <form action="index.php" method="post">

        <p>
            <label for="company">Company:</label>
            <input type="text" id="company" name="company"
                   placeholder="Company name" required>
        </p>

        <p>
            <label for="role">Role:</label>
            <input type="text" id="role" name="role"
                   placeholder="Job title" required>
        </p>

        <p>
            <label for="status">Status:</label>
            <select id="status" name="status" required>
                <option value="">Select a status</option>
                <option value="applied">Applied</option>
                <option value="interview">Interview</option>
                <option value="offer">Offer</option>
                <option value="rejected">Rejected</option>
                <option value="ghosted">Ghosted</option>
            </select>
        </p>

        <p>
            <label for="appliedDate">Applied Date:</label>
            <input type="date" id="appliedDate"
                   name="appliedDate" required>
        </p>

        <p>
            <label for="link">Link:</label>
            <input type="url" id="link" name="link"
                   placeholder="https://example.com">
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
    }

    ?>

</body>
</html>
