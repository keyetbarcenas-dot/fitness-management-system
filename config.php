<?php
// config.php - Central database configuration

$servername = "localhost";
$db_username = "root";
$db_password = ""; 
$dbname = "halo_fitness_db";

// Secret pepper for password hashing (keep this value secret and outside version control in production)
$pepper = "S3cUr3P3pp3r!2025";

function connect_db() {
    global $servername, $db_username, $db_password, $dbname;
    $conn = new mysqli($servername, $db_username, $db_password, $dbname);

    if ($conn->connect_error) {
        die("<h2>Database Connection Failed</h2><p>Please check your server settings.</p>");
    }
    return $conn;
}
?>
