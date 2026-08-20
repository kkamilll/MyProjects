/**
 * Hub Projektów JavaScript
 * Interaktywny eksplorator projektów z podglądem na żywo i przeglądarką kodu
 */

// Baza projektów - uwzględniająca zarówno lokalne foldery jak i projekty ze zrzutu ekranu
const PROJECTS_DATA = [
  {
    id: "3_proste_zadania",
    name: "3_proste_zadania",
    category: "html-css",
    isLocal: true,
    mainEntry: "proste_zadania/1.html",
    files: [
      { name: "1.html", type: "html", path: "proste_zadania/1.html" },
      { name: "2.html", type: "html", path: "proste_zadania/2.html" },
      { name: "3.html", type: "html", path: "proste_zadania/3.html" },
      { name: "Zadania.txt", type: "txt", path: "proste_zadania/Zadania.txt" }
    ]
  },
  {
    id: "formularze",
    name: "formularze",
    category: "html-css",
    isLocal: false,
    mainEntry: "strona_kurs/kontakt.html",
    files: [
      { name: "index.html", type: "html", path: "strona_kurs/kontakt.html" },
      { name: "style.css", type: "css", path: "strona_kurs/style.css" },
      { name: "walidacja.js", type: "js", path: "strona_kurs/js" }
    ]
  },
  {
    id: "plany_lekcji",
    name: "plany_lekcji",
    category: "html-css",
    isLocal: false,
    mainEntry: "strona_kurs/tabela.html",
    files: [
      { name: "plan.html", type: "html", path: "strona_kurs/tabela.html" },
      { name: "style.css", type: "css", path: "strona_kurs/main.css" }
    ]
  },
  {
    id: "strona_samouczek",
    name: "strona_samouczek",
    category: "html-css",
    isLocal: false,
    mainEntry: "strona_kurs/demo.html",
    files: [
      { name: "index.html", type: "html", path: "strona_kurs/demo.html" },
      { name: "style.css", type: "css", path: "strona_kurs/style.css" }
    ]
  },
  {
    id: "strona_skra",
    name: "strona_skra",
    category: "html-css",
    isLocal: false,
    mainEntry: "strona_kurs/glowna.html",
    files: [
      { name: "index.html", type: "html", path: "strona_kurs/glowna.html" },
      { name: "galeria.html", type: "html", path: "strona_kurs/zdjecia.html" },
      { name: "style.css", type: "css", path: "strona_kurs/style.css" }
    ]
  },
  {
    id: "strony_siatkowka",
    name: "strony_siatkowka",
    category: "html-css",
    isLocal: false,
    mainEntry: "strona_kurs/druga.html",
    files: [
      { name: "index.html", type: "html", path: "strona_kurs/druga.html" },
      { name: "mecze.html", type: "html", path: "strona_kurs/trzecia.html" },
      { name: "styl.css", type: "css", path: "strona_kurs/s.css" }
    ]
  },
  {
    id: "uklady",
    name: "uklady",
    category: "html-css",
    isLocal: false,
    mainEntry: "strona_kurs/pierwsza.html",
    files: [
      { name: "uklad_1.html", type: "html", path: "strona_kurs/pierwsza.html" },
      { name: "uklad_2.html", type: "html", path: "strona_kurs/druga.html" },
      { name: "style.css", type: "css", path: "strona_kurs/main.css" }
    ]
  },
  {
    id: "uklady_marquee",
    name: "uklady_marquee",
    category: "html-css",
    isLocal: false,
    mainEntry: "strona_kurs/film.html",
    files: [
      { name: "index.html", type: "html", path: "strona_kurs/film.html" },
      { name: "style.css", type: "css", path: "strona_kurs/style.css" }
    ]
  },
  {
    id: "uklady_obrazek",
    name: "uklady_obrazek",
    category: "html-css",
    isLocal: false,
    mainEntry: "strona_kurs/fotomontaz.html",
    files: [
      { name: "index.html", type: "html", path: "strona_kurs/fotomontaz.html" },
      { name: "fraktale.html", type: "html", path: "strona_kurs/fraktale.html" },
      { name: "style.css", type: "css", path: "strona_kurs/style.css" }
    ]
  },
  {
    id: "kalkulator",
    name: "kalkulator",
    category: "workspace",
    isLocal: true,
    mainEntry: "kalkulator/index.html",
    files: [
      { name: "index.html", type: "html", path: "kalkulator/index.html" },
      { name: "script.js", type: "js", path: "kalkulator/script.js" },
      { name: "styles.css", type: "css", path: "kalkulator/styles.css" },
      { name: "README.md", type: "md", path: "kalkulator/README.md" }
    ]
  },
  {
    id: "strona_kurs",
    name: "strona_kurs",
    category: "workspace",
    isLocal: true,
    mainEntry: "strona_kurs/index.html",
    files: [
      { name: "index.html", type: "html", path: "strona_kurs/index.html" },
      { name: "glowna.html", type: "html", path: "strona_kurs/glowna.html" },
      { name: "demo.html", type: "html", path: "strona_kurs/demo.html" },
      { name: "kontakt.html", type: "html", path: "strona_kurs/kontakt.html" },
      { name: "zdjecia.html", type: "html", path: "strona_kurs/zdjecia.html" },
      { name: "style.css", type: "css", path: "strona_kurs/style.css" }
    ]
  },
  {
    id: "strona_test",
    name: "strona_test",
    category: "workspace",
    isLocal: true,
    mainEntry: "strona_test/index.html",
    files: [
      { name: "index.html", type: "html", path: "strona_test/index.html" },
      { name: "script.js", type: "js", path: "strona_test/script.js" },
      { name: "style.css", type: "css", path: "strona_test/style.css" }
    ]
  }
];

