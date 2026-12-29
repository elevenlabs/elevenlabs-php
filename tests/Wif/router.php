<?php

// Loopback test server for the WIF source tests: answers from the plan file, logs each request as one JSON line.
$plan = json_decode((string) @file_get_contents(getenv('WIF_ROUTER_PLAN')), true) ?: [];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$key = $_SERVER['REQUEST_METHOD'] . ' ' . $path;
file_put_contents(getenv('WIF_ROUTER_LOG'), json_encode([
  'method' => $_SERVER['REQUEST_METHOD'],
  'uri' => $_SERVER['REQUEST_URI'],
  'headers' => array_change_key_case(getallheaders()),
  'body' => file_get_contents('php://input') ?: http_build_query($_POST, '', '&', PHP_QUERY_RFC3986),
]) . "\n", FILE_APPEND);
$answer = $plan[$key] ?? ['status' => 404, 'body' => ''];
http_response_code($answer['status'] ?? 200);
foreach ($answer['headers'] ?? [] as $name => $value) {
  header($name . ': ' . $value);
}
echo isset($answer['repeat']) ? str_repeat('x', $answer['repeat']) : ($answer['body'] ?? '');
if (!empty($answer['stall'])) {
  flush();
  sleep($answer['stall']);
}
return true;
