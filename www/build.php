<?php

concat(__DIR__ . '/public/css/app.min.css', [
    __DIR__ . '/public/css/bulma-no-dark-mode.min.css',
    __DIR__ . '/public/css/app.css',
    __DIR__ . '/public/css/github-dark.min.css',
]);

concat(__DIR__ . '/public/js/app.min.js', [
    __DIR__ . '/public/js/app.js',
    __DIR__ . '/public/js/highlight.min.js',
    __DIR__ . '/public/js/csharp.min.js',
    __DIR__ . '/public/js/go.min.js',
    __DIR__ . '/public/js/java.min.js',
    __DIR__ . '/public/js/php.min.js',
    __DIR__ . '/public/js/python.min.js',
    __DIR__ . '/public/js/typescript.min.js',
    __DIR__ . '/public/js/json.min.js',
    __DIR__ . '/public/js/rust.min.js',
    __DIR__ . '/public/js/xml.min.js',
    __DIR__ . '/public/js/yaml.min.js',
    __DIR__ . '/public/js/ini.min.js',
]);

function concat(string $targetFile, array $files) {
    $result = [];
    foreach ($files as $file) {
        $result[] = file_get_contents($file);
    }
    file_put_contents($targetFile, implode("\n", $result));
}
