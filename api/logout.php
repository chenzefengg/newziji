<?php

require __DIR__ . "/bootstrap.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    jsonResponse(["message" => "不支持的请求方法"], 405);
}

$_SESSION = [];
session_destroy();

jsonResponse(["message" => "退出成功"]);
