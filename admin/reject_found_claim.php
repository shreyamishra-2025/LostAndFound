<?php

session_start();

require_once '../config/database.php';


// ==========================================
// Admin Protection
// ==========================================

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}


// ==========================================
// Get Claim ID
// ==========================================

$claimId = $_GET['id'] ?? '';


// ==========================================
// Validate MongoDB ObjectId
// ==========================================

if (!preg_match('/^[a-f0-9]{24}$/i', $claimId)) {

    die("Invalid claim ID.");

}


// ==========================================
// Find Claim
// ==========================================

$claim = $db->found_claim->findOne([

    '_id' =>
        new MongoDB\BSON\ObjectId($claimId)

]);


if (!$claim) {

    die("Claim not found.");

}


// ==========================================
// Check Claim Status
// ==========================================

$currentStatus =
    $claim['status'] ?? 'pending';


if ($currentStatus !== 'pending') {

    die("This claim has already been processed.");

}


// ==========================================
// Reject Claim
// ==========================================

try {

    $db->found_claim->updateOne(

        [
            '_id' =>
                new MongoDB\BSON\ObjectId(
                    $claimId
                )
        ],

        [
            '$set' => [

                'status' =>
                    'rejected',

                'rejected_at' =>
                    new MongoDB\BSON\UTCDateTime(),

                'rejected_by' =>
                    $_SESSION['admin_id'],

                'updated_at' =>
                    new MongoDB\BSON\UTCDateTime()

            ]
        ]

    );


    // ==========================================
    // Important:
    // Do NOT change found_items status here.
    // It remains available after rejection.
    // ==========================================


    // ==========================================
    // Redirect
    // ==========================================

    header(
        "Location: found_claims.php"
    );

    exit();


} catch (Exception $e) {

    die(
        "Database Error: "
        . $e->getMessage()
    );

}

?>