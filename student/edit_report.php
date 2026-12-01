<?php

require_once '../config/auth.php';
require_once '../config/database.php';

$message = "";

/* Get report ID */
if (!isset($_GET['id'])) {
    header("Location: my_reports.php");
    exit();
}

try {

    $reportId = new MongoDB\BSON\ObjectId($_GET['id']);

} catch (Exception $e) {

    header("Location: my_reports.php");
    exit();

}


/* Update report */
if (isset($_POST['update_report'])) {

    $item_name   = trim($_POST['item_name']);
    $category    = trim($_POST['category']);
    $description = trim($_POST['description']);
    $lost_date   = $_POST['lost_date'];
    $location    = trim($_POST['location']);
    $status      = trim($_POST['status']);

    if (
        empty($item_name) ||
        empty($category) ||
        empty($description) ||
        empty($lost_date) ||
        empty($location) ||
        empty($status)
    ) {

        $message = "Please fill all fields.";

    } else {

        try {

            $result = $db->lost_items->updateOne(

                [
                    '_id' => $reportId,
                    'student_id' => $_SESSION['user_id']
                ],

                [
                    '$set' => [

                        'item_name'   => $item_name,
                        'category'    => $category,
                        'description' => $description,
                        'lost_date'   => $lost_date,
                        'location'    => $location,
                        'status'      => $status

                    ]
                ]

            );

            if ($result->getMatchedCount() === 1) {

                header(
                    "Location: view_report.php?id=" .
                    $reportId .
                    "&updated=1"
                );

                exit();

            } else {

                $message = "Report not found or you are not allowed to edit it.";

            }

        } catch (Exception $e) {

            $message = "Database Error: " . $e->getMessage();

        }

    }

}


/* Get current report data */

try {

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

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Edit Report | Lost & Found Portal</title>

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

<body class="portal-shell report-shell">

<?php include __DIR__ . '/portal_nav.php'; ?>

<div class="auth-container portal-content">

    <div class="container">

        <div class="row justify-content-center">

            <div class="col-lg-7">

                <div class="card auth-card">

                    <div class="card-header auth-header">

                        <div class="logo">
                            ✏️
                        </div>

                        <h2>
                            Edit Lost Report
                        </h2>

                        <p class="text-muted">
                            Update your item details
                        </p>

                    </div>

                    <div class="card-body">

                        <?php if ($message != "") { ?>

                            <div class="alert alert-danger">

                                <?php echo htmlspecialchars($message); ?>

                            </div>

                        <?php } ?>


                        <form method="POST">

                            <!-- Item Name -->

                            <div class="mb-3">

                                <label class="form-label">
                                    Item Name
                                </label>

                                <input
                                    type="text"
                                    name="item_name"
                                    class="form-control"
                                    value="<?php echo htmlspecialchars($report['item_name']); ?>"
                                    required>

                            </div>


                            <!-- Category -->

                            <div class="mb-3">

                                <label class="form-label">
                                    Category
                                </label>

                                <select
                                    name="category"
                                    class="form-select"
                                    required>

                                    <option value="">
                                        Select Category
                                    </option>

                                    <?php

                                    $categories = [
                                        "Mobile Phone",
                                        "Wallet",
                                        "Bag",
                                        "ID Card",
                                        "Keys",
                                        "Watch",
                                        "Books",
                                        "Electronics",
                                        "Other"
                                    ];

                                    foreach ($categories as $category) {

                                        $selected =
                                            ($report['category'] == $category)
                                            ? "selected"
                                            : "";

                                        echo "<option value=\"" .
                                            htmlspecialchars($category) .
                                            "\" $selected>" .
                                            htmlspecialchars($category) .
                                            "</option>";
                                    }

                                    ?>

                                </select>

                            </div>


                            <!-- Description -->

                            <div class="mb-3">

                                <label class="form-label">
                                    Description
                                </label>

                                <textarea
                                    name="description"
                                    class="form-control"
                                    rows="4"
                                    required><?php echo htmlspecialchars($report['description']); ?></textarea>

                            </div>


                            <div class="row">

                                <!-- Lost Date -->

                                <div class="col-md-6">

                                    <div class="mb-3">

                                        <label class="form-label">
                                            Lost Date
                                        </label>

                                        <input
                                            type="date"
                                            name="lost_date"
                                            class="form-control"
                                            value="<?php echo htmlspecialchars($report['lost_date']); ?>"
                                            required>

                                    </div>

                                </div>


                                <!-- Location -->

                                <div class="col-md-6">

                                    <div class="mb-3">

                                        <label class="form-label">
                                            Lost Location
                                        </label>

                                        <input
                                            type="text"
                                            name="location"
                                            class="form-control"
                                            value="<?php echo htmlspecialchars($report['location']); ?>"
                                            required>

                                    </div>

                                </div>

                            </div>


                            <!-- Status -->

                            <div class="mb-4">

                                <label class="form-label">
                                    Status
                                </label>

                                <select
                                    name="status"
                                    class="form-select"
                                    required>

                                    <option
                                        value="Lost"
                                        <?php echo ($report['status'] == 'Lost') ? 'selected' : ''; ?>>

                                        Lost

                                    </option>

                                    <option
                                        value="Found"
                                        <?php echo ($report['status'] == 'Found') ? 'selected' : ''; ?>>

                                        Found

                                    </option>

                                    <option
                                        value="Resolved"
                                        <?php echo ($report['status'] == 'Resolved') ? 'selected' : ''; ?>>

                                        Resolved

                                    </option>

                                </select>

                            </div>


                            <!-- Buttons -->

                            <div class="d-flex gap-2">

                                <button
                                    type="submit"
                                    name="update_report"
                                    class="btn btn-primary">

                                    💾 Update Report

                                </button>

                                <a
                                    href="view_report.php?id=<?php echo $report['_id']; ?>"
                                    class="btn btn-secondary">

                                    Cancel

                                </a>

                            </div>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

</body>

</html>
