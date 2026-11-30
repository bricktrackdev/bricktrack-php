<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use BrickTrack\Client;

$client = new Client(); // reads BRICKTRACK_API_KEY
try {
    $response = $client->request('GET', '/account');
    if ($response instanceof BrickTrack\JsonResponse) {
        print_r($response->data);
    }
} catch (BrickTrack\Exception\ApiException $exception) {
    fwrite(STDERR, sprintf("HTTP %d: %s\n", $exception->status, $exception->getMessage()));
}
