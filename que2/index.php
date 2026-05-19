<?php

require_once 'BaseHeroes.php';
require_once 'EquipmentDecorators.php';

echo "<div style='max-width: 800px; margin: 20px auto; font-family: sans-serif; padding: 20px; background: #fafafa; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);'>";
echo "<h2 style='color: #2c3e50; border-bottom: 2px solid #34495e; padding-bottom: 10px;'>⚔ Демонстрація роботи патерну Decorator (РПГ Інвентар)</h2>";

function printHeroStats(Hero $hero)
{
    echo "<div style='background: #fff; border: 1px solid #e2e8f0; padding: 12px; margin-bottom: 15px; border-radius: 6px;'>";
    echo "🎯 <strong>Персонаж:</strong> " . $hero->getDescription() . "<br>";
    echo "⚔ <strong>Загальна Атака:</strong> <span style='color: #e74c3c; font-weight: bold;'>" . $hero->getAttackPower() . "</span><br>";
    echo "🛡 <strong>Загальний Захист:</strong> <span style='color: #2980b9; font-weight: bold;'>" . $hero->getDefense() . "</span><br>";
    echo "</div>";
}
echo "<h3>1. ВОЇН:</h3>";

$warrior = new Warrior();
$armoredWarrior = new PlateArmor($warrior);
$fullEquippedWarrior = new FireSword($armoredWarrior);

printHeroStats($fullEquippedWarrior);
echo "<h3>2. МАГ:</h3>";

$mage = new Mage();
$battleMage = new AmuletOfWisdom($mage);
$battleMage = new FireSword($battleMage);

printHeroStats($battleMage);
echo "<h3>3. Паладін з двома однаковими амулетами (Ефект сумується):</h3>";

$palladin = new Palladin();
$palladinWithAmulet = new AmuletOfWisdom($palladin);
$godPalladin = new AmuletOfWisdom($palladinWithAmulet);

printHeroStats($godPalladin);

echo "</div>";