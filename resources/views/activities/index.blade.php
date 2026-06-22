@extends('layouts.app')

@section('content')

{{-- ============================================================
     ACTIVITIES — with inline modals for Create / Edit / Log
     ============================================================ --}}

<style>
    /* ── Shared design tokens ────────────────────────────── */
    :root {
        --indigo-50:  #eef2ff;
        --indigo-100: #e0e7ff;
        --indigo-400: #818cf8;
        --indigo-500: #6366f1;
        --indigo-600: #4f46e5;
        --indigo-700: #4338ca;
        --violet-500: #8b5cf6;
        --emerald-100:#d1fae5;
        --emerald-600:#059669;
        --amber-100:  #fef3c7;
        --amber-600:  #d97706;
        --rose-100:   #ffe4e6;
        --rose-600:   #e11d48;
        --slate-50:   #f8fafc;
        --slate-100:  #f1f5f9;
        --slate-200:  #e2e8f0;
        --slate-300:  #cbd5e1;
        --slate-400:  #94a3b8;
        --slate-500:  #64748b;
        --slate-600:  #475569;
        --slate-700:  #334155;
        --slate-800:  #1e293b;
        --slate-900:  #0f172a;
    }

    /* ── Page hero ───────────────────────────────────────── */
    .act-hero {
        background: linear-gradient(135deg, var(--slate-900) 0%, var(--indigo-700) 100%);
        border-radius: 1.25rem;
        padding: 1.75rem 2rem;
        color: #fff;
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        flex-wrap: wrap;
    }
    .act-hero::before {
        content: '';
        position: absolute;
        inset: 0;
        background: radial-gradient(ellipse at 85% 0%, rgba(139,92,246,.4) 0%, transparent 65%);
        pointer-events: none;
    }

    /* ── Main card ───────────────────────────────────────── */
    .act-card {
        background: #fff;
        border: 1px solid var(--slate-200);
        border-radius: 1.25rem;
        overflow: hidden;
        box-shadow: 0 1px 3px rgba(0,0,0,.06);
    }
    .act-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        flex-wrap: wrap;
        padding: 1.25rem 1.5rem;
        background: var(--slate-50);
        border-bottom: 1px solid var(--slate-200);
    }

    /* ── Table ───────────────────────────────────────────── */
    .act-table { width: 100%; border-collapse: collapse; font-size: .875rem; }
    .act-table thead { background: var(--slate-900); color: #fff; }
    .act-table th {
        padding: .875rem 1.25rem;
        text-align: left;
        font-size: .7rem;
        font-weight: 700;
        letter-spacing: .12em;
        text-transform: uppercase;
        white-space: nowrap;
    }
    .act-table tbody tr {
        border-bottom: 1px solid var(--slate-100);
        transition: background .12s;
    }
    .act-table tbody tr:last-child { border-bottom: none; }
    .act-table tbody tr:hover { background: var(--slate-50); }
    .act-table td {
        padding: 1rem 1.25rem;
        color: var(--slate-700);
        vertical-align: middle;
    }
    .act-table .td-title {
        font-weight: 700;
        color: var(--slate-900);
        white-space: nowrap;
    }
    .act-table .td-desc {
        color: var(--slate-500);
        max-width: 280px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .act-table .td-meta { color: var(--slate-400); white-space: nowrap; }

    /* ── Action buttons in table ─────────────────────────── */
    .btn-action {
        display: inline-flex;
        align-items: center;
        gap: .3rem;
        padding: .375rem .75rem;
        border-radius: .5rem;
        font-size: .8rem;
        font-weight: 600;
        cursor: pointer;
        transition: all .14s;
        border: none;
        text-decoration: none;
        white-space: nowrap;
    }
    .btn-action-log   { background: var(--indigo-100); color: var(--indigo-700); }
    .btn-action-log:hover { background: var(--indigo-600); color: #fff; }
    .btn-action-edit  { background: var(--slate-100); color: var(--slate-700); }
    .btn-action-edit:hover { background: var(--slate-200); }
    .btn-action-del   { background: transparent; color: var(--rose-600); border: 1.5px solid var(--rose-100); }
    .btn-action-del:hover { background: var(--rose-100); }

    /* ── Primary / ghost buttons ─────────────────────────── */
    .btn-primary {
        display: inline-flex;
        align-items: center;
        gap: .375rem;
        background: #fff;
        color: var(--indigo-600);
        border: 1.5px solid rgba(255,255,255,.4);
        border-radius: .875rem;
        padding: .5rem 1.125rem;
        font-size: .875rem;
        font-weight: 600;
        cursor: pointer;
        transition: all .15s;
        text-decoration: none;
        white-space: nowrap;
    }
    .btn-primary:hover {
        background: rgba(255,255,255,.9);
        border-color: #fff;
    }

    /* ── Flash ───────────────────────────────────────────── */
    .flash-success {
        background: var(--emerald-100);
        border: 1px solid #6ee7b7;
        color: var(--emerald-600);
        border-radius: .875rem;
        padding: .875rem 1.25rem;
        font-size: .875rem;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: .625rem;
    }

    /* ════════════════════════════════════════════════════════
       SHARED MODAL SYSTEM
       ════════════════════════════════════════════════════════ */
    dialog.app-modal {
        border: none;
        border-radius: 1.375rem;
        padding: 0;
        max-width: 30rem;
        width: calc(100vw - 2rem);
        box-shadow: 0 25px 60px rgba(0,0,0,.25), 0 0 0 1px rgba(0,0,0,.06);
        overflow: hidden;
        outline: none;
        /* Force true viewport centering regardless of sidebar layout */
        position: fixed;
        inset: 0;
        margin: auto;
        height: fit-content;
    }
    dialog.app-modal::backdrop {
        background: rgba(15,23,42,.55);
        backdrop-filter: blur(4px);
    }
    dialog.app-modal[open] {
        animation: modalIn .22s cubic-bezier(.22,1,.36,1) both;
    }
    @keyframes modalIn {
        from { opacity:0; transform: scale(.94) translateY(12px); }
        to   { opacity:1; transform: scale(1)  translateY(0); }
    }

    /* Modal structure */
    .modal-header {
        background: linear-gradient(135deg, var(--slate-900), var(--indigo-700));
        padding: 1.25rem 1.5rem;
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: space-between;
        position: relative;
    }
    .modal-header::before {
        content:'';
        position:absolute;
        inset:0;
        background: radial-gradient(ellipse at 90% 0%, rgba(139,92,246,.4) 0%, transparent 65%);
        pointer-events: none;
    }
    .modal-header-content { position: relative; z-index: 1; }
    .modal-title { font-size: 1rem; font-weight: 700; margin: 0; }
    .modal-subtitle { font-size: .8rem; color: rgba(255,255,255,.6); margin: .2rem 0 0; }
    .modal-close {
        position: relative;
        z-index: 1;
        background: rgba(255,255,255,.15);
        border: 1px solid rgba(255,255,255,.2);
        color: #fff;
        border-radius: .5rem;
        width: 2rem;
        height: 2rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: 1.125rem;
        line-height: 1;
        transition: background .15s;
        flex-shrink: 0;
    }
    .modal-close:hover { background: rgba(255,255,255,.25); }
    .modal-body { padding: 1.5rem; }
    .modal-footer {
        padding: 1rem 1.5rem;
        background: var(--slate-50);
        border-top: 1px solid var(--slate-200);
        display: flex;
        justify-content: flex-end;
        gap: .75rem;
    }

    /* Form fields */
    .form-group { margin-bottom: 1rem; }
    .form-group:last-child { margin-bottom: 0; }
    .form-label {
        display: block;
        font-size: .8125rem;
        font-weight: 600;
        color: var(--slate-700);
        margin-bottom: .375rem;
    }
    .form-control {
        width: 100%;
        background: var(--slate-50);
        border: 1.5px solid var(--slate-200);
        border-radius: .625rem;
        padding: .5625rem .875rem;
        font-size: .875rem;
        color: var(--slate-900);
        outline: none;
        transition: border-color .15s, box-shadow .15s;
        box-sizing: border-box;
        font-family: inherit;
    }
    .form-control:focus {
        border-color: var(--indigo-400);
        box-shadow: 0 0 0 3px rgba(99,102,241,.12);
        background: #fff;
    }
    textarea.form-control { resize: vertical; min-height: 90px; }
    .form-error { font-size: .8rem; color: var(--rose-600); margin-top: .3rem; }

    /* Status toggle */
    .status-toggle { display: flex; gap: .5rem; margin-top: .25rem; }
    .status-toggle input[type="radio"] { display: none; }
    .status-toggle label {
        flex: 1;
        text-align: center;
        padding: .5rem 0;
        border-radius: .625rem;
        border: 1.5px solid var(--slate-200);
        font-size: .8125rem;
        font-weight: 600;
        cursor: pointer;
        transition: all .15s;
        color: var(--slate-500);
        background: var(--slate-50);
    }
    .status-toggle label.active-pending {
        background: var(--amber-100);
        border-color: var(--amber-600);
        color: var(--amber-600);
    }
    .status-toggle label.active-done {
        background: var(--emerald-100);
        border-color: var(--emerald-600);
        color: var(--emerald-600);
    }

    /* Danger zone (delete) */
    .modal-danger-header {
        background: linear-gradient(135deg, #1e293b, #9f1239);
    }

    /* Btn inside modal */
    .modal-btn-primary {
        display: inline-flex;
        align-items: center;
        gap: .375rem;
        background: var(--indigo-600);
        color: #fff;
        border: none;
        border-radius: .75rem;
        padding: .5625rem 1.25rem;
        font-size: .875rem;
        font-weight: 600;
        cursor: pointer;
        transition: background .15s;
    }
    .modal-btn-primary:hover { background: var(--indigo-700); }
    .modal-btn-danger {
        display: inline-flex;
        align-items: center;
        gap: .375rem;
        background: #dc2626;
        color: #fff;
        border: none;
        border-radius: .75rem;
        padding: .5625rem 1.25rem;
        font-size: .875rem;
        font-weight: 600;
        cursor: pointer;
        transition: background .15s;
    }
    .modal-btn-danger:hover { background: #b91c1c; }
    .modal-btn-ghost {
        display: inline-flex;
        align-items: center;
        background: transparent;
        border: 1.5px solid var(--slate-200);
        color: var(--slate-600);
        border-radius: .75rem;
        padding: .5rem 1rem;
        font-size: .875rem;
        font-weight: 500;
        cursor: pointer;
        transition: all .15s;
    }
    .modal-btn-ghost:hover { background: var(--slate-100); border-color: var(--slate-300); }

    /* Count badge */
    .count-badge {
        background: rgba(255,255,255,.12);
        border: 1px solid rgba(255,255,255,.2);
        border-radius: .5rem;
        padding: .25rem .75rem;
        font-size: .8rem;
        font-weight: 600;
        color: rgba(255,255,255,.85);
        white-space: nowrap;
    }
</style>

<div style="display:flex; flex-direction:column; gap:1.25rem;">

    {{-- Flash --}}
    @if(session('success'))
        <div class="flash-success" role="alert">
            <svg width="16" height="16" fill="none" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2"/><path d="m7 12 3.5 3.5L17 9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            {{ session('success') }}
        </div>
    @endif

    {{-- Hero --}}
    <div class="act-hero">
        <div style="position:relative; z-index:1;">
            <h1 style="font-size:1.5rem; font-weight:700; letter-spacing:-.02em; margin:0 0 .3rem;">Activities</h1>
            <p style="font-size:.875rem; color:rgba(255,255,255,.6); margin:0;">Create and manage operational activities.</p>
        </div>
        <div style="position:relative; z-index:1; display:flex; align-items:center; gap:.75rem; flex-wrap:wrap;">
            <span class="count-badge">{{ $activities->total() }} Activities</span>
            <button class="btn-primary" type="button" onclick="openModal('create-activity-modal')">
                <svg width="15" height="15" fill="none" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/></svg>
                New Activity
            </button>
        </div>
    </div>

    {{-- Table card --}}
    <div class="act-card">
        <div class="act-card-header">
            <p style="font-size:.8125rem; font-weight:600; color:var(--slate-500); margin:0;">All operational activities</p>
        </div>

        <div style="overflow-x:auto;">
            <table class="act-table">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Created</th>
                        <th>Last Updated</th>
                        <th style="text-align:right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($activities as $activity)
                        <tr>
                            <td class="td-title">{{ $activity->title }}</td>
                            <td class="td-desc">{{ $activity->description ?? '—' }}</td>
                            <td class="td-meta">{{ $activity->created_at->format('M j, Y') }}</td>
                            <td class="td-meta">{{ $activity->updated_at->format('M j, Y') }}</td>
                            <td style="text-align:right; white-space:nowrap;">
                                <div style="display:inline-flex; align-items:center; gap:.5rem;">
                                    {{-- Log Update --}}
                                    <button
                                        class="btn-action btn-action-log"
                                        type="button"
                                        onclick="openLogModal({{ $activity->id }}, '{{ addslashes($activity->title) }}')"
                                    >
                                        <svg width="12" height="12" fill="none" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/></svg>
                                        Log Update
                                    </button>
                                    {{-- Edit --}}
                                    <button
                                        class="btn-action btn-action-edit"
                                        type="button"
                                        onclick="openEditModal({{ $activity->id }}, '{{ addslashes($activity->title) }}', '{{ addslashes($activity->description ?? '') }}')"
                                    >
                                        <svg width="12" height="12" fill="none" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                        Edit
                                    </button>
                                    {{-- Delete --}}
                                    <button
                                        class="btn-action btn-action-del"
                                        type="button"
                                        onclick="openDeleteModal({{ $activity->id }}, '{{ addslashes($activity->title) }}')"
                                    >
                                        <svg width="12" height="12" fill="none" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><path d="M19 6l-1 14H6L5 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M10 11v6M14 11v6M9 6V4h6v2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                        Delete
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="padding:3rem; text-align:center; color:var(--slate-400); font-size:.9rem;">
                                No activities yet. Click <strong>New Activity</strong> to get started.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Pagination --}}
    <div>{{ $activities->links() }}</div>

</div>

{{-- ══════════════════════════════════════════════════════════
     MODAL 1: Create New Activity
     ══════════════════════════════════════════════════════════ --}}
<dialog id="create-activity-modal" class="app-modal" aria-labelledby="create-modal-title" aria-modal="true">
    <div class="modal-header">
        <div class="modal-header-content">
            <h2 id="create-modal-title" class="modal-title">New Activity</h2>
            <p class="modal-subtitle">Add a new activity to the tracking system.</p>
        </div>
        <button class="modal-close" type="button" onclick="closeModal('create-activity-modal')" aria-label="Close">&#10005;</button>
    </div>
    <form id="create-activity-form" action="{{ route('activities.store') }}" method="POST">
        @csrf
        <div class="modal-body">
            <div class="form-group">
                <label class="form-label" for="create-title">Title <span style="color:var(--rose-600);">*</span></label>
                <input
                    id="create-title"
                    name="title"
                    type="text"
                    class="form-control"
                    placeholder="e.g. Daily SMS Count"
                    maxlength="255"
                    required
                    value="{{ old('title') }}"
                >
                @error('title')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>
            <div class="form-group">
                <label class="form-label" for="create-description">Description <span style="color:var(--slate-400); font-weight:400;">(optional)</span></label>
                <textarea
                    id="create-description"
                    name="description"
                    class="form-control"
                    placeholder="Brief description of what this activity tracks…"
                >{{ old('description') }}</textarea>
                @error('description')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="modal-btn-ghost" onclick="closeModal('create-activity-modal')">Cancel</button>
            <button type="submit" class="modal-btn-primary">
                <svg width="14" height="14" fill="none" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/></svg>
                Create Activity
            </button>
        </div>
    </form>
</dialog>

{{-- ══════════════════════════════════════════════════════════
     MODAL 2: Edit Activity
     ══════════════════════════════════════════════════════════ --}}
<dialog id="edit-activity-modal" class="app-modal" aria-labelledby="edit-modal-title" aria-modal="true">
    <div class="modal-header">
        <div class="modal-header-content">
            <h2 id="edit-modal-title" class="modal-title">Edit Activity</h2>
            <p class="modal-subtitle">Update the details for this activity.</p>
        </div>
        <button class="modal-close" type="button" onclick="closeModal('edit-activity-modal')" aria-label="Close">&#10005;</button>
    </div>
    <form id="edit-activity-form" action="" method="POST">
        @csrf
        @method('PUT')
        <div class="modal-body">
            <div class="form-group">
                <label class="form-label" for="edit-title">Title <span style="color:var(--rose-600);">*</span></label>
                <input
                    id="edit-title"
                    name="title"
                    type="text"
                    class="form-control"
                    maxlength="255"
                    required
                >
            </div>
            <div class="form-group">
                <label class="form-label" for="edit-description">Description <span style="color:var(--slate-400); font-weight:400;">(optional)</span></label>
                <textarea
                    id="edit-description"
                    name="description"
                    class="form-control"
                ></textarea>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="modal-btn-ghost" onclick="closeModal('edit-activity-modal')">Cancel</button>
            <button type="submit" class="modal-btn-primary">
                <svg width="14" height="14" fill="none" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                Save Changes
            </button>
        </div>
    </form>
</dialog>

{{-- ══════════════════════════════════════════════════════════
     MODAL 3: Log Update (Add Update)
     ══════════════════════════════════════════════════════════ --}}
<dialog id="log-update-modal" class="app-modal" aria-labelledby="log-modal-title" aria-modal="true">
    <div class="modal-header">
        <div class="modal-header-content">
            <h2 id="log-modal-title" class="modal-title">Log Activity Update</h2>
            <p id="log-modal-subtitle" class="modal-subtitle">Record a status update for this activity.</p>
        </div>
        <button class="modal-close" type="button" onclick="closeModal('log-update-modal')" aria-label="Close">&#10005;</button>
    </div>
    <form id="log-update-form" action="{{ route('activity-updates.store') }}" method="POST">
        @csrf
        <input type="hidden" name="redirect_date" value="{{ now()->toDateString() }}">
        <input type="hidden" id="log-activity-id-input" name="activity_id" value="">
        <div class="modal-body">
            {{-- Activity display (read-only) --}}
            <div class="form-group">
                <label class="form-label">Activity</label>
                <div style="background:var(--indigo-50); border:1.5px solid var(--indigo-100); border-radius:.625rem; padding:.625rem .875rem;">
                    <p id="log-activity-name" style="font-size:.9375rem; font-weight:700; color:var(--indigo-700); margin:0;"></p>
                </div>
            </div>

            {{-- Status toggle --}}
            <div class="form-group">
                <label class="form-label">Status</label>
                <div class="status-toggle">
                    <input type="radio" name="status" id="log-status-pending" value="pending" checked>
                    <input type="radio" name="status" id="log-status-done"    value="done">
                    <label for="log-status-pending" id="log-label-pending">⏳ Pending</label>
                    <label for="log-status-done"    id="log-label-done">✓ Done</label>
                </div>
            </div>

            {{-- Remark --}}
            <div class="form-group">
                <label class="form-label" for="log-remark">Remark <span style="color:var(--slate-400); font-weight:400;">(optional)</span></label>
                <textarea
                    id="log-remark"
                    name="remark"
                    class="form-control"
                    placeholder="Add a note about this update…"
                    maxlength="1000"
                ></textarea>
            </div>

            {{-- Logged-in user reminder --}}
            <p style="font-size:.8rem; color:var(--slate-400); margin:0;">
                Logging as <strong style="color:var(--slate-600);">{{ auth()->user()->name }}</strong>. Timestamp recorded automatically.
            </p>
        </div>
        <div class="modal-footer">
            <button type="button" class="modal-btn-ghost" onclick="closeModal('log-update-modal')">Cancel</button>
            <button type="submit" class="modal-btn-primary">
                <svg width="14" height="14" fill="none" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                Save Update
            </button>
        </div>
    </form>
</dialog>

{{-- ══════════════════════════════════════════════════════════
     MODAL 4: Delete Confirmation
     ══════════════════════════════════════════════════════════ --}}
<dialog id="delete-activity-modal" class="app-modal" aria-labelledby="delete-modal-title" aria-modal="true">
    <div class="modal-header modal-danger-header">
        <div class="modal-header-content">
            <h2 id="delete-modal-title" class="modal-title">Delete Activity</h2>
            <p class="modal-subtitle">This action cannot be undone.</p>
        </div>
        <button class="modal-close" type="button" onclick="closeModal('delete-activity-modal')" aria-label="Close">&#10005;</button>
    </div>
    <form id="delete-activity-form" action="" method="POST">
        @csrf
        @method('DELETE')
        <div class="modal-body">
            <p style="font-size:.9375rem; color:var(--slate-700); margin:0 0 .5rem;">
                Are you sure you want to delete
                <strong id="delete-activity-name" style="color:var(--slate-900);"></strong>?
            </p>
            <p style="font-size:.875rem; color:var(--slate-500); margin:0;">All associated updates will also be permanently deleted.</p>
        </div>
        <div class="modal-footer">
            <button type="button" class="modal-btn-ghost" onclick="closeModal('delete-activity-modal')">Cancel</button>
            <button type="submit" class="modal-btn-danger">
                <svg width="14" height="14" fill="none" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><path d="M19 6l-1 14H6L5 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                Yes, Delete
            </button>
        </div>
    </form>
</dialog>

{{-- ══════════════════════════════════════════════════════════
     JAVASCRIPT
     ══════════════════════════════════════════════════════════ --}}
<script>
    // ── Generic modal open/close ──────────────────────────────
    function openModal(id) {
        document.getElementById(id).showModal();
    }
    function closeModal(id) {
        document.getElementById(id).close();
    }

    // Close on backdrop click for all modals
    document.querySelectorAll('dialog.app-modal').forEach(function (dialog) {
        dialog.addEventListener('click', function (e) {
            if (e.target === dialog) dialog.close();
        });
        dialog.addEventListener('cancel', function (e) {
            e.preventDefault();
            dialog.close();
        });
    });

    // ── Open "Create Activity" (auto-open if there's a validation error) ──
    @if($errors->any() && old('_form') === 'create')
    openModal('create-activity-modal');
    @endif

    // ── Open "Edit Activity" modal ────────────────────────────
    function openEditModal(id, title, description) {
        var form = document.getElementById('edit-activity-form');
        form.action = '/activities/' + id;
        document.getElementById('edit-title').value       = title;
        document.getElementById('edit-description').value = description;
        openModal('edit-activity-modal');
        setTimeout(function () { document.getElementById('edit-title').focus(); }, 80);
    }

    // ── Open "Log Update" modal ───────────────────────────────
    var logRadioPending = document.getElementById('log-status-pending');
    var logRadioDone    = document.getElementById('log-status-done');
    var logLabelPending = document.getElementById('log-label-pending');
    var logLabelDone    = document.getElementById('log-label-done');

    function updateLogToggle() {
        logLabelPending.className = logRadioPending.checked ? 'active-pending' : '';
        logLabelDone.className    = logRadioDone.checked    ? 'active-done'    : '';
    }
    logRadioPending.addEventListener('change', updateLogToggle);
    logRadioDone.addEventListener('change', updateLogToggle);
    updateLogToggle();

    function openLogModal(activityId, activityTitle) {
        document.getElementById('log-update-form').reset();
        document.getElementById('log-remark').value = '';
        document.getElementById('log-activity-id-input').value = activityId;
        document.getElementById('log-activity-name').textContent = activityTitle;
        document.getElementById('log-modal-subtitle').textContent = 'Recording update for: ' + activityTitle;
        logRadioPending.checked = true;
        updateLogToggle();
        openModal('log-update-modal');
        setTimeout(function () { document.getElementById('log-remark').focus(); }, 80);
    }

    // ── Open "Delete" modal ───────────────────────────────────
    function openDeleteModal(id, title) {
        var form = document.getElementById('delete-activity-form');
        form.action = '/activities/' + id;
        document.getElementById('delete-activity-name').textContent = '"' + title + '"';
        openModal('delete-activity-modal');
    }
</script>

@endsection
