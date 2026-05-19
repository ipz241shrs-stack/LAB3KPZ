<?php
require_once 'TextReaderInterface.php';

class SmartTextChecker implements TextReader {
    public function __construct(private TextReader $realReader) {}

    public function readText(string $filePath): array {
        echo "<p style='color: #2980b9; font-family: monospace; margin: 2px 0;'>[LOG] Спроба відкриття файлу: '{$filePath}'...</p>";

        $matrix = $this->realReader->readText($filePath);

        echo "<p style='color: #27ae60; font-family: monospace; margin: 2px 0;'>[LOG] Файл '{$filePath}' успішно прочитано та закрито.</p>";

        $totalLines = count($matrix);
        $totalChars = 0;
        foreach ($matrix as $line) {
            $totalChars += count($line);
        }

        echo "<div style='background: #eef2f7; padding: 6px; font-size: 0.9em; margin: 5px 0; font-family: monospace;'>";
        echo "📊 Статистика файлу: рядків — <strong>{$totalLines}</strong>, символів — <strong>{$totalChars}</strong>";
        echo "</div>";

        return $matrix;
    }
}
class SmartTextReaderLocker implements TextReader {
    public function __construct(
        private TextReader $realReader,
        private string $forbiddenPattern
    ) {}

    public function readText(string $filePath): array {
        if (preg_match($this->forbiddenPattern, $filePath)) {
            echo "<p style='color: #c0392b; font-weight: bold; font-family: monospace; margin: 5px 0;'>❌ Access denied! Доступ до '{$filePath}' заблоковано політикою безпеки.</p>";

            return [];
        }
        return $this->realReader->readText($filePath);
    }
}