<?php

require_once '../config/auth.php';
require_once '../config/database.php';

if (!isset($_GET['id'])) {
    header("Location: my_reports.php");
    exit();
}

try {

    $reportId = new MongoDB\BSON\ObjectId($_GET['id']);

    // Get report belonging to logged-in student
    $report = $db->lost_items->findOne([
        '_id' => $reportId,
        'student_id' => $_SESSION['user_id']
    ]);

    if (!$report) {
        header("Location: my_reports.php");
        exit();
    }

} catch (Exception $e) {

    header("Location: my_reports.php");
    exit();

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>View Report | Lost & Found Portal</title>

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

<body class="portal-shell">

<?php include __DIR__ . '/portal_nav.php'; ?>

<div class="container py-5 portal-content">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="card shadow border-0">

                <div class="card-header bg-primary text-white text-center py-3">

                    <h3 class="mb-0">
                        📦 Lost Item Details
                    </h3>

                </div>

                <div class="card-body p-4">

                    <?php if (!empty($report['image'])) { ?>

                        <div class="text-center mb-4">

                            <img
                                src="../uploads/<?php echo htmlspecialchars($report['image']); ?>"
                                alt="Lost Item"
                                class="img-fluid rounded"
                                style="max-height:250px;">

                        </div>

                    <?php } ?>

                    <div class="row mb-3">

                        <div class="col-md-4 fw-bold">
                            Item Name
                        </div>

                        <div class="col-md-8">
                            <?php echo htmlspecialchars($report['item_name']); ?>
                        </div>

                    </div>

                    <div class="row mb-3">

                        <div class="col-md-4 fw-bold">
                            Category
                        </div>

                        <div class="col-md-8">
                            <?php echo htmlspecialchars($report['category']); ?>
                        </div>

                    </div>

                    <div class="row mb-3">

                        <div class="col-md-4 fw-bold">
                            Description
                        </div>

                        <div class="col-md-8">
                            <?php echo htmlspecialchars($report['description']); ?>
                        </div>

                    </div>

                    <div class="row mb-3">

                        <div class="col-md-4 fw-bold">
                            Lost Date
                        </div>

                        <div class="col-md-8">
                            <?php echo htmlspecialchars($report['lost_date']); ?>
                        </div>

                    </div>

                    <div class="row mb-3">

                        <div class="col-md-4 fw-bold">
                            Location
                        </div>

                        <div class="col-md-8">
                            <?php echo htmlspecialchars($report['location']); ?>
                        </div>

                    </div>

                    <div class="row mb-3">

                        <div class="col-md-4 fw-bold">
                            Status
                        </div>

                        <div class="col-md-8">

                            <span class="badge bg-danger">
                                <?php echo htmlspecialchars($report['status']); ?>
                            </span>

                        </div>

                    </div>

                    <div class="row mb-4">

                        <div class="col-md-4 fw-bold">
                            Reported By
                        </div>

                        <div class="col-md-8">
                            <?php echo htmlspecialchars($report['student_name']); ?>
                        </div>

                    </div>

                    <div class="d-flex gap-2">

                        <a
                            href="edit_report.php?id=<?php echo $report['_id']; ?>"
                            class="btn btn-warning">

                            ✏️ Edit Report

                        </a>
                        <a
                             href="delete_report.php?id=<?php echo $report['_id']; ?>"
                             class="btn btn-danger"
                             onclick="return confirm('Are you sure you want to delete this report?');">

                            🗑️ Delete

                        </a>

                        <a
                            href="my_reports.php"
                            class="btn btn-secondary">

                            ← Back

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

</body>

</html>
