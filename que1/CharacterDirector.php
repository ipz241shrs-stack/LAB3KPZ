<?php
require_once 'CharacterBuilders.php';

class CharacterDirector {
    public function makeDreamHero(HeroBuilder $builder): void {
        $builder->reset()
            ->setName("Марче")
            ->setHeight("186 см")
            ->setBodyType("Атлетична")
            ->setHairColor("Сріблясте")
            ->setEyeColor("Вогняно-блакитні")
            ->setClothing("Ельфійський обладунок")
            ->addInventory("Меч Ночі х1")
            ->addInventory("Зілля мани х3")
            ->doGoodDeed("Врятував королівство від вогняного дракону")
            ->doGoodDeed("Вбив монстра, який загрожував всьому світу");
    }

    public function makeArchnemesis(EnemyBuilder $builder): void {
        $builder->reset()
            ->setName("Густав")
            ->setHeight("191 см")
            ->setBodyType("Масивна, демонічна расса")
            ->setHairColor("Темний")
            ->setEyeColor("Червоні")
            ->setClothing("Тіньовий плащ")
            ->addInventory("Посох Безодні")
            ->doEvilDeed("Визвав того самого монстра проти королівства")
            ->doEvilDeed("Встановив барьєр в королівстві, щоб ні хто не вийшов з нього при нападі монстра");
    }
}