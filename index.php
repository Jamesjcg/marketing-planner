<?php require_once __DIR__ . '/includes/db.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Marketing Planner</title>
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:ital,wght@0,300;0,400;0,500;1,300&display=swap" rel="stylesheet">
<style>
:root {
  --bg: #0c0e14;
  --surface: #13151e;
  --surface2: #1a1d28;
  --surface3: #222536;
  --border: rgba(255,255,255,0.07);
  --accent: #e8ff57;
  --accent2: #57c8ff;
  --accent3: #ff6b6b;
  --text: #f0f2ff;
  --muted: #6b7094;
  --success: #4ade80;
  --warning: #fbbf24;

  --net-ig: #e1306c; --net-fb: #1877f2; --net-tw: #1da1f2;
  --net-tk: #010101; --net-yt: #ff0000; --net-li: #0a66c2;
  --net-pi: #e60023; --net-wh: #25d366;
}
* { box-sizing: border-box; margin: 0; padding: 0; }
html { scroll-behavior: smooth; }
body {
  font-family: 'DM Sans', sans-serif;
  background: var(--bg);
  color: var(--text);
  min-height: 100vh;
  font-size: 14px;
  line-height: 1.5;
}

/* ── LAYOUT ──────────────────────────────────────────── */
.layout { display: flex; min-height: 100vh; }

.sidebar {
  width: 260px; flex-shrink: 0;
  background: var(--surface);
  border-right: 1px solid var(--border);
  display: flex; flex-direction: column;
  position: sticky; top: 0; height: 100vh;
  overflow-y: auto;
}
.sidebar-logo {
  padding: 28px 24px 20px;
  border-bottom: 1px solid var(--border);
}
.sidebar-logo h1 {
  font-family: 'Syne', sans-serif;
  font-weight: 800; font-size: 18px;
  letter-spacing: -0.5px;
}
.sidebar-logo h1 span { color: var(--accent); }
.sidebar-logo p { color: var(--muted); font-size: 12px; margin-top: 2px; }

