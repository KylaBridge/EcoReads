<?php

$host = "localhost";
$user = "root";
$password = "heb7EvYKZGpu";
$database = "blog_db";

$conn = new mysqli($host, $user, $password, $database);

if($conn->connect_error){
    die("Connectoin failed: " .$conn->connect_error);
}
?>