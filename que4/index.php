<?php
require_once 'SmartTextReader.php';
require_once 'SmartProxies.php';

echo "<div style='max-width: 800px; margin: 20px auto; font-family: sans-serif; padding: 20px; background: #fafafa; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);'>";
echo "<h2 style='color: #2c3e50; border-bottom: 2px solid #16a085; padding-bottom: 10px;'>🛡 Демонстрація роботи патерну Proxy (Замісник)</h2>";

$realReader = new SmartTextReader();

echo "<h3>1. Робота через SmartTextChecker (Логування та аналіз):</h3>";
$loggingProxy = new SmartTextChecker($realReader);

$result1 = $loggingProxy->readText("document.txt");
echo "<details style='margin-top: 5px; cursor:pointer;'><summary>Подивитися згенерований двомірний масив</summary><pre style='background: #fff; padding: 10px; border: 1px solid #ddd;'>";
print_r($result1);
echo "</pre></details>";


echo "<br><hr style='border: 0; border-top: 1px solid #ddd;'><br>";

echo "<h3>2. Робота через SmartTextReaderLocker (Обмеження доступу):</h3>";

$securityProxy = new SmartTextReaderLocker($realReader, '/^secret_/');

echo "<strong>Спроба 1: Читаємо звичайний файл:</strong>";
$resultAllowed = $securityProxy->readText("document.txt");
if (!empty($resultAllowed)) {
    echo "<span style='color: green;'> Доступ дозволено, масив отримано.</span><br><br>";
}

echo "<strong>Спроба 2: Читаємо секретний файл:</strong>";
$resultDenied = $securityProxy->readText("secret_data.txt");

echo "</div>";