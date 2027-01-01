<?php
$host = "localhost";
$un = "root";
$pw = "";
$connection = mysqli_connect($host, $un, $pw);

if (!$connection) {
   die("Cannot connect to MySQL. Check that MySQL is running in XAMPP.");
}
