<?php
$host = 'localhost';
// $dbname = 'u307981226_shevgaon_sport';
// $username = 'u307981226_shevgaon_sport';
// $password = 'Shevgaon@62';

$dbname = 'shevgaon_sports';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}

// $base_url = "https://shevgaonsports.com/uploads/photos/";
// $base_url2 = "https://shevgaonsports.com/images/";

$base_url = "http://localhost/shevgaon%20cricket/uploads/photos/";
$base_url2 = "http://localhost/shevgaon%20cricket/images/";




$ad1 = '';

$ad2 = '';

$ad3 = '';

?>

