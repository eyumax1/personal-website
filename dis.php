<?php
mysqli_report(MYSQLI_REPORT_OFF);

$adminPassword = getenv("CONTACT_ADMIN_PASSWORD");
if ($adminPassword === false || $adminPassword === "") {
    http_response_code(503);
    exit("Set the CONTACT_ADMIN_PASSWORD environment variable to view submissions.");
}

$providedPassword = isset($_POST["password"]) && is_string($_POST["password"])
    ? $_POST["password"]
    : "";
$authenticated = $providedPassword !== "" && hash_equals($adminPassword, $providedPassword);

if (!$authenticated) {
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        http_response_code(403);
        $error = "Incorrect password.";
    } else {
        $error = "";
    }
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Contact Submissions</title>
    </head>
    <body>
        <h1>Contact Submissions</h1>
        <?php if ($error !== "") { echo "<p>" . htmlspecialchars($error, ENT_QUOTES, "UTF-8") . "</p>"; } ?>
        <form method="post">
            <label for="password">Admin password</label>
            <input id="password" type="password" name="password" required>
            <button type="submit">View submissions</button>
        </form>
    </body>
    </html>
    <?php
    exit;
}

include __DIR__ . "/conn.php";
if (!mysqli_select_db($connection, "personal_website")) {
    http_response_code(500);
    exit("Database is not ready. Open db.php once to create it.");
}

$result = mysqli_query(
    $connection,
    "SELECT id, name, email, message, created_at FROM contact_messages ORDER BY id DESC"
);
if (!$result) {
    error_log("Contact submissions query error: " . mysqli_error($connection));
    http_response_code(500);
    exit("Unable to load submissions.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Submissions</title>
    <style>
        table, th, td { border: 1px solid; border-collapse: collapse; padding: 8px; }
    </style>
</head>
<body>
    <h1>Contact Submissions</h1>
    <table>
        <tr><th>ID</th><th>Name</th><th>Email</th><th>Message</th><th>Received</th></tr>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo (int) $row["id"]; ?></td>
                <td><?php echo htmlspecialchars($row["name"], ENT_QUOTES, "UTF-8"); ?></td>
                <td><?php echo htmlspecialchars($row["email"], ENT_QUOTES, "UTF-8"); ?></td>
                <td><?php echo nl2br(htmlspecialchars($row["message"], ENT_QUOTES, "UTF-8")); ?></td>
                <td><?php echo htmlspecialchars($row["created_at"], ENT_QUOTES, "UTF-8"); ?></td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>
