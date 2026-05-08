<?php

require __DIR__ . "/bootstrap.php";

$method = $_SERVER["REQUEST_METHOD"];

if ($method === "GET") {
    $keyword = trim((string) ($_GET["keyword"] ?? ""));

    if ($keyword === "") {
        $statement = $pdo->query("SELECT * FROM products ORDER BY id DESC");
        jsonResponse($statement->fetchAll());
    }

    $statement = $pdo->prepare(
        "SELECT * FROM products WHERE name LIKE :keyword OR category LIKE :keyword ORDER BY id DESC"
    );
    $statement->execute([
        "keyword" => "%" . $keyword . "%"
    ]);

    jsonResponse($statement->fetchAll());
}

if ($method === "POST") {
    $payload = normalizeProductPayload(getRequestBody());
    $validationError = validateProduct($payload);

    if ($validationError !== null) {
        jsonResponse(["message" => $validationError], 400);
    }

    $statement = $pdo->prepare(
        "INSERT INTO products (name, category, price, stock, description)
         VALUES (:name, :category, :price, :stock, :description)"
    );
    $statement->execute($payload);

    $id = (int) $pdo->lastInsertId();
    $detailStatement = $pdo->prepare("SELECT * FROM products WHERE id = :id");
    $detailStatement->execute(["id" => $id]);

    jsonResponse($detailStatement->fetch(), 201);
}

jsonResponse(["message" => "不支持的请求方法"], 405);
