<?php
require_once(__DIR__ . '/publish/vendor/autoload.php');

use Legnext\Configuration;
use Legnext\Api\VideoApi;

echo "=== PHP SDK Test (After OpenAPI Fix) ===\n";
echo "Testing GET /v1/job/{job_id}\n";

$taskId = 'dcd56f27-3346-46ab-9e82-1bae444812f5';
$apiKey = '0dd2e8a48d4dd17d2395de6c9be4a08055b6f08381c94a08619f174535239205';

echo "Task ID: $taskId\n\n";

try {
    // Configure API client
    $config = Configuration::getDefaultConfiguration()
        ->setHost('https://api.legnext.ai');

    // Create API instance
    $apiInstance = new VideoApi(null, $config);

    // Call the endpoint
    echo "Making API request...\n";
    $result = $apiInstance->apiV1JobJobIdGet($taskId, $apiKey);

    echo "✅ SUCCESS!\n";
    echo "Response Data:\n";
    echo "Job ID: " . $result->getJobId() . "\n";
    echo "Model: " . $result->getModel() . "\n";
    echo "Status: " . $result->getStatus() . "\n";
    echo "Task Type: " . $result->getTaskType() . "\n";

    if ($result->getOutput()) {
        echo "\nOutput:\n";
        echo "  Image URL: " . $result->getOutput()->getImageUrl() . "\n";
        $imageUrls = $result->getOutput()->getImageUrls();
        if ($imageUrls) {
            echo "  Image URLs count: " . count($imageUrls) . "\n";
        }
    }

    if ($result->getMeta()) {
        echo "\nMeta:\n";
        $createdAt = $result->getMeta()->getCreatedAt();
        if ($createdAt instanceof \DateTime) {
            echo "  Created: " . $createdAt->format('Y-m-d\TH:i:s\Z') . "\n";
        }
        if ($result->getMeta()->getUsage()) {
            echo "  Usage frozen: " . $result->getMeta()->getUsage()->getFrozen() . "\n";
            echo "  Usage consumed: " . $result->getMeta()->getUsage()->getConsume() . "\n";
        }
    }

} catch (Exception $e) {
    echo "❌ ERROR!\n";
    echo "Error: " . $e->getMessage() . "\n";
}
