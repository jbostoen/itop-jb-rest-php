<?php

/**
 * Fake iTop REST/JSON endpoint used by the integration test suite.
 * Started via PHP's built-in server, see RestEndpointTestCase.
 *
 * Behaviour is selected through the 'mode' query string parameter:
 * - normal (default): returns a success response and echoes back what was received.
 * - error: returns an iTop-style error response (non-zero code).
 * - empty: returns an empty response body.
 * - malformed: returns a response body that is not valid JSON.
 * - slow: sleeps for a few seconds before responding, to test client-side timeouts.
 */

header('Content-Type: application/json');

$sMode = $_GET['mode'] ?? 'normal';

if($sMode === 'empty') {
	exit;
}

if($sMode === 'malformed') {
	echo '{not valid json';
	exit;
}

if($sMode === 'slow') {
	sleep(3);
}

if($sMode === 'error') {
	echo json_encode([
		'code' => 123,
		'message' => 'Simulated error',
	]);
	exit;
}

$sJsonData = $_POST['json_data'] ?? '{}';
$aJsonData = json_decode($sJsonData, true) ?? [];

echo json_encode([
	'code' => 0,
	'message' => '',
	'objects' => [
		'Person::1' => [
			'code' => $aJsonData['class'] ?? null,
			'key' => 1,
			'fields' => ['name' => 'Doe'],
		],
	],
	'received' => [
		'version' => $_POST['version'] ?? null,
		'auth_user' => $_POST['auth_user'] ?? null,
		'auth_pwd' => $_POST['auth_pwd'] ?? null,
		'has_basic_auth_header' => isset($_SERVER['PHP_AUTH_USER']),
		'php_auth_user' => $_SERVER['PHP_AUTH_USER'] ?? null,
		'operation' => $aJsonData['operation'] ?? null,
		'class' => $aJsonData['class'] ?? null,
		'key' => $aJsonData['key'] ?? null,
		'fields' => $aJsonData['fields'] ?? null,
		'comment' => $aJsonData['comment'] ?? null,
		'output_fields' => $aJsonData['output_fields'] ?? null,
		'stimulus' => $aJsonData['stimulus'] ?? null,
		'simulate' => $aJsonData['simulate'] ?? null,
		'user' => $aJsonData['user'] ?? null,
		'password' => $aJsonData['password'] ?? null,
	],
]);
