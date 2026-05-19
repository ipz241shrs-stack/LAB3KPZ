<?php
require_once 'LightNode.php';

class LightElementNode extends LightNode {
    /** @var LightNode[] */
    private array $children = [];

    public function __construct(
        private string $tagName,
        private string $displayType,
        private string $closingType,
        private array $cssClasses = []
    ) {}

    public function addChild(LightNode $node): void {
        $this->children[] = $node;
    }
    public function getChildrenCount(): int {
        return count($this->children);
    }
    public function renderInner(): string {
        $html = "";
        foreach ($this->children as $child) {
            $html .= $child->renderOuter();
        }
        return $html;
    }

    public function renderOuter(): string {
        $classString = !empty($this->cssClasses) ? ' class="' . implode(' ', $this->cssClasses) . '"' : '';
        $styleString = ' style="display: ' . ($this->displayType === 'block' ? 'block' : 'inline') . ';"';

        if ($this->closingType === 'single') {
            return "<{$this->tagName}{$classString}{$styleString} />";
        }

        return "<{$this->tagName}{$classString}{$styleString}>" .
            $this->renderInner() .
            "</{$this->tagName}>";
    }
}