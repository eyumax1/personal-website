<?php
$host = "localhost";
$un = "root";
$pw = "";
$connection = mysqli_connect($host, $un, $pw);

if (!$connection) {
    die("Cannot connect to MySQL. Start MySQL in the XAMPP Control Panel.");
}
    else if($connection)
 {
 	echo "Sucessfully connected";
 }
 else
 	{ 
	echo "Error in connection".mysqli_error($connection);
 		}

?>
