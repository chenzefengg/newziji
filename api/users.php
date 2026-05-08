<?php

require __DIR__ . "/bootstrap.php";

requireAuth();

if ($_SERVER["REQUEST_METHOD"] !== "GET") {
    jsonResponse(["message" => "不支持的请求方法"], 405);
}

$statement = $pdo->query(
    "SELECT
        c.*,
        COUNT(o.id) AS total_orders,
        COALESCE(SUM(o.total_amount), 0) AS total_spent
     FROM customers c
     LEFT JOIN orders o ON o.customer_id = c.id
     GROUP BY c.id
     ORDER BY c.id DESC"
);

jsonResponse($statement->fetchAll());
