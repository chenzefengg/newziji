<?php

require __DIR__ . "/bootstrap.php";

jsonResponse([
    "authenticated" => isset($_SESSION["admin_user"]),
    "user" => $_SESSION["admin_user"] ?? null
]);
