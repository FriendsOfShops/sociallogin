CREATE TABLE IF NOT EXISTS `PREFIX_social_account` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `id_customer` INT NOT NULL,
  `id_shop` INT NOT NULL,
  `id_shop_group` INT NOT NULL,
  `provider` VARCHAR(20) NOT NULL,
  `provider_id` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) NULL,
  `date_add` DATETIME NOT NULL,
  UNIQUE KEY `uniq_social_account_provider` (`provider`, `provider_id`),
  KEY `idx_social_account_customer` (`id_customer`),
  KEY `idx_social_account_shop_customer` (`id_shop`, `id_shop_group`, `id_customer`),
  KEY `idx_social_account_shop_provider` (`id_shop`, `id_shop_group`, `provider`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
