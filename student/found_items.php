<?php

require_once '../config/auth.php';
require_once '../config/database.php';


// ==============================
// Search
// ==============================

$search = trim($_GET['search'] ?? '');

$query = [
    'status' => 'available'
];


// Add search conditions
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
        ]

    ];
}


// ==============================
// Get Available Found Items
// ==============================

$foundItems = $db->found_items->find(
    $query,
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

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>
        Found Items | Lost & Found Portal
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


        .found-page {

            padding-top: 40px;

            padding-bottom: 50px;

        }


        /* ==============================
           Header
        ============================== */

        .page-header {

            background: white;

            border-radius: 15px;

            padding: 25px;

            margin-bottom: 25px;

            box-shadow:
                0 5px 20px
                rgba(0,0,0,.07);

        }


        .page-header h2 {

            color: #4e73df;

            font-weight: bold;

            margin-bottom: 5px;

        }


        /* ==============================
           Search
        ============================== */

        .search-card {

            background: white;

            border-radius: 12px;

            padding: 20px;

            margin-bottom: 30px;

            box-shadow:
                0 5px 20px
                rgba(0,0,0,.06);

        }


        /* ==============================
           Item Card
        ============================== */

        .found-card {

            height: 100%;

            border: none;

            border-radius: 15px;

            overflow: hidden;

            background: white;

            box-shadow:
                0 5px 20px
                rgba(0,0,0,.07);

            transition:
                transform .2s,
                box-shadow .2s;

        }


        .found-card:hover {

            transform:
                translateY(-4px);

            box-shadow:
                0 10px 25px
                rgba(0,0,0,.12);

        }


        .item-image {

            width: 100%;

            height: 210px;

            object-fit: cover;

            background: #f1f3f5;

        }


        .no-image {

            width: 100%;

            height: 210px;

            background: #f1f3f5;

            display: flex;

            justify-content: center;

            align-items: center;

            font-size: 65px;

        }


        .found-card .card-body {

            padding: 20px;

        }


        .item-name {

            font-size: 20px;

            font-weight: bold;

            color: #333;

        }


        .item-info {

            color: #666;

            font-size: 14px;

            margin-bottom: 8px;

        }


        .badge-available {

            background: #d1e7dd;

            color: #0f5132;

            padding: 6px 10px;

            border-radius: 20px;

            font-size: 12px;

            font-weight: 600;

        }


        /* ==============================
           Empty State
        ============================== */

        .empty-card {

            background: white;

            border-radius: 15px;

            padding: 60px 20px;

            text-align: center;

            box-shadow:
                0 5px 20px
                rgba(0,0,0,.07);

        }


        .empty-icon {

            font-size: 60px;

            margin-bottom: 15px;

        }


        /* ==============================
           Responsive
        ============================== */

        @media (max-width: 576px) {

            .item-image,
            .no-image {

                height: 180px;

            }

        }

    </style>

    <link rel="stylesheet" href="../assets/css/student-pages.css">
    <link rel="stylesheet" href="../assets/css/student-forms.css">
    <link rel="stylesheet" href="../assets/css/student-records.css">

</head>


<body class="portal-shell report-shell">

<?php include __DIR__ . '/portal_nav.php'; ?>


<div class="container found-page portal-content">


    <!-- ==============================
         Header
    ============================== -->

    <div class="page-header">

        <div
            class="d-flex justify-content-between align-items-center flex-wrap gap-3">

            <div>

                <h2>
                    🔎 Found Items
                </h2>

                <p class="text-muted mb-0">

                    Browse items that have been reported
                    as found.

                </p>

            </div>


            <a
                href="dashboard.php"
                class="btn btn-secondary">

                ← Dashboard

            </a>

        </div>

    </div>



    <!-- ==============================
         Search
    ============================== -->

    <div class="search-card">

        <form
            method="GET"
            action="found_items.php">

            <div class="row g-3">

                <div class="col-md-10">

                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Search by item, category or location..."
                        value="<?php

                        echo htmlspecialchars(
                            $search
                        );

                        ?>">

                </div>


                <div class="col-md-2">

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
         Items
    ============================== -->

    <div class="row g-4">


    <?php

    $hasItems = false;

    foreach ($foundItems as $item):

        $hasItems = true;

        $itemId =
            (string)$item['_id'];

    ?>

        <div class="col-lg-4 col-md-6">


            <div class="card found-card">


                <!-- Image -->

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



                <!-- Body -->

                <div class="card-body">


                    <div
                        class="d-flex justify-content-between align-items-start gap-2 mb-3">

                        <div class="item-name">

                            <?php

                            echo htmlspecialchars(
                                $item['item_name']
                                ?? 'Unknown Item'
                            );

                            ?>

                        </div>


                        <span
                            class="badge-available">

                            Available

                        </span>

                    </div>



                    <!-- Category -->

                    <div class="item-info">

                        🏷️

                        <strong>
                            Category:
                        </strong>

                        <?php

                        echo htmlspecialchars(
                            $item['category']
                            ?? '-'
                        );

                        ?>

                    </div>



                    <!-- Location -->

                    <div class="item-info">

                        📍

                        <strong>
                            Found at:
                        </strong>

                        <?php

                        echo htmlspecialchars(
                            $item['location']
                            ?? '-'
                        );

                        ?>

                    </div>



                    <!-- Date -->

                    <div class="item-info">

                        📅

                        <strong>
                            Found on:
                        </strong>

                        <?php

                        echo htmlspecialchars(
                            $item['found_date']
                            ?? '-'
                        );

                        ?>

                    </div>



                    <!-- Description -->

                    <p class="text-muted mt-3">

                        <?php

                        $description =
                            $item['description']
                            ?? '';

                        if (
                            strlen($description)
                            > 100
                        ) {

                            echo htmlspecialchars(
                                substr(
                                    $description,
                                    0,
                                    100
                                )
                            ) . "...";

                        } else {

                            echo htmlspecialchars(
                                $description
                            );

                        }

                        ?>

                    </p>



                    <!-- View Button -->

                    <div class="d-grid">

                        <a
                            href="found_item_details.php?id=<?php

                            echo urlencode(
                                $itemId
                            );

                            ?>"
                            class="btn btn-primary">

                            👀 View Details

                        </a>

                    </div>


                </div>

            </div>


        </div>

    <?php endforeach; ?>


    </div>



    <!-- ==============================
         Empty State
    ============================== -->

    <?php if (!$hasItems): ?>

        <div class="empty-card mt-3">

            <div class="empty-icon">

                🔎

            </div>

            <h4>

                No Found Items Available

            </h4>

            <p class="text-muted">

                There are currently no found items
                matching your search.

            </p>

            <a
                href="dashboard.php"
                class="btn btn-primary">

                ← Back to Dashboard

            </a>

        </div>

    <?php endif; ?>


</div>


</body>

</html>
