<?php
// Database configuration
include 'db_config.php';

header('Content-Type: application/json');

try {
    // Get the JSON payload
    $input = json_decode(file_get_contents('php://input'), true);

    // Validate the input
    if (isset($input['team_id'], $input['player_id'], $input['base_price'])) {
        $teamId = intval($input['team_id']);
        $playerId = intval($input['player_id']);
        $basePrice = intval($input['base_price']);
        $status = 'OnGoing';
        
        if($teamId == 0){ $increment = 0; } else {
        $increment = ($basePrice < 100000) ? 10000 : 50000; }

        // Check if there is a previous bid for the player
        $stmt = $pdo->prepare("SELECT MAX(bid_price) AS max_bid_price FROM auction WHERE player_id = :player_id");
        $stmt->execute(['player_id' => $playerId]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        // Calculate the new bid price
        $newBidPrice = ($result && $result['max_bid_price'] !== null) 
            ? $result['max_bid_price'] + $increment 
            : $basePrice + $increment;

        // Insert the new bid record
        $insertStmt = $pdo->prepare("INSERT INTO auction (team_id, player_id, bid_price, status, created_at) VALUES (:team_id, :player_id, :bid_price, :status, NOW())");
        $insertStmt->execute([
            'team_id' => $teamId,
            'player_id' => $playerId,
            'status' => $status,
            'bid_price' => $newBidPrice
        ]);

        echo json_encode(['success' => true, 'message' => 'Bid inserted successfully', 'new_bid_price' => $newBidPrice]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid input']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
