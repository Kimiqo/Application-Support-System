@extends('layouts.app')

@section('content')

<div class="space-y-6">

    {{-- Flash --}}
    @if(session('success'))
        <div class="flex items-center gap-2.5 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-medium text-emerald-700" role="alert">
            <svg width="16" height="16" fill="none" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2"/><path d="m7 12 3.5 3.5L17 9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            {{ session('success') }}
        </div>
    @endif

    {{-- Hero --}}
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-slate-900 to-indigo-700 px-8 py-7">
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_85%_0%,rgba(139,92,246,0.4),transparent_65%)]"></div>
        <div class="relative z-10 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-white">Activities</h1>
                <p class="mt-1 text-sm text-white/60">Create and manage operational activities.</p>
            </div>
            <div class="flex items-center gap-3">
                <span class="rounded-lg border border-white/20 bg-white/10 px-4 py-1.5 text-sm font-semibold text-white/85 backdrop-blur-sm">
                    {{ $activities->total() }} Activities
                </span>
                <button type="button" onclick="openModal('create-activity-modal')"
                    class="inline-flex items-center gap-2 rounded-2xl border border-white/40 bg-white px-5 py-2 text-sm font-semibold text-indigo-600 transition hover:bg-white/90">
                    <svg width="15" height="15" fill="none" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/></svg>
                    New Activity
                </button>
            </div>
        </div>
    </div>

    {{-- Table card --}}
    <div class="overflow-hidden rounded-3xl border border-white/50 bg-white/60 backdrop-blur-xl shadow-[0_8px_30px_rgb(0,0,0,0.04)]">
        <div class="border-b border-white/40 bg-white/40 px-6 py-4 backdrop-blur-md">
            <p class="text-xs font-bold uppercase tracking-widest text-slate-500">All operational activities</p>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-white/40 text-sm">
                <thead class="bg-[#4B48ED] text-white">
                    <tr>
                        <th class="px-5 py-4 text-left text-xs font-bold uppercase tracking-widest">Title</th>
                        <th class="px-5 py-4 text-left text-xs font-bold uppercase tracking-widest">Description</th>
                        <th class="px-5 py-4 text-left text-xs font-bold uppercase tracking-widest">Created</th>
                        <th class="px-5 py-4 text-left text-xs font-bold uppercase tracking-widest">Last Updated</th>
                        <th class="px-5 py-4 text-right text-xs font-bold uppercase tracking-widest">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/40 bg-transparent">
                    @forelse($activities as $activity)
                        <tr class="transition hover:bg-white/50">
                            <td class="whitespace-nowrap px-5 py-4 font-bold text-slate-900">{{ $activity->title }}</td>
                            <td class="max-w-[260px] truncate px-5 py-4 text-slate-500">{{ $activity->description ?? '—' }}</td>
                            <td class="whitespace-nowrap px-5 py-4 text-slate-400">{{ $activity->created_at->format('M j, Y') }}</td>
                            <td class="whitespace-nowrap px-5 py-4 text-slate-400">{{ $activity->updated_at->format('M j, Y') }}</td>
                            <td class="whitespace-nowrap px-5 py-4 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <button type="button"
                                        onclick="openLogModal({{ $activity->id }}, '{{ addslashes($activity->title) }}')"
                                        class="inline-flex items-center gap-1.5 rounded-lg bg-indigo-100 px-3 py-1.5 text-xs font-semibold text-indigo-700 transition hover:bg-indigo-600 hover:text-white">
                                        <svg width="11" height="11" fill="none" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/></svg>
                                        Log Update
                                    </button>
                                    <button type="button"
                                        onclick="openEditModal({{ $activity->id }}, '{{ addslashes($activity->title) }}', '{{ addslashes($activity->description ?? '') }}')"
                                        class="inline-flex items-center gap-1.5 rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-200">
                                        <svg width="11" height="11" fill="none" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5Z" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                                        Edit
                                    </button>
                                    <button type="button"
                                        onclick="openDeleteModal({{ $activity->id }}, '{{ addslashes($activity->title) }}')"
                                        class="inline-flex items-center gap-1.5 rounded-lg border border-rose-100 bg-transparent px-3 py-1.5 text-xs font-semibold text-rose-600 transition hover:bg-rose-100">
                                        <svg width="11" height="11" fill="none" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><path d="M19 6l-1 14H6L5 6" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><path d="M10 11v6M14 11v6M9 6V4h6v2" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                                        Delete
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-sm text-slate-400">
                                No activities yet. Click <strong class="font-semibold">New Activity</strong> to get started.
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
<dialog id="create-activity-modal" class="w-full max-w-[30rem] overflow-hidden rounded-[1.375rem] border-0 p-0 shadow-[0_25px_60px_rgba(0,0,0,0.25)] backdrop:bg-slate-900/55 backdrop:backdrop-blur-[4px] open:animate-[modalIn_0.22s_cubic-bezier(0.22,1,0.36,1)_both]" aria-labelledby="create-modal-title" aria-modal="true">
    <div class="relative overflow-hidden bg-gradient-to-br from-slate-900 to-indigo-700 px-6 py-5">
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_90%_0%,rgba(139,92,246,0.4),transparent_65%)]"></div>
        <div class="relative z-10 flex items-center justify-between gap-3">
            <div>
                <h2 id="create-modal-title" class="text-base font-bold text-white">New Activity</h2>
                <p class="mt-0.5 text-xs text-white/60">Add a new activity to the tracking system.</p>
            </div>
            <button type="button" onclick="closeModal('create-activity-modal')" aria-label="Close"
                class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border border-white/20 bg-white/15 text-white transition hover:bg-white/25">&#10005;</button>
        </div>
    </div>
    <form id="create-activity-form" action="{{ route('activities.store') }}" method="POST">
        @csrf
        <div class="space-y-4 p-6">
            <div>
                <label class="mb-1.5 block text-xs font-semibold text-slate-700" for="create-title">
                    Title <span class="text-rose-500">*</span>
                </label>
                <input id="create-title" name="title" type="text" maxlength="255" required
                    value="{{ old('title') }}"
                    placeholder="e.g. Daily SMS Count"
                    class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-900 outline-none transition focus:border-indigo-400 focus:bg-white focus:ring-2 focus:ring-indigo-100">
                @error('title')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="mb-1.5 block text-xs font-semibold text-slate-700" for="create-description">
                    Description <span class="font-normal text-slate-400">(optional)</span>
                </label>
                <textarea id="create-description" name="description" rows="3"
                    placeholder="Brief description of what this activity tracks…"
                    class="w-full resize-y rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-900 outline-none transition focus:border-indigo-400 focus:bg-white focus:ring-2 focus:ring-indigo-100">{{ old('description') }}</textarea>
                @error('description')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
            </div>
        </div>
        <div class="flex justify-end gap-3 border-t border-slate-200 bg-slate-50 px-6 py-4">
            <button type="button" onclick="closeModal('create-activity-modal')"
                class="rounded-xl border border-slate-200 bg-transparent px-4 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:border-slate-300">Cancel</button>
            <button type="submit"
                class="inline-flex items-center gap-1.5 rounded-xl bg-indigo-600 px-5 py-2 text-sm font-semibold text-white transition hover:bg-indigo-700">
                <svg width="13" height="13" fill="none" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/></svg>
                Create Activity
            </button>
        </div>
    </form>
