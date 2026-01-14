<?php
require_once(__DIR__ . '/publish/vendor/autoload.php');

use Legnext\Configuration;
use Legnext\Api\ImageApi;

echo "=== PHP SDK - Edit Endpoint Test ===\n\n";

$apiKey = '0dd2e8a48d4dd17d2395de6c9be4a08055b6f08381c94a08619f174535239205';

$config = Configuration::getDefaultConfiguration()
    ->setHost('https://api.legnext.ai');

$apiInstance = new ImageApi(null, $config);

$requestBody = [
    'jobId' => '25ef3698-8a5e-49ce-8757-e6f15107bdb2',
    'imageNo' => 1,
    'canvas' => [
        'width' => 1024,
        'height' => 1024
    ],
    'imgPos' => [
        'width' => 512,
        'height' => 512,
        'x' => 256,
        'y' => 256
    ],
    'remixPrompt' => 'A beautiful landscape with mountains',
    'mask' => [
        'areas' => [
            [
                'width' => 500,
                'height' => 500,
                'points' => [10, 10, 10, 100, 100, 100, 100, 10]
            ]
        ]
    ]
];

echo "Request payload:\n";
echo json_encode($requestBody, JSON_PRETTY_PRINT) . "\n\n";
echo "Making API request...\n\n";

try {
    $result = $apiInstance->apiV1EditPost($apiKey, 'application/json', $requestBody);

    echo "✅ SUCCESS!\n";
    echo "Response: " . json_encode($result, JSON_PRETTY_PRINT) . "\n";
} catch (Exception $e) {
    echo "❌ ERROR!\n";
    echo "Error message: " . $e->getMessage() . "\n";

    if (method_exists($e, 'getResponseBody')) {
        echo "Response body: " . $e->getResponseBody() . "\n";
    }
}
