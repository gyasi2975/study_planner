
<?php
// Database configuration
$host = 'localhost';
$dbname = 'study';
$username = 'root';
$password = '';

try {
    // First try to connect to the database
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    // If database doesn't exist, create it
    if ($e->getCode() == 1049) { // Unknown database error code
        $pdo_temp = new PDO("mysql:host=$host", $username, $password);
        $pdo_temp->exec("CREATE DATABASE $dbname");
        
        // Now connect again
        $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } else {
        die("Connection failed: " . $e->getMessage());
    }
}
?>