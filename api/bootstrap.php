<?php

header("Content-Type: application/json; charset=utf-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
    http_response_code(204);
    exit;
}

$config = require __DIR__ . "/../config/database.php";

function jsonResponse($data, int $statusCode = 200): void
{
    http_response_code($statusCode);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function getRequestBody(): array
{
    $rawBody = file_get_contents("php://input");
    if (!$rawBody) {
        return [];
    }

    $decoded = json_decode($rawBody, true);
    return is_array($decoded) ? $decoded : [];
}

function normalizeProductPayload(array $payload): array
{
    return [
        "name" => trim((string) ($payload["name"] ?? "")),
        "category" => trim((string) ($payload["category"] ?? "")),
        "price" => isset($payload["price"]) ? (float) $payload["price"] : null,
        "stock" => isset($payload["stock"]) ? (int) $payload["stock"] : null,
        "description" => trim((string) ($payload["description"] ?? ""))
    ];
}

function validateProduct(array $product): ?string
{
    if ($product["name"] === "") {
        return "商品名称不能为空";
    }

    if ($product["category"] === "") {
        return "商品分类不能为空";
    }

    if (!is_numeric($product["price"]) || $product["price"] < 0) {
        return "商品价格必须是大于等于 0 的数字";
    }

    if (!is_int($product["stock"]) || $product["stock"] < 0) {
        return "商品库存必须是大于等于 0 的整数";
    }

    if ($product["description"] === "") {
        return "商品描述不能为空";
    }

    return null;
}

try {
    $dsn = sprintf(
        "mysql:host=%s;port=%s;dbname=%s;charset=%s",
        $config["host"],
        $config["port"],
        $config["database"],
        $config["charset"]
    );

    $pdo = new PDO($dsn, $config["username"], $config["password"], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (PDOException $exception) {
    jsonResponse([
        "message" => "数据库连接失败",
        "error" => $exception->getMessage()
    ], 500);
}
