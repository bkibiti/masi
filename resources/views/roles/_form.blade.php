{{-- Role form, shared by Add role and Edit role.
     Expects $groups (PermissionGroups::arrange()), $selected (ticked permission ids), and optional $role. --}}
@php
    $total = collect($groups)->sum(fn ($g) => count($g['items']));
@endphp

<div class="col-12">
    <div class="card mb-3">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-5">
                    <label for="role-name" class="form-label fw-semibold">Role name <span class="text-danger">*</span></label>
                    <input id="role-name" type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name', $role->name ?? '') }}" placeholder="Treasurer" required autofocus>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-7">
                    <label for="role-description" class="form-label fw-semibold">What this role does <span class="text-danger">*</span></label>
                    <input id="role-description" type="text" name="description" class="form-control @error('description') is-invalid @enderror"
                           value="{{ old('description', $role->description ?? '') }}" placeholder="Releases loan funds and records repayments" maxlength="50" required>
                    @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>
    </div>
</div>

<div class="col-12 d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
    <div>
        <h5 class="mb-0 fw-bold">What can this role do?</h5>
        <div class="small text-body-secondary"><span id="rf-count">0</span> of {{ $total }} selected. Ticking something that needs another permission ticks that one too.</div>
    </div>
    <div class="d-flex gap-2">
        <button type="button" class="btn btn-outline-secondary btn-sm" data-rf-all="1">Select all</button>
        <button type="button" class="btn btn-outline-secondary btn-sm" data-rf-all="0">Clear all</button>
    </div>
    @error('permissions')<div class="w-100 text-danger small">Tick at least one permission.</div>@enderror
</div>

@foreach ($groups as $group)
    <div class="{{ count($group['items']) > 8 ? 'col-12' : 'col-lg-6' }} mb-3">
        <div class="rf-group" data-rf-group>
            <label class="rf-head">
                <span class="d-flex align-items-center gap-2">
                    <i class="bi {{ $group['icon'] }} rf-icon" aria-hidden="true"></i>
                    <span class="fw-bold">{{ $group['title'] }}</span>
                    <span class="rf-badge" data-rf-badge>0/{{ count($group['items']) }}</span>
                </span>
                <span class="form-check form-switch m-0" title="Select the whole group">
                    <input class="form-check-input" type="checkbox" role="switch" data-rf-toggle aria-label="Select all in {{ $group['title'] }}">
                </span>
            </label>
            <div class="rf-items {{ count($group['items']) > 8 ? 'rf-items-2' : '' }}">
                @foreach ($group['items'] as $item)
                    <label class="rf-item" for="perm-{{ $item['id'] }}">
                        <input class="form-check-input mt-1" type="checkbox" name="permissions[]" id="perm-{{ $item['id'] }}"
                               value="{{ $item['id'] }}" data-rf-perm @if ($item['needs']) data-rf-needs="{{ $item['needs'] }}" @endif
                               @checked(in_array($item['id'], $selected, true))>
                        <span>
                            <span class="rf-label">{{ $item['label'] }}</span>
                            @if ($item['help'])<span class="rf-help">{{ $item['help'] }}</span>@endif
                        </span>
                    </label>
                @endforeach
            </div>
        </div>
    </div>
@endforeach

<div class="col-12">
    <div class="rf-actions">
        <span class="small text-body-secondary d-none d-sm-inline"><span data-rf-count2>0</span> permissions selected</span>
        <div class="d-flex gap-2 ms-auto">
            <a href="{{ route('roles.index') }}" class="btn btn-outline-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary px-4">{{ isset($role) ? 'Save changes' : 'Create role' }}</button>
        </div>
    </div>
</div>

