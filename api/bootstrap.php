<?php

session_start();

$origin = $_SERVER["HTTP_ORIGIN"] ?? "";

header("Content-Type: application/json; charset=utf-8");
header("Vary: Origin");
header("Access-Control-Allow-Origin: " . ($origin !== "" ? $origin : "*"));
header("Access-Control-Allow-Credentials: true");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, X-HTTP-Method-Override");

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

function getRequestData(): array
{
    $contentType = $_SERVER["CONTENT_TYPE"] ?? "";

    if (stripos($contentType, "application/json") !== false) {
        return getRequestBody();
    }

    return $_POST;
}

function normalizeProductPayload(array $payload): array
{
    return [
        "name" => trim((string) ($payload["name"] ?? "")),
        "category" => trim((string) ($payload["category"] ?? "")),
        "price" => isset($payload["price"]) ? (float) $payload["price"] : null,
        "stock" => isset($payload["stock"]) ? (int) $payload["stock"] : null,
        "description" => trim((string) ($payload["description"] ?? "")),
        "image_url" => trim((string) ($payload["image_url"] ?? ""))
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
        return "商品价格必须大于或等于 0";
    }

    if (!is_int($product["stock"]) || $product["stock"] < 0) {
        return "商品库存必须大于或等于 0";
    }

    if ($product["description"] === "") {
        return "商品描述不能为空";
    }

    return null;
}

function requireAuth(): void
{
    if (!isset($_SESSION["admin_user"])) {
        jsonResponse(["message" => "请先登录后台"], 401);
    }
}

function ensureDirectory(string $path): void
{
    if (!is_dir($path)) {
        mkdir($path, 0777, true);
    }
}

