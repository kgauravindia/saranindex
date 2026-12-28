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
('print', 'Print Media', 'प्रिंट मीडिया', 'Dainik Bhaskar (Chapra Bhaskar)', '27 Dec 2026', 'Saran Gets a Digital Platform – Services Information on One Click', 'सारण को मिला डिजिटल मंच, एक क्लिक पर सेवाओं की जानकारी', 'Dainik Bhaskar (Chapra Bhaskar) print coverage on 27 Dec 2026 highlighting the launch of Saran Index digital directory & information portal by OfferPlant Technologies Pvt. Ltd.', 'दैनिक भास्कर (छपरा भास्कर, 27 दिसंबर 2026) में प्रकाशित रिपोर्ट: अटल बिहारी वाजपेयी जयंती पर सारण इंडेक्स डिजिटल डायरेक्टरी एवं सूचना पोर्टल का शुभारंभ।', 'assets/img/media-dainik-bhaskar-2026.jpg', '', 1, 'ACTIVE'),
('print', 'Print Media', 'प्रिंट मीडिया', 'Daily Aaj (दैनिक आज)', '28 Dec 2026', 'Saran Index Will Become Saran\'s Digital Identity – Key District Info on One Platform', 'सारण की डिजिटल पहचान बनेगा \'सारण इंडेक्स\', एक ही प्लेटफॉर्म पर मिलेगी जिले की महत्वपूर्ण जानकारी', 'Daily Aaj print newspaper report on the public launch of Saran Index, featuring 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 3.9+ lac page views.', 'दैनिक आज में प्रकाशित समाचार: सारण जिले को डिजिटल रूप से जोड़ने के उद्देश्य से OfferPlant Technologies Pvt. Ltd. द्वारा सारण इंडेक्स का पब्लिक लॉन्च।', 'assets/img/media-daily-aaj-2026.jpg', '', 2, 'ACTIVE'),
('digital', 'Digital News', 'डिजिटल न्यूज़', 'Hulchal News 24', '25 Dec 2026', 'Saran Receives a Digital Gift – Official Launch of Saran Index on Jayanti', 'सारण को मिला डिजिटल उपहार, जयंती पर सारण इंडेक्स का आधिकारिक शुभारंभ', 'Hulchal News 24 coverage of the official launch of SaranIndex.com dedicated to Saran District\'s digital directory and local services.', 'सारण जिले की डिजिटल डायरेक्टरी एवं स्थानीय सेवाओं को समर्पित पोर्टल सारण इंडेक्स के आधिकारिक शुभारंभ पर हलचल न्यूज़ 24 की विशेष रिपोर्ट।', '', 'https://hulchalnews24.com/article/saran-ko-mila-digital-uphar-jayanti-per-saran-index-ka-adhikarik-shubharambh', 3, 'ACTIVE'),
('social', 'Social Media', 'सोशल मीडिया', 'Facebook', '25 Dec 2026', 'Saran Index Grand Launch Coverage on Facebook', 'फेसबुक पर सारण इंडेक्स ग्रैंड लॉन्च की झलकियां', 'Official Facebook post sharing moments and highlights from the Grand Launch of Saran Index.', 'सारण इंडेक्स के भव्य शुभारंभ के अवसर पर साझा की गई आधिकारिक फेसबुक पोस्ट व तस्वीरें।', '', 'https://www.facebook.com/share/p/19RtcqWP5e/', 2, 'ACTIVE'),
('launch', 'Launch Event', 'लॉन्च इवेंट', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026', 'Grand Launch of Saran Index – Saran\'s Own Digital Directory', 'सारण की अपनी डिजिटल डायरेक्टरी "सारण इंडेक्स" का भव्य शुभारंभ', 'Official launch ceremony of SaranIndex.com connecting 15,000+ verified businesses, doctors, schools, panchayats, and civic utilities across all 20 blocks of Saran District.', 'सारण जिले के सभी 20 प्रखंडों के 15,000+ सत्यापित व्यवसायों, डॉक्टरों, स्कूलों, पंचायतों और नागरिक सेवाओं को जोड़ने वाले पोर्टल SaranIndex.com का आधिकारिक शुभारंभ।', 'assets/img/grand-launch-2026.jpg', 'about', 3, 'ACTIVE'),
('print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026', 'Saran Index – Saran\'s Own Digital Directory (Launch Poster)', 'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर', 'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.', 'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।', 'assets/img/launch-poster-1.webp', 'about', 4, 'ACTIVE'),
('print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026', 'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views', 'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज', 'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.', '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।', 'assets/img/launch-poster-2.webp', 'categories', 5, 'ACTIVE'),
('print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026', 'Grand Public Launch Celebration – One District, One Digital Directory', 'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी', 'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.', 'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।', 'assets/img/launch-poster-3.webp', 'add-listing', 6, 'ACTIVE');
