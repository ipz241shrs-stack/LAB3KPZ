<?php

interface TextReader {
    public function readText(string $filePath): array;
}