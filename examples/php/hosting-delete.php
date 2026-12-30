<?php

require_once __DIR__ . '/../../src/pisp.php';

$username = getenv('UPSTREAMOS_USERNAME');
$password = getenv('UPSTREAMOS_PASSWORD');

if (!$username || !$password) {
    fwrite(STDERR, "Set UPSTREAMOS_USERNAME and UPSTREAMOS_PASSWORD first.\n");
    exit(1);
}

if (getenv('ALLOW_MUTATION') !== 'yes') {
    fwrite(STDERR, "This action schedules hosting cancellation. Set ALLOW_MUTATION=yes to proceed.\n");
    exit(1);
}

$api = new pisp($username, $password);

$payload = [
    'endpoint' => 'hosting',
    'action'   => 'delete',
    'id'       => getenv('UPSTREAMOS_HOSTING_ID') ?: '170852311',
    'testmode' => 'true',
    'debug'    => 'true',
    'date'     => 'today', // today or month_end; defaults to today when omitted.
    // uid intentionally omitted in the supplied example; main account is used.
];

$api->payload($payload);
$response = $api->execute();

echo json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . PHP_EOL;
