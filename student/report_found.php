<?php

require_once '../config/auth.php';
require_once '../config/database.php';

$message = "";
$messageType = "danger";

if (isset($_POST['submit_found'])) {

    $itemName = trim($_POST['item_name']);
    $category = trim($_POST['category']);
    $description = trim($_POST['description']);
    $foundDate = $_POST['found_date'];
    $location = trim($_POST['location']);

    // Validation
    if (
        empty($itemName) ||
        empty($category) ||
        empty($description) ||
        empty($foundDate) ||
        empty($location)
    ) {

        $message = "All fields are required.";

    } else {

        try {

            // ==============================
            // Image Upload
            // ==============================

            $imageName = "";

            if (
                isset($_FILES['image']) &&
                $_FILES['image']['error'] === UPLOAD_ERR_OK
            ) {

                $uploadDir = "../uploads/";

                // Create uploads folder if it doesn't exist
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }

                $originalName =
                    basename($_FILES['image']['name']);

                $extension =
                    strtolower(
                        pathinfo(
                            $originalName,
                            PATHINFO_EXTENSION
                        )
                    );

                $allowedExtensions = [
                    'jpg',
                    'jpeg',
                    'png',
                    'webp'
                ];

                if (!in_array(
                    $extension,
                    $allowedExtensions
                )) {

                    $message =
                        "Only JPG, JPEG, PNG and WEBP images are allowed.";

                } else {

                    $imageName =
                        uniqid("found_")
                        . "."
                        . $extension;

                    $imagePath =
                        $uploadDir . $imageName;

                    move_uploaded_file(
                        $_FILES['image']['tmp_name'],
                        $imagePath
                    );
                }
            }


            // Stop if image validation failed
            if ($message === "") {

                // ==============================
                // Insert Found Item
                // ==============================

                $db->found_items->insertOne([

                    'student_id' =>
                        $_SESSION['user_id'],

                    'student_name' =>
                        $_SESSION['user_name'],

                    'item_name' =>
                        $itemName,

                    'category' =>
                        $category,

                    'description' =>
                        $description,

                    'found_date' =>
                        $foundDate,

                    'location' =>
                        $location,

                    'image' =>
                        $imageName,

                    'status' =>
                        'available',

                    'created_at' =>
                        date("Y-m-d H:i:s")

                ]);


                $message =
                    "Found item reported successfully!";

                $messageType = "success";


                // Clear form values
                $itemName = "";
                $category = "";
                $description = "";
                $foundDate = "";
                $location = "";
            }

        } catch (Exception $e) {

            $message =
                "Database Error: "
                . $e->getMessage();
        }
    }
}

?>


<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>
        Report Found Item | Lost & Found Portal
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
            background:
                linear-gradient(
                    135deg,
                    #4e73df,
                    #1cc88a
                );

            min-height: 100vh;
        }


        .found-container {

            min-height: 100vh;

            display: flex;

            justify-content: center;

            align-items: center;

            padding: 30px 0;

        }


        .found-card {

            width: 100%;

            max-width: 650px;

            border: none;

            border-radius: 15px;

            box-shadow:
                0 10px 30px
                rgba(0,0,0,.2);

        }


        .found-header {

            text-align: center;

            padding: 25px;

            background: white;

            border-radius:
                15px 15px 0 0;

        }


        .found-header .logo {

            font-size: 45px;

        }


        .found-header h2 {

            color: #4e73df;

            font-weight: bold;

            margin-bottom: 5px;

        }


        .form-label {

            font-weight: 600;

        }


        .btn-primary {

            background: #4e73df;

            border: none;

        }


        .btn-primary:hover {

            background: #2e59d9;

        }

    </style>

<link rel="stylesheet" href="../assets/css/student-pages.css">
<link rel="stylesheet" href="../assets/css/student-forms.css">

</head>


<body class="portal-shell report-shell">

<?php include __DIR__ . '/portal_nav.php'; ?>


<div class="container found-container">

    <div class="card found-card">


        <!-- Header -->

        <div class="found-header">

            <div class="logo">
                🔎
            </div>

            <h2>
                Report Found Item
            </h2>

            <p class="text-muted mb-0">

                Help someone find their lost belongings

            </p>

        </div>


        <!-- Body -->

        <div class="card-body p-4">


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


            <!-- Form -->

            <form
                method="POST"
                enctype="multipart/form-data">


                <!-- Item Name -->

                <div class="mb-3">

                    <label class="form-label">

                        Item Name

                    </label>

                    <input
                        type="text"
                        name="item_name"
                        class="form-control"
                        placeholder="e.g. Black Wallet"
                        value="<?php
                        echo htmlspecialchars(
                            $itemName ?? ''
                        );
                        ?>"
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
                            Select category
                        </option>

                        <option value="Mobile Phone">
                            Mobile Phone
                        </option>

                        <option value="Laptop">
                            Laptop
                        </option>

                        <option value="Bag">
                            Bag
                        </option>

                        <option value="Wallet">
                            Wallet
                        </option>

                        <option value="Documents">
                            Documents
                        </option>

                        <option value="Keys">
                            Keys
                        </option>

                        <option value="Accessories">
                            Accessories
                        </option>

                        <option value="Other">
                            Other
                        </option>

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
                        placeholder="Describe the item, color, identifying marks, etc."
                        required><?php

                        echo htmlspecialchars(
                            $description ?? ''
                        );

                        ?></textarea>

                </div>


                <!-- Found Date -->

                <div class="mb-3">

                    <label class="form-label">

                        Found Date

                    </label>

                    <input
                        type="date"
                        name="found_date"
                        class="form-control"
                        value="<?php
                        echo htmlspecialchars(
                            $foundDate ?? ''
                        );
                        ?>"
                        required>

                </div>


                <!-- Location -->

                <div class="mb-3">

                    <label class="form-label">

                        Found Location

                    </label>

                    <input
                        type="text"
                        name="location"
                        class="form-control"
                        placeholder="e.g. College Library"
                        value="<?php
                        echo htmlspecialchars(
                            $location ?? ''
                        );
                        ?>"
                        required>

                </div>


                <!-- Image -->

                <div class="mb-4">

                    <label class="form-label">

                        Item Image
                        <span class="text-muted">
                            (Optional)
                        </span>

                    </label>

                    <input
                        type="file"
                        name="image"
                        class="form-control"
                        accept=".jpg,.jpeg,.png,.webp">

                    <small class="text-muted">

                        JPG, JPEG, PNG or WEBP

                    </small>

                </div>


                <!-- Submit -->

                <div class="d-grid">

                    <button
                        type="submit"
                        name="submit_found"
                        class="btn btn-primary btn-lg">

                        🔎 Report Found Item

                    </button>

                </div>


            </form>


            <hr>


            <!-- Back -->

            <div class="text-center">

                <a
                    href="dashboard.php"
                    class="text-decoration-none">

                    ← Back to Dashboard

                </a>

            </div>


        </div>

    </div>

</div>


</body>

</html>