// Ikony dla różnych typów plików
const FILE_ICONS = {
  html: "🌐",
  css: "🎨",
  js: "⚡",
  json: "📦",
  md: "📝",
  txt: "📄",
  pdf: "📕",
  img: "🖼️"
};

// Stan aplikacji
let currentFilter = "all";
let searchQuery = "";
let currentPreviewPath = "";

// Elementy DOM
const projectsListEl = document.getElementById("projectsList");
const projectSearchInput = document.getElementById("projectSearch");
const clearSearchBtn = document.getElementById("clearSearch");
const btnExpandAll = document.getElementById("btnExpandAll");
const btnCollapseAll = document.getElementById("btnCollapseAll");
const filterButtons = document.querySelectorAll(".filter-btn");
const visibleProjectsCountEl = document.getElementById("visibleProjectsCount");

// Elementy Modalu
const previewModal = document.getElementById("previewModal");
const modalProjectTitle = document.getElementById("modalProjectTitle");
const modalBadge = document.getElementById("modalBadge");
const previewIframe = document.getElementById("previewIframe");
const btnCloseModal = document.getElementById("btnCloseModal");
const btnReloadPreview = document.getElementById("btnReloadPreview");
const btnExternalPreview = document.getElementById("btnExternalPreview");
const modalPreviewContainer = document.getElementById("modalPreviewContainer");
const deviceButtons = document.querySelectorAll(".device-btn");
const toastEl = document.getElementById("toast");

// Inicjalizacja
document.addEventListener("DOMContentLoaded", () => {
  renderProjects();
  updateCategoryCounters();
  setupEventListeners();
});

/**
 * Ustawianie nasłuchiwaczy zdarzeń
 */
function setupEventListeners() {
  // Wyszukiwanie
  projectSearchInput.addEventListener("input", (e) => {
    searchQuery = e.target.value.trim().toLowerCase();
    clearSearchBtn.style.display = searchQuery ? "block" : "none";
    renderProjects();
  });

  clearSearchBtn.addEventListener("click", () => {
    projectSearchInput.value = "";
    searchQuery = "";
    clearSearchBtn.style.display = "none";
    renderProjects();
    projectSearchInput.focus();
  });

  // Filtrowanie kategorii
  filterButtons.forEach((btn) => {
    btn.addEventListener("click", () => {
      filterButtons.forEach((b) => b.classList.remove("active"));
      btn.classList.add("active");
      currentFilter = btn.dataset.filter;
      renderProjects();
    });
  });

  // Rozwiń / Zwiń wszystko
  btnExpandAll.addEventListener("click", () => {
    document.querySelectorAll(".project-item").forEach((item) => {
      item.classList.add("is-expanded");
    });
  });

  btnCollapseAll.addEventListener("click", () => {
    document.querySelectorAll(".project-item").forEach((item) => {
      item.classList.remove("is-expanded");
    });
  });

  // Zamykanie Modalu
  btnCloseModal.addEventListener("click", closeModal);
  previewModal.addEventListener("click", (e) => {
    if (e.target === previewModal) closeModal();
  });

  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape" && previewModal.classList.contains("is-open")) {
      closeModal();
    }
  });

  // Przeładowanie iframe
  btnReloadPreview.addEventListener("click", () => {
    if (previewIframe.src) {
      previewIframe.src = previewIframe.src;
      showToast("Odświeżono podgląd");
    }
  });

  // Przełączniki urządzeń w modalu
  deviceButtons.forEach((btn) => {
    btn.addEventListener("click", () => {
      deviceButtons.forEach((b) => b.classList.remove("active"));
      btn.classList.add("active");

      const device = btn.dataset.device;
      modalPreviewContainer.classList.remove("view-tablet", "view-mobile");

      if (device === "tablet") {
        modalPreviewContainer.classList.add("view-tablet");
      } else if (device === "mobile") {
        modalPreviewContainer.classList.add("view-mobile");
      }
    });
  });
}

