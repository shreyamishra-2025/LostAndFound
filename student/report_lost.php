<?php

require_once '../config/auth.php';
require_once '../config/database.php';

$message = "";

if (isset($_POST['submit_report'])) {

    $item_name   = trim($_POST['item_name']);
    $category    = trim($_POST['category']);
    $description = trim($_POST['description']);
    $lost_date   = $_POST['lost_date'];
    $location    = trim($_POST['location']);

    // Validate required fields
    if (
        empty($item_name) ||
        empty($category) ||
        empty($description) ||
        empty($lost_date) ||
        empty($location)
    ) {

        $message = "Please fill all required fields.";

    } else {

        try {

            // Default image
            $imageName = "";

            // Handle image upload
            if (
                isset($_FILES['image']) &&
                $_FILES['image']['error'] === UPLOAD_ERR_OK
            ) {

                $uploadFolder = "../uploads/";

                // Create uploads folder if it doesn't exist
                if (!is_dir($uploadFolder)) {
                    mkdir($uploadFolder, 0777, true);
                }

                $originalName = basename($_FILES['image']['name']);

                $extension = strtolower(
                    pathinfo($originalName, PATHINFO_EXTENSION)
                );

                $allowedExtensions = [
                    'jpg',
                    'jpeg',
                    'png',
                    'gif',
                    'webp'
                ];

                if (!in_array($extension, $allowedExtensions)) {

                    $message = "Only image files are allowed.";

                } else {

                    $imageName = time() . "_" . $originalName;

                    move_uploaded_file(
                        $_FILES['image']['tmp_name'],
                        $uploadFolder . $imageName
                    );
                }
            }

            // Only insert if there is no image error
            if ($message == "") {

                $result = $db->lost_items->insertOne([

                    'student_id'   => $_SESSION['user_id'],
                    'student_name' => $_SESSION['user_name'],

                    'item_name'    => $item_name,
                    'category'     => $category,
                    'description'  => $description,
                    'lost_date'    => $lost_date,
                    'location'     => $location,

                    'image'        => $imageName,

                    'status'       => 'Lost',

                    'created_at'   => date("Y-m-d H:i:s")

                ]);

                if ($result->getInsertedCount() === 1) {

                    $message = "Lost item reported successfully!";

                } else {

                    $message = "Failed to save the report.";
                }
            }

        } catch (Exception $e) {

            $message = "Database Error: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report Lost Item</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/student-pages.css">
    <link rel="stylesheet" href="../assets/css/student-forms.css">
</head>

<body class="portal-shell report-shell">

<?php include __DIR__ . '/portal_nav.php'; ?>

<div class="auth-container">

<div class="container">

<div class="row justify-content-center">

<div class="col-lg-7">

<div class="card auth-card">

<div class="card-header auth-header">

<div class="logo">📦</div>

<h2>Lost & Found Portal</h2>

<p class="text-muted">Report Lost Item</p>

</div>

<div class="card-body">

<?php if($message!=""){ ?>

<div class="alert alert-success">

<?php echo $message; ?>

</div>

<?php } ?>

<form method="POST" enctype="multipart/form-data">

<div class="mb-3">

<label class="form-label">Item Name</label>

<input
type="text"
name="item_name"
class="form-control"
placeholder="Enter item name"
required>

</div>

<div class="mb-3">

<label class="form-label">Category</label>

<select
name="category"
class="form-select"
required>

<option value="">Select Category</option>

<option>Mobile Phone</option>
<option>Wallet</option>
<option>Bag</option>
<option>ID Card</option>
<option>Keys</option>
<option>Watch</option>
<option>Books</option>
<option>Electronics</option>
<option>Other</option>

</select>

</div>

<div class="mb-3">

<label class="form-label">Description</label>

<textarea
name="description"
class="form-control"
rows="4"
placeholder="Describe your lost item"
required></textarea>

</div>

<div class="row">

<div class="col-md-6">

<div class="mb-3">

<label class="form-label">Lost Date</label>

<input
type="date"
name="lost_date"
class="form-control"
required>

</div>

</div>

<div class="col-md-6">

<div class="mb-3">

<label class="form-label">Lost Location</label>

<input
type="text"
name="location"
class="form-control"
placeholder="Example: Library"
required>

</div>

</div>

</div>

<div class="mb-3">

<label class="form-label">Upload Image (Optional)</label>

<input
type="file"
name="image"
class="form-control"
accept="image/*">

</div>

<div class="d-grid">

<button
type="submit"
name="submit_report"
class="btn btn-primary">

Submit Report

</button>

</div>

</form>

<hr>

<div class="text-center">

<a href="dashboard.php" class="btn btn-secondary">

← Back to Dashboard

</a>

</div>

</div>

</div>

</div>

</div>

</div>

</div>

</body>

</html>
