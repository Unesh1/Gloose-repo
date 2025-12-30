<?php
$host = "localhost";
$user = "root";
$pass = "";

// Connect to MySQL server (not selecting a DB yet)
$conn = new mysqli($host, $user, $pass);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Read the SQL file
$sql = file_get_contents('database.sql');

if (!$sql) {
    die("Error opening database.sql");
}

// Execute the SQL commands
if ($conn->multi_query($sql)) {
    echo "<h1>Database Setup Successful!</h1>";
    echo "<p>Database 'gloose_db' and table 'appointments' have been created.</p>";
    echo "<p><a href='index.php'>Go to Website</a></p>";
    
    // Cycle through results to clear buffer
    do {
        if ($res = $conn->store_result()) {
            $res->free();
        }
    } while ($conn->more_results() && $conn->next_result());
    
} else {
    echo "Error creating database: " . $conn->error;
}

$conn->close();
?>
