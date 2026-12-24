// Ждём полной загрузки страницы
document.addEventListener("DOMContentLoaded", function () {
    // Находим кнопку мобильного меню и список навигации
    var navToggle = document.querySelector(".nav-toggle");
    var menu = document.getElementById("menu");

    // Переключаем класс active, чтобы открыть или скрыть список меню
    navToggle.addEventListener("click", function () {
        menu.classList.toggle("active");
    });

    // Назначаем обработчик клика на кнопки "read..."
    var readButtons = document.querySelectorAll(".read-btn");
    readButtons.forEach(function (btn) {
        btn.addEventListener("click", function () {
            // Находим скрытый абзац внутри текущей карточки статьи
            var more = btn.closest(".post-content").querySelector(".post-more");
            var isOpen = window.getComputedStyle(more).display !== "none";
            // Показываем или скрываем абзац и меняем текст кнопки
            more.style.display = isOpen ? "none" : "block";
            btn.textContent = isOpen ? "read..." : "hide";
        });
    });
});
