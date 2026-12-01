<?php

require_once '../config/auth.php';
require_once '../config/database.php';

$message = "";
$messageType = "danger";


// ==============================
// Get Found Item ID
// ==============================

$itemId = $_GET['id'] ?? $_POST['item_id'] ?? '';


// ==============================
// Validate ObjectId
// ==============================

if (!preg_match('/^[a-f0-9]{24}$/i', $itemId)) {
    die("Invalid item ID.");
}


// ==============================
// Find Found Item
// ==============================

$item = $db->found_items->findOne([
    '_id' => new MongoDB\BSON\ObjectId($itemId)
]);


if (!$item) {
    die("Found item not found.");
}


// ==============================
// Check Item Availability
// ==============================

if (
    isset($item['status']) &&
    $item['status'] !== 'available'
) {
    die("This item is no longer available for claiming.");
}


// ==============================
// Submit Claim
// ==============================

if (isset($_POST['submit_claim'])) {

    $reason = trim($_POST['reason'] ?? '');

    $identifyingDetails = trim(
        $_POST['identifying_details'] ?? ''
    );

    $lostLocation = trim(
        $_POST['lost_location'] ?? ''
    );

    $lostDate = $_POST['lost_date'] ?? '';


    // ==============================
    // Validation
    // ==============================

    if (
        empty($reason) ||
        empty($identifyingDetails) ||
        empty($lostLocation) ||
        empty($lostDate)
    ) {

        $message = "Please fill in all fields.";

    } else {

        try {

            // ==============================
            // Prevent Duplicate Pending Claim
            // ==============================

            $existingClaim = $db->found_claim->findOne([

                'item_id' =>
                    $itemId,

                'claimer_id' =>
                    $_SESSION['user_id'],

                'status' =>
                    'pending'

            ]);


            if ($existingClaim) {

                $message =
                    "You have already submitted a claim for this item.";

            } else {

                // ==============================
                // Insert Found Item Claim
                // ==============================

                $db->found_claim->insertOne([

                    // Found item's MongoDB ID
                    'item_id' =>
                        $itemId,

                    // Name of found item
                    'item_name' =>
                        $item['item_name'] ?? 'Unknown Item',

                    // Student making the claim
                    'claimer_id' =>
                        $_SESSION['user_id'],

                    'claimant_name' =>
                        $_SESSION['user_name'],

                    'claimant_email' =>
                        $_SESSION['user_email'],

                    // Claim verification information
                    'reason' =>
                        $reason,

                    'identifying_details' =>
                        $identifyingDetails,

                    // Where the student believes
                    // they lost the item
                    'lost_location' =>
                        $lostLocation,

                    // Approximate date the student lost it
                    'lost_date' =>
                        $lostDate,

                    // Claim workflow status
                    'status' =>
                        'pending',

                    // Timestamps
                    'created_at' =>
                        date("Y-m-d H:i:s"),

                    'updated_at' =>
                        date("Y-m-d H:i:s")

                ]);


                $message =
                    "Your claim has been submitted successfully.";

                $messageType = "success";

            }

        } catch (Exception $e) {

            $message =
                "Database Error: "
                . $e->getMessage();

        }

    }

}

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>
        Claim Found Item | Lost & Found Portal
    </title>


    <!-- Bootstrap -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">


    <!-- Custom CSS -->

    <link
        rel="stylesheet"
        href="../assets/css/style.css">


    <style>

        body {

            background: #f5f7fb;

            min-height: 100vh;

        }


        .claim-container {

            min-height: 100vh;

            display: flex;

            justify-content: center;

            align-items: center;

            padding: 40px 15px;

        }


        .claim-card {

            width: 100%;

            max-width: 700px;

            border: none;

            border-radius: 18px;

            box-shadow:
                0 8px 30px
                rgba(0,0,0,.08);

            overflow: hidden;

        }


        .claim-header {

            background:
                linear-gradient(
                    135deg,
                    #4e73df,
                    #1cc88a
                );

            color: white;

            padding: 30px;

            text-align: center;

        }


        .claim-header .icon {

            font-size: 50px;

        }


        .claim-header h2 {

            font-weight: bold;

            margin-top: 10px;

        }


        .item-summary {

            background: #f8f9fa;

            border-radius: 10px;

            padding: 15px;

            margin-bottom: 25px;

        }


        .item-summary strong {

            color: #333;

        }


        .form-label {

            font-weight: 600;

        }


        .help-text {

            font-size: 13px;

            color: #777;

        }

    </style>

    <link rel="stylesheet" href="../assets/css/student-pages.css">
    <link rel="stylesheet" href="../assets/css/student-forms.css">
    <link rel="stylesheet" href="../assets/css/student-records.css">

