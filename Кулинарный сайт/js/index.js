document.addEventListener("DOMContentLoaded", function () {
  
  loadLikes();
  setupLikeButtons();
  
  // анимация текста
  function initWaveText() {
    const waveTexts = document.querySelectorAll(".logo");
    waveTexts.forEach((waveText) => {
      const letters = waveText.textContent.split("");
      waveText.innerHTML = "";
      letters.forEach((letter, index) => {
        const span = document.createElement("span");
        span.textContent = letter;
        span.style.animationDelay = `${index * 0.1}s`;
        waveText.appendChild(span);
      });
    });
  }

  initWaveText();

  // Style Bg
  window.addEventListener("scroll", function () {
    let scrollPosition =
      window.pageYOffset || document.documentElement.scrollTop;

    if (scrollPosition > 10) {
      document.body.style.backgroundColor = "#1a1026";
    } else {
      document.body.style.backgroundColor = "#2a1a40";
    }
  });

  // Search
  const searchInput = document.getElementById("searchInput");
  const btnSearch = document.getElementById("btnSearch");
  const cards = document.querySelectorAll(".card");

  // Показываем поле поиска при клике на кнопку
  btnSearch.addEventListener("click", function () {
    searchInput.style.display = "block";
    searchInput.focus();
  });

  // Функция поиска
  function performSearch() {
    const searchTerm = searchInput.value.trim().toLowerCase();
    console.log("Поиск:", searchTerm); // Для отладки

    // Показываем все карточки сначала
    cards.forEach((card) => {
      card.style.display = "block";
    });

    if (searchTerm === "") {
      removeNoResultsMessage();
      return;
    }

    let hasResults = false;

    cards.forEach((card) => {
      const cardText = card.dataset.search;

      if (cardText && cardText.includes(searchTerm)) {
        card.style.display = "block";
        hasResults = true;
      } else {
        card.style.display = "none";
      }
    });

    if (!hasResults) {
      showNoResultsMessage(searchTerm);
    } else {
      removeNoResultsMessage();
    }
  }

  function showNoResultsMessage(searchTerm) {
    removeNoResultsMessage();

    const message = document.createElement("div");
    message.className = "no-results-message";
    message.innerHTML = `По запросу "<strong>${searchTerm}</strong>" ничего не найдено`;
    message.style.cssText = `
      grid-column: 1 / -1;
      text-align: center;
      padding: 40px 20px;
      color: rgba(255, 255, 255, 0.7);
      font-size: 18px;
    `;

    document.querySelector(".menu-container").appendChild(message);
  }

  function removeNoResultsMessage() {
    const existingMessage = document.querySelector(".no-results-message");
    if (existingMessage) {
      existingMessage.remove();
    }
  }

  // Обработчики событий для поиска
  btnSearch.addEventListener("click", performSearch);

  searchInput.addEventListener("keypress", function (e) {
    if (e.key === "Enter") {
      performSearch();
    }
  });

  searchInput.addEventListener("input", performSearch);

  // ФИЛЬТРАЦИЯ ПО КАТЕГОРИЯМ
  const categoryPills = document.querySelectorAll(".pill");

  categoryPills.forEach((pill) => {
    pill.addEventListener("click", function () {
      categoryPills.forEach((p) => p.classList.remove("active"));
      this.classList.add("active");

      const category = this.querySelector(".label").textContent.toLowerCase();
      filterByCategory(category);
    });
  });

  function filterByCategory(category) {
    const categoryMap = {
      завтрак: "breakfast",
      обед: "lunch",
      ужин: "dinner",
      зож: "fitness",
      десерты: "desserts",
    };

    const categoryEng = categoryMap[category];
    let hasResults = false;

    cards.forEach((card) => {
      if (card.dataset.category === categoryEng) {
        card.style.display = "block";
        hasResults = true;
      } else {
        card.style.display = "none";
      }
    });

    if (!hasResults) {
      showNoResultsMessage(category);
    } else {
      removeNoResultsMessage();
    }
  }
  
});



// LIKES
function setupLikeButtons() {
  const likeBtns = document.querySelectorAll(".likeBtn");

  likeBtns.forEach((btn) => {
    btn.addEventListener("click", function () {
      const cardId = btn.dataset.id;
      const isLiked = btn.dataset.liked === "true";

      const newLikedState = !isLiked;
      btn.dataset.liked = newLikedState;
      btn.textContent = newLikedState ? "🩵" : "🩷";
    
      saveLike(cardId, newLikedState);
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
      console.error("Ошибка :", error);
    });
}

function loadLikes() {
  const likes = JSON.parse(localStorage.getItem('recipeLikes')) || {};
  const likeBtns = document.querySelectorAll('.likeBtn');
  
  likeBtns.forEach(btn => {
    const cardId = btn.dataset.id;
    if (likes[cardId]) {
      btn.dataset.liked = 'true';
      btn.textContent = "🩵";
    }
  });
  
};