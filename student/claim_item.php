<?php

require_once '../config/auth.php';
require_once '../config/database.php';

$message = "";
$messageType = "danger";


// Get item ID from URL
$itemId = $_GET['id'] ?? '';


// Validate item ID
if (!preg_match('/^[a-f0-9]{24}$/i', $itemId)) {
    die("Invalid item ID.");
}


// Find the lost item
$item = $db->lost_items->findOne([
    '_id' => new MongoDB\BSON\ObjectId($itemId)
]);


if (!$item) {
    die("Lost item not found.");
}


// ==============================
// Submit Claim
// ==============================

if (isset($_POST['submit_claim'])) {

    $reason = trim($_POST['reason']);

    if (empty($reason)) {

        $message = "Please explain why you believe this item belongs to you.";

    } else {

        try {

            // Check if this student already claimed this item
            $existingClaim = $db->claims->findOne([
                'item_id' => $itemId,
                'claimer_id' => $_SESSION['user_id']
            ]);


            if ($existingClaim) {

                $message = "You have already submitted a claim for this item.";

            } else {

                // Insert claim
                $result = $db->claims->insertOne([

                    'item_id' => $itemId,

                    'item_name' =>
                        $item['item_name'] ?? 'Unknown Item',

                    'claimer_id' =>
                        $_SESSION['user_id'],

                    'claimant_name' =>
                        $_SESSION['user_name'],

                    'claimant_email' =>
                        $_SESSION['user_email'],

                    'reason' => $reason,

                    'status' => 'pending',

                    'created_at' =>
                        date("Y-m-d H:i:s")

                ]);


                if ($result->getInsertedCount() === 1) {

                    $message =
                        "Claim submitted successfully! The admin will review your claim.";

                    $messageType = "success";

                } else {

                    $message =
                        "Failed to submit your claim.";
                }
            }

        } catch (Exception $e) {

            $message =
                "Database Error: " . $e->getMessage();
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
        Claim Item | Lost & Found Portal
    </title>


    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">


    <link
        rel="stylesheet"
        href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/student-pages.css">
    <link rel="stylesheet" href="../assets/css/student-forms.css">
    <link rel="stylesheet" href="../assets/css/student-records.css">

</head>


<body class="portal-shell report-shell">

<?php include __DIR__ . '/portal_nav.php'; ?>


<div class="auth-container portal-content">

    <div class="container">

        <div class="row justify-content-center">

            <div class="col-lg-7">

                <div class="card auth-card">


                    <!-- Header -->

                    <div class="card-header auth-header">

                        <div class="logo">
                            🤝
                        </div>

                        <h2>
                            Claim Lost Item
                        </h2>

                        <p class="text-muted">
                            Submit a claim for this item
                        </p>

                    </div>


                    <!-- Body -->

                    <div class="card-body">


                        <!-- Message -->

                        <?php if ($message != ""): ?>

                            <div
                                class="alert alert-<?php echo $messageType; ?>">

                                <?php
                                echo htmlspecialchars($message);
                                ?>

                            </div>

                        <?php endif; ?>


                        <!-- Item Information -->

                        <div
                            class="card mb-4 border-0 bg-light">

                            <div class="card-body">

                                <h5 class="mb-3">

                                    📦

                                    <?php

                                    echo htmlspecialchars(
                                        $item['item_name']
                                        ?? 'Unknown Item'
                                    );

                                    ?>

                                </h5>


                                <p class="mb-2">

                                    <strong>
                                        Category:
                                    </strong>

                                    <?php

                                    echo htmlspecialchars(
                                        $item['category']
                                        ?? 'Other'
                                    );

                                    ?>

                                </p>


                                <p class="mb-2">

                                    <strong>
                                        Location:
                                    </strong>

                                    <?php

                                    echo htmlspecialchars(
                                        $item['location']
                                        ?? '-'
                                    );

                                    ?>

                                </p>


                                <p class="mb-0">

                                    <strong>
                                        Description:
                                    </strong>

                                    <?php

                                    echo htmlspecialchars(
                                        $item['description']
                                        ?? '-'
                                    );

                                    ?>

                                </p>

                            </div>

                        </div>


                        <!-- Claim Form -->

                        <form
                            method="POST">


                            <div class="mb-3">

                                <label
                                    class="form-label">

                                    Why do you believe
                                    this item belongs to you?

                                </label>


                                <textarea
                                    name="reason"
                                    class="form-control"
                                    rows="5"
                                    placeholder="Provide details that can help the admin verify your claim..."
                                    required></textarea>

                            </div>


                            <div class="d-grid">

                                <button
                                    type="submit"
                                    name="submit_claim"
                                    class="btn btn-primary">

                                    🤝 Submit Claim

                                </button>

                            </div>


                        </form>


                        <hr>


                        <div class="text-center">

                            <a
                                href="dashboard.php"
                                class="btn btn-secondary">

                                ← Back to Dashboard

                            </a>

                        </div>


                    </div>

                </div>

            </div>

        </div>

    </div>

</div>


</body>

</html>
