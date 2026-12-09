<?php
$pageTitle = "Editor de Conferencias y Programas — Estudio Gráfico PHP";
require_once __DIR__ . '/assets/header.php';

$conferenceModes = [
  ['id' => 'conf-classic',   'name' => '01. Programa Clásico Doble Marco',     'tags' => 'clasico doble marco programa',     'layout' => 'center', 'frame' => 'double'],
  ['id' => 'conf-arch',      'name' => '02. Arco Catedral Solemne',            'tags' => 'arco catedral iglesia solemne',    'layout' => 'center', 'frame' => 'arch'],
  ['id' => 'conf-split',     'name' => '03. Columna Lateral de Oradores',      'tags' => 'columna lateral oradores split',   'layout' => 'split',  'frame' => 'split'],
  ['id' => 'conf-grid2',     'name' => '04. Cuadrícula de Sesiones 2x2',       'tags' => 'cuadricula sesiones grid horarios','layout' => 'grid',   'frame' => 'double'],
  ['id' => 'conf-timeline',  'name' => '05. Cronograma Vertical por Horas',    'tags' => 'cronograma vertical horas agenda', 'layout' => 'list',   'frame' => 'corners'],
  ['id' => 'conf-summit',    'name' => '06. Cumbre Bíblica Ejecutiva',         'tags' => 'cumbre ejecutiva moderna',         'layout' => 'grid',   'frame' => 'swiss'],
  ['id' => 'conf-panel',     'name' => '07. Panel de Predicadores Invitados',  'tags' => 'panel predicadores invitados',     'layout' => 'split',  'frame' => 'split'],
  ['id' => 'conf-bento',     'name' => '08. Mosaico Bento de Temas',           'tags' => 'bento mosaico temas moderno',      'layout' => 'grid',   'frame' => 'double'],
  ['id' => 'conf-gala',      'name' => '09. Gala Aniversario Congregacional',  'tags' => 'gala aniversario celebracion',     'layout' => 'center', 'frame' => 'arch'],
  ['id' => 'conf-youth',     'name' => '10. Congreso Juvenil Dinámico',        'tags' => 'juvenil jovenes congreso',         'layout' => 'left',   'frame' => 'swiss'],
  ['id' => 'conf-ladies',    'name' => '11. Encuentro de Damas & Familia',     'tags' => 'damas familia mujeres encuentro',  'layout' => 'center', 'frame' => 'arch'],
  ['id' => 'conf-mens',      'name' => '12. Retiro y Capacitación de Varones', 'tags' => 'varones hombres liderazgo',        'layout' => 'left',   'frame' => 'corners'],
  ['id' => 'conf-corners',   'name' => '13. Esquinas Arquitectónicas',         'tags' => 'esquinas limpio editorial',        'layout' => 'grid',   'frame' => 'corners'],
  ['id' => 'conf-swiss',     'name' => '14. Minimalista Suizo Tipográfico',    'tags' => 'suizo minimalista limpio',         'layout' => 'left',   'frame' => 'swiss'],
  ['id' => 'conf-3days',     'name' => '15. Programa Especial 3 Días',         'tags' => '3 dias viernes sabado domingo',    'layout' => 'grid',   'frame' => 'double'],
  ['id' => 'conf-seminary',  'name' => '16. Seminario Teológico Intensivo',    'tags' => 'seminario estudio intensivo',      'layout' => 'list',   'frame' => 'double'],
  ['id' => 'conf-revival',   'name' => '17. Jornadas de Avivamiento',          'tags' => 'avivamiento jornadas campaña',     'layout' => 'center', 'frame' => 'double'],
  ['id' => 'conf-missions',  'name' => '18. Conferencia Misionera Global',     'tags' => 'misiones misionera evangelismo',   'layout' => 'split',  'frame' => 'split'],
  ['id' => 'conf-symposium', 'name' => '19. Simposio Doctrinal',               'tags' => 'simposio doctrina estudio',        'layout' => 'list',   'frame' => 'corners'],
  ['id' => 'conf-closing',   'name' => '20. Culto de Clausura y Gratitud',     'tags' => 'clausura gratitud cierre',         'layout' => 'center', 'frame' => 'arch']
];
?>

