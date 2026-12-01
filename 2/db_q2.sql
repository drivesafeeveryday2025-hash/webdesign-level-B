-- 17300 網頁設計乙級 題組二：健康促進網社群平台
CREATE DATABASE IF NOT EXISTS `db02` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `db02`;

CREATE TABLE IF NOT EXISTS `total` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `date` date NOT NULL,
  `total` int(10) UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `total` (`id`, `date`, `total`) VALUES (1, CURDATE(), 100);

CREATE TABLE IF NOT EXISTS `user` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `acc` text NOT NULL,
  `pw` text NOT NULL,
  `email` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `user` (`id`, `acc`, `pw`, `email`) VALUES
(1, 'admin', '1234', 'admin@labor.gov.tw'),
(2, 'test', '5678', 'test@labor.gov.tw'),
(3, 'mem01', 'mem01', 'mem01@labor.gov.tw'),
(4, 'mem02', 'mem02', 'mem02@labor.gov.tw');

CREATE TABLE IF NOT EXISTS `news` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` text NOT NULL,
  `text` text NOT NULL,
  `type` int(5) UNSIGNED NOT NULL,
  `good` int(5) UNSIGNED NOT NULL DEFAULT 0,
  `sh` int(1) UNSIGNED NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `news` (`id`, `title`, `text`, `type`, `good`, `sh`) VALUES
(1, '缺乏運動已成為全球死亡的第四大危險因子', '世界衛生組織指出，身體活動不足已成為影響全球死亡率的第四大危險因子，每年有6%的死亡率與身體活動不足有關。建議每週至少進行150分鐘中等強度有氧運動。', 1, 5, 1),
(2, '國人每天至少要攝取五蔬果維持健康', '每天攝取足夠的蔬菜與水果，能有效降低心血管疾病及部分癌症的發生率。建議天天三份蔬菜、兩份水果，並保持均衡飲食。', 1, 3, 1),
(3, '吸菸對肺部與心血管的長期危害', '菸草中含有超過七千種化學物質，其中數百種為有害物質，至少七十種為致癌物。戒菸能立即改善心肺功能並大幅降低罹患肺癌風險。', 2, 8, 1),
(4, '二手菸與三手菸同樣危害家人健康', '即使不在室內吸菸，殘留在衣物、沙發與牆面上的三手菸微粒仍會對嬰幼兒與家人造成健康威脅。請支持無菸家庭環境。', 2, 4, 1),
(5, '定期接受四癌篩檢，早期發現早期治療', '國民健康署補助大腸癌、口腔癌、乳癌與子宮頸癌四大癌症免費篩檢，符合年齡條件之民眾應定期前往醫療院所受檢。', 3, 7, 1),
(6, '均衡飲食與規律作息有助預防慢性病', '高血壓、高血糖與高血脂是常見的代謝症候群指標，透過減鹽、減糖、高纖飲食及定期量血壓，可有效預防慢性病惡化。', 4, 6, 1);

CREATE TABLE IF NOT EXISTS `que` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `text` text NOT NULL,
  `subject_id` int(5) UNSIGNED NOT NULL DEFAULT 0,
  `count` int(5) UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `que` (`id`, `text`, `subject_id`, `count`) VALUES
(1, '請問您平時每週運動幾次？', 0, 12),
(2, '幾乎不運動', 1, 3),
(3, '1~2次', 1, 5),
(4, '3次以上', 1, 4),
(5, '您最常關注的健康促進議題是？', 0, 10),
(6, '飲食營養與運動', 5, 6),
(7, '菸害防制', 5, 2),
(8, '慢性病管理', 5, 2);

CREATE TABLE IF NOT EXISTS `log` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `news` int(5) UNSIGNED NOT NULL,
  `user` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