</dialog>

{{-- ══════════════════════════════════════════════════════════
     MODAL 2: Edit Activity
══════════════════════════════════════════════════════════ --}}
<dialog id="edit-activity-modal" class="w-full max-w-[30rem] overflow-hidden rounded-[1.375rem] border-0 p-0 shadow-[0_25px_60px_rgba(0,0,0,0.25)] backdrop:bg-slate-900/55 backdrop:backdrop-blur-[4px] open:animate-[modalIn_0.22s_cubic-bezier(0.22,1,0.36,1)_both]" aria-labelledby="edit-modal-title" aria-modal="true">
    <div class="relative overflow-hidden bg-gradient-to-br from-slate-900 to-indigo-700 px-6 py-5">
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_90%_0%,rgba(139,92,246,0.4),transparent_65%)]"></div>
        <div class="relative z-10 flex items-center justify-between gap-3">
            <div>
                <h2 id="edit-modal-title" class="text-base font-bold text-white">Edit Activity</h2>
                <p class="mt-0.5 text-xs text-white/60">Update the details for this activity.</p>
            </div>
            <button type="button" onclick="closeModal('edit-activity-modal')" aria-label="Close"
                class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border border-white/20 bg-white/15 text-white transition hover:bg-white/25">&#10005;</button>
        </div>
    </div>
    <form id="edit-activity-form" action="" method="POST">
        @csrf
        @method('PUT')
        <div class="space-y-4 p-6">
            <div>
                <label class="mb-1.5 block text-xs font-semibold text-slate-700" for="edit-title">Title <span class="text-rose-500">*</span></label>
                <input id="edit-title" name="title" type="text" maxlength="255" required
                    class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-900 outline-none transition focus:border-indigo-400 focus:bg-white focus:ring-2 focus:ring-indigo-100">
            </div>
            <div>
                <label class="mb-1.5 block text-xs font-semibold text-slate-700" for="edit-description">Description <span class="font-normal text-slate-400">(optional)</span></label>
                <textarea id="edit-description" name="description" rows="3"
                    class="w-full resize-y rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-900 outline-none transition focus:border-indigo-400 focus:bg-white focus:ring-2 focus:ring-indigo-100"></textarea>
            </div>
        </div>
        <div class="flex justify-end gap-3 border-t border-slate-200 bg-slate-50 px-6 py-4">
            <button type="button" onclick="closeModal('edit-activity-modal')"
                class="rounded-xl border border-slate-200 bg-transparent px-4 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:border-slate-300">Cancel</button>
            <button type="submit"
                class="inline-flex items-center gap-1.5 rounded-xl bg-indigo-600 px-5 py-2 text-sm font-semibold text-white transition hover:bg-indigo-700">
                <svg width="13" height="13" fill="none" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                Save Changes
            </button>
        </div>
    </form>
