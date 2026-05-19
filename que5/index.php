<?php
require_once 'LightElementNode.php';
require_once 'LightTextNode.php';

echo "<div style='max-width: 800px; margin: 20px auto; font-family: sans-serif; padding: 20px; background: #fafafa; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);'>";
echo "<h2 style='color: #2c3e50; border-bottom: 2px solid #3498db; padding-bottom: 10px;'>🌳 Демонстрація роботи патерну Composite (LightHTML)</h2>";

$container = new LightElementNode('div', 'block', 'paired', ['news-card']);

$header = new LightElementNode('h3', 'block', 'paired', ['news-title']);
$header->addChild(new LightTextNode("Важлива подія в IT сфері"));
$container->addChild($header);

$image = new LightElementNode('img', 'block', 'single', ['news-preview']);
$container->addChild($image);

$paragraph = new LightElementNode('p', 'block', 'paired', ['news-text']);
$paragraph->addChild(new LightTextNode("Сьогодні було анонсовано нову версію LightHTML. Вона підтримує "));

$strongText = new LightElementNode('strong', 'inline', 'paired', ['highlight']);
$strongText->addChild(new LightTextNode("патерн Компонувальник"));
$paragraph->addChild($strongText);

$paragraph->addChild(new LightTextNode(" на повну потужність!"));
$container->addChild($paragraph);

echo "<h3>1. Перевірка кількості дочірніх елементів:</h3>";
echo "Кількість вузлів верхнього рівня в контейнері: <strong>" . $container->getChildrenCount() . "</strong> (h3, img, p)<br>";

echo "<br><hr style='border: 0; border-top: 1px solid #ddd;'><br>";

echo "<h3>2. Виведення через renderInner() (Внутрішній вміст картки):</h3>";
echo "<pre style='background: #eef2f7; padding: 10px; border-radius: 4px; white-space: pre-wrap;'>" . htmlspecialchars($container->renderInner()) . "</pre>";

echo "<br><hr style='border: 0; border-top: 1px solid #ddd;'><br>";

echo "<h3>3. Виведення через renderOuter() (Повний згенерований HTML код):</h3>";
echo "<pre style='background: #2d3748; color: #a0aec0; padding: 15px; border-radius: 6px; white-space: pre-wrap;'>" . htmlspecialchars($container->renderOuter()) . "</pre>";

echo "<br><hr style='border: 0; border-top: 1px solid #ddd;'><br>";

echo "<h3>4. Безпосередній візуальний рендеринг згенерованого LightHTML дерева на сторінку:</h3>";

echo "<style>
    .news-card { background: white; border: 1px solid #cbd5e0; padding: 20px; border-radius: 8px; margin-top: 10px; }
    .news-title { color: #2b6cb0; font-size: 1.4em; margin-top: 0; }
    .news-preview { width: 100px; height: 50px; background: #e2e8f0; border-radius: 4px; margin-bottom: 10px; content: 'Image Mock'; display: flex; align-items: center; justify-content: center; font-size: 0.8em; color: #718096; }
    .highlight { color: #e53e3e; }
</style>";

echo $container->renderOuter();

echo "</div>";