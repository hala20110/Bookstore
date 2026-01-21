<?php
header("Content-Type: application/json");
include "db.php";

/*
 Previous calendar month only
 Example:
 If today = March 2025
 → returns sales from February 2025
*/

$sql = "
SELECT IFNULL(SUM(total_price), 0) AS total_sales
FROM customer_orders
WHERE order_date >= DATE_FORMAT(CURDATE() - INTERVAL 1 MONTH, '%Y-%m-01')
AND order_date <  DATE_FORMAT(CURDATE(), '%Y-%m-01')
";

$res = $conn->query($sql);
echo json_encode($res->fetch_assoc());
