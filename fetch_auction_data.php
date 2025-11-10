<?php
// Database configuration
include 'db_config.php';

header('Content-Type: application/json');

try {
    // Get player_id from URL query parameter
    $playerId = isset($_GET['id']) ? intval($_GET['id']) : 0;

    if ($playerId > 0) {
        // Prepare and execute the query to fetch auction data
        $stmt = $pdo->prepare(" SELECT auction.id, auction.team_id, auction.status, teams.team_name AS team_name, auction.bid_price, auction.created_at FROM auction 
                                JOIN teams ON auction.team_id = teams.id WHERE auction.player_id = :player_id ");
        $stmt->execute(['player_id' => $playerId]);

        // Fetch all results
        $auctionData = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if ($auctionData) {
            echo json_encode(['success' => true, 'auctionData' => $auctionData]);
        } else {
            echo json_encode(['success' => false, 'message' => 'No auction data found for this player']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid player ID']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

