<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{block name="title"}Блог{/block} — Blogy</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Work+Sans:wght@400;500;600;700&amp;display=swap">
    <link rel="stylesheet" href="/css/app.css">
</head>
<body>
    <header class="header">
        <div class="container">
            <a class="header__logo" href="/">Blogy.</a>
        </div>
    </header>

    <main class="main container">
        {block name="content"}{/block}
    </main>

    <footer class="footer">
        <div class="container">
            <p class="footer__copyright">© {$smarty.now|date_format:'Y'} Blogy. Все права защищены.</p>
        </div>
    </footer>
</body>
</html>
