<?php
// Database configuration
include 'db_config.php';

header('Content-Type: application/json');

try {
    // Query to check if there is any auction data in the table
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM auction");
    $stmt->execute();

    // Get the count of 'OnGoing' auctions
    $auctionCount = $stmt->fetchColumn();

    if ($auctionCount > 0) {
        // If there are 'OnGoing' auctions, return success
        echo json_encode(['success' => true, 'message' => 'There are ongoing auctions.']);
    } else {
        // If there are no 'OnGoing' auctions, return failure
        echo json_encode(['success' => false, 'message' => 'No ongoing auctions found.']);
    }

} catch (Exception $e) {
    // In case of error, return error message
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
