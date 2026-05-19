<?php
require_once 'LoggerSystem.php';
require_once 'FileLoggerAdapter.php';

echo "<div style='max-width: 800px; margin: 20px auto; font-family: sans-serif; padding: 20px; background: #fafafa; border-radius: 8px;'>";
echo "<h2>Результат роботи паттерну Адаптер</h2>";
echo "<h3>1. Робота стандартного логера на сторінці:</h3>";
$standardLogger = new Logger();
$standardLogger->Log("Система запущена успішно.");
$standardLogger->Warn("Низький рівень вільного місця на диску.");
$standardLogger->Error("Не вдалося підключитися до бази даних.");

echo "<br><hr style='border: 0; border-top: 1px solid #ddd;'><br>";
echo "<h3>2. Логування через Адаптер (трансляція у FileWriter):</h3>";

$writer = new FileWriter();
$fileLogger = new FileLoggerAdapter($writer);
$fileLogger->Log("Користувач Олексій увійшов у систему.");
$fileLogger->Warn("Спроба доступу до захищеного ресурсу.");
$fileLogger->Error("Критичний збій модуля оплати.");
echo "<p><strong>Вміст імітованого файлу логів (FileWriter STORAGE):</strong></p>";
echo "<div style='background: #2d3748; color: #fff; padding: 15px; border-radius: 5px; font-family: monospace; line-height: 1.5;'>";
echo $writer->getFileContent();
echo "</div>";

echo "</div>";