function saveUploadedImage(string $fieldName = "image"): ?string
{
    if (!isset($_FILES[$fieldName]) || !is_array($_FILES[$fieldName])) {
        return null;
    }

    $file = $_FILES[$fieldName];

    if (($file["error"] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if (($file["error"] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        jsonResponse(["message" => "图片上传失败"], 400);
    }

    $allowedMimeTypes = [
        "image/jpeg" => "jpg",
        "image/png" => "png",
        "image/webp" => "webp",
        "image/gif" => "gif"
    ];

    $mimeType = mime_content_type($file["tmp_name"]);
    if (!isset($allowedMimeTypes[$mimeType])) {
        jsonResponse(["message" => "仅支持 JPG、PNG、WEBP、GIF 图片"], 400);
    }

    if (($file["size"] ?? 0) > 5 * 1024 * 1024) {
        jsonResponse(["message" => "图片大小不能超过 5MB"], 400);
    }

    $uploadDir = dirname(__DIR__) . "/uploads";
    ensureDirectory($uploadDir);

    $extension = $allowedMimeTypes[$mimeType];
    $fileName = uniqid("product_", true) . "." . $extension;
    $targetPath = $uploadDir . "/" . $fileName;

    if (!move_uploaded_file($file["tmp_name"], $targetPath)) {
        jsonResponse(["message" => "保存图片失败"], 500);
    }

    return "/uploads/" . $fileName;
}

function slugifyCategory(string $value): string
{
    $value = strtolower(trim($value));
    $slug = preg_replace("/[^a-z0-9]+/i", "-", $value);
    $slug = trim((string) $slug, "-");

    if ($slug !== "") {
        return $slug;
    }

    return "category-" . substr(md5($value !== "" ? $value : uniqid("", true)), 0, 8);
}

function guessCityFromAddress(string $address): string
{
    $address = trim($address);

    if ($address === "") {
        return "未设置";
    }

    if (preg_match("/^(.{2,12}?市)/u", $address, $matches)) {
        return $matches[1];
    }

    if (function_exists("mb_substr")) {
        return mb_substr($address, 0, 12);
    }

    return substr($address, 0, 12);
}

function syncCategoriesFromProducts(PDO $pdo): void
{
    $statement = $pdo->query("SELECT DISTINCT TRIM(category) AS category_name FROM products WHERE TRIM(category) <> ''");
    $categories = $statement->fetchAll();

    $insertStatement = $pdo->prepare(
        "INSERT INTO categories (name, slug, description, sort_order)
         VALUES (:name, :slug, :description, :sort_order)"
    );

    foreach ($categories as $index => $category) {
        $name = trim((string) ($category["category_name"] ?? ""));
        if ($name === "") {
            continue;
        }

        $existsStatement = $pdo->prepare("SELECT id FROM categories WHERE name = :name LIMIT 1");
        $existsStatement->execute(["name" => $name]);

        if ($existsStatement->fetch()) {
            continue;
        }

        $insertStatement->execute([
            "name" => $name,
            "slug" => slugifyCategory($name),
            "description" => $name . " 分类商品集合",
            "sort_order" => $index + 1
        ]);
    }
}

function fetchCategoriesWithCounts(PDO $pdo, int $limit = 0): array
{
    syncCategoriesFromProducts($pdo);

    $limitSql = $limit > 0 ? " LIMIT " . (int) $limit : "";
    $statement = $pdo->query(
        "SELECT
            c.*,
            COUNT(p.id) AS product_count
         FROM categories c
         LEFT JOIN products p ON p.category = c.name
         GROUP BY c.id
         ORDER BY c.sort_order ASC, c.id ASC" . $limitSql
    );

    return $statement->fetchAll();
}

function generateOrderNo(): string
{
    return "NZ" . date("YmdHis") . random_int(1000, 9999);
}

function fetchOrdersWithItems(PDO $pdo, int $limit = 0): array
{
    $limitSql = $limit > 0 ? " LIMIT " . (int) $limit : "";
    $orders = $pdo->query("SELECT * FROM orders ORDER BY id DESC" . $limitSql)->fetchAll();

    if (!$orders) {
        return [];
    }

    $orderIds = array_map(
        static fn(array $order): int => (int) $order["id"],
        $orders
    );
    $placeholders = implode(",", array_fill(0, count($orderIds), "?"));

    $itemStatement = $pdo->prepare(
        "SELECT * FROM order_items WHERE order_id IN (" . $placeholders . ") ORDER BY id ASC"
    );
    $itemStatement->execute($orderIds);
    $items = $itemStatement->fetchAll();

    $groupedItems = [];

    foreach ($items as $item) {
        $item["id"] = (int) $item["id"];
        $item["order_id"] = (int) $item["order_id"];
        $item["product_id"] = (int) $item["product_id"];
        $item["price"] = (float) $item["price"];
        $item["quantity"] = (int) $item["quantity"];
        $item["subtotal"] = (float) $item["price"] * (int) $item["quantity"];

        $groupedItems[(int) $item["order_id"]][] = $item;
    }

    foreach ($orders as &$order) {
        $order["id"] = (int) $order["id"];
        $order["customer_id"] = $order["customer_id"] !== null ? (int) $order["customer_id"] : null;
        $order["total_amount"] = (float) $order["total_amount"];
        $order["items"] = $groupedItems[(int) $order["id"]] ?? [];
    }
    unset($order);

    return $orders;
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

    $pdo->exec(
        "CREATE TABLE IF NOT EXISTS products (
            id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(120) NOT NULL,
            category VARCHAR(80) NOT NULL,
            price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
            stock INT NOT NULL DEFAULT 0,
            description TEXT NOT NULL,
            image_url VARCHAR(255) NOT NULL DEFAULT '',
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
    );

    $pdo->exec(
        "CREATE TABLE IF NOT EXISTS admin_users (
            id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(80) NOT NULL UNIQUE,
            password_hash VARCHAR(255) NOT NULL,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
    );

    $pdo->exec(
        "CREATE TABLE IF NOT EXISTS categories (
            id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(80) NOT NULL UNIQUE,
            slug VARCHAR(120) NOT NULL UNIQUE,
            description VARCHAR(255) NOT NULL DEFAULT '',
            cover_image VARCHAR(255) NOT NULL DEFAULT '',
            sort_order INT NOT NULL DEFAULT 0,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
    );

    $pdo->exec(
        "CREATE TABLE IF NOT EXISTS customers (
            id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(80) NOT NULL,
            phone VARCHAR(32) NOT NULL UNIQUE,
            city VARCHAR(80) NOT NULL DEFAULT '',
            level VARCHAR(40) NOT NULL DEFAULT '普通会员',
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
    );

    $pdo->exec(
        "CREATE TABLE IF NOT EXISTS orders (
            id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
            order_no VARCHAR(40) NOT NULL UNIQUE,
            customer_id INT UNSIGNED NULL,
            customer_name VARCHAR(80) NOT NULL,
            phone VARCHAR(32) NOT NULL,
            address VARCHAR(255) NOT NULL,
            note TEXT NOT NULL,
            status VARCHAR(40) NOT NULL DEFAULT '待发货',
            total_amount DECIMAL(10,2) NOT NULL DEFAULT 0.00,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_orders_customer_id (customer_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
    );

    $pdo->exec(
        "CREATE TABLE IF NOT EXISTS order_items (
            id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
            order_id INT UNSIGNED NOT NULL,
            product_id INT UNSIGNED NOT NULL,
            product_name VARCHAR(120) NOT NULL,
            price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
            quantity INT NOT NULL DEFAULT 1,
            image_url VARCHAR(255) NOT NULL DEFAULT '',
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_order_items_order_id (order_id),
            INDEX idx_order_items_product_id (product_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
    );

    $columns = $pdo->query("SHOW COLUMNS FROM products LIKE 'image_url'")->fetchAll();
    if (!$columns) {
        $pdo->exec("ALTER TABLE products ADD COLUMN image_url VARCHAR(255) NOT NULL DEFAULT '' AFTER description");
    }

    $productCount = (int) $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
    if ($productCount === 0) {
        $seedStatement = $pdo->prepare(
            "INSERT INTO products (name, category, price, stock, description, image_url)
             VALUES (:name, :category, :price, :stock, :description, :image_url)"
        );

        $seedProducts = [
            [
                "name" => "机械键盘",
                "category" => "数码配件",
                "price" => 299,
                "stock" => 36,
                "description" => "支持热插拔的 87 键机械键盘，适合办公与游戏。",
                "image_url" => ""
            ],
            [
                "name" => "蓝牙耳机",
                "category" => "音频设备",
                "price" => 459,
                "stock" => 18,
                "description" => "轻量化蓝牙耳机，支持降噪和通勤场景。",
                "image_url" => ""
            ],
            [
                "name" => "人体工学椅",
                "category" => "办公家具",
                "price" => 899,
                "stock" => 12,
                "description" => "带腰靠与可调扶手，适合长时间办公使用。",
                "image_url" => ""
            ],
            [
                "name" => "便携投影仪",
                "category" => "智能设备",
                "price" => 1299,
                "stock" => 8,
                "description" => "适合家庭影音和轻办公展示的小型投影设备。",
                "image_url" => ""
            ]
        ];

        foreach ($seedProducts as $product) {
            $seedStatement->execute($product);
        }
    }

    syncCategoriesFromProducts($pdo);

    $adminStatement = $pdo->prepare("SELECT id FROM admin_users WHERE username = :username LIMIT 1");
    $adminStatement->execute(["username" => "admin"]);
    if (!$adminStatement->fetch()) {
        $seedAdmin = $pdo->prepare(
            "INSERT INTO admin_users (username, password_hash) VALUES (:username, :password_hash)"
        );
        $seedAdmin->execute([
            "username" => "admin",
            "password_hash" => password_hash("admin123456", PASSWORD_DEFAULT)
        ]);
    }
} catch (PDOException $exception) {
    jsonResponse([
        "message" => "数据库连接失败",
        "error" => $exception->getMessage()
    ], 500);
}
