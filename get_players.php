<?php
// Include the db_config file to establish a connection
include('db_config.php');

// Check if the team_id is set in the request
if (isset($_GET['team_id'])) {
    $teamId = $_GET['team_id'];  // Get the team_id from the URL

    try {
        // Prepare the SQL query to fetch players for the specific team_id
        $stmt = $pdo->prepare("SELECT * FROM players WHERE team_id = :team_id");
        $stmt->bindParam(':team_id', $teamId, PDO::PARAM_INT);
        $stmt->execute();

        // Fetch all players matching the team_id
        $players = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Return the players as a JSON response
        echo json_encode(['players' => $players]);

    } catch (PDOException $e) {
        // Handle any errors during the database query
        echo json_encode(['error' => 'Database query failed: ' . $e->getMessage()]);
    }
} else {
    // If team_id is not provided, return an error message
    echo json_encode(['error' => 'team_id is required']);
}
?>
