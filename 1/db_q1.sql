-- 17300 網頁設計乙級 題組一：卓越科技大學校園資訊系統
CREATE DATABASE IF NOT EXISTS `db01` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `db01`;

CREATE TABLE IF NOT EXISTS `title` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `img` text NOT NULL,
  `text` text NOT NULL,
  `sh` int(1) UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `title` (`id`, `img`, `text`, `sh`) VALUES
(1, '01B01.jpg', '卓越科技大學校園資訊系統', 1),
(2, '01B02.jpg', '卓越科技大學歡迎您', 0),
(3, '01B03.jpg', '卓越科技大學招生資訊網', 0);

CREATE TABLE IF NOT EXISTS `ad` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `text` text NOT NULL,
  `sh` int(1) UNSIGNED NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `ad` (`id`, `text`, `sh`) VALUES
(1, '轉知臺北教育大學與本校合辦之校園資訊研習營開放報名！', 1),
(2, '請同學於期中考前一週完成選課確認作業。', 1),
(3, '115學年度校園徵才博覽會將於下週三盛大登場。', 1);

CREATE TABLE IF NOT EXISTS `mvim` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `img` text NOT NULL,
  `sh` int(1) UNSIGNED NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `mvim` (`id`, `img`, `sh`) VALUES
(1, '01C05.gif', 1),
(2, '01C06.gif', 1);

CREATE TABLE IF NOT EXISTS `image` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `img` text NOT NULL,
  `sh` int(1) UNSIGNED NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `image` (`id`, `img`, `sh`) VALUES
(1, '01D01.jpg', 1),
(2, '01D02.jpg', 1),
(3, '01D03.jpg', 1),
(4, '01D04.jpg', 1),
(5, '01D05.jpg', 1),
(6, '01D06.jpg', 1);

CREATE TABLE IF NOT EXISTS `total` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `total` int(10) UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `total` (`id`, `total`) VALUES (1, 100);

CREATE TABLE IF NOT EXISTS `bottom` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `bottom` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `bottom` (`id`, `bottom`) VALUES (1, '頁尾版權資料 卓越科技大學校園資訊系統');

CREATE TABLE IF NOT EXISTS `news` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `text` text NOT NULL,
  `sh` int(1) UNSIGNED NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `news` (`id`, `text`, `sh`) VALUES
(1, '教師研習「世界公民生命體驗營」開始報名囉，請各系所教師踴躍參加！', 1),
(2, '公告：本學期圖書館延長開放時間至晚間十點，歡迎同學多加利用自習空間。', 1),
(3, '臺北電腦展產學合作成果展示，本校資訊系榮獲創新應用佳作獎。', 1),
(4, '校園網路維護通知：本週日凌晨兩點至四點進行骨幹設備升級作業。', 1),
(5, '學務處公告：115學年度第一學期獎學金申請自即日起受理至月底止。', 1),
(6, '國際交流處：姊妹校交換學生說明會將於本週五下午兩點於演講廳舉辦。', 1);

CREATE TABLE IF NOT EXISTS `admin` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `acc` text NOT NULL,
  `pw` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `admin` (`id`, `acc`, `pw`) VALUES (1, 'admin', '1234');

CREATE TABLE IF NOT EXISTS `menu` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `text` text NOT NULL,
  `href` text NOT NULL,
  `sh` int(1) UNSIGNED NOT NULL DEFAULT 1,
  `main_id` int(10) UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `menu` (`id`, `text`, `href`, `sh`, `main_id`) VALUES
(1, '管理登入', '?do=login', 1, 0),
(2, '網站首頁', 'index.php', 1, 0),
(3, '最新消息', '?do=news', 1, 0),
(4, '校務公告', '?do=news', 1, 3);
