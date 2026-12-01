<?php

session_start();

require_once '../config/database.php';

// ==============================
// Protect Admin Page
// ==============================

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$message = "";
$messageType = "success";


// ==============================
// Update Claim Status
// ==============================

if (isset($_POST['update_status'])) {

    $claimId = $_POST['claim_id'];
    $newStatus = $_POST['status'];

    try {

        $db->claims->updateOne(
            [
                '_id' => new MongoDB\BSON\ObjectId($claimId)
            ],
            [
                '$set' => [
                    'status' => $newStatus,
                    'updated_at' => date("Y-m-d H:i:s")
                ]
            ]
        );

        $message = "Claim status updated successfully.";

    } catch (Exception $e) {

        $message = "Error updating claim.";
        $messageType = "danger";
    }
}


// ==============================
// Delete Claim
// ==============================

if (isset($_POST['delete_claim'])) {

    $claimId = $_POST['claim_id'];

    try {

        $result = $db->claims->deleteOne([
            '_id' => new MongoDB\BSON\ObjectId($claimId)
        ]);

        if ($result->getDeletedCount() > 0) {

            $message = "Claim deleted successfully.";

        } else {

            $message = "Claim not found.";
            $messageType = "danger";
        }

    } catch (Exception $e) {

        $message = "Error deleting claim.";
        $messageType = "danger";
    }
}


// ==============================
// Search
// ==============================

$search = trim($_GET['search'] ?? '');

$query = [];

if ($search !== '') {

    $query['$or'] = [

        [
            'item_name' => [
                '$regex' => $search,
                '$options' => 'i'
            ]
        ],

        [
            'claimant_name' => [
                '$regex' => $search,
                '$options' => 'i'
            ]
        ],

        [
            'claimant_email' => [
                '$regex' => $search,
                '$options' => 'i'
            ]
        ]

    ];
}


// ==============================
// Get Claims
// ==============================

$claims = $db->claims->find(
    $query,
    [
        'sort' => [
            'created_at' => -1
        ]
    ]
);

