<?php
// eod-tablero-final.php
// Tablero EOD: imágenes + videos, modal con thumbnails fijo abajo (center-bottom),
// zoom/pan/rotate, drag&drop reorder, span toggle, lazyload, persistencia y reset.

include '../include/sqlsrv-debug.php';
if (!$con) {
    die("Error de conexión: " . print_r(sqlsrv_errors(), true));
}

// Obtener datos básicos
$ubicaciones = []; $turnos = []; $cuadrillas = [];
$resUb = sqlsrv_query($con, "SELECT IdUbicacion, Ubicacion FROM EODUbicaciones ORDER BY Ubicacion");
while ($r = sqlsrv_fetch_array($resUb, SQLSRV_FETCH_ASSOC)) $ubicaciones[] = $r;
$resTurno = sqlsrv_query($con, "SELECT IdTurno, Turno FROM EODTurnos ORDER BY Turno");
while ($r = sqlsrv_fetch_array($resTurno, SQLSRV_FETCH_ASSOC)) $turnos[] = $r;

$idUbicacionSel = isset($_GET['ubicacion']) ? (int)$_GET['ubicacion'] : 0;
$idCuadrillaSel = isset($_GET['cuadrilla']) ? (int)$_GET['cuadrilla'] : 0;
$idTurnoSel     = isset($_GET['turno']) ? (int)$_GET['turno'] : 0;

if ($idUbicacionSel) {
    $resCua = sqlsrv_query($con, "SELECT IdCuadrilla, Cuadrilla FROM EODCuadrillas WHERE IdUbicacion = ? ORDER BY Cuadrilla", [$idUbicacionSel]);
    while ($r = sqlsrv_fetch_array($resCua, SQLSRV_FETCH_ASSOC)) $cuadrillas[] = $r;
}

