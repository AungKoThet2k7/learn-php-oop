<?php

$serverName = "localhost";
$username = "akt";
$password = "root";
$dbname = "wad_school";

$conn = new mysqli($serverName, $username, $password, $dbname);

// print_r($conn);

$sql = "SELECT * FROM courses";
$query = $conn->query($sql);
$row = $query->fetch_object();

print_r($row->fee);

// print_r($query);