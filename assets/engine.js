window.StudioEngine = (function () {
  const PALETTES = [
    { name: "Azul Marino & Oro", bg: "#0f2137", bg2: "#081322", accent: "#d4af37", accentLight: "#f3e5ab", text: "#ffffff", muted: "#cbd5e1", card: "rgba(255,255,255,0.06)" },
    { name: "Marfil & Bronce", bg: "#f7f3eb", bg2: "#ebe3d5", accent: "#8c6223", accentLight: "#6e4b16", text: "#1e293b", muted: "#475569", card: "rgba(140,98,35,0.08)" },
    { name: "Verde Bosque & Oro", bg: "#0e2923", bg2: "#071713", accent: "#d4af37", accentLight: "#f2e3b3", text: "#ffffff", muted: "#cbd5e1", card: "rgba(255,255,255,0.06)" },
    { name: "Borgoña Imperial", bg: "#2e0f18", bg2: "#18060c", accent: "#e5c158", accentLight: "#f9e8b2", text: "#ffffff", muted: "#e2d1d6", card: "rgba(255,255,255,0.07)" },
    { name: "Blanco Editorial", bg: "#ffffff", bg2: "#f1f5f9", accent: "#0f2137", accentLight: "#1e3a5f", text: "#0f172a", muted: "#475569", card: "rgba(15,33,55,0.05)" },
    { name: "Obsidiana & Oro", bg: "#0d0d0d", bg2: "#000000", accent: "#d4af37", accentLight: "#f5e3a1", text: "#ffffff", muted: "#a3a3a3", card: "rgba(212,175,55,0.08)" },
    { name: "Pergamino Antiguo", bg: "#efe6d5", bg2: "#dfd2b8", accent: "#7c2d12", accentLight: "#9a3412", text: "#29150c", muted: "#573a2e", card: "rgba(124,45,18,0.08)" },
    { name: "Cobalto Moderno", bg: "#0c2d57", bg2: "#071b36", accent: "#38bdf8", accentLight: "#bae6fd", text: "#ffffff", muted: "#cbd5e1", card: "rgba(56,189,248,0.09)" },
    { name: "Pizarra & Plata", bg: "#1e293b", bg2: "#0f172a", accent: "#94a3b8", accentLight: "#e2e8f0", text: "#f8fafc", muted: "#cbd5e1", card: "rgba(255,255,255,0.05)" },
    { name: "Arena & Oliva", bg: "#f2efe9", bg2: "#e4dfd5", accent: "#4d5d3b", accentLight: "#364228", text: "#1c2415", muted: "#4b5563", card: "rgba(77,93,59,0.09)" },
    { name: "Esmeralda Noche", bg: "#09191f", bg2: "#040c0f", accent: "#10b981", accentLight: "#a7f3d0", text: "#ffffff", muted: "#cbd5e1", card: "rgba(16,185,129,0.08)" },
    { name: "Perla & Zafiro", bg: "#f8fafc", bg2: "#e2e8f0", accent: "#1d4ed8", accentLight: "#1e40af", text: "#0f172a", muted: "#475569", card: "rgba(29,78,216,0.06)" }
  ];

  const FONTS = [
    { suffix: "Playfair Serif", font: "'Playfair Display', serif" },
    { suffix: "Cinzel Imperial", font: "'Cinzel', serif" },
    { suffix: "Cormorant Clásico", font: "'Cormorant Garamond', serif" },
    { suffix: "Montserrat Geométrico", font: "'Montserrat', sans-serif" },
    { suffix: "Oswald Impacto", font: "'Oswald', sans-serif" },
    { suffix: "Lora Editorial", font: "'Lora', serif" },
    { suffix: "Playfair Italic", font: "'Playfair Display', serif" },
    { suffix: "Cinzel Bold", font: "'Cinzel', serif" },
    { suffix: "Montserrat Clean", font: "'Montserrat', sans-serif" },
    { suffix: "Lora Classic", font: "'Lora', serif" }
  ];

  // Genera 120 plantillas combinando paletas y tipografías
  const TEMPLATES = [];
  let id = 1;
  FONTS.forEach(f => {
    PALETTES.forEach(p => {
      TEMPLATES.push({
        id: id++,
        name: `${String(id - 1).padStart(3, '0')}. ${p.name} (${f.suffix})`,
        ...p,
        fontTitle: f.font
      });
    });
  });

  function showToast(msg) {
    const t = document.getElementById("toastBanner");
    if (!t) return;
    t.textContent = msg;
    t.classList.add("show");
    clearTimeout(window._toastTimer);
    window._toastTimer = setTimeout(() => t.classList.remove("show"), 2600);
  }

  function applyTemplate(tplId, onAfter) {
    const tpl = TEMPLATES.find(t => t.id === Number(tplId)) || TEMPLATES[0];
    const r = document.documentElement.style;
    r.setProperty("--poster-bg", tpl.bg);
    r.setProperty("--poster-bg-2", tpl.bg2);
    r.setProperty("--poster-accent", tpl.accent);
    r.setProperty("--poster-accent-light", tpl.accentLight);
    r.setProperty("--poster-text", tpl.text);
    r.setProperty("--poster-text-muted", tpl.muted);
    r.setProperty("--poster-card-bg", tpl.card);
    r.setProperty("--font-title", tpl.fontTitle);

    const bgIn = document.getElementById("bgColorInput");
    const accIn = document.getElementById("goldColorInput");
    if (bgIn) bgIn.value = tpl.bg;
    if (accIn) accIn.value = tpl.accent;
    if (typeof onAfter === "function") onAfter(tpl);
  }

  // Inyecta chunk pHYs de 600 DPI (23,622 px/m) en el PNG
  function inject600Dpi(dataUrl) {
    const binStr = atob(dataUrl.split(",")[1]);
    const bytes = new Uint8Array(binStr.length);
    for (let i = 0; i < binStr.length; i++) bytes[i] = binStr.charCodeAt(i);

    const phys = new Uint8Array([
      0x00, 0x00, 0x00, 0x09,
      0x70, 0x48, 0x59, 0x73,
      0x00, 0x00, 0x5C, 0x46,
      0x00, 0x00, 0x5C, 0x46,
      0x01, 0x00, 0x00, 0x00, 0x00
    ]);
    let crc = 0xFFFFFFFF;
    for (let i = 4; i < 17; i++) {
      crc ^= phys[i];
      for (let k = 0; k < 8; k++) crc = (crc & 1) ? (0xEDB88320 ^ (crc >>> 1)) : (crc >>> 1);
    }
    crc ^= 0xFFFFFFFF;
    phys[17] = (crc >>> 24) & 0xFF;
    phys[18] = (crc >>> 16) & 0xFF;
    phys[19] = (crc >>> 8) & 0xFF;
    phys[20] = crc & 0xFF;

    const out = new Uint8Array(bytes.length + phys.length);
    out.set(bytes.subarray(0, 33), 0);
    out.set(phys, 33);
    out.set(bytes.subarray(33), 33 + phys.length);

    let res = "";
    for (let i = 0; i < out.length; i++) res += String.fromCharCode(out[i]);
    return "data:image/png;base64," + btoa(res);
  }

  async function exportPng600Dpi(canvasEl, width, height, filename) {
    const stage = document.getElementById("panZoomStage");
    const prev = stage ? stage.style.transform : "";
    if (stage) stage.style.transform = "translate(0px, 0px) scale(1)";
    try {
      const scale = Math.min(6.25, Math.floor(4800 / Math.max(width, height)) || 4);
      const c = await html2canvas(canvasEl, { width, height, scale, useCORS: true });
      const a = document.createElement("a");
      a.download = filename;
      a.href = inject600Dpi(c.toDataURL("image/png"));
      a.click();
      showToast(`PNG 600 DPI descargado (${c.width} × ${c.height} px)`);
    } finally {
      if (stage) stage.style.transform = prev;
    }
  }

  function exportEditableSvg(svgMarkup, filename) {
    const blob = new Blob([svgMarkup], { type: "image/svg+xml;charset=utf-8" });
    const url = URL.createObjectURL(blob);
    const a = document.createElement("a");
    a.href = url;
    a.download = filename;
    a.click();
    URL.revokeObjectURL(url);
    showToast("SVG Vectorial Editable descargado (listo para Illustrator)");
  }

  // Historial unificado entre todos los archivos PHP
  const HISTORY_KEY = "estudio_grafico_modular_historial_v1";
  function getHistory() {
    try { return JSON.parse(localStorage.getItem(HISTORY_KEY)) || []; } catch { return []; }
  }
  function pushHistory(entry) {
    const list = getHistory();
    list.unshift({ id: Date.now(), date: new Date().toLocaleString("es-PE"), ...entry });
    if (list.length > 40) list.pop();
    localStorage.setItem(HISTORY_KEY, JSON.stringify(list));
    showToast("Guardado en el historial global");
  }
  function removeHistory(id) {
    const list = getHistory().filter(x => x.id !== id);
    localStorage.setItem(HISTORY_KEY, JSON.stringify(list));
  }

  return {
    TEMPLATES,
    applyTemplate,
    exportPng600Dpi,
    exportEditableSvg,
    getHistory,
    pushHistory,
    removeHistory,
    showToast
  };
})();
