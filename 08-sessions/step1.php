
<?php

session_start();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Select Status</title>
</head>
<body>

    <h1>Step 1 - Select a Status</h1>

    <form action="step2.php" method="post">

        <p>
            <button type="submit" name="status" value="applied">
                Applied
            </button>
        </p>

        <p>
            <button type="submit" name="status" value="interview">
                Interview
            </button>
        </p>

        <p>
            <button type="submit" name="status" value="offer">
                Offer
            </button>
        </p>

        <p>
            <button type="submit" name="status" value="rejected">
                Rejected
            </button>
        </p>

        <p>
            <button type="submit" name="status" value="ghosted">
                Ghosted
            </button>
        </p>

    </form>

</body>
</html>
