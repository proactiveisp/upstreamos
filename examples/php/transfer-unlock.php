<?php
require_once __DIR__ . '/../../src/pisp.php';
if (getenv('ALLOW_MUTATION') !== 'yes') { exit("Confirm the intended domain and set ALLOW_MUTATION=yes to proceed\n"); }
$user = getenv('UPSTREAMOS_USERNAME');
$pass = getenv('UPSTREAMOS_PASSWORD');
$domain = getenv('UPSTREAMOS_DOMAIN');
if (!$user || !$pass || !$domain) { exit("Missing credentials or UPSTREAMOS_DOMAIN\n"); }
$api = new pisp($user, $pass);
$api->payload(['endpoint' => 'domains', 'action' => 'transfer_unlock', 'testmode' => 'false', 'domain' => $domain]);
echo json_encode($api->execute(), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . PHP_EOL;
