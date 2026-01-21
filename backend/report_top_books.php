<?php
header("Content-Type: application/json");
include "db.php";

$sql = "
SELECT b.title, SUM(oi.quantity) AS copies_sold
FROM order_items oi
JOIN books b ON oi.isbn = b.isbn
JOIN customer_orders o ON oi.order_id = o.order_id
WHERE o.order_date >= CURDATE() - INTERVAL 3 MONTH
GROUP BY b.isbn
ORDER BY copies_sold DESC
LIMIT 10
";

$res = $conn->query($sql);

$data = [];
while ($row = $res->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);
