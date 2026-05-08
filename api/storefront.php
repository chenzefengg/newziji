<?php

require __DIR__ . "/bootstrap.php";

if ($_SERVER["REQUEST_METHOD"] !== "GET") {
    jsonResponse(["message" => "不支持的请求方法"], 405);
}

$allProducts = $pdo->query("SELECT * FROM products ORDER BY id DESC")->fetchAll();
$categories = fetchCategoriesWithCounts($pdo, 8);

$productCount = (int) $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$categoryCount = (int) $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
$orderCount = (int) $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$memberCount = (int) $pdo->query("SELECT COUNT(*) FROM customers")->fetchColumn();

$featuredProducts = array_slice($allProducts, 0, 4);
$hotProducts = array_slice($allProducts, 0, 8);
$latestProducts = array_slice($allProducts, 0, 6);

jsonResponse([
    "banners" => [
        [
            "id" => "new-arrivals",
            "title" => "商城用户端正在重构升级",
            "subtitle" => "Vue + PHP Mall",
            "cta" => "查看商品中心",
            "link" => "/products"
        ],
        [
            "id" => "member-zone",
            "title" => "会员、订单、购物车链路已接入",
            "subtitle" => "User Flow",
            "cta" => "查看我的订单",
            "link" => "/orders"
        ],
        [
            "id" => "mall-admin",
            "title" => "后台端支持仪表盘与商品管理",
            "subtitle" => "Admin Ready",
            "cta" => "浏览主推商品",
            "link" => "/products"
        ]
    ],
    "categories" => $categories,
    "featuredProducts" => $featuredProducts,
    "hotProducts" => $hotProducts,
    "latestProducts" => $latestProducts,
    "highlights" => [
        [
            "id" => "products",
            "title" => "在售商品",
            "value" => (string) $productCount,
            "description" => "已接入当前 PHP 商品数据库"
        ],
        [
            "id" => "orders",
            "title" => "订单中心",
            "value" => (string) $orderCount,
            "description" => "支持下单演示与后台查看"
        ],
        [
            "id" => "members",
            "title" => "会员用户",
            "value" => (string) $memberCount,
            "description" => "下单时自动沉淀用户数据"
        ]
    ],
    "stats" => [
        "productCount" => $productCount,
        "categoryCount" => $categoryCount,
        "orderCount" => $orderCount,
        "memberCount" => $memberCount
    ]
]);
