-- Khusyuk Itu Mudah - Database Dump
-- Direct import for Hostinger phpMyAdmin
SET FOREIGN_KEY_CHECKS=0;

DROP TABLE IF EXISTS `articles`;
CREATE TABLE `articles` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `excerpt` text COLLATE utf8mb4_unicode_ci,
  `content` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `cover_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `author` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT 'Admin',
  `is_published` tinyint(1) DEFAULT '1',
  `views` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `articles` (`id`, `title`, `slug`, `excerpt`, `content`, `cover_image`, `author`, `is_published`, `views`, `created_at`, `updated_at`) VALUES (1, 'Kiat Menjaga Pikiran Tetap Khusyuk', 'kiat-menjaga-pikiran-tetap-khusyuk', 'Langkah awal menghadirkan hati saat takbiratul ihram.', 'Kekhusyukan dimulai dari wudhu yang sempurna dan memahami arti bacaan...', NULL, 'Admin', 1, 5, '2026-11-05 03:25:28', '2026-11-26 22:09:29');

DROP TABLE IF EXISTS `daily_prayers`;
CREATE TABLE `daily_prayers` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `flyer_image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `caption` text COLLATE utf8mb4_unicode_ci NULL,
  `prayer_date` date DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `daily_prayers` (`id`, `title`, `flyer_image`, `caption`, `prayer_date`, `is_active`) VALUES
(1, 'Berjuang Mencintai Allah di atas Diri Sendiri', 'assets/images/uploads/flyer_mencintai_allah.jpg', 'Tunjukkanlah cinta kita kepada Allah di atas segalanya, termasuk di atas cinta terhadap diri sendiri. Bangun sholat malam, berpuasa, dan berdzikir dalam jiwa.', '2026-11-29', 1),
(2, 'Mengapa Allah Membanggakan Mereka di Hadapan Malaikat?', 'assets/images/uploads/flyer_membangga_malaikat.jpg', '\"Bergembiralah! Inilah Tuhanmu. Dia telah membuka salah satu pintu langit dan membanggakanmu kepada para malaikat: Lihatlah hamba-hamba-Ku, mereka telah menunaikan satu kewajiban dan sedang menunggu kewajiban yang lain.\" (HR. Ibnu Majah & Ahmad)', '2026-11-28', 1),
(3, 'Perumpamaan Orang yang Berdzikir dan yang Tidak Berdzikir', 'assets/images/uploads/flyer_perumpamaan_dzikir.jpg', 'Nabi shallallahu \'alaihi wa sallam bersabda: \"Persamaan seseorang yang mengingat Tuhannya dan seseorang yang tidak mengingat-Nya adalah seperti orang hidup dan mati.\" (HR. Al-Bukhari)', '2026-11-27', 1),
(4, 'Dunia Terlaknat Semua Kecuali 4 Hal', 'assets/images/uploads/flyer_dunia_terlaknat.jpg', '\"Ketahuilah bahwa dunia itu terlaknat, terlaknat pula apa yang ada di dalamnya, kecuali zikir kepada Allah Ta\'ala dan apa yang mengikutinya, serta orang yang alim dan yang menuntut ilmu.\" (HR. At-Tirmidzi & Ibnu Majah)', '2026-11-26', 1);

