<?php
/** AJAX endpoint for issuing a replacement CAPTCHA challenge. */
require_once('../../class2.php');
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !defined('e107_INIT')) {
    http_response_code(405); echo json_encode(array('error' => 'method_not_allowed')); exit;
}
require_once(__DIR__ . '/handlers/captcha_override.php');
$oldToken = isset($_POST['id']) ? (string) $_POST['id'] : '';
try {
    $newToken = mavex_captcha_override::refreshChallenge($oldToken);
    if (!$newToken) { http_response_code(400); echo json_encode(array('error' => 'challenge_expired')); exit; }
    echo json_encode(array('token' => $newToken));
} catch (Throwable $e) {
    e107::getDebug()->log('MAVEX CAPTCHA refresh error: ' . $e->getMessage());
    http_response_code(500); echo json_encode(array('error' => 'refresh_failed'));
}