<div class="studio-workspace">
  <aside class="editor-panel">
    <!-- 1. BUSCADOR + 20 MODOS DE CONFERENCIA -->
    <div class="section-group" style="border-color:rgba(212,175,55,0.45);">
      <h2><span>1. Modo de Conferencia</span><span id="modeCountBadge" style="color:#f3e5ab;"><?php echo count($conferenceModes); ?> Modos</span></h2>
      <div class="search-box-wrap">
        <svg class="search-icon" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <input type="search" id="modeSearchInput" placeholder="Buscar modo (ej. oradores, 3 días, juvenil)...">
      </div>
      <div class="field">
        <select id="modeSelect">
          <?php foreach ($conferenceModes as $m): ?>
            <option value="<?php echo $m['id']; ?>" data-tags="<?php echo $m['tags']; ?>" data-layout="<?php echo $m['layout']; ?>" data-frame="<?php echo $m['frame']; ?>">
              <?php echo $m['name']; ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>

    <!-- 2. BUSCADOR + 120 PLANTILLAS -->
    <div class="section-group">
      <h2><span>2. 120 Plantillas de Color y Estilo</span><span style="color:#f3e5ab;">120</span></h2>
      <div class="search-box-wrap">
        <svg class="search-icon" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <input type="search" id="tplSearchInput" placeholder="Filtrar color o tipografía...">
      </div>
      <div class="field"><select id="templateSelect"></select></div>
      <div class="row-2">
        <div class="field"><label>Fondo</label><input type="color" id="bgColorInput" value="#0f2137"></div>
        <div class="field"><label>Acento</label><input type="color" id="goldColorInput" value="#d4af37"></div>
      </div>
    </div>

    <!-- 3. RESOLUCIÓN EN VIVO -->
    <div class="section-group">
      <h2><span>3. Resolución en Vivo</span><span id="resBadge" style="color:#f3e5ab;">600 × 800 px</span></h2>
      <div class="row-2">
        <div class="field"><label>Ancho (px)</label><input type="number" id="customW" value="600" min="300" max="2400"></div>
        <div class="field"><label>Alto (px)</label><input type="number" id="customH" value="800" min="300" max="2400"></div>
      </div>
    </div>

    <!-- 4. DATOS DE LA CONFERENCIA Y ORADORES -->
    <div class="section-group">
      <h2>4. Datos del Evento y Predicadores</h2>
      <div class="row-2">
        <div class="field"><label>Iglesia / Sede</label><input type="text" id="inOrg" value="IGLESIA DE CRISTO - HUARAL, PERÚ"></div>
        <div class="field"><label>Etiqueta</label><input type="text" id="inTag" value="CONFERENCIA BÍBLICA 2026"></div>
      </div>
      <div class="field"><label>Tema Central</label><input type="text" id="inTitle" value="¿Qué doy a Dios en su iglesia?"></div>
      <div class="field"><label>Lema / Versículo Base</label><textarea id="inVerse">«Cada uno según el don que ha recibido, minístrelo a los otros, como buenos administradores.» — 1 Pedro 4:10</textarea></div>
      <div class="row-2">
        <div class="field"><label>Predicador 1</label><input type="text" id="inSpk1" value="Quent Herring"></div>
        <div class="field"><label>Predicador 2</label><input type="text" id="inSpk2" value="Juan Nima"></div>
      </div>
      <div class="field"><label>Sesiones / Horarios (Hora | Tema | Cita — 1 por línea)</label>
        <textarea id="inSchedule" style="min-height:84px;">Jueves 7:00 PM | Mi tiempo y corazón | Romanos 12:1
Viernes 7:00 PM | Mis dones espirituales | 1 Corintios 12:4-7
Sábado 6:30 PM | Mi servicio en la obra | Efesios 4:16
Domingo 10:00 AM | Mi fidelidad hasta el fin | Apocalipsis 2:10</textarea>
      </div>
      <div class="row-2">
        <div class="field"><label>Fechas</label><input type="text" id="inDate" value="10 al 13 de diciembre de 2026"></div>
        <div class="field"><label>Teléfono / Informes</label><input type="text" id="inPhone" value="910 216 775"></div>
      </div>
    </div>

    <!-- 5. EXPORTACIÓN Y GUARDADO -->
    <div class="export-grid">
      <button type="button" class="btn-ui btn-hist btn-full" id="saveHistBtn">Guardar en Historial Global</button>
      <button type="button" class="btn-ui btn-gold" id="btnPng600">PNG 600 DPI</button>
      <button type="button" class="btn-ui btn-svg" id="btnSvg">SVG Illustrator</button>
    </div>
  </aside>

  <main class="preview-area" id="previewArea">
    <div class="zoom-toolbar">
      <button type="button" class="zoom-btn" id="zOut">−</button>
      <span id="zLabel" style="font-size:0.75rem; color:#f3e5ab; min-width:42px; text-align:center;">100%</span>
      <button type="button" class="zoom-btn" id="zIn">+</button>
      <button type="button" class="zoom-btn" id="zFit" style="width:auto; padding:0 9px; border-radius:99px; font-size:0.7rem;">Centrar</button>
    </div>
    <div class="pan-zoom-stage" id="panZoomStage">
      <div id="poster-canvas" style="width:600px; height:800px;"></div>
    </div>
  </main>
