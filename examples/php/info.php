<?php
require_once __DIR__ . '/../../src/pisp.php';
$user = getenv('UPSTREAMOS_USERNAME');
$pass = getenv('UPSTREAMOS_PASSWORD');
$domain = getenv('UPSTREAMOS_DOMAIN');
if (!$user || !$pass || !$domain) { exit("Set UPSTREAMOS_USERNAME, UPSTREAMOS_PASSWORD and UPSTREAMOS_DOMAIN\n"); }
$api = new pisp($user, $pass);
$api->payload(['endpoint' => 'domains', 'action' => 'info', 'testmode' => 'false', 'domain' => $domain]);
echo json_encode($api->execute(), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . PHP_EOL;
