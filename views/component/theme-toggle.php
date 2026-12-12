<?php
$themeScriptPath = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/');
$viewsPosition = strpos($themeScriptPath, '/views/');
$themeBasePath = $viewsPosition === false
    ? rtrim(dirname($themeScriptPath), '/')
    : substr($themeScriptPath, 0, $viewsPosition);
if ($themeBasePath === '.' || $themeBasePath === '/') {
    $themeBasePath = '';
}
$themeBasePath = htmlspecialchars($themeBasePath, ENT_QUOTES, 'UTF-8');
$themeStylesheetVersion = filemtime(__DIR__ . '/../../assets/css/app-theme.css') ?: 1;
$themeScriptVersion = filemtime(__DIR__ . '/../../assets/js/app-theme.js') ?: 1;
?>
<script>
    document.documentElement.dataset.theme = localStorage.getItem('apklapor-theme') === 'light' ? 'light' : 'dark';
</script>
<link rel="stylesheet" href="<?= $themeBasePath; ?>/assets/css/app-theme.css?v=<?= (int) $themeStylesheetVersion; ?>">
<script src="<?= $themeBasePath; ?>/assets/js/app-theme.js?v=<?= (int) $themeScriptVersion; ?>" defer></script>
