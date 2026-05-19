<?php
require_once 'FlyweightHTML.php';
require_once 'BookParser.php';

echo "<div style='max-width: 900px; margin: 20px auto; font-family: sans-serif; padding: 20px; background: #fafafa; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);'>";
echo "<h2 style='color: #2c3e50; border-bottom: 2px solid #e74c3c; padding-bottom: 10px;'>🪶 Демонстрація роботи патерну Flyweight (Легковаговик)</h2>";

$bookRawText = "ACT V
Scene I. Mantua. A Street.
Scene II. Friar Lawrence's Cell.
Scene III. A churchyard; in it a Monument belonging to the Capulets
 Dramatis Personae
ESCALUS, Prince of Verona.
MERCUTIO, kinsman to the Prince, and friend to Romeo.
PARIS, a young Nobleman, kinsman to the Prince.
Page to Paris.";

$lines = explode("\n", trim($bookRawText));

$startMemoryHeavy = memory_get_usage();
$heavyBookTree = [];

for ($i = 0; $i < 1000; $i++) {
    foreach ($lines as $index => $line) {
        $trimmed = trim($line);
        if ($index === 0) {
            $heavyBookTree[] = new HeavyLineNode($trimmed, 'h1', 'block', 'paired');
        } elseif (mb_strlen($trimmed) < 20) {
            $heavyBookTree[] = new HeavyLineNode($trimmed, 'h2', 'block', 'paired');
        } elseif (str_starts_with($line, ' ')) {
            $heavyBookTree[] = new HeavyLineNode($trimmed, 'blockquote', 'block', 'paired');
        } else {
            $heavyBookTree[] = new HeavyLineNode($trimmed, 'p', 'block', 'paired');
        }
    }
}
$endMemoryHeavy = memory_get_usage() - $startMemoryHeavy;

unset($heavyBookTree);

$startMemoryFlyweight = memory_get_usage();
$optimizedBookTree = [];

for ($i = 0; $i < 1000; $i++) {
    foreach ($lines as $index => $line) {
        $trimmed = trim($line);

        if ($index === 0) {
            $tag = TagFactory::getTag('h1', 'block', 'paired');
        } elseif (mb_strlen($trimmed) < 20) {
            $tag = TagFactory::getTag('h2', 'block', 'paired');
        } elseif (str_starts_with($line, ' ')) {
            $tag = TagFactory::getTag('blockquote', 'block', 'paired');
        } else {
            $tag = TagFactory::getTag('p', 'block', 'paired');
        }

        $optimizedBookTree[] = new BookLineNode($trimmed, $tag);
    }
}
$endMemoryFlyweight = memory_get_usage() - $startMemoryFlyweight;

echo "<h3>📊 Аналіз використання системної пам'яті процесу:</h3>";
echo "<ul>";
echo "<li>Пам'ять без патерну (дерево з важких об'єктів): <strong style='color:#c0392b;'>" . round($endMemoryHeavy / 1024, 2) . " KB</strong></li>";
echo "<li>Пам'ять з патерном <strong>Flyweight</strong>: <strong style='color:#27ae60;'>" . round($endMemoryFlyweight / 1024, 2) . " KB</strong></li>";
echo "<li>Кількість створених унікальних об'єктів тегів у Фабриці: <strong>" . TagFactory::getCount() . "</strong> (h1, h2, blockquote, p) замість 9000 дублікатів!</li>";
echo "</ul>";

echo "<br><hr style='border: 0; border-top: 1px solid #ddd;'><br>";

echo "<h3>📄 Візуальний HTML рендеринг першої копії книги з дерева верстки:</h3>";
echo "<div style='background: white; border: 1px solid #cbd5e0; padding: 20px; border-radius: 6px;'>";

for ($i = 0; $i < 9; $i++) {
    echo $optimizedBookTree[$i]->renderHTML();
}

echo "</div>";

echo "<style>
    blockquote { background: #edf2f7; border-left: 4px solid #4a5568; margin: 10px 0; padding: 8px 15px; font-style: italic; }
    h1 { color: #2d3748; margin-bottom: 5px; }
    h2 { color: #4a5568; margin-top: 15px; margin-bottom: 5px; font-size: 1.2em; }
    p { margin: 4px 0; color: #2d3748; }
</style>";

echo "</div>";