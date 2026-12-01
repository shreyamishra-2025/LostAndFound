<?php

require_once '../config/auth.php';
require_once '../config/database.php';

// ==========================================
// Get current student ID
// ==========================================

$userId = $_SESSION['user_id'];


// ==========================================
// Get Lost Item Claims
// Collection: claims
// ==========================================

$lostClaims = $db->claims->find(
    [
        'claimer_id' => $userId
    ],
    [
        'sort' => [
            'created_at' => -1
        ]
    ]
);


// ==========================================
// Get Found Item Claims
// Collection: found_claim
// ==========================================

$foundClaims = $db->found_claim->find(
    [
        'claimer_id' => $userId
    ],
    [
        'sort' => [
            'created_at' => -1
        ]
    ]
);


// ==========================================
// Combine Both Claim Types
// ==========================================

$allClaims = [];


// Lost item claims
foreach ($lostClaims as $claim) {

    $claim['claim_type'] = 'Lost Item';

    $allClaims[] = $claim;
}


// Found item claims
foreach ($foundClaims as $claim) {

    $claim['claim_type'] = 'Found Item';

    $allClaims[] = $claim;
}


// ==========================================
// Sort combined claims by newest first
// ==========================================

usort(
    $allClaims,
    function ($a, $b) {

        return strcmp(
            $b['created_at'] ?? '',
            $a['created_at'] ?? ''
        );

    }
);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>My Claims | Lost & Found Portal</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link
        rel="stylesheet"
        href="../assets/css/style.css">

    <style>

        body {
            background: #f5f7fb;
        }

        .claims-container {
            min-height: 100vh;
            padding-top: 40px;
            padding-bottom: 40px;
        }

        .claims-header {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,.08);
        }

        .claims-header h2 {
            color: #4e73df;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .claim-card {
            background: white;
            border: none;
            border-radius: 15px;
            margin-bottom: 20px;
            box-shadow: 0 5px 20px rgba(0,0,0,.07);
        }

        .claim-card .card-body {
            padding: 25px;
        }

        .item-name {
            font-size: 20px;
            font-weight: bold;
            color: #333;
        }

        .claim-reason {
            color: #666;
            background: #f8f9fa;
            padding: 12px;
            border-radius: 8px;
        }

        .status {
            display: inline-block;
            padding: 7px 14px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
        }

        .status-pending {
            background: #fff3cd;
            color: #856404;
        }

        .status-approved {
            background: #d1e7dd;
            color: #0f5132;
        }

        .status-rejected {
            background: #f8d7da;
            color: #842029;
        }

        .empty-card {
            background: white;
            border-radius: 15px;
            padding: 60px 20px;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0,0,0,.07);
        }

        .empty-icon {
            font-size: 55px;
            margin-bottom: 15px;
        }

    </style>

    <link rel="stylesheet" href="../assets/css/student-pages.css">

</head>


<body class="portal-shell">

<?php include __DIR__ . '/portal_nav.php'; ?>


<div class="container claims-container portal-content">


    <!-- Header -->

    <div class="claims-header">

        <div class="d-flex justify-content-between align-items-center">

            <div>

                <h2>
                    🤝 My Claims
                </h2>

                <p class="text-muted mb-0">

                    Track the claims you have submitted.

                </p>

            </div>


            <a
                href="dashboard.php"
                class="btn btn-secondary">

                ← Dashboard

            </a>

        </div>

    </div>



    <!-- Claims -->

    <?php

    $hasClaims = false;

   foreach ($allClaims as $claim):

        $hasClaims = true;

        $status =
            strtolower(
                $claim['status'] ?? 'pending'
            );

    ?>

        <div class="card claim-card">

            <div class="card-body">


                <!-- Item + Status -->

                <div
                    class="d-flex justify-content-between align-items-start mb-3">

                    <div>

<div class="item-name">

    📦

    <?php

    echo htmlspecialchars(
        $claim['item_name']
        ?? 'Unknown Item'
    );

    ?>

</div>

<small class="badge bg-secondary mt-1">

    <?php

    echo htmlspecialchars(
        $claim['claim_type']
        ?? 'Claim'
    );

    ?>

</small>

                        <small class="text-muted">

                            Submitted on:

                            <?php

                            echo htmlspecialchars(
                                $claim['created_at']
                                ?? '-'
                            );

                            ?>

                        </small>

                    </div>


                    <!-- Status -->

                    <div>

                        <?php if ($status === 'approved'): ?>

                            <span
                                class="status status-approved">

                                ✓ Approved

                            </span>

                        <?php elseif ($status === 'rejected'): ?>

                            <span
                                class="status status-rejected">

                                ✕ Rejected

                            </span>

                        <?php else: ?>

                            <span
                                class="status status-pending">

                                ⏳ Pending

                            </span>

                        <?php endif; ?>

                    </div>

                </div>



                <!-- Reason -->

                <div class="mb-3">

                    <strong>
                        Your Claim Reason
                    </strong>

                    <div class="claim-reason mt-2">

                        <?php

                        echo nl2br(
                            htmlspecialchars(
                                $claim['reason']
                                ?? 'No reason provided.'
                            )
                        );

                        ?>

                    </div>

                </div>


                <!-- Status message -->

                <?php if ($status === 'pending'): ?>

                    <div class="alert alert-warning mb-0">

                        ⏳ Your claim is currently being reviewed
                        by the administrator.

                    </div>

                <?php elseif ($status === 'approved'): ?>

                    <div class="alert alert-success mb-0">

                        🎉 Your claim has been approved!

                        Please contact the administration
                        to collect your item.

                    </div>

                <?php elseif ($status === 'rejected'): ?>

                    <div class="alert alert-danger mb-0">

                        Your claim was rejected by the
                        administrator.

                    </div>

                <?php endif; ?>


            </div>

        </div>

    <?php endforeach; ?>



    <!-- No Claims -->

    <?php if (!$hasClaims): ?>

        <div class="empty-card">

            <div class="empty-icon">
                📋
            </div>

            <h4>
                No Claims Yet
            </h4>

            <p class="text-muted">

                You haven't submitted any claims
                for lost items yet.

            </p>

            <a
                href="dashboard.php"
                class="btn btn-primary">

                Browse Lost Items

            </a>

        </div>

    <?php endif; ?>


</div>


</body>

</html>
