<?php
require_once(__DIR__ . '/publish/vendor/autoload.php');

use Legnext\Configuration;
use Legnext\Api\ImageApi;

echo "=== PHP SDK - Text-to-Image Endpoint Test ===\n\n";

$apiKey = '0dd2e8a48d4dd17d2395de6c9be4a08055b6f08381c94a08619f174535239205';

$config = Configuration::getDefaultConfiguration()
    ->setHost('https://api.legnext.ai');

$apiInstance = new ImageApi(null, $config);

$requestBody = [
    'text' => 'A magical forest with glowing mushrooms and fireflies',
    'aspectRatio' => '1:1'
];

echo "Request payload:\n";
echo json_encode($requestBody, JSON_PRETTY_PRINT) . "\n\n";
echo "Making API request...\n\n";

try {
    $result = $apiInstance->apiV1DiffusionPost($apiKey, 'application/json', $requestBody);

    echo "✅ SUCCESS!\n";
    echo "Response: " . json_encode($result, JSON_PRETTY_PRINT) . "\n";
} catch (Exception $e) {
    echo "❌ ERROR!\n";
    echo "Error message: " . $e->getMessage() . "\n";

    if (method_exists($e, 'getResponseBody')) {
        echo "Response body: " . $e->getResponseBody() . "\n";
    }
}
