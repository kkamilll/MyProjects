function initLayout() {
    // 1. Dynamic Header Injection
    const header = document.getElementById("naglowek");
    if (header) {
        header.innerHTML = `
            <div class="header-container">
                <a href="index.html" class="header-logo-link">
                    <img src="logo_skra.png" alt="PGE Skra Bełchatów" class="header-logo">
                </a>
                <div class="header-titles">
                    <h1>KPS SKRA BEŁCHATÓW</h1>
                    <p class="subtitle">Oficjalny Serwis Kibica</p>
                </div>
            </div>
        `;
    }

    // 2. Dynamic Sidebar Menu Injection
    const sidebar = document.getElementById("lewo");
    if (sidebar) {
        // Determine active page
        const currentPath = window.location.pathname;
        const pageName = currentPath.substring(currentPath.lastIndexOf("/") + 1).toLowerCase() || "index.html";

        const menuItems = [
            { name: "O klubie", file: "index.html" },
            { name: "Aktualności", file: "news.html" },
            { name: "Zespół", file: "kadra.html" },
            { name: "Wyniki", file: "wyniki.html" },
            { name: "Tabela", file: "tabela.html" },
            { name: "SKRA TV", file: "skroty.html" },
            { name: "Kontakt", file: "kontakt.html" }
        ];

        let menuHtml = `
            <div class="menu-title">MENU</div>
            <ul class="nav-menu">
        `;

        menuItems.forEach(item => {
            // Check if active
            const isActive = pageName === item.file ||
                (pageName === "" && item.file === "index.html") ||
                (item.file === "news.html" && pageName.startsWith("news"));

            menuHtml += `
                <li class="nav-item">
                    <a href="${item.file}" class="nav-link ${isActive ? 'active' : ''}">${item.name}</a>
                </li>
            `;
        });

        menuHtml += `
            </ul>
            <div class="sidebar-socials">
                <p class="socials-title">Social Media</p>
                <div class="social-icons">
                    <a href="https://pl-pl.facebook.com/pge.skra.belchatow/" target="_blank" rel="noopener noreferrer" class="social-icon fb" title="Dołącz do nas na Facebooku">
                        <svg viewBox="0 0 24 24" width="24" height="24">
                            <path fill="currentColor" d="M22 12c0-5.52-4.48-10-10-10S2 6.48 2 12c0 4.84 3.44 8.87 8 9.8V15H8v-3h2V9.5C10 7.57 11.57 6 13.5 6H16v3h-2c-.55 0-1 .45-1 1v2h3v3h-3v6.95c4.56-.93 8-4.96 8-9.75z"/>
                        </svg>
                    </a>
                    <a href="https://www.youtube.com/channel/UCbBDym7oh0j7vzFTXnf3GGg" target="_blank" rel="noopener noreferrer" class="social-icon yt" title="Sprawdź nasz kanał na YouTube">
                        <svg viewBox="0 0 24 24" width="24" height="24">
                            <path fill="currentColor" d="M23.498 6.163a3.003 3.003 0 0 0-2.11-2.11C19.517 3.545 12 3.545 12 3.545s-7.517 0-9.388.508a3.003 3.003 0 0 0-2.11 2.11C0 8.033 0 12 0 12s0 3.967.502 5.837a3.003 3.003 0 0 0 2.11 2.11c1.871.508 9.388.508 9.388.508s7.517 0 9.388-.508a3.002 3.002 0 0 0 2.11-2.11C24 15.967 24 12 24 12s0-3.967-.502-5.837zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                        </svg>
                    </a>
                </div>
            </div>
        `;

        sidebar.innerHTML = menuHtml;
    }

    // 3. Dynamic Footer Injection
    const footer = document.getElementById("stopka");
    if (footer) {
        footer.innerHTML = `
            <div class="footer-content">
                <p>&copy; ${new Date().getFullYear()} Kamil. Wszystkie prawa zastrzeżone.</p>
                <p class="footer-disclaimer">Strona stworzona przez kibica dla kibiców KPS Skra Bełchatów S.A.</p>
            </div>
        `;
    }
}

// Robust execution trigger for DOM layout injection
if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", initLayout);
} else {
    initLayout();
}