// Obtener contenidos (1..9)
$placeholder = '../assets/images/null.png';
$contenidos = array_fill(1, 9, ['src' => $placeholder, 'type' => 'img']);
$sql = "SELECT NumImg, Imagen
        FROM (
          SELECT *, ROW_NUMBER() OVER (PARTITION BY NumImg ORDER BY FechaRegistro DESC) AS rn
          FROM EODTablero
          WHERE 1=1";
$params = [];
if ($idUbicacionSel) { $sql .= " AND UbicacionF = ?"; $params[] = $idUbicacionSel; }
if ($idCuadrillaSel) { $sql .= " AND Cuadrilla = ?"; $params[] = $idCuadrillaSel; }
if ($idTurnoSel) { $sql .= " AND Turno = ?"; $params[] = $idTurnoSel; }
$sql .= ") AS ranked WHERE rn = 1 AND NumImg BETWEEN 1 AND 9";
$stmt = sqlsrv_query($con, $sql, $params);
if ($stmt !== false) {
    while ($r = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        $num = (int)$r['NumImg'];
        $src = $r['Imagen'];
        if (!empty($src)) {
            $type = preg_match('/\.(mp4|webm|ogg)$/i', $src) ? 'video' : 'img';
            $contenidos[$num] = ['src' => $src, 'type' => $type];
        }
    }
}
?>
<!doctype html>
<html lang="es">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>ADM Calidad Central | EOD</title>
  <link rel="icon" href="../assets/images/matraz.png">
  <style>
  :root {
    --accent: #f58d37;
    --bg: #ffffff;
    --gap: 8px;
    --nav-h: 64px;
    --cell-min: 110px;
    --radius: 10px;
    --shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
    --muted: #707c80;
  }

  /* Reset + body */
  * {
    box-sizing: border-box
  }

  a {
    color: inherit;
    /* Hereda el color del texto del contenedor */
    text-decoration: none;
    /* Quita el subrayado */
  }

  a:hover {
    text-decoration: underline;
    /* Opcional: subraya solo al pasar el mouse */
  }

  html,
  body {
    height: 100%;
    margin: 0;
    font-family: Inter, Segoe UI, Roboto, Arial, sans-serif;
    background: var(--bg);
    color: #222
  }

  /* NAVBAR */
  .navbar {
    height: var(--nav-h);
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 18px;
    background: linear-gradient(90deg, var(--accent) 0%, #ef7f2b 100%);
    color: #fff;
    box-shadow: var(--shadow);
  }

  .brand {
    display: flex;
    align-items: center;
    gap: 12px
  }

  .brand img {
    height: 40px
  }

  .brand .title {
    font-weight: 700;
    font-size: 16px
  }

  .controls {
    display: flex;
    align-items: center;
    gap: 10px
  }

  /* modern selects */
  .fancy-select {
    -webkit-appearance: none;
    -moz-appearance: none;
    appearance: none;
    background: #fff;
    border-radius: 999px;
    padding: 8px 14px;
    font-size: 14px;
    border: 1px solid rgba(0, 0, 0, 0.08);
    min-width: 140px;
    background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="12" height="7"><path fill="%23f58d37" d="M6 7L0 0h12z"/></svg>');
    background-repeat: no-repeat;
    background-position: calc(100% - 12px) center;
    background-size: 12px 7px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
    cursor: pointer;
  }

  .fancy-select:focus {
    outline: none;
    box-shadow: 0 4px 18px rgba(245, 141, 55, 0.18)
  }

  /* toolbar small buttons */
  .btn {
    background: #fff;
    border-radius: 999px;
    padding: 8px 12px;
    border: 0;
    font-weight: 600;
    color: #333;
    cursor: pointer;
    box-shadow: 0 3px 10px rgba(0, 0, 0, 0.06)
  }

  .btn.ghost {
    background: transparent;
    color: #fff;
    border: 1px solid rgba(255, 255, 255, 0.14)
  }

  /* GRID */
  .wrap {
    padding: 12px 14px
  }

  .grid {
    display: grid;
    gap: var(--gap);
    grid-template-columns: repeat(3, 1fr);
    grid-auto-rows: minmax(140px, 1fr);
    height: calc(100vh - var(--nav-h) - 26px);
  }

  /* cell */
  .cell {
    background: #fff;
    border-radius: var(--radius);
    border: 1px solid rgba(0, 0, 0, 0.06);
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
    min-width: var(--cell-min);
    min-height: var(--cell-min);
    transition: transform .18s ease, box-shadow .18s ease;
  }

  .cell:hover {
    transform: translateY(-4px);
    box-shadow: var(--shadow)
  }

  /* media */
  .media {
    width: 100%;
    height: 100%;
    object-fit: contain;
    display: block;
    pointer-events: none;
    user-select: none;
    transition: transform .12s ease;
  }

  /* index badge */
  .index-badge {
    position: absolute;
    left: 10px;
    top: 10px;
    background: rgba(0, 0, 0, 0.55);
    color: #fff;
    padding: 6px 8px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 600;
    z-index: 5;
  }

  /* play badge for videos */
  .play-badge {
    position: absolute;
    right: 10px;
    top: 10px;
    background: rgba(0, 0, 0, 0.45);
    color: #fff;
    padding: 5px 8px;
    border-radius: 8px;
    font-size: 12px
  }

  /* resizer handle */
  .resizer {
    position: absolute;
    right: 8px;
    bottom: 8px;
    width: 34px;
    height: 24px;
    background: rgba(0, 0, 0, 0.06);
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: grab;
    font-size: 12px;
    color: var(--muted);
  }

  .resizer:active {
    cursor: grabbing
  }

  /* span2 style */
  .cell.span2 {
    grid-column: span 2;
    grid-row: span 2;
    z-index: 2;
    transform: scale(1.01)
  }

  /* dragging */
  .cell.dragging {
    opacity: 0.5;
    transform: scale(.98);
  }


  /* MODAL overlay */
  .modal {
    position: fixed;
    left: 0;
    top: 0;
    right: 0;
    bottom: 0;
    display: none;
    align-items: center;
    justify-content: center;
    background: rgba(0, 0, 0, 0.72);
    z-index: 9999;
    padding: 18px;
  }

  /* modal tamaño fijo */
  .modal .box {
    width: 900px;
    height: 700px;
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 14px 40px rgba(0, 0, 0, 0.45);
    overflow: hidden;
  }

  .modal .close {
    position: absolute;
    right: 12px;
    top: 10px;
    font-size: 26px;
    color: #333;
    background: transparent;
    border: none;
    cursor: pointer;
    z-index: 10;
  }

  .modal .nav {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    color: #F08F0A;
    font-size: 40px;
    cursor: pointer;
    user-select: none;
    z-index: 5
  }

  .modal .nav.left {
    left: 14px
  }

  .modal .nav.right {
    right: 14px
  }

  /* contenido dentro del modal */
  .modal-media {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain;
    display: block;
  }

  /* barra de miniaturas */
  .modal-thumbs {
    position: fixed;
    left: 50%;
    transform: translateX(-50%);
    bottom: 18px;
    z-index: 10001;
    display: flex;
    gap: 10px;
    padding: 8px 10px;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.95);
    box-shadow: var(--shadow);
    align-items: center;
  }

  .thumb {
    width: 84px;
    height: 56px;
    border-radius: 8px;
    object-fit: cover;
    cursor: pointer;
    border: 3px solid transparent
  }

  .thumb.active {
    border-color: var(--accent)
  }

  /* controles del modal abajo y centrados */
  .modal-controls {
    position: absolute;
    left: 50%;
    transform: translateX(-50%);
    bottom: 16px;
    display: flex;
    gap: 8px;
    z-index: 6;

  }

  /* responsive */
  @media (max-width:900px) {
    .grid {
      grid-template-columns: repeat(2, 1fr);
      grid-auto-rows: minmax(120px, 1fr)
    }

    .thumb {
      width: 64px;
      height: 44px
    }

    .modal .box {
      width: 90%;
      height: 70%;
    }
  }

  @media (max-width:520px) {
    .grid {
      grid-template-columns: 1fr;
      grid-auto-rows: 180px
    }

    .modal .nav {
      font-size: 32px
    }

    .thumb {
      width: 52px;
      height: 38px
    }

    .modal .box {
      width: 95%;
      height: 65%;
    }
  }
  </style>
</head>

<body>

  <!-- NAVBAR: selects modern -->
  <div class="navbar">
    <div class="brand">
      <img src="../assets/images/eod.png" alt="EOD">
      <div>
        <a href="../secure/">
          <div class="title">ADM Calidad Central
          </div>
        </a>
        <div style="font-size:12px;opacity:.95">Tablero EOD — Designed by TI Operaciones Acería Celaya.
        </div>
      </div>
    </div>

    <div class="controls">
      <select class="fancy-select" id="filterUbicacion" onchange="changeFilter('ubicacion', this.value)">
        <option value="">Ubicación</option>
        <?php foreach($ubicaciones as $u): ?>
        <option value="<?= $u['IdUbicacion'] ?>" <?= ($idUbicacionSel== $u['IdUbicacion']) ? 'selected' : '' ?>>
          <?= htmlspecialchars($u['Ubicacion']) ?></option>
        <?php endforeach; ?>
      </select>

      <select class="fancy-select" id="filterCuadrilla" onchange="changeFilter('cuadrilla', this.value)">
        <option value="">Cuadrilla</option>
        <?php foreach($cuadrillas as $c): ?>
        <option value="<?= $c['IdCuadrilla'] ?>" <?= ($idCuadrillaSel== $c['IdCuadrilla']) ? 'selected' : '' ?>>
          <?= htmlspecialchars($c['Cuadrilla']) ?></option>
        <?php endforeach; ?>
      </select>

      <select class="fancy-select" id="filterTurno" onchange="changeFilter('turno', this.value)">
        <option value="">Turno</option>
        <?php foreach($turnos as $t): ?>
        <option value="<?= $t['IdTurno'] ?>" <?= ($idTurnoSel== $t['IdTurno']) ? 'selected' : '' ?>>
          <?= htmlspecialchars($t['Turno']) ?></option>
        <?php endforeach; ?>
      </select>

      <button class="btn" id="resetBtn" title="Restaurar tablero al estado original">Reset</button>
      <select class="fancy-select" id="viewMode" onchange="setViewMode(this.value)" title="Cambiar vista">
        <option value="grid">3x3</option>
        <option value="large">1 grande + 8</option>
        <option value="list">Lista</option>
      </select>
    </div>
  </div>

  <!-- GRID -->
  <div class="wrap">
    <div class="grid" id="grid">
      <?php for ($i = 1; $i <= 9; $i++): 
        $c = $contenidos[$i];
        $src = htmlspecialchars($c['src']);
        $type = $c['type'];
    ?>
      <div class="cell" draggable="true" data-id="<?= $i ?>">
        <div class="index-badge"><?= $i ?></div>

        <?php if ($type === 'video'): ?>
        <video class="media lazy" data-src="<?= $src ?>" muted loop playsinline preload="metadata"></video>
        <div class="play-badge">Vídeo</div>
        <?php else: ?>
        <img class="media lazy" data-src="<?= $src ?>" alt="Contenido <?= $i ?>">
        <?php endif; ?>

        <div class="resizer" title="Doble clic: estirar/reducir">▣</div>
      </div>
      <?php endfor; ?>
    </div>
  </div>

  <!-- MODAL (hidden) -->
  <div class="modal" id="modal" aria-hidden="true">
    <div class="box" role="dialog" aria-modal="true" style="position: relative;">
      <button class="close" id="modalClose" aria-label="Cerrar">✕</button>
      <div class="nav left" id="modalPrev">&#10094;</div>
      <div class="nav right" id="modalNext">&#10095;</div>

      <div id="modalHolder"
        style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;padding:18px">
        <!-- media cloned here -->
      </div>

      <div class="modal-controls" id="modalControls" style="left:auto; right:18px; bottom:18px;">
        <button class="btn" id="rotateBtn" title="Rotar 90°">Rotar</button>
        <button class="btn" id="fitBtn" title="Ajustar">Ajustar</button>
        <button class="btn" id="playPauseSlide" title="Slideshow">Play</button>
        <select id="slideInterval" class="fancy-select" style="min-width:90px">
          <option value="3000">3s</option>
          <option value="5000" selected>5s</option>
          <option value="8000">8s</option>
        </select>

        <!-- Botón pantalla completa -->
        <button class="btn" id="fullscreenBtn" title="Pantalla Completa" style="min-width: 140px;">
          <i class="fas fa-expand" style="margin-right: 6px;"></i> Pantalla Completa
        </button>
      </div>
    </div>
  </div>


  <!-- thumbnails fixed bottom center -->
  <div id="modalThumbs" class="modal-thumbs" style="display:none"></div>

  <script>
  /* ------------------------
   Variables y keys
   ------------------------ */
  const grid = document.getElementById('grid');
  let initialGridHTML = grid.innerHTML; // estado inicial (para reset)
  const orderKey = 'eod_order_v3';
  const spansKey = 'eod_spans_v3';
  const viewKey = 'eod_view_v3';

  let lazyObserver = null;
  let currentModalIndex = 0;
  let slideshowTimer = null;
  let isSlideshowPlaying = false;
  let rotateDeg = 0;
  let modalImgState = {
    scale: 1,
    panX: 0,
    panY: 0,
    panning: false,
    startX: 0,
    startY: 0
  };

  /* ------------------------
     Helpers: URL param update
     ------------------------ */
  function changeFilter(name, value) {
    const url = new URL(window.location);
    if (!value) url.searchParams.delete(name);
    else url.searchParams.set(name, value);
    // preserve other filters - already handled by URL API
    window.location = url.toString();
  }

  /* ------------------------
     Lazy load (images + videos)
     ------------------------ */
  function initLazyLoad() {
    // disconnect previous observer if exists
    if (lazyObserver) {
      lazyObserver.disconnect();
      lazyObserver = null;
    }

    const lazyEls = grid.querySelectorAll('.lazy');
    lazyObserver = new IntersectionObserver((entries) => {
      entries.forEach(en => {
        const el = en.target;
        if (en.isIntersecting) {
          const src = el.dataset.src;
          if (!src) return;
          if (el.tagName === 'IMG') {
            el.src = src;
          } else if (el.tagName === 'VIDEO') {
            if (!el.src) {
              el.src = src;
              el.load();
              el.muted = true;
              el.loop = true;
              el.playsInline = true;
              el.play().catch(() => {
                /* autoplay may be blocked until user interacts */
              });
            }
          }
          lazyObserver.unobserve(el);
        }
      });
    }, {
      root: null,
      rootMargin: '200px',
      threshold: 0.15
    });

    lazyEls.forEach(e => lazyObserver.observe(e));
  }

  /* ------------------------
     Drag & Drop reorder
     ------------------------ */
  function initDragDrop() {
    let dragged = null;

    grid.addEventListener('dragstart', (e) => {
      const cell = e.target.closest('.cell');
      if (!cell) return;
      dragged = cell;
      e.dataTransfer.effectAllowed = 'move';
      // allow styling slightly after drag start
      setTimeout(() => dragged.classList.add('dragging'), 10);
    });

    grid.addEventListener('dragend', (e) => {
      if (dragged) dragged.classList.remove('dragging');
      dragged = null;
      saveOrder();
    });

    grid.addEventListener('dragover', (e) => {
      e.preventDefault();
      const after = getDragAfterElement(e.clientX, e.clientY);
      const dragging = grid.querySelector('.dragging');
      if (!dragging) return;
      if (after == null) grid.appendChild(dragging);
      else grid.insertBefore(dragging, after);
    });

    function getDragAfterElement(x, y) {
      const elements = [...grid.querySelectorAll('.cell:not(.dragging)')];
      let closest = {
        offset: Number.NEGATIVE_INFINITY,
        element: null
      };
      for (const el of elements) {
        const rect = el.getBoundingClientRect();
        // compute offset by vertical center distance first, fallback to horizontal when grid becomes single column
        const offset = y - rect.top - rect.height / 2;
        if (offset < 0 && offset > closest.offset) {
          closest = {
            offset,
            element: el
          };
        }
      }
      return closest.element;
    }
  }

  /* ------------------------
     Resizer (double click toggles span2)
     ------------------------ */
  function initResizerToggle() {
    grid.addEventListener('dblclick', (e) => {
      if (!e.target.classList.contains('resizer')) return;
      const cell = e.target.closest('.cell');
      if (!cell) return;
      cell.classList.toggle('span2');
      saveSpans();
    });
  }

  /* ------------------------
     Persistencia: order / spans / view
     ------------------------ */
  function saveOrder() {
    const ids = Array.from(grid.querySelectorAll('.cell')).map(c => c.dataset.id);
    localStorage.setItem(orderKey, JSON.stringify(ids));
  }

  function saveSpans() {
    const map = {};
    grid.querySelectorAll('.cell').forEach(c => map[c.dataset.id] = c.classList.contains('span2'));
    localStorage.setItem(spansKey, JSON.stringify(map));
  }

  function saveView(v) {
    localStorage.setItem(viewKey, v);
  }

  /* apply saved order and spans */
  function restoreLayoutFromStorage() {
    const orderJSON = localStorage.getItem(orderKey);
    if (orderJSON) {
      try {
        const order = JSON.parse(orderJSON);
        const map = {};
        grid.querySelectorAll('.cell').forEach(c => map[c.dataset.id] = c);
        // reappend in stored order
        grid.innerHTML = '';
        order.forEach(id => {
          if (map[id]) {
            grid.appendChild(map[id]);
            delete map[id];
          }
        });
        // append remaining if any
        for (const k in map)
          if (map[k]) grid.appendChild(map[k]);
      } catch (e) {
        console.warn('restore order failed', e);
      }
    }

    const spansJSON = localStorage.getItem(spansKey);
    if (spansJSON) {
      try {
        const spans = JSON.parse(spansJSON);
        grid.querySelectorAll('.cell').forEach(c => {
          if (spans[c.dataset.id]) c.classList.add('span2');
          else c.classList.remove('span2');
        });
      } catch (e) {
        console.warn('restore spans failed', e);
      }
    }

    const view = localStorage.getItem(viewKey);
    if (view) setViewMode(view, true);
  }

  /* ------------------------
     Reset to initial HTML (original pre-alterations)
     ------------------------ */
  function resetToInitial() {
    // clear storage keys
    localStorage.removeItem(orderKey);
    localStorage.removeItem(spansKey);
    localStorage.removeItem(viewKey);
    // restore initial HTML
    grid.innerHTML = initialGridHTML;
    // re-initialize features
    initAll();
    // hide modal/thumbs if open
    closeModal();
  }

  /* ------------------------
     Click on cell -> modal (use event delegation)
     ------------------------ */
  function initCellClick() {
    grid.addEventListener('click', (e) => {
      const cell = e.target.closest('.cell');
      if (!cell) return;
      // avoid clicking on resizer to open modal
      if (e.target.classList.contains('resizer')) return;
      const index = Array.from(grid.querySelectorAll('.cell')).indexOf(cell);
      openModal(index);
    });
  }

  /* ------------------------
     Modal: creation and behavior
     ------------------------ */
  const modal = document.getElementById('modal');
  const modalHolder = document.getElementById('modalHolder');
  const modalThumbs = document.getElementById('modalThumbs');

  document.getElementById('modalClose').addEventListener('click', closeModal);
  document.getElementById('modalPrev').addEventListener('click', () => stepModal(-1));
  document.getElementById('modalNext').addEventListener('click', () => stepModal(1));
  document.getElementById('resetBtn').addEventListener('click', resetToInitial);
  document.getElementById('viewMode').value = localStorage.getItem(viewKey) || 'grid';

  document.getElementById('rotateBtn').addEventListener('click', () => rotateModal(90));
  document.getElementById('fitBtn').addEventListener('click', () => resetModalTransform());
  document.getElementById('playPauseSlide').addEventListener('click', toggleSlideshow);

  modal.addEventListener('click', (e) => {
    // close when clicking overlay (but not when clicking inside box)
    if (e.target === modal) closeModal();
  });

  function openModal(index) {
    // build fresh
    currentModalIndex = index;
    buildModalContent(index);
    buildModalThumbs(index);
    modal.style.display = 'flex';
    modal.setAttribute('aria-hidden', 'false');
    modalThumbs.style.display = 'flex';
    document.body.style.overflow = 'hidden'; // prevent background scroll
  }

  function closeModal() {
    modal.style.display = 'none';
    modal.setAttribute('aria-hidden', 'true');
    modalHolder.innerHTML = '';
    modalThumbs.style.display = 'none';
    stopSlideshow();
    document.body.style.overflow = '';
  }

  function buildModalContent(index) {
    modalHolder.innerHTML = '';
    resetModalTransform();

    const cells = Array.from(grid.querySelectorAll('.cell'));
    const cell = cells[index];
    if (!cell) return;
    const media = cell.querySelector('.media');
    const src = media ? media.dataset ? media.dataset.src || media.src : media.src : '';
    const type = media ? media.tagName.toLowerCase() : 'img';

    if (type === 'video') {
      const v = document.createElement('video');
      v.className = 'modal-media';
      v.src = src;
      v.controls = true;
      v.autoplay = true;
      v.playsInline = true;
      v.muted = false; // try unmuted in modal (may be blocked)
      modalHolder.appendChild(v);
      // try to play
      v.play().catch(() => {
        /* if autoplay with sound blocked, user can click play */
      });
    } else {
      const img = document.createElement('img');
      img.className = 'modal-media';
      img.src = src;
      img.alt = 'Contenido';
      img.style.transform = 'translate(0px,0px) scale(1) rotate(0deg)';
      modalHolder.appendChild(img);
      enableImageZoomPan(img);
    }
    updateIndicator();
  }

  function buildModalThumbs(activeIndex) {
    modalThumbs.innerHTML = '';
    const cells = Array.from(grid.querySelectorAll('.cell'));
    cells.forEach((c, i) => {
      const media = c.querySelector('.media');
      const src = media ? (media.dataset.src || media.src) : '';
      if (!src) return;
      let thumb;
      if (media.tagName.toLowerCase() === 'video') {
        thumb = document.createElement('video');
        thumb.muted = true;
        thumb.loop = true;
        thumb.playsInline = true;
        thumb.src = src;
        // play on hover
        thumb.addEventListener('mouseenter', () => thumb.play().catch(() => {}));
        thumb.addEventListener('mouseleave', () => thumb.pause());
      } else {
        thumb = document.createElement('img');
        thumb.src = src;
        thumb.alt = 'thumb';
      }
      thumb.className = 'thumb';
      if (i === activeIndex) thumb.classList.add('active');
      thumb.addEventListener('click', () => {
        currentModalIndex = i;
        buildModalContent(i);
        buildModalThumbs(i);
      });
      modalThumbs.appendChild(thumb);
    });
  }

  function updateIndicator() {
    // optional: show "n / total" inside modal (we can reuse top left badge if want)
    const total = grid.querySelectorAll('.cell').length;
    const label = `${currentModalIndex + 1} / ${total}`;
    // show small label inside modal .box top-left (not implemented visually to keep design clean)
    // console.log(label);
  }

  function stepModal(dir) {
    const cells = Array.from(grid.querySelectorAll('.cell'));
    if (!cells.length) return;
    currentModalIndex = (currentModalIndex + dir + cells.length) % cells.length;
    buildModalContent(currentModalIndex);
    buildModalThumbs(currentModalIndex);
  }

  /* ------------------------
     Modal image zoom & pan & rotate
     ------------------------ */
  function enableImageZoomPan(img) {
    modalImgState = {
      scale: 1,
      panX: 0,
      panY: 0,
      panning: false,
      startX: 0,
      startY: 0
    };
    img.style.transformOrigin = 'center center';

    img.addEventListener('wheel', (ev) => {
      ev.preventDefault();
      const delta = ev.deltaY * -0.0016;
      modalImgState.scale = Math.min(Math.max(0.8, modalImgState.scale + delta), 4);
      applyModalTransform(img);
    }, {
      passive: false
    });

    img.addEventListener('pointerdown', (ev) => {
      modalImgState.panning = true;
      modalImgState.startX = ev.clientX - modalImgState.panX;
      modalImgState.startY = ev.clientY - modalImgState.panY;
      img.setPointerCapture(ev.pointerId);
      img.style.cursor = 'grabbing';
    });
    img.addEventListener('pointermove', (ev) => {
      if (!modalImgState.panning) return;
      modalImgState.panX = ev.clientX - modalImgState.startX;
      modalImgState.panY = ev.clientY - modalImgState.startY;
      applyModalTransform(img);
    });
    img.addEventListener('pointerup', (ev) => {
      modalImgState.panning = false;
      try {
        img.releasePointerCapture(ev.pointerId);
      } catch (e) {}
      img.style.cursor = 'grab';
    });
    img.addEventListener('pointercancel', () => modalImgState.panning = false);
    img.addEventListener('dblclick', () => {
      modalImgState.scale = 1;
      modalImgState.panX = 0;
      modalImgState.panY = 0;
      rotateDeg = 0;
      applyModalTransform(img);
    });
  }

  function applyModalTransform(el) {
    el.style.transform =
      `translate(${modalImgState.panX}px, ${modalImgState.panY}px) scale(${modalImgState.scale}) rotate(${rotateDeg}deg)`;
  }

  function rotateModal(deg) {
    rotateDeg = (rotateDeg + deg) % 360;
    const el = modalHolder.querySelector('.modal-media');
    if (el) applyModalTransform(el);
  }

  function resetModalTransform() {
    rotateDeg = 0;
    modalImgState = {
      scale: 1,
      panX: 0,
      panY: 0,
      panning: false,
      startX: 0,
      startY: 0
    };
    const el = modalHolder.querySelector('.modal-media');
    if (el) {
      el.style.transform = 'translate(0px,0px) scale(1) rotate(0deg)';
    }
  }



  // Botón pantalla completa modal
  const fullscreenBtn = document.getElementById('fullscreenBtn');
  fullscreenBtn.addEventListener('click', () => {
    const modalHolder = document.getElementById('modalHolder');
    if (!document.fullscreenElement) {
      if (modalHolder.requestFullscreen) {
        modalHolder.requestFullscreen();
      } else if (modalHolder.webkitRequestFullscreen) {
        modalHolder.webkitRequestFullscreen();
      } else if (modalHolder.msRequestFullscreen) {
        modalHolder.msRequestFullscreen();
      }
    } else {
      if (document.exitFullscreen) {
        document.exitFullscreen();
      } else if (document.webkitExitFullscreen) {
        document.webkitExitFullscreen();
      } else if (document.msExitFullscreen) {
        document.msExitFullscreen();
      }
    }
  });



  /* ------------------------
     Slideshow controls (modal)
     ------------------------ */
  function startSlideshow() {
    if (isSlideshowPlaying) return;
    isSlideshowPlaying = true;
    document.getElementById('playPauseSlide').textContent = 'Pause';
    const ms = parseInt(document.getElementById('slideInterval').value, 10) || 5000;
    slideshowTimer = setInterval(() => stepModal(1), ms);
  }

  function stopSlideshow() {
    isSlideshowPlaying = false;
    document.getElementById('playPauseSlide').textContent = 'Play';
    if (slideshowTimer) {
      clearInterval(slideshowTimer);
      slideshowTimer = null;
    }
  }

  function toggleSlideshow() {
    if (isSlideshowPlaying) stopSlideshow();
    else startSlideshow();
  }

  /* ------------------------
     View modes (grid / large / list / carousel)
     ------------------------ */
  function setViewMode(mode, skipSave = false) {
    // reset any inline grid style
    grid.style.gridTemplateColumns = '';
    grid.style.gridAutoRows = '';
    // remove span2 from all (we'll keep spans stored though)
    grid.querySelectorAll('.cell').forEach(c => c.classList.remove('span2'));

    if (mode === 'grid') {
      // default
    } else if (mode === 'large') {
      // first cell span 2x2
      const first = grid.querySelector('.cell');
      if (first) first.classList.add('span2');
    } else if (mode === 'list') {
      grid.style.gridTemplateColumns = '1fr';
      grid.style.gridAutoRows = '200px';
    } else if (mode === 'carousel') {
      // simple carousel: convert cells width to 100% and wrap in a flex track
      const items = Array.from(grid.querySelectorAll('.cell'));
      grid.innerHTML = '';
      const track = document.createElement('div');
      track.style.display = 'flex';
      track.style.width = '100%';
      track.style.height = '100%';
      track.style.overflow = 'hidden';
      track.classList.add('carousel-track');
      items.forEach(it => {
        it.style.flex = '0 0 100%';
        it.style.height = '100%';
        track.appendChild(it);
      });
      grid.appendChild(track);
    }
    if (!skipSave) saveView(mode);
  }

  /* ------------------------
     Save and init flow
     ------------------------ */
  function initAll() {
    // ensure event delegation works
    initLazyLoad();
    initDragDrop();
    initResizerToggle();
    initCellClick();
    restoreLayoutFromStorage();
    // re-observe lazy after potential rearrange
    initLazyLoad();
  }

  document.addEventListener('DOMContentLoaded', () => {
    initAll();
  });

  /* ------------------------
     Utilities: keyboard navigation in modal
     ------------------------ */
  document.addEventListener('keydown', (e) => {
    if (modal.style.display === 'flex') {
      if (e.key === 'Escape') closeModal();
      if (e.key === 'ArrowLeft') stepModal(-1);
      if (e.key === 'ArrowRight') stepModal(1);
      if (e.key.toLowerCase() === 'r') rotateModal(90);
    }
  });

  /* When user unloads, save order and spans */
  window.addEventListener('beforeunload', () => {
    saveOrder();
    saveSpans();
  });
  </script>
</body>

</html>