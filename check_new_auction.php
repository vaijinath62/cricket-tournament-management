<?php
include 'db_config.php';

header('Content-Type: application/json');

try {
    $auctionId = isset($_GET['id']) ? intval($_GET['id']) : 0;

    if ($auctionId > 0) {
        $stmt = $pdo->prepare("SELECT * FROM auction WHERE id > :auction_id");
        $stmt->execute(['auction_id' => $auctionId]);
        $auctionData = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($auctionData) {
            echo json_encode(['success' => true, 'data' => $auctionData]);
        } else {
            echo json_encode(['success' => false, 'message' => 'No team data found.']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid team ID.']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
