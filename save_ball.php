<?php
require 'db_config.php'; // Include database connection

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action']; // 'save' or 'delete'
    
    if ($action == 'save') {
        // Save ball record
        $match_id = $_POST['match_id'];
        $run = $_POST['run'];
        $over_no = $_POST['over_no'];
        $ball_no = $_POST['ball_no'];
        $team_id = $_POST['team_id'];
        $strike_player = $_POST['strike_player'];
        $non_strike_player = $_POST['non_strike_player'];
        $bowler = $_POST['bowler'];   
        $wide = $_POST['wide'];       //$wicket_type = $_POST['wicket_type'];
        $nb = $_POST['nb'];           //$wicket_player_id = $_POST['wicket_player_id'];
        $lb = $_POST['lb'];
        $four = $_POST['four'];
        $six = $_POST['six'];
        $legel = $_POST['legel'];
        $wicket = $_POST['wicket'];
        $wicket_type = $_POST['wicket_type'];
        $wicket_player_id = $_POST['wicket_player_id'];

        // Fetch the total overs for the match
        $match_stmt = $pdo->prepare("SELECT overs, second_inning_team FROM matches WHERE id = ?");
        $match_stmt->execute([$match_id]);
        $match = $match_stmt->fetch(PDO::FETCH_ASSOC);

        if (!$match) {
            echo json_encode(["success" => false, "message" => "Match not found"]);
            exit();
        }

        $total_overs = $match['overs'];
        $second_inning_team = $match['second_inning_team'];

        // Determine the inning status
        $inning_status = "OnGoing";
        if ($ball_no == 6 && $over_no == $total_overs) {
            if($team_id == $second_inning_team){
                $inning_status = "Match Finish";
            } else {
                $inning_status = "Completed";
            }            
        }

        // Insert the ball record
        $stmt = $pdo->prepare("INSERT INTO balls (ball_no, over_no, match_id, team_id, strike_player, non_strike_player, bowler, run, wide, noball, legbye, four, six, legel,
        wicket, wicket_type, wicket_player_id, inning_status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

        if ($stmt->execute([$ball_no, $over_no, $match_id, $team_id, $strike_player, $non_strike_player, $bowler, $run, $wide, $nb, $lb, $four, $six, $legel, 
            $wicket, $wicket_type, $wicket_player_id, $inning_status])) {

            // Check if the wicket is bowled
            if ($wicket === 'Yes' && in_array($wicket_type, ['Bowled', 'Caught', 'LBW', 'Stumping'])) {
                if ($wicket_player_id == $strike_player) {
                    $strike_player = 0; // Set strike player as 0 if out
                } elseif ($wicket_player_id == $non_strike_player) {
                    $non_strike_player = 0; // Set non-strike player as 0 if out
                }
            } else { }

            // Update strike and non-strike player in matches table
            $update_stmt = $pdo->prepare("UPDATE matches SET strike_player = ?, non_strike_player = ? WHERE id = ?");
            if($inning_status == "Completed" || $inning_status == "Match Finish"){
                $strike_player = 0;  $non_strike_player = 0;
            }
            if ($update_stmt->execute([$strike_player, $non_strike_player, $match_id])) {
                // $pdo->commit(); // Commit transaction
                echo json_encode(["success" => true, "message" => "Ball saved successfully and players updated"]);
            } else {
                // $pdo->rollBack(); // Rollback if update fails
                echo json_encode(["success" => false, "message" => "Ball saved, but failed to update players"]);
            }
        } else {
            // $pdo->rollBack(); // Rollback if insert fails
            echo json_encode(["success" => false, "message" => "Error saving ball"]);
        }
    } elseif ($action == 'delete') {
        // Delete last recorded ball
        $last_ball_id = $_POST['last_ball_id'];

        $stmt = $pdo->prepare("DELETE FROM balls WHERE id = ? ");
        if ($stmt->execute([$last_ball_id])) {
            echo json_encode(["success" => true, "message" => "Last entry deleted"]);
        } else {
            echo json_encode(["success" => false, "message" => "Error deleting last entry"]);
        }
    } else {
        echo json_encode(["success" => false, "message" => "Invalid action"]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Invalid request"]);
}
?>
