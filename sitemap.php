<?php
// Dynamic XML Sitemap Generator for SaranIndex.com
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';

header("Content-Type: application/xml; charset=utf-8");

$rawBase = defined('BASE_URL') ? BASE_URL : 'https://saranindex.com/';
$baseUrl = preg_replace('~/\./~', '/', rtrim($rawBase, '/') . '/');
if (php_sapi_name() === 'cli' && (strpos($baseUrl, 'localhost') !== false || strpos($baseUrl, '127.0.0.1') !== false)) {
    // When running under production cron / CLI, default to canonical domain if not hosted on web server
    // $baseUrl = 'https://saranindex.com/';
}

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

function addSitemapUrl($loc, $lastmod = null, $changefreq = 'weekly', $priority = '0.7') {
    echo "  <url>\n";
    echo "    <loc>" . htmlspecialchars($loc) . "</loc>\n";
    if ($lastmod) {
        $date = date('Y-m-d', strtotime($lastmod));
        echo "    <lastmod>{$date}</lastmod>\n";
    }
    echo "    <changefreq>{$changefreq}</changefreq>\n";
    echo "    <priority>{$priority}</priority>\n";
    echo "  </url>\n";
}

$today = date('Y-m-d');

// ─────────────────────────────────────────────
// 1. Static Core Pages (English & Hindi)
// ─────────────────────────────────────────────
$staticPages = [
    // English
    ''                  => ['freq' => 'daily',   'prio' => '1.0'],
    'search'            => ['freq' => 'daily',   'prio' => '0.9'],
    'blocks'            => ['freq' => 'weekly',  'prio' => '0.9'],
    'panchayats'        => ['freq' => 'weekly',  'prio' => '0.9'],
    'villages'          => ['freq' => 'daily',   'prio' => '0.8'],
    'halkas'            => ['freq' => 'weekly',  'prio' => '0.8'],
    'pincodes'          => ['freq' => 'weekly',  'prio' => '0.8'],
    'categories'        => ['freq' => 'weekly',  'prio' => '0.8'],
    'emergency'         => ['freq' => 'monthly', 'prio' => '0.8'],
    'history'           => ['freq' => 'monthly', 'prio' => '0.8'],
    'river'             => ['freq' => 'monthly', 'prio' => '0.8'],
    'nahar'             => ['freq' => 'monthly', 'prio' => '0.8'],
    'university'        => ['freq' => 'monthly', 'prio' => '0.7'],
    'add-contact'       => ['freq' => 'monthly', 'prio' => '0.7'],
    'add-listing'       => ['freq' => 'monthly', 'prio' => '0.7'],
    'pricing'           => ['freq' => 'monthly', 'prio' => '0.7'],
    'business/'         => ['freq' => 'weekly',  'prio' => '0.8'],
    'blog/'             => ['freq' => 'weekly',  'prio' => '0.8'],
    'sources'           => ['freq' => 'monthly', 'prio' => '0.6'],
    'about'             => ['freq' => 'monthly', 'prio' => '0.5'],
    'contact'           => ['freq' => 'monthly', 'prio' => '0.5'],
    'login'             => ['freq' => 'monthly', 'prio' => '0.5'],
    'register'          => ['freq' => 'monthly', 'prio' => '0.5'],
    'privacy-policy'    => ['freq' => 'yearly',  'prio' => '0.3'],
    'terms'             => ['freq' => 'yearly',  'prio' => '0.3'],
    'refund-policy'     => ['freq' => 'yearly',  'prio' => '0.3'],

    // Hindi equivalents
    'hindi/'            => ['freq' => 'daily',   'prio' => '1.0'],
    'hindi/search'      => ['freq' => 'daily',   'prio' => '0.9'],
    'hindi/blocks'      => ['freq' => 'weekly',  'prio' => '0.8'],
    'hindi/panchayats'  => ['freq' => 'weekly',  'prio' => '0.8'],
    'hindi/villages'    => ['freq' => 'daily',   'prio' => '0.8'],
    'hindi/halkas'      => ['freq' => 'weekly',  'prio' => '0.8'],
    'hindi/pincodes'    => ['freq' => 'weekly',  'prio' => '0.8'],
    'hindi/categories'  => ['freq' => 'weekly',  'prio' => '0.8'],
    'hindi/emergency'   => ['freq' => 'monthly', 'prio' => '0.7'],
    'hindi/history'     => ['freq' => 'monthly', 'prio' => '0.7'],
    'hindi/river'       => ['freq' => 'monthly', 'prio' => '0.7'],
    'hindi/nahar'       => ['freq' => 'monthly', 'prio' => '0.7'],
    'hindi/university'  => ['freq' => 'monthly', 'prio' => '0.7'],
    'hindi/add-contact' => ['freq' => 'monthly', 'prio' => '0.6'],
    'hindi/add-listing' => ['freq' => 'monthly', 'prio' => '0.6'],
    'hindi/pricing'     => ['freq' => 'monthly', 'prio' => '0.6'],
    'hindi/business/'   => ['freq' => 'weekly',  'prio' => '0.8'],
    'hindi/blog/'       => ['freq' => 'weekly',  'prio' => '0.8'],
    'hindi/sources'     => ['freq' => 'monthly', 'prio' => '0.6'],
    'calander-2026'     => ['freq' => 'monthly', 'prio' => '0.7'],
    'hindi/calander-2026' => ['freq' => 'monthly', 'prio' => '0.7'],
    'calander-2027'     => ['freq' => 'weekly', 'prio' => '0.8'],
    'hindi/calander-2027' => ['freq' => 'weekly', 'prio' => '0.8'],
    'map'               => ['freq' => 'monthly', 'prio' => '0.8'],
    'hindi/map'         => ['freq' => 'monthly', 'prio' => '0.8'],
    'railway-stations'  => ['freq' => 'monthly', 'prio' => '0.8'],
    'hindi/railway-stations' => ['freq' => 'monthly', 'prio' => '0.8'],
    'trains'            => ['freq' => 'weekly',  'prio' => '0.9'],
    'hindi/trains'      => ['freq' => 'weekly',  'prio' => '0.9'],
    'in-media'          => ['freq' => 'weekly',  'prio' => '0.7'],
    'hindi/in-media'    => ['freq' => 'weekly',  'prio' => '0.7'],
    'radio'             => ['freq' => 'weekly',  'prio' => '0.7'],
    'hindi/radio'       => ['freq' => 'weekly',  'prio' => '0.7'],
    'site-map'          => ['freq' => 'weekly',  'prio' => '0.7'],
    'hindi/site-map'    => ['freq' => 'weekly',  'prio' => '0.7'],
    'hindi/about'       => ['freq' => 'monthly', 'prio' => '0.5'],
    'hindi/contact'     => ['freq' => 'monthly', 'prio' => '0.5'],
    'hindi/login'       => ['freq' => 'monthly', 'prio' => '0.5'],
    'hindi/register'    => ['freq' => 'monthly', 'prio' => '0.5'],
    'hindi/privacy-policy' => ['freq' => 'yearly', 'prio' => '0.3'],
    'hindi/terms'          => ['freq' => 'yearly', 'prio' => '0.3'],
    'hindi/refund-policy'  => ['freq' => 'yearly', 'prio' => '0.3'],
];

