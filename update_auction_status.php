<?php
// Database configuration
include 'db_config.php';

header('Content-Type: application/json');

try {
    // Get input data
    $input = json_decode(file_get_contents('php://input'), true);

    if (isset($input['player_id'], $input['status'])) {
        $playerId = intval($input['player_id']);
        $status = $input['status'];

        // Find the maximum bid price for the given player_id
        $stmt = $pdo->prepare("SELECT team_id, bid_price AS max_bid_price FROM auction WHERE player_id = :player_id ORDER BY bid_price DESC LIMIT 1;");
        $stmt->execute(['player_id' => $playerId]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($result && $result['max_bid_price'] !== null) {
            $maxBidPrice = $result['max_bid_price'];
            $teamId = $result['team_id'];

            // Update the record with the maximum bid price for the player
            $updateStmt = $pdo->prepare("UPDATE auction SET status = :status WHERE player_id = :player_id AND bid_price = :max_bid_price");
            $updateStmt->execute(['status' => $status,'player_id' => $playerId,'max_bid_price' => $maxBidPrice]);

            $updatePlayersStmt = $pdo->prepare("UPDATE players SET team_id = :team_id WHERE id = :player_id");
            $updatePlayersStmt->execute(['team_id' => $teamId,'player_id' => $playerId]);

            echo json_encode(['success' => true, 'message' => 'Status updated successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'No bids found for the given player']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid input']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
