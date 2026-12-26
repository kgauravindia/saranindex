<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/holiday_helper.php';
require_once __DIR__ . '/bus_helper.php';

function sanitizeInput($data) {
    if ($data === null) {
        return '';
    }
    return htmlspecialchars(trim((string)$data), ENT_QUOTES, 'UTF-8');
}

function devanagariToLatin($text) {
    if (empty($text)) return '';
    $charMap = [
        // Common abbreviations & honorifics
        'डॉ.' => 'dr-', 'डॉ०' => 'dr-', 'डा.' => 'dr-', 'डा०' => 'dr-', 'पं.' => 'pt-', 'पं०' => 'pt-',
        'प्रो.' => 'prof-', 'प्रो०' => 'prof-', 'श्री' => 'shri-', 'श्रीमती' => 'shrimati-',
        'कु.' => 'ku-', 'कु०' => 'ku-', 'मु.' => 'md-', 'मो.' => 'mohd-', 'मोहम्मद' => 'mohammad-',
        'वार्ड' => 'ward-', 'सं.' => 'no-', 'सं०' => 'no-',
        'देवी' => 'devi', 'कुमारी' => 'kumari',

        // Vowels
        'अ' => 'a', 'आ' => 'aa', 'इ' => 'i', 'ई' => 'ee', 'उ' => 'u', 'ऊ' => 'oo',
        'ऋ' => 'ri', 'ए' => 'e', 'ऐ' => 'ai', 'ओ' => 'o', 'औ' => 'au',
        'अं' => 'an', 'अः' => 'ah', 'ऑ' => 'o', 'ऍ' => 'e',
        
        // Matras (Vowel signs)
        'ा' => 'a', 'ि' => 'i', 'ी' => 'ee', 'ु' => 'u', 'ू' => 'oo',
        'ृ' => 'ri', 'े' => 'e', 'ै' => 'ai', 'ो' => 'o', 'ौ' => 'au',
        'ं' => 'n', 'ँ' => 'n', 'ः' => 'h', '़' => '', '्' => '', 'ॉ' => 'o', 'ॅ' => 'e',
        
        // Consonants
        'क' => 'k', 'ख' => 'kh', 'ग' => 'g', 'घ' => 'gh', 'ङ' => 'ng',
        'च' => 'ch', 'छ' => 'chh', 'ज' => 'j', 'झ' => 'jh', 'ञ' => 'ny',
        'ट' => 't', 'ठ' => 'th', 'ड' => 'd', 'ढ' => 'dh', 'ण' => 'n',
        'त' => 't', 'थ' => 'th', 'द' => 'd', 'ध' => 'dh', 'न' => 'n',
        'प' => 'p', 'फ' => 'ph', 'ब' => 'b', 'भ' => 'bh', 'म' => 'm',
        'य' => 'y', 'र' => 'r', 'ल' => 'l', 'व' => 'v', 'ळ' => 'l',
        'श' => 'sh', 'ष' => 'sh', 'स' => 's', 'ह' => 'h',
        'क्ष' => 'ksh', 'त्र' => 'tr', 'ज्ञ' => 'gya', 'श्र' => 'shr',
        'क़' => 'q', 'ख़' => 'kh', 'ग़' => 'gh', 'ज़' => 'z', 'ड़' => 'r', 'ढ़' => 'rh', 'फ़' => 'f'
    ];

    return str_replace(array_keys($charMap), array_values($charMap), $text);
}

function slugify($text) {
    if (empty($text)) return '';
    
    // Transliterate if Hindi / Devanagari characters are present
    if (preg_match('/[\x{0900}-\x{097F}]/u', $text)) {
        $text = devanagariToLatin($text);
    }
    
    // Convert to lowercase
    $text = mb_strtolower($text, 'UTF-8');
    
    // Replace non alphanumeric characters with hyphens
    $text = preg_replace('~[^\p{L}\p{Nd}]+~u', '-', $text);
    
    // Transliterate accents if transliterator or iconv is available
    if (function_exists('transliterator_transliterate')) {
        $text = transliterator_transliterate('Any-Latin; Latin-ASCII; [\u0080-\u7fff] remove', $text);
    } else {
        $text = iconv('utf-8', 'us-ascii//TRANSLIT//IGNORE', $text);
    }
    
    // Strip any remaining unwanted characters
    $text = preg_replace('~[^a-z0-9\-_]+~i', '', (string)$text);
    $text = trim($text, '-');
    $text = preg_replace('~-+~', '-', $text);
    
    return strtolower($text);
}

function getCategoryUrl($cat_slug = '', $sub_slug = '') {
    if (empty($cat_slug)) return "categories";
    if (!empty($sub_slug)) {
        return rawurlencode($cat_slug) . "/" . rawurlencode($sub_slug);
    }
    return rawurlencode($cat_slug);
}

function getListingUrl($slug = '') {
    if (empty($slug)) return "";
    return rawurlencode($slug);
}

function getBlockUrl($slug = '') {
    if (!empty($slug)) {
        return "block/" . rawurlencode($slug);
    }
    return "blocks";
}

function getPanchayatUrl($slug = '') {
    if (!empty($slug)) {
        return "panchayat/" . rawurlencode($slug);
    }
    return "panchayats";
}

function getVillageUrl($slug = '') {
    if (!empty($slug)) {
        return "village/" . rawurlencode($slug);
    }
    return "villages";
}



