<?php

session_start();

require_once '../config/database.php';

// ==============================
// Protect Admin Dashboard
// ==============================

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}


// ==============================
// MongoDB Statistics
// ==============================

// Total Students
$totalUsers = $db->users->countDocuments([
    'role' => 'student'
]);


// Total Lost Items
$totalLost = $db->lost_items->countDocuments();


// Total Found Items
try {
    $totalFound = $db->found_items->countDocuments();
} catch (Exception $e) {
    $totalFound = 0;
}


// Total Lost Item Claims
try {
    $totalClaims = $db->claims->countDocuments();
} catch (Exception $e) {
    $totalClaims = 0;
}


// Total Found Item Claims
try {
    $totalFoundClaims = $db->found_claim->countDocuments();
} catch (Exception $e) {
    $totalFoundClaims = 0;
}


// Pending Lost Claims
try {
    $pendingClaims = $db->claims->countDocuments([
        'status' => 'pending'
    ]);
} catch (Exception $e) {
    $pendingClaims = 0;
}


// Pending Found Claims
try {
    $pendingFoundClaims = $db->found_claim->countDocuments([
        'status' => 'pending'
    ]);
} catch (Exception $e) {
    $pendingFoundClaims = 0;
}


// ==============================
// Recent Lost Items
// ==============================

