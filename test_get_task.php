<?php
require_once(__DIR__ . '/publish/vendor/autoload.php');

use Legnext\Configuration;
use Legnext\Api\VideoApi;

echo "=== PHP SDK Test ===\n";
echo "Testing GET /v1/job/{job_id}\n";

$taskId = 'dcd56f27-3346-46ab-9e82-1bae444812f5';
$apiKey = '0dd2e8a48d4dd17d2395de6c9be4a08055b6f08381c94a08619f174535239205';

echo "Task ID: $taskId\n\n";

try {
    // Configure API client
    $config = Configuration::getDefaultConfiguration()
        ->setHost('https://api.legnext.ai');

    // Create API instance with Guzzle client to get raw response
    $client = new \GuzzleHttp\Client();
    $apiInstance = new VideoApi($client, $config);

    // Call the endpoint and get full HTTP info
    echo "Making API request...\n";
    list($data, $statusCode, $headers) = $apiInstance->apiV1JobJobIdGetWithHttpInfo($taskId, $apiKey);

    echo "✅ SUCCESS!\n";
    echo "Status Code: $statusCode\n";

    // The SDK doesn't parse the response body, so we need to make a raw request
    $response = $client->request('GET', 'https://api.legnext.ai/api/v1/job/' . $taskId, [
        'headers' => [
            'x-api-key' => $apiKey,
            'Accept' => 'application/json'
        ]
    ]);

    $body = (string) $response->getBody();
    $result = json_decode($body, true);

    echo "Response Data:\n";
    echo json_encode($result, JSON_PRETTY_PRINT) . "\n";

} catch (Exception $e) {
    echo "❌ ERROR!\n";
    echo "Error: " . $e->getMessage() . "\n";
}