</dialog>

{{-- ══════════════════════════════════════════════════════════
     MODAL 3: Log Update
══════════════════════════════════════════════════════════ --}}
<dialog id="log-update-modal" class="w-full max-w-[30rem] overflow-hidden rounded-[1.375rem] border-0 p-0 shadow-[0_25px_60px_rgba(0,0,0,0.25)] backdrop:bg-slate-900/55 backdrop:backdrop-blur-[4px] open:animate-[modalIn_0.22s_cubic-bezier(0.22,1,0.36,1)_both]" aria-labelledby="log-modal-title" aria-modal="true">
    <div class="relative overflow-hidden bg-gradient-to-br from-slate-900 to-indigo-700 px-6 py-5">
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_90%_0%,rgba(139,92,246,0.4),transparent_65%)]"></div>
        <div class="relative z-10 flex items-center justify-between gap-3">
            <div>
                <h2 id="log-modal-title" class="text-base font-bold text-white">Log Activity Update</h2>
                <p id="log-modal-subtitle" class="mt-0.5 text-xs text-white/60">Record a status update for this activity.</p>
            </div>
            <button type="button" onclick="closeModal('log-update-modal')" aria-label="Close"
                class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border border-white/20 bg-white/15 text-white transition hover:bg-white/25">&#10005;</button>
        </div>
    </div>
    <form id="log-update-form" action="{{ route('activity-updates.store') }}" method="POST">
        @csrf
        <input type="hidden" name="redirect_date" value="{{ now()->toDateString() }}">
        <input type="hidden" id="log-activity-id-input" name="activity_id" value="">
        <div class="space-y-4 p-6">
            {{-- Activity name display --}}
            <div>
                <label class="mb-1.5 block text-xs font-semibold text-slate-700">Activity</label>
                <div class="rounded-xl border border-indigo-100 bg-indigo-50 px-3.5 py-2.5">
                    <p id="log-activity-name" class="text-sm font-bold text-indigo-700"></p>
                </div>
            </div>

            {{-- Status toggle --}}
            <div>
                <label class="mb-1.5 block text-xs font-semibold text-slate-700">Status</label>
                <div class="flex gap-2">
                    <input type="radio" name="status" id="log-status-pending" value="pending" checked class="sr-only">
                    <input type="radio" name="status" id="log-status-done" value="done" class="sr-only">
                    <label for="log-status-pending" id="log-label-pending"
                        class="flex-1 cursor-pointer rounded-xl border py-2 text-center text-xs font-semibold transition">⏳ Pending</label>
                    <label for="log-status-done" id="log-label-done"
                        class="flex-1 cursor-pointer rounded-xl border py-2 text-center text-xs font-semibold transition">✓ Done</label>
                </div>
            </div>

            {{-- Remark --}}
            <div>
                <label class="mb-1.5 block text-xs font-semibold text-slate-700" for="log-remark">
                    Remark <span class="font-normal text-slate-400">(optional)</span>
                </label>
                <textarea id="log-remark" name="remark" rows="3" maxlength="1000"
                    placeholder="Add a note about this update…"
                    class="w-full resize-y rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-900 outline-none transition focus:border-indigo-400 focus:bg-white focus:ring-2 focus:ring-indigo-100"></textarea>
            </div>

            <p class="text-xs text-slate-400">
                Logging as <strong class="text-slate-600">{{ auth()->user()->name }}</strong>. Timestamp recorded automatically.
            </p>
        </div>
        <div class="flex justify-end gap-3 border-t border-slate-200 bg-slate-50 px-6 py-4">
            <button type="button" onclick="closeModal('log-update-modal')"
                class="rounded-xl border border-slate-200 bg-transparent px-4 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:border-slate-300">Cancel</button>
            <button type="submit"
                class="inline-flex items-center gap-1.5 rounded-xl bg-indigo-600 px-5 py-2 text-sm font-semibold text-white transition hover:bg-indigo-700">
                <svg width="13" height="13" fill="none" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                Save Update
            </button>
        </div>
    </form>
