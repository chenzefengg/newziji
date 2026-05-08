<?php

require __DIR__ . "/bootstrap.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    jsonResponse(["message" => "不支持的请求方法"], 405);
}

$payload = getRequestData();
$username = trim((string) ($payload["username"] ?? ""));
$password = (string) ($payload["password"] ?? "");

if ($username === "" || $password === "") {
    jsonResponse(["message" => "用户名和密码不能为空"], 400);
}

$statement = $pdo->prepare("SELECT * FROM admin_users WHERE username = :username LIMIT 1");
$statement->execute(["username" => $username]);
$user = $statement->fetch();

if (!$user || !password_verify($password, $user["password_hash"])) {
    jsonResponse(["message" => "用户名或密码错误"], 401);
}

$_SESSION["admin_user"] = [
    "id" => (int) $user["id"],
    "username" => $user["username"]
];

jsonResponse([
    "message" => "登录成功",
    "user" => $_SESSION["admin_user"]
]);
