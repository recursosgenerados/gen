<?php
$pageTitle = "Editor de Flyers y Afiches — Estudio Gráfico PHP";
require_once __DIR__ . '/assets/header.php';

$flyerModes = [
  ['id' => 'fly-hero',      'name' => '01. Afiche Central de Impacto',       'tags' => 'impacto central culto anuncio',    'style' => 'hero'],
  ['id' => 'fly-vigil',     'name' => '02. Flyer de Vigilia / Oración',      'tags' => 'vigilia oracion noche clamor',     'style' => 'arch'],
  ['id' => 'fly-campaign',  'name' => '03. Campaña Evangelística',           'tags' => 'campaña evangelismo predicacion',  'style' => 'banner'],
  ['id' => 'fly-baptism',   'name' => '04. Invitación a Bautismos',          'tags' => 'bautismo agua fe celebracion',     'style' => 'arch'],
  ['id' => 'fly-anniv',     'name' => '05. Aniversario de Iglesia',          'tags' => 'aniversario fiesta gratitud',      'style' => 'double'],
  ['id' => 'fly-youth',     'name' => '06. Noche Juvenil / Campamento',      'tags' => 'juvenil campamento jovenes',       'style' => 'split'],
  ['id' => 'fly-choir',     'name' => '07. Concierto / Noche de Alabanza',   'tags' => 'alabanza coro himnos musica',      'style' => 'hero'],
  ['id' => 'fly-fasting',   'name' => '08. Jornada de Ayuno y Oración',      'tags' => 'ayuno oracion consagracion',      'style' => 'corners'],
  ['id' => 'fly-vbs',       'name' => '09. Escuela Bíblica de Vacaciones',   'tags' => 'niños escuela biblica ebdv',       'style' => 'banner'],
  ['id' => 'fly-sunday',    'name' => '10. Culto Dominical Especial',        'tags' => 'domingo culto adoracion',          'style' => 'double'],
  ['id' => 'fly-family',    'name' => '11. Domingo de la Familia',           'tags' => 'familia hogar matrimonio',         'style' => 'arch'],
  ['id' => 'fly-harvest',   'name' => '12. Culto de Primicias / Cosecha',    'tags' => 'primicias cosecha ofrenda',        'style' => 'double'],
  ['id' => 'fly-bible',     'name' => '13. Estudio Bíblico Semanal',         'tags' => 'estudio biblico miercoles jueves', 'style' => 'split'],
  ['id' => 'fly-supper',    'name' => '14. Santa Cena / Comunión',           'tags' => 'santa cena comunion memorial',     'style' => 'arch'],
  ['id' => 'fly-seminar',   'name' => '15. Taller / Capacitación',           'tags' => 'taller capacitacion maestros',     'style' => 'corners'],
  ['id' => 'fly-editorial', 'name' => '16. Portada Editorial Minimalista',   'tags' => 'editorial minimalista limpio',     'style' => 'swiss'],
  ['id' => 'fly-split',     'name' => '17. Díptico Informativo Lateral',     'tags' => 'diptico lateral informativo',      'style' => 'split'],
  ['id' => 'fly-corners',   'name' => '18. Marco de Esquinas Doradas',       'tags' => 'esquinas doradas elegante',        'style' => 'corners'],
  ['id' => 'fly-banner',    'name' => '19. Cabecera Panorámica Superior',    'tags' => 'cabecera superior moderno',        'style' => 'banner'],
  ['id' => 'fly-poster',    'name' => '20. Cartel Tipográfico de Pared',     'tags' => 'cartel pared grande letra',        'style' => 'hero']
];
?>

