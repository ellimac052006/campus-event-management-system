<?php
$conn = new mysqli("localhost", "root", "", "campus_event_db");
if($conn->connect_error){
    die("Database connection failed: " . $conn->connect_error);
}
?>