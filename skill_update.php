<?php
include 'db_config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    $player_id = filter_input(INPUT_POST, 'player_id', FILTER_VALIDATE_INT);

    if ($player_id && !empty($_POST['skill_name']) && !empty($_POST['skill_rating'])) {
        try {
            $pdo->beginTransaction();

            // Loop through all submitted skills
            foreach ($_POST['skill_name'] as $index => $skill_name) {
                $skill_name = htmlspecialchars($skill_name);
                $skill_rating = filter_var($_POST['skill_rating'][$index], FILTER_VALIDATE_FLOAT);

                if ($skill_name && $skill_rating >= 0 && $skill_rating <= 500) {
                    // Check if skill exists for the player
                    $stmt = $pdo->prepare("SELECT id FROM player_skills WHERE player_id = :player_id AND skill_name = :skill_name");
                    $stmt->execute([':player_id' => $player_id, ':skill_name' => $skill_name]);
                    $existingSkill = $stmt->fetch();

                    if ($existingSkill) {
                        // Update existing skill
                        $updateStmt = $pdo->prepare("UPDATE player_skills SET skill_rating = :skill_rating WHERE id = :id");
                        $updateStmt->execute([':skill_rating' => $skill_rating, ':id' => $existingSkill['id']]);
                    } else {
                        // Insert new skill
                        $insertStmt = $pdo->prepare("INSERT INTO player_skills (player_id, skill_name, skill_rating) VALUES (:player_id, :skill_name, :skill_rating)");
                        $insertStmt->execute([':player_id' => $player_id, ':skill_name' => $skill_name, ':skill_rating' => $skill_rating]);
                    }
                }
            }

            $pdo->commit();
            header("Location: edit_skill.php?id=$player_id");
            exit;

        } catch (Exception $e) {
            $pdo->rollBack();
            echo "Error: " . $e->getMessage();
        }
    } else {
        echo "Invalid input data.";
    }
}
?>
