<?php
mysqli_report(MYSQLI_REPORT_OFF);
include __DIR__ . "/conn.php";

$qry = "CREATE DATABASE IF NOT EXISTS personal_website";
$res = mysqli_query($connection, $qry);

if ($res) {
    if (mysqli_select_db($connection, "personal_website")) {
        $table = "CREATE TABLE IF NOT EXISTS contact_messages (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            email VARCHAR(254) NOT NULL,
            message TEXT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )";
        $tableResult = mysqli_query($connection, $table);

        if ($tableResult) {
            echo "Database and contact table created successfully.";
        } else {
            echo "Error creating contact table: " . mysqli_error($connection);
        }
    } else {
        echo "Error selecting database: " . mysqli_error($connection);
    }
} else {
    echo "Error in creating a database: " . mysqli_error($connection);
}
