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
(1, '010203', '手工訂製長夾', 1200, 2, '全牛皮', '手工製作長夾卡片層6*2 鈔票層 *2 零錢拉鍊層 *1 採用愛馬仕相同的雙針縫法,皮件堅固耐用不脫線 材質:直革鞣(馬鞍皮)牛皮製作 手工染色', '0403.jpg', 1, 5, 1),
(2, '020705', '兩用式磁扣腰包', 685, 18, '中型', '材質:進口牛皮 顏色:黑色荔枝紋+黑色珠光面皮(黑色縫線) 尺寸:15cm*14cm(高)*6cm(前後) 產地:臺灣', '0404.jpg', 1, 5, 1),
(3, '020706', '超薄設計男士長款真皮', 800, 61, 'L號', '基本:編織皮革對摺長款零錢包 特色:最潮流最時尚的單品 顏色:黑色珠光面皮(黑色縫線) 形狀:黑白格編織皮革對摺', '0405.jpg', 1, 5, 1),
(4, '030103', '經典牛皮少女帆船鞋', 1000, 6, 'S號', '以傳統學院派風格聞名，創始近百年工藝製鞋精神 共用獨家專利氣墊技術，兼具紐約工藝精神，與舒適跑格靈魂', '0406.jpg', 2, 7, 1),
(5, '030203', '經典優雅時尚流行涼鞋', 2650, 8, 'LL', '優雅流線方型楦頭設計，結合簡潔線條綴飾，獨特的弧度與曲線美，突顯年輕優雅品味，是年輕上班族不可或缺的鞋款！全新美國運回，現貨附鞋盒', '0407.jpg', 2, 8, 1),
(6, '040202', '寵愛天然藍寶女戒', 28000, 1, '1克拉', '◎典雅設計品味款 ◎藍寶為珍貴天然寶石之一，具有保值收藏 ◎專人設計製造，以貴重珠寶精緻鑲工製造', '0408.jpg', 3, 10, 1),
(7, '050107', '反折式大容量手提肩背包', 888, 15, 'L號', '特色:反折式的包口設計,釘釦的裝飾,讓簡單的包型更增添趣味性 材質:棉布 顏色:藍色 尺寸:長50cm寬20cm高41cm 產地:日本', '0409.jpg', 4, 11, 1),
(8, '060108', '男單肩包男', 650, 7, '多功能', '特色:男單肩包/電腦包/公文包/雙肩背包多用途 材質:帆布 顏色:黑色 尺寸:深11cm寬42cm高33cm 產地:香港', '0410.jpg', 4, 11, 1);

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