</dialog>

{{-- ══════════════════════════════════════════════════════════
     MODAL 4: Delete Confirmation
══════════════════════════════════════════════════════════ --}}
<dialog id="delete-activity-modal" class="w-full max-w-[30rem] overflow-hidden rounded-[1.375rem] border-0 p-0 shadow-[0_25px_60px_rgba(0,0,0,0.25)] backdrop:bg-slate-900/55 backdrop:backdrop-blur-[4px] open:animate-[modalIn_0.22s_cubic-bezier(0.22,1,0.36,1)_both]" aria-labelledby="delete-modal-title" aria-modal="true">
    <div class="relative overflow-hidden bg-gradient-to-br from-slate-900 to-rose-800 px-6 py-5">
        <div class="relative z-10 flex items-center justify-between gap-3">
            <div>
                <h2 id="delete-modal-title" class="text-base font-bold text-white">Delete Activity</h2>
                <p class="mt-0.5 text-xs text-white/60">This action cannot be undone.</p>
            </div>
            <button type="button" onclick="closeModal('delete-activity-modal')" aria-label="Close"
                class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border border-white/20 bg-white/15 text-white transition hover:bg-white/25">&#10005;</button>
        </div>
    </div>
    <form id="delete-activity-form" action="" method="POST">
        @csrf
        @method('DELETE')
        <div class="p-6">
            <p class="text-sm text-slate-700">
                Are you sure you want to delete <strong id="delete-activity-name" class="text-slate-900"></strong>?
            </p>
            <p class="mt-1 text-sm text-slate-500">All associated updates will also be permanently deleted.</p>
        </div>
        <div class="flex justify-end gap-3 border-t border-slate-200 bg-slate-50 px-6 py-4">
            <button type="button" onclick="closeModal('delete-activity-modal')"
                class="rounded-xl border border-slate-200 bg-transparent px-4 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:border-slate-300">Cancel</button>
            <button type="submit"
                class="inline-flex items-center gap-1.5 rounded-xl bg-red-600 px-5 py-2 text-sm font-semibold text-white transition hover:bg-red-700">
                <svg width="13" height="13" fill="none" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><path d="M19 6l-1 14H6L5 6" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                Yes, Delete
            </button>
        </div>
    </form>
</dialog>

{{-- ══════════════════════════════════════════════════════════
     SHARED MODAL ANIMATION + CENTERING
══════════════════════════════════════════════════════════ --}}
<style>
    @keyframes modalIn {
        from { opacity: 0; transform: scale(0.94) translateY(12px); }
        to   { opacity: 1; transform: scale(1)   translateY(0); }
    }
    dialog {
        position: fixed;
        inset: 0;
        margin: auto;
        height: fit-content;
    }
    /* Status toggle active states */
    #log-label-pending.active { background: #fef3c7; border-color: #d97706; color: #d97706; }
    #log-label-done.active    { background: #d1fae5; border-color: #059669; color: #059669; }
    #log-label-pending, #log-label-done { border-color: #e2e8f0; color: #64748b; background: #f8fafc; }
</style>

<script>
    function openModal(id)  { document.getElementById(id).showModal(); }
    function closeModal(id) { document.getElementById(id).close(); }

    document.querySelectorAll('dialog').forEach(function (d) {
        d.addEventListener('click', function (e) { if (e.target === d) d.close(); });
        d.addEventListener('cancel', function (e) { e.preventDefault(); d.close(); });
    });

    function openEditModal(id, title, description) {
        document.getElementById('edit-activity-form').action = '/activities/' + id;
        document.getElementById('edit-title').value = title;
        document.getElementById('edit-description').value = description;
        openModal('edit-activity-modal');
        setTimeout(function () { document.getElementById('edit-title').focus(); }, 80);
    }

    var logRadioPending = document.getElementById('log-status-pending');
    var logRadioDone    = document.getElementById('log-status-done');
    var logLabelPending = document.getElementById('log-label-pending');
    var logLabelDone    = document.getElementById('log-label-done');

    function updateLogToggle() {
        logLabelPending.className = logLabelPending.className.replace(' active', '');
        logLabelDone.className    = logLabelDone.className.replace(' active', '');
        if (logRadioPending.checked) logLabelPending.className += ' active';
        if (logRadioDone.checked)    logLabelDone.className    += ' active';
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

    function openDeleteModal(id, title) {
        document.getElementById('delete-activity-form').action = '/activities/' + id;
        document.getElementById('delete-activity-name').textContent = '"' + title + '"';
        openModal('delete-activity-modal');
    }
</script>

@endsection
