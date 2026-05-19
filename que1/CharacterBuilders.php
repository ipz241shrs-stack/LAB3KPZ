<?php
require_once 'CharacterProducts.php';

interface CharacterBuilder {
    public function reset(): self;
    public function setName(string $name): self;
    public function setHeight(string $height): self;
    public function setBodyType(string $bodyType): self;
    public function setHairColor(string $hairColor): self;
    public function setEyeColor(string $eyeColor): self;
    public function setClothing(string $clothing): self;
    public function addInventory(string $item): self;
    public function getResult(): GameCharacter;
}

class HeroBuilder implements CharacterBuilder {
    private GameCharacter $character;

    public function __construct() { $this->reset(); }

    public function reset(): self { $this->character = new GameCharacter(); $this->character->alignment = 'Герой'; return $this; }
    public function setName(string $name): self { $this->character->name = $name; return $this; }
    public function setHeight(string $height): self { $this->character->height = $height; return $this; }
    public function setBodyType(string $bodyType): self { $this->character->bodyType = $bodyType; return $this; }
    public function setHairColor(string $hairColor): self { $this->character->hairColor = $hairColor; return $this; }
    public function setEyeColor(string $eyeColor): self { $this->character->eyeColor = $eyeColor; return $this; }
    public function setClothing(string $clothing): self { $this->character->clothing = $clothing; return $this; }
    public function addInventory(string $item): self { $this->character->inventory[] = $item; return $this; }

    public function doGoodDeed(string $deed): self {
        $this->character->deeds[] = $deed;
        return $this;
    }

    public function getResult(): GameCharacter {
        $result = $this->character;
        $this->reset();
        return $result;
    }
}

class EnemyBuilder implements CharacterBuilder {
    private GameCharacter $character;

    public function __construct() { $this->reset(); }

    public function reset(): self { $this->character = new GameCharacter(); $this->character->alignment = 'Ворог'; return $this; }
    public function setName(string $name): self { $this->character->name = $name; return $this; }
    public function setHeight(string $height): self { $this->character->height = $height; return $this; }
    public function setBodyType(string $bodyType): self { $this->character->bodyType = $bodyType; return $this; }
    public function setHairColor(string $hairColor): self { $this->character->hairColor = $hairColor; return $this; }
    public function setEyeColor(string $eyeColor): self { $this->character->eyeColor = $eyeColor; return $this; }
    public function setClothing(string $clothing): self { $this->character->clothing = $clothing; return $this; }
    public function addInventory(string $item): self { $this->character->inventory[] = $item; return $this; }

    public function doEvilDeed(string $deed): self {
        $this->character->deeds[] = $deed;
        return $this;
    }

    public function getResult(): GameCharacter {
        $result = $this->character;
        $this->reset();
        return $result;
    }
}