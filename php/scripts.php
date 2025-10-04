<?php
require_once __DIR__ . "/AssetCompiler.php";

$compiler = new AssetCompiler(
    [
        dirname(__DIR__) . "/assets/js/layouts/*.js",
        dirname(__DIR__) . "/assets/js/components/*.js",
        dirname(__DIR__) . "/assets/js/main.js"
    ],
    dirname(__DIR__) . "/cache/compiled.js",
    "js"
);

$compiler->output();
