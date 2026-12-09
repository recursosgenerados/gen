<?php
$pageTitle = "Editor de Certificados y Diplomas — Estudio Gráfico PHP";
require_once __DIR__ . '/assets/header.php';

// ARRAY EXTENSIBLE DE MODOS DE CERTIFICADO (Puedes agregar tantos como desees aquí)
$certModes = [
  ['id' => 'double-gold',   'name' => '01. Diploma Clásico Doble Marco',      'tags' => 'clasico doble marco tradicional', 'frame' => 'double', 'align' => 'center'],
  ['id' => 'imperial-arch', 'name' => '02. Arco Catedral Ceremonial',         'tags' => 'arco catedral iglesia solemne',   'frame' => 'arch',   'align' => 'center'],
  ['id' => 'split-honor',   'name' => '03. Díptico con Banda Lateral',        'tags' => 'lateral banda moderno diptico',   'frame' => 'split',  'align' => 'center'],
  ['id' => 'corners-exec',  'name' => '04. Esquinas Arquitectónicas',         'tags' => 'esquinas limpio ejecutivo',       'frame' => 'corners','align' => 'center'],
  ['id' => 'swiss-minimal', 'name' => '05. Minimalista Suizo Tipográfico',    'tags' => 'suizo minimalista moderno',       'frame' => 'swiss',  'align' => 'left'],
  ['id' => 'gala-seal',     'name' => '06. Gala Oficial con Sello Central',   'tags' => 'gala sello dorado oficial',       'frame' => 'double', 'align' => 'center'],
  ['id' => 'baptism-cert',  'name' => '07. Certificado de Bautismo / Fe',     'tags' => 'bautismo iglesia fe cristiano',   'frame' => 'arch',   'align' => 'center'],
  ['id' => 'course-grad',   'name' => '08. Constancia de Curso Bíblico',      'tags' => 'curso estudio biblico graduacion','frame' => 'corners','align' => 'center'],
  ['id' => 'leadership',    'name' => '09. Reconocimiento de Liderazgo',      'tags' => 'liderazgo servicio merito',       'frame' => 'split',  'align' => 'center'],
  ['id' => 'appreciation',  'name' => '10. Mención de Gratitud Especial',     'tags' => 'gratitud mencion honor',          'frame' => 'double', 'align' => 'center']
];
?>

<div class="studio-workspace">
  <aside class="editor-panel">
    <!-- 1. BUSCADOR + SELECTOR DE MODOS DE CERTIFICADO -->
    <div class="section-group" style="border-color:rgba(212,175,55,0.45);">
      <h2><span>1. Modo de Certificado</span><span id="modeCountBadge" style="color:#f3e5ab;"><?php echo count($certModes); ?> Modos</span></h2>
      <div class="search-box-wrap">
        <svg class="search-icon" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <input type="search" id="modeSearchInput" placeholder="Buscar diseño (ej. bautismo, arco, suizo)...">
      </div>
      <div class="field">
        <select id="modeSelect">
          <?php foreach ($certModes as $m): ?>
            <option value="<?php echo $m['id']; ?>" data-tags="<?php echo $m['tags']; ?>" data-frame="<?php echo $m['frame']; ?>" data-align="<?php echo $m['align']; ?>">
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
        <input type="search" id="tplSearchInput" placeholder="Filtrar paleta (ej. marfil, azul, verde, oro)...">
      </div>
      <div class="field"><select id="templateSelect"></select></div>
      <div class="row-2">
        <div class="field"><label>Fondo</label><input type="color" id="bgColorInput" value="#f7f3eb"></div>
        <div class="field"><label>Acento</label><input type="color" id="goldColorInput" value="#8c6223"></div>
      </div>
    </div>

    <!-- 3. RESOLUCIÓN EN VIVO -->
    <div class="section-group">
      <h2><span>3. Resolución en Vivo</span><span id="resBadge" style="color:#f3e5ab;">960 × 680 px</span></h2>
      <div class="row-2">
        <div class="field"><label>Ancho (px)</label><input type="number" id="customW" value="960" min="300" max="2400"></div>
        <div class="field"><label>Alto (px)</label><input type="number" id="customH" value="680" min="300" max="2400"></div>
      </div>
    </div>

    <!-- 4. DATOS EDITABLES DEL CERTIFICADO -->
    <div class="section-group">
      <h2>4. Datos del Certificado</h2>
      <div class="row-2">
        <div class="field"><label>Institución</label><input type="text" id="inOrg" value="IGLESIA DE CRISTO - HUARAL, PERÚ"></div>
        <div class="field"><label>Encabezado</label><input type="text" id="inTag" value="CERTIFICADO DE RECONOCIMIENTO"></div>
      </div>
      <div class="field"><label>Título del Diploma</label><input type="text" id="inTitle" value="Diploma de Honor y Servicio"></div>
      <div class="field"><label>Otorgado a (Homenajeado)</label><input type="text" id="inRecipient" value="Juan Carlos Mendoza"></div>
      <div class="field"><label>Motivo / Texto Central</label><textarea id="inBody">Por su destacada participación, compromiso fiel y valioso servicio en la edificación de la obra del Señor durante la Conferencia Bíblica 2026.</textarea></div>
      <div class="row-2">
        <div class="field"><label>Firmante 1</label><input type="text" id="inSig1" value="Quent Herring"></div>
        <div class="field"><label>Cargo 1</label><input type="text" id="inRole1" value="Director del Programa"></div>
      </div>
      <div class="row-2">
        <div class="field"><label>Firmante 2</label><input type="text" id="inSig2" value="Juan Nima"></div>
        <div class="field"><label>Cargo 2</label><input type="text" id="inRole2" value="Coordinador General"></div>
      </div>
      <div class="row-2">
        <div class="field"><label>Fecha y Folio</label><input type="text" id="inDate" value="13 de diciembre de 2026 • Folio 042"></div>
        <div class="field"><label>Logo (Opcional)</label><input type="file" id="inLogo" accept="image/*"></div>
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
      <div id="poster-canvas" style="width:960px; height:680px;"></div>
    </div>
  </main>
