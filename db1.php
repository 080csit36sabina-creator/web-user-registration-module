<?php

$hostname = 'localhost';
$database = 'student';
$username = 'root';
$password = '';

$connection = new mysqli($hostname, $username, $password, $database);

if ($connection->connect_error) {
    die("Something went wrong, not connected to db");
} else {
    echo "";
}
?>