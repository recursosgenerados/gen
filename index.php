<?php
$pageTitle = "Estudio Gráfico Modular — Portal Principal";
require_once __DIR__ . '/assets/header.php';

// Catálogo de módulos independientes
$catalog = [
  [
    'file' => 'certificado.php',
    'title' => 'Certificados y Diplomas',
    'desc' => '20+ modos de diplomas, reconocimientos, firmas dobles, sellos dorados y exportación vectorial.',
    'size' => '960 × 680 px',
    'tags' => 'diploma honor reconocimiento firma sello merito'
  ],
  [
    'file' => 'separadores.php',
    'title' => 'Separadores de Libros',
    'desc' => '20+ diseños verticales de marcapáginas bíblicos, promesas, calendarios de lectura y versículos.',
    'size' => '360 × 960 px',
    'tags' => 'marcapaginas versiculo lectura biblia vertical'
  ],
  [
    'file' => 'conferencia.php',
    'title' => 'Conferencias y Programas',
    'desc' => '20+ diseños con fotos de predicadores invitados, horarios por días, cronogramas y eventos.',
    'size' => '600 × 800 px',
    'tags' => 'evento predicador horario programa iglesia'
  ],
  [
    'file' => 'flyers.php',
    'title' => 'Flyers y Afiches',
    'desc' => '20+ composiciones promocionales, vigilia, campañas, cultos especiales y anuncios.',
    'size' => '600 × 800 px',
    'tags' => 'afiche promocion vigilia campaña anuncio'
  ],
  [
    'file' => 'cuadros.php',
    'title' => 'Cuadros y Versículos Enmarcados',
    'desc' => '20+ estilos de galería, arco catedral, tipografía editorial y láminas decorativas.',
    'size' => '700 × 900 px',
    'tags' => 'lamina decoracion promesa hogar texto biblico'
  ]
];
?>

<main style="flex:1; overflow-y:auto; padding:28px 24px; max-width:1180px; margin:0 auto; width:100%;">
  <div style="display:flex; flex-direction:column; gap:18px;">
    <div style="display:flex; flex-wrap:wrap; justify-content:space-between; align-items:center; gap:14px; border-bottom:1px solid var(--border-ui); padding-bottom:16px;">
      <div>
        <h1 style="font-size:1.45rem; color:#f3e5ab;">Estudio Gráfico Modular</h1>
        <p style="font-size:0.84rem; color:var(--text-muted); margin-top:4px;">Selecciona un módulo independiente o busca un diseño específico. Cada módulo incluye sus propios diseños editables, 120 plantillas, PNG 600 DPI y SVG para Illustrator.</p>
      </div>
      <div class="search-box-wrap" style="width:320px; max-width:100%;">
        <svg class="search-icon" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <input type="search" id="globalModuleSearch" placeholder="Buscar formato o estilo (ej. diploma, versículo)..." style="background:#121929; border:1px solid var(--border-ui); color:#fff; padding:9px 12px 9px 32px; border-radius:8px; width:100%;">
      </div>
    </div>

    <!-- Tarjetas de Módulos PHP Independientes -->
    <div id="modulesGrid" style="display:grid; grid-template-columns:repeat(auto-fill, minmax(310px, 1fr)); gap:14px;">
      <?php foreach ($catalog as $mod): ?>
        <div class="section-group module-card" data-search="<?php echo strtolower($mod['title'] . ' ' . $mod['desc'] . ' ' . $mod['tags']); ?>" style="justify-content:space-between; padding:18px;">
          <div>
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
              <span style="font-size:0.7rem; background:rgba(212,175,55,0.16); color:#f3e5ab; padding:3px 9px; border-radius:99px; font-weight:700;"><?php echo $mod['size']; ?></span>
              <span style="font-size:0.7rem; color:#94a3b8;"><?php echo $mod['file']; ?></span>
            </div>
            <h3 style="font-size:1.05rem; color:#fff; margin-bottom:6px;"><?php echo $mod['title']; ?></h3>
            <p style="font-size:0.8rem; color:var(--text-muted); line-height:1.45;"><?php echo $mod['desc']; ?></p>
          </div>
          <a href="<?php echo $mod['file']; ?>" class="btn-ui btn-gold" style="text-decoration:none; margin-top:12px;">Abrir Editor Modular →</a>
        </div>
      <?php endforeach; ?>
    </div>

    <!-- Historial Global Unificado -->
    <div class="section-group" style="margin-top:10px; padding:18px;">
      <h2>
        <span>Historial Global de Diseños Guardados</span>
        <span id="globalHistCount" style="color:#f3e5ab;">0</span>
      </h2>
      <div id="globalHistoryList" style="display:grid; grid-template-columns:repeat(auto-fill, minmax(290px, 1fr)); gap:10px;"></div>
    </div>
  </div>
</main>

<script src="assets/engine.js"></script>
<script>
  // Buscador instantáneo de módulos en portada
  document.getElementById("globalModuleSearch").addEventListener("input", (e) => {
    const q = e.target.value.toLowerCase().trim();
    document.querySelectorAll(".module-card").forEach(card => {
      card.style.display = card.dataset.search.includes(q) ? "flex" : "none";
    });
  });

  // Renderizar historial global con redirección directa al archivo PHP correspondiente
  function renderGlobalHistory() {
    const list = StudioEngine.getHistory();
    document.getElementById("globalHistCount").textContent = list.length;
    const box = document.getElementById("globalHistoryList");
    if (!list.length) {
      box.innerHTML = `<p style="font-size:0.78rem; color:#94a3b8;">Aún no has guardado diseños. Abre cualquier módulo y presiona "Guardar en Historial".</p>`;
      return;
    }
    box.innerHTML = list.map(item => `
      <div style="background:rgba(9,13,22,0.7); border:1px solid var(--border-ui); border-radius:8px; padding:10px 12px; display:flex; justify-content:space-between; align-items:center; gap:8px;">
        <div style="min-width:0;">
          <div style="font-size:0.82rem; font-weight:700; color:#fff; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">${item.title}</div>
          <div style="font-size:0.7rem; color:#94a3b8;">${item.moduleLabel} • ${item.date}</div>
        </div>
        <div style="display:flex; gap:5px;">
          <a href="${item.file}?restore=${item.id}" class="btn-ui btn-hist" style="padding:6px 10px; text-decoration:none; font-size:0.72rem;">Abrir</a>
          <button type="button" onclick="deleteGlobalItem(${item.id})" style="background:rgba(239,68,68,0.18); border:1px solid #ef4444; color:#fca5a5; border-radius:6px; padding:0 8px; cursor:pointer;">✕</button>
        </div>
      </div>
    `).join("");
  }

  window.deleteGlobalItem = (id) => {
    StudioEngine.removeHistory(id);
    renderGlobalHistory();
  };

  renderGlobalHistory();
</script>
</body>
</html>
