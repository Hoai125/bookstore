<?php
include "config.php";
header("Content-Type: text/plain");
echo "HOST=" . json_encode(HOST) . " len=" . strlen(HOST) . "\n";
foreach (array(HOST, "sql212.infinityfree.com", "sql212.byetcluster.com", "sql212.epizy.com", "localhost") as $h) {
    echo $h . " -> " . gethostbyname(trim($h)) . "\n";
}
echo "PHP " . PHP_VERSION . "\n";