DROP TABLE IF EXISTS `download_leads`;
CREATE TABLE `download_leads` (
  `id` int NOT NULL AUTO_INCREMENT,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `download_source` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT 'landing_page',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `events`;
CREATE TABLE `events` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `speaker` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `event_date` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `event_time` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `location` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `flyer_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `registration_url` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `feedbacks`;
CREATE TABLE `feedbacks` (
  `id` int NOT NULL AUTO_INCREMENT,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `topic` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_read` tinyint(1) DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `fundraising_pamphlets`;
CREATE TABLE `fundraising_pamphlets` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pamphlet_image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NULL,
  `target_amount` varchar(100) COLLATE utf8mb4_unicode_ci NULL,
  `is_active` tinyint(1) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `fundraising_pamphlets` (`id`, `title`, `pamphlet_image`, `description`, `target_amount`, `is_active`) VALUES (1, 'Dakwah Pedalaman: Kemana Prioritas Donasi Kita?', 'assets/images/uploads/pamflet_dakwah_pedalaman.jpg', 'Jadikan donasi Anda pahala berlipat & amal jariah yang tak terputus hingga akhir zaman bagi pembinaan mualaf di pedalaman Mentawai dan Morowali Utara. Rekening BSI: 715 24 121 98 a.n. Aksi Peduli Bangsa.', 'Infaq Dakwah Pedalaman', 1);

DROP TABLE IF EXISTS `site_settings`;
CREATE TABLE `site_settings` (
  `setting_key` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `setting_value` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `site_settings` (`setting_key`, `setting_value`, `updated_at`) VALUES ('author_profile_text', 'Arifin Jayadiningrat bin Abdurrahman Romli adalah seorang ustadz dan konsultan pendidikan karakter. Beliau menempuh pendidikan di Pondok Pesantren Darussalam Gontor, IPD Gontor, IAIN Jakarta, Zaituna University (Tunisia), Amir Abdul Qodir University Constantine (Aljazair), Al-Azhar University (Mesir), dan Jamiat Duwal Arabiyah (Universitas Liga Arab) dengan fokus pada aqidah, filsafat, serta perbandingan hukum Islam.\n\nAktif sebagai ketua di Aksi Peduli Bangsa, Yayasan Pendidikan Islam Al Madaniyah Al Husna, serta aktif di dalam tim kurikulum Milbos dan STIPI Maghfirah. Dakwah beliau menekankan keseimbangan antara tauhid, akhlak, dan kepedulian sosial, dengan visi membangun generasi yang kuat iman, jernih akal, dan mulia akhlaknya. Moto utama beliau adalah mengumpulkan bekal akhirat untuk kehidupan yang abadi.', '2026-11-16 13:00:07');
INSERT INTO `site_settings` (`setting_key`, `setting_value`, `updated_at`) VALUES ('bank_info', 'BSI 735 187 5075 a.n. Aksi Peduli Bangsa', '2026-11-16 12:39:09');
INSERT INTO `site_settings` (`setting_key`, `setting_value`, `updated_at`) VALUES ('bank_name', 'Bank Syariah Indonesia (BSI)', '2026-11-28 23:00:00');
INSERT INTO `site_settings` (`setting_key`, `setting_value`, `updated_at`) VALUES ('bank_code', 'BSI', '2026-11-28 23:00:00');
INSERT INTO `site_settings` (`setting_key`, `setting_value`, `updated_at`) VALUES ('bank_account_number', '735 187 5075', '2026-11-28 23:00:00');
INSERT INTO `site_settings` (`setting_key`, `setting_value`, `updated_at`) VALUES ('bank_account_name', 'Aksi Peduli Bangsa', '2026-11-28 23:00:00');
INSERT INTO `site_settings` (`setting_key`, `setting_value`, `updated_at`) VALUES ('bank_desc', 'Kirim infaq melalui transfer ATM, mobile banking, atau teller', '2026-11-28 23:00:00');
INSERT INTO `site_settings` (`setting_key`, `setting_value`, `updated_at`) VALUES ('bismillah_text', 'بِسْمِ اللَّهِ الرَّحْمَنِ الرَّحِيمِ', '2026-11-16 13:01:54');
INSERT INTO `site_settings` (`setting_key`, `setting_value`, `updated_at`) VALUES ('book_cover_path', '/banner.jpeg', '2026-11-16 12:39:09');
INSERT INTO `site_settings` (`setting_key`, `setting_value`, `updated_at`) VALUES ('book_price', '110.000', '2026-11-16 12:39:09');
INSERT INTO `site_settings` (`setting_key`, `setting_value`, `updated_at`) VALUES ('donation_note', 'Mari Ambil Bagian dalam Kebaikan. Semoga menjadi amal jariyah. Jazaakumullahu khairan.', '2026-11-16 12:39:09');
INSERT INTO `site_settings` (`setting_key`, `setting_value`, `updated_at`) VALUES ('donation_qris_path', '/qris.jpeg', '2026-11-05 03:25:11');
INSERT INTO `site_settings` (`setting_key`, `setting_value`, `updated_at`) VALUES ('hero_subtitle', 'Panduan praktis meraih kekhusyukan shalat sehari-hari.', '2026-11-05 03:25:11');
INSERT INTO `site_settings` (`setting_key`, `setting_value`, `updated_at`) VALUES ('hero_title', 'Khusyuk Itu Mudah', '2026-11-05 03:25:11');
INSERT INTO `site_settings` (`setting_key`, `setting_value`, `updated_at`) VALUES ('instagram_url', 'https://www.instagram.com/kajianuaj/', '2026-11-16 12:39:09');
INSERT INTO `site_settings` (`setting_key`, `setting_value`, `updated_at`) VALUES ('synopsis_text', 'Banyak orang bertanya,\nBagaimana salat bisa sampai menitikkan air mata?\nPertanyaan ini muncul karena salat sering dijalani sebagai rutinitas. Gerakannya benar, bacaannya hafal, tetapi hati terasa jauh. Tanpa disadari, seseorang bisa saja sedang salat, namun ingatannya ke mana-mana. Di situlah kekurangan cukup fatal : melupakan Allah saat sedang berdiri di hadapan-Nya.\n\nPadahal Al-Qur’an menegaskan bahwa Allah menghendaki kemudahan dan Allah tidak ingin kesulitan bagi hambaNya.\n\nTentu bila berpikir mendalam ternyata Allah memudahkan segala urusan termasuk dalam ibadah yang paling agung: SALAT.\n\nBuku ini membahas inti khusyu yang jarang dibahas. Dibuat dengan bahasa yang mudah dipahami agar meresap sampai ke hati. Buku ini hadir sebagai pengingat bahwa kemuliaan sejati ada pada kerendahan hati. Cocok untuk siapa saja yang ingin memperbaiki kualitas ibadah salatnya.', '2026-11-16 13:00:07');
INSERT INTO `site_settings` (`setting_key`, `setting_value`, `updated_at`) VALUES ('video_youtube_url', '9l0udCYaDXY', '2026-11-16 13:00:07');
INSERT INTO `site_settings` (`setting_key`, `setting_value`, `updated_at`) VALUES ('whatsapp_number', '628176671188', '2026-11-16 12:39:09');
INSERT INTO `site_settings` (`setting_key`, `setting_value`, `updated_at`) VALUES ('youtube_url', 'https://www.youtube.com/@UstArifinJayadiningrat', '2026-11-16 12:39:09');

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT 'admin',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `users` (`id`, `username`, `email`, `password_hash`, `role`, `created_at`) VALUES (1, 'admin', 'admin@khusyuk.id', '$2b$10$BbtYZsh2kkhziQnpxr5Zeuuou08HBlqig08VQMsMF/ZteU8MBYSmm', 'admin', '2026-11-05 03:32:30');

SET FOREIGN_KEY_CHECKS=1;
