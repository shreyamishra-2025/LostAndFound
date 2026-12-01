<?php

require_once '../config/auth.php';
require_once '../config/database.php';

if (!isset($_GET['id'])) {
    header("Location: my_reports.php");
    exit();
}

try {

    $reportId = new MongoDB\BSON\ObjectId($_GET['id']);

    // Find the report first
    $report = $db->lost_items->findOne([
        '_id' => $reportId,
        'student_id' => $_SESSION['user_id']
    ]);

    if (!$report) {
        header("Location: my_reports.php");
        exit();
    }

    // Delete the report
    $result = $db->lost_items->deleteOne([
        '_id' => $reportId,
        'student_id' => $_SESSION['user_id']
    ]);

    // Delete uploaded image if it exists
    if (
        $result->getDeletedCount() === 1 &&
        !empty($report['image'])
    ) {

        $imagePath = "../uploads/" . $report['image'];

        if (file_exists($imagePath)) {
            unlink($imagePath);
        }
    }

    header("Location: my_reports.php?deleted=1");
    exit();

} catch (Exception $e) {

    die("Error deleting report: " . $e->getMessage());

}