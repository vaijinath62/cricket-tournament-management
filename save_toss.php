<?php
require 'db_config.php'; // Include database connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $match_id = $_POST['match_id'] ?? null;
    $winner_team = $_POST['winner_team'] ?? null;
    $choice = $_POST['choice'] ?? null;

    if ($match_id && $winner_team && $choice) {
        // Check if match_id exists
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM matches WHERE id = ?");
        $stmt->execute([$match_id]);
        $exists = $stmt->fetchColumn();

        if ($exists) {
            // Update toss details in `matches` table
            $stmt = $pdo->prepare("UPDATE matches SET toss = ?, team_chooses = ? WHERE id = ?");
            $stmt->execute([$winner_team, $choice, $match_id]);

            // Fetch both teams from the match
            $stmt = $pdo->prepare("SELECT team1_id, team2_id FROM matches WHERE id = ?");
            $stmt->execute([$match_id]);
            $teams = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($teams) {
                $team1_id = $teams['team1_id'];
                $team2_id = $teams['team2_id'];

                // Determine first inning team
                if ($choice == "Bat First") {
                    $first_inning_team = $winner_team;
                    $second_inning_team = ($winner_team == $team1_id) ? $team2_id : $team1_id;
                } else {
                    $first_inning_team = ($winner_team == $team1_id) ? $team2_id : $team1_id;
                    $second_inning_team = $winner_team;
                }

                // Update the first and second inning teams
                $updateStmt = $pdo->prepare("UPDATE matches SET first_inning_team = ?, second_inning_team = ? WHERE id = ?");
                $updateStmt->execute([$first_inning_team, $second_inning_team, $match_id]);
            }

            // Redirect to create scorecard page
            header("Location: create_scorecard.php?id=" . $match_id);
            exit;
        } else {
            // If match doesn't exist, redirect
            header("Location: create_scorecard.php?id=" . $match_id);
            exit;
        }
    } else {
        // If any field is missing, redirect to the same page
        header("Location: create_scorecard.php?id=" . $match_id);
        exit;
    }
}
?>
