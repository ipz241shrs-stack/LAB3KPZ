<?php
require_once 'TextReaderInterface.php';

class SmartTextReader implements TextReader {
    public function readText(string $filePath): array {
        $content = match($filePath) {
            'document.txt' => "Hello World\nPHP is awesome",
            'secret_data.txt' => "Password: 12345\nToken: abcde\nConfidential info",
            default => throw new Exception("Файл не знайдено: {$filePath}")
        };

        $result = [];
        $lines = preg_split('/\r\n|\r|\n/', $content);

        foreach ($lines as $line) {
            $result[] = mb_str_split($line);
        }

        return $result;
    }
}