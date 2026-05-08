# Newziji Mall

这是一个基于 `PHP + MySQL + Vue 3 + TypeScript` 的商城重构项目。

当前项目已经从原来的“商品管理小项目”升级为一套前后端分离但仍可同域部署的商城基础版，包含：

- 用户端商城 `frontend-user`
- 管理端后台 `frontend-admin`
- PHP 接口层 `api`
- MySQL 数据结构 `database.sql`

## 当前已完成

### 用户端

- 商城首页
- 商品列表页
- 商品详情页
- 购物车
- 下单演示
- 我的订单
- 个人中心骨架

### 管理端

- 后台登录
- 登录态校验
- 仪表盘
- 商品列表
- 商品新增
- 商品编辑
- 商品删除
- 商品图片上传
- 分类查看
- 订单查看
- 用户查看
- 系统设置说明页

### PHP 后端

- 商品列表接口
- 商品详情接口
- 商品新增/编辑/删除接口
- 商品图片上传
- 后台登录/退出/鉴权接口
- 商城首页聚合接口
- 分类接口
- 订单接口
- 用户接口
- 后台仪表盘接口
- 自动建表与基础数据初始化

## 项目结构

```text
newziji/
├─ api/
├─ config/
├─ frontend-user/
├─ frontend-admin/
├─ public/
├─ uploads/
├─ database.sql
├─ MALL_PLAN.md
└─ README.md
```

## 主要接口

- `GET /api/storefront.php`
- `GET /api/products.php`
- `GET /api/product.php?id=1`
- `POST /api/products.php`
- `POST /api/product.php?id=1` + `X-HTTP-Method-Override: PUT`
- `DELETE /api/product.php?id=1`
- `GET /api/categories.php`
- `GET /api/orders.php`
- `POST /api/orders.php`
- `GET /api/users.php`
- `GET /api/dashboard.php`
- `POST /api/login.php`
- `POST /api/logout.php`
- `GET /api/auth.php`

## 本地开发

### 1. 启动 PHP 本地服务

在项目根目录执行：

```bash
.\start-php.ps1
```

如果你使用的是 `cmd`，请执行：

```bat
start-php.bat
```

如果想检查本地便携 PHP 是否正常，也可以执行：

```bash
.\check-php.ps1
```

如果你使用的是 `cmd`，请执行：

```bat
check-php.bat
```

项目已经内置了一个 Windows 便携版 PHP：

- [tools/php/php-8.5/php.exe](D:/xianmu/newziji/tools/php/php-8.5/php.exe)

### 2. 启动本地 MariaDB

如果本地数据库还没启动，在项目根目录执行：

```bat
start-mariadb.bat
```

检查数据库连接：

```bat
check-mariadb.bat
```

当前本地数据库连接信息：

- Host: `127.0.0.1`
- Port: `3306`
- Database: `newziji_products`
- User: `newziji_user`
- Password: `ChangeThisPassword123!`

### 3. 启动用户端

```bash
cd frontend-user
npm install
npm run dev
```

默认地址：

- [http://127.0.0.1:5173](http://127.0.0.1:5173)

### 4. 启动管理端

```bash
cd frontend-admin
npm install
npm run dev
```

默认地址：

- [http://127.0.0.1:5174](http://127.0.0.1:5174)

## Vite 代理说明

两个前端都已经配置好了本地代理，默认会把：

- `/api`
- `/uploads`

转发到：

- `http://127.0.0.1:8000`

如果你的 PHP 本地服务不是这个地址，可以在前端目录里自行添加环境变量：

```env
VITE_PROXY_TARGET=http://127.0.0.1:8000
VITE_API_BASE_URL=
```

## 默认后台账号

- 用户名：`admin`
- 密码：`admin123456`

## 下一步推荐

建议继续往下补这些模块：

1. 用户注册登录
2. 地址管理
3. 优惠券
4. SKU 与规格
5. 订单状态流转
6. 售后退款
7. 品牌与营销活动
8. 真正的后台权限系统
