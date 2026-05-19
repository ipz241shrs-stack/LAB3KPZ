<?php

class GameCharacter {
    public string $name = '';
    public string $height = '';
    public string $bodyType = '';
    public string $hairColor = '';
    public string $eyeColor = '';
    public string $clothing = '';
    public array $inventory = [];
    public array $deeds = [];
    public string $alignment = '';

    public function showProfile(): string {
        $deedsTitle = $this->alignment === 'Герой' ? '😇 Добрі справи' : '😈 Злі діяння';
        return "<div style='background: #fff; border: 1px solid #ddd; padding: 15px; margin-bottom: 15px; border-radius: 6px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); font-family: sans-serif;'>" .
            "<h3 style='margin-top: 0; color: " . ($this->alignment === 'Герой' ? '#27ae60' : '#c0392b') . ";'>[{$this->alignment}] {$this->name}</h3>" .
            "<ul>" .
            "<li><strong>Зріст:</strong> {$this->height}</li>" .
            "<li><strong>Статура:</strong> {$this->bodyType}</li>" .
            "<li><strong>Волосся:</strong> {$this->hairColor}</li>" .
            "<li><strong>Очі:</strong> {$this->eyeColor}</li>" .
            "<li><strong>Одяг:</strong> {$this->clothing}</li>" .
            "<li><strong>Інвентар:</strong> " . (empty($this->inventory) ? 'Порожньо' : implode(', ', $this->inventory)) . "</li>" .
            "</ul>" .
            "<strong>{$deedsTitle}:</strong><br> - " . implode('<br> - ', $this->deeds) .
            "</div>";
    }
}