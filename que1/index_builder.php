<?php
require_once 'CharacterDirector.php';
require_once 'CharacterBuilders.php';

echo "<div style='max-width: 800px; margin: 20px auto; font-family: sans-serif;'>";
echo "<h2>Результат роботи паттерну Builder (Fluent Interface)</h2>";

$director = new CharacterDirector();
$heroBuilder = new HeroBuilder();
$director->makeDreamHero($heroBuilder);
$hero = $heroBuilder->getResult();
echo $hero->showProfile();
$enemyBuilder = new EnemyBuilder();
$director->makeArchnemesis($enemyBuilder);
$enemy = $enemyBuilder->getResult();
echo $enemy->showProfile();

echo "</div>";