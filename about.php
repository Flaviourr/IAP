<?php
date_default_timezone_set('Africa/Nairobi');
print "Hello World!";
print "<br>";
print "Today is " .date("l, F jS, Y H:i:s"). ".";

// Create database connection
$servername = "localhost";
$username = "root"; // default username is usually root
$password = 'password'; //your database password
$dbname = "database"; //your database name

$conn = new mysqli($servername, $unsername, $password, $dbname);

//chech connection
if($conn->connect_error){
    die("Connection failed: " . $conn->connection_error);
}
echo "Connected Successfully";
//when connecting to the database or running a project, always restert the Apache24 service
?>