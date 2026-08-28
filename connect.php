<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "quiz";

$conn = new mysqli($host,$user,$pass,$db);

if($conn->connect_error)
    {
        die("bazas ver vukavshirdebi" . $conn->connect_error);
    }
?>