<?php

require __DIR__ . "/bootstrap.php";

requireAuth();

if ($_SERVER["REQUEST_METHOD"] !== "GET") {
    jsonResponse(["message" => "不支持的请求方法"], 405);
}

$productCount = (int) $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$categoryCount = (int) $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
$orderCount = (int) $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$orderAmount = (float) $pdo->query("SELECT COALESCE(SUM(total_amount), 0) FROM orders")->fetchColumn();
$totalStock = (int) $pdo->query("SELECT COALESCE(SUM(stock), 0) FROM products")->fetchColumn();
$customerCount = (int) $pdo->query("SELECT COUNT(*) FROM customers")->fetchColumn();
$lowStockProducts = (int) $pdo->query("SELECT COUNT(*) FROM products WHERE stock < 10")->fetchColumn();

$categoryStatement = $pdo->query(
    "SELECT category, COUNT(*) AS product_count
     FROM products
     GROUP BY category
     ORDER BY product_count DESC, category ASC
     LIMIT 8"
);

jsonResponse([
    "productCount" => $productCount,
    "categoryCount" => $categoryCount,
    "orderCount" => $orderCount,
    "orderAmount" => $orderAmount,
    "totalStock" => $totalStock,
    "customerCount" => $customerCount,
    "lowStockProducts" => $lowStockProducts,
    "latestOrders" => fetchOrdersWithItems($pdo, 5),
    "categorySummary" => $categoryStatement->fetchAll()
]);
