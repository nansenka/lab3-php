<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Головна | PHP проєкт</title>
</head>

<body>

<header>
    <?php
        echo "<h1>Інформаційний портал</h1>";
        echo "<p>Hello world</p>";
    ?>
</header>

<nav>
    <h2>Навігація</h2>
    <ul>
        <?php
            $menu = ["Головна", "Аналітика", "Новини", "Контакти"];

            foreach ($menu as $item) {
                echo "<li>$item</li>";
            }
        ?>
    </ul>
</nav>

<main>

    <section>
        <h2>Категорії</h2>
        <ul>
            <?php
                $categories = ["Технології", "Освіта", "Економіка", "Культура"];

                for ($i = 0; $i < count($categories); $i++) {
                    echo "<li>$categories[$i]</li>";
                }
            ?>
        </ul>
    </section>

    <section>
        <h2>Популярні теми</h2>
        <ul>
            <?php
                $topics = ["Штучний інтелект", "Кібербезпека", "Цифровізація", "Стартапи"];

                foreach ($topics as $topic) {
                    echo "<li>$topic</li>";
                }
            ?>
        </ul>
    </section>

</main>

<footer>
    <p>&copy; 2026 PHP проєкт</p>
</footer>

</body>
</html>