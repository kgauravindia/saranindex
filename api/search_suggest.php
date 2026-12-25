<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../includes/functions.php';

$query = isset($_GET['q']) ? sanitizeInput($_GET['q']) : '';
$results = [];

if (!empty($query)) {
    $stations = searchRailwayStations($query, 4);
    foreach ($stations as $st) {
        $results[] = [
            'id' => 'st_' . $st['id'],
            'title' => $st['name'] . ' (' . $st['code'] . ')',
            'hindi_title' => $st['name_hi'] ?? '',
            'contact_person' => $st['line_name'] ?? '',
            'category_name' => 'Railway Station (' . $st['zone'] . ')',
            'block_name' => $st['block_name'] ?? 'Saran',
            'url' => getRailwayStationUrl($st)
        ];
    }

    $trains = searchTrains($query, 5);
    foreach ($trains as $tr) {
        $results[] = [
            'id' => 'tr_' . $tr['train_no'],
            'title' => $tr['train_no'] . ' - ' . $tr['train_name'],
            'hindi_title' => '',
            'contact_person' => $tr['origin_station'] . ' → ' . $tr['dest_station'],
            'category_name' => 'Train (' . $tr['train_type'] . ')',
            'block_name' => $tr['saran_stations'] ?: 'Saran',
            'url' => getTrainUrl($tr)
        ];
    }

    $listings = getListings($query, '', '', 8, 0);
    foreach ($listings as $item) {
        $results[] = [
            'id' => $item['id'],
            'title' => $item['title'],
            'hindi_title' => $item['hindi_title'] ?? '',
            'contact_person' => $item['contact_person'] ?? '',
            'category_name' => $item['category_name'] ?? 'Directory',
            'block_name' => $item['block_name'] ?? 'Saran',
            'url' => getListingUrl($item['slug'])
        ];
    }
    
    if (mb_strlen($query, 'UTF-8') >= 2) {
        logSearchQuery($query, count($results), 'suggest_api');
    }
}

echo json_encode($results, JSON_UNESCAPED_UNICODE);
?>
