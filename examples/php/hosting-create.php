<?php

require_once __DIR__ . '/../../src/pisp.php';

$username = getenv('UPSTREAMOS_USERNAME');
$password = getenv('UPSTREAMOS_PASSWORD');

if (!$username || !$password) {
    fwrite(STDERR, "Set UPSTREAMOS_USERNAME and UPSTREAMOS_PASSWORD first.\n");
    exit(1);
}

$api = new pisp($username, $password);

$payload = [
    'endpoint' => 'hosting',
    'action'   => 'create',
    'domain'   => 'yvvtttbetguys.co.za',
    'name'     => 'basic',
    'type'     => 'shared', // shared, saas, email or vps
    'testmode' => 'true',
    'uid'      => '1234567890', // Optional; omit to use the main account.
];

$api->payload($payload);
$response = $api->execute();

echo json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . PHP_EOL;
