import "./bootstrap";
// Добавьте в конец файла или в отдельный script.js
document.addEventListener("DOMContentLoaded", function () {
    // Плавное появление контента
    const posts = document.querySelectorAll(".posts");

    // Intersection Observer для lazy loading анимаций
    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = "1";
                    entry.target.style.transform = "translateY(0)";
                }
            });
        },
        { threshold: 0.1 },
    );

    posts.forEach((post) => observer.observe(post));

    // Эффект при наведении на кнопку
    const createBtn = document.querySelector(".create-post");
    if (createBtn) {
        createBtn.addEventListener("mouseenter", function () {
            this.style.transform = "translateY(-3px) scale(1.05)";
        });

        createBtn.addEventListener("mouseleave", function () {
            this.style.transform = "translateY(0) scale(1)";
        });
    }
});
