<?php
include 'db_connect.php'; // Include database connection

if (isset($_POST['team_id'])) {
    $team_id = $_POST['team_id'];

    // Fetch players from the database
    $query = "SELECT id, full_name FROM players WHERE team_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $team_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $players = [];
    while ($row = $result->fetch_assoc()) {
        $players[] = ['id' => $row['id'], 'name' => $row['player_name']];
    }

    echo json_encode($players);
}
?>
