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
// Delete Found Item
// ==============================

if (isset($_POST['delete_item'])) {

    $itemId = $_POST['item_id'];

    try {

        $item = $db->found_items->findOne([
            '_id' => new MongoDB\BSON\ObjectId($itemId)
        ]);

        if ($item) {

            // Delete image if it exists
            if (!empty($item['image'])) {

                $imagePath =
                    "../uploads/" . $item['image'];

                if (file_exists($imagePath)) {
                    unlink($imagePath);
                }
            }

            $result = $db->found_items->deleteOne([
                '_id' => new MongoDB\BSON\ObjectId($itemId)
            ]);

            if ($result->getDeletedCount() > 0) {

                $message =
                    "Found item deleted successfully.";

            } else {

                $message =
                    "Found item could not be deleted.";

                $messageType = "danger";
            }

        } else {

            $message = "Found item not found.";
            $messageType = "danger";
        }

    } catch (Exception $e) {

        $message =
            "Error deleting item.";

        $messageType = "danger";
    }
}


// ==============================
// Update Status
// ==============================

if (isset($_POST['update_status'])) {

    $itemId = $_POST['item_id'];
    $status = $_POST['status'];

    $allowedStatuses = [
        'available',
        'claimed',
        'returned'
    ];

    if (!in_array($status, $allowedStatuses)) {

        $message = "Invalid status.";
        $messageType = "danger";

    } else {

        try {

            $result = $db->found_items->updateOne(
                [
                    '_id' =>
                        new MongoDB\BSON\ObjectId($itemId)
                ],
                [
                    '$set' => [
                        'status' => $status,
                        'updated_at' =>
                            date("Y-m-d H:i:s")
                    ]
                ]
            );

            if ($result->getModifiedCount() > 0) {

                $message =
                    "Item status updated successfully.";

            } else {

                $message =
                    "Status is already set to this value.";
            }

        } catch (Exception $e) {

            $message =
                "Error updating status.";

            $messageType = "danger";
        }
    }
}


// ==============================
// Search
// ==============================

$search = trim(
    $_GET['search'] ?? ''
);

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
            'category' => [
                '$regex' => $search,
                '$options' => 'i'
            ]
        ],

        [
            'location' => [
                '$regex' => $search,
                '$options' => 'i'
            ]
        ],

        [
            'student_name' => [
                '$regex' => $search,
                '$options' => 'i'
            ]
        ]

    ];
}


// ==============================
// Get Found Items
// ==============================

$foundItems = $db->found_items->find(
    $query,
    [
        'sort' => [
            'created_at' => -1
        ]
    ]
);

