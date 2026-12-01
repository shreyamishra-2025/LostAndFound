<?php

require_once '../config/auth.php';
require_once '../config/database.php';


// ==============================
// Search Input
// ==============================

$search = trim($_GET['search'] ?? '');


// ==============================
// Search Lost Items
// ==============================

$lostQuery = [
    'status' => 'Lost'
];


// ==============================
// Search Found Items
// ==============================

$foundQuery = [
    'status' => 'available'
];


if ($search !== '') {

    // Escape search text so special regex characters
    // do not cause MongoDB regex errors.
    $safeSearch = preg_quote($search, '/');

    $searchConditions = [

        [
            'item_name' => [
                '$regex' => $safeSearch,
                '$options' => 'i'
            ]
        ],

        [
            'category' => [
                '$regex' => $safeSearch,
                '$options' => 'i'
            ]
        ],

        [
            'location' => [
                '$regex' => $safeSearch,
                '$options' => 'i'
            ]
        ]

    ];

    $lostQuery['$or'] = $searchConditions;
    $foundQuery['$or'] = $searchConditions;
}


// ==============================
// Get Items
// ==============================

$lostItems = $db->lost_items->find(
    $lostQuery,
    [
        'sort' => [
            'created_at' => -1
        ]
    ]
);

$foundItems = $db->found_items->find(
    $foundQuery,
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
        Search Items | Lost & Found Portal
    </title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link
        rel="stylesheet"
        href="../assets/css/style.css">

    <style>

        body {
            background: #f5f7fb;
            min-height: 100vh;
        }

        .search-page {
            padding-top: 40px;
            padding-bottom: 50px;
        }

        .page-header {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,.07);
        }

        .page-header h2 {
            color: #4e73df;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .search-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,.06);
        }

        .section-title {
            font-weight: bold;
            margin-bottom: 20px;
        }

        .item-card {
            height: 100%;
            border: none;
            border-radius: 15px;
            background: white;
            box-shadow: 0 5px 20px rgba(0,0,0,.07);
            transition: transform .2s, box-shadow .2s;
        }

        .item-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 25px rgba(0,0,0,.12);
        }

        .item-image {
            width: 100%;
            height: 190px;
            object-fit: cover;
            border-radius: 15px 15px 0 0;
        }

        .no-image {
            width: 100%;
            height: 190px;
            background: #f1f3f5;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 60px;
            border-radius: 15px 15px 0 0;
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

        .status-lost {
            background: #f8d7da;
            color: #842029;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-found {
            background: #d1e7dd;
            color: #0f5132;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .empty-card {
            background: white;
            border-radius: 15px;
            padding: 50px 20px;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0,0,0,.07);
        }

        .empty-icon {
            font-size: 55px;
            margin-bottom: 15px;
        }

    </style>

    <link rel="stylesheet" href="../assets/css/student-pages.css">

</head>


<body class="portal-shell">

<?php include __DIR__ . '/portal_nav.php'; ?>


