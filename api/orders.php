<?php

require __DIR__ . "/bootstrap.php";

$method = $_SERVER["REQUEST_METHOD"];

if ($method === "GET") {
    jsonResponse(fetchOrdersWithItems($pdo));
}

if ($method === "POST") {
    $payload = getRequestData();

    $customerName = trim((string) ($payload["customer_name"] ?? ""));
    $phone = trim((string) ($payload["phone"] ?? ""));
    $address = trim((string) ($payload["address"] ?? ""));
    $note = trim((string) ($payload["note"] ?? ""));
    $items = $payload["items"] ?? [];

    if ($customerName === "" || $phone === "" || $address === "") {
        jsonResponse(["message" => "收货人、手机号和收货地址不能为空"], 400);
    }

    if (!is_array($items) || count($items) === 0) {
        jsonResponse(["message" => "订单中至少需要一件商品"], 400);
    }

    try {
        $pdo->beginTransaction();

        $customerStatement = $pdo->prepare("SELECT * FROM customers WHERE phone = :phone LIMIT 1");
        $customerStatement->execute(["phone" => $phone]);
        $customer = $customerStatement->fetch();

        $city = guessCityFromAddress($address);

        if ($customer) {
            $updateCustomerStatement = $pdo->prepare(
                "UPDATE customers
                 SET name = :name, city = :city
                 WHERE id = :id"
            );
            $updateCustomerStatement->execute([
                "id" => (int) $customer["id"],
                "name" => $customerName,
                "city" => $city
            ]);

            $customerId = (int) $customer["id"];
        } else {
            $insertCustomerStatement = $pdo->prepare(
                "INSERT INTO customers (name, phone, city, level)
                 VALUES (:name, :phone, :city, :level)"
            );
            $insertCustomerStatement->execute([
                "name" => $customerName,
                "phone" => $phone,
                "city" => $city,
                "level" => "普通会员"
            ]);

            $customerId = (int) $pdo->lastInsertId();
        }

        $preparedItems = [];
        $totalAmount = 0.0;

        foreach ($items as $item) {
            $productId = isset($item["product_id"]) ? (int) $item["product_id"] : 0;
            $quantity = isset($item["quantity"]) ? (int) $item["quantity"] : 0;

            if ($productId <= 0 || $quantity <= 0) {
                throw new RuntimeException("订单商品数据无效");
            }

            $productStatement = $pdo->prepare("SELECT * FROM products WHERE id = :id LIMIT 1");
            $productStatement->execute(["id" => $productId]);
            $product = $productStatement->fetch();

            if (!$product) {
                throw new RuntimeException("存在不存在的商品，无法下单");
            }

            if ((int) $product["stock"] < $quantity) {
                throw new RuntimeException("商品库存不足：" . $product["name"]);
            }

            $price = (float) $product["price"];
            $subtotal = $price * $quantity;
            $totalAmount += $subtotal;

            $preparedItems[] = [
                "product_id" => $productId,
                "product_name" => $product["name"],
                "price" => $price,
                "quantity" => $quantity,
                "image_url" => (string) ($product["image_url"] ?? ""),
                "stock" => (int) $product["stock"]
            ];
        }

        $orderNo = generateOrderNo();
        $insertOrderStatement = $pdo->prepare(
            "INSERT INTO orders (order_no, customer_id, customer_name, phone, address, note, status, total_amount)
             VALUES (:order_no, :customer_id, :customer_name, :phone, :address, :note, :status, :total_amount)"
        );
        $insertOrderStatement->execute([
            "order_no" => $orderNo,
            "customer_id" => $customerId,
            "customer_name" => $customerName,
            "phone" => $phone,
            "address" => $address,
            "note" => $note,
            "status" => "待发货",
            "total_amount" => $totalAmount
        ]);

        $orderId = (int) $pdo->lastInsertId();
        $insertOrderItemStatement = $pdo->prepare(
            "INSERT INTO order_items (order_id, product_id, product_name, price, quantity, image_url)
             VALUES (:order_id, :product_id, :product_name, :price, :quantity, :image_url)"
        );
        $updateStockStatement = $pdo->prepare(
            "UPDATE products SET stock = :stock WHERE id = :id"
        );

        foreach ($preparedItems as $preparedItem) {
            $insertOrderItemStatement->execute([
                "order_id" => $orderId,
                "product_id" => $preparedItem["product_id"],
                "product_name" => $preparedItem["product_name"],
                "price" => $preparedItem["price"],
                "quantity" => $preparedItem["quantity"],
                "image_url" => $preparedItem["image_url"]
            ]);

            $updateStockStatement->execute([
                "id" => $preparedItem["product_id"],
                "stock" => $preparedItem["stock"] - $preparedItem["quantity"]
            ]);
        }

        $pdo->commit();

        $orders = fetchOrdersWithItems($pdo, 1);
        $createdOrder = $orders[0] ?? null;

        jsonResponse([
            "message" => "订单创建成功",
            "order" => $createdOrder
        ], 201);
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        jsonResponse([
            "message" => $exception->getMessage()
        ], 400);
    }
}

jsonResponse(["message" => "不支持的请求方法"], 405);
