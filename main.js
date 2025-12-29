document.addEventListener("DOMContentLoaded", () => {
    console.log("JS cargado correctamente ✅");

    /*Animación de entrada del hero*/
    const hero = document.querySelector(".hero");
    if (hero) {
        hero.style.opacity = 0;
        hero.style.transform = "translateY(30px)";
        setTimeout(() => {
            hero.style.transition = "all 0.8s ease";
            hero.style.opacity = 1;
            hero.style.transform = "translateY(0)";
        }, 200);
    }

    /*Hover animado en productos*/
    const productos = document.querySelectorAll(".producto");
    productos.forEach(producto => {
        producto.addEventListener("mouseenter", () => {
            producto.style.transform = "scale(1.05)";
            producto.style.boxShadow = "0 10px 25px rgba(0,0,0,0.2)";
        });

        producto.addEventListener("mouseleave", () => {
            producto.style.transform = "scale(1)";
            producto.style.boxShadow = "none";
        });
    });

    /*Botón modo oscuro*/
    const botonDark = document.createElement("button");
    botonDark.textContent = "🌙 Modo oscuro";
    botonDark.style.position = "fixed";
    botonDark.style.bottom = "20px";
    botonDark.style.right = "20px";
    botonDark.style.padding = "10px 15px";
    botonDark.style.border = "none";
    botonDark.style.borderRadius = "5px";
    botonDark.style.cursor = "pointer";
    botonDark.style.zIndex = "1000";

    document.body.appendChild(botonDark);

    botonDark.addEventListener("click", () => {
        document.body.classList.toggle("dark-mode");

        // Cambia el texto del botón según el modo
        botonDark.textContent = document.body.classList.contains("dark-mode")
            ? "☀️ Modo claro"
            : "🌙 Modo oscuro";
    });
});
