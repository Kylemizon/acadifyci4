<?php
// Recursively replace duplicated `acadify_ci4/acadify_ci4` occurrences
// in writable/session and writable/logs.
$root = __DIR__ . '/../writable';
$patterns = [
    'acadify_ci4/acadify_ci4',
    'acadify_ci4\\acadify_ci4',
    'http://localhost/acadify_ci4/acadify_ci4',
    'http://localhost/acadify_ci4/acadify_ci4/',
    'C:/xampp/htdocs/acadify_ci4/acadify_ci4',
    'C:\\xampp\\htdocs\\acadify_ci4\\acadify_ci4',
    'c:/xampp/htdocs/acadify_ci4/acadify_ci4',
];
$replacements = [
    'acadify_ci4',
    'acadify_ci4',
    'http://localhost/acadify_ci4',
    'http://localhost/acadify_ci4/',
    'C:/xampp/htdocs/acadify_ci4',
    'C:/xampp/htdocs/acadify_ci4',
    'c:/xampp/htdocs/acadify_ci4',
];
$filesChanged = [];
$it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, RecursiveDirectoryIterator::SKIP_DOTS));
foreach ($it as $file) {
    if ($file->isFile()) {
        $path = $file->getPathname();
        $norm = str_replace('\\', '/', $path);
        // only process session and log files
        if (strpos($norm, '/writable/session/') !== false || strpos($norm, '/writable/logs/') !== false) {
            $content = @file_get_contents($path);
            if ($content === false) continue;
            $new = str_replace($patterns, $replacements, $content);
            if ($new !== $content) {
                // overwrite file
                file_put_contents($path, $new);
                $filesChanged[] = $path;
            }
        }
    }
}
if (empty($filesChanged)) {
    echo "No files changed.\n";
} else {
    echo "Updated files:\n";
    foreach ($filesChanged as $f) echo "$f\n";
}
