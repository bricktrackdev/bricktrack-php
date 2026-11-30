<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use BrickTrack\Client;

$client = new Client(); // reads BRICKTRACK_API_KEY
$response = $client->searchSets(['query' => 'millennium falcon']);
echo json_encode($response->data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES), "\n";
