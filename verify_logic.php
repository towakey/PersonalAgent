<?php
require_once __DIR__ . '/vendor/autoload.php';
use App\Core\Database;
use App\Core\Settings;

$config = require __DIR__ . '/config/config.php';
Database::connect($config['db']);

// Simulate JSON content
$jsonContent = json_encode([
    "twitter_consumer_key" => "VERIFY_LOGIC_KEY",
    "google_client_id" => "VERIFY_LOGIC_ID"
]);
$settings = json_decode($jsonContent, true);

echo "Updating settings from JSON simulation...\n";
foreach ($settings as $key => $value) {
    Settings::set($key, $value);
}

// Verify
$tKey = Settings::get('twitter_consumer_key');
$gId = Settings::get('google_client_id');

echo "Twitter Key: $tKey\n";
echo "Google ID: $gId\n";

if ($tKey === "VERIFY_LOGIC_KEY" && $gId === "VERIFY_LOGIC_ID") {
    echo "Verification PASSED.\n";
} else {
    echo "Verification FAILED.\n";
}
