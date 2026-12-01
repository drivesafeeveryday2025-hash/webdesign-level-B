-- 17300 網頁設計乙級 題組四：精品電子商務網站
CREATE DATABASE IF NOT EXISTS `db04` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `db04`;

CREATE TABLE IF NOT EXISTS `admin` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `acc` text NOT NULL,
  `pw` text NOT NULL,
  `pr` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `admin` (`id`, `acc`, `pw`, `pr`) VALUES
(1, 'admin', '1234', 'a:5:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;i:4;i:5;}');

CREATE TABLE IF NOT EXISTS `bottom` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `bottom` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `bottom` (`id`, `bottom`) VALUES
(1, '頁尾版權宣告：精品電子商務網站 Copyright All Rights Reserved');

CREATE TABLE IF NOT EXISTS `member` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` text NOT NULL,
  `acc` text NOT NULL,
  `pw` text NOT NULL,
  `addr` text NOT NULL,
  `email` text NOT NULL,
  `tel` text NOT NULL,
  `regdate` date NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `member` (`id`, `name`, `acc`, `pw`, `addr`, `email`, `tel`, `regdate`) VALUES
(1, '測試會員', 'mem01', 'mem01', '台北市信義區松仁路100號', 'mem01@labor.gov.tw', '0912345678', CURDATE());

CREATE TABLE IF NOT EXISTS `type` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` text NOT NULL,
  `big_id` int(10) UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `type` (`id`, `name`, `big_id`) VALUES
(1, '流行皮件', 0),
(2, '流行鞋區', 0),
(3, '流行飾品', 0),
(4, '背包', 0),
(5, '男用皮件', 1),
(6, '女用皮件', 1),
(7, '少女鞋區', 2),
(8, '紳士流行鞋區', 2),
(9, '時尚手錶', 3),
(10, '時尚珠寶', 3),
(11, '背包', 4);

CREATE TABLE IF NOT EXISTS `goods` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `no` text NOT NULL,
  `name` text NOT NULL,
  `price` int(10) UNSIGNED NOT NULL,
  `stock` int(10) UNSIGNED NOT NULL,
  `spec` text NOT NULL,
  `intro` text NOT NULL,
  `img` text NOT NULL,
  `big` int(10) UNSIGNED NOT NULL,
  `mid` int(10) UNSIGNED NOT NULL,
  `sh` int(1) UNSIGNED NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `goods` (`id`, `no`, `name`, `price`, `stock`, `spec`, `intro`, `img`, `big`, `mid`, `sh`) VALUES
(1, '010203', '手工真皮長夾', 1200, 2, '黑色 / 牛皮', '採用頂級植鞣牛皮手工縫製，多卡夾層設計實用耐用。', '0403.jpg', 1, 5, 1),
(2, '020705', '兩用肩背手提包', 585, 4, '米白 / 帆布拼接', '簡約百搭造型，可肩背亦可手提，適合日常通勤使用。', '0404.jpg', 1, 6, 1),
(3, '020706', '經典牛皮短夾', 1000, 6, '咖啡 / 頭層牛皮', '輕巧好攜帶，細緻車縫展現精品工藝質感。', '0405.jpg', 1, 5, 1),
(4, '030103', '柔美蝴蝶結低跟鞋', 2650, 8, '粉色 / 23.5cm', '舒適軟墊鞋底設計，久走不累，優雅展現甜美風格。', '0406.jpg', 2, 7, 1),
(5, '030203', '商務紳士牛津鞋', 3200, 5, '深棕 / 26.5cm', '精選進口小牛皮製成，搭配防滑耐磨大底，體面大方。', '0407.jpg', 2, 8, 1),
(6, '040203', '簡約都會機械錶', 4500, 3, '銀白 / 不鏽鋼錶帶', '藍寶石水晶鏡面防刮耐磨，50米生活防水機能。', '0408.jpg', 3, 9, 1),
(7, '050107', '輕量化商務後背包', 1680, 10, '深灰 / 防潑水尼龍', '內建15吋筆電防震夾層，減壓背帶設計舒適省力。', '0410.jpg', 4, 11, 1);

CREATE TABLE IF NOT EXISTS `ord` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `no` text NOT NULL,
  `acc` text NOT NULL,
  `name` text NOT NULL,
  `email` text NOT NULL,
  `addr` text NOT NULL,
  `tel` text NOT NULL,
  `total` int(10) UNSIGNED NOT NULL,
  `cart` text NOT NULL,
  `orddate` date NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