</div>

<script src="assets/engine.js"></script>
<script>
  let canvasW = 600, canvasH = 800, zoom = 1;
  const canvasEl = document.getElementById("poster-canvas");
  const modeSelect = document.getElementById("modeSelect");
  const tplSelect = document.getElementById("templateSelect");

  function renderTplOptions(filter = "") {
    const q = filter.toLowerCase().trim();
    const cur = tplSelect.value || 1;
    tplSelect.innerHTML = "";
    StudioEngine.TEMPLATES.filter(t => t.name.toLowerCase().includes(q)).forEach(t => {
      const o = document.createElement("option");
      o.value = t.id; o.textContent = t.name;
      if (String(t.id) === String(cur)) o.selected = true;
      tplSelect.appendChild(o);
    });
  }
  document.getElementById("tplSearchInput").addEventListener("input", e => renderTplOptions(e.target.value));
  tplSelect.addEventListener("change", e => StudioEngine.applyTemplate(e.target.value, renderConference));

  const allOpts = Array.from(modeSelect.options);
  document.getElementById("modeSearchInput").addEventListener("input", e => {
    const q = e.target.value.toLowerCase().trim();
    modeSelect.innerHTML = "";
    const filtered = allOpts.filter(o => (o.textContent + " " + o.dataset.tags).toLowerCase().includes(q));
    filtered.forEach(o => modeSelect.appendChild(o));
    document.getElementById("modeCountBadge").textContent = `${filtered.length} Modos`;
    if (filtered.length) renderConference();
  });

  function parseSessions() {
    return document.getElementById("inSchedule").value.split("\n").filter(Boolean).map(line => {
      const parts = line.split("|").map(s => s.trim());
      return { time: parts[0] || "Sesión", title: parts[1] || line, sub: parts[2] || "" };
    });
  }

  function renderConference() {
    const org = document.getElementById("inOrg").value;
    const tag = document.getElementById("inTag").value;
    const title = document.getElementById("inTitle").value;
    const verse = document.getElementById("inVerse").value;
    const spk1 = document.getElementById("inSpk1").value;
    const spk2 = document.getElementById("inSpk2").value;
    const date = document.getElementById("inDate").value;
    const phone = document.getElementById("inPhone").value;
    const sessions = parseSessions();

    const opt = modeSelect.options[modeSelect.selectedIndex];
    const layout = opt ? opt.dataset.layout : "center";
    const frame = opt ? opt.dataset.frame : "double";

    const sessionsHtml = sessions.map((s, i) => `
      <div style="background:var(--poster-card-bg); border:1.2px solid var(--poster-accent); border-radius:8px; padding:8px 11px; text-align:left;">
        <div style="font-size:0.68rem; font-weight:800; color:var(--poster-accent-light); text-transform:uppercase;">${s.time}</div>
        <div style="font-size:0.84rem; font-weight:700; color:var(--poster-text); margin:2px 0;">${i+1}. ${s.title}</div>
        <div style="font-size:0.7rem; color:var(--poster-text-muted);">${s.sub}</div>
      </div>`).join("");

    if (layout === "split") {
      canvasEl.innerHTML = `
        <div style="display:grid; grid-template-columns:36% 64%; width:100%; height:100%;">
          <div style="background:var(--poster-bg-2); border-right:3px solid var(--poster-accent); padding:24px 16px; display:flex; flex-direction:column; justify-content:space-between; text-align:center;">
            <div style="font-size:0.68rem; font-weight:800; letter-spacing:0.16em; color:var(--poster-accent-light);">${org}</div>
            <div>
              <div style="font-size:0.66rem; text-transform:uppercase; letter-spacing:0.14em; color:var(--poster-accent); margin-bottom:8px;">Predicadores</div>
              <div style="background:var(--poster-card-bg); border:1px solid var(--poster-accent); border-radius:8px; padding:8px; margin-bottom:8px; font-weight:700; font-size:0.82rem;">${spk1}</div>
              <div style="background:var(--poster-card-bg); border:1px solid var(--poster-accent); border-radius:8px; padding:8px; font-weight:700; font-size:0.82rem;">${spk2}</div>
            </div>
            <div style="font-size:0.72rem; color:var(--poster-accent-light);"><strong>${date}</strong><br>Tel: ${phone}</div>
          </div>
          <div style="padding:24px; display:flex; flex-direction:column; justify-content:space-between;">
            <div>
              <div style="font-size:0.72rem; font-weight:800; letter-spacing:0.2em; color:var(--poster-accent);">${tag}</div>
              <h1 style="font-family:var(--font-title); font-size:1.95rem; line-height:1.1; margin-top:4px;">${title}</h1>
            </div>
            <div style="font-family:'Lora',serif; font-style:italic; font-size:0.8rem; color:var(--poster-text-muted); border-left:3px solid var(--poster-accent); padding-left:10px;">${verse}</div>
            <div style="display:flex; flex-direction:column; gap:7px;">${sessionsHtml}</div>
          </div>
        </div>`;
      return;
    }

    const radius = frame === "arch" ? "240px 240px 12px 12px" : "8px";
    const gridStyle = layout === "grid" ? "display:grid; grid-template-columns:1fr 1fr; gap:8px; width:100%;" : "display:flex; flex-direction:column; gap:7px; width:100%;";

    canvasEl.innerHTML = `
      <div style="margin:14px; width:calc(100% - 28px); height:calc(100% - 28px); border:2px solid var(--poster-accent); border-radius:${radius}; padding:22px 26px; display:flex; flex-direction:column; justify-content:space-between; align-items:${layout === 'left' ? 'flex-start' : 'center'}; text-align:${layout === 'left' ? 'left' : 'center'};">
        <div>
          <div style="font-size:0.7rem; font-weight:800; letter-spacing:0.2em; color:var(--poster-accent-light);">${org}</div>
          <div style="font-size:0.74rem; font-weight:700; letter-spacing:0.16em; color:var(--poster-accent); margin-top:3px;">${tag}</div>
          <h1 style="font-family:var(--font-title); font-size:2.1rem; line-height:1.1; margin-top:6px;">${title}</h1>
        </div>
        <div style="font-family:'Lora',serif; font-style:italic; font-size:0.82rem; color:var(--poster-text-muted); background:var(--poster-card-bg); border-top:1px solid var(--poster-accent); border-bottom:1px solid var(--poster-accent); padding:8px 12px; width:100%;">${verse}</div>
        <div style="display:flex; gap:10px; width:100%; justify-content:center;">
          <span style="background:var(--poster-accent); color:var(--poster-bg); font-weight:800; font-size:0.74rem; padding:5px 12px; border-radius:99px;">Orador: ${spk1}</span>
          <span style="background:var(--poster-accent); color:var(--poster-bg); font-weight:800; font-size:0.74rem; padding:5px 12px; border-radius:99px;">Orador: ${spk2}</span>
        </div>
        <div style="${gridStyle}">${sessionsHtml}</div>
        <div style="width:100%; border-top:1.5px solid var(--poster-accent); padding-top:8px; display:flex; justify-content:space-between; font-size:0.74rem; font-weight:700; color:var(--poster-accent-light);">
          <span>${date}</span>
          <span>Informes: ${phone}</span>
        </div>
      </div>`;
  }

  function fitCanvas() {
    const area = document.getElementById("previewArea");
    zoom = Math.min((area.clientWidth - 40) / canvasW, (area.clientHeight - 50) / canvasH, 1);
    document.getElementById("panZoomStage").style.transform = `scale(${zoom})`;
    document.getElementById("zLabel").textContent = `${Math.round(zoom * 100)}%`;
  }
  function updateDim() {
    canvasW = Math.max(300, Math.min(2400, parseInt(document.getElementById("customW").value, 10) || 600));
    canvasH = Math.max(300, Math.min(2400, parseInt(document.getElementById("customH").value, 10) || 800));
    canvasEl.style.width = canvasW + "px";
    canvasEl.style.height = canvasH + "px";
    document.getElementById("resBadge").textContent = `${canvasW} × ${canvasH} px`;
    fitCanvas();
    renderConference();
  }

  ["inOrg","inTag","inTitle","inVerse","inSpk1","inSpk2","inSchedule","inDate","inPhone"].forEach(id => document.getElementById(id).addEventListener("input", renderConference));
  document.getElementById("customW").addEventListener("input", updateDim);
  document.getElementById("customH").addEventListener("input", updateDim);
  modeSelect.addEventListener("change", renderConference);
  document.getElementById("bgColorInput").addEventListener("input", e => { document.documentElement.style.setProperty("--poster-bg", e.target.value); document.documentElement.style.setProperty("--poster-bg-2", e.target.value); });
  document.getElementById("goldColorInput").addEventListener("input", e => { document.documentElement.style.setProperty("--poster-accent", e.target.value); document.documentElement.style.setProperty("--poster-accent-light", e.target.value); });
  document.getElementById("zIn").addEventListener("click", () => { zoom = Math.min(2.2, zoom + 0.1); document.getElementById("panZoomStage").style.transform = `scale(${zoom})`; document.getElementById("zLabel").textContent = `${Math.round(zoom * 100)}%`; });
  document.getElementById("zOut").addEventListener("click", () => { zoom = Math.max(0.25, zoom - 0.1); document.getElementById("panZoomStage").style.transform = `scale(${zoom})`; document.getElementById("zLabel").textContent = `${Math.round(zoom * 100)}%`; });
  document.getElementById("zFit").addEventListener("click", fitCanvas);

  document.getElementById("btnPng600").addEventListener("click", () => StudioEngine.exportPng600Dpi(canvasEl, canvasW, canvasH, `conferencia-${modeSelect.value}-600DPI.png`));
  document.getElementById("btnSvg").addEventListener("click", () => {
    const s = getComputedStyle(document.documentElement);
    const sessions = parseSessions();
    const svg = `<?xml version="1.0" encoding="UTF-8"?>
<svg xmlns="http://www.w3.org/2000/svg" width="${canvasW}" height="${canvasH}" viewBox="0 0 ${canvasW} ${canvasH}">
  <rect width="${canvasW}" height="${canvasH}" fill="${s.getPropertyValue('--poster-bg').trim()}"/>
  <rect x="16" y="16" width="${canvasW-32}" height="${canvasH-32}" fill="none" stroke="${s.getPropertyValue('--poster-accent').trim()}" stroke-width="2.5"/>
  <text x="${canvasW/2}" y="68" text-anchor="middle" fill="${s.getPropertyValue('--poster-accent-light').trim()}" font-family="Arial" font-weight="bold" font-size="13">${document.getElementById("inOrg").value}</text>
  <text x="${canvasW/2}" y="130" text-anchor="middle" fill="#ffffff" font-family="Georgia" font-weight="bold" font-size="32">${document.getElementById("inTitle").value}</text>
  ${sessions.map((it, idx) => `<text x="60" y="${260 + idx * 80}" fill="#ffffff" font-family="Arial" font-weight="bold" font-size="16">${it.time} — ${it.title} (${it.sub})</text>`).join("")}
  <text x="${canvasW/2}" y="${canvasH-36}" text-anchor="middle" fill="${s.getPropertyValue('--poster-accent-light').trim()}" font-family="Arial" font-size="13">${document.getElementById("inDate").value} • ${document.getElementById("inPhone").value}</text>
</svg>`;
    StudioEngine.exportEditableSvg(svg, `conferencia-${modeSelect.value}-illustrator.svg`);
  });

  document.getElementById("saveHistBtn").addEventListener("click", () => {
    StudioEngine.pushHistory({
      file: "conferencia.php",
      moduleLabel: "Conferencias",
      title: document.getElementById("inTitle").value,
      state: { mode: modeSelect.value, tpl: tplSelect.value, canvasW, canvasH }
    });
  });

  renderTplOptions();
  StudioEngine.applyTemplate(1);
  updateDim();
  window.addEventListener("resize", fitCanvas);
</script>
</body>
</html>
