<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include database connection
include 'db_config.php';

// Check if request is POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['action'])) {
        echo json_encode(["error" => "No action specified"]);
        exit;
    }

    $action = $_POST['action'];

    // Fetch Players (Excluding Current Strike & Non-Strike Players)
    if ($action === "fetch_players") {
        if (isset($_POST['match_id'], $_POST['data_team_id'])) {
            $match_id = intval($_POST['match_id']);
            $data_team_id = intval($_POST['data_team_id']);

            try {
                // Fetch match details
                $stmt = $pdo->prepare("SELECT team1_id, team2_id, team1_11, team2_11, strike_player, non_strike_player 
                FROM matches WHERE id = ?");
                $stmt->execute([$match_id]);
                $match = $stmt->fetch();

                if (!$match) {
                echo json_encode(["error" => "Match not found"]);
                exit;
                }

                // Determine correct team column
                $team_col = ($match['team1_id'] == $data_team_id) ? 'team1_11' : 'team2_11';
                if (empty($match[$team_col])) {
                echo json_encode(["error" => "No players found"]);
                exit;
                }

                // Extract player IDs from team list
                $player_ids = explode(',', $match[$team_col]);

                // Fetch players who have been dismissed (i.e., present in wicket_player_id)
                $wicket_stmt = $pdo->prepare("SELECT DISTINCT wicket_player_id FROM balls WHERE match_id = ? AND wicket_player_id IS NOT NULL");
                $wicket_stmt->execute([$match_id]);
                $wicketed_players = $wicket_stmt->fetchAll(PDO::FETCH_COLUMN);

                // Prepare exclusion list: strike player, non-strike player, and dismissed players
                $excluded_players = array_merge([$match['strike_player'], $match['non_strike_player']], $wicketed_players);

                // Remove excluded players from the list
                $filtered_player_ids = array_diff($player_ids, $excluded_players);

                if (empty($filtered_player_ids)) {
                echo json_encode(["error" => "No available players"]);
                exit;
                }

                // Fetch player names from the remaining list
                $placeholders = implode(',', array_fill(0, count($filtered_player_ids), '?'));
                $query = "SELECT id, full_name FROM players WHERE id IN ($placeholders)";
                $stmt = $pdo->prepare($query);
                $stmt->execute(array_values($filtered_player_ids));

                $players = $stmt->fetchAll(PDO::FETCH_ASSOC);
                echo json_encode($players);
                exit;


            } catch (PDOException $e) {
                echo json_encode(["error" => "Database error: " . $e->getMessage()]);
                exit;
            }
        } else {
            echo json_encode(["error" => "Invalid request"]);
            exit;
        }
    }

    // Fetch Available Bowlers
    elseif ($action === "fetch_bowlers") {
        if (isset($_POST['match_id'], $_POST['data_team_id'])) {
            $match_id = intval($_POST['match_id']);
            $data_team_id = intval($_POST['data_team_id']);

            try {
                // Fetch match details
                $stmt = $pdo->prepare("SELECT team1_id, team2_id, team1_11, team2_11, strike_bowler 
                                       FROM matches WHERE id = ?");
                $stmt->execute([$match_id]);
                $match = $stmt->fetch();

                if (!$match) {
                    echo json_encode(["error" => "Match not found"]);
                    exit;
                }

                // Determine correct team column
                $team_col = ($match['team1_id'] == $data_team_id) ? 'team1_11' : 'team2_11';
                if (empty($match[$team_col])) {
                    echo json_encode(["error" => "No players found"]);
                    exit;
                }

                // Extract player IDs
                $player_ids = explode(',', $match[$team_col]);

                // Fetch bowler names, excluding current bowler
                $placeholders = implode(',', array_fill(0, count($player_ids), '?'));
                $query = "SELECT id, full_name FROM players 
                          WHERE id IN ($placeholders) 
                          AND id != ?"; // Exclude current bowler

                $stmt = $pdo->prepare($query);
                $params = array_merge($player_ids, [$match['strike_bowler']]);
                $stmt->execute($params);

                $bowlers = $stmt->fetchAll();
                echo json_encode($bowlers);
                exit;

            } catch (PDOException $e) {
                echo json_encode(["error" => "Database error: " . $e->getMessage()]);
                exit;
            }
        } else {
            echo json_encode(["error" => "Invalid request"]);
            exit;
        }
    }

    // Update Strike Player
    elseif ($action === "update_strike_player") {
        if (isset($_POST['match_id'], $_POST['new_strike_player'])) {
            $match_id = intval($_POST['match_id']);
            $new_strike_player = intval($_POST['new_strike_player']);

            try {
                $stmt = $pdo->prepare("UPDATE matches SET strike_player = ? WHERE id = ?");
                $stmt->execute([$new_strike_player, $match_id]);

                echo json_encode(["success" => true, "message" => "Strike player updated successfully."]);
                exit;

            } catch (PDOException $e) {
                echo json_encode(["error" => "Database error: " . $e->getMessage()]);
                exit;
            }
        } else {
            echo json_encode(["error" => "Invalid request"]);
            exit;
        }
    }

    // Update Non-Strike Player
    elseif ($action === "update_non_strike_player") {
        if (isset($_POST['match_id'], $_POST['new_non_strike_player'])) {
            $match_id = intval($_POST['match_id']);
            $new_non_strike_player = intval($_POST['new_non_strike_player']);

            try {
                $stmt = $pdo->prepare("UPDATE matches SET non_strike_player = ? WHERE id = ?");
                $stmt->execute([$new_non_strike_player, $match_id]);

                echo json_encode(["success" => true, "message" => "Non-strike player updated successfully."]);
                exit;

            } catch (PDOException $e) {
                echo json_encode(["error" => "Database error: " . $e->getMessage()]);
                exit;
            }
        } else {
            echo json_encode(["error" => "Invalid request"]);
            exit;
        }
    }

    // Update Bowler
    elseif ($action === "update_bowler") {
        if (isset($_POST['match_id'], $_POST['new_bowler'])) {
            $match_id = intval($_POST['match_id']);
            $new_bowler = intval($_POST['new_bowler']);

            try {
                $stmt = $pdo->prepare("UPDATE matches SET strike_bowler = ? WHERE id = ?");
                $stmt->execute([$new_bowler, $match_id]);

                echo json_encode(["success" => true, "message" => "Bowler updated successfully."]);
                exit;

            } catch (PDOException $e) {
                echo json_encode(["error" => "Database error: " . $e->getMessage()]);
                exit;
            }
        } else {
            echo json_encode(["error" => "Invalid request"]);
            exit;
        }
    }
}

// If no valid action is provided, return an error
echo json_encode(["error" => "Invalid action request"]);
exit;
?>
