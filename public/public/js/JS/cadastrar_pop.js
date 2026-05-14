document.addEventListener("DOMContentLoaded", () => {
    // Referências do DOM
    const sidebar = document.getElementById("sidebar");
    const toggleSidebarBtn = document.getElementById("toggleSidebarBtn");
    const sidebarArrow = document.getElementById("sidebarArrow");
    const userProfileBtn = document.getElementById("userProfileBtn");
    const dropdownMenu = document.getElementById("dropdownMenu");
    const dropdownIcon = document.querySelector(".dropdown-icon");

    // Sidebar Toggle
    if (toggleSidebarBtn && sidebar) {
        toggleSidebarBtn.addEventListener("click", () => {
            sidebar.classList.toggle("collapsed");
            if (sidebarArrow) {
                sidebarArrow.classList.toggle("fa-chevron-left");
                sidebarArrow.classList.toggle("fa-chevron-right");
            }
        });
    }

    // Menu de Usuário
    if (userProfileBtn && dropdownMenu) {
        userProfileBtn.addEventListener("click", (e) => {
            e.stopPropagation();
            dropdownMenu.classList.toggle("show");
            if (dropdownIcon) {
                dropdownIcon.style.transform = dropdownMenu.classList.contains("show") ? "rotate(180deg)" : "rotate(0)";
            }
        });

        document.addEventListener("click", (e) => {
            if (!userProfileBtn.contains(e.target) && dropdownMenu.classList.contains("show")) {
                dropdownMenu.classList.remove("show");
                if (dropdownIcon) dropdownIcon.style.transform = "rotate(0)";
            }
        });
    }
});