<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Рецепт</title>
    <link rel="stylesheet" href="styles/index.css">
    <style>
        .recipe-container {
            max-width: 800px;
            margin: 100px auto 50px;
            padding: 0 20px;
        }

        .recipe-image {
            width: 100%;
            height: 400px;
            object-fit: cover;
            border-radius: 15px;
            margin-bottom: 30px;
        }

        .recipe-title {
            font-size: 2.5em;
            color: white;
            margin-bottom: 20px;
            text-align: center;
        }

        .recipe-content {
            background: rgba(255, 255, 255, 0.05);
            padding: 30px;
            border-radius: 15px;
            backdrop-filter: blur(10px);
        }

        .back-button {
            display: inline-block;
            padding: 10px 20px;
            background: var(--accent-grad);
            color: white;
            text-decoration: none;
            border-radius: 25px;
            margin-bottom: 20px;
            transition: transform 0.3s ease;
        }

        .back-button:hover {
            transform: translateY(-2px);
        }
    </style>
</head>

<body>
    <header>
        <div class="header-logo">
            <p class="logo">Время готовить !</p>
        </div>
        <nav class="header-nav">
            <div class="save-recipe">
                <a href="">
                    <img src="/img/icons8-избранное.svg" class="save-img" title="Ваши рецепты" />
                </a>
            </div>
            <div class="profile">
                <a href="">
                    <img src="/img/user_person_profile_avatar_icon_190943.svg" alt="профиль" title="profile" />
                </a>
            </div>
        </nav>
    </header>

    <main>
        <div class="recipe-container">
            <a href="index.php" class="back-button">← Назад к рецептам</a>

            <?php
            // Данные рецептов
            $recipes = [
                1 => [
                    'title' => 'Овсяная каша с ягодами',
                    'image' => 'https://cdn.food.ru/unsigned/fit/860/645/ce/0/czM6Ly9tZWRpYS9waWN0dXJlcy8yMDI1MTAyMi84VkR3dzIuanBlZw.webp',
                    'ingredients' => ['Овсяные хлопья - 100г', 'Молоко - 200мл', 'Ягоды - 50г', 'Мед - 1 ст.л.'],
                    'instructions' => 'Смешайте овсяные хлопья с молоком, варите 10 минут. Добавьте ягоды и мед.',
                    'time' => '15 мин',
                    'difficulty' => 'Легко'
                ],
                2 => [
                    'title' => 'Салат Цезарь с курицей',
                    'image' => 'https://cdn.food.ru/unsigned/fit/860/645/ce/0/czM6Ly9tZWRpYS9waWN0dXJlcy8yMDI1MTAyMi84VkR3dzIuanBlZw.webp',
                    'ingredients' => ['Куриная грудка - 200г', 'Салат романо - 1 пучок', 'Пармезан - 50г', 'Соус цезарь - 2 ст.л.'],
                    'instructions' => 'Обжарьте куриную грудку, нарежьте салат, добавьте пармезан и заправьте соусом.',
                    'time' => '20 мин',
                    'difficulty' => 'Средне'
                ],
                3 => [
                    'title' => 'Паста Карбонара',
                    'image' => 'https://cdn.food.ru/unsigned/fit/860/645/ce/0/czM6Ly9tZWRpYS9waWN0dXJlcy8yMDI1MTAyMi84VkR3dzIuanBlZw.webp',
                    'ingredients' => ['Спагетти - 200г', 'Бекон - 100г', 'Яйца - 2 шт', 'Пармезан - 50г'],
                    'instructions' => 'Отварите пасту, обжарьте бекон, смешайте с яйцами и сыром.',
                    'time' => '25 мин',
                    'difficulty' => 'Средне'
                ]
            ];

            $recipeId = $_GET['id'] ?? 1;
            $recipe = $recipes[$recipeId] ?? $recipes[1];
            ?>

            <img src="<?= $recipe['image'] ?>" alt="<?= $recipe['title'] ?>" class="recipe-image">
            <h1 class="recipe-title"><?= $recipe['title'] ?></h1>

            <div class="recipe-content">
                <h3>Ингредиенты:</h3>
                <ul>
                    <?php foreach ($recipe['ingredients'] as $ingredient): ?>
                        <li><?= $ingredient ?></li>
                    <?php endforeach; ?>
                </ul>

                <h3>Инструкция:</h3>
                <p><?= $recipe['instructions'] ?></p>

                <div style="display: flex; gap: 20px; margin-top: 20px;">
                    <span>⏱ <?= $recipe['time'] ?></span>
                    <span>📊 <?= $recipe['difficulty'] ?></span>
                </div>
            </div>
        </div>
    </main>
</body>

</html>