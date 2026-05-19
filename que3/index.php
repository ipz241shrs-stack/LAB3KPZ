<?php
require_once 'RendererInterfaces.php';
require_once 'Shapes.php';

echo "<div style='max-width: 800px; margin: 20px auto; font-family: sans-serif; padding: 20px; background: #fafafa; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);'>";
echo "<h2 style='color: #2c3e50; border-bottom: 2px solid #2980b9; padding-bottom: 10px;'>🖌 Демонстрація роботи патерну Bridge (Міст)</h2>";

$vectorEngine = new VectorRenderer();
$rasterEngine = new RasterRenderer();

$circle = new Circle($vectorEngine);
$square = new Square($rasterEngine);
$triangle = new Triangle($rasterEngine);

echo "<h3>Початковий рендеринг фігур:</h3>";
echo "<div style='background: #fff; padding: 15px; border: 1px solid #e2e8f0; border-radius: 6px; font-family: monospace; line-height: 1.8;'>";
echo "⭕ " . $circle->draw() . "<br>";
echo "⏹ " . $square->draw() . "<br>";
echo "🔺 " . $triangle->draw() . "<br>";
echo "</div>";

echo "<br><hr style='border: 0; border-top: 1px solid #ddd;'><br>";

echo "<h3>Динамічна зміна графічного рушія (Міст у дії):</h3>";

$circle->changeRenderer($rasterEngine);
$triangle->changeRenderer($vectorEngine);

echo "<div style='background: #2d3748; color: #fff; padding: 15px; border-radius: 6px; font-family: monospace; line-height: 1.8;'>";
echo "⭕ Нове коло: " . $circle->draw() . "<br>";
echo "🔺 Новий трикутник: " . $triangle->draw() . "<br>";
echo "</div>";

echo "</div>";