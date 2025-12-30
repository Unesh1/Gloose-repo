<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "gloose_db";

$conn = new mysqli($host, $user, $pass, $dbname);

    die("Connection failed: " . $conn->connect_error);
}
