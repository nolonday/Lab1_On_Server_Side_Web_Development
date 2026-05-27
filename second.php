<?php
$url = 'https://httpbin.org/get';
$headers = @get_headers($url);
if ($headers === false) {
    $output = "Не удалось получить заголовки для URL: $url";
} else {
    $output = implode("\n", $headers);
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/second.css">
    <title>Результат get_headers</title>
</head>
<body>
    <header>
        <img src="https://mospolytech.ru/local/templates/main/dist/img/logos/mospolytech-logo-white.svg" alt="Московский Политех" class="logo">
        <h1>Форма обратной связи</h1>
    </header>

    <main>
        <div class="card">
            <h2>Результат вызова get_headers()</h2>
            <p style="margin-bottom: 15px; color: #666;">
                Запрос к URL: <code style="background:#e9ecef; padding:2px 6px; border-radius:4px;"><?= htmlspecialchars($url) ?></code>
            </p>
            <textarea readonly><?= htmlspecialchars($output) ?></textarea>
        </div>

        <a href="index.php" class="btn-back">&larr; Вернуться к форме</a>
    </main>

    <footer>
        Задание для самостоятельной работы &copy; <?= date('Y') ?> — Московский Политех
    </footer>
</body>
</html>