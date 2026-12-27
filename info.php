<?php
$version = getenv("APP_VERSION") ?: "1.0.0";
$hostname = gethostname();
header("Content-Type: application/json");
echo json_encode([
    "application" => "tp-docker-php",
    "version" => $version,
    "conteneur" => $hostname,
    "php_version" => phpversion(),
    "serveur_web" => $_SERVER["SERVER_SOFTWARE"] ?? "Apache",
    "date_utc" => gmdate("Y-m-d\TH:i:s\Z")
], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
