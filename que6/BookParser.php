<?php
require_once 'FlyweightHTML.php';

class BookLineNode {
    public function __construct(
        private string $text,
        private TagFlyweight $tagFlyweight
    ) {}

    public function renderHTML(): string {
        return $this->tagFlyweight->render($this->text);
    }
}

class HeavyLineNode {
    public function __construct(
        private string $text,
        private string $tagName,
        private string $displayType,
        private string $closingType
    ) {}
}