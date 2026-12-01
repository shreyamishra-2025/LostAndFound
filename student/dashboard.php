<?php

session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// React dashboard is now the official student dashboard.
header("Location: ../");
exit();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Dashboard - Lost & Found Portal</title>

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

        /* Navbar */

        .dashboard-navbar {
            background: linear-gradient(135deg, #4e73df, #224abe);
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.12);
        }

        .dashboard-navbar .navbar-brand {
            font-weight: 700;
            color: white;
        }

        .dashboard-navbar .navbar-text {
            color: rgba(255,255,255,0.9);
        }

        /* Main container */

        .dashboard-container {
            padding-top: 35px;
            padding-bottom: 50px;
        }

        /* Welcome section */

        .welcome-section {
            background: linear-gradient(135deg, #4e73df, #1cc88a);
            color: white;
            border-radius: 18px;
            padding: 30px;
            margin-bottom: 25px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.10);
        }

        .welcome-section h2 {
            font-weight: 700;
            margin-bottom: 8px;
        }

        .welcome-section p {
            margin-bottom: 0;
            opacity: 0.95;
        }

        /* Search */

        .dashboard-search {
            background: white;
            padding: 18px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.06);
            margin-bottom: 30px;
        }

        .dashboard-search input {
            height: 50px;
            border-radius: 10px 0 0 10px;
        }

        .dashboard-search button {
            height: 50px;
            border-radius: 0 10px 10px 0;
            padding-left: 25px;
            padding-right: 25px;
        }

        /* Statistics cards */

        .stat-card {
            background: white;
            border: none;
            border-radius: 16px;
            padding: 22px;
            height: 100%;
            box-shadow: 0 4px 15px rgba(0,0,0,0.06);
            transition: 0.25s ease;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 22px rgba(0,0,0,0.10);
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
            background: #eef2ff;
            margin-bottom: 15px;
        }

        .stat-number {
            font-size: 28px;
            font-weight: 700;
            color: #222;
        }

        .stat-title {
            color: #777;
            font-size: 14px;
            margin-top: 3px;
        }

        /* Section titles */

        .section-title {
            font-size: 21px;
            font-weight: 700;
            margin-bottom: 18px;
            color: #333;
        }

        /* Quick actions */

        .action-card {
            background: white;
            border-radius: 15px;
            padding: 22px;
            text-decoration: none;
            color: #333;
            display: block;
            height: 100%;
            box-shadow: 0 4px 15px rgba(0,0,0,0.06);
            transition: 0.25s ease;
        }

        .action-card:hover {
            transform: translateY(-4px);
            color: #4e73df;
            box-shadow: 0 8px 22px rgba(0,0,0,0.10);
        }

        .action-icon {
            font-size: 30px;
            margin-bottom: 12px;
        }

        .action-title {
            font-weight: 700;
            margin-bottom: 5px;
        }

        .action-description {
            font-size: 13px;
            color: #777;
        }

        /* Recent activity */

        .activity-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.06);
            overflow: hidden;
        }

        .activity-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 17px 20px;
            border-bottom: 1px solid #eee;
        }

        .activity-row:last-child {
            border-bottom: none;
        }

        .activity-icon {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            background: #eef2ff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
            margin-right: 13px;
        }

        .activity-name {
            font-weight: 600;
        }

        .activity-location {
            font-size: 13px;
            color: #777;
        }

        .activity-date {
            font-size: 12px;
            color: #888;
        }

        .status-badge {
            font-size: 11px;
            padding: 5px 9px;
            border-radius: 20px;
            background: #f1f3f5;
        }

        /* Empty state */

        .empty-state {
            text-align: center;
            padding: 35px;
            color: #777;
        }

        /* Mobile */

        @media (max-width: 576px) {

            .welcome-section {
                padding: 22px;
            }

            .dashboard-container {
                padding-top: 20px;
            }

            .dashboard-search input {
                border-radius: 10px;
                margin-bottom: 10px;
            }

            .dashboard-search button {
                width: 100%;
                border-radius: 10px;
            }

            .activity-row {
                align-items: flex-start;
            }

        }

    </style>
</head>

<body>

<!-- ================= NAVBAR ================= -->

<nav class="navbar navbar-expand-lg dashboard-navbar">
    <div class="container">

        <a class="navbar-brand" href="dashboard.php">
            📦 Lost & Found Portal
        </a>

        <div class="d-flex align-items-center">

            <span class="navbar-text me-3">
                👤 <?php echo htmlspecialchars($userName); ?>
            </span>

            <a
                href="../logout.php"
                class="btn btn-light btn-sm">
                Logout
            </a>

        </div>

    </div>
</nav>


<!-- ================= MAIN ================= -->