$recentItems = $db->lost_items->find(
    [],
    [
        'sort' => [
            'created_at' => -1
        ],
        'limit' => 5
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
        Admin Dashboard | Lost & Found Portal
    </title>


    <!-- Bootstrap -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">


    <!-- Project CSS -->

    <link
        rel="stylesheet"
        href="../assets/css/style.css">


    <style>

        body {
            background: #f5f7fb;
            font-family: Arial, Helvetica, sans-serif;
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

            overflow-y: auto;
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

            opacity: 0.8;
        }


        .sidebar-section {

            font-size: 11px;

            text-transform: uppercase;

            letter-spacing: 1px;

            opacity: 0.65;

            margin:

                22px 10px 8px;
        }


        .sidebar-link {

            display: block;

            color: white;

            text-decoration: none;

            padding: 12px 15px;

            border-radius: 8px;

            margin-bottom: 8px;

            transition: 0.2s;
        }


        .sidebar-link:hover,
        .sidebar-link.active {

            background:
                rgba(255,255,255,0.18);

            color: white;
        }


        .sidebar-link .badge {

            float: right;

            background: white;

            color: #4e73df;

            font-size: 11px;
        }


        .logout-link {

            margin-top: 30px;

            background:
                rgba(0,0,0,0.15);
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
                rgba(0,0,0,0.05);

            display: flex;

            justify-content: space-between;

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
           Statistics
        ============================== */

        .stat-card {

            background: white;

            border-radius: 12px;

            padding: 22px;

            box-shadow:
                0 3px 15px
                rgba(0,0,0,0.05);

            display: flex;

            justify-content: space-between;

            align-items: center;

            height: 125px;

            transition: 0.2s;
        }


        .stat-card:hover {

            transform:
                translateY(-3px);

            box-shadow:
                0 6px 20px
                rgba(0,0,0,0.08);
        }


        .stat-title {

            color: #777;

            font-size: 14px;

            margin-bottom: 5px;
        }


        .stat-number {

            font-size: 30px;

            font-weight: bold;

            color: #333;
        }


        .stat-icon {

            width: 55px;

            height: 55px;

            border-radius: 12px;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 25px;
        }


        .blue {

            background: #e8efff;
        }


        .orange {

            background: #fff1df;
        }


        .green {

            background: #e4f8ed;
        }


        .purple {

            background: #f0e7ff;
        }


        .red {

            background: #ffe5e5;
        }


        .teal {

            background: #e0f7f5;
        }


        /* ==============================
           Quick Actions
        ============================== */

        .quick-actions {

            background: white;

            border-radius: 12px;

            padding: 25px;

            margin-top: 30px;

            box-shadow:
                0 3px 15px
                rgba(0,0,0,0.05);
        }


        .quick-actions h4 {

            font-weight: bold;

            margin-bottom: 20px;
        }


        .action-card {

            display: block;

            text-decoration: none;

            color: #333;

            background: #f8f9fa;

            border-radius: 10px;

            padding: 18px;

            transition: 0.2s;

            height: 100%;
        }


        .action-card:hover {

            background: #eef2ff;

            transform:
                translateY(-2px);

            color: #333;
        }


        .action-icon {

            font-size: 28px;

            margin-bottom: 8px;
        }


        .action-title {

            font-weight: bold;

            margin-bottom: 3px;
        }


        .action-description {

            font-size: 13px;

            color: #777;
        }


        /* ==============================
           Reports
        ============================== */

        .reports-card {

            background: white;

            border-radius: 12px;

            padding: 25px;

            margin-top: 30px;

            box-shadow:
                0 3px 15px
                rgba(0,0,0,0.05);
        }


        .reports-card h4 {

            font-weight: bold;

            margin-bottom: 20px;
        }


        .table th {

            color: #666;

            font-size: 14px;
        }


        .table td {

            vertical-align: middle;
        }


        .badge-lost {

            background: #ffe5e5;

            color: #d63333;

            padding: 6px 10px;

            border-radius: 20px;
        }


        .empty-message {

            text-align: center;

            color: #888;

            padding: 30px;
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
    <link rel="stylesheet" href="../assets/css/admin-dashboard.css">
</head>


<body class="admin-shell admin-dashboard-page">


<!-- ==============================
     SIDEBAR
============================== -->

<aside class="admin-sidebar">


    <!-- Brand -->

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


    <!-- Main -->

    <div class="sidebar-section">
        Main
    </div>


    <a
        href="dashboard.php"
        class="sidebar-link active">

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


    <!-- Claims -->

    <div class="sidebar-section">
        Claim Management
    </div>


    <!-- Lost Item Claims -->

    <a
        href="claims.php"
        class="sidebar-link">

        📋 Lost Item Claims

        <?php if ($pendingClaims > 0): ?>

            <span class="badge rounded-pill">
                <?php echo $pendingClaims; ?>
            </span>

        <?php endif; ?>

    </a>


    <!-- Found Item Claims -->

    <a
        href="found_claims.php"
        class="sidebar-link">

        🔎 Found Item Claims

        <?php if ($pendingFoundClaims > 0): ?>

            <span class="badge rounded-pill">
                <?php echo $pendingFoundClaims; ?>
            </span>

        <?php endif; ?>

    </a>


    <!-- Logout -->

    <a
        href="../logout.php"
        class="sidebar-link logout-link">

        🚪 Logout

    </a>


</aside>



<!-- ==============================
     MAIN CONTENT
============================== -->

<main class="admin-main">


    <!-- ==============================
         TOP BAR
    ============================== -->

    <div class="topbar">

        <div>

            <h2>
                Admin Dashboard
            </h2>

            <small class="text-muted">
                Overview of the Lost & Found Portal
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

    <section class="admin-welcome" aria-labelledby="admin-welcome-title">
        <div class="admin-welcome-copy">
            <span class="admin-welcome-kicker">CAMPUS PORTAL · ADMIN CONTROL CENTER</span>
            <h1 id="admin-welcome-title">Welcome back, <?= htmlspecialchars(explode(' ', $_SESSION['admin_name'] ?? 'Administrator')[0], ENT_QUOTES, 'UTF-8') ?></h1>
            <p>Keep campus reports moving. Review new claims, manage item listings, and stay on top of student activity.</p>
            <div class="admin-welcome-actions">
                <a href="claims.php">Review lost claims <span>→</span></a>
                <a href="found_claims.php">Review found claims <span>→</span></a>
                <a href="items.php">Manage reports <span>→</span></a>
            </div>
        </div>
        <div class="admin-welcome-art" aria-hidden="true">
            <div class="admin-welcome-orbit"></div>
            <div class="admin-welcome-box">📦</div>
            <div class="admin-welcome-chip">Portal overview <strong>Today</strong></div>
        </div>
    </section>



    <!-- ==============================
         STATISTICS
    ============================== -->

    <div class="row g-4">


        <!-- Students -->

        <div class="col-lg-3 col-md-6">

            <div class="stat-card">

                <div>

                    <div class="stat-title">
                        Total Students
                    </div>

                    <div class="stat-number">

                        <?php
                        echo $totalUsers;
                        ?>

                    </div>

                </div>

                <div class="stat-icon blue">
                    👥
                </div>

            </div>

        </div>



        <!-- Lost Items -->

        <div class="col-lg-3 col-md-6">

            <div class="stat-card">

                <div>

                    <div class="stat-title">
                        Lost Items
                    </div>

                    <div class="stat-number">

                        <?php
                        echo $totalLost;
                        ?>

                    </div>

                </div>

                <div class="stat-icon orange">
                    🔍
                </div>

            </div>

        </div>



        <!-- Found Items -->

        <div class="col-lg-3 col-md-6">

            <div class="stat-card">

                <div>

                    <div class="stat-title">
                        Found Items
                    </div>

                    <div class="stat-number">

                        <?php
                        echo $totalFound;
                        ?>

                    </div>

                </div>

                <div class="stat-icon green">
                    🎒
                </div>

            </div>

        </div>



        <!-- Total Claims -->

        <div class="col-lg-3 col-md-6">

            <div class="stat-card">

                <div>

                    <div class="stat-title">
                        Total Claims
                    </div>

                    <div class="stat-number">

                        <?php
                        echo $totalClaims
                            + $totalFoundClaims;
                        ?>

                    </div>

                </div>

                <div class="stat-icon purple">
                    📋
                </div>

            </div>

        </div>

    </div>



    <!-- ==============================
         CLAIM STATISTICS
    ============================== -->

    <div class="row g-4 mt-1">


        <!-- Lost Claims -->

        <div class="col-lg-6">

            <div class="stat-card">

                <div>

                    <div class="stat-title">
                        Pending Lost Item Claims
                    </div>

                    <div class="stat-number">

                        <?php
                        echo $pendingClaims;
                        ?>

                    </div>

                </div>

                <div class="stat-icon red">
                    ⏳
                </div>

            </div>

        </div>



        <!-- Found Claims -->

        <div class="col-lg-6">

            <div class="stat-card">

                <div>

                    <div class="stat-title">
                        Pending Found Item Claims
                    </div>

                    <div class="stat-number">

                        <?php
                        echo $pendingFoundClaims;
                        ?>

                    </div>

                </div>

                <div class="stat-icon teal">
                    🔎
                </div>

            </div>

        </div>

    </div>



    <!-- ==============================
         QUICK ACTIONS
    ============================== -->

    <div class="quick-actions">

        <h4>
            Quick Actions
        </h4>


        <div class="row g-3">


            <!-- Manage Items -->

            <div class="col-lg-3 col-md-6">

                <a
                    href="items.php"
                    class="action-card">

                    <div class="action-icon">
                        📦
                    </div>

                    <div class="action-title">
                        Manage Items
                    </div>

                    <div class="action-description">
                        View and manage lost item reports.
                    </div>

                </a>

            </div>



            <!-- Users -->

            <div class="col-lg-3 col-md-6">

                <a
                    href="users.php"
                    class="action-card">

                    <div class="action-icon">
                        👥
                    </div>

                    <div class="action-title">
                        Students
                    </div>

                    <div class="action-description">
                        View registered students.
                    </div>

                </a>

            </div>



            <!-- Lost Claims -->

            <div class="col-lg-3 col-md-6">

                <a
                    href="claims.php"
                    class="action-card">

                    <div class="action-icon">
                        📋
                    </div>

                    <div class="action-title">
                        Lost Claims
                    </div>

                    <div class="action-description">
                        Review claims submitted for lost items.
                    </div>

                </a>

            </div>



            <!-- Found Claims -->

            <div class="col-lg-3 col-md-6">

                <a
                    href="found_claims.php"
                    class="action-card">

                    <div class="action-icon">
                        🔎
                    </div>

                    <div class="action-title">
                        Found Claims
                    </div>

                    <div class="action-description">
                        Review claims submitted for found items.
                    </div>

                </a>

            </div>


        </div>

    </div>



    <!-- ==============================
         RECENT LOST ITEM REPORTS
    ============================== -->

    <div class="reports-card">


        <div
            class="d-flex justify-content-between align-items-center flex-wrap gap-2">

            <h4>
                Recent Lost Item Reports
            </h4>


            <a
                href="items.php"
                class="btn btn-sm btn-primary">

                View All

            </a>

        </div>


        <div class="table-responsive">

            <table class="table table-hover">


                <thead>

                    <tr>

                        <th>
                            Item
                        </th>

                        <th>
                            Category
                        </th>

                        <th>
                            Location
                        </th>

                        <th>
                            Status
                        </th>

                        <th>
                            Date
                        </th>

                    </tr>

                </thead>


                <tbody>


                <?php

                $hasItems = false;

                foreach ($recentItems as $item):

                    $hasItems = true;

                ?>


                    <tr>


                        <!-- Item -->

                        <td>

                            <strong>

                                <?php

                                echo htmlspecialchars(
                                    $item['item_name']
                                    ?? 'Unknown'
                                );

                                ?>

                            </strong>

                        </td>



                        <!-- Category -->

                        <td>

                            <?php

                            echo htmlspecialchars(
                                $item['category']
                                ?? 'Other'
                            );

                            ?>

                        </td>



                        <!-- Location -->

                        <td>

                            📍

                            <?php

                            echo htmlspecialchars(
                                $item['location']
                                ?? 'Unknown'
                            );

                            ?>

                        </td>



                        <!-- Status -->

                        <td>

                            <span class="badge-lost">

                                <?php

                                echo htmlspecialchars(
                                    $item['status']
                                    ?? 'Lost'
                                );

                                ?>

                            </span>

                        </td>



                        <!-- Date -->

                        <td>

                            <?php

                            echo htmlspecialchars(
                                $item['created_at']
                                ?? '-'
                            );

                            ?>

                        </td>


                    </tr>


                <?php endforeach; ?>



                <?php if (!$hasItems): ?>


                    <tr>

                        <td
                            colspan="5"
                            class="empty-message">

                            No lost item reports found.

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
