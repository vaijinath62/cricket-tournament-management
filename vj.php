<?php
// Include the database connection file
require_once 'db_config.php'; // Ensure this file includes the $pdo object for PDO connection

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve form data
    $playerId = isset($_POST['player_id']) ? $_POST['player_id'] : null;
    $skillId = isset($_POST['skill_id']) ? $_POST['skill_id'] : null;
    $skill_rating = isset($_POST['skill_rating']) ? $_POST['skill_rating'] : null;
    $additionalSkills = isset($_POST['additional_skills']) ? $_POST['additional_skills'] : [];
    print_r($additionalSkills);
    // Validate the player ID and skill ID
    if (!$playerId || !$skillId) {
        echo "Invalid data submitted.";
        exit;
    }

    // Sanitize input
    $playerId = htmlspecialchars($playerId);
    $skillId = htmlspecialchars($skillId);
    $skill_rating = htmlspecialchars($skill_rating);

    $flattenedSkills = [];
        foreach ($additionalSkills as $skills) {
            if (is_array($skills)) {
                $flattenedSkills = array_merge($flattenedSkills, $skills);
            }
        }

        // Convert the flattened array into a comma-separated string
        $selectedSkills = implode(", ", array_map('htmlspecialchars', $flattenedSkills));

    try {
        // Prepare SQL query to update additional skills
        $sql = "UPDATE player_skills SET additional_skills = :additional_skills, skill_rating = :skill_rating WHERE player_id = :player_id AND id = :id";

        // Prepare the statement
        $stmt = $pdo->prepare($sql);

        // Bind parameters
        $stmt->bindParam(':additional_skills', $selectedSkills, PDO::PARAM_STR);
        $stmt->bindParam(':skill_rating', $skill_rating, PDO::PARAM_STR);
        $stmt->bindParam(':player_id', $playerId, PDO::PARAM_INT);
        $stmt->bindParam(':id', $skillId, PDO::PARAM_INT);

        // Execute the statement
        if ($stmt->execute()) {
            header("Location: edit_skill.php?id=" . urlencode($playerId));
            exit;
        } else {
            echo "Error updating additional skills.";
        }
    } catch (PDOException $e) {
        // Handle database errors
        echo "Database error: " . $e->getMessage();
    }
}
?>
