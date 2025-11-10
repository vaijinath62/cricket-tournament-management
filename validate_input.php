<?php
// Database connection
$host = "localhost";
$username = "u307981226_shevgaon_sport";
$password = "Shevgaon@62";
$dbname = "u307981226_shevgaon_sport";

$conn = mysqli_connect($host, $username, $password, $dbname);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Get the request type and input
$type = $_POST['type'];
$response = ['exists' => false];

if ($type === 'aadhar') {
    $aadharNo = mysqli_real_escape_string($conn, $_POST['aadharNo']);
    $query = "SELECT COUNT(*) AS count FROM players WHERE aadhar_no = '$aadharNo'";
    $result = mysqli_query($conn, $query);
    $data = mysqli_fetch_assoc($result);
    if ($data['count'] > 0) {
        $response['exists'] = true;
    }
}

if ($type === 'mobile') {
    $mobile = mysqli_real_escape_string($conn, $_POST['mobile']);
    $query2 = "SELECT COUNT(*) AS count FROM players WHERE mobile = '$mobile'";
    $result2 = mysqli_query($conn, $query2);
    $data2 = mysqli_fetch_assoc($result2);
    if ($data2['count'] > 0) {
        $response['exists'] = true;
    }
}

// Return JSON response
echo json_encode($response);

// Close connection
mysqli_close($conn);
?>
