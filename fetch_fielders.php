<?php
include('db_config.php');

header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['team_id'])) {
    $team_id = $_POST['team_id'];

    try {
        $query = "SELECT id, full_name FROM players WHERE team_id = :team_id";
        $stmt = $pdo->prepare($query);
        $stmt->execute(['team_id' => $team_id]);
        $fielders = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode($fielders);
    } catch (PDOException $e) {
        echo json_encode(["error" => "Database error: " . $e->getMessage()]);
    }
} else {
    echo json_encode(["error" => "Invalid request"]);
}
?>
