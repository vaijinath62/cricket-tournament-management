<?php
session_start();
require 'db_config.php'; // Include the database configuration file

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $mobile = $_POST['mobile'];
    $password = $_POST['password'];

    try {
        // Prepare a query to find the user by mobile
        $stmt = $pdo->prepare("SELECT id, username, mobile, role, password FROM users WHERE mobile = ?");
        $stmt->execute([$mobile]); // Execute with the mobile parameter

        // Fetch the user data from the result
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            // Check if the provided password matches the stored password
            if ($password === $user['password']) {
                // Store user data in session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['mobile'] = $user['mobile'];
                $_SESSION['role'] = $user['role'];

                // Redirect based on user role
                if ($user['role'] === 'Admin') {
                    header("Location: index.php"); // Admin dashboard
                } elseif ($user['role'] === 'Owner') {
                    header("Location: index.php"); // Owner dashboard
                } else {
                    header("Location: index.php"); // Default dashboard
                }
                exit; // Prevent further execution after redirect
            } else {
                echo "Invalid credentials."; // Invalid password
            }
        } else {
            echo "No user found."; // No user found with this mobile
        }
    } catch (PDOException $e) {
        // Catch any PDO exceptions (database-related errors)
        echo "Error: " . $e->getMessage();
    }
}
?>
