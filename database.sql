CREATE DATABASE IF NOT EXISTS `newziji_products`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `newziji_products`;

CREATE TABLE IF NOT EXISTS `products` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(120) NOT NULL,
  `category` VARCHAR(80) NOT NULL,
  `price` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `stock` INT NOT NULL DEFAULT 0,
  `description` TEXT NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `products` (`name`, `category`, `price`, `stock`, `description`)
VALUES
  ('机械键盘', '数码配件', 299.00, 36, '支持热插拔的 87 键机械键盘，适合办公与游戏。'),
  ('蓝牙耳机', '音频设备', 459.00, 18, '降噪蓝牙耳机，续航持久，适合日常通勤。'),
  ('人体工学椅', '办公家具', 899.00, 12, '可调节腰靠和扶手，提升长时间办公舒适度。');