$totalItems =
    $db->found_items->countDocuments($query);

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>
        Manage Found Items | Admin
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

        }


        .item-image {

            width: 70px;

            height: 70px;

            object-fit: cover;

            border-radius: 10px;

            border: 1px solid #ddd;

        }


        .no-image {

            width: 70px;

            height: 70px;

            border-radius: 10px;

            background: #f1f3f5;

            display: flex;

            justify-content: center;

            align-items: center;

            font-size: 28px;

        }


        .item-name {

            font-weight: 600;

        }


        .status {

            display: inline-block;

            padding: 6px 10px;

            border-radius: 20px;

            font-size: 12px;

            font-weight: 600;

        }


        .status-available {

            background: #d1e7dd;

            color: #0f5132;

        }


        .status-claimed {

            background: #fff3cd;

            color: #856404;

        }


        .status-returned {

            background: #cfe2ff;

            color: #084298;

        }


        .empty-message {

            text-align: center;

            color: #888;

            padding: 50px;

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

        📦 Lost Items

    </a>


    <a
        href="found_items.php"
        class="sidebar-link active">

        🔎 Found Items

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


    <!-- Topbar -->

    <div class="topbar">

        <div>

            <h2>
                Manage Found Items
            </h2>

            <small class="text-muted">

                Review items reported as found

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


    <!-- Message -->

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


    <!-- Search -->

    <div class="filter-card">

        <form
            method="GET"
            action="found_items.php">

            <div class="row g-3">

                <div class="col-md-10">

                    <label class="form-label">

                        Search Found Items

                    </label>

                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Search by item, category, location or student..."
                        value="<?php
                        echo htmlspecialchars(
                            $search
                        );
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


    <!-- Items -->

    <div class="items-card">

        <div
            class="d-flex justify-content-between align-items-center mb-3">

            <h4>
                Found Items
            </h4>

            <span class="text-muted">

                <?php echo $totalItems; ?>

                item(s)

            </span>

        </div>


        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead>

                    <tr>

                        <th>
                            Image
                        </th>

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
                            Reported By
                        </th>

                        <th>
                            Found Date
                        </th>

                        <th>
                            Status
                        </th>

                        <th>
                            Action
                        </th>

                    </tr>

                </thead>


                <tbody>


                <?php

                $hasItems = false;

                foreach ($foundItems as $item):

                    $hasItems = true;

                    $itemId =
                        (string)$item['_id'];

                    $status =
                        strtolower(
                            $item['status']
                            ?? 'available'
                        );

                ?>

                    <tr>


                        <!-- Image -->

                        <td>

                            <?php

                            if (
                                !empty(
                                    $item['image']
                                )
                            ):

                            ?>

                                <img
                                    src="../uploads/<?php
                                    echo htmlspecialchars(
                                        $item['image']
                                    );
                                    ?>"
                                    class="item-image"
                                    alt="Found item">

                            <?php else: ?>

                                <div class="no-image">
                                    📦
                                </div>

                            <?php endif; ?>

                        </td>


                        <!-- Item -->

                        <td>

                            <div class="item-name">

                                <?php

                                echo htmlspecialchars(
                                    $item['item_name']
                                    ?? 'Unknown Item'
                                );

                                ?>

                            </div>

                            <small class="text-muted">

                                <?php

                                echo htmlspecialchars(
                                    $item['description']
                                    ?? ''
                                );

                                ?>

                            </small>

                        </td>


                        <!-- Category -->

                        <td>

                            <?php

                            echo htmlspecialchars(
                                $item['category']
                                ?? '-'
                            );

                            ?>

                        </td>


                        <!-- Location -->

                        <td>

                            📍

                            <?php

                            echo htmlspecialchars(
                                $item['location']
                                ?? '-'
                            );

                            ?>

                        </td>


                        <!-- Student -->

                        <td>

                            <?php

                            echo htmlspecialchars(
                                $item['student_name']
                                ?? 'Unknown'
                            );

                            ?>

                        </td>


                        <!-- Date -->

                        <td>

                            <?php

                            echo htmlspecialchars(
                                $item['found_date']
                                ?? '-'
                            );

                            ?>

                        </td>


                        <!-- Status -->

                        <td>

                            <?php

                            if (
                                $status ===
                                'claimed'
                            ):

                            ?>

                                <span
                                    class="status status-claimed">

                                    Claimed

                                </span>

                            <?php

                            elseif (
                                $status ===
                                'returned'
                            ):

                            ?>

                                <span
                                    class="status status-returned">

                                    Returned

                                </span>

                            <?php else: ?>

                                <span
                                    class="status status-available">

                                    Available

                                </span>

                            <?php endif; ?>

                        </td>


                        <!-- Actions -->

                        <td>

                            <div class="d-flex gap-1">


                                <!-- Status -->

                                <form
                                    method="POST"
                                    action="found_items.php">

                                    <input
                                        type="hidden"
                                        name="item_id"
                                        value="<?php
                                        echo htmlspecialchars(
                                            $itemId
                                        );
                                        ?>">

                                    <select
                                        name="status"
                                        class="form-select form-select-sm mb-1">

                                        <option
                                            value="available"
                                            <?php
                                            echo $status ===
                                                'available'
                                                ? 'selected'
                                                : '';
                                            ?>>

                                            Available

                                        </option>

                                        <option
                                            value="claimed"
                                            <?php
                                            echo $status ===
                                                'claimed'
                                                ? 'selected'
                                                : '';
                                            ?>>

                                            Claimed

                                        </option>

                                        <option
                                            value="returned"
                                            <?php
                                            echo $status ===
                                                'returned'
                                                ? 'selected'
                                                : '';
                                            ?>>

                                            Returned

                                        </option>

                                    </select>


                                    <button
                                        type="submit"
                                        name="update_status"
                                        class="btn btn-sm btn-primary w-100">

                                        Update

                                    </button>

                                </form>


                                <!-- Delete -->

                                <form
                                    method="POST"
                                    action="found_items.php"
                                    onsubmit="return confirm('Delete this found-item report?');">

                                    <input
                                        type="hidden"
                                        name="item_id"
                                        value="<?php
                                        echo htmlspecialchars(
                                            $itemId
                                        );
                                        ?>">

                                    <button
                                        type="submit"
                                        name="delete_item"
                                        class="btn btn-sm btn-danger">

                                        🗑️

                                    </button>

                                </form>


                            </div>

                        </td>


                    </tr>

                <?php endforeach; ?>


                <?php if (!$hasItems): ?>

                    <tr>

                        <td
                            colspan="8"
                            class="empty-message">

                            <div
                                style="font-size: 50px;">

                                🔎

                            </div>

                            <strong>

                                No found items found.

                            </strong>

                            <br>

                            <small>

                                Student-reported found items
                                will appear here.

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
