<?php

class TagFlyweight {
    public function __construct(
        public string $tagName,
        public string $displayType,
        public string $closingType
    ) {}

    public function render(string $content): string {
        $style = "display: {$this->displayType};";
        return "<{$this->tagName} style='{$style}'>" . htmlspecialchars($content) . "</{$this->tagName}>";
    }
}

class TagFactory {
    private static array $flyweights = [];

    public static function getTag(string $tagName, string $displayType, string $closingType): TagFlyweight {
        $key = "{$tagName}_{$displayType}_{$closingType}";

        if (!isset(self::$flyweights[$key])) {
            self::$flyweights[$key] = new TagFlyweight($tagName, $displayType, $closingType);
        }

        return self::$flyweights[$key];
    }

    public static function getCount(): int {
        return count(self::$flyweights);
    }
}