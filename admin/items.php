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


// ==============================
// Delete Item
// ==============================

$message = "";
$messageType = "success";

if (isset($_POST['delete_item'])) {

    $itemId = $_POST['item_id'];

    try {

        $result = $db->lost_items->deleteOne([
            '_id' => new MongoDB\BSON\ObjectId($itemId)
        ]);

        if ($result->getDeletedCount() > 0) {

            $message = "Item deleted successfully.";

        } else {

            $message = "Item could not be found.";
            $messageType = "danger";
        }

    } catch (Exception $e) {

        $message = "Error deleting item.";
        $messageType = "danger";
    }
}


// ==============================
// Get Search / Filter Values
// ==============================

$search = trim($_GET['search'] ?? '');
$category = trim($_GET['category'] ?? '');
$status = trim($_GET['status'] ?? '');


// ==============================
// Build MongoDB Query
// ==============================

$query = [];


// Search
if ($search !== '') {

    $query['$or'] = [

        [
            'item_name' => [
                '$regex' => $search,
                '$options' => 'i'
            ]
        ],

        [
            'description' => [
                '$regex' => $search,
                '$options' => 'i'
            ]
        ],

        [
            'location' => [
                '$regex' => $search,
                '$options' => 'i'
            ]
        ]

    ];
}


// Category filter
if ($category !== '') {

    $query['category'] = $category;
}


// Status filter
if ($status !== '') {

    $query['status'] = $status;
}


// ==============================
// Get Items
// ==============================

$items = $db->lost_items->find(
    $query,
    [
        'sort' => [
            'created_at' => -1
        ]
    ]
);


// ==============================
// Get Categories
// ==============================

$categories = $db->lost_items->distinct('category');

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>
        Manage Items | Admin
    </title>


    <!-- Bootstrap -->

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
           Filter Card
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
           Items Card
        ============================== */

        .items-card {

            background: white;

            border-radius: 12px;

            padding: 25px;

            box-shadow:
                0 3px 15px
                rgba(0,0,0,.05);

        }


        .items-card h4 {

            font-weight: bold;

            margin-bottom: 20px;

        }


        /* ==============================
           Table
        ============================== */

        .table th {

            color: #666;

            font-size: 14px;

            white-space: nowrap;

        }


        .table td {

            vertical-align: middle;

        }


        .item-name {

            font-weight: 600;

            color: #333;

        }


        .description {

            max-width: 250px;

            color: #777;

            font-size: 13px;

        }


        .badge-lost {

            background: #ffe5e5;

            color: #d63333;

            padding: 6px 10px;

            border-radius: 20px;

            font-size: 12px;

        }


        .badge-found {

            background: #e4f8ed;

            color: #198754;

            padding: 6px 10px;

            border-radius: 20px;

            font-size: 12px;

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
        class="sidebar-link active">

        📦 Manage Items

    </a>


    <a
        href="users.php"
        class="sidebar-link">

        👥 Users

    </a>


    <a
        href="claims.php"
        class="sidebar-link">

        📋 Claims

    </a>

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
                Manage Lost Items
            </h2>

            <small class="text-muted">

                View and manage student reports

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
         SEARCH & FILTER
    ============================== -->

    <div class="filter-card">

        <form
            method="GET"
            action="items.php">

            <div class="row g-3">


                <!-- Search -->

                <div class="col-md-5">

                    <label class="form-label">

                        Search

                    </label>

                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Search item, description or location..."
                        value="<?php echo htmlspecialchars($search); ?>">

                </div>


                <!-- Category -->

                <div class="col-md-3">

                    <label class="form-label">

                        Category

                    </label>

                    <select
                        name="category"
                        class="form-select">

                        <option value="">
                            All Categories
                        </option>


                        <?php foreach ($categories as $cat): ?>

                            <option
                                value="<?php echo htmlspecialchars($cat); ?>"
                                <?php
                                echo
                                ($category === $cat)
                                ? 'selected'
                                : '';
                                ?>>

                                <?php
                                echo htmlspecialchars($cat);
                                ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <!-- Status -->

                <div class="col-md-2">

                    <label class="form-label">

                        Status

                    </label>

                    <select
                        name="status"
                        class="form-select">

                        <option value="">
                            All
                        </option>

                        <option
                            value="Lost"
                            <?php
                            echo
                            ($status === 'Lost')
                            ? 'selected'
                            : '';
                            ?>>

                            Lost

                        </option>

                        <option
                            value="Found"
                            <?php
                            echo
                            ($status === 'Found')
                            ? 'selected'
                            : '';
                            ?>>

                            Found

                        </option>

                    </select>

                </div>


                <!-- Buttons -->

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
         ITEMS TABLE
    ============================== -->

    <div class="items-card">

        <div
            class="d-flex justify-content-between align-items-center">

            <h4>
                Lost Item Reports
            </h4>

            <span class="text-muted">

                <?php

                echo $db->lost_items
                    ->countDocuments($query);

                ?>

                result(s)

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
                            Category
                        </th>

                        <th>
                            Description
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

                        <th>
                            Action
                        </th>

                    </tr>

                </thead>


                <tbody>


                <?php

                $hasItems = false;

                foreach ($items as $item):

                    $hasItems = true;

                    $itemId =
                        (string)$item['_id'];

                    $itemStatus =
                        $item['status']
                        ?? 'Lost';

                ?>

                    <tr>


                        <!-- Item -->

                        <td>

                            <div class="item-name">

                                📦

                                <?php

                                echo htmlspecialchars(
                                    $item['item_name']
                                    ?? 'Unknown Item'
                                );

                                ?>

                            </div>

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


                        <!-- Description -->

                        <td>

                            <div class="description">

                                <?php

                                echo htmlspecialchars(
                                    $item['description']
                                    ?? 'No description'
                                );

                                ?>

                            </div>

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

                            <?php if (
                                strtolower($itemStatus)
                                === 'found'
                            ): ?>

                                <span class="badge-found">

                                    Found

                                </span>

                            <?php else: ?>

                                <span class="badge-lost">

                                    Lost

                                </span>

                            <?php endif; ?>

                        </td>


                        <!-- Date -->

                        <td>

                            <small>

                                <?php

                                echo htmlspecialchars(
                                    $item['created_at']
                                    ?? '-'
                                );

                                ?>

                            </small>

                        </td>


                        <!-- Action -->

                        <td>

                            <form
                                method="POST"
                                action="items.php"
                                onsubmit="return confirm('Are you sure you want to delete this item?');">

                                <input
                                    type="hidden"
                                    name="item_id"
                                    value="<?php
                                    echo htmlspecialchars($itemId);
                                    ?>">

                                <button
                                    type="submit"
                                    name="delete_item"
                                    class="btn btn-sm btn-outline-danger">

                                    🗑️ Delete

                                </button>

                            </form>

                        </td>


                    </tr>

                <?php endforeach; ?>


                <?php if (!$hasItems): ?>

                    <tr>

                        <td
                            colspan="7"
                            class="empty-message">

                            📦

                            <br>

                            <strong>
                                No lost item reports found.
                            </strong>

                            <br>

                            <small>
                                Try changing your search or filter.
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
