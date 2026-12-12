<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['ok' => false, 'error' => 'Method not allowed.'], 405);
}

$currentUser = require_authentication();
$raw = file_get_contents('php://input');
$input = is_string($raw) && $raw !== '' ? json_decode($raw, true) : $_POST;
if (!is_array($input)) {
    json_response(['ok' => false, 'error' => 'Invalid JSON payload.'], 400);
}

$module = (string) ($input['module'] ?? 'text');
if ($module === 'ner') {
    EntityController::handleJson($currentUser, $input);
}

AnnotationController::handleJson($currentUser, $input);