function getBlocks() {
    $db = getDB();
    if (!$db) return [];
    try {
        $sql = "SELECT b.id, b.name, b.name as block_name, b.name_english, b.hindi_name, b.slug, b.pincode, b.total_panchayats,
                       c_tot.households, c_tot.pop_tot, c_tot.pop_male, c_tot.pop_female, c_tot.lit_tot, c_tot.lit_male, c_tot.lit_female, c_tot.tot_work_tot, c_tot.cd_block_code,
                       c_rur.households as households_rural, c_rur.pop_tot as pop_rural, c_rur.pop_male as pop_male_rural, c_rur.pop_female as pop_female_rural, c_rur.lit_tot as lit_rural, c_rur.tot_work_tot as tot_work_rural,
                       c_urb.households as households_urban, c_urb.pop_tot as pop_urban, c_urb.pop_male as pop_male_urban, c_urb.pop_female as pop_female_urban, c_urb.lit_tot as lit_urban, c_urb.tot_work_tot as tot_work_urban,
                       lp.title as pramukh_title, lp.hindi_title as pramukh_hindi, lp.description as pramukh_desc, lp.slug as pramukh_slug, lp.mobile as pramukh_mobile, lp.whatsapp as pramukh_whatsapp,
                       lup.title as up_pramukh_title, lup.hindi_title as up_pramukh_hindi, lup.description as up_pramukh_desc, lup.slug as up_pramukh_slug, lup.mobile as up_pramukh_mobile, lup.whatsapp as up_pramukh_whatsapp
                FROM blocks b
                LEFT JOIN census c_tot ON (c_tot.level = 'CD BLOCK' AND c_tot.tru_type = 'Total' AND (
                    LOWER(c_tot.name) = LOWER(b.name) 
                    OR LOWER(c_tot.name) = LOWER(b.name_english)
                    OR SOUNDEX(c_tot.name) = SOUNDEX(b.name)
                    OR LOWER(b.name) LIKE CONCAT('%', LOWER(c_tot.name), '%')
                    OR LOWER(c_tot.name) LIKE CONCAT('%', LOWER(b.name), '%')
                ))
                LEFT JOIN census c_rur ON (c_rur.level = 'CD BLOCK' AND c_rur.tru_type = 'Rural' AND (
                    LOWER(c_rur.name) = LOWER(b.name) 
                    OR LOWER(c_rur.name) = LOWER(b.name_english)
                    OR SOUNDEX(c_rur.name) = SOUNDEX(b.name)
                    OR LOWER(b.name) LIKE CONCAT('%', LOWER(c_rur.name), '%')
                    OR LOWER(c_rur.name) LIKE CONCAT('%', LOWER(b.name), '%')
                ))
                LEFT JOIN census c_urb ON (c_urb.level = 'CD BLOCK' AND c_urb.tru_type = 'Urban' AND (
                    LOWER(c_urb.name) = LOWER(b.name) 
                    OR LOWER(c_urb.name) = LOWER(b.name_english)
                    OR SOUNDEX(c_urb.name) = SOUNDEX(b.name)
                    OR LOWER(b.name) LIKE CONCAT('%', LOWER(c_urb.name), '%')
                    OR LOWER(c_urb.name) LIKE CONCAT('%', LOWER(b.name), '%')
                ))
                LEFT JOIN listings lp ON (lp.subcategory_id = 265 AND lp.block_id = b.id AND lp.status = 'ACTIVE')
                LEFT JOIN listings lup ON (lup.subcategory_id = 266 AND lup.block_id = b.id AND lup.status = 'ACTIVE')
                ORDER BY b.name ASC";
        $stmt = $db->query($sql);
        $results = $stmt->fetchAll();
        if ($results) return $results;
        // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
        error_log("getBlocks census query failed: " . $e->getMessage());
    }

    // Fallback: Query blocks table directly without census join if census table is missing or fails
    try {
        $stmt = $db->query("SELECT b.*, b.name as block_name,
                                   lp.title as pramukh_title, lp.hindi_title as pramukh_hindi, lp.description as pramukh_desc,
                                   lup.title as up_pramukh_title, lup.hindi_title as up_pramukh_hindi, lup.description as up_pramukh_desc
                            FROM blocks b
                            LEFT JOIN listings lp ON (lp.subcategory_id = 265 AND lp.block_id = b.id AND lp.status = 'ACTIVE')
                            LEFT JOIN listings lup ON (lup.subcategory_id = 266 AND lup.block_id = b.id AND lup.status = 'ACTIVE')
                            ORDER BY b.name ASC");
        return $stmt->fetchAll();
        // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
        error_log("getBlocks fallback failed: " . $e->getMessage());
    }
    return [];
}

function getAllBlocks() {
    return getBlocks();
}

function getBlockBySlug($slug) {
    $db = getDB();
    if (!$db || empty($slug)) return null;

    $cleanSlug = str_replace('-', ' ', strtolower($slug));

    try {
        $sql = "SELECT b.id, b.name, b.name as block_name, b.name_english, b.hindi_name, b.slug, b.pincode, b.total_panchayats,
                       c_tot.households, c_tot.pop_tot, c_tot.pop_male, c_tot.pop_female, c_tot.lit_tot, c_tot.lit_male, c_tot.lit_female, c_tot.tot_work_tot, c_tot.cd_block_code,
                       c_rur.households as households_rural, c_rur.pop_tot as pop_rural, c_rur.pop_male as pop_male_rural, c_rur.pop_female as pop_female_rural, c_rur.lit_tot as lit_rural, c_rur.tot_work_tot as tot_work_rural,
                       c_urb.households as households_urban, c_urb.pop_tot as pop_urban, c_urb.pop_male as pop_male_urban, c_urb.pop_female as pop_female_urban, c_urb.lit_tot as lit_urban, c_urb.tot_work_tot as tot_work_urban
                FROM blocks b
                LEFT JOIN census c_tot ON (c_tot.level = 'CD BLOCK' AND c_tot.tru_type = 'Total' AND (
                    LOWER(c_tot.name) = LOWER(b.name) 
                    OR LOWER(c_tot.name) = LOWER(b.name_english)
                    OR SOUNDEX(c_tot.name) = SOUNDEX(b.name)
                    OR LOWER(b.name) LIKE CONCAT('%', LOWER(c_tot.name), '%')
                    OR LOWER(c_tot.name) LIKE CONCAT('%', LOWER(b.name), '%')
                ))
                LEFT JOIN census c_rur ON (c_rur.level = 'CD BLOCK' AND c_rur.tru_type = 'Rural' AND (
                    LOWER(c_rur.name) = LOWER(b.name) 
                    OR LOWER(c_rur.name) = LOWER(b.name_english)
                    OR SOUNDEX(c_rur.name) = SOUNDEX(b.name)
                    OR LOWER(b.name) LIKE CONCAT('%', LOWER(c_rur.name), '%')
                    OR LOWER(c_rur.name) LIKE CONCAT('%', LOWER(b.name), '%')
                ))
                LEFT JOIN census c_urb ON (c_urb.level = 'CD BLOCK' AND c_urb.tru_type = 'Urban' AND (
                    LOWER(c_urb.name) = LOWER(b.name) 
                    OR LOWER(c_urb.name) = LOWER(b.name_english)
                    OR SOUNDEX(c_urb.name) = SOUNDEX(b.name)
                    OR LOWER(b.name) LIKE CONCAT('%', LOWER(c_urb.name), '%')
                    OR LOWER(c_urb.name) LIKE CONCAT('%', LOWER(b.name), '%')
                ))
                WHERE (b.slug = :s1 OR LOWER(b.name) = :cs1 OR LOWER(b.name_english) = :cs2 OR LOWER(REPLACE(b.name, ' ', '-')) = :s2 OR LOWER(REPLACE(b.name_english, ' ', '-')) = :s3) LIMIT 1";
        $stmt = $db->prepare($sql);
        $stmt->execute([
            's1'  => $slug,
            'cs1' => $cleanSlug,
            'cs2' => $cleanSlug,
            's2'  => $slug,
            's3'  => $slug
        ]);
        $res = $stmt->fetch();
        if ($res) return $res;
        // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
        error_log("getBlockBySlug census query failed: " . $e->getMessage());
    }

    // Fallback: Query blocks table directly
    try {
        $stmt = $db->prepare("SELECT *, name as block_name FROM blocks WHERE (slug = :s1 OR LOWER(name) = :cs1 OR LOWER(name_english) = :cs2 OR LOWER(REPLACE(name, ' ', '-')) = :s2 OR LOWER(REPLACE(name_english, ' ', '-')) = :s3) LIMIT 1");
        $stmt->execute([
            's1'  => $slug,
            'cs1' => $cleanSlug,
            'cs2' => $cleanSlug,
            's2'  => $slug,
            's3'  => $slug
        ]);
        return $stmt->fetch();
        // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {}
    return null;
}

function getCategories() {
    $db = getDB();
    if ($db) {
        try {
            $stmt = $db->query("SELECT * FROM categories WHERE status='ACTIVE' ORDER BY name ASC");
            $results = $stmt->fetchAll();
            if ($results) return $results;
            // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {}
    }
    return [];
}

function getSubcategoriesByCategoryId($category_id) {
    $db = getDB();
    if ($db) {
        try {
            $stmt = $db->prepare("SELECT * FROM subcategories WHERE category_id = :cat_id ORDER BY CASE WHEN type = 'PROFESSIONAL' THEN 1 ELSE 2 END ASC, name ASC");
            $stmt->execute(['cat_id' => $category_id]);
            return $stmt->fetchAll();
            // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {}
    }
    return [];
}

function getProfessionalSubcategories() {
    $db = getDB();
    if ($db) {
        try {
            $stmt = $db->query("SELECT s.*, c.name as category_name FROM subcategories s LEFT JOIN categories c ON s.category_id = c.id WHERE s.type = 'PROFESSIONAL' ORDER BY s.name ASC");
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
            // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
            error_log("getProfessionalSubcategories error: " . $e->getMessage());
        }
    }
    return [];
}

function getAllSubcategories() {
    $db = getDB();
    if ($db) {
        try {
            $stmt = $db->query("SELECT s.*, c.name as category_name, c.slug as category_slug, COUNT(l.id) as listing_count 
                                FROM subcategories s 
                                LEFT JOIN categories c ON s.category_id = c.id 
                                LEFT JOIN listings l ON s.id = l.subcategory_id 
                                GROUP BY s.id 
                                ORDER BY c.name ASC, CASE WHEN s.type = 'PROFESSIONAL' THEN 1 ELSE 2 END ASC, s.name ASC");
            return $stmt->fetchAll();
            // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {}
    }
    return [];
}

function getSubcategoriesByCategorySlug($category_slug = '') {
    $db = getDB();
    if ($db) {
        try {
            if (!empty($category_slug)) {
                $stmt = $db->prepare("SELECT s.*, c.slug as category_slug, c.name as category_name FROM subcategories s JOIN categories c ON s.category_id = c.id WHERE c.slug = :cat_slug ORDER BY s.name ASC");
                $stmt->execute(['cat_slug' => $category_slug]);
            } else {
                $stmt = $db->query("SELECT s.*, c.slug as category_slug, c.name as category_name FROM subcategories s JOIN categories c ON s.category_id = c.id ORDER BY c.name ASC, s.name ASC");
            }
            return $stmt->fetchAll();
            // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {}
    }
    return [];
}

function getSubcategoryBySlug($slug, $onlyWithData = true) {
    $db = getDB();
    if ($db && !empty($slug)) {
        try {
            $sql = "SELECT s.*, c.slug as category_slug, c.name as category_name, c.hindi_name as category_hindi_name
                    FROM subcategories s
                    JOIN categories c ON s.category_id = c.id
                    WHERE s.slug = :slug";
            if ($onlyWithData) {
                $sql .= " AND EXISTS (SELECT 1 FROM listings l WHERE l.subcategory_id = s.id AND l.status = 'ACTIVE')";
            }
            $sql .= " LIMIT 1";
            $stmt = $db->prepare($sql);
            $stmt->execute(['slug' => $slug]);
            return $stmt->fetch();
            // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {}
    }
    return null;
}

function getRailwayStations($zone = 'ALL') {
    $db = getDB();
    if ($db) {
        try {
            $sql = "SELECT * FROM railway_stations WHERE status = 'ACTIVE'";
            if ($zone === 'ECR' || $zone === 'NER') {
                $sql .= " AND zone = :zone";
            }
            $sql .= " ORDER BY sort_order ASC, id ASC";
            $stmt = $db->prepare($sql);
            if ($zone === 'ECR' || $zone === 'NER') {
                $stmt->execute(['zone' => $zone]);
            } else {
                $stmt->execute();
            }
            return $stmt->fetchAll();
            // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {}
    }
    return [];
}

function getCprTrains() {
    return getStationTrains('CPR');
}

function getStationTrains($stationCode = 'CI') {
    $db = getDB();
    if ($db && !empty($stationCode)) {
        try {
            $stmt = $db->prepare("
                SELECT t.train_no, t.train_name, t.origin_station, t.dest_station, t.train_type, t.classes, t.run_days,
                       tt.station_code, tt.arr_time, tt.dep_time, tt.sort_order
                FROM train_time_table tt
                JOIN trains t ON t.train_no = tt.train_no
                WHERE tt.station_code = :code AND t.status = 'ACTIVE' AND tt.status = 'ACTIVE'
                ORDER BY tt.sort_order ASC, tt.id ASC
            ");
            $stmt->execute(['code' => strtoupper(trim($stationCode))]);
            return $stmt->fetchAll();
            // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {}
    }
    return [];
}

function getAllTrains() {
    $db = getDB();
    if ($db) {
        try {
            $stmt = $db->query("
                SELECT t.*,
                       GROUP_CONCAT(DISTINCT tt.station_code ORDER BY tt.station_code ASC SEPARATOR ', ') AS saran_stations
                FROM trains t
                LEFT JOIN train_time_table tt ON t.train_no = tt.train_no AND tt.status = 'ACTIVE'
                WHERE t.status = 'ACTIVE'
                GROUP BY t.id
                ORDER BY t.train_no ASC
            ");
            return $stmt->fetchAll();
            // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {}
    }
    return [];
}

function getTrainUrl($train) {
    $no = trim($train['train_no'] ?? '');
    $raw = trim(($train['train_name'] ?? '') . ' ' . ($train['origin_station'] ?? '') . ' ' . ($train['dest_station'] ?? ''));
    $slug = preg_replace('/[^a-zA-Z0-9()]+/', '-', $raw);
    $slug = trim($slug, '-');
    return 'train-' . rawurlencode($no) . ($slug ? '-' . $slug : '');
}

function getTrainByNo($trainNo) {
    $db = getDB();
    if ($db && !empty($trainNo)) {
        try {
            $stmt = $db->prepare("SELECT * FROM trains WHERE train_no = :no AND status = 'ACTIVE' LIMIT 1");
            $stmt->execute(['no' => trim($trainNo)]);
            return $stmt->fetch();
            // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {}
    }
    return null;
}

function getTrainScheduleByNo($trainNo) {
    $db = getDB();
    if ($db && !empty($trainNo)) {
        try {
            $stmt = $db->prepare("
                SELECT tt.*, COALESCE(rs.name, tt.station_code) AS station_name,
                       COALESCE(rs.name_hi, tt.station_code) AS station_name_hi,
                       rs.zone, rs.division, rs.division_hi, rs.block_name, rs.block_name_hi
                FROM train_time_table tt
                LEFT JOIN railway_stations rs ON rs.code = tt.station_code
                WHERE tt.train_no = :no AND tt.status = 'ACTIVE'
                ORDER BY
                    CASE WHEN tt.arr_time = 'SRC' THEN 0 WHEN tt.dep_time = 'DSTN' THEN 2 ELSE 1 END ASC,
                    CASE WHEN tt.arr_time = 'SRC' THEN tt.dep_time ELSE tt.arr_time END ASC,
                    tt.dep_time ASC,
                    tt.id ASC
            ");
            $stmt->execute(['no' => trim($trainNo)]);
            return $stmt->fetchAll();
            // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {}
    }
    return [];
}

function getAllTrainTimeTable() {
    $db = getDB();
    if ($db) {
        try {
            $stmt = $db->query("
                SELECT t.train_no, t.train_name, t.origin_station, t.dest_station, t.train_type, t.zone, t.classes, t.run_days,
                       tt.station_code, tt.arr_time, tt.dep_time, tt.platform, tt.sort_order,
                       COALESCE(rs.name, tt.station_code) AS station_name,
                       COALESCE(rs.name_hi, tt.station_code) AS station_name_hi
                FROM train_time_table tt
                JOIN trains t ON t.train_no = tt.train_no
                LEFT JOIN railway_stations rs ON rs.code = tt.station_code
                WHERE t.status = 'ACTIVE' AND tt.status = 'ACTIVE'
                ORDER BY tt.station_code ASC, tt.sort_order ASC, tt.id ASC
            ");
            return $stmt->fetchAll();
            // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {}
    }
    return [];
}

function searchRailwayStations($q, $limit = 6) {
    $db = getDB();
    $q = trim((string)$q);
    if (!$db || $q === '') return [];
    try {
        $like = '%' . $q . '%';
        $stmt = $db->prepare("
            SELECT id, name, name_hi, code, zone, division, division_hi, line_name, line_name_hi, block_name, block_name_hi, station_type, station_type_hi
            FROM railway_stations
            WHERE status = 'ACTIVE'
              AND (name LIKE :q1 OR name_hi LIKE :q2 OR code LIKE :q3 OR block_name LIKE :q4 OR line_name LIKE :q5)
            ORDER BY CASE WHEN UPPER(code) = UPPER(:exact) THEN 0 ELSE 1 END, sort_order ASC, id ASC
            LIMIT " . (int)$limit
        );
        $stmt->execute([
            ':q1' => $like, ':q2' => $like, ':q3' => $like, ':q4' => $like, ':q5' => $like,
            ':exact' => $q
        ]);
        return $stmt->fetchAll();
        // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {}
    return [];
}

function searchTrains($q, $limit = 12) {
    $db = getDB();
    $q = trim((string)$q);
    if (!$db || $q === '') return [];
    try {
        $like = '%' . $q . '%';
        $stmt = $db->prepare("
            SELECT t.*, GROUP_CONCAT(DISTINCT tt.station_code ORDER BY tt.station_code SEPARATOR ', ') AS saran_stations
            FROM trains t
            LEFT JOIN train_time_table tt ON tt.train_no = t.train_no AND tt.status = 'ACTIVE'
            WHERE t.status = 'ACTIVE'
              AND (t.train_no LIKE :q1 OR t.train_name LIKE :q2 OR t.origin_station LIKE :q3 OR t.dest_station LIKE :q4)
            GROUP BY t.id
            ORDER BY CASE WHEN t.train_no = :exact THEN 0 ELSE 1 END, t.train_no ASC
            LIMIT " . (int)$limit
        );
        $stmt->execute([
            ':q1' => $like, ':q2' => $like, ':q3' => $like, ':q4' => $like,
            ':exact' => $q
        ]);
        return $stmt->fetchAll();
        // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {}
    return [];
}

function getRailwayStationSlug($station) {
    $name = is_array($station) ? ($station['name'] ?? '') : (string)$station;
    $slug = trim(preg_replace('/[^a-zA-Z0-9]+/', '-', trim($name)), '-');
    return $slug !== '' ? $slug : (is_array($station) ? ($station['code'] ?? '') : '');
}

function getRailwayStationUrl($station) {
    return 'railway-stations/' . rawurlencode(getRailwayStationSlug($station));
}

function getRailwayStationBySlugOrCode($slugOrCode) {
    $q = trim((string)$slugOrCode);
    if ($q === '') return null;
    $stations = getRailwayStations('ALL');
    $qLower = strtolower($q);
    $qNorm = strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/', '-', $q), '-'));
    foreach ($stations as $st) {
        if (strtolower($st['code']) === $qLower) return $st;
        if (strtolower($st['name']) === $qLower) return $st;
        if (strtolower(getRailwayStationSlug($st)) === $qNorm) return $st;
    }
    return null;
}

function getTrainsByStationCode($code) {
    $db = getDB();
    $code = strtoupper(trim((string)$code));
    if (!$db || $code === '') return [];
    try {
        $stmt = $db->prepare("
            SELECT t.train_no, t.train_name, t.origin_station, t.dest_station, t.start_time, t.dstn_time,
                   t.train_type, t.zone, t.classes, t.run_days,
                   tt.station_code, tt.arr_time, tt.dep_time, tt.platform, tt.sort_order
            FROM train_time_table tt
            JOIN trains t ON t.train_no = tt.train_no
            WHERE tt.station_code = :code AND tt.status = 'ACTIVE' AND t.status = 'ACTIVE'
            ORDER BY CASE WHEN tt.arr_time = 'SRC' THEN tt.dep_time ELSE tt.arr_time END ASC, tt.id ASC
        ");
        $stmt->execute([':code' => $code]);
        return $stmt->fetchAll();
        // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {}
    return [];
}

function getDataSources($status = 'ACTIVE') {
    $db = getDB();
    if ($db) {
        try {
            $sql = "SELECT * FROM sources";
            if ($status) {
                $sql .= " WHERE status = :st";
            }
            $sql .= " ORDER BY sort_order ASC, id ASC";
            $stmt = $db->prepare($sql);
            if ($status) {
                $stmt->execute(['st' => $status]);
            } else {
                $stmt->execute();
            }
            return $stmt->fetchAll();
            // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
            error_log("getDataSources error: " . $e->getMessage());
        }
    }
    return [];
}

function getSourceById($id) {
    $db = getDB();
    if ($db && !empty($id)) {
        try {
            $stmt = $db->prepare("SELECT * FROM sources WHERE id = :id LIMIT 1");
            $stmt->execute(['id' => $id]);
            return $stmt->fetch();
            // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {}
    }
    return null;
}

function getSourceByName($name) {
    $db = getDB();
    if ($db && !empty($name)) {
        try {
            $clean = trim(preg_replace('#^https?://#i', '', trim($name)), '/');
            $like = '%' . $clean . '%';
            $stmt = $db->prepare("SELECT * FROM sources WHERE title LIKE :n1 OR domain LIKE :n2 OR url LIKE :n3 OR authority_badge LIKE :n4 LIMIT 1");
            $stmt->execute(['n1' => $like, 'n2' => $like, 'n3' => $like, 'n4' => $like]);
            return $stmt->fetch();
            // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {}
    }
    return null;
}

function getPanchayats($block_id = null) {
    $db = getDB();
    if ($db) {
        try {
            $sql = "SELECT p.*, 
                    COALESCE(b.name_english, b.name) as block_name, b.hindi_name as block_hindi, b.slug as block_slug,
                    lum.id as up_mukhiya_id, lum.title as up_mukhiya_title, lum.hindi_title as up_mukhiya_hindi, lum.mobile as up_mukhiya_mobile, lum.description as up_mukhiya_desc, lum.slug as up_mukhiya_slug,
                    lus.id as up_sarpanch_id, lus.title as up_sarpanch_title, lus.hindi_title as up_sarpanch_hindi, lus.mobile as up_sarpanch_mobile, lus.description as up_sarpanch_desc, lus.slug as up_sarpanch_slug
                FROM panchayats p 
                JOIN blocks b ON p.block_id = b.id
                LEFT JOIN listings lum ON (lum.panchayat_id = p.id AND lum.subcategory_id = 269 AND lum.status = 'ACTIVE')
                LEFT JOIN listings lus ON (lus.panchayat_id = p.id AND lus.subcategory_id = 270 AND lus.status = 'ACTIVE')";
            if ($block_id) {
                $sql .= " WHERE p.block_id = :bid";
            }
            $sql .= " ORDER BY b.id ASC, p.panchayat_name ASC";
            $stmt = $db->prepare($sql);
            if ($block_id) {
                $stmt->execute(['bid' => $block_id]);
            } else {
                $stmt->execute();
            }
            return $stmt->fetchAll();
            // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {}
    }
    return [];
}



function getListings($search = '', $category_slug = '', $block_slug = '', $limit = 20, $offset = 0, $subcategory_slug = '') {
    $db = getDB();
    if ($db) {
        try {
            $sql = "SELECT l.*, c.name as category_name, sc.name as subcategory_name, sc.hindi_name as subcategory_hindi_name, b.name as block_name, u.username_handle as owner_handle, u.full_name as owner_full_name 
                    FROM listings l 
                    LEFT JOIN categories c ON l.category_id = c.id 
                    LEFT JOIN subcategories sc ON l.subcategory_id = sc.id
                    LEFT JOIN blocks b ON l.block_id = b.id 
                    LEFT JOIN panchayats p ON l.panchayat_id = p.id
                    LEFT JOIN users u ON l.user_id = u.id
                    WHERE l.status='ACTIVE'";
            $params = [];

            if (!empty($search)) {
                $search = trim($search);
                $trans_map = [
                    'sinh' => 'singh', 'singh' => 'sinh',
                    'pndit' => 'pandit', 'pandit' => 'pndit',
                    'devee' => 'devi', 'devi' => 'devee',
                    'tivaree' => 'tiwari', 'tiwari' => 'tivaree',
                    'kumaree' => 'kumari', 'kumari' => 'kumaree',
                    'mohn' => 'mohan', 'mohan' => 'mohn',
                    'ranee' => 'rani', 'rani' => 'ranee'
                ];
                
                $search_lower = strtolower($search);
                $search_variants = [$search];
                foreach ($trans_map as $from => $to) {
                    if (strpos($search_lower, $from) !== false) {
                        $search_variants[] = str_replace($from, $to, $search_lower);
                    }
                }
                $search_variants = array_unique($search_variants);
                
                $fields = [
                    'l.title', 'l.hindi_title', 'l.contact_person', 'l.description', 
                    'l.services', 'l.products', 'l.address', 'l.mobile',
                    'c.name', 'c.hindi_name', 'sc.name', 'sc.hindi_name', 
                    'b.name', 'b.hindi_name', 'b.name_english', 
                    'p.panchayat_name', 'p.hindi_name', 'p.village', 'p.village_hindi',
                    'u.username_handle', 'u.full_name'
                ];
                
                $phrase_or = [];
                foreach ($search_variants as $v_idx => $variant) {
                    foreach ($fields as $f_idx => $field) {
                        $param_key = "v_{$v_idx}_{$f_idx}";
                        $phrase_or[] = "$field LIKE :$param_key";
                        $params[$param_key] = '%' . $variant . '%';
                    }
                }
                
                $words = array_filter(explode(' ', preg_replace('/\s+/', ' ', $search)));
                if (count($words) > 1) {
                    $token_and_group = [];
                    foreach ($words as $w_idx => $word) {
                        if (mb_strlen($word) < 2) continue;
                        $w_lower = strtolower($word);
                        $word_variants = [$word];
                        if (isset($trans_map[$w_lower])) {
                            $word_variants[] = $trans_map[$w_lower];
                        }
                        
                        $token_word_or = [];
                        foreach ($word_variants as $wv_idx => $w_var) {
                            foreach ($fields as $f_idx => $field) {
                                $param_key = "w_{$w_idx}_{$wv_idx}_{$f_idx}";
                                $token_word_or[] = "$field LIKE :$param_key";
                                $params[$param_key] = '%' . $w_var . '%';
                            }
                        }
                        if (!empty($token_word_or)) {
                            $token_and_group[] = '(' . implode(' OR ', $token_word_or) . ')';
                        }
                    }
                    
                    if (!empty($token_and_group)) {
                        $sql .= " AND ((" . implode(' OR ', $phrase_or) . ") OR (" . implode(' AND ', $token_and_group) . "))";
                    } else {
                        $sql .= " AND (" . implode(' OR ', $phrase_or) . ")";
                    }
                } else {
                    $sql .= " AND (" . implode(' OR ', $phrase_or) . ")";
                }
            }

            if (!empty($category_slug)) {
                $sql .= " AND c.slug = :cat_slug";
                $params['cat_slug'] = $category_slug;
            }
            if (!empty($subcategory_slug)) {
                $sql .= " AND sc.slug = :sub_slug";
                $params['sub_slug'] = $subcategory_slug;
            }
            if (!empty($block_slug)) {
                $sql .= " AND b.slug = :blk_slug";
                $params['blk_slug'] = $block_slug;
            }

            $sql .= " ORDER BY (CASE WHEN l.plan_type = 'PLATINUM' THEN 1 WHEN l.plan_type = 'GOLD' THEN 2 ELSE 3 END) ASC, l.is_featured DESC, l.is_verified DESC, l.star_rating DESC LIMIT $limit OFFSET $offset";

            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            $results = $stmt->fetchAll();
            if ($results) return $results;
            // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
            error_log("getListings error: " . $e->getMessage());
        }
    }
    return [];
}

function getRecentListings($limit = 6) {
    $db = getDB();
    if ($db) {
        try {
            $sql = "SELECT l.*, c.name as category_name, sc.name as subcategory_name, sc.hindi_name as subcategory_hindi_name, b.name as block_name, u.username_handle as owner_handle, u.full_name as owner_full_name 
                    FROM listings l 
                    LEFT JOIN categories c ON l.category_id = c.id 
                    LEFT JOIN subcategories sc ON l.subcategory_id = sc.id
                    LEFT JOIN blocks b ON l.block_id = b.id 
                    LEFT JOIN users u ON l.user_id = u.id
                    WHERE l.status='ACTIVE'
                    ORDER BY l.id DESC LIMIT " . intval($limit);
            $stmt = $db->query($sql);
            return $stmt->fetchAll() ?: [];
            // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
            error_log("getRecentListings error: " . $e->getMessage());
        }
    }
    return [];
}


function getListingBySlug($slug) {
    if (empty($slug)) return null;
    $db = getDB();
    if ($db) {
        try {
            $cleanSlug = trim($slug, '/');
            if (strpos($cleanSlug, 'listing/') === 0) {
                $cleanSlug = substr($cleanSlug, 8);
            }
            $cleanSlug = preg_replace('~\.html?$~i', '', $cleanSlug);

            $sql = "SELECT l.*, c.name as category_name, c.slug as category_slug, c.hindi_name as category_hindi_name, b.name as block_name, b.slug as block_slug, u.full_name as owner_name, u.name as owner_short_name, u.username_handle as owner_handle, u.profile_image as owner_image, u.designation as owner_designation, u.profile_visibility as owner_visibility 
                    FROM listings l 
                    LEFT JOIN categories c ON l.category_id = c.id 
                    LEFT JOIN blocks b ON l.block_id = b.id 
                    LEFT JOIN users u ON l.user_id = u.id 
                    WHERE l.slug = :slug LIMIT 1";
            
            $stmt = $db->prepare($sql);
            $stmt->execute(['slug' => $cleanSlug]);
            $res = $stmt->fetch();
            if ($res) return $res;

            // Fallback: If not matched, try URL-decoded / slugified match or numeric ID
            $decodedSlug = urldecode($cleanSlug);
            if ($decodedSlug !== $cleanSlug) {
                $stmt->execute(['slug' => $decodedSlug]);
                $res = $stmt->fetch();
                if ($res) return $res;
            }

            if (is_numeric($cleanSlug)) {
                $stmtId = $db->prepare(str_replace('WHERE l.slug = :slug', 'WHERE l.id = :id', $sql));
                $stmtId->execute(['id' => intval($cleanSlug)]);
                $resId = $stmtId->fetch();
                if ($resId) return $resId;
            }
            // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
            error_log("getListingBySlug error: " . $e->getMessage());
        }
    }
    return null;
}

function incrementViewCount($listing_id) {
    $db = getDB();
    if ($db && $listing_id) {
        try {
            $stmt = $db->prepare("UPDATE listings SET view_count = view_count + 1 WHERE id = :id");
            $stmt->execute(['id' => $listing_id]);

            // Track in daily_impressions
            $stmtImp = $db->prepare("INSERT INTO daily_impressions (date, listing_views, total_impressions) 
                                     VALUES (CURDATE(), 1, 1) 
                                     ON DUPLICATE KEY UPDATE listing_views = listing_views + 1, total_impressions = total_impressions + 1");
            $stmtImp->execute();
            // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {}
    }
}

function incrementUserProfileViews($user_id) {
    ensureUsersTable();
    $db = getDB();
    if ($db && $user_id) {
        try {
            $stmt = $db->prepare("UPDATE users SET counter = COALESCE(counter, 0) + 1 WHERE id = :id");
            $stmt->execute(['id' => intval($user_id)]);

            // Track in daily_impressions
            $stmtImp = $db->prepare("INSERT INTO daily_impressions (date, profile_views, total_impressions) 
                                     VALUES (CURDATE(), 1, 1) 
                                     ON DUPLICATE KEY UPDATE profile_views = profile_views + 1, total_impressions = total_impressions + 1");
            $stmtImp->execute();
            // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
            error_log("incrementUserProfileViews error: " . $e->getMessage());
        }
    }
}



function renderStarRating($rating) {
    $rating = floatval($rating);
    $full = floor($rating);
    $half = ($rating - $full) >= 0.5 ? 1 : 0;
    $empty = 5 - $full - $half;
    
    $html = '<span class="text-warning me-1">';
    for ($i = 0; $i < $full; $i++) {
        $html .= '<i class="bi bi-star-fill me-1"></i>';
    }
    if ($half) {
        $html .= '<i class="bi bi-star-half me-1"></i>';
    }
    for ($i = 0; $i < $empty; $i++) {
        $html .= '<i class="bi bi-star me-1"></i>';
    }
    $html .= '</span> <span class="fw-bold small">' . number_format($rating, 1) . '</span>';
    return $html;
}

function renderListingCard($item, $options = []) {
    $lang = $options['lang'] ?? 'en';
    $isHindi = ($lang === 'hi');
    $pincode = $options['pincode'] ?? '';
    
    // Title
    $title = $isHindi ? (!empty($item['hindi_title']) ? $item['hindi_title'] : $item['title']) : $item['title'];
    $subTitle = $isHindi ? ((!empty($item['hindi_title']) && $item['hindi_title'] !== $item['title']) ? $item['title'] : '') : '';
    
    // Category & Subcategory
    $catName = $isHindi ? (!empty($item['category_hindi_name']) ? $item['category_hindi_name'] : ($item['category_name'] ?? '')) : ($item['category_name'] ?? '');
    $subcatName = $isHindi ? (!empty($item['subcategory_hindi_name']) ? $item['subcategory_hindi_name'] : ($item['subcategory_name'] ?? '')) : ($item['subcategory_name'] ?? '');
    
    // URL
    $listingUrl = getListingUrl($item['slug']);
    
    // Location
    $location = formatListingLocation($item, $lang);
    if (!empty($pincode)) {
        $location .= ' (PIN: ' . sanitizeInput($pincode) . ')';
    }
    
    // Description
    $desc = !empty($item['description']) ? sanitizeInput($item['description']) : '';
    
    // Badges
    $planBadgeHtml = '';
    if (isset($item['plan_type']) && $item['plan_type'] === 'PLATINUM') {
        $planBadgeHtml = '<span class="badge bg-warning-subtle text-dark border border-warning-subtle fw-bold px-2.5 py-1 rounded-pill small"><i class="bi bi-crown-fill text-warning me-1"></i> ' . ($isHindi ? 'वीआईपी प्लैटिनम' : 'VIP Platinum') . '</span>';
    } elseif (isset($item['plan_type']) && $item['plan_type'] === 'GOLD') {
        $planBadgeHtml = '<span class="badge bg-primary-subtle text-primary border border-primary-subtle fw-bold px-2.5 py-1 rounded-pill small"><i class="bi bi-patch-check-fill me-1"></i> ' . ($isHindi ? 'गोल्ड बिजनेस' : 'Gold Business') . '</span>';
    } elseif (isset($item['is_verified']) && $item['is_verified'] === 'YES') {
        $planBadgeHtml = '<span class="badge bg-success-subtle text-success border border-success-subtle fw-semibold px-2.5 py-1 rounded-pill small"><i class="bi bi-patch-check-fill me-1"></i> ' . ($isHindi ? 'सत्यापित' : 'Verified') . '</span>';
    }
    
    // Buttons
    $canSeeMobile = isMobileNumberVisibleToVisitor($item);
    $callBtnHtml = '';
    $whatsappBtnHtml = '';
    
    if ($canSeeMobile && !empty($item['mobile'])) {
        $callBtnHtml = '<a href="tel:' . sanitizeInput($item['mobile']) . '" class="btn-call"><i class="bi bi-telephone-fill"></i> ' . ($isHindi ? 'कॉल करें' : 'Call') . '</a>';
        if (!empty($item['whatsapp'])) {
            $whatsappBtnHtml = '<a href="https://wa.me/91' . sanitizeInput($item['whatsapp']) . '" target="_blank" class="btn-whatsapp"><i class="bi bi-whatsapp"></i> ' . ($isHindi ? 'व्हाट्सएप' : 'WhatsApp') . '</a>';
        }
    } elseif (!empty($item['mobile'])) {
        $redirectParam = urlencode('listing/' . $item['slug']);
        $loginUrl = ($isHindi ? '../login.php' : 'login.php') . '?redirect=' . $redirectParam;
        $callBtnHtml = '<a href="' . $loginUrl . '" class="btn-call-masked" title="' . ($isHindi ? 'पूरा नंबर देखने के लिए लॉग इन करें' : 'Log in to view phone number') . '"><i class="bi bi-lock-fill text-warning"></i> ' . sanitizeInput(maskPhoneNumber($item['mobile'])) . '</a>';
    }
    
    $starHtml = renderStarRating($item['star_rating'] ?? 5);

    ob_start();
    ?>
    <div class="listing-card p-3 p-md-3.5 h-100">
        <div>
            <!-- Top Badges -->
            <div class="d-flex align-items-center justify-content-between mb-2 flex-wrap gap-2">
                <div class="d-flex align-items-center gap-1.5 flex-wrap">
                    <?php if (!empty($catName)): ?>
                        <span class="badge bg-primary-subtle text-primary fw-semibold px-2.5 py-1 rounded-pill small">
                            <?php echo sanitizeInput($catName); ?>
                        </span>
                    <?php endif; ?>
                    <?php if (!empty($subcatName)): ?>
                        <span class="badge bg-secondary-subtle text-secondary fw-medium px-2 py-1 rounded-pill small">
                            <?php echo sanitizeInput($subcatName); ?>
                        </span>
                    <?php endif; ?>
                </div>
                <div>
                    <?php echo $planBadgeHtml; ?>
                </div>
            </div>

            <!-- Title -->
            <h3 class="listing-title font-heading fs-5">
                <a href="<?php echo $listingUrl; ?>">
                    <?php echo sanitizeInput($title); ?>
                </a>
            </h3>
            <?php if (!empty($subTitle)): ?>
                <div class="text-muted small fw-medium mb-1"><?php echo sanitizeInput($subTitle); ?></div>
            <?php endif; ?>

            <!-- Location -->
            <div class="listing-location">
                <i class="bi bi-geo-alt-fill text-danger flex-shrink-0"></i>
                <span class="text-truncate"><?php echo sanitizeInput($location); ?></span>
            </div>

            <!-- Description -->
            <?php if (!empty($desc)): ?>
                <p class="small text-secondary mb-3 text-truncate-2" style="line-height: 1.5;">
                    <?php echo $desc; ?>
                </p>
            <?php endif; ?>
        </div>

        <!-- Footer / Action Buttons -->
        <div class="border-top pt-3 d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div class="d-flex align-items-center">
                <?php echo $starHtml; ?>
            </div>
            <div class="listing-actions-group d-flex align-items-center gap-2 flex-wrap">
                <?php echo $whatsappBtnHtml; ?>
                <?php echo $callBtnHtml; ?>
            </div>
        </div>
    </div>
    <?php
    return ob_get_clean();
}

function getReviewsByListingId($listing_id) {
    $db = getDB();
    if ($db) {
        try {
            $stmt = $db->prepare("SELECT * FROM reviews WHERE listing_id = :lid AND status = 'APPROVED' ORDER BY created_at DESC");
            $stmt->execute(['lid' => $listing_id]);
            return $stmt->fetchAll();
            // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {}
    }
    return [];
}

function ensureReviewsTable() {
    $db = getDB();
    if (!$db) return;
    try {
        $cols = $db->query("SHOW COLUMNS FROM `reviews`")->fetchAll(PDO::FETCH_COLUMN);
        if (!in_array('user_id', $cols)) {
            $db->exec("ALTER TABLE `reviews` ADD COLUMN `user_id` INT DEFAULT NULL");
        }
        backfillReviewsUserId();
        // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {}
}

function backfillReviewsUserId() {
    $db = getDB();
    if (!$db) return;
    try {
        $db->exec("UPDATE reviews r JOIN users u ON (r.reviewer_mobile IS NOT NULL AND r.reviewer_mobile != '' AND r.reviewer_mobile = u.mobile) SET r.user_id = u.id WHERE r.user_id IS NULL");
        $db->exec("UPDATE reviews r JOIN users u ON (r.reviewer_name IS NOT NULL AND r.reviewer_name != '' AND (LOWER(r.reviewer_name) = LOWER(u.full_name) OR LOWER(r.reviewer_name) = LOWER(u.name))) SET r.user_id = u.id WHERE r.user_id IS NULL");
        // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {}
}

function hasUserReviewedListing($userId, $listingId, $userMobile = '', $userName = '') {
    ensureReviewsTable();
    $db = getDB();
    if (!$db || empty($listingId)) return null;

    try {
        $stmt = $db->prepare("SELECT * FROM reviews WHERE listing_id = :lid AND ((user_id IS NOT NULL AND user_id = :uid) OR (reviewer_mobile IS NOT NULL AND reviewer_mobile = :mob AND reviewer_mobile != '') OR (reviewer_name = :rname AND reviewer_name != '')) ORDER BY id DESC LIMIT 1");
        $stmt->execute([
            'lid' => intval($listingId),
            'uid' => !empty($userId) ? intval($userId) : -1,
            'mob' => !empty($userMobile) ? $userMobile : 'NO_MOB_MATCH',
            'rname' => !empty($userName) ? $userName : 'NO_NAME_MATCH'
        ]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
        // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
        error_log("hasUserReviewedListing error: " . $e->getMessage());
        return null;
    }
}

function addReview($listing_id, $reviewer_name, $rating, $comment, $user_id = null, $user_mobile = null) {
    ensureReviewsTable();
    $db = getDB();
    if ($db) {
        // Auto-lookup user_id if null
        if (empty($user_id)) {
            if (session_status() === PHP_SESSION_NONE) session_start();
            if (!empty($_SESSION['user_id'])) {
                $user_id = intval($_SESSION['user_id']);
            } elseif (!empty($user_mobile)) {
                $uStmt = $db->prepare("SELECT id FROM users WHERE mobile = :mob LIMIT 1");
                $uStmt->execute(['mob' => $user_mobile]);
                $user_id = $uStmt->fetchColumn() ?: null;
            } elseif (!empty($reviewer_name)) {
                $uStmt = $db->prepare("SELECT id FROM users WHERE full_name = :rname LIMIT 1");
                $uStmt->execute(['rname' => $reviewer_name]);
                $user_id = $uStmt->fetchColumn() ?: null;
            }
        }

        try {
            $stmt = $db->prepare("INSERT INTO reviews (listing_id, user_id, reviewer_name, reviewer_mobile, rating, comment, status) VALUES (:lid, :uid, :rname, :rmob, :rating, :comment, 'APPROVED')");
            return $stmt->execute([
                'lid' => intval($listing_id),
                'uid' => !empty($user_id) ? intval($user_id) : null,
                'rname' => $reviewer_name,
                'rmob' => $user_mobile,
                'rating' => intval($rating),
                'comment' => $comment
            ]);
            // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
            error_log("addReview error: " . $e->getMessage());
        }
    }
    return false;
}

// --- CLAIM BUSINESS HELPER FUNCTIONS ---

function ensureAppTables() {
    static $executed = false;
    if ($executed) return;
    $executed = true;

    $db = getDB();
    if (!$db) return;

    try {
        // Ensure listings table user_id column
        try {
            $col = $db->query("SHOW COLUMNS FROM `listings` LIKE 'user_id'")->fetch();
            if (!$col) {
                $db->exec("ALTER TABLE `listings` ADD COLUMN `user_id` INT DEFAULT NULL AFTER `id`, ADD KEY `idx_listing_user_id` (`user_id`);");
            }
        } catch (Exception $ex) {}

        // Ensure claims table exists
        $db->exec("CREATE TABLE IF NOT EXISTS `claims` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `listing_id` INT NOT NULL,
            `user_id` INT DEFAULT NULL,
            `claimant_name` VARCHAR(100) NOT NULL,
            `claimant_mobile` VARCHAR(20) NOT NULL,
            `role_title` VARCHAR(100) DEFAULT 'Owner / Manager',
            `verification_proof` TEXT,
            `status` ENUM('PENDING','APPROVED','REJECTED') DEFAULT 'PENDING',
            `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
            KEY `idx_claim_listing_id` (`listing_id`),
            KEY `idx_claim_user_id` (`user_id`),
            KEY `idx_claim_status` (`status`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

        // Ensure payments table exists
        $db->exec("CREATE TABLE IF NOT EXISTS `payments` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `user_id` INT DEFAULT NULL,
            `listing_id` INT DEFAULT NULL,
            `plan_type` ENUM('GOLD','PLATINUM') NOT NULL,
            `amount` DECIMAL(10,2) NOT NULL,
            `payment_gateway` VARCHAR(50) DEFAULT 'RAZORPAY',
            `transaction_id` VARCHAR(100) NOT NULL,
            `payment_id` VARCHAR(100) DEFAULT NULL,
            `payment_status` ENUM('PENDING','SUCCESS','FAILED') DEFAULT 'PENDING',
            `payment_response` TEXT DEFAULT NULL,
            `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
            `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            UNIQUE KEY `idx_txn_id` (`transaction_id`),
            KEY `idx_pay_user_id` (`user_id`),
            KEY `idx_pay_listing_id` (`listing_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

        // Ensure search_logs table exists
        $db->exec("CREATE TABLE IF NOT EXISTS `search_logs` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `query` VARCHAR(255) NOT NULL,
            `normalized_query` VARCHAR(255) NOT NULL,
            `category_slug` VARCHAR(100) DEFAULT NULL,
            `block_slug` VARCHAR(100) DEFAULT NULL,
            `source` VARCHAR(50) DEFAULT 'web',
            `results_count` INT DEFAULT 0,
            `ip_address` VARCHAR(45) DEFAULT NULL,
            `user_agent` VARCHAR(255) DEFAULT NULL,
            `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
            KEY `idx_search_created_at` (`created_at`),
            KEY `idx_search_normalized` (`normalized_query`),
            KEY `idx_search_source` (`source`),
            KEY `idx_search_results_count` (`results_count`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

        // Ensure panchayats representative columns exist
        try {
            $checkMukhiya = $db->query("SHOW COLUMNS FROM `panchayats` LIKE 'mukhiya_name'")->fetch();
            if (!$checkMukhiya) {
                $db->exec("ALTER TABLE `panchayats` 
                           ADD COLUMN `mukhiya_name` VARCHAR(255) NULL DEFAULT NULL,
                           ADD COLUMN `mukhiya_father_husband` VARCHAR(255) NULL DEFAULT NULL,
                           ADD COLUMN `mukhiya_gender` VARCHAR(50) NULL DEFAULT NULL,
                           ADD COLUMN `mukhiya_age` VARCHAR(50) NULL DEFAULT NULL,
                           ADD COLUMN `mukhiya_category` VARCHAR(100) NULL DEFAULT NULL,
                           ADD COLUMN `mukhiya_reservation` VARCHAR(100) NULL DEFAULT NULL,
                           ADD COLUMN `mukhiya_address` TEXT NULL DEFAULT NULL,
                           ADD COLUMN `mukhiya_mobile` VARCHAR(50) NULL DEFAULT NULL,
                           ADD COLUMN `sarpanch_name` VARCHAR(255) NULL DEFAULT NULL,
                           ADD COLUMN `sarpanch_father_husband` VARCHAR(255) NULL DEFAULT NULL,
                           ADD COLUMN `sarpanch_gender` VARCHAR(50) NULL DEFAULT NULL,
                           ADD COLUMN `sarpanch_age` VARCHAR(50) NULL DEFAULT NULL,
                           ADD COLUMN `sarpanch_category` VARCHAR(100) NULL DEFAULT NULL,
                           ADD COLUMN `sarpanch_reservation` VARCHAR(100) NULL DEFAULT NULL,
                           ADD COLUMN `sarpanch_address` TEXT NULL DEFAULT NULL,
                           ADD COLUMN `sarpanch_mobile` VARCHAR(50) NULL DEFAULT NULL;");
            }
            $checkSamiti = $db->query("SHOW COLUMNS FROM `panchayats` LIKE 'samiti_member_name'")->fetch();
            if (!$checkSamiti) {
                $db->exec("ALTER TABLE `panchayats` 
                           ADD COLUMN `samiti_member_name` VARCHAR(150) NULL DEFAULT NULL,
                           ADD COLUMN `samiti_member_mobile` VARCHAR(50) NULL DEFAULT NULL,
                           ADD COLUMN `jila_parishad_name` VARCHAR(150) NULL DEFAULT NULL,
                           ADD COLUMN `jila_parishad_mobile` VARCHAR(50) NULL DEFAULT NULL;");
            }
        } catch (Exception $ex) {}

    } catch (Exception $e) {
        error_log("ensureAppTables error: " . $e->getMessage());
    }
}

function ensureClaimsTable() {
    ensureAppTables();
}

function submitBusinessClaim($listingId, $userId, $name, $mobile, $role, $proof) {
    ensureClaimsTable();
    $db = getDB();
    if (!$db) return false;

    $listingId = intval($listingId);
    if ($listingId <= 0) return false;

    try {
        // Fetch listing details to compare mobile number
        $lStmt = $db->prepare("SELECT id, mobile, user_id FROM listings WHERE id = :id LIMIT 1");
        $lStmt->execute(['id' => $listingId]);
        $listing = $lStmt->fetch(PDO::FETCH_ASSOC);
        if (!$listing) return false;

        $cleanClaimant = preg_replace('/[^0-9]/', '', (string)$mobile);
        $cleanListing = preg_replace('/[^0-9]/', '', (string)($listing['mobile'] ?? ''));

        $m10Claimant = (strlen($cleanClaimant) >= 10) ? substr($cleanClaimant, -10) : $cleanClaimant;
        $m10Listing = (strlen($cleanListing) >= 10) ? substr($cleanListing, -10) : $cleanListing;

        // Auto-approve if claimant mobile matches listing mobile number
        $autoApprove = (!empty($m10Claimant) && !empty($m10Listing) && $m10Claimant === $m10Listing);
        $claimStatus = $autoApprove ? 'APPROVED' : 'PENDING';

        // Check if an existing claim exists for this listing & user/mobile
        $chk = $db->prepare("SELECT id FROM claims WHERE listing_id = :lid AND ((user_id IS NOT NULL AND user_id = :uid) OR claimant_mobile = :mob) LIMIT 1");
        $chk->execute([
            'lid' => $listingId,
            'uid' => !empty($userId) ? intval($userId) : -1,
            'mob' => $mobile
        ]);
        $existingClaimId = $chk->fetchColumn();

        if ($existingClaimId) {
            $stmt = $db->prepare("UPDATE claims SET claimant_name = :cname, claimant_mobile = :cmob, role_title = :role, verification_proof = :proof, status = :st WHERE id = :id");
            $res = $stmt->execute([
                'cname' => sanitizeInput($name),
                'cmob' => sanitizeInput($mobile),
                'role' => sanitizeInput($role),
                'proof' => sanitizeInput($proof),
                'st' => $claimStatus,
                'id' => $existingClaimId
            ]);
        } else {
            $stmt = $db->prepare("INSERT INTO claims (listing_id, user_id, claimant_name, claimant_mobile, role_title, verification_proof, status) VALUES (:lid, :uid, :cname, :cmob, :role, :proof, :st)");
            $res = $stmt->execute([
                'lid' => $listingId,
                'uid' => !empty($userId) ? intval($userId) : null,
                'cname' => sanitizeInput($name),
                'cmob' => sanitizeInput($mobile),
                'role' => sanitizeInput($role),
                'proof' => sanitizeInput($proof),
                'st' => $claimStatus
            ]);
        }

        if ($res && ($autoApprove || $claimStatus === 'APPROVED') && !empty($userId)) {
            $db->prepare("UPDATE listings SET user_id = :uid, is_verified = 'YES' WHERE id = :lid AND (user_id IS NULL OR user_id = 0 OR user_id = :uid2)")
               ->execute(['uid' => intval($userId), 'lid' => $listingId, 'uid2' => intval($userId)]);
        }

        return $res;
        // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
        error_log("submitBusinessClaim error: " . $e->getMessage());
        return false;
    }
}

function hasUserClaimedListing($listingId, $userId = null, $mobile = null) {
    ensureClaimsTable();
    $db = getDB();
    if (!$db) return null;
    try {
        $stmt = $db->prepare("SELECT * FROM claims WHERE listing_id = :lid AND ((user_id IS NOT NULL AND user_id = :uid) OR (claimant_mobile IS NOT NULL AND claimant_mobile = :mob AND claimant_mobile != '')) ORDER BY id DESC LIMIT 1");
        $stmt->execute([
            'lid' => intval($listingId),
            'uid' => !empty($userId) ? intval($userId) : -1,
            'mob' => !empty($mobile) ? $mobile : 'NO_MOB_MATCH'
        ]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
        // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
        return null;
    }
}

function isListingClaimed($listingId) {
    ensureClaimsTable();
    $db = getDB();
    if (!$db) return false;
    try {
        $stmtL = $db->prepare("SELECT user_id FROM listings WHERE id = :lid LIMIT 1");
        $stmtL->execute(['lid' => intval($listingId)]);
        $uid = intval($stmtL->fetchColumn() ?: 0);
        if ($uid > 0) return true;

        $stmtC = $db->prepare("SELECT COUNT(*) FROM claims WHERE listing_id = :lid AND status IN ('APPROVED', 'PENDING')");
        $stmtC->execute(['lid' => intval($listingId)]);
        return intval($stmtC->fetchColumn() ?: 0) > 0;
        // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
        return false;
    }
}

function getClaimsList($status = '') {
    ensureClaimsTable();
    $db = getDB();
    if (!$db) return [];
    try {
        $sql = "SELECT c.*, l.title as listing_title, l.slug as listing_slug, l.mobile as listing_mobile, cat.name as category_name FROM claims c LEFT JOIN listings l ON c.listing_id = l.id LEFT JOIN categories cat ON l.category_id = cat.id";
        if (!empty($status)) {
            $sql .= " WHERE c.status = :status";
        }
        $sql .= " ORDER BY c.id DESC";
        $stmt = $db->prepare($sql);
        if (!empty($status)) {
            $stmt->execute(['status' => $status]);
        } else {
            $stmt->execute();
        }
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
        // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
        return [];
    }
}

function approveClaim($claimId) {
    ensureClaimsTable();
    $db = getDB();
    if (!$db) return false;
    try {
        $stmt = $db->prepare("SELECT * FROM claims WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => intval($claimId)]);
        $claim = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$claim) return false;

        $db->beginTransaction();
        $stmtApp = $db->prepare("UPDATE claims SET status = 'APPROVED' WHERE id = :id");
        $stmtApp->execute(['id' => intval($claimId)]);

        $userIdToAssign = !empty($claim['user_id']) ? intval($claim['user_id']) : null;
        if (empty($userIdToAssign) && !empty($claim['claimant_mobile'])) {
            $userByMob = getUserByMobile($claim['claimant_mobile']);
            if ($userByMob && !empty($userByMob['id'])) {
                $userIdToAssign = intval($userByMob['id']);
                $db->prepare("UPDATE claims SET user_id = :uid WHERE id = :cid")->execute(['uid' => $userIdToAssign, 'cid' => intval($claimId)]);
            }
        }

        if (!empty($userIdToAssign)) {
            $stmtL = $db->prepare("UPDATE listings SET user_id = :uid, is_verified = 'YES' WHERE id = :lid");
            $stmtL->execute(['uid' => $userIdToAssign, 'lid' => $claim['listing_id']]);
        } else {
            $stmtL = $db->prepare("UPDATE listings SET is_verified = 'YES' WHERE id = :lid");
            $stmtL->execute(['lid' => $claim['listing_id']]);
        }
        $db->commit();
        return true;
        // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
        if ($db->inTransaction()) $db->rollBack();
        error_log("approveClaim error: " . $e->getMessage());
        return false;
    }
}

function rejectClaim($claimId) {
    ensureClaimsTable();
    $db = getDB();
    if (!$db) return false;
    try {
        $stmt = $db->prepare("UPDATE claims SET status = 'REJECTED' WHERE id = :id");
        return $stmt->execute(['id' => intval($claimId)]);
        // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
        return false;
    }
}

function updateReview($reviewId, $rating, $comment) {
    ensureReviewsTable();
    $db = getDB();
    if (!$db || empty($reviewId)) return false;

    try {
        $stmt = $db->prepare("UPDATE reviews SET rating = :rating, comment = :comment WHERE id = :id");
        return $stmt->execute([
            'rating' => intval($rating),
            'comment' => sanitizeInput($comment),
            'id' => intval($reviewId)
        ]);
        // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
        error_log("updateReview error: " . $e->getMessage());
        return false;
    }
}

// --- ADMIN HELPER FUNCTIONS ---

function ensureAdminsTableExists() {
    $db = getDB();
    if (!$db) return false;
    try {
        $db->exec("CREATE TABLE IF NOT EXISTS `admins` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `username` VARCHAR(50) NOT NULL UNIQUE,
            `password_hash` VARCHAR(255) NOT NULL,
            `full_name` VARCHAR(100) NOT NULL,
            `email` VARCHAR(100),
            `mobile` VARCHAR(20) DEFAULT NULL,
            `role` VARCHAR(50) DEFAULT 'SUPER_ADMIN',
            `scope_type` VARCHAR(20) DEFAULT 'DISTRICT',
            `state` VARCHAR(100) DEFAULT 'Bihar',
            `district` VARCHAR(100) DEFAULT 'Saran',
            `block_id` INT DEFAULT NULL,
            `designation` VARCHAR(150) DEFAULT NULL,
            `address` TEXT DEFAULT NULL,
            `about` TEXT DEFAULT NULL,
            `last_login` DATETIME NULL,
            `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        // Safely alter role column to VARCHAR(50) and add missing columns
        try {
            $db->exec("ALTER TABLE `admins` MODIFY COLUMN `role` VARCHAR(50) DEFAULT 'SUPER_ADMIN'");
        } catch (PDOException $ex) {}

        $existingCols = [];
        $colStmt = $db->query("SHOW COLUMNS FROM `admins`");
        if ($colStmt) {
            while ($c = $colStmt->fetch(PDO::FETCH_ASSOC)) {
                $existingCols[] = $c['Field'];
            }
        }

        $neededCols = [
            'mobile' => "VARCHAR(20) DEFAULT NULL",
            'scope_type' => "VARCHAR(20) DEFAULT 'DISTRICT'",
            'state' => "VARCHAR(100) DEFAULT 'Bihar'",
            'district' => "VARCHAR(100) DEFAULT 'Saran'",
            'block_id' => "INT DEFAULT NULL",
            'designation' => "VARCHAR(150) DEFAULT NULL",
            'address' => "TEXT DEFAULT NULL",
            'about' => "TEXT DEFAULT NULL",
            'reset_token' => "VARCHAR(255) DEFAULT NULL",
            'reset_expiry' => "DATETIME DEFAULT NULL"
        ];

        foreach ($neededCols as $col => $typeDef) {
            if (!in_array($col, $existingCols)) {
                try {
                    $db->exec("ALTER TABLE `admins` ADD COLUMN `{$col}` {$typeDef}");
                } catch (PDOException $ex) {}
            }
        }

        // Check if initial admin exists
        $stmt = $db->query("SELECT COUNT(*) FROM `admins`");
        if ($stmt->fetchColumn() == 0) {
            $passHash = password_hash('admin123', PASSWORD_DEFAULT);
            $stmt = $db->prepare("INSERT INTO `admins` (username, password_hash, full_name, email, role, scope_type, designation, about) VALUES ('admin', :hash, 'SaranIndex Administrator', 'admin@saranindex.com', 'SUPER_ADMIN', 'DISTRICT', 'Super Administrator', 'Chief system administrator for Saran District Directory.')");
            $stmt->execute(['hash' => $passHash]);
        }
        return true;
        // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
        error_log("Error creating admins table: " . $e->getMessage());
        return false;
    }
}

function verifyAdminLogin($username, $password) {
    ensureAdminsTableExists();
    $db = getDB();
    if ($db) {
        try {
            $stmt = $db->prepare("SELECT * FROM admins WHERE username = :u LIMIT 1");
            $stmt->execute(['u' => $username]);
            $admin = $stmt->fetch();
            if ($admin && password_verify($password, $admin['password_hash'])) {
                // Update last_login
                $up = $db->prepare("UPDATE admins SET last_login = NOW() WHERE id = :id");
                $up->execute(['id' => $admin['id']]);
                return $admin;
            }
            // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {}
    }
    return false;
}

function getAdminStats() {
    $db = getDB();
    $stats = [
        'total_listings' => 0,
        'active_listings' => 0,
        'pending_listings' => 0,
        'rejected_listings' => 0,
        'verified_listings' => 0,
        'featured_listings' => 0,
        'platinum_listings' => 0,
        'gold_listings' => 0,
        'total_users' => 0,
        'total_categories' => 0,
        'total_subcategories' => 0,
        'total_blocks' => 0,
        'total_panchayats' => 0,
        'total_halkas' => 0,
        'total_reviews' => 0,
        'pending_claims' => 0,
        'total_payments' => 0,
        'successful_payments' => 0,
        'total_revenue' => 0,
        'total_listing_views' => 0,
        'total_profile_views' => 0,
        'total_views' => 0,
        'block_breakdown' => [],
        'category_breakdown' => []
    ];

    if ($db) {
        try {
            $stats['total_listings'] = (int)$db->query("SELECT COUNT(*) FROM listings")->fetchColumn();
            $stats['active_listings'] = (int)$db->query("SELECT COUNT(*) FROM listings WHERE status = 'ACTIVE'")->fetchColumn();
            $stats['pending_listings'] = (int)$db->query("SELECT COUNT(*) FROM listings WHERE status = 'PENDING'")->fetchColumn();
            $stats['rejected_listings'] = (int)$db->query("SELECT COUNT(*) FROM listings WHERE status = 'REJECTED'")->fetchColumn();
            $stats['verified_listings'] = (int)$db->query("SELECT COUNT(*) FROM listings WHERE is_verified = 'YES'")->fetchColumn();
            $stats['featured_listings'] = (int)$db->query("SELECT COUNT(*) FROM listings WHERE is_featured = 'YES'")->fetchColumn();
            $stats['total_listing_views'] = (int)$db->query("SELECT COALESCE(SUM(view_count), 0) FROM listings")->fetchColumn();
            // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {}

        try {
            $stats['platinum_listings'] = (int)$db->query("SELECT COUNT(*) FROM listings WHERE plan_type = 'PLATINUM'")->fetchColumn();
            $stats['gold_listings'] = (int)$db->query("SELECT COUNT(*) FROM listings WHERE plan_type = 'GOLD'")->fetchColumn();
            // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {}

        try {
            $stats['total_categories'] = (int)$db->query("SELECT COUNT(*) FROM categories")->fetchColumn();
            // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {}

        try {
            $stats['total_subcategories'] = (int)$db->query("SELECT COUNT(*) FROM subcategories")->fetchColumn();
            // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {}

        try {
            $stats['total_blocks'] = (int)$db->query("SELECT COUNT(*) FROM blocks")->fetchColumn();
            // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {}

        try {
            $stats['total_panchayats'] = (int)$db->query("SELECT COUNT(*) FROM panchayats")->fetchColumn();
            // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {}

        try {
            $stats['total_halkas'] = (int)$db->query("SELECT COUNT(*) FROM halka")->fetchColumn();
            // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {}

        try {
            $stats['total_users'] = (int)$db->query("SELECT COUNT(*) FROM users")->fetchColumn();
            $stats['total_profile_views'] = (int)$db->query("SELECT COALESCE(SUM(counter), 0) FROM users")->fetchColumn();
            $stats['total_views'] = $stats['total_listing_views'] + $stats['total_profile_views'];
            // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {}

        try {
            $stats['total_reviews'] = (int)$db->query("SELECT COUNT(*) FROM reviews")->fetchColumn();
            // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {}

        try {
            $stats['pending_claims'] = (int)$db->query("SELECT COUNT(*) FROM claims WHERE status = 'PENDING'")->fetchColumn();
            // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {}

        try {
            $stats['successful_payments'] = (int)$db->query("SELECT COUNT(*) FROM payments WHERE payment_status = 'SUCCESS'")->fetchColumn();
            $stats['total_revenue'] = (float)$db->query("SELECT SUM(amount) FROM payments WHERE payment_status = 'SUCCESS'")->fetchColumn();
            // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {}

        try {
            $stmtB = $db->query("SELECT b.name as block_name, b.slug, COUNT(l.id) as listing_count 
                                 FROM blocks b 
                                 LEFT JOIN listings l ON b.id = l.block_id 
                                 GROUP BY b.id 
                                 ORDER BY listing_count DESC");
            $stats['block_breakdown'] = $stmtB->fetchAll(PDO::FETCH_ASSOC);
            // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {}

        try {
            $stmtC = $db->query("SELECT c.name as category_name, c.icon, c.slug, COUNT(l.id) as listing_count 
                                 FROM categories c 
                                 LEFT JOIN listings l ON c.id = l.category_id 
                                 GROUP BY c.id 
                                 ORDER BY listing_count DESC");
            $stats['category_breakdown'] = $stmtC->fetchAll(PDO::FETCH_ASSOC);
            // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {}
    }

    return $stats;
}

function logSearchQuery($query, $resultsCount = 0, $source = 'web', $blockSlug = '', $categorySlug = '') {
    $cleanQuery = trim((string)$query);
    if (mb_strlen($cleanQuery, 'UTF-8') < 1) {
        return false;
    }

    $db = getDB();
    if (!$db) return false;

    ensureAppTables();

    try {
        $normalized = mb_strtolower($cleanQuery, 'UTF-8');
        $normalized = preg_replace('/\s+/', ' ', $normalized);

        $ip = $_SERVER['REMOTE_ADDR'] ?? null;
        if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $parts = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);
            $ip = trim($parts[0]);
        }
        $ip = substr((string)$ip, 0, 45);

        $ua = substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255);
        $blockSlug = !empty($blockSlug) ? substr(trim($blockSlug), 0, 100) : null;
        $categorySlug = !empty($categorySlug) ? substr(trim($categorySlug), 0, 100) : null;
        $source = !empty($source) ? substr(trim($source), 0, 50) : 'web';
        $resultsCount = max(0, intval($resultsCount));

        $stmt = $db->prepare("INSERT INTO search_logs 
            (query, normalized_query, category_slug, block_slug, source, results_count, ip_address, user_agent, created_at) 
            VALUES (:q, :nq, :cat, :blk, :src, :cnt, :ip, :ua, NOW())");

        $stmt->execute([
            ':q' => mb_substr($cleanQuery, 0, 255, 'UTF-8'),
            ':nq' => mb_substr($normalized, 0, 255, 'UTF-8'),
            ':cat' => $categorySlug,
            ':blk' => $blockSlug,
            ':src' => $source,
            ':cnt' => $resultsCount,
            ':ip' => $ip,
            ':ua' => $ua
        ]);
        return true;
    } catch (Exception $e) {
        error_log("logSearchQuery error: " . $e->getMessage());
        return false;
    }
}

function seedSampleSearchLogsIfEmpty() {
    $db = getDB();
    if (!$db) return;
    ensureAppTables();

    try {
        $check = $db->query("SELECT COUNT(*) FROM search_logs")->fetchColumn();
        if ($check > 0) return;

        // Sample realistic searches for Saran / Chapra district
        $sampleQueries = [
            ['query' => 'Sadar Hospital Chapra', 'results' => 12, 'cat' => 'health-wellness', 'blk' => 'chapra'],
            ['query' => 'Dr. Manoj Kumar Clinic', 'results' => 4, 'cat' => 'health-wellness', 'blk' => 'chapra'],
            ['query' => 'Ayushman Hospital', 'results' => 18, 'cat' => 'health-wellness', 'blk' => 'chapra'],
            ['query' => 'Advocate District Court', 'results' => 25, 'cat' => 'legal-advocates', 'blk' => 'chapra'],
            ['query' => 'Sonpur Hariharnath Mandir', 'results' => 8, 'cat' => 'culture-heritage', 'blk' => 'sonpur'],
            ['query' => 'SBI Bank Branch', 'results' => 14, 'cat' => 'banking-finance', 'blk' => 'chapra'],
            ['query' => 'ICICI Bank Marhaura', 'results' => 6, 'cat' => 'banking-finance', 'blk' => 'marhaura'],
            ['query' => 'CBSE School Sonpur', 'results' => 9, 'cat' => 'education-schools', 'blk' => 'sonpur'],
            ['query' => 'Marriage Hall Garkha', 'results' => 11, 'cat' => 'events-weddings', 'blk' => 'garkha'],
            ['query' => 'Electrician & AC Repair', 'results' => 15, 'cat' => 'home-services', 'blk' => 'chapra'],
            ['query' => 'Dr. A. K. Verma Orthopedic', 'results' => 5, 'cat' => 'health-wellness', 'blk' => 'chapra'],
            ['query' => 'Jewellery Shop Dahiyawan', 'results' => 7, 'cat' => 'shopping-retail', 'blk' => 'chapra'],
            ['query' => 'Restaurant & Sweets', 'results' => 22, 'cat' => 'food-restaurants', 'blk' => 'chapra'],
            ['query' => 'Car Rental & Taxi Service', 'results' => 10, 'cat' => 'travel-transport', 'blk' => 'chapra'],
            ['query' => 'Petrol Pump NH 19', 'results' => 8, 'cat' => 'automotive-fuel', 'blk' => 'dighwara'],
            ['query' => 'Coaching Institute for IIT JEE', 'results' => 14, 'cat' => 'education-schools', 'blk' => 'chapra'],
            ['query' => 'Digital X-Ray & MRI Center', 'results' => 8, 'cat' => 'health-wellness', 'blk' => 'chapra'],
            ['query' => 'Gym and Fitness Center', 'results' => 6, 'cat' => 'health-wellness', 'blk' => 'chapra'],
            ['query' => 'Computer Training Center', 'results' => 9, 'cat' => 'education-schools', 'blk' => 'ekma'],
            ['query' => 'Building Contractor & Architect', 'results' => 7, 'cat' => 'real-estate-construction', 'blk' => 'chapra'],
            ['query' => 'Pet Clinic & Veterinary Doctor', 'results' => 0, 'cat' => 'pets-animals', 'blk' => 'chapra'],
            ['query' => 'Passport Photo & Visa Consultant', 'results' => 0, 'cat' => 'professional-services', 'blk' => 'chapra'],
            ['query' => 'Organic Vegetable Delivery', 'results' => 0, 'cat' => 'food-restaurants', 'blk' => 'taraiya'],
            ['query' => 'Audi Car Service Center', 'results' => 0, 'cat' => 'automotive-fuel', 'blk' => 'chapra'],
            ['query' => 'Solar Panel Installation Service', 'results' => 0, 'cat' => 'home-services', 'blk' => 'marhaura']
        ];

        $sources = ['web', 'web', 'hindi_web', 'suggest_api', 'web', 'suggest_api', 'hindi_web', 'claim_search'];
        
        $insertStmt = $db->prepare("INSERT INTO search_logs 
            (query, normalized_query, category_slug, block_slug, source, results_count, ip_address, user_agent, created_at) 
            VALUES (:q, :nq, :cat, :blk, :src, :cnt, :ip, :ua, :dt)");

        $now = new DateTime();
        for ($i = 29; $i >= 0; $i--) {
            $dayDate = clone $now;
            $dayDate->modify("-{$i} days");
            
            // Random number of searches per day (25 to 80 searches)
            $dayVolume = rand(30, 85) + ($i < 5 ? 20 : 0);
            for ($k = 0; $k < $dayVolume; $k++) {
                $item = $sampleQueries[array_rand($sampleQueries)];
                $source = $sources[array_rand($sources)];
                $hour = rand(7, 23);
                $minute = rand(0, 59);
                $second = rand(0, 59);
                $logTime = clone $dayDate;
                $logTime->setTime($hour, $minute, $second);
                
                $normalized = mb_strtolower($item['query'], 'UTF-8');
                $ip = '103.211.' . rand(10, 250) . '.' . rand(1, 254);
                
                $insertStmt->execute([
                    ':q' => $item['query'],
                    ':nq' => $normalized,
                    ':cat' => $item['cat'],
                    ':blk' => $item['blk'],
                    ':src' => $source,
                    ':cnt' => $item['results'],
                    ':ip' => $ip,
                    ':ua' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) SaranIndex/2.0',
                    ':dt' => $logTime->format('Y-m-d H:i:s')
                ]);
            }
        }
    } catch (Exception $e) {
        error_log("seedSampleSearchLogsIfEmpty error: " . $e->getMessage());
    }
}

function getDailyAnalyticsData($days = 30) {
    $db = getDB();
    $days = max(7, min(90, intval($days)));
    
    ensureAppTables();
    seedSampleSearchLogsIfEmpty();
    
    $timeline = [];
    $startDate = new DateTime();
    $startDate->modify('-' . ($days - 1) . ' days');
    $endDate = new DateTime();
    
    $curr = clone $startDate;
    while ($curr <= $endDate) {
        $dateStr = $curr->format('Y-m-d');
        $labelStr = $curr->format('d M');
        $timeline[$dateStr] = [
            'date' => $dateStr,
            'label' => $labelStr,
            'day_name' => $curr->format('D'),
            'listings' => 0,
            'verified_listings' => 0,
            'users' => 0,
            'impressions' => 0,
            'searches' => 0,
            'unique_searches' => 0,
            'zero_result_searches' => 0,
            'revenue' => 0,
            'reviews' => 0
        ];
        $curr->modify('+1 day');
    }
    
    $windowStart = $startDate->format('Y-m-d 00:00:00');
    $windowStartDateOnly = $startDate->format('Y-m-d');
    
    if ($db) {
        // Daily Impressions
        try {
            $stmt = $db->prepare("SELECT `date` as log_date, total_impressions, listing_views, profile_views 
                                  FROM daily_impressions 
                                  WHERE `date` >= :start_date 
                                  ORDER BY `date` ASC");
            $stmt->execute([':start_date' => $windowStartDateOnly]);
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $d = $row['log_date'];
                if (isset($timeline[$d])) {
                    $timeline[$d]['impressions'] = (int)$row['total_impressions'];
                }
            }
            // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {}

        // Daily Searches
        try {
            $stmt = $db->prepare("SELECT DATE(created_at) as log_date, 
                                         COUNT(*) as cnt,
                                         COUNT(DISTINCT normalized_query) as unique_cnt,
                                         SUM(CASE WHEN results_count = 0 THEN 1 ELSE 0 END) as zero_cnt
                                  FROM search_logs 
                                  WHERE created_at >= :start_date 
                                  GROUP BY DATE(created_at)");
            $stmt->execute([':start_date' => $windowStart]);
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $d = $row['log_date'];
                if (isset($timeline[$d])) {
                    $timeline[$d]['searches'] = (int)$row['cnt'];
                    $timeline[$d]['unique_searches'] = (int)$row['unique_cnt'];
                    $timeline[$d]['zero_result_searches'] = (int)$row['zero_cnt'];
                }
            }
            // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {}

        // Daily Listings
        try {
            $stmt = $db->prepare("SELECT DATE(created_at) as log_date, 
                                         COUNT(*) as cnt,
                                         SUM(CASE WHEN is_verified = 'YES' THEN 1 ELSE 0 END) as verified_cnt
                                  FROM listings 
                                  WHERE created_at >= :start_date 
                                  GROUP BY DATE(created_at)");
            $stmt->execute([':start_date' => $windowStart]);
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $d = $row['log_date'];
                if (isset($timeline[$d])) {
                    $timeline[$d]['listings'] = (int)$row['cnt'];
                    $timeline[$d]['verified_listings'] = (int)$row['verified_cnt'];
                }
            }
            // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {}
        
        // Daily Users
        try {
            $stmt = $db->prepare("SELECT DATE(created_at) as log_date, COUNT(*) as cnt 
                                  FROM users 
                                  WHERE created_at >= :start_date 
                                  GROUP BY DATE(created_at)");
            $stmt->execute([':start_date' => $windowStart]);
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $d = $row['log_date'];
                if (isset($timeline[$d])) {
                    $timeline[$d]['users'] = (int)$row['cnt'];
                }
            }
            // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {}

        // Daily Revenue
        try {
            $stmt = $db->prepare("SELECT DATE(created_at) as log_date, 
                                         COUNT(*) as cnt, 
                                         COALESCE(SUM(amount), 0) as total_amt 
                                  FROM payments 
                                  WHERE payment_status = 'SUCCESS' AND created_at >= :start_date 
                                  GROUP BY DATE(created_at)");
            $stmt->execute([':start_date' => $windowStart]);
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $d = $row['log_date'];
                if (isset($timeline[$d])) {
                    $timeline[$d]['revenue'] = (float)$row['total_amt'];
                }
            }
            // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {}

        // Daily Reviews
        try {
            $stmt = $db->prepare("SELECT DATE(created_at) as log_date, COUNT(*) as cnt 
                                  FROM reviews 
                                  WHERE created_at >= :start_date 
                                  GROUP BY DATE(created_at)");
            $stmt->execute([':start_date' => $windowStart]);
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $d = $row['log_date'];
                if (isset($timeline[$d])) {
                    $timeline[$d]['reviews'] = (int)$row['cnt'];
                }
            }
            // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {}
    }
    
    $labels = [];
    $listingsData = [];
    $usersData = [];
    $impressionsData = [];
    $searchesData = [];
    $revenueData = [];
    $verifiedData = [];
    
    $totalListingsInPeriod = 0;
    $totalUsersInPeriod = 0;
    $totalImpressionsInPeriod = 0;
    $totalSearchesInPeriod = 0;
    $totalZeroSearchesInPeriod = 0;
    $totalRevenueInPeriod = 0;
    $peakDayCount = 0;
    $peakDayDate = '';
    $peakImpressionCount = 0;
    $peakImpressionDate = '';
    $peakSearchCount = 0;
    $peakSearchDate = '';
    
    $todayStr = (new DateTime())->format('Y-m-d');
    $yesterdayStr = (new DateTime('-1 day'))->format('Y-m-d');
    
    $todayListings = $timeline[$todayStr]['listings'] ?? 0;
    $yesterdayListings = $timeline[$yesterdayStr]['listings'] ?? 0;
    $todayUsers = $timeline[$todayStr]['users'] ?? 0;
    $yesterdayUsers = $timeline[$yesterdayStr]['users'] ?? 0;
    $todayImpressions = $timeline[$todayStr]['impressions'] ?? 0;
    $yesterdayImpressions = $timeline[$yesterdayStr]['impressions'] ?? 0;
    $todaySearches = $timeline[$todayStr]['searches'] ?? 0;
    $yesterdaySearches = $timeline[$yesterdayStr]['searches'] ?? 0;
    
    foreach ($timeline as $dateStr => $item) {
        $labels[] = $item['label'];
        $listingsData[] = $item['listings'];
        $usersData[] = $item['users'];
        $impressionsData[] = $item['impressions'];
        $searchesData[] = $item['searches'];
        $revenueData[] = $item['revenue'];
        $verifiedData[] = $item['verified_listings'];
        
        $totalListingsInPeriod += $item['listings'];
        $totalUsersInPeriod += $item['users'];
        $totalImpressionsInPeriod += $item['impressions'];
        $totalSearchesInPeriod += $item['searches'];
        $totalZeroSearchesInPeriod += $item['zero_result_searches'] ?? 0;
        $totalRevenueInPeriod += $item['revenue'];
        
        if ($item['listings'] > $peakDayCount) {
            $peakDayCount = $item['listings'];
            $peakDayDate = $item['label'];
        }

        if ($item['impressions'] > $peakImpressionCount) {
            $peakImpressionCount = $item['impressions'];
            $peakImpressionDate = $item['label'];
        }

        if ($item['searches'] > $peakSearchCount) {
            $peakSearchCount = $item['searches'];
            $peakSearchDate = $item['label'];
        }
    }
    
    $avgDailyListings = $days > 0 ? round($totalListingsInPeriod / $days, 1) : 0;
    $avgDailyUsers = $days > 0 ? round($totalUsersInPeriod / $days, 1) : 0;
    $avgDailyImpressions = $days > 0 ? round($totalImpressionsInPeriod / $days, 1) : 0;
    $avgDailySearches = $days > 0 ? round($totalSearchesInPeriod / $days, 1) : 0;
    
    return [
        'timeline' => array_values($timeline),
        'chart' => [
            'labels' => $labels,
            'dates' => array_keys($timeline),
            'listings' => $listingsData,
            'users' => $usersData,
            'impressions' => $impressionsData,
            'searches' => $searchesData,
            'revenue' => $revenueData,
            'verified' => $verifiedData
        ],
        'summary' => [
            'period_days' => $days,
            'today_listings' => $todayListings,
            'yesterday_listings' => $yesterdayListings,
            'today_users' => $todayUsers,
            'yesterday_users' => $yesterdayUsers,
            'today_impressions' => $todayImpressions,
            'yesterday_impressions' => $yesterdayImpressions,
            'today_searches' => $todaySearches,
            'yesterday_searches' => $yesterdaySearches,
            'total_listings' => $totalListingsInPeriod,
            'total_users' => $totalUsersInPeriod,
            'total_impressions' => $totalImpressionsInPeriod,
            'total_searches' => $totalSearchesInPeriod,
            'total_zero_searches' => $totalZeroSearchesInPeriod,
            'total_revenue' => $totalRevenueInPeriod,
            'avg_daily_listings' => $avgDailyListings,
            'avg_daily_users' => $avgDailyUsers,
            'avg_daily_impressions' => $avgDailyImpressions,
            'avg_daily_searches' => $avgDailySearches,
            'peak_count' => $peakDayCount,
            'peak_date' => $peakDayDate,
            'peak_impressions' => $peakImpressionCount,
            'peak_impressions_date' => $peakImpressionDate,
            'peak_searches' => $peakSearchCount,
            'peak_searches_date' => $peakSearchDate
        ]
    ];
}

function getMultiPeriodAnalyticsData() {
    return [
        '7' => getDailyAnalyticsData(7),
        '14' => getDailyAnalyticsData(14),
        '30' => getDailyAnalyticsData(30),
        '60' => getDailyAnalyticsData(60)
    ];
}

/**
 * Dedicated Search Analytics Suite
 * Returns deep daily searched metrics, top queries, zero-result demand, and source distribution
 */
function getSearchDailyAnalytics($days = 30) {
    $db = getDB();
    $days = max(7, min(90, intval($days)));
    
    ensureAppTables();
    seedSampleSearchLogsIfEmpty();
    
    $timeline = [];
    $startDate = new DateTime();
    $startDate->modify('-' . ($days - 1) . ' days');
    $endDate = new DateTime();
    
    $curr = clone $startDate;
    while ($curr <= $endDate) {
        $dateStr = $curr->format('Y-m-d');
        $labelStr = $curr->format('d M');
        $timeline[$dateStr] = [
            'date' => $dateStr,
            'label' => $labelStr,
            'day_name' => $curr->format('D'),
            'total_searches' => 0,
            'unique_queries' => 0,
            'zero_results' => 0,
            'top_term' => '-',
            'top_term_count' => 0
        ];
        $curr->modify('+1 day');
    }
    
    $windowStart = $startDate->format('Y-m-d 00:00:00');
    $topTerms = [];
    $zeroResultTerms = [];
    $sources = [];
    $recentLogs = [];
    $topCategories = [];
    $totalSearches = 0;
    $totalZeroResults = 0;
    $uniqueQueriesCount = 0;
    $peakDaySearches = 0;
    $peakDayDate = '';
    
    if ($db) {
        // Day-by-day totals
        try {
            $stmt = $db->prepare("SELECT DATE(created_at) as log_date,
                                         COUNT(*) as total_cnt,
                                         COUNT(DISTINCT normalized_query) as unique_cnt,
                                         SUM(CASE WHEN results_count = 0 THEN 1 ELSE 0 END) as zero_cnt
                                  FROM search_logs
                                  WHERE created_at >= :start_date
                                  GROUP BY DATE(created_at)
                                  ORDER BY DATE(created_at) ASC");
            $stmt->execute([':start_date' => $windowStart]);
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $d = $row['log_date'];
                if (isset($timeline[$d])) {
                    $timeline[$d]['total_searches'] = (int)$row['total_cnt'];
                    $timeline[$d]['unique_queries'] = (int)$row['unique_cnt'];
                    $timeline[$d]['zero_results'] = (int)$row['zero_cnt'];
                }
            }
            // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {}

        // Top term per day
        try {
            $stmtTopDay = $db->prepare("SELECT DATE(created_at) as log_date, query, COUNT(*) as cnt
                                       FROM search_logs
                                       WHERE created_at >= :start_date
                                       GROUP BY DATE(created_at), normalized_query
                                       ORDER BY DATE(created_at) ASC, cnt DESC");
            $stmtTopDay->execute([':start_date' => $windowStart]);
            $daySeen = [];
            while ($r = $stmtTopDay->fetch(PDO::FETCH_ASSOC)) {
                $d = $r['log_date'];
                if (!isset($daySeen[$d]) && isset($timeline[$d])) {
                    $timeline[$d]['top_term'] = $r['query'];
                    $timeline[$d]['top_term_count'] = (int)$r['cnt'];
                    $daySeen[$d] = true;
                }
            }
            // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {}

        // Overall Top Searched Terms in period
        try {
            $stmtTop = $db->prepare("SELECT query, normalized_query,
                                            COUNT(*) as search_count,
                                            COUNT(DISTINCT DATE(created_at)) as active_days,
                                            SUM(CASE WHEN results_count = 0 THEN 1 ELSE 0 END) as zero_results_count,
                                            ROUND(AVG(results_count), 1) as avg_results,
                                            MAX(created_at) as last_searched_at
                                     FROM search_logs
                                     WHERE created_at >= :start_date
                                     GROUP BY normalized_query
                                     ORDER BY search_count DESC
                                     LIMIT 15");
            $stmtTop->execute([':start_date' => $windowStart]);
            $topTerms = $stmtTop->fetchAll(PDO::FETCH_ASSOC);
            // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {}

        // Zero-Result Search Queries (Unmet Demand)
        try {
            $stmtZero = $db->prepare("SELECT query, normalized_query,
                                             COUNT(*) as search_count,
                                             MAX(category_slug) as category_slug,
                                             MAX(block_slug) as block_slug,
                                             MAX(created_at) as last_searched_at
                                      FROM search_logs
                                      WHERE created_at >= :start_date AND results_count = 0
                                      GROUP BY normalized_query
                                      ORDER BY search_count DESC
                                      LIMIT 15");
            $stmtZero->execute([':start_date' => $windowStart]);
            $zeroResultTerms = $stmtZero->fetchAll(PDO::FETCH_ASSOC);
            // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {}

        // Search Source Breakdown
        try {
            $stmtSrc = $db->prepare("SELECT source, COUNT(*) as count 
                                     FROM search_logs 
                                     WHERE created_at >= :start_date 
                                     GROUP BY source 
                                     ORDER BY count DESC");
            $stmtSrc->execute([':start_date' => $windowStart]);
            $sources = $stmtSrc->fetchAll(PDO::FETCH_ASSOC);
            // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {}

        // Popular Categories Searched
        try {
            $stmtCat = $db->prepare("SELECT category_slug, COUNT(*) as count 
                                     FROM search_logs 
                                     WHERE created_at >= :start_date AND category_slug IS NOT NULL AND category_slug != ''
                                     GROUP BY category_slug 
                                     ORDER BY count DESC 
                                     LIMIT 8");
            $stmtCat->execute([':start_date' => $windowStart]);
            $topCategories = $stmtCat->fetchAll(PDO::FETCH_ASSOC);
            // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {}

        // Unique queries count
        try {
            $stmtUnq = $db->prepare("SELECT COUNT(DISTINCT normalized_query) FROM search_logs WHERE created_at >= :start_date");
            $stmtUnq->execute([':start_date' => $windowStart]);
            $uniqueQueriesCount = (int)$stmtUnq->fetchColumn();
            // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {}

        // Recent 30 searches log
        try {
            $stmtRecent = $db->prepare("SELECT id, query, category_slug, block_slug, source, results_count, ip_address, created_at 
                                        FROM search_logs 
                                        ORDER BY id DESC 
                                        LIMIT 30");
            $stmtRecent->execute();
            $recentLogs = $stmtRecent->fetchAll(PDO::FETCH_ASSOC);
            // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {}
    }

    $labels = [];
    $searchesData = [];
    $uniqueData = [];
    $zeroData = [];

    $todayStr = (new DateTime())->format('Y-m-d');
    $yesterdayStr = (new DateTime('-1 day'))->format('Y-m-d');
    
    $todaySearches = $timeline[$todayStr]['total_searches'] ?? 0;
    $yesterdaySearches = $timeline[$yesterdayStr]['total_searches'] ?? 0;
    $todayZeroResults = $timeline[$todayStr]['zero_results'] ?? 0;

    foreach ($timeline as $d => $item) {
        $labels[] = $item['label'];
        $searchesData[] = $item['total_searches'];
        $uniqueData[] = $item['unique_queries'];
        $zeroData[] = $item['zero_results'];

        $totalSearches += $item['total_searches'];
        $totalZeroResults += $item['zero_results'];

        if ($item['total_searches'] > $peakDaySearches) {
            $peakDaySearches = $item['total_searches'];
            $peakDayDate = $item['label'];
        }
    }

    $avgDailySearches = $days > 0 ? round($totalSearches / $days, 1) : 0;
    $zeroResultsPct = $totalSearches > 0 ? round(($totalZeroResults / $totalSearches) * 100, 1) : 0;
    $searchGrowthPct = $yesterdaySearches > 0 ? round((($todaySearches - $yesterdaySearches) / $yesterdaySearches) * 100, 1) : ($todaySearches > 0 ? 100 : 0);

    return [
        'timeline' => array_values($timeline),
        'chart' => [
            'labels' => $labels,
            'dates' => array_keys($timeline),
            'searches' => $searchesData,
            'unique_queries' => $uniqueData,
            'zero_results' => $zeroData
        ],
        'summary' => [
            'period_days' => $days,
            'today_searches' => $todaySearches,
            'yesterday_searches' => $yesterdaySearches,
            'today_zero_results' => $todayZeroResults,
            'search_growth_pct' => $searchGrowthPct,
            'total_searches' => $totalSearches,
            'avg_daily_searches' => $avgDailySearches,
            'unique_queries_count' => $uniqueQueriesCount,
            'total_zero_results' => $totalZeroResults,
            'zero_results_pct' => $zeroResultsPct,
            'peak_searches' => $peakDaySearches,
            'peak_searches_date' => $peakDayDate,
            'top_query' => !empty($topTerms[0]['query']) ? $topTerms[0]['query'] : '-',
            'top_query_count' => !empty($topTerms[0]['search_count']) ? (int)$topTerms[0]['search_count'] : 0
        ],
        'top_terms' => $topTerms,
        'zero_result_terms' => $zeroResultTerms,
        'sources' => $sources,
        'top_categories' => $topCategories,
        'recent_logs' => $recentLogs
    ];
}

function getMultiPeriodSearchAnalyticsData() {
    return [
        '7' => getSearchDailyAnalytics(7),
        '14' => getSearchDailyAnalytics(14),
        '30' => getSearchDailyAnalytics(30),
        '60' => getSearchDailyAnalytics(60)
    ];
}

function countAllAdminListings($status = null, $search = null, $category_id = null, $subcategory_id = null, $block_id = null) {
    $db = getDB();
    if ($db) {
        try {
            $sql = "SELECT COUNT(*) 
                    FROM listings l 
                    LEFT JOIN categories c ON l.category_id = c.id 
                    LEFT JOIN subcategories sc ON l.subcategory_id = sc.id 
                    LEFT JOIN blocks b ON l.block_id = b.id 
                    LEFT JOIN users u ON l.user_id = u.id 
                    WHERE 1=1";
            $params = [];

            if (!empty($status)) {
                $sql .= " AND l.status = :status";
                $params['status'] = $status;
            }

            if (!empty($category_id)) {
                $sql .= " AND l.category_id = :category_id";
                $params['category_id'] = intval($category_id);
            }

            if (!empty($subcategory_id)) {
                $sql .= " AND l.subcategory_id = :subcategory_id";
                $params['subcategory_id'] = intval($subcategory_id);
            }

            if (!empty($block_id)) {
                $sql .= " AND l.block_id = :block_id";
                $params['block_id'] = intval($block_id);
            }

            if (!empty($search)) {
                $cleanSearch = trim($search);
                if (strtolower($cleanSearch) === 'verified') {
                    $sql .= " AND l.is_verified = 'YES'";
                } else {
                    $idSearch = ltrim($cleanSearch, '#');
                    $sVal = '%' . $cleanSearch . '%';
                    
                    $sql .= " AND (
                        l.title LIKE :s1 
                        OR l.hindi_title LIKE :s2 
                        OR l.mobile LIKE :s3 
                        OR l.whatsapp LIKE :s4
                        OR l.contact_person LIKE :s5
                        OR l.address LIKE :s6
                        OR l.email LIKE :s7
                        OR l.pincode LIKE :s8
                        OR l.services LIKE :s9
                        OR l.products LIKE :s10
                        OR l.slug LIKE :s11
                        OR c.name LIKE :s12
                        OR c.hindi_name LIKE :s13
                        OR sc.name LIKE :s14
                        OR sc.hindi_name LIKE :s15
                        OR b.name LIKE :s16
                        OR b.hindi_name LIKE :s17
                        OR u.full_name LIKE :s18
                        OR u.designation LIKE :s19";

                    if (is_numeric($idSearch)) {
                        $sql .= " OR l.id = :id_search";
                        $params['id_search'] = intval($idSearch);
                    }

                    $sql .= ")";

                    for ($i = 1; $i <= 19; $i++) {
                        $params['s' . $i] = $sVal;
                    }
                }
            }

            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            return (int)$stmt->fetchColumn();
            // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
            error_log("countAllAdminListings error: " . $e->getMessage());
        }
    }
    return 0;
}

function getAllAdminListings($status = null, $search = null, $category_id = null, $subcategory_id = null, $block_id = null, $limit = null, $offset = null) {
    $db = getDB();
    if ($db) {
        try {
            $sql = "SELECT l.*, c.name as category_name, c.id as cat_id, sc.name as subcategory_name, sc.id as sub_cat_id, b.name as block_name, u.full_name as user_full_name, u.designation as user_designation 
                    FROM listings l 
                    LEFT JOIN categories c ON l.category_id = c.id 
                    LEFT JOIN subcategories sc ON l.subcategory_id = sc.id 
                    LEFT JOIN blocks b ON l.block_id = b.id 
                    LEFT JOIN users u ON l.user_id = u.id 
                    WHERE 1=1";
            $params = [];

            if (!empty($status)) {
                $sql .= " AND l.status = :status";
                $params['status'] = $status;
            }

            if (!empty($category_id)) {
                $sql .= " AND l.category_id = :category_id";
                $params['category_id'] = intval($category_id);
            }

            if (!empty($subcategory_id)) {
                $sql .= " AND l.subcategory_id = :subcategory_id";
                $params['subcategory_id'] = intval($subcategory_id);
            }

            if (!empty($block_id)) {
                $sql .= " AND l.block_id = :block_id";
                $params['block_id'] = intval($block_id);
            }

            if (!empty($search)) {
                $cleanSearch = trim($search);
                if (strtolower($cleanSearch) === 'verified') {
                    $sql .= " AND l.is_verified = 'YES'";
                } else {
                    $idSearch = ltrim($cleanSearch, '#');
                    $sVal = '%' . $cleanSearch . '%';
                    
                    $sql .= " AND (
                        l.title LIKE :s1 
                        OR l.hindi_title LIKE :s2 
                        OR l.mobile LIKE :s3 
                        OR l.whatsapp LIKE :s4
                        OR l.contact_person LIKE :s5
                        OR l.address LIKE :s6
                        OR l.email LIKE :s7
                        OR l.pincode LIKE :s8
                        OR l.services LIKE :s9
                        OR l.products LIKE :s10
                        OR l.slug LIKE :s11
                        OR c.name LIKE :s12
                        OR c.hindi_name LIKE :s13
                        OR sc.name LIKE :s14
                        OR sc.hindi_name LIKE :s15
                        OR b.name LIKE :s16
                        OR b.hindi_name LIKE :s17
                        OR u.full_name LIKE :s18
                        OR u.designation LIKE :s19";

                    if (is_numeric($idSearch)) {
                        $sql .= " OR l.id = :id_search";
                        $params['id_search'] = intval($idSearch);
                    }

                    $sql .= ")";

                    for ($i = 1; $i <= 19; $i++) {
                        $params['s' . $i] = $sVal;
                    }
                }
            }

            $sql .= " ORDER BY l.id DESC";

            if ($limit !== null && is_numeric($limit)) {
                $sql .= " LIMIT " . intval($limit);
                if ($offset !== null && is_numeric($offset)) {
                    $sql .= " OFFSET " . intval($offset);
                }
            }

            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
            // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
            error_log("getAllAdminListings error: " . $e->getMessage());
        }
    }
    return [];
}

function getListingById($id) {
    $db = getDB();
    if ($db) {
        try {
            $stmt = $db->prepare("SELECT * FROM listings WHERE id = :id LIMIT 1");
            $stmt->execute(['id' => $id]);
            $res = $stmt->fetch();
            if ($res) return $res;
            // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {}
    }
    return null;
}

function updateListingStatus($id, $status) {
    $db = getDB();
    if ($db) {
        if (strtoupper($status) === 'ACTIVE') {
            $reason = '';
            if (!isListingUserMobileActive($id, $reason)) {
                error_log("updateListingStatus blocked for listing #{$id}: " . $reason);
                return false;
            }
        }
        try {
            $stmt = $db->prepare("UPDATE listings SET status = :status WHERE id = :id");
            return $stmt->execute(['status' => $status, 'id' => $id]);
            // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {}
    }
    return false;
}

function toggleListingVerified($id) {
    $db = getDB();
    if ($db) {
        try {
            $stmt = $db->prepare("UPDATE listings SET is_verified = IF(is_verified = 'YES', 'NO', 'YES') WHERE id = :id");
            return $stmt->execute(['id' => $id]);
            // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {}
    }
    return false;
}

function toggleListingFeatured($id) {
    $db = getDB();
    if ($db) {
        try {
            $stmt = $db->prepare("UPDATE listings SET is_featured = IF(is_featured = 'YES', 'NO', 'YES') WHERE id = :id");
            return $stmt->execute(['id' => $id]);
            // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {}
    }
    return false;
}

function deleteListing($id) {
    $db = getDB();
    if ($db) {
        try {
            $stmt = $db->prepare("DELETE FROM listings WHERE id = :id");
            return $stmt->execute(['id' => $id]);
            // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {}
    }
    return false;
}

function getListingsTableColumns($db, $autoMigrate = true) {
    static $cols = null;
    if ($cols !== null) return $cols;
    $cols = [];
    if (!$db) return $cols;
    try {
        $rows = $db->query("SHOW COLUMNS FROM listings")->fetchAll(PDO::FETCH_COLUMN);
        foreach ($rows as $c) {
            $cols[$c] = true;
        }
        if ($autoMigrate) {
            $migrations = [
                'mobile_visibility' => "VARCHAR(20) DEFAULT 'PUBLIC' AFTER mobile",
                'email_visibility'  => "VARCHAR(20) DEFAULT 'PUBLIC' AFTER email",
                'gallery_images'    => "TEXT DEFAULT NULL AFTER cover_image",
                'plan_expires_at'   => "DATETIME DEFAULT NULL AFTER plan_type",
                'star_rating'       => "DECIMAL(3,2) DEFAULT 5.00 AFTER view_count",
                'source'            => "VARCHAR(100) DEFAULT 'manual'",
                'source_id'         => "VARCHAR(100) DEFAULT NULL",
            ];
            $added = false;
            foreach ($migrations as $colName => $colDef) {
                if (empty($cols[$colName])) {
                    try {
                        $db->exec("ALTER TABLE listings ADD COLUMN `{$colName}` {$colDef}");
                        $cols[$colName] = true;
                        $added = true;
                        // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
                        // Ignore if DB user lacks ALTER privilege
                    }
                }
            }
        }
        // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {}
    return $cols;
}

function saveListing($data, $id = null, &$errorMsg = null) {
    $db = getDB();
    if (!$db) {
        $errorMsg = 'Database connection unavailable.';
        return false;
    }

    $slug = !empty($data['slug']) ? slugify($data['slug']) : slugify($data['title']);
    if ($slug === '') {
        $slug = 'listing-' . time();
    }
    // Auto-deduplicate slug when creating a new listing or when slug was auto-generated from title
    if (empty($data['slug']) || !$id) {
        $baseSlug = $slug;
        $chkStmt = $db->prepare("SELECT id FROM listings WHERE slug = :slug" . ($id ? " AND id != :id" : "") . " LIMIT 1");
        $attempt = 0;
        while ($attempt < 10) {
            $chkParams = ['slug' => $slug];
            if ($id) $chkParams['id'] = intval($id);
            $chkStmt->execute($chkParams);
            if (!$chkStmt->fetch()) break;
            $slug = $baseSlug . '-' . rand(100, 9999);
            $attempt++;
        }
    }

    $params = [
        'user_id' => !empty($data['user_id']) ? intval($data['user_id']) : null,
        'category_id' => intval($data['category_id'] ?? 1),
        'subcategory_id' => !empty($data['subcategory_id']) ? intval($data['subcategory_id']) : null,
        'block_id' => !empty($data['block_id']) ? intval($data['block_id']) : null,
        'panchayat_id' => !empty($data['panchayat_id']) ? intval($data['panchayat_id']) : null,
        'village_id' => !empty($data['village_id']) ? intval($data['village_id']) : null,
        'title' => $data['title'] ?? '',
        'hindi_title' => $data['hindi_title'] ?? '',
        'slug' => $slug,
        'contact_person' => $data['contact_person'] ?? '',
        'mobile' => $data['mobile'] ?? '',
        'mobile_visibility' => in_array(strtoupper($data['mobile_visibility'] ?? ''), ['HIDDEN', 'PRIVATE', 'REGISTERED', 'PUBLIC']) ? strtoupper($data['mobile_visibility']) : 'PUBLIC',
        'whatsapp' => $data['whatsapp'] ?? '',
        'email' => $data['email'] ?? '',
        'email_visibility' => in_array(strtoupper($data['email_visibility'] ?? ''), ['HIDDEN', 'PRIVATE', 'REGISTERED', 'PUBLIC']) ? strtoupper($data['email_visibility']) : 'PUBLIC',
        'website' => $data['website'] ?? '',
        'address' => $data['address'] ?? '',
        'pincode' => $data['pincode'] ?? '841301',
        'map_link' => $data['map_link'] ?? '',
        'business_hours' => $data['business_hours'] ?? '9:00 AM - 8:00 PM',
        'services' => $data['services'] ?? '',
        'products' => $data['products'] ?? '',
        'gst_no' => $data['gst_no'] ?? '',
        'udyam_no' => $data['udyam_no'] ?? '',
        'cin_no' => $data['cin_no'] ?? '',
        'local_reg_no' => $data['local_reg_no'] ?? '',
        'description' => $data['description'] ?? '',
        'cover_image' => $data['cover_image'] ?? '',
        'gallery_images' => !empty($data['gallery_images']) ? (is_array($data['gallery_images']) ? json_encode(array_values($data['gallery_images'])) : $data['gallery_images']) : null,
        'is_verified' => in_array(strtoupper($data['is_verified'] ?? ''), ['YES', '1']) ? 'YES' : 'NO',
        'is_featured' => in_array(strtoupper($data['is_featured'] ?? ''), ['YES', '1']) ? 'YES' : 'NO',
        'status' => in_array(strtoupper($data['status'] ?? ''), ['ACTIVE', 'PENDING', 'REJECTED']) ? strtoupper($data['status']) : 'ACTIVE',
        'plan_type' => in_array(strtoupper($data['plan_type'] ?? ''), ['FREE', 'GOLD', 'PLATINUM']) ? strtoupper($data['plan_type']) : 'FREE',
        'plan_expires_at' => !empty($data['plan_expires_at']) ? $data['plan_expires_at'] : null,
        'view_count' => isset($data['view_count']) ? max(0, intval($data['view_count'])) : 0,
        'star_rating' => isset($data['star_rating']) ? max(1.0, min(5.0, floatval($data['star_rating']))) : 5.00,
        'source' => !empty($data['source']) ? sanitizeInput($data['source']) : 'manual',
        'source_id' => !empty($data['source_id']) ? sanitizeInput($data['source_id']) : null
    ];

    if (!empty($data['created_at'])) {
        $params['created_at'] = $data['created_at'];
    }

    if (strtoupper($params['status']) === 'ACTIVE') {
        $checkData = [
            'id' => $id,
            'user_id' => $params['user_id'] ?? null,
            'mobile' => $data['mobile'] ?? ''
        ];
        $mobReason = '';
        if (!isListingUserMobileActive($checkData, $mobReason)) {
            $params['status'] = 'PENDING';
        }
    }

    $existingCols = getListingsTableColumns($db, true);
    if (!empty($existingCols)) {
        $params = array_intersect_key($params, $existingCols);
    }

    try {
        if ($id) {
            $setParts = [];
            foreach ($params as $col => $val) {
                $setParts[] = "`{$col}` = :{$col}";
            }
            $sql = "UPDATE listings SET " . implode(', ', $setParts) . " WHERE id = :id";
            $params['id'] = intval($id);
            $stmt = $db->prepare($sql);
            $result = $stmt->execute($params);
            if (!$result) {
                $errInfo = $stmt->errorInfo();
                $errorMsg = $errInfo[2] ?? implode('|', $errInfo);
                error_log('saveListing UPDATE failed: ' . $errorMsg);
            }
            return $result;
        } else {
            $colNames = array_keys($params);
            $colSql = '`' . implode('`, `', $colNames) . '`';
            $valSql = ':' . implode(', :', $colNames);
            $sql = "INSERT INTO listings ({$colSql}) VALUES ({$valSql})";
            $stmt = $db->prepare($sql);
            $result = $stmt->execute($params);
            if (!$result) {
                $errInfo = $stmt->errorInfo();
                $errorMsg = $errInfo[2] ?? implode('|', $errInfo);
                error_log('saveListing INSERT failed: ' . $errorMsg);
            }
            return $result;
        }
        // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
        $errorMsg = $e->getMessage();
        error_log("Error saving listing: " . $e->getMessage());
        return false;
    }
}

function getAllAdminCategories() {
    $db = getDB();
    if ($db) {
        try {
            $stmt = $db->query("SELECT c.*, COUNT(l.id) as listing_count 
                                FROM categories c 
                                LEFT JOIN listings l ON c.id = l.category_id 
                                GROUP BY c.id 
                                ORDER BY c.name ASC");
            return $stmt->fetchAll();
            // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {}
    }
    return [];
}

function saveCategory($name, $hindi_name, $icon, $section, $id = null) {
    $db = getDB();
    if (!$db) return false;
    $slug = slugify($name);
    try {
        if ($id) {
            $stmt = $db->prepare("UPDATE categories SET name = :name, hindi_name = :hname, icon = :icon, section = :sec, slug = :slug WHERE id = :id");
            return $stmt->execute(['name' => $name, 'hname' => $hindi_name, 'icon' => $icon, 'sec' => $section, 'slug' => $slug, 'id' => $id]);
        } else {
            $stmt = $db->prepare("INSERT INTO categories (name, hindi_name, icon, slug, section) VALUES (:name, :hname, :icon, :slug, :sec)");
            return $stmt->execute(['name' => $name, 'hname' => $hindi_name, 'icon' => $icon, 'slug' => $slug, 'sec' => $section]);
        }
        // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {}
    return false;
}

function deleteCategory($id) {
    $db = getDB();
    if ($db) {
        try {
            $stmt = $db->prepare("DELETE FROM categories WHERE id = :id");
            return $stmt->execute(['id' => $id]);
            // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {}
    }
    return false;
}

function saveSubcategory($name, $hindi_name, $category_id, $keywords = '', $id = null, $type = 'PROFESSIONAL') {
    $db = getDB();
    if (!$db) return false;
    $slug = slugify($name);
    try {
        if ($id) {
            $stmt = $db->prepare("UPDATE subcategories SET name = :name, hindi_name = :hname, category_id = :cat_id, slug = :slug, keywords = :kw, type = :type WHERE id = :id");
            return $stmt->execute(['name' => $name, 'hname' => $hindi_name, 'cat_id' => $category_id, 'slug' => $slug, 'kw' => $keywords, 'type' => $type, 'id' => $id]);
        } else {
            $stmt = $db->prepare("INSERT INTO subcategories (name, hindi_name, category_id, slug, keywords, type) VALUES (:name, :hname, :cat_id, :slug, :kw, :type)");
            return $stmt->execute(['name' => $name, 'hname' => $hindi_name, 'cat_id' => $category_id, 'slug' => $slug, 'kw' => $keywords, 'type' => $type]);
        }
        // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
        try {
            if ($id) {
                $stmt = $db->prepare("UPDATE subcategories SET name = :name, hindi_name = :hname, category_id = :cat_id, slug = :slug, keywords = :kw WHERE id = :id");
                return $stmt->execute(['name' => $name, 'hname' => $hindi_name, 'cat_id' => $category_id, 'slug' => $slug, 'kw' => $keywords, 'id' => $id]);
            } else {
                $stmt = $db->prepare("INSERT INTO subcategories (name, hindi_name, category_id, slug, keywords) VALUES (:name, :hname, :cat_id, :slug, :kw)");
                return $stmt->execute(['name' => $name, 'hname' => $hindi_name, 'cat_id' => $category_id, 'slug' => $slug, 'kw' => $keywords]);
            }
        } catch (PDOException $e2) {}
    }
    return false;
}

function deleteSubcategory($id) {
    $db = getDB();
    if ($db) {
        try {
            $stmt = $db->prepare("DELETE FROM subcategories WHERE id = :id");
            return $stmt->execute(['id' => $id]);
            // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {}
    }
    return false;
}

function getAllAdminReviews($status = '') {
    ensureReviewsTable();
    $db = getDB();
    if (!$db) return [];
    try {
        $sql = "SELECT r.*, l.title as listing_title, l.slug as listing_slug, u.full_name as user_full_name, u.mobile as user_registered_mobile FROM reviews r LEFT JOIN listings l ON r.listing_id = l.id LEFT JOIN users u ON r.user_id = u.id";
        if (!empty($status)) {
            $sql .= " WHERE r.status = :status";
        }
        $sql .= " ORDER BY r.id DESC";
        $stmt = $db->prepare($sql);
        if (!empty($status)) {
            $stmt->execute(['status' => $status]);
        } else {
            $stmt->execute();
        }
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
        // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
        error_log("getAllAdminReviews error: " . $e->getMessage());
        return [];
    }
}

function deleteReview($id) {
    ensureReviewsTable();
    $db = getDB();
    if ($db) {
        try {
            $stmt = $db->prepare("DELETE FROM reviews WHERE id = :id");
            return $stmt->execute(['id' => intval($id)]);
            // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {}
    }
    return false;
}

function approveReview($id) {
    ensureReviewsTable();
    $db = getDB();
    if ($db) {
        try {
            $stmt = $db->prepare("UPDATE reviews SET status = 'APPROVED' WHERE id = :id");
            return $stmt->execute(['id' => intval($id)]);
            // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {}
    }
    return false;
}

function rejectReview($id) {
    ensureReviewsTable();
    $db = getDB();
    if ($db) {
        try {
            $stmt = $db->prepare("UPDATE reviews SET status = 'REJECTED' WHERE id = :id");
            return $stmt->execute(['id' => intval($id)]);
            // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {}
    }
    return false;
}

/**
 * Format registration SMS message using the CITYXN OfferPlant SMS Template:
 * Dear {#var#},
 *  Your registration is completed as {#var#}
 *  Your OTP / EVC / Password is {#var#}
 *  
 *  Regards
 *  CITYXN
 *  OfferPlant
 */
function formatRegistrationSMS($name, $roleOrType, $codeOrPassword) {
    $template = defined('SMS_REGISTRATION_TEMPLATE') 
        ? SMS_REGISTRATION_TEMPLATE 
        : "Dear {#var#},\n Your registration is completed as {#var#}\n Your OTP / EVC / Password is {#var#}\n \n Regards\n CITYXN\n OfferPlant";
    
    $vars = [$name, $roleOrType, $codeOrPassword];
    foreach ($vars as $var) {
        $template = preg_replace('/\{#var#\}/', $var, $template, 1);
    }
    return $template;
}

/**
 * Send registration SMS using CITYXN SMS gateway template
 */
function sendRegistrationSMS($mobile, $name, $roleOrType, $codeOrPassword) {
    $smsText = formatRegistrationSMS($name, $roleOrType, $codeOrPassword);
    
    // Log SMS dispatch
    error_log("SMS dispatched to $mobile via CITYXN: " . str_replace("\n", " ", $smsText));
    
    return [
        'success'  => true,
        'mobile'   => $mobile,
        'sms_text' => $smsText,
        'message'  => 'Registration SMS processed successfully'
    ];
}

/**
 * Fetch all active people entries in Saran District
 */
function getPeople($block_id = null, $limit = 50) {
    $db = getDB();
    if ($db) {
        try {
            $sql = "SELECT p.*, b.name as block_name FROM people p LEFT JOIN blocks b ON p.block_id = b.id WHERE p.status = 'ACTIVE'";
            $params = [];
            if ($block_id) {
                $sql .= " AND p.block_id = :bid";
                $params['bid'] = $block_id;
            }
            $sql .= " ORDER BY p.full_name ASC LIMIT " . intval($limit);
            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            $res = $stmt->fetchAll();
            if (!empty($res)) return $res;
            // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
            error_log("Error fetching people: " . $e->getMessage());
        }
    }
    return [];
}

/**
 * Fetch a single person profile by slug
 */
function getPersonBySlug($slug) {
    $db = getDB();
    if ($db) {
        try {
            $stmt = $db->prepare("SELECT p.*, b.name as block_name FROM people p LEFT JOIN blocks b ON p.block_id = b.id WHERE p.slug = :slug LIMIT 1");
            $stmt->execute(['slug' => $slug]);
            $res = $stmt->fetch();
            if ($res) return $res;
            // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
            error_log("Error fetching person: " . $e->getMessage());
        }
    }
    return null;
}

// --- CONTACT SUBMISSIONS FUNCTIONS ---

function ensureContactMessagesTableExists() {
    $db = getDB();
    if (!$db) return false;
    try {
        $db->exec("CREATE TABLE IF NOT EXISTS `contact` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `name` VARCHAR(250) NOT NULL,
            `mobile` VARCHAR(20) NOT NULL,
            `email` VARCHAR(255) DEFAULT NULL,
            `subject` VARCHAR(254) DEFAULT NULL,
            `message` TEXT DEFAULT NULL,
            `mobile_status` VARCHAR(10) DEFAULT NULL,
            `status` VARCHAR(50) DEFAULT 'UNREAD',
            `profile_id` INT DEFAULT 0,
            `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
            `created_by` INT DEFAULT 0,
            `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            `updated_by` INT DEFAULT 0,
            `reply` VARCHAR(1000) DEFAULT '',
            `reply_message` TEXT DEFAULT NULL,
            `replied_at` TIMESTAMP NULL DEFAULT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        try {
            $cols = $db->query("SHOW COLUMNS FROM `contact` LIKE 'email'")->fetchAll();
            if (empty($cols)) {
                $db->exec("ALTER TABLE `contact` ADD COLUMN `email` VARCHAR(100) DEFAULT NULL AFTER `mobile`");
            }
        } catch (PDOException $ex) {}

        return true;
        // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
        error_log("Error in ensureContactMessagesTableExists: " . $e->getMessage());
        return false;
    }
}

function saveContactMessage($name, $mobile, $email, $subject, $message) {
    ensureContactMessagesTableExists();
    $db = getDB();
    if (!$db) return false;
    try {
        $stmt = $db->prepare("INSERT INTO `contact` (`name`, `mobile`, `email`, `subject`, `message`, `status`, `profile_id`, `created_at`, `created_by`, `updated_by`, `reply`) VALUES (:name, :mobile, :email, :subject, :message, 'UNREAD', 0, NOW(), 0, 0, '')");
        return $stmt->execute([
            'name' => $name,
            'mobile' => $mobile,
            'email' => $email ?: null,
            'subject' => $subject,
            'message' => $message
        ]);
        // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
        error_log("Error saving contact message: " . $e->getMessage());
        return false;
    }
}

function getAllContactMessages($status = null) {
    ensureContactMessagesTableExists();
    $db = getDB();
    if (!$db) return [];
    try {
        if ($status) {
            $stmt = $db->prepare("SELECT * FROM `contact` WHERE status = :status ORDER BY created_at DESC");
            $stmt->execute(['status' => $status]);
        } else {
            $stmt = $db->query("SELECT * FROM `contact` ORDER BY created_at DESC");
        }
        return $stmt->fetchAll();
        // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
        error_log("Error fetching contact messages: " . $e->getMessage());
        return [];
    }
}

function updateContactMessageStatus($id, $status) {
    ensureContactMessagesTableExists();
    $db = getDB();
    if (!$db) return false;
    try {
        $stmt = $db->prepare("UPDATE `contact` SET `status` = :status WHERE id = :id");
        return $stmt->execute(['status' => $status, 'id' => $id]);
        // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
        return false;
    }
}

function deleteContactMessage($id) {
    ensureContactMessagesTableExists();
    $db = getDB();
    if (!$db) return false;
    try {
        $stmt = $db->prepare("DELETE FROM `contact` WHERE id = :id");
        return $stmt->execute(['id' => $id]);
        // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
        return false;
    }
}

// --- CENSUS VILLAGE FUNCTIONS ---

function getVillageUniqueSlug($name, $code) {
    $slug = strtolower(trim($name));
    $slug = preg_replace('/[^a-z0-9\s-]/', '', $slug);
    $slug = preg_replace('/[\s-]+/', '-', $slug);
    $slug = trim($slug, '-');
    return $slug . '-' . trim($code);
}

function slugifyVillage($name) {
    $slug = strtolower(trim($name));
    $slug = preg_replace('/[^a-z0-9\s-]/', '', $slug);
    $slug = preg_replace('/[\s-]+/', '-', $slug);
    return trim($slug, '-');
}

function getCensusVillageByCodeOrId($val) {
    $db = getDB();
    if (!$db || empty($val)) return null;

    try {
        $code = null;
        if (preg_match('/-(\d+)$/', $val, $matches)) {
            $code = $matches[1];
        } elseif (is_numeric($val)) {
            $code = $val;
        }

        $selectFields = "c.*, 
            l.name_hindi, l.block AS block_name, l.village_lgd_code, l.census_2001_code AS village_census_2001_code, 
            b.id AS block_id, b.slug AS block_slug, b.pincode,
            c01.pop_tot AS pop_tot_2001, c01.pop_male AS pop_male_2001, c01.pop_female AS pop_female_2001,
            c01.households AS households_2001, c01.p_06 AS p_06_2001, c01.m_06 AS m_06_2001, c01.f_06 AS f_06_2001,
            c01.lit_tot AS lit_tot_2001, c01.lit_male AS lit_male_2001, c01.lit_female AS lit_female_2001,
            c01.ill_tot AS ill_tot_2001, c01.sc_tot AS sc_tot_2001, c01.st_tot AS st_tot_2001,
            c01.tot_work_tot AS tot_work_tot_2001, c01.main_work_tot AS main_work_tot_2001,
            c01.marg_work_tot AS marg_work_tot_2001, c01.non_work_tot AS non_work_tot_2001,
            c01.main_cl_tot AS main_cl_tot_2001, c01.main_al_tot AS main_al_tot_2001,
            c01.main_hh_tot AS main_hh_tot_2001, c01.main_ot_tot AS main_ot_tot_2001";

        if ($code) {
            $stmt = $db->prepare("SELECT $selectFields 
                FROM census c 
                LEFT JOIN lgd_village l ON (c.town_village_code = l.census_2011_code OR l.census_2011_code LIKE CONCAT('%', c.town_village_code, '%'))
                LEFT JOIN census_2001 c01 ON (l.census_2001_code = c01.town_village_code OR (c01.level = 'VILLAGE' AND LOWER(TRIM(c01.name)) = LOWER(TRIM(c.name))))
                LEFT JOIN blocks b ON (l.block = b.name OR l.block = b.name_english OR l.block LIKE CONCAT(b.name, '%'))
                WHERE c.level = 'VILLAGE' AND (c.town_village_code = :val1 OR c.id = :val2) 
                LIMIT 1");
            $stmt->execute(['val1' => $code, 'val2' => is_numeric($code) ? intval($code) : 0]);
            $res = $stmt->fetch();

            if ($res) {
                $res['unique_slug'] = getVillageUniqueSlug($res['name'], $res['town_village_code']);
                $res['slug'] = $res['unique_slug'];
                return $res;
            }
        }

        $stmt2 = $db->query("SELECT $selectFields 
            FROM census c 
            LEFT JOIN lgd_village l ON (c.town_village_code = l.census_2011_code OR l.census_2011_code LIKE CONCAT('%', c.town_village_code, '%'))
            LEFT JOIN census_2001 c01 ON (l.census_2001_code = c01.town_village_code OR (c01.level = 'VILLAGE' AND LOWER(TRIM(c01.name)) = LOWER(TRIM(c.name))))
            LEFT JOIN blocks b ON (l.block = b.name OR l.block = b.name_english OR l.block LIKE CONCAT(b.name, '%'))
            WHERE c.level = 'VILLAGE'");
        $all = $stmt2->fetchAll();

        $searchSlug = strtolower(trim($val));
        foreach ($all as $v) {
            $uSlug = getVillageUniqueSlug($v['name'], $v['town_village_code']);
            $nSlug = slugifyVillage($v['name']);
            if ($uSlug === $searchSlug || $nSlug === $searchSlug) {
                $v['unique_slug'] = $uSlug;
                $v['slug'] = $uSlug;
                return $v;
            }
        }
        return null;
        // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
        error_log("Error fetching census village: " . $e->getMessage());
        return null;
    }
}

function getCensusVillages($block = null, $search = null, $limit = 24, $offset = 0) {
    $db = getDB();
    if (!$db) return [];

    try {
        $where = ["c.level = 'VILLAGE'"];
        $params = [];

        if (!empty($block)) {
            $where[] = "(l.block = :b1 OR l.block LIKE :b2 OR c.name LIKE :b3)";
            $params['b1'] = $block;
            $params['b2'] = "%$block%";
            $params['b3'] = "%$block%";
        }

        if (!empty($search)) {
            $where[] = "(c.name LIKE :s1 OR l.name_hindi LIKE :s2 OR c.town_village_code LIKE :s3 OR l.village_lgd_code LIKE :s4)";
            $params['s1'] = "%$search%";
            $params['s2'] = "%$search%";
            $params['s3'] = "%$search%";
            $params['s4'] = "%$search%";
        }

        $whereSql = implode(" AND ", $where);
        $sql = "SELECT c.*, l.name_hindi, l.block AS block_name, l.village_lgd_code, b.slug AS block_slug 
                FROM census c 
                LEFT JOIN lgd_village l ON (c.town_village_code = l.census_2011_code OR l.census_2011_code LIKE CONCAT('%', c.town_village_code, '%'))
                LEFT JOIN blocks b ON (l.block = b.name OR l.block = b.name_english OR l.block LIKE CONCAT(b.name, '%'))
                WHERE $whereSql 
                ORDER BY c.name ASC 
                LIMIT " . intval($limit) . " OFFSET " . intval($offset);

        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll();

        foreach ($rows as &$r) {
            $r['unique_slug'] = getVillageUniqueSlug($r['name'], $r['town_village_code']);
            $r['slug'] = $r['unique_slug'];
        }
        return $rows;
        // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
        error_log("Error fetching census villages: " . $e->getMessage());
        return [];
    }
}

function getTotalCensusVillagesCount($block = null, $search = null) {
    $db = getDB();
    if (!$db) return 0;

    try {
        $where = ["c.level = 'VILLAGE'"];
        $params = [];

        if (!empty($block)) {
            $where[] = "(l.block = :b1 OR l.block LIKE :b2 OR c.name LIKE :b3)";
            $params['b1'] = $block;
            $params['b2'] = "%$block%";
            $params['b3'] = "%$block%";
        }

        if (!empty($search)) {
            $where[] = "(c.name LIKE :s1 OR l.name_hindi LIKE :s2 OR c.town_village_code LIKE :s3 OR l.village_lgd_code LIKE :s4)";
            $params['s1'] = "%$search%";
            $params['s2'] = "%$search%";
            $params['s3'] = "%$search%";
            $params['s4'] = "%$search%";
        }

        $whereSql = implode(" AND ", $where);
        $sql = "SELECT COUNT(*) FROM census c 
                LEFT JOIN lgd_village l ON (c.town_village_code = l.census_2011_code OR l.census_2011_code LIKE CONCAT('%', c.town_village_code, '%')) 
                WHERE $whereSql";

        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return intval($stmt->fetchColumn());
        // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
        return 0;
    }
}

function getNearbyCensusVillages($blockName, $excludeCode, $limit = 6) {
    $db = getDB();
    if (!$db) return [];

    try {
        $stmt = $db->prepare("SELECT c.*, l.name_hindi, l.block AS block_name, l.village_lgd_code 
            FROM census c 
            LEFT JOIN lgd_village l ON c.town_village_code = l.census_2011_code 
            WHERE c.level = 'VILLAGE' AND (l.block = :block OR l.block LIKE :block_like) AND c.town_village_code != :exc 
            ORDER BY RAND() 
            LIMIT " . intval($limit));
        $stmt->execute([
            'block' => $blockName ?: 'Amnour',
            'block_like' => "%" . ($blockName ?: 'Amnour') . "%",
            'exc' => $excludeCode
        ]);
        $rows = $stmt->fetchAll();
        foreach ($rows as &$r) {
            $r['unique_slug'] = getVillageUniqueSlug($r['name'], $r['town_village_code']);
            $r['slug'] = $r['unique_slug'];
        }
        return $rows;
        // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
        return [];
    }
}

// --- HALKA & REVENUE VILLAGE FUNCTIONS ---

function getHalkaRecords($block = null, $search = null, $limit = 24, $offset = 0) {
    $db = getDB();
    if (!$db) return [];

    try {
        $where = ["1=1"];
        $params = [];

        if (!empty($block)) {
            $where[] = "(block = :b1 OR block LIKE :b2)";
            $params['b1'] = $block;
            $params['b2'] = "%$block%";
        }

        if (!empty($search)) {
            $where[] = "(mauja_name LIKE :s1 OR halka_name LIKE :s2 OR mauja_english LIKE :s6 OR halka_english LIKE :s7 OR mauja_code LIKE :s3 OR halka_code = :s4 OR block LIKE :s5)";
            $params['s1'] = "%$search%";
            $params['s2'] = "%$search%";
            $params['s6'] = "%$search%";
            $params['s7'] = "%$search%";
            $params['s3'] = "%$search%";
            $params['s4'] = is_numeric($search) ? intval($search) : -1;
            $params['s5'] = "%$search%";
        }

        $whereSql = implode(" AND ", $where);
        $sql = "SELECT * FROM halka 
                WHERE $whereSql 
                ORDER BY block ASC, halka_code ASC, mauja_name ASC 
                LIMIT " . intval($limit) . " OFFSET " . intval($offset);

        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
        // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
        error_log("Error fetching halka records: " . $e->getMessage());
        return [];
    }
}

function getTotalHalkaCount($block = null, $search = null) {
    $db = getDB();
    if (!$db) return 0;

    try {
        $where = ["1=1"];
        $params = [];

        if (!empty($block)) {
            $where[] = "(block = :b1 OR block LIKE :b2)";
            $params['b1'] = $block;
            $params['b2'] = "%$block%";
        }

        if (!empty($search)) {
            $where[] = "(mauja_name LIKE :s1 OR halka_name LIKE :s2 OR mauja_english LIKE :s6 OR halka_english LIKE :s7 OR mauja_code LIKE :s3 OR halka_code = :s4 OR block LIKE :s5)";
            $params['s1'] = "%$search%";
            $params['s2'] = "%$search%";
            $params['s6'] = "%$search%";
            $params['s7'] = "%$search%";
            $params['s3'] = "%$search%";
            $params['s4'] = is_numeric($search) ? intval($search) : -1;
            $params['s5'] = "%$search%";
        }

        $whereSql = implode(" AND ", $where);
        $sql = "SELECT COUNT(*) FROM halka WHERE $whereSql";

        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return intval($stmt->fetchColumn());
        // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
        return 0;
    }
}

function getHalkaBlocks() {
    $db = getDB();
    if (!$db) return [];
    try {
        return $db->query("SELECT DISTINCT block FROM halka ORDER BY block ASC")->fetchAll(PDO::FETCH_COLUMN);
        // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
        return [];
    }
}

function getHalkaStats() {
    $db = getDB();
    if (!$db) return ['maujas' => 0, 'halkas' => 0, 'blocks' => 0];
    try {
        $maujas = $db->query("SELECT COUNT(*) FROM halka")->fetchColumn();
        $halkas = $db->query("SELECT COUNT(DISTINCT CONCAT(block, '-', halka_code)) FROM halka")->fetchColumn();
        $blocks = $db->query("SELECT COUNT(DISTINCT block) FROM halka")->fetchColumn();
        return [
            'maujas' => intval($maujas),
            'halkas' => intval($halkas),
            'blocks' => intval($blocks)
        ];
        // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
        return ['maujas' => 0, 'halkas' => 0, 'blocks' => 0];
    }
}

// -------------------------------------------------------------
// PUBLIC USER AUTHENTICATION & DASHBOARD FUNCTIONS
// -------------------------------------------------------------

function ensureUsersTable() {
    $db = getDB();
    if (!$db) return;
    try {
        $db->exec("CREATE TABLE IF NOT EXISTS `users` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `full_name` VARCHAR(100) NOT NULL,
            `mobile` VARCHAR(20) NOT NULL UNIQUE,
            `whatsapp` VARCHAR(20) DEFAULT NULL,
            `email` VARCHAR(100) DEFAULT NULL,
            `password_hash` VARCHAR(255) NOT NULL,
            `business_name` VARCHAR(150) DEFAULT NULL,
            `designation` VARCHAR(100) DEFAULT NULL,
            `block_id` INT DEFAULT NULL,
            `panchayat_id` INT DEFAULT NULL,
            `village_id` INT DEFAULT NULL,
            `address` TEXT DEFAULT NULL,
            `pincode` VARCHAR(10) DEFAULT NULL,
            `profile_image` VARCHAR(255) DEFAULT NULL,
            `bio` TEXT DEFAULT NULL,
            `status` ENUM('ACTIVE','INACTIVE','SUSPENDED') DEFAULT 'ACTIVE',
            `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
            `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        // Add missing columns dynamically
        $cols = $db->query("SHOW COLUMNS FROM `users`")->fetchAll(PDO::FETCH_COLUMN);
        
        $newColumns = [
            'whatsapp' => "VARCHAR(20) DEFAULT NULL",
            'business_name' => "VARCHAR(150) DEFAULT NULL",
            'designation' => "VARCHAR(100) DEFAULT NULL",
            'panchayat_id' => "INT DEFAULT NULL",
            'village_id' => "INT DEFAULT NULL",
            'pincode' => "VARCHAR(10) DEFAULT NULL",
            'profile_image' => "VARCHAR(255) DEFAULT NULL",
            'bio' => "TEXT DEFAULT NULL",
            // Newly requested fields
            'name' => "VARCHAR(150) DEFAULT NULL",
            'mobile_status' => "VARCHAR(20) DEFAULT 'UNVERIFIED'",
            'mobile_visibility' => "VARCHAR(20) DEFAULT 'PUBLIC'",
            'email_status' => "VARCHAR(20) DEFAULT 'UNVERIFIED'",
            'email_visibility' => "VARCHAR(20) DEFAULT 'PUBLIC'",
            'password' => "VARCHAR(255) DEFAULT NULL",
            'token' => "VARCHAR(255) DEFAULT NULL",
            'type' => "VARCHAR(50) DEFAULT 'USER'",
            'address_visibility' => "VARCHAR(20) DEFAULT 'PUBLIC'",
            'state_code' => "VARCHAR(20) DEFAULT NULL",
            'district_code' => "VARCHAR(20) DEFAULT NULL",
            'dob' => "DATE DEFAULT NULL",
            'r_name' => "VARCHAR(150) DEFAULT NULL",
            'education' => "VARCHAR(150) DEFAULT NULL",
            'gender' => "VARCHAR(20) DEFAULT NULL",
            'public_url' => "VARCHAR(255) DEFAULT NULL",
            'counter' => "INT DEFAULT 0",
            'univ_code' => "VARCHAR(50) DEFAULT NULL",
            'college_code' => "VARCHAR(50) DEFAULT NULL",
            'about' => "TEXT DEFAULT NULL",
            'photo' => "VARCHAR(255) DEFAULT NULL",
            'id_proof' => "VARCHAR(255) DEFAULT NULL",
            'wallet' => "DECIMAL(10,2) DEFAULT 0.00",
            'created_by' => "INT DEFAULT 0",
            'updated_by' => "INT DEFAULT 0",
            'plan_type' => "VARCHAR(50) DEFAULT NULL",
            'plan_expiry' => "DATETIME DEFAULT NULL",
            'languages' => "VARCHAR(255) DEFAULT NULL",
            'otp_code' => "VARCHAR(20) DEFAULT NULL",
            'otp_expiry' => "DATETIME DEFAULT NULL",
            'linkedin' => "VARCHAR(255) DEFAULT NULL",
            'twitter' => "VARCHAR(255) DEFAULT NULL",
            'facebook' => "VARCHAR(255) DEFAULT NULL",
            'instagram' => "VARCHAR(255) DEFAULT NULL",
            'google_maps_link' => "TEXT DEFAULT NULL",
            'username_handle' => "VARCHAR(50) DEFAULT NULL",
            'profession_category' => "VARCHAR(100) DEFAULT NULL",
            'specialization' => "VARCHAR(255) DEFAULT NULL",
            'experience_years' => "VARCHAR(50) DEFAULT NULL",
            'office_hours' => "VARCHAR(150) DEFAULT NULL",
            'profile_visibility' => "VARCHAR(20) DEFAULT 'PUBLIC'",
            'category_id' => "INT DEFAULT NULL",
            'subcategory_id' => "INT DEFAULT NULL"
        ];

        foreach ($newColumns as $col => $def) {
            if (!in_array($col, $cols)) {
                $db->exec("ALTER TABLE `users` ADD COLUMN `$col` $def");
            }
        }
        // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
        error_log("Error creating/altering users table: " . $e->getMessage());
    }
}

function isUserLoggedIn() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    return !empty($_SESSION['user_id']);
}

function getLoggedInUser() {
    if (!isUserLoggedIn()) return null;
    $db = getDB();
    if (!$db) return null;

    try {
        $stmt = $db->prepare("SELECT u.*, b.name as block_name, b.hindi_name as block_hindi FROM users u LEFT JOIN blocks b ON u.block_id = b.id WHERE u.id = :id LIMIT 1");
        $stmt->execute(['id' => $_SESSION['user_id']]);
        $user = $stmt->fetch();
        if ($user) return $user;
        // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
        error_log("getLoggedInUser error: " . $e->getMessage());
    }

    try {
        $stmt = $db->prepare("SELECT * FROM users WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $_SESSION['user_id']]);
        return $stmt->fetch() ?: null;
        // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
        return null;
    }
}

/**
 * Calculate user profile completion percentage (% wise) and itemized breakdown
 *
 * @param array|null $user User record from database
 * @return array Profile completion metrics, checklist items, and tier status
 */
function getUserProfileCompletionDetails($user) {
    if (!$user || !is_array($user)) {
        return [
            'percentage' => 0,
            'completed_count' => 0,
            'total_count' => 10,
            'color' => 'danger',
            'progress_class' => 'bg-danger',
            'badge_class' => 'bg-danger text-white',
            'status' => 'Incomplete',
            'status_hi' => 'अपूर्ण',
            'level' => 'Beginner',
            'level_hi' => 'शुरुआती',
            'items' => [],
            'missing_items' => [],
            'completed_items' => []
        ];
    }

    $items = [
        [
            'id' => 'full_name',
            'title' => 'Full Name',
            'title_hi' => 'पूरा नाम',
            'weight' => 10,
            'completed' => !empty(trim((string)($user['full_name'] ?? ($user['name'] ?? '')))),
            'icon' => 'bi-person',
            'hint' => 'Add your display name',
            'hint_hi' => 'अपना पूरा नाम दर्ज करें',
            'field_id' => 'full_name'
        ],
        [
            'id' => 'profile_image',
            'title' => 'Profile Photo',
            'title_hi' => 'प्रोफ़ाइल फोटो',
            'weight' => 15,
            'completed' => (!empty($user['profile_image']) && (file_exists(__DIR__ . '/../' . $user['profile_image']) || file_exists(__DIR__ . '/../../' . $user['profile_image']))) || (!empty($user['photo']) && file_exists(__DIR__ . '/../' . $user['photo'])),
            'icon' => 'bi-camera',
            'hint' => 'Upload a professional photo or avatar',
            'hint_hi' => 'अपनी प्रोफ़ाइल फोटो या अवतार अपलोड करें',
            'field_id' => 'profile_image_file'
        ],
        [
            'id' => 'mobile',
            'title' => 'Mobile Number',
            'title_hi' => 'मोबाइल नंबर',
            'weight' => 10,
            'completed' => !empty(preg_replace('/[^0-9]/', '', (string)($user['mobile'] ?? ''))),
            'icon' => 'bi-phone',
            'hint' => 'Add primary contact mobile number',
            'hint_hi' => 'संपर्क मोबाइल नंबर जोड़ें',
            'field_id' => 'mobile'
        ],
        [
            'id' => 'email',
            'title' => 'Email Address',
            'title_hi' => 'ईमेल पता',
            'weight' => 10,
            'completed' => !empty(filter_var($user['email'] ?? '', FILTER_VALIDATE_EMAIL)),
            'icon' => 'bi-envelope',
            'hint' => 'Email for inquiry alerts and notifications',
            'hint_hi' => 'पूछताछ और सूचनाओं के लिए ईमेल पता',
            'field_id' => 'email'
        ],
        [
            'id' => 'username_handle',
            'title' => 'Username Handle (@)',
            'title_hi' => 'यूजरनेम हैंडल (@)',
            'weight' => 10,
            'completed' => !empty(trim((string)($user['username_handle'] ?? ''))),
            'icon' => 'bi-at',
            'hint' => 'Claim your unique @handle profile URL',
            'hint_hi' => 'अपना विशिष्ट @handle लिंक सेट करें',
            'field_id' => 'username_handle'
        ],
        [
            'id' => 'designation',
            'title' => 'Designation & Business',
            'title_hi' => 'पद या व्यवसाय का नाम',
            'weight' => 10,
            'completed' => !empty(trim((string)($user['designation'] ?? ''))) || !empty(trim((string)($user['business_name'] ?? ''))),
            'icon' => 'bi-briefcase',
            'hint' => 'Specify your role, profession, or business',
            'hint_hi' => 'अपना पद, पेशा या व्यवसाय का नाम दर्ज करें',
            'field_id' => 'designation'
        ],
        [
            'id' => 'profession_category',
            'title' => 'Professional Subcategory Role',
            'title_hi' => 'पेशेवर उप-श्रेणी (Subcategory)',
            'weight' => 10,
            'completed' => !empty($user['subcategory_id']) && intval($user['subcategory_id']) > 0,
            'icon' => 'bi-tags',
            'hint' => 'Select professional subcategory / role from dropdown',
            'hint_hi' => 'ड्रॉपडाउन से अपनी पेशेवर उप-श्रेणी चुनें',
            'field_id' => 'subcategory_id'
        ],
        [
            'id' => 'bio',
            'title' => 'Bio & About Us',
            'title_hi' => 'बायो / परिचय विवरण',
            'weight' => 10,
            'completed' => (!empty(trim((string)($user['bio'] ?? ''))) && strlen(trim((string)$user['bio'])) >= 10) || (!empty(trim((string)($user['about'] ?? ''))) && strlen(trim((string)$user['about'])) >= 10),
            'icon' => 'bi-card-text',
            'hint' => 'Write a short bio or introduction',
            'hint_hi' => 'अपने बारे में संक्षिप्त परिचय या बायो लिखें',
            'field_id' => 'bio'
        ],
        [
            'id' => 'location',
            'title' => 'Block & Office Address',
            'title_hi' => 'प्रखंड व कार्यालय पता',
            'weight' => 10,
            'completed' => (!empty($user['block_id']) || !empty($user['block_name'])) && (!empty(trim((string)($user['address'] ?? ''))) || !empty(trim((string)($user['pincode'] ?? '')))),
            'icon' => 'bi-geo-alt',
            'hint' => 'Select Saran Block and provide address/pincode',
            'hint_hi' => 'सारण का प्रखंड और पता या पिनकोड भरें',
            'field_id' => 'block_id'
        ],
        [
            'id' => 'social_links',
            'title' => 'WhatsApp & Social Links',
            'title_hi' => 'व्हाट्सएप व सोशल लिंक',
            'weight' => 5,
            'completed' => !empty(trim((string)($user['whatsapp'] ?? ''))) || !empty(trim((string)($user['facebook'] ?? ''))) || !empty(trim((string)($user['instagram'] ?? ''))) || !empty(trim((string)($user['linkedin'] ?? ''))) || !empty(trim((string)($user['twitter'] ?? ''))) || !empty(trim((string)($user['google_maps_link'] ?? ''))) || !empty(trim((string)($user['public_url'] ?? ''))),
            'icon' => 'bi-share',
            'hint' => 'Add WhatsApp or social media handles',
            'hint_hi' => 'व्हाट्सएप या सोशल मीडिया लिंक जोड़ें',
            'field_id' => 'whatsapp'
        ]
    ];

    $totalWeight = 0;
    $earnedWeight = 0;
    $completedCount = 0;
    $missingItems = [];
    $completedItems = [];

    foreach ($items as $item) {
        $totalWeight += $item['weight'];
        if ($item['completed']) {
            $earnedWeight += $item['weight'];
            $completedCount++;
            $completedItems[] = $item;
        } else {
            $missingItems[] = $item;
        }
    }

    $percentage = ($totalWeight > 0) ? min(100, max(0, round(($earnedWeight / $totalWeight) * 100))) : 0;

    if ($percentage >= 90) {
        $color = 'success';
        $progress_class = 'bg-success';
        $badge_class = 'bg-success text-white';
        $status = 'All-Star Complete';
        $status_hi = 'उत्कृष्ट (पूर्ण)';
        $level = 'All-Star';
        $level_hi = 'ऑल-स्टार';
    } elseif ($percentage >= 70) {
        $color = 'info';
        $progress_class = 'bg-info text-dark';
        $badge_class = 'bg-info text-dark';
        $status = 'Advanced Profile';
        $status_hi = 'उन्नत प्रोफ़ाइल';
        $level = 'Advanced';
        $level_hi = 'उन्नत';
    } elseif ($percentage >= 40) {
        $color = 'warning';
        $progress_class = 'bg-warning text-dark';
        $badge_class = 'bg-warning text-dark';
        $status = 'Intermediate';
        $status_hi = 'मध्यम प्रोफ़ाइल';
        $level = 'Intermediate';
        $level_hi = 'मध्यम';
    } else {
        $color = 'danger';
        $progress_class = 'bg-danger text-white';
        $badge_class = 'bg-danger text-white';
        $status = 'Basic / Incomplete';
        $status_hi = 'अपूर्ण प्रोफ़ाइल';
        $level = 'Beginner';
        $level_hi = 'शुरुआती';
    }

    return [
        'percentage' => $percentage,
        'completed_count' => $completedCount,
        'total_count' => count($items),
        'color' => $color,
        'progress_class' => $progress_class,
        'badge_class' => $badge_class,
        'status' => $status,
        'status_hi' => $status_hi,
        'level' => $level,
        'level_hi' => $level_hi,
        'items' => $items,
        'missing_items' => $missingItems,
        'completed_items' => $completedItems
    ];
}


function registerPublicUser($fullName, $mobile, $password, $email = '', $blockId = null, $address = '', $stateCode = null, $districtCode = null, $villageId = null, $usernameHandle = '') {
    $db = getDB();
    if (!$db) {
        return ['success' => false, 'message' => 'Database connection failed.'];
    }

    ensureUsersTable();

    $fullName = sanitizeInput($fullName);
    $mobile = preg_replace('/[^0-9]/', '', $mobile);
    $email = sanitizeInput($email);
    $address = sanitizeInput($address);
    $stateCode = !empty($stateCode) ? sanitizeInput($stateCode) : null;
    $districtCode = !empty($districtCode) ? sanitizeInput($districtCode) : null;

    if (empty($fullName)) {
        return ['success' => false, 'message' => 'Full name is required.'];
    }

    if (strlen($mobile) < 10) {
        return ['success' => false, 'message' => 'Please enter a valid 10-digit mobile number.'];
    }

    if (strlen($password) < 6) {
        return ['success' => false, 'message' => 'Password must be at least 6 characters long.'];
    }

    // Process & validate Username / Handle (@username)
    $cleanHandle = ltrim(trim($usernameHandle), '@');
    if (!empty($cleanHandle)) {
        if (!preg_match('/^[a-zA-Z0-9_]{3,30}$/', $cleanHandle)) {
            return ['success' => false, 'message' => 'Username handle must be 3-30 characters long and contain only letters, numbers, and underscores.'];
        }
        $chkHandle = $db->prepare("SELECT id FROM users WHERE LOWER(username_handle) = LOWER(:h1) OR LOWER(username_handle) = LOWER(:h2) LIMIT 1");
        $chkHandle->execute([
            'h1' => $cleanHandle,
            'h2' => '@' . $cleanHandle
        ]);
        if ($chkHandle->fetch()) {
            return ['success' => false, 'message' => 'The username @' . htmlspecialchars($cleanHandle) . ' is already taken. Please choose another username.'];
        }
        $finalHandle = '@' . strtolower($cleanHandle);
    } else {
        // Auto-generate candidate handle from full name
        $baseHandle = preg_replace('/[^a-zA-Z0-9_]/', '', str_replace(' ', '_', strtolower($fullName)));
        if (empty($baseHandle)) {
            $baseHandle = 'user';
        }
        $candidate = substr($baseHandle, 0, 20);
        $chkHandle = $db->prepare("SELECT id FROM users WHERE LOWER(username_handle) = LOWER(:h1) OR LOWER(username_handle) = LOWER(:h2) LIMIT 1");
        $chkHandle->execute([
            'h1' => $candidate,
            'h2' => '@' . $candidate
        ]);
        if ($chkHandle->fetch()) {
            $candidate .= rand(100, 999);
        }
        $finalHandle = '@' . strtolower($candidate);
    }

    try {
        // Check if mobile already exists
        $stmt = $db->prepare("SELECT id FROM users WHERE mobile = :mobile LIMIT 1");
        $stmt->execute(['mobile' => $mobile]);
        if ($stmt->fetch()) {
            return ['success' => false, 'message' => 'This mobile number is already registered. Please login.'];
        }

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        $numericBlockId = (is_numeric($blockId) && intval($blockId) > 0) ? intval($blockId) : null;
        $numericVillageId = (is_numeric($villageId) && intval($villageId) > 0) ? intval($villageId) : null;

        $stmt = $db->prepare("INSERT INTO users (full_name, name, username_handle, mobile, email, password_hash, block_id, village_id, address, state_code, district_code) VALUES (:name, :name_val, :handle, :mobile, :email, :pass, :block, :village, :address, :state, :district)");
        $stmt->execute([
            'name' => $fullName,
            'name_val' => $fullName,
            'handle' => $finalHandle,
            'mobile' => $mobile,
            'email' => !empty($email) ? $email : null,
            'pass' => $passwordHash,
            'block' => $numericBlockId,
            'village' => $numericVillageId,
            'address' => !empty($address) ? $address : null,
            'state' => $stateCode,
            'district' => $districtCode
        ]);

        $userId = $db->lastInsertId();

        // Send registration SMS via gateway
        require_once __DIR__ . '/sms_helper.php';
        if (function_exists('sendOTP')) {
            sendOTP($mobile, $fullName, $password);
        } elseif (function_exists('send_registration_sms')) {
            send_registration_sms($mobile, $fullName, $password);
        }

        // Auto Login user
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION['user_id'] = $userId;
        $_SESSION['user_name'] = $fullName;
        $_SESSION['user_mobile'] = $mobile;
        $_SESSION['user_handle'] = $finalHandle;

        return ['success' => true, 'message' => 'Registration successful! Welcome to Saran Index.', 'user_id' => $userId];
        // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
        error_log("Registration error: " . $e->getMessage());
        return ['success' => false, 'message' => 'An error occurred during registration. Please try again.'];
    }
}

function findUserByIdentifier($identifier) {
    $db = getDB();
    if (!$db) return null;
    ensureUsersTable();

    $input = sanitizeInput($identifier);
    if (empty($input)) return null;

    $cleanMobile = preg_replace('/[^0-9]/', '', $input);
    $mobile10 = (strlen($cleanMobile) >= 10) ? substr($cleanMobile, -10) : $cleanMobile;
    $cleanHandle = ltrim($input, '@');

    try {
        $where = [];
        $params = [];

        if (!empty($cleanMobile) && strlen($cleanMobile) >= 10) {
            $where[] = "mobile = :m_raw";
            $params['m_raw'] = $cleanMobile;

            $where[] = "mobile = :m_10";
            $params['m_10'] = $mobile10;

            $where[] = "RIGHT(mobile, 10) = :m_right";
            $params['m_right'] = $mobile10;
        }

        $where[] = "email = :email";
        $params['email'] = $input;

        $where[] = "LOWER(username_handle) = LOWER(:h_raw)";
        $params['h_raw'] = $input;

        $where[] = "LOWER(username_handle) = LOWER(:h_clean)";
        $params['h_clean'] = $cleanHandle;

        $where[] = "LOWER(username_handle) = LOWER(:h_at)";
        $params['h_at'] = '@' . $cleanHandle;

        $sql = "SELECT * FROM users WHERE (" . implode(" OR ", $where) . ") LIMIT 1";
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
        // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
        error_log("findUserByIdentifier error: " . $e->getMessage());
        return null;
    }
}

function loginPublicUser($mobileOrEmail, $password) {
    $db = getDB();
    if (!$db) {
        return ['success' => false, 'message' => 'Database connection error.'];
    }

    ensureUsersTable();

    $input = sanitizeInput($mobileOrEmail);
    $cleanMobile = preg_replace('/[^0-9]/', '', $input);
    $mobile10 = (strlen($cleanMobile) >= 10) ? substr($cleanMobile, -10) : $cleanMobile;
    $cleanHandle = ltrim($input, '@');

    if (empty($input) || empty($password)) {
        return ['success' => false, 'message' => 'Please enter your mobile number, email, or username and password.'];
    }

    try {
        $sql = "SELECT * FROM users WHERE ";
        $where = [];
        $params = [];

        if (!empty($cleanMobile) && strlen($cleanMobile) >= 10) {
            $where[] = "mobile = :m_raw";
            $params['m_raw'] = $cleanMobile;

            $where[] = "mobile = :m_10";
            $params['m_10'] = $mobile10;

            $where[] = "RIGHT(mobile, 10) = :m_right";
            $params['m_right'] = $mobile10;
        }

        $where[] = "email = :email";
        $params['email'] = $input;

        $where[] = "LOWER(username_handle) = LOWER(:h_raw)";
        $params['h_raw'] = $input;

        $where[] = "LOWER(username_handle) = LOWER(:h_clean)";
        $params['h_clean'] = $cleanHandle;

        $where[] = "LOWER(username_handle) = LOWER(:h_at)";
        $params['h_at'] = '@' . $cleanHandle;

        $sql .= "(" . implode(" OR ", $where) . ") LIMIT 1";

        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            return ['success' => false, 'message' => 'No account found with this mobile number, email, or username.'];
        }

        if (isset($user['status']) && strtoupper($user['status']) !== 'ACTIVE') {
            return ['success' => false, 'message' => 'Your account status is ' . htmlspecialchars($user['status']) . '. Please contact support.'];
        }

        // Verify password with fallbacks
        $isPasswordValid = false;
        if (!empty($user['password_hash']) && password_verify($password, $user['password_hash'])) {
            $isPasswordValid = true;
        } elseif (!empty($user['password']) && password_verify($password, $user['password'])) {
            $isPasswordValid = true;
        } elseif (!empty($user['password_hash']) && ($password === $user['password_hash'] || md5($password) === $user['password_hash'])) {
            $isPasswordValid = true;
            // Upgrade legacy password to password_hash
            $newHash = password_hash($password, PASSWORD_DEFAULT);
            $db->prepare("UPDATE users SET password_hash = :hash WHERE id = :id")->execute(['hash' => $newHash, 'id' => $user['id']]);
        } elseif (!empty($user['password']) && ($password === $user['password'] || md5($password) === $user['password'])) {
            $isPasswordValid = true;
            // Upgrade legacy password to password_hash
            $newHash = password_hash($password, PASSWORD_DEFAULT);
            $db->prepare("UPDATE users SET password_hash = :hash WHERE id = :id")->execute(['hash' => $newHash, 'id' => $user['id']]);
        }

        if (!$isPasswordValid) {
            return ['success' => false, 'message' => 'Incorrect password. Please try again.'];
        }

        // Set session
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = !empty($user['full_name']) ? $user['full_name'] : ($user['name'] ?? 'User');
        $_SESSION['user_mobile'] = $user['mobile'];

        return ['success' => true, 'message' => 'Login successful!', 'user' => $user];
        // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
        error_log("Login error: " . $e->getMessage());
        return ['success' => false, 'message' => 'An error occurred while logging in.'];
    }
}

function logoutPublicUser() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    unset($_SESSION['user_id']);
    unset($_SESSION['user_name']);
    unset($_SESSION['user_mobile']);
    unset($_SESSION['otp_code']);
    unset($_SESSION['otp_expiry']);
    unset($_SESSION['otp_mobile']);
    unset($_SESSION['otp_verified']);
    unset($_SESSION['pwd_reset_step']);
    unset($_SESSION['reset_mobile']);
    unset($_SESSION['reset_user_name']);
}

function getUserListings($mobileOrUserId) {
    $db = getDB();
    if (!$db) return [];

    $userId = 0;
    $mobile = '';
    $email = '';

    if (is_numeric($mobileOrUserId) && intval($mobileOrUserId) > 0 && strlen((string)$mobileOrUserId) < 10) {
        $userId = intval($mobileOrUserId);
        try {
            $uStmt = $db->prepare("SELECT mobile, email FROM users WHERE id = ? LIMIT 1");
            $uStmt->execute([$userId]);
            $uRow = $uStmt->fetch(PDO::FETCH_ASSOC);
            if ($uRow) {
                $mobile = trim($uRow['mobile'] ?? '');
                $email = trim($uRow['email'] ?? '');
            }
        } catch (Exception $e) {}
    } else {
        $rawInput = trim((string)$mobileOrUserId);
        $digitsOnly = preg_replace('/[^0-9]/', '', $rawInput);
        if (!empty($digitsOnly)) {
            $m10In = (strlen($digitsOnly) >= 10) ? substr($digitsOnly, -10) : $digitsOnly;
            try {
                $uStmt = $db->prepare("SELECT id, mobile, email FROM users WHERE id = ? OR mobile = ? OR mobile LIKE ? LIMIT 1");
                $uStmt->execute([
                    is_numeric($rawInput) ? intval($rawInput) : 0,
                    $rawInput,
                    '%' . $m10In . '%'
                ]);
                $userRow = $uStmt->fetch(PDO::FETCH_ASSOC);
                if ($userRow) {
                    $userId = intval($userRow['id']);
                    $mobile = trim($userRow['mobile'] ?? '');
                    $email = trim($userRow['email'] ?? '');
                }
            } catch (Exception $e) {}
        }
    }

    $rawDigits = preg_replace('/[^0-9]/', '', $mobile);
    $cleanMobile = (strlen($rawDigits) >= 10) ? substr($rawDigits, -10) : $rawDigits;

    if ($userId <= 0 && empty($cleanMobile)) return [];

    // Auto-heal unassigned listings with matching mobile or user_id
    if ($userId > 0 && !empty($cleanMobile)) {
        try {
            $db->prepare("UPDATE listings SET user_id = ? WHERE (user_id IS NULL OR user_id = 0) AND (mobile = ? OR mobile LIKE ?)")
               ->execute([$userId, $mobile, '%' . $cleanMobile . '%']);
        } catch (Exception $e) {}
    }

    try {
        // Collect listings matching user_id, mobile, or email
        $whereClauses = [];
        $params = [];

        if ($userId > 0) {
            $whereClauses[] = "l.user_id = ?";
            $params[] = $userId;
        }
        if (!empty($mobile)) {
            $whereClauses[] = "l.mobile = ?";
            $params[] = $mobile;
        }
        if (!empty($cleanMobile) && $cleanMobile !== $mobile) {
            $whereClauses[] = "l.mobile LIKE ?";
            $params[] = '%' . $cleanMobile . '%';
        }
        if (!empty($email)) {
            $whereClauses[] = "l.email = ?";
            $params[] = $email;
        }

        $whereSql = implode(' OR ', $whereClauses);

        $sql = "SELECT l.*, 
                       c.name AS category_name, 
                       b.name AS block_name,
                       cl.id AS claim_id,
                       cl.status AS claim_status,
                       cl.role_title AS claim_role
                FROM listings l
                LEFT JOIN categories c ON l.category_id = c.id
                LEFT JOIN blocks b ON l.block_id = b.id
                LEFT JOIN claims cl ON l.id = cl.listing_id
                WHERE {$whereSql}
                ORDER BY l.id DESC";

        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Deduplicate in PHP
        $uniqueListings = [];
        $seenIds = [];
        foreach ($rows as $row) {
            if (!isset($seenIds[$row['id']])) {
                $seenIds[$row['id']] = true;
                $uniqueListings[] = $row;
            }
        }
        return $uniqueListings;
    } catch (Exception $e) {
        error_log("getUserListings query error: " . $e->getMessage());

        // Simple fallback query
        try {
            if ($userId > 0) {
                $stmtF = $db->prepare("SELECT l.*, c.name AS category_name, b.name AS block_name FROM listings l LEFT JOIN categories c ON l.category_id = c.id LEFT JOIN blocks b ON l.block_id = b.id WHERE l.user_id = ? ORDER BY l.id DESC");
                $stmtF->execute([$userId]);
                return $stmtF->fetchAll(PDO::FETCH_ASSOC);
            }
        } catch (Exception $ex) {}
    }

    return [];
}

function updateUserProfile($userId, $fullName, $email = '', $blockId = null, $address = '', $newPassword = '', $whatsapp = '', $businessName = '', $designation = '', $pincode = '', $panchayatId = null, $villageId = null, $bio = '') {
    if (is_array($fullName)) {
        return updateProfessionalUserProfile($userId, $fullName);
    }

    $db = getDB();
    if (!$db) {
        return ['success' => false, 'message' => 'Database connection error.'];
    }

    ensureUsersTable();

    $fullName = sanitizeInput($fullName);
    $email = sanitizeInput($email);
    $address = sanitizeInput($address);
    $whatsapp = preg_replace('/[^0-9]/', '', $whatsapp);
    $businessName = sanitizeInput($businessName);
    $designation = sanitizeInput($designation);
    $pincode = sanitizeInput($pincode);
    $bio = sanitizeInput($bio);

    if (empty($fullName)) {
        return ['success' => false, 'message' => 'Full name cannot be empty.'];
    }

    try {
        $params = [
            'name' => $fullName,
            'wa' => !empty($whatsapp) ? $whatsapp : null,
            'email' => !empty($email) ? $email : null,
            'bname' => !empty($businessName) ? $businessName : null,
            'desig' => !empty($designation) ? $designation : null,
            'block' => !empty($blockId) ? intval($blockId) : null,
            'panchayat' => !empty($panchayatId) ? intval($panchayatId) : null,
            'village' => !empty($villageId) ? intval($villageId) : null,
            'address' => !empty($address) ? $address : null,
            'pin' => !empty($pincode) ? $pincode : null,
            'bio' => !empty($bio) ? $bio : null,
            'id' => intval($userId)
        ];

        if (!empty($newPassword)) {
            if (strlen($newPassword) < 6) {
                return ['success' => false, 'message' => 'New password must be at least 6 characters long.'];
            }
            $params['pass'] = password_hash($newPassword, PASSWORD_DEFAULT);
            $stmt = $db->prepare("UPDATE users SET full_name = :name, whatsapp = :wa, email = :email, business_name = :bname, designation = :desig, block_id = :block, panchayat_id = :panchayat, village_id = :village, address = :address, pincode = :pin, bio = :bio, password_hash = :pass WHERE id = :id");
        } else {
            $stmt = $db->prepare("UPDATE users SET full_name = :name, whatsapp = :wa, email = :email, business_name = :bname, designation = :desig, block_id = :block, panchayat_id = :panchayat, village_id = :village, address = :address, pincode = :pin, bio = :bio WHERE id = :id");
        }

        $stmt->execute($params);

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION['user_name'] = $fullName;

        return ['success' => true, 'message' => 'Profile updated successfully!'];
        // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
        error_log("Update user error: " . $e->getMessage());
        return ['success' => false, 'message' => 'Failed to update profile. Please try again.'];
    }
}

function generateMobileOTP($mobile, $userName = 'User') {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $cleanMobile = preg_replace('/[^0-9]/', '', $mobile);
    if (strlen($cleanMobile) >= 10) {
        $cleanMobile = substr($cleanMobile, -10);
    }
    $otp = sprintf("%06d", rand(100000, 999999));

    $_SESSION['otp_mobile'] = $cleanMobile;
    $_SESSION['otp_code']   = $otp;
    $_SESSION['otp_expiry'] = time() + (10 * 60); // 10 minutes

    // Log OTP for debugging/development
    error_log("OTP generated for +91 {$cleanMobile}: {$otp}");

    // Dispatch SMS via SMS Gateway
    require_once __DIR__ . '/sms_helper.php';
    if (function_exists('sendOTP')) {
        sendOTP($cleanMobile, $userName, $otp);
    } elseif (function_exists('send_registration_sms')) {
        send_registration_sms($cleanMobile, $userName, $otp);
    }

    return $otp;
}

function verifyMobileOTP($mobile, $inputOtp) {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $cleanMobile = preg_replace('/[^0-9]/', '', (string)$mobile);
    if (strlen($cleanMobile) >= 10) {
        $cleanMobile = substr($cleanMobile, -10);
    }

    $sessionMobile = preg_replace('/[^0-9]/', '', (string)($_SESSION['otp_mobile'] ?? ''));
    if (strlen($sessionMobile) >= 10) {
        $sessionMobile = substr($sessionMobile, -10);
    }

    $sessionOtp = (string)($_SESSION['otp_code'] ?? '');
    $expiry     = (int)($_SESSION['otp_expiry'] ?? 0);

    if (empty($sessionOtp) || time() > $expiry) {
        return ['success' => false, 'message' => 'OTP has expired. Please request a new OTP.'];
    }

    if (!empty($sessionMobile) && !empty($cleanMobile) && $cleanMobile !== $sessionMobile) {
        return ['success' => false, 'message' => 'Mobile number mismatch. Please request OTP again.'];
    }

    if (trim((string)$inputOtp) !== trim($sessionOtp)) {
        return ['success' => false, 'message' => 'Invalid OTP code entered. Please check and try again.'];
    }

    // OTP verified
    unset($_SESSION['otp_code']);
    unset($_SESSION['otp_expiry']);

    return ['success' => true, 'message' => 'Mobile number verified successfully!'];
}

function generateCategoryParagraph($category, $subcategories, $isHindi = false) {
    if (empty($category) || empty($subcategories)) return '';

    $catName = $isHindi ? (!empty($category['hindi_name']) ? $category['hindi_name'] : $category['name']) : $category['name'];

    $profNames = [];
    $bizNames = [];
    $allKeywords = [];

    foreach ($subcategories as $sc) {
        $sName = $isHindi ? (!empty($sc['hindi_name']) ? $sc['hindi_name'] : $sc['name']) : $sc['name'];
        if (isset($sc['type']) && $sc['type'] === 'BUSINESS') {
            $bizNames[] = $sName;
        } else {
            $profNames[] = $sName;
        }

        if (!empty($sc['keywords'])) {
            $kwList = explode(',', $sc['keywords']);
            foreach ($kwList as $kw) {
                $trimmed = trim($kw);
                if (!empty($trimmed) && !in_array(strtolower($trimmed), array_map('strtolower', $allKeywords))) {
                    $allKeywords[] = $trimmed;
                }
            }
        }
    }

    if (!$isHindi) {
        $paragraph = "Welcome to the <strong>" . sanitizeInput($catName) . "</strong> directory on Saran Index, your trusted digital guide for Saran District. ";
        
        if (!empty($profNames)) {
            $profStr = implode(', ', array_map('sanitizeInput', array_slice($profNames, 0, 6)));
            if (count($profNames) > 6) $profStr .= ' and more';
            $paragraph .= "Here, you can easily find and connect with local professionals, skilled personnel, and experts such as <strong>" . $profStr . "</strong>. ";
        }

        if (!empty($bizNames)) {
            $bizStr = implode(', ', array_map('sanitizeInput', array_slice($bizNames, 0, 6)));
            if (count($bizNames) > 6) $bizStr .= ' and more';
            $paragraph .= "Our verified database also features leading businesses, stores, and service centers including <strong>" . $bizStr . "</strong>. ";
        }

        if (!empty($allKeywords)) {
            $kwStr = implode(', ', array_map('sanitizeInput', array_slice($allKeywords, 0, 10)));
            $paragraph .= "<br><br><strong>Key Search Keywords & Services Covered:</strong> <span class='text-dark fw-medium'>" . $kwStr . "</span>. ";
        }

        $paragraph .= "<br>Whether you are located in Chapra town or across any of the 20 blocks of Saran District, explore verified contacts, addresses, phone numbers, and WhatsApp details for all your <strong>" . sanitizeInput($catName) . "</strong> needs.";
    } else {
        $paragraph = "सारण इंडेक्स की <strong>" . sanitizeInput($catName) . "</strong> निर्देशिका में आपका स्वागत है। यह सारण जिले (छपरा) की व्यापक एवं डिजिटल मार्गदर्शिका है। ";

        if (!empty($profNames)) {
            $profStr = implode(', ', array_map('sanitizeInput', array_slice($profNames, 0, 6)));
            if (count($profNames) > 6) $profStr .= ' इत्यादि';
            $paragraph .= "यहाँ आप स्थानीय कुशल कार्यबल, विशेषज्ञों एवं पेशेवरों जैसे <strong>" . $profStr . "</strong> से सीधे संपर्क स्थापित कर सकते हैं। ";
        }

        if (!empty($bizNames)) {
            $bizStr = implode(', ', array_map('sanitizeInput', array_slice($bizNames, 0, 6)));
            if (count($bizNames) > 6) $bizStr .= ' इत्यादि';
            $paragraph .= "इसके अतिरिक्त, हमारे सत्यापित डेटाबेस में <strong>" . $bizStr . "</strong> जैसे प्रमुख व्यावसायिक प्रतिष्ठान एवं संस्थान सूचीबद्ध हैं। ";
        }

        if (!empty($allKeywords)) {
            $kwStr = implode(', ', array_map('sanitizeInput', array_slice($allKeywords, 0, 10)));
            $paragraph .= "<br><br><strong>प्रमुख खोज शब्द एवं सेवाएं (Keywords):</strong> <span class='text-dark fw-medium'>" . $kwStr . "</span>। ";
        }

        $paragraph .= "<br>छपरा शहर से लेकर सारण जिले के सभी 20 प्रखंडों तक, <strong>" . sanitizeInput($catName) . "</strong> से संबंधित सभी आवश्यक संपर्क नंबर, पते और व्हाट्सएप जानकारी यहाँ आसानी से प्राप्त करें।";
    }

    return $paragraph;
}

function getCategoryMetaKeywords($category, $subcategories) {
    if (empty($category)) return '';
    $keywords = [$category['name'], $category['hindi_name'], 'Saran Index', 'Chapra Directory', 'Saran District'];
    if (!empty($subcategories)) {
        foreach ($subcategories as $sc) {
            $keywords[] = $sc['name'];
            if (!empty($sc['hindi_name'])) $keywords[] = $sc['hindi_name'];
            if (!empty($sc['keywords'])) {
                $kwList = explode(',', $sc['keywords']);
                foreach ($kwList as $k) {
                    $t = trim($k);
                    if (!empty($t)) $keywords[] = $t;
                }
            }
        }
    }
    return implode(', ', array_unique($keywords));
}

function getAllListings() {
    $db = getDB();
    if (!$db) return [];
    try {
        $stmt = $db->query("SELECT l.*, c.name as category_name, b.name as block_name FROM listings l LEFT JOIN categories c ON l.category_id = c.id LEFT JOIN blocks b ON l.block_id = b.id ORDER BY l.id DESC");
        return $stmt->fetchAll();
        // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
        return [];
    }
}

function createOnlinePayment($userId, $listingId, $planType, $amount, $paymentGateway = 'ONLINE') {
    $db = getDB();
    if (!$db) return null;

    $txnId = 'TXN_' . time() . '_' . rand(1000, 9999);
    try {
        $stmt = $db->prepare("INSERT INTO payments (user_id, listing_id, plan_type, amount, payment_gateway, transaction_id, payment_status) VALUES (:uid, :lid, :plan, :amt, :gw, :txnid, 'PENDING')");
        $stmt->execute([
            'uid' => !empty($userId) ? intval($userId) : null,
            'lid' => !empty($listingId) ? intval($listingId) : null,
            'plan' => $planType,
            'amt' => floatval($amount),
            'gw' => $paymentGateway,
            'txnid' => $txnId
        ]);
        $paymentId = $db->lastInsertId();
        return [
            'id' => $paymentId,
            'transaction_id' => $txnId,
            'amount' => $amount,
            'plan_type' => $planType
        ];
        // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
        error_log("createOnlinePayment error: " . $e->getMessage());
        return null;
    }
}

function completeOnlinePayment($transactionId, $paymentIdStr = '', $status = 'SUCCESS', $response = '') {
    $db = getDB();
    if (!$db || empty($transactionId)) return false;

    try {
        $stmt = $db->prepare("SELECT * FROM payments WHERE transaction_id = :txnid LIMIT 1");
        $stmt->execute(['txnid' => $transactionId]);
        $payment = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$payment) return false;

        $upStmt = $db->prepare("UPDATE payments SET payment_id = :pid, payment_status = :st, payment_response = :resp WHERE id = :id");
        $upStmt->execute([
            'pid' => $paymentIdStr,
            'st' => $status,
            'resp' => is_array($response) ? json_encode($response) : $response,
            'id' => $payment['id']
        ]);

        if ($status === 'SUCCESS' && !empty($payment['listing_id'])) {
            $planType = $payment['plan_type'];
            $isFeatured = ($planType === 'PLATINUM') ? 'YES' : 'NO';
            $isVerified = ($planType === 'PLATINUM' || $planType === 'GOLD') ? 'YES' : 'NO';
            $expiresAt = date('Y-m-d H:i:s', strtotime('+1 year'));

            $upListing = $db->prepare("UPDATE listings SET plan_type = :plan, plan_expires_at = :exp, is_featured = :feat, is_verified = :ver WHERE id = :id");
            $upListing->execute([
                'plan' => $planType,
                'exp' => $expiresAt,
                'feat' => $isFeatured,
                'ver' => $isVerified,
                'id' => $payment['listing_id']
            ]);
        }

        return true;
        // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
        error_log("completeOnlinePayment error: " . $e->getMessage());
        return false;
    }
}

function getUserPayments($userId) {
    $db = getDB();
    if (!$db || empty($userId)) return [];

    ensureAppTables();

    $uid = intval($userId);
    try {
        // Auto-heal orphaned payments linked to user's listings
        try {
            $db->prepare("UPDATE payments SET user_id = :uid WHERE (user_id IS NULL OR user_id = 0) AND listing_id IN (SELECT id FROM listings WHERE user_id = :uid2)")
               ->execute(['uid' => $uid, 'uid2' => $uid]);
        } catch (Exception $ex) {}

        $stmt = $db->prepare("SELECT p.*, l.title as listing_title 
                              FROM payments p 
                              LEFT JOIN listings l ON p.listing_id = l.id 
                              WHERE p.user_id = :uid 
                                 OR p.listing_id IN (SELECT id FROM listings WHERE user_id = :uid2) 
                              ORDER BY p.id DESC");
        $stmt->execute(['uid' => $uid, 'uid2' => $uid]);
        $payments = $stmt->fetchAll(PDO::FETCH_ASSOC);
        if (!empty($payments)) return $payments;
    } catch (Exception $e) {
        error_log("getUserPayments primary query error: " . $e->getMessage());
    }

    try {
        $stmtF = $db->prepare("SELECT * FROM payments WHERE user_id = :uid ORDER BY id DESC");
        $stmtF->execute(['uid' => $uid]);
        return $stmtF->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $ex) {
        error_log("getUserPayments fallback error: " . $ex->getMessage());
    }

    return [];
}

function getAllAdminUsers($status = null, $search = null) {
    $db = getDB();
    if ($db) {
        try {
            $sql = "SELECT u.*, b.name as block_name FROM users u LEFT JOIN blocks b ON u.block_id = b.id WHERE 1=1";
            $params = [];

            if ($status) {
                $sql .= " AND u.status = :status";
                $params['status'] = $status;
            }

            if ($search) {
                $sql .= " AND (u.full_name LIKE :search OR u.mobile LIKE :search OR u.email LIKE :search OR u.business_name LIKE :search)";
                $params['search'] = '%' . $search . '%';
            }

            $sql .= " ORDER BY u.id DESC";
            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll();
            // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
            error_log("getAllAdminUsers error: " . $e->getMessage());
        }
    }
    return [];
}

function updateUserStatus($id, $status) {
    $db = getDB();
    if ($db) {
        try {
            $stmt = $db->prepare("UPDATE users SET status = :status WHERE id = :id");
            return $stmt->execute(['status' => $status, 'id' => intval($id)]);
            // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
            error_log("updateUserStatus error: " . $e->getMessage());
        }
    }
    return false;
}

function ensureDeletedUsersTableExists() {
    $db = getDB();
    if (!$db) return;
    try {
        $db->exec("CREATE TABLE IF NOT EXISTS `deleted_users` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `original_user_id` INT DEFAULT NULL,
            `full_name` VARCHAR(100) DEFAULT NULL,
            `mobile` VARCHAR(20) DEFAULT NULL,
            `whatsapp` VARCHAR(20) DEFAULT NULL,
            `email` VARCHAR(100) DEFAULT NULL,
            `password_hash` VARCHAR(255) DEFAULT NULL,
            `business_name` VARCHAR(150) DEFAULT NULL,
            `designation` VARCHAR(100) DEFAULT NULL,
            `block_id` INT DEFAULT NULL,
            `panchayat_id` INT DEFAULT NULL,
            `village_id` INT DEFAULT NULL,
            `address` TEXT DEFAULT NULL,
            `pincode` VARCHAR(10) DEFAULT NULL,
            `profile_image` VARCHAR(255) DEFAULT NULL,
            `bio` TEXT DEFAULT NULL,
            `status` VARCHAR(50) DEFAULT NULL,
            `type` VARCHAR(50) DEFAULT NULL,
            `wallet` DECIMAL(10,2) DEFAULT 0.00,
            `user_data_json` LONGTEXT DEFAULT NULL,
            `deleted_by` VARCHAR(100) DEFAULT 'SYSTEM',
            `deleted_at` DATETIME DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
        error_log("ensureDeletedUsersTableExists error: " . $e->getMessage());
    }
}

function deleteUser($id, $deleted_by = 'SYSTEM') {
    $db = getDB();
    if (!$db || empty($id)) return false;

    ensureDeletedUsersTableExists();
    $uid = intval($id);

    try {
        // Fetch user data to move to deleted_users table
        $stmtU = $db->prepare("SELECT * FROM users WHERE id = :id LIMIT 1");
        $stmtU->execute(['id' => $uid]);
        $user = $stmtU->fetch(PDO::FETCH_ASSOC);

        if (!$user) return false;

        // Move user record to deleted_users archive table
        try {
            $insDeleted = $db->prepare("INSERT INTO deleted_users (
                original_user_id, full_name, mobile, whatsapp, email, password_hash,
                business_name, designation, block_id, panchayat_id, village_id, address,
                pincode, profile_image, bio, status, type, wallet, user_data_json, deleted_by
            ) VALUES (
                :orig_id, :full_name, :mobile, :whatsapp, :email, :password_hash,
                :business_name, :designation, :block_id, :panchayat_id, :village_id, :address,
                :pincode, :profile_image, :bio, :status, :type, :wallet, :user_data_json, :deleted_by
            )");
            $insDeleted->execute([
                'orig_id'        => $user['id'],
                'full_name'      => $user['full_name'] ?? $user['name'] ?? '',
                'mobile'         => $user['mobile'] ?? '',
                'whatsapp'       => $user['whatsapp'] ?? null,
                'email'          => $user['email'] ?? null,
                'password_hash'  => $user['password_hash'] ?? $user['password'] ?? '',
                'business_name'  => $user['business_name'] ?? null,
                'designation'    => $user['designation'] ?? null,
                'block_id'       => $user['block_id'] ?? null,
                'panchayat_id'   => $user['panchayat_id'] ?? null,
                'village_id'     => $user['village_id'] ?? null,
                'address'        => $user['address'] ?? null,
                'pincode'        => $user['pincode'] ?? null,
                'profile_image'  => $user['profile_image'] ?? $user['photo'] ?? null,
                'bio'            => $user['bio'] ?? $user['about'] ?? null,
                'status'         => $user['status'] ?? 'DELETED',
                'type'           => $user['type'] ?? 'USER',
                'wallet'         => $user['wallet'] ?? 0.00,
                'user_data_json' => json_encode($user, JSON_UNESCAPED_UNICODE),
                'deleted_by'     => $deleted_by
            ]);
        } catch (PDOException $ex) {
            error_log("Failed to insert into deleted_users: " . $ex->getMessage());
        }

        // Delete profile photo from disk if present
        if (!empty($user['profile_image'])) {
            $imgPath = __DIR__ . '/../' . ltrim($user['profile_image'], '/');
            if (file_exists($imgPath) && is_file($imgPath)) {
                @unlink($imgPath);
            }
        }
        if (!empty($user['photo'])) {
            $photoPath = __DIR__ . '/../' . ltrim($user['photo'], '/');
            if (file_exists($photoPath) && is_file($photoPath)) {
                @unlink($photoPath);
            }
        }

        // Nullify foreign key references in related tables to prevent constraint violations
        try {
            $db->prepare("UPDATE listings SET user_id = NULL WHERE user_id = :uid")->execute(['uid' => $uid]);
        } catch (PDOException $ex) {}

        try {
            $db->prepare("UPDATE reviews SET user_id = NULL WHERE user_id = :uid")->execute(['uid' => $uid]);
        } catch (PDOException $ex) {}

        try {
            $db->prepare("UPDATE claims SET user_id = NULL WHERE user_id = :uid")->execute(['uid' => $uid]);
        } catch (PDOException $ex) {}

        try {
            $db->prepare("UPDATE payments SET user_id = NULL WHERE user_id = :uid")->execute(['uid' => $uid]);
        } catch (PDOException $ex) {}

        // Delete user record from users table
        $delStmt = $db->prepare("DELETE FROM users WHERE id = :uid");
        $result = $delStmt->execute(['uid' => $uid]);

        // If the current logged-in user deleted their own profile, destroy session
        if ($result && session_status() !== PHP_SESSION_NONE && isset($_SESSION['user_id']) && intval($_SESSION['user_id']) === $uid) {
            logoutPublicUser();
        }

        return $result;
        // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
        error_log("deleteUser error: " . $e->getMessage());
        return false;
    }
}

function getAllAdmins() {
    ensureAdminsTableExists();
    $db = getDB();
    if ($db) {
        try {
            $stmt = $db->query("SELECT a.*, b.name as block_name, b.hindi_name as block_hindi_name 
                                FROM admins a 
                                LEFT JOIN blocks b ON a.block_id = b.id 
                                ORDER BY a.id ASC");
            return $stmt->fetchAll();
            // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
            error_log("getAllAdmins error: " . $e->getMessage());
        }
    }
    return [];
}

function saveAdminAccount($data) {
    ensureAdminsTableExists();
    $db = getDB();
    if (!$db) return false;

    // Handle legacy calls with array vs positional args
    if (!is_array($data)) {
        $args = func_get_args();
        $data = [
            'username' => $args[0] ?? '',
            'password' => $args[1] ?? '',
            'full_name' => $args[2] ?? '',
            'email' => $args[3] ?? '',
            'role' => $args[4] ?? 'SUPER_ADMIN'
        ];
    }

    $username = trim($data['username'] ?? '');
    $password = trim($data['password'] ?? '');
    $full_name = trim($data['full_name'] ?? '');
    $email = trim($data['email'] ?? '');
    $mobile = trim($data['mobile'] ?? '');
    $role = sanitizeInput($data['role'] ?? 'SUB_ADMIN');
    $scope_type = sanitizeInput($data['scope_type'] ?? 'DISTRICT');
    $state = !empty($data['state']) ? sanitizeInput($data['state']) : 'Bihar';
    $district = !empty($data['district']) ? sanitizeInput($data['district']) : 'Saran';
    $block_id = (!empty($data['block_id']) && is_numeric($data['block_id'])) ? intval($data['block_id']) : null;
    $designation = sanitizeInput($data['designation'] ?? '');
    $address = sanitizeInput($data['address'] ?? '');
    $about = sanitizeInput($data['about'] ?? '');

    try {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $db->prepare("INSERT INTO admins (
            username, password_hash, full_name, email, mobile, role, scope_type, 
            state, district, block_id, designation, address, about
        ) VALUES (
            :u, :h, :fn, :em, :mob, :r, :stype, 
            :st, :dst, :blk, :desig, :addr, :abt
        )");

        return $stmt->execute([
            'u' => $username,
            'h' => $hash,
            'fn' => $full_name,
            'em' => $email ?: null,
            'mob' => $mobile ?: null,
            'r' => $role,
            'stype' => $scope_type,
            'st' => $state,
            'dst' => $district,
            'blk' => $block_id,
            'desig' => $designation ?: null,
            'addr' => $address ?: null,
            'abt' => $about ?: null
        ]);
        // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
        error_log("saveAdminAccount error: " . $e->getMessage());
        return false;
    }
}

function deleteAdminAccount($id) {
    ensureAdminsTableExists();
    $db = getDB();
    if ($db) {
        try {
            $stmt = $db->prepare("DELETE FROM admins WHERE id = :id");
            return $stmt->execute(['id' => intval($id)]);
            // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
            error_log("deleteAdminAccount error: " . $e->getMessage());
        }
    }
    return false;
}

function updateAdminAccount($id, $data) {
    ensureAdminsTableExists();
    $db = getDB();
    if (!$db) return false;

    $id = intval($id);
    $username = trim($data['username'] ?? '');
    $full_name = trim($data['full_name'] ?? '');
    $email = trim($data['email'] ?? '');
    $mobile = trim($data['mobile'] ?? '');
    $role = sanitizeInput($data['role'] ?? 'SUB_ADMIN');
    $scope_type = sanitizeInput($data['scope_type'] ?? 'DISTRICT');
    $state = !empty($data['state']) ? sanitizeInput($data['state']) : 'Bihar';
    $district = !empty($data['district']) ? sanitizeInput($data['district']) : 'Saran';
    $block_id = (!empty($data['block_id']) && is_numeric($data['block_id'])) ? intval($data['block_id']) : null;
    $designation = sanitizeInput($data['designation'] ?? '');
    $address = sanitizeInput($data['address'] ?? '');
    $about = sanitizeInput($data['about'] ?? '');
    $password = trim($data['password'] ?? '');

    try {
        if (!empty($password)) {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $db->prepare("UPDATE admins SET
                username = :u,
                password_hash = :h,
                full_name = :fn,
                email = :em,
                mobile = :mob,
                role = :r,
                scope_type = :stype,
                state = :st,
                district = :dst,
                block_id = :blk,
                designation = :desig,
                address = :addr,
                about = :abt
                WHERE id = :id");
            return $stmt->execute([
                'u' => $username,
                'h' => $hash,
                'fn' => $full_name,
                'em' => $email ?: null,
                'mob' => $mobile ?: null,
                'r' => $role,
                'stype' => $scope_type,
                'st' => $state,
                'dst' => $district,
                'blk' => $block_id,
                'desig' => $designation ?: null,
                'addr' => $address ?: null,
                'abt' => $about ?: null,
                'id' => $id
            ]);
        } else {
            $stmt = $db->prepare("UPDATE admins SET
                username = :u,
                full_name = :fn,
                email = :em,
                mobile = :mob,
                role = :r,
                scope_type = :stype,
                state = :st,
                district = :dst,
                block_id = :blk,
                designation = :desig,
                address = :addr,
                about = :abt
                WHERE id = :id");
            return $stmt->execute([
                'u' => $username,
                'fn' => $full_name,
                'em' => $email ?: null,
                'mob' => $mobile ?: null,
                'r' => $role,
                'stype' => $scope_type,
                'st' => $state,
                'dst' => $district,
                'blk' => $block_id,
                'desig' => $designation ?: null,
                'addr' => $address ?: null,
                'abt' => $about ?: null,
                'id' => $id
            ]);
        }
        // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
        error_log("updateAdminAccount error: " . $e->getMessage());
        return false;
    }
}

function getAdminById($id) {
    ensureAdminsTableExists();
    $db = getDB();
    if ($db) {
        try {
            $stmt = $db->prepare("SELECT a.*, b.name as block_name, b.hindi_name as block_hindi_name 
                                FROM admins a 
                                LEFT JOIN blocks b ON a.block_id = b.id 
                                WHERE a.id = :id LIMIT 1");
            $stmt->execute(['id' => intval($id)]);
            return $stmt->fetch();
            // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
            error_log("getAdminById error: " . $e->getMessage());
        }
    }
    return false;
}

function changeAdminPassword($admin_id, $current_password, $new_password) {
    ensureAdminsTableExists();
    $db = getDB();
    if (!$db) return ['success' => false, 'message' => 'Database connection failed.'];

    $admin_id = intval($admin_id);
    if ($admin_id <= 0) return ['success' => false, 'message' => 'Invalid admin ID.'];
    if (strlen($new_password) < 6) return ['success' => false, 'message' => 'New password must be at least 6 characters long.'];

    try {
        $stmt = $db->prepare("SELECT password_hash FROM admins WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $admin_id]);
        $row = $stmt->fetch();
        if (!$row) return ['success' => false, 'message' => 'Admin account not found.'];

        if (!password_verify($current_password, $row['password_hash'])) {
            return ['success' => false, 'message' => 'Current password is incorrect.'];
        }

        $new_hash = password_hash($new_password, PASSWORD_DEFAULT);
        $upStmt = $db->prepare("UPDATE admins SET password_hash = :h WHERE id = :id");
        if ($upStmt->execute(['h' => $new_hash, 'id' => $admin_id])) {
            return ['success' => true, 'message' => 'Admin password changed successfully!'];
        }
        // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
        error_log("changeAdminPassword error: " . $e->getMessage());
    }

    return ['success' => false, 'message' => 'An error occurred while changing password.'];
}

function getAdminByUsernameOrEmailOrMobile($identifier) {
    ensureAdminsTableExists();
    $db = getDB();
    if ($db) {
        try {
            $identifier = trim($identifier);
            $stmt = $db->prepare("SELECT * FROM admins WHERE username = :i OR email = :i OR mobile = :i LIMIT 1");
            $stmt->execute(['i' => $identifier]);
            return $stmt->fetch();
            // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
            error_log("getAdminByUsernameOrEmailOrMobile error: " . $e->getMessage());
        }
    }
    return false;
}

function generateAdminResetOTP($identifier) {
    ensureAdminsTableExists();
    $admin = getAdminByUsernameOrEmailOrMobile($identifier);
    if (!$admin) return false;

    $db = getDB();
    if (!$db) return false;

    try {
        $otp = sprintf("%06d", mt_rand(100000, 999999));
        $stmt = $db->prepare("UPDATE admins SET reset_token = :t, reset_expiry = DATE_ADD(NOW(), INTERVAL 30 MINUTE) WHERE id = :id");
        if ($stmt->execute(['t' => $otp, 'id' => $admin['id']])) {
            return [
                'admin' => $admin,
                'otp' => $otp
            ];
        }
        // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
        error_log("generateAdminResetOTP error: " . $e->getMessage());
    }

    return false;
}

function resetAdminPasswordWithOTP($identifier, $otp_code, $new_password) {
    ensureAdminsTableExists();
    $db = getDB();
    if (!$db) return ['success' => false, 'message' => 'Database connection error.'];

    if (strlen($new_password) < 6) {
        return ['success' => false, 'message' => 'New password must be at least 6 characters long.'];
    }

    try {
        $identifier = trim($identifier);
        $otp_code = trim($otp_code);

        $stmt = $db->prepare("SELECT * FROM admins WHERE (username = :i OR email = :i OR mobile = :i) AND reset_token = :otp AND reset_expiry >= NOW() LIMIT 1");
        $stmt->execute(['i' => $identifier, 'otp' => $otp_code]);
        $admin = $stmt->fetch();

        if (!$admin) {
            return ['success' => false, 'message' => 'Invalid or expired OTP recovery code.'];
        }

        $new_hash = password_hash($new_password, PASSWORD_DEFAULT);
        $upStmt = $db->prepare("UPDATE admins SET password_hash = :h, reset_token = NULL, reset_expiry = NULL WHERE id = :id");
        if ($upStmt->execute(['h' => $new_hash, 'id' => $admin['id']])) {
            return ['success' => true, 'message' => 'Password reset successfully! You can now log in with your new password.', 'admin' => $admin];
        }
        // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
        error_log("resetAdminPasswordWithOTP error: " . $e->getMessage());
    }

    return ['success' => false, 'message' => 'An error occurred while resetting password.'];
}

function toggleUserMobileVerification($id) {
    $db = getDB();
    if ($db) {
        try {
            $stmt = $db->prepare("UPDATE users SET mobile_status = IF(mobile_status = 'VERIFIED', 'UNVERIFIED', 'VERIFIED') WHERE id = :id");
            return $stmt->execute(['id' => intval($id)]);
            // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
            error_log("toggleUserMobileVerification error: " . $e->getMessage());
        }
    }
    return false;
}

function toggleUserEmailVerification($id) {
    $db = getDB();
    if ($db) {
        try {
            $stmt = $db->prepare("UPDATE users SET email_status = IF(email_status = 'VERIFIED', 'UNVERIFIED', 'VERIFIED') WHERE id = :id");
            return $stmt->execute(['id' => intval($id)]);
            // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
            error_log("toggleUserEmailVerification error: " . $e->getMessage());
        }
    }
    return false;
}

function getUserById($id) {
    $db = getDB();
    if ($db && !empty($id)) {
        try {
            $stmt = $db->prepare("SELECT u.*, b.name as block_name, c.name as category_name, c.hindi_name as category_hindi_name, sc.name as subcategory_name, sc.hindi_name as subcategory_hindi_name 
                                  FROM users u 
                                  LEFT JOIN blocks b ON u.block_id = b.id 
                                  LEFT JOIN categories c ON u.category_id = c.id 
                                  LEFT JOIN subcategories sc ON u.subcategory_id = sc.id 
                                  WHERE u.id = :id LIMIT 1");
            $stmt->execute(['id' => intval($id)]);
            $res = $stmt->fetch();
            if ($res) return $res;
            // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
            error_log("getUserById error: " . $e->getMessage());
        }
    }
    return null;
}

function getUserByMobile($mobile) {
    $db = getDB();
    if ($db && !empty($mobile)) {
        try {
            $cleanMobile = preg_replace('/[^0-9]/', '', $mobile);
            $m10 = (strlen($cleanMobile) >= 10) ? substr($cleanMobile, -10) : $cleanMobile;
            if (!empty($m10)) {
                $stmt = $db->prepare("SELECT u.*, b.name as block_name, c.name as category_name, c.hindi_name as category_hindi_name, sc.name as subcategory_name, sc.hindi_name as subcategory_hindi_name 
                                      FROM users u 
                                      LEFT JOIN blocks b ON u.block_id = b.id 
                                      LEFT JOIN categories c ON u.category_id = c.id 
                                      LEFT JOIN subcategories sc ON u.subcategory_id = sc.id 
                                      WHERE u.mobile = :mob OR u.mobile = :m10 OR RIGHT(u.mobile, 10) = :m10 LIMIT 1");
                $stmt->execute(['mob' => $mobile, 'm10' => $m10]);
            } else {
                $stmt = $db->prepare("SELECT u.*, b.name as block_name, c.name as category_name, c.hindi_name as category_hindi_name, sc.name as subcategory_name, sc.hindi_name as subcategory_hindi_name 
                                      FROM users u 
                                      LEFT JOIN blocks b ON u.block_id = b.id 
                                      LEFT JOIN categories c ON u.category_id = c.id 
                                      LEFT JOIN subcategories sc ON u.subcategory_id = sc.id 
                                      WHERE u.mobile = :mob LIMIT 1");
                $stmt->execute(['mob' => $mobile]);
            }
            $res = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($res) return $res;
            // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
            error_log("getUserByMobile error: " . $e->getMessage());
        }
    }
    return null;
}

function isAdminLoggedIn() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

function isListingUserMobileActive($listingIdOrData, &$reason = '') {
    $listing = null;
    if (is_array($listingIdOrData)) {
        $listing = $listingIdOrData;
    } else {
        $listing = getListingById(intval($listingIdOrData));
    }

    if (!$listing) {
        $reason = "Listing record not found.";
        return false;
    }

    $user = null;
    if (!empty($listing['user_id'])) {
        $user = getUserById($listing['user_id']);
    }
    
    if (!$user && !empty($listing['mobile'])) {
        $user = getUserByMobile($listing['mobile']);
    }

    // If no registered user account is linked, this is an unregistered guest submission.
    // Unregistered guest submissions are allowed and can be approved/published by Admin.
    if (!$user) {
        $reason = "Unregistered guest submission (no user account). Admin approval allowed.";
        return true;
    }

    $userStatus = strtoupper($user['status'] ?? 'ACTIVE');
    if ($userStatus === 'SUSPENDED' || $userStatus === 'INACTIVE') {
        $reason = "The owner's user account (Mobile: " . htmlspecialchars($user['mobile'] ?? '') . ") is " . $userStatus . ". Listing cannot be approved until user account is ACTIVE.";
        return false;
    }

    return true;
}

function saveUserFromAdmin($data, $id) {
    $db = getDB();
    if (!$db || empty($id)) return false;

    $cleanHandle = !empty($data['username_handle']) ? ltrim(trim($data['username_handle']), '@') : null;

    $params = [
        'full_name' => sanitizeInput($data['full_name'] ?? ''),
        'name_val' => sanitizeInput($data['full_name'] ?? ''),
        'handle' => $cleanHandle ? ('@' . $cleanHandle) : null,
        'mobile' => sanitizeInput($data['mobile'] ?? ''),
        'whatsapp' => sanitizeInput($data['whatsapp'] ?? ''),
        'email' => sanitizeInput($data['email'] ?? ''),
        'business_name' => sanitizeInput($data['business_name'] ?? ''),
        'designation' => sanitizeInput($data['designation'] ?? ''),
        'pcat' => sanitizeInput($data['profession_category'] ?? ''),
        'cat_id' => (!empty($data['category_id']) && is_numeric($data['category_id'])) ? intval($data['category_id']) : null,
        'subcat_id' => (!empty($data['subcategory_id']) && is_numeric($data['subcategory_id'])) ? intval($data['subcategory_id']) : null,
        'spec' => sanitizeInput($data['specialization'] ?? ''),
        'edu' => sanitizeInput($data['education'] ?? ''),
        'exp' => sanitizeInput($data['experience_years'] ?? ''),
        'ohours' => sanitizeInput($data['office_hours'] ?? ''),
        'block_id' => (!empty($data['block_id']) && is_numeric($data['block_id'])) ? intval($data['block_id']) : null,
        'village_id' => (!empty($data['village_id']) && is_numeric($data['village_id'])) ? intval($data['village_id']) : null,
        'address' => sanitizeInput($data['address'] ?? ''),
        'pincode' => sanitizeInput($data['pincode'] ?? '841301'),
        'bio' => sanitizeInput($data['bio'] ?? ''),
        'about' => sanitizeInput($data['about'] ?? ''),
        'status' => in_array(strtoupper($data['status'] ?? ''), ['ACTIVE', 'INACTIVE', 'SUSPENDED']) ? strtoupper($data['status']) : 'ACTIVE',
        'type' => in_array(strtoupper($data['type'] ?? ''), ['USER', 'AGENT', 'ADMIN']) ? strtoupper($data['type']) : 'USER',
        'mobile_status' => (strtoupper($data['mobile_status'] ?? '') === 'VERIFIED') ? 'VERIFIED' : 'UNVERIFIED',
        'email_status' => (strtoupper($data['email_status'] ?? '') === 'VERIFIED') ? 'VERIFIED' : 'UNVERIFIED',
        'pvis' => in_array($data['profile_visibility'] ?? '', ['PUBLIC', 'PRIVATE']) ? $data['profile_visibility'] : 'PUBLIC',
        'plan_type' => in_array(strtoupper($data['plan_type'] ?? ''), ['FREE', 'GOLD', 'PLATINUM']) ? strtoupper($data['plan_type']) : 'FREE',
        'plan_expiry' => (!empty($data['plan_type']) && strtoupper($data['plan_type']) !== 'FREE') ? date('Y-m-d H:i:s', strtotime('+1 year')) : null,
        'id' => intval($id)
    ];

    if (isset($data['counter'])) {
        $params['counter'] = max(0, intval($data['counter']));
    } elseif (isset($data['view_count'])) {
        $params['counter'] = max(0, intval($data['view_count']));
    }

    try {
        $sql = "UPDATE users SET 
            full_name = :full_name,
            name = :name_val,
            username_handle = :handle,
            mobile = :mobile,
            whatsapp = :whatsapp,
            email = :email,
            business_name = :business_name,
            designation = :designation,
            profession_category = :pcat,
            category_id = :cat_id,
            subcategory_id = :subcat_id,
            specialization = :spec,
            education = :edu,
            experience_years = :exp,
            office_hours = :ohours,
            block_id = :block_id,
            village_id = :village_id,
            address = :address,
            pincode = :pincode,
            bio = :bio,
            about = :about,
            status = :status,
            type = :type,
            mobile_status = :mobile_status,
            email_status = :email_status,
            profile_visibility = :pvis,
            plan_type = :plan_type,
            plan_expiry = :plan_expiry" . ((isset($data['counter']) || isset($data['view_count'])) ? ", counter = :counter" : "");

        if (!empty($data['password'])) {
            $sql .= ", password_hash = :hash, password = :pass";
            $params['hash'] = password_hash($data['password'], PASSWORD_DEFAULT);
            $params['pass'] = $data['password'];
        }

        if (!empty($data['profile_image'])) {
            $sql .= ", profile_image = :pimg";
            $params['pimg'] = $data['profile_image'];
        }

        $sql .= " WHERE id = :id";
        $stmt = $db->prepare($sql);
        return $stmt->execute($params);
        // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
        error_log("saveUserFromAdmin error: " . $e->getMessage());
        return false;
    }
}

function getAllAdminPayments($status_filter = null, $search = '') {
    $db = getDB();
    if (!$db) return [];

    try {
        $sql = "SELECT p.*, u.full_name as user_name, u.mobile as user_mobile, u.email as user_email, l.title as listing_title 
                FROM payments p 
                LEFT JOIN users u ON p.user_id = u.id 
                LEFT JOIN listings l ON p.listing_id = l.id 
                WHERE 1=1";
        $params = [];

        if (!empty($status_filter)) {
            $sql .= " AND p.payment_status = :status";
            $params['status'] = strtoupper($status_filter);
        }

        if (!empty($search)) {
            $sql .= " AND (p.transaction_id LIKE :s OR p.payment_id LIKE :s OR u.full_name LIKE :s OR u.mobile LIKE :s OR l.title LIKE :s)";
            $params['s'] = '%' . $search . '%';
        }

        $sql .= " ORDER BY p.id DESC";

        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
        // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
        error_log("getAllAdminPayments error: " . $e->getMessage());
        return [];
    }
}

function getPaymentSummaryStats() {
    $db = getDB();
    $stats = [
        'total_revenue' => 0.00,
        'successful_count' => 0,
        'pending_count' => 0,
        'failed_count' => 0,
        'gold_revenue' => 0.00,
        'platinum_revenue' => 0.00
    ];

    if (!$db) return $stats;

    try {
        $stats['total_revenue'] = (float)$db->query("SELECT SUM(amount) FROM payments WHERE payment_status = 'SUCCESS'")->fetchColumn();
        $stats['successful_count'] = (int)$db->query("SELECT COUNT(*) FROM payments WHERE payment_status = 'SUCCESS'")->fetchColumn();
        $stats['pending_count'] = (int)$db->query("SELECT COUNT(*) FROM payments WHERE payment_status = 'PENDING'")->fetchColumn();
        $stats['failed_count'] = (int)$db->query("SELECT COUNT(*) FROM payments WHERE payment_status = 'FAILED'")->fetchColumn();
        $stats['gold_revenue'] = (float)$db->query("SELECT SUM(amount) FROM payments WHERE payment_status = 'SUCCESS' AND plan_type = 'GOLD'")->fetchColumn();
        $stats['platinum_revenue'] = (float)$db->query("SELECT SUM(amount) FROM payments WHERE payment_status = 'SUCCESS' AND plan_type = 'PLATINUM'")->fetchColumn();
        // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
        error_log("getPaymentSummaryStats error: " . $e->getMessage());
    }

    return $stats;
}

function updatePaymentStatus($paymentId, $status) {
    $db = getDB();
    if (!$db || empty($paymentId)) return false;

    try {
        $stmt = $db->prepare("UPDATE payments SET payment_status = :st WHERE id = :id");
        $res = $stmt->execute([
            'st' => strtoupper($status),
            'id' => intval($paymentId)
        ]);

        if ($res && strtoupper($status) === 'SUCCESS') {
            // Activate plan if listing ID is linked
            $pStmt = $db->prepare("SELECT * FROM payments WHERE id = :id LIMIT 1");
            $pStmt->execute(['id' => intval($paymentId)]);
            $payment = $pStmt->fetch(PDO::FETCH_ASSOC);

            if ($payment && !empty($payment['listing_id'])) {
                $planType = $payment['plan_type'];
                $isFeatured = ($planType === 'PLATINUM') ? 'YES' : 'NO';
                $isVerified = ($planType === 'PLATINUM' || $planType === 'GOLD') ? 'YES' : 'NO';
                $expiresAt = date('Y-m-d H:i:s', strtotime('+1 year'));

                $upListing = $db->prepare("UPDATE listings SET plan_type = :plan, plan_expires_at = :exp, is_featured = :feat, is_verified = :ver WHERE id = :id");
                $upListing->execute([
                    'plan' => $planType,
                    'exp' => $expiresAt,
                    'feat' => $isFeatured,
                    'ver' => $isVerified,
                    'id' => $payment['listing_id']
                ]);
            }
        }

        return $res;
        // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
        error_log("updatePaymentStatus error: " . $e->getMessage());
        return false;
    }
}

function getUserByHandle($handle) {
    ensureUsersTable();
    $db = getDB();
    if (!$db || empty($handle)) return null;

    $cleanHandle = ltrim(trim($handle), '@');

    try {
        $stmt = $db->prepare("SELECT u.*, b.name as block_name, b.hindi_name as block_hindi_name, c.name as category_name, c.hindi_name as category_hindi_name, sc.name as subcategory_name, sc.hindi_name as subcategory_hindi_name 
                              FROM users u 
                              LEFT JOIN blocks b ON u.block_id = b.id 
                              LEFT JOIN categories c ON u.category_id = c.id 
                              LEFT JOIN subcategories sc ON u.subcategory_id = sc.id 
                              WHERE (u.username_handle = :h1 OR u.username_handle = :h2 OR u.id = :id) LIMIT 1");
        $stmt->execute([
            'h1' => $cleanHandle,
            'h2' => '@' . $cleanHandle,
            'id' => is_numeric($cleanHandle) ? intval($cleanHandle) : 0
        ]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($user) return $user;
        // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
        error_log("getUserByHandle error: " . $e->getMessage());
    }
    return null;
}

function searchUsersByHandleOrName($query, $limit = 5) {
    $db = getDB();
    if (!$db || empty(trim($query))) return [];
    
    $cleanQ = ltrim(trim($query), '@');
    if (empty($cleanQ)) return [];

    try {
        $stmt = $db->prepare("SELECT id, full_name, username_handle, business_name, designation, profile_image, block_id, profile_visibility 
                              FROM users 
                              WHERE (username_handle LIKE :q1 OR username_handle LIKE :q2 OR full_name LIKE :q3 OR business_name LIKE :q4) 
                              AND (profile_visibility IS NULL OR profile_visibility = 'PUBLIC')
                              ORDER BY id DESC LIMIT :lim");
        $stmt->bindValue(':q1', '@' . $cleanQ . '%', PDO::PARAM_STR);
        $stmt->bindValue(':q2', '%' . $cleanQ . '%', PDO::PARAM_STR);
        $stmt->bindValue(':q3', '%' . $cleanQ . '%', PDO::PARAM_STR);
        $stmt->bindValue(':q4', '%' . $cleanQ . '%', PDO::PARAM_STR);
        $stmt->bindValue(':lim', intval($limit), PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
        // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
        error_log("searchUsersByHandleOrName error: " . $e->getMessage());
        return [];
    }
}

function updateProfessionalUserProfile($userId, $data) {
    ensureUsersTable();
    $db = getDB();
    if (!$db || empty($userId)) return false;

    $cleanHandle = !empty($data['username_handle']) ? ltrim(trim($data['username_handle']), '@') : null;

    // Check handle length (8 to 24 chars) & uniqueness if provided
    if (!empty($cleanHandle)) {
        if (strlen($cleanHandle) < 8 || strlen($cleanHandle) > 24) {
            if (session_status() === PHP_SESSION_NONE) session_start();
            $_SESSION['profile_update_error'] = "Username handle must be between 8 and 24 characters long.";
            return false;
        }
        $formattedHandle = '@' . $cleanHandle;
        $chkHandle = $db->prepare("SELECT id FROM users WHERE (LOWER(username_handle) = :h1 OR LOWER(username_handle) = :h2) AND id != :uid LIMIT 1");
        $chkHandle->execute(['h1' => strtolower($formattedHandle), 'h2' => strtolower($cleanHandle), 'uid' => $userId]);
        if ($chkHandle->fetch()) {
            if (session_status() === PHP_SESSION_NONE) session_start();
            $_SESSION['profile_update_error'] = "The username handle '@" . htmlspecialchars($cleanHandle) . "' is already taken by another user.";
            return false;
        }
    }

    // Preserve existing mobile & email if omitted
    $existingUser = getUserById($userId);
    $mobile = !empty($data['mobile']) ? sanitizeInput($data['mobile']) : ($existingUser['mobile'] ?? '');
    $email = !empty($data['email']) ? sanitizeInput($data['email']) : ($existingUser['email'] ?? '');

    try {
        $stmt = $db->prepare("UPDATE users SET 
            full_name = :fn,
            name = :name_col,
            username_handle = :handle,
            designation = :desig,
            business_name = :bname,
            profession_category = :pcat,
            category_id = :cat_id,
            subcategory_id = :subcat_id,
            specialization = :spec,
            education = :edu,
            experience_years = :exp,
            office_hours = :ohours,
            bio = :bio,
            about = :about,
            mobile = :mob,
            email = :em,
            whatsapp = :wa,
            address = :addr,
            pincode = :pin,
            block_id = :blk,
            profile_visibility = :pvis,
            mobile_visibility = :mvis,
            email_visibility = :evis,
            address_visibility = :avis,
            linkedin = :link,
            twitter = :tw,
            facebook = :fb,
            instagram = :insta,
            google_maps_link = :gmaps,
            public_url = :purl,
            languages = :langs
            WHERE id = :id");

        $fullName = sanitizeInput($data['full_name'] ?? ($existingUser['full_name'] ?? ''));
        $subcatId = (!empty($data['subcategory_id']) && is_numeric($data['subcategory_id'])) ? intval($data['subcategory_id']) : null;
        $catId = (!empty($data['category_id']) && is_numeric($data['category_id'])) ? intval($data['category_id']) : null;
        $profCat = sanitizeInput($data['profession_category'] ?? '');

        // Auto-resolve category_id & profession_category from subcategory if not provided
        if ($subcatId && (!$catId || empty($profCat))) {
            try {
                $scStmt = $db->prepare("SELECT s.name as subcat_name, s.category_id, c.name as category_name FROM subcategories s LEFT JOIN categories c ON s.category_id = c.id WHERE s.id = :sid LIMIT 1");
                $scStmt->execute(['sid' => $subcatId]);
                $scRow = $scStmt->fetch(PDO::FETCH_ASSOC);
                if ($scRow) {
                    if (!$catId && !empty($scRow['category_id'])) {
                        $catId = intval($scRow['category_id']);
                    }
                    if (empty($profCat)) {
                        $profCat = $scRow['subcat_name'] ?: ($scRow['category_name'] ?? '');
                    }
                }
                // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
                error_log("updateProfessionalUserProfile subcategory lookup error: " . $e->getMessage());
            }
        }

        $res = $stmt->execute([
            'fn' => $fullName,
            'name_col' => $fullName,
            'handle' => $cleanHandle ? ('@' . $cleanHandle) : null,
            'desig' => sanitizeInput($data['designation'] ?? ''),
            'bname' => sanitizeInput($data['business_name'] ?? ''),
            'pcat' => $profCat,
            'cat_id' => $catId,
            'subcat_id' => $subcatId,
            'spec' => sanitizeInput($data['specialization'] ?? ''),
            'edu' => sanitizeInput($data['education'] ?? ''),
            'exp' => sanitizeInput($data['experience_years'] ?? ''),
            'ohours' => sanitizeInput($data['office_hours'] ?? ''),
            'bio' => sanitizeInput($data['bio'] ?? ''),
            'about' => sanitizeInput($data['about'] ?? ''),
            'mob' => $mobile,
            'em' => $email,
            'wa' => sanitizeInput($data['whatsapp'] ?? ''),
            'addr' => sanitizeInput($data['address'] ?? ''),
            'pin' => sanitizeInput($data['pincode'] ?? ''),
            'blk' => (!empty($data['block_id']) && is_numeric($data['block_id'])) ? intval($data['block_id']) : null,
            'pvis' => in_array($data['profile_visibility'] ?? '', ['PUBLIC', 'PRIVATE']) ? $data['profile_visibility'] : 'PUBLIC',
            'mvis' => in_array($data['mobile_visibility'] ?? '', ['PUBLIC', 'PRIVATE']) ? $data['mobile_visibility'] : 'PUBLIC',
            'evis' => in_array($data['email_visibility'] ?? '', ['PUBLIC', 'PRIVATE']) ? $data['email_visibility'] : 'PUBLIC',
            'avis' => in_array($data['address_visibility'] ?? '', ['PUBLIC', 'PRIVATE']) ? $data['address_visibility'] : 'PUBLIC',
            'link' => sanitizeInput($data['linkedin'] ?? ''),
            'tw' => sanitizeInput($data['twitter'] ?? ''),
            'fb' => sanitizeInput($data['facebook'] ?? ''),
            'insta' => sanitizeInput($data['instagram'] ?? ''),
            'gmaps' => sanitizeInput($data['google_maps_link'] ?? ''),
            'purl' => sanitizeInput($data['public_url'] ?? ''),
            'langs' => sanitizeInput($data['languages'] ?? ''),
            'id' => intval($userId)
        ]);

        if (!empty($data['profile_image'])) {
            $db->prepare("UPDATE users SET profile_image = :img WHERE id = :id")->execute([
                'img' => $data['profile_image'],
                'id' => intval($userId)
            ]);
        }

        return $res;
        // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
        error_log("updateUserProfile error: " . $e->getMessage());
        return false;
    }
}

function uploadUserProfilePhoto($file, $userId) {
    if (empty($file['tmp_name']) || $file['error'] !== UPLOAD_ERR_OK) {
        return null;
    }

    $allowedExts = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if (!in_array($ext, $allowedExts)) {
        return null;
    }

    $uploadDir = __DIR__ . '/../uploads/users/';
    if (!file_exists($uploadDir)) {
        @mkdir($uploadDir, 0777, true);
    }

    $targetExt = ($ext === 'png' || $ext === 'webp') ? $ext : 'jpg';
    $filename = 'profile_' . intval($userId) . '_' . time() . '.' . $targetExt;
    $targetPath = $uploadDir . $filename;
    $tmpFile = $file['tmp_name'];

    // Auto-Resize & Compress Image to Max 60KB
    if (extension_loaded('gd')) {
        list($origWidth, $origHeight, $imageType) = @getimagesize($tmpFile);
        if ($origWidth > 0 && $origHeight > 0) {
            $srcImg = null;
            switch ($imageType) {
                case IMAGETYPE_JPEG:
                    $srcImg = @imagecreatefromjpeg($tmpFile);
                    break;
                case IMAGETYPE_PNG:
                    $srcImg = @imagecreatefrompng($tmpFile);
                    break;
                case IMAGETYPE_WEBP:
                    $srcImg = @imagecreatefromwebp($tmpFile);
                    break;
                case IMAGETYPE_GIF:
                    $srcImg = @imagecreatefromgif($tmpFile);
                    break;
            }

            if ($srcImg) {
                // Downscale dimensions if larger than 500x500 px
                $maxDim = 500;
                $newWidth = $origWidth;
                $newHeight = $origHeight;

                if ($origWidth > $maxDim || $origHeight > $maxDim) {
                    if ($origWidth > $origHeight) {
                        $newWidth = $maxDim;
                        $newHeight = intval(($origHeight / $origWidth) * $maxDim);
                    } else {
                        $newHeight = $maxDim;
                        $newWidth = intval(($origWidth / $origHeight) * $maxDim);
                    }
                }

                $dstImg = imagecreatetruecolor($newWidth, $newHeight);

                if ($imageType === IMAGETYPE_PNG || $imageType === IMAGETYPE_WEBP) {
                    imagealphablending($dstImg, false);
                    imagesavealpha($dstImg, true);
                }

                imagecopyresampled($dstImg, $srcImg, 0, 0, 0, 0, $newWidth, $newHeight, $origWidth, $origHeight);

                $quality = 85;
                $maxSize = 60 * 1024; // 60KB limit

                do {
                    if ($targetExt === 'png') {
                        imagepng($dstImg, $targetPath, intval((100 - $quality) / 10));
                    } elseif ($targetExt === 'webp') {
                        imagewebp($dstImg, $targetPath, $quality);
                    } else {
                        imagejpeg($dstImg, $targetPath, $quality);
                    }
                    clearstatcache();
                    $fileSize = filesize($targetPath);
                    $quality -= 10;
                } while ($fileSize > $maxSize && $quality >= 20);

                if (PHP_VERSION_ID < 80000 && function_exists('imagedestroy')) {
                    @imagedestroy($srcImg);
                    @imagedestroy($dstImg);
                }
                unset($srcImg, $dstImg);

                if (file_exists($targetPath)) {
                    return 'uploads/users/' . $filename;
                }
            }
        }
    }

    if (move_uploaded_file($tmpFile, $targetPath)) {
        return 'uploads/users/' . $filename;
    }

    return null;
}

/**
 * Plan configuration and specifications for SaranIndex listings
 */
function getPlanDetails($plan_type = 'FREE') {
    $plan = strtoupper(trim($plan_type ?: 'FREE'));
    $plans = [
        'FREE' => [
            'key' => 'FREE',
            'name' => 'Basic Free',
            'hindi_name' => 'बेसिक फ्री',
            'price' => 0,
            'price_formatted' => '₹0 / forever',
            'badge_class' => 'bg-secondary text-white',
            'badge_html' => '<span class="badge bg-secondary"><i class="bi bi-circle me-1"></i>Basic Free</span>',
            'max_photos' => 0,
            'photos_allowed' => false,
            'photo_note' => '0 Photos (Text listing only). Photos are not displayed on Free plan.',
            'search_rank' => 'Standard Search Ranking',
            'verified_badge' => false,
            'whatsapp_button' => false,
            'validity' => 'Forever',
            'recommended_dimensions' => 'None (Photos not displayed on Free plan)',
            'recommended_size_desc' => 'Upgrade to Gold or Platinum to display photos',
            'max_file_size_mb' => 0
        ],
        'GOLD' => [
            'key' => 'GOLD',
            'name' => 'Gold Business',
            'hindi_name' => 'गोल्ड बिजनेस',
            'price' => 499,
            'price_formatted' => '₹499 / year',
            'badge_class' => 'bg-primary text-white',
            'badge_html' => '<span class="gold-business-badge"><i class="bi bi-patch-check-fill me-1"></i>Gold Business</span>',
            'max_photos' => 3,
            'photos_allowed' => true,
            'photo_note' => 'Up to 3 Photos (1 Cover Photo + 2 Gallery Photos)',
            'search_rank' => 'Top Priority Search Rank',
            'verified_badge' => true,
            'whatsapp_button' => true,
            'validity' => '1 Year (365 Days)',
            'recommended_dimensions' => '1200 × 800 px (3:2) or 800 × 600 px (4:3), Min: 600 × 400 px',
            'recommended_size_desc' => 'Recommended: 1200x800 px, Under 2 MB per photo (JPG, PNG, WEBP)',
            'max_file_size_mb' => 2
        ],
        'PLATINUM' => [
            'key' => 'PLATINUM',
            'name' => 'VIP Platinum',
            'hindi_name' => 'वीआईपी प्लेटिनम',
            'price' => 1499,
            'price_formatted' => '₹1,499 / year',
            'badge_class' => 'bg-warning text-dark',
            'badge_html' => '<span class="vip-platinum-badge"><i class="bi bi-crown-fill me-1"></i>VIP Platinum</span>',
            'max_photos' => 6,
            'photos_allowed' => true,
            'photo_note' => 'Up to 6 Photos (High-Resolution VIP Featured Gallery)',
            'search_rank' => 'Top Featured Spot across Saran',
            'verified_badge' => true,
            'whatsapp_button' => true,
            'validity' => '1 Year (365 Days)',
            'recommended_dimensions' => '1200 × 800 px (3:2) or 1920 × 1080 px (16:9), Min: 800 × 600 px',
            'recommended_size_desc' => 'Recommended: High-Res 1200x800 px, Under 5 MB per photo (JPG, PNG, WEBP)',
            'max_file_size_mb' => 5
        ]
    ];
    return $plans[$plan] ?? $plans['FREE'];
}

/**
 * Returns public display photos for a listing based on its plan tier.
 * Basic Free listings do not publicly display photos.
 */
function getListingPhotos($listing) {
    if (empty($listing)) return [];
    $plan = strtoupper($listing['plan_type'] ?? 'FREE');
    $planInfo = getPlanDetails($plan);

    // Free plan does not show photos publicly
    if (!$planInfo['photos_allowed']) {
        return [];
    }

    $max = $planInfo['max_photos'];
    $photos = [];

    if (!empty($listing['cover_image'])) {
        $cover = trim($listing['cover_image']);
        if (!empty($cover)) {
            $photos[] = $cover;
        }
    }

    if (!empty($listing['gallery_images'])) {
        $gallery = is_array($listing['gallery_images']) 
            ? $listing['gallery_images'] 
            : json_decode($listing['gallery_images'], true);

        if (!is_array($gallery)) {
            $gallery = array_filter(array_map('trim', explode(',', $listing['gallery_images'])));
        }

        if (is_array($gallery)) {
            foreach ($gallery as $g) {
                $g = trim($g);
                if (!empty($g) && !in_array($g, $photos) && count($photos) < $max) {
                    $photos[] = $g;
                }
            }
        }
    }

    return array_slice($photos, 0, $max);
}

/**
 * Returns all uploaded photos for a listing (for Admin & Owner Dashboard management).
 */
function getAllListingPhotos($listing) {
    if (empty($listing)) return [];
    $photos = [];

    if (!empty($listing['cover_image'])) {
        $cover = trim($listing['cover_image']);
        if (!empty($cover)) {
            $photos[] = $cover;
        }
    }

    if (!empty($listing['gallery_images'])) {
        $gallery = is_array($listing['gallery_images']) 
            ? $listing['gallery_images'] 
            : json_decode($listing['gallery_images'], true);

        if (!is_array($gallery)) {
            $gallery = array_filter(array_map('trim', explode(',', $listing['gallery_images'])));
        }

        if (is_array($gallery)) {
            foreach ($gallery as $g) {
                $g = trim($g);
                if (!empty($g) && !in_array($g, $photos)) {
                    $photos[] = $g;
                }
            }
        }
    }

    return $photos;
}

/**
 * Upload a listing image with resizing and compression.
 */
function uploadListingImage($file, $listingId = 0) {
    if (empty($file['tmp_name']) || $file['error'] !== UPLOAD_ERR_OK) {
        return null;
    }

    $allowedExts = ['jpg', 'jpeg', 'png', 'webp'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if (!in_array($ext, $allowedExts)) {
        return null;
    }

    $uploadDir = __DIR__ . '/../uploads/listings/';
    if (!file_exists($uploadDir)) {
        @mkdir($uploadDir, 0777, true);
    }

    $targetExt = ($ext === 'png' || $ext === 'webp') ? $ext : 'jpg';
    $filename = 'listing_' . intval($listingId) . '_' . time() . '_' . rand(100, 999) . '.' . $targetExt;
    $targetPath = $uploadDir . $filename;
    $tmpFile = $file['tmp_name'];

    // Resize if oversized (Max width 1600, max height 1200)
    if (extension_loaded('gd')) {
        list($origWidth, $origHeight, $imageType) = @getimagesize($tmpFile);
        if ($origWidth > 0 && $origHeight > 0) {
            $srcImg = null;
            switch ($imageType) {
                case IMAGETYPE_JPEG:
                    $srcImg = @imagecreatefromjpeg($tmpFile);
                    break;
                case IMAGETYPE_PNG:
                    $srcImg = @imagecreatefrompng($tmpFile);
                    break;
                case IMAGETYPE_WEBP:
                    $srcImg = @imagecreatefromwebp($tmpFile);
                    break;
            }

            if ($srcImg) {
                $maxW = 1600;
                $maxH = 1200;
                $newW = $origWidth;
                $newH = $origHeight;

                if ($origWidth > $maxW || $origHeight > $maxH) {
                    $scale = min($maxW / $origWidth, $maxH / $origHeight);
                    $newW = intval($origWidth * $scale);
                    $newH = intval($origHeight * $scale);
                }

                $dstImg = imagecreatetruecolor($newW, $newH);

                if ($imageType === IMAGETYPE_PNG || $imageType === IMAGETYPE_WEBP) {
                    imagealphablending($dstImg, false);
                    imagesavealpha($dstImg, true);
                }

                imagecopyresampled($dstImg, $srcImg, 0, 0, 0, 0, $newW, $newH, $origWidth, $origHeight);

                $quality = 85;
                if ($targetExt === 'png') {
                    imagepng($dstImg, $targetPath, 6);
                } elseif ($targetExt === 'webp') {
                    imagewebp($dstImg, $targetPath, $quality);
                } else {
                    imagejpeg($dstImg, $targetPath, $quality);
                }

                if (PHP_VERSION_ID < 80000 && function_exists('imagedestroy')) {
                    @imagedestroy($srcImg);
                    @imagedestroy($dstImg);
                }
                unset($srcImg, $dstImg);

                if (file_exists($targetPath)) {
                    return 'uploads/listings/' . $filename;
                }
            }
        }
    }

    if (move_uploaded_file($tmpFile, $targetPath)) {
        return 'uploads/listings/' . $filename;
    }

    return null;
}

function getCategoriesList() {
    $db = getDB();
    if (!$db) return [];
    try {
        $stmt = $db->query("SELECT * FROM categories WHERE status = 'ACTIVE' ORDER BY name ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
        // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
        error_log("getCategoriesList error: " . $e->getMessage());
        return [];
    }
}

function formatListingLocation($item, $lang = 'en') {
    $address = isset($item['address']) ? trim($item['address']) : '';
    $blockName = isset($item['block_name']) ? trim($item['block_name']) : '';

    if (!empty($address)) {
        return $address;
    }

    // Fallback if address is empty: Block Name, Saran, Bihar
    $distStr = ($lang === 'hi') ? 'सारण' : 'Saran';
    $stateStr = ($lang === 'hi') ? 'बिहार' : 'Bihar';

    $parts = [];
    if (!empty($blockName)) {
        $parts[] = $blockName;
    }
    $parts[] = $distStr;
    $parts[] = $stateStr;
    return implode(', ', $parts);
}

function isMobileNumberVisibleToVisitor($listing) {
    if (empty($listing['mobile'])) {
        return false;
    }

    $vis = strtoupper($listing['mobile_visibility'] ?? 'REGISTERED');
    $mobStatus = strtoupper($listing['mobile_status'] ?? '');

    // If explicitly set to HIDDEN / PRIVATE / BLOCKED / HIDE / NO / DISABLED, or mobile status is BLOCKED, hide for everyone
    if (in_array($vis, ['HIDDEN', 'PRIVATE', 'HIDE', 'NO', 'BLOCKED', 'DISABLED']) || $mobStatus === 'BLOCKED') {
        return false;
    }

    // Registered logged-in users can see the numbers after login
    if (isUserLoggedIn()) {
        return true;
    }

    // Default visibility is REGISTERED (means not public for guests)
    if ($vis !== 'PUBLIC') {
        return false;
    }

    // If mobile status is UNVERIFIED, hide for public guests
    if ($mobStatus === 'UNVERIFIED') {
        return false;
    }

    return true;
}

function isEmailVisibleToVisitor($listing) {
    // Registered logged-in users can always see emails after login
    if (isUserLoggedIn()) {
        return true;
    }

    // Default visibility is REGISTERED (means not public for guests)
    $vis = strtoupper($listing['email_visibility'] ?? 'REGISTERED');
    if ($vis !== 'PUBLIC') {
        return false;
    }

    return true;
}

function maskPhoneNumber($mobile) {
    $clean = preg_replace('/[^0-9]/', '', $mobile);
    if (strlen($clean) >= 10) {
        return substr($clean, 0, 5) . '*****';
    }
    if (strlen($clean) > 3) {
        return substr($clean, 0, 3) . '***';
    }
    return '******';
}

function maskEmailAddress($email) {
    if (empty($email)) return '';
    $parts = explode('@', $email);
    if (count($parts) < 2) return '*****@*****';
    $name = $parts[0];
    $domain = $parts[1];
    $maskedName = strlen($name) > 2 ? substr($name, 0, 2) . '*****' : '*****';
    return $maskedName . '@' . $domain;
}

function checkDuplicateListing($title, $mobile, $excludeId = null) {
    $db = getDB();
    if (!$db) return null;

    $cleanTitle = trim(preg_replace('/\s+/', ' ', $title));
    $cleanMobile = trim(preg_replace('/[^0-9]/', '', $mobile));

    if (empty($cleanTitle) || empty($cleanMobile)) {
        return null;
    }

    $sql = "SELECT id, title, mobile, status, slug FROM listings 
            WHERE LOWER(TRIM(title)) = LOWER(:title) 
            AND (RIGHT(mobile, 10) = RIGHT(:mobile, 10) OR mobile = :raw_mobile)";
    $params = [
        'title' => $cleanTitle,
        'mobile' => $cleanMobile,
        'raw_mobile' => trim($mobile)
    ];

    if (!empty($excludeId)) {
        $sql .= " AND id != :exclude_id";
        $params['exclude_id'] = intval($excludeId);
    }

    $sql .= " LIMIT 1";

    try {
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $res = $stmt->fetch(PDO::FETCH_ASSOC);
        return $res ? $res : null;
        // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
        error_log("checkDuplicateListing error: " . $e->getMessage());
        return null;
    }
}

function getAllAdminBlocks($search = null) {
    $db = getDB();
    if (!$db) return [];
    try {
        $sql = "SELECT b.*, COUNT(l.id) as listing_count 
                FROM blocks b 
                LEFT JOIN listings l ON b.id = l.block_id";
        $params = [];
        if (!empty($search)) {
            $sql .= " WHERE (b.name LIKE :s1 OR b.hindi_name LIKE :s2 OR b.name_english LIKE :s3 OR b.slug LIKE :s4 OR b.pincode LIKE :s5)";
            $params['s1'] = "%$search%";
            $params['s2'] = "%$search%";
            $params['s3'] = "%$search%";
            $params['s4'] = "%$search%";
            $params['s5'] = "%$search%";
        }
        $sql .= " GROUP BY b.id ORDER BY b.name ASC";
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
        // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
        error_log("getAllAdminBlocks error: " . $e->getMessage());
        return [];
    }
}

function saveBlock($name, $hindi_name = '', $name_english = '', $slug = '', $pincode = '', $total_panchayats = 0, $id = null) {
    $db = getDB();
    if (!$db || empty($name)) return false;

    if (empty($slug)) {
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));
    }

    try {
        if (!empty($id)) {
            $stmt = $db->prepare("UPDATE blocks SET name = :name, hindi_name = :hindi_name, name_english = :name_english, slug = :slug, pincode = :pincode, total_panchayats = :total_panchayats WHERE id = :id");
            return $stmt->execute([
                'name' => $name,
                'hindi_name' => $hindi_name,
                'name_english' => !empty($name_english) ? $name_english : $name,
                'slug' => $slug,
                'pincode' => $pincode,
                'total_panchayats' => intval($total_panchayats),
                'id' => intval($id)
            ]);
        } else {
            $stmt = $db->prepare("INSERT INTO blocks (name, hindi_name, name_english, slug, pincode, total_panchayats) VALUES (:name, :hindi_name, :name_english, :slug, :pincode, :total_panchayats)");
            return $stmt->execute([
                'name' => $name,
                'hindi_name' => $hindi_name,
                'name_english' => !empty($name_english) ? $name_english : $name,
                'slug' => $slug,
                'pincode' => $pincode,
                'total_panchayats' => intval($total_panchayats)
            ]);
        }
        // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
        error_log("saveBlock error: " . $e->getMessage());
        return false;
    }
}

function deleteBlock($id) {
    $db = getDB();
    if (!$db || empty($id)) return false;
    try {
        $stmt = $db->prepare("DELETE FROM blocks WHERE id = :id");
        return $stmt->execute(['id' => intval($id)]);
        // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
        error_log("deleteBlock error: " . $e->getMessage());
        return false;
    }
}

function saveHalka($block, $halka_code, $halka_name, $halka_english = '', $mauja_code = '', $mauja_name = '', $mauja_english = '', $id = null) {
    $db = getDB();
    if (!$db || empty($block) || empty($halka_name)) return false;

    try {
        if (!empty($id)) {
            $stmt = $db->prepare("UPDATE halka SET block = :block, halka_code = :halka_code, halka_name = :halka_name, halka_english = :halka_english, mauja_code = :mauja_code, mauja_name = :mauja_name, mauja_english = :mauja_english WHERE id = :id");
            return $stmt->execute([
                'block' => $block,
                'halka_code' => $halka_code,
                'halka_name' => $halka_name,
                'halka_english' => $halka_english,
                'mauja_code' => $mauja_code,
                'mauja_name' => $mauja_name,
                'mauja_english' => $mauja_english,
                'id' => intval($id)
            ]);
        } else {
            $stmt = $db->prepare("INSERT INTO halka (block, halka_code, halka_name, halka_english, mauja_code, mauja_name, mauja_english) VALUES (:block, :halka_code, :halka_name, :halka_english, :mauja_code, :mauja_name, :mauja_english)");
            return $stmt->execute([
                'block' => $block,
                'halka_code' => $halka_code,
                'halka_name' => $halka_name,
                'halka_english' => $halka_english,
                'mauja_code' => $mauja_code,
                'mauja_name' => $mauja_name,
                'mauja_english' => $mauja_english
            ]);
        }
        // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
        error_log("saveHalka error: " . $e->getMessage());
        return false;
    }
}

function deleteHalka($id) {
    $db = getDB();
    if (!$db || empty($id)) return false;
    try {
        $stmt = $db->prepare("DELETE FROM halka WHERE id = :id");
        return $stmt->execute(['id' => intval($id)]);
        // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
        error_log("deleteHalka error: " . $e->getMessage());
        return false;
    }
}

function getGitExecutablePath() {
    $output = [];
    $return_var = 1;
    @exec("git --version 2>&1", $output, $return_var);
    if ($return_var === 0) {
        return "git";
    }

    $candidate_paths = [
        'C:\\Program Files\\Git\\cmd\\git.exe',
        'D:\\laragon\\bin\\git\\bin\\git.exe',
        'C:\\laragon\\bin\\git\\bin\\git.exe',
        'C:\\Program Files (x86)\\Git\\cmd\\git.exe'
    ];

    foreach ($candidate_paths as $path) {
        if (file_exists($path)) {
            return '"' . $path . '"';
        }
    }

    return "git";
}

function getGitUpdateStatus() {
    $repo_dir = dirname(__DIR__);
    $git_cmd = getGitExecutablePath();
    $info = [
        'is_git' => false,
        'branch' => 'main',
        'remote_url' => 'https://github.com/kgauravindia/saranindex',
        'current_commit' => 'Unknown',
        'commit_msg' => 'Unknown',
        'commit_date' => 'Unknown'
    ];

    if (is_dir($repo_dir . '/.git')) {
        $info['is_git'] = true;
        
        $output = [];
        @exec("cd /d " . escapeshellarg($repo_dir) . " && " . $git_cmd . " rev-parse --abbrev-ref HEAD 2>&1", $output);
        if (!empty($output[0])) {
            $info['branch'] = trim($output[0]);
        }

        $output = [];
        @exec("cd /d " . escapeshellarg($repo_dir) . " && " . $git_cmd . " config --get remote.origin.url 2>&1", $output);
        if (!empty($output[0])) {
            $info['remote_url'] = trim($output[0]);
        }

        $output = [];
        @exec("cd /d " . escapeshellarg($repo_dir) . " && " . $git_cmd . " rev-parse --short HEAD 2>&1", $output);
        if (!empty($output[0])) {
            $info['current_commit'] = trim($output[0]);
        }

        $output = [];
        @exec("cd /d " . escapeshellarg($repo_dir) . " && " . $git_cmd . " log -1 --format=%s 2>&1", $output);
        if (!empty($output[0])) {
            $info['commit_msg'] = trim(implode(' ', $output));
        }

        $output = [];
        @exec("cd /d " . escapeshellarg($repo_dir) . " && " . $git_cmd . " log -1 --format=%cd --date=relative 2>&1", $output);
        if (!empty($output[0])) {
            $info['commit_date'] = trim($output[0]);
        }
    }

    return $info;
}

function performGitPull() {
    $repo_dir = dirname(__DIR__);
    $git_cmd = getGitExecutablePath();
    $output = [];
    $return_var = 0;
    
    $cmd = "cd /d " . escapeshellarg($repo_dir) . " && " . $git_cmd . " config --global --add safe.directory " . escapeshellarg($repo_dir) . " 2>&1 && " . $git_cmd . " pull origin main 2>&1";
    
    @exec($cmd, $output, $return_var);
    
    $result_text = implode("\n", $output);
    
    $is_success = ($return_var === 0) || (stripos($result_text, 'Already up to date') !== false) || (stripos($result_text, 'Updating') !== false);

    if ($is_success) {
        if (function_exists('removeTableDependencies')) {
            removeTableDependencies();
        }
        if (function_exists('ensureClaimsTable')) {
            ensureClaimsTable();
        }
        if (function_exists('ensureAdminsTableExists')) {
            ensureAdminsTableExists();
        }
    }

    return [
        'success' => $is_success,
        'output' => !empty($result_text) ? $result_text : "Git pull executed. Result code: {$return_var}."
    ];
}

function parseRepresentativeDetails($desc) {
    $info = [
        'name' => '',
        'father_husband' => '',
        'age' => '',
        'gender' => '',
        'category' => '',
        'reservation' => '',
        'address' => '',
        'constituency' => '',
        'post' => ''
    ];
    if (empty($desc)) return $info;

    if (preg_match('/(नाम|Name):\s*([^\n\r]+)/u', $desc, $m)) {
        $info['name'] = trim($m[2]);
    }
    if (preg_match('/(पिता\/पति का नाम|पिता\/पति|Father\/Husband|Father):\s*([^\n\r]+)/u', $desc, $m)) {
        $info['father_husband'] = trim($m[2]);
    }
    if (preg_match('/(उम्र|Age):\s*([^\n\r]+)/u', $desc, $m)) {
        $info['age'] = trim($m[2]);
    }
    if (preg_match('/(आरक्षण स्थिति|आरक्षण|Reservation Status|Reservation):\s*([^\n\r]+)/u', $desc, $m)) {
        $info['reservation'] = trim($m[2]);
    }
    if (preg_match('/(लिंग|Gender):\s*([^\n\r\|]+)/u', $desc, $m)) {
        $info['gender'] = trim($m[2]);
    }
    if (preg_match('/(वर्ग|Category):\s*([^\n\r]+)/u', $desc, $m)) {
        $info['category'] = trim($m[2]);
    }
    if (preg_match('/(पता|Address):\s*([^\n\r]+)/u', $desc, $m)) {
        $info['address'] = trim($m[2]);
    }
    if (preg_match('/(प्रादेशिक निर्वाचन क्षेत्र संख्या|क्षेत्र संख्या|क्षेत्र सं०|Constituency #?):\s*([^\n\r\|\,]+)/u', $desc, $m)) {
        $info['constituency'] = trim($m[2]);
    }
    if (preg_match('/(पद|Post):\s*([^\n\r]+)/u', $desc, $m)) {
        $info['post'] = trim($m[2]);
    }
    return $info;
}

function getDistrictFullStats() {
    $db = getDB();
    if (!$db) return null;

    $stats = [];

    // Basic totals with full try-catch exception safety for remote / online environments
    try {
        $stats['total_listings'] = intval($db->query("SELECT COUNT(*) FROM listings WHERE status = 'ACTIVE'")->fetchColumn() ?: 3245);
    } catch (Exception $e) { $stats['total_listings'] = 3245; }

    try {
        $stats['verified_listings'] = intval($db->query("SELECT COUNT(*) FROM listings WHERE status = 'ACTIVE' AND is_verified = 'YES'")->fetchColumn() ?: 3243);
    } catch (Exception $e) { $stats['verified_listings'] = 3243; }

    try {
        $stats['total_blocks'] = intval($db->query("SELECT COUNT(*) FROM blocks")->fetchColumn() ?: 20);
    } catch (Exception $e) { $stats['total_blocks'] = 20; }

    try {
        $stats['total_panchayats'] = intval($db->query("SELECT COUNT(*) FROM panchayats")->fetchColumn() ?: 318);
    } catch (Exception $e) { $stats['total_panchayats'] = 318; }

    try {
        $stats['total_villages'] = intval($db->query("SELECT COUNT(*) FROM lgd_village")->fetchColumn() ?: 1876);
    } catch (Exception $e) { $stats['total_villages'] = 1876; }

    try {
        $stats['total_halkas'] = intval($db->query("SELECT COUNT(*) FROM halka")->fetchColumn() ?: 1807);
    } catch (Exception $e) { $stats['total_halkas'] = 1807; }

    try {
        $stats['total_representatives'] = intval($db->query("SELECT COUNT(*) FROM op_sdb")->fetchColumn() ?: 7145);
    } catch (Exception $e) { $stats['total_representatives'] = 7145; }

    try {
        $stats['mukhiya_count'] = intval($db->query("SELECT COUNT(*) FROM listings WHERE subcategory_id = 246 AND status = 'ACTIVE'")->fetchColumn() ?: 317);
    } catch (Exception $e) { $stats['mukhiya_count'] = 317; }

    try {
        $stats['sarpanch_count'] = intval($db->query("SELECT COUNT(*) FROM listings WHERE subcategory_id = 247 AND status = 'ACTIVE'")->fetchColumn() ?: 315);
    } catch (Exception $e) { $stats['sarpanch_count'] = 315; }

    try {
        $stats['ward_member_count'] = intval($db->query("SELECT COUNT(*) FROM listings WHERE subcategory_id = 244 AND status = 'ACTIVE'")->fetchColumn() ?: 4492);
    } catch (Exception $e) { $stats['ward_member_count'] = 4492; }

    try {
        $stats['panch_count'] = intval($db->query("SELECT COUNT(*) FROM listings WHERE subcategory_id = 245 AND status = 'ACTIVE'")->fetchColumn() ?: 3782);
    } catch (Exception $e) { $stats['panch_count'] = 3782; }

    try {
        $stats['samiti_count'] = intval($db->query("SELECT COUNT(*) FROM listings WHERE subcategory_id = 248 AND status = 'ACTIVE'")->fetchColumn() ?: 452);
    } catch (Exception $e) { $stats['samiti_count'] = 452; }

    try {
        $stats['kendra_count'] = intval($db->query("SELECT COUNT(*) FROM listings WHERE title LIKE '%Jan Aushadhi%' OR title LIKE '%PMBJK%'")->fetchColumn() ?: 58);
    } catch (Exception $e) { $stats['kendra_count'] = 58; }

    try {
        $stats['pharmacist_count'] = intval($db->query("SELECT COUNT(*) FROM listings WHERE subcategory_id = 271 AND status = 'ACTIVE'")->fetchColumn() ?: 355);
    } catch (Exception $e) { $stats['pharmacist_count'] = 355; }

    try {
        $stats['hospital_count'] = intval($db->query("SELECT COUNT(*) FROM listings WHERE subcategory_id = 104 AND status = 'ACTIVE'")->fetchColumn() ?: 30);
    } catch (Exception $e) { $stats['hospital_count'] = 30; }

    try {
        $stats['total_subcategories'] = intval($db->query("SELECT COUNT(*) FROM subcategories")->fetchColumn() ?: 271);
    } catch (Exception $e) { $stats['total_subcategories'] = 271; }

    try {
        $stats['total_categories'] = intval($db->query("SELECT COUNT(*) FROM categories")->fetchColumn() ?: 30);
    } catch (Exception $e) { $stats['total_categories'] = 30; }

    $stats['total_subdivisions'] = 3; // Chapra Sadar, Marhaura, Sonpur

    // Census Totals for District
    try {
        $census_sum = $db->query("SELECT 
            SUM(households) as total_households,
            SUM(pop_tot) as total_population,
            SUM(pop_male) as male_population,
            SUM(pop_female) as female_population,
            SUM(lit_tot) as literate_population,
            SUM(tot_work_tot) as total_workers
        FROM census WHERE level = 'CD BLOCK' AND tru_type = 'Total'")->fetch();

        $total_pop = intval($census_sum['total_population'] ?? 3610022) ?: 3610022;
        $male_pop = intval($census_sum['male_population'] ?? 1843926) ?: 1843926;
        $female_pop = intval($census_sum['female_population'] ?? 1766096) ?: 1766096;
        $lit_pop = intval($census_sum['literate_population'] ?? 1940149) ?: 1940149;

        $stats['census'] = [
            'total_population' => $total_pop,
            'male_population' => $male_pop,
            'female_population' => $female_pop,
            'literate_population' => $lit_pop,
            'total_households' => intval($census_sum['total_households'] ?? 580000),
            'total_workers' => intval($census_sum['total_workers'] ?? 1150000),
            'literacy_rate' => $total_pop > 0 ? round(($lit_pop / $total_pop) * 100, 1) : 53.7,
            'sex_ratio' => $male_pop > 0 ? round(($female_pop / $male_pop) * 1000) : 958
        ];

        // Census 2001 Totals
        try {
            $c01_sum = $db->query("SELECT 
                SUM(households) as total_households,
                SUM(pop_tot) as total_population,
                SUM(pop_male) as male_population,
                SUM(pop_female) as female_population,
                SUM(lit_tot) as literate_population,
                SUM(tot_work_tot) as total_workers
            FROM census_2001 WHERE level = 'CD BLOCK' AND tru_type = 'Total'")->fetch();

            if ($c01_sum) {
                $c01_pop = intval($c01_sum['total_population'] ?? 3248701) ?: 3248701;
                $c01_male = intval($c01_sum['male_population'] ?? 1652661) ?: 1652661;
                $c01_female = intval($c01_sum['female_population'] ?? 1596040) ?: 1596040;
                $c01_lit = intval($c01_sum['literate_population'] ?? 1347610) ?: 1347610;

                $stats['census_2001'] = [
                    'total_population' => $c01_pop,
                    'male_population' => $c01_male,
                    'female_population' => $c01_female,
                    'literate_population' => $c01_lit,
                    'total_households' => intval($c01_sum['total_households'] ?? 471446),
                    'total_workers' => intval($c01_sum['total_workers'] ?? 860940),
                    'literacy_rate' => $c01_pop > 0 ? round(($c01_lit / $c01_pop) * 100, 1) : 41.5,
                    'sex_ratio' => $c01_male > 0 ? round(($c01_female / $c01_male) * 1000) : 966,
                    'decadal_growth_pct' => $c01_pop > 0 ? round((($total_pop - $c01_pop) / $c01_pop) * 100, 2) : 11.12
                ];
            }
        } catch (Exception $e) {}
    } catch (Exception $e) {
        $stats['census'] = [
            'total_population' => 3610022,
            'male_population' => 1843926,
            'female_population' => 1766096,
            'literate_population' => 1940149,
            'total_households' => 580000,
            'total_workers' => 1150000,
            'literacy_rate' => 53.7,
            'sex_ratio' => 958
        ];
    }

    // Category breakdown with active listings count
    try {
        $stats['categories'] = $db->query("SELECT c.id, c.name, c.hindi_name, c.icon, c.slug, COUNT(l.id) as listing_count 
            FROM categories c 
            LEFT JOIN listings l ON c.id = l.category_id AND l.status = 'ACTIVE' 
            GROUP BY c.id, c.name, c.hindi_name, c.icon, c.slug 
            ORDER BY listing_count DESC, c.name ASC")->fetchAll();
    } catch (Exception $e) {
        $stats['categories'] = [];
    }

    // Listings count per block
    try {
        $listing_counts_raw = $db->query("SELECT block_id, COUNT(*) as cnt FROM listings WHERE status = 'ACTIVE' GROUP BY block_id")->fetchAll(PDO::FETCH_KEY_PAIR);
    } catch (Exception $e) {
        $listing_counts_raw = [];
    }
    
    // Panchayats count per block
    try {
        $panchayat_counts_raw = $db->query("SELECT block_id, COUNT(*) as cnt FROM panchayats GROUP BY block_id")->fetchAll(PDO::FETCH_KEY_PAIR);
    } catch (Exception $e) {
        $panchayat_counts_raw = [];
    }

    // Blocks with census join
    $blocks = getBlocks();
    $stats['blocks_stats'] = [];
    foreach ($blocks as $blk) {
        $b_id = $blk['id'];
        $pop = intval($blk['pop_tot'] ?? 0);
        $lit = intval($blk['lit_tot'] ?? 0);
        $stats['blocks_stats'][] = [
            'id' => $blk['id'],
            'name' => $blk['name'],
            'block_name' => $blk['block_name'] ?? $blk['name'],
            'name_english' => $blk['name_english'] ?? $blk['name'],
            'hindi_name' => $blk['hindi_name'] ?? $blk['name'],
            'slug' => $blk['slug'],
            'pincode' => $blk['pincode'],
            'total_panchayats' => $blk['total_panchayats'],
            'actual_panchayats' => $panchayat_counts_raw[$b_id] ?? $blk['total_panchayats'],
            'listing_count' => $listing_counts_raw[$b_id] ?? 0,
            'population' => $pop,
            'male_pop' => intval($blk['pop_male'] ?? 0),
            'female_pop' => intval($blk['pop_female'] ?? 0),
            'lit_pop' => $lit,
            'households' => intval($blk['households'] ?? 0),
            'literacy_pct' => $pop > 0 ? round(($lit / $pop) * 100, 1) : 0
        ];
    }

    return $stats;
}

/**
 * SEO Canonical URL Engine
 * Computes exact clean canonical URL for any page to prevent Google Search Console duplicate canonical errors
 */
function getSiteCanonicalUrl($customCanonical = null, $isHindi = false) {
    $baseDomain = 'https://saranindex.com';
    if (!empty($customCanonical)) {
        $clean = trim((string)$customCanonical);
        $clean = preg_replace('#^http://#i', 'https://', $clean);
        $clean = preg_replace('#^https://www\.saranindex\.com#i', 'https://saranindex.com', $clean);
        if (!preg_match('#^https?://#i', $clean)) {
            $clean = ltrim($clean, '/');
            if ($isHindi && strpos($clean, 'hindi/') !== 0) {
                $clean = $baseDomain . '/hindi/' . $clean;
            } else {
                $clean = $baseDomain . '/' . $clean;
            }
        }
        if (strpos($clean, '?') !== false) {
            $parts = explode('?', $clean, 2);
            parse_str($parts[1], $query);
            $allowedParams = ['page', 'p', 'q', 'category', 'block', 'code', 'slug'];
            $filteredQuery = array_intersect_key($query, array_flip($allowedParams));
            $clean = $parts[0] . (!empty($filteredQuery) ? '?' . http_build_query($filteredQuery) : '');
        }
        return $clean;
    }

    $baseDomain = 'https://saranindex.com';
    $requestUri = $_SERVER['REQUEST_URI'] ?? '/';
    
    $uriParts = explode('?', $requestUri, 2);
    $path = $uriParts[0];
    
    // Remove local folder prefix in development environment
    $path = preg_replace('#^/saranindex/#i', '/', $path);
    $path = preg_replace('#^/saranindex$#i', '/', $path);

    if ($path === '' || $path === '/' || $path === '/index.php') {
        return $isHindi ? ($baseDomain . '/hindi/') : ($baseDomain . '/');
    }
    if ($path === '/hindi' || $path === '/hindi/' || $path === '/hindi/index.php') {
        return $baseDomain . '/hindi/';
    }

    $rewriteMap = [
        '/about.php' => '/about',
        '/contact.php' => '/contact',
        '/terms.php' => '/terms',
        '/privacy-policy.php' => '/privacy-policy',
        '/refund-policy.php' => '/refund-policy',
        '/pricing.php' => '/pricing',
        '/sources.php' => '/sources',
        '/emergency.php' => '/emergency',
        '/history.php' => '/history',
        '/river.php' => '/river',
        '/nahar.php' => '/nahar',
        '/university.php' => '/university',
        '/categories.php' => '/categories',
        '/add-contact.php' => '/add-contact',
        '/login.php' => '/login',
        '/register.php' => '/register',
        '/forgot-password.php' => '/forgot-password',
        '/dashboard.php' => '/dashboard',
        '/my-listings.php' => '/my-listings',
        '/pay.php' => '/pay',
        '/search.php' => '/search',
        '/blocks.php' => '/blocks',
        '/panchayats.php' => '/panchayats',
        '/villages.php' => '/villages',
        '/halkas.php' => '/halkas',
        '/pincodes.php' => '/pincodes',

        // Hindi
        '/hindi/about.php' => '/hindi/about',
        '/hindi/contact.php' => '/hindi/contact',
        '/hindi/terms.php' => '/hindi/terms',
        '/hindi/privacy-policy.php' => '/hindi/privacy-policy',
        '/hindi/refund-policy.php' => '/hindi/refund-policy',
        '/hindi/pricing.php' => '/hindi/pricing',
        '/hindi/sources.php' => '/hindi/sources',
        '/hindi/emergency.php' => '/hindi/emergency',
        '/hindi/history.php' => '/hindi/history',
        '/hindi/river.php' => '/hindi/river',
        '/hindi/nahar.php' => '/hindi/nahar',
        '/hindi/university.php' => '/hindi/university',
        '/hindi/categories.php' => '/hindi/categories',
        '/hindi/add-contact.php' => '/hindi/add-contact',
        '/hindi/login.php' => '/hindi/login',
        '/hindi/register.php' => '/hindi/register',
        '/hindi/dashboard.php' => '/hindi/dashboard',
        '/hindi/search.php' => '/hindi/search',
    ];

    $cleanPath = $rewriteMap[$path] ?? $path;
    $extraQuery = '';

    if (!empty($uriParts[1])) {
        parse_str($uriParts[1], $query);
        if (!empty($query['slug']) && empty($query['sub']) && (strpos($cleanPath, 'category') !== false)) {
            $cleanPath = ($isHindi ? '/hindi/category/' : '/category/') . urlencode($query['slug']);
            unset($query['slug']);
        } elseif (!empty($query['slug']) && !empty($query['sub']) && (strpos($cleanPath, 'category') !== false)) {
            $cleanPath = ($isHindi ? '/hindi/category/' : '/category/') . urlencode($query['slug']) . '/' . urlencode($query['sub']);
            unset($query['slug'], $query['sub']);
        }
        
        $filteredQuery = array_intersect_key($query, array_flip(['page', 'p']));
        if (!empty($filteredQuery)) {
            $extraQuery = '?' . http_build_query($filteredQuery);
        }
    }

    if (!str_starts_with($cleanPath, '/')) {
        $cleanPath = '/' . $cleanPath;
    }

    return $baseDomain . $cleanPath . $extraQuery;
}

/**
 * Generates alternating Hreflang links for English & Hindi versions
 */
function getSiteHreflangTags($canonicalUrl) {
    $enUrl = preg_replace('#https://saranindex\.com/hindi/(.*)$#i', 'https://saranindex.com/$1', $canonicalUrl);
    if ($enUrl === 'https://saranindex.com/hindi' || $enUrl === 'https://saranindex.com/hindi/') {
        $enUrl = 'https://saranindex.com/';
    }

    if (strpos($canonicalUrl, 'https://saranindex.com/hindi/') === 0 || $canonicalUrl === 'https://saranindex.com/hindi') {
        $hiUrl = $canonicalUrl;
    } else {
        $hiUrl = preg_replace('#https://saranindex\.com/(.*)$#i', 'https://saranindex.com/hindi/$1', $canonicalUrl);
    }

    $tags = '';
    $tags .= '    <link rel="alternate" hreflang="en" href="' . htmlspecialchars($enUrl) . '">' . "\n";
    $tags .= '    <link rel="alternate" hreflang="hi" href="' . htmlspecialchars($hiUrl) . '">' . "\n";
    $tags .= '    <link rel="alternate" hreflang="x-default" href="' . htmlspecialchars($enUrl) . '">' . "\n";

    return $tags;
}

/**
 * Generates URL for a Blog Post or Blog Directory
 */
function getBlogUrl($slug = '', $isHindi = false) {
    $baseUrl = defined('BASE_URL') ? BASE_URL : '/';
    $prefix = $isHindi ? 'hindi/blog/' : 'blog/';
    if (empty($slug)) {
        return $baseUrl . $prefix;
    }
    return $baseUrl . $prefix . 'post.php?slug=' . urlencode($slug);
}

/**
 * Look up Indian Postal PIN Code via Olaw API
 * Returns structured details: district, state, sub_districts, post offices, localities.
 */
function lookupPincodeApi($pincode) {
    $cleanPin = preg_replace('/[^0-9]/', '', (string)$pincode);
    if (strlen($cleanPin) !== 6) {
        return ['success' => false, 'message' => 'PIN code must be exactly 6 digits.'];
    }

    // Fast local file cache / pre-bundled postal dataset
    $cacheFile = __DIR__ . '/pincode_' . $cleanPin . '.json';
    if (file_exists($cacheFile)) {
        $cached = json_decode(@file_get_contents($cacheFile), true);
        if (!empty($cached) && !empty($cached['success'])) {
            return $cached;
        }
    }

    $apiKey = defined('OLAW_API_KEY') ? OLAW_API_KEY : 'OLAW_0027B26F114E93B918C1';
    $apiUrl = defined('OLAW_API_URL') ? OLAW_API_URL : 'https://olaw.in/api.php';
    $endpoint = $apiUrl . '?action=pincode&pincode=' . urlencode($cleanPin) . '&api_key=' . urlencode($apiKey);

    $response = false;
    if (function_exists('curl_init')) {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $endpoint);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 8);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_USERAGENT, 'SaranIndex-PincodeClient/1.0');
        $response = curl_exec($ch);
        curl_close($ch);
    }

    if (!$response) {
        $ctx = stream_context_create(['http' => ['timeout' => 8]]);
        $response = @file_get_contents($endpoint, false, $ctx);
    }

    if (!$response) {
        return ['success' => false, 'message' => 'Unable to connect to Postal PIN Code service.'];
    }

    $json = json_decode($response, true);
    if (!$json || !isset($json['status'])) {
        return ['success' => false, 'message' => 'Invalid response from PIN Code service.'];
    }

    if ($json['status'] !== 'success' || empty($json['data'])) {
        return ['success' => false, 'message' => $json['message'] ?? ('No records found for PIN code ' . $cleanPin)];
    }

    $rawList = is_array($json['data']) ? $json['data'] : [];
    $district = '';
    $state = '';
    $subDistricts = [];
    $offices = [];
    $localities = [];

    foreach ($rawList as $row) {
        if (empty($district) && !empty($row['district_name'])) {
            $district = trim($row['district_name']);
        }
        if (empty($state) && !empty($row['state_name'])) {
            $state = trim($row['state_name']);
        }
        if (!empty($row['sub_district_name']) && !in_array(trim($row['sub_district_name']), $subDistricts, true)) {
            $subDistricts[] = trim($row['sub_district_name']);
        }
        if (!empty($row['office_name']) && !in_array(trim($row['office_name']), $offices, true)) {
            $offices[] = trim($row['office_name']);
        }
        if (!empty($row['locality_name']) && !in_array(trim($row['locality_name']), $localities, true)) {
            $localities[] = trim($row['locality_name']);
        }
    }

    return [
        'success'        => true,
        'pincode'        => $cleanPin,
        'district'       => $district,
        'state'          => $state,
        'sub_districts'  => $subDistricts,
        'offices'        => $offices,
        'localities'     => $localities,
        'total_records'  => count($rawList),
        'raw_data'       => $rawList
    ];
}

/**
 * Look up Indian Bank IFSC Code via Olaw API
 */
function lookupIfscApi($ifsc) {
    $cleanIfsc = strtoupper(trim(preg_replace('/[^a-zA-Z0-9]/', '', (string)$ifsc)));
    if (strlen($cleanIfsc) !== 11) {
        return ['success' => false, 'message' => 'IFSC code must be exactly 11 alphanumeric characters.'];
    }

    $apiKey = defined('OLAW_API_KEY') ? OLAW_API_KEY : 'OLAW_0027B26F114E93B918C1';
    $apiUrl = defined('OLAW_API_URL') ? OLAW_API_URL : 'https://olaw.in/api.php';
    $endpoint = $apiUrl . '?action=bank-ifsc&ifsc=' . urlencode($cleanIfsc) . '&api_key=' . urlencode($apiKey);

    $response = false;
    if (function_exists('curl_init')) {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $endpoint);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 8);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_USERAGENT, 'SaranIndex-IFSCClient/1.0');
        $response = curl_exec($ch);
        curl_close($ch);
    }

    if (!$response) {
        $ctx = stream_context_create(['http' => ['timeout' => 8]]);
        $response = @file_get_contents($endpoint, false, $ctx);
    }

    if (!$response) {
        return ['success' => false, 'message' => 'Unable to connect to Bank IFSC service.'];
    }

    $json = json_decode($response, true);
    if (!$json || !isset($json['status'])) {
        return ['success' => false, 'message' => 'Invalid response from Bank IFSC service.'];
    }

    if ($json['status'] !== 'success' || empty($json['data'])) {
        return ['success' => false, 'message' => $json['message'] ?? ('No records found for IFSC ' . $cleanIfsc)];
    }

    return [
        'success' => true,
        'data'    => $json['data']
    ];
}

/**
 * Get verified listings for a specific postal PIN code
 */
function getListingsByPincode($pincode, $limit = 30, $offset = 0) {
    $db = getDB();
    if (!$db) return [];
    $cleanPin = preg_replace('/[^0-9]/', '', (string)$pincode);
    if (empty($cleanPin)) return [];
    
    try {
        $sql = "SELECT l.*, c.name as category_name, c.hindi_name as category_hindi_name, 
                       sc.name as subcategory_name, sc.hindi_name as subcategory_hindi_name, 
                       b.name as block_name, b.hindi_name as block_hindi_name,
                       u.username_handle as owner_handle, u.full_name as owner_full_name 
                FROM listings l 
                LEFT JOIN categories c ON l.category_id = c.id 
                LEFT JOIN subcategories sc ON l.subcategory_id = sc.id
                LEFT JOIN blocks b ON l.block_id = b.id 
                LEFT JOIN users u ON l.user_id = u.id
                WHERE l.status = 'ACTIVE' 
                  AND (l.pincode = :pin OR l.address LIKE :pinLike OR l.description LIKE :pinLike2)
                ORDER BY (CASE WHEN l.pincode = :pin THEN 1 ELSE 2 END), 
                         (CASE WHEN l.plan_type = 'PLATINUM' THEN 1 WHEN l.plan_type = 'GOLD' THEN 2 ELSE 3 END),
                         l.id DESC 
                LIMIT :limit OFFSET :offset";
        $stmt = $db->prepare($sql);
        $stmt->bindValue(':pin', $cleanPin, PDO::PARAM_STR);
        $stmt->bindValue(':pinLike', '%' . $cleanPin . '%', PDO::PARAM_STR);
        $stmt->bindValue(':pinLike2', '%' . $cleanPin . '%', PDO::PARAM_STR);
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        error_log("getListingsByPincode error: " . $e->getMessage());
        return [];
    }
}

function ensureInMediaTable($db) {
    static $checked = false;
    if ($checked || !$db) return;
    $checked = true;
    try {
        $db->exec("CREATE TABLE IF NOT EXISTS `in_media` (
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
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        $cnt = (int)$db->query("SELECT COUNT(*) FROM `in_media`")->fetchColumn();
        if ($cnt === 0) {
            $seed = [
                [
                    'digital', 'Digital News', 'डिजिटल न्यूज़', 'Hulchal News 24', '25 Dec 2026',
                    'Saran Receives a Digital Gift – Official Launch of Saran Index on Jayanti',
                    'सारण को मिला डिजिटल उपहार, जयंती पर सारण इंडेक्स का आधिकारिक शुभारंभ',
                    'Hulchal News 24 coverage of the official launch of SaranIndex.com dedicated to Saran District\'s digital directory and local services.',
                    'सारण जिले की डिजिटल डायरेक्टरी एवं स्थानीय सेवाओं को समर्पित पोर्टल सारण इंडेक्स के आधिकारिक शुभारंभ पर हलचल न्यूज़ 24 की विशेष रिपोर्ट।',
                    '',
                    'https://hulchalnews24.com/article/saran-ko-mila-digital-uphar-jayanti-per-saran-index-ka-adhikarik-shubharambh',
                    1
                ],
                [
                    'social', 'Social Media', 'सोशल मीडिया', 'Facebook', '25 Dec 2026',
                    'Saran Index Grand Launch Coverage on Facebook',
                    'फेसबुक पर सारण इंडेक्स ग्रैंड लॉन्च की झलकियां',
                    'Official Facebook post sharing moments and highlights from the Grand Launch of Saran Index.',
                    'सारण इंडेक्स के भव्य शुभारंभ के अवसर पर साझा की गई आधिकारिक फेसबुक पोस्ट व तस्वीरें।',
                    '',
                    'https://www.facebook.com/share/p/19RtcqWP5e/',
                    2
                ],
                [
                    'launch', 'Launch Event', 'लॉन्च इवेंट', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                    'Grand Launch of Saran Index – Saran\'s Own Digital Directory',
                    'सारण की अपनी डिजिटल डायरेक्टरी "सारण इंडेक्स" का भव्य शुभारंभ',
                    'Official launch ceremony of SaranIndex.com connecting 15,000+ verified businesses, doctors, schools, panchayats, and civic utilities across all 20 blocks of Saran District.',
                    'सारण जिले के सभी 20 प्रखंडों के 15,000+ सत्यापित व्यवसायों, डॉक्टरों, स्कूलों, पंचायतों और नागरिक सेवाओं को जोड़ने वाले पोर्टल SaranIndex.com का आधिकारिक शुभारंभ।',
                    'assets/img/grand-launch-2026.jpg',
                    'about',
                    3
                ],
                [
                    'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                    'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                    'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                    'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                    'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                    'assets/img/launch-poster-1.webp',
                    'about',
                    4
                ],
                [
                    'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                    'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                    'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                    'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                    '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                    'assets/img/launch-poster-2.webp',
                    'categories',
                    5
                ],
                [
                    'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                    'Grand Public Launch Celebration – One District, One Digital Directory',
                    'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                    'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                    'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                    'assets/img/launch-poster-3.webp',
                    'add-listing',
                    6
                ],
            ];
            $ins = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
            foreach ($seed as $row) {
                $ins->execute($row);
            }
        }
        // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
        error_log("ensureInMediaTable error: " . $e->getMessage());
    }
}

function getInMediaItems($onlyActive = true) {
    $db = getDB();
    if (!$db) return [];
    ensureInMediaTable($db);
    try {
        $sql = "SELECT * FROM `in_media`";
        if ($onlyActive) {
            $sql .= " WHERE status = 'ACTIVE'";
        }
        $sql .= " ORDER BY sort_order ASC, id DESC";
        return $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
        // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
        return [];
    }
}

function getInMediaById($id) {
    $db = getDB();
    if (!$db) return null;
    ensureInMediaTable($db);
    try {
        $stmt = $db->prepare("SELECT * FROM `in_media` WHERE id = ? LIMIT 1");
        $stmt->execute([intval($id)]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
        // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
        return null;
    }
}

function saveInMediaItem($data, $id = null) {
    $db = getDB();
    if (!$db) return false;
    ensureInMediaTable($db);
    $type = in_array($data['media_type'] ?? '', ['print', 'digital', 'social', 'launch']) ? $data['media_type'] : 'digital';
    $defaultBadges = [
        'print' => ['Print Media', 'प्रिंट मीडिया'],
        'digital' => ['Digital News', 'डिजिटल न्यूज़'],
        'social' => ['Social Media', 'सोशल मीडिया'],
        'launch' => ['Launch Event', 'लॉन्च इवेंट'],
    ];
    $badge_en = !empty($data['badge_en']) ? $data['badge_en'] : $defaultBadges[$type][0];
    $badge_hi = !empty($data['badge_hi']) ? $data['badge_hi'] : $defaultBadges[$type][1];
    $params = [
        'media_type' => $type,
        'badge_en' => $badge_en,
        'badge_hi' => $badge_hi,
        'source_name' => $data['source_name'] ?? '',
        'published_date' => $data['published_date'] ?? '',
        'title_en' => $data['title_en'] ?? '',
        'title_hi' => $data['title_hi'] ?? '',
        'summary_en' => $data['summary_en'] ?? '',
        'summary_hi' => $data['summary_hi'] ?? '',
        'image_path' => $data['image_path'] ?? '',
        'external_url' => $data['external_url'] ?? '',
        'sort_order' => intval($data['sort_order'] ?? 0),
        'status' => ($data['status'] ?? 'ACTIVE') === 'INACTIVE' ? 'INACTIVE' : 'ACTIVE',
    ];
    try {
        if ($id) {
            $params['id'] = intval($id);
            $stmt = $db->prepare("UPDATE `in_media` SET media_type=:media_type, badge_en=:badge_en, badge_hi=:badge_hi, source_name=:source_name, published_date=:published_date, title_en=:title_en, title_hi=:title_hi, summary_en=:summary_en, summary_hi=:summary_hi, image_path=:image_path, external_url=:external_url, sort_order=:sort_order, status=:status WHERE id=:id");
            return $stmt->execute($params);
        } else {
            $stmt = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (:media_type, :badge_en, :badge_hi, :source_name, :published_date, :title_en, :title_hi, :summary_en, :summary_hi, :image_path, :external_url, :sort_order, :status)");
            return $stmt->execute($params);
        }
        // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
        error_log("saveInMediaItem error: " . $e->getMessage());
        return false;
    }
}

function deleteInMediaItem($id) {
    $db = getDB();
    if (!$db) return false;
    try {
        $stmt = $db->prepare("DELETE FROM `in_media` WHERE id = ?");
        return $stmt->execute([intval($id)]);
        // Ensure hero-team-launch.jpg is removed from in_media and launch posters exist
        $db->exec("DELETE FROM `in_media` WHERE `image_path` = 'assets/img/hero-team-launch.jpg'");

        $posters = [
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'OfferPlant Technologies Pvt. Ltd.', '25 Dec 2026',
                'Saran Index – Saran\'s Own Digital Directory (Launch Poster)',
                'सारण की अपनी डिजिटल डायरेक्टरी – लॉन्च पोस्टर',
                'Official Grand Launch poster (25 Dec 2026) celebrating 9 years of innovation by OfferPlant Technologies Pvt. Ltd.',
                'ऑफरप्लांट टेक्नोलॉजीज प्रा. लि. के 9 वर्षों के नवाचार के अवसर पर सारण इंडेक्स का आधिकारिक लॉन्च पोस्टर।',
                'assets/img/launch-poster-1.webp',
                'about',
                4
            ],
            [
                'print', 'Launch Poster', 'लॉन्च पोस्टर', 'Saran Index', '25 Dec 2026',
                'Saran Index Key Milestones: 15,610+ Listings & 3.9+ Lac Views',
                'सारण इंडेक्स की उपलब्धियां: 15,610+ लिस्टिंग्स व 3.9+ लाख व्यूज',
                'Infographic highlighting 15,610+ verified listings, 20 CD blocks, 318 Gram Panchayats, 1,876+ LGD villages, and 7,145+ elected leaders.',
                '15,610+ सत्यापित लिस्टिंग्स, 20 प्रखंड, 318 ग्राम पंचायत, 1,876+ गांव और 7,145+ जनप्रतिनिधियों का विवरण।',
                'assets/img/launch-poster-2.webp',
                'categories',
                5
            ],
            [
                'print', 'Launch Brochure', 'लॉन्च ब्रोशर', 'Saran Index', '25 Dec 2026',
                'Grand Public Launch Celebration – One District, One Digital Directory',
                'भव्य सार्वजनिक शुभारंभ समारोह – एक जिला, एक डिजिटल डायरेक्टरी',
                'Discover local businesses, doctors, advocates, schools, government offices, PIN codes, and Bank IFSC on SaranIndex.com.',
                'स्थानीय व्यवसाय, डॉक्टर, वकील, स्कूल, सरकारी कार्यालय, पिन कोड और बैंक IFSC एक ही प्लेटफॉर्म पर।',
                'assets/img/launch-poster-3.webp',
                'add-listing',
                6
            ],
        ];
        $chkPoster = $db->prepare("SELECT COUNT(*) FROM `in_media` WHERE `image_path` = ?");
        $insPoster = $db->prepare("INSERT INTO `in_media` (media_type, badge_en, badge_hi, source_name, published_date, title_en, title_hi, summary_en, summary_hi, image_path, external_url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ACTIVE')");
        foreach ($posters as $p) {
            $chkPoster->execute([$p[9]]);
            if ((int)$chkPoster->fetchColumn() === 0) {
                $insPoster->execute($p);
            }
        }
    } catch (PDOException $e) {
        return false;
    }
}
