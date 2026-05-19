<?php
require_once 'RendererInterfaces.php';

abstract class Shape {
    public function __construct(protected Renderer $renderer) {}

    public function changeRenderer(Renderer $renderer): void {
        $this->renderer = $renderer;
    }

    abstract public function draw(): string;
}

class Circle extends Shape {
    public function draw(): string {
        return $this->renderer->renderCircle();
    }
}

class Square extends Shape {
    public function draw(): string {
        return $this->renderer->renderSquare();
    }
}

class Triangle extends Shape {
    public function draw(): string {
        return $this->renderer->renderTriangle();
    }
}