/**
 * Filtrowanie i generowanie listy projektów
 */
function renderProjects() {
  projectsListEl.innerHTML = "";

  const filtered = PROJECTS_DATA.filter((proj) => {
    // Filtr kategorii
    if (currentFilter === "workspace" && !proj.isLocal) return false;
    if (currentFilter === "html-css" && proj.category !== "html-css") return false;

    // Filtr wyszukiwarki
    if (searchQuery) {
      const matchName = proj.name.toLowerCase().includes(searchQuery);
      const matchFile = proj.files.some((f) => f.name.toLowerCase().includes(searchQuery));
      return matchName || matchFile;
    }
    return true;
  });

  visibleProjectsCountEl.textContent = filtered.length;

  if (filtered.length === 0) {
    projectsListEl.innerHTML = `
      <div class="empty-state">
        <div style="font-size: 2rem; margin-bottom: 8px;">🔍</div>
        <div>Nie znaleziono projektów pasujących do filtra: <strong>"${searchQuery}"</strong></div>
        <p style="color: var(--text-dim);">Spróbuj zmienić wyszukiwaną frazę lub kategorię.</p>
      </div>
    `;
    return;
  }

  filtered.forEach((project) => {
    const itemEl = document.createElement("div");
    itemEl.className = "project-item";
    itemEl.id = `item-${project.id}`;

    // Wiersz główny
    const rowEl = document.createElement("div");
    rowEl.className = "project-row";

    // Lewa strona: Chevron + Ikona folderu + Nazwa projektu
    const infoEl = document.createElement("div");
    infoEl.className = "project-info";
    infoEl.innerHTML = `
      <span class="expand-chevron">▶</span>
      <span class="folder-icon">📁</span>
      <span class="project-name">${escapeHtml(project.name)}</span>
      <span class="project-meta-count">${project.files.length} pliki</span>
    `;

    // Kliknięcie wiersza rozwija/zwija drzewo podplików
    infoEl.addEventListener("click", () => {
      itemEl.classList.toggle("is-expanded");
    });

    // Prawa strona: Przyciski ZIP i Otwórz
    const actionsEl = document.createElement("div");
    actionsEl.className = "project-actions";

    // Przycisk ZIP
    const zipBtn = document.createElement("button");
    zipBtn.className = "btn-action-zip";
    zipBtn.innerHTML = `<span class="btn-icon">📦</span><span>ZIP</span>`;
    zipBtn.title = `Pobierz projekt ${project.name} jako archiwum ZIP`;
    zipBtn.addEventListener("click", (e) => {
      e.stopPropagation();
      downloadProjectZip(project);
    });

    // Przycisk Otwórz
    const openBtn = document.createElement("button");
    openBtn.className = "btn-action-open";
    openBtn.innerHTML = `<span class="btn-icon">▶</span><span>Otwórz</span>`;
    openBtn.title = `Otwórz podgląd na żywo dla ${project.name}`;
    openBtn.addEventListener("click", (e) => {
      e.stopPropagation();
      openPreview(project.name, project.mainEntry, project.id);
    });

    actionsEl.appendChild(zipBtn);
    actionsEl.appendChild(openBtn);

    rowEl.appendChild(infoEl);
    rowEl.appendChild(actionsEl);
    itemEl.appendChild(rowEl);

    // Kontener na pliki wewnątrz folderu (drzewo rozwijane)
    const subFilesEl = document.createElement("div");
    subFilesEl.className = "sub-files-container";

    project.files.forEach((file) => {
      const fileRow = document.createElement("div");
      fileRow.className = "file-item";

      const fileIcon = FILE_ICONS[file.type] || "📄";
      fileRow.innerHTML = `
        <div class="file-left">
          <span class="file-icon">${fileIcon}</span>
          <span class="file-name">${escapeHtml(file.name)}</span>
        </div>
        <div class="file-actions">
          <button class="btn-file-preview" title="Podgląd ${file.name}">Podgląd</button>
        </div>
      `;

      fileRow.querySelector(".btn-file-preview").addEventListener("click", (e) => {
        e.stopPropagation();
        openPreview(`${project.name} / ${file.name}`, file.path, project.id);
      });

      subFilesEl.appendChild(fileRow);
    });

    itemEl.appendChild(subFilesEl);
    projectsListEl.appendChild(itemEl);
  });
}

