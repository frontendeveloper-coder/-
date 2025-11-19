<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <link rel="stylesheet" href="styles/index.css">
</head>

<body>

    <header>

        <div class="header-logo">
            <p class="logo">
                Время готовить !
            </p>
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

        <div class="wrap">
            <div class="category-bar" role="navigation" aria-label="Категории рецептов">
                <div class="container-inner">
                    <div class="pills" role="list">
                        <button class="pill" role="listitem" aria-current="true" title="Завтрак">
                            <span class="emoji" aria-hidden="true">🥞</span>
                            <span class="label">Завтрак</span>
                        </button>

                        <button class="pill" role="listitem" title="Обед">
                            <span class="emoji" aria-hidden="true">🍲</span>
                            <span class="label">Обед</span>
                        </button>

                        <button class="pill" role="listitem" title="Ужин">
                            <span class="emoji" aria-hidden="true">🍝</span>
                            <span class="label">Ужин</span>
                        </button>

                        <button class="pill" role="listitem" title="Зож">
                            <span class="emoji" aria-hidden="true">🥦</span>
                            <span class="label">Зож</span>
                        </button>

                        <button class="pill" role="listitem" title="Десерты">
                            <span class="emoji" aria-hidden="true">🍰</span>
                            <span class="label">Десерты</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="search-container">
            <div class="search-expandable" id="searchExpandable">
                <div class="search-content">
                    <input type="text" class="search-input" id="searchInput" placeholder="Искать рецепт">
                    <button class="btn-search" id="btnSearch">Поиск</button>
                </div>
            </div>
        </div>

        <?php include 'cards-data.php'; ?>

    </main>

    <script src="/js/index.js"></script>
</body>

</html>