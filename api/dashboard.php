<?php

session_start();

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: http://localhost:5173");
header("Access-Control-Allow-Credentials: true");

require_once __DIR__ . '/../vendor/autoload.php';

use MongoDB\BSON\ObjectId;

if (!isset($_SESSION['user_id'])) {
    echo json_encode([
        "success" => false,
        "message" => "User not logged in"
    ]);
    exit();
}

try {

    $client = new MongoDB\Client("mongodb://localhost:27017");
    $db = $client->LostAndFound;

    $userId = $_SESSION['user_id'];

    /*
     * Convert session user ID to ObjectId when possible.
     * This keeps the API compatible with the existing MongoDB structure.
     */
    try {
        $userObjectId = new ObjectId($userId);
    } catch (Exception $e) {
        $userObjectId = $userId;
    }

    $myLostReports = $db->lost_items->countDocuments([
    "student_id" => $userId
]);

$myFoundReports = $db->found_items->countDocuments([
    "student_id" => $userId
]);

    // My Lost Item Claims
    $myLostClaims = $db->claims->countDocuments([
        '$or' => [
            ["claimer_id" => $userObjectId],
            ["claimer_id" => $userId]
        ]
    ]);

    // My Found Item Claims
    $myFoundClaims = $db->found_claim->countDocuments([
        '$or' => [
            ["claimer_id" => $userObjectId],
            ["claimer_id" => $userId]
        ]
    ]);

    // Total claims made by the student
    $totalClaims = $myLostClaims + $myFoundClaims;

    // Pending claims
    $pendingLostClaims = $db->claims->countDocuments([
        '$or' => [
            ["claimer_id" => $userObjectId],
            ["claimer_id" => $userId]
        ],
        "status" => "pending"
    ]);

    $pendingFoundClaims = $db->found_claim->countDocuments([
        '$or' => [
            ["claimer_id" => $userObjectId],
            ["claimer_id" => $userId]
        ],
        "status" => "pending"
    ]);

    $pendingClaims = $pendingLostClaims + $pendingFoundClaims;

    // Available found items
    $availableFoundItems = $db->found_items->countDocuments([
        "status" => "available"
    ]);

    echo json_encode([
        "success" => true,
        "student" => [
            "id" => $userId,
            "name" => $_SESSION['user_name'] ?? "Student",
            "email" => $_SESSION['user_email'] ?? ""
        ],
        "stats" => [
            "lost_reports" => $myLostReports,
            "found_reports" => $myFoundReports,
            "total_claims" => $totalClaims,
            "pending_claims" => $pendingClaims,
            "available_found_items" => $availableFoundItems
        ]
    ]);

} catch (Exception $e) {

    echo json_encode([
        "success" => false,
        "message" => $e->getMessage()
    ]);
}
?>