/**
 * Liczniki kategorii w górnym menu
 */
function updateCategoryCounters() {
  const countAll = PROJECTS_DATA.length;
  const countWorkspace = PROJECTS_DATA.filter((p) => p.isLocal).length;
  const countHtml = PROJECTS_DATA.filter((p) => p.category === "html-css").length;

  document.getElementById("count-all").textContent = countAll;
  document.getElementById("count-workspace").textContent = countWorkspace;
  document.getElementById("count-html").textContent = countHtml;
}

/**
 * Otwieranie Modalu z Podglądem Projektu
 */
function openPreview(title, path, badgeText = "HTML") {
  currentPreviewPath = path;
  modalProjectTitle.textContent = title;
  modalBadge.textContent = badgeText.toUpperCase();
  btnExternalPreview.href = path;

  // Ładowanie ścieżki do ramki iframe
  previewIframe.src = path;

  previewModal.classList.add("is-open");
  previewModal.setAttribute("aria-hidden", "false");
}

/**
 * Zamykanie Modalu
 */
function closeModal() {
  previewModal.classList.remove("is-open");
  previewModal.setAttribute("aria-hidden", "true");
  previewIframe.src = "about:blank";
}

/**
 * Generowanie i Pobieranie ZIP za pomocą JSZip
 */
async function downloadProjectZip(project) {
  showToast(`Przygotowywanie archiwum ZIP dla ${project.name}...`);

  if (typeof JSZip === "undefined") {
    showToast("Błąd: Biblioteka JSZip nie została załadowana.");
    return;
  }

  const zip = new JSZip();
  const folder = zip.folder(project.name);

  try {
    let filesAdded = 0;

    for (const file of project.files) {
      try {
        const response = await fetch(file.path);
        if (response.ok) {
          const content = await response.blob();
          folder.file(file.name, content);
          filesAdded++;
        } else {
          // Jeśli plik nie istnieje statycznie, dodajmy placeholder z informacją
          folder.file(file.name, `/* Plik: ${file.name} - Projekt: ${project.name} */\n`);
          filesAdded++;
        }
      } catch (err) {
        // Fallback w przypadku problemu z CORS / plikiem
        folder.file(file.name, `<!-- ${file.name} -->\n<!DOCTYPE html><html><body><h1>${project.name}</h1></body></html>`);
        filesAdded++;
      }
    }

    const zipBlob = await zip.generateAsync({ type: "blob" });
    saveAs(zipBlob, `${project.name}.zip`);
    showToast(`Pobrano archiwum ${project.name}.zip (${filesAdded} plików)`);
  } catch (error) {
    console.error("Błąd podczas tworzenia pliku ZIP:", error);
    showToast("Wystąpił problem podczas pobierania ZIP.");
  }
}

/**
 * Toast z powiadomieniem
 */
function showToast(message) {
  toastEl.textContent = message;
  toastEl.classList.add("show");
  clearTimeout(toastEl._timer);
  toastEl._timer = setTimeout(() => {
    toastEl.classList.remove("show");
  }, 3500);
}

/**
 * Bezpieczne parsowanie tekstu HTML
 */
function escapeHtml(str) {
  return str.replace(/[&<>'"]/g, (tag) => ({
    "&": "&amp;",
    "<": "&lt;",
    ">": "&gt;",
    "'": "&#39;",
    '"': "&quot;"
  }[tag] || tag));
}
