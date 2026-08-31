<?php
$files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator('resources/views'));
foreach ($files as $file) {
    if ($file->isFile() && $file->getExtension() === 'php') {
        $content = file_get_contents($file->getPathname());
        $restored = mb_convert_encoding($content, 'Windows-1252', 'UTF-8');
        file_put_contents($file->getPathname(), $restored);
        echo "Fixed {$file->getPathname()}\n";
    }
}