</div>

<script src="assets/engine.js"></script>
<script>
  let canvasW = 960, canvasH = 680, zoom = 1, logoDataUrl = "";
  const canvasEl = document.getElementById("poster-canvas");
  const modeSelect = document.getElementById("modeSelect");
  const tplSelect = document.getElementById("templateSelect");

  // Poblar 120 plantillas y buscador de plantillas
  function renderTplOptions(filter = "") {
    const q = filter.toLowerCase().trim();
    const cur = tplSelect.value || 2;
    tplSelect.innerHTML = "";
    StudioEngine.TEMPLATES.filter(t => t.name.toLowerCase().includes(q)).forEach(t => {
      const o = document.createElement("option");
      o.value = t.id; o.textContent = t.name;
      if (String(t.id) === String(cur)) o.selected = true;
      tplSelect.appendChild(o);
    });
  }
  document.getElementById("tplSearchInput").addEventListener("input", e => renderTplOptions(e.target.value));
  tplSelect.addEventListener("change", e => StudioEngine.applyTemplate(e.target.value, renderCert));

  // Buscador instantáneo de modos de certificado
  const allModeOptions = Array.from(modeSelect.options);
  document.getElementById("modeSearchInput").addEventListener("input", (e) => {
    const q = e.target.value.toLowerCase().trim();
    modeSelect.innerHTML = "";
    const filtered = allModeOptions.filter(opt => (opt.textContent + " " + opt.dataset.tags).toLowerCase().includes(q));
    filtered.forEach(opt => modeSelect.appendChild(opt));
    document.getElementById("modeCountBadge").textContent = `${filtered.length} Modos`;
    if (filtered.length) renderCert();
  });

  function getFields() {
    return {
      org: document.getElementById("inOrg").value,
      tag: document.getElementById("inTag").value,
      title: document.getElementById("inTitle").value,
      recipient: document.getElementById("inRecipient").value,
      body: document.getElementById("inBody").value,
      sig1: document.getElementById("inSig1").value,
      role1: document.getElementById("inRole1").value,
      sig2: document.getElementById("inSig2").value,
      role2: document.getElementById("inRole2").value,
      date: document.getElementById("inDate").value
    };
  }

  function renderCert() {
    const f = getFields();
    const opt = modeSelect.options[modeSelect.selectedIndex];
    const frameType = opt ? opt.dataset.frame : "double";
    const align = opt ? opt.dataset.align : "center";

    const logoHtml = logoDataUrl
      ? `<img src="${logoDataUrl}" style="width:52px; height:52px; object-fit:contain;">`
      : `<svg width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="var(--poster-accent)" stroke-width="1.8"><path d="M12 2v20M7 7h10M5 22h14M7 22v-8l5-3 5 3v8"/></svg>`;

    if (frameType === "split") {
      canvasEl.innerHTML = `
        <div style="display:grid; grid-template-columns:34% 66%; width:100%; height:100%;">
          <div style="background:var(--poster-bg-2); border-right:4px solid var(--poster-accent); padding:28px 18px; display:flex; flex-direction:column; justify-content:space-between; align-items:center; text-align:center;">
            ${logoHtml}
            <div style="font-size:0.7rem; font-weight:800; letter-spacing:0.18em; color:var(--poster-accent-light);">${f.org}</div>
            <div style="width:74px; height:74px; border-radius:50%; background:var(--poster-accent); color:var(--poster-bg); font-family:'Cinzel',serif; font-weight:800; font-size:0.74rem; display:flex; align-items:center; justify-content:center; box-shadow:0 0 0 4px var(--poster-bg-2), 0 0 0 6px var(--poster-accent);">SELLO<br>OFICIAL</div>
            <div style="font-size:0.72rem; color:var(--poster-text-muted);">${f.date}</div>
          </div>
          <div style="padding:32px 36px; display:flex; flex-direction:column; justify-content:space-between; align-items:center; text-align:center;">
            <div style="font-size:0.74rem; font-weight:800; letter-spacing:0.22em; color:var(--poster-accent);">${f.tag}</div>
            <h1 style="font-family:var(--font-title); font-size:2.1rem; line-height:1.1;">${f.title}</h1>
            <div style="font-size:0.84rem; color:var(--poster-text-muted); font-style:italic;">Otorgado con distinción a:</div>
            <div style="font-family:'Great Vibes',cursive; font-size:3rem; color:var(--poster-accent-light); border-bottom:1.5px solid var(--poster-accent); padding:0 24px;">${f.recipient}</div>
            <p style="font-size:0.86rem; line-height:1.45; max-width:90%;">${f.body}</p>
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:24px; width:100%;">
              <div><div style="border-top:1.5px solid var(--poster-accent); padding-top:5px; font-weight:700; font-size:0.8rem;">${f.sig1}</div><div style="font-size:0.68rem; color:var(--poster-text-muted);">${f.role1}</div></div>
              <div><div style="border-top:1.5px solid var(--poster-accent); padding-top:5px; font-weight:700; font-size:0.8rem;">${f.sig2}</div><div style="font-size:0.68rem; color:var(--poster-text-muted);">${f.role2}</div></div>
            </div>
          </div>
        </div>`;
      return;
    }

    const borderCss = frameType === "arch"
      ? "border:2.5px solid var(--poster-accent); border-radius:260px 260px 12px 12px;"
      : "border:2px solid var(--poster-accent); box-shadow:inset 0 0 0 5px var(--poster-bg), inset 0 0 0 6.5px var(--poster-accent);";

    canvasEl.innerHTML = `
      <div style="margin:16px; width:calc(100% - 32px); height:calc(100% - 32px); ${borderCss} padding:26px 42px; display:flex; flex-direction:column; justify-content:space-between; align-items:${align === 'left' ? 'flex-start' : 'center'}; text-align:${align};">
        <div style="display:flex; flex-direction:column; align-items:${align === 'left' ? 'flex-start' : 'center'}; gap:5px;">
          ${logoHtml}
          <div style="font-size:0.74rem; font-weight:800; letter-spacing:0.25em; color:var(--poster-accent-light);">${f.org}</div>
          <div style="font-size:0.76rem; font-weight:700; letter-spacing:0.18em; color:var(--poster-accent);">${f.tag}</div>
        </div>
        <h1 style="font-family:var(--font-title); font-size:2.35rem; line-height:1.1;">${f.title}</h1>
        <div style="font-size:0.85rem; color:var(--poster-text-muted); font-style:italic;">Se confiere el presente reconocimiento a:</div>
        <div style="font-family:'Great Vibes',cursive; font-size:3.2rem; color:var(--poster-accent-light); border-bottom:1.5px solid var(--poster-accent); padding:0 28px;">${f.recipient}</div>
        <p style="font-size:0.88rem; line-height:1.45; max-width:86%;">${f.body}</p>
        <div style="display:grid; grid-template-columns:1fr auto 1fr; align-items:end; gap:20px; width:100%;">
          <div style="text-align:center;"><div style="border-top:1.5px solid var(--poster-accent); padding-top:5px; font-weight:700; font-size:0.8rem;">${f.sig1}</div><div style="font-size:0.68rem; color:var(--poster-text-muted);">${f.role1}</div></div>
          <div style="width:66px; height:66px; border-radius:50%; background:var(--poster-accent); color:var(--poster-bg); font-family:'Cinzel',serif; font-weight:800; font-size:0.7rem; display:flex; align-items:center; justify-content:center; box-shadow:0 0 0 3px var(--poster-bg), 0 0 0 5px var(--poster-accent);">OFICIAL</div>
          <div style="text-align:center;"><div style="border-top:1.5px solid var(--poster-accent); padding-top:5px; font-weight:700; font-size:0.8rem;">${f.sig2}</div><div style="font-size:0.68rem; color:var(--poster-text-muted);">${f.role2}</div></div>
        </div>
        <div style="font-size:0.72rem; color:var(--poster-accent-light); letter-spacing:0.1em;">${f.date}</div>
      </div>`;
  }

  // Resolución en vivo y Zoom
  function fitCanvas() {
    const area = document.getElementById("previewArea");
    zoom = Math.min((area.clientWidth - 40) / canvasW, (area.clientHeight - 50) / canvasH, 1);
    document.getElementById("panZoomStage").style.transform = `scale(${zoom})`;
    document.getElementById("zLabel").textContent = `${Math.round(zoom * 100)}%`;
  }
  function updateDim() {
    canvasW = Math.max(300, Math.min(2400, parseInt(document.getElementById("customW").value, 10) || 960));
    canvasH = Math.max(300, Math.min(2400, parseInt(document.getElementById("customH").value, 10) || 680));
    canvasEl.style.width = canvasW + "px";
    canvasEl.style.height = canvasH + "px";
    document.getElementById("resBadge").textContent = `${canvasW} × ${canvasH} px`;
    fitCanvas();
    renderCert();
  }
  document.getElementById("customW").addEventListener("input", updateDim);
  document.getElementById("customH").addEventListener("input", updateDim);
  document.getElementById("zIn").addEventListener("click", () => { zoom = Math.min(2.2, zoom + 0.1); document.getElementById("panZoomStage").style.transform = `scale(${zoom})`; document.getElementById("zLabel").textContent = `${Math.round(zoom * 100)}%`; });
  document.getElementById("zOut").addEventListener("click", () => { zoom = Math.max(0.25, zoom - 0.1); document.getElementById("panZoomStage").style.transform = `scale(${zoom})`; document.getElementById("zLabel").textContent = `${Math.round(zoom * 100)}%`; });
  document.getElementById("zFit").addEventListener("click", fitCanvas);

  // Listeners en vivo
  ["inOrg","inTag","inTitle","inRecipient","inBody","inSig1","inRole1","inSig2","inRole2","inDate"].forEach(id => {
    document.getElementById(id).addEventListener("input", renderCert);
  });
  modeSelect.addEventListener("change", renderCert);
  document.getElementById("bgColorInput").addEventListener("input", e => { document.documentElement.style.setProperty("--poster-bg", e.target.value); document.documentElement.style.setProperty("--poster-bg-2", e.target.value); });
  document.getElementById("goldColorInput").addEventListener("input", e => { document.documentElement.style.setProperty("--poster-accent", e.target.value); document.documentElement.style.setProperty("--poster-accent-light", e.target.value); });
  document.getElementById("inLogo").addEventListener("change", e => {
    const f = e.target.files[0]; if (!f) return;
    const r = new FileReader(); r.onload = ev => { logoDataUrl = ev.target.result; renderCert(); }; r.readAsDataURL(f);
  });

  // Descarga PNG 600 DPI y SVG Vectorial Editable
  document.getElementById("btnPng600").addEventListener("click", () => {
    StudioEngine.exportPng600Dpi(canvasEl, canvasW, canvasH, `certificado-${modeSelect.value}-600DPI.png`);
  });

  document.getElementById("btnSvg").addEventListener("click", () => {
    const f = getFields();
    const s = getComputedStyle(document.documentElement);
    const bg1 = s.getPropertyValue("--poster-bg").trim();
    const bg2 = s.getPropertyValue("--poster-bg-2").trim();
    const acc = s.getPropertyValue("--poster-accent").trim();
    const accL = s.getPropertyValue("--poster-accent-light").trim();
    const txt = s.getPropertyValue("--poster-text").trim();
    const cx = canvasW / 2;

    const svg = `<?xml version="1.0" encoding="UTF-8"?>
<svg xmlns="http://www.w3.org/2000/svg" width="${canvasW}" height="${canvasH}" viewBox="0 0 ${canvasW} ${canvasH}">
  <defs><linearGradient id="bgGrad" x1="0%" y1="0%" x2="100%" y2="100%"><stop offset="0%" stop-color="${bg1}"/><stop offset="100%" stop-color="${bg2}"/></linearGradient></defs>
  <g id="Capa_Fondo"><rect width="${canvasW}" height="${canvasH}" fill="url(#bgGrad)"/><rect x="18" y="18" width="${canvasW-36}" height="${canvasH-36}" fill="none" stroke="${acc}" stroke-width="2.5"/></g>
  <g id="Capa_Textos_Editables">
    <text x="${cx}" y="80" text-anchor="middle" fill="${accL}" font-family="Arial" font-weight="bold" font-size="14" letter-spacing="3">${f.org}</text>
    <text x="${cx}" y="112" text-anchor="middle" fill="${acc}" font-family="Arial" font-weight="bold" font-size="13" letter-spacing="2">${f.tag}</text>
    <text x="${cx}" y="180" text-anchor="middle" fill="${txt}" font-family="Georgia" font-weight="bold" font-size="38">${f.title}</text>
    <text x="${cx}" y="310" text-anchor="middle" fill="${accL}" font-family="Georgia" font-style="italic" font-size="48">${f.recipient}</text>
    <line x1="${cx-200}" y1="325" x2="${cx+200}" y2="325" stroke="${acc}" stroke-width="2"/>
    <text x="${cx}" y="385" text-anchor="middle" fill="${txt}" font-family="Arial" font-size="15">${f.body}</text>
  </g>
  <g id="Capa_Firmas">
    <line x1="120" y1="${canvasH-115}" x2="340" y2="${canvasH-115}" stroke="${acc}" stroke-width="1.5"/>
    <text x="230" y="${canvasH-92}" text-anchor="middle" fill="${txt}" font-family="Arial" font-weight="bold" font-size="14">${f.sig1}</text>
    <text x="230" y="${canvasH-74}" text-anchor="middle" fill="${accL}" font-family="Arial" font-size="11">${f.role1}</text>
    <circle cx="${cx}" cy="${canvasH-110}" r="34" fill="${acc}"/>
    <line x1="${canvasW-340}" y1="${canvasH-115}" x2="${canvasW-120}" y2="${canvasH-115}" stroke="${acc}" stroke-width="1.5"/>
    <text x="${canvasW-230}" y="${canvasH-92}" text-anchor="middle" fill="${txt}" font-family="Arial" font-weight="bold" font-size="14">${f.sig2}</text>
    <text x="${canvasW-230}" y="${canvasH-74}" text-anchor="middle" fill="${accL}" font-family="Arial" font-size="11">${f.role2}</text>
    <text x="${cx}" y="${canvasH-32}" text-anchor="middle" fill="${accL}" font-family="Arial" font-size="12">${f.date}</text>
  </g>
</svg>`;
    StudioEngine.exportEditableSvg(svg, `certificado-${modeSelect.value}-illustrator.svg`);
  });

  // Guardar y Restaurar desde el Historial Global
  document.getElementById("saveHistBtn").addEventListener("click", () => {
    const f = getFields();
    StudioEngine.pushHistory({
      file: "certificado.php",
      moduleLabel: "Certificados",
      title: `${f.title} — ${f.recipient}`,
      state: { mode: modeSelect.value, tpl: tplSelect.value, canvasW, canvasH, fields: f }
    });
  });

  // Verificar si viene ?restore=ID desde index.php
  const restoreId = new URLSearchParams(window.location.search).get("restore");
  renderTplOptions();
  if (restoreId) {
    const item = StudioEngine.getHistory().find(x => String(x.id) === String(restoreId));
    if (item && item.state) {
      modeSelect.value = item.state.mode;
      tplSelect.value = item.state.tpl;
      StudioEngine.applyTemplate(item.state.tpl);
      document.getElementById("customW").value = item.state.canvasW;
      document.getElementById("customH").value = item.state.canvasH;
      const map = { org:"inOrg", tag:"inTag", title:"inTitle", recipient:"inRecipient", body:"inBody", sig1:"inSig1", role1:"inRole1", sig2:"inSig2", role2:"inRole2", date:"inDate" };
      Object.entries(map).forEach(([k, el]) => { if (item.state.fields[k] !== undefined) document.getElementById(el).value = item.state.fields[k]; });
    }
  } else {
    StudioEngine.applyTemplate(2);
  }
  updateDim();
  window.addEventListener("resize", fitCanvas);
</script>
</body>
</html>