$totalClaims = $db->claims->countDocuments($query);

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>
        Manage Claims | Admin
    </title>


    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">


    <style>

        body {

            margin: 0;

            background: #f5f7fb;

            font-family:
                Arial,
                Helvetica,
                sans-serif;

        }


        /* ==============================
           Sidebar
        ============================== */

        .admin-sidebar {

            width: 250px;

            min-height: 100vh;

            background: #4e73df;

            color: white;

            position: fixed;

            left: 0;

            top: 0;

            padding: 25px 15px;

        }


        .admin-brand {

            text-align: center;

            margin-bottom: 35px;

        }


        .admin-brand-icon {

            font-size: 40px;

        }


        .admin-brand h3 {

            margin: 5px 0 0;

            font-weight: bold;

        }


        .admin-brand p {

            margin: 0;

            font-size: 13px;

            opacity: .8;

        }


        .sidebar-link {

            display: block;

            color: white;

            text-decoration: none;

            padding: 12px 15px;

            border-radius: 8px;

            margin-bottom: 8px;

            transition: .2s;

        }


        .sidebar-link:hover,
        .sidebar-link.active {

            background:
                rgba(255,255,255,.18);

            color: white;

        }


        .logout-link {

            margin-top: 30px;

            background:
                rgba(0,0,0,.15);

        }


        /* ==============================
           Main
        ============================== */

        .admin-main {

            margin-left: 250px;

            padding: 30px;

        }


        .topbar {

            background: white;

            border-radius: 12px;

            padding: 18px 25px;

            margin-bottom: 25px;

            box-shadow:
                0 3px 15px
                rgba(0,0,0,.05);

            display: flex;

            justify-content:
                space-between;

            align-items: center;

        }


        .topbar h2 {

            margin: 0;

            font-weight: bold;

            color: #333;

        }


        .admin-user {

            color: #666;

        }


        /* ==============================
           Search
        ============================== */

        .filter-card {

            background: white;

            border-radius: 12px;

            padding: 20px;

            margin-bottom: 25px;

            box-shadow:
                0 3px 15px
                rgba(0,0,0,.05);

        }


        /* ==============================
           Claims
        ============================== */

        .claims-card {

            background: white;

            border-radius: 12px;

            padding: 25px;

            box-shadow:
                0 3px 15px
                rgba(0,0,0,.05);

        }


        .claims-card h4 {

            font-weight: bold;

        }


        .table th {

            color: #666;

            font-size: 14px;

            white-space: nowrap;

        }


        .table td {

            vertical-align: middle;

        }


        .claimant-name {

            font-weight: 600;

        }


        .claim-status {

            padding: 6px 10px;

            border-radius: 20px;

            font-size: 12px;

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


        .empty-message {

            text-align: center;

            color: #888;

            padding: 40px;

        }


        /* ==============================
           Responsive
        ============================== */

        @media (max-width: 768px) {

            .admin-sidebar {

                width: 100%;

                min-height: auto;

                position: relative;

            }


            .admin-main {

                margin-left: 0;

            }


            .topbar {

                flex-direction: column;

                align-items: flex-start;

                gap: 10px;

            }

        }

    </style>
    <link rel="stylesheet" href="../assets/css/admin-ui.css">

</head>


<body class="admin-shell">


<!-- ==============================
     SIDEBAR
============================== -->

<aside class="admin-sidebar">

    <div class="admin-brand">

        <div class="admin-brand-icon">
            📦
        </div>

        <h3>
            Lost & Found
        </h3>

        <p>
            Admin Panel
        </p>

    </div>


    <a
        href="dashboard.php"
        class="sidebar-link">

        📊 Dashboard

    </a>


    <a
        href="items.php"
        class="sidebar-link">

        📦 Manage Items

    </a>


    <a
        href="users.php"
        class="sidebar-link">

        👥 Users

    </a>


    <a
        href="claims.php"
        class="sidebar-link active">

        📋 Claims

    </a>

    <a href="items.php" class="sidebar-link">📦 Lost Items</a>
    <a href="found_items.php" class="sidebar-link">🔎 Found Items</a>
    <a href="found_claims.php" class="sidebar-link">🤝 Found Claims</a>


    <a
        href="../logout.php"
        class="sidebar-link logout-link">

        🚪 Logout

    </a>

</aside>



<!-- ==============================
     MAIN
============================== -->

<main class="admin-main">


    <!-- Top Bar -->

    <div class="topbar">

        <div>

            <h2>
                Manage Claims
            </h2>

            <small class="text-muted">

                Review student claims for lost items

            </small>

        </div>


        <div class="admin-user">

            👤

            <?php

            echo htmlspecialchars(
                $_SESSION['admin_name']
                ?? 'Administrator'
            );

            ?>

        </div>

    </div>



    <!-- ==============================
         MESSAGE
    ============================== -->

    <?php if ($message !== ''): ?>

        <div
            class="alert alert-<?php echo $messageType; ?>">

            <?php

            echo htmlspecialchars($message);

            ?>

        </div>

    <?php endif; ?>



    <!-- ==============================
         SEARCH
    ============================== -->

    <div class="filter-card">

        <form
            method="GET"
            action="claims.php">

            <div class="row g-3">

                <div class="col-md-10">

                    <label class="form-label">

                        Search Claims

                    </label>

                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Search by item, claimant name or email..."
                        value="<?php
                        echo htmlspecialchars($search);
                        ?>">

                </div>


                <div
                    class="col-md-2 d-flex align-items-end">

                    <button
                        type="submit"
                        class="btn btn-primary w-100">

                        🔍 Search

                    </button>

                </div>

            </div>

        </form>

    </div>



    <!-- ==============================
         CLAIMS TABLE
    ============================== -->

    <div class="claims-card">

        <div
            class="d-flex justify-content-between align-items-center mb-3">

            <h4>
                Item Claims
            </h4>

            <span class="text-muted">

                <?php echo $totalClaims; ?>

                claim(s)

            </span>

        </div>


        <div class="table-responsive">

            <table class="table table-hover">

                <thead>

                    <tr>

                        <th>
                            Item
                        </th>

                        <th>
                            Claimant
                        </th>

                        <th>
                            Email
                        </th>

                        <th>
                            Reason
                        </th>

                        <th>
                            Status
                        </th>

                        <th>
                            Date
                        </th>

                        <th>
                            Action
                        </th>

                    </tr>

                </thead>


                <tbody>


                <?php

                $hasClaims = false;

                foreach ($claims as $claim):

                    $hasClaims = true;

                    $claimId =
                        (string)$claim['_id'];

                    $claimStatus =
                        strtolower(
                            $claim['status']
                            ?? 'pending'
                        );

                ?>

                    <tr>


                        <!-- Item -->

                        <td>

                            <strong>

                                📦

                                <?php

                                echo htmlspecialchars(
                                    $claim['item_name']
                                    ?? 'Unknown Item'
                                );

                                ?>

                            </strong>

                        </td>


                        <!-- Claimant -->

                        <td>

                            <span class="claimant-name">

                                <?php

                                echo htmlspecialchars(
                                    $claim['claimant_name']
                                    ?? 'Unknown'
                                );

                                ?>

                            </span>

                        </td>


                        <!-- Email -->

                        <td>

                            <?php

                            echo htmlspecialchars(
                                $claim['claimant_email']
                                ?? '-'
                            );

                            ?>

                        </td>


                        <!-- Reason -->

                        <td>

                            <small>

                                <?php

                                echo htmlspecialchars(
                                    $claim['reason']
                                    ?? 'No reason provided'
                                );

                                ?>

                            </small>

                        </td>


                        <!-- Status -->

                        <td>

                            <?php

                            if (
                                $claimStatus
                                === 'approved'
                            ):

                            ?>

                                <span
                                    class="claim-status status-approved">

                                    Approved

                                </span>

                            <?php

                            elseif (
                                $claimStatus
                                === 'rejected'
                            ):

                            ?>

                                <span
                                    class="claim-status status-rejected">

                                    Rejected

                                </span>

                            <?php else: ?>

                                <span
                                    class="claim-status status-pending">

                                    Pending

                                </span>

                            <?php endif; ?>

                        </td>


                        <!-- Date -->

                        <td>

                            <small>

                                <?php

                                echo htmlspecialchars(
                                    $claim['created_at']
                                    ?? '-'
                                );

                                ?>

                            </small>

                        </td>


                        <!-- Actions -->

                        <td>

                            <div class="d-flex gap-1">


                                <!-- Approve -->

                                <form
                                    method="POST"
                                    action="claims.php">

                                    <input
                                        type="hidden"
                                        name="claim_id"
                                        value="<?php
                                        echo htmlspecialchars(
                                            $claimId
                                        );
                                        ?>">

                                    <input
                                        type="hidden"
                                        name="status"
                                        value="approved">

                                    <button
                                        type="submit"
                                        name="update_status"
                                        class="btn btn-sm btn-success"
                                        title="Approve">

                                        ✓

                                    </button>

                                </form>


                                <!-- Reject -->

                                <form
                                    method="POST"
                                    action="claims.php">

                                    <input
                                        type="hidden"
                                        name="claim_id"
                                        value="<?php
                                        echo htmlspecialchars(
                                            $claimId
                                        );
                                        ?>">

                                    <input
                                        type="hidden"
                                        name="status"
                                        value="rejected">

                                    <button
                                        type="submit"
                                        name="update_status"
                                        class="btn btn-sm btn-warning"
                                        title="Reject">

                                        ✕

                                    </button>

                                </form>


                                <!-- Delete -->

                                <form
                                    method="POST"
                                    action="claims.php"
                                    onsubmit="return confirm('Delete this claim?');">

                                    <input
                                        type="hidden"
                                        name="claim_id"
                                        value="<?php
                                        echo htmlspecialchars(
                                            $claimId
                                        );
                                        ?>">

                                    <button
                                        type="submit"
                                        name="delete_claim"
                                        class="btn btn-sm btn-danger"
                                        title="Delete">

                                        🗑️

                                    </button>

                                </form>

                            </div>

                        </td>


                    </tr>

                <?php endforeach; ?>


                <?php if (!$hasClaims): ?>

                    <tr>

                        <td
                            colspan="7"
                            class="empty-message">

                            📋

                            <br>

                            <strong>
                                No claims found.
                            </strong>

                            <br>

                            <small>
                                Student claims will appear here.
                            </small>

                        </td>

                    </tr>

                <?php endif; ?>


                </tbody>

            </table>

        </div>

    </div>


</main>


</body>

</html>
