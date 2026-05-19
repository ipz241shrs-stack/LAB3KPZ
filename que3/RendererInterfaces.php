<?php

interface Renderer {
    public function renderCircle(): string;
    public function renderSquare(): string;
    public function renderTriangle(): string;
}

class VectorRenderer implements Renderer {
    public function renderCircle(): string { return "Drawing Circle as lines"; }
    public function renderSquare(): string { return "Drawing Square as lines"; }
    public function renderTriangle(): string { return "Drawing Triangle as lines"; }
}

class RasterRenderer implements Renderer {
    public function renderCircle(): string { return "Drawing Circle as pixels"; }
    public function renderSquare(): string { return "Drawing Square as pixels"; }
    public function renderTriangle(): string { return "Drawing Triangle as pixels"; }
}