<?php
$pageTitle = "Editor de Cuadros y Versículos — Estudio Gráfico PHP";
require_once __DIR__ . '/assets/header.php';

$frameModes = [
  ['id' => 'frm-gallery',   'name' => '01. Galería Clásica con Paspartú',    'tags' => 'galeria paspartu marco clasico',  'style' => 'double'],
  ['id' => 'frm-cathedral', 'name' => '02. Arco Catedral Dorado',            'tags' => 'arco catedral iglesia promesa',    'style' => 'arch'],
  ['id' => 'frm-home',      'name' => '03. Bendición del Hogar (Josué 24:15)','tags' => 'hogar familia casa josue',         'style' => 'double'],
  ['id' => 'frm-minimal',   'name' => '04. Tipografía Editorial Minimal',    'tags' => 'minimalista editorial limpio',     'style' => 'swiss'],
  ['id' => 'frm-psalm',     'name' => '05. Salmo Iluminado con Capitular',   'tags' => 'salmo capitular biblia',           'style' => 'corners'],
  ['id' => 'frm-promise',   'name' => '06. Lámina de Promesa Bíblica',       'tags' => 'promesa versiculo texto',          'style' => 'double'],
  ['id' => 'frm-cross',     'name' => '07. Cruz Superior y Versículo',       'tags' => 'cruz fe cristiano',                'style' => 'arch'],
  ['id' => 'frm-corners',   'name' => '08. Esquinas Ornamentales',           'tags' => 'esquinas ornamental elegante',     'style' => 'corners'],
  ['id' => 'frm-modern',    'name' => '09. Cuadro Moderno de Sala',          'tags' => 'sala decoracion moderno',          'style' => 'swiss'],
  ['id' => 'frm-gift',      'name' => '10. Cuadro Dedicatoria / Regalo',     'tags' => 'regalo dedicatoria recuerdo',      'style' => 'double']
];
?>

<div class="studio-workspace">
  <aside class="editor-panel">
    <div class="section-group" style="border-color:rgba(212,175,55,0.45);">
      <h2><span>1. Modo de Cuadro</span><span id="modeCountBadge" style="color:#f3e5ab;"><?php echo count($frameModes); ?> Modos</span></h2>
      <div class="search-box-wrap">
        <svg class="search-icon" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <input type="search" id="modeSearchInput" placeholder="Buscar cuadro (ej. hogar, salmo, arco)...">
      </div>
      <div class="field">
        <select id="modeSelect">
          <?php foreach ($frameModes as $m): ?>
            <option value="<?php echo $m['id']; ?>" data-tags="<?php echo $m['tags']; ?>" data-style="<?php echo $m['style']; ?>">
              <?php echo $m['name']; ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>

    <div class="section-group">
      <h2><span>2. 120 Plantillas de Color y Estilo</span><span style="color:#f3e5ab;">120</span></h2>
      <div class="search-box-wrap">
        <svg class="search-icon" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <input type="search" id="tplSearchInput" placeholder="Filtrar paleta (ej. marfil, verde, oro)...">
      </div>
      <div class="field"><select id="templateSelect"></select></div>
    </div>

    <div class="section-group">
      <h2><span>3. Resolución en Vivo</span><span id="resBadge" style="color:#f3e5ab;">700 × 900 px</span></h2>
      <div class="row-2">
        <div class="field"><label>Ancho (px)</label><input type="number" id="customW" value="700" min="300" max="2400"></div>
        <div class="field"><label>Alto (px)</label><input type="number" id="customH" value="900" min="300" max="2400"></div>
      </div>
    </div>

    <div class="section-group">
      <h2>4. Texto Bíblico y Cita</h2>
      <div class="field"><label>Encabezado Superior</label><input type="text" id="inTag" value="PROMESA PARA EL HOGAR"></div>
      <div class="field"><label>Versículo / Mensaje Principal</label><textarea id="inVerse" style="min-height:95px;">«Pero yo y mi casa serviremos a Jehová.»</textarea></div>
      <div class="field"><label>Cita Bíblica / Autor</label><input type="text" id="inRef" value="JOSUÉ 24:15"></div>
      <div class="field"><label>Pie / Dedicatoria</label><input type="text" id="inFoot" value="Iglesia de Cristo • Huaral, Perú"></div>
    </div>

    <div class="export-grid">
      <button type="button" class="btn-ui btn-hist btn-full" id="saveHistBtn">Guardar en Historial Global</button>
      <button type="button" class="btn-ui btn-gold" id="btnPng600">PNG 600 DPI</button>
      <button type="button" class="btn-ui btn-svg" id="btnSvg">SVG Illustrator</button>
    </div>
  </aside>

  <main class="preview-area" id="previewArea">
    <div class="pan-zoom-stage" id="panZoomStage">
      <div id="poster-canvas" style="width:700px; height:900px;"></div>
    </div>
  </main>
</div>

