<?php
require_once __DIR__ . "/../../src/pisp.php";
if (getenv("ALLOW_MUTATION") !== "yes") { exit("Confirm test mode and set ALLOW_MUTATION=yes\n"); }
$user = getenv("UPSTREAMOS_USERNAME");
$pass = getenv("UPSTREAMOS_PASSWORD");
if (!$user || !$pass) { exit("Missing credentials\n"); }
$api = new pisp($user, $pass);
$api->payload(['endpoint' => 'domains', 'action' => 'nameservers', 'domain' => 'creditpay.co.za', 'ns1' => 'ns1.cpns.host', 'ns2' => 'ns2.cpns.zone', 'testmode' => '0']);
$result = $api->execute();
echo json_encode($result, JSON_PRETTY_PRINT) . PHP_EOL;
