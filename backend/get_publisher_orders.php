<?php
header("Content-Type: application/json");
include "db.php";

$sql = "
SELECT po.order_id, po.isbn, b.title, po.quantity, po.status, po.order_date
FROM publisher_orders po
JOIN books b ON po.isbn = b.isbn
ORDER BY po.order_date DESC
";

$result = $conn->query($sql);

$orders = [];
while ($row = $result->fetch_assoc()) {
    $orders[] = $row;
}

echo json_encode($orders);
