<?php
$pageTitle = "Editor de Separadores de Libros — Estudio Gráfico PHP";
require_once __DIR__ . '/assets/header.php';

// ARRAY EXTENSIBLE DE MODOS DE SEPARADORES DE LIBROS
$bookmarkModes = [
  ['id' => 'bm-classic',   'name' => '01. Marcapáginas Doble Marco',        'tags' => 'clasico doble marco versiculo', 'style' => 'double'],
  ['id' => 'bm-arch',      'name' => '02. Arco Catedral con Perforación',   'tags' => 'arco catedral iglesia',         'style' => 'arch'],
  ['id' => 'bm-reading',   'name' => '03. Plan de Lectura Bíblica',         'tags' => 'lectura plan checklist pasos',  'style' => 'list'],
  ['id' => 'bm-minimal',   'name' => '04. Minimalista Tipográfico',         'tags' => 'minimalista moderno limpio',    'style' => 'minimal'],
  ['id' => 'bm-scroll',    'name' => '05. Pergamino Vertical con Sello',    'tags' => 'pergamino sello antiguo',       'style' => 'double']
];
?>

<div class="studio-workspace">
  <aside class="editor-panel">
    <div class="section-group" style="border-color:rgba(212,175,55,0.45);">
      <h2><span>1. Modo de Separador</span><span id="bmCountBadge" style="color:#f3e5ab;"><?php echo count($bookmarkModes); ?> Modos</span></h2>
      <div class="search-box-wrap">
        <svg class="search-icon" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <input type="search" id="modeSearchInput" placeholder="Buscar separador (ej. lectura, arco)...">
      </div>
      <div class="field">
        <select id="modeSelect">
          <?php foreach ($bookmarkModes as $m): ?>
            <option value="<?php echo $m['id']; ?>" data-tags="<?php echo $m['tags']; ?>" data-style="<?php echo $m['style']; ?>">
              <?php echo $m['name']; ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>

    <div class="section-group">
      <h2><span>2. 120 Plantillas de Color</span><span style="color:#f3e5ab;">120</span></h2>
      <div class="search-box-wrap">
        <svg class="search-icon" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <input type="search" id="tplSearchInput" placeholder="Buscar color o fuente...">
      </div>
      <div class="field"><select id="templateSelect"></select></div>
    </div>

    <div class="section-group">
      <h2><span>3. Resolución en Vivo</span><span id="resBadge" style="color:#f3e5ab;">360 × 960 px</span></h2>
      <div class="row-2">
        <div class="field"><label>Ancho (px)</label><input type="number" id="customW" value="360" min="200" max="1200"></div>
        <div class="field"><label>Alto (px)</label><input type="number" id="customH" value="960" min="400" max="2400"></div>
      </div>
    </div>

    <div class="section-group">
      <h2>4. Contenido del Separador</h2>
      <div class="field"><label>Iglesia / Serie</label><input type="text" id="inOrg" value="IGLESIA DE CRISTO - HUARAL"></div>
      <div class="field"><label>Título / Promesa</label><input type="text" id="inTitle" value="Lámpara es a mis pies tu palabra"></div>
      <div class="field"><label>Versículo Principal</label><textarea id="inVerse">«Lámpara es a mis pies tu palabra, y lumbrera a mi camino.» — Salmos 119:105</textarea></div>
      <div class="field"><label>Puntos Clave (1 por línea)</label><textarea id="inPoints" style="min-height:80px;">1. Lee la Palabra cada mañana
2. Medita en sus promesas
3. Ora con gratitud y fe
4. Comparte el evangelio hoy</textarea></div>
      <div class="field"><label>Pie / Contacto</label><input type="text" id="inFoot" value="Huaral, Perú • 910 216 775"></div>
    </div>

    <div class="export-grid">
      <button type="button" class="btn-ui btn-hist btn-full" id="saveHistBtn">Guardar en Historial Global</button>
      <button type="button" class="btn-ui btn-gold" id="btnPng600">PNG 600 DPI</button>
      <button type="button" class="btn-ui btn-svg" id="btnSvg">SVG Illustrator</button>
    </div>
  </aside>

  <main class="preview-area" id="previewArea">
    <div class="pan-zoom-stage" id="panZoomStage">
      <div id="poster-canvas" style="width:360px; height:960px;"></div>
    </div>
  </main>
</div>

