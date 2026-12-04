@extends("layouts.master")

@section('page_css')
<style>
    .cr-card { background: #fff; border: 1px solid #E2E5EC; border-radius: 12px; }
    .cr-stat { padding: 14px 16px; height: 100%; }
    .cr-stat-label { color: var(--bs-secondary-color); font-size: .72rem; font-weight: 600; text-transform: uppercase; letter-spacing: .06em; }
    .cr-stat-value { font-size: 1.25rem; font-weight: 700; line-height: 1.25; margin-top: 4px; }
    .cr-stat-note { font-size: .78rem; color: var(--bs-secondary-color); }
    .cr-hero { background: #0E1430; border-color: #0E1430; color: #fff; }
    .cr-hero .cr-stat-label, .cr-hero .cr-stat-note { color: #AEB6D3; }
    .cr-hero .progress { background: rgba(255,255,255,.15); height: 6px; }

    .cr-toolbar { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; padding: 12px 14px; border-bottom: 1px solid #EEF0F4; }
    .cr-search { position: relative; flex: 1 1 220px; max-width: 340px; }
    .cr-search i { position: absolute; left: 11px; top: 50%; transform: translateY(-50%); color: #8A93A5; }
    .cr-search input { padding-left: 34px; border-radius: 999px; }
    .cr-chip { border: 1px solid #DDE1E9; background: #fff; color: #3A4256; border-radius: 999px; padding: 5px 12px; font-size: .85rem; font-weight: 600; white-space: nowrap; }
    .cr-chip .n { color: #8A93A5; font-weight: 600; margin-left: 2px; }
    .cr-chip.active { background: #1A2358; border-color: #1A2358; color: #fff; }
    .cr-chip.active .n { color: #C9CEEA; }

    .cr-legend { display: flex; flex-wrap: wrap; gap: 4px 14px; font-size: .78rem; color: #5B6477; padding: 10px 14px; border-bottom: 1px solid #EEF0F4; }
    .cr-legend span { display: inline-flex; align-items: center; gap: 6px; }
    .cr-sw { width: 12px; height: 12px; border-radius: 3px; display: inline-block; }

    /* Status colours, shared by grid cells, mobile strip and swatches */
    .st-ontime  { background: #DDF0E3; color: #1D6B3A; }
    .st-late    { background: #FCEBC8; color: #8A5A00; }
    .st-partly  { background: #DCEBF7; color: #0B5C8F; }
    .st-unpaid  { background: #FADCD6; color: #A12A1C; }
    .st-current { background: #fff; color: #1A2358; box-shadow: inset 0 0 0 1.5px #1A2358; }
    .st-notdue, .st-none { background: #F1F2F5; color: #A3AAB8; }

    /* Desktop grid */
    .cr-grid-wrap { overflow-x: auto; }
    .cr-grid { width: 100%; border-collapse: separate; border-spacing: 0; font-size: .85rem; }
    .cr-grid th { position: sticky; top: 0; background: #F8F9FB; color: #5B6477; font-weight: 600; font-size: .75rem; text-transform: uppercase; letter-spacing: .04em; padding: 9px 6px; border-bottom: 1px solid #E6E9F0; z-index: 2; white-space: nowrap; }
    .cr-grid td { padding: 7px 4px; border-bottom: 1px solid #F0F2F5; vertical-align: middle; white-space: nowrap; }
    .cr-grid tbody tr:hover td { background: #FAFBFD; }
    .cr-grid .cr-name { position: sticky; left: 0; background: #fff; z-index: 1; min-width: 190px; padding-left: 14px; }
    .cr-grid th.cr-name { background: #F8F9FB; z-index: 3; }
    .cr-grid tbody tr:hover .cr-name { background: #FAFBFD; }
    .cr-name a { color: #1A2358; font-weight: 600; text-decoration: none; }
    .cr-name a:hover { text-decoration: underline; }
    .cr-phone { font-size: .75rem; color: #8A93A5; }
    .cr-cell { display: block; min-width: 42px; height: 30px; line-height: 30px; text-align: center; border-radius: 6px; font-size: .75rem; font-weight: 700; position: relative; }
    .cr-cell .pen { position: absolute; top: 3px; right: 3px; width: 6px; height: 6px; border-radius: 50%; background: #D32F2F; }
    .cr-grid .num { text-align: right; font-variant-numeric: tabular-nums; }
    .cr-grid th.num { text-align: right; }
    .cr-grid tfoot td { font-weight: 700; background: #F8F9FB; border-top: 1px solid #E6E9F0; border-bottom: 0; }
    .cr-grid tfoot .cr-name { background: #F8F9FB; }
    .cr-sep { border-left: 1px solid #EEF0F4; }

    /* Status pill */
    .cr-pill { display: inline-block; border-radius: 999px; padding: 2px 9px; font-size: .74rem; font-weight: 700; white-space: nowrap; }

    /* Mobile list */
    .cr-list { list-style: none; margin: 0; padding: 0; }
    .cr-item { border-bottom: 1px solid #EEF0F4; }
    .cr-item:last-child { border-bottom: 0; }
    .cr-item summary { list-style: none; cursor: pointer; padding: 12px 14px; }
    .cr-item summary::-webkit-details-marker { display: none; }
    .cr-item-top { display: flex; justify-content: space-between; align-items: center; gap: 8px; }
    .cr-item-name { font-weight: 700; color: #1A2358; }
    .cr-strip { display: grid; grid-template-columns: repeat(12, 1fr); gap: 3px; margin: 10px 0 4px; }
    .cr-strip div { height: 20px; border-radius: 4px; font-size: .62rem; font-weight: 700; display: flex; align-items: center; justify-content: center; position: relative; }
    .cr-strip .pen { position: absolute; top: 2px; right: 2px; width: 5px; height: 5px; border-radius: 50%; background: #D32F2F; }
    .cr-item-figs { display: flex; gap: 14px; font-size: .8rem; color: #5B6477; }
    .cr-item-figs b { color: #22283A; font-variant-numeric: tabular-nums; }
    .cr-item[open] summary { background: #FAFBFD; }
    .cr-chev { color: #8A93A5; transition: transform .15s; }
    .cr-item[open] .cr-chev { transform: rotate(180deg); }
    .cr-detail { padding: 4px 14px 12px; background: #FAFBFD; }
    .cr-detail-row { display: flex; justify-content: space-between; align-items: center; gap: 8px; padding: 6px 0; border-bottom: 1px dashed #E6E9F0; font-size: .85rem; }
    .cr-detail-row:last-of-type { border-bottom: 0; }
    .cr-detail-row .m { width: 36px; font-weight: 700; color: #3A4256; }
    .cr-detail-row .s { flex: 1; }
    .cr-detail-row .a { text-align: right; font-variant-numeric: tabular-nums; }
    .cr-detail-row .a small { display: block; color: #A12A1C; }
    .cr-empty { padding: 32px 14px; text-align: center; color: #8A93A5; }

    @media (max-width: 991.98px) {
        .cr-search { max-width: none; flex-basis: 100%; }
        .cr-chips { display: flex; gap: 6px; overflow-x: auto; flex: 1 1 100%; padding-bottom: 2px; scrollbar-width: none; }
        .cr-chips::-webkit-scrollbar { display: none; }
    }
</style>
@endsection

@section('content-title')
    Contributions Register
@endsection

@section('content-sub-title')
    <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="bi bi-house"></i></a></li>
    <li class="breadcrumb-item active">Contributions Register</li>
@endsection

@section("content")
@php
    $statusKey = fn ($status) => match (true) {
        str_starts_with($status, 'Paid on time') => 'ontime',
        str_starts_with($status, 'Paid late') => 'late',
        str_starts_with($status, 'Partly paid') => 'partly',
        str_starts_with($status, 'Unpaid') => 'unpaid',
        str_starts_with($status, 'Current month') => 'current',
        str_starts_with($status, 'Not yet due') => 'notdue',
        default => 'none',
    };
    $short = function ($amount) {
        $amount = (float) $amount;
        if ($amount <= 0) return '';
        if ($amount >= 1000000) return rtrim(rtrim(number_format($amount / 1000000, 2), '0'), '.') . 'M';
        if ($amount >= 1000) return rtrim(rtrim(number_format($amount / 1000, 1), '0'), '.') . 'k';
        return (string) round($amount);
    };
    $cellText = function ($cell) use ($statusKey, $short) {
        return match ($statusKey($cell['status'])) {
            'ontime', 'late', 'partly' => $short($cell['paid']),
            'unpaid' => '0',
            'current' => $cell['paid'] > 0 ? $short($cell['paid']) : '',
            default => '',
        };
    };
    $monthNames = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];

    // Expected so far this year (months that are due or current)
    $expectedToDate = $rows->sum(fn ($r) => collect($r['months'])->filter(fn ($c) => ! in_array($statusKey($c['status']), ['notdue', 'none']))->sum('expected'));
    $collectPercent = $expectedToDate > 0 ? min(100, round($summary['collected'] / $expectedToDate * 100)) : 0;
    // "Behind" = unpaid balance on months already past; this month's fee is shown separately
    $rows = $rows->map(function ($r) use ($statusKey) {
        $months = collect($r['months']);
        $r['overdue'] = $months->filter(fn ($c) => in_array($statusKey($c['status']), ['unpaid', 'partly']))->sum('balance');
        $r['this_month'] = $months->filter(fn ($c) => $statusKey($c['status']) === 'current')->sum('balance');
        return $r;
    });
    $behind = $rows->filter(fn ($r) => $r['overdue'] > 0)->count();
    $overdueTotal = $rows->sum('overdue');
    $thisMonthTotal = $rows->sum('this_month');
    $upToDate = $rows->count() - $behind;
    $withCredit = $rows->filter(fn ($r) => $r['credit'] > 0)->count();
@endphp

{{-- Summary --}}
<div class="col-12 col-lg-4 mb-3">
    <div class="cr-card cr-stat cr-hero">
        <div class="cr-stat-label">Collected in {{ $year }}</div>
        <div class="cr-stat-value">TZS {{ formatAmount($summary['collected']) }}</div>
        @if ($expectedToDate > 0)
            <div class="progress my-2"><div class="progress-bar" style="width: {{ $collectPercent }}%; background: #E8794E"></div></div>
            <div class="cr-stat-note">{{ $collectPercent }}% of TZS {{ formatAmount($expectedToDate) }} due so far</div>
        @endif
    </div>
</div>
<div class="col-6 col-lg-3 mb-3">
    <div class="cr-card cr-stat">
        <div class="cr-stat-label">Arrears (past months)</div>
        <div class="cr-stat-value text-danger">{{ formatAmount($overdueTotal) }}</div>
        <div class="cr-stat-note">{{ $behind }} {{ Str::plural('member', $behind) }} behind @if ($thisMonthTotal > 0)&middot; {{ formatAmount($thisMonthTotal) }} due this month @endif</div>
    </div>
</div>
<div class="col-6 col-lg-3 mb-3">
    <div class="cr-card cr-stat">
        <div class="cr-stat-label">Penalties {{ $year }}</div>
        <div class="cr-stat-value">{{ formatAmount($summary['penalties']) }}</div>
        <div class="cr-stat-note">Late-payment charges</div>
    </div>
</div>
<div class="col-12 col-lg-2 mb-3">
    <div class="cr-card cr-stat d-flex flex-lg-column justify-content-between align-items-lg-start align-items-center gap-2">
        <div>
            <div class="cr-stat-label">Up to date</div>
            <div class="cr-stat-value" style="color:#1D6B3A">{{ $upToDate }} <span class="fs-6 text-body-secondary fw-normal">/ {{ $rows->count() }}</span></div>
        </div>
        @can('Record Payments')
            <a href="{{ route('collect.index') }}" class="btn btn-sm btn-primary d-lg-none"><i class="bi bi-wallet2"></i> Collect</a>
        @endcan
    </div>
</div>

{{-- Register --}}
<div class="col-12 mb-3">
    <div class="cr-card">
        <form method="GET" class="cr-toolbar" id="cr-form">
            <select name="year" class="form-select form-select-sm" style="width:auto; border-radius:999px" onchange="this.form.submit()" aria-label="Year">
                @foreach ($years as $y)
                    <option value="{{ $y }}" @selected($y === $year)>{{ $y }}</option>
                @endforeach
            </select>
            <div class="cr-search">
                <i class="bi bi-search" aria-hidden="true"></i>
                <input type="search" name="search" id="cr-search" class="form-control form-control-sm" placeholder="Search name or phone" value="{{ $search }}" autocomplete="off">
            </div>
            <div class="cr-chips d-flex gap-2" role="group" aria-label="Filter members">
                <button type="button" class="cr-chip active" data-filter="all">All <span class="n">{{ $rows->count() }}</span></button>
                <button type="button" class="cr-chip" data-filter="arrears">Behind <span class="n">{{ $behind }}</span></button>
                <button type="button" class="cr-chip" data-filter="ok">Up to date <span class="n">{{ $upToDate }}</span></button>
                @if ($withCredit)
                    <button type="button" class="cr-chip" data-filter="credit">Paid ahead <span class="n">{{ $withCredit }}</span></button>
                @endif
            </div>
            <div class="ms-auto d-flex gap-2 align-items-center">
                <select id="cr-sort" class="form-select form-select-sm" style="width:auto; border-radius:999px" aria-label="Sort">
                    <option value="name">Sort: Name</option>
                    <option value="arrears">Sort: Behind (high first)</option>
                    <option value="paid">Sort: Paid (high first)</option>
                </select>
                @can('Record Payments')
                    <button type="button" class="btn btn-primary btn-sm d-none d-lg-inline-block" data-bs-toggle="modal" data-bs-target="#record-payment">
                        <i class="bi bi-plus-lg"></i> Record payment
                    </button>
                @endcan
            </div>
        </form>

        <div class="cr-legend">
            <span><i class="cr-sw st-ontime"></i> On time</span>
            <span><i class="cr-sw st-late"></i> Late</span>
            <span><i class="cr-sw st-partly"></i> Partly paid</span>
            <span><i class="cr-sw st-unpaid"></i> Unpaid</span>
            <span><i class="cr-sw st-current"></i> This month</span>
            <span><i class="cr-sw st-notdue"></i> Not due</span>
            <span><i class="cr-sw" style="background:#D32F2F; border-radius:50%; width:7px; height:7px"></i> Penalty charged</span>
        </div>

        {{-- Desktop: month grid --}}
        <div class="cr-grid-wrap d-none d-lg-block">
            <table class="cr-grid" id="cr-grid">
                <thead>
                    <tr>
                        <th class="cr-name">Member</th>
                        @foreach ($monthNames as $m)<th class="text-center">{{ $m }}</th>@endforeach
                        <th class="num cr-sep">Paid</th>
                        <th class="num">Penalties</th>
                        <th class="num" title="Unpaid balance on past months">Arrears</th>
                        <th class="num" title="Balance of this month's fee">This month</th>
                        <th class="num pe-3">Credit</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($rows as $row)
                        <tr class="cr-row" data-name="{{ Str::lower($row['member']->name.' '.$row['member']->phone) }}" data-sort-name="{{ Str::lower($row['member']->name) }}" data-arrears="{{ $row['overdue'] }}" data-paid="{{ $row['paid_this_year'] }}" data-credit="{{ $row['credit'] }}">
                            <td class="cr-name">
                                <a href="{{ route('members.show', $row['member']->id) }}">{{ $row['member']->name }}</a>
                                @if ($row['member']->phone)<div class="cr-phone">{{ $row['member']->phone }}</div>@endif
                            </td>
                            @foreach ($row['months'] as $cell)
                                <td>
                                    <span class="cr-cell st-{{ $statusKey($cell['status']) }}"
                                        title="{{ $cell['label'] ?? '' }} · {{ $cell['status'] }} · Paid {{ formatAmount($cell['paid']) }} of {{ formatAmount($cell['expected']) }}@if($cell['balance'] > 0) · Balance {{ formatAmount($cell['balance']) }}@endif @if($cell['penalty_total'] > 0) · Penalties {{ formatAmount($cell['penalty_total']) }}@endif">
                                        {{ $cellText($cell) }}
                                        @if ($cell['penalty_total'] > 0)<i class="pen"></i>@endif
                                    </span>
                                </td>
                            @endforeach
                            <td class="num cr-sep">{{ formatAmount($row['paid_this_year']) }}</td>
                            <td class="num">{{ $row['penalties_this_year'] > 0 ? formatAmount($row['penalties_this_year']) : '–' }}</td>
                            <td class="num {{ $row['overdue'] > 0 ? 'text-danger fw-bold' : 'text-body-secondary' }}">{{ $row['overdue'] > 0 ? formatAmount($row['overdue']) : '–' }}</td>
                            <td class="num {{ $row['this_month'] > 0 ? '' : 'text-body-secondary' }}">{{ $row['this_month'] > 0 ? formatAmount($row['this_month']) : '–' }}</td>
                            <td class="num pe-3 {{ $row['credit'] > 0 ? 'text-success fw-semibold' : 'text-body-secondary' }}">{{ $row['credit'] > 0 ? formatAmount($row['credit']) : '–' }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td class="cr-name">Total ({{ $rows->count() }})</td>
                        @foreach (range(0, 11) as $i)
                            @php $monthTotal = $rows->sum(fn ($r) => $r['months'][$i]['paid'] ?? 0); @endphp
                            <td class="text-center small">{{ $short($monthTotal) ?: '–' }}</td>
                        @endforeach
                        <td class="num cr-sep">{{ formatAmount($summary['collected']) }}</td>
                        <td class="num">{{ formatAmount($summary['penalties']) }}</td>
                        <td class="num text-danger">{{ formatAmount($overdueTotal) }}</td>
                        <td class="num">{{ formatAmount($thisMonthTotal) }}</td>
                        <td class="num pe-3">{{ formatAmount($rows->sum('credit')) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        {{-- Phone / tablet: member cards --}}
        <ul class="cr-list d-lg-none" id="cr-list">
            @foreach ($rows as $row)
                <li class="cr-row" data-name="{{ Str::lower($row['member']->name.' '.$row['member']->phone) }}" data-sort-name="{{ Str::lower($row['member']->name) }}" data-arrears="{{ $row['overdue'] }}" data-paid="{{ $row['paid_this_year'] }}" data-credit="{{ $row['credit'] }}">
                    <details class="cr-item">
                        <summary>
                            <div class="cr-item-top">
                                <span class="cr-item-name">{{ $row['member']->name }}</span>
                                <span class="d-flex align-items-center gap-2">
                                    @if ($row['overdue'] > 0)
                                        <span class="cr-pill st-unpaid">Behind {{ formatAmount($row['overdue']) }}</span>
                                    @elseif ($row['credit'] > 0)
                                        <span class="cr-pill st-partly">Ahead {{ formatAmount($row['credit']) }}</span>
                                    @else
                                        <span class="cr-pill st-ontime">Up to date</span>
                                    @endif
                                    <i class="bi bi-chevron-down cr-chev" aria-hidden="true"></i>
                                </span>
                            </div>
                            <div class="cr-strip" aria-hidden="true">
                                @foreach ($row['months'] as $i => $cell)
                                    <div class="st-{{ $statusKey($cell['status']) }}">{{ substr($monthNames[$i], 0, 1) }}@if ($cell['penalty_total'] > 0)<i class="pen"></i>@endif</div>
                                @endforeach
                            </div>
                            <div class="cr-item-figs">
                                <span>Paid <b>{{ formatAmount($row['paid_this_year']) }}</b></span>
                                @if ($row['this_month'] > 0)<span>This month <b>{{ formatAmount($row['this_month']) }}</b></span>@endif
                                @if ($row['penalties_this_year'] > 0)<span>Penalties <b>{{ formatAmount($row['penalties_this_year']) }}</b></span>@endif
                            </div>
                        </summary>
                        <div class="cr-detail">
                            @foreach ($row['months'] as $i => $cell)
                                @continue(in_array($statusKey($cell['status']), ['notdue', 'none']) && $cell['paid'] <= 0)
                                <div class="cr-detail-row">
                                    <span class="m">{{ $monthNames[$i] }}</span>
                                    <span class="s"><span class="cr-pill st-{{ $statusKey($cell['status']) }}">{{ \Illuminate\Support\Str::before($cell['status'], ' (') }}</span></span>
                                    <span class="a">
                                        {{ formatAmount($cell['paid']) }}@if ($cell['expected'] > 0)<span class="text-body-secondary"> / {{ formatAmount($cell['expected']) }}</span>@endif
                                        @if ($cell['penalty_total'] > 0)<small>+ {{ formatAmount($cell['penalty_total']) }} penalty</small>@endif
                                    </span>
                                </div>
                            @endforeach
                            <div class="d-flex gap-2 mt-2">
                                <a href="{{ route('members.show', $row['member']->id) }}" class="btn btn-sm btn-outline-secondary flex-fill">View member</a>
                                @can('Record Payments')
                                    <a href="{{ route('collect.index') }}" class="btn btn-sm btn-primary flex-fill"><i class="bi bi-wallet2"></i> Collect</a>
                                @endcan
                            </div>
                        </div>
                    </details>
                </li>
            @endforeach
        </ul>

        <div class="cr-empty d-none" id="cr-empty">No members match.</div>
    </div>
</div>

@can('Record Payments')
    @include('contributions.payments._form', ['mode' => 'create', 'members' => $rows->pluck('member')])
@endcan
@endsection

@push("page_scripts")
    @include('partials.notification')
    <script>
        document.title = document.title.concat(" | Contributions Register");
        (function () {
            var search = document.getElementById('cr-search');
            var sort = document.getElementById('cr-sort');
            var chips = document.querySelectorAll('.cr-chip');
            var empty = document.getElementById('cr-empty');
            var filter = 'all';
            var containers = [document.querySelector('#cr-grid tbody'), document.getElementById('cr-list')];

            function apply() {
                var q = (search.value || '').trim().toLowerCase();
                var shown = 0;
                containers.forEach(function (box, idx) {
                    if (!box) return;
                    var rows = Array.prototype.slice.call(box.querySelectorAll(':scope > .cr-row'));
                    rows.sort(function (a, b) {
                        if (sort.value === 'name') return a.dataset.sortName.localeCompare(b.dataset.sortName);
                        return parseFloat(b.dataset[sort.value]) - parseFloat(a.dataset[sort.value]) || a.dataset.sortName.localeCompare(b.dataset.sortName);
                    });
                    rows.forEach(function (r) {
                        var arrears = parseFloat(r.dataset.arrears), credit = parseFloat(r.dataset.credit);
                        var ok = (!q || r.dataset.name.indexOf(q) !== -1)
                            && (filter === 'all' || (filter === 'arrears' && arrears > 0) || (filter === 'ok' && arrears <= 0) || (filter === 'credit' && credit > 0));
                        r.style.display = ok ? '' : 'none';
                        if (ok && idx === 0) shown++;
                        box.appendChild(r);
                    });
                });
                empty.classList.toggle('d-none', shown > 0);
            }

            search.addEventListener('input', apply);
            document.getElementById('cr-form').addEventListener('submit', function (e) {
                if (document.activeElement === search) { e.preventDefault(); apply(); }
            });
            sort.addEventListener('change', apply);
            chips.forEach(function (chip) {
                chip.addEventListener('click', function () {
                    chips.forEach(function (c) { c.classList.remove('active'); });
                    chip.classList.add('active');
                    filter = chip.dataset.filter;
                    apply();
                });
            });
            apply();
        })();
    </script>
@endpush
