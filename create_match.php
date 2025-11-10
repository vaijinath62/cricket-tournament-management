<?php
// Include the DB connection configuration
include('db_config.php'); // Ensure your db_config.php file is correct

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Collect and sanitize form data
    $team1_id = $_POST['team1'];
    $team2_id = $_POST['team2'];
    $overs = $_POST['overs'];
    $bowler_quota = $_POST['bowler_quota'];
    $powerplayOvers = $_POST['powerplayOvers'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $status = 'Upcoming';

    try {
        // Prepare SQL query to insert data into the database
        $query = "INSERT INTO matches (team1_id, team2_id, overs, bowler_quota, powerplayOvers, match_date, match_time, status) 
                  VALUES (:team1_id, :team2_id, :overs, :bowler_quota, :powerplayOvers, :date, :time, :status)";
        
        $stmt = $pdo->prepare($query);
        
        // Bind parameters to the SQL query
        $stmt->bindParam(':team1_id', $team1_id);
        $stmt->bindParam(':team2_id', $team2_id);
        $stmt->bindParam(':overs', $overs);
        $stmt->bindParam(':bowler_quota', $bowler_quota);
        $stmt->bindParam(':powerplayOvers', $powerplayOvers);
        $stmt->bindParam(':date', $date);
        $stmt->bindParam(':time', $time);
        $stmt->bindParam(':status', $status);
        
        // Execute the query
        $stmt->execute();
        
        header("Location: matches.php"); // Replace 'success_page.php' with your desired redirect page
        exit();
    } catch (PDOException $e) {
        // Catch and display any errors that occur during the query
        echo "Error: " . $e->getMessage();
    }
} else {
    echo "No data submitted.";
}
?>
