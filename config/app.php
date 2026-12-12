<?php
declare(strict_types=1);

define('APP_NAME', 'EthioAI Lab');
define('APP_ENV', getenv('APP_ENV') ?: 'production');
define('APP_DEBUG', filter_var(getenv('APP_DEBUG') ?: '0', FILTER_VALIDATE_BOOLEAN));
$scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/index.php');
if (preg_match('~/pages/~', $scriptName, $match, PREG_OFFSET_CAPTURE)) {
    $scriptName = substr($scriptName, 0, $match[0][1]) . '/index.php';
}
define('APP_BASE_URL', rtrim(str_replace('\\', '/', dirname($scriptName)), '/'));
