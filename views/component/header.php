<?php
// views/component/header.php
$scriptDirectory = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
if (basename($scriptDirectory) === 'landing') {
    $scriptDirectory = dirname($scriptDirectory);
}
$appBasePath = rtrim($scriptDirectory, '/');
if ($appBasePath === '.' || $appBasePath === '/') {
    $appBasePath = '';
}