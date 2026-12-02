-- 17300 網頁設計乙級 題組三：ABC影城
CREATE DATABASE IF NOT EXISTS `db03` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `db03`;

CREATE TABLE IF NOT EXISTS `poster` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` text NOT NULL,
  `img` text NOT NULL,
  `sh` int(1) UNSIGNED NOT NULL DEFAULT 1,
  `rank` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `ani` int(1) UNSIGNED NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `poster` (`id`, `name`, `img`, `sh`, `rank`, `ani`) VALUES
(1, '預告片一：極速救援', '03A01.jpg', 1, 1, 1),
(2, '預告片二：星際航道', '03A02.jpg', 1, 2, 2),
(3, '預告片三：山林秘境', '03A03.jpg', 1, 3, 3),
(4, '預告片四：城市微光', '03A04.jpg', 1, 4, 1),
(5, '預告片五：未來守護', '03A05.jpg', 1, 5, 2),
(6, '預告片六：深海探險', '03A06.jpg', 1, 6, 3);

CREATE TABLE IF NOT EXISTS `movie` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` text NOT NULL,
  `level` int(1) UNSIGNED NOT NULL DEFAULT 1,
  `length` int(5) UNSIGNED NOT NULL DEFAULT 90,
  `ondate` date NOT NULL,
  `publish` text NOT NULL,
  `director` text NOT NULL,
  `trailer` text NOT NULL,
  `poster` text NOT NULL,
  `intro` text NOT NULL,
  `rank` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `sh` int(1) UNSIGNED NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `movie` (`id`, `name`, `level`, `length`, `ondate`, `publish`, `director`, `trailer`, `poster`, `intro`, `rank`, `sh`) VALUES
(1, '極速救援任務', 1, 115, CURDATE(), 'ABC影業發行', '林志明', '03B01v.mp4', '03B01.png', '一場突如其來的山區暴風雪，迫使搜救隊展開黃金72小時的極限救援行動。', 1, 1),
(2, '星際航道：新紀元', 2, 132, DATE_SUB(CURDATE(), INTERVAL 1 DAY), '宇宙發行公司', '陳思遠', '03B02v.mp4', '03B02.png', '在遙遠的半人馬座星系，探險艦隊發現了改變人類文明命運的神秘訊號。', 2, 1),
(3, '山林秘境奇譚', 1, 98, DATE_SUB(CURDATE(), INTERVAL 1 DAY), '自然映像', '張文華', '03B03v.mp4', '03B03.png', '跟隨攝影師深入台灣高山秘境，紀錄雲海與百年神木交織的動人故事。', 3, 1),
(4, '城市微光', 3, 108, DATE_SUB(CURDATE(), INTERVAL 2 DAY), '光影製作', '王雅婷', '03B04v.mp4', '03B04.png', '四位生活在都會裡的年輕人，在深夜咖啡館的交會中重新找回夢想與勇氣。', 4, 1),
(5, '未來守護者', 4, 124, CURDATE(), '新世紀影業', '李國豪', '03B05v.mp4', '03B05.png', '當人工智慧接管城市安全系統，一名工程師必須在系統失控前挽救危機。', 5, 1),
(6, '深海探險記', 1, 102, CURDATE(), '海洋影業', '吳建國', '03B06v.mp4', '03B06.png', '潛水研究團隊深入馬里亞納海溝，揭開遠古海底生態的神秘面紗。', 6, 1);

CREATE TABLE IF NOT EXISTS `orders` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `no` text NOT NULL,
  `movie` text NOT NULL,
  `date` date NOT NULL,
  `session` text NOT NULL,
  `qt` int(5) UNSIGNED NOT NULL,
  `seats` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `orders` (`id`, `no`, `movie`, `date`, `session`, `qt`, `seats`) VALUES
(1, CONCAT(DATE_FORMAT(CURDATE(), '%Y%m%d'), '0001'), '極速救援任務', CURDATE(), '14:00~16:00', 2, 'a:2:{i:0;i:0;i:1;i:1;}');
