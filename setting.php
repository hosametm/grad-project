<?php

// Fake logged user id
$userId = $_POST['user_id'];

// Database connection
$pdo = new PDO(
    "mysql:host=localhost;dbname=test;charset=utf8mb4",
    "root",
    ""
);

$success = false;

// Save settings
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $theme = $_POST['theme'] ?? 'system';
    $language = $_POST['language'] ?? 'en';
    $temperature_unit = $_POST['temperature_unit'] ?? 'C';
    $explanation_level = $_POST['explanation_level'] ?? 'simple';
    $forecast_horizon = $_POST['forecast_horizon'] ?? 'short';

    // check if settings already exist
    $check = $pdo->prepare("
        SELECT id 
        FROM user_settings 
        WHERE user_id = ?
    ");

    $check->execute([$userId]);

    if ($check->fetch()) {

        // update
        $update = $pdo->prepare("
            UPDATE user_settings
            SET
                theme = ?,
                language = ?,
                temperature_unit = ?,
                explanation_level = ?,
                forecast_horizon = ?
            WHERE user_id = ?
        ");

        $update->execute([
            $theme,
            $language,
            $temperature_unit,
            $explanation_level,
            $forecast_horizon,
            $userId
        ]);

    } else {

        // insert
        $insert = $pdo->prepare("
            INSERT INTO user_settings (
                user_id,
                theme,
                language,
                temperature_unit,
                explanation_level,
                forecast_horizon
            )
            VALUES (?, ?, ?, ?, ?, ?)
        ");

        $insert->execute([
            $userId,
            $theme,
            $language,
            $temperature_unit,
            $explanation_level,
            $forecast_horizon
        ]);
    }

    $success = true;
}

// Get current settings
$stmt = $pdo->prepare("
    SELECT *
    FROM user_settings
    WHERE user_id = ?
");

$stmt->execute([$userId]);

$settings = $stmt->fetch(PDO::FETCH_ASSOC);

?>