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
// Get Found Item ID
// ==========================================

$foundItemId =
    (string)($claim['item_id'] ?? '');


if (!preg_match(
    '/^[a-f0-9]{24}$/i',
    $foundItemId
)) {

    die("Invalid found item ID.");

}


// ==========================================
// Find Found Item
// ==========================================

$foundItem = $db->found_items->findOne([

    '_id' =>
        new MongoDB\BSON\ObjectId(
            $foundItemId
        )

]);


if (!$foundItem) {

    die("Found item not found.");

}


// ==========================================
// Approve Claim
// ==========================================

try {

    // ======================================
    // 1. Update Claim
    // ======================================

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
                    'approved',

                'approved_at' =>
                    new MongoDB\BSON\UTCDateTime(),

                'approved_by' =>
                    $_SESSION['admin_id'],

                'updated_at' =>
                    new MongoDB\BSON\UTCDateTime()

            ]
        ]

    );


    // ======================================
    // 2. Update Found Item
    // ======================================

    $db->found_items->updateOne(

        [
            '_id' =>
                new MongoDB\BSON\ObjectId(
                    $foundItemId
                )
        ],

        [
            '$set' => [

                'status' =>
                    'returned',

                'returned_to' =>
                    $claim['claimant_name']
                    ?? '',

                'returned_to_email' =>
                    $claim['claimant_email']
                    ?? '',

                'returned_at' =>
                    new MongoDB\BSON\UTCDateTime(),

                'updated_at' =>
                    new MongoDB\BSON\UTCDateTime()

            ]
        ]

    );


    // ======================================
    // Redirect
    // ======================================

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