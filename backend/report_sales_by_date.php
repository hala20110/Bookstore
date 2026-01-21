<?php
header("Content-Type: application/json");
include "db.php";

if (!isset($_GET['date'])) {
    echo json_encode(["error" => "Date is required"]);
    exit;
}

$date = $_GET['date'];

$sql = "
SELECT IFNULL(SUM(total_price), 0) AS total_sales
FROM customer_orders
WHERE order_date = ?
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $date);
$stmt->execute();

$result = $stmt->get_result();
echo json_encode($result->fetch_assoc());
