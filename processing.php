<?php
mysqli_report(MYSQLI_REPORT_OFF);
include __DIR__ . "/conn.php";

function showResult($title, $message, $statusCode)
{
    http_response_code($statusCode);
    echo '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>' . htmlspecialchars($title, ENT_QUOTES, 'UTF-8') . ' | Eyob Masresha</title>
</head>
<body>
    <main class="contact-content">
        <h1>' . htmlspecialchars($title, ENT_QUOTES, 'UTF-8') . '</h1>
        <p>' . htmlspecialchars($message, ENT_QUOTES, 'UTF-8') . '</p>
        <p><a href="contact.html">Return to the contact form</a></p>
    </main>
</body>
</html>';
}

if ($_SERVER["REQUEST_METHOD"] !== "POST" || !isset($_POST["reg"])) {
    showResult("Invalid request", "Please submit the contact form.", 405);
    exit;
}

$name = isset($_POST["name"]) && is_string($_POST["name"]) ? trim($_POST["name"]) : "";
$email = isset($_POST["email"]) && is_string($_POST["email"]) ? trim($_POST["email"]) : "";
$message = isset($_POST["message"]) && is_string($_POST["message"]) ? trim($_POST["message"]) : "";
$nameLength = preg_match_all('/./us', $name);
$messageLength = preg_match_all('/./us', $message);

if ($nameLength === false || $nameLength < 2 || $nameLength > 100) {
    showResult("Invalid form", "Name must be between 2 and 100 characters.", 422);
    exit;
}

if (strlen($email) > 254 || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
    showResult("Invalid form", "Please enter a valid email address.", 422);
    exit;
}

if ($messageLength === false || $messageLength < 10 || $messageLength > 10000) {
    showResult("Invalid form", "Message must be between 10 and 10,000 characters.", 422);
    exit;
}

if (!mysqli_select_db($connection, "personal_website")) {
    error_log("Contact form database error: " . mysqli_error($connection));
    showResult("Database not ready", "Open db.php once to create the database and table.", 500);
    exit;
}

$statement = mysqli_prepare(
    $connection,
    "INSERT INTO contact_messages (name, email, message) VALUES (?, ?, ?)"
);

if (!$statement) {
    error_log("Contact form database error: " . mysqli_error($connection));
    showResult("Unable to send message", "Please try again later.", 500);
    exit;
}

if (!mysqli_stmt_bind_param($statement, "sss", $name, $email, $message)) {
    error_log("Contact form database error: " . mysqli_stmt_error($statement));
    showResult("Unable to send message", "Please try again later.", 500);
    exit;
}

if (!mysqli_stmt_execute($statement)) {
    error_log("Contact form database error: " . mysqli_stmt_error($statement));
    showResult("Unable to send message", "Please try again later.", 500);
    exit;
}

mysqli_stmt_close($statement);
showResult("Message sent", "Thank you for contacting me. Your message has been received.", 200);
