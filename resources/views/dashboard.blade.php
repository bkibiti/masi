@extends("layouts.master")

@section('page_css')
<style>
    .dashboard-card { background-color: #fff; border: 1px solid rgba(0,0,0,.08); border-radius: 12px; box-shadow: none; }
    .dashboard-card > .card-header { background-color: transparent; border-bottom: 1px solid rgba(0,0,0,.06); }
    .dashboard-label, .gs-label { color: var(--bs-secondary-color); font-size: .75rem; font-weight: 600; text-transform: uppercase; letter-spacing: .06em; }
    .gs-card { background: #fff; border: 1px solid #E2E5EC; border-radius: 12px; padding: 18px 20px; }
    .gs-hero { background: #0E1430; border-color: #0E1430; color: #fff; }
    .gs-hero .gs-label, .gs-hero .gs-note { color: #AEB6D3; }
    .gs-big { font-size: 1.6rem; font-weight: 700; margin: 6px 0 4px; line-height: 1.2; }
    .gs-note { font-size: .8rem; color: var(--bs-secondary-color); }
    .gs-split { display: flex; height: 24px; border-radius: 6px; overflow: hidden; gap: 2px; background: #E6E9F0; }
    .gs-dot { width: 11px; height: 11px; border-radius: 3px; display: inline-block; }
    .gs-tile { border-radius: 8px; padding: 10px 12px; }
    .gs-pill { display: inline-flex; align-items: center; gap: 6px; background: #F4F5F8; border-radius: 999px; padding: 4px 6px 4px 12px; font-size: .85rem; }
    .gs-count { min-width: 22px; height: 22px; padding: 0 6px; border-radius: 999px; display: inline-flex; align-items: center; justify-content: center; font-size: .75rem; font-weight: 700; }
    .gs-table th { font-weight: 600; color: var(--bs-secondary-color); background: transparent !important; }
</style>
@endsection

@section('content-title')
    Dashboard
@endsection

@section('content-sub-title')
    <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="bi bi-house"></i></a></li>
    <li class="breadcrumb-item active">Dashboard</li>
@endsection

@section("content")
<div class="col-12 d-flex flex-wrap justify-content-between align-items-center mb-3">
    <div class="text-body-secondary small">{{ groupName() }} &middot; as at {{ now('Africa/Dar_es_Salaam')->format('l, j M Y') }}</div>
    <form method="GET" class="d-flex align-items-center gap-2">
        <label for="dashboard-year" class="form-label mb-0 small text-body-secondary">Year</label>
        <select id="dashboard-year" name="year" class="form-select form-select-sm" style="width: auto" onchange="this.form.submit()">
            @foreach ($years as $y)
                <option value="{{ $y }}" @selected($y === $year)>{{ $y }}</option>
            @endforeach
        </select>
    </form>
</div>


@php
    $m = $status['money'];
    $p = $status['profit'];
    $c = $status['contributions'];
    $l = $status['loans'];
    $f = $status['fines'];
    $e = $status['expenses'];
    $countColors = ['Pending' => '#E08A00', 'Approved' => '#0B7BC1', 'Active' => '#1F3A68', 'Overdue' => '#D32F2F', 'Completed' => '#2E7D32'];
@endphp

{{-- Headline figures (as at today) --}}
<div class="col-sm-6 col-xl-4 mb-3">
    <div class="gs-card gs-hero h-100">
        <div class="gs-label">Total group fund</div>
        <div class="gs-big">TZS {{ formatAmount($m['fund']) }}</div>
        <div class="gs-note">Cash available + money on loan</div>
    </div>
</div>
<div class="col-sm-6 col-xl-4 mb-3">
    <div class="gs-card h-100" style="border-left: 5px solid #1D6B3A">
        <div class="gs-label">Cash available</div>
        <div class="gs-big">TZS {{ formatAmount($m['cash']) }}</div>
        <div class="gs-note">Payments + other income &minus; loans released &minus; expenses</div>
    </div>
</div>
<div class="col-sm-6 col-xl-4 mb-3">
    <div class="gs-card h-100" style="border-left: 5px solid #C4512B">
        <div class="gs-label">Cash outside (on loan)</div>
        <div class="gs-big">TZS {{ formatAmount($m['outside']) }}</div>
        <div class="gs-note">Loan principal not yet repaid &middot; {{ $m['outside_loans'] }} {{ \Illuminate\Support\Str::plural('loan', $m['outside_loans']) }}</div>
    </div>
</div>

{{-- Where the fund is --}}
<div class="col-12 mb-3">
    <div class="gs-card">
        <div class="d-flex justify-content-between align-items-baseline flex-wrap gap-2 mb-2">
            <h6 class="mb-0 fw-bold">Where the group fund is</h6>
            <span class="fw-bold">TZS {{ formatAmount($m['fund']) }}</span>
        </div>
        <div class="gs-split mb-2">
            <div style="flex: {{ max(0, $m['cash']) }}; background: #1D6B3A"></div>
            <div style="flex: {{ max(0, $m['outside']) }}; background: #C4512B"></div>
        </div>
        <div class="d-flex flex-wrap gap-4 small">
            <span class="d-flex align-items-center gap-2"><span class="gs-dot" style="background:#1D6B3A"></span><span class="text-body-secondary">Cash available</span><b>{{ formatAmount($m['cash']) }}</b><span class="text-body-secondary">{{ $m['cash_percent'] }}%</span></span>
            <span class="d-flex align-items-center gap-2"><span class="gs-dot" style="background:#C4512B"></span><span class="text-body-secondary">With members (loans)</span><b>{{ formatAmount($m['outside']) }}</b><span class="text-body-secondary">{{ 100 - $m['cash_percent'] }}%</span></span>
        </div>
    </div>
</div>

<div class="col-lg-6">
{{-- Contributions --}}
<div class="mb-3">
    <div class="gs-card">
        <div class="d-flex justify-content-between align-items-baseline mb-2">
            <h6 class="mb-0 fw-bold">Contributions &middot; {{ $year }}</h6>
            @can('View Contributions')<a href="{{ route('contributions.register') }}" class="small">Details &rarr;</a>@endcan
        </div>
        <div class="d-flex justify-content-between small text-body-secondary mb-1">
            <span>Collected <b class="text-body">{{ formatAmount($c['collected']) }}</b> of {{ formatAmount($c['expected']) }} expected</span>
            <b class="text-body">{{ $c['percent'] }}%</b>
        </div>
        <div class="progress mb-3" style="height: 10px"><div class="progress-bar" style="width: {{ $c['percent'] }}%; background: #1A2358"></div></div>
        <div class="row g-2 mb-3">
            <div class="col-4"><div class="gs-tile" style="background:#EEF6F0"><div class="fs-4 fw-bold" style="color:#1D6B3A">{{ $c['up_to_date'] }}</div><div class="small text-body-secondary">Up to date</div></div></div>
            <div class="col-4"><div class="gs-tile" style="background:#FBEDEA"><div class="fs-4 fw-bold" style="color:#A12A1C">{{ $c['in_arrears'] }}</div><div class="small text-body-secondary">In arrears</div></div></div>
            <div class="col-4"><div class="gs-tile" style="background:#F4F5F8"><div class="fs-6 fw-bold pt-1">{{ formatAmount($c['arrears_total']) }}</div><div class="small text-body-secondary">Arrears now</div></div></div>
        </div>
        @if ($c['current_label'])
            <div class="small text-body-secondary">{{ $c['current_label'] }} so far: {{ formatAmount($c['current_collected']) }} of {{ formatAmount($c['current_expected']) }} (month not ended)</div>
        @endif
    </div>
</div>

{{-- Fines --}}
<div class="mb-3">
    <div class="gs-card">
        <h6 class="mb-2 fw-bold">Fines &amp; penalties &middot; {{ $year }}</h6>
        @if ($f['rows']->isEmpty())
            <div class="small text-body-secondary">No fines or penalties charged in {{ $year }}.</div>
        @else
            <table class="table table-sm small mb-2 gs-table">
                <thead><tr><th>Type</th><th class="text-end">Charged</th><th class="text-end">Paid</th><th class="text-end">Unpaid</th></tr></thead>
                <tbody>
                    @foreach ($f['rows'] as $row)
                        <tr><td>{{ $row['name'] }}</td><td class="text-end">{{ formatAmount($row['charged']) }}</td><td class="text-end">{{ formatAmount($row['paid']) }}</td><td class="text-end {{ $row['unpaid'] > 0 ? 'text-danger' : '' }}">{{ formatAmount($row['unpaid']) }}</td></tr>
                    @endforeach
                    <tr class="fw-bold"><td>Total</td><td class="text-end">{{ formatAmount($f['charged']) }}</td><td class="text-end">{{ formatAmount($f['paid']) }}</td><td class="text-end {{ $f['unpaid'] > 0 ? 'text-danger' : '' }}">{{ formatAmount($f['unpaid']) }}</td></tr>
                </tbody>
            </table>
        @endif
        <div class="small text-body-secondary">Loan penalties are counted in loan profit (Loans card).</div>
    </div>
</div>

</div>
<div class="col-lg-6">
{{-- Loans --}}
@php
    $onTrack = max(0, $l['outstanding'] - $l['overdue_total']);
    $overduePct = $l['outstanding'] > 0 ? (int) round($l['overdue_total'] / $l['outstanding'] * 100) : 0;
    $waiting = ($l['counts']['Pending'] ?? 0) + ($l['counts']['Approved'] ?? 0);
    $profitPct = $p['expected'] > 0 ? min(100, (int) round($p['earned'] / $p['expected'] * 100)) : 0;
@endphp
<div class="mb-3">
    <div class="gs-card d-flex flex-column">
        <div class="d-flex justify-content-between align-items-baseline mb-2">
            <h6 class="mb-0 fw-bold">Loans</h6>
            @can('View Loans')<a href="{{ route('loans.index') }}" class="small">All loans &rarr;</a>@endcan
        </div>
        <div class="gs-label">Still to collect</div>
        <div class="gs-big mt-0">{{ formatAmount($l['outstanding']) }}</div>
        @if ($l['outstanding'] > 0)
            <div class="gs-split mb-1" style="height: 10px; border-radius: 999px">
                <div style="flex: {{ $l['overdue_total'] }}; background: #D32F2F"></div>
                <div style="flex: {{ $onTrack }}; background: #2A3A8C"></div>
            </div>
            <div class="d-flex flex-wrap justify-content-between gap-1 small text-body-secondary mb-3">
                <span><span class="gs-dot" style="background:#D32F2F"></span> Overdue <b class="text-body">{{ formatAmount($l['overdue_total']) }}</b> ({{ $overduePct }}%)</span>
                <span><span class="gs-dot" style="background:#2A3A8C"></span> On track <b class="text-body">{{ formatAmount($onTrack) }}</b></span>
            </div>
        @endif
        <div class="row g-2 mb-3">
            <div class="col-4"><div class="gs-tile text-center" style="background:#EEF1FA"><div class="fs-5 fw-bold" style="color:#1F3A68">{{ $l['counts']['Active'] }}</div><div class="small text-body-secondary">Active</div></div></div>
            <div class="col-4"><div class="gs-tile text-center" style="background:{{ $l['counts']['Overdue'] > 0 ? '#FBEDEA' : '#F4F5F8' }}"><div class="fs-5 fw-bold" style="color:{{ $l['counts']['Overdue'] > 0 ? '#A12A1C' : '#6B7488' }}">{{ $l['counts']['Overdue'] }}</div><div class="small text-body-secondary">Overdue</div></div></div>
            <div class="col-4"><div class="gs-tile text-center" style="background:#F4F5F8"><div class="fs-5 fw-bold" style="color:{{ $waiting > 0 ? '#8A5A00' : '#6B7488' }}">{{ $waiting }}</div><div class="small text-body-secondary">Waiting</div></div></div>
        </div>
        <div class="gs-tile mb-3" style="background:#F4F5F8">
            <div class="d-flex justify-content-between small"><span class="text-body-secondary">Profit earned</span><span><b>{{ formatAmount($p['earned']) }}</b> <span class="text-body-secondary">of {{ formatAmount($p['expected']) }}</span></span></div>
            <div class="progress mt-1" style="height: 6px; background:#E2E5EC"><div class="progress-bar" style="width: {{ $profitPct }}%; background:#2A3A8C"></div></div>
            <div class="small text-body-secondary mt-1">{{ $profitPct }}% &middot; interest + loan penalties</div>
        </div>
        @if ($l['overdue']->isNotEmpty())
            <div class="gs-label mb-1">Needs follow-up</div>
            <div class="small mb-2">
                @foreach ($l['overdue']->take(3) as $loan)
                    <div class="d-flex justify-content-between gap-2 py-1 border-bottom">
                        @can('View Loans')<a href="{{ route('loans.show', $loan['id']) }}" class="text-body">{{ $loan['member'] }}</a>@else<span>{{ $loan['member'] }}</span>@endcan
                        <span class="text-danger fw-semibold text-nowrap">{{ formatAmount($loan['outstanding']) }}</span>
                    </div>
                @endforeach
                @if ($l['overdue']->count() > 3)
                    <div class="pt-1">
                        @can('View Loans')<a href="{{ route('loans.list', ['tab' => 'overdue']) }}" class="text-body-secondary">+ {{ $l['overdue']->count() - 3 }} more overdue</a>@else<span class="text-body-secondary">+ {{ $l['overdue']->count() - 3 }} more overdue</span>@endcan
                    </div>
                @endif
            </div>
        @endif
        <div class="small text-body-secondary mt-auto"><i class="bi bi-calendar-event"></i> Next 30 days: {{ $l['soon_count'] }} {{ \Illuminate\Support\Str::plural('installment', $l['soon_count']) }} &middot; {{ formatAmount($l['soon_total']) }}</div>
    </div>
</div>

{{-- Expenses --}}
<div class="mb-3">
    <div class="gs-card">
        <div class="d-flex justify-content-between align-items-baseline mb-2">
            <h6 class="mb-0 fw-bold">Expenses &middot; {{ $year }}</h6>
            <span class="fs-5 fw-bold">{{ formatAmount($e['total']) }}</span>
        </div>
        @forelse ($e['categories'] as $cat)
            <div class="small mb-2">
                <div class="d-flex justify-content-between"><span>{{ $cat['name'] }}</span><b>{{ formatAmount($cat['total']) }}</b></div>
                <div class="progress" style="height: 7px"><div class="progress-bar" style="width: {{ $cat['percent'] }}%; background: #C4512B"></div></div>
            </div>
        @empty
            <div class="small text-body-secondary">No expenses recorded in {{ $year }}.</div>
        @endforelse
        @if ($e['latest']->isNotEmpty())
            <div class="border-top pt-2 mt-2 small">
                <div class="gs-label mb-1">Latest</div>
                @foreach ($e['latest'] as $item)
                    <div class="d-flex justify-content-between gap-2"><span class="text-truncate">{{ $item['date']->format('j M') }} &middot; {{ $item['description'] }}</span><span>{{ formatAmount($item['amount']) }}</span></div>
                @endforeach
            </div>
        @endif
    </div>
</div>
</div>

@endsection

@push("page_scripts")
    @include('partials.notification')
@endpush
