<?php
header("Content-Type: text/plain");
error_reporting(E_ALL);
ini_set('display_errors', 1);
include_once 'modules/variables.php';
include_once 'modules/header.php';
include_once 'modules/db_module.php';

// Get subdomain from host
$host = $_SERVER['HTTP_HOST'];
$parts = explode('.', $host);
$subdomain = $parts[0]; // assumes format: subdomain.example.com

// Connect to database


// Fetch site ID based on subdomain
$stmt = $con->prepare("SELECT id FROM sdomain WHERE subdomain = ?");
$stmt->execute([$subdomain]);
$site = $stmt->fetch(PDO::FETCH_ASSOC);

if ($site) {
    $siteId = $site['id'];

    // Fetch ads.txt content for that site
    $adsStmt = $pdo->prepare("SELECT content FROM ads_txt WHERE site_id = ?");
    $adsStmt->execute([$siteId]);
    $entries = $adsStmt->fetchAll(PDO::FETCH_COLUMN);

    if ($entries) {
        foreach ($entries as $line) {
            echo $line . PHP_EOL;
        }
    } else {
        echo "# No ads.txt entries found for this site.";
    }
} else {
    echo "# Invalid subdomain.";
}