<script src="assets/engine.js"></script>
<script>
  let canvasW = 360, canvasH = 960;
  const canvasEl = document.getElementById("poster-canvas");
  const modeSelect = document.getElementById("modeSelect");
  const tplSelect = document.getElementById("templateSelect");

  function renderTplOptions(filter = "") {
    const q = filter.toLowerCase().trim();
    tplSelect.innerHTML = "";
    StudioEngine.TEMPLATES.filter(t => t.name.toLowerCase().includes(q)).forEach(t => {
      const o = document.createElement("option");
      o.value = t.id; o.textContent = t.name;
      tplSelect.appendChild(o);
    });
  }
  document.getElementById("tplSearchInput").addEventListener("input", e => renderTplOptions(e.target.value));
  tplSelect.addEventListener("change", e => StudioEngine.applyTemplate(e.target.value, renderBookmark));

  const allOpts = Array.from(modeSelect.options);
  document.getElementById("modeSearchInput").addEventListener("input", e => {
    const q = e.target.value.toLowerCase().trim();
    modeSelect.innerHTML = "";
    const filtered = allOpts.filter(o => (o.textContent + " " + o.dataset.tags).toLowerCase().includes(q));
    filtered.forEach(o => modeSelect.appendChild(o));
    document.getElementById("bmCountBadge").textContent = `${filtered.length} Modos`;
    if (filtered.length) renderBookmark();
  });

  function renderBookmark() {
    const org = document.getElementById("inOrg").value;
    const title = document.getElementById("inTitle").value;
    const verse = document.getElementById("inVerse").value;
    const foot = document.getElementById("inFoot").value;
    const lines = document.getElementById("inPoints").value.split("\n").filter(Boolean);
    const style = modeSelect.options[modeSelect.selectedIndex]?.dataset.style || "double";
    const radius = style === "arch" ? "160px 160px 12px 12px" : "10px";

    canvasEl.innerHTML = `
      <div style="margin:12px; width:calc(100% - 24px); height:calc(100% - 24px); border:2px solid var(--poster-accent); border-radius:${radius}; padding:24px 18px; display:flex; flex-direction:column; justify-content:space-between; align-items:center; text-align:center;">
        <div>
          <div style="width:16px; height:16px; border-radius:50%; background:#090d16; border:2px solid var(--poster-accent); margin:0 auto 12px;"></div>
          <div style="font-size:0.68rem; font-weight:800; letter-spacing:0.18em; color:var(--poster-accent-light);">${org}</div>
        </div>
        <h1 style="font-family:var(--font-title); font-size:1.75rem; line-height:1.12;">${title}</h1>
        <div style="font-family:'Lora',serif; font-style:italic; font-size:0.84rem; line-height:1.4; color:var(--poster-text-muted); border-top:1px solid var(--poster-accent); border-bottom:1px solid var(--poster-accent); padding:10px 6px;">${verse}</div>
        <div style="width:100%; display:flex; flex-direction:column; gap:8px; text-align:left;">
          ${lines.map(l => `<div style="background:var(--poster-card-bg); border-left:3px solid var(--poster-accent); padding:8px 10px; font-size:0.78rem; border-radius:0 6px 6px 0;">${l}</div>`).join("")}
        </div>
        <div style="font-size:0.72rem; font-weight:700; color:var(--poster-accent-light); border-top:1px solid var(--poster-accent); padding-top:8px; width:100%;">${foot}</div>
      </div>`;
  }

  function fitCanvas() {
    const area = document.getElementById("previewArea");
    const zoom = Math.min((area.clientWidth - 40) / canvasW, (area.clientHeight - 40) / canvasH, 1);
    document.getElementById("panZoomStage").style.transform = `scale(${zoom})`;
  }
  function updateDim() {
    canvasW = parseInt(document.getElementById("customW").value, 10) || 360;
    canvasH = parseInt(document.getElementById("customH").value, 10) || 960;
    canvasEl.style.width = canvasW + "px";
    canvasEl.style.height = canvasH + "px";
    document.getElementById("resBadge").textContent = `${canvasW} × ${canvasH} px`;
    fitCanvas();
    renderBookmark();
  }

  ["inOrg","inTitle","inVerse","inPoints","inFoot"].forEach(id => document.getElementById(id).addEventListener("input", renderBookmark));
  document.getElementById("customW").addEventListener("input", updateDim);
  document.getElementById("customH").addEventListener("input", updateDim);
  modeSelect.addEventListener("change", renderBookmark);

  document.getElementById("btnPng600").addEventListener("click", () => StudioEngine.exportPng600Dpi(canvasEl, canvasW, canvasH, `separador-${modeSelect.value}-600DPI.png`));
  document.getElementById("btnSvg").addEventListener("click", () => {
    const s = getComputedStyle(document.documentElement);
    const svg = `<?xml version="1.0" encoding="UTF-8"?><svg xmlns="http://www.w3.org/2000/svg" width="${canvasW}" height="${canvasH}" viewBox="0 0 ${canvasW} ${canvasH}"><rect width="${canvasW}" height="${canvasH}" fill="${s.getPropertyValue('--poster-bg').trim()}"/><rect x="12" y="12" width="${canvasW-24}" height="${canvasH-24}" fill="none" stroke="${s.getPropertyValue('--poster-accent').trim()}" stroke-width="2"/><text x="${canvasW/2}" y="220" text-anchor="middle" fill="#ffffff" font-family="Georgia" font-size="24">${document.getElementById("inTitle").value}</text></svg>`;
    StudioEngine.exportEditableSvg(svg, `separador-${modeSelect.value}-illustrator.svg`);
  });

  document.getElementById("saveHistBtn").addEventListener("click", () => {
    StudioEngine.pushHistory({
      file: "separadores.php",
      moduleLabel: "Separadores",
      title: document.getElementById("inTitle").value,
      state: { mode: modeSelect.value, tpl: tplSelect.value, canvasW, canvasH }
    });
  });

  renderTplOptions();
  StudioEngine.applyTemplate(7);
  updateDim();
  window.addEventListener("resize", fitCanvas);
</script>
</body>
</html>
