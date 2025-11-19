<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Избранные рецепты</title>
    <link rel="stylesheet" href="styles/index.css">
    <style>
        .favorites-container {
            max-width: 1200px;
            margin: 100px auto 50px;
            padding: 0 20px;
        }

        .favorites-title {
            font-size: 2.5em;
            color: white;
            text-align: center;
            margin-bottom: 40px;
        }

        .empty-favorites {
            text-align: center;
            color: rgba(255, 255, 255, 0.7);
            font-size: 1.2em;
            padding: 60px 20px;
        }

        .back-button {
            display: inline-block;
            padding: 10px 20px;
            background: var(--accent-grad);
            color: white;
            text-decoration: none;
            border-radius: 25px;
            margin-bottom: 30px;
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
                <a href="favorites.php">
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
        <div class="favorites-container">
            <a href="index.php" class="back-button">← Назад к рецептам</a>
            <h1 class="favorites-title">Ваши избранные рецепты</h1>

            <div class="menu-container" id="favoritesContainer">
                <!-- Избранные рецепты будут загружены через JavaScript -->
            </div>
        </div>
    </main>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            loadFavoriteRecipes();
            setupLikeButtons();
        });

        function loadFavoriteRecipes() {
            const favoritesContainer = document.getElementById('favoritesContainer');
            const likes = JSON.parse(localStorage.getItem('recipeLikes')) || {};

            // Получаем ID избранных рецептов
            const favoriteIds = Object.keys(likes).filter(id => likes[id] === true);

            if (favoriteIds.length === 0) {
                favoritesContainer.innerHTML = `
                    <div class="empty-favorites">
                        <p>У вас пока нет избранных рецептов</p>
                        <p>Добавляйте рецепты в избранное, нажимая на сердечко ❤️</p>
                    </div>
                `;
                return;
            }

            // Загружаем данные рецептов
            fetch('cards-data.php')
                .then(response => response.text())
                .then(html => {
                    // Создаем временный элемент для парсинга HTML
                    const tempDiv = document.createElement('div');
                    tempDiv.innerHTML = html;

                    // Находим все карточки
                    const allCards = tempDiv.querySelectorAll('.card');
                    let favoritesHTML = '';

                    // Фильтруем только избранные карточки
                    favoriteIds.forEach(id => {
                        const card = Array.from(allCards).find(card => {
                            const likeBtn = card.querySelector('.likeBtn');
                            return likeBtn && likeBtn.dataset.id === id;
                        });

                        if (card) {
                            // Клонируем карточку и обновляем состояние лайка
                            const clonedCard = card.cloneNode(true);
                            const likeBtn = clonedCard.querySelector('.likeBtn');
                            if (likeBtn) {
                                likeBtn.dataset.liked = 'true';
                                likeBtn.textContent = '🩵';
                            }
                            favoritesHTML += clonedCard.outerHTML;
                        }
                    });

                    favoritesContainer.innerHTML = favoritesHTML;
                    setupLikeButtons(); // Настраиваем обработчики для новых кнопок
                })
                .catch(error => {
                    console.error('Ошибка загрузки рецептов:', error);
                    favoritesContainer.innerHTML = `
                        <div class="empty-favorites">
                            <p>Произошла ошибка при загрузке избранных рецептов</p>
                        </div>
                    `;
                });
        }

        function setupLikeButtons() {
            const likeBtns = document.querySelectorAll(".likeBtn");

            likeBtns.forEach((btn) => {
                btn.addEventListener("click", function () {
                    const cardId = btn.dataset.id;
                    const isLiked = btn.dataset.liked === "true";
                    const newLikedState = !isLiked;

                    // Обновляем кнопку
                    btn.dataset.liked = newLikedState;
                    btn.textContent = newLikedState ? "🩵" : "🩷";

                    // Сохраняем в localStorage
                    saveLike(cardId, newLikedState);

                    // Если на странице избранного - удаляем карточку при снятии лайка
                    if (window.location.pathname.includes('favorites.php') && !newLikedState) {
                        btn.closest('.card').style.display = 'none';

                        // Проверяем, остались ли еще избранные рецепты
                        const visibleCards = document.querySelectorAll('.card[style=""]');
                        if (visibleCards.length === 0) {
                            document.getElementById('favoritesContainer').innerHTML = `
                                <div class="empty-favorites">
                                    <p>У вас пока нет избранных рецептов</p>
                                    <p>Добавляйте рецепты в избранное, нажимая на сердечко ❤️</p>
                                </div>
                            `;
                        }
                    }
                });
            });
        }

        function saveLike(cardId, isLiked) {
            // Сохраняем локально
            const likes = JSON.parse(localStorage.getItem("recipeLikes")) || {};
            if (isLiked) {
                likes[cardId] = true;
            } else {
                delete likes[cardId];
            }
            localStorage.setItem("recipeLikes", JSON.stringify(likes));

            // Отправляем на сервер
            fetch("save_like.php", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                },
                body: JSON.stringify({
                    recipeId: cardId,
                    liked: isLiked,
                }),
            })
                .then((response) => response.json())
                .then((data) => {
                    console.log("Лайк сохранен", data);
                })
                .catch((error) => {
                    console.error("Ошибка:", error);
                });
        }
    </script>
</body>

</html>