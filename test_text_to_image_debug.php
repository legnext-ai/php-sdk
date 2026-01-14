<?php
require_once(__DIR__ . '/publish/vendor/autoload.php');

use Legnext\Configuration;
use Legnext\Api\ImageApi;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;

echo "=== PHP SDK - Text-to-Image Debug Test ===\n\n";

$apiKey = '0dd2e8a48d4dd17d2395de6c9be4a08055b6f08381c94a08619f174535239205';

// Create a custom Guzzle client with debug enabled
$httpClient = new Client([
    'verify' => true,
    'timeout' => 30,
    'http_errors' => false // Don't throw exceptions on 4xx/5xx
]);

$config = Configuration::getDefaultConfiguration()
    ->setHost('https://api.legnext.ai');

$apiInstance = new ImageApi($httpClient, $config);

$requestBody = [
    'text' => 'A beautiful sunset over mountains',
    'aspectRatio' => '16:9'
];

echo "Request payload:\n";
echo json_encode($requestBody, JSON_PRETTY_PRINT) . "\n\n";
echo "Making API request...\n\n";

try {
    // Make direct request to capture response
    $response = $httpClient->post('https://api.legnext.ai/api/v1/diffusion', [
        'headers' => [
            'x-api-key' => $apiKey,
            'Content-Type' => 'application/json'
        ],
        'json' => $requestBody
    ]);

    $statusCode = $response->getStatusCode();
    $body = $response->getBody()->getContents();

    echo "✅ SUCCESS!\n";
    echo "Status Code: {$statusCode}\n";
    echo "Response Body:\n";
    echo $body . "\n";

    // Parse JSON to get job ID
    $data = json_decode($body, true);
    if (isset($data['job_id'])) {
        echo "\nJob ID: {$data['job_id']}\n";
    }

} catch (Exception $e) {
    echo "❌ ERROR!\n";
    echo "Error message: " . $e->getMessage() . "\n";
}