<script src="assets/engine.js"></script>
<script>
  let canvasW = 700, canvasH = 900;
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
  tplSelect.addEventListener("change", e => StudioEngine.applyTemplate(e.target.value, renderFrame));

  const allOpts = Array.from(modeSelect.options);
  document.getElementById("modeSearchInput").addEventListener("input", e => {
    const q = e.target.value.toLowerCase().trim();
    modeSelect.innerHTML = "";
    const filtered = allOpts.filter(o => (o.textContent + " " + o.dataset.tags).toLowerCase().includes(q));
    filtered.forEach(o => modeSelect.appendChild(o));
    document.getElementById("modeCountBadge").textContent = `${filtered.length} Modos`;
    if (filtered.length) renderFrame();
  });

  function renderFrame() {
    const tag = document.getElementById("inTag").value;
    const verse = document.getElementById("inVerse").value;
    const ref = document.getElementById("inRef").value;
    const foot = document.getElementById("inFoot").value;
    const style = modeSelect.options[modeSelect.selectedIndex]?.dataset.style || "double";
    const radius = style === "arch" ? "300px 300px 12px 12px" : "8px";

    canvasEl.innerHTML = `
      <div style="margin:24px; width:calc(100% - 48px); height:calc(100% - 48px); border:2.5px solid var(--poster-accent); box-shadow:inset 0 0 0 8px var(--poster-bg), inset 0 0 0 10px var(--poster-accent); border-radius:${radius}; padding:48px 42px; display:flex; flex-direction:column; justify-content:space-between; align-items:center; text-align:center;">
        <div style="font-size:0.78rem; font-weight:800; letter-spacing:0.28em; color:var(--poster-accent-light);">${tag}</div>
        <h1 style="font-family:var(--font-title); font-size:2.9rem; line-height:1.22; color:var(--poster-text);">${verse}</h1>
        <div style="width:120px; height:2px; background:var(--poster-accent);"></div>
        <div style="font-size:1.15rem; font-weight:800; letter-spacing:0.24em; color:var(--poster-accent-light);">${ref}</div>
        <div style="font-size:0.74rem; color:var(--poster-text-muted); letter-spacing:0.12em;">${foot}</div>
      </div>`;
  }

  function fitCanvas() {
    const area = document.getElementById("previewArea");
    const zoom = Math.min((area.clientWidth - 40) / canvasW, (area.clientHeight - 40) / canvasH, 1);
    document.getElementById("panZoomStage").style.transform = `scale(${zoom})`;
  }
  function updateDim() {
    canvasW = parseInt(document.getElementById("customW").value, 10) || 700;
    canvasH = parseInt(document.getElementById("customH").value, 10) || 900;
    canvasEl.style.width = canvasW + "px";
    canvasEl.style.height = canvasH + "px";
    document.getElementById("resBadge").textContent = `${canvasW} × ${canvasH} px`;
    fitCanvas();
    renderFrame();
  }

  ["inTag","inVerse","inRef","inFoot"].forEach(id => document.getElementById(id).addEventListener("input", renderFrame));
  document.getElementById("customW").addEventListener("input", updateDim);
  document.getElementById("customH").addEventListener("input", updateDim);
  modeSelect.addEventListener("change", renderFrame);

  document.getElementById("btnPng600").addEventListener("click", () => StudioEngine.exportPng600Dpi(canvasEl, canvasW, canvasH, `cuadro-${modeSelect.value}-600DPI.png`));
  document.getElementById("btnSvg").addEventListener("click", () => {
    const s = getComputedStyle(document.documentElement);
    const svg = `<?xml version="1.0" encoding="UTF-8"?><svg xmlns="http://www.w3.org/2000/svg" width="${canvasW}" height="${canvasH}" viewBox="0 0 ${canvasW} ${canvasH}"><rect width="${canvasW}" height="${canvasH}" fill="${s.getPropertyValue('--poster-bg').trim()}"/><rect x="24" y="24" width="${canvasW-48}" height="${canvasH-48}" fill="none" stroke="${s.getPropertyValue('--poster-accent').trim()}" stroke-width="2.5"/><text x="${canvasW/2}" y="120" text-anchor="middle" fill="${s.getPropertyValue('--poster-accent-light').trim()}" font-family="Arial" font-weight="bold" font-size="14" letter-spacing="4">${document.getElementById("inTag").value}</text><text x="${canvasW/2}" y="${canvasH/2}" text-anchor="middle" fill="#ffffff" font-family="Georgia" font-weight="bold" font-size="34">${document.getElementById("inVerse").value}</text><text x="${canvasW/2}" y="${canvasH-130}" text-anchor="middle" fill="${s.getPropertyValue('--poster-accent-light').trim()}" font-family="Arial" font-weight="bold" font-size="18">${document.getElementById("inRef").value}</text></svg>`;
    StudioEngine.exportEditableSvg(svg, `cuadro-${modeSelect.value}-illustrator.svg`);
  });

  document.getElementById("saveHistBtn").addEventListener("click", () => {
    StudioEngine.pushHistory({ file: "cuadros.php", moduleLabel: "Cuadros", title: document.getElementById("inRef").value, state: { mode: modeSelect.value, tpl: tplSelect.value, canvasW, canvasH } });
  });

  renderTplOptions();
  StudioEngine.applyTemplate(2);
  updateDim();
  window.addEventListener("resize", fitCanvas);
</script>
</body>
</html>
