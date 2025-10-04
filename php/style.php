<?php

require_once __DIR__ . "/AssetCompiler.php";

$compiler = new AssetCompiler(
    [
        dirname(__DIR__) . "/assets/css/global/*.css",
        dirname(__DIR__) . "/assets/css/layouts/*.css",
        dirname(__DIR__) . "/assets/css/components/*.css",
        dirname(__DIR__) . "/assets/css/main.css"
    ],
    dirname(__DIR__) . "/cache/compiled.css",
    "css"
);

$compiler->output();
