-- Saran Index: In Media & Press Coverage Table

CREATE TABLE IF NOT EXISTS `in_media` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `media_type` ENUM('print','digital','social','launch') NOT NULL DEFAULT 'digital',
    `badge_en` VARCHAR(60) NOT NULL DEFAULT 'News',
    `badge_hi` VARCHAR(60) NOT NULL DEFAULT 'समाचार',
    `source_name` VARCHAR(120) NOT NULL DEFAULT '',
    `published_date` VARCHAR(60) NOT NULL DEFAULT '',
    `title_en` VARCHAR(255) NOT NULL,
    `title_hi` VARCHAR(255) NOT NULL DEFAULT '',
    `summary_en` TEXT,
    `summary_hi` TEXT,
    `image_path` VARCHAR(255) DEFAULT '',
    `external_url` VARCHAR(500) DEFAULT '',
    `sort_order` INT NOT NULL DEFAULT 0,
    `status` ENUM('ACTIVE','INACTIVE') NOT NULL DEFAULT 'ACTIVE',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `in_media` (`media_type`, `badge_en`, `badge_hi`, `source_name`, `published_date`, `title_en`, `title_hi`, `summary_en`, `summary_hi`, `image_path`, `external_url`, `sort_order`, `status`) VALUES
('digital', 'Digital News', 'डिजिटल न्यूज़', 'Hulchal News 24', '25 Dec 2026', 'Saran Receives a Digital Gift – Official Launch of Saran Index on Jayanti', 'सारण को मिला डिजिटल उपहार, जयंती पर सारण इंडेक्स का आधिकारिक शुभारंभ', 'Hulchal News 24 coverage of the official launch of SaranIndex.com dedicated to Saran District\'s digital directory and local services.', 'सारण जिले की डिजिटल डायरेक्टरी एवं स्थानीय सेवाओं को समर्पित पोर्टल सारण इंडेक्स के आधिकारिक शुभारंभ पर हलचल न्यूज़ 24 की विशेष रिपोर्ट।', '', 'https://hulchalnews24.com/article/saran-ko-mila-digital-uphar-jayanti-per-saran-index-ka-adhikarik-shubharambh', 1, 'ACTIVE'),
('social', 'Social Media', 'सोशल मीडिया', 'Facebook', '25 Dec 2026', 'Saran Index Grand Launch Coverage on Facebook', 'फेसबुक पर सारण इंडेक्स ग्रैंड लॉन्च की झलकियां', 'Official Facebook post sharing moments and highlights from the Grand Launch of Saran Index.', 'सारण इंडेक्स के भव्य शुभारंभ के अवसर पर साझा की गई आधिकारिक फेसबुक पोस्ट व तस्वीरें।', '', 'https://www.facebook.com/share/p/19RtcqWP5e/', 2, 'ACTIVE'),
('launch', 'Launch Event', 'लॉन्च इवेंट', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026', 'Grand Launch of Saran Index – Saran\'s Own Digital Directory', 'सारण की अपनी डिजिटल डायरेक्टरी "सारण इंडेक्स" का भव्य शुभारंभ', 'Official launch ceremony of SaranIndex.com connecting 15,000+ verified businesses, doctors, schools, panchayats, and civic utilities across all 20 blocks of Saran District.', 'सारण जिले के सभी 20 प्रखंडों के 15,000+ सत्यापित व्यवसायों, डॉक्टरों, स्कूलों, पंचायतों और नागरिक सेवाओं को जोड़ने वाले पोर्टल SaranIndex.com का आधिकारिक शुभारंभ।', 'assets/img/grand-launch-2026.jpg', 'about', 3, 'ACTIVE'),
('launch', 'Launch Event', 'लॉन्च इवेंट', 'Saran Index Team', '25 Dec 2026', 'Saran Index & OfferPlant Launch Team Showcase', 'सारण इंडेक्स एवं ऑफरप्लांट लॉन्च टीम की झलकियां', 'Team members presenting the Saran Index digital directory brochure and 2027 calendar initiative in Chapra, Saran.', 'छपरा में सारण इंडेक्स डिजिटल डायरेक्टरी ब्रोशर एवं 2027 कैलेंडर पहल को प्रस्तुत करती हुई टीम।', 'assets/img/hero-team-launch.jpg', 'categories', 4, 'ACTIVE');