<div class="studio-workspace">
  <aside class="editor-panel">
    <div class="section-group" style="border-color:rgba(212,175,55,0.45);">
      <h2><span>1. Modo de Flyer</span><span id="modeCountBadge" style="color:#f3e5ab;"><?php echo count($flyerModes); ?> Modos</span></h2>
      <div class="search-box-wrap">
        <svg class="search-icon" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <input type="search" id="modeSearchInput" placeholder="Buscar flyer (ej. vigilia, campaña, bautismo)...">
      </div>
      <div class="field">
        <select id="modeSelect">
          <?php foreach ($flyerModes as $m): ?>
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
        <input type="search" id="tplSearchInput" placeholder="Filtrar color o tipografía...">
      </div>
      <div class="field"><select id="templateSelect"></select></div>
    </div>

    <div class="section-group">
      <h2><span>3. Resolución en Vivo</span><span id="resBadge" style="color:#f3e5ab;">600 × 800 px</span></h2>
      <div class="row-2">
        <div class="field"><label>Ancho (px)</label><input type="number" id="customW" value="600" min="300" max="2400"></div>
        <div class="field"><label>Alto (px)</label><input type="number" id="customH" value="800" min="300" max="2400"></div>
      </div>
    </div>

    <div class="section-group">
      <h2>4. Textos del Flyer</h2>
      <div class="row-2">
        <div class="field"><label>Iglesia / Organiza</label><input type="text" id="inOrg" value="IGLESIA DE CRISTO - HUARAL"></div>
        <div class="field"><label>Cintillo Superior</label><input type="text" id="inTag" value="INVITACIÓN ESPECIAL • ENTRADA LIBRE"></div>
      </div>
      <div class="field"><label>Titular Principal</label><input type="text" id="inTitle" value="Gran Campaña de Fe y Esperanza"></div>
      <div class="field"><label>Subtítulo / Promesa Bíblica</label><textarea id="inBody">«Venid a mí todos los que estáis trabajados y cargados, y yo os haré descansar.» — Mateo 11:28</textarea></div>
      <div class="row-2">
        <div class="field"><label>Día y Hora</label><input type="text" id="inDate" value="Viernes 11 Dic • 7:00 PM"></div>
        <div class="field"><label>Dirección / Lugar</label><input type="text" id="inPlace" value="Templo Central • Huaral, Perú"></div>
      </div>
      <div class="field"><label>Contacto / WhatsApp</label><input type="text" id="inPhone" value="Informes: 910 216 775"></div>
    </div>

    <div class="export-grid">
      <button type="button" class="btn-ui btn-hist btn-full" id="saveHistBtn">Guardar en Historial Global</button>
      <button type="button" class="btn-ui btn-gold" id="btnPng600">PNG 600 DPI</button>
      <button type="button" class="btn-ui btn-svg" id="btnSvg">SVG Illustrator</button>
    </div>
  </aside>

  <main class="preview-area" id="previewArea">
    <div class="pan-zoom-stage" id="panZoomStage">
      <div id="poster-canvas" style="width:600px; height:800px;"></div>
    </div>
  </main>
</div>

