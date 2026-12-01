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


$message = "";
$messageType = "";


// ==========================================
// Get Found Claims
// ==========================================

$claims = $db->found_claim->find(
    [],
    [
        'sort' => [
            'created_at' => -1
        ]
    ]
);

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>
        Found Claims | Admin
    </title>


    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">


    <link
        rel="stylesheet"
        href="../assets/css/style.css">


    <style>

        body {

            background: #f5f7fb;

            min-height: 100vh;

        }


        .page-container {

            padding-top: 40px;

            padding-bottom: 50px;

        }


        .page-header {

            background: white;

            border-radius: 16px;

            padding: 25px 30px;

            margin-bottom: 25px;

            box-shadow:
                0 5px 20px
                rgba(0,0,0,.06);

        }


        .page-header h2 {

            margin: 0;

            font-weight: 700;

        }


        .claim-card {

            background: white;

            border-radius: 15px;

            padding: 22px;

            margin-bottom: 20px;

            box-shadow:
                0 5px 20px
                rgba(0,0,0,.06);

        }


        .claim-header {

            display: flex;

            justify-content: space-between;

            align-items: flex-start;

            gap: 15px;

            flex-wrap: wrap;

            margin-bottom: 15px;

        }


        .claim-title {

            font-size: 20px;

            font-weight: 700;

            color: #333;

        }


        .status-badge {

            padding: 6px 12px;

            border-radius: 20px;

            font-size: 12px;

            font-weight: 600;

            text-transform: capitalize;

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


        .detail {

            margin-bottom: 10px;

        }


        .detail-label {

            font-weight: 600;

            color: #555;

        }


        .detail-value {

            color: #333;

        }


        .claim-reason {

            background: #f8f9fa;

            border-radius: 10px;

            padding: 15px;

            margin-top: 15px;

        }


        .claim-actions {

            border-top: 1px solid #eee;

            margin-top: 20px;

            padding-top: 18px;

        }


        .empty-state {

            background: white;

            border-radius: 16px;

            padding: 60px 20px;

            text-align: center;

            box-shadow:
                0 5px 20px
                rgba(0,0,0,.06);

        }


        .empty-icon {

            font-size: 55px;

        }

    </style>
    <link rel="stylesheet" href="../assets/css/admin-ui.css">

</head>


<body class="admin-shell">


<aside class="admin-sidebar">
    <div class="admin-brand">
        <div class="admin-brand-icon">📦</div>
        <h3>Lost &amp; Found</h3>
        <p>Admin Panel</p>
    </div>
    <div class="sidebar-section">Main</div>
    <a href="dashboard.php" class="sidebar-link">📊 Dashboard</a>
    <a href="items.php" class="sidebar-link">📦 Lost Items</a>
    <a href="found_items.php" class="sidebar-link">🔎 Found Items</a>
    <a href="users.php" class="sidebar-link">👥 Users</a>
    <div class="sidebar-section">Claim Management</div>
    <a href="claims.php" class="sidebar-link">📋 Lost Item Claims</a>
    <a href="found_claims.php" class="sidebar-link active">🤝 Found Item Claims</a>
    <a href="../logout.php" class="sidebar-link logout-link">🚪 Logout</a>
</aside>


<div class="container page-container">


    <!-- ==========================================
         Header
    =========================================== -->

    <div class="page-header">

        <div
            class="d-flex justify-content-between align-items-center flex-wrap gap-3">

            <div>

                <h2>

                    🤝 Found Item Claims

                </h2>

                <p class="text-muted mb-0">

                    Review claims submitted by students
                    for found items.

                </p>

            </div>


            <a
                href="dashboard.php"
                class="btn btn-secondary">

                ← Dashboard

            </a>

        </div>

    </div>


    <!-- ==========================================
         Messages
    =========================================== -->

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


    <!-- ==========================================
         Claims
    =========================================== -->

    <?php

    $claimCount = 0;

    foreach ($claims as $claim):

        $claimCount++;

        $status =
            $claim['status'] ?? 'pending';


        $foundItemId =
            $claim['item_id'] ?? '';


        // Find corresponding found item

        $foundItem = null;


        if (
            preg_match(
                '/^[a-f0-9]{24}$/i',
                (string)$foundItemId
            )
        ) {

            $foundItem =
                $db->found_items->findOne([

                    '_id' =>
                        new MongoDB\BSON\ObjectId(
                            (string)$foundItemId
                        )

                ]);

        }

    ?>


        <div class="claim-card">


            <!-- Claim Header -->

            <div class="claim-header">

                <div>

                    <div class="claim-title">

                        <?php

                        echo htmlspecialchars(

                            $foundItem['item_name']
                            ?? $claim['item_name']
                            ?? 'Unknown Found Item'

                        );

                        ?>

                    </div>


                    <small class="text-muted">

                        Claim ID:

                        <?php

                        echo htmlspecialchars(
                            (string)$claim['_id']
                        );

                        ?>

                    </small>

                </div>


                <span
                    class="status-badge status-<?php
                    echo htmlspecialchars(
                        strtolower($status)
                    );
                    ?>">

                    <?php

                    echo htmlspecialchars(
                        $status
                    );

                    ?>

                </span>

            </div>


            <!-- Student -->

            <div class="detail">

                <span class="detail-label">

                    👤 Student:

                </span>

                <span class="detail-value">

                    <?php

                    echo htmlspecialchars(
                        $claim['claimant_name']
                        ?? '-'
                    );

                    ?>

                </span>

            </div>


            <!-- Email -->

            <div class="detail">

                <span class="detail-label">

                    📧 Email:

                </span>

                <span class="detail-value">

                    <?php

                    echo htmlspecialchars(
                        $claim['claimant_email']
                        ?? '-'
                    );

                    ?>

                </span>

            </div>


            <!-- Found Location -->

            <div class="detail">

                <span class="detail-label">

                    📍 Item Found At:

                </span>

                <span class="detail-value">

                    <?php

                    echo htmlspecialchars(
                        $foundItem['location']
                        ?? '-'
                    );

                    ?>

                </span>

            </div>


            <!-- Lost Location -->

            <div class="detail">

                <span class="detail-label">

                    📍 Student Lost It At:

                </span>

                <span class="detail-value">

                    <?php

                    echo htmlspecialchars(
                        $claim['lost_location']
                        ?? '-'
                    );

                    ?>

                </span>

            </div>


            <!-- Lost Date -->

            <div class="detail">

                <span class="detail-label">

                    📅 Approximate Lost Date:

                </span>

                <span class="detail-value">

                    <?php

                    echo htmlspecialchars(
                        $claim['lost_date']
                        ?? '-'
                    );

                    ?>

                </span>

            </div>


            <!-- Reason -->

            <div class="claim-reason">

                <div class="detail-label">

                    Why they believe it is theirs:

                </div>

                <div class="mt-1">

                    <?php

                    echo nl2br(
                        htmlspecialchars(
                            $claim['reason']
                            ?? '-'
                        )
                    );

                    ?>

                </div>

            </div>


            <!-- Identifying Details -->

            <div class="claim-reason">

                <div class="detail-label">

                    🔍 Identifying Details:

                </div>

                <div class="mt-1">

                    <?php

                    echo nl2br(
                        htmlspecialchars(
                            $claim['identifying_details']
                            ?? '-'
                        )
                    );

                    ?>

                </div>

            </div>


            <!-- Created At -->

            <div class="mt-3">

                <small class="text-muted">

                    Submitted:

                    <?php

                    echo htmlspecialchars(
                        $claim['created_at']
                        ?? '-'
                    );

                    ?>

                </small>

            </div>


            <!-- ==========================================
                 Actions
            =========================================== -->

            <?php if ($status === 'pending'): ?>

                <div class="claim-actions">

                    <div class="d-flex gap-2 flex-wrap">


                        <a
                            href="approve_found_claim.php?id=<?php

                            echo urlencode(
                                (string)$claim['_id']
                            );

                            ?>"
                            class="btn btn-success">

                            ✓ Approve Claim

                        </a>


                        <a
                            href="reject_found_claim.php?id=<?php

                            echo urlencode(
                                (string)$claim['_id']
                            );

                            ?>"
                            class="btn btn-danger">

                            ✕ Reject Claim

                        </a>


                    </div>

                </div>

            <?php endif; ?>


        </div>


    <?php endforeach; ?>


    <!-- ==========================================
         Empty State
    =========================================== -->

    <?php if ($claimCount === 0): ?>

        <div class="empty-state">

            <div class="empty-icon">

                📭

            </div>

            <h4 class="mt-3">

                No Found Claims

            </h4>

            <p class="text-muted">

                There are currently no claims
                submitted for found items.

            </p>

        </div>

    <?php endif; ?>


</div>


</body>

</html>
