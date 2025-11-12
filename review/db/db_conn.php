<?php
$userserver = "localhost";
$username = "root";
$password = "";
$userdb = "review.db";

//Create connection
$conn = new mysqli ($userserver, $username, $password, $userdb);


// Check connection
if ($conn->connect_error){
    die("Connection failed:" . $conn->connect_error);
}
?>