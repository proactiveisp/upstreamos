<?php
require_once __DIR__ . '/../../src/pisp.php';
if (getenv('ALLOW_MUTATION') !== 'yes') { exit("Confirm test mode and set ALLOW_MUTATION=yes\n"); }
$user = getenv('UPSTREAMOS_USERNAME');
$pass = getenv('UPSTREAMOS_PASSWORD');
$domain = getenv('UPSTREAMOS_DOMAIN');
if (!$user || !$pass || !$domain) { exit("Missing credentials or UPSTREAMOS_DOMAIN\n"); }
$eppkey = getenv('UPSTREAMOS_EPPKEY');
$api = new pisp($user, $pass);
$api->payload(['endpoint' => 'domains', 'action' => 'transfer', 'domain' => $domain, 'eppkey' => $eppkey === false ? '' : $eppkey, 'testmode' => 'true']);
echo json_encode($api->execute(), JSON_PRETTY_PRINT) . PHP_EOL;
