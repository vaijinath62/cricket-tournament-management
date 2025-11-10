<?php
// Database configuration (replace with your actual db connection)
include 'db_config.php'; 

// Set headers for SSE (Server-Sent Events)
header('Content-Type: text/event-stream');
header('Cache-Control: no-cache');
header('Connection: keep-alive');

// Check if player_id is provided in the query string
$playerId = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($playerId > 0) {
    // Initialize last known auction ID (you can also store this in a database or a file)
    $lastAuctionId = 0;

    while (true) {
        // Query to fetch new auction data for the given player
        $stmt = $pdo->prepare("SELECT auction.team_id, auction.status, teams.team_name, auction.bid_price, auction.created_at 
                               FROM auction
                               JOIN teams ON auction.team_id = teams.id
                               WHERE auction.player_id = :player_id AND auction.id > :lastAuctionId");
        $stmt->execute(['player_id' => $playerId, 'lastAuctionId' => $lastAuctionId]);

        // Fetch the new auction data
        $auctionData = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if ($auctionData) {
            // Update the last auction ID
            $lastAuctionId = max(array_column($auctionData, 'id'));

            // Send the new data to the client in SSE format
            echo "data: " . json_encode(['success' => true, 'auctionData' => $auctionData]) . "\n\n";
            flush();
        }

        // Wait for a while before checking again (avoid hammering the server)
        sleep(2); // Poll every 2 seconds
    }
} else {
    // If no valid player ID is provided, send an error message
    echo "data: " . json_encode(['success' => false, 'message' => 'Invalid player ID']) . "\n\n";
    flush();
}
?>
