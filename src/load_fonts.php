<?php
if (!defined('APP_ROOT')) {
    http_response_code(403);
    exit;
}

$fontRoot = APP_ROOT . '/public/repos/ebook-fonts/fonts';
$webRoot = APP_ROOT . '/public';
$fontEntries = [];
$fontCoverage = [];
require __DIR__ . '/character_sets.php';
require __DIR__ . '/font_coverage.php';

$iterator = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($fontRoot, FilesystemIterator::SKIP_DOTS)
);

foreach ($iterator as $fileInfo) {
    if (!$fileInfo->isFile()) {
        continue;
    }
    if (strtolower($fileInfo->getExtension()) !== 'ttf') {
        continue;
    }
    if (str_contains($fileInfo->getFilename(), 'NV_OpenDyslexic')) {
        continue;
    }
    $relative = str_replace($webRoot . '/', '', $fileInfo->getPathname());
    $relative = str_replace(DIRECTORY_SEPARATOR, '/', $relative);
    $fontEntries[] = $relative;
    $fontCoverage[$relative] = fontCharacterSets($fileInfo->getPathname(), $requiredCodepoints);
}

sort($fontEntries, SORT_NATURAL | SORT_FLAG_CASE);
$fontFilesJson = json_encode($fontEntries, JSON_UNESCAPED_SLASHES);
if ($fontFilesJson === false) {
    $fontFilesJson = '[]';
}