<style>
    .rf-group { background: #fff; border: 1px solid #E2E5EC; border-radius: 12px; height: 100%; overflow: hidden; }
    .rf-head { display: flex; justify-content: space-between; align-items: center; gap: 8px; padding: 12px 16px; background: #F8F9FB; border-bottom: 1px solid #EEF0F4; margin: 0; cursor: pointer; }
    .rf-icon { color: #C4512B; font-size: 1.1rem; }
    .rf-badge { font-size: .72rem; font-weight: 700; color: #6B7488; background: #EEF0F6; border-radius: 999px; padding: 1px 8px; }
    .rf-badge.is-some { background: #FCEBC8; color: #8A5A00; }
    .rf-badge.is-all { background: #DDF0E3; color: #1D6B3A; }
    .rf-group .form-check-input:checked { background-color: #C4512B; border-color: #C4512B; }
    .rf-group .form-check-input:focus { border-color: #E8794E; box-shadow: 0 0 0 .2rem rgba(196, 81, 43, .2); }
    .rf-items { padding: 6px 8px; }
    .rf-items-2 { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); column-gap: 8px; }
    .rf-item { display: flex; gap: 10px; align-items: flex-start; padding: 8px; border-radius: 8px; cursor: pointer; margin: 0; }
    .rf-item:hover { background: #F6F7FA; }
    .rf-item input { flex: none; width: 1.1em; height: 1.1em; }
    .rf-label { display: block; font-weight: 600; color: #22283A; line-height: 1.3; }
    .rf-help { display: block; font-size: .8rem; color: #6B7488; line-height: 1.35; margin-top: 1px; }
    .rf-actions { position: sticky; bottom: 0; z-index: 5; display: flex; align-items: center; gap: 12px; background: #fff; border: 1px solid #E2E5EC; border-radius: 12px; padding: 10px 14px; margin-bottom: 16px; box-shadow: 0 -4px 16px rgba(14, 20, 48, .06); }
    @media (max-width: 991.98px) {
        .rf-items-2 { grid-template-columns: minmax(0, 1fr); }
        .rf-actions { bottom: calc(64px + env(safe-area-inset-bottom)); }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var perms = Array.prototype.slice.call(document.querySelectorAll('[data-rf-perm]'));
    var byId = {};
    perms.forEach(function (p) { byId[p.value] = p; });

    function refresh() {
        var on = perms.filter(function (p) { return p.checked; }).length;
        document.getElementById('rf-count').textContent = on;
        document.querySelectorAll('[data-rf-count2]').forEach(function (el) { el.textContent = on; });
        document.querySelectorAll('[data-rf-group]').forEach(function (g) {
            var items = g.querySelectorAll('[data-rf-perm]');
            var n = Array.prototype.filter.call(items, function (p) { return p.checked; }).length;
            var badge = g.querySelector('[data-rf-badge]');
            badge.textContent = n + '/' + items.length;
            badge.classList.toggle('is-all', n === items.length);
            badge.classList.toggle('is-some', n > 0 && n < items.length);
            var t = g.querySelector('[data-rf-toggle]');
            t.checked = n === items.length;
        });
    }

    // Ticking something ticks what it needs; unticking a permission unticks what depends on it.
    function onChange(p) {
        if (p.checked && p.dataset.rfNeeds && byId[p.dataset.rfNeeds]) {
            byId[p.dataset.rfNeeds].checked = true;
        }
        if (!p.checked) {
            perms.forEach(function (d) { if (d.dataset.rfNeeds === p.value) { d.checked = false; } });
        }
    }

    perms.forEach(function (p) {
        p.addEventListener('change', function () { onChange(p); refresh(); });
    });

    document.querySelectorAll('[data-rf-toggle]').forEach(function (t) {
        t.addEventListener('click', function (e) { e.stopPropagation(); });
        t.addEventListener('change', function () {
            t.closest('[data-rf-group]').querySelectorAll('[data-rf-perm]').forEach(function (p) {
                p.checked = t.checked;
                onChange(p);
            });
            refresh();
        });
    });

    document.querySelectorAll('[data-rf-all]').forEach(function (b) {
        b.addEventListener('click', function () {
            var on = b.dataset.rfAll === '1';
            perms.forEach(function (p) { p.checked = on; });
            refresh();
        });
    });

    refresh();
});
</script>
