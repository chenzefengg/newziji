<?php

require __DIR__ . "/bootstrap.php";

$id = isset($_GET["id"]) ? (int) $_GET["id"] : 0;

if ($id <= 0) {
    jsonResponse(["message" => "商品 ID 无效"], 400);
}

$method = $_SERVER["REQUEST_METHOD"];

if ($method === "POST" && ($_SERVER["HTTP_X_HTTP_METHOD_OVERRIDE"] ?? "") === "PUT") {
    $method = "PUT";
}

$findStatement = $pdo->prepare("SELECT * FROM products WHERE id = :id");
$findStatement->execute(["id" => $id]);
$existingProduct = $findStatement->fetch();

if (!$existingProduct) {
    jsonResponse(["message" => "商品不存在"], 404);
}

if ($method === "GET") {
    jsonResponse($existingProduct);
}

if ($method === "PUT") {
    requireAuth();

    $payload = normalizeProductPayload(getRequestData());
    $uploadedImageUrl = saveUploadedImage();

    if ($uploadedImageUrl !== null) {
        $payload["image_url"] = $uploadedImageUrl;
    } elseif ($payload["image_url"] === "") {
        $payload["image_url"] = (string) ($existingProduct["image_url"] ?? "");
    }

    $validationError = validateProduct($payload);
    if ($validationError !== null) {
        jsonResponse(["message" => $validationError], 400);
    }

    $payload["id"] = $id;

    $statement = $pdo->prepare(
        "UPDATE products
         SET name = :name,
             category = :category,
             price = :price,
             stock = :stock,
             description = :description,
             image_url = :image_url
         WHERE id = :id"
    );
    $statement->execute($payload);

    syncCategoriesFromProducts($pdo);

    $detailStatement = $pdo->prepare("SELECT * FROM products WHERE id = :id");
    $detailStatement->execute(["id" => $id]);

    jsonResponse($detailStatement->fetch());
}

if ($method === "DELETE") {
    requireAuth();

    $statement = $pdo->prepare("DELETE FROM products WHERE id = :id");
    $statement->execute(["id" => $id]);

    jsonResponse(["message" => "商品删除成功"]);
}

jsonResponse(["message" => "不支持的请求方法"], 405);
