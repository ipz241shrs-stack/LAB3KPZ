<?php
require_once 'HeroInterfaces.php';

class Warrior implements Hero {
    public function getDescription(): string { return "Воїн"; }
    public function getAttackPower(): int { return 15; }
    public function getDefense(): int { return 10; }
}

class Mage implements Hero {
    public function getDescription(): string { return "Маг"; }
    public function getAttackPower(): int { return 25; }
    public function getDefense(): int { return 4; }
}

class Palladin implements Hero {
    public function getDescription(): string { return "Паладін"; }
    public function getAttackPower(): int { return 12; }
    public function getDefense(): int { return 15; }
}