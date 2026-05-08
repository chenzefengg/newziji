# 商品管理全栈项目

这是一个基于 `PHP + MySQL` 的商品管理全栈示例项目，前端使用原生 `HTML + CSS + JavaScript`，后端使用 `PHP` 提供商品 CRUD 接口。

## 当前技术方案

- 前端：HTML / CSS / 原生 JavaScript
- 后端：PHP
- 数据库：MySQL
- 部署方式：适合宝塔面板直接建站和建库

## 已实现功能

- 商品列表展示
- 商品名称 / 分类搜索
- 商品详情查看
- 新增商品
- 编辑商品
- 删除商品

## 项目结构

```text
newziji/
├─ api/
│  ├─ bootstrap.php
│  ├─ product.php
│  └─ products.php
├─ config/
│  └─ database.php
├─ public/
│  ├─ index.html
│  ├─ style.css
│  └─ app.js
├─ database.sql
└─ README.md
```

## 接口说明

### `GET /api/products.php`

获取商品列表，支持：

- `keyword`：按名称或分类搜索

### `POST /api/products.php`

新增商品

### `GET /api/product.php?id=1`

获取商品详情

### `PUT /api/product.php?id=1`

更新商品

### `DELETE /api/product.php?id=1`

删除商品

## MySQL 初始化

1. 在宝塔创建数据库
2. 导入 [database.sql](D:/xianmu/newziji/database.sql)
3. 修改 [database.php](D:/xianmu/newziji/config/database.php) 中的数据库配置：

```php
return [
    "host" => "127.0.0.1",
    "port" => "3306",
    "database" => "newziji_products",
    "username" => "newziji_user",
    "password" => "ChangeThisPassword123!",
    "charset" => "utf8mb4"
];
```

## 宝塔部署建议

1. 新建 PHP 站点
2. 网站目录指向项目根目录或包含前端与 API 的目录
3. 导入数据库 SQL
4. 修改数据库连接配置
5. 访问首页测试

## 关键文件

- 前端入口：[index.html](D:/xianmu/newziji/public/index.html)
- 前端脚本：[app.js](D:/xianmu/newziji/public/app.js)
- 数据库配置：[database.php](D:/xianmu/newziji/config/database.php)
- 列表接口：[products.php](D:/xianmu/newziji/api/products.php)
- 详情与编辑删除接口：[product.php](D:/xianmu/newziji/api/product.php)
- 数据库脚本：[database.sql](D:/xianmu/newziji/database.sql)