.sidebar-section { padding: 16px 12px 8px; }
.sidebar-section-label {
  font-size: 10px; font-weight: 600; letter-spacing: 1.5px;
  color: var(--muted); text-transform: uppercase;
  padding: 0 12px; margin-bottom: 6px;
}
.campaign-list { list-style: none; }
.campaign-item {
  display: flex; align-items: center; gap: 8px;
  padding: 10px 12px; border-radius: 10px;
  cursor: pointer; transition: all .2s;
  margin-bottom: 2px;
}
.campaign-item:hover { background: var(--surface2); }
.campaign-item.active { background: var(--surface3); }
.campaign-item .ci-dot {
  width: 8px; height: 8px; border-radius: 50%;
  flex-shrink: 0;
}
.campaign-item .ci-name {
  flex: 1; font-size: 13px; font-weight: 500;
  overflow: hidden; text-overflow: ellipsis; white-space: nowrap;
}
.campaign-item .ci-type {
  font-size: 10px; padding: 2px 7px; border-radius: 20px;
  font-weight: 600; text-transform: uppercase; letter-spacing: .5px;
}
.type-organic  { background: rgba(78,220,128,.15); color: #4edc80; }
.type-pago     { background: rgba(87,200,255,.15); color: var(--accent2); }
.type-mixta    { background: rgba(232,255,87,.12); color: var(--accent); }

.btn-new-campaign {
  margin: 8px 12px; width: calc(100% - 24px);
  background: var(--accent); color: #0c0e14;
  border: none; border-radius: 10px; padding: 10px;
  font-family: 'Syne', sans-serif; font-weight: 700;
  font-size: 13px; cursor: pointer; transition: .2s;
  letter-spacing: .3px;
}
.btn-new-campaign:hover { opacity: .9; transform: translateY(-1px); }

.main { flex: 1; overflow-y: auto; }

/* ── EMPTY STATE ─────────────────────────────────────── */
.empty-state {
  display: flex; flex-direction: column;
  align-items: center; justify-content: center;
  min-height: 80vh; gap: 16px; text-align: center;
  padding: 40px;
}
.empty-state .es-icon { font-size: 64px; opacity: .3; }
.empty-state h2 {
  font-family: 'Syne', sans-serif; font-size: 24px;
  font-weight: 700; color: var(--muted);
}
.empty-state p { color: var(--muted); max-width: 300px; }

/* ── CAMPAIGN HEADER ─────────────────────────────────── */
.campaign-header {
  padding: 32px 36px 24px;
  border-bottom: 1px solid var(--border);
  display: flex; align-items: flex-start; gap: 20px;
}
.ch-info { flex: 1; }
.ch-badge {
  display: inline-flex; align-items: center; gap: 6px;
  font-size: 11px; font-weight: 600; text-transform: uppercase;
  letter-spacing: 1px; margin-bottom: 8px;
}
.ch-badge-dot { width: 6px; height: 6px; border-radius: 50%; }
.ch-title {
  font-family: 'Syne', sans-serif;
  font-size: 28px; font-weight: 800; letter-spacing: -1px;
  line-height: 1.1; margin-bottom: 8px;
}
.ch-meta { display: flex; gap: 20px; flex-wrap: wrap; margin-top: 10px; }
.ch-meta-item { display: flex; align-items: center; gap: 6px; color: var(--muted); font-size: 13px; }
.ch-meta-item strong { color: var(--text); }
.ch-actions { display: flex; gap: 8px; flex-shrink: 0; }

/* ── TABS ────────────────────────────────────────────── */
.tabs {
  display: flex; gap: 2px;
  padding: 16px 36px 0;
  border-bottom: 1px solid var(--border);
}
.tab-btn {
  padding: 10px 18px; border: none; background: none;
  color: var(--muted); font-family: 'DM Sans', sans-serif;
  font-size: 14px; font-weight: 500; cursor: pointer;
  border-bottom: 2px solid transparent; margin-bottom: -1px;
  transition: all .2s; border-radius: 6px 6px 0 0;
}
.tab-btn:hover { color: var(--text); }
.tab-btn.active { color: var(--accent); border-bottom-color: var(--accent); }

.tab-content { display: none; padding: 28px 36px; }
.tab-content.active { display: block; }

/* ── PROGRESS BAR TIMELINE ───────────────────────────── */
.timeline-wrap { margin-bottom: 32px; }
.timeline-header {
  display: flex; justify-content: space-between;
  align-items: center; margin-bottom: 12px;
}
.timeline-header h3 {
  font-family: 'Syne', sans-serif; font-size: 16px; font-weight: 700;
}
.timeline-total { color: var(--muted); font-size: 13px; }

.timeline-bar {
  height: 48px; background: var(--surface2);
  border-radius: 12px; overflow: hidden;
  display: flex; position: relative;
  border: 1px solid var(--border);
}
.timeline-phase {
  height: 100%; display: flex; align-items: center;
  justify-content: center; font-size: 11px; font-weight: 600;
  overflow: hidden; white-space: nowrap; text-overflow: ellipsis;
  padding: 0 8px; position: relative; transition: .2s;
  cursor: pointer;
}
.timeline-phase:hover { filter: brightness(1.2); }
.timeline-phase.current { box-shadow: inset 0 0 0 2px rgba(255,255,255,.4); }
.timeline-today {
  position: absolute; top: 0; bottom: 0; width: 2px;
  background: var(--accent); z-index: 5;
}
.timeline-today::after {
  content: 'HOY'; position: absolute; top: -18px; left: 50%;
  transform: translateX(-50%);
  font-size: 9px; font-weight: 700; color: var(--accent);
  letter-spacing: 1px;
}
.timeline-weeks {
  display: flex; margin-top: 4px;
}
.timeline-week {
  flex: 1; text-align: center; font-size: 10px;
  color: var(--muted); padding: 2px;
}

/* ── PHASE CARDS ─────────────────────────────────────── */
.phases-grid { display: grid; gap: 16px; }
.phase-card {
  background: var(--surface2);
  border: 1px solid var(--border);
  border-radius: 16px; overflow: hidden;
  transition: .2s;
}
.phase-card:hover { border-color: rgba(255,255,255,.15); }
.phase-card.current-phase { border-color: var(--accent); box-shadow: 0 0 24px rgba(232,255,87,.08); }

.pc-header {
  display: flex; align-items: center; gap: 12px;
  padding: 16px 20px;
  border-bottom: 1px solid var(--border);
}
.pc-color { width: 12px; height: 12px; border-radius: 4px; flex-shrink: 0; }
.pc-title { flex: 1; font-family: 'Syne', sans-serif; font-weight: 700; font-size: 15px; }
.pc-weeks { font-size: 12px; color: var(--muted); }
.pc-status-badge {
  padding: 3px 10px; border-radius: 20px;
  font-size: 11px; font-weight: 600;
}
.status-pending   { background: rgba(107,112,148,.2); color: var(--muted); }
.status-active    { background: rgba(232,255,87,.15); color: var(--accent); }
.status-completed { background: rgba(74,222,128,.15); color: var(--success); }
.status-paused    { background: rgba(251,191,36,.15); color: var(--warning); }

.pc-body { padding: 16px 20px; }
.pc-desc { color: var(--muted); font-size: 13px; margin-bottom: 14px; }

.tasks-list { list-style: none; display: flex; flex-direction: column; gap: 6px; }
.task-item {
  display: flex; align-items: flex-start; gap: 10px;
  padding: 8px 12px; background: var(--surface3);
  border-radius: 8px; font-size: 13px; cursor: pointer;
  transition: .2s;
}
.task-item:hover { background: rgba(255,255,255,.05); }
.task-check {
  width: 16px; height: 16px; border-radius: 4px; flex-shrink: 0;
  border: 2px solid var(--muted); margin-top: 1px; transition: .2s;
  display: flex; align-items: center; justify-content: center;
}
.task-item.done .task-check {
  background: var(--success); border-color: var(--success);
}
.task-item.done .task-check::after { content: '✓'; color: #0c0e14; font-size: 10px; font-weight: 900; }
.task-item.done .task-text { text-decoration: line-through; color: var(--muted); }
.task-text { flex: 1; }

.progress-wrap { margin-top: 12px; }
.progress-label {
  display: flex; justify-content: space-between;
  font-size: 11px; color: var(--muted); margin-bottom: 4px;
}
.progress-bar { height: 4px; background: var(--surface3); border-radius: 2px; overflow: hidden; }
.progress-fill { height: 100%; border-radius: 2px; transition: width .4s; }

/* ── SOCIAL NETWORKS ─────────────────────────────────── */
.socials-grid {
  display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
  gap: 16px;
}
.social-card {
  background: var(--surface2); border: 1px solid var(--border);
  border-radius: 16px; padding: 20px; transition: .2s;
  position: relative;
}
.social-card:hover { border-color: rgba(255,255,255,.15); }
.sc-header { display: flex; align-items: center; gap: 12px; margin-bottom: 14px; }
.sc-icon {
  width: 44px; height: 44px; border-radius: 12px;
  display: flex; align-items: center; justify-content: center;
  font-size: 22px; flex-shrink: 0;
}
.sc-name { font-family: 'Syne', sans-serif; font-weight: 700; font-size: 16px; }
.sc-handle { color: var(--muted); font-size: 12px; }
.sc-row {
  display: flex; gap: 6px; margin-top: 8px;
  font-size: 12px;
}
.sc-row-label { color: var(--muted); min-width: 80px; }
.sc-row-val { color: var(--text); flex: 1; }
.sc-inactive { opacity: .4; }
.sc-inactive-badge {
  position: absolute; top: 12px; right: 12px;
  font-size: 10px; font-weight: 600; color: var(--muted);
  background: var(--surface3); padding: 2px 8px; border-radius: 20px;
}

/* ── CONTENT CALENDAR ────────────────────────────────── */
.content-filters {
  display: flex; gap: 10px; margin-bottom: 20px; flex-wrap: wrap;
}
.filter-btn {
  padding: 6px 14px; border-radius: 20px;
  border: 1px solid var(--border); background: none;
  color: var(--muted); font-size: 12px; cursor: pointer;
  transition: .2s; font-family: 'DM Sans', sans-serif;
}
.filter-btn:hover, .filter-btn.active {
  background: var(--surface3); color: var(--text);
  border-color: rgba(255,255,255,.15);
}

.posts-grid { display: grid; gap: 12px; }
.post-card {
  background: var(--surface2); border: 1px solid var(--border);
  border-radius: 12px; padding: 16px; display: flex;
  align-items: flex-start; gap: 14px; transition: .2s;
}
.post-card:hover { border-color: rgba(255,255,255,.15); }

.post-net-badge {
  width: 36px; height: 36px; border-radius: 10px;
  display: flex; align-items: center; justify-content: center;
  font-size: 18px; flex-shrink: 0;
}
.post-info { flex: 1; min-width: 0; }
.post-title { font-weight: 600; font-size: 14px; margin-bottom: 4px; }
.post-desc { color: var(--muted); font-size: 12px; margin-bottom: 8px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.post-meta { display: flex; gap: 12px; flex-wrap: wrap; }
.post-meta-tag {
  font-size: 11px; color: var(--muted);
  display: flex; align-items: center; gap: 4px;
}
.post-status {
  padding: 4px 10px; border-radius: 20px;
  font-size: 11px; font-weight: 600; cursor: pointer;
  border: none; transition: .2s;
}
.pstatus-draft     { background: rgba(107,112,148,.2); color: var(--muted); }
.pstatus-listo     { background: rgba(87,200,255,.15); color: var(--accent2); }
.pstatus-publicado { background: rgba(74,222,128,.15); color: var(--success); }
.pstatus-cancelado { background: rgba(255,107,107,.15); color: var(--accent3); }

/* ── OVERVIEW STATS ──────────────────────────────────── */
.stats-row {
  display: grid; grid-template-columns: repeat(auto-fit, minmax(160px,1fr));
  gap: 16px; margin-bottom: 28px;
}
.stat-card {
  background: var(--surface2); border: 1px solid var(--border);
  border-radius: 14px; padding: 18px;
}
.stat-val {
  font-family: 'Syne', sans-serif; font-size: 32px;
  font-weight: 800; letter-spacing: -2px; line-height: 1;
  margin-bottom: 4px;
}
.stat-label { color: var(--muted); font-size: 12px; }

/* ── MODALS ──────────────────────────────────────────── */
.modal-overlay {
  position: fixed; inset: 0;
  background: rgba(0,0,0,.7); backdrop-filter: blur(4px);
  z-index: 100; display: none;
  align-items: center; justify-content: center; padding: 20px;
}
.modal-overlay.open { display: flex; }
.modal {
  background: var(--surface); border: 1px solid var(--border);
  border-radius: 20px; width: 100%; max-width: 560px;
  max-height: 90vh; overflow-y: auto;
  animation: modalIn .2s ease;
}
@keyframes modalIn { from { opacity:0; transform: scale(.96) translateY(8px) } }
.modal-header {
  display: flex; align-items: center; justify-content: space-between;
  padding: 24px 28px 16px;
  border-bottom: 1px solid var(--border);
}
.modal-title { font-family: 'Syne', sans-serif; font-size: 20px; font-weight: 700; }
.modal-close {
  width: 32px; height: 32px; border-radius: 8px;
  background: var(--surface2); border: none; color: var(--muted);
  cursor: pointer; font-size: 18px; transition: .2s;
  display: flex; align-items: center; justify-content: center;
}
.modal-close:hover { color: var(--text); background: var(--surface3); }
.modal-body { padding: 24px 28px; }
.modal-footer {
  padding: 16px 28px 24px;
  border-top: 1px solid var(--border);
  display: flex; gap: 10px; justify-content: flex-end;
}

/* ── FORMS ───────────────────────────────────────────── */
.form-row { margin-bottom: 18px; }
.form-row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
.form-label {
  display: block; font-size: 12px; font-weight: 600;
  color: var(--muted); text-transform: uppercase; letter-spacing: .8px;
  margin-bottom: 6px;
}
.form-input, .form-select, .form-textarea {
  width: 100%; background: var(--surface2);
  border: 1px solid var(--border); border-radius: 10px;
  padding: 10px 14px; color: var(--text);
  font-family: 'DM Sans', sans-serif; font-size: 14px;
  transition: .2s; outline: none;
}
.form-input:focus, .form-select:focus, .form-textarea:focus {
  border-color: rgba(232,255,87,.4);
  box-shadow: 0 0 0 3px rgba(232,255,87,.06);
}
.form-textarea { resize: vertical; min-height: 80px; }
.form-select { cursor: pointer; }
.form-select option { background: var(--surface2); }

.color-row { display: flex; gap: 8px; flex-wrap: wrap; }
.color-opt {
  width: 28px; height: 28px; border-radius: 8px;
  cursor: pointer; border: 2px solid transparent; transition: .2s;
}
.color-opt.selected { border-color: #fff; transform: scale(1.15); }

/* ── BUTTONS ─────────────────────────────────────────── */
.btn {
  padding: 10px 20px; border-radius: 10px;
  font-family: 'Syne', sans-serif; font-weight: 700;
  font-size: 13px; cursor: pointer; border: none;
  transition: all .2s; display: inline-flex;
  align-items: center; gap: 6px;
}
.btn-primary { background: var(--accent); color: #0c0e14; }
.btn-primary:hover { opacity: .9; transform: translateY(-1px); }
.btn-secondary { background: var(--surface2); color: var(--text); border: 1px solid var(--border); }
.btn-secondary:hover { background: var(--surface3); }
.btn-danger { background: rgba(255,107,107,.15); color: var(--accent3); border: 1px solid rgba(255,107,107,.2); }
.btn-danger:hover { background: rgba(255,107,107,.25); }
.btn-icon {
  width: 34px; height: 34px; padding: 0; border-radius: 8px;
  display: flex; align-items: center; justify-content: center;
  font-size: 16px;
}
.btn-sm { padding: 6px 12px; font-size: 12px; }

/* ── TASKS EDITOR ────────────────────────────────────── */
.task-editor-row {
  display: flex; gap: 8px; margin-bottom: 6px;
}
.task-editor-row .form-input { flex: 1; padding: 8px 12px; }
.task-editor-row .btn-icon { flex-shrink: 0; }

/* ── TOAST ───────────────────────────────────────────── */
#toast {
  position: fixed; bottom: 24px; right: 24px;
  background: var(--surface3); border: 1px solid var(--border);
  padding: 12px 20px; border-radius: 12px;
  font-size: 13px; font-weight: 500;
  z-index: 999; opacity: 0; pointer-events: none;
  transition: all .3s; transform: translateY(8px);
}
#toast.show { opacity: 1; transform: translateY(0); }
#toast.toast-success { border-color: rgba(74,222,128,.3); color: var(--success); }
#toast.toast-error   { border-color: rgba(255,107,107,.3); color: var(--accent3); }

/* Scrollbar */
::-webkit-scrollbar { width: 6px; height: 6px; }
::-webkit-scrollbar-track { background: transparent; }
::-webkit-scrollbar-thumb { background: var(--surface3); border-radius: 3px; }
</style>
</head>
<body>

<div class="layout">
  <!-- ── SIDEBAR ─────────────────────────────────────────── -->
  <aside class="sidebar">
    <div class="sidebar-logo">
      <h1>Marketing<span>.</span>Planner</h1>
      <p>Gestor de campañas de contenido</p>
    </div>
    <div class="sidebar-section">
      <div class="sidebar-section-label">Campañas</div>
      <ul class="campaign-list" id="campaignList"></ul>
    </div>
    <div style="padding: 8px 12px; margin-top: auto;">
      <button class="btn-new-campaign" onclick="openCampaignModal()">+ Nueva campaña</button>
    </div>
  </aside>

  <!-- ── MAIN ───────────────────────────────────────────── -->
  <main class="main" id="mainContent">
    <div class="empty-state" id="emptyState">
      <div class="es-icon">📊</div>
      <h2>Sin campañas aún</h2>
      <p>Crea tu primera campaña de marketing para comenzar a planificar tu contenido.</p>
      <button class="btn btn-primary" style="margin-top:8px" onclick="openCampaignModal()">+ Crear primera campaña</button>
    </div>

    <div id="campaignView" style="display:none">
      <!-- HEADER -->
      <div class="campaign-header">
        <div class="ch-info">
          <div class="ch-badge" id="chBadge"></div>
          <div class="ch-title" id="chTitle"></div>
          <div style="color:var(--muted);font-size:13px;margin:4px 0 0" id="chObjective"></div>
          <div class="ch-meta" id="chMeta"></div>
        </div>
        <div class="ch-actions">
          <button class="btn btn-secondary btn-sm" onclick="editCurrentCampaign()">✏️ Editar</button>
          <button class="btn btn-danger btn-sm" onclick="deleteCurrentCampaign()">🗑️</button>
        </div>
      </div>

      <!-- TABS -->
      <div class="tabs">
        <button class="tab-btn active" data-tab="overview" onclick="switchTab('overview',this)">📍 Resumen</button>
        <button class="tab-btn" data-tab="phases" onclick="switchTab('phases',this)">🗓 Fases</button>
        <button class="tab-btn" data-tab="socials" onclick="switchTab('socials',this)">📱 Redes</button>
        <button class="tab-btn" data-tab="content" onclick="switchTab('content',this)">📝 Contenido</button>
      </div>

      <!-- TAB: OVERVIEW ─────────────────────────────── -->
      <div class="tab-content active" id="tab-overview">
        <div class="stats-row" id="statsRow"></div>
        <div class="timeline-wrap" id="timelineWrap"></div>
        <div id="currentPhaseHighlight"></div>
      </div>

      <!-- TAB: PHASES ───────────────────────────────── -->
      <div class="tab-content" id="tab-phases">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
          <h3 style="font-family:'Syne',sans-serif;font-size:18px;font-weight:700">Fases de la campaña</h3>
          <button class="btn btn-primary btn-sm" onclick="openPhaseModal()">+ Agregar fase</button>
        </div>
        <div class="phases-grid" id="phasesGrid"></div>
      </div>

      <!-- TAB: SOCIALS ──────────────────────────────── -->
      <div class="tab-content" id="tab-socials">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
          <h3 style="font-family:'Syne',sans-serif;font-size:18px;font-weight:700">Redes sociales activas</h3>
          <button class="btn btn-primary btn-sm" onclick="openSocialModal()">+ Agregar red</button>
        </div>
        <div class="socials-grid" id="socialsGrid"></div>
      </div>

      <!-- TAB: CONTENT ──────────────────────────────── -->
      <div class="tab-content" id="tab-content">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px">
          <h3 style="font-family:'Syne',sans-serif;font-size:18px;font-weight:700">Calendario de contenido</h3>
          <button class="btn btn-primary btn-sm" onclick="openPostModal()">+ Agregar post</button>
        </div>
        <div class="content-filters" id="contentFilters"></div>
        <div class="posts-grid" id="postsGrid"></div>
      </div>
    </div>
  </main>
</div>

<!-- ── MODAL: CAMPAIGN ─────────────────────────────────── -->
<div class="modal-overlay" id="campaignModal">
  <div class="modal">
    <div class="modal-header">
      <div class="modal-title" id="campaignModalTitle">Nueva campaña</div>
      <button class="modal-close" onclick="closeModal('campaignModal')">×</button>
    </div>
    <div class="modal-body">
      <input type="hidden" id="cmpId">
      <div class="form-row">
        <label class="form-label">Nombre de la campaña *</label>
        <input class="form-input" id="cmpName" placeholder="Ej: Lanzamiento Producto Q1 2025">
      </div>
      <div class="form-row">
        <label class="form-label">Objetivo principal</label>
        <input class="form-input" id="cmpObjective" placeholder="Ej: Aumentar seguidores 30%, generar leads...">
      </div>
      <div class="form-row">
        <label class="form-label">Descripción</label>
        <textarea class="form-textarea" id="cmpDesc" placeholder="Describe brevemente la campaña..."></textarea>
      </div>
      <div class="form-row-2">
        <div class="form-row" style="margin:0">
          <label class="form-label">Tipo de campaña</label>
          <select class="form-select" id="cmpType">
            <option value="organic">🌱 Orgánica</option>
            <option value="pago">💰 Pagada</option>
            <option value="mixta">⚡ Mixta</option>
          </select>
        </div>
        <div class="form-row" style="margin:0">
          <label class="form-label">Estado</label>
          <select class="form-select" id="cmpStatus">
            <option value="active">✅ Activa</option>
            <option value="planning">🗓 Planeando</option>
            <option value="paused">⏸ Pausada</option>
            <option value="completed">🏁 Completada</option>
          </select>
        </div>
      </div>
      <div class="form-row-2">
        <div class="form-row" style="margin:0">
          <label class="form-label">Fecha inicio *</label>
          <input type="date" class="form-input" id="cmpStart">
        </div>
        <div class="form-row" style="margin:0">
          <label class="form-label">Fecha fin *</label>
          <input type="date" class="form-input" id="cmpEnd">
        </div>
      </div>
      <div class="form-row">
        <label class="form-label">Presupuesto (USD)</label>
        <input type="number" class="form-input" id="cmpBudget" placeholder="0">
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary" onclick="closeModal('campaignModal')">Cancelar</button>
      <button class="btn btn-primary" onclick="saveCampaign()">Guardar campaña</button>
    </div>
  </div>
</div>

<!-- ── MODAL: PHASE ────────────────────────────────────── -->
<div class="modal-overlay" id="phaseModal">
  <div class="modal">
    <div class="modal-header">
      <div class="modal-title" id="phaseModalTitle">Nueva fase</div>
      <button class="modal-close" onclick="closeModal('phaseModal')">×</button>
    </div>
    <div class="modal-body">
      <input type="hidden" id="phId">
      <div class="form-row">
        <label class="form-label">Nombre de la fase *</label>
        <input class="form-input" id="phName" placeholder="Ej: Awareness, Consideración, Conversión...">
      </div>
      <div class="form-row">
        <label class="form-label">Descripción / Objetivo de la fase</label>
        <textarea class="form-textarea" id="phDesc" placeholder="¿Qué queremos lograr en esta fase?"></textarea>
      </div>
      <div class="form-row-2">
        <div class="form-row" style="margin:0">
          <label class="form-label">Semana inicio</label>
          <input type="number" class="form-input" id="phWeekStart" min="1" value="1">
        </div>
        <div class="form-row" style="margin:0">
          <label class="form-label">Semana fin</label>
          <input type="number" class="form-input" id="phWeekEnd" min="1" value="4">
        </div>
      </div>
      <div class="form-row-2">
        <div class="form-row" style="margin:0">
          <label class="form-label">Estado</label>
          <select class="form-select" id="phStatus">
            <option value="pending">⏳ Pendiente</option>
            <option value="active">🔥 Activa</option>
            <option value="completed">✅ Completada</option>
            <option value="paused">⏸ Pausada</option>
          </select>
        </div>
        <div class="form-row" style="margin:0">
          <label class="form-label">Color</label>
          <div class="color-row" id="colorRow"></div>
        </div>
      </div>
      <div class="form-row">
        <label class="form-label">Tareas / Checklist</label>
        <div id="taskEditorList"></div>
        <button class="btn btn-secondary btn-sm" style="margin-top:8px" onclick="addTaskEditor()">+ Agregar tarea</button>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary" onclick="closeModal('phaseModal')">Cancelar</button>
      <button class="btn btn-primary" onclick="savePhase()">Guardar fase</button>
    </div>
  </div>
</div>

<!-- ── MODAL: SOCIAL ───────────────────────────────────── -->
<div class="modal-overlay" id="socialModal">
  <div class="modal">
    <div class="modal-header">
      <div class="modal-title">Red social</div>
      <button class="modal-close" onclick="closeModal('socialModal')">×</button>
    </div>
    <div class="modal-body">
      <input type="hidden" id="scId">
      <div class="form-row">
        <label class="form-label">Red social *</label>
        <select class="form-select" id="scNetwork">
          <option value="Instagram">📸 Instagram</option>
          <option value="Facebook">👥 Facebook</option>
          <option value="TikTok">🎵 TikTok</option>
          <option value="Twitter/X">🐦 Twitter / X</option>
          <option value="YouTube">▶️ YouTube</option>
          <option value="LinkedIn">💼 LinkedIn</option>
          <option value="Pinterest">📌 Pinterest</option>
          <option value="WhatsApp">💬 WhatsApp Business</option>
        </select>
      </div>
      <div class="form-row">
        <label class="form-label">Usuario / Handle</label>
        <input class="form-input" id="scHandle" placeholder="@usuario">
      </div>
      <div class="form-row">
        <label class="form-label">Objetivo en esta red</label>
        <input class="form-input" id="scGoal" placeholder="Ej: Aumentar seguidores, vender, branding...">
      </div>
      <div class="form-row">
        <label class="form-label">Frecuencia de publicación</label>
        <input class="form-input" id="scFreq" placeholder="Ej: 3 posts/semana, 1 reel diario...">
      </div>
      <div class="form-row">
        <label class="form-label">Estado</label>
        <select class="form-select" id="scActive">
          <option value="1">✅ Activa</option>
          <option value="0">⏸ Inactiva</option>
        </select>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary" onclick="closeModal('socialModal')">Cancelar</button>
      <button class="btn btn-primary" onclick="saveSocial()">Guardar</button>
    </div>
  </div>
</div>

<!-- ── MODAL: POST ─────────────────────────────────────── -->
<div class="modal-overlay" id="postModal">
  <div class="modal">
    <div class="modal-header">
      <div class="modal-title" id="postModalTitle">Nuevo contenido</div>
      <button class="modal-close" onclick="closeModal('postModal')">×</button>
    </div>
    <div class="modal-body">
      <input type="hidden" id="ptId">
      <div class="form-row">
        <label class="form-label">Título / Tema *</label>
        <input class="form-input" id="ptTitle" placeholder="Ej: Tip #1 sobre productividad">
      </div>
      <div class="form-row-2">
        <div class="form-row" style="margin:0">
          <label class="form-label">Red social</label>
          <select class="form-select" id="ptNetwork"></select>
        </div>
        <div class="form-row" style="margin:0">
          <label class="form-label">Tipo de contenido</label>
          <select class="form-select" id="ptType">
            <option value="post">📄 Post</option>
            <option value="reel">🎬 Reel / Video</option>
            <option value="story">⭕ Story</option>
            <option value="carrusel">🔄 Carrusel</option>
            <option value="live">🔴 Live</option>
            <option value="articulo">📰 Artículo</option>
            <option value="email">📧 Email</option>
            <option value="ad">💰 Anuncio Pago</option>
          </select>
        </div>
      </div>
      <div class="form-row-2">
        <div class="form-row" style="margin:0">
          <label class="form-label">Fase</label>
          <select class="form-select" id="ptPhase"><option value="">Sin fase</option></select>
        </div>
        <div class="form-row" style="margin:0">
          <label class="form-label">Fecha programada</label>
          <input type="date" class="form-input" id="ptDate">
        </div>
      </div>
      <div class="form-row">
        <label class="form-label">Descripción / Copy</label>
        <textarea class="form-textarea" id="ptDesc" placeholder="Copia del contenido o descripción..."></textarea>
      </div>
      <div class="form-row">
        <label class="form-label">Estado</label>
        <select class="form-select" id="ptStatus">
          <option value="draft">✏️ Borrador</option>
          <option value="listo">✅ Listo para publicar</option>
          <option value="publicado">🚀 Publicado</option>
          <option value="cancelado">❌ Cancelado</option>
        </select>
      </div>
      <div class="form-row">
        <label class="form-label">Notas internas</label>
        <textarea class="form-textarea" id="ptNotes" placeholder="Referencias, links, instrucciones para el asistente..."></textarea>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary" onclick="closeModal('postModal')">Cancelar</button>
      <button class="btn btn-primary" onclick="savePost()">Guardar</button>
    </div>
  </div>
</div>

<div id="toast"></div>

<script>
// ── STATE ──────────────────────────────────────────────────
const API = 'api.php';
let campaigns = [];
let currentCampaign = null;
let phases = [];
let socials = [];
let posts = [];
let activeFilter = 'all';

const PHASE_COLORS = ['#e8ff57','#57c8ff','#ff6b6b','#4ade80','#f97316','#c084fc','#fb7185','#34d399','#fbbf24','#818cf8'];

const NET_ICONS = {
  Instagram:'📸', Facebook:'👥', TikTok:'🎵', 'Twitter/X':'🐦',
  YouTube:'▶️', LinkedIn:'💼', Pinterest:'📌', 'WhatsApp':'💬'
};
const NET_COLORS = {
  Instagram:'#e1306c', Facebook:'#1877f2', TikTok:'#010101',
  'Twitter/X':'#1da1f2', YouTube:'#ff0000', LinkedIn:'#0a66c2',
  Pinterest:'#e60023', WhatsApp:'#25d366'
};
const TYPE_LABELS = { organic:'🌱 Orgánica', pago:'💰 Pagada', mixta:'⚡ Mixta' };
const STATUS_LABELS = { active:'Activa', planning:'Planeando', paused:'Pausada', completed:'Completada' };

// ── UTILS ──────────────────────────────────────────────────
async function api(data) {
  const fd = new FormData();
  for (const [k,v] of Object.entries(data)) fd.append(k, v ?? '');
  const r = await fetch(API, { method:'POST', body:fd });
  return r.json();
}
async function apiGet(action, params='') {
  const r = await fetch(`${API}?action=${action}&${params}`);
  return r.json();
}

function toast(msg, type='success') {
  const t = document.getElementById('toast');
  t.textContent = msg;
  t.className = `show toast-${type}`;
  setTimeout(() => t.className = '', 2500);
}

function diffDays(a,b) { return Math.round((new Date(b)-new Date(a))/(1000*60*60*24)); }
function weeksBetween(a,b) { return Math.ceil(diffDays(a,b)/7); }
function dateAdd(d,days) {
  const dt = new Date(d); dt.setDate(dt.getDate()+days); return dt.toISOString().slice(0,10);
}

function openModal(id) { document.getElementById(id).classList.add('open'); }
function closeModal(id) { document.getElementById(id).classList.remove('open'); }

// ── CAMPAIGNS ─────────────────────────────────────────────
async function loadCampaigns() {
  const r = await apiGet('get_campaigns');
  campaigns = r.data || [];
  renderSidebar();
  if (!currentCampaign && campaigns.length) selectCampaign(campaigns[0].id);
  if (!campaigns.length) {
    document.getElementById('emptyState').style.display='flex';
    document.getElementById('campaignView').style.display='none';
  }
}

function renderSidebar() {
  const list = document.getElementById('campaignList');
  list.innerHTML = '';
  campaigns.forEach(c => {
    const li = document.createElement('li');
    li.className = 'campaign-item' + (currentCampaign?.id==c.id?' active':'');
    li.innerHTML = `
      <span class="ci-dot" style="background:${c.type==='organic'?'#4edc80':c.type==='pago'?'#57c8ff':'#e8ff57'}"></span>
      <span class="ci-name">${c.name}</span>
      <span class="ci-type type-${c.type}">${c.type}</span>`;
    li.onclick = () => selectCampaign(c.id);
    list.appendChild(li);
  });
}

async function selectCampaign(id) {
  currentCampaign = campaigns.find(c=>c.id==id);
  renderSidebar();
  document.getElementById('emptyState').style.display='none';
  document.getElementById('campaignView').style.display='block';
  renderCampaignHeader();
  switchTab('overview', document.querySelector('[data-tab="overview"]'));
  await Promise.all([loadPhases(), loadSocials(), loadPosts()]);
  renderOverview();
}

function renderCampaignHeader() {
  const c = currentCampaign;
  const typeColors = { organic:'#4edc80', pago:'#57c8ff', mixta:'#e8ff57' };
  document.getElementById('chBadge').innerHTML =
    `<span class="ch-badge-dot" style="background:${typeColors[c.type]}"></span>
     ${TYPE_LABELS[c.type]} · ${STATUS_LABELS[c.status]}`;
  document.getElementById('chTitle').textContent = c.name;
  document.getElementById('chObjective').textContent = c.objective || '';

  const totalWeeks = weeksBetween(c.start_date, c.end_date);
  const today = new Date().toISOString().slice(0,10);
  const elapsed = Math.max(0, diffDays(c.start_date, today));
  const totalDays = diffDays(c.start_date, c.end_date);
  const pct = Math.min(100, Math.round(elapsed/totalDays*100));

  document.getElementById('chMeta').innerHTML = `
    <div class="ch-meta-item">📅 <strong>${c.start_date}</strong> → <strong>${c.end_date}</strong></div>
    <div class="ch-meta-item">📆 <strong>${totalWeeks}</strong> semanas</div>
    <div class="ch-meta-item">⏱ <strong>${pct}%</strong> completado</div>
    ${c.budget>0?`<div class="ch-meta-item">💰 <strong>$${parseFloat(c.budget).toLocaleString()}</strong></div>`:''}`;
}

function openCampaignModal(c=null) {
  document.getElementById('campaignModalTitle').textContent = c ? 'Editar campaña' : 'Nueva campaña';
  document.getElementById('cmpId').value = c?.id || '';
  document.getElementById('cmpName').value = c?.name || '';
  document.getElementById('cmpObjective').value = c?.objective || '';
  document.getElementById('cmpDesc').value = c?.description || '';
  document.getElementById('cmpType').value = c?.type || 'organic';
  document.getElementById('cmpStatus').value = c?.status || 'active';
  document.getElementById('cmpStart').value = c?.start_date || '';
  document.getElementById('cmpEnd').value = c?.end_date || '';
  document.getElementById('cmpBudget').value = c?.budget || '';
  openModal('campaignModal');
}

async function saveCampaign() {
  const name = document.getElementById('cmpName').value.trim();
  const start = document.getElementById('cmpStart').value;
  const end = document.getElementById('cmpEnd').value;
  if (!name||!start||!end) { toast('Completa los campos requeridos','error'); return; }
  const r = await api({
    action:'save_campaign', id:document.getElementById('cmpId').value,
    name, description:document.getElementById('cmpDesc').value,
    type:document.getElementById('cmpType').value,
    status:document.getElementById('cmpStatus').value,
    start_date:start, end_date:end,
    objective:document.getElementById('cmpObjective').value,
    budget:document.getElementById('cmpBudget').value||0
  });
  if (r.ok) { closeModal('campaignModal'); toast('Campaña guardada ✓'); await loadCampaigns(); selectCampaign(r.id); }
}

function editCurrentCampaign() { openCampaignModal(currentCampaign); }

async function deleteCurrentCampaign() {
  if (!confirm(`¿Eliminar la campaña "${currentCampaign.name}"? Esta acción no se puede deshacer.`)) return;
  await api({action:'delete_campaign',id:currentCampaign.id});
  currentCampaign=null;
  toast('Campaña eliminada');
  await loadCampaigns();
  if (campaigns.length) selectCampaign(campaigns[0].id);
  else { document.getElementById('campaignView').style.display='none'; document.getElementById('emptyState').style.display='flex'; }
}

// ── PHASES ────────────────────────────────────────────────
async function loadPhases() {
  const r = await apiGet('get_phases', `campaign_id=${currentCampaign.id}`);
  phases = r.data || [];
}

function renderOverview() {
  const c = currentCampaign;
  const today = new Date().toISOString().slice(0,10);
  const totalWeeks = weeksBetween(c.start_date, c.end_date);

  // Stats
  const totalTasks = phases.reduce((a,p)=>a+(p.tasks_parsed?.length||0),0);
  const doneTasks = phases.reduce((a,p)=>a+(p.tasks_parsed?.filter(t=>t.done).length||0),0);
  const totalPosts = posts.length;
  const publishedPosts = posts.filter(p=>p.status==='publicado').length;

  document.getElementById('statsRow').innerHTML = `
    <div class="stat-card">
      <div class="stat-val" style="color:var(--accent)">${phases.length}</div>
      <div class="stat-label">Fases totales</div>
    </div>
    <div class="stat-card">
      <div class="stat-val" style="color:var(--accent2)">${socials.filter(s=>s.active==1).length}</div>
      <div class="stat-label">Redes activas</div>
    </div>
    <div class="stat-card">
      <div class="stat-val" style="color:var(--success)">${doneTasks}/${totalTasks}</div>
      <div class="stat-label">Tareas completadas</div>
    </div>
    <div class="stat-card">
      <div class="stat-val" style="color:#fb7185">${publishedPosts}/${totalPosts}</div>
      <div class="stat-label">Posts publicados</div>
    </div>`;

  // Timeline
  if (!phases.length) {
    document.getElementById('timelineWrap').innerHTML =
      `<div style="color:var(--muted);text-align:center;padding:32px">No hay fases definidas. Ve a la pestaña <strong>Fases</strong> para agregarlas.</div>`;
    document.getElementById('currentPhaseHighlight').innerHTML='';
    return;
  }

  const elapsedDays = diffDays(c.start_date, today);
  const totalDays = diffDays(c.start_date, c.end_date);
  const todayPct = Math.max(0,Math.min(100,(elapsedDays/totalDays)*100));

  // Weeks row
  const weeksHtml = Array.from({length:totalWeeks},(_,i)=>
    `<div class="timeline-week" style="width:${100/totalWeeks}%">S${i+1}</div>`).join('');

  const phaseBars = phases.map(ph => {
    const pStart = ((ph.week_start-1)/totalWeeks)*100;
    const pWidth = ((ph.week_end - ph.week_start+1)/totalWeeks)*100;
    const isCurrent = ph.status==='active' ||
      (today >= dateAdd(c.start_date,(ph.week_start-1)*7) && today <= dateAdd(c.start_date,ph.week_end*7));
    return `<div class="timeline-phase${isCurrent?' current':''}" style="
      width:${pWidth}%; background:${ph.color}22;
      border-left:3px solid ${ph.color}; color:${ph.color};"
      title="Sem ${ph.week_start}–${ph.week_end}: ${ph.name}"
      onclick="switchTab('phases',document.querySelector('[data-tab=phases]'))"
    >${ph.name}</div>`;
  }).join('');

  document.getElementById('timelineWrap').innerHTML = `
    <div class="timeline-header">
      <h3>📊 Línea de tiempo</h3>
      <span class="timeline-total">${totalWeeks} semanas · ${c.start_date} → ${c.end_date}</span>
    </div>
    <div class="timeline-bar" style="position:relative">
      ${phaseBars}
      <div class="timeline-today" style="left:${todayPct}%"></div>
    </div>
    <div class="timeline-weeks" style="display:flex">${weeksHtml}</div>`;

  // Current phase highlight
  const currentPhase = phases.find(ph => ph.status==='active') ||
    phases.find(ph => {
      const ps = dateAdd(c.start_date,(ph.week_start-1)*7);
      const pe = dateAdd(c.start_date,ph.week_end*7);
      return today>=ps && today<=pe;
    });

  if (currentPhase) {
    const donePh = currentPhase.tasks_parsed?.filter(t=>t.done).length||0;
    const totalPh = currentPhase.tasks_parsed?.length||0;
    const pendingTasks = currentPhase.tasks_parsed?.filter(t=>!t.done)||[];
    document.getElementById('currentPhaseHighlight').innerHTML = `
      <div style="background:var(--surface2);border:1px solid ${currentPhase.color}33;border-radius:16px;padding:24px;margin-top:4px">
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:12px">
          <div style="width:10px;height:10px;border-radius:3px;background:${currentPhase.color}"></div>
          <span style="font-family:'Syne',sans-serif;font-weight:700">Fase actual: ${currentPhase.name}</span>
          <span style="margin-left:auto;color:var(--muted);font-size:13px">Sem ${currentPhase.week_start}–${currentPhase.week_end}</span>
        </div>
        <p style="color:var(--muted);font-size:13px;margin-bottom:16px">${currentPhase.description||'Sin descripción'}</p>
        ${pendingTasks.length ? `
          <div style="font-size:12px;font-weight:600;color:var(--muted);text-transform:uppercase;letter-spacing:1px;margin-bottom:8px">Tareas pendientes</div>
          <ul class="tasks-list">
            ${pendingTasks.slice(0,5).map(t=>`
              <li class="task-item" onclick="toggleTask(${t.id},true,true)">
                <div class="task-check"></div>
                <span class="task-text">${t.task}</span>
              </li>`).join('')}
          </ul>
        ` : `<div style="color:var(--success);font-size:13px">✅ Todas las tareas completadas</div>`}
        ${totalPh>0?`<div class="progress-wrap" style="margin-top:14px">
          <div class="progress-label"><span>Progreso de la fase</span><span>${donePh}/${totalPh}</span></div>
          <div class="progress-bar"><div class="progress-fill" style="width:${Math.round(donePh/totalPh*100)}%;background:${currentPhase.color}"></div></div>
        </div>`:''}
      </div>`;
  } else {
    document.getElementById('currentPhaseHighlight').innerHTML =
      `<div style="color:var(--muted);text-align:center;padding:20px;font-size:13px">
        ${today < c.start_date ? '⏳ La campaña aún no ha comenzado' : today > c.end_date ? '🏁 La campaña ha finalizado' : 'Ninguna fase activa actualmente'}
      </div>`;
  }
}

function renderPhases() {
  const grid = document.getElementById('phasesGrid');
  if (!phases.length) {
    grid.innerHTML = `<div style="color:var(--muted);text-align:center;padding:48px;grid-column:1/-1">No hay fases. <button class="btn btn-primary btn-sm" onclick="openPhaseModal()">+ Crear primera fase</button></div>`;
    return;
  }
  const c = currentCampaign;
  const today = new Date().toISOString().slice(0,10);
  grid.innerHTML = phases.map(ph => {
    const phStart = dateAdd(c.start_date,(ph.week_start-1)*7);
    const phEnd = dateAdd(c.start_date,ph.week_end*7);
    const isCurrent = today>=phStart && today<=phEnd;
    const done = ph.tasks_parsed?.filter(t=>t.done).length||0;
    const total = ph.tasks_parsed?.length||0;
    const pct = total>0?Math.round(done/total*100):0;
    return `
      <div class="phase-card${isCurrent?' current-phase':''}">
        <div class="pc-header">
          <div class="pc-color" style="background:${ph.color}"></div>
          <div class="pc-title">${ph.name}</div>
          <div class="pc-weeks">Sem ${ph.week_start}–${ph.week_end}</div>
          <span class="pc-status-badge status-${ph.status}">${{pending:'Pendiente',active:'Activa',completed:'Completada',paused:'Pausada'}[ph.status]}</span>
          <button class="btn btn-secondary btn-icon btn-sm" onclick="openPhaseModal(${ph.id})">✏️</button>
          <button class="btn btn-danger btn-icon btn-sm" onclick="deletePhase(${ph.id})">🗑️</button>
        </div>
        <div class="pc-body">
          ${ph.description?`<div class="pc-desc">${ph.description}</div>`:''}
          ${total>0?`
            <ul class="tasks-list">
              ${ph.tasks_parsed.map(t=>`
                <li class="task-item${t.done?' done':''}" onclick="toggleTask(${t.id},${!t.done},false)">
                  <div class="task-check"></div>
                  <span class="task-text">${t.task}</span>
                </li>`).join('')}
            </ul>
            <div class="progress-wrap">
              <div class="progress-label"><span>Progreso</span><span>${done}/${total} (${pct}%)</span></div>
              <div class="progress-bar"><div class="progress-fill" style="width:${pct}%;background:${ph.color}"></div></div>
            </div>` : '<div style="color:var(--muted);font-size:13px">Sin tareas definidas</div>'}
        </div>
      </div>`;
  }).join('');
}

function openPhaseModal(id=null) {
  const ph = id ? phases.find(p=>p.id==id) : null;
  document.getElementById('phaseModalTitle').textContent = ph ? 'Editar fase' : 'Nueva fase';
  document.getElementById('phId').value = ph?.id||'';
  document.getElementById('phName').value = ph?.name||'';
  document.getElementById('phDesc').value = ph?.description||'';
  document.getElementById('phWeekStart').value = ph?.week_start||1;
  document.getElementById('phWeekEnd').value = ph?.week_end||4;
  document.getElementById('phStatus').value = ph?.status||'pending';

  // Colors
  const sel = ph?.color||PHASE_COLORS[0];
  document.getElementById('colorRow').innerHTML = PHASE_COLORS.map(col=>
    `<div class="color-opt${col===sel?' selected':''}" style="background:${col}" data-color="${col}" onclick="selectColor(this,'${col}')"></div>`).join('');

  // Tasks
  const taskList = ph?.tasks_parsed||[];
  document.getElementById('taskEditorList').innerHTML = '';
  taskList.forEach(t => addTaskEditor(t.task));
  openModal('phaseModal');
}

function selectColor(el, color) {
  document.querySelectorAll('.color-opt').forEach(e=>e.classList.remove('selected'));
  el.classList.add('selected');
}

function addTaskEditor(val='') {
  const div = document.createElement('div');
  div.className='task-editor-row';
  div.innerHTML=`<input class="form-input task-val" placeholder="Describe la tarea..." value="${val}">
    <button class="btn btn-danger btn-icon btn-sm" onclick="this.parentElement.remove()">×</button>`;
  document.getElementById('taskEditorList').appendChild(div);
}

async function savePhase() {
  const name = document.getElementById('phName').value.trim();
  if (!name) { toast('El nombre es requerido','error'); return; }
  const selColor = document.querySelector('.color-opt.selected')?.dataset.color||PHASE_COLORS[0];
  const tasks = [...document.querySelectorAll('.task-val')].map(i=>({task:i.value.trim(),done:false})).filter(t=>t.task);
  const r = await api({
    action:'save_phase', id:document.getElementById('phId').value,
    campaign_id:currentCampaign.id,
    name, description:document.getElementById('phDesc').value,
    week_start:document.getElementById('phWeekStart').value,
    week_end:document.getElementById('phWeekEnd').value,
    color:selColor, status:document.getElementById('phStatus').value,
    tasks:JSON.stringify(tasks)
  });
  if (r.ok) { closeModal('phaseModal'); toast('Fase guardada ✓'); await loadPhases(); renderPhases(); renderOverview(); }
}

async function deletePhase(id) {
  if (!confirm('¿Eliminar esta fase?')) return;
  await api({action:'delete_phase',id});
  toast('Fase eliminada'); await loadPhases(); renderPhases(); renderOverview();
}

async function toggleTask(taskId, done, fromOverview) {
  await api({action:'toggle_task',task_id:taskId,done:done?1:0});
  await loadPhases();
  if (fromOverview) renderOverview(); else renderPhases();
}

// ── SOCIALS ───────────────────────────────────────────────
async function loadSocials() {
  const r = await apiGet('get_socials',`campaign_id=${currentCampaign.id}`);
  socials = r.data||[];
}

function renderSocials() {
  const grid = document.getElementById('socialsGrid');
  if (!socials.length) {
    grid.innerHTML=`<div style="color:var(--muted);text-align:center;padding:48px;grid-column:1/-1">Sin redes definidas. <button class="btn btn-primary btn-sm" onclick="openSocialModal()">+ Agregar red</button></div>`;
    return;
  }
  grid.innerHTML = socials.map(s=>{
    const ic = NET_ICONS[s.network]||'🌐';
    const col = NET_COLORS[s.network]||'#888';
    return `
      <div class="social-card${!parseInt(s.active)?' sc-inactive':''}">
        ${!parseInt(s.active)?'<div class="sc-inactive-badge">INACTIVA</div>':''}
        <div class="sc-header">
          <div class="sc-icon" style="background:${col}22">${ic}</div>
          <div>
            <div class="sc-name">${s.network}</div>
            <div class="sc-handle">${s.handle||'Sin usuario'}</div>
          </div>
          <div style="margin-left:auto;display:flex;gap:6px">
            <button class="btn btn-secondary btn-icon btn-sm" onclick="openSocialModal(${s.id})">✏️</button>
            <button class="btn btn-danger btn-icon btn-sm" onclick="deleteSocial(${s.id})">🗑️</button>
          </div>
        </div>
        ${s.goal?`<div class="sc-row"><span class="sc-row-label">🎯 Objetivo</span><span class="sc-row-val">${s.goal}</span></div>`:''}
        ${s.post_frequency?`<div class="sc-row"><span class="sc-row-label">📅 Frecuencia</span><span class="sc-row-val">${s.post_frequency}</span></div>`:''}
      </div>`;
  }).join('');
}

function openSocialModal(id=null) {
  const s = id ? socials.find(x=>x.id==id) : null;
  document.getElementById('scId').value = s?.id||'';
  document.getElementById('scNetwork').value = s?.network||'Instagram';
  document.getElementById('scHandle').value = s?.handle||'';
  document.getElementById('scGoal').value = s?.goal||'';
  document.getElementById('scFreq').value = s?.post_frequency||'';
  document.getElementById('scActive').value = s ? String(s.active) : '1';
  openModal('socialModal');
}

async function saveSocial() {
  const r = await api({
    action:'save_social', id:document.getElementById('scId').value,
    campaign_id:currentCampaign.id,
    network:document.getElementById('scNetwork').value,
    handle:document.getElementById('scHandle').value,
    goal:document.getElementById('scGoal').value,
    post_frequency:document.getElementById('scFreq').value,
    active:document.getElementById('scActive').value
  });
  if (r.ok) { closeModal('socialModal'); toast('Red guardada ✓'); await loadSocials(); renderSocials(); renderOverview(); }
}

async function deleteSocial(id) {
  if (!confirm('¿Eliminar esta red?')) return;
  await api({action:'delete_social',id});
  toast('Red eliminada'); await loadSocials(); renderSocials(); renderOverview();
}

// ── POSTS ─────────────────────────────────────────────────
async function loadPosts() {
  const r = await apiGet('get_posts',`campaign_id=${currentCampaign.id}`);
  posts = r.data||[];
}

function renderPosts() {
  // Filters
  const networks = [...new Set(posts.map(p=>p.network))];
  document.getElementById('contentFilters').innerHTML =
    `<button class="filter-btn${activeFilter==='all'?' active':''}" onclick="setFilter('all')">Todos (${posts.length})</button>`+
    ['draft','listo','publicado','cancelado'].map(s=>
      `<button class="filter-btn${activeFilter===s?' active':''}" onclick="setFilter('${s}')">${{draft:'✏️ Borrador',listo:'✅ Listo',publicado:'🚀 Publicado',cancelado:'❌ Cancelado'}[s]} (${posts.filter(p=>p.status===s).length})</button>`
    ).join('')+
    networks.map(n=>`<button class="filter-btn${activeFilter===n?' active':''}" onclick="setFilter('${n}')">${NET_ICONS[n]||'🌐'} ${n}</button>`).join('');

  const filtered = activeFilter==='all' ? posts : posts.filter(p=>p.status===activeFilter||p.network===activeFilter);
  if (!filtered.length) {
    document.getElementById('postsGrid').innerHTML=`<div style="color:var(--muted);text-align:center;padding:48px">Sin contenido aquí. <button class="btn btn-primary btn-sm" onclick="openPostModal()">+ Crear post</button></div>`;
    return;
  }

  const statusCls={draft:'pstatus-draft',listo:'pstatus-listo',publicado:'pstatus-publicado',cancelado:'pstatus-cancelado'};
  const statusNext={draft:'listo',listo:'publicado',publicado:'draft',cancelado:'draft'};
  const typeLbl={post:'📄 Post',reel:'🎬 Reel',story:'⭕ Story',carrusel:'🔄 Carrusel',live:'🔴 Live',articulo:'📰 Artículo',email:'📧 Email',ad:'💰 Anuncio'};

  document.getElementById('postsGrid').innerHTML = filtered.map(p=>{
    const ic = NET_ICONS[p.network]||'🌐';
    const col = NET_COLORS[p.network]||'#888';
    const ph = phases.find(x=>x.id==p.phase_id);
    return `
      <div class="post-card">
        <div class="post-net-badge" style="background:${col}22">${ic}</div>
        <div class="post-info">
          <div class="post-title">${p.title}</div>
          ${p.description?`<div class="post-desc">${p.description}</div>`:''}
          <div class="post-meta">
            <span class="post-meta-tag">${typeLbl[p.content_type]||p.content_type}</span>
            ${p.scheduled_date?`<span class="post-meta-tag">📅 ${p.scheduled_date}</span>`:''}
            ${ph?`<span class="post-meta-tag" style="color:${ph.color}">● ${ph.name}</span>`:''}
            ${p.notes?`<span class="post-meta-tag" title="${p.notes}">📌 Notas</span>`:''}
          </div>
        </div>
        <div style="display:flex;gap:6px;flex-shrink:0;align-items:flex-start">
          <button class="post-status ${statusCls[p.status]}" onclick="cyclePostStatus(${p.id},'${statusNext[p.status]}')" title="Cambiar estado">
            ${{draft:'Borrador',listo:'Listo',publicado:'Publicado',cancelado:'Cancelado'}[p.status]}
          </button>
          <button class="btn btn-secondary btn-icon btn-sm" onclick="openPostModal(${p.id})">✏️</button>
          <button class="btn btn-danger btn-icon btn-sm" onclick="deletePost(${p.id})">🗑️</button>
        </div>
      </div>`;
  }).join('');
}

function setFilter(f) { activeFilter=f; renderPosts(); }

async function cyclePostStatus(id, newStatus) {
  await api({action:'update_post_status',id,status:newStatus});
  await loadPosts(); renderPosts(); renderOverview();
}

function openPostModal(id=null) {
  const p = id ? posts.find(x=>x.id==id) : null;
  document.getElementById('postModalTitle').textContent = p?'Editar contenido':'Nuevo contenido';
  document.getElementById('ptId').value = p?.id||'';
  document.getElementById('ptTitle').value = p?.title||'';
  document.getElementById('ptType').value = p?.content_type||'post';
  document.getElementById('ptDate').value = p?.scheduled_date||'';
  document.getElementById('ptDesc').value = p?.description||'';
  document.getElementById('ptStatus').value = p?.status||'draft';
  document.getElementById('ptNotes').value = p?.notes||'';

  const netSel = document.getElementById('ptNetwork');
  netSel.innerHTML = socials.map(s=>`<option value="${s.network}"${p?.network===s.network?' selected':''}>${NET_ICONS[s.network]||'🌐'} ${s.network}</option>`).join('') ||
    '<option value="Instagram">📸 Instagram</option>';

  const phSel = document.getElementById('ptPhase');
  phSel.innerHTML = `<option value="">Sin fase</option>`+phases.map(ph=>`<option value="${ph.id}"${p?.phase_id==ph.id?' selected':''}>${ph.name}</option>`).join('');

  if (p?.network) netSel.value=p.network;
  openModal('postModal');
}

async function savePost() {
  const title = document.getElementById('ptTitle').value.trim();
  if (!title) { toast('El título es requerido','error'); return; }
  const r = await api({
    action:'save_post', id:document.getElementById('ptId').value,
    campaign_id:currentCampaign.id,
    phase_id:document.getElementById('ptPhase').value,
    network:document.getElementById('ptNetwork').value,
    content_type:document.getElementById('ptType').value,
    title, description:document.getElementById('ptDesc').value,
    scheduled_date:document.getElementById('ptDate').value,
    status:document.getElementById('ptStatus').value,
    notes:document.getElementById('ptNotes').value
  });
  if (r.ok) { closeModal('postModal'); toast('Contenido guardado ✓'); await loadPosts(); renderPosts(); renderOverview(); }
}

async function deletePost(id) {
  if (!confirm('¿Eliminar este post?')) return;
  await api({action:'delete_post',id});
  toast('Post eliminado'); await loadPosts(); renderPosts(); renderOverview();
}

// ── TABS ──────────────────────────────────────────────────
function switchTab(tab, btn) {
  document.querySelectorAll('.tab-btn').forEach(b=>b.classList.remove('active'));
  document.querySelectorAll('.tab-content').forEach(c=>c.classList.remove('active'));
  if (btn) btn.classList.add('active');
  document.getElementById(`tab-${tab}`)?.classList.add('active');
  if (tab==='phases') renderPhases();
  else if (tab==='socials') renderSocials();
  else if (tab==='content') renderPosts();
  else if (tab==='overview') renderOverview();
}

// Close modal on overlay click
document.querySelectorAll('.modal-overlay').forEach(m=>{
  m.addEventListener('click', e=>{ if(e.target===m) m.classList.remove('open'); });
});

// ── INIT ──────────────────────────────────────────────────
loadCampaigns();
</script>
</body>
</html>
