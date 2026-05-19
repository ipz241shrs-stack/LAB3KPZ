<?php
require_once 'LoggerSystem.php';

class FileLoggerAdapter extends Logger {
    private FileWriter $fileWriter;

    public function __construct(FileWriter $fileWriter) {
        $this->fileWriter = $fileWriter;
    }

    public function Log(string $message): void {
        $this->fileWriter->WriteLine("[SUCCESS-FILE-LOG] " . date('Y-m-d H:i:s') . " : " . $message);
    }

    public function Error(string $message): void {
        $this->fileWriter->WriteLine("[CRITICAL-FILE-ERROR] " . date('Y-m-d H:i:s') . " : !!! " . strtoupper($message) . " !!!");
    }

    public function Warn(string $message): void {
        $this->fileWriter->WriteLine("[WARNING-FILE-TRACK] " . date('Y-m-d H:i:s') . " : " . $message);
    }
}