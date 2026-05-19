<?php
class Logger {
    public function Log(string $message): void {
        echo "<p style='color: green; font-family: monospace; margin: 2px 0;'>[LOG]: {$message}</p>";
    }

    public function Error(string $message): void {
        echo "<p style='color: red; font-family: monospace; margin: 2px 0; font-weight: bold;'>[ERROR]: {$message}</p>";
    }

    public function Warn(string $message): void {
        echo "<p style='color: orange; font-family: monospace; margin: 2px 0;'>[WARN]: {$message}</p>";
    }
}
class FileWriter {
    private string $mockFileStorage = "";

    public function Write(string $text): void {
        $this->mockFileStorage .= $text;
    }

    public function WriteLine(string $text): void {
        $this->mockFileStorage .= $text . PHP_EOL;
    }
    public function getFileContent(): string {
        return nl2br($this->mockFileStorage);
    }
}