<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TODO Board</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --todo-color:     #6366f1;
            --progress-color: #f59e0b;
            --done-color:     #10b981;
            --bg:             #f1f5f9;
            --card-bg:        #ffffff;
            --text:           #1e293b;
            --muted:          #94a3b8;
            --border:         #e2e8f0;
            --radius:         10px;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            user-select: none;
        }

        /* ── Header ── */
        header {
            background: #fff;
            border-bottom: 1px solid var(--border);
            padding: 0.875rem 1.25rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            flex-wrap: wrap;
        }

        header h1 { font-size: 1.3rem; font-weight: 700; flex-shrink: 0; }

        .search-wrap {
            position: relative;
            flex: 1;
            min-width: 150px;
            max-width: 280px;
        }

        .search-wrap svg {
            position: absolute;
            left: 9px; top: 50%;
            transform: translateY(-50%);
            color: var(--muted);
            pointer-events: none;
        }

        .search-wrap input {
            width: 100%;
            padding: 0.48rem 0.75rem 0.48rem 2.1rem;
            border: 1.5px solid var(--border);
            border-radius: 8px;
            font-size: 0.875rem;
            outline: none;
            background: var(--bg);
            transition: border-color 0.15s;
        }

        .search-wrap input:focus { border-color: var(--todo-color); background: #fff; }

        .btn-week {
            display: flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.45rem 0.85rem;
            border: 1.5px solid var(--border);
            border-radius: 8px;
            background: #fff;
            font-size: 0.82rem;
            font-weight: 600;
            color: #555;
            cursor: pointer;
            white-space: nowrap;
            transition: all 0.15s;
            flex-shrink: 0;
        }

        .btn-week:hover { border-color: var(--todo-color); color: var(--todo-color); }
        .btn-week.active { background: var(--todo-color); border-color: var(--todo-color); color: #fff; }

        .filter-bar {
            width: 100%;
            display: none;
            align-items: center;
            gap: 0.5rem;
            padding: 0.4rem 1.25rem;
            background: #eef2ff;
            border-bottom: 1px solid #c7d2fe;
            font-size: 0.8rem;
            color: var(--todo-color);
            font-weight: 500;
        }

        .filter-bar.show { display: flex; }
        .filter-bar .clear { margin-left: auto; cursor: pointer; color: #818cf8; font-size: 0.78rem; text-decoration: underline; }

        .add-form { display: flex; gap: 0.4rem; flex: 1; min-width: 200px; }

        .add-form input {
            flex: 1;
            padding: 0.48rem 0.75rem;
            border: 1.5px solid var(--border);
            border-radius: 8px;
            font-size: 0.875rem;
            outline: none;
            transition: border-color 0.15s;
        }

        .add-form input:focus { border-color: var(--todo-color); }

        .add-form button {
            padding: 0.48rem 0.9rem;
            background: var(--todo-color);
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 0.875rem;
            font-weight: 600;
            cursor: pointer;
            white-space: nowrap;
            transition: opacity 0.15s;
        }

        .add-form button:hover { opacity: 0.85; }

        /* ── Board ── */
        .board {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1rem;
            padding: 1.25rem;
            align-items: start;
        }

        @media (max-width: 820px) { .board { grid-template-columns: 1fr; } }

        /* ── Column ── */
        .column {
            background: #e8edf4;
            border-radius: 12px;
            padding: 0.75rem;
            min-height: 200px;
            transition: background 0.15s;
        }

        .col-header {
            display: flex;
            align-items: center;
            gap: 0.45rem;
            margin-bottom: 0.75rem;
            padding: 0 0.2rem;
        }

        .col-dot { width: 9px; height: 9px; border-radius: 50%; flex-shrink: 0; }
        .column[data-status="todo"]        .col-dot { background: var(--todo-color); }
        .column[data-status="in_progress"] .col-dot { background: var(--progress-color); }
        .column[data-status="done"]        .col-dot { background: var(--done-color); }

        .col-title { font-weight: 700; font-size: 0.875rem; }
        .col-count {
            margin-left: auto;
            background: rgba(0,0,0,0.08);
            border-radius: 20px;
            padding: 1px 8px;
            font-size: 0.75rem;
            font-weight: 600;
            color: #555;
        }

        /* ── Card list drop zone ── */
        .card-list {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            min-height: 60px;
            border-radius: 8px;
            padding: 2px;
            transition: background 0.15s, box-shadow 0.15s;
        }

        .card-list.drag-over {
            background: rgba(99, 102, 241, 0.07);
            box-shadow: inset 0 0 0 2px rgba(99, 102, 241, 0.35);
        }

        /* ── Drop placeholder ── */
        .drop-placeholder {
            border: 2px dashed #a5b4fc;
            border-radius: var(--radius);
            background: rgba(99, 102, 241, 0.05);
            height: 64px;
            flex-shrink: 0;
        }

        /* ── Card ── */
        .card {
            background: var(--card-bg);
            border-radius: var(--radius);
            padding: 0.7rem 0.75rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.07);
            cursor: grab;
            transition: box-shadow 0.15s, opacity 0.15s, transform 0.15s;
        }

        .card:hover { box-shadow: 0 3px 10px rgba(0,0,0,0.11); }
        .card:active { cursor: grabbing; }
        .card.hidden { display: none; }

        .card.dragging {
            opacity: 0.4;
            transform: scale(0.97);
            cursor: grabbing;
        }

        .card-top { display: flex; align-items: flex-start; gap: 0.5rem; }

        .card-title {
            flex: 1;
            font-size: 0.875rem;
            line-height: 1.45;
            word-break: break-word;
            cursor: text;
        }

        .column[data-status="done"] .card-title { text-decoration: line-through; color: var(--muted); }

        .card-title-edit {
            flex: 1;
            font-size: 0.875rem;
            padding: 2px 5px;
            border: 1.5px solid var(--todo-color);
            border-radius: 5px;
            outline: none;
            cursor: text;
        }

        .btn-del {
            background: none;
            border: none;
            color: #ccc;
            cursor: pointer;
            font-size: 0.95rem;
            padding: 1px 3px;
            border-radius: 4px;
            flex-shrink: 0;
            transition: color 0.15s;
        }

        .btn-del:hover { color: #ef4444; }

        .card-meta {
            display: flex;
            align-items: center;
            gap: 0.3rem;
            margin-top: 0.5rem;
            font-size: 0.72rem;
            color: var(--muted);
        }

        .card-meta svg { flex-shrink: 0; }

        .week-badge {
            background: #eef2ff;
            color: var(--todo-color);
            border-radius: 20px;
            padding: 0 6px;
            font-weight: 600;
            font-size: 0.68rem;
        }

        /* drag hint */
        .drag-hint {
            display: flex;
            align-items: center;
            gap: 0.3rem;
            font-size: 0.7rem;
            color: var(--muted);
            margin-top: 0.45rem;
        }

        .drag-hint svg { flex-shrink: 0; }

        /* empty state */
        .col-empty {
            text-align: center;
            padding: 1.5rem 0.5rem;
            color: var(--muted);
            font-size: 0.8rem;
        }

        /* dialog */
        .backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.35);
            z-index: 200;
            align-items: center;
            justify-content: center;
        }

        .backdrop.open { display: flex; }

        .dialog {
            background: #fff;
            border-radius: 12px;
            padding: 1.5rem;
            width: 300px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.2);
        }

        .dialog h3 { font-size: 1rem; margin-bottom: 0.4rem; }
        .dialog p  { color: var(--muted); font-size: 0.875rem; margin-bottom: 1.25rem; }
        .dialog-btns { display: flex; gap: 0.5rem; justify-content: flex-end; }

        .dialog-btns button {
            padding: 0.45rem 1rem;
            border-radius: 7px;
            font-size: 0.875rem;
            font-weight: 500;
            cursor: pointer;
            border: none;
        }

        .btn-cancel  { background: #f1f5f9; color: var(--text); }
        .btn-del-cfm { background: #ef4444; color: #fff; }
        .btn-cancel:hover  { background: #e2e8f0; }
        .btn-del-cfm:hover { background: #dc2626; }

        /* ── Trash button ── */
        .btn-trash {
            display: flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.45rem 0.85rem;
            border: 1.5px solid var(--border);
            border-radius: 8px;
            background: #fff;
            font-size: 0.82rem;
            font-weight: 600;
            color: #555;
            cursor: pointer;
            white-space: nowrap;
            transition: all 0.15s;
            flex-shrink: 0;
            position: relative;
        }

        .btn-trash:hover { border-color: #ef4444; color: #ef4444; }
        .btn-trash.active { background: #fef2f2; border-color: #ef4444; color: #ef4444; }

        .trash-badge {
            display: none;
            position: absolute;
            top: -6px; right: -6px;
            background: #ef4444;
            color: #fff;
            border-radius: 20px;
            font-size: 0.65rem;
            font-weight: 700;
            padding: 0 5px;
            min-width: 16px;
            height: 16px;
            line-height: 16px;
            text-align: center;
        }

        .trash-badge.show { display: block; }

        /* ── Trash panel ── */
        .trash-panel {
            display: none;
            background: #fff;
            border-top: 2px solid #fca5a5;
            padding: 1rem 1.25rem 1.5rem;
        }

        .trash-panel.open { display: block; }

        .trash-panel-header {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1rem;
            padding-bottom: 0.75rem;
            border-bottom: 1px solid var(--border);
        }

        .trash-panel-header h2 {
            font-size: 0.95rem;
            font-weight: 700;
            color: #ef4444;
        }

        .trash-panel-header .trash-tip {
            margin-left: auto;
            font-size: 0.75rem;
            color: var(--muted);
        }

        .trash-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 0.6rem;
        }

        .trash-card {
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-radius: var(--radius);
            padding: 0.65rem 0.75rem;
        }

        .trash-card-title {
            font-size: 0.875rem;
            color: #6b7280;
            text-decoration: line-through;
            word-break: break-word;
            margin-bottom: 0.4rem;
        }

        .trash-card-meta {
            font-size: 0.7rem;
            color: #fca5a5;
            margin-bottom: 0.6rem;
        }

        .trash-card-actions {
            display: flex;
            gap: 0.4rem;
        }

        .btn-restore {
            font-size: 0.72rem;
            padding: 3px 10px;
            border-radius: 20px;
            border: 1.5px solid #6366f1;
            background: none;
            color: #6366f1;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.15s;
        }

        .btn-restore:hover { background: #6366f1; color: #fff; }

        .btn-destroy {
            font-size: 0.72rem;
            padding: 3px 10px;
            border-radius: 20px;
            border: 1.5px solid #fca5a5;
            background: none;
            color: #ef4444;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.15s;
        }

        .btn-destroy:hover { background: #ef4444; color: #fff; border-color: #ef4444; }

        .trash-empty {
            grid-column: 1 / -1;
            text-align: center;
            padding: 2rem;
            color: var(--muted);
            font-size: 0.875rem;
        }
    </style>
</head>
<body>

<?php
function fmtDate(string $dt): string {
    $ts  = strtotime($dt);
    if ($ts >= strtotime('today'))     return '오늘';
    if ($ts >= strtotime('yesterday')) return '어제';
    $weekStart = mktime(0, 0, 0, (int)date('n'), (int)date('j') - ((int)date('N') - 1));
    if ($ts >= $weekStart)             return date('n/j(D)', $ts);
    return date('Y.m.d', $ts);
}

function isThisWeek(string $dt): bool {
    $ts        = strtotime($dt);
    $weekStart = mktime(0, 0, 0, (int)date('n'), (int)date('j') - ((int)date('N') - 1));
    return $ts >= $weekStart && $ts <= $weekStart + 7 * 86400 - 1;
}

function renderCard(array $todo): string {
    $id           = $todo['id'];
    $rawTitle     = esc($todo['title'], 'attr');           // for data-raw attribute
    $displayTitle = str_replace(' / ', '<br>', esc($todo['title'])); // / → line break
    $createdAt    = $todo['created_at'] ?? '';
    $dateLabel    = $createdAt ? fmtDate($createdAt) : '';
    $weekBadge    = ($createdAt && isThisWeek($createdAt)) ? '<span class="week-badge">이번주</span>' : '';
    $rawDate      = $createdAt ? substr($createdAt, 0, 10) : '';

    return <<<HTML
<div class="card" draggable="true" data-id="{$id}" data-created="{$rawDate}">
    <div class="card-top">
        <span class="card-title" data-raw="{$rawTitle}" title="더블클릭해서 수정">{$displayTitle}</span>
        <button class="btn-del" aria-label="삭제">✕</button>
    </div>
    <div class="card-meta">
        <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>
        </svg>
        {$dateLabel} {$weekBadge}
    </div>
    <div class="drag-hint">
        <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="9" cy="5" r="1" fill="currentColor"/><circle cx="15" cy="5" r="1" fill="currentColor"/>
            <circle cx="9" cy="12" r="1" fill="currentColor"/><circle cx="15" cy="12" r="1" fill="currentColor"/>
            <circle cx="9" cy="19" r="1" fill="currentColor"/><circle cx="15" cy="19" r="1" fill="currentColor"/>
        </svg>
        드래그해서 이동
    </div>
</div>
HTML;
}

$columns = [
    'todo'        => 'TODO',
    'in_progress' => 'In Progress',
    'done'        => 'Done',
];
?>

<header>
    <h1><a href="<?= base_url() ?>" style="text-decoration:none;color:inherit;">📋 TODO Board</a></h1>

    <div class="search-wrap">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/>
        </svg>
        <input type="text" id="searchInput" placeholder="검색..." value="<?= esc($search) ?>" autocomplete="off">
    </div>

    <button class="btn-trash" id="btnTrash" title="휴지통">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6M14 11v6"/><path d="M9 6V4h6v2"/>
        </svg>
        휴지통
        <span class="trash-badge" id="trashBadge"></span>
    </button>

    <button class="btn-week" id="btnWeek"
        title="이번주 (<?= date('m/d', mktime(0,0,0,(int)date('n'),(int)date('j')-((int)date('N')-1))) ?> ~ <?= date('m/d', mktime(0,0,0,(int)date('n'),(int)date('j')+(7-(int)date('N')))) ?>)">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>
        </svg>
        이번주
    </button>

    <form class="add-form" id="addForm">
        <input type="text" id="newTitle" placeholder="새 할 일 입력..." maxlength="100" autocomplete="off">
        <button type="submit">+ 추가</button>
    </form>
</header>

<div class="filter-bar" id="filterBar">
    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>
    </svg>
    이번주 할 일만 표시 중
    <span class="clear" id="clearWeek">필터 해제</span>
</div>

<!-- Trash panel -->
<div class="trash-panel" id="trashPanel">
    <div class="trash-panel-header">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#ef4444" stroke-width="2">
            <polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6M14 11v6"/><path d="M9 6V4h6v2"/>
        </svg>
        <h2>휴지통</h2>
        <span class="trash-tip">복원하거나 영구 삭제할 수 있습니다</span>
    </div>
    <div class="trash-list" id="trashList">
        <div class="trash-empty">불러오는 중...</div>
    </div>
</div>

<main class="board">
    <?php foreach ($columns as $status => $label): ?>
    <section class="column" data-status="<?= $status ?>">
        <div class="col-header">
            <span class="col-dot"></span>
            <span class="col-title"><?= $label ?></span>
            <span class="col-count" id="count-<?= $status ?>"><?= count($grouped[$status]) ?></span>
        </div>
        <div class="card-list" id="list-<?= $status ?>">
            <?php if (empty($grouped[$status])): ?>
                <div class="col-empty">비어 있습니다</div>
            <?php else: ?>
                <?php foreach ($grouped[$status] as $todo): ?>
                    <?= renderCard($todo) ?>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>
    <?php endforeach; ?>
</main>

<!-- Delete dialog -->
<div class="backdrop" id="delDialog">
    <div class="dialog">
        <h3>삭제 확인</h3>
        <p>이 항목을 삭제하시겠습니까?</p>
        <div class="dialog-btns">
            <button class="btn-cancel" id="cancelDel">취소</button>
            <button class="btn-del-cfm" id="confirmDel">삭제</button>
        </div>
    </div>
</div>

<script>
const BASE = '<?= base_url() ?>';
let pendingDelId  = null;
let weekFilterOn  = false;
let draggingCard  = null;
let placeholder   = null;

/* ── API ── */
function api(method, path, body) {
    const opts = { method, headers: { 'X-Requested-With': 'XMLHttpRequest' } };
    if (body) {
        if (method === 'POST') {
            const fd = new FormData();
            Object.entries(body).forEach(([k, v]) => fd.append(k, v));
            opts.body = fd;
        } else {
            opts.headers['Content-Type'] = 'application/json';
            opts.body = JSON.stringify(body);
        }
    }
    return fetch(BASE + path, opts).then(r => r.json());
}

function apiJSON(path, body) {
    return fetch(BASE + path, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        body: JSON.stringify(body),
    }).then(r => r.json());
}

/* ── Persist column order to DB ── */
function saveOrder(status) {
    const ids = [...document.querySelectorAll(`#list-${status} .card`)].map(c => c.dataset.id);
    if (ids.length === 0) return;
    apiJSON('todos/reorder', { ids });
}

/* ── This-week helpers ── */
function thisWeekRange() {
    const now = new Date();
    const day = now.getDay();
    const diff = day === 0 ? -6 : 1 - day;
    const mon = new Date(now);
    mon.setDate(now.getDate() + diff); mon.setHours(0, 0, 0, 0);
    const sun = new Date(mon);
    sun.setDate(mon.getDate() + 6);   sun.setHours(23, 59, 59, 999);
    return { mon, sun };
}

function isThisWeekDate(dateStr) {
    if (!dateStr) return false;
    const d = new Date(dateStr + 'T00:00:00');
    const { mon, sun } = thisWeekRange();
    return d >= mon && d <= sun;
}

function fmtDate(dateStr) {
    if (!dateStr) return '';
    const d     = new Date(dateStr + 'T00:00:00');
    const today = new Date(); today.setHours(0, 0, 0, 0);
    const yest  = new Date(today); yest.setDate(today.getDate() - 1);
    if (d >= today) return '오늘';
    if (d >= yest)  return '어제';
    const { mon } = thisWeekRange();
    if (d >= mon) {
        const days = ['일','월','화','수','목','금','토'];
        return `${d.getMonth()+1}/${d.getDate()}(${days[d.getDay()]})`;
    }
    return `${d.getFullYear()}.${String(d.getMonth()+1).padStart(2,'0')}.${String(d.getDate()).padStart(2,'0')}`;
}

/* ── Title helpers ── */
function escHtml(str) {
    return String(str)
        .replace(/&/g, '&amp;').replace(/</g, '&lt;')
        .replace(/>/g, '&gt;').replace(/"/g, '&quot;');
}
function titleHtml(raw) { return escHtml(raw).replace(/ \/ /g, '<br>'); }

/* ── Build card (JS) ── */
function buildCard(todo) {
    const rawDate = (todo.created_at || '').slice(0, 10);
    const inWeek  = isThisWeekDate(rawDate);
    const card    = document.createElement('div');
    card.className   = 'card';
    card.draggable   = true;
    card.dataset.id      = todo.id;
    card.dataset.created = rawDate;

    const top  = document.createElement('div'); top.className = 'card-top';
    const span = document.createElement('span'); span.className = 'card-title';
    span.title = '더블클릭해서 수정';
    span.dataset.raw = todo.title;
    span.innerHTML   = titleHtml(todo.title);
    const del = document.createElement('button'); del.className = 'btn-del';
    del.setAttribute('aria-label', '삭제'); del.textContent = '✕';
    top.append(span, del);

    const meta = document.createElement('div'); meta.className = 'card-meta';
    meta.innerHTML = `<svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>
    </svg>${fmtDate(rawDate)}${inWeek ? ' <span class="week-badge">이번주</span>' : ''}`;

    const hint = document.createElement('div'); hint.className = 'drag-hint';
    hint.innerHTML = `<svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <circle cx="9" cy="5" r="1" fill="currentColor"/><circle cx="15" cy="5" r="1" fill="currentColor"/>
        <circle cx="9" cy="12" r="1" fill="currentColor"/><circle cx="15" cy="12" r="1" fill="currentColor"/>
        <circle cx="9" cy="19" r="1" fill="currentColor"/><circle cx="15" cy="19" r="1" fill="currentColor"/>
    </svg>드래그해서 이동`;

    card.append(top, meta, hint);
    attachCardEvents(card);
    return card;
}

/* ── Placeholder ── */
function createPlaceholder() {
    const el = document.createElement('div');
    el.className = 'drop-placeholder';
    return el;
}

function removePlaceholder() {
    placeholder?.remove();
    placeholder = null;
}

/* ── Get element to insert before based on cursor Y ── */
function getInsertBefore(list, y) {
    const cards = [...list.querySelectorAll('.card:not(.dragging)')];
    for (const card of cards) {
        const rect = card.getBoundingClientRect();
        if (y < rect.top + rect.height / 2) return card;
    }
    return null; // append at end
}

/* ── Drag & Drop ── */
function initDragOnCard(card) {
    card.addEventListener('dragstart', e => {
        draggingCard = card;
        e.dataTransfer.effectAllowed = 'move';
        e.dataTransfer.setData('text/plain', card.dataset.id);
        placeholder = createPlaceholder();
        setTimeout(() => card.classList.add('dragging'), 0);
    });

    card.addEventListener('dragend', () => {
        card.classList.remove('dragging');
        removePlaceholder();
        draggingCard = null;
        document.querySelectorAll('.card-list').forEach(l => l.classList.remove('drag-over'));
    });
}

function initDropOnList(list) {
    list.addEventListener('dragover', e => {
        e.preventDefault();
        e.dataTransfer.dropEffect = 'move';
        if (!draggingCard) return;

        list.classList.add('drag-over');

        const before = getInsertBefore(list, e.clientY);
        if (before) {
            list.insertBefore(placeholder, before);
        } else {
            list.appendChild(placeholder);
        }
    });

    list.addEventListener('dragleave', e => {
        if (!list.contains(e.relatedTarget)) {
            list.classList.remove('drag-over');
        }
    });

    list.addEventListener('drop', async e => {
        e.preventDefault();
        list.classList.remove('drag-over');
        if (!draggingCard) return;

        const card      = draggingCard;
        const fromList  = card.closest('.card-list');
        const fromStatus = card.closest('.column').dataset.status;
        const toStatus  = list.closest('.column').dataset.status;

        // insert card at placeholder position
        const before = getInsertBefore(list, e.clientY);
        removePlaceholder();

        if (before) list.insertBefore(card, before);
        else        list.appendChild(card);

        card.classList.remove('dragging');

        // status changed — call API
        if (fromStatus !== toStatus) {
            const res = await api('POST', `todos/${card.dataset.id}/status`, { status: toStatus });
            if (!res.success) {
                alert(res.message);
                fromList.appendChild(card);
                return;
            }
            updateCount(fromStatus);
            updateCount(toStatus);
            saveOrder(fromStatus);
            saveOrder(toStatus);
        } else {
            saveOrder(toStatus);
        }
    });
}

/* ── Attach all events to a card ── */
function attachCardEvents(card) {
    initDragOnCard(card);

    card.querySelector('.card-title')?.addEventListener('dblclick', () =>
        startEdit(card, card.querySelector('.card-title')));

    card.querySelector('.btn-del')?.addEventListener('click', () => {
        pendingDelId = card.dataset.id;
        document.getElementById('delDialog').classList.add('open');
    });
}

/* ── Init existing cards & lists ── */
document.querySelectorAll('.card').forEach(attachCardEvents);
document.querySelectorAll('.card-list').forEach(initDropOnList);

/* ── Count & empty state ── */
function updateCount(status) {
    const list    = document.getElementById('list-' + status);
    const visible = list.querySelectorAll('.card:not(.hidden)').length;
    const total   = list.querySelectorAll('.card').length;
    document.getElementById('count-' + status).textContent = visible;

    let empty = list.querySelector('.col-empty');
    if (visible === 0) {
        if (!empty) {
            empty = document.createElement('div');
            empty.className = 'col-empty';
            list.appendChild(empty);
        }
        empty.textContent = total === 0 ? '비어 있습니다' : '해당 항목 없음';
    } else if (empty) {
        empty.remove();
    }
}

/* ── Unified visibility ── */
function isVisible(card) {
    const q     = document.getElementById('searchInput').value.trim().toLowerCase();
    const el    = card.querySelector('.card-title, .card-title-edit');
    const title = (el?.dataset?.raw ?? el?.textContent ?? '').toLowerCase();
    if (q && !title.includes(q)) return false;
    if (weekFilterOn && !isThisWeekDate(card.dataset.created)) return false;
    return true;
}

function applyFilters() {
    document.querySelectorAll('.card').forEach(card =>
        card.classList.toggle('hidden', !isVisible(card)));
    ['todo', 'in_progress', 'done'].forEach(updateCount);
}

/* ── Inline edit ── */
function startEdit(card, span) {
    const orig  = span.dataset.raw ?? span.textContent;
    const input = document.createElement('input');
    input.type = 'text'; input.className = 'card-title-edit';
    input.value = orig; input.maxLength = 100;
    span.replaceWith(input);
    input.focus(); input.select();

    async function commit() {
        const val     = input.value.trim();
        const newSpan = document.createElement('span');
        newSpan.className = 'card-title'; newSpan.title = '더블클릭해서 수정';
        if (!val || val === orig) {
            newSpan.dataset.raw = orig;
            newSpan.innerHTML   = titleHtml(orig);
        } else {
            const res = await api('PUT', `todos/${card.dataset.id}`, { title: val });
            const saved = res.success ? res.todo.title : orig;
            if (!res.success) alert(res.message);
            newSpan.dataset.raw = saved;
            newSpan.innerHTML   = titleHtml(saved);
        }
        input.replaceWith(newSpan);
        newSpan.addEventListener('dblclick', () => startEdit(card, newSpan));
    }

    input.addEventListener('keydown', e => {
        if (e.key === 'Enter')  { e.preventDefault(); commit(); }
        if (e.key === 'Escape') { input.value = orig;  commit(); }
    });
    input.addEventListener('blur', commit);
}

/* ── Add todo ── */
document.getElementById('addForm').addEventListener('submit', async e => {
    e.preventDefault();
    const input = document.getElementById('newTitle');
    const title = input.value.trim();
    if (!title) { input.focus(); return; }

    const res = await api('POST', 'todos', { title });
    if (!res.success) { alert(res.message); return; }

    input.value = '';
    const card = buildCard(res.todo);
    card.classList.toggle('hidden', !isVisible(card));

    const list = document.getElementById('list-todo');
    list.insertBefore(card, list.firstChild);
    initDropOnList; // already initialized at page load
    updateCount('todo');
});

/* ── Search ── */
document.getElementById('searchInput').addEventListener('input', applyFilters);

/* ── Week filter ── */
document.getElementById('btnWeek').addEventListener('click', () => {
    weekFilterOn = !weekFilterOn;
    document.getElementById('btnWeek').classList.toggle('active', weekFilterOn);
    document.getElementById('filterBar').classList.toggle('show', weekFilterOn);
    applyFilters();
});

document.getElementById('clearWeek').addEventListener('click', () => {
    weekFilterOn = false;
    document.getElementById('btnWeek').classList.remove('active');
    document.getElementById('filterBar').classList.remove('show');
    applyFilters();
});

/* ── Delete ── */
document.getElementById('cancelDel').addEventListener('click', () => {
    document.getElementById('delDialog').classList.remove('open');
    pendingDelId = null;
});

document.getElementById('confirmDel').addEventListener('click', async () => {
    if (!pendingDelId) return;
    const card   = document.querySelector(`.card[data-id="${pendingDelId}"]`);
    const status = card?.closest('.column')?.dataset.status;
    const res    = await api('POST', `todos/${pendingDelId}/delete`, {});
    document.getElementById('delDialog').classList.remove('open');
    if (!res.success) { alert(res.message); return; }
    card?.remove();
    if (status) updateCount(status);
    updateTrashBadge(+1); // 즉시 배지 +1
    if (document.getElementById('trashPanel').classList.contains('open')) loadTrash();
    pendingDelId = null;
});

document.getElementById('delDialog').addEventListener('click', e => {
    if (e.target === e.currentTarget) {
        e.currentTarget.classList.remove('open');
        pendingDelId = null;
    }
});

/* ── Trash ── */
let trashCount = 0;

function updateTrashBadge(delta) {
    if (delta !== undefined) trashCount += delta;
    const badge = document.getElementById('trashBadge');
    badge.textContent = trashCount;
    badge.classList.toggle('show', trashCount > 0);
}

function fmtDatetime(str) {
    if (!str) return '';
    const d = new Date(str.replace(' ', 'T') + 'Z'); // UTC → local
    return `${d.getFullYear()}.${String(d.getMonth()+1).padStart(2,'0')}.${String(d.getDate()).padStart(2,'0')} ${String(d.getHours()).padStart(2,'0')}:${String(d.getMinutes()).padStart(2,'0')}`;
}

function buildTrashCard(item) {
    const card = document.createElement('div');
    card.className = 'trash-card';
    card.dataset.id = item.id;
    card.innerHTML = `
        <div class="trash-card-title">${escHtml(item.title)}</div>
        <div class="trash-card-meta">삭제일: ${fmtDatetime(item.deleted_at)}</div>
        <div class="trash-card-actions">
            <button class="btn-restore">↩ 복원</button>
            <button class="btn-destroy">영구 삭제</button>
        </div>`;

    card.querySelector('.btn-restore').addEventListener('click', async () => {
        const res = await api('POST', `todos/${item.id}/restore`, {});
        if (!res.success) { alert(res.message); return; }

        const newCard = buildCard(res.todo);
        newCard.classList.toggle('hidden', !isVisible(newCard));
        const list = document.getElementById('list-' + res.todo.status);
        list.insertBefore(newCard, list.firstChild);
        updateCount(res.todo.status);

        card.remove();
        updateTrashBadge(-1);
        if (!document.querySelector('.trash-card')) {
            document.getElementById('trashList').innerHTML = '<div class="trash-empty">휴지통이 비어 있습니다</div>';
        }
    });

    card.querySelector('.btn-destroy').addEventListener('click', async () => {
        if (!confirm('영구 삭제하면 복원할 수 없습니다. 계속하시겠습니까?')) return;
        const res = await api('POST', `todos/${item.id}/destroy`, {});
        if (!res.success) { alert(res.message); return; }
        card.remove();
        updateTrashBadge(-1);
        if (!document.querySelector('.trash-card')) {
            document.getElementById('trashList').innerHTML = '<div class="trash-empty">휴지통이 비어 있습니다</div>';
        }
    });

    return card;
}

function updateTrashBadge() {
    const count = document.querySelectorAll('.trash-card').length;
    const badge = document.getElementById('trashBadge');
    badge.textContent = count;
    badge.classList.toggle('show', count > 0);
}

async function loadTrash(silent = false) {
    const list = document.getElementById('trashList');
    if (!silent) list.innerHTML = '<div class="trash-empty">불러오는 중...</div>';
    const res = await fetch(BASE + 'todos/trash', { headers: { 'X-Requested-With': 'XMLHttpRequest' } }).then(r => r.json());
    trashCount = res.items?.length ?? 0;
    updateTrashBadge();
    if (document.getElementById('trashPanel').classList.contains('open')) {
        list.innerHTML = '';
        if (trashCount === 0) {
            list.innerHTML = '<div class="trash-empty">휴지통이 비어 있습니다</div>';
        } else {
            res.items.forEach(item => list.appendChild(buildTrashCard(item)));
        }
    }
}

// 페이지 로드 시 카운트만 가져옴
loadTrash(true);

document.getElementById('btnTrash').addEventListener('click', () => {
    const panel = document.getElementById('trashPanel');
    const btn   = document.getElementById('btnTrash');
    const isOpen = panel.classList.toggle('open');
    btn.classList.toggle('active', isOpen);
    if (isOpen) loadTrash();
});

</script>
</body>
</html>
