<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: http://localhost:5173");

require_once __DIR__ . '/../config/database.php';

try {

    // Get lost items from MongoDB
    $items = $db->lost_items->find(
        [],
        [
            'sort' => ['created_at' => -1]
        ]
    );

    $result = [];

    foreach ($items as $item) {

        $result[] = [
            'id' => (string)$item['_id'],
            'item_name' => $item['item_name'] ?? '',
            'description' => $item['description'] ?? '',
            'category' => $item['category'] ?? '',
            'location' => $item['location'] ?? '',
            'status' => $item['status'] ?? 'lost',
            'reported_by' => $item['reported_by'] ?? '',
            'created_at' => $item['created_at'] ?? ''
        ];
    }

    echo json_encode([
        'success' => true,
        'items' => $result
    ]);

} catch (Exception $e) {

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>