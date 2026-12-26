<?php
// Loads and saves each person's visited regions in data/<name>.json. The map itself is static.
require __DIR__ . '/../lib/http.php';

const REGION_TYPES = ['countries', 'states', 'provinces', 'ca-provinces', 'mx-states'];

if (!preg_match('#^/api/([^/]+)/regions/?$#', request_path(), $m)) {
    not_found();
}
if (!preg_match('/^[a-zA-Z0-9_-]{1,50}$/D', $m[1])) {
    send_json(['error' => 'Invalid username'], 400);
}
$file = __DIR__ . '/../data/' . strtolower($m[1]) . '.json';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $regions = array_fill_keys(REGION_TYPES, []);
    if (is_file($file)) {
        $saved = json_decode((string) file_get_contents($file), true);
        if (!is_array($saved)) {
            send_json(['error' => 'Failed to read data'], 500);
        }
        $regions = array_merge($regions, $saved);
    }
    send_json($regions);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // An empty request is refused, so it can't wipe someone's map.
    $regions = json_body();
    if ($regions === null || !valid_regions($regions)) {
        send_json(['error' => 'Invalid data format'], 400);
    }
    // Write a new file and swap it in, so a map is never left half saved.
    $temporary = $file . '.' . bin2hex(random_bytes(4)) . '.tmp';
    if (@file_put_contents($temporary, to_json($regions ?: (object) [], true)) === false || !rename($temporary, $file)) {
        send_json(['error' => 'Failed to save data'], 500);
    }
    send_json(['success' => true]);
}

not_found();

function valid_regions(array $regions): bool
{
    foreach ($regions as $type => $names) {
        if (!in_array($type, REGION_TYPES, true) || !is_array($names) || !array_is_list($names)) {
            return false;
        }
        foreach ($names as $name) {
            if (!is_string($name) || iconv_strlen($name) >= 100) {
                return false;
            }
        }
    }
    return true;
}
