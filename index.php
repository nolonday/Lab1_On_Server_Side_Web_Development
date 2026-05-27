<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/index.css">
    <title>Форма обратной связи</title>
</head>
<body>
    <header>
        <img src="https://mospolytech.ru/local/templates/main/dist/img/logos/mospolytech-logo-white.svg" alt="Московский Политех" class="logo">
        <h1>Форма обратной связи</h1>
    </header>

    <main>
        <div class="card">
            <form action="https://httpbin.org/post" method="post">
                <fieldset>
                    <legend>Обратная связь</legend>

                    <div class="form-group">
                        <label for="username">Имя пользователя</label>
                        <input type="text" id="username" name="username" required placeholder="Введите ваше имя">
                    </div>

                    <div class="form-group">
                        <label for="email">E-mail пользователя</label>
                        <input type="email" id="email" name="email" required placeholder="example@mail.ru">
                    </div>

                    <div class="form-group">
                        <label for="type">Тип обращения</label>
                        <select id="type" name="type" required>
                            <option value="">-- Выберите тип --</option>
                            <option value="complaint">Жалоба</option>
                            <option value="suggestion">Предложение</option>
                            <option value="gratitude">Благодарность</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="message">Текст обращения</label>
                        <textarea id="message" name="message" rows="5" required placeholder="Опишите ваше обращение..."></textarea>
                    </div>

                    <div class="form-group">
                        <label>Вариант ответа</label>
                        <div class="checkbox-group">
                            <label><input type="checkbox" name="response[]" value="sms"> СМС</label>
                            <label><input type="checkbox" name="response[]" value="email"> E-mail</label>
                        </div>
                    </div>

                    <button type="submit" class="btn">Отправить</button>
                </fieldset>
            </form>
        </div>

        <a href="second.php" class="link-page2">Перейти на страницу 2 (get_headers) &rarr;</a>
    </main>

    <footer>
        Задание для самостоятельной работы &copy; <?= date('Y') ?> — Московский Политех
    </footer>
</body>
</html>