<div class="container search-page portal-content">


    <!-- ==============================
         Page Header
    ============================== -->

    <div class="page-header">

        <div
            class="d-flex justify-content-between align-items-center flex-wrap gap-3">

            <div>

                <h2>
                    🔎 Search Items
                </h2>

                <p class="text-muted mb-0">

                    Search reported lost and found items.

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
         Search Box
    ============================== -->

    <div class="search-card">

        <form
            method="GET"
            action="search.php">

            <div class="row g-3">

                <div class="col-md-10">

                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Search by item name, category or location..."
                        value="<?php echo htmlspecialchars($search); ?>">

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
         LOST ITEMS
    ============================== -->

    <h4 class="section-title">

        🔴 Lost Items

    </h4>


    <div class="row g-4 mb-5">


        <?php

        $hasLostItems = false;

        foreach ($lostItems as $item):

            $hasLostItems = true;

            $itemId = (string)$item['_id'];

        ?>

            <div class="col-lg-4 col-md-6">

                <div class="card item-card">

                    <!-- Image -->

                    <?php if (!empty($item['image'])): ?>

                        <img
                            src="../uploads/<?php echo htmlspecialchars($item['image']); ?>"
                            class="item-image"
                            alt="Lost item">

                    <?php else: ?>

                        <div class="no-image">
                            🔍
                        </div>

                    <?php endif; ?>


                    <div class="card-body p-4">

                        <div
                            class="d-flex justify-content-between align-items-start gap-2 mb-3">

                            <div class="item-name">

                                <?php
                                echo htmlspecialchars(
                                    $item['item_name'] ?? 'Unknown Item'
                                );
                                ?>

                            </div>

                            <span class="status-lost">
                                Lost
                            </span>

                        </div>


                        <div class="item-info">

                            🏷️ <strong>Category:</strong>

                            <?php
                            echo htmlspecialchars(
                                $item['category'] ?? '-'
                            );
                            ?>

                        </div>


                        <div class="item-info">

                            📍 <strong>Location:</strong>

                            <?php
                            echo htmlspecialchars(
                                $item['location'] ?? '-'
                            );
                            ?>

                        </div>


                        <div class="item-info">

                            📅 <strong>Lost on:</strong>

                            <?php
                            echo htmlspecialchars(
                                $item['lost_date'] ?? '-'
                            );
                            ?>

                        </div>


                        <p class="text-muted mt-3">

                            <?php

                            $description =
                                $item['description'] ?? '';

                            if (strlen($description) > 100) {

                                echo htmlspecialchars(
                                    substr($description, 0, 100)
                                ) . "...";

                            } else {

                                echo htmlspecialchars($description);

                            }

                            ?>

                        </p>


                        <div class="d-grid">

                            <a
                                href="claim_item.php?id=<?php echo urlencode($itemId); ?>"
                                class="btn btn-primary">

                                🤝 Claim Item

                            </a>

                        </div>

                    </div>

                </div>

            </div>

        <?php endforeach; ?>


    </div>


    <?php if (!$hasLostItems): ?>

        <div class="empty-card mb-5">

            <div class="empty-icon">
                🔍
            </div>

            <h5>
                No Lost Items Found
            </h5>

            <p class="text-muted mb-0">

                No lost items match your search.

            </p>

        </div>

    <?php endif; ?>


    <!-- ==============================
         FOUND ITEMS
    ============================== -->

    <h4 class="section-title">

        🟢 Found Items

    </h4>


    <div class="row g-4">


        <?php

        $hasFoundItems = false;

        foreach ($foundItems as $item):

            $hasFoundItems = true;

            $itemId = (string)$item['_id'];

        ?>

            <div class="col-lg-4 col-md-6">

                <div class="card item-card">


                    <!-- Image -->

                    <?php if (!empty($item['image'])): ?>

                        <img
                            src="../uploads/<?php echo htmlspecialchars($item['image']); ?>"
                            class="item-image"
                            alt="Found item">

                    <?php else: ?>

                        <div class="no-image">
                            📦
                        </div>

                    <?php endif; ?>


                    <div class="card-body p-4">


                        <div
                            class="d-flex justify-content-between align-items-start gap-2 mb-3">

                            <div class="item-name">

                                <?php
                                echo htmlspecialchars(
                                    $item['item_name'] ?? 'Unknown Item'
                                );
                                ?>

                            </div>

                            <span class="status-found">
                                Available
                            </span>

                        </div>


                        <div class="item-info">

                            🏷️ <strong>Category:</strong>

                            <?php
                            echo htmlspecialchars(
                                $item['category'] ?? '-'
                            );
                            ?>

                        </div>


                        <div class="item-info">

                            📍 <strong>Found at:</strong>

                            <?php
                            echo htmlspecialchars(
                                $item['location'] ?? '-'
                            );
                            ?>

                        </div>


                        <div class="item-info">

                            📅 <strong>Found on:</strong>

                            <?php
                            echo htmlspecialchars(
                                $item['found_date'] ?? '-'
                            );
                            ?>

                        </div>


                        <p class="text-muted mt-3">

                            <?php

                            $description =
                                $item['description'] ?? '';

                            if (strlen($description) > 100) {

                                echo htmlspecialchars(
                                    substr($description, 0, 100)
                                ) . "...";

                            } else {

                                echo htmlspecialchars($description);

                            }

                            ?>

                        </p>


                        <div class="d-grid">

                            <a
                                href="found_item_details.php?id=<?php echo urlencode($itemId); ?>"
                                class="btn btn-success">

                                👀 View Details

                            </a>

                        </div>


                    </div>

                </div>

            </div>

        <?php endforeach; ?>


    </div>


    <?php if (!$hasFoundItems): ?>

        <div class="empty-card mt-3">

            <div class="empty-icon">
                📦
            </div>

            <h5>
                No Found Items Available
            </h5>

            <p class="text-muted mb-0">

                No available found items match your search.

            </p>

        </div>

    <?php endif; ?>


</div>


</body>

</html>
