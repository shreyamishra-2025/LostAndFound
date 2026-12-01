<?php

require_once '../config/auth.php';
require_once '../config/database.php';

$studentId = $_SESSION['user_id'];

// Get reports submitted by the logged-in student
$reports = $db->lost_items->find(
    [
        'student_id' => $studentId
    ],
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

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Reports | Lost & Found Portal</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link
        rel="stylesheet"
        href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/student-pages.css">

</head>

<body class="portal-shell">

<?php include __DIR__ . '/portal_nav.php'; ?>

<div class="container py-5 portal-content reports-content">

    <!-- Header -->

    <div class="d-flex justify-content-between align-items-center mb-4 portal-page-heading page-header">

        <div>

            <h2 class="fw-bold text-primary">
                📋 My Reports
            </h2>

            <p class="text-muted mb-0">
                View all the items you have reported.
            </p>

        </div>

        <a
            href="dashboard.php"
            class="btn btn-secondary">

            ← Dashboard

        </a>

    </div>


    <!-- Reports -->

    <div class="card shadow-sm border-0">

        <div class="card-body">

            <?php if ($reports->isDead()) { ?>

                <div class="text-center py-5">

                    <h4>No Reports Found</h4>

                    <p class="text-muted">
                        You haven't reported any lost items yet.
                    </p>

                    <a
                        href="report_lost.php"
                        class="btn btn-primary">

                        + Report Lost Item

                    </a>

                </div>

            <?php } else { ?>

                <div class="table-responsive">

                    <table class="table table-hover align-middle portal-table">

                        <thead class="table-primary">

                            <tr>

                                <th>Item</th>

                                <th>Category</th>

                                <th>Lost Date</th>

                                <th>Location</th>

                                <th>Status</th>

                                <th>Action</th>

                            </tr>

                        </thead>

                        <tbody>

                        <?php foreach ($reports as $report) { ?>

                            <tr>

                                <td>

                                    <strong>
                                        <?php
                                        echo htmlspecialchars(
                                            $report['item_name']
                                        );
                                        ?>
                                    </strong>

                                </td>

                                <td>

                                    <?php
                                    echo htmlspecialchars(
                                        $report['category']
                                    );
                                    ?>

                                </td>

                                <td>

                                    <?php
                                    echo htmlspecialchars(
                                        $report['lost_date']
                                    );
                                    ?>

                                </td>

                                <td>

                                    <?php
                                    echo htmlspecialchars(
                                        $report['location']
                                    );
                                    ?>

                                </td>

                                <td>

                                    <span class="badge bg-danger">

                                        <?php
                                        echo htmlspecialchars(
                                            $report['status']
                                        );
                                        ?>

                                    </span>

                                </td>

                                <td>

                                    <a
                                        href="view_report.php?id=<?php echo $report['_id']; ?>"
                                        class="btn btn-sm btn-primary">

                                        View

                                    </a>

                                </td>

                            </tr>

                        <?php } ?>

                        </tbody>

                    </table>

                </div>

            <?php } ?>

        </div>

    </div>

</div>

</body>

</html>
