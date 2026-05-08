<?php

require __DIR__ . "/bootstrap.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    jsonResponse(["message" => "不支持的请求方法"], 405);
}

requireAuth();

$payload = getRequestData();
$currentPassword = (string) ($payload["current_password"] ?? "");
$newPassword = (string) ($payload["new_password"] ?? "");

if ($currentPassword === "" || $newPassword === "") {
    jsonResponse(["message" => "当前密码和新密码不能为空"], 400);
}

if (strlen($newPassword) < 6) {
    jsonResponse(["message" => "新密码至少需要 6 位"], 400);
}

$statement = $pdo->prepare("SELECT * FROM admin_users WHERE id = :id LIMIT 1");
$statement->execute(["id" => (int) $_SESSION["admin_user"]["id"]]);
$user = $statement->fetch();

if (!$user || !password_verify($currentPassword, $user["password_hash"])) {
    jsonResponse(["message" => "当前密码不正确"], 400);
}

$updateStatement = $pdo->prepare(
    "UPDATE admin_users SET password_hash = :password_hash WHERE id = :id"
);
$updateStatement->execute([
    "password_hash" => password_hash($newPassword, PASSWORD_DEFAULT),
    "id" => (int) $user["id"]
]);

jsonResponse(["message" => "密码修改成功"]);
