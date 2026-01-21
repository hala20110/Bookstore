<?php
header("Content-Type: application/json");
include "db.php";

$sql = "
SELECT u.username, SUM(o.total_price) AS total_spent
FROM customer_orders o
JOIN users u ON o.user_id = u.user_id
WHERE o.order_date >= CURDATE() - INTERVAL 3 MONTH
GROUP BY u.user_id
ORDER BY total_spent DESC
LIMIT 5
";

$res = $conn->query($sql);

$data = [];
while ($row = $res->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);
