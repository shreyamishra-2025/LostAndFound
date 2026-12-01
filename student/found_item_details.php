<?php

require_once '../config/auth.php';
require_once '../config/database.php';


// ==============================
// Get Item ID
// ==============================

$itemId = $_GET['id'] ?? '';


// Validate ObjectId
if (!preg_match('/^[a-f0-9]{24}$/i', $itemId)) {

    die("Invalid item ID.");

}


// ==============================
// Find Found Item
// ==============================

$item = $db->found_items->findOne([
    '_id' => new MongoDB\BSON\ObjectId($itemId)
]);


if (!$item) {

    die("Found item not found.");

}


// ==============================
// Only show available items
// ==============================

if (
    isset($item['status']) &&
    $item['status'] !== 'available'
) {

    die("This item is no longer available.");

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
        Found Item Details | Lost & Found Portal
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

            min-height: 100vh;

        }


        .details-container {

            min-height: 100vh;

            padding-top: 50px;

            padding-bottom: 50px;

        }


        .details-card {

            background: white;

            border: none;

            border-radius: 18px;

            overflow: hidden;

            box-shadow:
                0 8px 30px
                rgba(0,0,0,.08);

        }


        /* ==============================
           Image
        ============================== */

        .item-image {

            width: 100%;

            height: 430px;

            object-fit: cover;

            background: #f1f3f5;

        }


        .no-image {

            width: 100%;

            height: 430px;

            background: #f1f3f5;

            display: flex;

            justify-content: center;

            align-items: center;

            font-size: 100px;

        }


        /* ==============================
           Details
        ============================== */

        .details-body {

            padding: 35px;

        }


        .item-title {

            font-size: 32px;

            font-weight: bold;

            color: #333;

        }


        .available-badge {

            display: inline-block;

            background: #d1e7dd;

            color: #0f5132;

            padding: 7px 13px;

            border-radius: 20px;

            font-size: 13px;

            font-weight: 600;

        }


        .detail-row {

            padding: 15px 0;

            border-bottom: 1px solid #eee;

        }


        .detail-label {

            font-weight: 600;

            color: #555;

            margin-bottom: 4px;

        }


        .detail-value {

            color: #333;

        }


        .description-box {

            background: #f8f9fa;

            border-radius: 10px;

            padding: 18px;

            color: #555;

            line-height: 1.6;

        }


        .info-box {

            background: #eef4ff;

            border-left: 4px solid #4e73df;

            padding: 15px;

            border-radius: 8px;

            margin-top: 25px;

        }


        @media (max-width: 768px) {

            .item-image,
            .no-image {

                height: 300px;

            }


            .details-body {

                padding: 25px;

            }


            .item-title {

                font-size: 26px;

            }

        }

    </style>

    <link rel="stylesheet" href="../assets/css/student-pages.css">
    <link rel="stylesheet" href="../assets/css/student-forms.css">
    <link rel="stylesheet" href="../assets/css/student-records.css">

</head>


<body class="portal-shell report-shell">

<?php include __DIR__ . '/portal_nav.php'; ?>


<div class="container details-container portal-content">


    <div class="row justify-content-center">

        <div class="col-lg-10">


            <div class="card details-card">


                <!-- ==============================
                     Image
                ============================== -->

                <?php

                if (
                    !empty($item['image'])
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



                <!-- ==============================
                     Details
                ============================== -->

                <div class="details-body">


                    <!-- Title -->

                    <div
                        class="d-flex justify-content-between align-items-start gap-3 mb-4 flex-wrap">

                        <div>

                            <h1 class="item-title">

                                <?php

                                echo htmlspecialchars(
                                    $item['item_name']
                                    ?? 'Unknown Item'
                                );

                                ?>

                            </h1>

                            <p class="text-muted mb-0">

                                Found item details

                            </p>

                        </div>


                        <span class="available-badge">

                            ✓ Available

                        </span>

                    </div>



                    <!-- Category -->

                    <div class="detail-row">

                        <div class="detail-label">

                            🏷️ Category

                        </div>

                        <div class="detail-value">

                            <?php

                            echo htmlspecialchars(
                                $item['category']
                                ?? '-'
                            );

                            ?>

                        </div>

                    </div>



                    <!-- Location -->

                    <div class="detail-row">

                        <div class="detail-label">

                            📍 Found Location

                        </div>

                        <div class="detail-value">

                            <?php

                            echo htmlspecialchars(
                                $item['location']
                                ?? '-'
                            );

                            ?>

                        </div>

                    </div>



                    <!-- Date -->

                    <div class="detail-row">

                        <div class="detail-label">

                            📅 Found Date

                        </div>

                        <div class="detail-value">

                            <?php

                            echo htmlspecialchars(
                                $item['found_date']
                                ?? '-'
                            );

                            ?>

                        </div>

                    </div>



                    <!-- Description -->

                    <div class="mt-4">

                        <div class="detail-label mb-2">

                            📝 Description

                        </div>

                        <div class="description-box">

                            <?php

                            echo nl2br(
                                htmlspecialchars(
                                    $item['description']
                                    ?? 'No description provided.'
                                )
                            );

                            ?>

                        </div>

                    </div>



                    <!-- Information -->

                    <div class="info-box">

                        <strong>
                            ℹ️ Think this is your item?
                        </strong>

                        <br>

                        Submit a claim with details
                        that can help the administrator
                        verify ownership.

                    </div>



                    <!-- Buttons -->

                    <div
                        class="d-flex gap-2 mt-4 flex-wrap">


                        <a
                            href="claim_found_item.php?id=<?php

                            echo urlencode(
                                $itemId
                            );

                            ?>"
                            class="btn btn-primary btn-lg">

                            🤝 Claim This Item

                        </a>


                        <a
                            href="found_items.php"
                            class="btn btn-secondary btn-lg">

                            ← Back to Found Items

                        </a>

                    </div>


                </div>

            </div>

        </div>

    </div>

</div>


</body>

</html>