</head>


<body class="portal-shell report-shell">

<?php include __DIR__ . '/portal_nav.php'; ?>


<div class="container claim-container portal-content">

    <div class="card claim-card">


        <!-- ==============================
             Header
        =============================== -->

        <div class="claim-header">

            <div class="icon">
                🤝
            </div>

            <h2>
                Claim Found Item
            </h2>

            <p class="mb-0">

                Provide details to help verify
                that this item belongs to you.

            </p>

        </div>


        <!-- ==============================
             Body
        =============================== -->

        <div class="card-body p-4">


            <!-- ==============================
                 Message
            =============================== -->

            <?php if ($message !== ""): ?>

                <div
                    class="alert alert-<?php
                    echo $messageType;
                    ?>">

                    <?php

                    echo htmlspecialchars(
                        $message
                    );

                    ?>

                </div>

            <?php endif; ?>


            <!-- ==============================
                 Item Summary
            =============================== -->

            <div class="item-summary">

                <div>

                    <strong>
                        Item:
                    </strong>

                    <?php

                    echo htmlspecialchars(
                        $item['item_name']
                        ?? 'Unknown Item'
                    );

                    ?>

                </div>


                <div>

                    <strong>
                        Category:
                    </strong>

                    <?php

                    echo htmlspecialchars(
                        $item['category']
                        ?? '-'
                    );

                    ?>

                </div>


                <div>

                    <strong>
                        Found at:
                    </strong>

                    <?php

                    echo htmlspecialchars(
                        $item['location']
                        ?? '-'
                    );

                    ?>

                </div>

            </div>


            <!-- ==============================
                 Claim Form
            =============================== -->

            <form
                method="POST"
                action="claim_found_item.php?id=<?php

                echo urlencode(
                    $itemId
                );

                ?>">


                <!-- Hidden Item ID -->

                <input
                    type="hidden"
                    name="item_id"
                    value="<?php

                    echo htmlspecialchars(
                        $itemId
                    );

                    ?>">


                <!-- ==============================
                     Reason
                =============================== -->

                <div class="mb-3">

                    <label class="form-label">

                        Why do you believe this is your item?

                    </label>

                    <textarea
                        name="reason"
                        class="form-control"
                        rows="3"
                        placeholder="Explain why you believe this item belongs to you..."
                        required><?php

                        echo htmlspecialchars(
                            $_POST['reason'] ?? ''
                        );

                        ?></textarea>

                </div>


                <!-- ==============================
                     Identifying Details
                =============================== -->

                <div class="mb-3">

                    <label class="form-label">

                        Identifying Details

                    </label>

                    <textarea
                        name="identifying_details"
                        class="form-control"
                        rows="3"
                        placeholder="Mention unique marks, contents, serial number, stickers, etc."
                        required><?php

                        echo htmlspecialchars(
                            $_POST['identifying_details'] ?? ''
                        );

                        ?></textarea>

                    <div class="help-text mt-1">

                        Provide details that only the
                        actual owner would likely know.

                    </div>

                </div>


                <!-- ==============================
                     Lost Location
                =============================== -->

                <div class="mb-3">

                    <label class="form-label">

                        Where did you lose it?

                    </label>

                    <input
                        type="text"
                        name="lost_location"
                        class="form-control"
                        placeholder="e.g. College Canteen"
                        value="<?php

                        echo htmlspecialchars(
                            $_POST['lost_location'] ?? ''
                        );

                        ?>"
                        required>

                </div>


                <!-- ==============================
                     Lost Date
                =============================== -->

                <div class="mb-4">

                    <label class="form-label">

                        Approximate Lost Date

                    </label>

                    <input
                        type="date"
                        name="lost_date"
                        class="form-control"
                        value="<?php

                        echo htmlspecialchars(
                            $_POST['lost_date'] ?? ''
                        );

                        ?>"
                        required>

                </div>


                <!-- ==============================
                     Submit Button
                =============================== -->

                <div class="d-grid">

                    <button
                        type="submit"
                        name="submit_claim"
                        class="btn btn-primary btn-lg">

                        🤝 Submit Claim

                    </button>

                </div>


            </form>


            <!-- ==============================
                 Back Button
            =============================== -->

            <div class="text-center mt-3">

                <a
                    href="found_items.php"
                    class="text-decoration-none">

                    ← Back to Found Items

                </a>

            </div>


        </div>

    </div>

</div>


</body>

</html>
