<?php
header("Content-Type: application/json");
include "db.php";

if (!isset($_GET['isbn'])) {
    echo json_encode(["error" => "ISBN is required"]);
    exit;
}

$isbn = $_GET['isbn'];

$sql = "
SELECT COUNT(*) AS reorder_count
FROM publisher_orders
WHERE isbn = ?
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $isbn);
$stmt->execute();

$result = $stmt->get_result();
echo json_encode($result->fetch_assoc());
