<?php
require_once __DIR__ . "/../../src/pisp.php";
$user = getenv("UPSTREAMOS_USERNAME");
$pass = getenv("UPSTREAMOS_PASSWORD");
if (!$user || !$pass) { exit("Missing credentials\n"); }
$api = new pisp($user, $pass);
$api->payload(['endpoint' => 'domains', 'action' => 'pricing']);
$result = $api->execute();
echo json_encode($result, JSON_PRETTY_PRINT) . PHP_EOL;