<div class="container dashboard-container">


    <!-- WELCOME -->

    <div class="welcome-section">

        <h2>
            Welcome back, <?php echo htmlspecialchars($userName); ?>! 👋
        </h2>

        <p>
            Find lost belongings, report found items, and help reconnect
            items with their owners.
        </p>

    </div>


    <!-- SEARCH -->

    <div class="dashboard-search">

        <form
            action="search.php"
            method="GET"
            class="row g-0">

            <div class="col-md">

                <input
                    type="text"
                    name="search"
                    class="form-control"
                    placeholder="Search for lost or found items...">

            </div>

            <div class="col-md-auto">

                <button
                    type="submit"
                    class="btn btn-primary">

                    🔎 Search Items

                </button>

            </div>

        </form>

    </div>


    <!-- ================= STATISTICS ================= -->

    <div class="section-title">
        Your Activity
    </div>

    <div class="row g-4 mb-5">

        <!-- Lost Reports -->

        <div class="col-6 col-lg-3">

            <div class="stat-card">

                <div class="stat-icon">
                    📋
                </div>

                <div class="stat-number">
                    <?php echo $myLostReports; ?>
                </div>

                <div class="stat-title">
                    My Lost Reports
                </div>

            </div>

        </div>


        <!-- Found Reports -->

        <div class="col-6 col-lg-3">

            <div class="stat-card">

                <div class="stat-icon">
                    🎒
                </div>

                <div class="stat-number">
                    <?php echo $myFoundReports; ?>
                </div>

                <div class="stat-title">
                    My Found Reports
                </div>

            </div>

        </div>


        <!-- Claims -->

        <div class="col-6 col-lg-3">

            <div class="stat-card">

                <div class="stat-icon">
                    🔖
                </div>

                <div class="stat-number">
                    <?php echo $totalClaims; ?>
                </div>

                <div class="stat-title">
                    My Claims
                </div>

            </div>

        </div>


        <!-- Pending -->

        <div class="col-6 col-lg-3">

            <div class="stat-card">

                <div class="stat-icon">
                    ⏳
                </div>

                <div class="stat-number">
                    <?php echo $pendingClaims; ?>
                </div>

                <div class="stat-title">
                    Pending Claims
                </div>

            </div>

        </div>

    </div>


    <!-- ================= QUICK ACTIONS ================= -->

    <div class="section-title">
        Quick Actions
    </div>

    <div class="row g-4 mb-5">

        <!-- Report Lost -->

        <div class="col-md-4">

            <a
                href="report_lost.php"
                class="action-card">

                <div class="action-icon">
                    🔍
                </div>

                <div class="action-title">
                    Report Lost Item
                </div>

                <div class="action-description">
                    Tell the college community about something you lost.
                </div>

            </a>

        </div>


        <!-- Report Found -->

        <div class="col-md-4">

            <a
                href="report_found.php"
                class="action-card">

                <div class="action-icon">
                    🎒
                </div>

                <div class="action-title">
                    Report Found Item
                </div>

                <div class="action-description">
                    Help someone recover an item you found.
                </div>

            </a>

        </div>


        <!-- Found Items -->

        <div class="col-md-4">

            <a
                href="found_items.php"
                class="action-card">

                <div class="action-icon">
                    📦
                </div>

                <div class="action-title">
                    Browse Found Items
                </div>

                <div class="action-description">
                    View items reported as found by students.
                </div>

            </a>

        </div>

    </div>


    <!-- ================= ADDITIONAL LINKS ================= -->

    <div class="row g-4 mb-5">

        <div class="col-md-6">

            <a
                href="my_reports.php"
                class="action-card">

                <div class="action-icon">
                    📑
                </div>

                <div class="action-title">
                    My Reports
                </div>

                <div class="action-description">
                    View, edit and manage your lost and found reports.
                </div>

            </a>

        </div>


        <div class="col-md-6">

            <a
                href="my_claims.php"
                class="action-card">

                <div class="action-icon">
                    📝
                </div>

                <div class="action-title">
                    My Claims
                </div>

                <div class="action-description">
                    Track the status of your submitted claims.
                </div>

            </a>

        </div>

    </div>


    <!-- ================= RECENT ACTIVITY ================= -->

    <div class="section-title">
        Recent Activity
    </div>

    <div class="activity-card mb-5">

        <?php if (count($recentActivities) > 0): ?>

            <?php foreach ($recentActivities as $activity): ?>

                <div class="activity-row">

                    <div class="d-flex align-items-center">

                        <div class="activity-icon">

                            <?php
                            echo $activity['type'] === 'Lost'
                                ? '🔍'
                                : '🎒';
                            ?>

                        </div>

                        <div>

                            <div class="activity-name">

                                <?php
                                echo htmlspecialchars(
                                    $activity['name']
                                );
                                ?>

                            </div>

                            <div class="activity-location">

                                📍
                                <?php
                                echo htmlspecialchars(
                                    $activity['location']
                                );
                                ?>

                            </div>

                        </div>

                    </div>


                    <div class="text-end">

                        <div class="activity-date">

                            <?php
                            echo formatDashboardDate(
                                $activity['date']
                            );
                            ?>

                        </div>

                        <span class="status-badge">

                            <?php
                            echo htmlspecialchars(
                                ucfirst($activity['status'])
                            );
                            ?>

                        </span>

                    </div>

                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <div class="empty-state">

                <div style="font-size: 35px;">
                    📭
                </div>

                <p class="mb-0">
                    No recent activity yet.
                </p>

            </div>

        <?php endif; ?>

    </div>


    <!-- ================= AVAILABLE FOUND ITEMS ================= -->

    <div class="text-center mb-4">

        <p class="text-muted mb-2">

            There are currently

            <strong>
                <?php echo $availableFoundItems; ?>
            </strong>

            found item(s) available in the portal.

        </p>

        <a
            href="found_items.php"
            class="btn btn-outline-primary">

            View Found Items →

        </a>

    </div>

</div>


<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>

</body>
</html>