foreach ($staticPages as $path => $meta) {
    addSitemapUrl($baseUrl . $path, $today, $meta['freq'], $meta['prio']);
}

$db = getDB();

if ($db) {

    // ─────────────────────────────────────────────
    // 2. Blocks (English + Hindi)
    // ─────────────────────────────────────────────
    try {
        $stmt = $db->query("SELECT slug FROM blocks WHERE slug IS NOT NULL AND slug != '' ORDER BY name ASC");
        while ($row = $stmt->fetch()) {
            addSitemapUrl($baseUrl . 'block/' . rawurlencode($row['slug']), $today, 'weekly', '0.9');
            addSitemapUrl($baseUrl . 'hindi/block/' . rawurlencode($row['slug']), $today, 'weekly', '0.8');
        }
    } catch (Exception $e) {}

    // ─────────────────────────────────────────────
    // 3. Panchayats (English + Hindi)
    // ─────────────────────────────────────────────
    try {
        $stmt = $db->query("SELECT slug FROM panchayats WHERE slug IS NOT NULL AND slug != ''");
        while ($row = $stmt->fetch()) {
            addSitemapUrl($baseUrl . 'panchayat/' . rawurlencode($row['slug']), $today, 'weekly', '0.7');
            addSitemapUrl($baseUrl . 'hindi/panchayat/' . rawurlencode($row['slug']), $today, 'weekly', '0.7');
        }
    } catch (Exception $e) {}

    // ─────────────────────────────────────────────
    // 4. Villages (English + Hindi)
    // ─────────────────────────────────────────────
    try {
        $stmt = $db->query("SELECT name, town_village_code FROM census WHERE level = 'VILLAGE' AND name IS NOT NULL AND name != '' ORDER BY name ASC");
        while ($row = $stmt->fetch()) {
            $vSlug = getVillageUniqueSlug($row['name'], $row['town_village_code']);
            addSitemapUrl($baseUrl . 'village/' . rawurlencode($vSlug), $today, 'weekly', '0.7');
            addSitemapUrl($baseUrl . 'hindi/village/' . rawurlencode($vSlug), $today, 'weekly', '0.7');
        }
    } catch (Exception $e) {}

    // ─────────────────────────────────────────────
    // 5. Pincodes (English + Hindi)
    // ─────────────────────────────────────────────
    try {
        $stmt = $db->query("SELECT DISTINCT pincode FROM listings WHERE pincode IS NOT NULL AND pincode != '' AND status = 'ACTIVE' ORDER BY pincode ASC");
        while ($row = $stmt->fetch()) {
            addSitemapUrl($baseUrl . 'pincode/' . rawurlencode($row['pincode']), $today, 'weekly', '0.6');
            addSitemapUrl($baseUrl . 'hindi/pincode/' . rawurlencode($row['pincode']), $today, 'weekly', '0.6');
        }
    } catch (Exception $e) {}

    // ─────────────────────────────────────────────
    // 6. Categories (English + Hindi)
    // ─────────────────────────────────────────────
    try {
        $stmt = $db->query("SELECT slug FROM categories WHERE status='ACTIVE' AND slug IS NOT NULL AND slug != '' ORDER BY name ASC");
        while ($row = $stmt->fetch()) {
            addSitemapUrl($baseUrl . rawurlencode($row['slug']), $today, 'weekly', '0.8');
            addSitemapUrl($baseUrl . 'hindi/' . rawurlencode($row['slug']), $today, 'weekly', '0.8');
        }
    } catch (Exception $e) {}

    // ─────────────────────────────────────────────
    // 7. Subcategories (English + Hindi)
    // ─────────────────────────────────────────────
    try {
        $stmt = $db->query("
            SELECT s.slug AS sub_slug, c.slug AS cat_slug
            FROM subcategories s
            JOIN categories c ON s.category_id = c.id
            WHERE c.status = 'ACTIVE'
              AND s.slug IS NOT NULL AND s.slug != ''
              AND c.slug IS NOT NULL AND c.slug != ''
              AND EXISTS (SELECT 1 FROM listings l WHERE l.subcategory_id = s.id AND l.status = 'ACTIVE')
            ORDER BY c.name ASC, s.name ASC
        ");
        while ($row = $stmt->fetch()) {
            addSitemapUrl($baseUrl . rawurlencode($row['sub_slug']), $today, 'weekly', '0.7');
            addSitemapUrl($baseUrl . 'hindi/' . rawurlencode($row['sub_slug']), $today, 'weekly', '0.7');
            addSitemapUrl($baseUrl . rawurlencode($row['cat_slug']) . '/' . rawurlencode($row['sub_slug']), $today, 'weekly', '0.7');
            addSitemapUrl($baseUrl . 'hindi/' . rawurlencode($row['cat_slug']) . '/' . rawurlencode($row['sub_slug']), $today, 'weekly', '0.7');
        }
    } catch (Exception $e) {}

    // ─────────────────────────────────────────────
    // 8. Active Listings (Profile Pages) — highest priority
    // ─────────────────────────────────────────────
    try {
        $stmt = $db->query("
            SELECT slug, updated_at, created_at
            FROM listings
            WHERE status = 'ACTIVE'
              AND slug IS NOT NULL AND slug != ''
            ORDER BY updated_at DESC
        ");
        while ($row = $stmt->fetch()) {
            $mod = !empty($row['updated_at']) ? $row['updated_at'] : $row['created_at'];
            addSitemapUrl($baseUrl . rawurlencode($row['slug']), $mod, 'weekly', '0.9');
        }
    } catch (Exception $e) {}

    // ─────────────────────────────────────────────
    // 9. User Public Profiles (visible profiles)
    // ─────────────────────────────────────────────
    try {
        $stmt = $db->query("
            SELECT username_handle, updated_at, created_at
            FROM users
            WHERE status = 'ACTIVE'
              AND profile_visibility = 'PUBLIC'
              AND username_handle IS NOT NULL AND username_handle != ''
            ORDER BY updated_at DESC
        ");
        while ($row = $stmt->fetch()) {
            $mod = !empty($row['updated_at']) ? $row['updated_at'] : $row['created_at'];
            $cleanH = ltrim($row['username_handle'], '@');
            addSitemapUrl($baseUrl . '@' . rawurlencode($cleanH), $mod, 'weekly', '0.7');
        }
    } catch (Exception $e) {}

    // ─────────────────────────────────────────────
    // 10. Blog Articles & Local Guides
    // ─────────────────────────────────────────────
    try {
        $stmt = $db->query("
            SELECT slug, updated_at, created_at, published_at
            FROM blogs
            WHERE status = 'PUBLISHED'
              AND slug IS NOT NULL AND slug != ''
            ORDER BY published_at DESC, id DESC
        ");
        while ($row = $stmt->fetch()) {
            $mod = !empty($row['updated_at']) ? $row['updated_at'] : (!empty($row['published_at']) ? $row['published_at'] : $row['created_at']);
            addSitemapUrl($baseUrl . 'blog/' . rawurlencode($row['slug']), $mod, 'weekly', '0.8');
            addSitemapUrl($baseUrl . 'hindi/blog/' . rawurlencode($row['slug']), $mod, 'weekly', '0.8');
        }
    } catch (Exception $e) {}

    // ─────────────────────────────────────────────
    // 11. Railway Stations (EN & HI)
    // ─────────────────────────────────────────────
    try {
        foreach (getRailwayStations('ALL') as $st) {
            $stPath = getRailwayStationUrl($st);
            $mod = !empty($st['created_at']) ? $st['created_at'] : $today;
            addSitemapUrl($baseUrl . $stPath, $mod, 'weekly', '0.8');
            addSitemapUrl($baseUrl . 'hindi/' . $stPath, $mod, 'weekly', '0.8');
        }
    } catch (Exception $e) {}

    // ─────────────────────────────────────────────
    // 12. Individual Trains (EN & HI)
    // ─────────────────────────────────────────────
    try {
        foreach (getAllTrains() as $tr) {
            $trPath = getTrainUrl($tr);
            $mod = !empty($tr['created_at']) ? $tr['created_at'] : $today;
            addSitemapUrl($baseUrl . $trPath, $mod, 'weekly', '0.7');
            addSitemapUrl($baseUrl . 'hindi/' . $trPath, $mod, 'weekly', '0.7');
        }
    } catch (Exception $e) {}
    // ─────────────────────────────────────────────
    // 13. Live Radio Channels (EN & HI)
    // ─────────────────────────────────────────────
    try {
        require_once __DIR__ . '/includes/radio_stations_data.php';
        foreach (getRadioStationsCatalog() as $rst) {
            addSitemapUrl($baseUrl . 'radio/' . rawurlencode($rst['slug']), $today, 'weekly', '0.7');
            addSitemapUrl($baseUrl . 'hindi/radio/' . rawurlencode($rst['slug']), $today, 'weekly', '0.7');
        }
    } catch (Exception $e) {}
}

echo '</urlset>';
