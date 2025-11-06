// main.js — Interactividad y mejoras visuales de EduQuality

document.addEventListener("DOMContentLoaded", () => {
    console.log("✅ EduQuality main.js cargado correctamente");

    // 🌈 Animación de entrada suave para las tarjetas
    const cards = document.querySelectorAll(".card");
    cards.forEach((card, index) => {
        card.style.opacity = 0;
        card.style.transform = "translateY(40px)";
        setTimeout(() => {
            card.style.transition = "all 0.6s ease-out";
            card.style.opacity = 1;
            card.style.transform = "translateY(0)";
        }, index * 150);
    });

    // 💬 Mensaje de bienvenida (si el usuario está en dashboard)
    const nombreUsuario = document.querySelector(".user-name");
    if (nombreUsuario) {
        Swal.fire({
            title: `¡Bienvenido, ${nombreUsuario.textContent}! 👋`,
            text: "Explora los módulos de Calidad de Software",
            icon: "success",
            confirmButtonColor: "#8e2de2"
        });
    }

    // 📊 Gráfico de ejemplo en la vista de Normas
    const chartCanvas = document.getElementById("normasChart");
    if (chartCanvas && typeof Chart !== "undefined") {
        new Chart(chartCanvas, {
            type: "bar",
            data: {
                labels: ["ISO 25010", "ISO 9001", "IEEE 730", "CMMI", "CERT Secure Coding"],
                datasets: [{
                    label: "Nivel de Uso (%)",
                    data: [90, 85, 70, 80, 60],
                    backgroundColor: [
                        "#8e2de2",
                        "#4a00e0",
                        "#ff0099",
                        "#ff6f61",
                        "#28a745"
                    ],
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false },
                    title: {
                        display: true,
                        text: "Popularidad de las Normas de Calidad de Software",
                        color: "#333",
                        font: { size: 18, weight: "bold" }
                    }
                },
                scales: {
                    y: { beginAtZero: true, ticks: { color: "#444" } },
                    x: { ticks: { color: "#444" } }
                }
            }
        });
    }

    // ⚠️ Confirmación elegante al cerrar sesión
    const logoutBtn = document.querySelector(".logout-btn");
    if (logoutBtn) {
        logoutBtn.addEventListener("click", (e) => {
            e.preventDefault();
            Swal.fire({
                title: "¿Deseas cerrar sesión?",
                text: "Tu sesión actual se cerrará.",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Sí, salir",
                cancelButtonText: "Cancelar",
                confirmButtonColor: "#e74c3c",
                cancelButtonColor: "#6c757d"
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = logoutBtn.href;
                }
            });
        });
    }
});
