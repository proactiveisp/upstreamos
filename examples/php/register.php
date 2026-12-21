<?php
require_once __DIR__ . "/../../src/pisp.php";
if (getenv("ALLOW_MUTATION") !== "yes") { exit("Confirm test mode and set ALLOW_MUTATION=yes\n"); }
$user = getenv("UPSTREAMOS_USERNAME");
$pass = getenv("UPSTREAMOS_PASSWORD");
if (!$user || !$pass) { exit("Missing credentials\n"); }
$api = new pisp($user, $pass);
$api->payload(['endpoint' => 'domains', 'action' => 'register', 'domain' => 'ytttbetguys.co.za', 'years' => 1, 'testmode' => 'true', 'contacts' => ['admin' => ['firstname' => 'John', 'lastname' => 'Doe', 'company' => 'Example Inc.', 'address1' => '123 Main Street', 'address2' => 'Suite 400', 'suburb' => 'Mamelodi', 'city' => 'Pretoria', 'state' => 'Gauteng', 'zip' => '0122', 'country' => 'za', 'email' => 'john.doe@example.com', 'phone' => '+27000000000', 'fax' => ''], 'billing' => ['firstname' => 'John', 'lastname' => 'Doe', 'company' => 'Example Inc.', 'address1' => '123 Main Street', 'address2' => 'Suite 400', 'suburb' => 'Mamelodi', 'city' => 'Pretoria', 'state' => 'Gauteng', 'zip' => '0122', 'country' => 'za', 'email' => 'john.doe@example.com', 'phone' => '+27000000000', 'fax' => ''], 'registrant' => ['firstname' => 'John', 'lastname' => 'Doe', 'company' => 'Example Inc.', 'address1' => '123 Main Street', 'address2' => 'Suite 400', 'suburb' => 'Mamelodi', 'city' => 'Pretoria', 'state' => 'Gauteng', 'zip' => '0122', 'country' => 'za', 'email' => 'john.doe@example.com', 'phone' => '+27000000000', 'fax' => ''], 'tech' => ['firstname' => 'John', 'lastname' => 'Doe', 'company' => 'Example Inc.', 'address1' => '123 Main Street', 'address2' => 'Suite 400', 'suburb' => 'Mamelodi', 'city' => 'Pretoria', 'state' => 'Gauteng', 'zip' => '0122', 'country' => 'za', 'email' => 'john.doe@example.com', 'phone' => '+27000000000', 'fax' => '']]]);
$result = $api->execute();
echo json_encode($result, JSON_PRETTY_PRINT) . PHP_EOL;
