CREATE TABLE `mavex_captcha` (
  `captcha_id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `token_hash` char(64) NOT NULL,
  `form_name` varchar(32) NOT NULL DEFAULT '',
  `tile_data` text NOT NULL,
  `answer_hash` char(64) NOT NULL,
  `ip_hash` char(64) NOT NULL,
  `created_at` int(10) unsigned NOT NULL DEFAULT 0,
  `expires_at` int(10) unsigned NOT NULL DEFAULT 0,
  `used` tinyint(1) unsigned NOT NULL DEFAULT 0,
  PRIMARY KEY (`captcha_id`),
  UNIQUE KEY `token_hash` (`token_hash`),
  KEY `expires_at` (`expires_at`),
  KEY `ip_pending` (`ip_hash`,`used`,`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
