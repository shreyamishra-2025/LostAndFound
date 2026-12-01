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
// Delete User
// ==============================

$message = "";
$messageType = "success";

if (isset($_POST['delete_user'])) {

    $userId = $_POST['user_id'];

    // Don't allow admin to delete their own account
    if ($userId === $_SESSION['admin_id']) {

        $message = "You cannot delete your own admin account.";
        $messageType = "danger";

    } else {

        try {

            $result = $db->users->deleteOne([
                '_id' => new MongoDB\BSON\ObjectId($userId)
            ]);

            if ($result->getDeletedCount() > 0) {

                $message = "User deleted successfully.";

            } else {

                $message = "User could not be found.";
                $messageType = "danger";
            }

        } catch (Exception $e) {

            $message = "Error deleting user.";
            $messageType = "danger";
        }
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
            'name' => [
                '$regex' => $search,
                '$options' => 'i'
            ]
        ],

        [
            'email' => [
                '$regex' => $search,
                '$options' => 'i'
            ]
        ]

    ];
}


// ==============================
// Get Users
// ==============================

$users = $db->users->find(
    $query,
    [
        'sort' => [
            'created_at' => -1
        ]
    ]
);


// Count
$totalUsers = $db->users->countDocuments($query);

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>
        Manage Users | Admin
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
           Users Table
        ============================== */

        .users-card {

            background: white;

            border-radius: 12px;

            padding: 25px;

            box-shadow:
                0 3px 15px
                rgba(0,0,0,.05);

        }


        .users-card h4 {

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


        .user-avatar {

            width: 40px;

            height: 40px;

            border-radius: 50%;

            background: #e8efff;

            color: #4e73df;

            display: inline-flex;

            align-items: center;

            justify-content: center;

            font-weight: bold;

            margin-right: 10px;

        }


        .user-name {

            font-weight: 600;

        }


        .role-student {

            background: #e8efff;

            color: #4e73df;

            padding: 6px 10px;

            border-radius: 20px;

            font-size: 12px;

        }


        .role-admin {

            background: #f0e7ff;

            color: #6f42c1;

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
        class="sidebar-link">

        📦 Manage Items

    </a>


    <a
        href="users.php"
        class="sidebar-link active">

        👥 Users

    </a>


    <a
        href="claims.php"
        class="sidebar-link">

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
                Manage Users
            </h2>

            <small class="text-muted">

                View and manage registered users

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
            action="users.php">

            <div class="row g-3">

                <div class="col-md-10">

                    <label class="form-label">

                        Search Users

                    </label>

                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Search by name or email..."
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
         USERS TABLE
    ============================== -->

    <div class="users-card">

        <div
            class="d-flex justify-content-between align-items-center mb-3">

            <h4>
                Registered Users
            </h4>

            <span class="text-muted">

                <?php echo $totalUsers; ?>

                user(s)

            </span>

        </div>


        <div class="table-responsive">

            <table class="table table-hover">

                <thead>

                    <tr>

                        <th>
                            User
                        </th>

                        <th>
                            Email
                        </th>

                        <th>
                            Role
                        </th>

                        <th>
                            Registered
                        </th>

                        <th>
                            Action
                        </th>

                    </tr>

                </thead>


                <tbody>


                <?php

                $hasUsers = false;

                foreach ($users as $user):

                    $hasUsers = true;

                    $userId =
                        (string)$user['_id'];

                    $userName =
                        $user['name']
                        ?? 'Unknown';

                    $role =
                        $user['role']
                        ?? 'student';

                    // First letter for avatar
                    $initial =
                        strtoupper(
                            substr($userName, 0, 1)
                        );

                ?>

                    <tr>


                        <!-- User -->

                        <td>

                            <span class="user-avatar">

                                <?php
                                echo htmlspecialchars(
                                    $initial
                                );
                                ?>

                            </span>

                            <span class="user-name">

                                <?php
                                echo htmlspecialchars(
                                    $userName
                                );
                                ?>

                            </span>

                        </td>


                        <!-- Email -->

                        <td>

                            <?php

                            echo htmlspecialchars(
                                $user['email']
                                ?? '-'
                            );

                            ?>

                        </td>


                        <!-- Role -->

                        <td>

                            <?php if ($role === 'admin'): ?>

                                <span class="role-admin">

                                    Admin

                                </span>

                            <?php else: ?>

                                <span class="role-student">

                                    Student

                                </span>

                            <?php endif; ?>

                        </td>


                        <!-- Date -->

                        <td>

                            <small>

                                <?php

                                echo htmlspecialchars(
                                    $user['created_at']
                                    ?? '-'
                                );

                                ?>

                            </small>

                        </td>


                        <!-- Action -->

                        <td>

                            <?php if (
                                $userId
                                !== $_SESSION['admin_id']
                            ): ?>

                                <form
                                    method="POST"
                                    action="users.php"
                                    onsubmit="return confirm('Are you sure you want to delete this user?');">

                                    <input
                                        type="hidden"
                                        name="user_id"
                                        value="<?php
                                        echo htmlspecialchars(
                                            $userId
                                        );
                                        ?>">

                                    <button
                                        type="submit"
                                        name="delete_user"
                                        class="btn btn-sm btn-outline-danger">

                                        🗑️ Delete

                                    </button>

                                </form>

                            <?php else: ?>

                                <span
                                    class="text-muted">

                                    Current Admin

                                </span>

                            <?php endif; ?>

                        </td>


                    </tr>

                <?php endforeach; ?>


                <?php if (!$hasUsers): ?>

                    <tr>

                        <td
                            colspan="5"
                            class="empty-message">

                            👥

                            <br>

                            <strong>
                                No users found.
                            </strong>

                            <br>

                            <small>
                                Try changing your search.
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
