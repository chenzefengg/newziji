<?php

require __DIR__ . "/bootstrap.php";

if ($_SERVER["REQUEST_METHOD"] !== "GET") {
    jsonResponse(["message" => "不支持的请求方法"], 405);
}

$categories = fetchCategoriesWithCounts($pdo);

jsonResponse($categories);
