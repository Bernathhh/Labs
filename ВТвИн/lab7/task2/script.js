// Ждём загрузки документа
document.addEventListener("DOMContentLoaded", function () {
    // Находим кнопку мобильного меню и список навигации
    const burger = document.querySelector(".burger");
    const nav = document.querySelector(".nav");

    // Назначаем обработчик клика и переключаем класс open
    burger.onclick = function () {
        nav.classList.toggle("open");
    };
});
