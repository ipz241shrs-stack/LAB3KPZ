<?php
require_once 'HeroInterfaces.php';

abstract class EquipmentDecorator implements Hero {
    public function __construct(protected Hero $hero) {}

    public function getDescription(): string {
        return $this->hero->getDescription();
    }

    public function getAttackPower(): int {
        return $this->hero->getAttackPower();
    }

    public function getDefense(): int {
        return $this->hero->getDefense();
    }
}
class PlateArmor extends EquipmentDecorator {
    public function getDescription(): string {
        return parent::getDescription() . " в +[Важких латах]";
    }

    public function getDefense(): int {
        return parent::getDefense() + 20;
    }
}

class FireSword extends EquipmentDecorator {
    public function getDescription(): string {
        return parent::getDescription() . " з +[Вогняним Мечем]";
    }

    public function getAttackPower(): int {
        return parent::getAttackPower() + 15;
    }
}

class AmuletOfWisdom extends EquipmentDecorator {
    public function getDescription(): string {
        return parent::getDescription() . " з +[Амулетом Мудрості]";
    }

    public function getAttackPower(): int {
        return parent::getAttackPower() + 5;
    }

    public function getDefense(): int {
        return parent::getDefense() + 3;
    }
}