<script src="assets/engine.js"></script>
<script>
  let canvasW = 600, canvasH = 800;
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
  tplSelect.addEventListener("change", e => StudioEngine.applyTemplate(e.target.value, renderFlyer));

  const allOpts = Array.from(modeSelect.options);
  document.getElementById("modeSearchInput").addEventListener("input", e => {
    const q = e.target.value.toLowerCase().trim();
    modeSelect.innerHTML = "";
    const filtered = allOpts.filter(o => (o.textContent + " " + o.dataset.tags).toLowerCase().includes(q));
    filtered.forEach(o => modeSelect.appendChild(o));
    document.getElementById("modeCountBadge").textContent = `${filtered.length} Modos`;
    if (filtered.length) renderFlyer();
  });

  function renderFlyer() {
    const org = document.getElementById("inOrg").value;
    const tag = document.getElementById("inTag").value;
    const title = document.getElementById("inTitle").value;
    const body = document.getElementById("inBody").value;
    const date = document.getElementById("inDate").value;
    const place = document.getElementById("inPlace").value;
    const phone = document.getElementById("inPhone").value;
    const style = modeSelect.options[modeSelect.selectedIndex]?.dataset.style || "hero";
    const radius = style === "arch" ? "260px 260px 14px 14px" : "10px";

    canvasEl.innerHTML = `
      <div style="margin:16px; width:calc(100% - 32px); height:calc(100% - 32px); border:2.5px solid var(--poster-accent); border-radius:${radius}; padding:34px 30px; display:flex; flex-direction:column; justify-content:space-between; align-items:center; text-align:center;">
        <div>
          <div style="font-size:0.74rem; font-weight:800; letter-spacing:0.24em; color:var(--poster-accent-light);">${org}</div>
          <div style="display:inline-block; margin-top:10px; background:var(--poster-accent); color:var(--poster-bg); font-size:0.72rem; font-weight:800; letter-spacing:0.14em; padding:5px 14px; border-radius:99px;">${tag}</div>
        </div>
        <h1 style="font-family:var(--font-title); font-size:2.95rem; line-height:1.06; text-transform:uppercase;">${title}</h1>
        <div style="font-family:'Lora',serif; font-style:italic; font-size:1.02rem; line-height:1.45; color:var(--poster-text-muted); border-top:1.5px solid var(--poster-accent); border-bottom:1.5px solid var(--poster-accent); padding:16px 12px; width:100%;">${body}</div>
        <div style="width:100%; background:var(--poster-card-bg); border:1.5px solid var(--poster-accent); border-radius:12px; padding:16px;">
          <div style="font-size:1.15rem; font-weight:800; color:var(--poster-accent-light);">${date}</div>
          <div style="font-size:0.88rem; margin-top:4px;">${place}</div>
          <div style="font-size:0.78rem; color:var(--poster-accent); margin-top:6px; font-weight:700;">${phone}</div>
        </div>
      </div>`;
  }

  function fitCanvas() {
    const area = document.getElementById("previewArea");
    const zoom = Math.min((area.clientWidth - 40) / canvasW, (area.clientHeight - 40) / canvasH, 1);
    document.getElementById("panZoomStage").style.transform = `scale(${zoom})`;
  }
  function updateDim() {
    canvasW = parseInt(document.getElementById("customW").value, 10) || 600;
    canvasH = parseInt(document.getElementById("customH").value, 10) || 800;
    canvasEl.style.width = canvasW + "px";
    canvasEl.style.height = canvasH + "px";
    document.getElementById("resBadge").textContent = `${canvasW} × ${canvasH} px`;
    fitCanvas();
    renderFlyer();
  }

  ["inOrg","inTag","inTitle","inBody","inDate","inPlace","inPhone"].forEach(id => document.getElementById(id).addEventListener("input", renderFlyer));
  document.getElementById("customW").addEventListener("input", updateDim);
  document.getElementById("customH").addEventListener("input", updateDim);
  modeSelect.addEventListener("change", renderFlyer);

  document.getElementById("btnPng600").addEventListener("click", () => StudioEngine.exportPng600Dpi(canvasEl, canvasW, canvasH, `flyer-${modeSelect.value}-600DPI.png`));
  document.getElementById("btnSvg").addEventListener("click", () => {
    const s = getComputedStyle(document.documentElement);
    const svg = `<?xml version="1.0" encoding="UTF-8"?><svg xmlns="http://www.w3.org/2000/svg" width="${canvasW}" height="${canvasH}" viewBox="0 0 ${canvasW} ${canvasH}"><rect width="${canvasW}" height="${canvasH}" fill="${s.getPropertyValue('--poster-bg').trim()}"/><rect x="16" y="16" width="${canvasW-32}" height="${canvasH-32}" fill="none" stroke="${s.getPropertyValue('--poster-accent').trim()}" stroke-width="2.5"/><text x="${canvasW/2}" y="80" text-anchor="middle" fill="${s.getPropertyValue('--poster-accent-light').trim()}" font-family="Arial" font-weight="bold" font-size="14">${document.getElementById("inOrg").value}</text><text x="${canvasW/2}" y="260" text-anchor="middle" fill="#ffffff" font-family="Georgia" font-weight="bold" font-size="38">${document.getElementById("inTitle").value}</text><text x="${canvasW/2}" y="${canvasH-70}" text-anchor="middle" fill="${s.getPropertyValue('--poster-accent-light').trim()}" font-family="Arial" font-weight="bold" font-size="18">${document.getElementById("inDate").value}</text></svg>`;
    StudioEngine.exportEditableSvg(svg, `flyer-${modeSelect.value}-illustrator.svg`);
  });

  document.getElementById("saveHistBtn").addEventListener("click", () => {
    StudioEngine.pushHistory({ file: "flyers.php", moduleLabel: "Flyers", title: document.getElementById("inTitle").value, state: { mode: modeSelect.value, tpl: tplSelect.value, canvasW, canvasH } });
  });

  renderTplOptions();
  StudioEngine.applyTemplate(4);
  updateDim();
  window.addEventListener("resize", fitCanvas);
</script>
</body>
</html>
