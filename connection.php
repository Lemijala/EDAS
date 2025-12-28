<?php
$servername = "localhost";  // MySQL server on local machine
$username = "root";          // default XAMPP user
$password = "";              // default XAMPP password is empty
$dbname = "edoc";            // your database name

$database = new mysqli($servername, $username, $password, $dbname);

if ($database->connect_error) {
    die("Connection failed: " . $database->connect_error);
}
?>
