<?php
// 1. Структура данных нашей "базы знаний"
$knowledgeBase = [
    'Тема 1' => [
        'Подтема 1.1' => 'Некий текст, привязанный к Подтеме 1.1',
        'Подтема 1.2' => 'Некий текст, привязанный к Подтеме 1.2',
        'Подтема 1.3' => 'Некий текст, привязанный к Подтеме 1.3',
    ],
    'Тема 2' => [
        'Подтема 2.1' => 'Некий текст, привязанный к Подтеме 2.1',
        'Подтема 2.2' => 'Некий текст, привязанный к Подтеме 2.2',
        'Подтема 2.3' => 'Некий текст, привязанный к Подтеме 2.3',
    ],
];

// Устанавливаем указатель на начало массива и получаем первый ключ (для совместимости)
reset($knowledgeBase);
$firstTheme = key($knowledgeBase);

reset($knowledgeBase[$firstTheme]);
$firstSubtheme = key($knowledgeBase[$firstTheme]);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>База знаний</title>
    <!-- Подключаем наш файл со стилями -->
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="knowledge-base">
    
    <!-- Колонка Темы -->
    <div id="themes" class="column">
        <h2>Тема</h2>
        <ul>
            <?php foreach (array_keys($knowledgeBase) as $index => $theme): ?>
                <li class="<?= $index === 0 ? 'active' : '' ?>">
                    <?= htmlspecialchars($theme) ?>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>

    <!-- Колонка Подтемы -->
    <div id="subthemes" class="column">
        <h2>Подтема</h2>
        <ul>
            <?php foreach (array_keys($knowledgeBase[$firstTheme]) as $index => $subtheme): ?>
                <li class="<?= $index === 0 ? 'active' : '' ?>">
                    <?= htmlspecialchars($subtheme) ?>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>

    <!-- Колонка Содержимое -->
    <div id="content" class="column">
        <h2>Содержимое</h2>
        <p>
            <?= htmlspecialchars($knowledgeBase[$firstTheme][$firstSubtheme]) ?>
        </p>
    </div>
</div>

<!-- Этот скрипт передаст наши PHP-данные в JavaScript -->
<script>
    const knowledgeBaseData = <?= json_encode($knowledgeBase) ?>;
</script>
<!-- Подключаем наш файл со скриптами -->
<script src="script.js"></script>

</body>
</html>