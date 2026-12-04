@extends("layouts.master")

@section('content-title')
    Loans overview
@endsection

@section('content-sub-title')
    <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="bi bi-house"></i></a></li>
    <li class="breadcrumb-item active">Loans overview</li>
@endsection

@section('page_css')
<style>
    .lo-card { background: #fff; border: 1px solid #E2E5EC; border-radius: 12px; padding: 16px 18px; height: 100%; }
    .lo-label { font-size: .75rem; font-weight: 600; text-transform: uppercase; letter-spacing: .06em; color: var(--bs-secondary-color); }
    .lo-big { font-size: 1.35rem; font-weight: 700; line-height: 1.25; margin: 4px 0; }
    .lo-note { font-size: .78rem; color: var(--bs-secondary-color); }
    .lo-split { display: flex; height: 22px; border-radius: 6px; overflow: hidden; gap: 2px; background: #E6E9F0; }
    .lo-dot { display: inline-block; width: 10px; height: 10px; border-radius: 3px; margin-right: 5px; }
    .lo-row { display: flex; justify-content: space-between; gap: 10px; padding: 7px 0; border-bottom: 1px solid #E6E9F0; font-size: .85rem; }
    .lo-row:last-child { border-bottom: 0; }
    .lo-stat { border-radius: 8px; padding: 10px 4px; text-align: center; transition: box-shadow .15s; }
    a.lo-stat:hover { box-shadow: inset 0 0 0 1.5px #C9CEE0; }
</style>
@endsection

@section("content")
@php
    $o = $overview;
    $fmt = fn ($v) => formatAmount($v);
@endphp
<div class="col-12 d-flex flex-wrap justify-content-between justify-content-lg-end align-items-center gap-2 mb-3">
    <form method="GET" class="d-flex align-items-center gap-2">
        @if ($memberId)<input type="hidden" name="member_id" value="{{ $memberId }}">@endif
        @if ($loanTypeId)<input type="hidden" name="loan_type_id" value="{{ $loanTypeId }}">@endif
        <label for="lo-year" class="small text-body-secondary mb-0">Released in</label>
        <select id="lo-year" name="year" class="form-select form-select-sm" style="width: auto" onchange="this.form.submit()">
            <option value="all" @selected($overviewYear === null)>All years</option>
            @foreach ($overviewYears as $y)
                <option value="{{ $y }}" @selected($overviewYear === $y)>{{ $y }}</option>
            @endforeach
        </select>
    </form>
    <div class="d-flex gap-2">
        <a href="{{ route('loans.list') }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-list-ul"></i> Loan list</a>
        @can('Manage Loans')
            <a href="{{ route('loans.create') }}" class="btn btn-success btn-sm"><i class="bi bi-plus-lg"></i> New loan<span class="d-none d-sm-inline"> application</span></a>
        @endcan
    </div>
</div>

{{-- Headline cards --}}
<div class="col-12 mb-3">
    <div class="row g-3">
        <div class="col-12 col-xl">
            <div class="lo-card" style="background:#0E1430;border-color:#0E1430;color:#fff">
                <div class="lo-label" style="color:#AEB6D3">Total released</div>
                <div class="lo-big">{{ $fmt($o['released']) }}</div>
                <div class="lo-note" style="color:#AEB6D3">{{ $o['count'] }} {{ \Illuminate\Support\Str::plural('loan', $o['count']) }} · average {{ $fmt(round($o['average'], -2)) }}</div>
            </div>
        </div>
        <div class="col-6 col-xl">
            <div class="lo-card" style="border-left:5px solid #2E7D32">
                <div class="lo-label">Repaid</div>
                <div class="lo-big">{{ $fmt($o['repaid']) }}</div>
                <div class="lo-note">Principal back: {{ $fmt($o['principal_back']) }} ({{ $o['principal_back_pct'] }}%)</div>
            </div>
        </div>
        <div class="col-6 col-xl">
            <div class="lo-card" style="border-left:5px solid #C4512B">
                <div class="lo-label">Still to collect</div>
                <div class="lo-big">{{ $fmt($o['still_to_collect']) }}</div>
                <div class="lo-note">Principal {{ $fmt($o['principal_outstanding']) }} · interest {{ $fmt($o['interest_due']) }} · penalties {{ $fmt($o['penalties_unpaid']) }}</div>
            </div>
        </div>
        <div class="col-6 col-xl">
            <div class="lo-card" style="border-left:5px solid #2A3A8C">
                <div class="lo-label">Profit earned</div>
                <div class="lo-big">{{ $fmt($o['profit_earned']) }}</div>
                <div class="progress mb-1" style="height:6px"><div class="progress-bar" style="width: {{ $o['profit_pct'] }}%; background:#2A3A8C"></div></div>
                <div class="lo-note">{{ $o['profit_pct'] }}% of <b class="text-body">{{ $fmt($o['profit_expected']) }}</b> expected</div>
            </div>
        </div>
        <div class="col-6 col-xl">
            <div class="lo-card" style="background:#FBEDEA;border-color:#F3CFC7">
                <div class="lo-label" style="color:#A12A1C">Overdue</div>
                <div class="lo-big" style="color:#A12A1C">{{ $fmt($o['overdue_total']) }}</div>
                <div class="lo-note" style="color:#7A3328">{{ $o['overdue']->count() }} {{ \Illuminate\Support\Str::plural('loan', $o['overdue']->count()) }} · {{ $o['overdue_share'] }}% of what is still to collect</div>
            </div>
        </div>
    </div>
</div>

{{-- Where the money is + status --}}
<div class="col-lg-6 mb-3">
    <div class="lo-card d-flex flex-column gap-3">
        <h6 class="fw-bold mb-0">Where the loan money is</h6>
        <div>
            <div class="small text-body-secondary mb-1">Principal released · {{ $fmt($o['released']) }}</div>
            <div class="lo-split mb-2">
                <div style="flex: {{ $o['principal_back'] }}; background:#2E7D32"></div>
                <div style="flex: {{ $o['principal_on_track'] }}; background:#2A3A8C"></div>
                <div style="flex: {{ $o['principal_overdue'] }}; background:#D32F2F"></div>
            </div>
            <div class="d-flex flex-wrap gap-3 small">
                <span><span class="lo-dot" style="background:#2E7D32"></span>Back in the group <b>{{ $fmt($o['principal_back']) }}</b></span>
                <span><span class="lo-dot" style="background:#2A3A8C"></span>With members, on track <b>{{ $fmt($o['principal_on_track']) }}</b></span>
                <span><span class="lo-dot" style="background:#D32F2F"></span>In overdue loans <b>{{ $fmt($o['principal_overdue']) }}</b></span>
            </div>
        </div>
        <div class="border-top pt-3">
            <div class="d-flex justify-content-between small mb-1"><span class="text-body-secondary">Profit · interest + loan penalties</span><span>Earned <b>{{ $fmt($o['profit_earned']) }}</b> of <b>{{ $fmt($o['profit_expected']) }}</b></span></div>
            <div class="lo-split mb-2">
                <div style="flex: {{ $o['interest_received'] }}; background:#2A3A8C"></div>
                <div style="flex: {{ $o['penalties_received'] }}; background:#6B78C2"></div>
                <div style="flex: {{ $o['interest_due'] }}; background: repeating-linear-gradient(45deg, #D7DBEA 0 6px, #EEF0F6 6px 12px)"></div>
            </div>
            <div class="d-flex flex-wrap gap-3 small">
                <span><span class="lo-dot" style="background:#2A3A8C"></span>Interest received <b>{{ $fmt($o['interest_received']) }}</b></span>
                <span><span class="lo-dot" style="background:#6B78C2"></span>Penalties received <b>{{ $fmt($o['penalties_received']) }}</b></span>
                <span><span class="lo-dot" style="background:#D7DBEA"></span>Interest to come <b>{{ $fmt($o['interest_due']) }}</b></span>
            </div>
            <div class="small text-body-secondary mt-2">
                @if ($o['penalties_unpaid'] > 0)Plus <b class="text-danger">{{ $fmt($o['penalties_unpaid']) }}</b> in unpaid loan penalties (not counted until paid) · @endif
                return so far <b class="text-body">{{ $o['return_pct'] }}%</b> of money lent
            </div>
        </div>
    </div>
</div>
<div class="col-lg-6 mb-3">
    <div class="lo-card d-flex flex-column gap-3">
        <h6 class="fw-bold mb-0">Loan status</h6>
        <div class="row g-2">
            @php $listArgs = array_filter(['member_id' => $memberId, 'loan_type_id' => $loanTypeId]); @endphp
            <div class="col-3"><a href="{{ route('loans.list', $listArgs + ['tab' => $counts['pending_approval'] > 0 ? 'pending_approval' : ($counts['pending_guarantors'] > 0 ? 'pending_guarantors' : 'approved')]) }}" class="lo-stat d-block text-decoration-none" style="background:#F4F5F8"><div class="fs-4 fw-bold" style="color:#E08A00">{{ $counts['pending_guarantors'] + $counts['pending_approval'] + $counts['approved'] }}</div><div class="small text-body-secondary">Pending</div></a></div>
            <div class="col-3"><a href="{{ route('loans.list', $listArgs + ['tab' => 'active']) }}" class="lo-stat d-block text-decoration-none" style="background:#EEF1FA"><div class="fs-4 fw-bold" style="color:#1F3A68">{{ $counts['active'] }}</div><div class="small text-body-secondary">Active</div></a></div>
            <div class="col-3"><a href="{{ route('loans.list', $listArgs + ['tab' => 'overdue']) }}" class="lo-stat d-block text-decoration-none" style="background:#FBEDEA"><div class="fs-4 fw-bold" style="color:#D32F2F">{{ $counts['overdue'] }}</div><div class="small text-body-secondary">Overdue</div></a></div>
            <div class="col-3"><a href="{{ route('loans.list', $listArgs + ['tab' => 'completed']) }}" class="lo-stat d-block text-decoration-none" style="background:#EEF6F0"><div class="fs-4 fw-bold" style="color:#2E7D32">{{ $counts['completed'] }}</div><div class="small text-body-secondary">Completed</div></a></div>
        </div>
        <div>
            <div class="d-flex justify-content-between align-items-baseline border-top pt-2 mb-1">
                <b class="small">Due in the next 30 days</b>
                <span class="small text-body-secondary">{{ $o['soon']->count() }} {{ \Illuminate\Support\Str::plural('installment', $o['soon']->count()) }} · <b class="text-body">{{ $fmt($o['soon_total']) }}</b></span>
            </div>
            @forelse ($o['soon']->take(4) as $item)
                <div class="lo-row">
                    <span><b>{{ $item['due_date']->format('j M') }}</b> · <a href="{{ route('loans.show', $item['loan']) }}" class="text-body">{{ $item['member'] }}</a>{{ $item['last'] ? ' (last)' : '' }}</span>
                    <b>{{ $fmt($item['amount']) }}</b>
                </div>
            @empty
                <div class="small text-body-secondary">Nothing due in the next 30 days.</div>
            @endforelse
            @if ($o['soon']->count() > 4)
                <div class="small text-body-secondary pt-1">+ {{ $o['soon']->count() - 4 }} more</div>
            @endif
        </div>
        @if ($o['overdue']->isNotEmpty())
            <div class="rounded-2 p-2 px-3 small" style="background:#FBEDEA">
                <b style="color:#A12A1C">Overdue loans</b>
                @foreach ($o['overdue'] as $row)
                    <div class="d-flex justify-content-between gap-2">
                        <a href="{{ route('loans.show', $row['loan']) }}" class="text-body">{{ $row['loan']->member->name }}@if ($row['since']) · since {{ $row['since']->format('j M') }}@endif</a>
                        <span>{{ $fmt($row['outstanding']) }}</span>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>

@endsection

@push("page_scripts")
    @include('partials.notification')
@endpush
