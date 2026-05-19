<?php
require_once 'LightNode.php';

class LightTextNode extends LightNode {
    public function __construct(private string $text) {}

    public function renderInner(): string {
        return htmlspecialchars($this->text);
    }

    public function renderOuter(): string {
        return $this->renderInner();
    }
}